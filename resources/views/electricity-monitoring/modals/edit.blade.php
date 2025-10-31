<!-- Edit Electricity Monitoring Modal -->
<div class="modal fade" id="editElectricityMonitoringModal" tabindex="-1"
    aria-labelledby="editElectricityMonitoringModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color: white; color: #4163EE;">
                <h5 class="modal-title" id="editElectricityMonitoringModalLabel">
                    <i class="bi bi-pencil"></i> Edit Electricity Monitoring Data
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editElectricityMonitoringForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="edit_monitoring_date" class="form-label">Monitoring Date *</label>
                            <input type="date" class="form-control" id="edit_monitoring_date" name="monitoring_date"
                                required>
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
                                                id="edit_lbp_06_today" name="lbp_06_today" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_bp_06_today" name="bp_06_today" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kwh_06_today" name="kwh_06_today" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kvarh_06_today" name="kvarh_06_today" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_a_06" name="voltage_a_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_b_06" name="voltage_b_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_c_06" name="voltage_c_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_a_06" name="current_a_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_b_06" name="current_b_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_c_06" name="current_c_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_beban_06" name="beban_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_pf_06" name="pf_06" min="0" max="1"
                                                placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_dbp_06" name="dbp_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_tdbp_06" name="tdbp_06" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                id="edit_keterangan_06" name="keterangan_06" 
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
                                                id="edit_lbp_18" name="lbp_18" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_bp_18" name="bp_18" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kwh_18" name="kwh_18" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kvarh_18" name="kvarh_18" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_a_18" name="voltage_a_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_b_18" name="voltage_b_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_c_18" name="voltage_c_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_a_18" name="current_a_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_b_18" name="current_b_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_c_18" name="current_c_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_beban_18" name="beban_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_pf_18" name="pf_18" min="0" max="1"
                                                placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_dbp_18" name="dbp_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_tdbp_18" name="tdbp_18" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                id="edit_keterangan_18" name="keterangan_18" 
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
                                                id="edit_lbp_22" name="lbp_22" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_bp_22" name="bp_22" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kwh_22" name="kwh_22" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kvarh_22" name="kvarh_22" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_a_22" name="voltage_a_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_b_22" name="voltage_b_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_c_22" name="voltage_c_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_a_22" name="current_a_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_b_22" name="current_b_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_c_22" name="current_c_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_beban_22" name="beban_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_pf_22" name="pf_22" min="0" max="1"
                                                placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_dbp_22" name="dbp_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_tdbp_22" name="tdbp_22" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                id="edit_keterangan_22" name="keterangan_22" 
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
                                                id="edit_lbp_06_tomorrow" name="lbp_06_tomorrow" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_bp_06_tomorrow" name="bp_06_tomorrow" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kwh_06_tomorrow" name="kwh_06_tomorrow" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_kvarh_06_tomorrow" name="kvarh_06_tomorrow" min="0" required
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_a_06_tomorrow" name="voltage_a_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_b_06_tomorrow" name="voltage_b_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_voltage_c_06_tomorrow" name="voltage_c_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_a_06_tomorrow" name="current_a_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_b_06_tomorrow" name="current_b_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_current_c_06_tomorrow" name="current_c_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_beban_06_tomorrow" name="beban_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_pf_06_tomorrow" name="pf_06_tomorrow" min="0" max="1"
                                                placeholder="0.85">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_dbp_06_tomorrow" name="dbp_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                id="edit_tdbp_06_tomorrow" name="tdbp_06_tomorrow" min="0"
                                                placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                id="edit_keterangan_06_tomorrow" name="keterangan_06_tomorrow" 
                                                placeholder="Keterangan jam 06:00 besok">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="row mb-3 mt-4">
                        <div class="col-md-12">
                            <div id="editConsumptionPreview" class="alert alert-info" style="display: none;">
                                <h6>Consumption & Cost Preview:</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <small>Total LBP: <strong id="edit_preview_total_lbp">0.0000</strong> kWh</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Total BP: <strong id="edit_preview_total_bp">0.0000</strong> kWh</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Biaya LBP: <strong id="edit_preview_biaya_lbp">Rp 0</strong></small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Biaya BP: <strong id="edit_preview_biaya_bp">Rp 0</strong></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_keterangan" class="form-label">Keterangan Umum</label>
                            <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"
                                placeholder="Enter any general keterangan or observations"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #fff;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>