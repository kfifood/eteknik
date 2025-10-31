<?php

namespace App\Http\Controllers;

use App\Models\ToolLoan;
use App\Models\ToolLoanItem;
use App\Models\JobOrder;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ToolLoanController extends Controller
{
    public function index(Request $request)
{
    $search = $request->get('search');
    $status = $request->get('status');
    $perPage = $request->get('per_page', 5);

    $toolLoans = ToolLoan::with([
            'jobOrder', 
            'technician', 
            'approver', 
            'returnedBy',
            'items.item.unit',
            'items.returnedByUser' // PASTIKAN INI DILOAD
        ])
        ->withCount('items')
        // TAMBAHKAN UNTUK PASTIKAN DATA TERUPDATE
        ->addSelect([
            'last_return_date' => ToolLoanItem::select('returned_at')
                ->whereColumn('tool_loan_id', 'tool_loans.id')
                ->whereNotNull('returned_at')
                ->orderByDesc('returned_at')
                ->limit(1)
        ])
        ->when($search, function($query) use ($search) {
            return $query->search($search);
        })
        ->when($status, function($query) use ($status) {
            return $query->status($status);
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    return view('tool-loans.index', compact('toolLoans', 'search', 'status', 'perPage'));
}
   public function store(Request $request)
{
   \Log::info('Tool Loan Store Request:', $request->all());
    
    $validated = $request->validate([
        'technician_id' => 'required|exists:users,id',
        'job_order_id' => 'nullable|exists:job_orders,id',
        'purpose' => 'nullable|string|max:255',        // changed from required to nullable
        'location' => 'nullable|string|max:255',       // changed from required to nullable
        'origin' => 'nullable|string|max:255',         // changed from required to nullable
        'loan_date' => 'required|date',
        'expected_return_date' => 'required|date|after_or_equal:loan_date',
        'items' => 'required|array|min:1',
        'items.*.item_id' => 'required|exists:items,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.notes' => 'nullable|string'
    ]);
    try {
        DB::beginTransaction();

        // **PERBAIKAN: Handle job_order_id yang mungkin tidak ada di request**
        $jobOrderId = isset($validated['job_order_id']) ? $validated['job_order_id'] : null;

        $toolLoan = ToolLoan::create([
            'loan_number' => ToolLoan::generateLoanNumber(),
            'technician_id' => $validated['technician_id'],
            'job_order_id' => $jobOrderId,
            'purpose' => $validated['purpose'],
            'location' => $validated['location'],
            'origin' => $validated['origin'],
            'loan_date' => $validated['loan_date'],
            'expected_return_date' => $validated['expected_return_date'],
            'status' => 'pending'
        ]);

        foreach ($validated['items'] as $itemData) {
            ToolLoanItem::create([
                'tool_loan_id' => $toolLoan->id,
                'item_id' => $itemData['item_id'],
                'quantity' => $itemData['quantity'],
                'notes' => $itemData['notes'] ?? null
            ]);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Tool Loan created successfully.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error creating tool loan: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to create tool loan. Error: ' . $e->getMessage()
        ], 500);
    }
}

    public function show(ToolLoan $toolLoan)
{
    $toolLoan->load([
        'jobOrder', 
        'technician', 
        'approver', 
        'items.item.unit',
        'items.item.category',
        'items.returnedByUser' // LOAD returnedByUser untuk per alat
    ]);

    // Ambil semua technician yang mengembalikan (dari tool_loans.returned_by)
    $returnedTechnicians = [];
    if ($toolLoan->returned_by) {
        $technicianIds = explode(',', $toolLoan->returned_by);
        $returnedTechnicians = User::whereIn('id', $technicianIds)->get(['id', 'full_name']);
    }

    return response()->json([
        'toolLoan' => $toolLoan,
        'items_count' => $toolLoan->items->count(),
        'total_items' => $toolLoan->items->sum('quantity'),
        'is_overdue' => $toolLoan->is_overdue,
        'returned_technicians' => $returnedTechnicians, // KIRIM SEMUA TECHNICIANS
        'status_badge_class' => $toolLoan->getStatusBadgeClass(),
        'status_options' => ToolLoan::getStatusOptions()
    ]);
}

    public function update(Request $request, ToolLoan $toolLoan)
    {
        // Only allow update if status is pending
        if ($toolLoan->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot update tool loan that is not in pending status.'
            ], 422);
        }

        $validated = $request->validate([
        'technician_id' => 'required|exists:users,id',
        'job_order_id' => 'nullable|exists:job_orders,id',
        'purpose' => 'nullable|string|max:255',        // changed from required to nullable
        'location' => 'nullable|string|max:255',       // changed from required to nullable
        'origin' => 'nullable|string|max:255',         // changed from required to nullable
        'loan_date' => 'required|date',
        'expected_return_date' => 'required|date|after_or_equal:loan_date',
        'items' => 'required|array|min:1',
        'items.*.item_id' => 'required|exists:items,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.notes' => 'nullable|string'
    ]);
        try {
            DB::beginTransaction();

            $toolLoan->update([
                'technician_id' => $validated['technician_id'],
                'job_order_id' => $validated['job_order_id'],
                'purpose' => $validated['purpose'],
                'location' => $validated['location'],
                'origin' => $validated['origin'],
                'loan_date' => $validated['loan_date'],
                'expected_return_date' => $validated['expected_return_date']
            ]);

            // Delete existing items and create new ones
            $toolLoan->items()->delete();

            foreach ($validated['items'] as $itemData) {
                ToolLoanItem::create([
                    'tool_loan_id' => $toolLoan->id,
                    'item_id' => $itemData['item_id'],
                    'quantity' => $itemData['quantity'],
                    'notes' => $itemData['notes'] ?? null
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tool Loan updated successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update tool loan. Please try again.'
            ], 500);
        }
    }

    public function destroy(ToolLoan $toolLoan)
{
    try {
        DB::beginTransaction();

        // Only allow delete if status is pending
        if ($toolLoan->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete tool loan that is not in pending status.'
            ], 422);
        }

        // **TAMBAHKAN: Hapus stock transactions yang terkait jika ada**
        if ($toolLoan->status === 'approved' || $toolLoan->status === 'on_loan') {
            foreach ($toolLoan->items as $item) {
                \App\Models\ItemStock::where('item_id', $item->item_id)
                    ->where(function($query) use ($toolLoan) {
                        $query->where('notes', 'like', "%Tool Loan: {$toolLoan->loan_number}%")
                              ->orWhere('notes', 'like', "%Tool Loan Return: {$toolLoan->loan_number}%");
                    })
                    ->delete();
            }
        }

        $toolLoan->items()->delete();
        $toolLoan->delete();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Tool Loan deleted successfully.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error deleting tool loan: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete tool loan. Please try again.'
        ], 500);
    }
}

    public function approve(Request $request, ToolLoan $toolLoan)
{
    if (!$toolLoan->canBeApproved()) {
        return response()->json([
            'success' => false,
            'message' => 'Tool loan cannot be approved in its current status.'
        ], 422);
    }

    try {
        DB::beginTransaction();

        // **PERUBAHAN: Langsung update status ke 'on_loan' dan buat stock transaction**
        foreach ($toolLoan->items as $item) {
            \App\Models\ItemStock::create([
                'item_id' => $item->item_id,
                'quantity' => -$item->quantity, // Negative untuk usage
                'type' => 'usage',
                'document_number' => \App\Models\ItemStock::generateDocumentNumber('usage'),
                'date' => now(),
                'notes' => "Tool Loan: {$toolLoan->loan_number} - {$toolLoan->purpose} | Status: On Loan",
                'created_by' => auth()->id(),
            ]);
        }

        // **PERUBAHAN: Langsung set status ke 'on_loan' bukan 'approved'**
        $toolLoan->update([
            'status' => 'on_loan', // Langsung ke on_loan
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Tool Loan approved and marked as on loan successfully. Stock has been updated.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error approving tool loan: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to approve tool loan. Please try again.'
        ], 500);
    }
}

    public function reject(Request $request, ToolLoan $toolLoan)
{
    if (!$toolLoan->canBeRejected()) {
        return response()->json([
            'success' => false,
            'message' => 'Tool loan cannot be rejected in its current status.'
        ], 422);
    }

    $validated = $request->validate([
        'rejection_reason' => 'required|string|max:500'
    ]);

    try {
        DB::beginTransaction();

        // **TAMBAHKAN: Rollback stock transactions jika sebelumnya sudah diapprove**
        if ($toolLoan->status === 'approved' || $toolLoan->status === 'on_loan') {
            foreach ($toolLoan->items as $item) {
                // Hapus stock transactions yang terkait dengan tool loan ini
                \App\Models\ItemStock::where('item_id', $item->item_id)
                    ->where(function($query) use ($toolLoan) {
                        $query->where('notes', 'like', "%Tool Loan: {$toolLoan->loan_number}%")
                              ->orWhere('notes', 'like', "%Tool Loan Return: {$toolLoan->loan_number}%");
                    })
                    ->delete();
            }
        }

        $toolLoan->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Tool Loan rejected successfully and stock transactions have been rolled back.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error rejecting tool loan: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to reject tool loan. Please try again.'
        ], 500);
    }
}

    public function markAsOnLoan(Request $request, ToolLoan $toolLoan)
{
    if (!$toolLoan->canBeOnLoan()) {
        return response()->json([
            'success' => false,
            'message' => 'Tool loan cannot be marked as on loan in its current status.'
        ], 422);
    }

    try {
        DB::beginTransaction();

        // **TAMBAHKAN: Update stock transactions untuk status on_loan**
        foreach ($toolLoan->items as $item) {
            // Cari transaksi stock yang terkait dengan tool loan ini
            $stockTransaction = \App\Models\ItemStock::where('item_id', $item->item_id)
                ->where('type', 'usage')
                ->where('notes', 'like', "%Tool Loan: {$toolLoan->loan_number}%")
                ->latest()
                ->first();

            if ($stockTransaction) {
                // Update notes untuk menandakan status on_loan
                $stockTransaction->update([
                    'notes' => "Tool Loan: {$toolLoan->loan_number} - {$toolLoan->purpose} | Status: On Loan"
                ]);
            } else {
                // Buat transaksi baru jika tidak ditemukan
                \App\Models\ItemStock::create([
                    'item_id' => $item->item_id,
                    'quantity' => -$item->quantity,
                    'type' => 'usage',
                    'document_number' => \App\Models\ItemStock::generateDocumentNumber('usage'),
                    'date' => now(),
                    'notes' => "Tool Loan: {$toolLoan->loan_number} - {$toolLoan->purpose} | Status: On Loan",
                    'created_by' => auth()->id(),
                ]);
            }
        }

        $toolLoan->update([
            'status' => 'on_loan'
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Tool Loan marked as on loan successfully and stock transactions updated.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error marking tool loan as on loan: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to mark tool loan as on loan. Please try again.'
        ], 500);
    }
}

   // Di ToolLoanController - method return
