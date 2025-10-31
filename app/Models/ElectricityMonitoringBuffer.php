<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectricityMonitoringBuffer extends Model
{
    use HasFactory;

    protected $table = 'electricity_monitoring_buffer';

    protected $fillable = [
        'monitoring_date',
        'time_slot',
        'lbp', 'bp', 'kwh', 'kvarh',
        'voltage_a', 'voltage_b', 'voltage_c',
        'current_a', 'current_b', 'current_c',
        'beban', 'pf', 'dbp', 'tdbp',
        'keterangan',
        'operation_type',
        'parent_id',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'recorded_by'
    ];

    protected $casts = [
        'monitoring_date' => 'date',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function parent()
    {
        return $this->belongsTo(ElectricityMonitoring::class, 'parent_id');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeWaitingApproval($query)
    {
        return $query->where('status', 'waiting_approval');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('monitoring_date', $date);
    }

    public function scopeForTimeSlot($query, $timeSlot)
    {
        return $query->where('time_slot', $timeSlot);
    }

    // Methods
    public function markAsWaitingApproval()
    {
        $this->update(['status' => 'waiting_approval']);
    }

    public function approve($approvedBy)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => now()
        ]);
    }

    public function reject($rejectedBy, $reason)
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $rejectedBy,
            'rejection_reason' => $reason
        ]);
    }

    // Check if all time slots are completed for a date
    public static function isDateComplete($date)
    {
        $timeSlots = ['06_today', '18', '22', '06_tomorrow'];
        $completedSlots = self::where('monitoring_date', $date)
            ->whereIn('time_slot', $timeSlots)
            ->where('status', 'waiting_approval')
            ->pluck('time_slot')
            ->toArray();

        return count(array_intersect($timeSlots, $completedSlots)) === count($timeSlots);
    }

    public static function getBufferSummary()
{
    return self::select('monitoring_date')
        ->selectRaw('COUNT(*) as total_slots')
        ->selectRaw('SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft_slots')
        ->selectRaw('SUM(CASE WHEN status = "waiting_approval" THEN 1 ELSE 0 END) as pending_slots')
        ->selectRaw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved_slots')
        ->selectRaw('SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected_slots')
        ->groupBy('monitoring_date')
        ->orderBy('monitoring_date', 'desc')
        ->get();
}

    public function getTimeSlotLabelAttribute()
{
    $labels = [
        '06_today' => '06:00 Today',
        '18' => '18:00',
        '22' => '22:00',
        '06_tomorrow' => '06:00 Tomorrow'
    ];
    
    return $labels[$this->time_slot] ?? $this->time_slot;
}

/**
 * Get formatted operation type label
 */
public function getOperationTypeLabelAttribute()
{
    return ucfirst($this->operation_type);
}

/**
 * Get formatted status label
 */
public function getStatusLabelAttribute()
{
    return ucfirst(str_replace('_', ' ', $this->status));
}


// App\Models\ElectricityMonitoringBuffer

/**
 * Transfer data 06_tomorrow ke 06_today untuk tanggal berikutnya - REVISI
 * Status transferred data menjadi draft
 */
