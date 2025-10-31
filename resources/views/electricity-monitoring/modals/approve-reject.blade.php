<!-- Approve/Reject Date Modal -->
<div class="modal fade" id="approveRejectDateModal" tabindex="-1" aria-labelledby="approveRejectDateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveRejectDateModalLabel">
                    <i class="bi bi-check-circle"></i> Approve/Reject Data per Tanggal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="dateSummaryContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
                
                <!-- Reject Form (hidden by default) -->
                <div id="rejectDateForm" style="display: none;">
                    <hr>
                    <form id="rejectDateForm">
                        @csrf
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Alasan Penolakan *</label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" 
                                      rows="3" placeholder="Masukkan alasan penolakan untuk semua data pada tanggal ini..." required></textarea>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" id="showRejectDateFormBtn">
                    <i class="bi bi-x-lg"></i> Reject All
                </button>
                <button type="button" class="btn btn-success" id="approveDateBtn">
                    <i class="bi bi-check-lg"></i> Approve All
                </button>
                <button type="button" class="btn btn-danger" id="confirmRejectDateBtn" style="display: none;">
                    <i class="bi bi-x-lg"></i> Confirm Reject All
                </button>
            </div>
        </div>
    </div>
</div>