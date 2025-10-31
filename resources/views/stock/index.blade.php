@extends('layouts.app')
@section('title', 'Stocks')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Material-Tool Stock Management</h1>
        <div class="btn-group">
            <button type="button" class="btn btn-create" data-bs-toggle="modal"
                data-bs-target="#createStockTransactionModal" style="background-color: #4361EE; color: white;">
                <i class="bi bi-plus-circle"></i> New Transaction
            </button>
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#quickAdjustmentModal">
                <i class="bi bi-arrow-left-right"></i> Quick Adjustment
            </button>
        </div>
    </div>

    <!-- Stock Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Items
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stockSummary['total_items'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-box-seam fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Low Stock Items
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stockSummary['low_stock_items'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Today's Transactions
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stockSummary['today_transactions'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                This Month Transactions
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stockSummary['this_month_transactions'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('stock.current-stock') }}"
                                class="btn btn-outline-primary w-100 view-current-stock">
                                <i class="bi bi-clipboard-data"></i> View Current Stock
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('stock.low-stock') }}"
                                class="btn btn-outline-warning w-100 view-low-stock">
                                <i class="bi bi-exclamation-triangle"></i> View Low Stock
                            </a>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-outline-info w-100" data-bs-toggle="modal"
                                data-bs-target="#stockMovementModal">
                                <i class="bi bi-graph-up"></i> Item Stock Movement
                            </button>
                        </div>

                        <!-- Menjadi: -->
                        <div class="col-md-3">
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-outline-success dropdown-toggle"
                                    data-bs-toggle="dropdown">
                                    <i class="bi bi-download"></i> Export Report
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item btn-export-csv" href="javascript:void(0)">
                                            <i class="bi bi-file-earmark-text"></i> Export as CSV
                                        </a></li>
                                    <li><a class="dropdown-item btn-export-excel" href="javascript:void(0)">
                                            <i class="bi bi-file-earmark-excel"></i> Export as Excel
                                        </a></li>
                                    <li><a class="dropdown-item btn-export-pdf" href="javascript:void(0)">
                                            <i class="bi bi-file-earmark-pdf"></i> Export as PDF
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('stock.index') }}" method="GET" class="row g-3">
            <div class="col-md-2">
                <input type="text" name="search" class="form-control"
                    placeholder="Search item..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    @foreach(App\Models\ItemStock::getTypeOptions() as $value => $label)
                    <option value="{{ $value }}" {{ request('type') === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2">
                <select name="per_page" class="form-select">
                    <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5 per page</option>
                    <option value="10" {{ request('per_page', 5) == 10 ? 'selected' : '' }}>10 per page</option>
                    <option value="25" {{ request('per_page', 5) == 25 ? 'selected' : '' }}>25 per page</option>
                    <option value="50" {{ request('per_page', 5) == 50 ? 'selected' : '' }}>50 per page</option>
                    <option value="100" {{ request('per_page', 5) == 100 ? 'selected' : '' }}>100 per page</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-search w-100" style="background-color: #4361EE; color: white;">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

    <!-- Stock Transactions Table -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="stockTransactionsTable">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Date</th>
                        <th>Document No.</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Current Stock</th>
                        <th>Notes</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $startNumber = ($stockTransactions->currentPage() - 1) * $stockTransactions->perPage() + 1;
                    @endphp
                    @forelse($stockTransactions as $index => $transaction)
                    <tr>
                        <td class="text-center">
                            <strong>{{ $startNumber + $index }}</strong>
                        </td>
                        <td>{{ $transaction->date->format('d/m/Y') }}</td>
                        <td>
                            <strong>{{ $transaction->document_number }}</strong>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $transaction->item->code }}</strong>
                                <br>
                                <small class="text-muted">{{ $transaction->item->name }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="badge {{ $transaction->getTypeBadgeClass() }}">
                                    {{ App\Models\ItemStock::getTypeOptions()[$transaction->type] }}
                                </span>
                                @if($transaction->loan_status)
                                <span class="badge {{ $transaction->getLoanStatusBadgeClass() }}">
                                    {{ $transaction->getLoanStatusLabel() }}
                                </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="{{ $transaction->is_in ? 'text-success' : 'text-danger' }}">
                                {{ $transaction->is_in ? '+' : '' }}{{ $transaction->quantity }}
                                <small class="text-muted">
                                    {{ $transaction->item->unit->abbreviation ?? 'unit' }}
                                </small>
                            </span>
                        </td>
                        <td>
                            @php
                            $currentStock = $transaction->item->current_stock;
                            $isLowStock = $currentStock < $transaction->item->min_stock;
                            $unitAbbr = $transaction->item->unit->abbreviation ?? 'unit';
                            @endphp
                            <span class="{{ $isLowStock ? 'text-warning' : 'text-dark' }}">
                                {{ $currentStock }}
                                <small class="text-muted">{{ $unitAbbr }}</small>
                                @if($isLowStock)
                                <br>
                                <small class="text-danger">(Min: {{ $transaction->item->min_stock }})</small>
                                @endif
                            </span>
                        </td>
                        <td>{{ $transaction->notes ? Str::limit($transaction->notes, 50) : '-' }}</td>
                        <td>{{ $transaction->creator->full_name }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-info view-stock-transaction"
                                    data-bs-toggle="modal" data-bs-target="#viewStockTransactionModal"
                                    data-transaction-id="{{ $transaction->id }}" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-warning edit-stock-transaction"
                                    data-bs-toggle="modal" data-bs-target="#editStockTransactionModal"
                                    data-transaction="{{ json_encode($transaction) }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('stock.destroy', $transaction) }}" method="POST"
                                    class="d-inline delete-stock-transaction-form">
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
                        <td colspan="10" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0">No stock transactions found</p>
                            @if(request()->hasAny(['search', 'type', 'item_id', 'start_date', 'end_date']))
                            <a href="{{ route('stock.index') }}" class="btn btn-sm btn-primary mt-2">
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
        @if($stockTransactions->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $stockTransactions->firstItem() }} to {{ $stockTransactions->lastItem() }} of {{ $stockTransactions->total() }} entries
            </div>
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">
                    <!-- Previous Page Link -->
                    @if ($stockTransactions->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $stockTransactions->previousPageUrl() }}" rel="prev">&laquo;</a>
                        </li>
                    @endif

                    <!-- Pagination Elements -->
                    @foreach ($stockTransactions->getUrlRange(1, $stockTransactions->lastPage()) as $page => $url)
                        @if ($page == $stockTransactions->currentPage())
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
                    @if ($stockTransactions->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $stockTransactions->nextPageUrl() }}" rel="next">&raquo;</a>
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
            <small>Total: {{ $stockTransactions->total() }} stock transactions</small>
        </div>
    </div>
