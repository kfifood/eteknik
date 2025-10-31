@extends('layouts.app')
@section('title', 'Job Order')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Job Orders Management</h1>
        <button type="button" class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createJobOrderModal"
            style="background-color: #4361EE; color: white;">
            <i class="bi bi-plus-circle"></i> Create Job Order
        </button>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('job-orders.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control"
                        placeholder="Search by job number, title, location..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(App\Models\JobOrder::getStatusOptions() as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <option value="">All Priority</option>
                        @foreach(App\Models\JobOrder::getPriorityOptions() as $value => $label)
                        <option value="{{ $value }}" {{ request('priority') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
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
                    <button type="submit" class="btn btn-filter w-100" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Job Orders Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="jobOrdersTable">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Job Number</th>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Technician</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $startNumber = ($jobOrders->currentPage() - 1) * $jobOrders->perPage() + 1;
                        @endphp
                        @forelse($jobOrders as $index => $jobOrder)
                        <tr class="{{ $jobOrder->is_overdue ? 'table-warning' : '' }}">
                            <td class="text-center">
                                <strong>{{ $startNumber + $index }}</strong>
                            </td>
                            <td>
                                <strong>{{ $jobOrder->job_number }}</strong>
                                @if($jobOrder->is_overdue)
                                <span class="badge bg-danger ms-1" title="Overdue">!</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($jobOrder->title, 50) }}</td>
                            <td>{{ $jobOrder->location }}</td>
                            <td>
                                @if($jobOrder->technician_id)
                                @php
                                $technicianIds = explode(',', $jobOrder->technician_id);
                                $technicians = App\Models\User::whereIn('id', $technicianIds)->get();
                                @endphp
                                @foreach($technicians as $tech)
                                <span class="badge bg-primary mb-1">{{ $tech->full_name }}</span>
                                @if(!$loop->last)<br>@endif
                                @endforeach
                                @else
                                <span class="text-muted">No Technician</span>
                                @endif
                            </td>
                            <td>{{ $jobOrder->start_date->format('d/m/Y') }}</td>
                            <td>{{ $jobOrder->end_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $jobOrder->getPriorityBadgeClass() }}">
                                    {{ App\Models\JobOrder::getPriorityOptions()[$jobOrder->priority] }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $jobOrder->getStatusBadgeClass() }}">
                                    {{ App\Models\JobOrder::getStatusOptions()[$jobOrder->status] }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info view-job-order" data-bs-toggle="modal"
                                        data-bs-target="#viewJobOrderModal" data-job-order-id="{{ $jobOrder->id }}"
                                        title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-warning edit-job-order" data-bs-toggle="modal"
                                        data-bs-target="#editJobOrderModal" data-job-order="{{ json_encode([
        'id' => $jobOrder->id,
        'job_number' => $jobOrder->job_number,
        'title' => $jobOrder->title,
        'description' => $jobOrder->description,
        'location' => $jobOrder->location,
        'technician_id' => $jobOrder->technician_id,
        'supervisor_id' => $jobOrder->supervisor_id,
        'start_date' => $jobOrder->start_date->format('Y-m-d'),
        'end_date' => $jobOrder->end_date->format('Y-m-d'),
        'priority' => $jobOrder->priority,
        'status' => $jobOrder->status
    ]) }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-success update-status-job-order"
                                        data-bs-toggle="modal" data-bs-target="#updateStatusModal"
                                        data-job-order-id="{{ $jobOrder->id }}"
                                        data-current-status="{{ $jobOrder->status }}" title="Update Status">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                    <form action="{{ route('job-orders.destroy', $jobOrder) }}" method="POST"
                                        class="d-inline delete-job-order-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete"
                                            {{ $jobOrder->material_requests_count > 0 || $jobOrder->tool_loans_count > 0 ? 'disabled' : '' }}>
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
                                <p class="mt-2 mb-0">No job orders found</p>
                                @if(request()->hasAny(['search', 'status', 'priority']))
                                <a href="{{ route('job-orders.index') }}" class="btn btn-sm btn-primary mt-2">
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
            @if($jobOrders->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $jobOrders->firstItem() }} to {{ $jobOrders->lastItem() }} of {{ $jobOrders->total() }} entries
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous Page Link -->
                        @if ($jobOrders->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $jobOrders->previousPageUrl() }}" rel="prev">&laquo;</a>
                            </li>
                        @endif

                        <!-- Pagination Elements -->
                        @foreach ($jobOrders->getUrlRange(1, $jobOrders->lastPage()) as $page => $url)
                            @if ($page == $jobOrders->currentPage())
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
                        @if ($jobOrders->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $jobOrders->nextPageUrl() }}" rel="next">&raquo;</a>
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
        </div>
    </div>
