<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequest;
use App\Models\MaterialRequestItem;
use App\Models\JobOrder;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MaterialRequestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 10); // Default 10 baris

        $materialRequests = MaterialRequest::with(['jobOrder', 'technician', 'approver', 'items.item.unit'])
            ->withCount('items')
            ->when($search, function($query) use ($search) {
                return $query->search($search);
            })
            ->when($status, function($query) use ($status) {
                return $query->status($status);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString(); // Pertahankan parameter filter

        return view('material-requests.index', compact('materialRequests', 'search', 'status', 'perPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_order_id' => 'required|exists:job_orders,id',
            'technician_id' => 'required|exists:users,id',
            'purpose' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity_requested' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $materialRequest = MaterialRequest::create([
                'request_number' => MaterialRequest::generateRequestNumber(),
                'job_order_id' => $validated['job_order_id'],
                'technician_id' => $validated['technician_id'],
                'purpose' => $validated['purpose'],
                'status' => 'pending'
            ]);

            foreach ($validated['items'] as $itemData) {
                MaterialRequestItem::create([
                    'material_request_id' => $materialRequest->id,
                    'item_id' => $itemData['item_id'],
                    'quantity_requested' => $itemData['quantity_requested'],
                    'quantity_approved' => null,
                    'quantity_issued' => 0,
                    'notes' => $itemData['notes'] ?? null
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Material Request created successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create material request. Please try again.'
            ], 500);
        }
    }

    public function show(MaterialRequest $materialRequest)
{
    $materialRequest->load([
        'jobOrder', 
        'technician', 
        'approver', 
        'items.item.unit',
        'items.item.category'
    ]);

    // Debug: log the data being sent
    \Log::info('Material Request Show Response', [
        'id' => $materialRequest->id,
        'request_number' => $materialRequest->request_number,
        'has_job_order' => !is_null($materialRequest->jobOrder),
        'has_technician' => !is_null($materialRequest->technician),
        'items_count' => $materialRequest->items->count()
    ]);

    return response()->json([
        'materialRequest' => $materialRequest,
        'items_count' => $materialRequest->items->count(),
        'total_requested' => $materialRequest->total_items,
        'total_approved' => $materialRequest->total_approved
    ]);
}
    public function update(Request $request, MaterialRequest $materialRequest)
    {
        // Only allow update if status is pending
        if ($materialRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot update material request that is not in pending status.'
            ], 422);
        }

        $validated = $request->validate([
            'job_order_id' => 'required|exists:job_orders,id',
            'technician_id' => 'required|exists:users,id',
            'purpose' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity_requested' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $materialRequest->update([
                'job_order_id' => $validated['job_order_id'],
                'technician_id' => $validated['technician_id'],
                'purpose' => $validated['purpose']
            ]);

            // Delete existing items and create new ones
            $materialRequest->items()->delete();

            foreach ($validated['items'] as $itemData) {
                MaterialRequestItem::create([
                    'material_request_id' => $materialRequest->id,
                    'item_id' => $itemData['item_id'],
                    'quantity_requested' => $itemData['quantity_requested'],
                    'quantity_approved' => null,
                    'quantity_issued' => 0,
                    'notes' => $itemData['notes'] ?? null
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Material Request updated successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update material request. Please try again.'
            ], 500);
        }
    }

    public function destroy(MaterialRequest $materialRequest)
{
    try {
        DB::beginTransaction();

        /* Only allow delete if status is pending
        if ($materialRequest->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete material request that is not in pending status.'
            ], 422);
        }*/

        // **TAMBAHKAN: Hapus stock transactions yang terkait jika ada**
        if ($materialRequest->status === 'approved') {
            foreach ($materialRequest->items as $item) {
                if ($item->quantity_approved > 0) {
                    \App\Models\ItemStock::where('item_id', $item->item_id)
                        ->where('type', 'usage')
                        ->where('notes', 'like', "%Material Request: {$materialRequest->request_number}%")
                        ->delete();
                }
            }
        }

        $materialRequest->items()->delete();
        $materialRequest->delete();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Material Request deleted successfully.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error deleting material request: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete material request. Please try again.'
        ], 500);
    }
}

   public function approve(Request $request, MaterialRequest $materialRequest)
{
    if (!$materialRequest->canBeApproved()) {
        return response()->json([
            'success' => false,
            'message' => 'Material request cannot be approved in its current status.'
        ], 422);
    }

    $validated = $request->validate([
        'approved_quantities' => 'required|array',
        'approved_quantities.*' => 'nullable|integer|min:0'
    ]);

    try {
        DB::beginTransaction();

        // Update approved quantities
        foreach ($materialRequest->items as $item) {
            $approvedQuantity = $validated['approved_quantities'][$item->id] ?? null;
            
            if ($approvedQuantity !== null) {
                $item->update([
                    'quantity_approved' => $approvedQuantity
                ]);

                // **BUAT STOCK TRANSACTION UNTUK SETIAP ITEM YANG DIAPPROVE**
                if ($approvedQuantity > 0) {
                    \App\Models\ItemStock::create([
                        'item_id' => $item->item_id,
                        'quantity' => -$approvedQuantity, // NEGATIVE untuk usage
                        'type' => 'usage',
                        'document_number' => \App\Models\ItemStock::generateDocumentNumber('usage'),
                        'date' => now(),
                        'notes' => "Material Request: {$materialRequest->request_number} - {$materialRequest->purpose}",
                        'created_by' => auth()->id(),
                    ]);
                }
            }
        }

        // Update material request status
        $materialRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Material Request approved successfully and stock has been updated.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error approving material request: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to approve material request. Please try again.'
        ], 500);
    }
}

    public function reject(Request $request, MaterialRequest $materialRequest)
{
    if (!$materialRequest->canBeRejected()) {
        return response()->json([
            'success' => false,
            'message' => 'Material request cannot be rejected in its current status.'
        ], 422);
    }

    $validated = $request->validate([
        'rejection_reason' => 'required|string|max:500'
    ]);

    try {
        DB::beginTransaction();

        // **TAMBAHKAN: Rollback stock transactions jika sebelumnya sudah diapprove**
        if ($materialRequest->status === 'approved') {
            foreach ($materialRequest->items as $item) {
                if ($item->quantity_approved > 0) {
                    // Hapus stock transactions yang terkait dengan material request ini
                    \App\Models\ItemStock::where('item_id', $item->item_id)
                        ->where('type', 'usage')
                        ->where('notes', 'like', "%Material Request: {$materialRequest->request_number}%")
                        ->delete();
                }
            }
        }

        $materialRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Material Request rejected successfully.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error rejecting material request: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to reject material request. Please try again.'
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

// Get items dengan filter yang benar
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

        $items = Item::with(['unit', 'category'])
            ->where('is_active', true)
            ->where('is_tool', false)
            ->get(['id', 'code', 'name', 'unit_id', 'category_id', 'is_tool']);

        $technicians = User::where('role', 'technician')
            ->where('is_active', true)
            ->get(['id', 'full_name', 'username']);

        return response()->json([
            'success' => true,
            'jobOrders' => $jobOrders,
            'technicians' => $technicians,
            'items' => $items
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in getFormData: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to load form data: ' . $e->getMessage()
        ], 500);
    }
}
}