@extends('layouts.app')
@section('title', 'Electricity Monitoring')
@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Electricity Monitoring</h1>
        <div class="btn-group">
            <button type="button" class="btn btn-create me-2" data-bs-toggle="modal"
                data-bs-target="#createElectricityMonitoringModal" style="background-color: #4163EE; color: white;">
                <i class="bi bi-plus-circle"></i> Input Lengkap (Langsung)
            </button>
            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                data-bs-target="#createBufferMonitoringModal">
                <i class="bi bi-clock-history"></i> Input Bertahap (Buffer)
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Approved Data Summary -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Approved Records
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $summary['total_records'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buffer Summary Cards -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Draft (Buffer)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $bufferSummary['total_draft'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-pencil fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Waiting Approval
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $bufferSummary['total_waiting_approval'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Approved (Buffer)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $bufferSummary['total_approved'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check2-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Avg Consumption
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $summary['average_daily_consumption'] }} kWh
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-graph-up fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                Latest Record
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                {{ $summary['latest_record_date'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-event fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <ul class="nav nav-tabs card-header-tabs" id="monitoringTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $tab === 'approved' ? 'active' : '' }}" id="approved-tab" 
                            data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab" 
                            aria-controls="approved" aria-selected="true">
                        <i class="bi bi-check-circle"></i> Approved Data
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $tab === 'buffer' ? 'active' : '' }}" id="buffer-tab" 
                            data-bs-toggle="tab" data-bs-target="#buffer" type="button" role="tab" 
                            aria-controls="buffer" aria-selected="false">
                        <i class="bi bi-clock-history"></i> Buffer Data
                        @if($bufferSummary['total_waiting_approval'] > 0)
                            <span class="badge bg-danger ms-1">{{ $bufferSummary['total_waiting_approval'] }}</span>
                        @endif
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="monitoringTabsContent">
                
                <!-- Approved Data Tab -->
                <div class="tab-pane fade {{ $tab === 'approved' ? 'show active' : '' }}" id="approved" role="tabpanel" aria-labelledby="approved-tab">
                    @include('electricity-monitoring.partials.approved-data')
                </div>

                <!-- Buffer Data Tab -->
                <div class="tab-pane fade {{ $tab === 'buffer' ? 'show active' : '' }}" id="buffer" role="tabpanel" aria-labelledby="buffer-tab">
                    @include('electricity-monitoring.partials.buffer-data')
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Modals -->
<!-- Include Modals -->
@include('electricity-monitoring.modals.create')
@include('electricity-monitoring.modals.create-buffer')
@include('electricity-monitoring.modals.view')
@include('electricity-monitoring.modals.edit')
@include('electricity-monitoring.modals.view-buffer')
@include('electricity-monitoring.modals.edit-buffer')
@include('electricity-monitoring.modals.approve-reject')

@endsection

@push('styles')
<style>
.nav-tabs .nav-link {
    color: #6c757d;
    font-weight: 500;
}

.nav-tabs .nav-link.active {
    color: #4163EE;
    font-weight: 600;
    border-bottom: 3px solid #4163EE;
}

.buffer-status-badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}

.table th {
    font-weight: 600;
    color: #4361ee;
}

.btn-group .btn {
    border-radius: 4px;
    margin-right: 2px;
}

.consumption-stats-table {
    max-height: 400px;
    overflow-y: auto;
}

.form-section {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.form-section h6 {
    color: #4361ee;
    margin-bottom: 15px;
}

/* Status badges */
.status-draft { background-color: #ffc107; color: #000; }
.status-waiting_approval { background-color: #0dcaf0; color: #000; }
.status-approved { background-color: #198754; color: #fff; }
.status-rejected { background-color: #dc3545; color: #fff; }

/* Operation type badges */
.operation-create { background-color: #20c997; color: #fff; }
.operation-edit { background-color: #6f42c1; color: #fff; }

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
// JavaScript untuk sistem buffer
$(document).ready(function() {
    // Buffer System JavaScript
    
    // Check buffer status when date changes
    $('#buffer_monitoring_date').on('change', function() {
        const date = this.value;
        if (date) {
            checkBufferStatus(date);
            loadExistingBufferData(date, $('#buffer_time_slot').val());
        }
    });

    // Check buffer status when time slot changes
    $('#buffer_time_slot').on('change', function() {
        const date = $('#buffer_monitoring_date').val();
        const timeSlot = this.value;
        if (date && timeSlot) {
            loadExistingBufferData(date, timeSlot);
        }
    });

    // Check buffer status for a date
    function checkBufferStatus(date) {
        $.ajax({
            url: `/electricity-monitoring/buffer-status/${date}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    updateBufferStatusDisplay(response.status, response.is_complete);
                }
            },
            error: function() {
                $('#bufferStatusInfo').hide();
            }
        });
    }

    // Update buffer status display
    function updateBufferStatusDisplay(status, isComplete) {
        let statusHtml = '<div class="row">';
        const timeSlots = {
            '06_today': '06:00 Today',
            '18': '18:00',
            '22': '22:00', 
            '06_tomorrow': '06:00 Tomorrow'
        };

        let filledSlots = 0;
        Object.keys(timeSlots).forEach(slot => {
            const slotStatus = status[slot];
            const statusClass = getStatusClass(slotStatus.status);
            const statusText = getStatusText(slotStatus.status);
            
            statusHtml += `
                <div class="col-md-6 mb-2">
                    <span class="badge ${statusClass} me-2">${timeSlots[slot]}</span>
                    <small>${statusText}</small>
                </div>
            `;

            if (slotStatus.status !== 'empty') {
                filledSlots++;
            }
        });

        statusHtml += '</div>';

        // Update progress
        const progressPercentage = (filledSlots / 4) * 100;
        $('#bufferProgressBar').css('width', progressPercentage + '%');
        $('#bufferProgressText').text(`${filledSlots}/4 waktu terisi`);
        $('#bufferProgressDetails').text(isComplete ? 
            'Semua data sudah lengkap dan siap untuk approval!' : 
            `${4 - filledSlots} waktu lagi untuk melengkapi data.`);

        // Update progress bar color based on completion
        if (isComplete) {
            $('#bufferProgressBar').removeClass('bg-warning bg-info').addClass('bg-success');
        } else if (filledSlots >= 2) {
            $('#bufferProgressBar').removeClass('bg-warning bg-success').addClass('bg-info');
        } else {
            $('#bufferProgressBar').removeClass('bg-info bg-success').addClass('bg-warning');
        }

        $('#bufferStatusContent').html(statusHtml);
        $('#bufferStatusInfo').show();
        $('#bufferProgress').show();

        if (isComplete) {
            $('#bufferProgress').removeClass('alert-secondary').addClass('alert-success');
        } else {
            $('#bufferProgress').removeClass('alert-success').addClass('alert-secondary');
        }
    }

    // Load existing buffer data for editing
    function loadExistingBufferData(date, timeSlot) {
        if (!date || !timeSlot) return;

        $.ajax({
            url: `/electricity-monitoring/buffer/${date}/${timeSlot}`,
            method: 'GET',
            success: function(response) {
                if (response.success && response.data) {
                    const data = response.data;
                    $('#existingDataMessage').html(`
                        Data untuk <strong>${getTimeSlotText(timeSlot)}</strong> pada tanggal 
                        <strong>${new Date(date).toLocaleDateString('id-ID')}</strong> sudah ada. 
                        Anda dapat mengupdate data yang sudah ada.
                    `);
                    $('#existingDataWarning').show();

                    // Fill form with existing data
                    $('#buffer_lbp').val(data.lbp || '');
                    $('#buffer_bp').val(data.bp || '');
                    $('#buffer_kwh').val(data.kwh || '');
                    $('#buffer_kvarh').val(data.kvarh || '');
                    $('#buffer_voltage_a').val(data.voltage_a || '');
                    $('#buffer_voltage_b').val(data.voltage_b || '');
                    $('#buffer_voltage_c').val(data.voltage_c || '');
                    $('#buffer_current_a').val(data.current_a || '');
                    $('#buffer_current_b').val(data.current_b || '');
                    $('#buffer_current_c').val(data.current_c || '');
                    $('#buffer_beban').val(data.beban || '');
                    $('#buffer_pf').val(data.pf || '0.85');
                    $('#buffer_dbp').val(data.dbp || '');
                    $('#buffer_tdbp').val(data.tdbp || '');
                    $('#buffer_keterangan').val(data.keterangan || '');
                } else {
                    $('#existingDataWarning').hide();
                    // Clear form if no existing data
                    if (!$('#buffer_monitoring_date').val() && !$('#buffer_time_slot').val()) {
                        clearBufferForm();
                    }
                }
            },
            error: function() {
                $('#existingDataWarning').hide();
            }
        });
    }

    // Clear buffer form
    function clearBufferForm() {
        $('#buffer_lbp, #buffer_bp, #buffer_kwh, #buffer_kvarh, ' +
          '#buffer_voltage_a, #buffer_voltage_b, #buffer_voltage_c, ' +
          '#buffer_current_a, #buffer_current_b, #buffer_current_c, ' +
          '#buffer_beban, #buffer_dbp, #buffer_tdbp').val('');
        $('#buffer_pf').val('0.85');
        $('#buffer_keterangan').val('');
    }

    // Handle buffer form submission
    $('#createBufferMonitoringForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.html();

        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Menyimpan...');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            // Di bagian success response dari storeToBuffer
success: function(response) {
    $('#createBufferMonitoringModal').modal('hide');
    
    if (response.data_transferred) {
        toastr.success(response.message);
        
        // Tampilkan info tentang data yang ditransfer
        setTimeout(() => {
            toastr.info('Data untuk jam 06:00 tanggal besok sudah tersedia dan siap untuk dilengkapi.');
        }, 1000);
    } else {
        toastr.success(response.message);
    }
    
    submitBtn.prop('disabled', false).html(originalText);
    
    // Reload the buffer tab
    setTimeout(() => {
        window.location.href = "{{ route('electricity-monitoring.index', ['tab' => 'buffer']) }}";
    }, 1500);
},
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(originalText);

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';

                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    toastr.error(errorMessage);
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Gagal menyimpan data ke buffer.');
                }
            }
        });
    });

    // View buffer data
    $(document).on('click', '.view-buffer', function() {
        const bufferId = $(this).data('buffer-id');
        
        $('#viewBufferContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading buffer data...</p>
            </div>
        `);

        // In a real implementation, you would fetch buffer details via AJAX
        // For now, we'll show a simple message
        $('#viewBufferContent').html(`
            <div class="alert alert-info">
                <p>Detail view untuk buffer data akan diimplementasikan di sini.</p>
                <p>Buffer ID: ${bufferId}</p>
            </div>
        `);

        $('#viewBufferModal').modal('show');
    });

    // Approve buffer data
    $(document).on('click', '.approve-buffer', function() {
        const bufferId = $(this).data('buffer-id');
        
        if (confirm('Are you sure you want to approve this buffer data?')) {
            $.ajax({
                url: `/electricity-monitoring/buffer/${bufferId}/approve`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    toastr.success(response.message);
                    if (response.all_approved) {
                        // Reload both tabs if all data is approved and moved to main
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        // Reload only buffer tab
                        setTimeout(() => {
                            window.location.href = "{{ route('electricity-monitoring.index', ['tab' => 'buffer']) }}";
                        }, 1500);
                    }
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Gagal approve data.');
                }
            });
        }
    });

    // EDIT BUFFER DATA - NEW VERSION
$(document).on('click', '.edit-buffer', function() {
    const bufferId = $(this).data('buffer-id');
    
    console.log('=== EDIT BUFFER DATA - NEW METHOD ===');
    console.log('Buffer ID:', bufferId);

    // Reset modal content
    $('#editBufferContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading buffer data...</p>
        </div>
    `);

    // Show modal first
    $('#editBufferModal').modal('show');

    // NEW URL dengan method name yang baru
    const timestamp = new Date().getTime();
    const url = `/electricity-monitoring/buffer/${bufferId}/edit-data?t=${timestamp}`;
    console.log('NEW AJAX URL:', url);

    $.ajax({
        url: url,
        method: 'GET',
        cache: false,
        success: function(response) {
            console.log('=== AJAX RESPONSE - NEW METHOD ===');
            console.log('Full response:', response);
            
            if (response.success && response.data) {
                console.log('✅ Data loaded successfully:', response.data);
                
                // Build form dengan data yang diterima
                buildEditBufferForm(response.data, bufferId);
                
            } else {
                console.error('❌ Failed to load data:', response);
                showEditBufferError('Load Error', response.message || 'Unknown error', response);
            }
        },
        error: function(xhr, status, error) {
            console.error('=== AJAX ERROR - NEW METHOD ===');
            console.error('XHR:', xhr);
            console.error('Status:', status);
            console.error('Error:', error);
            
            showEditBufferError('Network Error', 
                xhr.responseJSON?.message || error || 'Unknown network error', 
                { status: xhr.status, statusText: xhr.statusText });
        }
    });
});

// Function to build edit form
function buildEditBufferForm(data, bufferId) {
    const formContent = `
        <form id="editBufferForm">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            
            <div class="alert alert-info">
                <small>
                    <i class="bi bi-info-circle"></i> 
                    Editing buffer data for <strong>${getTimeSlotText(data.time_slot)}</strong> on 
                    <strong>${data.monitoring_date}</strong>
                    <br>Status: <span class="badge bg-warning">${data.status}</span>
                </small>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Monitoring Date</label>
                    <input type="date" class="form-control" value="${data.monitoring_date}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time Slot</label>
                    <input type="text" class="form-control" value="${getTimeSlotText(data.time_slot)}" readonly>
                </div>
            </div>

            <div class="form-section">
                <h6><i class="bi bi-lightning-charge"></i> Data Teknis</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">LBP (kWh)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="lbp" value="${data.lbp || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">BP (kWh)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="bp" value="${data.bp || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">KWH</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="kwh" value="${data.kwh || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">KVARH</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="kvarh" value="${data.kvarh || ''}" min="0" placeholder="0.00">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h6><i class="bi bi-lightning"></i> Tegangan (Voltage)</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Tegangan A (V)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="voltage_a" value="${data.voltage_a || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tegangan B (V)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="voltage_b" value="${data.voltage_b || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tegangan C (V)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="voltage_c" value="${data.voltage_c || ''}" min="0" placeholder="0.00">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h6><i class="bi bi-lightning-fill"></i> Arus (Current)</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Arus A (A)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="current_a" value="${data.current_a || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Arus B (A)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="current_b" value="${data.current_b || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Arus C (A)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="current_c" value="${data.current_c || ''}" min="0" placeholder="0.00">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h6><i class="bi bi-speedometer2"></i> Parameter Lainnya</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Beban (kW)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="beban" value="${data.beban || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Power Factor (PF)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="pf" value="${data.pf || '0.85'}" min="0" max="1" step="0.01" placeholder="0.85">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">d.bp</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="dbp" value="${data.dbp || ''}" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">t.dbp</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="tdbp" value="${data.tdbp || ''}" min="0" placeholder="0.00">
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label">Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="3" 
                              placeholder="Masukkan keterangan...">${data.keterangan || ''}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-circle"></i> Update Data
                </button>
            </div>
        </form>
    `;
    
    $('#editBufferContent').html(formContent);
    
    // Attach form submission handler
    $('#editBufferForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        submitEditBufferForm(bufferId);
    });
}

// Function to submit edit form
function submitEditBufferForm(bufferId) {
    const form = $('#editBufferForm');
    const submitBtn = form.find('button[type="submit"]');
    const originalText = submitBtn.html();

    console.log('=== SUBMIT EDIT BUFFER FORM ===');
    console.log('Buffer ID:', bufferId);

    submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

    const formData = form.serialize();
    console.log('Form data:', formData);

    // NEW URL untuk update
    const url = `/electricity-monitoring/buffer/${bufferId}/update-data`;

    $.ajax({
        url: url,
        method: 'PUT',
        data: formData,
        success: function(response) {
            console.log('=== UPDATE SUCCESS ===');
            console.log('Response:', response);
            
            $('#editBufferModal').modal('hide');
            toastr.success(response.message);
            submitBtn.prop('disabled', false).html(originalText);

            // Reload page after delay
            setTimeout(() => {
                window.location.href = "{{ route('electricity-monitoring.index', ['tab' => 'buffer']) }}";
            }, 1500);
        },
        error: function(xhr) {
            console.error('=== UPDATE ERROR ===');
            console.error('XHR:', xhr);
            
            submitBtn.prop('disabled', false).html(originalText);

            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                let errorMessage = 'Validation errors:\n';
                $.each(errors, function(key, value) {
                    errorMessage += `• ${value[0]}\n`;
                });
                toastr.error(errorMessage);
            } else {
                const errorMsg = xhr.responseJSON?.message || 'Failed to update buffer data.';
                toastr.error(errorMsg);
            }
        }
    });
}

// Error display function
function showEditBufferError(title, message, details = null) {
    let errorHtml = `
        <div class="alert alert-danger">
            <h5><i class="bi bi-exclamation-triangle"></i> ${title}</h5>
            <p class="mb-1"><strong>Error:</strong> ${message}</p>
    `;
    
    if (details) {
        errorHtml += `<small><strong>Details:</strong> ${JSON.stringify(details)}</small>`;
    }
    
    errorHtml += `</div>`;
    
    $('#editBufferContent').html(errorHtml);
}

// Utility function
function getTimeSlotText(timeSlot) {
    const timeSlots = {
        '06_today': '06:00 Hari Ini',
        '18': '18:00', 
        '22': '22:00',
        '06_tomorrow': '06:00 Besok'
    };
    return timeSlots[timeSlot] || timeSlot;
}
// View buffer data dengan detail lengkap
$(document).on('click', '.view-buffer', function() {
    const bufferId = $(this).data('buffer-id');
    
    $('#viewBufferContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-info" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading buffer data...</p>
        </div>
    `);

    // Load buffer data via AJAX
    $.ajax({
        url: `/electricity-monitoring/buffer/${bufferId}`,
        method: 'GET',
        success: function(response) {
            if (response.success && response.data) {
                const data = response.data;
                const createdDate = new Date(data.created_at).toLocaleString('id-ID');
                const statusBadge = `<span class="badge status-${data.status}">${data.status_label}</span>`;
                const operationBadge = `<span class="badge operation-${data.operation_type}">${data.operation_type_label}</span>`;
                
                const content = `
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary"><i class="bi bi-info-circle"></i> Buffer Information</h5>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Monitoring Date:</th>
                                    <td><strong>${new Date(data.monitoring_date).toLocaleDateString('id-ID')}</strong></td>
                                </tr>
                                <tr>
                                    <th>Time Slot:</th>
                                    <td><strong>${getTimeSlotText(data.time_slot)}</strong></td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>${statusBadge}</td>
                                </tr>
                                <tr>
                                    <th>Operation Type:</th>
                                    <td>${operationBadge}</td>
                                </tr>
                                <tr>
                                    <th>Recorded By:</th>
                                    <td>${data.recorder ? data.recorder.full_name : 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Recorded At:</th>
                                    <td>${createdDate}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-success"><i class="bi bi-lightning-charge"></i> Technical Data</h5>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="50%">LBP:</th>
                                    <td><strong>${data.lbp || '0.00'} kWh</strong></td>
                                </tr>
                                <tr>
                                    <th>BP:</th>
                                    <td><strong>${data.bp || '0.00'} kWh</strong></td>
                                </tr>
                                <tr>
                                    <th>KWH:</th>
                                    <td><strong>${data.kwh || '0.00'}</strong></td>
                                </tr>
                                <tr>
                                    <th>KVARH:</th>
                                    <td><strong>${data.kvarh || '0.00'}</strong></td>
                                </tr>
                                <tr>
                                    <th>Beban:</th>
                                    <td><strong>${data.beban || '0.00'} kW</strong></td>
                                </tr>
                                <tr>
                                    <th>Power Factor:</th>
                                    <td><strong>${data.pf || '0.85'}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6 class="text-info"><i class="bi bi-lightning"></i> Voltage</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="33%">Phase A:</th>
                                    <td>${data.voltage_a || '0.00'} V</td>
                                </tr>
                                <tr>
                                    <th>Phase B:</th>
                                    <td>${data.voltage_b || '0.00'} V</td>
                                </tr>
                                <tr>
                                    <th>Phase C:</th>
                                    <td>${data.voltage_c || '0.00'} V</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-warning"><i class="bi bi-lightning-fill"></i> Current</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="33%">Phase A:</th>
                                    <td>${data.current_a || '0.00'} A</td>
                                </tr>
                                <tr>
                                    <th>Phase B:</th>
                                    <td>${data.current_b || '0.00'} A</td>
                                </tr>
                                <tr>
                                    <th>Phase C:</th>
                                    <td>${data.current_c || '0.00'} A</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    ${data.keterangan ? `
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="text-secondary"><i class="bi bi-chat-left-text"></i> Keterangan</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-0">${data.keterangan}</p>
                            </div>
                        </div>
                    </div>
                    ` : ''}
                `;
                
                $('#viewBufferContent').html(content);
            } else {
                $('#viewBufferContent').html(`
                    <div class="alert alert-danger">
                        <p>Failed to load buffer data.</p>
                    </div>
                `);
            }
        },
        error: function(xhr) {
            $('#viewBufferContent').html(`
                <div class="alert alert-danger">
                    <p>Error loading buffer data: ${xhr.responseJSON?.message || 'Unknown error'}</p>
                </div>
            `);
        }
    });

    $('#viewBufferModal').modal('show');
});
    // Reject buffer data
    $(document).on('click', '.reject-buffer', function() {
        const bufferId = $(this).data('buffer-id');
        
        // Show reject form in modal
        $('#approveRejectModalLabel').html('<i class="bi bi-x-circle"></i> Reject Data');
        $('#bufferDetailContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading data...</p>
            </div>
        `);

        // Load buffer details (you would implement this)
        setTimeout(() => {
            $('#bufferDetailContent').html(`
                <p>Anda akan menolak data buffer dengan ID: <strong>${bufferId}</strong></p>
                <p>Silakan berikan alasan penolakan:</p>
            `);
            
            $('#rejectForm').show();
            $('#showRejectFormBtn').hide();
            $('#approveBufferBtn').hide();
            $('#confirmRejectBtn').show().data('buffer-id', bufferId);
        }, 500);

        $('#approveRejectModal').modal('show');
    });

    // Confirm reject
    $(document).on('click', '#confirmRejectBtn', function() {
        const bufferId = $(this).data('buffer-id');
        const rejectionReason = $('#rejection_reason').val();

        if (!rejectionReason.trim()) {
            toastr.error('Silakan masukkan alasan penolakan.');
            return;
        }

        $.ajax({
            url: `/electricity-monitoring/buffer/${bufferId}/reject`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                rejection_reason: rejectionReason
            },
            success: function(response) {
                $('#approveRejectModal').modal('hide');
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.href = "{{ route('electricity-monitoring.index', ['tab' => 'buffer']) }}";
                }, 1500);
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'Gagal reject data.');
            }
        });
    });


    // Edit to buffer (for approved data)
    $(document).on('click', '.edit-to-buffer', function() {
        const monitoringId = $(this).data('monitoring-id');
        const monitoringDate = $(this).data('monitoring-date');
        
        if (confirm('Request edit untuk data ini akan disimpan di buffer dan membutuhkan approval. Lanjutkan?')) {
            // In a real implementation, you would open a form to specify which time slot to edit
            // For now, we'll use a simple approach
            const timeSlot = prompt('Pilih waktu yang akan diedit:\n1. 06_today\n2. 18\n3. 22\n4. 06_tomorrow', '06_today');
            
            if (timeSlot && ['06_today', '18', '22', '06_tomorrow'].includes(timeSlot)) {
                // Here you would send the edit request to buffer
                toastr.info('Fitur edit via buffer akan diimplementasikan lengkap.');
            }
        }
    });

    // Approve all data for a date
$(document).on('click', '.approve-date-btn', function() {
    const date = $(this).data('date');
    
    if (confirm(`Approve semua data untuk tanggal ${new Date(date).toLocaleDateString('id-ID')}?`)) {
        $.ajax({
            url: `/electricity-monitoring/date/${date}/approve`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'Gagal approve data.');
            }
        });
    }
});

// Reject all data for a date
$(document).on('click', '.reject-date-btn', function() {
    const date = $(this).data('date');
    
    // Show reject modal for date
    $('#approveRejectDateModalLabel').html(`<i class="bi bi-x-circle"></i> Reject Data - ${new Date(date).toLocaleDateString('id-ID')}`);
    
    // Load date summary
    $.ajax({
        url: `/electricity-monitoring/date/${date}/summary`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                const summary = response.summary;
                $('#dateSummaryContent').html(`
                    <p>Anda akan menolak <strong>semua data</strong> untuk tanggal:</p>
                    <div class="alert alert-warning">
                        <h6><strong>${new Date(date).toLocaleDateString('id-ID')}</strong></h6>
                        <p class="mb-0">
                            Status: <span class="badge bg-warning">${summary.waiting_approval_slots}/4 data menunggu approval</span>
                        </p>
                    </div>
                    <p>Silakan berikan alasan penolakan:</p>
                `);
                
                $('#rejectDateForm').show();
                $('#showRejectDateFormBtn').hide();
                $('#approveDateBtn').hide();
                $('#confirmRejectDateBtn').show().data('date', date);
            }
        },
        error: function() {
            $('#dateSummaryContent').html('<p>Gagal memuat data tanggal.</p>');
        }
    });

    $('#approveRejectDateModal').modal('show');
});

// Confirm reject for date
$(document).on('click', '#confirmRejectDateBtn', function() {
    const date = $(this).data('date');
    const rejectionReason = $('#rejection_reason').val();

    if (!rejectionReason.trim()) {
        toastr.error('Silakan masukkan alasan penolakan.');
        return;
    }

    $.ajax({
        url: `/electricity-monitoring/date/${date}/reject`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            rejection_reason: rejectionReason
        },
        success: function(response) {
            $('#approveRejectDateModal').modal('hide');
            toastr.success(response.message);
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        },
        error: function(xhr) {
            toastr.error(xhr.responseJSON?.message || 'Gagal reject data.');
        }
    });
});

// Reset reject modal when closed
$('#approveRejectDateModal').on('hidden.bs.modal', function() {
    $('#rejectDateForm').hide();
    $('#rejection_reason').val('');
    $('#showRejectDateFormBtn').show();
    $('#approveDateBtn').show();
    $('#confirmRejectDateBtn').hide();
});

// Handle edit buffer form submission
$('#editBufferForm').on('submit', function(e) {
    e.preventDefault();
    const form = $(this);
    const submitBtn = form.find('button[type="submit"]');
    const originalText = submitBtn.html();

    submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

    $.ajax({
        url: form.attr('action'),
        method: 'PUT',
        data: form.serialize(),
        success: function(response) {
            $('#editBufferModal').modal('hide');
            toastr.success(response.message);
            submitBtn.prop('disabled', false).html(originalText);

            setTimeout(() => {
                window.location.href = "{{ route('electricity-monitoring.index', ['tab' => 'buffer']) }}";
            }, 1500);
        },
        error: function(xhr) {
            submitBtn.prop('disabled', false).html(originalText);

            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                let errorMessage = '';

                $.each(errors, function(key, value) {
                    errorMessage += value[0] + '\n';
                });

                toastr.error(errorMessage);
            } else {
                toastr.error(xhr.responseJSON?.message || 'Failed to update buffer data.');
            }
        }
    });
});
    // Utility functions
    function getStatusClass(status) {
        switch(status) {
            case 'draft': return 'bg-warning text-dark';
            case 'waiting_approval': return 'bg-info text-dark';
            case 'approved': return 'bg-success';
            case 'rejected': return 'bg-danger';
            default: return 'bg-secondary';
        }
    }

    function getStatusText(status) {
        switch(status) {
            case 'draft': return 'Draft';
            case 'waiting_approval': return 'Menunggu Approval';
            case 'approved': return 'Disetujui';
            case 'rejected': return 'Ditolak';
            default: return 'Belum diisi';
        }
    }

    function getTimeSlotText(timeSlot) {
        switch(timeSlot) {
            case '06_today': return '06:00 Hari Ini';
            case '18': return '18:00';
            case '22': return '22:00';
            case '06_tomorrow': return '06:00 Besok';
            default: return timeSlot;
        }
    }

    // Initialize buffer modal
    $('#createBufferMonitoringModal').on('show.bs.modal', function() {
        const today = new Date().toISOString().split('T')[0];
        $('#buffer_monitoring_date').val(today);
        checkBufferStatus(today);
    });

    $('#createBufferMonitoringModal').on('hidden.bs.modal', function() {
        clearBufferForm();
        $('#bufferStatusInfo').hide();
        $('#existingDataWarning').hide();
        $('#bufferProgress').hide();
    });

    $('#approveRejectModal').on('hidden.bs.modal', function() {
        $('#rejectForm').hide();
        $('#rejection_reason').val('');
        $('#showRejectFormBtn').show();
        $('#approveBufferBtn').show();
        $('#confirmRejectBtn').hide();
    });

    // ========== EXISTING JAVASCRIPT (YANG SUDAH ADA) ==========
    
    function confirmDelete() {
        return confirm('Are you sure you want to delete this electricity monitoring data? This action cannot be undone.');
    }

    function recordToday() {
        const today = new Date().toISOString().split('T')[0];
        $('#create_monitoring_date').val(today);
        $('#createElectricityMonitoringModal').modal('show');
        $('#create_monitoring_date').trigger('change');
    }

    function exportConsumptionReport() {
        toastr.info('Export feature will be implemented in Reports & Dashboard module.');
    }

    // Check date availability when date changes
    $('#create_monitoring_date').on('change', function() {
        const date = this.value;
        if (date) {
            $.ajax({
                url: `/electricity-monitoring/check-date/${date}`,
                method: 'GET',
                success: function(response) {
                    const availabilityText = $('#dateAvailabilityText');
                    if (response.date_available) {
                        availabilityText.html(
                            `<span class="text-success"><i class="bi bi-check-circle"></i> ${response.message}</span>`
                        );
                    } else {
                        availabilityText.html(
                            `<span class="text-warning"><i class="bi bi-exclamation-triangle"></i> ${response.message}</span>`
                        );
                    }
                },
                error: function() {
                    $('#dateAvailabilityText').html(
                        '<span class="text-muted">Unable to check date availability</span>'
                    );
                }
            });
        }
    });

    // Calculate consumption and cost preview
    function calculateConsumptionPreview() {
        const lbp06 = parseFloat($('#create_lbp_06_today').val()) || 0;
        const bp06 = parseFloat($('#create_bp_06_today').val()) || 0;
        const lbp06Next = parseFloat($('#create_lbp_06_tomorrow').val()) || 0;
        const bp06Next = parseFloat($('#create_bp_06_tomorrow').val()) || 0;

        const totalLbp = lbp06Next - lbp06;
        const totalBp = bp06Next - bp06;
        const biayaLbp = totalLbp * 1091 * 4000;
        const biayaBp = totalBp * 1609 * 4000;

        if (lbp06 > 0 || bp06 > 0 || lbp06Next > 0 || bp06Next > 0) {
            $('#preview_total_lbp').text(totalLbp.toFixed(4));
            $('#preview_total_bp').text(totalBp.toFixed(4));
            $('#preview_biaya_lbp').text('Rp ' + biayaLbp.toFixed(2));
            $('#preview_biaya_bp').text('Rp ' + biayaBp.toFixed(2));
            $('#consumptionPreview').show();
        } else {
            $('#consumptionPreview').hide();
        }
    }

    // Bind calculation events for LBP and BP fields
    $('#create_lbp_06_today, #create_bp_06_today, #create_lbp_06_tomorrow, #create_bp_06_tomorrow').on('input',
        calculateConsumptionPreview);

    // Handle view monitoring button click
    $('.view-monitoring').on('click', function() {
        const monitoringId = $(this).data('monitoring-id');
        
        console.log('Loading monitoring data for ID:', monitoringId);

        $('#viewElectricityMonitoringContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading monitoring data...</p>
            </div>
        `);

        $.ajax({
            url: `/electricity-monitoring/${monitoringId}`,
            method: 'GET',
            success: function(response) {
                console.log('Full response:', response);
                
                if (response.monitoring && response.calculations) {
                    const monitoring = response.monitoring;
                    const calculations = response.calculations;

                    const monitoringDate = new Date(monitoring.monitoring_date).toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    });

                    const recordedAt = new Date(monitoring.created_at).toLocaleString('id-ID', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                    const content = `
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary"><i class="bi bi-calendar-check"></i> Monitoring Details</h5>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Date:</th>
                                        <td><strong>${monitoringDate}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Recorded By:</th>
                                        <td>${monitoring.recorder ? monitoring.recorder.full_name : 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <th>Recorded At:</th>
                                        <td>${recordedAt}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-success"><i class="bi bi-cash-stack"></i> Cost Summary</h5>
                                <div class="alert alert-success">
                                    <strong>Total Cost</strong><br>
                                    <h3 class="mb-0">Rp ${parseFloat(calculations.total_biaya || 0).toLocaleString('id-ID', {minimumFractionDigits: 2})}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h5 class="text-info"><i class="bi bi-graph-up"></i> Consumption & Cost Breakdown</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Parameter</th>
                                                <th>Total</th>
                                                <th>Cost</th>
                                                <th>Efficiency</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>LBP (LWBP)</strong></td>
                                                <td>${parseFloat(calculations.total_lbp || 0).toFixed(4)} kWh</td>
                                                <td class="text-success"><strong>Rp ${parseFloat(calculations.biaya_lbp || 0).toLocaleString('id-ID', {minimumFractionDigits: 2})}</strong></td>
                                                <td>-</td>
                                            </tr>
                                            <tr>
                                                <td><strong>BP (Beban Puncak)</strong></td>
                                                <td>${parseFloat(calculations.total_bp || 0).toFixed(4)} kWh</td>
                                                <td class="text-danger"><strong>Rp ${parseFloat(calculations.biaya_bp || 0).toLocaleString('id-ID', {minimumFractionDigits: 2})}</strong></td>
                                                <td>-</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total kWh</strong></td>
                                                <td>${parseFloat(calculations.total_kwh || 0).toFixed(4)} kWh</td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total kVARh</strong></td>
                                                <td>${parseFloat(calculations.total_kvarh || 0).toFixed(4)} kVARh</td>
                                                <td>-</td>
                                                <td>${parseFloat(calculations.efficiency_ratio || 0).toFixed(2)}%</td>
                                            </tr>
                                            <tr class="table-primary">
                                                <td><strong>TOTAL</strong></td>
                                                <td><strong>${(parseFloat(calculations.total_lbp || 0) + parseFloat(calculations.total_bp || 0)).toFixed(4)} kWh</strong></td>
                                                <td class="text-primary"><strong>Rp ${parseFloat(calculations.total_biaya || 0).toLocaleString('id-ID', {minimumFractionDigits: 2})}</strong></td>
                                                <td><strong>PF: ${parseFloat(calculations.average_pf || 0).toFixed(4)}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h5 class="text-warning"><i class="bi bi-speedometer2"></i> System Parameters</h5>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="50%">Max Beban:</th>
                                        <td>${parseFloat(calculations.max_beban || 0).toFixed(4)} kW</td>
                                    </tr>
                                    <tr>
                                        <th>Average PF:</th>
                                        <td>
                                            <span class="${(calculations.average_pf || 0) >= 0.85 ? 'text-success' : 'text-danger'}">
                                                ${parseFloat(calculations.average_pf || 0).toFixed(4)}
                                                ${(calculations.average_pf || 0) >= 0.85 ? '<i class="bi bi-check-circle"></i>' : '<i class="bi bi-exclamation-triangle"></i>'}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Efficiency Ratio:</th>
                                        <td>
                                            <span class="${(calculations.efficiency_ratio || 0) > 90 ? 'text-success' : (calculations.efficiency_ratio || 0) > 80 ? 'text-warning' : 'text-danger'}">
                                                ${parseFloat(calculations.efficiency_ratio || 0).toFixed(2)}%
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-info"><i class="bi bi-clock-history"></i> Time Period Consumption</h5>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="60%">06:00 - 18:00:</th>
                                        <td>${parseFloat(calculations.consumption_06_to_18 || 0).toFixed(4)} kWh</td>
                                    </tr>
                                    <tr>
                                        <th>18:00 - 22:00:</th>
                                        <td>${parseFloat(calculations.consumption_18_to_22 || 0).toFixed(4)} kWh</td>
                                    </tr>
                                    <tr>
                                        <th>22:00 - 06:00:</th>
                                        <td>${parseFloat(calculations.consumption_22_to_06_next_day || 0).toFixed(4)} kWh</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        ${monitoring.keterangan ? `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5 class="text-secondary"><i class="bi bi-chat-left-text"></i> Keterangan</h5>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-0">${monitoring.keterangan}</p>
                                </div>
                            </div>
                        </div>
                        ` : ''}
                    `;

                    $('#viewElectricityMonitoringContent').html(content);
                } else {
                    $('#viewElectricityMonitoringContent').html(`
                        <div class="alert alert-danger">
                            <h5><i class="bi bi-exclamation-triangle"></i> Error Loading Data</h5>
                            <p class="mb-0">Unexpected response format from server. Please try again.</p>
                            <small>Response structure: ${JSON.stringify(response)}</small>
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading monitoring details:', error);
                console.error('XHR response:', xhr.responseText);
                
                let errorMessage = 'Failed to load monitoring details.';
                
                if (xhr.status === 404) {
                    errorMessage = 'Monitoring data not found. It may have been deleted.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Please try again later.';
                }
                
                $('#viewElectricityMonitoringContent').html(`
                    <div class="alert alert-danger">
                        <h5><i class="bi bi-exclamation-triangle"></i> Error</h5>
                        <p class="mb-0">${errorMessage}</p>
                        <small>Status: ${xhr.status} - ${error}</small>
                    </div>
                `);
            }
        });
    });

    // Handle edit monitoring button click
    $('.edit-monitoring').on('click', function() {
        const monitoring = $(this).data('monitoring');

        console.log('Editing monitoring data:', monitoring);

        $('#edit_monitoring_date').val(monitoring.formatted_date);

        // Populate LBP fields
        $('#edit_lbp_06_today').val(parseFloat(monitoring.lbp_06_today || 0).toFixed(2));
        $('#edit_lbp_18').val(parseFloat(monitoring.lbp_18 || 0).toFixed(2));
        $('#edit_lbp_22').val(parseFloat(monitoring.lbp_22 || 0).toFixed(2));
        $('#edit_lbp_06_tomorrow').val(parseFloat(monitoring.lbp_06_tomorrow || 0).toFixed(2));

        // Populate BP fields
        $('#edit_bp_06_today').val(parseFloat(monitoring.bp_06_today || 0).toFixed(2));
        $('#edit_bp_18').val(parseFloat(monitoring.bp_18 || 0).toFixed(2));
        $('#edit_bp_22').val(parseFloat(monitoring.bp_22 || 0).toFixed(2));
        $('#edit_bp_06_tomorrow').val(parseFloat(monitoring.bp_06_tomorrow || 0).toFixed(2));

        // Populate KWH fields
        $('#edit_kwh_06_today').val(parseFloat(monitoring.kwh_06_today || 0).toFixed(2));
        $('#edit_kwh_18').val(parseFloat(monitoring.kwh_18 || 0).toFixed(2));
        $('#edit_kwh_22').val(parseFloat(monitoring.kwh_22 || 0).toFixed(2));
        $('#edit_kwh_06_tomorrow').val(parseFloat(monitoring.kwh_06_tomorrow || 0).toFixed(2));

        // Populate KVARH fields
        $('#edit_kvarh_06_today').val(parseFloat(monitoring.kvarh_06_today || 0).toFixed(2));
        $('#edit_kvarh_18').val(parseFloat(monitoring.kvarh_18 || 0).toFixed(2));
        $('#edit_kvarh_22').val(parseFloat(monitoring.kvarh_22 || 0).toFixed(2));
        $('#edit_kvarh_06_tomorrow').val(parseFloat(monitoring.kvarh_06_tomorrow || 0).toFixed(2));

        // Populate Tegangan A fields
        $('#edit_voltage_a_06').val(parseFloat(monitoring.voltage_a_06 || 0).toFixed(2));
        $('#edit_voltage_a_18').val(parseFloat(monitoring.voltage_a_18 || 0).toFixed(2));
        $('#edit_voltage_a_22').val(parseFloat(monitoring.voltage_a_22 || 0).toFixed(2));
        $('#edit_voltage_a_06_tomorrow').val(parseFloat(monitoring.voltage_a_06_tomorrow || 0).toFixed(2));

        // Populate Tegangan B fields
        $('#edit_voltage_b_06').val(parseFloat(monitoring.voltage_b_06 || 0).toFixed(2));
        $('#edit_voltage_b_18').val(parseFloat(monitoring.voltage_b_18 || 0).toFixed(2));
        $('#edit_voltage_b_22').val(parseFloat(monitoring.voltage_b_22 || 0).toFixed(2));
        $('#edit_voltage_b_06_tomorrow').val(parseFloat(monitoring.voltage_b_06_tomorrow || 0).toFixed(2));

        // Populate Tegangan C fields
        $('#edit_voltage_c_06').val(parseFloat(monitoring.voltage_c_06 || 0).toFixed(2));
        $('#edit_voltage_c_18').val(parseFloat(monitoring.voltage_c_18 || 0).toFixed(2));
        $('#edit_voltage_c_22').val(parseFloat(monitoring.voltage_c_22 || 0).toFixed(2));
        $('#edit_voltage_c_06_tomorrow').val(parseFloat(monitoring.voltage_c_06_tomorrow || 0).toFixed(2));

        // Populate Arus A fields
        $('#edit_current_a_06').val(parseFloat(monitoring.current_a_06 || 0).toFixed(2));
        $('#edit_current_a_18').val(parseFloat(monitoring.current_a_18 || 0).toFixed(2));
        $('#edit_current_a_22').val(parseFloat(monitoring.current_a_22 || 0).toFixed(2));
        $('#edit_current_a_06_tomorrow').val(parseFloat(monitoring.current_a_06_tomorrow || 0).toFixed(2));

        // Populate Arus B fields
        $('#edit_current_b_06').val(parseFloat(monitoring.current_b_06 || 0).toFixed(2));
        $('#edit_current_b_18').val(parseFloat(monitoring.current_b_18 || 0).toFixed(2));
        $('#edit_current_b_22').val(parseFloat(monitoring.current_b_22 || 0).toFixed(2));
        $('#edit_current_b_06_tomorrow').val(parseFloat(monitoring.current_b_06_tomorrow || 0).toFixed(2));

        // Populate Arus C fields
        $('#edit_current_c_06').val(parseFloat(monitoring.current_c_06 || 0).toFixed(2));
        $('#edit_current_c_18').val(parseFloat(monitoring.current_c_18 || 0).toFixed(2));
        $('#edit_current_c_22').val(parseFloat(monitoring.current_c_22 || 0).toFixed(2));
        $('#edit_current_c_06_tomorrow').val(parseFloat(monitoring.current_c_06_tomorrow || 0).toFixed(2));

        // Populate Beban fields
        $('#edit_beban_06').val(parseFloat(monitoring.beban_06 || 0).toFixed(2));
        $('#edit_beban_18').val(parseFloat(monitoring.beban_18 || 0).toFixed(2));
        $('#edit_beban_22').val(parseFloat(monitoring.beban_22 || 0).toFixed(2));
        $('#edit_beban_06_tomorrow').val(parseFloat(monitoring.beban_06_tomorrow || 0).toFixed(2));

        // Populate PF fields
        $('#edit_pf_06').val(parseFloat(monitoring.pf_06 || 0.85).toFixed(2));
        $('#edit_pf_18').val(parseFloat(monitoring.pf_18 || 0.85).toFixed(2));
        $('#edit_pf_22').val(parseFloat(monitoring.pf_22 || 0.85).toFixed(2));
        $('#edit_pf_06_tomorrow').val(parseFloat(monitoring.pf_06_tomorrow || 0.85).toFixed(2));

        // Populate d.bp fields
        $('#edit_dbp_06').val(parseFloat(monitoring.dbp_06 || 0).toFixed(2));
        $('#edit_dbp_18').val(parseFloat(monitoring.dbp_18 || 0).toFixed(2));
        $('#edit_dbp_22').val(parseFloat(monitoring.dbp_22 || 0).toFixed(2));
        $('#edit_dbp_06_tomorrow').val(parseFloat(monitoring.dbp_06_tomorrow || 0).toFixed(2));

        // Populate t.dbp fields
        $('#edit_tdbp_06').val(parseFloat(monitoring.tdbp_06 || 0).toFixed(2));
        $('#edit_tdbp_18').val(parseFloat(monitoring.tdbp_18 || 0).toFixed(2));
        $('#edit_tdbp_22').val(parseFloat(monitoring.tdbp_22 || 0).toFixed(2));
        $('#edit_tdbp_06_tomorrow').val(parseFloat(monitoring.tdbp_06_tomorrow || 0).toFixed(2));

        // Populate keterangan
        $('#edit_keterangan').val(monitoring.keterangan || '');

        // Update form action
        $('#editElectricityMonitoringForm').attr('action', `/electricity-monitoring/${monitoring.id}`);

        // Hitung preview setelah data dimuat
        setTimeout(() => {
            calculateEditConsumptionPreview();
        }, 100);

        console.log('Edit form populated successfully');
    });

    // Handle edit form submission
    $('#editElectricityMonitoringForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);

        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

        const pf06 = parseFloat($('#edit_pf_06').val()) || 0;
        const pf18 = parseFloat($('#edit_pf_18').val()) || 0;
        const pf22 = parseFloat($('#edit_pf_22').val()) || 0;
        const pf06Next = parseFloat($('#edit_pf_06_tomorrow').val()) || 0;

        if (pf06 < 0 || pf06 > 1 || pf18 < 0 || pf18 > 1 || pf22 < 0 || pf22 > 1 || pf06Next < 0 || pf06Next > 1) {
            toastr.error('Power Factor (PF) values must be between 0 and 1.');
            submitBtn.prop('disabled', false).html(originalText);
            return;
        }

        $.ajax({
            url: form.attr('action'),
            method: 'PUT',
            data: form.serialize(),
            success: function(response) {
                $('#editElectricityMonitoringModal').modal('hide');
                toastr.success(response.message);
                submitBtn.prop('disabled', false).html(originalText);

                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(originalText);

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';

                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    toastr.error(errorMessage);
                } else {
                    toastr.error(xhr.responseJSON?.message ||
                        'Failed to update electricity monitoring data. Please try again.'
                    );
                }
            }
        });
    });

    // Auto-calculate consumption preview for edit form
    function calculateEditConsumptionPreview() {
        const lbp06 = parseFloat($('#edit_lbp_06_today').val()) || 0;
        const bp06 = parseFloat($('#edit_bp_06_today').val()) || 0;
        const lbp06Next = parseFloat($('#edit_lbp_06_tomorrow').val()) || 0;
        const bp06Next = parseFloat($('#edit_bp_06_tomorrow').val()) || 0;

        console.log('Calculating edit preview:', {
            lbp06,
            bp06,
            lbp06Next,
            bp06Next
        });

        const totalLbp = lbp06Next - lbp06;
        const totalBp = bp06Next - bp06;
        const biayaLbp = totalLbp * 1091 * 4000;
        const biayaBp = totalBp * 1609 * 4000;

        if (lbp06 >= 0 || bp06 >= 0 || lbp06Next >= 0 || bp06Next >= 0) {
            $('#edit_preview_total_lbp').text(totalLbp.toFixed(2));
            $('#edit_preview_total_bp').text(totalBp.toFixed(2));
            $('#edit_preview_biaya_lbp').text('Rp ' + biayaLbp.toLocaleString('id-ID', {
                minimumFractionDigits: 2
            }));
            $('#edit_preview_biaya_bp').text('Rp ' + biayaBp.toLocaleString('id-ID', {
                minimumFractionDigits: 2
            }));
            $('#editConsumptionPreview').show();

            console.log('Edit preview updated:', {
                totalLbp,
                totalBp,
                biayaLbp,
                biayaBp
            });
        } else {
            $('#editConsumptionPreview').hide();
        }
    }

    // Bind calculation events for edit form LBP and BP fields
    $('#edit_lbp_06_today, #edit_bp_06_today, #edit_lbp_06_tomorrow, #edit_bp_06_tomorrow').on('input',
        function() {
            console.log('Edit form input changed:', this.id, this.value);
            calculateEditConsumptionPreview();
        });

    // Handle form submissions
    $('#createElectricityMonitoringForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#createElectricityMonitoringModal').modal('hide');
                form[0].reset();
                $('#consumptionPreview').hide();
                $('#dateAvailabilityText').empty();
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
                        'Failed to create electricity monitoring data. Please try again.'
                    );
                }
            }
        });
    });

    // Handle delete button click
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const monitoringId = form.data('monitoring-id');

        if (confirm(
                'Are you sure you want to delete this electricity monitoring data? This action cannot be undone.'
                )) {
            const deleteBtn = $(this);
            const originalHtml = deleteBtn.html();
            deleteBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i>');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    toastr.success(response.message);

                    form.closest('tr').fadeOut(300, function() {
                        $(this).remove();

                        if ($('#electricityMonitoringTable tbody tr').length === 0) {
                            $('#electricityMonitoringTable tbody').html(`
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="bi bi-lightning-charge" style="font-size: 2rem;"></i>
                                    <p class="mt-2 mb-0">No electricity monitoring data found</p>
                                </td>
                            </tr>
                        `);
                        }
                    });
                },
                error: function(xhr) {
                    deleteBtn.prop('disabled', false).html(originalHtml);

                    if (xhr.status === 422) {
                        toastr.error(xhr.responseJSON?.message || 'Failed to delete data.');
                    } else if (xhr.status === 500) {
                        toastr.error('Server error. Please try again.');
                    } else {
                        toastr.error(
                            'Failed to delete electricity monitoring data. Please try again.'
                            );
                    }

                    console.error('Delete error:', xhr);
                }
            });
        }
    });

    // Set default dates
    $('#create_monitoring_date').val(new Date().toISOString().split('T')[0]);

    // Reset modals when closed
    $('#createElectricityMonitoringModal, #editElectricityMonitoringModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $('#consumptionPreview').hide();
        $('#dateAvailabilityText').empty();
    });

    // Reset edit form ketika modal ditutup
    $('#editElectricityMonitoringModal').on('hidden.bs.modal', function() {
        $('#editConsumptionPreview').hide();
        $('#edit_preview_total_lbp').text('0.00');
        $('#edit_preview_total_bp').text('0.00');
        $('#edit_preview_biaya_lbp').text('Rp 0');
        $('#edit_preview_biaya_bp').text('Rp 0');
    });
});
</script>
@endpush