public static function transferTomorrowToNextDay($monitoringDate)
{
    try {
        // Cari data 06_tomorrow untuk tanggal yang diberikan dengan status waiting_approval
        $tomorrowData = self::where('monitoring_date', $monitoringDate)
            ->where('time_slot', '06_tomorrow')
            ->where('status', 'waiting_approval')
            ->first();

        if (!$tomorrowData) {
            return false;
        }

        // Hitung tanggal besok
        $nextDay = \Carbon\Carbon::parse($monitoringDate)->addDay()->format('Y-m-d');

        // Cek apakah data 06_today untuk besok sudah ada
        $existingNextDayData = self::where('monitoring_date', $nextDay)
            ->where('time_slot', '06_today')
            ->whereIn('status', ['draft', 'waiting_approval'])
            ->first();

        if ($existingNextDayData) {
            // Update data yang sudah ada - status tetap draft
            $existingNextDayData->update([
                'lbp' => $tomorrowData->lbp,
                'bp' => $tomorrowData->bp,
                'kwh' => $tomorrowData->kwh,
                'kvarh' => $tomorrowData->kvarh,
                'voltage_a' => $tomorrowData->voltage_a,
                'voltage_b' => $tomorrowData->voltage_b,
                'voltage_c' => $tomorrowData->voltage_c,
                'current_a' => $tomorrowData->current_a,
                'current_b' => $tomorrowData->current_b,
                'current_c' => $tomorrowData->current_c,
                'beban' => $tomorrowData->beban,
                'pf' => $tomorrowData->pf,
                'dbp' => $tomorrowData->dbp,
                'tdbp' => $tomorrowData->tdbp,
                'keterangan' => $tomorrowData->keterangan . ' (Ditransfer otomatis dari ' . $monitoringDate . ')',
                'status' => 'draft', // UBAH: status menjadi draft, bukan waiting_approval
                'operation_type' => 'create',
                'recorded_by' => $tomorrowData->recorded_by,
            ]);
        } else {
            // Buat data baru untuk besok - status draft
            self::create([
                'monitoring_date' => $nextDay,
                'time_slot' => '06_today',
                'lbp' => $tomorrowData->lbp,
                'bp' => $tomorrowData->bp,
                'kwh' => $tomorrowData->kwh,
                'kvarh' => $tomorrowData->kvarh,
                'voltage_a' => $tomorrowData->voltage_a,
                'voltage_b' => $tomorrowData->voltage_b,
                'voltage_c' => $tomorrowData->voltage_c,
                'current_a' => $tomorrowData->current_a,
                'current_b' => $tomorrowData->current_b,
                'current_c' => $tomorrowData->current_c,
                'beban' => $tomorrowData->beban,
                'pf' => $tomorrowData->pf,
                'dbp' => $tomorrowData->dbp,
                'tdbp' => $tomorrowData->tdbp,
                'keterangan' => $tomorrowData->keterangan . ' (Ditransfer otomatis dari ' . $monitoringDate . ')',
                'status' => 'draft', // UBAH: status menjadi draft, bukan waiting_approval
                'operation_type' => 'create',
                'recorded_by' => $tomorrowData->recorded_by,
            ]);
        }

        return true;

    } catch (\Exception $e) {
        \Log::error('Error transferring tomorrow data: ' . $e->getMessage());
        return false;
    }
}

// App\Models\ElectricityMonitoringBuffer

/**
 * Cek dan lakukan transfer untuk data yang sudah lengkap tapi belum ditransfer
 */
public static function checkAndTransferCompleteData()
{
    try {
        // Cari tanggal-tanggal yang sudah lengkap (4 data waiting_approval) 
        // tapi belum ada transfer data untuk besoknya
        $completeDates = self::select('monitoring_date')
            ->whereIn('time_slot', ['06_today', '18', '22', '06_tomorrow'])
            ->where('status', 'waiting_approval')
            ->groupBy('monitoring_date')
            ->havingRaw('COUNT(DISTINCT time_slot) = 4')
            ->get();

        $transferCount = 0;
        foreach ($completeDates as $dateInfo) {
            $date = $dateInfo->monitoring_date;
            $nextDay = \Carbon\Carbon::parse($date)->addDay()->format('Y-m-d');
            
            // Cek apakah untuk besoknya sudah ada data 06_today
            $hasTransferredData = self::where('monitoring_date', $nextDay)
                ->where('time_slot', '06_today')
                ->exists();

            if (!$hasTransferredData) {
                // Lakukan transfer
                $transferResult = self::transferTomorrowToNextDay($date);
                if ($transferResult) {
                    $transferCount++;
                    \Log::info('Transfer data otomatis untuk tanggal: ' . $date . ' -> ' . $nextDay);
                }
            }
        }

        return $transferCount;

    } catch (\Exception $e) {
        \Log::error('Error in checkAndTransferCompleteData: ' . $e->getMessage());
        return 0;
    }
}

/**
 * Cek apakah transfer data diperlukan - REVISI
 */
public static function shouldTransferData($monitoringDate, $timeSlot, $status)
{
    // UBAH: sekarang cek status waiting_approval, bukan approved
    return $timeSlot === '06_tomorrow' && $status === 'waiting_approval';
}
}