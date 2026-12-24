<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Categories - Inventory Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand"
        href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('staff.dashboard') }}">
        Inventory Management System
      </a>

      <div class="d-flex align-items-center gap-3">
        <span class="text-white">
          {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
        </span>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-sm">
            Logout
          </button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2>Category Management</h2>
        <p class="text-muted mb-0">View and manage product categories.</p>
      </div>

      @if(auth()->user()->role === 'admin')
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
          Add Category
        </a>
      @endif
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('categories.index') }}" method="GET" class="mb-4">
      <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search categories..."
          value="{{ request('search') }}">
        <button class="btn btn-dark" type="submit">Search</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    <div class="card shadow-sm">
      <div class="card-body">

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Category Name</th>
                <th>Description</th>
                @if(auth()->user()->role === 'admin')
                  <th width="180">Actions</th>
                @endif
              </tr>
            </thead>

            <tbody>
              @forelse($categories as $category)
                <tr>
                  <td>{{ $categories->firstItem() + $loop->index }}</td>
                  <td>{{ $category->name }}</td>
                  <td>{{ $category->description ?? '—' }}</td>

                  @if(auth()->user()->role === 'admin')
                    <td>
                      <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">
                        Edit
                      </a>

                      <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete this category?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">
                          Delete
                        </button>
                      </form>
                    </td>
                  @endif
                </tr>
              @empty
                <tr>
                  <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}" class="text-center text-muted py-4">
                    No categories found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $categories->links() }}

      </div>
    </div>

    <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('staff.dashboard') }}"
      class="btn btn-secondary mt-3">
      Back to Dashboard
    </a>

  </div>

</body>

</html>