<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Purchase Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}">Inventory Management</a>
      <div class="navbar-nav">
        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="nav-link" href="{{ route('products.index') }}">Products</a>
        <a class="nav-link active" href="{{ route('purchases.index') }}">Purchases</a>
        <a class="nav-link" href="{{ route('suppliers.index') }}">Suppliers</a>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">Logout</button>
      </form>
    </div>
  </nav>

  <div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Purchase Management</h2>
      <a href="{{ route('purchases.create') }}" class="btn btn-primary">
        Add Purchase
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Reference No.</th>
                <th>Supplier</th>
                <th>Purchase Date</th>
                <th>Recorded By</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($purchases as $purchase)
                <tr>
                  <td>{{ $purchase->reference_no }}</td>
                  <td>{{ $purchase->supplier->name }}</td>
                  <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                  <td>{{ $purchase->user->name }}</td>
                  <td>{{ number_format($purchase->total, 2) }}</td>
                  <td>
                    @if($purchase->status === 'completed')
                      <span class="badge bg-success">Completed</span>
                    @else
                      <span class="badge bg-danger">Cancelled</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-sm btn-info">View</a>

                    @if($purchase->status === 'completed')
                      <form method="POST" action="{{ route('purchases.destroy', $purchase) }}" class="d-inline"
                        onsubmit="return confirm('Cancel this purchase and reverse its stock?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Cancel</button>
                      </form>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center text-muted">
                    No purchases recorded yet.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $purchases->links() }}
      </div>
    </div>

  </div>

</body>

</html>