<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToolLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_number',
        'technician_id',
        'job_order_id',
        'purpose',
        'location',
        'origin',
        'loan_date',
        'expected_return_date',
        'actual_return_date',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'return_condition',
        'returned_by' // TAMBAHKAN INI
    ];

    protected $casts = [
        'loan_date' => 'date',
        'expected_return_date' => 'date',
        'actual_return_date' => 'date',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function jobOrder()
    {
        return $this->belongsTo(JobOrder::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // TAMBAHKAN RELATIONSHIP BARU
    public function returnedBy()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function items()
    {
        return $this->hasMany(ToolLoanItem::class);
    }

    // Scopes
    public function scopeSearch($query, $search)
    {
        return $query->where('loan_number', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('origin', 'like', "%{$search}%")
                    ->orWhereHas('jobOrder', function($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%");
                    });
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeOverdue($query)
    {
        return $query->where('expected_return_date', '<', now())
                    ->whereIn('status', ['approved', 'on_loan']);
    }

    // Status options
    public static function getStatusOptions()
    {
        return [
        'pending' => 'Pending',
        'approved' => 'Approved', 
        'on_loan' => 'On Loan',
        'partially_returned' => 'Partially Returned', // STATUS BARU
        'returned' => 'Returned',
        'rejected' => 'Rejected'
    ];
    }

    // Get status badge class
    public function getStatusBadgeClass()
    {
        $classes = [
            'pending' => 'bg-warning',
            'approved' => 'bg-info', 
            'on_loan' => 'bg-primary',
            'partially_returned' => 'bg-warning',
            'returned' => 'bg-success',
            'rejected' => 'bg-danger'
        ];
        
        return $classes[$this->status] ?? 'bg-secondary';
    }

    // Calculate total items
    public function getTotalItemsAttribute()
    {
        return $this->items->sum('quantity');
    }

    // Check if loan is overdue
    public function getIsOverdueAttribute()
    {
        if ($this->status === 'returned' || $this->status === 'rejected') {
            return false;
        }
        
        return $this->expected_return_date && now()->gt($this->expected_return_date);
    }

    // Check if loan can be approved
    public function canBeApproved()
    {
        return $this->status === 'pending';
    }

    // Check if loan can be rejected
    public function canBeRejected()
    {
        return $this->status === 'pending';
    }

    // Check if loan can be marked as on loan
    public function canBeOnLoan()
    {
        return $this->status === 'approved';
    }

    // Check if loan can be returned
public function canBeReturned()
{
    return in_array($this->status, ['on_loan', 'partially_returned']) && !$this->is_fully_returned;
}

    // Generate loan number
    public static function generateLoanNumber()
    {
        $prefix = 'TL';
        $date = now()->format('ymd');
        $lastLoan = self::where('loan_number', 'like', "{$prefix}{$date}%")->latest()->first();
        
        $sequence = $lastLoan ? (int) substr($lastLoan->loan_number, -3) + 1 : 1;
        
        return $prefix . $date . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getPendingItemsCountAttribute()
    {
        return $this->items->where('returned', false)->count();
    }

     public function getReturnedItemsCountAttribute()
    {
        return $this->items->where('returned', true)->count();
    }

    public function getIsFullyReturnedAttribute()
    {
        return $this->returned_items_count === $this->items->count();
    }


    // Relationship untuk mengambil semua technician yang mengembalikan
    public function returnedTechnicians()
    {
        if (!$this->returned_by) {
            return collect();
        }
        
        $technicianIds = explode(',', $this->returned_by);
        return User::whereIn('id', $technicianIds);
    }

    // Di Model ToolLoan
public function getReturnedByNamesAttribute()
{
    if (!$this->returned_by) {
        return '-';
    }
    
    // Jika returned_by masih bigint (single technician)
    if (is_numeric($this->returned_by)) {
        $technician = User::find($this->returned_by);
        return $technician ? $technician->full_name : '-';
    }
    
    // Jika returned_by sudah text (multiple technicians)  
    $technicianIds = explode(',', $this->returned_by);
    $technicians = User::whereIn('id', $technicianIds)->get();
    
    return $technicians->pluck('full_name')->implode(', ');
}

// Di dalam Model ToolLoan
public function updateStatusBasedOnReturns()
{
    $totalItems = $this->items->count();
    $returnedItems = $this->items->where('returned', true)->count();
    
    if ($returnedItems === 0) {
        // Tidak ada yang dikembalikan, tetap pada status sebelumnya
        return;
    } elseif ($returnedItems === $totalItems) {
        // Semua alat sudah dikembalikan
        $this->update([
            'status' => 'returned',
            'actual_return_date' => $this->actual_return_date ?: now()
        ]);
    } else {
        // Sebagian alat dikembalikan
        $this->update([
            'status' => 'partially_returned'
        ]);
    }
}

// Method untuk mengecek apakah semua item sudah dikembalikan
public function checkAndUpdateStatus()
{
    if ($this->is_fully_returned && $this->status !== 'returned') {
        $this->update([
            'status' => 'returned',
            'actual_return_date' => $this->actual_return_date ?: now()
        ]);
    } elseif (!$this->is_fully_returned && $this->status === 'on_loan') {
        $this->update([
            'status' => 'partially_returned'
        ]);
    }
}

// Di Model ToolLoan
public function getActualReturnDateAttribute($value)
{
    // Jika ada value dari database, gunakan itu
    if ($value) {
        return $value;
    }
    
    // Jika tidak, ambil returned_at terakhir dari items
    $lastReturn = $this->items->whereNotNull('returned_at')->max('returned_at');
    return $lastReturn ?: null;
}

// Method untuk sync status dan actual_return_date
public function syncStatusAndReturnDate()
{
    $returnedItems = $this->items->where('returned', true);
    $totalItems = $this->items->count();
    
    if ($returnedItems->count() === $totalItems && $totalItems > 0) {
        // Semua item dikembalikan - update ke returned
        $lastReturnDate = $returnedItems->max('returned_at');
        
        $this->update([
            'status' => 'returned',
            'actual_return_date' => $lastReturnDate
        ]);
    } elseif ($returnedItems->count() > 0) {
        // Sebagian item dikembalikan - update ke partially_returned
        $this->update([
            'status' => 'partially_returned',
            'actual_return_date' => null // reset karena belum lengkap
        ]);
    }
}
}