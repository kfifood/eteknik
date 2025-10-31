@extends('layouts.app')
@section('title', 'Tool Report')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tool Report - Tool Items Only</h1>
        <div>
            <button type="button" class="btn btn-success" onclick="exportToolReport()">
                <i class="bi bi-download"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Info Card -->
    <div class="card border-left-primary shadow mb-4">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Tool Report Information
                    </div>
                    <div class="mb-0 font-weight-bold text-gray-800">
                        <small>
                            <i class="bi bi-tools"></i>
                            This report shows summary for <strong>tool items only</strong>. 
                            Click "View Detail" to see complete transaction history.
                        </small>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="bi bi-tools fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('tool-report.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Search</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search tool code, tool name..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select">
                        @foreach(App\Http\Controllers\ToolReportController::getStatusOptions() as $value => $label)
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
                <div class="col-md-5">
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('tool-report.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tool Report Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="toolReportTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No.</th>
                            <th>Date</th>
                            <th>Tool Code</th>
                            <th>Tool Name</th>
                            <th>Unit</th>
                            <th>Stock</th>
                            <th>Loaned</th>
                            <th>Available</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $startNumber = ($toolReports->currentPage() - 1) * $toolReports->perPage() + 1;
                        @endphp
                        @forelse($toolReports as $index => $report)
                        <tr>
                            <td class="text-center">{{ $startNumber + $index }}</td>
                            <td>
                                @if($report['last_transaction_date'])
                                    {{ $report['last_transaction_date']->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $report['item_code'] }}</strong>
                            </td>
                            <td>{{ $report['item_name'] }}</td>
                            <td class="text-center">{{ $report['unit'] }}</td>
                            <td class="text-end">{{ number_format($report['stock']) }}</td>
                            <td class="text-end text-danger">
                                @if($report['loaned'] > 0)
                                {{ number_format($report['loaned']) }}
                                @else
                                -
                                @endif
                            </td>
                            <td class="text-end fw-bold text-success">
                                {{ number_format($report['available']) }}
                            </td>
                            <td class="text-center">
                                @if($report['status'] === 'Available')
                                    <span class="badge bg-success">Available</span>
                                @elseif($report['status'] === 'Partially Loaned')
                                    <span class="badge bg-warning">Partially Loaned</span>
                                @elseif($report['status'] === 'Fully Loaned')
                                    <span class="badge bg-danger">Fully Loaned</span>
                                @else
                                    <span class="badge bg-secondary">{{ $report['status'] }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-info btn-sm view-tool-detail"
                                        data-item-id="{{ $report['item_id'] }}"
                                        title="View Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-tools" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">No tool report data found</p>
                                @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('tool-report.index') }}" class="btn btn-sm btn-primary mt-2">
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
            @if($toolReports->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $toolReports->firstItem() }} to {{ $toolReports->lastItem() }} of
                    {{ $toolReports->total() }} entries
                </div>
                
                <!-- Custom Pagination Links -->
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous Page Link -->
                        @if ($toolReports->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $toolReports->previousPageUrl() }}" rel="prev">&laquo;</a>
                            </li>
                        @endif

                        <!-- Pagination Elements -->
                        @php
                            $current = $toolReports->currentPage();
                            $last = $toolReports->lastPage();
                            $start = max(1, $current - 2);
                            $end = min($last, $current + 2);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $toolReports->url(1) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $current)
                                <li class="page-item active">
                                    <span class="page-link">{{ $i }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $toolReports->url($i) }}">{{ $i }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $last)
                            @if($end < $last - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $toolReports->url($last) }}">{{ $last }}</a>
                            </li>
                        @endif

                        <!-- Next Page Link -->
                        @if ($toolReports->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $toolReports->nextPageUrl() }}" rel="next">&raquo;</a>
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
                <small>Total: {{ $toolReports->total() }} tools</small>
            </div>
        </div>
    </div>
</div>

<!-- Tool Detail Modal -->
<div class="modal fade" id="toolDetailModal" tabindex="-1" aria-labelledby="toolDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="color:#4361EE; background-color:white;">
                <h5 class="modal-title" id="toolDetailModalLabel">
                    <i class="bi bi-eye"></i> Tool Transaction Details
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="toolDetailContent">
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
@endsection

