@extends('layouts.app')
@section('title', 'Tool Loans')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tool Loans Management</h1>
        <button type="button" class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createToolLoanModal"
            style="background-color:#4361EE; color:white;">
            <i class="bi bi-plus-circle"></i> Create Tool Loan
        </button>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('tool-loans.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                        placeholder="Search by loan number, purpose, location..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(App\Models\ToolLoan::getStatusOptions() as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="per_page" class="form-select">
                        <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5 per page</option>
                        <option value="10" {{ request('per_page', 5) == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page', 5) == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page', 5) == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page', 5) == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-filter w-100" style="background-color:#4361EE; color:white;">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tool Loans Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="toolLoansTable">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Loan No.</th>
                            <th>Technician</th>
                            <th>Job Order</th>
                            <th>Purpose</th>
                            <th>Location</th>
                            <th>Loan Date</th>
                            <th>Return Date</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Returned By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $startNumber = ($toolLoans->currentPage() - 1) * $toolLoans->perPage() + 1;
                        @endphp
                        @forelse($toolLoans as $index => $toolLoan)
                        <tr class="{{ $toolLoan->is_overdue ? 'table-warning' : '' }}">
                            <td class="text-center">
                                <strong>{{ $startNumber + $index }}</strong>
                            </td>
                            <td>
                                <strong>{{ $toolLoan->loan_number }}</strong>
                                @if($toolLoan->is_overdue)
                                <span class="badge bg-danger ms-1" title="Overdue">!</span>
                                @endif
                            </td>
                            <td>{{ $toolLoan->technician->full_name }}</td>
                            <td>
                                @if($toolLoan->jobOrder)
                                <div>
                                    <strong>{{ $toolLoan->jobOrder->job_number }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($toolLoan->jobOrder->title, 30) }}</small>
                                </div>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($toolLoan->purpose, 40) }}</td>
                            <td>{{ $toolLoan->location }}</td>
                            <td>{{ $toolLoan->loan_date->format('d/m/Y') }}</td>
                            <td>
    {{ $toolLoan->expected_return_date->format('d/m/Y') }}
    @if($toolLoan->status === 'returned' || $toolLoan->status === 'partially_returned')
        <br>
        <small class="text-success">Returned: 
            {{ $toolLoan->actual_return_date ? \Carbon\Carbon::parse($toolLoan->actual_return_date)->format('d/m/Y') : 'N/A' }}
        </small>
    @endif
</td>
                            <td>
                                <span class="badge bg-info">{{ $toolLoan->items_count }} items</span>
                            </td>
                            <td>
    <span class="badge {{ $toolLoan->getStatusBadgeClass() }}">
        {{ App\Models\ToolLoan::getStatusOptions()[$toolLoan->status] }}
    </span>
    @if($toolLoan->status === 'partially_returned')
    <br>
    <small class="text-muted">
        {{ $toolLoan->returned_items_count }}/{{ $toolLoan->items_count }} returned
    </small>
    @endif
</td>
<td>
    @if($toolLoan->returned_by)
        {{ $toolLoan->returned_by_names }} 
    @else
        <span class="text-muted">-</span>
    @endif
