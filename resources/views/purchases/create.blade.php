@extends('layouts.app')

@section('title', 'Add Purchase')

@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Record New Purchase</h2>
        <p class="text-muted mb-0">Record products received from a supplier.</p>
    </div>

    <div class="card">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Purchase Information</h5>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('purchases.store') }}">
                @csrf

                <div class="row g-3 mb-4">

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Supplier *</label>
                        <select
                            name="supplier_id"
                            class="form-select @error('supplier_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Supplier</option>

                            @foreach($suppliers as $supplier)
                                <option
                                    value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}
                                >
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Purchase Date *</label>
                        <input
                            type="date"
                            name="purchase_date"
                            class="form-control @error('purchase_date') is-invalid @enderror"
                            value="{{ old('purchase_date', date('Y-m-d')) }}"
                            required
                        >

                        @error('purchase_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="fw-semibold mb-1">Purchase Items</h5>
                        <p class="text-muted small mb-0">
                            Add each product and its purchase quantity and unit cost.
                        </p>
                    </div>

                    <button type="button" id="addRow" class="btn btn-outline-primary btn-sm">
                        + Add Another Product
                    </button>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-hover align-middle" id="itemsTable">
                        <thead>
                            <tr>
                                <th style="min-width: 220px;">Product</th>
                                <th style="min-width: 120px;">Quantity</th>
                                <th style="min-width: 150px;">Unit Cost (₹)</th>
                                <th style="min-width: 100px;">Action</th>
                            </tr>
                        </thead>

                        <tbody id="itemsBody">
                            <tr>
                                <td>
                                    <select name="items[0][product_id]" class="form-select" required>
                                        <option value="">Select Product</option>

                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name }} ({{ $product->sku }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        name="items[0][quantity]"
                                        class="form-control"
                                        min="1"
                                        step="1"
                                        placeholder="Quantity"
                                        required
                                    >
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        name="items[0][unit_cost]"
                                        class="form-control"
                                        min="0.01"
                                        step="0.01"
                                        placeholder="Unit cost"
                                        required
                                    >
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm remove-row"
                                        disabled
                                    >
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info">
                    <strong>Stock update:</strong>
                    Saving this purchase increases the stock of each selected product.
                    Purchase totals are calculated by the server.
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
                    <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Save Purchase
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    let rowIndex = 1;

    document.getElementById('addRow').addEventListener('click', function () {
        const tbody = document.getElementById('itemsBody');
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_id]" class="form-select" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} ({{ $product->sku }})
                        </option>
                    @endforeach
                </select>
            </td>

            <td>
                <input
                    type="number"
                    name="items[${rowIndex}][quantity]"
                    class="form-control"
                    min="1"
                    step="1"
                    placeholder="Quantity"
                    required
                >
            </td>

            <td>
                <input
                    type="number"
                    name="items[${rowIndex}][unit_cost]"
                    class="form-control"
                    min="0.01"
                    step="0.01"
                    placeholder="Unit cost"
                    required
                >
            </td>

            <td>
                <button type="button" class="btn btn-outline-danger btn-sm remove-row">
                    Remove
                </button>
            </td>
        `;

        tbody.appendChild(row);

        rowIndex++;
        updateRemoveButtons();
    });

    document.getElementById('itemsBody').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-row')) {
            event.target.closest('tr').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('#itemsBody tr');

        rows.forEach((row) => {
            const button = row.querySelector('.remove-row');
            button.disabled = rows.length === 1;
        });
    }
</script>
@endpush