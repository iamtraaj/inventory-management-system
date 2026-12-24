@extends('layouts.app')

@section('content')
  <div class="container-fluid">

    <div class="mb-4">
      <h2 class="fw-bold">Sales Report</h2>
      <p class="text-muted">Review sales performance by date range.</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <form method="GET" action="{{ route('reports.sales') }}">
          <div class="row g-3 align-items-end">

            <div class="col-md-4">
              <label class="form-label">From Date</label>
              <input type="date" name="date_from" class="form-control" value="{{ request('date_from', $dateFrom) }}">
            </div>

            <div class="col-md-4">
              <label class="form-label">To Date</label>
              <input type="date" name="date_to" class="form-control" value="{{ request('date_to', $dateTo) }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                Generate Report
              </button>

              <a href="{{ route('reports.sales') }}" class="btn btn-secondary">
                Reset
              </a>
            </div>

          </div>
        </form>

        @if($errors->any())
          <div class="alert alert-danger mt-3 mb-0">
            @foreach($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <div class="row g-3 mb-4">

      <div class="col-md-6">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h6 class="text-muted">Total Sales Revenue</h6>
            <h2 class="fw-bold">
              ₹{{ number_format($totalSales, 2) }}
            </h2>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h6 class="text-muted">Completed Orders</h6>
            <h2 class="fw-bold">{{ $totalOrders }}</h2>
          </div>
        </div>
      </div>

    </div>

    <div class="card border-0 shadow-sm">

      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Sales Details</h5>

        <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
          Print Report
        </button>
      </div>

      <div class="card-body">

        <p class="text-muted">
          Period: {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
          to
          {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
        </p>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Invoice Number</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Created By</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>

            <tbody>
              @forelse($sales as $sale)
                <tr>
                  <td>{{ $sale->invoice_no }}</td>
                  <td>{{ $sale->customer_name ?? 'Walk-in Customer' }}</td>
                  <td>{{ $sale->sale_date->format('d M Y') }}</td>
                  <td>{{ $sale->user->name }}</td>
                  <td>₹{{ number_format($sale->total, 2) }}</td>
                  <td>
                    <span class="badge bg-success">Completed</span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">
                    No completed sales found for this period.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $sales->links() }}

      </div>
    </div>
  </div>

  <style>
    @media print {

      .navbar,
      form,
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