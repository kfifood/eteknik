<?php

namespace App\Observers;

use App\Models\ToolLoanItem;
use App\Models\ToolLoan;

class ToolLoanItemObserver
{
    public function updated(ToolLoanItem $toolLoanItem)
    {
        $this->syncToolLoanStatus($toolLoanItem->tool_loan_id);
    }

    public function created(ToolLoanItem $toolLoanItem)
    {
        $this->syncToolLoanStatus($toolLoanItem->tool_loan_id);
    }

    private function syncToolLoanStatus($toolLoanId)
    {
        $toolLoan = ToolLoan::with('items')->find($toolLoanId);
        
        if (!$toolLoan) return;

        $totalItems = $toolLoan->items->count();
        $returnedItems = $toolLoan->items->where('returned', true)->count();
        
        // Jika semua item sudah dikembalikan, update status ke returned
        if ($returnedItems > 0 && $returnedItems === $totalItems) {
            // Ambil returned_at terakhir untuk actual_return_date
            $lastReturnDate = $toolLoan->items->whereNotNull('returned_at')->max('returned_at');
            
            $toolLoan->update([
                'status' => 'returned',
                'actual_return_date' => $lastReturnDate ? date('Y-m-d', strtotime($lastReturnDate)) : now()->format('Y-m-d')
            ]);
        } 
        // Jika sebagian item dikembalikan dan status masih on_loan, update ke partially_returned
        elseif ($returnedItems > 0 && $toolLoan->status === 'on_loan') {
            $toolLoan->update([
                'status' => 'partially_returned',
                'actual_return_date' => null // reset karena belum lengkap
            ]);
        }
    }
}