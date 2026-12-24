@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Sales</h2>
      <a href="{{ route('sales.create') }}" class="btn btn-primary">
        Create New Sale
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead>
              <tr>
                <th>Invoice No.</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Created By</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($sales as $sale)
                <tr>
                  <td>{{ $sale->invoice_no }}</td>
                  <td>{{ $sale->customer_name ?: 'Walk-in Customer' }}</td>
                  <td>{{ $sale->sale_date->format('d M Y') }}</td>
                  <td>{{ $sale->user->name }}</td>
                  <td>₹{{ number_format($sale->total, 2) }}</td>
                  <td>
                    @if($sale->status === 'completed')
                      <span class="badge bg-success">Completed</span>
                    @else
                      <span class="badge bg-danger">Cancelled</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info">
                      View
                    </a>

                    @if(auth()->user()->role === 'admin' && $sale->status === 'completed')
                      <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to cancel this sale?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">
                          Cancel
                        </button>
                      </form>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center">
                    No sales found.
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
@endsection