@push('styles')
<style>
.table th {
    font-weight: 600;
    color: #4361ee;
    text-align: center;
}
.text-end {
    text-align: right;
}
.text-center {
    text-align: center;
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
</style>
@endpush

@push('scripts')
<script>
function exportToolReport() {
    // Get current filter values
    const filters = {
        search: $('input[name="search"]').val() || '',
        status: $('select[name="status"]').val() || '',
        per_page: $('select[name="per_page"]').val() || '10'
    };

    // Build query string
    const queryParams = new URLSearchParams();
    Object.keys(filters).forEach(key => {
        if (filters[key]) {
            queryParams.append(key, filters[key]);
        }
    });

    const url = `{{ route('tool-report.export') }}?${queryParams.toString()}`;
    window.location.href = url;
}

$(document).ready(function() {
    console.log('Tool Report loaded successfully - Summary View');

    // Handle view tool detail button click
    $('.view-tool-detail').on('click', function() {
        const itemId = $(this).data('item-id');
        
        $('#toolDetailContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading tool details...</p>
            </div>
        `);
        
        $.ajax({
            url: `/tool-report/${itemId}/detail`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const tool = response.tool;
                    const transactions = response.transactions;
                    const summary = response.summary;
                    
                    const content = `
    <div class="tool-summary mb-4">
        <div class="row">
            <div class="col-md-8">
                <h4 class="text-primary">${tool.code} - ${tool.name}</h4>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h3 class="text-primary mb-0">${summary.stock}</h3>
                                <small class="text-muted">Total Stock</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h3 class="text-danger mb-0">${summary.loaned}</h3>
                                <small class="text-muted">Currently Loaned</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h3 class="text-success mb-0">${summary.available}</h3>
                                <small class="text-muted">Available</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge ${summary.status === 'Available' ? 'bg-success' : summary.status === 'Partially Loaned' ? 'bg-warning' : 'bg-danger'} fs-6">
                    ${summary.status}
                </span>
                <br>
                <small class="text-muted">${summary.total_transactions} transactions</small>
            </div>
        </div>
    </div>
    
    <h5>Transaction History</h5>
    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>History Transaction</th>
                    <th>In</th>
                    <th>Out</th>
                    <th>Status</th>
                    <th>Technician</th>
                </tr>
            </thead>
            <tbody>
                ${transactions.length > 0 ? transactions.map(trans => `
                    <tr>
                        <td>${trans.date ? new Date(trans.date).toLocaleDateString('en-GB') : '-'}</td>
                        <td>
                            <span class="badge ${trans.type === 'usage' ? 'bg-danger' : trans.type === 'adjustment' ? 'bg-warning' : 'bg-success'}">
                                ${trans.type_label}
                            </span>
                        </td>
                        <td class="text-end text-success">
                            ${trans.in > 0 ? '+' + trans.in : '-'}
                        </td>
                        <td class="text-end text-danger">
                            ${trans.out > 0 ? '-' + trans.out : '-'}
                        </td>
                        <td>
                            ${trans.loan_status ? `
                                <span class="badge ${trans.loan_status === 'On Loan' ? 'bg-primary' : 'bg-success'}">
                                    ${trans.loan_status}
                                </span>
                            ` : '-'}
                        </td>
                        <td>${trans.technician || '-'}</td>
                    </tr>
                `).join('') : `
                    <tr>
                        <td colspan="7" class="text-center text-muted">No transactions found</td>
                    </tr>
                `}
            </tbody>
        </table>
    </div>
`;
                    
                    $('#toolDetailContent').html(content);
                } else {
                    $('#toolDetailContent').html(`
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i> ${response.message}
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                console.error('Error loading tool detail:', xhr);
                $('#toolDetailContent').html(`
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> Failed to load tool details.
                    </div>
                `);
            }
        });
        
        $('#toolDetailModal').modal('show');
    });
});
</script>
@endpush