public function return(Request $request, ToolLoan $toolLoan)
{
    if (!in_array($toolLoan->status, ['on_loan', 'partially_returned'])) {
        return response()->json([
            'success' => false,
            'message' => 'Tool loan cannot be returned in its current status.'
        ], 422);
    }

    $validated = $request->validate([
        'actual_return_date' => 'required|date',
        'returned_by' => 'required|exists:users,id',
        'returned_items' => 'required|array|min:1',
        'returned_items.*.id' => 'required|exists:tool_loan_items,id',
        'returned_items.*.returned' => 'sometimes|boolean',
        'returned_items.*.condition' => 'required_with:returned_items.*.returned|string|max:255'
    ]);

    try {
        DB::beginTransaction();

        $returnConditions = [];
        $newlyReturnedCount = 0;
        $hasReturnedItems = false;
        
        // Simpan technician yang mengembalikan
        $returnedTechnicians = $toolLoan->returned_by ? explode(',', $toolLoan->returned_by) : [];
        $currentTechnician = User::find($validated['returned_by']);
        
        if (!in_array($currentTechnician->id, $returnedTechnicians)) {
            $returnedTechnicians[] = $currentTechnician->id;
        }

        // Process returned items
        foreach ($validated['returned_items'] as $returnedItem) {
            $toolLoanItem = ToolLoanItem::find($returnedItem['id']);
            
            if (isset($returnedItem['returned']) && $returnedItem['returned'] == '1') {
                $hasReturnedItems = true;
                
                // Skip jika sudah dikembalikan sebelumnya
                if ($toolLoanItem->returned) {
                    continue;
                }

                $newlyReturnedCount++;
                $conditionText = $this->getConditionText($returnedItem['condition']);
                $returnConditions[] = $toolLoanItem->item->name . ': ' . $conditionText;

                // Update item
                $toolLoanItem->update([
                    'returned' => true,
                    'returned_at' => $validated['actual_return_date'],
                    'return_condition' => $returnedItem['condition'],
                    'returned_by' => $validated['returned_by']
                ]);

                // Stock adjustment
                \App\Models\ItemStock::create([
                    'item_id' => $toolLoanItem->item_id,
                    'quantity' => $toolLoanItem->quantity,
                    'type' => 'adjustment',
                    'document_number' => 'RETURN-' . $toolLoan->loan_number . '-' . $newlyReturnedCount,
                    'date' => $validated['actual_return_date'],
                    'notes' => 'Pengembalian alat: ' . $conditionText . ' | Loan: ' . $toolLoan->loan_number,
                    'created_by' => auth()->id()
                ]);
            }
        }

        if (!$hasReturnedItems) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal satu alat untuk dikembalikan.'
            ], 422);
        }

        // Hitung total returned items setelah update
        $totalItems = $toolLoan->items()->count();
        $totalReturnedItems = $toolLoan->items()->where('returned', true)->count();
        
        $overallCondition = implode('; ', $returnConditions);
        
        // TENTUKAN STATUS BERDASARKAN KELENGKAPAN
        if ($totalReturnedItems === $totalItems) {
            // SEMUA alat sudah dikembalikan
            $lastReturnDate = $toolLoan->items()->whereNotNull('returned_at')->max('returned_at');
            
            $toolLoan->update([
                'actual_return_date' => $lastReturnDate ? date('Y-m-d', strtotime($lastReturnDate)) : $validated['actual_return_date'],
                'return_condition' => $overallCondition,
                'status' => 'returned', // PASTIKAN INI 'returned'
                'returned_by' => implode(',', $returnedTechnicians)
            ]);
            
            $message = 'Semua alat berhasil dikembalikan! Status: Lengkap.';
        } else {
            // SEBAGIAN alat dikembalikan
            $toolLoan->update([
                'return_condition' => $overallCondition,
                'status' => 'partially_returned',
                'returned_by' => implode(',', $returnedTechnicians)
            ]);
            
            $message = 'Sebagian alat berhasil dikembalikan! ' . $newlyReturnedCount . ' alat dikembalikan, ' . ($totalItems - $totalReturnedItems) . ' alat masih dipinjam.';
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error returning tool loan: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to return tool loan. Please try again.'
        ], 500);
    }
}

