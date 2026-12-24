@extends('layouts.app')

@section('content')
  <div class="container">
    <h2 class="mb-4">Create New Sale</h2>

    @if($errors->any())
      <div class="alert alert-danger">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
      @csrf

      <div class="card mb-4">
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Customer Name (Optional)</label>
              <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}"
                maxlength="255" placeholder="Walk-in Customer">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Sale Date</label>
              <input type="date" name="sale_date" class="form-control" value="{{ old('sale_date', date('Y-m-d')) }}"
                required>
            </div>
          </div>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Sale Items</strong>
          <button type="button" class="btn btn-sm btn-success" id="addItem">
            Add Another Item
          </button>
        </div>

        <div class="card-body">
          <div id="itemsContainer">
            <div class="row sale-item align-items-end mb-3">
              <div class="col-md-5">
                <label class="form-label">Product</label>
                <select name="items[0][product_id]" class="form-select" required>
                  <option value="">Select Product</option>
                  @foreach($products as $product)
                    <option value="{{ $product->id }}">
                      {{ $product->name }}
                      (Stock: {{ $product->stock_qty }})
                      — ₹{{ number_format($product->sale_price, 2) }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label">Quantity</label>
                <input type="number" name="items[0][quantity]" class="form-control" min="1" step="1" required>
              </div>

              <div class="col-md-3">
                <button type="button" class="btn btn-danger removeItem" disabled>
                  Remove
                </button>
              </div>
            </div>
          </div>

          <p class="text-muted mb-0">
            Selling prices and totals are calculated securely by the server.
            Available stock is checked when the sale is submitted.
          </p>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">
        Complete Sale
      </button>

      <a href="{{ route('sales.index') }}" class="btn btn-secondary">
        Cancel
      </a>
    </form>
  </div>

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
          field.name = field.name.replace(/items\[\d+\]/, 'items[' + itemIndex + ']');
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
@endsection