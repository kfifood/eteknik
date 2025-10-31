<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_number',
        'title',
        'description',
        'location',
        'technician_id', // akan menyimpan multiple IDs dengan koma
        'supervisor_id',
        'start_date',
        'end_date',
        'status',
        'priority',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // Relationships
    public function technicians()
    {
        // Menggunakan custom logic untuk multiple technicians
        return User::whereIn('id', $this->getTechnicianIdsAttribute());
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function materialRequests()
    {
        return $this->hasMany(MaterialRequest::class);
    }

    public function toolLoans()
    {
        return $this->hasMany(ToolLoan::class);
    }

    // Accessor untuk mendapatkan array technician IDs
    public function getTechnicianIdsAttribute()
    {
        if (empty($this->technician_id)) {
            return [];
        }
        return explode(',', $this->technician_id);
    }

    // Accessor untuk mendapatkan nama technicians
    public function getTechnicianNamesAttribute()
    {
        if (empty($this->technician_id)) {
            return 'No Technician Assigned';
        }

        $technicianIds = $this->getTechnicianIdsAttribute();
        $technicians   = User::whereIn('id', $technicianIds)->get();

        return $technicians->pluck('full_name')->join(', ');
    }

    // Method untuk mengecek apakah technician tertentu ditugaskan
    public function hasTechnician($technicianId)
    {
        return in_array($technicianId, $this->getTechnicianIdsAttribute());
    }

    // Scopes
    public function scopeSearch($query, $search)
    {
        return $query->where('job_number', 'like', "%{$search}%")
            ->orWhere('title', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%")
            ->orWhere('location', 'like', "%{$search}%");
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    // Scope untuk mencari job order berdasarkan technician
    public function scopeByTechnician($query, $technicianId)
    {
        return $query->whereRaw("FIND_IN_SET(?, technician_id)", [$technicianId]);
    }

    // Status options
    public static function getStatusOptions()
    {
        return [
            'pending'     => 'Pending',
            'in_progress' => 'In Progress',
            'completed'   => 'Completed',
            'cancelled'   => 'Cancelled',
        ];
    }

    // Priority options
    public static function getPriorityOptions()
    {
        return [
            1 => 'Low',
            2 => 'Medium',
            3 => 'High',
            4 => 'Urgent',
        ];
    }

    // Get priority badge class
    public function getPriorityBadgeClass()
    {
        return [
            1 => 'bg-secondary',
            2 => 'bg-info',
            3 => 'bg-warning',
            4 => 'bg-danger',
        ][$this->priority] ?? 'bg-secondary';
    }

    // Get status badge class
    public function getStatusBadgeClass()
    {
        return [
            'pending'     => 'bg-warning',
            'in_progress' => 'bg-primary',
            'completed'   => 'bg-success',
            'cancelled'   => 'bg-danger',
        ][$this->status] ?? 'bg-secondary';
    }

    // Check if job order is overdue
    public function getIsOverdueAttribute()
    {
        return $this->end_date < now() && $this->status !== 'completed' && $this->status !== 'cancelled';
    }

    // Generate job number
    public static function generateJobNumber()
    {
        $prefix  = 'JO';
        $date    = now()->format('ymd');
        $lastJob = self::where('job_number', 'like', "{$prefix}{$date}%")->latest()->first();

        $sequence = $lastJob ? (int) substr($lastJob->job_number, -3) + 1 : 1;

        return $prefix . $date . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }
    public function technician()
    {
        // Return the first technician as a relationship (for compatibility)
        $ids = $this->getTechnicianIdsAttribute();
        if (empty($ids)) {
            return $this->belongsTo(User::class, 'technician_id')->whereNull('id'); // returns null relation
        }
        return $this->belongsTo(User::class, 'technician_id')->where('id', $ids[0]);
    }
}
