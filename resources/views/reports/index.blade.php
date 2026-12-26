@extends('layouts.app')

@section('content')
  <div class="container-fluid py-2">

    {{-- Page heading --}}
    <div class="mb-4">
      <h2 class="fw-bold mb-1">Sales Report</h2>
      <p class="text-muted mb-0">Review completed sales and revenue within a selected date range.</p>
    </div>

    {{-- Date filters --}}
    <div class="card border-0 shadow-sm mb-4 report-filter-card">
      <div class="card-body p-4">
        <form method="GET" action="{{ route('reports.sales') }}">
          <div class="row g-3 align-items-end">

            <div class="col-12 col-md-4">
              <label for="date_from" class="form-label fw-semibold">From Date</label>
              <input type="date" id="date_from" name="date_from" class="form-control"
                value="{{ request('date_from', $dateFrom) }}">
            </div>

            <div class="col-12 col-md-4">
              <label for="date_to" class="form-label fw-semibold">To Date</label>
              <input type="date" id="date_to" name="date_to" class="form-control"
                value="{{ request('date_to', $dateTo) }}">
            </div>

            <div class="col-12 col-md-4">
              <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">
                  Generate Report
                </button>

                <a href="{{ route('reports.sales') }}" class="btn btn-outline-secondary">
                  Reset
                </a>
              </div>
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

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

      <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted fw-semibold mb-2">Total Sales Revenue</p>
                <h2 class="fw-bold mb-0">
                  ₹{{ number_format($totalSales, 2) }}
                </h2>
              </div>
              <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                <i class="bi bi-currency-rupee fs-3"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted fw-semibold mb-2">Completed Orders</p>
                <h2 class="fw-bold mb-0">{{ $totalOrders }}</h2>
              </div>
              <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                <i class="bi bi-receipt fs-3"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- Sales details --}}
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0 px-4 py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-1">Sales Details</h5>
            <small class="text-muted">Completed transactions for the selected period</small>
          </div>

          <a href="{{ route('reports.sales', array_merge(request()->query(), ['print' => 1])) }}"
            class="btn btn-outline-primary btn-sm">
            <i class="bi bi-printer me-1"></i> Print Report
          </a>
        </div>
      </div>

      <div class="card-body px-4">
        <p class="text-muted mb-3 report-period">
          <strong>Report Period:</strong>
          {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
          to
          {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
        </p>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Invoice Number</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Created By</th>
                <th class="text-end">Total</th>
                <th>Status</th>
              </tr>
            </thead>

            <tbody>
              @forelse($sales as $sale)
                <tr>
                  <td class="fw-semibold">{{ $sale->invoice_no }}</td>
                  <td>{{ $sale->customer_name ?? 'Walk-in Customer' }}</td>
                  <td>{{ $sale->sale_date->format('d M Y') }}</td>
                  <td>{{ $sale->user->name }}</td>
                  <td class="text-end fw-semibold">
                    ₹{{ number_format($sale->total, 2) }}
                  </td>
                  <td>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                      Completed
                    </span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-5">
                    No completed sales found for this period.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if(!$isPrint)
          <div class="mt-3 report-pagination">
            {{ $sales->links() }}
          </div>
        @endif
      </div>
    </div>

  </div>

  @if($isPrint)
    <script>
      window.addEventListener('load', function () {
        window.print();
      });
    </script>
  @endif
@endsection

@push('styles')
  <style>
    @media (max-width: 575.98px) {

      .report-filter-card .card-body,
      .card-body {
        padding: 1rem !important;
      }

      .report-period {
        font-size: 0.875rem;
      }

      table {
        min-width: 760px;
      }
    }

    @media print {
      @page {
        size: A4 landscape;
        margin: 12mm;
      }

      body {
        background: #fff !important;
        color: #000 !important;
        font-size: 11px;
      }

      .navbar,
      form,
      button,
      .report-pagination,
      .alert,
      footer,
      .report-filter-card {
        display: none !important;
      }

      main {
        padding: 0 !important;
        margin: 0 !important;
      }

      .container-fluid {
        width: 100% !important;
        max-width: none !important;
        padding: 0 !important;
      }

      .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
        break-inside: avoid;
      }

      .card-header {
        border-bottom: 1px solid #ddd !important;
      }

      .table-responsive {
        overflow: visible !important;
      }

      table {
        width: 100% !important;
        min-width: 0 !important;
        font-size: 10px;
      }

      thead {
        display: table-header-group;
      }

      tr {
        break-inside: avoid;
      }

      .report-period {
        margin-bottom: 12px !important;
      }
    }
  </style>
@endpush