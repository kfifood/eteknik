<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ToolLoan;

class FixToolLoanStatus extends Command
{
    protected $signature = 'fix:tool-loan-status';
    protected $description = 'Fix tool loan status based on returned items';

    public function handle()
    {
        $loans = ToolLoan::with('items')->get();
        $fixedCount = 0;
        
        foreach ($loans as $loan) {
            $totalItems = $loan->items->count();
            $returnedItems = $loan->items->where('returned', true)->count();
            
            // Jika semua item returned tapi status bukan returned, FIX
            if ($returnedItems === $totalItems && $totalItems > 0 && $loan->status !== 'returned') {
                $lastReturnDate = $loan->items->whereNotNull('returned_at')->max('returned_at');
                
                $loan->update([
                    'status' => 'returned',
                    'actual_return_date' => $lastReturnDate ? date('Y-m-d', strtotime($lastReturnDate)) : now()->format('Y-m-d')
                ]);
                
                $this->info("Fixed Loan {$loan->loan_number}: {$loan->status}");
                $fixedCount++;
            }
        }
        
        $this->info("Successfully fixed {$fixedCount} tool loans");
        return 0;
    }
}