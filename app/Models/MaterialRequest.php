<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number',
        'job_order_id',
        'technician_id',
        'purpose',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function jobOrder()
    {
        return $this->belongsTo(JobOrder::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(MaterialRequestItem::class);
    }

     // Scope untuk search
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('request_number', 'like', "%{$search}%")
              ->orWhere('purpose', 'like', "%{$search}%")
              ->orWhereHas('jobOrder', function($jobQuery) use ($search) {
                  $jobQuery->where('job_number', 'like', "%{$search}%")
                           ->orWhere('title', 'like', "%{$search}%");
              })
              ->orWhereHas('technician', function($techQuery) use ($search) {
                  $techQuery->where('full_name', 'like', "%{$search}%");
              });
        });
    }

    // Scope untuk status
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Method untuk options status
    public static function getStatusOptions()
    {
        return [
            'pending' => 'Pending',
            'approved' => 'Approved', 
            'rejected' => 'Rejected',
            'issued' => 'Issued'
        ];
    }


    // Get status badge class
    public function getStatusBadgeClass()
    {
        return [
            'pending' => 'bg-warning',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            'issued' => 'bg-info'
        ][$this->status] ?? 'bg-secondary';
    }

    // Calculate total items quantity
    public function getTotalItemsAttribute()
    {
        return $this->items->sum('quantity_requested');
    }

    // Calculate total approved quantity
    public function getTotalApprovedAttribute()
    {
        return $this->items->sum('quantity_approved');
    }

    // Check if request can be approved
    public function canBeApproved()
    {
        return $this->status === 'pending';
    }

    // Check if request can be rejected
    public function canBeRejected()
    {
        return $this->status === 'pending';
    }

    // Check if request can be issued
    public function canBeIssued()
    {
        return $this->status === 'approved';
    }

    // Generate request number
    public static function generateRequestNumber()
    {
        $prefix = 'MR';
        $date = now()->format('ymd');
        $lastRequest = self::where('request_number', 'like', "{$prefix}{$date}%")->latest()->first();
        
        $sequence = $lastRequest ? (int) substr($lastRequest->request_number, -3) + 1 : 1;
        
        return $prefix . $date . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

public function approvedBy()
{
    return $this->belongsTo(User::class, 'approved_by');
}
}