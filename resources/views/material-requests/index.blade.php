@extends('layouts.app')
@section('title', 'Material Requests')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Material Requests Management</h1>
        <button type="button" class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createMaterialRequestModal"
            style="background-color:#4361EE; color:white;">
            <i class="bi bi-plus-circle"></i> Create Material Request
        </button>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('material-requests.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">Search</label>
                    <input type="text" name="search" class="form-control"
                        placeholder="Search by request number, purpose..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(App\Models\MaterialRequest::getStatusOptions() as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Items per page</label>
                    <select name="per_page" class="form-select">
                        <option value="5" {{ request('per_page', 10) == 5 ? 'selected' : '' }}>5 per page</option>
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-filter me-2"
                            style="background-color:#4361EE; color:white;">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('material-requests.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Material Requests Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="materialRequestsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Request No.</th>
                            <th>Job Order</th>
                            <th>Technician</th>
                            <th>Purpose</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materialRequests as $materialRequest)
                        <tr>
                            <td>
                                <strong>{{ $materialRequest->request_number }}</strong>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $materialRequest->jobOrder->job_number }}</strong>
                                    <br>
                                    <small
                                        class="text-muted">{{ Str::limit($materialRequest->jobOrder->title, 30) }}</small>
                                </div>
                            </td>
                            <td>{{ $materialRequest->technician->full_name }}</td>
                            <td>{{ $materialRequest->purpose ? Str::limit($materialRequest->purpose, 50) : '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $materialRequest->items_count }} items</span>
                            </td>
                            <td>
                                <span class="badge {{ $materialRequest->getStatusBadgeClass() }}">
                                    {{ App\Models\MaterialRequest::getStatusOptions()[$materialRequest->status] }}
                                </span>
                            </td>
                            <td>{{ $materialRequest->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info view-material-request"
                                        data-bs-toggle="modal" data-bs-target="#viewMaterialRequestModal"
                                        data-material-request-id="{{ $materialRequest->id }}" title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    @if($materialRequest->status === 'pending')
                                    <button type="button" class="btn btn-warning edit-material-request"
                                        data-bs-toggle="modal" data-bs-target="#editMaterialRequestModal"
                                        data-material-request="{{ json_encode($materialRequest) }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    @if(auth()->user()->role === 'supervisor' || auth()->user()->role === 'admin' ||
                                    auth()->user()->role === 'superadmin')
                                    <button type="button" class="btn btn-success approve-material-request"
                                        data-bs-toggle="modal" data-bs-target="#approveMaterialRequestModal"
                                        data-material-request-id="{{ $materialRequest->id }}" title="Approve">
                                        <i class="bi bi-check-circle"></i>
                                    </button>

                                    <button type="button" class="btn btn-danger reject-material-request"
                                        data-bs-toggle="modal" data-bs-target="#rejectMaterialRequestModal"
                                        data-material-request-id="{{ $materialRequest->id }}" title="Reject">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                    @endif
                                    @endif

                                    <form action="{{ route('material-requests.destroy', $materialRequest) }}"
                                        method="POST" class="d-inline delete-material-request-form"
                                        onsubmit="return confirm('Are you sure you want to delete this material request? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete">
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
                                <p class="mt-2 mb-0">No material requests found</p>
                                @if(request()->hasAny(['search', 'status', 'per_page']))
                                <a href="{{ route('material-requests.index') }}" class="btn btn-sm btn-primary mt-2">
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
            @if($materialRequests->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $materialRequests->firstItem() }} to {{ $materialRequests->lastItem() }} of
                    {{ $materialRequests->total() }} entries
                </div>
                
                <!-- Custom Pagination Links -->
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous Page Link -->
                        @if ($materialRequests->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                        @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $materialRequests->previousPageUrl() }}" rel="prev">&laquo;</a>
                        </li>
                        @endif

                        <!-- Pagination Elements -->
                        @foreach ($materialRequests->getUrlRange(1, $materialRequests->lastPage()) as $page => $url)
                        @if ($page == $materialRequests->currentPage())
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
                        @if ($materialRequests->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $materialRequests->nextPageUrl() }}" rel="next">&raquo;</a>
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
                <small>Total: {{ $materialRequests->total() }} material requests</small>
            </div>
        </div>
    </div>
