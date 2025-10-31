<?php
// app/Models/ItemUnit.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'unit_id', 
        'conversion_factor',
        'is_base_unit',
        'is_active'
    ];

    protected $casts = [
        'is_base_unit' => 'boolean',
        'is_active' => 'boolean',
        'conversion_factor' => 'decimal:4'
    ];

    // Relationships
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    // Scopes
    public function scopeBaseUnit($query)
    {
        return $query->where('is_base_unit', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}