<!-- Create Buffer Monitoring Modal -->
<div class="modal fade" id="createBufferMonitoringModal" tabindex="-1" aria-labelledby="createBufferMonitoringModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color: white; color: #28a745;">
                <h5 class="modal-title" id="createBufferMonitoringModalLabel">
                    <i class="bi bi-clock-history"></i> Input Data Monitoring (Buffer System)
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createBufferMonitoringForm" action="{{ route('electricity-monitoring.buffer.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="buffer_monitoring_date" class="form-label">Monitoring Date *</label>
                            <input type="date" class="form-control" 
                                   id="buffer_monitoring_date" name="monitoring_date" 
                                   value="{{ date('Y-m-d') }}" required>
                            <div class="form-text" id="bufferDateAvailabilityText"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="buffer_time_slot" class="form-label">Time Slot *</label>
                            <select class="form-select" id="buffer_time_slot" name="time_slot" required>
                                <option value="">Pilih Waktu</option>
                                <option value="06_today">06:00 Pagi (Hari Ini)</option>
                                <option value="18">18:00 Sore</option>
                                <option value="22">22:00 Malam</option>
                                <option value="06_tomorrow">06:00 Pagi (Besok)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Buffer Status Info -->
                    <div class="alert alert-info" id="bufferStatusInfo" style="display: none;">
                        <h6><i class="bi bi-info-circle"></i> Status Data untuk Tanggal Ini:</h6>
                        <div id="bufferStatusContent"></div>
                    </div>

                    <!-- Existing Data Warning -->
                    <div class="alert alert-warning" id="existingDataWarning" style="display: none;">
                        <h6><i class="bi bi-exclamation-triangle"></i> Data Sudah Ada</h6>
                        <p id="existingDataMessage" class="mb-0"></p>
                    </div>

                    <!-- Data Input Form -->
                    <div class="form-section">
                        <h6><i class="bi bi-lightning-charge"></i> Data Teknis</h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="buffer_lbp" class="form-label">LBP (kWh)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_lbp" name="lbp" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="buffer_bp" class="form-label">BP (kWh)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_bp" name="bp" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="buffer_kwh" class="form-label">KWH</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_kwh" name="kwh" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="buffer_kvarh" class="form-label">KVARH</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_kvarh" name="kvarh" min="0" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h6><i class="bi bi-lightning"></i> Tegangan (Voltage)</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="buffer_voltage_a" class="form-label">Tegangan A (V)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_voltage_a" name="voltage_a" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-4">
                                <label for="buffer_voltage_b" class="form-label">Tegangan B (V)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_voltage_b" name="voltage_b" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-4">
                                <label for="buffer_voltage_c" class="form-label">Tegangan C (V)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_voltage_c" name="voltage_c" min="0" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h6><i class="bi bi-lightning-fill"></i> Arus (Current)</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="buffer_current_a" class="form-label">Arus A (A)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_current_a" name="current_a" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-4">
                                <label for="buffer_current_b" class="form-label">Arus B (A)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_current_b" name="current_b" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-4">
                                <label for="buffer_current_c" class="form-label">Arus C (A)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_current_c" name="current_c" min="0" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h6><i class="bi bi-speedometer2"></i> Parameter Lainnya</h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="buffer_beban" class="form-label">Beban (kW)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_beban" name="beban" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="buffer_pf" class="form-label">Power Factor (PF)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_pf" name="pf" min="0" max="1" value="0.85" placeholder="0.85">
                            </div>
                            <div class="col-md-3">
                                <label for="buffer_dbp" class="form-label">d.bp</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_dbp" name="dbp" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="buffer_tdbp" class="form-label">t.dbp</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="buffer_tdbp" name="tdbp" min="0" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="buffer_keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="buffer_keterangan" name="keterangan" rows="3" 
                                      placeholder="Masukkan keterangan untuk waktu ini..."></textarea>
                        </div>
                    </div>

                    <!-- Progress Indicator -->
                    <div class="alert alert-secondary" id="bufferProgress" style="display: none;">
                        <h6><i class="bi bi-list-check"></i> Progress Pengisian Data</h6>
                        <div class="progress mb-2" style="height: 20px;">
                            <div class="progress-bar" id="bufferProgressBar" role="progressbar" 
                                 style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                <span id="bufferProgressText">0/4 waktu terisi</span>
                            </div>
                        </div>
                        <small id="bufferProgressDetails" class="text-muted"></small>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #fff;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan ke Buffer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>