// Tambahkan method helper untuk condition text
private function getConditionText($condition)
{
    $conditions = [
        'good' => 'Baik',
        'minor_damage' => 'Kerusakan Ringan',
        'major_damage' => 'Kerusakan Berat',
        'needs_repair' => 'Perlu Perbaikan',
        'lost' => 'Hilang'
    ];
    
    return $conditions[$condition] ?? $condition;
}


 // Update getFormData untuk include technicians untuk return
    public function getFormData()
    {
        try {
            $jobOrders = JobOrder::where('status', '!=', 'completed')
                ->where('status', '!=', 'cancelled')
                ->get(['id', 'job_number', 'title', 'technician_id'])
                ->map(function($jobOrder) {
                    $ids = array_filter(explode(',', $jobOrder->technician_id));
                    $technicians = User::whereIn('id', $ids)->get(['id', 'full_name', 'username']);
                    return [
                        'id' => $jobOrder->id,
                        'job_number' => $jobOrder->job_number,
                        'title' => $jobOrder->title,
                        'technicians' => $technicians->map(function($tech) {
                            return [
                                'id' => $tech->id,
                                'full_name' => $tech->full_name,
                                'username' => $tech->username,
                            ];
                        }),
                    ];
                });

            $technicians = User::where('role', 'technician')
                ->where('is_active', true)
                ->get(['id', 'full_name', 'username']);

            $items = Item::with(['unit', 'category'])
                ->where('is_active', true)
                ->where('is_tool', true)
                ->get(['id', 'code', 'name', 'unit_id', 'category_id', 'is_tool']);

            return response()->json([
                'success' => true,
                'jobOrders' => $jobOrders,
                'technicians' => $technicians,
                'items' => $items
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load form data.'
            ], 500);
        }
    }

    // Get job order details including technician
    public function getJobOrderDetails(JobOrder $jobOrder)
    {
        try {
            $jobOrder->load('technician');
            
            return response()->json([
                'success' => true,
                'jobOrder' => $jobOrder
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load job order details.'
            ], 500);
        }
    }

    // Tambahkan method ini di ToolLoanController
public function getJobOrdersByTechnician($technicianId)
{
    try {
        $jobOrders = JobOrder::where('status', '!=', 'completed')
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($technicianId) {
                $query->where('technician_id', 'like', "%{$technicianId}%")
                      ->orWhere('technician_id', $technicianId);
            })
            ->get(['id', 'job_number', 'title', 'technician_id'])
            ->map(function($jobOrder) {
                return [
                    'id' => $jobOrder->id,
                    'job_number' => $jobOrder->job_number,
                    'title' => $jobOrder->title,
                    'technician_id' => $jobOrder->technician_id,
                ];
            });

        return response()->json([
            'success' => true,
            'jobOrders' => $jobOrders
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to load job orders.'
        ], 500);
    }
}
}