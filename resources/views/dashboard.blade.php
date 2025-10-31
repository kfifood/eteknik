@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card welcome-card gradient-card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="card-title mb-2">Selamat Datang, {{ Auth::user()->full_name ?? 'User' }}! 👋</h3>
                            <p class="card-text mb-2">Kirana Warehousing Efficiency Execution Data</p>
                            <small>
                                @if(Auth::user()->last_login_at && Auth::user()->last_login_at instanceof \Carbon\Carbon)
                                Terakhir login: {{ Auth::user()->last_login_at->format('d M Y H:i') }}
                                @else
                                Kamu login pertama kali
                                @endif
                            </small>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="fas fa-warehouse welcome-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-start border-4 border-primary h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-2">Total Barang</h6>
                            <h2 class="mb-0">{{ $stats['total_items'] ?? 0 }}</h2>
                            <small class="text-muted">{{ $stats['active_items'] ?? 0 }} aktif</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-primary opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-start border-4 border-warning h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-2">Job Order Aktif</h6>
                            <h2 class="mb-0">{{ $stats['active_job_orders'] ?? 0 }}</h2>
                            <small class="text-muted">{{ $stats['pending_job_orders'] ?? 0 }} pending</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-warning opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-start border-4 border-info h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-2">Permintaan Material</h6>
                            <h2 class="mb-0">{{ $stats['pending_material_requests'] ?? 0 }}</h2>
                            <small class="text-muted">{{ $stats['total_material_requests'] ?? 0 }} total</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-info opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-start border-4 border-success h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-2">Peminjaman Alat</h6>
                            <h2 class="mb-0">{{ $stats['active_tool_loans'] ?? 0 }}</h2>
                            <small class="text-muted">{{ $stats['pending_tool_loans'] ?? 0 }} pending</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tools fa-2x text-success opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity and Quick Actions -->
    <div class="row">
        <!-- Recent Job Orders -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-tasks me-2 text-primary"></i>Job Order Terbaru
                    </h5>
                    <a href="{{ route('job-orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if($recentJobOrders && $recentJobOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. Job</th>
                                    <th>Judul</th>
                                    <th>Teknisi</th>
                                    <th>Status</th>
                                    <th class="pe-3">Prioritas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentJobOrders as $job)
                                <tr>
                                    <td class="ps-3 fw-medium">{{ $job->job_number ?? 'N/A' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2">{{ Str::limit($job->title ?? '', 25) }}</span>
                                            @if(($job->priority ?? 0) >= 4)
                                            <span class="badge bg-danger badge-sm">High</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-muted"></i>
                                            </div>
                                            {{ $job->technician->full_name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $status = $job->status ?? 'pending';
                                            $badgeColor = match($status) {
                                                'completed' => 'success',
                                                'in_progress' => 'primary',
                                                'pending' => 'warning',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badgeColor }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td class="pe-3">
                                        <div class="priority-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= ($job->priority ?? 1) ? ' text-warning' : ' text-light' }} small"></i>
                                            @endfor
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada job order terbaru</p>
                        <a href="{{ route('job-orders.create') }}" class="btn btn-primary btn-sm">Buat Job Order Baru</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="#" class="btn btn-primary btn-lg d-flex align-items-center justify-content-start">
                            <i class="fas fa-plus-circle me-3 fa-lg"></i>
                            <div class="text-start">
                                <div class="fw-bold">Buat Job Order</div>
                                <small class="opacity-75">Buat pekerjaan baru</small>
                            </div>
                        </a>

                        <a href="#" class="btn btn-outline-primary btn-lg d-flex align-items-center justify-content-start">
                            <i class="fas fa-clipboard-list me-3 fa-lg"></i>
                            <div class="text-start">
                                <div class="fw-bold">Permintaan Material</div>
                                <small class="opacity-75">Ajukan bahan yang dibutuhkan</small>
                            </div>
                        </a>

                        <a href="#" class="btn btn-outline-warning btn-lg d-flex align-items-center justify-content-start">
                            <i class="fas fa-tools me-3 fa-lg"></i>
                            <div class="text-start">
                                <div class="fw-bold">Peminjaman Alat</div>
                                <small class="opacity-75">Pinjam peralatan kerja</small>
                            </div>
                        </a>

                        <a href="#" class="btn btn-outline-info btn-lg d-flex align-items-center justify-content-start">
                            <i class="fas fa-bolt me-3 fa-lg"></i>
                            <div class="text-start">
                                <div class="fw-bold">Monitoring Listrik</div>
                                <small class="opacity-75">Input data konsumsi</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row: Material Requests and Tool Loans -->
    <div class="row">
        <!-- Recent Material Requests -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-clipboard-check me-2 text-info"></i>Permintaan Material Terbaru
                    </h5>
                    <a href="{{ route('material-requests.index') }}" class="btn btn-sm btn-outline-info">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if($recentMaterialRequests && $recentMaterialRequests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. Permintaan</th>
                                    <th>Job Order</th>
                                    <th>Teknisi</th>
                                    <th class="pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMaterialRequests as $request)
                                <tr>
                                    <td class="ps-3 fw-medium">{{ $request->request_number ?? 'N/A' }}</td>
                                    <td>{{ $request->jobOrder->job_number ?? 'N/A' }}</td>
                                    <td>{{ $request->technician->full_name ?? 'N/A' }}</td>
                                    <td class="pe-3">
                                        @php
                                            $status = $request->status ?? 'pending';
                                            $badgeColor = match($status) {
                                                'approved' => 'success',
                                                'pending' => 'warning',
                                                'rejected' => 'danger',
                                                default => 'primary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badgeColor }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada permintaan material</p>
                        <a href="{{ route('material-requests.create') }}" class="btn btn-info btn-sm">Buat Permintaan</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Tool Loans -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-toolbox me-2 text-success"></i>Peminjaman Alat Terbaru
                    </h5>
                    <a href="{{ route('tool-loans.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if($recentToolLoans && $recentToolLoans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. Peminjaman</th>
                                    <th>Teknisi tujuan</th>
                                    <th>Tujuan digunakan</th>
                                    <th class="pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentToolLoans as $loan)
                                <tr>
                                    <td class="ps-3 fw-medium">{{ $loan->loan_number ?? 'N/A' }}</td>
                                    <td>{{ $loan->technician->full_name ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($loan->purpose ?? '', 20) }}</td>
                                    <td class="pe-3">
                                        @php
                                            $status = $loan->status ?? 'pending';
                                            $badgeColor = match($status) {
                                                'returned' => 'success',
                                                'on_loan' => 'primary',
                                                'pending' => 'warning',
                                                'approved' => 'info',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badgeColor }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-toolbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada peminjaman alat</p>
                        <a href="{{ route('tool-loans.create') }}" class="btn btn-success btn-sm">Ajukan Peminjaman</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.gradient-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 16px;
}

.stat-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
}

.welcome-icon {
    font-size: 4rem;
    opacity: 0.3;
}

.avatar-sm {
    width: 30px;
    height: 30px;
}

.badge-sm {
    font-size: 0.7em;
    padding: 0.25em 0.5em;
}

.priority-stars {
    font-size: 0.9em;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
    border-color: #f8f9fa;
}

.btn-lg {
    padding: 1rem 1.5rem;
    border-radius: 12px;
}

/* Loading state */
.loading {
    opacity: 0.7;
    pointer-events: none;
}
</style>

<script>
// Animasi untuk card saat dihover
document.querySelectorAll('.stat-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
    });

    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Error handling untuk auto-refresh
function safeRefresh() {
    try {
        // Cek jika ada perubahan data sebelum refresh
        if (confirm('Refresh dashboard untuk data terbaru?')) {
            window.location.reload();
        }
    } catch (error) {
        console.error('Error during refresh:', error);
    }
}

// Auto-refresh dashboard setiap 5 menit (opsional, lebih aman)
setTimeout(function() {
    safeRefresh();
}, 300000);

// Tambahkan loading state untuk semua link
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            // Skip external links atau link dengan target _blank
            if (this.target === '_blank' || this.href.startsWith('http')) {
                return;
            }
            
            // Tambahkan loading state
            this.classList.add('loading');
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
            
            setTimeout(() => {
                this.classList.remove('loading');
                this.innerHTML = originalText;
            }, 3000);
        });
    });
});
</script>
@endsection