

<!-- Edit Stock Transaction Modal -->
<div class="modal fade" id="editStockTransactionModal" tabindex="-1" aria-labelledby="editStockTransactionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="editStockTransactionModalLabel">
                    <i class="bi bi-pencil"></i> Edit Stock Transaction
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStockTransactionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_item_id" class="form-label">Item *</label>
                            <select class="form-select" id="edit_item_id" name="item_id" required>
                                <option value="">Select Item</option>
                                <!-- Items will be loaded via AJAX -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_type" class="form-label">Transaction Type *</label>
                            <select class="form-select" id="edit_type" name="type" required>
                                <option value="">Select Type</option>
                                @foreach(App\Models\ItemStock::getTypeOptions() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="edit_quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="edit_quantity" name="quantity" min="1"
                                required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit_date" class="form-label">Date *</label>
                            <input type="date" class="form-control" id="edit_date" name="date" required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit_document_number" class="form-label">Document Number</label>
                            <input type="text" class="form-control" id="edit_document_number" name="document_number"
                                placeholder="Auto-generated if empty">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="edit_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="edit_notes" name="notes" rows="3"
                                placeholder="Enter transaction notes"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-update" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Update Transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
