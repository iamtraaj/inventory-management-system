@extends('layouts.app')

@section('content')
  <div class="container-fluid">
    <div class="mb-4">
      <h2 class="fw-bold">Admin Dashboard</h2>
      <p class="text-muted mb-0">Inventory and sales overview</p>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <h6 class="text-muted">Total Products</h6>
            <h2 class="fw-bold">{{ $totalProducts }}</h2>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <h6 class="text-muted">Today's Sales</h6>
            <h2 class="fw-bold">₹{{ number_format($todaySales, 2) }}</h2>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <h6 class="text-muted">Current Stock Value</h6>
            <h2 class="fw-bold">₹{{ number_format($stockValue, 2) }}</h2>
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Low Stock Alerts</h5>
      </div>

      <div class="card-body">
        @if($lowStockProducts->isEmpty())
          <p class="text-success mb-0">No low-stock products.</p>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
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
                @foreach($lowStockProducts as $product)
                  <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->stock_qty }}</td>
                    <td>{{ $product->reorder_level }}</td>
                    <td>
                      <span class="badge bg-danger">Low Stock</span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection