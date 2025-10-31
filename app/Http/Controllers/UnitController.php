<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $units = Unit::withCount('items')
            ->when($search, function($query) use ($search) {
                return $query->search($search);
            })
            ->when($status !== null, function($query) use ($status) {
                return $query->where('is_active', $status);
            })
            ->latest()
            ->paginate(10);

        return view('units.index', compact('units', 'search', 'status'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:units,name',
            'abbreviation' => 'required|string|max:10|unique:units,abbreviation',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            Unit::create($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Unit created successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create unit. Please try again.'
            ], 500);
        }
    }

    public function show(Unit $unit)
    {
        $unit->load('items.category');
        return response()->json([
            'unit' => $unit,
            'items_count' => $unit->items_count
        ]);
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('units')->ignore($unit->id)
            ],
            'abbreviation' => [
                'required',
                'string',
                'max:10',
                Rule::unique('units')->ignore($unit->id)
            ],
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            $unit->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Unit updated successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update unit. Please try again.'
            ], 500);
        }
    }

    public function destroy(Unit $unit)
    {
        try {
            DB::beginTransaction();

            // Check if unit has items
            if ($unit->items()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete unit because it has associated items.'
                ], 422);
            }

            $unit->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Unit deleted successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete unit. Please try again.'
            ], 500);
        }
    }

    public function toggleStatus(Unit $unit)
    {
        try {
            $unit->update([
                'is_active' => !$unit->is_active
            ]);

            $status = $unit->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()
                ->with('success', "Unit {$status} successfully.");
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update unit status. Please try again.');
        }
    }
}