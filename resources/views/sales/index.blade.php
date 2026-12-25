@extends('layouts.app')

@section('title', 'Sales')

@section('content')
  <div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <h2 class="fw-bold mb-1">Sales Management</h2>
        <p class="text-muted mb-0">View and manage sales invoices.</p>
      </div>

      <a href="{{ route('sales.create') }}" class="btn btn-primary">
        + Create New Sale
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <strong>Please review the following errors:</strong>
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <div class="card">
      <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <h5 class="mb-0 fw-semibold">Sales History</h5>
          <span class="badge bg-primary">{{ $sales->total() }} Records</span>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">Invoice No.</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Created By</th>
                <th>Total</th>
                <th>Status</th>
                <th class="text-center">View</th>

                @if(auth()->user()->role === 'admin')
                  <th class="text-center">Cancel</th>
                @endif
              </tr>
            </thead>

            <tbody>
              @forelse($sales as $sale)
                <tr>
                  <td class="ps-3 fw-semibold">{{ $sale->invoice_no }}</td>

                  <td>{{ $sale->customer_name ?: 'Walk-in Customer' }}</td>

                  <td>{{ $sale->sale_date->format('d M Y') }}</td>

                  <td>{{ $sale->user->name }}</td>

                  <td class="fw-semibold">
                    ₹{{ number_format((float) $sale->total, 2) }}
                  </td>

                  <td>
                    @if($sale->status === 'completed')
                      <span class="badge bg-success">Completed</span>
                    @else
                      <span class="badge bg-danger">Cancelled</span>
                    @endif
                  </td>

                  <td class="text-center">
                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                      View
                    </a>
                  </td>

                  @if(auth()->user()->role === 'admin')
                    <td class="text-center">
                      @if($sale->status === 'completed')
                        <form action="{{ route('sales.destroy', $sale) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to cancel this sale and restore its stock?')">
                          @csrf
                          @method('DELETE')

                          <button type="submit" class="btn btn-sm btn-outline-danger">
                            Cancel
                          </button>
                        </form>
                      @else
                        <span class="text-muted">—</span>
                      @endif
                    </td>
                  @endif
                </tr>
              @empty
                <tr>
                  <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="text-center py-5">
                    <h6 class="fw-semibold text-muted">No sales found</h6>
                    <p class="text-muted mb-0">
                      Sales records will appear here after a sale is created.
                    </p>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      @if($sales->hasPages())
        <div class="card-footer bg-white">
          {{ $sales->links() }}
        </div>
      @endif
    </div>

  </div>
@endsection