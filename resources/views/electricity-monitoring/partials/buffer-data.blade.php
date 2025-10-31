<!-- Filter Card -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('electricity-monitoring.index') }}" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="tab" value="buffer">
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
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="waiting_approval" {{ request('status') == 'waiting_approval' ? 'selected' : '' }}>Waiting Approval</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-grid gap-2 d-md-flex">
                    <button type="submit" class="btn btn-filter me-2" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('electricity-monitoring.index', ['tab' => 'buffer']) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Buffer Data Table -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="bufferMonitoringTable">
                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Operation Type</th>
                        <th>LBP</th>
                        <th>BP</th>
                        <th>kWh</th>
                        <th>Status</th>
                        <th>Recorded By</th>
                        <th>Recorded At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $startNumber = ($bufferData->currentPage() - 1) * $bufferData->perPage() + 1;
                    @endphp
                    @forelse($bufferData as $index => $buffer)
                    <tr>
                        <td class="text-center">{{ $startNumber + $index }}</td>
                        <td>
                            <strong>{{ \Carbon\Carbon::parse($buffer->monitoring_date)->format('d/m/Y') }}</strong>
                        </td>
                        <td>
                            @switch($buffer->time_slot)
                                @case('06_today')
                                    <span class="badge bg-primary">06:00 Today</span>
                                    @break
                                @case('18')
                                    <span class="badge bg-warning text-dark">18:00</span>
                                    @break
                                @case('22')
                                    <span class="badge bg-info">22:00</span>
                                    @break
                                @case('06_tomorrow')
                                    <span class="badge bg-success">06:00 Tomorrow</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            <span class="badge operation-{{ $buffer->operation_type }} buffer-status-badge">
                                {{ ucfirst($buffer->operation_type) }}
                            </span>
                            @if($buffer->parent_id)
                                <br><small class="text-muted">Parent ID: {{ $buffer->parent_id }}</small>
                            @endif
                        </td>
                        <td>
                            <strong class="text-primary">{{ number_format($buffer->lbp, 2) }}</strong>
                        </td>
                        <td>
                            <strong class="text-warning">{{ number_format($buffer->bp, 2) }}</strong>
                        </td>
                        <td>
                            <strong class="text-info">{{ number_format($buffer->kwh, 2) }}</strong>
                        </td>
                        <td>
                            <span class="badge status-{{ $buffer->status }} buffer-status-badge">
                                {{ ucfirst(str_replace('_', ' ', $buffer->status)) }}
                            </span>
                        </td>
                        <td>
                            {{ $buffer->recorder->full_name ?? 'N/A' }}
                        </td>
                        <td>
                            {{ $buffer->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-info view-buffer" 
                                    data-buffer-id="{{ $buffer->id }}" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </button>
                                
                                @if($buffer->status === 'draft')
                                <button type="button" class="btn btn-warning edit-buffer" 
                                    data-buffer-id="{{ $buffer->id }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @endif

                                @if(in_array($buffer->status, ['draft', 'rejected']))
                                <form action="#" method="POST" class="d-inline delete-buffer-form"
                                    data-buffer-id="{{ $buffer->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger delete-buffer-btn" title="Delete">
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
                            <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0">No buffer data found</p>
                            @if(request()->hasAny(['search', 'start_date', 'end_date', 'status']))
                            <a href="{{ route('electricity-monitoring.index', ['tab' => 'buffer']) }}"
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
        @if($bufferData->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $bufferData->firstItem() }} to {{ $bufferData->lastItem() }} of
                {{ $bufferData->total() }} entries
            </div>
            
            <!-- Custom Pagination Links -->
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">
                    <!-- Previous Page Link -->
                    @if ($bufferData->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $bufferData->previousPageUrl() }}&tab=buffer" rel="prev">&laquo;</a>
                        </li>
                    @endif

                    <!-- Pagination Elements -->
                    @php
                        $current = $bufferData->currentPage();
                        $last = $bufferData->lastPage();
                        $start = max(1, $current - 2);
                        $end = min($last, $current + 2);
                    @endphp

                    @if($start > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ $bufferData->url(1) }}&tab=buffer">1</a>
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
                                <a class="page-link" href="{{ $bufferData->url($i) }}&tab=buffer">{{ $i }}</a>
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
                            <a class="page-link" href="{{ $bufferData->url($last) }}&tab=buffer">{{ $last }}</a>
                        </li>
                    @endif

                    <!-- Next Page Link -->
                    @if ($bufferData->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $bufferData->nextPageUrl() }}&tab=buffer" rel="next">&raquo;</a>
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
            <small>Total: {{ $bufferData->total() }} buffer records</small>
        </div>
    </div>
</div>

<!-- Date Summary Section -->
@if($bufferSummary['pending_dates']->count() > 0)
<div class="card shadow mt-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-list-check"></i> Data Lengkap Menunggu Approval
        </h6>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($bufferSummary['pending_dates'] as $dateSummary)
            @if($dateSummary->pending_slots == 4) <!-- Hanya tampilkan yang sudah lengkap dan waiting approval -->
            <div class="col-md-4 mb-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="card-title text-warning">
                            <i class="bi bi-calendar-check"></i> 
                            {{ \Carbon\Carbon::parse($dateSummary->monitoring_date)->format('d/m/Y') }}
                        </h6>
                        
                        <div class="progress mb-2" style="height: 20px;">
                            @php
                                $percentage = ($dateSummary->pending_slots / 4) * 100;
                            @endphp
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ $percentage }}%" 
                                 aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                {{ $dateSummary->pending_slots }}/4 Waiting Approval
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
                            <button type="button" class="btn btn-success btn-sm approve-date-btn" 
                                    data-date="{{ $dateSummary->monitoring_date }}">
                                <i class="bi bi-check-lg"></i> Approve All
                            </button>
                            <button type="button" class="btn btn-danger btn-sm reject-date-btn"
                                    data-date="{{ $dateSummary->monitoring_date }}">
                                <i class="bi bi-x-lg"></i> Reject All
                            </button>
                            @else
                            <div class="alert alert-info text-center py-2">
                                <small>Menunggu approval admin</small>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</div>
@endif