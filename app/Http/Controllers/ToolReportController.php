<?php

namespace App\Http\Controllers;

use App\Models\ItemStock;
use App\Models\Item;
use App\Models\ToolLoan;
use App\Models\ToolLoanItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ToolReportController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 10);

        // Query untuk tool report summary dengan pagination yang benar
        $query = Item::with(['itemStocks' => function($query) {
                $query->orderBy('date', 'desc')->orderBy('created_at', 'desc');
            }])
            ->with(['unit'])
            ->where('is_tool', true)
            ->whereHas('itemStocks');

        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $tools = $query->get();

        $reportData = [];

        foreach ($tools as $tool) {
            // Hitung summary untuk setiap tool dengan logika baru
            $summary = $this->calculateToolSummaryNew($tool);
            
            // Apply status filter
            if ($status && $summary['status'] !== $status) {
                continue;
            }

            $reportData[] = [
                'item_id' => $tool->id,
                'item_code' => $tool->code,
                'item_name' => $tool->name,
                'unit' => $tool->unit->abbreviation ?? 'unit',
                'stock' => $summary['stock'],
                'loaned' => $summary['loaned'],
                'available' => $summary['available'],
                'status' => $summary['status'],
                'last_transaction_date' => $summary['last_transaction_date'],
                'total_transactions' => $summary['total_transactions']
            ];
        }

        // Sort by last transaction date descending
        usort($reportData, function($a, $b) {
            if ($a['last_transaction_date'] && $b['last_transaction_date']) {
                return $b['last_transaction_date'] <=> $a['last_transaction_date'];
            }
            return 0;
        });

        // Pagination manual dengan LengthAwarePaginator
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $perPage = $perPage;
        $currentItems = array_slice($reportData, ($currentPage - 1) * $perPage, $perPage);
        
        $toolReports = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            count($reportData),
            $perPage,
            $currentPage,
            [
                'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'query' => $request->query()
            ]
        );

        return view('tool-report.index', compact('toolReports', 'search', 'status', 'perPage'));
    }

    /**
     * LOGIKA BARU: Hitung jumlah alat yang sedang dipinjam berdasarkan status tool loan
     */
    private function calculateToolSummaryNew($tool)
    {
        $currentStock = $tool->current_stock;
        $loaned = 0;
        $status = 'Available';
        $lastTransactionDate = null;
        $totalTransactions = $tool->itemStocks->count();

        // HITUNG LOANED: Cari semua tool loan items yang belum dikembalikan
        $activeLoans = ToolLoanItem::where('item_id', $tool->id)
            ->where('returned', false) // Hanya yang belum dikembalikan
            ->whereHas('toolLoan', function($query) {
                // Hanya tool loan dengan status on_loan atau partially_returned
                $query->whereIn('status', ['on_loan', 'partially_returned']);
            })
            ->get();

        // Jumlahkan quantity yang masih dipinjam
        foreach ($activeLoans as $loanItem) {
            $loaned += $loanItem->quantity;
        }

        // Update last transaction date dari item stocks
        foreach ($tool->itemStocks as $transaction) {
            if (!$lastTransactionDate || $transaction->date->gt($lastTransactionDate)) {
                $lastTransactionDate = $transaction->date;
            }
        }

        // Tentukan status berdasarkan loaned
        if ($loaned > 0) {
            if ($loaned >= $currentStock) {
                $status = 'Fully Loaned';
            } else {
                $status = 'Partially Loaned';
            }
        } else {
            $status = 'Available';
        }

        $available = $currentStock - $loaned;

        return [
            'stock' => $currentStock,
            'loaned' => $loaned,
            'available' => max(0, $available), // Pastikan tidak negatif
            'status' => $status,
            'last_transaction_date' => $lastTransactionDate,
            'total_transactions' => $totalTransactions,
            'active_loans_count' => $activeLoans->count() // Untuk debugging
        ];
    }

    /**
     * LOGIKA LAMA (dipertahankan untuk kompatibilitas)
     */
    private function calculateToolSummary($tool)
    {
        return $this->calculateToolSummaryNew($tool); // Gunakan logika baru
    }

    public function getToolDetail($itemId)
    {
        try {
            $tool = Item::with(['itemStocks' => function($query) {
                $query->orderBy('date', 'desc')->orderBy('created_at', 'desc');
            }, 'unit'])->findOrFail($itemId);

            // Dapatkan data loan yang aktif untuk tool ini
            $activeLoans = ToolLoanItem::with(['toolLoan', 'toolLoan.technician'])
                ->where('item_id', $itemId)
                ->where('returned', false)
                ->whereHas('toolLoan', function($query) {
                    $query->whereIn('status', ['on_loan', 'partially_returned']);
                })
                ->get();

            $transactions = [];
            $runningBalance = $tool->current_stock;

            $sortedTransactions = $tool->itemStocks->sortBy([['date', 'desc'], ['created_at', 'desc']]);

            foreach ($sortedTransactions as $transaction) {
                $in = 0;
                $out = 0;

                if (in_array($transaction->type, ['opening_balance', 'purchase'])) {
                    $in = $transaction->quantity;
                } elseif ($transaction->type === 'adjustment') {
                    if ($transaction->quantity > 0) {
                        $in = $transaction->quantity;
                    } else {
                        $out = abs($transaction->quantity);
                    }
                } elseif ($transaction->type === 'usage') {
                    $out = abs($transaction->quantity);
                }

                $stockAkhir = $runningBalance;
                $runningBalance = $runningBalance - $in + $out;
                $saldoAwal = $runningBalance;

                $loanInfo = $this->extractLoanInfoNew($transaction->notes);

                $transactions[] = [
                    'date' => $transaction->date,
                    'type' => $transaction->type,
                    'type_label' => $this->getTransactionTypeLabel($transaction->type),
                    'in' => $in,
                    'out' => $out,
                    'notes' => $transaction->notes,
                    'loan_status' => $loanInfo['status'],
                    'technician' => $loanInfo['technician'],
                    'condition' => $loanInfo['condition'],
                    'purpose' => $loanInfo['purpose'],
                    'loan_number' => $loanInfo['loan_number']
                ];
            }

            return response()->json([
                'success' => true,
                'tool' => [
                    'id' => $tool->id,
                    'code' => $tool->code,
                    'name' => $tool->name,
                    'unit' => $tool->unit->abbreviation ?? 'unit',
                    'current_stock' => $tool->current_stock
                ],
                'transactions' => $transactions,
                'summary' => $this->calculateToolSummaryNew($tool),
                'active_loans' => $activeLoans->map(function($loan) {
                    return [
                        'loan_number' => $loan->toolLoan->loan_number,
                        'technician' => $loan->toolLoan->technician->full_name ?? 'Unknown',
                        'quantity' => $loan->quantity,
                        'status' => $loan->toolLoan->status,
                        'expected_return_date' => $loan->toolLoan->expected_return_date,
                        'loan_date' => $loan->toolLoan->loan_date
                    ];
                })
            ]);

        } catch (\Exception $e) {
            \Log::error('Error getting tool detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load tool details.'
            ], 500);
        }
    }

    /**
     * LOGIKA BARU: Extract loan info dengan status yang diperbarui
     */
    private function extractLoanInfoNew($notes)
    {
        $info = [
            'status' => null,
            'technician' => null,
            'condition' => null,
            'purpose' => null,
            'loan_number' => null
        ];

        // Extract loan number
        if (preg_match('/Tool Loan: (TL[\d]+)/', $notes, $matches)) {
            $info['loan_number'] = $matches[1];
            
            // Dapatkan info dari database untuk akurasi yang lebih baik
            $toolLoan = ToolLoan::with('technician')
                ->where('loan_number', $info['loan_number'])
                ->first();
            
            if ($toolLoan) {
                $info['status'] = $this->getLoanStatusLabel($toolLoan->status);
                $info['technician'] = $toolLoan->technician->full_name ?? null;
                $info['purpose'] = $toolLoan->purpose;
                
                // Untuk return condition, cek dari tool loan items
                if ($toolLoan->return_condition) {
                    $info['condition'] = $toolLoan->return_condition;
                }
            }
        }

        // Fallback: extract dari notes jika tidak ditemukan di database
        if (!$info['status'] && preg_match('/Status: ([^|]+)/', $notes, $matches)) {
            $statusFromNotes = trim($matches[1]);
            $info['status'] = $this->getLoanStatusLabel($statusFromNotes);
        }

        if (!$info['condition'] && preg_match('/Condition: ([^|]+)/', $notes, $matches)) {
            $info['condition'] = trim($matches[1]);
        }

        if (!$info['purpose'] && preg_match('/Tool Loan: [^-]+ - (.+?)(\||$)/', $notes, $matches)) {
            $info['purpose'] = trim($matches[1]);
        }

        return $info;
    }

    /**
     * Konversi status database ke label yang lebih readable
     */
    private function getLoanStatusLabel($status)
    {
        $statusMap = [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'on_loan' => 'On Loan',
            'partially_returned' => 'Partially Returned',
            'returned' => 'Returned',
            'rejected' => 'Rejected'
        ];

        return $statusMap[$status] ?? $status;
    }

    /**
     * LOGIKA LAMA (dipertahankan)
     */
    private function extractLoanInfo($notes)
    {
        return $this->extractLoanInfoNew($notes);
    }

    private function getTransactionTypeLabel($type)
    {
        $types = [
            'opening_balance' => 'Opening Balance',
            'purchase' => 'Purchase',
            'usage' => 'Usage',
            'adjustment' => 'Adjustment'
        ];
        
        return $types[$type] ?? $type;
    }

    public static function getStatusOptions()
    {
        return [
            '' => 'All Status',
            'Available' => 'Available',
            'Partially Loaned' => 'Partially Loaned',
            'Fully Loaned' => 'Fully Loaned'
        ];
    }

    public function export(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        
        $toolReports = $this->getToolReportSummary($search, $status);

        $fileName = 'tool-report-' . date('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($toolReports) {
            $file = fopen('php://output', 'w');
            
            fwrite($file, "\xEF\xBB\xBF");

            // Tambahkan kolom baru untuk active loans count
            fputcsv($file, [
                'No.',
                'Tool Code',
                'Tool Name',
                'Unit',
                'Stock',
                'Loaned',
                'Available',
                'Status',
                'Active Loans',
                'Last Transaction Date'
            ]);

            foreach ($toolReports as $index => $report) {
                fputcsv($file, [
                    $index + 1,
                    $report['item_code'],
                    $report['item_name'],
                    $report['unit'],
                    $report['stock'],
                    $report['loaned'],
                    $report['available'],
                    $report['status'],
                    $report['active_loans_count'] ?? 0,
                    $report['last_transaction_date'] ? $report['last_transaction_date']->format('d/m/Y') : '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Helper method untuk mendapatkan summary tanpa pagination (untuk export)
    private function getToolReportSummary($search = null, $status = null)
    {
        $query = Item::with(['itemStocks' => function($query) {
                $query->orderBy('date', 'desc')->orderBy('created_at', 'desc');
            }])
            ->with(['unit'])
            ->where('is_tool', true)
            ->whereHas('itemStocks');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $tools = $query->get();

        $reportData = [];

        foreach ($tools as $tool) {
            $summary = $this->calculateToolSummaryNew($tool);
            
            if ($status && $summary['status'] !== $status) {
                continue;
            }

            $reportData[] = [
                'item_id' => $tool->id,
                'item_code' => $tool->code,
                'item_name' => $tool->name,
                'unit' => $tool->unit->abbreviation ?? 'unit',
                'stock' => $summary['stock'],
                'loaned' => $summary['loaned'],
                'available' => $summary['available'],
                'status' => $summary['status'],
                'last_transaction_date' => $summary['last_transaction_date'],
                'total_transactions' => $summary['total_transactions'],
                'active_loans_count' => $summary['active_loans_count']
            ];
        }

        usort($reportData, function($a, $b) {
            if ($a['last_transaction_date'] && $b['last_transaction_date']) {
                return $b['last_transaction_date'] <=> $a['last_transaction_date'];
            }
            return 0;
        });

        return $reportData;
    }
}