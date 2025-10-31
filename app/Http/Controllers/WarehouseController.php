<?php
// app/Http/Controllers/WarehouseController.php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $warehouses = Warehouse::withCount('items')
            ->when($search, function($query) use ($search) {
                return $query->search($search);
            })
            ->when($status !== null, function($query) use ($status) {
                return $query->where('is_active', $status);
            })
            ->latest()
            ->paginate(10);

        return view('warehouses.index', compact('warehouses', 'search', 'status'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:20|unique:warehouses,code',
            'name' => 'required|string|max:255|unique:warehouses,name',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            // Jika code kosong, akan digenerate otomatis
            $warehouse = Warehouse::create($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Warehouse created successfully.',
                'generated_code' => empty($validated['code']) ? $warehouse->code : null
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create warehouse. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load(['items.category', 'items.unit']);
        
        return response()->json([
            'warehouse' => $warehouse,
            'total_items' => $warehouse->items_count
        ]);
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('warehouses')->ignore($warehouse->id)
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('warehouses')->ignore($warehouse->id)
            ],
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            $warehouse->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Warehouse updated successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update warehouse. Please try again.'
            ], 500);
        }
    }

    public function destroy(Warehouse $warehouse)
    {
        try {
            DB::beginTransaction();

            // Check if warehouse has items
            if ($warehouse->items()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete warehouse because it has associated items.'
                ], 422);
            }

            $warehouse->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Warehouse deleted successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete warehouse. Please try again.'
            ], 500);
        }
    }

    public function toggleStatus(Warehouse $warehouse)
    {
        try {
            $warehouse->update([
                'is_active' => !$warehouse->is_active
            ]);

            $status = $warehouse->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()
                ->with('success', "Warehouse {$status} successfully.");
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update warehouse status. Please try again.');
        }
    }

    // Get warehouses for dropdown
    public function getWarehouses()
    {
        try {
            $warehouses = Warehouse::active()->get(['id', 'code', 'name']);

            return response()->json([
                'success' => true,
                'warehouses' => $warehouses
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load warehouses.'
            ], 500);
        }
    }
}