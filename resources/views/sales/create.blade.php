@extends('layouts.app')

@section('title', 'Create New Sale')

@section('content')
  <div class="container-fluid px-0">

    <div class="mb-4">
      <h2 class="fw-bold mb-1">Create New Sale</h2>
      <p class="text-muted mb-0">Enter customer details and select the products being sold.</p>
    </div>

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

    <form action="{{ route('sales.store') }}" method="POST">
      @csrf

      <div class="card mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-semibold">Sale Information</h5>
        </div>

        <div class="card-body p-4">
          <div class="row g-3">

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Customer Name</label>
              <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror"
                value="{{ old('customer_name') }}" maxlength="255" placeholder="Walk-in Customer">
              <small class="text-muted">Optional. Leave blank for a walk-in customer.</small>

              @error('customer_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Sale Date *</label>
              <input type="date" name="sale_date" class="form-control @error('sale_date') is-invalid @enderror"
                value="{{ old('sale_date', date('Y-m-d')) }}" required>

              @error('sale_date')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-header bg-white py-3">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-semibold">Sale Items</h5>

            <button type="button" class="btn btn-sm btn-outline-primary" id="addItem">
              + Add Another Item
            </button>
          </div>
        </div>

        <div class="card-body p-4">

          <div id="itemsContainer">
            <div class="row sale-item align-items-end g-3 mb-3">

              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Product *</label>

                <select name="items[0][product_id]" class="form-select" required>
                  <option value="">Select Product</option>

                  @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('items.0.product_id') == $product->id ? 'selected' : '' }}>
                      {{ $product->name }}
                      (Stock: {{ $product->stock_qty }})
                      — ₹{{ number_format((float) $product->sale_price, 2) }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-8 col-md-4">
                <label class="form-label fw-semibold">Quantity *</label>

                <input type="number" name="items[0][quantity]" class="form-control" min="1" step="1"
                  value="{{ old('items.0.quantity') }}" required>
              </div>

              <div class="col-4 col-md-2">
                <button type="button" class="btn btn-outline-danger removeItem w-100" disabled>
                  Remove
                </button>
              </div>

            </div>
          </div>

          <div class="alert alert-info mt-3 mb-0">
            <strong>Stock and pricing:</strong>
            Selling prices and totals are calculated securely by the server.
            Available stock is checked when the sale is submitted. Stock decreases after a successful sale.
          </div>

        </div>
      </div>

      <div class="d-flex justify-content-between flex-wrap gap-2">
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
          Cancel
        </a>

        <button type="submit" class="btn btn-primary">
          Complete Sale
        </button>
      </div>

    </form>

  </div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const container = document.getElementById('itemsContainer');
      const addButton = document.getElementById('addItem');
      let itemIndex = 1;

      function updateRemoveButtons() {
        const rows = container.querySelectorAll('.sale-item');

        rows.forEach(function (row) {
          row.querySelector('.removeItem').disabled = rows.length === 1;
        });
      }

      addButton.addEventListener('click', function () {
        const firstRow = container.querySelector('.sale-item');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('select, input').forEach(function (field) {
          field.name = field.name.replace(
            /items\[\d+\]/,
            'items[' + itemIndex + ']'
          );

          field.value = '';
        });

        container.appendChild(newRow);

        itemIndex++;
        updateRemoveButtons();
      });

      container.addEventListener('click', function (event) {
        if (event.target.classList.contains('removeItem')) {
          event.target.closest('.sale-item').remove();
          updateRemoveButtons();
        }
      });

      updateRemoveButtons();
    });
  </script>
@endpush