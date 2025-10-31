<?php
namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemStock;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemStockController extends Controller
{
    public function index(Request $request)
{
    $search    = $request->get('search');
    $type      = $request->get('type');
    $itemId    = $request->get('item_id');
    $startDate = $request->get('start_date');
    $endDate   = $request->get('end_date');
    $perPage   = $request->get('per_page', 5); // Default 5 baris

    $stockTransactions = ItemStock::with(['item.unit', 'item.category', 'creator'])
        ->when($search, function ($query) use ($search) {
            return $query->search($search);
        })
        ->when($type, function ($query) use ($type) {
            return $query->type($type);
        })
        ->when($itemId, function ($query) use ($itemId) {
            return $query->itemId($itemId);
        })
        ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
            return $query->dateRange($startDate, $endDate);
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString(); // Pertahankan parameter filter

    $items        = Item::where('is_active', true)->get(['id', 'code', 'name']);
    $stockSummary = $this->getStockSummary();

    return view('stock.index', compact(
        'stockTransactions',
        'search',
        'type',
        'itemId',
        'startDate',
        'endDate',
        'items',
        'stockSummary',
        'perPage'
    ));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id'         => 'required|exists:items,id',
            'quantity'        => 'required|integer',
            'type'            => 'required|string|in:opening_balance,purchase,usage,adjustment',
            'document_number' => 'nullable|string|max:255',
            'date'            => 'required|date',
            'notes'           => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Generate document number if not provided
            if (empty($validated['document_number'])) {
                $validated['document_number'] = ItemStock::generateDocumentNumber($validated['type']);
            }

            $validated['created_by'] = auth()->id();

            $stockTransaction = ItemStock::create($validated);

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Stock transaction created successfully.',
                'transaction' => $stockTransaction->load(['item.unit', 'creator']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create stock transaction. Please try again.',
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            \Log::info('=== DEBUG SHOW METHOD START ===');
            \Log::info('Transaction ID from route: ' . $id);

            // Manual find instead of route model binding
            $itemStock = ItemStock::with(['item.unit', 'item.category', 'creator'])->find($id);

            if (! $itemStock) {
                \Log::warning('Transaction not found for ID: ' . $id);
                return response()->json([
                    'success' => false,
                    'message' => 'Stock transaction not found.',
                ], 404);
            }

            \Log::info('Transaction found:', ['id' => $itemStock->id, 'document_number' => $itemStock->document_number]);
            \Log::info('Item: ' . ($itemStock->item ? $itemStock->item->name : 'null'));
            \Log::info('Creator: ' . ($itemStock->creator ? $itemStock->creator->name : 'null'));

            // Format dates dengan null safety
            $formattedDate      = $itemStock->date ? $itemStock->date->format('d/m/Y') : '-';
            $formattedCreatedAt = $itemStock->created_at ? $itemStock->created_at->format('d/m/Y H:i:s') : '-';

            return response()->json([
                'success'          => true,
                'stockTransaction' => [
                    'id'              => $itemStock->id,
                    'item_id'         => $itemStock->item_id,
                    'quantity'        => $itemStock->quantity,
                    'type'            => $itemStock->type,
                    'document_number' => $itemStock->document_number,
                    'date'            => $formattedDate,
                    'notes'           => $itemStock->notes,
                    'created_by'      => $itemStock->created_by,
                    'created_at'      => $formattedCreatedAt,
                    'is_in'           => $itemStock->quantity > 0,

                    'item'            => $itemStock->item ? [
                        'id'            => $itemStock->item->id,
                        'code'          => $itemStock->item->code,
                        'name'          => $itemStock->item->name,
                        'current_stock' => $itemStock->item->current_stock,
                        'min_stock'     => $itemStock->item->min_stock,
                        'unit'          => $itemStock->item->unit ? [
                            'id'           => $itemStock->item->unit->id,
                            'name'         => $itemStock->item->unit->name,
                            'abbreviation' => $itemStock->item->unit->abbreviation,
                        ] : null,
                        'category'      => $itemStock->item->category ? [
                            'id'   => $itemStock->item->category->id,
                            'name' => $itemStock->item->category->name,
                        ] : null,
                    ] : null,

                    'creator'         => $itemStock->creator ? [
                        'id'        => $itemStock->creator->id,
                        'full_name' => $itemStock->creator->full_name,
                        'email'     => $itemStock->creator->email,
                    ] : null,
                ],
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in show method: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load transaction details: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, ItemStock $itemStock)
    {
        $validated = $request->validate([
            'item_id'         => 'required|exists:items,id',
            'quantity'        => 'required|integer',
            'type'            => 'required|string|in:opening_balance,purchase,usage,adjustment',
            'document_number' => 'nullable|string|max:255',
            'date'            => 'required|date',
            'notes'           => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $itemStock->update($validated);

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Stock transaction updated successfully.',
                'transaction' => $itemStock->load(['item.unit', 'creator']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update stock transaction. Please try again.',
            ], 500);
        }
    }

    public function destroy(ItemStock $itemStock)
    {
        try {
            DB::beginTransaction();

            $itemStock->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Stock transaction deleted successfully.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete stock transaction. Please try again.',
            ], 500);
        }
    }

    // Get current stock for all items
    public function getCurrentStock()
    {
        $items = Item::with(['unit', 'category'])
            ->where('is_active', true)
            ->get();

        $stockData = [];

        foreach ($items as $item) {
            $stockData[] = [
                'item'               => $item,
                'current_stock'      => $item->current_stock,
                'is_below_min_stock' => $item->is_below_min_stock,
            ];
        }

        return response()->json([
            'success'    => true,
            'stock_data' => $stockData,
        ]);
    }

    public function getItemStockMovement($id)
    {
        try {
            \Log::info('=== DEBUG STOCK MOVEMENT START ===');
            \Log::info('Item ID from route: ' . $id);

            // Manual find instead of route model binding
            $item = Item::with(['unit', 'category'])->find($id);

            if (! $item) {
                \Log::warning('Item not found for ID: ' . $id);
                return response()->json([
                    'success' => false,
                    'message' => 'Item not found.',
                ], 404);
            }

            \Log::info('Item found:', ['id' => $item->id, 'name' => $item->name]);

            // Get stock transactions
            $stockTransactions = ItemStock::with(['creator'])
                ->where('item_id', $item->id)
                ->orderBy('date', 'desc')
                ->orderBy('created_at', 'desc')
                ->limit(50)
                ->get();

            \Log::info('Transactions found:', ['count' => $stockTransactions->count()]);

            $currentStock    = $item->current_stock;
            $isBelowMinStock = $currentStock < $item->min_stock;

            // Format transactions untuk response
            $formattedTransactions = $stockTransactions->map(function ($transaction) {
                return [
                    'id'               => $transaction->id,
                    'date'             => $transaction->date ? $transaction->date->format('d/m/Y') : '-',
                    'document_number'  => $transaction->document_number,
                    'type'             => $transaction->type,
                    'quantity'         => $transaction->quantity,
                    'is_in'            => $transaction->quantity > 0,
                    'notes'            => $transaction->notes,
                    'creator'          => $transaction->creator ? [
                        'full_name' => $transaction->creator->full_name,
                    ] : null,
                    'type_badge_class' => $this->getTypeBadgeClass($transaction->type),
                    'type_label'       => $this->getTypeLabel($transaction->type),
                ];
            });

            return response()->json([
                'success'            => true,
                'item'               => [
                    'id'            => $item->id,
                    'code'          => $item->code,
                    'name'          => $item->name,
                    'current_stock' => $currentStock,
                    'min_stock'     => $item->min_stock,
                    'unit'          => $item->unit ? [
                        'id'           => $item->unit->id,
                        'name'         => $item->unit->name,
                        'abbreviation' => $item->unit->abbreviation,
                    ] : null,
                    'category'      => $item->category ? [
                        'id'   => $item->category->id,
                        'name' => $item->category->name,
                    ] : null,
                ],
                'current_stock'      => $currentStock,
                'transactions'       => $formattedTransactions,
                'min_stock'          => $item->min_stock,
                'is_below_min_stock' => $isBelowMinStock,
                'transactions_count' => $stockTransactions->count(),
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in getItemStockMovement: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load stock movement: ' . $e->getMessage(),
            ], 500);
        }
    }

// Tambahkan helper methods di controller
    private function getTypeBadgeClass($type)
    {
        switch ($type) {
            case 'opening_balance':
                return 'bg-secondary';
            case 'purchase':
                return 'bg-success';
            case 'usage':
                return 'bg-danger';
            case 'adjustment':
                return 'bg-warning text-dark';
            default:
                return 'bg-secondary';
        }
    }

    private function getTypeLabel($type)
    {
        switch ($type) {
            case 'opening_balance':
                return 'Opening Balance';
            case 'purchase':
                return 'Purchase';
            case 'usage':
                return 'Usage';
            case 'adjustment':
                return 'Adjustment';
            default:
                return $type;
        }
    }

    public function getLowStock()
    {
        try {
            $lowStockItems = Item::with(['unit', 'category'])
                ->where('is_active', true)
                ->get()
                ->filter(function ($item) {
                    // Pastikan current_stock dan min_stock ada dan numeric
                    $currentStock = $item->current_stock ?? 0;
                    $minStock     = $item->min_stock ?? 0;
                    return $currentStock < $minStock;
                })
                ->map(function ($item) {
                    // Pastikan semua data numeric dan ada nilai default
                    $currentStock = $item->current_stock ?? 0;
                    $minStock     = $item->min_stock ?? 0;
                    $difference   = $currentStock - $minStock;

                    return [
                        'id'            => $item->id,
                        'code'          => $item->code ?? '-',
                        'name'          => $item->name ?? '-',
                        'current_stock' => $currentStock,
                        'min_stock'     => $minStock,
                        'difference'    => $difference, // Kirim selisih yang sudah dihitung
                        'unit'          => $item->unit ? [
                            'id'           => $item->unit->id,
                            'name'         => $item->unit->name,
                            'abbreviation' => $item->unit->abbreviation,
                        ] : null,
                        'category'      => $item->category ? [
                            'id'   => $item->category->id,
                            'name' => $item->category->name,
                        ] : null,
                    ];
                })
                ->values();

            return response()->json([
                'success'         => true,
                'low_stock_items' => $lowStockItems,
                'count'           => $lowStockItems->count(),
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in getLowStock: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load low stock items: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Get stock summary for dashboard
    private function getStockSummary()
    {
        $totalItems    = Item::where('is_active', true)->count();
        $lowStockItems = Item::where('is_active', true)->get()->filter(function ($item) {
            return $item->is_below_min_stock;
        })->count();

        $todayTransactions     = ItemStock::whereDate('created_at', today())->count();
        $thisMonthTransactions = ItemStock::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            'total_items'             => $totalItems,
            'low_stock_items'         => $lowStockItems,
            'today_transactions'      => $todayTransactions,
            'this_month_transactions' => $thisMonthTransactions,
        ];
    }

    // ItemStockController.php - method getItems()
    public function getItems()
    {
        try {
            \Log::info('Accessing getItems route');

            $items = Item::with(['unit', 'category'])
                ->where('is_active', true)
                ->orderBy('code')
                ->get()
                ->map(function ($item) {
                    return [
                        'id'            => $item->id,
                        'code'          => $item->code,
                        'name'          => $item->name,
                        'unit'          => $item->unit ? [
                            'id'           => $item->unit->id,
                            'name'         => $item->unit->name,
                            'abbreviation' => $item->unit->abbreviation,
                        ] : null,
                        'category'      => $item->category ? [
                            'id'   => $item->category->id,
                            'name' => $item->category->name,
                        ] : null,
                        'min_stock'     => $item->min_stock,
                        'current_stock' => $item->current_stock,
                    ];
                });

            \Log::info('Items loaded successfully', ['count' => $items->count()]);

            return response()->json([
                'success' => true,
                'items'   => $items,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to load items: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load items: ' . $e->getMessage(),
            ], 500);
        }
    }
    // Quick stock adjustment
    public function quickAdjustment(Request $request)
    {
        $validated = $request->validate([
            'item_id'         => 'required|exists:items,id',
            'adjustment_type' => 'required|in:increase,decrease',
            'quantity'        => 'required|integer|min:1',
            'reason'          => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $quantity = $validated['adjustment_type'] === 'increase' ?
            $validated['quantity'] : -$validated['quantity'];

            $stockTransaction = ItemStock::create([
                'item_id'         => $validated['item_id'],
                'quantity'        => $quantity,
                'type'            => 'adjustment',
                'document_number' => ItemStock::generateDocumentNumber('adjustment'),
                'date'            => now(),
                'notes'           => $validated['reason'],
                'created_by'      => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Stock adjustment completed successfully.',
                'transaction' => $stockTransaction->load(['item.unit', 'creator']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to adjust stock. Please try again.',
            ], 500);
        }
    }

 // Di dalam class ItemStockController - tambahkan method ini

/**
 * Export dengan filter tanggal
 */
public function exportWithFilters(Request $request, $format)
{
    try {
        // Get filter parameters
        $search = $request->get('search');
        $type = $request->get('type');
        $itemId = $request->get('item_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Apply filters
        $query = ItemStock::with(['item.unit', 'item.category', 'creator'])
            ->when($search, function ($query) use ($search) {
                return $query->search($search);
            })
            ->when($type, function ($query) use ($type) {
                return $query->type($type);
            })
            ->when($itemId, function ($query) use ($itemId) {
                return $query->itemId($itemId);
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->dateRange($startDate, $endDate);
            })
            ->latest();

        $stockTransactions = $query->get();
        $filters = $request->only(['search', 'type', 'item_id', 'start_date', 'end_date']);

        switch ($format) {
            case 'pdf':
                return $this->exportPDF($stockTransactions, $filters);
            case 'excel':
                return $this->exportExcel($stockTransactions, $filters);
            case 'csv':
            default:
                return $this->exportCSV($stockTransactions, $filters);
        }

    } catch (\Exception $e) {
        \Log::error('Export error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Export failed: ' . $e->getMessage(),
        ], 500);
    }
}

/**
 * Export PDF dengan data yang sudah difilter
 */
private function exportPDF($stockTransactions, $filters)
{
    try {
        // Render view dengan template baru yang diperbaiki
        $html = view('stock.export-pdf', compact('stockTransactions', 'filters'))->render();

        // Setup Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultFont', 'Arial');
        $options->set('defaultPaperSize', 'A4');
        $options->set('isLandscape', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $fileName = 'stock-report-' . date('Y-m-d-H-i-s') . '.pdf';

        return $dompdf->stream($fileName);

    } catch (\Exception $e) {
        \Log::error('PDF export error: ' . $e->getMessage());
        throw $e;
    }
}

/**
 * Export Excel dengan data yang sudah difilter
 */
private function exportExcel($stockTransactions, $filters)
{
    try {
        $fileName = 'stock-report-' . date('Y-m-d-H-i-s') . '.xls';

        $headers = [
            'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($stockTransactions, $filters) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");

            // Header dengan styling
            fwrite($file, "STOCK TRANSACTIONS REPORT\t\t\t\t\t\t\t\t\t\n");
            fwrite($file, "Generated on: " . date('d/m/Y H:i:s') . "\t\t\t\t\t\t\t\t\t\n");
            
            // Tampilkan filter yang digunakan
            if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
                fwrite($file, "Date Range: " . $filters['start_date'] . " to " . $filters['end_date'] . "\t\t\t\t\t\t\t\t\t\n");
            }
            
            fwrite($file, "Total Records: " . $stockTransactions->count() . "\t\t\t\t\t\t\t\t\t\n");
            fwrite($file, "\n");

            // Headers - TANPA created_by dan notes
            $headers = [
                'No',
                'Transaction Date',
                'Document Number',
                'Item Code',
                'Item Name', 
                'Category',
                'Transaction Type',
                'Quantity',
                'Unit',
                'Stock Change',
                'Current Stock',
                'Min Stock',
                'Status'
            ];

            fwrite($file, implode("\t", $headers) . "\n");

            // Data rows
            foreach ($stockTransactions as $index => $transaction) {
                $quantity = $transaction->quantity;
                $isIn = $quantity > 0;
                $currentStock = $transaction->item->current_stock ?? 0;
                $minStock = $transaction->item->min_stock ?? 0;
                $isLowStock = $currentStock < $minStock;
                
                $typeLabel = $this->getExportTypeLabel($transaction->type);
                $status = $isLowStock ? 'LOW STOCK' : 'NORMAL';

                $row = [
                    $index + 1,
                    $transaction->date ? $transaction->date->format('d/m/Y') : '-',
                    $transaction->document_number ?? '-',
                    $transaction->item->code ?? '-',
                    $transaction->item->name ?? '-',
                    $transaction->item->category->name ?? '-',
                    $typeLabel,
                    abs($quantity),
                    $transaction->item->unit->abbreviation ?? 'unit',
                    $isIn ? "+{$quantity}" : "{$quantity}",
                    $currentStock,
                    $minStock,
                    $status
                ];

                // Escape tabs dan newlines
                $row = array_map(function ($value) {
                    return str_replace(["\t", "\n", "\r"], [' ', ' ', ' '], $value);
                }, $row);

                fwrite($file, implode("\t", $row) . "\n");
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);

    } catch (\Exception $e) {
        \Log::error('Excel export error: ' . $e->getMessage());
        throw $e;
    }
}

/**
 * Export CSV dengan data yang sudah difilter
 */
private function exportCSV($stockTransactions, $filters)
{
    try {
        $fileName = 'stock-report-' . date('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check-0',
            'Expires'             => '0',
        ];

        $callback = function () use ($stockTransactions, $filters) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");

            // Header info
            fputcsv($file, ['STOCK TRANSACTIONS REPORT']);
            fputcsv($file, ['Generated on:', date('d/m/Y H:i:s')]);
            
            // Tampilkan filter tanggal
            if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
                fputcsv($file, ['Date Range:', $filters['start_date'] . ' to ' . $filters['end_date']]);
            }
            
            fputcsv($file, ['Total Records:', $stockTransactions->count()]);
            fputcsv($file, []); // Empty line

            // Headers - TANPA created_by dan notes
            fputcsv($file, [
                'No',
                'Transaction Date',
                'Document Number',
                'Item Code',
                'Item Name',
                'Category',
                'Transaction Type',
                'Quantity',
                'Unit',
                'Stock Change',
                'Current Stock',
                'Min Stock',
                'Stock Status'
            ]);

            // Data rows
            foreach ($stockTransactions as $index => $transaction) {
                $quantity = $transaction->quantity;
                $isIn = $quantity > 0;
                $currentStock = $transaction->item->current_stock ?? 0;
                $minStock = $transaction->item->min_stock ?? 0;
                $isLowStock = $currentStock < $minStock;
                $status = $isLowStock ? 'LOW STOCK' : 'NORMAL';

                fputcsv($file, [
                    $index + 1,
                    $transaction->date ? $transaction->date->format('d/m/Y') : '-',
                    $transaction->document_number ?? '-',
                    $transaction->item->code ?? '-',
                    $transaction->item->name ?? '-',
                    $transaction->item->category->name ?? '-',
                    $this->getExportTypeLabel($transaction->type),
                    abs($quantity),
                    $transaction->item->unit->abbreviation ?? 'unit',
                    $isIn ? "+{$quantity}" : "{$quantity}",
                    $currentStock,
                    $minStock,
                    $status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);

    } catch (\Exception $e) {
        \Log::error('CSV export error: ' . $e->getMessage());
        throw $e;
    }
}

    private function getExportTypeLabel($type)
    {
        $types = [
            'opening_balance' => 'Opening Balance',
            'purchase'        => 'Purchase',
            'usage'           => 'Usage',
            'adjustment'      => 'Adjustment',
        ];
        return $types[$type] ?? $type;
    }
}