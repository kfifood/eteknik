<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToolLoanItem extends Model
{
    use HasFactory;

     protected $fillable = [
        'tool_loan_id',
        'item_id',
        'quantity',
        'notes',
        'returned',       // TAMBAH
        'returned_at',    // TAMBAH
        'return_condition',
        'returned_by' // TAMBAH
    ];


    // Relationships
    public function toolLoan()
    {
        return $this->belongsTo(ToolLoan::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Check if tool is available
    public function getIsAvailableAttribute()
    {
        // TODO: Implement actual availability check based on current loans
        return $this->item->current_stock >= $this->quantity;
    }

    // Di dalam Model ToolLoanItem
public function returnedByUser()
{
    return $this->belongsTo(User::class, 'returned_by');
}


}