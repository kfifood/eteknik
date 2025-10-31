@extends('layouts.app')
@section('title', 'Stock Report')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Stock Report - Non-Tool Items</h1>
    </div>

    <!-- Info Card -->
    <div class="card border-left-info shadow mb-4">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #4361EE;">
                        Stock Report Information
                    </div>
                    <div class="mb-0 font-weight-bold text-gray-800">
                        <small>
                            <i class="bi bi-info-circle"></i>
                            This report shows stock movements for <strong>non-tool items only</strong>.
                            Includes automatic transactions from Material Request approvals.
                        </small>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="bi bi-box-seam fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('stock-report.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small">Search</label>
                    <input type="text" name="search" class="form-control"
                        placeholder="Search item code, item name, etc..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Items per page</label>
                    <select name="per_page" class="form-select">
                        <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5 per page</option>
                        <option value="10" {{ request('per_page', 5) == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page', 5) == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page', 5) == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page', 5) == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-filter me-2"
                            style="background-color: #4361ee; color: white;">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <button type="button" class="btn btn-export me-2" onclick="exportStockReport()"
                            style="background-color: #1D6f42; color: white;">
                            <i class="bi bi-download"></i> Export CSV
                        </button>
                        <a href="{{ route('stock-report.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stock Report Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="stockReportTable">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Date</th>
                            <th>Item Code</th>
                            <th>Item Name</th>
                            <th>Unit</th>
                            <th>Saldo Awal</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $startNumber = ($stockReports->currentPage() - 1) * $stockReports->perPage() + 1;
                        @endphp
                        @forelse($stockReports as $index => $report)
                        <tr>
                            <td class="text-center">
                                <strong>{{ $startNumber + $index }}</strong>
                            </td>
                            <td>{{ $report['date']->format('d/m/Y') }}</td>
                        
                            <td><strong>{{ $report['item_code'] }}</strong></td>
                            <td>{{ $report['item_name'] }}</td>
                            <td class="text-center">{{ $report['unit'] }}</td>
                            <td class="text-end">{{ number_format($report['saldo_awal']) }}</td>
                            <td class="text-end text-success fw-bold">
                                @if($report['in'] > 0)
                                +{{ number_format($report['in']) }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end text-danger fw-bold">
                                @if($report['out'] > 0)
                                -{{ number_format($report['out']) }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold" style="background-color: #f8f9fa;">
                                {{ number_format($report['stock']) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">No stock report data found for non-tool items</p>
                                @if(request()->hasAny(['search', 'start_date', 'end_date']))
                                <a href="{{ route('stock-report.index') }}" class="btn btn-sm btn-primary mt-2">
                                    Clear Filters
                                </a>
                                @endif
                        </tr>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($stockReports->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $stockReports->firstItem() }} to {{ $stockReports->lastItem() }} of
                    {{ $stockReports->total() }} entries
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous Page Link -->
                        @if ($stockReports->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                        @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $stockReports->previousPageUrl() }}" rel="prev">&laquo;</a>
                        </li>
                        @endif

                        <!-- Pagination Elements -->
                        @foreach ($stockReports->getUrlRange(1, $stockReports->lastPage()) as $page => $url)
                        @if ($page == $stockReports->currentPage())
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
                        @if ($stockReports->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $stockReports->nextPageUrl() }}" rel="next">&raquo;</a>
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
                <small>Total: {{ $stockReports->total() }} stock transactions</small>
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

.badge {
    font-size: 0.75em;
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
#stockReportTable tbody tr:hover {
    background-color: #f8f9fa;
}

#stockReportTable td {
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
}
</style>
@endpush
@push('scripts')
<script>
function exportStockReport() {
    // Show loading
    toastr.info('Preparing CSV export...', 'Export', {
        timeOut: 3000
    });

    // Get current filter values termasuk per_page
    const filters = {
        search: $('input[name="search"]').val() || '',
        start_date: $('input[name="start_date"]').val() || '',
        end_date: $('input[name="end_date"]').val() || '',
        per_page: $('select[name="per_page"]').val() || '5'
    };

    // Build query string
    const queryParams = new URLSearchParams();
    Object.keys(filters).forEach(function(key) {
        if (filters[key]) {
            queryParams.append(key, filters[key]);
        }
    });

    const url = `{{ route('stock-report.export') }}?${queryParams.toString()}`;
    console.log('Export URL:', url);

    // Direct download
    window.location.href = url;
}

$(document).ready(function() {
    console.log('Stock Report loaded successfully - Non-Tool Items Only');

    // Update export function untuk include per_page
    function exportWithFilters() {
        exportStockReport();
    }
});
</script>
@endpush