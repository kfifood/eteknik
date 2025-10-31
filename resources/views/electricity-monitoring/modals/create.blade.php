<!-- Create Electricity Monitoring Modal -->
<div class="modal fade" id="createElectricityMonitoringModal" tabindex="-1" aria-labelledby="createElectricityMonitoringModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color: white; color: #4163EE;">
                <h5 class="modal-title" id="createElectricityMonitoringModalLabel">
                    <i class="bi bi-plus-circle"></i> New Electricity Monitoring Data
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createElectricityMonitoringForm" action="{{ route('electricity-monitoring.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="create_monitoring_date" class="form-label">Monitoring Date *</label>
                            <input type="date" class="form-control @error('monitoring_date') is-invalid @enderror" 
                                   id="create_monitoring_date" name="monitoring_date" 
                                   value="{{ old('monitoring_date', date('Y-m-d')) }}" required>
                            @error('monitoring_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="dateAvailabilityText"></div>
                        </div>
                    </div>

                    <!-- Data Table dengan horizontal scroll -->
                    <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                        <div style="min-width: 2000px;">
                            <table class="table table-bordered table-sm table-striped">
                                <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th style="min-width: 80px; position: sticky; left: 0; background: white; z-index: 2;">Waktu</th>
                                        <th style="min-width: 120px;">LBP (kWh)</th>
                                        <th style="min-width: 120px;">BP (kWh)</th>
                                        <th style="min-width: 120px;">KWH</th>
                                        <th style="min-width: 120px;">KVARH</th>
                                        <th style="min-width: 120px;">Tegangan A (V)</th>
                                        <th style="min-width: 120px;">Tegangan B (V)</th>
                                        <th style="min-width: 120px;">Tegangan C (V)</th>
                                        <th style="min-width: 120px;">Arus A (A)</th>
                                        <th style="min-width: 120px;">Arus B (A)</th>
                                        <th style="min-width: 120px;">Arus C (A)</th>
                                        <th style="min-width: 120px;">Beban (kW)</th>
                                        <th style="min-width: 100px;">PF</th>
                                        <th style="min-width: 100px;">d.bp</th>
                                        <th style="min-width: 100px;">t.dbp</th>
                                        <th style="min-width: 200px;">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Row 1: Jam 06:00 -->
                                    <tr>
                                        <td style="position: sticky; left: 0; background: white; z-index: 1;">
                                            <strong>06:00</strong>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="lbp_06_today" value="{{ old('lbp_06_today') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="bp_06_today" value="{{ old('bp_06_today') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kwh_06_today" value="{{ old('kwh_06_today') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kvarh_06_today" value="{{ old('kvarh_06_today') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_a_06" value="{{ old('voltage_a_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_b_06" value="{{ old('voltage_b_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_c_06" value="{{ old('voltage_c_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_a_06" value="{{ old('current_a_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_b_06" value="{{ old('current_b_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_c_06" value="{{ old('current_c_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="beban_06" value="{{ old('beban_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="pf_06" value="{{ old('pf_06', 0.85) }}" min="0" max="1"
                                                   placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="dbp_06" value="{{ old('dbp_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="tdbp_06" value="{{ old('tdbp_06') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" 
                                                   name="keterangan_06" value="{{ old('keterangan_06') }}" 
                                                   placeholder="Keterangan jam 06:00">
                                        </td>
                                    </tr>
                                    
                                    <!-- Row 2: Jam 18:00 -->
                                    <tr>
                                        <td style="position: sticky; left: 0; background: white; z-index: 1;">
                                            <strong>18:00</strong>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="lbp_18" value="{{ old('lbp_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="bp_18" value="{{ old('bp_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kwh_18" value="{{ old('kwh_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kvarh_18" value="{{ old('kvarh_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_a_18" value="{{ old('voltage_a_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_b_18" value="{{ old('voltage_b_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_c_18" value="{{ old('voltage_c_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_a_18" value="{{ old('current_a_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_b_18" value="{{ old('current_b_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_c_18" value="{{ old('current_c_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="beban_18" value="{{ old('beban_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="pf_18" value="{{ old('pf_18', 0.85) }}" min="0" max="1"
                                                   placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="dbp_18" value="{{ old('dbp_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="tdbp_18" value="{{ old('tdbp_18') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" 
                                                   name="keterangan_18" value="{{ old('keterangan_18') }}" 
                                                   placeholder="Keterangan jam 18:00">
                                        </td>
                                    </tr>
                                    
                                    <!-- Row 3: Jam 22:00 -->
                                    <tr>
                                        <td style="position: sticky; left: 0; background: white; z-index: 1;">
                                            <strong>22:00</strong>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="lbp_22" value="{{ old('lbp_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="bp_22" value="{{ old('bp_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kwh_22" value="{{ old('kwh_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kvarh_22" value="{{ old('kvarh_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_a_22" value="{{ old('voltage_a_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_b_22" value="{{ old('voltage_b_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_c_22" value="{{ old('voltage_c_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_a_22" value="{{ old('current_a_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_b_22" value="{{ old('current_b_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_c_22" value="{{ old('current_c_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="beban_22" value="{{ old('beban_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="pf_22" value="{{ old('pf_22', 0.85) }}" min="0" max="1"
                                                   placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="dbp_22" value="{{ old('dbp_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="tdbp_22" value="{{ old('tdbp_22') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" 
                                                   name="keterangan_22" value="{{ old('keterangan_22') }}" 
                                                   placeholder="Keterangan jam 22:00">
                                        </td>
                                    </tr>
                                    
                                    <!-- Row 4: Jam 06:00 (Besok) -->
                                    <tr>
                                        <td style="position: sticky; left: 0; background: white; z-index: 1;">
                                            <strong>06:00 (Besok)</strong>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="lbp_06_tomorrow" value="{{ old('lbp_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="bp_06_tomorrow" value="{{ old('bp_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kwh_06_tomorrow" value="{{ old('kwh_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="kvarh_06_tomorrow" value="{{ old('kvarh_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_a_06_tomorrow" value="{{ old('voltage_a_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_b_06_tomorrow" value="{{ old('voltage_b_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="voltage_c_06_tomorrow" value="{{ old('voltage_c_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_a_06_tomorrow" value="{{ old('current_a_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_b_06_tomorrow" value="{{ old('current_b_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="current_c_06_tomorrow" value="{{ old('current_c_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="beban_06_tomorrow" value="{{ old('beban_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="pf_06_tomorrow" value="{{ old('pf_06_tomorrow', 0.85) }}" min="0" max="1"
                                                   placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="dbp_06_tomorrow" value="{{ old('dbp_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                                   name="tdbp_06_tomorrow" value="{{ old('tdbp_06_tomorrow') }}" min="0"
                                                   placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" 
                                                   name="keterangan_06_tomorrow" value="{{ old('keterangan_06_tomorrow') }}" 
                                                   placeholder="Keterangan jam 06:00 besok">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Info Section -->
                    <div class="row mb-3 mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-warning">
                                <h6><i class="bi bi-info-circle"></i> Informasi Pengisian Data</h6>
                                <p class="mb-0 small">
                                    Anda dapat menyimpan data secara bertahap. Isi data sesuai waktu pengambilan yang tersedia, 
                                    kemudian simpan. Data dapat di-update kembali nanti ketika pengambilan data berikutnya.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div id="consumptionPreview" class="alert alert-info" style="display: none;">
                                <h6>Consumption & Cost Preview:</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <small>Total LBP: <strong id="preview_total_lbp">0.0000</strong> kWh</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Total BP: <strong id="preview_total_bp">0.0000</strong> kWh</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Biaya LBP: <strong id="preview_biaya_lbp">Rp 0</strong></small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Biaya BP: <strong id="preview_biaya_bp">Rp 0</strong></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_keterangan" class="form-label">Keterangan Umum</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                      id="create_keterangan" name="keterangan" rows="3" 
                                      placeholder="Enter any general keterangan or observations">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #fff;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-save" style="background-color: #4163EE; color: white;">
                        <i class="bi bi-check-circle"></i> Save Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>