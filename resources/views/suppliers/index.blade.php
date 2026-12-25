@extends('layouts.app')

@section('title', 'Suppliers - Inventory Management')

@section('content')

  <div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
      <div>
        <h2 class="fw-bold mb-1">Supplier Management</h2>
        <p class="text-muted mb-0">View and manage your suppliers.</p>
      </div>

      @if(auth()->user()->role === 'admin')
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary mt-3 mt-md-0">
          + Add Supplier
        </a>
      @endif
    </div>

    {{-- Flash Messages --}}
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

    {{-- Search --}}
    <div class="card dashboard-card mb-4">
      <div class="card-body p-3">
        <form action="{{ route('suppliers.index') }}" method="GET">
          <div class="row g-2">

            <div class="col-12 col-md">
              <input type="text" name="search" class="form-control" placeholder="Search by name, phone or email..."
                value="{{ request('search') }}">
            </div>

            <div class="col-6 col-md-auto">
              <button type="submit" class="btn btn-dark w-100">
                Search
              </button>
            </div>

            <div class="col-6 col-md-auto">
              <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary w-100">
                Reset
              </a>
            </div>

          </div>
        </form>
      </div>
    </div>

    {{-- Suppliers Table --}}
    <div class="card dashboard-card">

      <div class="card-header bg-white py-3 px-4">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="fw-bold mb-0">Suppliers</h5>

          <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $suppliers->total() }} Records
          </span>
        </div>
      </div>

      <div class="card-body p-0">

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">

            <thead>
              <tr>
                <th class="ps-4">#</th>
                <th>Supplier Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Address</th>

                @if(auth()->user()->role === 'admin')
                  <th class="pe-4" style="min-width: 150px;">Actions</th>
                @endif
              </tr>
            </thead>

            <tbody>
              @forelse($suppliers as $supplier)

                <tr>
                  <td class="ps-4 text-muted">
                    {{ $suppliers->firstItem() + $loop->index }}
                  </td>

                  <td>
                    <span class="fw-semibold">
                      {{ $supplier->name }}
                    </span>
                  </td>

                  <td>{{ $supplier->phone ?? '—' }}</td>

                  <td>{{ $supplier->email ?? '—' }}</td>

                  <td class="text-muted">
                    {{ $supplier->address ?? '—' }}
                  </td>

                  @if(auth()->user()->role === 'admin')
                    <td class="pe-4">
                      <div class="d-flex gap-2">

                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-primary">
                          Edit
                        </a>

                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                          @csrf
                          @method('DELETE')

                          <button type="submit" class="btn btn-sm btn-outline-danger">
                            Delete
                          </button>
                        </form>

                      </div>
                    </td>
                  @endif

                </tr>

              @empty
                <tr>
                  <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-5">

                    <h6 class="fw-bold">No Suppliers Found</h6>
                    <p class="mb-0">No suppliers match your search.</p>

                  </td>
                </tr>
              @endforelse
            </tbody>

          </table>
        </div>

      </div>

      @if($suppliers->hasPages())
        <div class="card-footer bg-white border-0 px-4 py-3">
          {{ $suppliers->links() }}
        </div>
      @endif

    </div>

    <div class="mt-3">
      <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('staff.dashboard') }}"
        class="btn btn-outline-secondary btn-sm">
        ← Back to Dashboard
      </a>
    </div>

  </div>

@endsection