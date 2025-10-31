
<!-- Create Stock Transaction Modal -->
<div class="modal fade" id="createStockTransactionModal" tabindex="-1"
    aria-labelledby="createStockTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="color: #4361EE; background-color: white;">
                <h5 class="modal-title" id="createStockTransactionModalLabel">
                    <i class="bi bi-plus-circle"></i> Create Stock Transaction
                </h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="createStockTransactionForm" action="{{ route('stock.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="create_item_id" class="form-label">Item *</label>
                            <select class="form-select @error('item_id') is-invalid @enderror" id="create_item_id"
                                name="item_id" required>
                                <option value="">Select Item</option>
                                <!-- Items will be loaded via AJAX -->
                            </select>
                            @error('item_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="create_type" class="form-label">Transaction Type *</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="create_type" name="type"
                                required>
                                <option value="">Select Type</option>
                                @foreach(App\Models\ItemStock::getTypeOptions() as $value => $label)
                                <option value="{{ $value }}" {{ old('type') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="create_quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                id="create_quantity" name="quantity" value="{{ old('quantity') }}" min="1" required>
                            @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="create_date" class="form-label">Date *</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="create_date"
                                name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="create_document_number" class="form-label">Document Number</label>
                            <input type="text" class="form-control @error('document_number') is-invalid @enderror"
                                id="create_document_number" name="document_number" value="{{ old('document_number') }}"
                                placeholder="Auto-generated if empty">
                            @error('document_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="create_notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="create_notes"
                                name="notes" rows="3"
                                placeholder="Enter transaction notes">{{ old('notes') }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div id="itemInfo" class="alert alert-info" style="display: none;">
                                <!-- Item info will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-create" style="background-color: #4361EE; color: white;">
                        <i class="bi bi-check-circle"></i> Create Transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>