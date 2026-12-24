<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products - Inventory Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="/dashboard">Inventory Management</a>
      <div class="navbar-nav ms-auto">
        @if(auth()->user()->role === 'admin')
          <a class="nav-link" href="/dashboard">Dashboard</a>
        @else
          <a class="nav-link" href="/staff/dashboard">Dashboard</a>
        @endif
        <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
        <a class="nav-link" href="{{ route('suppliers.index') }}">Suppliers</a>
        <a class="nav-link active" href="{{ route('products.index') }}">Products</a>

        <form action="{{ route('logout') }}" method="POST" class="d-flex ms-lg-3">
          @csrf
          <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="mb-1">Product Management</h2>
        <p class="text-muted mb-0">View and manage inventory products.</p>
      </div>

      @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary">
          + Add Product
        </a>
      @endif
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <form action="{{ route('products.index') }}" method="GET">
          <div class="row g-2">
            <div class="col-md-5">
              <input type="text" name="search" class="form-control" placeholder="Search by product name or SKU"
                value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
              <select name="category_id" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary flex-fill">Search</button>
              <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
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
                  <th>Actions</th>
                @endif
              </tr>
            </thead>

            <tbody>
              @forelse($products as $product)
                <tr>
                  <td>{{ $products->firstItem() + $loop->index }}</td>
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->sku }}</td>
                  <td>{{ $product->category->name }}</td>

                  @if(auth()->user()->role === 'admin')
                    <td>₹{{ number_format((float) $product->cost_price, 2) }}</td>
                  @endif

                  <td>₹{{ number_format((float) $product->sale_price, 2) }}</td>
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
                      <div class="d-flex gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this product?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-danger">
                            Delete
                          </button>
                        </form>
                      </div>
                    </td>
                  @endif
                </tr>
              @empty
                <tr>
                  <td colspan="{{ auth()->user()->role === 'admin' ? 10 : 8 }}" class="text-center text-muted py-4">
                    No products found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $products->links() }}
        </div>
      </div>
    </div>

  </div>

</body>

</html>