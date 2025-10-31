@extends('layouts.app')
@section('title', 'Warehouses')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Warehouses Management</h1>
        <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#createWarehouseModal" style="background-color: #4361EE; color: white;">
            <i class="bi bi-plus-circle"></i> Add New Warehouse
        </button>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('warehouses.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by code, name, or location..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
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

    <!-- Warehouses Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="warehousesTable">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Total Items</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $startNumber = ($warehouses->currentPage() - 1) * $warehouses->perPage() + 1;
                        @endphp
                        @forelse($warehouses as $index => $warehouse)
                        <tr>
                            <td class="text-center">
                                <strong>{{ $startNumber + $index }}</strong>
                            </td>
                            <td>
                                <strong>{{ $warehouse->code }}</strong>
                            </td>
                            <td>{{ $warehouse->name }}</td>
                            <td>
                                @if($warehouse->location)
                                    <span class="text-muted">{{ $warehouse->location }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $warehouse->items_count }} items</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $warehouse->is_active ? 'success' : 'danger' }}">
                                    {{ $warehouse->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $warehouse->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info view-warehouse" 
                                            data-bs-toggle="modal" data-bs-target="#viewWarehouseModal"
                                            data-warehouse-id="{{ $warehouse->id }}"
                                            title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-warning edit-warehouse"
                                            data-bs-toggle="modal" data-bs-target="#editWarehouseModal"
                                            data-warehouse="{{ json_encode($warehouse) }}"
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('warehouses.toggle-status', $warehouse) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-{{ $warehouse->is_active ? 'secondary' : 'success' }}" 
                                                title="{{ $warehouse->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="bi bi-{{ $warehouse->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('warehouses.destroy', $warehouse) }}" 
                                          method="POST" class="d-inline delete-warehouse-form"
                                          onsubmit="return confirm('Are you sure you want to delete this warehouse? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete"
                                                {{ $warehouse->items_count > 0 ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">No warehouses found</p>
                                @if(request()->hasAny(['search', 'status']))
                                    <a href="{{ route('warehouses.index') }}" class="btn btn-sm btn-primary mt-2">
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
            @if($warehouses->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $warehouses->firstItem() }} to {{ $warehouses->lastItem() }} of {{ $warehouses->total() }} entries
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous Page Link -->
                        @if ($warehouses->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $warehouses->previousPageUrl() }}" rel="prev">&laquo;</a>
                            </li>
                        @endif

                        <!-- Pagination Elements -->
                        @foreach ($warehouses->getUrlRange(1, $warehouses->lastPage()) as $page => $url)
                            @if ($page == $warehouses->currentPage())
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
                        @if ($warehouses->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $warehouses->nextPageUrl() }}" rel="next">&raquo;</a>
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

            <!-- Show total warehouses count -->
            <div class="text-muted mt-2">
                <small>Total: {{ $warehouses->total() }} warehouses</small>
            </div>
        </div>
    </div>
</div>

<!-- Create Warehouse Modal -->
<div class="modal fade" id="createWarehouseModal" tabindex="-1" aria-labelledby="createWarehouseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="createWarehouseModalLabel">
                    <i class="bi bi-plus-circle"></i> Create New Warehouse
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="createWarehouseForm" action="{{ route('warehouses.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_code" class="form-label">Warehouse Code</label>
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
                            <label for="create_name" class="form-label">Warehouse Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="create_name"
                                name="name" value="{{ old('name') }}" placeholder="Enter warehouse name" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_location" class="form-label">Location</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                id="create_location" name="location" value="{{ old('location') }}"
                                placeholder="Enter warehouse location">
                            @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="create_description" name="description" rows="3"
                                placeholder="Enter warehouse description">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="create_is_active" name="is_active"
                                    value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="create_is_active">
                                    Active Warehouse
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-create" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Create Warehouse
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Warehouse Modal -->
<div class="modal fade" id="viewWarehouseModal" tabindex="-1" aria-labelledby="viewWarehouseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="viewWarehouseModalLabel">
                    <i class="bi bi-eye"></i> Warehouse Details
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h3 class="text-primary" id="view_warehouse_name"></h3>
                        <p class="text-muted mb-2">
                            <strong>Code:</strong> <span id="view_warehouse_code" class="badge bg-secondary fs-6"></span>
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Location:</strong> <span id="view_warehouse_location">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> <span id="view_warehouse_status" class="badge bg-success"></span></p>
                            </div>
                        </div>
                        <p><strong>Description:</strong> <span id="view_warehouse_description" class="text-muted">-</span></p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="card bg-primary text-white mb-3">
                            <div class="card-body text-center">
                                <h2 class="text-white mb-0" id="view_total_items">0</h2>
                                <small>Total Items</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-3">Items in this Warehouse</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Category</th>
                                        <th>Unit</th>
                                        <th>Current Stock</th>
                                        <th>Min Stock</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="view_warehouse_items">
                                    <!-- Items will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                        <div id="view_no_items" class="text-center py-4" style="display: none;">
                            <i class="bi bi-inbox" style="font-size: 2rem; color: #6c757d;"></i>
                            <p class="text-muted mt-2">No items found in this warehouse</p>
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

<!-- Edit Warehouse Modal -->
<div class="modal fade" id="editWarehouseModal" tabindex="-1" aria-labelledby="editWarehouseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="editWarehouseModalLabel">
                    <i class="bi bi-pencil"></i> Edit Warehouse
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editWarehouseForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_code" class="form-label">Warehouse Code *</label>
                            <input type="text" class="form-control" id="edit_code" name="code"
                                placeholder="Enter unique warehouse code" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_name" class="form-label">Warehouse Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name"
                                placeholder="Enter warehouse name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_location" class="form-label">Location</label>
                            <input type="text" class="form-control" id="edit_location" name="location"
                                placeholder="Enter warehouse location">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"
                                placeholder="Enter warehouse description"></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active"
                                    value="1">
                                <label class="form-check-label" for="edit_is_active">
                                    Active Warehouse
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
                        <i class="bi bi-check-circle"></i> Update Warehouse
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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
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

    // Toggle auto-generate code
    $('#auto_generate_code').on('change', function() {
        const codeField = $('#create_code');
        if ($(this).is(':checked')) {
            codeField.prop('readonly', true);
            codeField.addClass('bg-light');
            // Set placeholder untuk auto-generated code
            codeField.attr('placeholder', 'Will be generated automatically');
        } else {
            codeField.prop('readonly', false);
            codeField.removeClass('bg-light');
            codeField.attr('placeholder', 'Enter unique warehouse code');
        }
    });

    // Handle edit warehouse button click
    $('.edit-warehouse').on('click', function() {
        const warehouse = $(this).data('warehouse');
        console.log('Edit warehouse clicked:', warehouse);
        
        // Populate modal dengan warehouse data
        $('#edit_code').val(warehouse.code);
        $('#edit_name').val(warehouse.name);
        $('#edit_location').val(warehouse.location || '');
        $('#edit_description').val(warehouse.description || '');
        $('#edit_is_active').prop('checked', warehouse.is_active);
        
        // Update form action
        $('#editWarehouseForm').attr('action', `/warehouses/${warehouse.id}`);
    });

    // Handle view warehouse button click
    $('.view-warehouse').on('click', function() {
        const warehouseId = $(this).data('warehouse-id');
        
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Please wait while we load warehouse details',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        // Load warehouse details via AJAX
        $.ajax({
            url: `/warehouses/${warehouseId}`,
            method: 'GET',
            success: function(response) {
                Swal.close();
                const warehouse = response.warehouse;
                
                // Populate modal with warehouse data
                $('#view_warehouse_name').text(warehouse.name);
                $('#view_warehouse_code').text(warehouse.code);
                $('#view_warehouse_location').text(warehouse.location || '-');
                $('#view_warehouse_status').text(warehouse.is_active ? 'Active' : 'Inactive')
                    .removeClass('bg-success bg-danger')
                    .addClass(warehouse.is_active ? 'bg-success' : 'bg-danger');
                $('#view_warehouse_description').text(warehouse.description || '-');
                $('#view_total_items').text(response.total_items);

                // Load items
                if (warehouse.items && warehouse.items.length > 0) {
                    const itemsBody = $('#view_warehouse_items');
                    itemsBody.empty();
                    
                    warehouse.items.forEach(item => {
                        const statusBadge = item.is_active ? 
                            '<span class="badge bg-success">Active</span>' : 
                            '<span class="badge bg-danger">Inactive</span>';
                        
                        const stockClass = item.current_stock < item.min_stock ? 
                            'text-danger fw-bold' : 'text-success';
                        
                        itemsBody.append(`
                            <tr>
                                <td>${item.code}</td>
                                <td>${item.name}</td>
                                <td>${item.category.name}</td>
                                <td>${item.unit.abbreviation}</td>
                                <td class="${stockClass}">${item.current_stock}</td>
                                <td>${item.min_stock}</td>
                                <td>${statusBadge}</td>
                            </tr>
                        `);
                    });
                    $('#view_warehouse_items').closest('.table-responsive').show();
                    $('#view_no_items').hide();
                } else {
                    $('#view_warehouse_items').closest('.table-responsive').hide();
                    $('#view_no_items').show();
                }
            },
            error: function(xhr) {
                Swal.close();
                console.error('Error loading warehouse details:', xhr);
                showError('Failed to load warehouse details.');
            }
        });
    });

    // Handle create form submission
    $('#createWarehouseForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        // Validasi manual
        const name = $('#create_name').val();
        
        if (!name) {
            showError('Please fill all required fields.');
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Creating Warehouse...',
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
                $('#createWarehouseModal').modal('hide');
                form[0].reset();
                
                if (response.generated_code) {
                    showSuccess('Warehouse created successfully with generated code: ' + response.generated_code);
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
                    showError(xhr.responseJSON?.message || 'Failed to create warehouse. Please try again.');
                }
            }
        });
    });

    // Handle edit form submission
    $('#editWarehouseForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        // Show loading
        Swal.fire({
            title: 'Updating Warehouse...',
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
                $('#editWarehouseModal').modal('hide');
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
                    showError(xhr.responseJSON?.message || 'Failed to update warehouse. Please try again.');
                }
            }
        });
    });

    // Handle delete dengan SweetAlert confirmation
    $('.delete-warehouse-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const warehouseName = form.closest('tr').find('td:nth-child(3)').text();
        
        showConfirm(
            'Are you sure?',
            `You are about to delete warehouse "${warehouseName}". This action cannot be undone!`,
            'Yes, delete it!'
        ).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting Warehouse...',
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
                            showError('Failed to delete warehouse. Please try again.');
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
        const warehouseName = form.closest('tr').find('td:nth-child(3)').text();
        const isActive = form.find('button').hasClass('btn-secondary');
        const action = isActive ? 'deactivate' : 'activate';

        showConfirm(
            `Confirm ${action}`,
            `Are you sure you want to ${action} warehouse "${warehouseName}"?`,
            `Yes, ${action} it!`
        ).then((result) => {
            if (result.isConfirmed) {
                form.off('submit').submit();
            }
        });
    });

    // Reset modals when closed
    $('#createWarehouseModal, #editWarehouseModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $('#auto_generate_code').prop('checked', true).trigger('change');
    });

    // Initialize auto-generate code on page load
    $('#auto_generate_code').prop('checked', true).trigger('change');
});
</script>
@endpush