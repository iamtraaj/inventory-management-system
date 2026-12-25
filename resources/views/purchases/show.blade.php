@extends('layouts.app')

@section('title', 'Purchase Details')

@section('content')
  <div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 no-print">
      <div>
        <h2 class="fw-bold mb-1">Purchase Details</h2>
        <p class="text-muted mb-0">
          Reference: {{ $purchase->reference_no }}
        </p>
      </div>

      <div class="d-flex gap-2">
        <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">
          Back to Purchases
        </a>

        <button onclick="window.print()" class="btn btn-primary">
          Print
        </button>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Purchase Information</h5>
      </div>

      <div class="card-body p-4">
        <div class="row g-4">

          <div class="col-12 col-md-6">
            <p class="text-muted small mb-1">Reference Number</p>
            <h6 class="fw-semibold">{{ $purchase->reference_no }}</h6>

            <p class="text-muted small mb-1 mt-3">Supplier</p>
            <h6 class="fw-semibold">{{ $purchase->supplier->name }}</h6>

            <p class="text-muted small mb-1 mt-3">Purchase Date</p>
            <h6 class="fw-semibold">
              {{ $purchase->purchase_date->format('d M Y') }}
            </h6>
          </div>

          <div class="col-12 col-md-6">
            <p class="text-muted small mb-1">Recorded By</p>
            <h6 class="fw-semibold">{{ $purchase->user->name }}</h6>

            <p class="text-muted small mb-1 mt-3">Purchase Status</p>

            @if($purchase->status === 'completed')
              <span class="badge bg-success">Completed</span>
            @else
              <span class="badge bg-danger">Cancelled</span>
            @endif

            <p class="text-muted small mb-1 mt-3">Purchase Total</p>
            <h4 class="fw-bold mb-0">
              ₹{{ number_format((float) $purchase->total, 2) }}
            </h4>
          </div>

        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Purchased Products</h5>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">#</th>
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
                  <td class="ps-3">{{ $loop->iteration }}</td>

                  <td class="fw-semibold">
                    {{ $item->product->name }}
                  </td>

                  <td>{{ $item->product->sku }}</td>

                  <td>{{ $item->quantity }}</td>

                  <td>
                    ₹{{ number_format((float) $item->unit_cost, 2) }}
                  </td>

                  <td class="fw-semibold">
                    ₹{{ number_format((float) $item->subtotal, 2) }}
                  </td>
                </tr>
              @endforeach
            </tbody>

            <tfoot>
              <tr>
                <th colspan="5" class="text-end py-3">
                  Grand Total
                </th>

                <th class="py-3">
                  ₹{{ number_format((float) $purchase->total, 2) }}
                </th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection

@push('styles')
  <style>
    @media print {
      body {
        background: #fff !important;
      }

      .no-print,
      nav,
      footer,
      .navbar {
        display: none !important;
      }

      .container,
      .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
        break-inside: avoid;
      }

      .card-header {
        background: #fff !important;
      }

      table {
        width: 100% !important;
      }
    }
  </style>
@endpush

@push('styles')
  <style>
    @media print {

      .no-print,
      nav,
      .navbar,
      button,
      a.btn {
        display: none !important;
      }

      body {
        background: #ffffff !important;
        color: #000000 !important;
      }

      .container,
      .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
        break-inside: avoid;
      }

      .card-header {
        background: #ffffff !important;
      }

      table {
        width: 100% !important;
      }
    }
  </style>
@endpush