<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Inventory Management')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f1f5f9;
      font-family: Arial, sans-serif;
    }

    .navbar {
      background: #1e293b;
    }

    .navbar-brand,
    .navbar-text {
      color: #ffffff !important;
    }

    .dashboard-card,
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
    }
  </style>

  @stack('styles')
</head>

<body>

  <nav class="navbar navbar-expand-lg">
    <div class="container">

      <a class="navbar-brand fw-bold"
        href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('staff.dashboard') }}">
        Inventory Management
      </a>

      <div class="d-flex align-items-center gap-3 flex-wrap">

        <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-sm">
          Categories
        </a>

        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-light btn-sm">
          Suppliers
        </a>

        <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-sm">
          Products
        </a>

        @if(auth()->user()->role === 'admin')
          <a href="{{ route('purchases.index') }}" class="btn btn-outline-light btn-sm">
            Purchases
          </a>

          <a href="{{ route('users.index') }}" class="btn btn-outline-light btn-sm">
            Staff Management
          </a>

          <a href="{{ route('reports.sales') }}" class="btn btn-outline-light btn-sm">
            Sales Report
          </a>

          <a href="{{ route('reports.inventory') }}" class="btn btn-outline-light btn-sm">
            Inventory Report
          </a>
        @endif

        <a href="{{ route('sales.index') }}" class="btn btn-outline-light btn-sm">
          Sales
        </a>

        <span class="navbar-text">
          {{ auth()->user()->name }}
          ({{ ucfirst(auth()->user()->role) }})
        </span>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-sm">
            Logout
          </button>
        </form>

      </div>
    </div>
  </nav>

  <main class="container py-5">

    @yield('content')

  </main>

  @stack('scripts')

</body>

</html>
```