<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Purchase</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}">Inventory Management</a>
      <a href="{{ route('purchases.index') }}" class="btn btn-outline-light btn-sm">
        Back to Purchases
      </a>
    </div>
  </nav>

  <div class="container py-4">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Record New Purchase</h4>
      </div>

      <div class="card-body">

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('purchases.store') }}">
          @csrf

          <div class="row mb-4">
            <div class="col-md-6">
              <label class="form-label">Supplier</label>
              <select name="supplier_id" class="form-select" required>
                <option value="">Select Supplier</option>
                @foreach($suppliers as $supplier)
                  <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                    {{ $supplier->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Purchase Date</label>
              <input type="date" name="purchase_date" class="form-control"
                value="{{ old('purchase_date', date('Y-m-d')) }}" required>
            </div>
          </div>

          <h5 class="mb-3">Purchase Items</h5>

          <div class="table-responsive">
            <table class="table table-bordered" id="itemsTable">
              <thead class="table-light">
                <tr>
                  <th style="width: 40%">Product</th>
                  <th style="width: 20%">Quantity</th>
                  <th style="width: 20%">Unit Cost</th>
                  <th style="width: 20%">Action</th>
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
                    <input type="number" name="items[0][quantity]" class="form-control" min="1" step="1" required>
                  </td>
                  <td>
                    <input type="number" name="items[0][unit_cost]" class="form-control" min="0.01" step="0.01"
                      required>
                  </td>
                  <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row" disabled>
                      Remove
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <button type="button" id="addRow" class="btn btn-secondary btn-sm mb-4">
            + Add Another Product
          </button>

          <div class="d-flex justify-content-between">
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
                <input type="number"
                       name="items[${rowIndex}][quantity]"
                       class="form-control"
                       min="1"
                       step="1"
                       required>
            </td>
            <td>
                <input type="number"
                       name="items[${rowIndex}][unit_cost]"
                       class="form-control"
                       min="0.01"
                       step="0.01"
                       required>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-row">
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

</body>

</html>