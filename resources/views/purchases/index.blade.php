@extends('layouts.app')

@section('title', 'Purchase Management')

@section('content')
  <div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <h2 class="fw-bold mb-1">Purchase Management</h2>
        <p class="text-muted mb-0">Record and monitor inventory purchases.</p>
      </div>

      <a href="{{ route('purchases.create') }}" class="btn btn-primary">
        + Add Purchase
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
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
          <h5 class="mb-0 fw-semibold">Purchase History</h5>
          <span class="badge bg-primary">
            {{ $purchases->total() }} Records
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">Reference No.</th>
                <th>Supplier</th>
                <th>Purchase Date</th>
                <th>Recorded By</th>
                <th>Total</th>
                <th>Status</th>
                <th class="text-center">View</th>
                <th class="text-center">Cancel</th>
              </tr>
            </thead>

            <tbody>
              @forelse($purchases as $purchase)
                <tr>
                  <td class="ps-3 fw-semibold">{{ $purchase->reference_no }}</td>
                  <td>{{ $purchase->supplier->name }}</td>
                  <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                  <td>{{ $purchase->user->name }}</td>
                  <td class="fw-semibold">
                    ₹{{ number_format((float) $purchase->total, 2) }}
                  </td>

                  <td>
                    @if($purchase->status === 'completed')
                      <span class="badge bg-success">Completed</span>
                    @else
                      <span class="badge bg-danger">Cancelled</span>
                    @endif
                  </td>

                  <td class="text-center">
                    <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-sm btn-outline-primary">
                      View
                    </a>
                  </td>

                  <td class="text-center">
                    @if($purchase->status === 'completed')
                      <form method="POST" action="{{ route('purchases.destroy', $purchase) }}"
                        onsubmit="return confirm('Cancel this purchase and reverse its stock? This action cannot be undone.')">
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
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center py-5">
                    <h6 class="fw-semibold text-muted">No purchases recorded</h6>
                    <p class="text-muted mb-0">
                      Purchase records will appear here after they are created.
                    </p>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      @if($purchases->hasPages())
        <div class="card-footer bg-white">
          {{ $purchases->links() }}
        </div>
      @endif
    </div>

  </div>
@endsection