@extends('layouts.app')
@section('title', 'Items')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Items Management</h1>
        <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#createItemModal" style="background-color: #4361EE; color: white;">
            <i class="bi bi-plus-circle"></i> Add New Item
        </button>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('items.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search by code, name or description..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="material" {{ request('type') === 'material' ? 'selected' : '' }}>Material</option>
                        <option value="tool" {{ request('type') === 'tool' ? 'selected' : '' }}>Tool</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="per_page" class="form-select">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn w-100" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Items Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Unit</th>
                            <th>Min Stock</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $startNumber = ($items->currentPage() - 1) * $items->perPage() + 1;
                        @endphp
                        @forelse($items as $index => $item)
                        <tr>
                            <td class="text-center">
                                <strong>{{ $startNumber + $index }}</strong>
                            </td>
                            <td>
                                <strong>{{ $item->code }}</strong>
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ $item->category->name }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $item->unit->abbreviation }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->min_stock > 0 ? 'warning' : 'light' }} text-dark">
                                    {{ $item->min_stock }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->is_tool ? 'primary' : 'success' }}">
                                    {{ $item->is_tool ? 'Tool' : 'Material' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->is_active ? 'success' : 'danger' }}">
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info view-item" 
                                            data-bs-toggle="modal" data-bs-target="#viewItemModal"
                                            data-item-id="{{ $item->id }}"
                                            title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-warning edit-item"
                                            data-bs-toggle="modal" data-bs-target="#editItemModal"
                                            data-item="{{ json_encode($item) }}"
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('items.toggle-status', $item) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-{{ $item->is_active ? 'secondary' : 'success' }}" 
                                                title="{{ $item->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="bi bi-{{ $item->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('items.destroy', $item) }}" 
                                          method="POST" class="d-inline delete-item-form"
                                          onsubmit="return confirm('Are you sure you want to delete this item? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete"
                                                {{ $item->item_stocks_count > 0 ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">No items found</p>
                                @if(request()->hasAny(['search', 'status', 'type']))
                                    <a href="{{ route('items.index') }}" class="btn btn-sm btn-primary mt-2">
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
            @if($items->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $items->firstItem() }} to {{ $items->lastItem() }} of {{ $items->total() }} entries
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous Page Link -->
                        @if ($items->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $items->previousPageUrl() }}" rel="prev">&laquo;</a>
                            </li>
                        @endif

                        <!-- Pagination Elements -->
                        @foreach ($items->getUrlRange(1, $items->lastPage()) as $page => $url)
                            @if ($page == $items->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        <!-- Next Page Link -->
                        @if ($items->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $items->nextPageUrl() }}" rel="next">&raquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">&raquo;</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif

            <!-- Show total items count -->
            <div class="text-muted mt-2">
                <small>Total: {{ $items->total() }} items</small>
            </div>
        </div>
    </div>
</div>