</div>

<!-- Create Job Order Modal -->
<div class="modal fade" id="createJobOrderModal" tabindex="-1" aria-labelledby="createJobOrderModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="createJobOrderModalLabel">
                    <i class="bi bi-plus-circle"></i> Create New Job Order
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="createJobOrderForm" action="{{ route('job-orders.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Job Number Field -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_job_number" class="form-label">Job Number</label>
                            <div class="input-group">
                                <input type="text" class="form-control @error('job_number') is-invalid @enderror"
                                    id="create_job_number" name="job_number" value="{{ old('job_number') }}"
                                    placeholder="Enter job number or leave empty for auto-generation">
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" 
                                       id="auto_generate_job_number" name="auto_generate_job_number" value="1" checked>
                                <label class="form-check-label" for="auto_generate_job_number">
                                    Auto-generate job number from system
                                </label>
                            </div>
                            @error('job_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_title" class="form-label">Job Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                id="create_title" name="title" value="{{ old('title') }}" placeholder="Enter job title"
                                required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_description" class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="create_description" name="description" rows="3" placeholder="Enter job description"
                                required>{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_location" class="form-label">Location *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                id="create_location" name="location" value="{{ old('location') }}"
                                placeholder="Enter job location" required>
                            @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="create_priority" class="form-label">Priority *</label>
                            <select class="form-select @error('priority') is-invalid @enderror" id="create_priority"
                                name="priority" required>
                                <option value="">Select Priority</option>
                                @foreach(App\Models\JobOrder::getPriorityOptions() as $value => $label)
                                <option value="{{ $value }}" {{ old('priority') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Technician *</label>
                            <div id="technician-container">
                                <!-- Dropdown technician pertama -->
                                <div class="technician-row mb-2">
                                    <select class="form-select technician-select" name="technician_id[]" required>
                                        <option value="">Select Technician</option>
                                        <!-- Technicians will be loaded via AJAX -->
                                    </select>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-technician-btn">
                                <i class="bi bi-plus-circle"></i> Add Technician
                            </button>
                            <small class="form-text text-muted">
                                Click "Add Technician" to assign multiple technicians
                            </small>
                            @error('technician_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="create_supervisor_id" class="form-label">Supervisor</label>
                            <select class="form-select @error('supervisor_id') is-invalid @enderror"
                                id="create_supervisor_id" name="supervisor_id">
                                <option value="">Select Supervisor (Optional)</option>
                                <!-- Supervisors will be loaded via AJAX -->
                            </select>
                            @error('supervisor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_start_date" class="form-label">Start Date *</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                id="create_start_date" name="start_date" value="{{ old('start_date') }}" required>
                            @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="create_end_date" class="form-label">End Date *</label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                id="create_end_date" name="end_date" value="{{ old('end_date') }}" required>
                            @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-create" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Create Job Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Job Order Modal -->
<div class="modal fade" id="viewJobOrderModal" tabindex="-1" aria-labelledby="viewJobOrderModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="viewJobOrderModalLabel">
                    <i class="bi bi-eye"></i> Job Order Details
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="viewJobOrderContent">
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

<!-- Edit Job Order Modal -->
<div class="modal fade" id="editJobOrderModal" tabindex="-1" aria-labelledby="editJobOrderModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="editJobOrderModalLabel">
                    <i class="bi bi-pencil"></i> Edit Job Order
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editJobOrderForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- Job Number Field (Readonly for Edit) -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_job_number" class="form-label">Job Number</label>
                            <input type="text" class="form-control" id="edit_job_number" name="job_number" readonly>
                            <small class="form-text text-muted">Job number cannot be changed after creation</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_title" class="form-label">Job Title *</label>
                            <input type="text" class="form-control" id="edit_title" name="title"
                                placeholder="Enter job title" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_description" class="form-label">Description *</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"
                                placeholder="Enter job description" required></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_location" class="form-label">Location *</label>
                            <input type="text" class="form-control" id="edit_location" name="location"
                                placeholder="Enter job location" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_priority" class="form-label">Priority *</label>
                            <select class="form-select" id="edit_priority" name="priority" required>
                                <option value="">Select Priority</option>
                                @foreach(App\Models\JobOrder::getPriorityOptions() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Technician *</label>
                            <div id="edit-technician-container">
                                <!-- Dropdown technician akan diisi via JavaScript -->
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2"
                                id="edit-add-technician-btn">
                                <i class="bi bi-plus-circle"></i> Add Technician
                            </button>
                            <small class="form-text text-muted">
                                Click "Add Technician" to assign multiple technicians
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_supervisor_id" class="form-label">Supervisor</label>
                            <select class="form-select" id="edit_supervisor_id" name="supervisor_id">
                                <option value="">Select Supervisor (Optional)</option>
                                <!-- Supervisors will be loaded via AJAX -->
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_start_date" class="form-label">Start Date *</label>
                            <input type="date" class="form-control" id="edit_start_date" name="start_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_end_date" class="form-label">End Date *</label>
                            <input type="date" class="form-control" id="edit_end_date" name="end_date" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_status" class="form-label">Status *</label>
                            <select class="form-select" id="edit_status" name="status" required>
                                @foreach(App\Models\JobOrder::getStatusOptions() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-update" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Update Job Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Status Modal (tetap sama) -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="updateStatusModalLabel">
                    <i class="bi bi-arrow-repeat"></i> Update Job Order Status
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="updateStatusForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="update_status" class="form-label">New Status *</label>
                        <select class="form-select" id="update_status" name="status" required>
                            @foreach(App\Models\JobOrder::getStatusOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-status" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Update Status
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
    border-bottom: 2px solid rgba(0, 0, 0, 0.1);
}

.job-order-overview {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

.technician-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.remove-technician {
    color: #dc3545;
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    padding: 0;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.remove-technician:hover {
    color: #b02a37;
}

.technician-select {
    flex: 1;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let technicians = [];
    let supervisors = [];

    // ==================== SWEETALERT CONFIGURATION ====================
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
    function showConfirm(title, text, confirmButtonText = 'Yes, do it!') {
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

    // ==================== FORM DATA MANAGEMENT ====================
    
    // Load technicians and supervisors via AJAX
    function loadFormData(callback = null) {
        $.ajax({
            url: '/job-orders/form-data',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    technicians = response.technicians || [];
                    supervisors = response.supervisors || [];
                    populateDropdowns();
                    if (callback && typeof callback === 'function') callback();
                } else {
                    showError(response.message || 'Failed to load form data.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading form data:', error);
                showError('Failed to load technicians and supervisors. Please check your connection.');
            }
        });
    }

    // Populate supervisor dropdowns and initialize technician containers
    function populateDropdowns() {
        const createSupervisorSelect = $('#create_supervisor_id');
        const editSupervisorSelect = $('#edit_supervisor_id');
        
        createSupervisorSelect.empty().append('<option value="">Select Supervisor (Optional)</option>');
        editSupervisorSelect.empty().append('<option value="">Select Supervisor (Optional)</option>');
        
        supervisors.forEach(supervisor => {
            createSupervisorSelect.append(`<option value="${supervisor.id}">${supervisor.full_name} (${supervisor.username})</option>`);
            editSupervisorSelect.append(`<option value="${supervisor.id}">${supervisor.full_name} (${supervisor.username})</option>`);
        });
        
        initializeTechnicianContainers();
    }

    // ==================== TECHNICIAN MANAGEMENT ====================
    
    // Add technician dropdown row
    function addTechnicianDropdown(containerId, technicians, selectedValue = '') {
        const container = $(`#${containerId}`);
        const newRow = $(`
            <div class="technician-row mb-2">
                <select class="form-select technician-select" name="technician_id[]" required>
                    <option value="">Select Technician</option>
                </select>
                <button type="button" class="btn remove-technician" title="Remove Technician">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>
        `);
        
        const select = newRow.find('.technician-select');
        technicians.forEach(tech => {
            select.append(`<option value="${tech.id}">${tech.full_name} (${tech.username})</option>`);
        });
        
        if (selectedValue) {
            select.val(selectedValue);
        }
        
        newRow.find('.remove-technician').on('click', function() {
            if (container.find('.technician-row').length > 1) {
                $(this).closest('.technician-row').remove();
            } else {
                showWarning('At least one technician is required.');
            }
        });
        
        container.append(newRow);
    }

    // Initialize technician containers for create modal
    function initializeTechnicianContainers() {
        $('#technician-container').empty();
        $('#edit-technician-container').empty();
        addTechnicianDropdown('technician-container', technicians);
    }

    // Parse technician_id string to array
    function parseTechnicianIds(technicianId) {
        if (Array.isArray(technicianId)) return technicianId;
        if (typeof technicianId === 'string' && technicianId.includes(',')) {
            return technicianId.split(',').map(id => id.trim());
        }
        if (technicianId) return [technicianId];
        return [];
    }

    // Validate technician selection
    function validateTechnicianSelection() {
        const technicianSelects = $('.technician-select');
        let hasSelection = false;
        const selectedValues = [];
        let hasDuplicate = false;
        
        technicianSelects.each(function() {
            const value = $(this).val();
            if (value) {
                hasSelection = true;
                if (selectedValues.includes(value)) {
                    hasDuplicate = true;
                    $(this).addClass('is-invalid');
                } else {
                    selectedValues.push(value);
                    $(this).removeClass('is-invalid');
                }
            }
        });
        
        if (!hasSelection) {
            showError('Please select at least one technician.');
            return false;
        }
        
        if (hasDuplicate) {
            showError('Duplicate technicians are not allowed.');
            return false;
        }
        
        return true;
    }

    // ==================== JOB NUMBER MANAGEMENT ====================
    
    // Auto-generate job number suggestion
    function generateJobNumberSuggestion() {
        $.ajax({
            url: '{{ route("job-orders.generate-job-number") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#create_job_number').attr('placeholder', 'Contoh: ' + response.suggested_job_number);
                    if ($('#auto_generate_job_number').is(':checked')) {
                        $('#create_job_number').val(response.suggested_job_number);
                    }
                }
            },
            error: function(xhr) {
                console.error('Error generating job number:', xhr);
                showError('Failed to generate job number suggestion.');
            }
        });
    }

    // Toggle auto-generate job number
    $('#auto_generate_job_number').on('change', function() {
        const jobNumberField = $('#create_job_number');
        if ($(this).is(':checked')) {
            jobNumberField.prop('readonly', true);
            jobNumberField.addClass('bg-light');
            generateJobNumberSuggestion();
        } else {
            jobNumberField.prop('readonly', false);
            jobNumberField.removeClass('bg-light');
            jobNumberField.val('');
            jobNumberField.attr('placeholder', 'Enter job number');
        }
    });

    // ==================== EVENT HANDLERS ====================
    
    // Add technician button handlers
    $('#add-technician-btn').on('click', function() {
        addTechnicianDropdown('technician-container', technicians);
    });
    
    $('#edit-add-technician-btn').on('click', function() {
        addTechnicianDropdown('edit-technician-container', technicians);
    });

    // Edit job order modal handler
    $('.edit-job-order').on('click', function() {
        const jobOrder = $(this).data('job-order');
        
        // Populate basic form fields
        $('#edit_job_number').val(jobOrder.job_number);
        $('#edit_title').val(jobOrder.title);
        $('#edit_description').val(jobOrder.description);
        $('#edit_location').val(jobOrder.location);
        $('#edit_priority').val(jobOrder.priority);
        $('#edit_status').val(jobOrder.status);
        $('#edit_start_date').val(jobOrder.start_date);
        $('#edit_end_date').val(jobOrder.end_date);

        // Load dropdowns and set technician/supervisor after loaded
        loadFormData(function() {
            $('#edit-technician-container').empty();
            const technicianIds = parseTechnicianIds(jobOrder.technician_id);
            
            if (technicianIds.length > 0) {
                technicianIds.forEach(techId => {
                    addTechnicianDropdown('edit-technician-container', technicians, techId);
                });
            } else {
                addTechnicianDropdown('edit-technician-container', technicians);
            }
            
            $('#edit_supervisor_id').val(jobOrder.supervisor_id);
        });

        $('#editJobOrderForm').attr('action', `/job-orders/${jobOrder.id}`);
    });

    // Update status modal handler
    $('.update-status-job-order').on('click', function() {
        const jobOrderId = $(this).data('job-order-id');
        const currentStatus = $(this).data('current-status');
        $('#update_status').val(currentStatus);
        $('#updateStatusForm').attr('action', `/job-orders/${jobOrderId}/update-status`);
    });

    // ==================== FORM SUBMISSIONS ====================
    
    // Create job order form submit
    $('#createJobOrderForm').on('submit', function(e) {
        e.preventDefault();
        
        if (!validateTechnicianSelection()) return;
        
        const form = $(this);
        const title = $('#create_title').val();
        const description = $('#create_description').val();
        const location = $('#create_location').val();
        const startDate = $('#create_start_date').val();
        const endDate = $('#create_end_date').val();
        const priority = $('#create_priority').val();
        
        // Basic validation
        if (!title || !description || !location || !startDate || !endDate || !priority) {
            showError('Please fill all required fields.');
            return;
        }
        
        if (new Date(startDate) > new Date(endDate)) {
            showError('End date must be after start date.');
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Creating Job Order...',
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
                $('#createJobOrderModal').modal('hide');
                form[0].reset();
                
                if (response.generated_job_number) {
                    showSuccess('Job Order created successfully with generated number: ' + response.generated_job_number);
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
                    showError(xhr.responseJSON?.message || 'Failed to create job order. Please try again.');
                }
            }
        });
    });

    // Edit job order form submit
    $('#editJobOrderForm').on('submit', function(e) {
        e.preventDefault();
        
        if (!validateTechnicianSelection()) return;
        
        const form = $(this);

        // Show loading
        Swal.fire({
            title: 'Updating Job Order...',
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
                $('#editJobOrderModal').modal('hide');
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
                    showError(xhr.responseJSON?.message || 'Failed to update job order. Please try again.');
                }
            }
        });
    });

    // Update status form submit
    $('#updateStatusForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        // Show loading
        Swal.fire({
            title: 'Updating Status...',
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
                $('#updateStatusModal').modal('hide');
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
                    showError(xhr.responseJSON?.message || 'Failed to update status. Please try again.');
                }
            }
        });
    });

    // Delete job order form submit dengan SweetAlert
    $('.delete-job-order-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const jobNumber = form.closest('tr').find('td:nth-child(2)').text().trim();
        
        showConfirm(
            'Are you sure?',
            `You are about to delete job order "${jobNumber}". This action cannot be undone!`,
            'Yes, delete it!'
        ).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting Job Order...',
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
                            showError('Failed to delete job order. Please try again.');
                        }
                    }
                });
            }
        });
    });

    // ==================== MODAL MANAGEMENT ====================
    
    // Load form data when modals are opened
    $('#createJobOrderModal').on('show.bs.modal', function() {
        loadFormData();
        generateJobNumberSuggestion();
        $('#auto_generate_job_number').prop('checked', true).trigger('change');
    });
    
    $('#editJobOrderModal').on('show.bs.modal', function() {
        loadFormData();
    });

    // Reset technician containers when modals are closed
    $('#createJobOrderModal').on('hidden.bs.modal', function() {
        $('#technician-container').empty();
        addTechnicianDropdown('technician-container', technicians);
        $(this).find('form')[0].reset();
        $('#auto_generate_job_number').prop('checked', true).trigger('change');
    });
    
    $('#editJobOrderModal').on('hidden.bs.modal', function() {
        $('#edit-technician-container').empty();
        $(this).find('form')[0].reset();
    });

    // Reset forms when modals are closed
    $('#updateStatusModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
    });

    // ==================== VIEW JOB ORDER MODAL ====================
    
    // View job order modal handler
    $('.view-job-order').on('click', function() {
        const jobOrderId = $(this).data('job-order-id');
        
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Please wait while we load job order details',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.ajax({
            url: `/job-orders/${jobOrderId}`,
            method: 'GET',
            success: function(response) {
                Swal.close();
                const jobOrder = response.jobOrder;
                if (!jobOrder) {
                    showError('Job order data not found.');
                    return;
                }
                
                const supervisorName = jobOrder.supervisor ? jobOrder.supervisor.full_name : 'Not Assigned';
                const materialRequests = jobOrder.material_requests || [];
                const toolLoans = jobOrder.tool_loans || [];
                
                let technicianNames = 'No Technician Assigned';
                if (jobOrder.technicians && jobOrder.technicians.length > 0) {
                    technicianNames = jobOrder.technicians.map(tech => tech.full_name).join(', ');
                }
                
                const content = `
                <div class="job-order-overview">
                    <div class="row">
                        <div class="col-md-8">
                            <h3 class="text-primary">${jobOrder.title || 'No Title'}</h3>
                            <p class="text-muted mb-2">
                                <strong>Job Number:</strong> 
                                <span class="badge bg-secondary fs-6">${jobOrder.job_number || 'N/A'}</span>
                                ${response.is_overdue ? '<span class="badge bg-danger ms-2">Overdue</span>' : ''}
                            </p>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Location:</strong> ${jobOrder.location || 'N/A'}</p>
                                    <p><strong>Technician(s):</strong> ${technicianNames}</p>
                                    <p><strong>Supervisor:</strong> ${supervisorName}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Priority:</strong> <span class="badge ${getPriorityBadgeClass(jobOrder.priority)}">${getPriorityLabel(jobOrder.priority)}</span></p>
                                    <p><strong>Status:</strong> <span class="badge ${getStatusBadgeClass(jobOrder.status)}">${getStatusLabel(jobOrder.status)}</span></p>
                                    <p><strong>Duration:</strong> ${formatDate(jobOrder.start_date)} to ${formatDate(jobOrder.end_date)}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="card bg-light mb-3">
                                <div class="card-body text-center">
                                    <h2 class="text-primary mb-0">${response.material_requests_count || 0}</h2>
                                    <small class="text-muted">Material Requests</small>
                                </div>
                            </div>
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h2 class="text-primary mb-0">${response.tool_loans_count || 0}</h2>
                                    <small class="text-muted">Tool Loans</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-12">
                        <h5>Description</h5>
                        <p class="text-muted">${jobOrder.description || 'No description provided'}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h5>Material Requests</h5>
                        ${materialRequests.length > 0 ? `
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Request No.</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${materialRequests.map(request => `
                                            <tr>
                                                <td>${request.request_number || 'N/A'}</td>
                                                <td><span class="badge ${getRequestStatusBadge(request.status)}">${request.status || 'N/A'}</span></td>
                                                <td>${formatDate(request.created_at)}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        ` : '<p class="text-muted">No material requests</p>'}
                    </div>
                    <div class="col-md-6">
                        <h5>Tool Loans</h5>
                        ${toolLoans.length > 0 ? `
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Loan No.</th>
                                            <th>Status</th>
                                            <th>Loan Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${toolLoans.map(loan => `
                                            <tr>
                                                <td>${loan.loan_number || 'N/A'}</td>
                                                <td><span class="badge ${getLoanStatusBadge(loan.status)}">${loan.status || 'N/A'}</span></td>
                                                <td>${formatDate(loan.loan_date)}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        ` : '<p class="text-muted">No tool loans</p>'}
                    </div>
                </div>
                `;
                
                $('#viewJobOrderContent').html(content);
            },
            error: function(xhr) {
                Swal.close();
                console.error('Error loading job order details:', xhr);
                showError('Failed to load job order details. Please try again.');
            }
        });
    });

    // ==================== HELPER FUNCTIONS ====================
    
    // Helper functions for badge classes and labels
    function getPriorityBadgeClass(priority) {
        const classes = { 
            1: 'bg-secondary', 
            2: 'bg-info', 
            3: 'bg-warning', 
            4: 'bg-danger' 
        };
        return classes[priority] || 'bg-secondary';
    }
    
    function getStatusBadgeClass(status) {
        const classes = { 
            'pending': 'bg-warning', 
            'in_progress': 'bg-primary', 
            'completed': 'bg-success', 
            'cancelled': 'bg-danger' 
        };
        return classes[status] || 'bg-secondary';
    }
    
    function getRequestStatusBadge(status) {
        const classes = { 
            'approved': 'bg-success', 
            'pending': 'bg-warning', 
            'rejected': 'bg-danger', 
            'issued': 'bg-info' 
        };
        return classes[status] || 'bg-secondary';
    }
    
    function getLoanStatusBadge(status) {
        const classes = { 
            'returned': 'bg-success', 
            'on_loan': 'bg-primary', 
            'pending': 'bg-warning', 
            'approved': 'bg-info', 
            'rejected': 'bg-danger' 
        };
        return classes[status] || 'bg-secondary';
    }
    
    function getPriorityLabel(priority) {
        const labels = { 
            1: 'Low', 
            2: 'Medium', 
            3: 'High', 
            4: 'Urgent' 
        };
        return labels[priority] || 'Unknown';
    }
    
    function getStatusLabel(status) {
        const labels = { 
            'pending': 'Pending', 
            'in_progress': 'In Progress', 
            'completed': 'Completed', 
            'cancelled': 'Cancelled' 
        };
        return labels[status] || 'Unknown';
    }
    
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID');
    }

    // ==================== INITIALIZATION ====================
    
    // Initialize auto-generate job number on page load
    $('#auto_generate_job_number').prop('checked', true);
    
    // Pre-load form data for better user experience
    loadFormData().catch(error => {
        console.log('Initial form data load failed, will retry when modal opens');
    });
});
</script>
@endpush