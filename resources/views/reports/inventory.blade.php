@extends('layouts.app')

@section('content')
  <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold">Inventory Report</h2>
        <p class="text-muted mb-0">Current stock levels and low-stock products.</p>
      </div>

      <button onclick="window.print()" class="btn btn-outline-primary">
        Print Report
      </button>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h6 class="text-muted">Total Products</h6>
            <h2 class="fw-bold">{{ $products->total() }}</h2>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h6 class="text-muted">Low Stock Products</h6>
            <h2 class="fw-bold text-danger">{{ $lowStockProducts }}</h2>
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Current Inventory</h5>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Reorder Level</th>
                <th>Status</th>
              </tr>
            </thead>

            <tbody>
              @forelse($products as $product)
                <tr>
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->sku }}</td>
                  <td>{{ $product->category->name }}</td>
                  <td>{{ $product->stock_qty }}</td>
                  <td>{{ $product->reorder_level }}</td>
                  <td>
                    @if($product->isLowStock())
                      <span class="badge bg-danger">Low Stock</span>
                    @else
                      <span class="badge bg-success">In Stock</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">
                    No products found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $products->links() }}
      </div>
    </div>
  </div>

  <style>
    @media print {

      .navbar,
      button,
      .pagination {
        display: none !important;
      }

      body {
        background: white !important;
      }

      .card {
        box-shadow: none !important;
      }

      main {
        padding: 0 !important;
      }
    }
  </style>
@endsection