<!-- Create Item Modal -->
<div class="modal fade" id="createItemModal" tabindex="-1" aria-labelledby="createItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="createItemModalLabel">
                    <i class="bi bi-plus-circle"></i> Create New Item
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="createItemForm" action="{{ route('items.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_code" class="form-label">Item Code</label>
                            <div class="input-group">
                                <input type="text" class="form-control @error('code') is-invalid @enderror"
                                    id="create_code" name="code" value="{{ old('code') }}"
                                    placeholder="Enter code/leave blank">
                            </div>
                            @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="auto_generate_code"
                                    name="auto_generate_code" value="1" checked>
                                <label class="form-check-label" for="auto_generate_code">
                                    Auto-generate code from system
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="create_name" class="form-label">Item Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="create_name"
                                name="name" value="{{ old('name') }}" placeholder="Enter item name" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_category_id" class="form-label">Category *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror"
                                id="create_category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                <!-- Categories will be loaded via AJAX -->
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="create_unit_ids" class="form-label">Units *</label>
                            <select class="form-select @error('unit_ids') is-invalid @enderror" id="create_unit_ids"
                                name="unit_ids[]" multiple="multiple" required>
                                <!-- Units will be loaded via AJAX -->
                            </select>
                            @error('unit_ids')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Hold Ctrl/Cmd to select multiple units
                            </small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="create_description" name="description" rows="3"
                                placeholder="Enter item description">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="create_min_stock" class="form-label">Minimum Stock *</label>
                            <input type="number" class="form-control @error('min_stock') is-invalid @enderror"
                                id="create_min_stock" name="min_stock" value="{{ old('min_stock', 0) }}" min="0"
                                required>
                            @error('min_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" id="create_is_tool" name="is_tool"
                                    value="1" {{ old('is_tool') ? 'checked' : '' }}>
                                <label class="form-check-label" for="create_is_tool">
                                    This is a Tool
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" id="create_is_active" name="is_active"
                                    value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="create_is_active">
                                    Active Item
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Units Preview -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Selected Units Preview</h6>
                                </div>
                                <div class="card-body">
                                    <div id="selectedUnitsPreview" class="d-flex flex-wrap gap-2">
                                        <span class="text-muted">No units selected</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-create" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Create Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Item Modal -->
<div class="modal fade" id="viewItemModal" tabindex="-1" aria-labelledby="viewItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="viewItemModalLabel">
                    <i class="bi bi-eye"></i> Item Details
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h3 class="text-primary" id="view_item_name"></h3>
                        <p class="text-muted mb-2">
                            <strong>Code:</strong> <span id="view_item_code" class="badge bg-secondary fs-6"></span>
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Category:</strong> <span id="view_item_category"
                                        class="badge bg-info"></span></p>
                                <p><strong>Unit:</strong> <span id="view_item_unit" class="badge bg-secondary"></span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Type:</strong> <span id="view_item_type" class="badge bg-primary"></span></p>
                                <p><strong>Status:</strong> <span id="view_item_status" class="badge bg-success"></span>
                                </p>
                            </div>
                        </div>
                        <p><strong>Description:</strong> <span id="view_item_description" class="text-muted"></span></p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h2 class="text-primary mb-0" id="view_current_stock">0</h2>
                                <small class="text-muted">Current Stock</small>
                            </div>
                        </div>
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h4 class="text-warning mb-0" id="view_min_stock">0</h4>
                                <small class="text-muted">Minimum Stock</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning" id="low_stock_alert" style="display: none;">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Warning:</strong> Current stock is below minimum stock level!
                </div>

                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-3">Recent Stock Transactions</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Quantity</th>
                                        <th>Document No.</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody id="view_stock_transactions">
                                    <!-- Transactions will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                        <div id="view_no_transactions" class="text-center py-4" style="display: none;">
                            <i class="bi bi-inbox" style="font-size: 2rem; color: #6c757d;"></i>
                            <p class="text-muted mt-2">No stock transactions found</p>
                        </div>
                    </div>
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

<!-- Edit Item Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1" aria-labelledby="editItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="editItemModalLabel">
                    <i class="bi bi-pencil"></i> Edit Item
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editItemForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_code" class="form-label">Item Code *</label>
                            <input type="text" class="form-control" id="edit_code" name="code"
                                placeholder="Enter unique item code" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_name" class="form-label">Item Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name"
                                placeholder="Enter item name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_category_id" class="form-label">Category *</label>
                            <select class="form-select" id="edit_category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                <!-- Categories will be loaded via AJAX -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_unit_id" class="form-label">Unit *</label>
                            <select class="form-select" id="edit_unit_id" name="unit_id" required>
                                <option value="">Select Unit</option>
                                <!-- Units will be loaded via AJAX -->
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"
                                placeholder="Enter item description"></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="edit_min_stock" class="form-label">Minimum Stock *</label>
                            <input type="number" class="form-control" id="edit_min_stock" name="min_stock" min="0"
                                required>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" id="edit_is_tool" name="is_tool"
                                    value="1">
                                <label class="form-check-label" for="edit_is_tool">
                                    This is a Tool
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active"
                                    value="1">
                                <label class="form-check-label" for="edit_is_active">
                                    Active Item
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-update" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Update Item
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
    
    .pagination .page-link {
        color: #4361ee;
    }
    
    .pagination .page-item.active .page-link {
        background-color: #4361ee;
        border-color: #4361ee;
        color: white;
    }
    
    .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
    }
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

