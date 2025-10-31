<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectricityMonitoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'monitoring_date',
        
        // Data 06:00 hari ini
        'lbp_06_today', 'bp_06_today', 'kwh_06_today', 'kvarh_06_today',
        'voltage_a_06', 'voltage_b_06', 'voltage_c_06',
        'current_a_06', 'current_b_06', 'current_c_06',
        'beban_06', 'pf_06', 'dbp_06', 'tdbp_06',
        'keterangan_06',
        
        // Data 18:00
        'lbp_18', 'bp_18', 'kwh_18', 'kvarh_18',
        'voltage_a_18', 'voltage_b_18', 'voltage_c_18',
        'current_a_18', 'current_b_18', 'current_c_18',
        'beban_18', 'pf_18', 'dbp_18', 'tdbp_18',
        'keterangan_18',
        
        // Data 22:00
        'lbp_22', 'bp_22', 'kwh_22', 'kvarh_22',
        'voltage_a_22', 'voltage_b_22', 'voltage_c_22',
        'current_a_22', 'current_b_22', 'current_c_22',
        'beban_22', 'pf_22', 'dbp_22', 'tdbp_22',
        'keterangan_22',
        
        // Data 06:00 besok
        'lbp_06_tomorrow', 'bp_06_tomorrow', 'kwh_06_tomorrow', 'kvarh_06_tomorrow',
        'voltage_a_06_tomorrow', 'voltage_b_06_tomorrow', 'voltage_c_06_tomorrow',
        'current_a_06_tomorrow', 'current_b_06_tomorrow', 'current_c_06_tomorrow',
        'beban_06_tomorrow', 'pf_06_tomorrow', 'dbp_06_tomorrow', 'tdbp_06_tomorrow',
        'keterangan_06_tomorrow',
        
        // Total perhitungan
        'total_lbp', 'total_bp', 'total_kwh', 'total_kvarh',
        'biaya_lbp', 'biaya_bp',
        
        'keterangan',
        'recorded_by'
    ];

    protected $casts = [
        'monitoring_date' => 'date',
    ];

    // Relationships
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Scopes
    public function scopeSearch($query, $search)
    {
        return $query->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('keterangan_06', 'like', "%{$search}%")
                    ->orWhere('keterangan_18', 'like', "%{$search}%")
                    ->orWhere('keterangan_22', 'like', "%{$search}%")
                    ->orWhere('keterangan_06_tomorrow', 'like', "%{$search}%")
                    ->orWhereHas('recorder', function($q) use ($search) {
                        $q->where('full_name', 'like', "%{$search}%");
                    });
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('monitoring_date', [$startDate, $endDate]);
    }

    // Accessors untuk calculated fields yang TIDAK disimpan di database
    public function getTotalBiayaAttribute()
    {
        return $this->biaya_lbp + $this->biaya_bp;
    }

    public function getAveragePfAttribute()
    {
        $pfValues = [
            $this->pf_06,
            $this->pf_18,
            $this->pf_22,
            $this->pf_06_tomorrow
        ];
        
        $validValues = array_filter($pfValues, function($value) {
            return $value > 0;
        });
        
        return count($validValues) > 0 ? array_sum($validValues) / count($validValues) : 0;
    }

    public function getMaxBebanAttribute()
    {
        return max(
            $this->beban_06,
            $this->beban_18,
            $this->beban_22,
            $this->beban_06_tomorrow
        );
    }

    public function getEfficiencyRatioAttribute()
    {
        if ($this->total_kwh > 0) {
            return ($this->total_kwh / ($this->total_kwh + $this->total_kvarh)) * 100;
        }
        return 0;
    }

    public function getConsumption06To18Attribute()
    {
        return $this->kwh_18 - $this->kwh_06_today;
    }

    public function getConsumption18To22Attribute()
    {
        return $this->kwh_22 - $this->kwh_18;
    }

    public function getConsumption22To06NextDayAttribute()
    {
        return $this->kwh_06_tomorrow - $this->kwh_22;
    }

    // Check if date already has monitoring data
    public static function isDateRecorded($date)
    {
        return self::where('monitoring_date', $date)->exists();
    }

    // Get all keterangan waktu as array
    public function getAllKeteranganAttribute()
    {
        return [
            '06:00' => $this->keterangan_06,
            '18:00' => $this->keterangan_18,
            '22:00' => $this->keterangan_22,
            '06:00_besok' => $this->keterangan_06_tomorrow,
        ];
    }
}