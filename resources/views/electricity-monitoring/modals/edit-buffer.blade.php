<!-- Edit Buffer Modal -->
<div class="modal fade" id="editBufferModal" tabindex="-1" aria-labelledby="editBufferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: white; color: #ffc107;">
                <h5 class="modal-title" id="editBufferModalLabel">
                    <i class="bi bi-pencil"></i> Edit Buffer Data
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editBufferForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div id="editBufferContent">
                        <!-- Content will be loaded via AJAX -->
                        <div class="text-center py-4">
                            <div class="spinner-border text-warning" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading buffer data...</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>