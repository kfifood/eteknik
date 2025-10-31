<!-- View Buffer Modal -->
<div class="modal fade" id="viewBufferModal" tabindex="-1" aria-labelledby="viewBufferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: white; color: #17a2b8;">
                <h5 class="modal-title" id="viewBufferModalLabel">
                    <i class="bi bi-eye"></i> View Buffer Data
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="viewBufferContent">
                    <!-- Content will be loaded via AJAX -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-info" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading buffer data...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background-color: #fff;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>