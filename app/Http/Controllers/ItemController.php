<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
     public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $type = $request->get('type');
        $perPage = $request->get('per_page', 10);

        $items = Item::with(['category', 'unit', 'warehouse']) // TAMBAH 'warehouse' DI SINI
            ->withCount('itemStocks')
            ->when($search, function($query) use ($search) {
                return $query->search($search);
            })
            ->when($status !== null, function($query) use ($status) {
                return $query->where('is_active', $status);
            })
            ->when($type !== null, function($query) use ($type) {
                if ($type === 'tool') {
                    return $query->where('is_tool', true);
                } elseif ($type === 'material') {
                    return $query->where('is_tool', false);
                }
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('items.index', compact('items', 'search', 'status', 'type', 'perPage'));
    }

     public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:255|unique:items,code',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'warehouse_id' => 'nullable|exists:warehouses,id', // TAMBAH VALIDASI INI
            'unit_ids' => 'required|array|min:1',
            'unit_ids.*' => 'exists:units,id',
            'description' => 'nullable|string',
            'min_stock' => 'required|integer|min:0',
            'is_tool' => 'boolean',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            $createdItems = [];
            
            foreach ($validated['unit_ids'] as $unitId) {
                // Generate unique code untuk setiap kombinasi item-unit
                $itemData = [
                    'name' => $validated['name'],
                    'category_id' => $validated['category_id'],
                    'unit_id' => $unitId,
                    'warehouse_id' => $validated['warehouse_id'], // TAMBAH INI
                    'description' => $validated['description'],
                    'min_stock' => $validated['min_stock'],
                    'is_tool' => $validated['is_tool'] ?? false,
                    'is_active' => $validated['is_active'] ?? true
                ];

                // Jika code disediakan, tambahkan suffix untuk unit yang berbeda
                if (!empty($validated['code'])) {
                    $unit = Unit::find($unitId);
                    $itemData['code'] = $validated['code'] . '-' . strtoupper(substr($unit->abbreviation, 0, 2));
                }

                $item = Item::create($itemData);
                $createdItems[] = $item;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item created successfully with ' . count($createdItems) . ' unit variations.',
                'created_items' => $createdItems
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create item. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Item $item)
    {
        $item->load(['category', 'unit', 'warehouse', 'itemStocks' => function($query) { // TAMBAH 'warehouse' DI SINI
            $query->latest()->limit(10);
        }]);

        return response()->json([
            'item' => $item,
            'current_stock' => $item->current_stock,
            'is_below_min_stock' => $item->is_below_min_stock
        ]);
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('items')->ignore($item->id)
            ],
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'warehouse_id' => 'nullable|exists:warehouses,id', // TAMBAH VALIDASI INI
            'description' => 'nullable|string',
            'min_stock' => 'required|integer|min:0',
            'is_tool' => 'boolean',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            $item->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update item. Please try again.'
            ], 500);
        }
    }

    public function destroy(Item $item)
    {
        try {
            DB::beginTransaction();

            // Check if item has transactions
            if ($item->itemStocks()->exists() || 
                $item->materialRequestItems()->exists() || 
                $item->toolLoanItems()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete item because it has associated transactions.'
                ], 422);
            }

            $item->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item deleted successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete item. Please try again.'
            ], 500);
        }
    }

    public function toggleStatus(Item $item)
    {
        try {
            $item->update([
                'is_active' => !$item->is_active
            ]);

            $status = $item->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()
                ->with('success', "Item {$status} successfully.");
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update item status. Please try again.');
        }
    }

 // Get categories and units for dropdowns
 public function getFormData()
    {
        try {
            $categories = Category::where('is_active', true)->get(['id', 'name']);
            $units = Unit::where('is_active', true)->get(['id', 'name', 'abbreviation']);
            $warehouses = Warehouse::where('is_active', true)->get(['id', 'code', 'name']); // TAMBAH INI

            return response()->json([
                'success' => true,
                'categories' => $categories,
                'units' => $units,
                'warehouses' => $warehouses // TAMBAH INI
            ]);
        } catch (\Exception $e) {
            \Log::error('Error loading form data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load form data: ' . $e->getMessage()
            ], 500);
        }
    }

public function generateCode(Request $request)
{
    $request->validate([
        'category_id' => 'nullable|exists:categories,id',
        'is_tool' => 'boolean'
    ]);

    try {
        $suggestedCode = Item::generateCode(
            $request->category_id, 
            $request->is_tool ?? false
        );

        return response()->json([
            'success' => true,
            'suggested_code' => $suggestedCode
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate code'
        ], 500);
    }
}
}