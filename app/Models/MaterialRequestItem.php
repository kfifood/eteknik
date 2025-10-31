<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_request_id',
        'item_id',
        'quantity_requested',
        'quantity_approved',
        'quantity_issued',
        'notes'
    ];

    // Relationships
    public function materialRequest()
    {
        return $this->belongsTo(MaterialRequest::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Check if item is available in stock
    public function getIsAvailableInStockAttribute()
    {
        return $this->item->current_stock >= $this->quantity_requested;
    }

    // **TAMBAHKAN: Check if approved quantity is available in stock**
    public function getIsApprovedQuantityAvailableAttribute()
    {
        return $this->item->current_stock >= $this->quantity_approved;
    }

    // Get available stock
    public function getAvailableStockAttribute()
    {
        return $this->item->current_stock;
    }

    // **TAMBAHKAN: Get stock status for display**
    public function getStockStatusAttribute()
    {
        $available = $this->available_stock;
        $requested = $this->quantity_requested;
        $approved = $this->quantity_approved;

        if ($approved > $available) {
            return 'insufficient';
        } elseif ($requested > $available) {
            return 'warning';
        } else {
            return 'sufficient';
        }
    }

    // **TAMBAHKAN: Get stock status badge class**
    public function getStockStatusBadgeClass()
    {
        return [
            'insufficient' => 'bg-danger',
            'warning' => 'bg-warning',
            'sufficient' => 'bg-success'
        ][$this->stock_status] ?? 'bg-secondary';
    }
}