<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $categories = Category::withCount('items')
            ->when($search, function($query) use ($search) {
                return $query->search($search);
            })
            ->when($status !== null, function($query) use ($status) {
                return $query->where('is_active', $status);
            })
            ->latest()
            ->paginate(10);

        return view('categories.index', compact('categories', 'search', 'status'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            Category::create($validated);

            DB::commit();

            return redirect()->route('categories.index')
                ->with('success', 'Category created successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create category. Please try again.')
                ->withInput();
        }
    }

    public function show(Category $category)
    {
        $category->load('items.unit');
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id)
            ],
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            $category->update($validated);

            DB::commit();

            return redirect()->route('categories.index')
                ->with('success', 'Category updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update category. Please try again.')
                ->withInput();
        }
    }

    public function destroy(Category $category)
    {
        try {
            DB::beginTransaction();

            // Check if category has items
            if ($category->items()->exists()) {
                return redirect()->back()
                    ->with('error', 'Cannot delete category because it has associated items.');
            }

            $category->delete();

            DB::commit();

            return redirect()->route('categories.index')
                ->with('success', 'Category deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to delete category. Please try again.');
        }
    }

    public function toggleStatus(Category $category)
    {
        try {
            $category->update([
                'is_active' => !$category->is_active
            ]);

            $status = $category->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()
                ->with('success', "Category {$status} successfully.");
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update category status. Please try again.');
        }
    }
}