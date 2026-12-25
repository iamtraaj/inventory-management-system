@extends('layouts.app')

@section('title', 'Categories - Inventory Management')

@section('content')

  <div class="container-fluid px-0">

    {{-- Page Heading --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">

      <div>
        <h2 class="fw-bold mb-1">Category Management</h2>
        <p class="text-muted mb-0">
          View and manage product categories.
        </p>
      </div>

      @if(auth()->user()->role === 'admin')
        <a href="{{ route('categories.create') }}" class="btn btn-primary mt-3 mt-md-0">
          + Add Category
        </a>
      @endif

    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    {{-- Search --}}
    <div class="card dashboard-card mb-4">
      <div class="card-body p-3">

        <form action="{{ route('categories.index') }}" method="GET">

          <div class="row g-2">

            <div class="col-12 col-md">
              <input type="text" name="search" class="form-control" placeholder="Search categories by name..."
                value="{{ request('search') }}">
            </div>

            <div class="col-6 col-md-auto">
              <button type="submit" class="btn btn-dark w-100">
                Search
              </button>
            </div>

            <div class="col-6 col-md-auto">
              <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary w-100">
                Reset
              </a>
            </div>

          </div>

        </form>

      </div>
    </div>

    {{-- Categories Table --}}
    <div class="card dashboard-card">

      <div class="card-header bg-white py-3 px-4">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="fw-bold mb-0">Categories</h5>

          <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $categories->total() }} Records
          </span>
        </div>
      </div>

      <div class="card-body p-0">

        <div class="table-responsive">

          <table class="table table-hover align-middle mb-0">

            <thead>
              <tr>
                <th class="ps-4">#</th>
                <th>Category Name</th>
                <th>Description</th>

                @if(auth()->user()->role === 'admin')
                  <th class="pe-4" style="min-width: 150px;">Actions</th>
                @endif
              </tr>
            </thead>

            <tbody>

              @forelse($categories as $category)

                <tr>

                  <td class="ps-4 text-muted">
                    {{ $categories->firstItem() + $loop->index }}
                  </td>

                  <td>
                    <span class="fw-semibold">
                      {{ $category->name }}
                    </span>
                  </td>

                  <td class="text-muted">
                    {{ $category->description ?? '—' }}
                  </td>

                  @if(auth()->user()->role === 'admin')

                    <td class="pe-4">

                      <div class="d-flex gap-2">

                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                          Edit
                        </a>

                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                  <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}" class="text-center text-muted py-5">

                    <h6 class="fw-bold">No Categories Found</h6>

                    <p class="mb-0">
                      No categories match your search.
                    </p>

                  </td>
                </tr>

              @endforelse

            </tbody>

          </table>

        </div>

      </div>

      {{-- Pagination --}}
      @if($categories->hasPages())
        <div class="card-footer bg-white border-0 px-4 py-3">
          {{ $categories->links() }}
        </div>
      @endif

    </div>

    {{-- Back to Dashboard --}}
    <div class="mt-3">
      <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('staff.dashboard') }}"
        class="btn btn-outline-secondary btn-sm">
        ← Back to Dashboard
      </a>
    </div>

  </div>

@endsection