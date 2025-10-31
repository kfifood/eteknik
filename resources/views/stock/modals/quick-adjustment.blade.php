
<!-- Quick Adjustment Modal -->
<div class="modal fade" id="quickAdjustmentModal" tabindex="-1" aria-labelledby="quickAdjustmentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="quickAdjustmentModalLabel">
                    <i class="bi bi-arrow-left-right"></i> Quick Stock Adjustment
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickAdjustmentForm" action="{{ route('stock.quick-adjustment') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="adjustment_item_id" class="form-label">Item *</label>
                            <select class="form-select" id="adjustment_item_id" name="item_id" required>
                                <option value="">Select Item</option>
                                <!-- Items will be loaded via AJAX -->
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="adjustment_type" class="form-label">Adjustment Type *</label>
                            <select class="form-select" id="adjustment_type" name="adjustment_type" required>
                                <option value="increase">Increase Stock</option>
                                <option value="decrease">Decrease Stock</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="adjustment_quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="adjustment_quantity" name="quantity" min="1"
                                value="1" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="adjustment_reason" class="form-label">Reason *</label>
                            <textarea class="form-control" id="adjustment_reason" name="reason" rows="3"
                                placeholder="Enter reason for adjustment" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-adjust" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-arrow-left-right"></i> Adjust Stock
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>