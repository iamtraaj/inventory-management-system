@extends('layouts.app')

@section('title', 'Products')

@section('content')
  <div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <h2 class="mb-1 fw-bold">Product Management</h2>
        <p class="text-muted mb-0">View and manage inventory products.</p>
      </div>

      @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary">
          <i class="bi bi-plus-lg"></i> Add Product
        </a>
      @endif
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

    <div class="card mb-4">
      <div class="card-body">
        <form action="{{ route('products.index') }}" method="GET">
          <div class="row g-3 align-items-end">

            <div class="col-12 col-md-5">
              <label class="form-label fw-semibold">Search Products</label>
              <input type="text" name="search" class="form-control" placeholder="Search by product name or SKU"
                value="{{ request('search') }}">
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Category</label>
              <select name="category_id" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary flex-fill">
                Search
              </button>
              <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                Reset
              </a>
            </div>

          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <h5 class="mb-0 fw-semibold">Product List</h5>
          <span class="badge bg-primary">
            {{ $products->total() }} Products
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">#</th>
                <th>Product</th>
                <th>SKU</th>
                <th>Category</th>

                @if(auth()->user()->role === 'admin')
                  <th>Cost Price</th>
                @endif

                <th>Sale Price</th>
                <th>Stock</th>
                <th>Reorder Level</th>
                <th>Status</th>

                @if(auth()->user()->role === 'admin')
                  <th class="text-center">Actions</th>
                @endif
              </tr>
            </thead>

            <tbody>
              @forelse($products as $product)
                <tr>
                  <td class="ps-3">
                    {{ $products->firstItem() + $loop->index }}
                  </td>

                  <td class="fw-semibold">
                    {{ $product->name }}
                  </td>

                  <td>
                    <span class="text-muted">{{ $product->sku }}</span>
                  </td>

                  <td>{{ $product->category->name }}</td>

                  @if(auth()->user()->role === 'admin')
                    <td>
                      ₹{{ number_format((float) $product->cost_price, 2) }}
                    </td>
                  @endif

                  <td class="fw-semibold">
                    ₹{{ number_format((float) $product->sale_price, 2) }}
                  </td>

                  <td>{{ $product->stock_qty }}</td>

                  <td>{{ $product->reorder_level }}</td>

                  <td>
                    @if($product->isLowStock())
                      <span class="badge bg-danger">Low Stock</span>
                    @else
                      <span class="badge bg-success">In Stock</span>
                    @endif
                  </td>

                  @if(auth()->user()->role === 'admin')
                    <td>
                      <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                          Edit
                        </a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this product?')">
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
                  <td colspan="{{ auth()->user()->role === 'admin' ? 10 : 8 }}" class="text-center py-5">
                    <div class="text-muted">
                      <h6 class="fw-semibold">No products found</h6>
                      <p class="mb-0">Try changing your search or category filter.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      @if($products->hasPages())
        <div class="card-footer bg-white">
          {{ $products->links() }}
        </div>
      @endif
    </div>

  </div>
@endsection