.pagination .page-link {
    color: #4361ee;
}

.pagination .page-item.active .page-link {
    background-color: #4361ee;
    border-color: #4361ee;
    color: white;
}

.pagination .page-item:not(.active):not(.disabled) .page-link:hover {
    background-color: #e9ecef;
    border-color: #dee2e6;
}

/* Styling untuk multiple select */
.select2-container--bootstrap-5 .select2-selection--multiple {
    min-height: 38px;
    padding: 0.375rem 0.75rem;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
    background-color: #4361ee;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 2px 8px;
    margin: 2px;
    font-size: 0.875rem;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
    color: white;
    margin-right: 4px;
}

/* Styling untuk selected units preview */
#selectedUnitsPreview {
    min-height: 40px;
    padding: 8px;
    border-radius: 4px;
    background-color: #f8f9fa;
}

.btn-create {
    background-color: #4361EE !important;
    color: white !important;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    let categories = [];
    let units = [];

    // SweetAlert configuration
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // Show success message
    function showSuccess(message) {
        Toast.fire({
            icon: 'success',
            title: message
        });
    }

    // Show error message
    function showError(message) {
        Toast.fire({
            icon: 'error',
            title: message
        });
    }

    // Show warning message
    function showWarning(message) {
        Toast.fire({
            icon: 'warning',
            title: message
        });
    }

    // Confirm dialog
    function showConfirm(title, text, confirmButtonText = 'Yes, delete it!') {
        return Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4361EE',
            cancelButtonColor: '#6c757d',
            confirmButtonText: confirmButtonText,
            cancelButtonText: 'Cancel'
        });
    }

    // Load form data (categories and units)
    function loadFormData() {
        return new Promise((resolve, reject) => {
            console.log('Loading form data...');
            
            // Jika data sudah di-load sebelumnya, langsung resolve
            if (categories.length > 0 && units.length > 0) {
                console.log('Using cached form data');
                populateDropdowns();
                resolve();
                return;
            }
            
            $.ajax({
                url: '{{ route("items.form-data") }}',
                method: 'GET',
                success: function(response) {
                    console.log('Form data loaded:', response);
                    
                    if (response.success) {
                        categories = response.categories;
                        units = response.units;
                        populateDropdowns();
                        resolve();
                    } else {
                        console.error('Server returned error:', response.message);
                        reject(new Error(response.message || 'Failed to load form data.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error loading form data:', {
                        status: xhr.status,
                        error: error,
                        response: xhr.responseText
                    });
                    
                    let errorMessage = 'Failed to load categories and units. ';
                    if (xhr.status === 404) {
                        errorMessage += 'Route not found. Please check your routes.';
                    } else if (xhr.status === 500) {
                        errorMessage += 'Server error occurred.';
                    } else {
                        errorMessage += 'Please check your connection.';
                    }
                    
                    reject(new Error(errorMessage));
                }
            });
        });
    }

    // Populate category and unit dropdowns
    function populateDropdowns() {
        console.log('Populating dropdowns...');

        // Create modal - MULTI SELECT untuk units
        const createCategorySelect = $('#create_category_id');
        const createUnitSelect = $('#create_unit_ids');
        
        createCategorySelect.empty().append('<option value="">Select Category</option>');
        createUnitSelect.empty();
        
        categories.forEach(category => {
            createCategorySelect.append(`<option value="${category.id}">${category.name}</option>`);
        });
        
        units.forEach(unit => {
            createUnitSelect.append(`<option value="${unit.id}">${unit.name} (${unit.abbreviation})</option>`);
        });

        // Edit modal - SINGLE SELECT untuk edit (tetap seperti sebelumnya)
        const editCategorySelect = $('#edit_category_id');
        const editUnitSelect = $('#edit_unit_id');
        
        editCategorySelect.empty().append('<option value="">Select Category</option>');
        editUnitSelect.empty().append('<option value="">Select Unit</option>');
        
        categories.forEach(category => {
            editCategorySelect.append(`<option value="${category.id}">${category.name}</option>`);
        });
        
        units.forEach(unit => {
            editUnitSelect.append(`<option value="${unit.id}">${unit.name} (${unit.abbreviation})</option>`);
        });

        // Initialize multi-select dengan select2 untuk better UX
        if ($.fn.select2) {
            $('#create_unit_ids').select2({
                placeholder: "Select one or more units",
                allowClear: true,
                width: '100%',
                theme: 'bootstrap-5'
            });
        }
    }

    // Update selected units preview
    function updateSelectedUnitsPreview() {
        const selectedOptions = $('#create_unit_ids option:selected');
        const previewContainer = $('#selectedUnitsPreview');
        
        if (selectedOptions.length > 0) {
            previewContainer.empty();
            selectedOptions.each(function() {
                const unitName = $(this).text();
                previewContainer.append(`
                    <span class="badge bg-primary me-1 mb-1">${unitName}</span>
                `);
            });
            
            // Tambahkan info jumlah unit yang dipilih
            previewContainer.append(`<div class="w-100 mt-1"><small class="text-muted">${selectedOptions.length} unit(s) selected</small></div>`);
        } else {
            previewContainer.html('<span class="text-muted">No units selected</span>');
        }
    }

    // Auto-generate code suggestion untuk multiple units
    function generateCodeSuggestion() {
        const categoryId = $('#create_category_id').val();
        const isTool = $('#create_is_tool').is(':checked');
        
        if (categoryId) {
            $.ajax({
                url: '{{ route("items.generate-code") }}',
                method: 'POST',
                data: {
                    category_id: categoryId,
                    is_tool: isTool,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        $('#create_code').attr('placeholder', 'Base code: ' + response.suggested_code);
                        // Jika field code kosong, set suggested code sebagai base
                        if (!$('#create_code').val()) {
                            $('#create_code').val(response.suggested_code);
                        }
                    }
                },
                error: function(xhr) {
                    console.error('Error generating code:', xhr);
                }
            });
        }
    }

    // Toggle auto-generate code
    $('#auto_generate_code').on('change', function() {
        const codeField = $('#create_code');
        if ($(this).is(':checked')) {
            codeField.prop('readonly', true);
            codeField.addClass('bg-light');
            generateCodeSuggestion();
        } else {
            codeField.prop('readonly', false);
            codeField.removeClass('bg-light');
            codeField.val('');
            codeField.attr('placeholder', 'Enter base item code');
        }
    });

    // Event listeners untuk auto-generate code
    $('#create_category_id, #create_is_tool').on('change', function() {
        if ($('#auto_generate_code').is(':checked')) {
            generateCodeSuggestion();
        }
    });

    // Event listener untuk multi-select change
    $('#create_unit_ids').on('change', function() {
        updateSelectedUnitsPreview();
        
        // Validasi: minimal satu unit harus dipilih
        const selectedUnits = $(this).val();
        const submitButton = $('#createItemForm button[type="submit"]');
        
        if (!selectedUnits || selectedUnits.length === 0) {
            submitButton.prop('disabled', true).addClass('btn-secondary').removeClass('btn-create');
        } else {
            submitButton.prop('disabled', false).removeClass('btn-secondary').addClass('btn-create');
        }
    });

    // Pre-load form data saat halaman pertama kali dimuat
    loadFormData().catch(error => {
        showError('Failed to load form data. Please refresh the page.');
    });

    // Load form data when create modal is shown
    $('#createItemModal').on('show.bs.modal', function() {
        loadFormData().then(() => {
            // Reset dan init multi-select
            $('#create_unit_ids').val(null).trigger('change');
            updateSelectedUnitsPreview();
            
            // Enable/disable submit button berdasarkan pilihan unit
            const selectedUnits = $('#create_unit_ids').val();
            const submitButton = $('#createItemForm button[type="submit"]');
            
            if (!selectedUnits || selectedUnits.length === 0) {
                submitButton.prop('disabled', true).addClass('btn-secondary').removeClass('btn-create');
            } else {
                submitButton.prop('disabled', false).removeClass('btn-secondary').addClass('btn-create');
            }
        }).catch(error => {
            showError('Failed to load form data.');
        });
    });

    // Handle edit item button click (tetap single unit untuk edit)
    $('.edit-item').on('click', function() {
        const item = $(this).data('item');
        console.log('Edit item clicked:', item);
        
        const editItemData = item;
        
        loadFormData().then(() => {
            // Populate modal dengan item data
            $('#edit_code').val(editItemData.code);
            $('#edit_name').val(editItemData.name);
            $('#edit_description').val(editItemData.description);
            $('#edit_min_stock').val(editItemData.min_stock);
            $('#edit_is_tool').prop('checked', editItemData.is_tool);
            $('#edit_is_active').prop('checked', editItemData.is_active);
            
            // Set category dan unit
            $('#edit_category_id').val(editItemData.category_id);
            $('#edit_unit_id').val(editItemData.unit_id);
            
            // Update form action
            $('#editItemForm').attr('action', `/items/${editItemData.id}`);
        }).catch(error => {
            console.error('Error loading form data:', error);
            showError('Failed to load form data.');
        });
    });

    // Handle view item button click
    $('.view-item').on('click', function() {
        const itemId = $(this).data('item-id');
        
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Please wait while we load item details',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        // Load item details via AJAX
        $.ajax({
            url: `/items/${itemId}`,
            method: 'GET',
            success: function(response) {
                Swal.close();
                const item = response.item;
                
                // Populate modal with item data
                $('#view_item_name').text(item.name);
                $('#view_item_code').text(item.code);
                $('#view_item_category').text(item.category.name);
                $('#view_item_unit').text(item.unit.abbreviation);
                $('#view_item_type').text(item.is_tool ? 'Tool' : 'Material')
                    .removeClass('bg-primary bg-success')
                    .addClass(item.is_tool ? 'bg-primary' : 'bg-success');
                $('#view_item_status').text(item.is_active ? 'Active' : 'Inactive')
                    .removeClass('bg-success bg-danger')
                    .addClass(item.is_active ? 'bg-success' : 'bg-danger');
                $('#view_item_description').text(item.description || 'No description provided');
                $('#view_current_stock').text(response.current_stock);
                $('#view_min_stock').text(item.min_stock);

                // Show/hide low stock alert
                if (response.is_below_min_stock) {
                    $('#low_stock_alert').show();
                } else {
                    $('#low_stock_alert').hide();
                }

                // Load stock transactions
                if (item.item_stocks && item.item_stocks.length > 0) {
                    const transactionsBody = $('#view_stock_transactions');
                    transactionsBody.empty();
                    
                    item.item_stocks.forEach(transaction => {
                        const typeBadge = getTransactionTypeBadge(transaction.type);
                        transactionsBody.append(`
                            <tr>
                                <td>${new Date(transaction.date).toLocaleDateString('id-ID')}</td>
                                <td>${typeBadge}</td>
                                <td class="${transaction.quantity >= 0 ? 'text-success' : 'text-danger'}">
                                    ${transaction.quantity >= 0 ? '+' : ''}${transaction.quantity}
                                </td>
                                <td>${transaction.document_number || '-'}</td>
                                <td>${transaction.notes || '-'}</td>
                            </tr>
                        `);
                    });
                    $('#view_stock_transactions').closest('.table-responsive').show();
                    $('#view_no_transactions').hide();
                } else {
                    $('#view_stock_transactions').closest('.table-responsive').hide();
                    $('#view_no_transactions').show();
                }
            },
            error: function(xhr) {
                Swal.close();
                console.error('Error loading item details:', xhr);
                showError('Failed to load item details.');
            }
        });
    });

    // Helper function for transaction type badges
    function getTransactionTypeBadge(type) {
        const badges = {
            'opening_balance': '<span class="badge bg-secondary">Opening Balance</span>',
            'purchase': '<span class="badge bg-success">Purchase</span>',
            'usage': '<span class="badge bg-danger">Usage</span>',
            'adjustment': '<span class="badge bg-warning text-dark">Adjustment</span>'
        };
        return badges[type] || `<span class="badge bg-light text-dark">${type}</span>`;
    }

    // Handle create form submission dengan multiple units
    $('#createItemForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        // Validasi manual
        const name = $('#create_name').val();
        const categoryId = $('#create_category_id').val();
        const unitIds = $('#create_unit_ids').val();
        
        if (!name || !categoryId || !unitIds || unitIds.length === 0) {
            showError('Please fill all required fields and select at least one unit.');
            return;
        }

        // Show loading dengan informasi multiple units
        Swal.fire({
            title: 'Creating Items...',
            html: `Creating <strong>${unitIds.length}</strong> item variation(s) with different units<br><small>Please wait</small>`,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                Swal.close();
                $('#createItemModal').modal('hide');
                form[0].reset();
                
                if (response.created_items) {
                    showSuccess(`Successfully created ${response.created_items.length} item variations`);
                } else {
                    showSuccess(response.message);
                }
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                Swal.close();
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '<br>';
                    });
                    
                    showError(errorMessage);
                } else {
                    showError(xhr.responseJSON?.message || 'Failed to create item. Please try again.');
                }
            }
        });
    });

    // Handle edit form submission (tetap single unit)
    $('#editItemForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        // Show loading
        Swal.fire({
            title: 'Updating Item...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                Swal.close();
                $('#editItemModal').modal('hide');
                showSuccess(response.message);
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                Swal.close();
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '<br>';
                    });
                    
                    showError(errorMessage);
                } else {
                    showError(xhr.responseJSON?.message || 'Failed to update item. Please try again.');
                }
            }
        });
    });

    // Handle delete dengan SweetAlert confirmation
    $('.delete-item-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const itemName = form.closest('tr').find('td:nth-child(3)').text(); // Get item name from table
        
        showConfirm(
            'Are you sure?',
            `You are about to delete item "${itemName}". This action cannot be undone!`,
            'Yes, delete it!'
        ).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting Item...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        Swal.close();
                        showSuccess(response.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    },
                    error: function(xhr) {
                        Swal.close();
                        if (xhr.status === 422) {
                            showError(xhr.responseJSON?.message);
                        } else {
                            showError('Failed to delete item. Please try again.');
                        }
                    }
                });
            }
        });
    });

    // Handle toggle status dengan confirmation
    $('form[action*="toggle-status"]').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const itemName = form.closest('tr').find('td:nth-child(3)').text();
        const isActive = form.find('button').hasClass('btn-secondary'); // Jika btn-secondary berarti sedang active
        const action = isActive ? 'deactivate' : 'activate';

        showConfirm(
            `Confirm ${action}`,
            `Are you sure you want to ${action} item "${itemName}"?`,
            `Yes, ${action} it!`
        ).then((result) => {
            if (result.isConfirmed) {
                form.off('submit').submit();
            }
        });
    });

    // Reset modals when closed
    $('#createItemModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $('#auto_generate_code').prop('checked', true).trigger('change');
        $('#create_unit_ids').val(null).trigger('change');
        $('#selectedUnitsPreview').html('<span class="text-muted">No units selected</span>');
        
        // Reset button state
        $('#createItemForm button[type="submit"]')
            .prop('disabled', false)
            .removeClass('btn-secondary')
            .addClass('btn-create');
    });

    $('#editItemModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
    });

    // Initialize auto-generate code on page load
    $('#auto_generate_code').prop('checked', true).trigger('change');

    // Helper untuk menampilkan info tentang multiple units
    function showMultipleUnitsInfo() {
        const infoHtml = `
            <div class="alert alert-info mt-3">
                <h6><i class="bi bi-info-circle"></i> Multiple Units Feature</h6>
                <p class="mb-1">You can now create one item with multiple units.</p>
                <ul class="mb-0">
                    <li>Select multiple units using Ctrl/Cmd + Click</li>
                    <li>Each unit combination will create a separate item record</li>
                    <li>Example: "Paku" with units "Box" and "Pack" creates 2 items</li>
                </ul>
            </div>
        `;
        $('#createItemModal .modal-body').prepend(infoHtml);
    }

    // Tampilkan info ketika modal pertama kali dibuka
    $('#createItemModal').on('show.bs.modal', function() {
        if (!$('#multipleUnitsInfo').length) {
            showMultipleUnitsInfo();
        }
    });
});
</script>
@endpush