</div>

<!-- Create Material Request Modal -->
<div class="modal fade" id="createMaterialRequestModal" tabindex="-1" aria-labelledby="createMaterialRequestModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="color:#4361EE; background-color:white;">
                <h5 class="modal-title" id="createMaterialRequestModalLabel">
                    <i class="bi bi-plus-circle"></i> Create New Material Request
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="createMaterialRequestForm" action="{{ route('material-requests.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_job_order_id" class="form-label">Job Order *</label>
                            <select class="form-select @error('job_order_id') is-invalid @enderror"
                                id="create_job_order_id" name="job_order_id" required>
                                <option value="">Select Job Order</option>
                                <!-- Job orders will be loaded via AJAX -->
                            </select>
                            @error('job_order_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="create_technician_id" class="form-label">Technician *</label>
                            <select class="form-select @error('technician_id') is-invalid @enderror"
                                id="create_technician_id" name="technician_id" required>
                                <option value="">Select Technician</option>
                                <!-- Technicians will be loaded via AJAX -->
                            </select>
                            @error('technician_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_purpose" class="form-label">Purpose</label>
                            <textarea class="form-control @error('purpose') is-invalid @enderror" id="create_purpose"
                                name="purpose" rows="3" placeholder="Enter purpose of this material request">{{ old('purpose') }}</textarea>
                            @error('purpose')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6>Requested Items</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                                    <i class="bi bi-plus"></i> Add Item
                                </button>
                            </div>
                            <div id="itemsContainer">
                                <!-- Items will be added dynamically -->
                            </div>
                            <small class="text-muted">Add at least one item to the request.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Material Request Modal -->
<div class="modal fade" id="viewMaterialRequestModal" tabindex="-1" aria-labelledby="viewMaterialRequestModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color:white; color:#4361EE;">
                <h5 class="modal-title" id="viewMaterialRequestModalLabel">
                    <i class="bi bi-eye"></i> Material Request Details
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="viewMaterialRequestContent">
                    <!-- Content will be loaded via AJAX -->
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

<!-- Edit Material Request Modal -->
<div class="modal fade" id="editMaterialRequestModal" tabindex="-1" aria-labelledby="editMaterialRequestModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="color:#4361EE; background-color:white;">
                <h5 class="modal-title" id="editMaterialRequestModalLabel">
                    <i class="bi bi-pencil"></i> Edit Material Request
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editMaterialRequestForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_job_order_id" class="form-label">Job Order *</label>
                            <select class="form-select" id="edit_job_order_id" name="job_order_id" required>
                                <option value="">Select Job Order</option>
                                <!-- Job orders will be loaded via AJAX -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_technician_id" class="form-label">Technician *</label>
                            <select class="form-select" id="edit_technician_id" name="technician_id" required>
                                <option value="">Select Technician</option>
                                <!-- Technicians will be loaded via AJAX -->
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_purpose" class="form-label">Purpose </label>
                            <textarea class="form-control" id="edit_purpose" name="purpose" rows="3"
                                placeholder="Enter purpose of this material request"></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6>Requested Items</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="editAddItemBtn">
                                    <i class="bi bi-plus"></i> Add Item
                                </button>
                            </div>
                            <div id="editItemsContainer">
                                <!-- Items will be added dynamically -->
                            </div>
                            <small class="text-muted">Add at least one item to the request.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Approve Material Request Modal -->
<div class="modal fade" id="approveMaterialRequestModal" tabindex="-1"
    aria-labelledby="approveMaterialRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color:#4361EE; background-color:white;">
                <h5 class="modal-title" id="approveMaterialRequestModalLabel">
                    <i class="bi bi-check-circle"></i> Approve Material Request
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="approveMaterialRequestForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div id="approveMaterialRequestContent">
                        <!-- Content will be loaded via AJAX -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Approve Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Material Request Modal -->
<div class="modal fade" id="rejectMaterialRequestModal" tabindex="-1" aria-labelledby="rejectMaterialRequestModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="color:#4361EE; background-color:white;">
                <h5 class="modal-title" id="rejectMaterialRequestModalLabel">
                    <i class="bi bi-x-circle"></i> Reject Material Request
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="rejectMaterialRequestForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason *</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3"
                            placeholder="Enter reason for rejecting this material request" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Reject Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Item Row Template (Hidden) -->
<template id="itemRowTemplate">
    <div class="item-row border rounded p-3 mb-3">
        <div class="row g-2">
            <div class="col-md-5">
                <label class="form-label">Item *</label>
                <select class="form-select item-select" name="items[__index__][item_id]" required>
                    <option value="">Select Item</option>
                    <!-- Items will be loaded via AJAX -->
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Quantity *</label>
                <input type="number" class="form-control quantity-input" name="items[__index__][quantity_requested]"
                    min="1" value="1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Notes</label>
                <input type="text" class="form-control" name="items[__index__][notes]" placeholder="Optional notes">
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-item-btn" title="Remove Item">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
        <div class="item-info mt-2" style="display: none;">
            <small class="text-muted">
                Available Stock: <span class="available-stock">0</span> |
                Category: <span class="item-category">-</span> |
                Unit: <span class="item-unit">-</span>
            </small>
        </div>
    </div>
</template>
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
    border-bottom: 2px solid rgba(0, 0, 0, 0.1);
}

.item-row {
    background: #f8f9fa;
}

.material-request-overview {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

/* Pagination Styling */
.pagination .page-link {
    color: #4361ee;
    border: 1px solid #dee2e6;
}

.pagination .page-item.active .page-link {
    background-color: #4361EE;
    border-color: #4361EE;
    color: white;
}

.pagination .page-item:not(.active):not(.disabled) .page-link:hover {
    background-color: #e9ecef;
    border-color: #dee2e6;
    color: #4361ee;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

/* Stock table specific styling */
#materialRequestsTable tbody tr:hover {
    background-color: #f8f9fa;
}

#materialRequestsTable td {
    vertical-align: middle;
}

/* Responsive design */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }

    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
    
    .pagination {
        flex-wrap: wrap;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let jobOrders = [];
    let items = [];
    let itemIndex = 0;

    // Load form data (job orders, items)
    function loadFormData() {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '{{ route("material-requests.form-data") }}',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // jobOrders harus punya property technicians: array
                        jobOrders = response.jobOrders || [];
                        items = response.items || [];
                        populateDropdowns();
                        resolve(response);
                    } else {
                        toastr.error(response.message ||
                            'Failed to load form data from server.');
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    toastr.error('Failed to load form data. Please check your connection.');
                    reject(error);
                }
            });
        });
    }

    // Populate dropdowns for create & edit modal
    function populateDropdowns() {
        // Create modal
        const createJobOrderSelect = $('#create_job_order_id');
        const createTechnicianSelect = $('#create_technician_id');
        createJobOrderSelect.empty().append('<option value="">Select Job Order</option>');
        jobOrders.forEach(jobOrder => {
            createJobOrderSelect.append(
                `<option value="${jobOrder.id}">${jobOrder.job_number} - ${jobOrder.title}</option>`
            );
        });
        createTechnicianSelect.empty().append('<option value="">Select Technician</option>');

        // Edit modal
        const editJobOrderSelect = $('#edit_job_order_id');
        const editTechnicianSelect = $('#edit_technician_id');
        editJobOrderSelect.empty().append('<option value="">Select Job Order</option>');
        jobOrders.forEach(jobOrder => {
            editJobOrderSelect.append(
                `<option value="${jobOrder.id}">${jobOrder.job_number} - ${jobOrder.title}</option>`
            );
        });
        editTechnicianSelect.empty().append('<option value="">Select Technician</option>');
    }

    // Update technician dropdown based on selected job order
    function updateTechnicianDropdown(jobOrderSelect, technicianSelect, selectedTechnicianId = null) {
        const jobOrderId = jobOrderSelect.val();
        technicianSelect.empty().append('<option value="">Select Technician</option>');
        if (!jobOrderId) return;
        const jobOrder = jobOrders.find(j => j.id == jobOrderId);
        if (jobOrder && jobOrder.technicians && jobOrder.technicians.length > 0) {
            jobOrder.technicians.forEach(tech => {
                technicianSelect.append(
                    `<option value="${tech.id}"${selectedTechnicianId == tech.id ? ' selected' : ''}>${tech.full_name} (${tech.username})</option>`
                );
            });
        }
    }

    // Event: create modal job order change
    $(document).on('change', '#create_job_order_id', function() {
        updateTechnicianDropdown($('#create_job_order_id'), $('#create_technician_id'));
    });

    // Event: edit modal job order change
    $(document).on('change', '#edit_job_order_id', function() {
        updateTechnicianDropdown($('#edit_job_order_id'), $('#edit_technician_id'));
    });

    // Add item row to create/edit form
    function addItemRow(container, itemData = null) {
        const template = document.getElementById('itemRowTemplate');
        const clone = template.content.cloneNode(true);
        const itemRow = clone.querySelector('.item-row');
        const index = itemIndex++;
        itemRow.querySelectorAll('[name]').forEach(element => {
            const name = element.getAttribute('name').replace('__index__', index);
            element.setAttribute('name', name);
        });

        // Populate item dropdown
        const itemSelect = itemRow.querySelector('.item-select');
        itemSelect.innerHTML = '<option value="">Select Item</option>';
        if (items && items.length > 0) {
            items.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = `${item.code} - ${item.name}`;
                option.setAttribute('data-category', item.category ? item.category.name : '');
                option.setAttribute('data-unit', item.unit ? item.unit.abbreviation : '');
                option.setAttribute('data-stock', '0');
                itemSelect.appendChild(option);
            });
        } else {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'No items available';
            option.disabled = true;
            itemSelect.appendChild(option);
        }

        // Set item data if provided (for edit)
        if (itemData) {
            itemSelect.value = itemData.item_id;
            itemRow.querySelector('.quantity-input').value = itemData.quantity_requested;
            itemRow.querySelector('input[name$="[notes]"]').value = itemData.notes || '';
            $(itemSelect).trigger('change');
        }

        // Add event listener for item selection
        $(itemSelect).on('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const itemInfo = itemRow.querySelector('.item-info');
            const availableStock = itemRow.querySelector('.available-stock');
            const itemCategory = itemRow.querySelector('.item-category');
            const itemUnit = itemRow.querySelector('.item-unit');
            if (this.value && selectedOption.textContent.indexOf('No items available') === -1) {
                availableStock.textContent = selectedOption.getAttribute('data-stock') || 'N/A';
                itemCategory.textContent = selectedOption.getAttribute('data-category') || '-';
                itemUnit.textContent = selectedOption.getAttribute('data-unit') || '-';
                itemInfo.style.display = 'block';
            } else {
                itemInfo.style.display = 'none';
            }
        });

        // Remove item button
        itemRow.querySelector('.remove-item-btn').addEventListener('click', function() {
            if (container.children.length > 1) {
                itemRow.remove();
                updateItemIndexes(container);
            } else {
                toastr.warning('At least one item is required.');
            }
        });

        container.appendChild(itemRow);

        // Trigger change for the first item to show info
        if (!itemData && itemSelect.options.length > 1) {
            $(itemSelect).trigger('change');
        }
    }

    // Update item indexes after removal
    function updateItemIndexes(container) {
        const itemRows = container.querySelectorAll('.item-row');
        itemIndex = 0;
        itemRows.forEach((row, index) => {
            row.querySelectorAll('[name]').forEach(element => {
                const oldName = element.getAttribute('name');
                const newName = oldName.replace(/items\[\d+\]/, `items[${index}]`);
                element.setAttribute('name', newName);
            });
        });
        itemIndex = itemRows.length;
    }

    // Initialize create form with one item
    function initializeCreateForm() {
        const container = document.getElementById('itemsContainer');
        container.innerHTML = '';
        itemIndex = 0;
        if (items && items.length > 0) {
            addItemRow(container);
        } else {
            setTimeout(() => {
                if (items && items.length > 0) {
                    addItemRow(container);
                } else {
                    addItemRow(container);
                }
            }, 500);
        }
    }

    // Initialize edit form with existing items
    function initializeEditForm(materialRequest) {
        const container = document.getElementById('editItemsContainer');
        container.innerHTML = '';
        itemIndex = 0;
        if (materialRequest.items && materialRequest.items.length > 0) {
            materialRequest.items.forEach(item => {
                addItemRow(container, {
                    item_id: item.item_id,
                    quantity_requested: item.quantity_requested,
                    notes: item.notes
                });
            });
        } else {
            addItemRow(container);
        }
    }

    // Handle view material request button click
    $('.view-material-request').on('click', function() {
        const materialRequestId = $(this).data('material-request-id');
        $.ajax({
            url: `/material-requests/${materialRequestId}`,
            method: 'GET',
            success: function(response) {
                const mr = response.materialRequest;
                if (!mr) {
                    $('#viewMaterialRequestContent').html(
                        '<div class="alert alert-danger">Failed to load material request details.</div>'
                        );
                    return;
                }
                const getStatusBadgeClass = (status) => {
                    const badgeClasses = {
                        'pending': 'bg-warning',
                        'approved': 'bg-success',
                        'rejected': 'bg-danger',
                        'issued': 'bg-info'
                    };
                    return badgeClasses[status] || 'bg-secondary';
                };
                const getStatusLabel = (status) => {
                    const statusOptions = {
                        'pending': 'Pending',
                        'approved': 'Approved',
                        'rejected': 'Rejected',
                        'issued': 'Issued'
                    };
                    return statusOptions[status] || status;
                };
                const formatDate = (dateString) => {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleString('id-ID');
                };
                const content = `
                    <div class="material-request-overview">
                        <div class="row">
                            <div class="col-md-8">
                                <h3 class="text-primary">Material Request</h3>
                                <p class="text-muted mb-2">
                                    <strong>Request Number:</strong> 
                                    <span class="badge bg-secondary fs-6">${mr.request_number || 'N/A'}</span>
                                </p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Job Order:</strong> ${mr.job_order ? mr.job_order.job_number : 'N/A'} - ${mr.job_order ? mr.job_order.title : 'N/A'}</p>
                                        <p><strong>Technician:</strong> ${mr.technician ? mr.technician.full_name : 'N/A'}</p>
                                        <p><strong>Purpose:</strong> ${mr.purpose || 'N/A'}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Status:</strong> <span class="badge ${getStatusBadgeClass(mr.status)}">${getStatusLabel(mr.status)}</span></p>
                                        ${mr.approved_by ? `<p><strong>Approved By:</strong> ${mr.approver ? mr.approver.full_name : 'N/A'}</p>` : ''}
                                        ${mr.approved_at ? `<p><strong>Approved At:</strong> ${formatDate(mr.approved_at)}</p>` : ''}
                                        ${mr.rejection_reason ? `<p><strong>Rejection Reason:</strong> ${mr.rejection_reason}</p>` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="card bg-light mb-3">
                                    <div class="card-body text-center">
                                        <h2 class="text-primary mb-0">${response.items_count || 0}</h2>
                                        <small class="text-muted">Total Items</small>
                                    </div>
                                </div>
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h2 class="text-success mb-0">${response.total_approved || 0}</h2>
                                        <small class="text-muted">Total Approved</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h5>Requested Items</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Code</th>
                                            <th>Item Name</th>
                                            <th>Category</th>
                                            <th>Unit</th>
                                            <th>Requested Qty</th>
                                            <th>Approved Qty</th>
                                            <th>Issued Qty</th>
                                            <th>Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${mr.items && mr.items.length > 0 ? mr.items.map(item => `
                                            <tr>
                                                <td>${item.item ? item.item.code : 'N/A'}</td>
                                                <td>${item.item ? item.item.name : 'N/A'}</td>
                                                <td>${item.item && item.item.category ? item.item.category.name : '-'}</td>
                                                <td>${item.item && item.item.unit ? item.item.unit.abbreviation : '-'}</td>
                                                <td>${item.quantity_requested || 0}</td>
                                                <td>${item.quantity_approved !== null && item.quantity_approved !== undefined ? item.quantity_approved : '-'}</td>
                                                <td>${item.quantity_issued || 0}</td>
                                                <td>${item.notes || '-'}</td>
                                            </tr>
                                        `).join('') : `
                                            <tr>
                                                <td colspan="8" class="text-center text-muted">No items found</td>
                                            </tr>
                                        `}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                `;
                $('#viewMaterialRequestContent').html(content);
            },
            error: function(xhr, status, error) {
                let errorMessage = 'Failed to load material request details.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                $('#viewMaterialRequestContent').html(`
                    <div class="alert alert-danger">
                        <h5>Error Loading Details</h5>
                        <p>${errorMessage}</p>
                        <small>Status: ${xhr.status} - ${xhr.statusText}</small>
                    </div>
                `);
            }
        });
    });

    $('.edit-material-request').on('click', function() {
        const materialRequest = $(this).data('material-request');
        // Load dropdowns first
        loadFormData().then(() => {
            // Set job order value
            $('#edit_job_order_id').val(materialRequest.job_order_id);
            // Populate technician dropdown for selected job order
            updateTechnicianDropdown($('#edit_job_order_id'), $('#edit_technician_id'),
                materialRequest.technician_id);
            // Set technician value (after dropdown is populated)
            $('#edit_technician_id').val(materialRequest.technician_id);
            // Set other fields
            $('#edit_purpose').val(materialRequest.purpose);
            initializeEditForm(materialRequest);
            $('#editMaterialRequestForm').attr('action',
                `/material-requests/${materialRequest.id}`);
        });
    });

    // Handle approve material request button click
    $('.approve-material-request').on('click', function() {
        const materialRequestId = $(this).data('material-request-id');
        $.ajax({
            url: `/material-requests/${materialRequestId}`,
            method: 'GET',
            success: function(response) {
                const mr = response.materialRequest;
                let itemsHtml = '';
                mr.items.forEach(item => {
                    itemsHtml += `
                        <div class="row mb-3 border-bottom pb-2">
                            <div class="col-md-6">
                                <strong>${item.item.code} - ${item.item.name}</strong><br>
                                <small class="text-muted">
                                    Category: ${item.item.category ? item.item.category.name : '-'} | 
                                    Unit: ${item.item.unit ? item.item.unit.abbreviation : '-'}
                                </small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Requested</label>
                                <input type="number" class="form-control" value="${item.quantity_requested}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Approved *</label>
                                <input type="number" class="form-control approved-quantity" 
                                       name="approved_quantities[${item.id}]" 
                                       value="${item.quantity_requested}" 
                                       min="0" max="${item.quantity_requested}" required>
                            </div>
                        </div>
                    `;
                });
                // Di dalam bagian approve modal content - tambahkan informasi stock
                const content = `
    <p>You are about to approve this material request. Please review the quantities:</p>
    <div class="mb-3">
        <strong>Request Number:</strong> ${mr.request_number}<br>
        <strong>Job Order:</strong> ${mr.job_order.job_number} - ${mr.job_order.title}<br>
        <strong>Technician:</strong> ${mr.technician.full_name}<br>
        <strong>Purpose:</strong> ${mr.purpose || '-'}
    </div>
    <h6>Items</h6>
    ${mr.items.map(item => `
        <div class="row mb-3 border-bottom pb-2">
            <div class="col-md-6">
                <strong>${item.item.code} - ${item.item.name}</strong><br>
                <small class="text-muted">
                    Category: ${item.item.category ? item.item.category.name : '-'} | 
                    Unit: ${item.item.unit ? item.item.unit.abbreviation : '-'}
                </small>
                <br>
                <small class="${item.item.current_stock < item.quantity_requested ? 'text-danger' : 'text-success'}">
                    Available Stock: ${item.item.current_stock} ${item.item.unit ? item.item.unit.abbreviation : ''}
                </small>
            </div>
            <div class="col-md-2">
                <label class="form-label">Requested</label>
                <input type="number" class="form-control" value="${item.quantity_requested}" readonly>
            </div>
            <div class="col-md-2">
                <label class="form-label">Approved *</label>
                <input type="number" class="form-control approved-quantity" 
                       name="approved_quantities[${item.id}]" 
                       value="${item.quantity_requested}" 
                       min="0" max="${item.quantity_requested}" 
                       data-available-stock="${item.item.current_stock}"
                       required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Stock After</label>
                <input type="number" class="form-control stock-after" 
                       value="${item.item.current_stock - item.quantity_requested}" 
                       readonly>
                <small class="stock-warning text-danger" style="display: none;">
                    Insufficient Stock!
                </small>
            </div>
        </div>
    `).join('')}
`;

                $('#approveMaterialRequestContent').html(content);

                // **TAMBAHKAN: Real-time stock validation**
                $(document).on('input', '.approved-quantity', function() {
                    const approvedQty = parseInt($(this).val()) || 0;
                    const availableStock = parseInt($(this).data(
                        'available-stock')) || 0;
                    const stockAfterInput = $(this).closest('.row').find(
                        '.stock-after');
                    const stockWarning = $(this).closest('.row').find(
                        '.stock-warning');

                    const stockAfter = availableStock - approvedQty;
                    stockAfterInput.val(stockAfter);

                    if (stockAfter < 0) {
                        stockWarning.show();
                        stockAfterInput.addClass('is-invalid');
                    } else {
                        stockWarning.hide();
                        stockAfterInput.removeClass('is-invalid');
                    }
                });
                $('#approveMaterialRequestForm').attr('action',
                    `/material-requests/${materialRequestId}/approve`);
            },
            error: function(xhr) {
                toastr.error('Failed to load material request for approval.');
            }
        });
    });

    // Handle reject material request button click
    $('.reject-material-request').on('click', function() {
        const materialRequestId = $(this).data('material-request-id');
        $('#rejectMaterialRequestForm').attr('action',
            `/material-requests/${materialRequestId}/reject`);
    });

    // Add item button handlers
    $('#addItemBtn').on('click', function() {
        addItemRow(document.getElementById('itemsContainer'));
    });
    $('#editAddItemBtn').on('click', function() {
        addItemRow(document.getElementById('editItemsContainer'));
    });

    // Handle form submissions
    $('#createMaterialRequestForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const jobOrderId = $('#create_job_order_id').val();
        const technicianId = $('#create_technician_id').val();
        //const purpose = $('#create_purpose').val();
        if (!jobOrderId || !technicianId ) {
            toastr.error('Please fill all required fields.');
            return;
        }
        const itemRows = document.getElementById('itemsContainer').querySelectorAll('.item-row');
        if (itemRows.length === 0) {
            toastr.error('Please add at least one item to the request.');
            return;
        }
        let validItems = true;
        itemRows.forEach(row => {
            const itemSelect = row.querySelector('.item-select');
            if (!itemSelect.value || itemSelect.value === '') {
                validItems = false;
                toastr.error('Please select an item for all rows.');
                return;
            }
        });
        if (!validItems) return;
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#createMaterialRequestModal').modal('hide');
                form[0].reset();
                initializeCreateForm();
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
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to create material request. Please try again.');
                }
            }
        });
    });

    $('#editMaterialRequestForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#editMaterialRequestModal').modal('hide');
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
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to update material request. Please try again.');
                }
            }
        });
    });

    $('#approveMaterialRequestForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#approveMaterialRequestModal').modal('hide');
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
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to approve material request. Please try again.');
                }
            }
        });
    });

    $('#rejectMaterialRequestForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#rejectMaterialRequestModal').modal('hide');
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
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to reject material request. Please try again.');
                }
            }
        });
    });

    $('#issueMaterialRequestForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#issueMaterialRequestModal').modal('hide');
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    toastr.error(xhr.responseJSON?.message);
                } else {
                    toastr.error('Failed to issue material request. Please try again.');
                }
            }
        });
    });

    // Handle delete with AJAX for better feedback
    $('.delete-material-request-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        if (confirm(
                'Are you sure you want to delete this material request? This action cannot be undone.'
            )) {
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
                        toastr.error(xhr.responseJSON?.message);
                    } else {
                        toastr.error(
                            'Failed to delete material request. Please try again.');
                    }
                }
            });
        }
    });

    // Load form data when modal is shown
    $('#createMaterialRequestModal').on('show.bs.modal', function() {
        loadFormData().then(() => {
            initializeCreateForm();
        }).catch(error => {
            initializeCreateForm();
        });
    });

    $('#editMaterialRequestModal').on('show.bs.modal', function() {
        loadFormData();
    });

    // Reset modals when closed
    $('#createMaterialRequestModal, #editMaterialRequestModal, #rejectMaterialRequestModal').on(
        'hidden.bs.modal',
        function() {
            $(this).find('form')[0].reset();
            if (this.id === 'createMaterialRequestModal') {
                initializeCreateForm();
            }
        });

    // Auto submit when per_page changes
    $('select[name="per_page"]').on('change', function() {
        $(this).closest('form').submit();
    });
});
</script>
@endpush