</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info view-tool-loan" data-bs-toggle="modal"
                                        data-bs-target="#viewToolLoanModal" data-tool-loan-id="{{ $toolLoan->id }}"
                                        title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    @if($toolLoan->status === 'pending')
                                    <button type="button" class="btn btn-warning edit-tool-loan" data-bs-toggle="modal"
                                        data-bs-target="#editToolLoanModal"
                                        data-tool-loan="{{ json_encode($toolLoan) }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    @if(auth()->user()->role === 'supervisor' || auth()->user()->role === 'admin' ||
                                    auth()->user()->role === 'superadmin')
                                    <button type="button" class="btn btn-success approve-tool-loan"
                                        data-bs-toggle="modal" data-bs-target="#approveToolLoanModal"
                                        data-tool-loan-id="{{ $toolLoan->id }}" title="Approve">
                                        <i class="bi bi-check-circle"></i>
                                    </button>

                                    <button type="button" class="btn btn-danger reject-tool-loan" data-bs-toggle="modal"
                                        data-bs-target="#rejectToolLoanModal" data-tool-loan-id="{{ $toolLoan->id }}"
                                        title="Reject">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                    @endif
                                    @endif

                                    <!--@if($toolLoan->status === 'approved')
                                    <button type="button" class="btn btn-primary mark-on-loan-tool-loan"
                                        data-bs-toggle="modal" data-bs-target="#markOnLoanModal"
                                        data-tool-loan-id="{{ $toolLoan->id }}" title="Mark as On Loan">
                                        <i class="bi bi-arrow-right-circle"></i>
                                    </button>
                                    @endif-->

                                    @if($toolLoan->status === 'on_loan')
                                    <button type="button" class="btn btn-success return-tool-loan"
                                        data-bs-toggle="modal" data-bs-target="#returnToolLoanModal"
                                        data-tool-loan-id="{{ $toolLoan->id }}" title="Return">
                                        <i class="bi bi-arrow-left-circle"></i>
                                    </button>
                                    @endif

                                    @if($toolLoan->status === 'pending')
                                    <form action="{{ route('tool-loans.destroy', $toolLoan) }}" method="POST"
                                        class="d-inline delete-tool-loan-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">No tool loans found</p>
                                @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('tool-loans.index') }}" class="btn btn-sm btn-primary mt-2">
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
            @if($toolLoans->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $toolLoans->firstItem() }} to {{ $toolLoans->lastItem() }} of {{ $toolLoans->total() }}
                    entries
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous Page Link -->
                        @if ($toolLoans->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                        @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $toolLoans->previousPageUrl() }}" rel="prev">&laquo;</a>
                        </li>
                        @endif

                        <!-- Pagination Elements -->
                        @foreach ($toolLoans->getUrlRange(1, $toolLoans->lastPage()) as $page => $url)
                        @if ($page == $toolLoans->currentPage())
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
                        @if ($toolLoans->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $toolLoans->nextPageUrl() }}" rel="next">&raquo;</a>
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
                <small>Total: {{ $toolLoans->total() }} tool loans</small>
            </div>
        </div>
    </div>

    <!-- Create Tool Loan Modal -->
    <div class="modal fade" id="createToolLoanModal" tabindex="-1" aria-labelledby="createToolLoanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="color:#4361EE; background-color:white;">
                    <h5 class="modal-title" id="createToolLoanModalLabel">
                        <i class="bi bi-plus-circle"></i> Create New Tool Loan
                    </h5>
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="createToolLoanForm" action="{{ route('tool-loans.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- TAMBAHKAN TOGGLE JOB ORDER -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="use_job_order"
                                        name="use_job_order" value="1" checked>
                                    <label class="form-check-label" for="use_job_order">
                                        Use Job Order
                                    </label>
                                </div>
                                <small class="text-muted">Toggle to enable/disable job order association</small>
                            </div>
                        </div>
                        <div class="row mb-3">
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
                            <div class="col-md-6">
                                <label for="create_job_order_id" class="form-label">Job Order</label>
                                <select class="form-select @error('job_order_id') is-invalid @enderror"
                                    id="create_job_order_id" name="job_order_id">
                                    <option value="">Select Job Order (Optional)</option>
                                    <!-- Job orders will be loaded via AJAX -->
                                </select>
                                @error('job_order_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="create_purpose" class="form-label">Purpose </label>
                                <input type="text" class="form-control @error('purpose') is-invalid @enderror"
                                    id="create_purpose" name="purpose" value="{{ old('purpose') }}"
                                    placeholder="Enter purpose of this tool loan">
                                @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="create_location" class="form-label">Location</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror"
                                    id="create_location" name="location" value="{{ old('location') }}"
                                    placeholder="Where will tools be used">
                                @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="create_origin" class="form-label">Origin</label>
                                <input type="text" class="form-control @error('origin') is-invalid @enderror"
                                    id="create_origin" name="origin" value="{{ old('origin') }}"
                                    placeholder="Where tools are taken from">
                                @error('origin')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="create_loan_date" class="form-label">Loan Date *</label>
                                <input type="date" class="form-control @error('loan_date') is-invalid @enderror"
                                    id="create_loan_date" name="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}"
                                    required>
                                @error('loan_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="create_expected_return_date" class="form-label">Expected Return Date
                                    *</label>
                                <input type="date"
                                    class="form-control @error('expected_return_date') is-invalid @enderror"
                                    id="create_expected_return_date" name="expected_return_date"
                                    value="{{ old('expected_return_date') }}" required>
                                @error('expected_return_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6>Tools to Loan</h6>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addToolBtn">
                                        <i class="bi bi-plus"></i> Add Tool
                                    </button>
                                </div>
                                <div id="toolsContainer">
                                    <!-- Tools will be added dynamically -->
                                </div>
                                <small class="text-muted">Add at least one tool to the loan.</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-create" style="background-color:#4361EE; color:white;">
                            <i class="bi bi-check-circle"></i> Create Loan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Tool Loan Modal -->
    <div class="modal fade" id="viewToolLoanModal" tabindex="-1" aria-labelledby="viewToolLoanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="color:#4361EE; background-color:white;">
                    <h5 class="modal-title" id="viewToolLoanModalLabel">
                        <i class="bi bi-eye"></i> Tool Loan Details
                    </h5>
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="viewToolLoanContent">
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

    <!-- Edit Tool Loan Modal -->
    <div class="modal fade" id="editToolLoanModal" tabindex="-1" aria-labelledby="editToolLoanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="color:#4361EE; background-color:white;">
                    <h5 class="modal-title" id="editToolLoanModalLabel">
                        <i class="bi bi-pencil"></i> Edit Tool Loan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editToolLoanForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="edit_technician_id" class="form-label">Technician *</label>
                                <select class="form-select" id="edit_technician_id" name="technician_id" required>
                                    <option value="">Select Technician</option>
                                    <!-- Technicians will be loaded via AJAX -->
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_job_order_id" class="form-label">Job Order</label>
                                <select class="form-select" id="edit_job_order_id" name="job_order_id">
                                    <option value="">Select Job Order (Optional)</option>
                                    <!-- Job orders will be loaded via AJAX -->
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="edit_purpose" class="form-label">Purpose</label>
                                <input type="text" class="form-control" id="edit_purpose" name="purpose"
                                    placeholder="Enter purpose of this tool loan">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="edit_location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="edit_location" name="location"
                                    placeholder="Where will tools be used">
                            </div>
                            <div class="col-md-4">
                                <label for="edit_origin" class="form-label">Origin</label>
                                <input type="text" class="form-control" id="edit_origin" name="origin"
                                    placeholder="Where tools are taken from">
                            </div>
                            <div class="col-md-4">
                                <label for="edit_loan_date" class="form-label">Loan Date *</label>
                                <input type="date" class="form-control" id="edit_loan_date" name="loan_date" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="edit_expected_return_date" class="form-label">Expected Return Date *</label>
                                <input type="date" class="form-control" id="edit_expected_return_date"
                                    name="expected_return_date" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6>Tools to Loan</h6>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="editAddToolBtn">
                                        <i class="bi bi-plus"></i> Add Tool
                                    </button>
                                </div>
                                <div id="editToolsContainer">
                                    <!-- Tools will be added dynamically -->
                                </div>
                                <small class="text-muted">Add at least one tool to the loan.</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-update" style="background-color:#4361EE; color:white;">
                            <i class="bi bi-check-circle"></i> Update Loan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Approve Tool Loan Modal -->
    <div class="modal fade" id="approveToolLoanModal" tabindex="-1" aria-labelledby="approveToolLoanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="color:#4361EE; background-color:white;">
                    <h5 class="modal-title" id="approveToolLoanModalLabel">
                        <i class="bi bi-check-circle"></i> Approve Tool Loan
                    </h5>
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="approveToolLoanForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to approve this tool loan?</p>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            This will allow the technician to take the tools.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Approve Loan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Tool Loan Modal -->
    <div class="modal fade" id="rejectToolLoanModal" tabindex="-1" aria-labelledby="rejectToolLoanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="color:#4361EE; background-color:white;">
                    <h5 class="modal-title" id="rejectToolLoanModalLabel">
                        <i class="bi bi-x-circle"></i> Reject Tool Loan
                    </h5>
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="rejectToolLoanForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Rejection Reason *</label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3"
                                placeholder="Enter reason for rejecting this tool loan" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> Reject Loan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Mark as On Loan Modal -->
    <div class="modal fade" id="markOnLoanModal" tabindex="-1" aria-labelledby="markOnLoanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="color:#4361EE; background-color:white;">
                    <h5 class="modal-title" id="markOnLoanModalLabel">
                        <i class="bi bi-arrow-right-circle"></i> Mark as On Loan
                    </h5>
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="markOnLoanForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to mark this tool loan as on loan?</p>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            This indicates that the tools have been physically handed over to the technician.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-mark" style="background-color:#4361EE; color:white;">
                            <i class="bi bi-arrow-right-circle"></i> Mark as On Loan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <!-- Return Tool Loan Modal - UPDATED -->
<div class="modal fade" id="returnToolLoanModal" tabindex="-1" aria-labelledby="returnToolLoanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color:#4361EE; background-color:white;">
                <h5 class="modal-title" id="returnToolLoanModalLabel">
                    <i class="bi bi-arrow-left-circle"></i> Return Tool Loan
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="returnToolLoanForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="actual_return_date" class="form-label">Actual Return Date *</label>
                            <input type="date" class="form-control" id="actual_return_date" name="actual_return_date"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="returned_by" class="form-label">Returned By (Technician) *</label>
                            <select class="form-select select2-returned-by" id="returned_by" name="returned_by" required
                                data-placeholder="Select Technician">
                                <option value=""></option>
                                <!-- Technicians will be loaded via AJAX -->
                            </select>
                            <small class="text-muted">Select the technician who is returning the tools</small>
                        </div>
                    </div>

                    <!-- Items to Return Section -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6>Tools to Return <span class="text-danger">*</span></h6>
                            <p class="text-muted small">Centang alat yang akan dikembalikan dan pilih kondisi untuk setiap alat</p>
                            
                            <div id="returnItemsContainer">
                                <!-- Items will be populated by JavaScript -->
                                <div class="text-center py-3">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="text-muted mt-2">Loading tools...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Note:</strong> After return, stock will be increased for the returned items only.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-arrow-left-circle"></i> Return Tools
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tool Row Template (Hidden) -->
<template id="toolRowTemplate">
    <div class="tool-row border rounded p-3 mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label small">Tool *</label>
                <select class="form-select tool-select" name="items[__index__][item_id]" required>
                    <option value="">Select Tool</option>
                    <!-- Tools will be populated by JavaScript -->
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Quantity *</label>
                <input type="number" class="form-control quantity-input" name="items[__index__][quantity]" value="1" min="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Notes</label>
                <input type="text" class="form-control" name="items[__index__][notes]" placeholder="Optional notes">
            </div>
            <div class="col-md-2">
                <label class="form-label small">&nbsp;</label>
                <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-tool-btn">
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>
        </div>
        <div class="row mt-2 tool-info" style="display: none;">
            <div class="col-md-6">
                <small class="text-muted">
                    <strong>Category:</strong> <span class="tool-category">-</span>
                </small>
            </div>
            <div class="col-md-6">
                <small class="text-muted">
                    <strong>Unit:</strong> <span class="tool-unit">-</span>
                </small>
            </div>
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

.tool-row {
    background: #f8f9fa;
}

.tool-loan-overview {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

.spinner-border {
    width: 3rem;
    height: 3rem;
}

.tool-loan-overview {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    border-left: 4px solid #4361ee;
}

.table th {
    font-weight: 600;
    color: #4361ee;
}

/* Pagination Styling */
.pagination .page-link {
    color: #4361ee;
    border: 1px solid #dee2e6;
}

.pagination .page-item.active .page-link {
    background-color: #4361ee;
    border-color: #4361ee;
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

</style>
@endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    let jobOrders = [];
    let technicians = [];
    let tools = [];
    let toolIndex = 0;

    // SweetAlert Configuration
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

    function showSuccess(message) {
        Toast.fire({
            icon: 'success',
            title: message
        });
    }

    function showError(message) {
        Toast.fire({
            icon: 'error',
            title: message
        });
    }

    function showWarning(message) {
        Toast.fire({
            icon: 'warning',
            title: message
        });
    }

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

    // Initialize Select2 untuk returned_by
    function initializeSelect2() {
        $('.select2-returned-by').select2({
            placeholder: 'Select Technician',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#returnToolLoanModal')
        });
    }

    // Load form data
    function loadFormData(callback) {
        $.ajax({
            url: '{{ route("tool-loans.form-data") }}',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    jobOrders = response.jobOrders || [];
                    technicians = response.technicians || [];
                    tools = response.items || [];
                    if (typeof callback === 'function') {
                        callback();
                    }
                } else {
                    showError(response.message || 'Failed to load form data from server.');
                }
            },
            error: function() {
                showError('Failed to load form data. Please check your connection.');
            }
        });
    }

    // Toggle Job Order Functionality
    function toggleJobOrderFields() {
        const useJobOrder = $('#use_job_order').is(':checked');
        const jobOrderField = $('#create_job_order_id');

        if (useJobOrder) {
            jobOrderField.prop('disabled', false);
            jobOrderField.closest('.col-md-6').show();
        } else {
            jobOrderField.prop('disabled', true);
            jobOrderField.val('');
            jobOrderField.closest('.col-md-6').hide();
        }
    }

    // Initialize job order toggle
    $('#use_job_order').on('change', function() {
        toggleJobOrderFields();
    });

    // Load job orders by technician
    function loadJobOrdersByTechnician(technicianId, targetSelect, selectedJobOrderId = null) {
        if (!technicianId) {
            targetSelect.empty().append('<option value="">Select Job Order (Optional)</option>');
            return;
        }

        const currentHtml = targetSelect.html();
        targetSelect.html('<option value="">Loading job orders...</option>');

        $.ajax({
            url: `/tool-loans/job-orders/${technicianId}`,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                targetSelect.empty().append(
                    '<option value="">Select Job Order (Optional)</option>');

                if (response.success && response.jobOrders.length > 0) {
                    response.jobOrders.forEach(jobOrder => {
                        targetSelect.append(
                            `<option value="${jobOrder.id}">${jobOrder.job_number} - ${jobOrder.title}</option>`
                        );
                    });

                    if (selectedJobOrderId) {
                        targetSelect.val(selectedJobOrderId);
                    }
                } else {
                    targetSelect.append(
                        '<option value="" disabled>No job orders available for this technician</option>'
                    );
                }
            },
            error: function() {
                targetSelect.empty().append(
                    '<option value="">Select Job Order (Optional)</option>');
                targetSelect.append(
                    '<option value="" disabled>Failed to load job orders</option>');
                showError('Failed to load job orders. Please try again.');
            }
        });
    }

    // Populate dropdowns
    function populateDropdowns(selected = {}) {
        // Create modal
        const createTechnicianSelect = $('#create_technician_id');
        const createJobOrderSelect = $('#create_job_order_id');
        const returnedBySelect = $('#returned_by');

        createTechnicianSelect.empty().append('<option value="">Select Technician</option>');
        createJobOrderSelect.empty().append('<option value="">Select Job Order (Optional)</option>');
        returnedBySelect.empty().append('<option value="">Select Technician</option>');

        if (technicians.length > 0) {
            technicians.forEach(tech => {
                createTechnicianSelect.append(
                    `<option value="${tech.id}">${tech.full_name} (${tech.username})</option>`
                );
                returnedBySelect.append(
                    `<option value="${tech.id}">${tech.full_name} (${tech.username})</option>`
                );
            });
        } else {
            createTechnicianSelect.append('<option value="" disabled>No technicians available</option>');
            returnedBySelect.append('<option value="" disabled>No technicians available</option>');
        }

        // Set selected technician and load corresponding job orders
        if (selected.create && selected.create.technician_id) {
            createTechnicianSelect.val(selected.create.technician_id);
            loadJobOrdersByTechnician(
                selected.create.technician_id,
                createJobOrderSelect,
                selected.create.job_order_id
            );
        }

        // Edit modal
        const editTechnicianSelect = $('#edit_technician_id');
        const editJobOrderSelect = $('#edit_job_order_id');

        editTechnicianSelect.empty().append('<option value="">Select Technician</option>');
        editJobOrderSelect.empty().append('<option value="">Select Job Order (Optional)</option>');

        if (technicians.length > 0) {
            technicians.forEach(tech => {
                editTechnicianSelect.append(
                    `<option value="${tech.id}">${tech.full_name} (${tech.username})</option>`
                );
            });
        } else {
            editTechnicianSelect.append('<option value="" disabled>No technicians available</option>');
        }

        if (selected.edit && selected.edit.technician_id) {
            editTechnicianSelect.val(selected.edit.technician_id);
            loadJobOrdersByTechnician(
                selected.edit.technician_id,
                editJobOrderSelect,
                selected.edit.job_order_id
            );
        }
    }

    // Event handler untuk perubahan technician
    $(document).on('change', '#create_technician_id', function() {
        const technicianId = $(this).val();
        const jobOrderSelect = $('#create_job_order_id');
        loadJobOrdersByTechnician(technicianId, jobOrderSelect);
    });

    $(document).on('change', '#edit_technician_id', function() {
        const technicianId = $(this).val();
        const jobOrderSelect = $('#edit_job_order_id');
        loadJobOrdersByTechnician(technicianId, jobOrderSelect);
    });

    // Add tool row function
    function addToolRow(container, toolData = null) {
        const template = document.getElementById('toolRowTemplate');
        const clone = template.content.cloneNode(true);
        const toolRow = clone.querySelector('.tool-row');
        const index = toolIndex++;

        toolRow.querySelectorAll('[name]').forEach(element => {
            const name = element.getAttribute('name').replace('__index__', index);
            element.setAttribute('name', name);
        });

        const toolSelect = toolRow.querySelector('.tool-select');
        toolSelect.innerHTML = '<option value="">Select Tool</option>';

        if (tools && tools.length > 0) {
            tools.forEach(tool => {
                if (tool.is_tool === true || tool.is_tool === 1) {
                    const option = document.createElement('option');
                    option.value = tool.id;
                    option.textContent = `${tool.code} - ${tool.name}`;
                    option.setAttribute('data-category', tool.category ? tool.category.name : '');
                    option.setAttribute('data-unit', tool.unit ? tool.unit.abbreviation : '');
                    toolSelect.appendChild(option);
                }
            });

            if (toolSelect.options.length === 1) {
                const option = document.createElement('option');
                option.value = '';
                option.textContent = 'No tools available';
                option.disabled = true;
                toolSelect.appendChild(option);
            }
        } else {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'No tools available';
            option.disabled = true;
            toolSelect.appendChild(option);
        }

        if (toolData) {
            toolSelect.value = toolData.item_id;
            toolRow.querySelector('.quantity-input').value = toolData.quantity;
            toolRow.querySelector('input[name$="[notes]"]').value = toolData.notes || '';
            $(toolSelect).trigger('change');
        }

        $(toolSelect).on('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const toolInfo = toolRow.querySelector('.tool-info');
            const toolCategory = toolRow.querySelector('.tool-category');
            const toolUnit = toolRow.querySelector('.tool-unit');

            if (this.value && selectedOption.textContent !== 'No tools available') {
                toolCategory.textContent = selectedOption.getAttribute('data-category') || '-';
                toolUnit.textContent = selectedOption.getAttribute('data-unit') || '-';
                toolInfo.style.display = 'block';
            } else {
                toolInfo.style.display = 'none';
            }
        });

        toolRow.querySelector('.remove-tool-btn').addEventListener('click', function() {
            if (container.children.length > 1) {
                toolRow.remove();
                updateToolIndexes(container);
            } else {
                showWarning('At least one tool is required.');
            }
        });

        container.appendChild(toolRow);

        if (!toolData && toolSelect.options.length > 1) {
            $(toolSelect).trigger('change');
        }
    }

    // Update tool indexes
    function updateToolIndexes(container) {
        const toolRows = container.querySelectorAll('.tool-row');
        toolIndex = 0;
        toolRows.forEach((row, index) => {
            row.querySelectorAll('[name]').forEach(element => {
                const oldName = element.getAttribute('name');
                const newName = oldName.replace(/items\[\d+\]/, `items[${index}]`);
                element.setAttribute('name', newName);
            });
        });
        toolIndex = toolRows.length;
    }

    // Initialize create form
    function initializeCreateForm() {
        const container = document.getElementById('toolsContainer');
        container.innerHTML = '';
        toolIndex = 0;
        addToolRow(container);
    }

    // Initialize edit form
    function initializeEditForm(toolLoan) {
        const container = document.getElementById('editToolsContainer');
        container.innerHTML = '';
        toolIndex = 0;
        if (toolLoan.items && toolLoan.items.length > 0) {
            toolLoan.items.forEach(item => {
                addToolRow(container, {
                    item_id: item.item_id,
                    quantity: item.quantity,
                    notes: item.notes
                });
            });
        } else {
            addToolRow(container);
        }
    }

    function formatDateForInput(dateString) {
        if (!dateString) return '';
        if (/^\d{4}-\d{2}-\d{2}$/.test(dateString)) return dateString;

        const date = new Date(dateString);
        if (isNaN(date.getTime())) return '';

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Function untuk load items untuk return
    function loadReturnItems(toolLoanId) {
        const container = $('#returnItemsContainer');
        container.html(`
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Loading tools...</p>
            </div>
        `);

        $.ajax({
            url: `/tool-loans/${toolLoanId}`,
            method: 'GET',
            success: function(response) {
                const tl = response.toolLoan;
                container.empty();

                if (tl.items && tl.items.length > 0) {
                    let pendingItemsCount = 0;
                    let returnedItemsCount = 0;

                    tl.items.forEach((item, index) => {
                        const template = document.getElementById('returnItemRowTemplate');
                        const clone = template.content.cloneNode(true);
                        const itemRow = clone.querySelector('.return-item-row');

                        // Replace placeholders
                        itemRow.innerHTML = itemRow.innerHTML
                            .replace(/__index__/g, index)
                            .replace(/__item_id__/g, item.id)
                            .replace(/__item_code__/g, item.item ? item.item.code : 'N/A')
                            .replace(/__item_name__/g, item.item ? item.item.name : 'N/A')
                            .replace(/__quantity__/g, item.quantity);

                        // Set status badge
                        const statusBadge = itemRow.querySelector('.status-badge');
                        if (item.returned) {
                            statusBadge.innerHTML = '<span class="badge bg-success">Already Returned</span>';
                            itemRow.querySelector('.return-item-checkbox').disabled = true;
                            itemRow.querySelector('.condition-select').disabled = true;
                            itemRow.classList.add('bg-light');
                        } else {
                            statusBadge.innerHTML = '<span class="badge bg-warning">Pending Return</span>';
                            pendingItemsCount++;
                        }

                        container.append(itemRow);
                        returnedItemsCount = tl.items.length - pendingItemsCount;
                    });

                   // Di dalam loadReturnItems function, perbaiki bagian summary:
const summaryHtml = `
    <div class="alert alert-light border mb-3">
        <div class="row">
            <div class="col-md-4">
                <strong>Total Items:</strong> ${tl.items.length}
            </div>
            <div class="col-md-4">
                <strong>Already Returned:</strong> 
                <span class="text-success">${returnedItemsCount} items</span>
            </div>
            <div class="col-md-4">
                <strong>Pending Return:</strong> 
                <span class="${pendingItemsCount > 0 ? 'text-warning fw-bold' : 'text-success'}">
                    ${pendingItemsCount} items
                </span>
            </div>
        </div>
        ${returnedItemsCount > 0 ? `
        <div class="row mt-2">
            <div class="col-12">
                <small class="text-muted">
                    Current Status: <span class="badge ${tl.status === 'partially_returned' ? 'bg-warning' : 'bg-primary'}">${tl.status}</span>
                </small>
            </div>
        </div>
        ` : ''}
    </div>
`;
                    container.prepend(summaryHtml);

                    // Add event listeners untuk checkbox
                    container.find('.return-item-checkbox').on('change', function() {
                        const itemRow = $(this).closest('.return-item-row');
                        const conditionSelect = itemRow.find('.condition-select');
                        
                        if (this.checked) {
                            conditionSelect.prop('disabled', false);
                            conditionSelect.prop('required', true);
                        } else {
                            conditionSelect.prop('disabled', true);
                            conditionSelect.prop('required', false);
                            conditionSelect.val('');
                        }
                    });

                } else {
                    container.html(`
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> No tools found for this loan.
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                console.error('Error loading return items:', xhr);
                container.html(`
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> Failed to load tools. Please try again.
                    </div>
                `);
            }
        });
    }

    // Handle view tool loan
    $('.view-tool-loan').on('click', function() {
        const toolLoanId = $(this).data('tool-loan-id');

        $('#viewToolLoanContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading tool loan details...</p>
            </div>
        `);

        $.ajax({
            url: `/tool-loans/${toolLoanId}`,
            method: 'GET',
            success: function(response) {
                const tl = response.toolLoan;

                const formatDate = (dateString) => {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-GB');
                };

                const getStatusBadgeClass = (status) => {
                    const badgeClasses = {
                        'pending': 'bg-warning',
                        'approved': 'bg-info',
                        'on_loan': 'bg-primary',
                        'partially_returned': 'bg-warning',
                        'returned': 'bg-success',
                        'rejected': 'bg-danger'
                    };
                    return badgeClasses[status] || 'bg-secondary';
                };

                const getStatusText = (status) => {
                    const statusOptions = {
                        'pending': 'Pending',
                        'approved': 'Approved',
                        'on_loan': 'On Loan',
                        'partially_returned': 'Partially Returned',
                        'returned': 'Returned',
                        'rejected': 'Rejected'
                    };
                    return statusOptions[status] || status;
                };

                // Hitung jumlah alat yang sudah dan belum dikembalikan
                const returnedItems = tl.items ? tl.items.filter(item => item.returned).length : 0;
                const totalItems = tl.items ? tl.items.length : 0;
                const pendingItems = totalItems - returnedItems;

                // Di dalam function view tool loan - PERBAIKAN BAGIAN INI
const content = `
    <div class="tool-loan-overview">
        <div class="row">
            <div class="col-md-8">
                <h3 class="text-primary">Tool Loan Details</h3>
                <p class="text-muted mb-2">
                    <strong>Loan Number:</strong> 
                    <span class="badge bg-secondary fs-6">${tl.loan_number}</span>
                    ${response.is_overdue ? '<span class="badge bg-danger ms-2">Overdue</span>' : ''}
                </p>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Technician:</strong> ${tl.technician ? tl.technician.full_name : 'N/A'}</p>
                        ${tl.job_order ? `<p><strong>Job Order:</strong> ${tl.job_order.job_number} - ${tl.job_order.title}</p>` : '<p><strong>Job Order:</strong> -</p>'}
                        <p><strong>Purpose:</strong> ${tl.purpose || '-'}</p>
                        <p><strong>Location:</strong> ${tl.location || '-'}</p>
                        <p><strong>Origin:</strong> ${tl.origin || '-'}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <span class="badge ${response.status_badge_class || getStatusBadgeClass(tl.status)}">
                                ${response.status_options ? response.status_options[tl.status] : getStatusText(tl.status)}
                            </span>
                        </p>
                        <p><strong>Loan Date:</strong> ${formatDate(tl.loan_date)}</p>
                        <p><strong>Expected Return:</strong> ${formatDate(tl.expected_return_date)}</p>
                        ${tl.actual_return_date ? `<p><strong>Actual Return:</strong> ${formatDate(tl.actual_return_date)}</p>` : ''}
                        ${tl.approver ? `<p><strong>Approved By:</strong> ${tl.approver.full_name}</p>` : ''}
                        ${response.returned_technicians && response.returned_technicians.length > 0 ? 
                            `<p><strong>Returned By:</strong> ${response.returned_technicians.map(tech => tech.full_name).join(', ')}</p>` : 
                            '<p><strong>Returned By:</strong> -</p>'
                        }
                        ${tl.rejection_reason ? `<p><strong>Rejection Reason:</strong> ${tl.rejection_reason}</p>` : ''}
                        ${tl.return_condition ? `<p><strong>Return Condition:</strong> ${tl.return_condition}</p>` : ''}
                    </div>
                </div>
                ${totalItems > 0 ? `
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert ${pendingItems > 0 ? 'alert-warning' : 'alert-success'}">
                            <strong>Return Progress:</strong> ${returnedItems} of ${totalItems} items returned
                            ${pendingItems > 0 ? ` (${pendingItems} items pending)` : ' (All items returned)'}
                        </div>
                    </div>
                </div>
                ` : ''}
            </div>
            <div class="col-md-4 text-end">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h2 class="text-primary mb-0">${totalItems}</h2>
                        <small class="text-muted">Total Tools</small>
                    </div>
                </div>
                <div class="card bg-light mt-2">
                    <div class="card-body text-center">
                        <h4 class="text-info mb-0">${response.total_items || 0}</h4>
                        <small class="text-muted">Total Quantity</small>
                    </div>
                </div>
                <div class="card ${returnedItems === totalItems ? 'bg-success' : 'bg-warning'} mt-2">
                    <div class="card-body text-center text-white">
                        <h4 class="mb-0">${returnedItems}/${totalItems}</h4>
                        <small>Items Returned</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-12">
            <h5>Loaned Tools</h5>
            ${tl.items && tl.items.length > 0 ? `
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Tool Code</th>
                                <th>Tool Name</th>
                                <th>Category</th>
                                <th>Unit</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Return Date</th>
                                <th>Returned By</th>
                                <th>Condition</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${tl.items.map(item => `
                                <tr class="${item.returned ? 'table-success' : 'table-warning'}">
                                    <td>${item.item ? item.item.code : 'N/A'}</td>
                                    <td>${item.item ? item.item.name : 'N/A'}</td>
                                    <td>${item.item && item.item.category ? item.item.category.name : '-'}</td>
                                    <td>${item.item && item.item.unit ? item.item.unit.abbreviation : '-'}</td>
                                    <td>${item.quantity}</td>
                                    <td>
                                        <span class="badge ${item.returned ? 'bg-success' : 'bg-warning'}">
                                            ${item.returned ? 'Returned' : 'On Loan'}
                                        </span>
                                    </td>
                                    <td>${item.returned_at ? formatDate(item.returned_at) : '-'}</td>
                                    <td>${item.returned_by_user ? item.returned_by_user.full_name : '-'}</td>
                                    <td>${item.return_condition || '-'}</td>
                                    <td>${item.notes || '-'}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            ` : `
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No tools found for this loan.
                </div>
            `}
        </div>
    </div>
`;
                $('#viewToolLoanContent').html(content);
            },
            error: function(xhr) {
                console.error('Error loading tool loan:', xhr);
                let errorMessage = 'Failed to load tool loan details.';
                if (xhr.status === 404) errorMessage = 'Tool loan not found.';
                else if (xhr.responseJSON && xhr.responseJSON.message) errorMessage =
                    xhr.responseJSON.message;

                $('#viewToolLoanContent').html(`
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> ${errorMessage}
                    </div>
                `);
            }
        });
    });

    // Handle edit tool loan
    $('.edit-tool-loan').on('click', function() {
        const toolLoan = $(this).data('tool-loan');
        loadFormData(function() {
            populateDropdowns({
                edit: toolLoan
            });
            $('#edit_loan_date').val(formatDateForInput(toolLoan.loan_date));
            $('#edit_expected_return_date').val(formatDateForInput(toolLoan
                .expected_return_date));
            $('#edit_purpose').val(toolLoan.purpose);
            $('#edit_location').val(toolLoan.location);
            $('#edit_origin').val(toolLoan.origin);
            initializeEditForm(toolLoan);
            $('#editToolLoanForm').attr('action', `/tool-loans/${toolLoan.id}`);
        });
    });

    // Handle approve tool loan
    $('.approve-tool-loan').on('click', function() {
        const toolLoanId = $(this).data('tool-loan-id');
        $('#approveToolLoanForm').attr('action', `/tool-loans/${toolLoanId}/approve`);
    });

    // Handle reject tool loan
    $('.reject-tool-loan').on('click', function() {
        const toolLoanId = $(this).data('tool-loan-id');
        $('#rejectToolLoanForm').attr('action', `/tool-loans/${toolLoanId}/reject`);
    });

    // Handle return tool loan
    $('.return-tool-loan').on('click', function() {
        const toolLoanId = $(this).data('tool-loan-id');
        $('#returnToolLoanForm').attr('action', `/tool-loans/${toolLoanId}/return`);
        
        // Load tool loan details untuk menampilkan items
        loadReturnItems(toolLoanId);
    });

    // Add tool button handlers
    $('#addToolBtn').on('click', function() {
        addToolRow(document.getElementById('toolsContainer'));
    });
    $('#editAddToolBtn').on('click', function() {
        addToolRow(document.getElementById('editToolsContainer'));
    });

    // Handle form submissions dengan SweetAlert
    $('#createToolLoanForm').on('submit', function(e) {
        e.preventDefault();
        
        const formElement = $(this)[0];
        
        if (!(formElement instanceof HTMLFormElement)) {
            console.error('Form element is not valid HTMLFormElement');
            showError('Form validation failed. Please refresh the page.');
            return;
        }

        const formData = new FormData(formElement);

        const useJobOrder = $('#use_job_order').is(':checked');
        const jobOrderId = useJobOrder ? $('#create_job_order_id').val() : '';

        if (formData.has('job_order_id')) {
            formData.delete('job_order_id');
        }
        formData.append('job_order_id', jobOrderId);

        console.log('Form data before validation:');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        const technicianId = $('#create_technician_id').val();
        const loanDate = $('#create_loan_date').val();
        const expectedReturnDate = $('#create_expected_return_date').val();

        if (!technicianId || !loanDate || !expectedReturnDate) {
            showError('Please fill all required fields.');
            return;
        }

        if (new Date(loanDate) > new Date(expectedReturnDate)) {
            showError('Expected return date must be after loan date.');
            return;
        }

        const toolRows = document.getElementById('toolsContainer').querySelectorAll('.tool-row');
        if (toolRows.length === 0) {
            showError('Please add at least one tool to the loan.');
            return;
        }

        let validTools = true;
        toolRows.forEach(row => {
            const toolSelect = row.querySelector('.tool-select');
            if (!toolSelect.value) {
                validTools = false;
                showError('Please select a tool for all rows.');
                return;
            }
        });

        if (!validTools) return;

        Swal.fire({
            title: 'Creating Tool Loan...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.ajax({
            url: formElement.action,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.close();
                $('#createToolLoanModal').modal('hide');
                formElement.reset();
                initializeCreateForm();
                $('#use_job_order').prop('checked', true);
                toggleJobOrderFields();
                showSuccess(response.message);
                setTimeout(() => {
                    window.location.href = '{{ route('tool-loans.index') }}?per_page={{ request('per_page', 5) }}';
                }, 1500);
            },
            error: function(xhr) {
                Swal.close();
                console.error('Error response:', xhr);

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '<br>';
                    });
                    showError(errorMessage);
                } else if (xhr.status === 500) {
                    const errorMsg = xhr.responseJSON?.message ||
                        'Internal server error';
                    showError('Server Error: ' + errorMsg);
                } else {
                    showError(xhr.responseJSON?.message ||
                        'Failed to create tool loan. Please try again.');
                }
            }
        });
    });

    // Edit form submission
    $('#editToolLoanForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);

        Swal.fire({
            title: 'Updating Tool Loan...',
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
                $('#editToolLoanModal').modal('hide');
                showSuccess(response.message);
                setTimeout(() => {
                    window.location.href = '{{ route('tool-loans.index') }}?per_page={{ request('per_page', 5) }}';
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
                    showError(xhr.responseJSON?.message ||
                        'Failed to update tool loan. Please try again.');
                }
            }
        });
    });

    // Approve form submission
    $('#approveToolLoanForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);

        Swal.fire({
            title: 'Approving Tool Loan...',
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
                $('#approveToolLoanModal').modal('hide');
                showSuccess(response.message);
                setTimeout(() => {
                    window.location.href = '{{ route('tool-loans.index') }}?per_page={{ request('per_page', 5) }}';
                }, 1500);
            },
            error: function(xhr) {
                Swal.close();
                if (xhr.status === 422) {
                    showError(xhr.responseJSON?.message);
                } else {
                    showError('Failed to approve tool loan. Please try again.');
                }
            }
        });
    });

    // Reject form submission
    $('#rejectToolLoanForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);

        Swal.fire({
            title: 'Rejecting Tool Loan...',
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
                $('#rejectToolLoanModal').modal('hide');
                showSuccess(response.message);
                setTimeout(() => {
                    window.location.href = '{{ route('tool-loans.index') }}?per_page={{ request('per_page', 5) }}';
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
                    showError(xhr.responseJSON?.message ||
                        'Failed to reject tool loan. Please try again.');
                }
            }
        });
    });

    // Return form submission
    $('#returnToolLoanForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);

        const returnedBy = $('#returned_by').val();
        const actualReturnDate = $('#actual_return_date').val();
        const checkedItems = $('#returnItemsContainer .return-item-checkbox:checked:not(:disabled)');

        if (!returnedBy || !actualReturnDate) {
            showError('Please fill all required fields.');
            return;
        }

        if (checkedItems.length === 0) {
            showError('Please select at least one tool to return.');
            return;
        }

        let validConditions = true;
        checkedItems.each(function() {
            const itemRow = $(this).closest('.return-item-row');
            const conditionSelect = itemRow.find('.condition-select');
            if (!conditionSelect.val()) {
                validConditions = false;
                conditionSelect.addClass('is-invalid');
            } else {
                conditionSelect.removeClass('is-invalid');
            }
        });

        if (!validConditions) {
            showError('Please select condition for all returned tools.');
            return;
        }

        Swal.fire({
            title: 'Returning Tools...',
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
                $('#returnToolLoanModal').modal('hide');
                showSuccess(response.message);
                setTimeout(() => {
                    window.location.href = '{{ route('tool-loans.index') }}?per_page={{ request('per_page', 5) }}';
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
                    showError(xhr.responseJSON?.message ||
                        'Failed to return tool loan. Please try again.');
                }
            }
        });
    });

    // Delete tool loan dengan confirmation
    $('.delete-tool-loan-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const loanNumber = form.closest('tr').find('td:first-child').text().trim();

        showConfirm(
            'Are you sure?',
            `You are about to delete tool loan "${loanNumber}". This action cannot be undone!`,
            'Yes, delete it!'
        ).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Deleting Tool Loan...',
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
                            window.location.href = '{{ route('tool-loans.index') }}?per_page={{ request('per_page', 5) }}';
                        }, 1500);
                    },
                    error: function(xhr) {
                        Swal.close();
                        if (xhr.status === 422) {
                            showError(xhr.responseJSON?.message);
                        } else {
                            showError(
                                'Failed to delete tool loan. Please try again.'
                                );
                        }
                    }
                });
            }
        });
    });

    // Load form data when modal is shown
    $('#createToolLoanModal').on('show.bs.modal', function() {
        loadFormData(function() {
            populateDropdowns();
            initializeCreateForm();
            toggleJobOrderFields();
            const today = new Date().toISOString().split('T')[0];
            $('#create_loan_date').val(today).attr('min', today);
            $('#create_expected_return_date').attr('min', today);
        });
    });

    $('#returnToolLoanModal').on('show.bs.modal', function() {
        initializeSelect2();
        loadFormData(function() {
            const returnedBySelect = $('#returned_by');
            returnedBySelect.empty().append('<option value=""></option>');
            if (technicians.length > 0) {
                technicians.forEach(tech => {
                    returnedBySelect.append(
                        `<option value="${tech.id}">${tech.full_name} (${tech.username})</option>`
                    );
                });
            }
            const today = new Date().toISOString().split('T')[0];
            $('#actual_return_date').val(today).attr('min', today);
        });
    });

    // Reset modals when closed
    $('#createToolLoanModal, #editToolLoanModal, #rejectToolLoanModal, #returnToolLoanModal').on(
        'hidden.bs.modal',
        function() {
            $(this).find('form')[0].reset();
            if (this.id === 'createToolLoanModal') {
                initializeCreateForm();
                $('#use_job_order').prop('checked', true);
                toggleJobOrderFields();
            }
            if (this.id === 'returnToolLoanModal') {
                $('#returnItemsContainer').empty();
            }
        });

    // Initialize job order toggle on page load
    toggleJobOrderFields();
});
</script>
    @endpush