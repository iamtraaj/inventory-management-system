<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Purchase Details</title>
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

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Purchase Details</h2>
      <button onclick="window.print()" class="btn btn-secondary">Print</button>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Reference:</strong> {{ $purchase->reference_no }}</p>
            <p><strong>Supplier:</strong> {{ $purchase->supplier->name }}</p>
            <p><strong>Purchase Date:</strong> {{ $purchase->purchase_date->format('d M Y') }}</p>
          </div>
          <div class="col-md-6">
            <p><strong>Recorded By:</strong> {{ $purchase->user->name }}</p>
            <p><strong>Status:</strong>
              @if($purchase->status === 'completed')
                <span class="badge bg-success">Completed</span>
              @else
                <span class="badge bg-danger">Cancelled</span>
              @endif
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Purchased Products</h5>

        <div class="table-responsive">
          <table class="table table-bordered">
            <thead class="table-dark">
              <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Quantity</th>
                <th>Unit Cost</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($purchase->items as $item)
                <tr>
                  <td>{{ $item->product->name }}</td>
                  <td>{{ $item->product->sku }}</td>
                  <td>{{ $item->quantity }}</td>
                  <td>{{ number_format($item->unit_cost, 2) }}</td>
                  <td>{{ number_format($item->subtotal, 2) }}</td>
                </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <th colspan="4" class="text-end">Grand Total</th>
                <th>{{ number_format($purchase->total, 2) }}</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>

  <style>
    @media print {

      nav,
      button {
        display: none !important;
      }

      body {
        background: white !important;
      }

      .card {
        box-shadow: none !important;
      }
    }
  </style>

</body>

</html>