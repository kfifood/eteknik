<!-- Filter Card -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('electricity-monitoring.index') }}" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="tab" value="approved">
            <div class="col-md-3">
                <label class="form-label small">Search</label>
                <input type="text" name="search" class="form-control"
                    placeholder="Search by keterangan or recorder..." value="{{ request('search') }}">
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
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                    <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25 per page</option>
                    <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50 per page</option>
                    <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100 per page</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-grid gap-2 d-md-flex">
                    <button type="submit" class="btn btn-filter me-2" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('electricity-monitoring.index', ['tab' => 'approved']) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Approved Data Table -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="electricityMonitoringTable">
                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Date</th>
                        <th>Total LBP</th>
                        <th>Total BP</th>
                        <th>Total kWh</th>
                        <th>Total kVARh</th>
                        <th>Biaya LBP</th>
                        <th>Biaya BP</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $startNumber = ($electricityData->currentPage() - 1) * $electricityData->perPage() + 1;
                    @endphp
                    @forelse($electricityData as $index => $monitoring)
                    <tr>
                        <td class="text-center">{{ $startNumber + $index }}</td>
                        <td>
                            <strong>{{ $monitoring->monitoring_date->format('d/m/Y') }}</strong>
                        </td>
                        <td>
                            <strong class="text-primary">{{ number_format($monitoring->total_lbp, 2) }}</strong>
                            <br><small class="text-muted">kWh</small>
                        </td>
                        <td>
                            <strong class="text-warning">{{ number_format($monitoring->total_bp, 2) }}</strong>
                            <br><small class="text-muted">kWh</small>
                        </td>
                        <td>
                            <strong class="text-info">{{ number_format($monitoring->total_kwh, 2) }}</strong>
                            <br><small class="text-muted">kWh</small>
                        </td>
                        <td>
                            <strong class="text-secondary">{{ number_format($monitoring->total_kvarh, 2) }}</strong>
                            <br><small class="text-muted">kVARh</small>
                        </td>
                        <td>
                            <strong class="text-success">Rp {{ number_format($monitoring->biaya_lbp, 2) }}</strong>
                        </td>
                        <td>
                            <strong class="text-danger">Rp {{ number_format($monitoring->biaya_bp, 2) }}</strong>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-info view-monitoring" data-bs-toggle="modal"
                                    data-bs-target="#viewElectricityMonitoringModal"
                                    data-monitoring-id="{{ $monitoring->id }}" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-warning edit-monitoring" data-bs-toggle="modal"
                                    data-bs-target="#editElectricityMonitoringModal"
                                    data-monitoring="{{ json_encode($monitoring) }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
                                <button type="button" class="btn btn-secondary edit-to-buffer" 
                                    data-monitoring-id="{{ $monitoring->id }}"
                                    data-monitoring-date="{{ $monitoring->monitoring_date->format('Y-m-d') }}"
                                    title="Request Edit via Buffer">
                                    <i class="bi bi-send"></i>
                                </button>
                                @endif
                                <form action="{{ route('electricity-monitoring.destroy', $monitoring) }}"
                                    method="POST" class="d-inline delete-monitoring-form"
                                    data-monitoring-id="{{ $monitoring->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger delete-btn" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0">No approved electricity monitoring data found</p>
                            @if(request()->hasAny(['search', 'start_date', 'end_date']))
                            <a href="{{ route('electricity-monitoring.index', ['tab' => 'approved']) }}"
                                class="btn btn-sm btn-primary mt-2">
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
        @if($electricityData->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $electricityData->firstItem() }} to {{ $electricityData->lastItem() }} of
                {{ $electricityData->total() }} entries
            </div>
            
            <!-- Custom Pagination Links -->
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">
                    <!-- Previous Page Link -->
                    @if ($electricityData->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $electricityData->previousPageUrl() }}&tab=approved" rel="prev">&laquo;</a>
                        </li>
                    @endif

                    <!-- Pagination Elements -->
                    @php
                        $current = $electricityData->currentPage();
                        $last = $electricityData->lastPage();
                        $start = max(1, $current - 2);
                        $end = min($last, $current + 2);
                    @endphp

                    @if($start > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ $electricityData->url(1) }}&tab=approved">1</a>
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
                                <a class="page-link" href="{{ $electricityData->url($i) }}&tab=approved">{{ $i }}</a>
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
                            <a class="page-link" href="{{ $electricityData->url($last) }}&tab=approved">{{ $last }}</a>
                        </li>
                    @endif

                    <!-- Next Page Link -->
                    @if ($electricityData->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $electricityData->nextPageUrl() }}&tab=approved" rel="next">&raquo;</a>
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
            <small>Total: {{ $electricityData->total() }} approved monitoring records</small>
        </div>
    </div>
</div>