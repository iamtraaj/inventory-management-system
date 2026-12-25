@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

  <div class="container-fluid px-0">

    {{-- Page Heading --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
      <div>
        <h2 class="fw-bold mb-1">Admin Dashboard</h2>
        <p class="text-muted mb-0">
          Inventory and sales overview
        </p>
      </div>

      <span class="badge text-bg-dark mt-3 mt-md-0 px-3 py-2">
        Administrator
      </span>
    </div>

    {{-- Dashboard Statistics --}}
    <div class="row g-3 mb-4">

      {{-- Total Products --}}
      <div class="col-12 col-sm-6 col-xl-4">
        <div class="card dashboard-card h-100">
          <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-muted fw-semibold">
                Total Products
              </span>

              <span class="rounded-circle bg-primary-subtle text-primary p-2">
                <i class="fs-5 fw-bold">P</i>
              </span>
            </div>

            <h2 class="fw-bold mb-1">
              {{ number_format($totalProducts) }}
            </h2>

            <small class="text-muted">
              Products registered in inventory
            </small>

          </div>
        </div>
      </div>

      {{-- Today's Sales --}}
      <div class="col-12 col-sm-6 col-xl-4">
        <div class="card dashboard-card h-100">
          <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-muted fw-semibold">
                Today's Sales
              </span>

              <span class="rounded-circle bg-success-subtle text-success p-2">
                <i class="fs-5 fw-bold">₹</i>
              </span>
            </div>

            <h2 class="fw-bold mb-1">
              ₹{{ number_format($todaySales, 2) }}
            </h2>

            <small class="text-muted">
              Completed sales for today
            </small>

          </div>
        </div>
      </div>

      {{-- Current Stock Value --}}
      <div class="col-12 col-sm-6 col-xl-4">
        <div class="card dashboard-card h-100">
          <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-muted fw-semibold">
                Current Stock Value
              </span>

              <span class="rounded-circle bg-warning-subtle text-warning p-2">
                <i class="fs-5 fw-bold">₹</i>
              </span>
            </div>

            <h2 class="fw-bold mb-1">
              ₹{{ number_format($stockValue, 2) }}
            </h2>

            <small class="text-muted">
              Total value of current inventory
            </small>

          </div>
        </div>
      </div>

    </div>

    {{-- Low Stock Alerts --}}
    <div class="card dashboard-card">

      <div class="card-header bg-white py-3 px-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">

          <div>
            <h5 class="fw-bold mb-1">
              Low Stock Alerts
            </h5>

            <small class="text-muted">
              Products that have reached or fallen below their reorder level
            </small>
          </div>

          <span class="badge bg-danger-subtle text-danger px-3 py-2">
            {{ $lowStockProducts->count() }} Products
          </span>

        </div>
      </div>

      <div class="card-body p-0">

        @if($lowStockProducts->isEmpty())

          <div class="text-center py-5">
            <h6 class="text-success fw-bold">
              All Stock Levels Healthy
            </h6>

            <p class="text-muted mb-0">
              No low-stock products require attention.
            </p>
          </div>

        @else

          <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

              <thead>
                <tr>
                  <th class="ps-4">Product</th>
                  <th>SKU</th>
                  <th>Category</th>
                  <th>Current Stock</th>
                  <th>Reorder Level</th>
                  <th class="pe-4">Status</th>
                </tr>
              </thead>

              <tbody>

                @foreach($lowStockProducts as $product)

                  <tr>
                    <td class="ps-4">
                      <span class="fw-semibold">
                        {{ $product->name }}
                      </span>
                    </td>

                    <td>
                      <small class="text-muted">
                        {{ $product->sku }}
                      </small>
                    </td>

                    <td>
                      {{ $product->category->name }}
                    </td>

                    <td>
                      <span class="fw-bold text-danger">
                        {{ $product->stock_qty }}
                      </span>
                    </td>

                    <td>
                      {{ $product->reorder_level }}
                    </td>

                    <td class="pe-4">
                      <span class="badge bg-danger-subtle text-danger">
                        Low Stock
                      </span>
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