<?php

namespace App\Http\Controllers;

use App\Models\ItemStock;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockReportController extends Controller
{
    public function index(Request $request)
{
    $search = $request->get('search');
    $startDate = $request->get('start_date');
    $endDate = $request->get('end_date');
    $perPage = $request->get('per_page', 5);
    
    // Query untuk stock report dengan pagination - UBAH KE DESC
    $query = ItemStock::with(['item.unit', 'creator'])
        ->whereHas('item', function($itemQuery) {
            $itemQuery->where('is_tool', false); // Hanya item non-alat
        })
        ->orderBy('date', 'desc') // UBAH: dari 'asc' menjadi 'desc'
        ->orderBy('created_at', 'desc'); // UBAH: dari 'asc' menjadi 'desc'

    // Apply filters
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('document_number', 'like', "%{$search}%")
              ->orWhere('notes', 'like', "%{$search}%")
              ->orWhereHas('item', function($itemQuery) use ($search) {
                  $itemQuery->where('code', 'like', "%{$search}%")
                           ->orWhere('name', 'like', "%{$search}%");
              });
        });
    }

    if ($startDate && $endDate) {
        $query->whereBetween('date', [$startDate, $endDate]);
    }

    // Get transactions dengan pagination
    $transactions = $query->paginate($perPage)
                        ->withQueryString();

    // Process data untuk menghitung saldo - hanya data yang dipaginasi
    $stockReports = $this->processStockReportData($transactions->items());

    // Replace items dengan data yang sudah diproses
    $transactions->setCollection(collect($stockReports));

    return view('stock-report.index', [
        'stockReports' => $transactions,
        'search' => $search,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'perPage' => $perPage
    ]);
}

    private function processStockReportData($transactions)
{
    $reportData = [];
    $runningBalance = [];

    // Karena data sekarang DESC (terbaru dulu), kita perlu reverse untuk perhitungan yang benar
    $reversedTransactions = array_reverse($transactions);

    foreach ($reversedTransactions as $transaction) {
        $itemId = $transaction->item_id;
        
        if (!isset($runningBalance[$itemId])) {
            $runningBalance[$itemId] = $this->getInitialStock($itemId, $transaction->date);
        }

        $saldoAwal = $runningBalance[$itemId];
        $in = 0;
        $out = 0;

        if (in_array($transaction->type, ['opening_balance', 'purchase', 'adjustment']) && $transaction->quantity > 0) {
            $in = $transaction->quantity;
        } elseif ($transaction->type === 'usage' || ($transaction->type === 'adjustment' && $transaction->quantity < 0)) {
            $out = abs($transaction->quantity);
        }

        $stockAkhir = $saldoAwal + $in - $out;

        $reportData[] = [
            'date' => $transaction->date,
            'document_name' => $transaction->document_number,
            'item_code' => $transaction->item->code,
            'item_name' => $transaction->item->name,
            'unit' => $transaction->item->unit->abbreviation ?? 'unit',
            'saldo_awal' => $saldoAwal,
            'in' => $in,
            'out' => $out,
            'stock' => $stockAkhir,
            'transaction' => $transaction,
            'transaction_type' => $transaction->type,
            'transaction_type_label' => $this->getTransactionTypeLabel($transaction->type),
            'transaction_type_badge' => $this->getTransactionTypeBadge($transaction->type),
            'notes' => $transaction->notes
        ];

        $runningBalance[$itemId] = $stockAkhir;
    }

    // Reverse kembali agar tampil dari terbaru ke terlama
    return array_reverse($reportData);
}

    private function getInitialStock($itemId, $targetDate)
    {
        // Get stock sebelum tanggal target - HANYA ITEM NON-ALAT
        $previousStock = ItemStock::where('item_id', $itemId)
            ->where('date', '<', $targetDate)
            ->whereHas('item', function($itemQuery) {
                $itemQuery->where('is_tool', false); // Hanya item non-alat
            })
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $balance = 0;
        
        foreach ($previousStock as $transaction) {
            if (in_array($transaction->type, ['opening_balance', 'purchase', 'adjustment']) && $transaction->quantity > 0) {
                $balance += $transaction->quantity;
            } elseif ($transaction->type === 'usage' || ($transaction->type === 'adjustment' && $transaction->quantity < 0)) {
                $balance -= abs($transaction->quantity);
            }
        }

        return $balance;
    }

   public function export(Request $request)
{
    $search = $request->get('search');
    $startDate = $request->get('start_date');
    $endDate = $request->get('end_date');
    
    // Untuk export, kita perlu semua data tanpa pagination - UBAH KE DESC
    $query = ItemStock::with(['item.unit', 'creator'])
        ->whereHas('item', function($itemQuery) {
            $itemQuery->where('is_tool', false);
        })
        ->orderBy('date', 'desc') // UBAH: dari 'asc' menjadi 'desc'
        ->orderBy('created_at', 'desc'); // UBAH: dari 'asc' menjadi 'desc'

    // Apply filters sama seperti index
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('document_number', 'like', "%{$search}%")
              ->orWhere('notes', 'like', "%{$search}%")
              ->orWhereHas('item', function($itemQuery) use ($search) {
                  $itemQuery->where('code', 'like', "%{$search}%")
                           ->orWhere('name', 'like', "%{$search}%");
              });
        });
    }

    if ($startDate && $endDate) {
        $query->whereBetween('date', [$startDate, $endDate]);
    }

    $transactions = $query->get();
    $stockReports = $this->processStockReportData($transactions);

    $fileName = 'stock-report-' . date('Y-m-d-H-i-s') . '.csv';

    $headers = [
        'Content-Type' => 'text/csv; charset=utf-8',
        'Content-Disposition' => "attachment; filename=\"$fileName\"",
        'Pragma' => 'no-cache',
        'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
        'Expires' => '0',
    ];

    $callback = function () use ($stockReports) {
        $file = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fwrite($file, "\xEF\xBB\xBF");

        // Headers
        fputcsv($file, [
            'No.',
            'Date',
            'Document Name',
            'Transaction Type',
            'Item Code',
            'Item Name', 
            'Unit',
            'Saldo Awal',
            'In',
            'Out',
            'Stock Akhir',
            'Notes'
        ]);

        // Data rows
        foreach ($stockReports as $index => $report) {
            fputcsv($file, [
                $index + 1,
                $report['date']->format('d/m/Y'),
                $report['document_name'],
                $this->getTransactionTypeLabel($report['transaction_type']),
                $report['item_code'],
                $report['item_name'],
                $report['unit'],
                $report['saldo_awal'],
                $report['in'],
                $report['out'],
                $report['stock'],
                $report['notes']
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    // Helper method untuk label transaction type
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

    // Tambahkan method ini di StockReportController
private function getTransactionTypeBadge($type)
{
    $badges = [
        'opening_balance' => 'bg-secondary',
        'purchase' => 'bg-success',
        'usage' => 'bg-danger',
        'adjustment' => 'bg-warning text-dark'
    ];
    
    return $badges[$type] ?? 'bg-info';
}
}