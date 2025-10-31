@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Categories Management</h1>
        <button type="button" class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createCategoryModal" style="background-color: #4361EE; color: white;">
            <i class="bi bi-plus-circle"></i> Add New Category
        </button>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('categories.index') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or description..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-filter w-100" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="categoriesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Items Count</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $category->items_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $category->is_active ? 'success' : 'danger' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info view-category" 
                                            data-bs-toggle="modal" data-bs-target="#viewCategoryModal"
                                            data-category="{{ json_encode($category) }}"
                                            data-items-count="{{ $category->items_count }}"
                                            title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-warning edit-category"
                                            data-bs-toggle="modal" data-bs-target="#editCategoryModal"
                                            data-category="{{ json_encode($category) }}"
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('categories.toggle-status', $category) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-{{ $category->is_active ? 'secondary' : 'success' }}" 
                                                title="{{ $category->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="bi bi-{{ $category->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('categories.destroy', $category) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete"
                                                {{ $category->items_count > 0 ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">No categories found</p>
                                @if(request()->hasAny(['search', 'status']))
                                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-primary mt-2">
                                        Clear Filters
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($categories->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} entries
                </div>
                {{ $categories->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: white; color: #4361EE;">
                <h5 class="modal-title" id="createCategoryModalLabel">
                    <i class="bi bi-plus-circle"></i> Create New Category
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createCategoryForm" action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="create_name" name="name" value="{{ old('name') }}" 
                                   placeholder="Enter category name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="create_description" name="description" rows="3" 
                                      placeholder="Enter category description">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       id="create_is_active" name="is_active" value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="create_is_active">
                                    Active Category
                                </label>
                            </div>
                            <small class="text-muted">
                                Inactive categories won't be available for new items.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-submit" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Create Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Category Modal -->
<div class="modal fade" id="viewCategoryModal" tabindex="-1" aria-labelledby="viewCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewCategoryModalLabel">
                    <i class="bi bi-eye"></i> Category Details
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h3 class="text-primary" id="view_category_name"></h3>
                        <p class="text-muted mb-2" id="view_category_description">
                            <i class="bi bi-info-circle"></i> 
                        </p>
                        <div class="d-flex gap-3">
                            <span class="badge bg-success fs-6" id="view_category_status">Active</span>
                            <span class="text-muted" id="view_category_created">
                                <i class="bi bi-clock"></i> 
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2 class="text-primary mb-0" id="view_items_count">0</h2>
                                <small class="text-muted">Total Items</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="view_items_section" style="display: none;">
                    <h5 class="mb-3">Items in this Category</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Unit</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="view_items_table_body">
                                <!-- Items will be loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="view_no_items" class="text-center py-4" style="display: none;">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                    <p class="text-muted mt-2">No items found in this category</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: white; color: #4361EE;">
                <h5 class="modal-title" id="editCategoryModalLabel">
                    <i class="bi bi-pencil"></i> Edit Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" 
                                   id="edit_name" name="name" 
                                   placeholder="Enter category name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" 
                                      id="edit_description" name="description" rows="3" 
                                      placeholder="Enter category description"></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       id="edit_is_active" name="is_active" value="1">
                                <label class="form-check-label" for="edit_is_active">
                                    Active Category
                                </label>
                            </div>
                            <small class="text-muted">
                                Inactive categories won't be available for new items.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-submit" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th {
        font-weight: 600;
        color: #4361ee;
    }
    
    .btn-group .btn {
        border-radius: 4px;
        margin-right: 2px;
    }
    
    .modal-header {
        border-bottom: 2px solid rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Handle view category button click
    $('.view-category').on('click', function() {
        const category = $(this).data('category');
        const itemsCount = $(this).data('items-count');
        
        // Populate modal with category data
        $('#view_category_name').text(category.name);
        $('#view_category_description').html(
            '<i class="bi bi-info-circle"></i> ' + 
            (category.description ? category.description : 'No description provided')
        );
        $('#view_category_status')
            .removeClass('bg-success bg-danger')
            .addClass(category.is_active ? 'bg-success' : 'bg-danger')
            .text(category.is_active ? 'Active' : 'Inactive');
        $('#view_category_created').html(
            '<i class="bi bi-clock"></i> Created: ' + 
            new Date(category.created_at).toLocaleDateString('id-ID')
        );
        $('#view_items_count').text(itemsCount);

        // Show/hide items section
        if (itemsCount > 0) {
            // Load items via AJAX
            loadCategoryItems(category.id);
        } else {
            $('#view_items_section').hide();
            $('#view_no_items').show();
        }
    });

    // Handle edit category button click
    $('.edit-category').on('click', function() {
        const category = $(this).data('category');
        
        // Populate modal with category data
        $('#edit_name').val(category.name);
        $('#edit_description').val(category.description);
        $('#edit_is_active').prop('checked', category.is_active);
        
        // Update form action
        $('#editCategoryForm').attr('action', `/categories/${category.id}`);
    });

    // Function to load category items via AJAX
    function loadCategoryItems(categoryId) {
        $.ajax({
            url: `/categories/${categoryId}/items`,
            method: 'GET',
            success: function(response) {
                const itemsTableBody = $('#view_items_table_body');
                itemsTableBody.empty();
                
                if (response.items && response.items.length > 0) {
                    response.items.forEach(item => {
                        itemsTableBody.append(`
                            <tr>
                                <td>${item.code}</td>
                                <td>${item.name}</td>
                                <td>${item.unit ? item.unit.abbreviation : '-'}</td>
                                <td>
                                    <span class="badge bg-${item.is_active ? 'success' : 'danger'}">
                                        ${item.is_active ? 'Active' : 'Inactive'}
                                    </span>
                                </td>
                            </tr>
                        `);
                    });
                    $('#view_items_section').show();
                    $('#view_no_items').hide();
                } else {
                    $('#view_items_section').hide();
                    $('#view_no_items').show();
                }
            },
            error: function() {
                $('#view_items_section').hide();
                $('#view_no_items').show();
            }
        });
    }

    // Handle form submissions
    $('#createCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#createCategoryModal').modal('hide');
                form[0].reset();
                toastr.success('Category created successfully.');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });
                    
                    toastr.error(errorMessage);
                } else {
                    toastr.error('Failed to create category. Please try again.');
                }
            }
        });
    });

    $('#editCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#editCategoryModal').modal('hide');
                toastr.success('Category updated successfully.');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });
                    
                    toastr.error(errorMessage);
                } else {
                    toastr.error('Failed to update category. Please try again.');
                }
            }
        });
    });

    // Reset modals when closed
    $('#createCategoryModal, #editCategoryModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
    });
});
</script>
@endpush