</div>
<!-- Include Modals -->
@include('stock.modals.create')
@include('stock.modals.view')
@include('stock.modals.edit')
@include('stock.modals.stock')
@include('stock.modals.quick-adjustment')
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

.stock-movement-table {
    max-height: 400px;
    overflow-y: auto;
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

/* Responsive table */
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
// Ganti fungsi exportStockReport dengan yang ini
function exportStockReport(format = 'csv') {
    console.log('Starting export in format:', format);

    // Show loading
    toastr.info(`Preparing ${format.toUpperCase()} export...`, 'Export', {
        timeOut: 3000
    });

    // Get current filter values
    const filters = {
        search: $('input[name="search"]').val() || '',
        type: $('select[name="type"]').val() || '',
        item_id: $('select[name="item_id"]').val() || '',
        start_date: $('input[name="start_date"]').val() || '',
        end_date: $('input[name="end_date"]').val() || ''
    };

    // Build query string
    const queryParams = new URLSearchParams();
    Object.keys(filters).forEach(key => {
        if (filters[key]) {
            queryParams.append(key, filters[key]);
        }
    });

    // Gunakan route baru dengan filter
    const route = '{{ route("stock.export.filtered", ["format" => ":format"]) }}'.replace(':format', format);
    const url = `${route}?${queryParams.toString()}`;
    console.log('Export URL:', url);

    // Untuk PDF, buka di tab baru
    if (format === 'pdf') {
        window.open(url, '_blank');
    } else {
        // Untuk CSV dan Excel, langsung download
        window.location.href = url;
    }
}
// Fungsi untuk export dengan pilihan format
function exportWithFormat(format) {
    exportStockReport(format);
}



$(document).ready(function() {
    let items = [];

    // Add after: let items = [];
    function getTypeBadgeClass(type) {
        switch (type) {
            case 'opening_balance':
                return 'bg-secondary';
            case 'purchase':
                return 'bg-success';
            case 'usage':
                return 'bg-danger';
            case 'adjustment':
                return 'bg-warning text-dark';
            default:
                return 'bg-secondary';
        }
    }

    function getTypeLabel(type) {
        switch (type) {
            case 'opening_balance':
                return 'Opening Balance';
            case 'purchase':
                return 'Purchase';
            case 'usage':
                return 'Usage';
            case 'adjustment':
                return 'Adjustment';
            default:
                return type;
        }
    }

    function loadItems() {
        console.log('Loading items from: {{ route("stock.items") }}');

        $.ajax({
            url: '{{ route("stock.items") }}',
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('.item-dropdown-loading').remove();
                $('#create_item_id, #adjustment_item_id, #edit_item_id, #movement_item_id')
                    .append(
                        '<option value="" class="item-dropdown-loading">Loading items...</option>');
            },
            success: function(response) {
                console.log('Items response:', response);

                // Handle different response formats
                if (response.success && response.items && Array.isArray(response.items)) {
                    items = response.items;
                    console.log('Successfully loaded', items.length, 'items');
                    populateItemDropdowns();
                }
                // Jika response langsung array items
                else if (Array.isArray(response)) {
                    items = response;
                    console.log('Successfully loaded', items.length, 'items (direct array)');
                    populateItemDropdowns();
                }
                // Jika response ada data items
                else if (response.items && Array.isArray(response.items)) {
                    items = response.items;
                    console.log('Successfully loaded', items.length, 'items (nested items)');
                    populateItemDropdowns();
                } else {
                    console.error('Unexpected response format:', response);
                    showItemLoadError('Unexpected response format from server');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error loading items:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    error: error,
                    responseText: xhr.responseText
                });

                let errorMessage = 'Failed to load items. ';
                if (xhr.status === 404) {
                    errorMessage += 'Route not found (404).';
                } else if (xhr.status === 500) {
                    errorMessage += 'Server error occurred.';
                } else {
                    errorMessage += 'Please check your connection.';
                }

                showItemLoadError(errorMessage);
            }
        });
    }

    function showItemLoadError(message) {
        console.error('Item load error:', message);
        const errorOption = '<option value="">Error: ' + message + '</option>';
        $('#create_item_id, #adjustment_item_id, #edit_item_id, #movement_item_id')
            .html(errorOption);

        // Show toastr error only if not 404 (to avoid spamming)
        if (!message.includes('404')) {
            toastr.error(message);
        }
    }

    // Populate item dropdowns
    function populateItemDropdowns() {
        console.log('Populating dropdowns with', items.length, 'items');

        if (items.length === 0) {
            console.warn('No items to populate');
            const errorOption = '<option value="">No items available</option>';
            $('#create_item_id, #adjustment_item_id, #edit_item_id, #movement_item_id')
                .html(errorOption);
            return;
        }

        // Helper function untuk populate single dropdown
        function populateDropdown(selector, includeDataAttributes = false) {
            const dropdown = $(selector);
            dropdown.empty().append('<option value="">Select Item</option>');

            items.forEach(item => {
                if (!item || !item.id) {
                    console.warn('Invalid item found:', item);
                    return;
                }

                let optionText = `${item.code} - ${item.name}`;
                let optionHtml = `<option value="${item.id}"`;

                if (includeDataAttributes) {
                    const unitAbbr = item.unit ? item.unit.abbreviation : 'unit';
                    const minStock = item.min_stock || 0;
                    optionHtml += ` data-unit="${unitAbbr}" data-min-stock="${minStock}"`;
                }

                optionHtml += `>${optionText}</option>`;
                dropdown.append(optionHtml);
            });

            console.log(`Populated ${selector} with ${items.length} items`);
        }

        // Populate masing-masing dropdown
        try {
            populateDropdown('#create_item_id', true);
            populateDropdown('#adjustment_item_id');
            populateDropdown('#edit_item_id');
            populateDropdown('#movement_item_id');
        } catch (error) {
            console.error('Error populating dropdowns:', error);
            showItemLoadError('Error populating item dropdowns');
        }
    }

    // Show item info when item is selected di create modal
    $(document).on('change', '#create_item_id', function() {
        const itemId = this.value;
        const itemInfo = $('#itemInfo');

        if (itemId) {
            const selectedItem = items.find(item => item.id == itemId);
            if (selectedItem) {
                const unitAbbr = selectedItem.unit ? selectedItem.unit.abbreviation : '-';
                const minStock = selectedItem.min_stock || 0;
                const currentStock = selectedItem.current_stock || 0;
                const isLowStock = currentStock < minStock;

                itemInfo.html(`
                    <strong>Current Stock:</strong> ${currentStock} ${unitAbbr} | 
                    <strong>Minimum Stock:</strong> ${minStock} ${unitAbbr}
                    ${isLowStock ? '<span class="badge bg-warning ms-2">Low Stock</span>' : ''}
                    <br>
                    <small class="text-muted">Category: ${selectedItem.category ? selectedItem.category.name : '-'}</small>
                `);
                itemInfo.show();
            }
        } else {
            itemInfo.hide();
        }
    });

    // Handle view stock transaction button click
    $('.view-stock-transaction').on('click', function() {
        const transactionId = $(this).data('transaction-id');
        console.log('=== VIEW MODAL DEBUG START ===');
        console.log('Transaction ID:', transactionId);

        // Show loading
        $('#viewStockTransactionContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading transaction details...</p>
        </div>
    `);

        $.ajax({
            url: `/stock/${transactionId}`,
            method: 'GET',
            success: function(response) {
                console.log('=== AJAX RESPONSE ===');
                console.log('Full response:', response);
                console.log('Success:', response.success);
                console.log('StockTransaction:', response.stockTransaction);
                console.log('Debug data:', response.debug);

                if (response.success && response.stockTransaction) {
                    const transaction = response.stockTransaction;
                    console.log('Transaction object:', transaction);
                    console.log('Item:', transaction.item);
                    console.log('Creator:', transaction.creator);

                    // Build content
                    const content = buildViewModalContent(transaction);
                    $('#viewStockTransactionContent').html(content);

                } else {
                    console.log('Response not successful');
                    $('#viewStockTransactionContent').html(`
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        ${response.message || 'Failed to load transaction details.'}
                        ${response.debug ? '<br><small>Check console for debug info</small>' : ''}
                    </div>
                `);
                }
                console.log('=== VIEW MODAL DEBUG END ===');
            },
            error: function(xhr, status, error) {
                console.error('=== AJAX ERROR ===');
                console.error('Status:', xhr.status);
                console.error('Error:', error);
                console.error('Response:', xhr.responseText);

                let errorMessage = 'Failed to load transaction details.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                $('#viewStockTransactionContent').html(`
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Error ${xhr.status}:</strong> ${errorMessage}
                    <br><small>Check browser console for details</small>
                </div>
            `);
            }
        });
    });

    // Helper function untuk build content
    function buildViewModalContent(transaction) {
        console.log('Building content for transaction:', transaction);

        // Safe data extraction
        const item = transaction.item || {};
        const unit = item.unit || {};
        const category = item.category || {};
        const creator = transaction.creator || {};

        console.log('Extracted item:', item);
        console.log('Extracted unit:', unit);
        console.log('Extracted category:', category);
        console.log('Extracted creator:', creator);

        // Quantity formatting
        const quantitySign = transaction.quantity > 0 ? '+' : '';
        const quantityClass = transaction.quantity > 0 ? 'text-success' : 'text-danger';
        const quantityDisplay = `${quantitySign}${Math.abs(transaction.quantity)}`;

        // Type formatting
        const typeLabel = getTypeLabel(transaction.type);
        const typeBadgeClass = getTypeBadgeClass(transaction.type);

        return `
        <div class="row">
            <div class="col-md-6">
                <h5>Transaction Details</h5>
                <table class="table table-sm">
                    <tr>
                        <th style="width: 40%;">Document Number:</th>
                        <td>${transaction.document_number || '-'}</td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>${transaction.date || '-'}</td>
                    </tr>
                    <tr>
                        <th>Type:</th>
                        <td><span class="badge ${typeBadgeClass}">${typeLabel}</span></td>
                    </tr>
                    <tr>
                        <th>Quantity:</th>
                        <td class="${quantityClass}">
                            ${quantityDisplay} ${unit.abbreviation || 'unit'}
                        </td>
                    </tr>
                    <tr>
                        <th>Created By:</th>
                        <td>${creator.full_name || '-'}</td>
                    </tr>
                    <tr>
                        <th>Created At:</th>
                        <td>${transaction.created_at || '-'}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Item Information</h5>
                <table class="table table-sm">
                    <tr>
                        <th style="width: 40%;">Item Code:</th>
                        <td>${item.code || '-'}</td>
                    </tr>
                    <tr>
                        <th>Item Name:</th>
                        <td>${item.name || '-'}</td>
                    </tr>
                    <tr>
                        <th>Category:</th>
                        <td>${category.name || '-'}</td>
                    </tr>
                    <tr>
                        <th>Unit:</th>
                        <td>${unit.abbreviation || '-'}</td>
                    </tr>
                    <tr>
                        <th>Current Stock:</th>
                        <td>${item.current_stock || '0'} ${unit.abbreviation || 'unit'}</td>
                    </tr>
                    <tr>
                        <th>Min Stock:</th>
                        <td>${item.min_stock || '0'} ${unit.abbreviation || 'unit'}</td>
                    </tr>
                </table>
            </div>
        </div>
        ${transaction.notes ? `
        <div class="row mt-3">
            <div class="col-12">
                <h5>Notes</h5>
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0">${transaction.notes}</p>
                    </div>
                </div>
            </div>
        </div>
        ` : ''}
    `;
    }

    // Handle edit stock transaction button click
    $('.edit-stock-transaction').on('click', function() {
        const transaction = $(this).data('transaction');

        console.log('Transaction data:', transaction); // Debug

        // Format tanggal ke YYYY-MM-DD
        let transactionDate = transaction.date;

        // Konversi format tanggal jika diperlukan
        if (transactionDate) {
            // Jika format DD/MM/YYYY, konversi ke YYYY-MM-DD
            if (transactionDate.includes('/')) {
                const parts = transactionDate.split('/');
                if (parts.length === 3) {
                    transactionDate =
                        `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
                }
            }
            // Jika sudah object Date
            else if (typeof transactionDate === 'string') {
                const dateObj = new Date(transactionDate);
                if (!isNaN(dateObj.getTime())) {
                    transactionDate = dateObj.toISOString().split('T')[0];
                }
            }
        }

        console.log('Formatted date:', transactionDate); // Debug

        // Populate modal dengan transaction data
        $('#edit_item_id').val(transaction.item_id);
        $('#edit_type').val(transaction.type);
        $('#edit_quantity').val(Math.abs(transaction.quantity));
        $('#edit_date').val(transactionDate);
        $('#edit_document_number').val(transaction.document_number);
        $('#edit_notes').val(transaction.notes);

        // PERBAIKAN: Gunakan route yang benar
        $('#editStockTransactionForm').attr('action', `/stock/${transaction.id}`);
    });

    // Handle stock movement item selection
    $('#movement_item_id').on('change', function() {
        const itemId = this.value;
        console.log('=== STOCK MOVEMENT DEBUG ===');
        console.log('Selected Item ID:', itemId);

        if (!itemId) {
            $('#stockMovementContent').html(`
            <div class="text-center text-muted py-4">
                <i class="bi bi-graph-up" style="font-size: 3rem;"></i>
                <p class="mt-2">Please select an item to view stock movement</p>
            </div>
        `);
            return;
        }

        // Show loading
        $('#stockMovementContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading stock movement for item ID: ${itemId}</p>
        </div>
    `);

        $.ajax({
            url: `/stock/item/${itemId}/movement`,
            method: 'GET',
            success: function(response) {
                console.log('Stock movement response:', response);

                if (response.success) {
                    const item = response.item;
                    const transactions = response.transactions || [];

                    console.log('Item data:', item);
                    console.log('Transactions count:', transactions.length);

                    let transactionsHtml = '';

                    if (transactions.length > 0) {
                        transactionsHtml = `
                        <div class="table-responsive stock-movement-table">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Document No.</th>
                                        <th>Type</th>
                                        <th>Quantity</th>
                                        <th>Notes</th>
                                        <th>Created By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${transactions.map(trans => `
                                        <tr>
                                            <td>${trans.date || '-'}</td>
                                            <td>${trans.document_number || '-'}</td>
                                            <td>
                                                <span class="badge ${trans.type_badge_class || 'bg-secondary'}">
                                                    ${trans.type_label || trans.type}
                                                </span>
                                            </td>
                                            <td class="${trans.is_in ? 'text-success' : 'text-danger'}">
                                                ${trans.is_in ? '+' : ''}${trans.quantity}
                                                ${item.unit ? item.unit.abbreviation : 'unit'}
                                            </td>
                                            <td>${trans.notes || '-'}</td>
                                            <td>${trans.creator ? trans.creator.full_name : '-'}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2 text-muted">
                            Showing last ${transactions.length} transactions
                        </div>
                    `;
                    } else {
                        transactionsHtml = `
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            No transactions found for this item.
                        </div>
                    `;
                    }

                    const content = `
                    <div class="alert ${response.is_below_min_stock ? 'alert-warning' : 'alert-info'}">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Item:</strong> ${item.code} - ${item.name}
                            </div>
                            <div class="col-md-3">
                                <strong>Current Stock:</strong> ${response.current_stock} ${item.unit ? item.unit.abbreviation : 'unit'}
                            </div>
                            <div class="col-md-3">
                                <strong>Minimum Stock:</strong> ${item.min_stock} ${item.unit ? item.unit.abbreviation : 'unit'}
                            </div>
                        </div>
                        ${response.is_below_min_stock ? 
                            '<div class="mt-2"><span class="badge bg-warning">Low Stock</span></div>' : 
                            ''
                        }
                    </div>
                    <h6>Recent Transactions</h6>
                    ${transactionsHtml}
                `;

                    $('#stockMovementContent').html(content);
                } else {
                    $('#stockMovementContent').html(`
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        ${response.message || 'Failed to load stock movement data.'}
                    </div>
                `);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading stock movement:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    error: error,
                    responseText: xhr.responseText
                });

                $('#stockMovementContent').html(`
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Error ${xhr.status}:</strong> Failed to load stock movement data.
                    <br><small>Check browser console for details</small>
                </div>
            `);
            }
        });
    });

    // Handle view current stock
    $('.view-current-stock').on('click', function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("stock.current-stock") }}',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    let stockHtml = '';

                    if (response.stock_data.length > 0) {
                        stockHtml = `
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Code</th>
                                            <th>Item Name</th>
                                            <th>Category</th>
                                            <th>Current Stock</th>
                                            <th>Min Stock</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${response.stock_data.map(itemData => `
                                            <tr>
                                                <td>${itemData.item.code}</td>
                                                <td>${itemData.item.name}</td>
                                                <td>${itemData.item.category ? itemData.item.category.name : '-'}</td>
                                                <td>${itemData.current_stock} ${itemData.item.unit.abbreviation}</td>
                                                <td>${itemData.item.min_stock} ${itemData.item.unit.abbreviation}</td>
                                                <td>
                                                    ${itemData.is_below_min_stock ? 
                                                        '<span class="badge bg-warning">Low Stock</span>' : 
                                                        '<span class="badge bg-success">Normal</span>'
                                                    }
                                                </td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        `;
                    } else {
                        stockHtml = '<p class="text-muted">No items found.</p>';
                    }

                    $('#viewStockTransactionContent').html(`
                        <h5>Current Stock Overview</h5>
                        ${stockHtml}
                    `);
                    $('#viewStockTransactionModal').modal('show');
                }
            },
            error: function(xhr) {
                console.error('Error loading current stock:', xhr);
                toastr.error('Failed to load current stock.');
            }
        });
    });

    // Handle view low stock - PERBAIKAN VERSI BARU
    $('.view-low-stock').on('click', function(e) {
        e.preventDefault();

        // Show loading
        $('#viewStockTransactionContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading low stock items...</p>
        </div>
    `);

        // Show modal first
        $('#viewStockTransactionModal').modal('show');

        $.ajax({
            url: '{{ route("stock.low-stock") }}',
            method: 'GET',
            success: function(response) {
                console.log('Low stock response:', response);

                if (response.success && response.low_stock_items) {
                    let lowStockHtml = '';

                    if (response.low_stock_items.length > 0) {
                        lowStockHtml = `
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong>Warning:</strong> ${response.count} items are below minimum stock level.
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Category</th>
                                        <th>Current Stock</th>
                                        <th>Min Stock</th>
                                        <th>Difference</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                        // PERBAIKAN: Gunakan forEach biasa untuk menghindari template literal error
                        response.low_stock_items.forEach(function(item) {
                            const currentStock = Number(item.current_stock) || 0;
                            const minStock = Number(item.min_stock) || 0;
                            const difference = Number(item.difference) || 0;
                            const unitAbbr = item.unit ? item.unit.abbreviation :
                                'unit';

                            console.log('Processing item:', {
                                code: item.code,
                                current: currentStock,
                                min: minStock,
                                diff: difference
                            });

                            // PERBAIKAN: Gunakan string concatenation untuk menghindari template literal issues
                            lowStockHtml += '<tr>' +
                                '<td>' + (item.code || '-') + '</td>' +
                                '<td>' + (item.name || '-') + '</td>' +
                                '<td>' + (item.category ? item.category.name :
                                '-') + '</td>' +
                                '<td>' + currentStock + ' ' + unitAbbr + '</td>' +
                                '<td>' + minStock + ' ' + unitAbbr + '</td>' +
                                '<td class="text-danger">' + difference + ' ' +
                                unitAbbr + '</td>' +
                                '</tr>';
                        });

                        lowStockHtml += `
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3 text-muted">
                            <small>
                                <i class="bi bi-info-circle"></i>
                                Difference shows how much below minimum stock each item is.
                            </small>
                        </div>
                    `;
                    } else {
                        lowStockHtml = `
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i>
                            <strong>Great!</strong> All items are above minimum stock level.
                        </div>
                    `;
                    }

                    $('#viewStockTransactionContent').html(`
                    <h5 class="mb-3">
                        <i class="bi bi-exclamation-triangle text-warning"></i>
                        Low Stock Items
                    </h5>
                    ${lowStockHtml}
                `);
                } else {
                    $('#viewStockTransactionContent').html(`
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        ${response.message || 'Failed to load low stock items.'}
                    </div>
                `);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading low stock:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    error: error,
                    responseText: xhr.responseText
                });

                $('#viewStockTransactionContent').html(`
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Error ${xhr.status}:</strong> Failed to load low stock items.
                    <br><small>Check browser console for details</small>
                </div>
            `);
            }
        });
    });

    // Handle form submissions
    $('#createStockTransactionForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');

        // Disable submit button
        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Creating...');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#createStockTransactionModal').modal('hide');
                form[0].reset();
                $('#itemInfo').hide();
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(
                    '<i class="bi bi-check-circle"></i> Create Transaction');

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';

                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    toastr.error(errorMessage);
                } else {
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to create stock transaction. Please try again.');
                }
            }
        });
    });

    $('#editStockTransactionForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#editStockTransactionModal').modal('hide');
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(
                    '<i class="bi bi-check-circle"></i> Update Transaction');

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';

                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    toastr.error(errorMessage);
                } else {
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to update stock transaction. Please try again.');
                }
            }
        });
    });

    $('#quickAdjustmentForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Adjusting...');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#quickAdjustmentModal').modal('hide');
                form[0].reset();
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(
                    '<i class="bi bi-arrow-left-right"></i> Adjust Stock');

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';

                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    toastr.error(errorMessage);
                } else {
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to adjust stock. Please try again.');
                }
            }
        });
    });

    // Handle delete with AJAX for better feedback
    $('.delete-stock-transaction-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const deleteBtn = form.find('button[type="submit"]');

        if (confirm(
                'Are you sure you want to delete this stock transaction? This action cannot be undone.'
            )) {
            deleteBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Deleting...');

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
                    deleteBtn.prop('disabled', false).html('<i class="bi bi-trash"></i>');

                    if (xhr.status === 422) {
                        toastr.error(xhr.responseJSON?.message);
                    } else {
                        toastr.error(
                            'Failed to delete stock transaction. Please try again.');
                    }
                }
            });
        }
    });

    // Load items ketika modal dibuka - dengan improvement
    $('#createStockTransactionModal').on('show.bs.modal', function() {
        console.log('Create modal opened');
        if (items.length === 0) {
            loadItems();
        }
    });

    $('#quickAdjustmentModal').on('show.bs.modal', function() {
        console.log('Quick adjustment modal opened');
        if (items.length === 0) {
            loadItems();
        }
    });

    $('#stockMovementModal').on('show.bs.modal', function() {
        console.log('Stock movement modal opened');
        if (items.length === 0) {
            loadItems();
        }
    });

    $('#editStockTransactionModal').on('show.bs.modal', function() {
        console.log('Edit modal opened');
        if (items.length === 0) {
            loadItems();
        }
    });

    // Preload items ketika page pertama kali load
    console.log('Initializing stock management...');
    loadItems();

    // Set default dates
    $('#create_date').val(new Date().toISOString().split('T')[0]);

    // Reset modals ketika closed
    $('#createStockTransactionModal, #editStockTransactionModal, #quickAdjustmentModal').on('hidden.bs.modal',
        function() {
            $(this).find('form')[0].reset();
            $('#itemInfo').hide();

            // Reset button states
            $(this).find('button[type="submit"]').prop('disabled', false);
        });

    // Update button handler untuk export
    $('.btn-export-csv').on('click', function() {
        exportWithFormat('csv');
    });

    $('.btn-export-excel').on('click', function() {
        exportWithFormat('excel');
    });

    $('.btn-export-pdf').on('click', function() {
        exportWithFormat('pdf');
    });

});
</script>
@endpush