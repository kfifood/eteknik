<?php
// app/Models/Warehouse.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'location',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Relationships
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function itemStocks()
    {
        return $this->hasMany(ItemStock::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
    }

    // Accessor untuk total items
    public function getTotalItemsAttribute()
    {
        return $this->items()->count();
    }

    // Method untuk generate kode otomatis
    public static function generateCode()
    {
        $lastWarehouse = self::orderBy('code', 'desc')->first();
        
        if ($lastWarehouse) {
            $lastNumber = (int) substr($lastWarehouse->code, 2);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'WH' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    // Boot method untuk auto-generate code
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($warehouse) {
            if (empty($warehouse->code)) {
                $warehouse->code = self::generateCode();
            }
        });
    }
}