<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'quantity',
        'type',
        'document_number',
        'date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'date'     => 'date:Y-m-d',
        'quantity' => 'integer',
    ];

    // Accessor untuk date dengan null safety
    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('d/m/Y') : null;
    }

    // Accessor untuk created_at dengan null safety
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at ? $this->created_at->format('d/m/Y H:i:s') : null;
    }
    // Relationships
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeSearch($query, $search)
    {
        return $query->where('document_number', 'like', "%{$search}%")
            ->orWhere('notes', 'like', "%{$search}%")
            ->orWhereHas('item', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeItemId($query, $itemId)
    {
        return $query->where('item_id', $itemId);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    // Type options
    public static function getTypeOptions()
    {
        return [
            'opening_balance' => 'Opening Balance',
            'purchase'        => 'Purchase',
            'usage'           => 'Usage',
            'adjustment'      => 'Adjustment',
        ];
    }

    // Get type badge class
    public function getTypeBadgeClass()
    {
        return [
            'opening_balance' => 'bg-secondary',
            'purchase'        => 'bg-success',
            'usage'           => 'bg-danger',
            'adjustment'      => 'bg-warning text-dark',
        ][$this->type] ?? 'bg-secondary';
    }

    // Check if quantity is positive (in) or negative (out)
    public function getIsInAttribute()
    {
        return in_array($this->type, ['opening_balance', 'purchase', 'adjustment']) && $this->quantity > 0;
    }

    public function getIsOutAttribute()
    {
        return $this->type === 'usage' || ($this->type === 'adjustment' && $this->quantity < 0);
    }

    // Generate document number based on type
    public static function generateDocumentNumber($type)
    {
        $prefixes = [
            'opening_balance' => 'OB',
            'purchase'        => 'PO',
            'usage'           => 'USG',
            'adjustment'      => 'ADJ',
        ];

        $prefix  = $prefixes[$type] ?? 'STK';
        $date    = now()->format('ymd');
        $lastDoc = self::where('type', $type)
            ->where('document_number', 'like', "{$prefix}{$date}%")
            ->latest()
            ->first();

        $sequence = $lastDoc ? (int) substr($lastDoc->document_number, -3) + 1 : 1;

        return $prefix . $date . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    public function toArray()
    {
        $array = parent::toArray();

        // Format tanggal ke YYYY-MM-DD untuk konsistensi
        if (isset($array['date'])) {
            $array['date'] = $this->date->format('Y-m-d');
        }

        return $array;
    }

    // Tambahkan method ini di model ItemStock
    public function getTypeLabel()
    {
        return [
            'opening_balance' => 'Opening Balance',
            'purchase'        => 'Purchase',
            'usage'           => 'Usage',
            'adjustment'      => 'Adjustment',
        ][$this->type] ?? $this->type;
    }

// Juga tambahkan method untuk export
    public function getExportTypeLabel()
    {
        return $this->getTypeLabel();
    }

    public function getStockChangeAttribute()
    {
        return $this->quantity > 0 ? "+{$this->quantity}" : "{$this->quantity}";
    }

    public function getAbsoluteQuantityAttribute()
    {
        return abs($this->quantity);
    }

    // Di dalam class ItemStock

// Get loan status dari notes
    public function getLoanStatusAttribute()
    {
        if (str_contains($this->notes, 'Status: On Loan')) {
            return 'on_loan';
        } elseif (str_contains($this->notes, 'Status: Returned')) {
            return 'returned';
        } elseif (str_contains($this->notes, 'Tool Loan:')) {
            return 'tool_loan';
        }

        return null;
    }

// Get loan status badge class
    public function getLoanStatusBadgeClass()
    {
        $status = $this->loan_status;

        $badgeClasses = [
            'on_loan'   => 'bg-primary',
            'returned'  => 'bg-success',
            'tool_loan' => 'bg-info',
        ];

        return $badgeClasses[$status] ?? null;
    }

// Get loan status label
    public function getLoanStatusLabel()
    {
        $status = $this->loan_status;

        $labels = [
            'on_loan'   => 'On Loan',
            'returned'  => 'Returned',
            'tool_loan' => 'Tool Loan',
        ];

        return $labels[$status] ?? null;
    }
}
