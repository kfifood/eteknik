@extends('layouts.app')
@section('title', 'Quantifiers')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Unit Weight Management</h1>
        <button type="button" class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createUnitModal" style="background-color: #4361EE; color: white;">
            <i class="bi bi-plus-circle"></i> Add New Unit Weight
        </button>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('units.index') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or abbreviation..." 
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

    <!-- Units Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="unitsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Abbreviation</th>
                            <th>Items Count</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($units as $unit)
                        <tr>
                            <td>{{ $unit->name }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $unit->abbreviation }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $unit->items_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $unit->is_active ? 'success' : 'danger' }}">
                                    {{ $unit->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $unit->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info view-unit" 
                                            data-bs-toggle="modal" data-bs-target="#viewUnitModal"
                                            data-unit-id="{{ $unit->id }}"
                                            data-items-count="{{ $unit->items_count }}"
                                            title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-warning edit-unit"
                                            data-bs-toggle="modal" data-bs-target="#editUnitModal"
                                            data-unit="{{ json_encode($unit) }}"
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('units.toggle-status', $unit) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-{{ $unit->is_active ? 'secondary' : 'success' }}" 
                                                title="{{ $unit->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="bi bi-{{ $unit->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('units.destroy', $unit) }}" 
                                          method="POST" class="d-inline delete-unit-form"
                                          onsubmit="return confirm('Are you sure you want to delete this unit? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete"
                                                {{ $unit->items_count > 0 ? 'disabled' : '' }}>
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
                                <p class="mt-2 mb-0">No units found</p>
                                @if(request()->hasAny(['search', 'status']))
                                    <a href="{{ route('units.index') }}" class="btn btn-sm btn-filter mt-2">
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
            @if($units->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $units->firstItem() }} to {{ $units->lastItem() }} of {{ $units->total() }} entries
                </div>
                {{ $units->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Unit Modal -->
<div class="modal fade" id="createUnitModal" tabindex="-1" aria-labelledby="createUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="createUnitModalLabel">
                    <i class="bi bi-plus-circle"></i> Create New Unit Weight
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createUnitForm" action="{{ route('units.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_name" class="form-label">Unit Name (Nama Satuan) *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="create_name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., Kilogram, Meter, Piece" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="create_abbreviation" class="form-label">Abbreviation (singkatan)*</label>
                            <input type="text" class="form-control @error('abbreviation') is-invalid @enderror" 
                                   id="create_abbreviation" name="abbreviation" value="{{ old('abbreviation') }}" 
                                   placeholder="e.g., kg, m, pcs" required>
                            @error('abbreviation')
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
                                    Active Unit
                                </label>
                            </div>
                            <small class="text-muted">
                                Inactive units won't be available for new items.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-create" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Create Unit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Unit Modal -->
<div class="modal fade" id="viewUnitModal" tabindex="-1" aria-labelledby="viewUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="viewUnitModalLabel">
                    <i class="bi bi-eye"></i> Unit Weight Details
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h3 class="text-primary" id="view_unit_name"></h3>
                        <p class="text-muted mb-2">
                            <strong>Abbreviation:</strong> 
                            <span class="badge bg-secondary fs-6" id="view_unit_abbreviation"></span>
                        </p>
                        <div class="d-flex gap-3">
                            <span class="badge bg-success fs-6" id="view_unit_status">Active</span>
                            <span class="text-muted" id="view_unit_created">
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
                    <h5 class="mb-3">Items using this Unit</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Category</th>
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
                    <p class="text-muted mt-2">No items found using this unit</p>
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

<!-- Edit Unit Modal -->
<div class="modal fade" id="editUnitModal" tabindex="-1" aria-labelledby="editUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="editUnitModalLabel">
                    <i class="bi bi-pencil"></i> Edit Unit
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUnitForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_name" class="form-label">Unit Name (nama satuan)*</label>
                            <input type="text" class="form-control" 
                                   id="edit_name" name="name" 
                                   placeholder="e.g., Kilogram, Meter, Piece" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_abbreviation" class="form-label">Abbreviation (singkatan)*</label>
                            <input type="text" class="form-control" 
                                   id="edit_abbreviation" name="abbreviation" 
                                   placeholder="e.g., kg, m, pcs" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       id="edit_is_active" name="is_active" value="1">
                                <label class="form-check-label" for="edit_is_active">
                                    Active Unit
                                </label>
                            </div>
                            <small class="text-muted">
                                Inactive units won't be available for new items.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-update" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Update Unit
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
    // Handle view unit button click
    $('.view-unit').on('click', function() {
        const unitId = $(this).data('unit-id');
        const itemsCount = $(this).data('items-count');
        
        // Load unit details via AJAX
        $.ajax({
            url: `/units/${unitId}`,
            method: 'GET',
            success: function(response) {
                const unit = response.unit;
                
                // Populate modal with unit data
                $('#view_unit_name').text(unit.name);
                $('#view_unit_abbreviation').text(unit.abbreviation);
                $('#view_unit_status')
                    .removeClass('bg-success bg-danger')
                    .addClass(unit.is_active ? 'bg-success' : 'bg-danger')
                    .text(unit.is_active ? 'Active' : 'Inactive');
                $('#view_unit_created').html(
                    '<i class="bi bi-clock"></i> Created: ' + 
                    new Date(unit.created_at).toLocaleDateString('id-ID')
                );
                $('#view_items_count').text(itemsCount);

                // Show/hide items section
                if (itemsCount > 0) {
                    loadUnitItems(unitId);
                } else {
                    $('#view_items_section').hide();
                    $('#view_no_items').show();
                }
            },
            error: function() {
                toastr.error('Failed to load unit details.');
            }
        });
    });

    // Handle edit unit button click
    $('.edit-unit').on('click', function() {
        const unit = $(this).data('unit');
        
        // Populate modal with unit data
        $('#edit_name').val(unit.name);
        $('#edit_abbreviation').val(unit.abbreviation);
        $('#edit_is_active').prop('checked', unit.is_active);
        
        // Update form action
        $('#editUnitForm').attr('action', `/units/${unit.id}`);
    });

    // Function to load unit items via AJAX
    function loadUnitItems(unitId) {
        $.ajax({
            url: `/units/${unitId}/items`,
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
                                <td>${item.category ? item.category.name : '-'}</td>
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
    $('#createUnitForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#createUnitModal').modal('hide');
                form[0].reset();
                toastr.success(response.message);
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
                    toastr.error(xhr.responseJSON.message || 'Failed to create unit. Please try again.');
                }
            }
        });
    });

    $('#editUnitForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#editUnitModal').modal('hide');
                toastr.success(response.message);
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
                    toastr.error(xhr.responseJSON.message || 'Failed to update unit. Please try again.');
                }
            }
        });
    });

    // Handle delete with AJAX for better feedback
    $('.delete-unit-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        if (confirm('Are you sure you want to delete this unit? This action cannot be undone.')) {
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('Failed to delete unit. Please try again.');
                    }
                }
            });
        }
    });

    // Reset modals when closed
    $('#createUnitModal, #editUnitModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
    });
});
</script>
@endpush