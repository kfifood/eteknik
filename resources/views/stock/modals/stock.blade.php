
<!-- Stock Movement Modal -->
<div class="modal fade" id="stockMovementModal" tabindex="-1" aria-labelledby="stockMovementModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="stockMovementModalLabel">
                    <i class="bi bi-graph-up"></i> Item Stock Movement
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="movement_item_id" class="form-label">Select Item</label>
                        <select class="form-select" id="movement_item_id">
                            <option value="">Select Item</option>
                            <!-- Items will be loaded via AJAX -->
                        </select>
                    </div>
                </div>
                <div id="stockMovementContent">
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-graph-up" style="font-size: 3rem;"></i>
                        <p class="mt-2">Please select an item to view stock movement</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>