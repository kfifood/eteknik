<?php
// app/Models/Item.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'unit_id',
        'warehouse_id', // TAMBAH INI
        'description',
        'min_stock',
        'current_stock',
        'is_tool',
        'is_active'
    ];

    protected $casts = [
        'is_tool' => 'boolean',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function warehouse() // TAMBAH RELASI INI
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function itemStocks()
    {
        return $this->hasMany(ItemStock::class);
    }

    public function materialRequestItems()
    {
        return $this->hasMany(MaterialRequestItem::class);
    }

    public function toolLoanItems()
    {
        return $this->hasMany(ToolLoanItem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTools($query)
    {
        return $query->where('is_tool', true);
    }

    public function scopeMaterials($query)
    {
        return $query->where('is_tool', false);
    }

    // Scope untuk non-tool items
    public function scopeNonTools($query)
    {
        return $query->where('is_tool', false);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('warehouse', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
    }

    // Accessor untuk current_stock yang benar
    public function getCurrentStockAttribute()
    {
        // Hitung dari semua transaksi stock
        $total = 0;
        
        foreach ($this->itemStocks as $stock) {
            if (in_array($stock->type, ['opening_balance', 'purchase'])) {
                // Opening balance dan purchase menambah stock
                $total += $stock->quantity;
            } elseif ($stock->type === 'adjustment') {
                // Adjustment bisa positif atau negatif
                $total += $stock->quantity;
            } elseif ($stock->type === 'usage') {
                // Usage mengurangi stock (quantity sudah negative di database)
                $total += $stock->quantity; // quantity sudah negative
            }
        }
        
        return $total;
    }

    // Check if stock is below minimum
    public function getIsBelowMinStockAttribute()
    {
        return $this->current_stock < $this->min_stock;
    }

    // Method untuk generate kode otomatis
    public static function generateCode($categoryId = null, $isTool = false)
    {
        $prefix = $isTool ? 'TL' : 'MT'; // TL untuk tool, MT untuk material
        
        // Jika ada category, ambil inisial category
        if ($categoryId) {
            $category = Category::find($categoryId);
            if ($category) {
                $categoryPrefix = strtoupper(substr($category->name, 0, 2));
                $prefix = $categoryPrefix;
            }
        }

        // Cari kode terakhir dengan prefix yang sama
        $lastItem = self::where('code', 'like', $prefix . '%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastItem) {
            $lastNumber = (int) substr($lastItem->code, strlen($prefix));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    // Boot method untuk auto-generate code jika kosong
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            if (empty($item->code)) {
                $item->code = self::generateCode($item->category_id, $item->is_tool);
            }
        });
    }
}