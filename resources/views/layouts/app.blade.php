<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title', 'Inventory Management')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --app-bg: #f4f6f9;
      --app-primary: #1e293b;
      --app-primary-light: #334155;
      --app-text: #1f2937;
      --app-muted: #64748b;
      --app-border: #e2e8f0;
    }

    body {
      min-height: 100vh;
      background: var(--app-bg);
      color: var(--app-text);
      font-family: Arial, Helvetica, sans-serif;
      font-size: 14px;
    }

    /* Navigation */

    .app-navbar {
      background: var(--app-primary);
      padding: 10px 0;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.12);
    }

    .app-navbar .container-fluid {
      padding-left: 24px;
      padding-right: 24px;
    }

    .app-navbar .navbar-brand {
      color: #fff;
      font-size: 19px;
      font-weight: 700;
      letter-spacing: 0.1px;
      white-space: nowrap;
      margin-right: 16px;
    }

    .app-navbar .navbar-brand:hover {
      color: #cbd5e1;
    }

    .app-navbar .navbar-toggler {
      border-color: rgba(255, 255, 255, 0.35);
    }

    .app-navbar .navbar-toggler:focus {
      box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.15);
    }

    .app-navbar .navbar-toggler-icon {
      filter: invert(1);
    }

    .app-navbar .navbar-nav {
      gap: 0;
      flex-wrap: nowrap;
    }

    .app-nav-link {
      color: #e2e8f0;
      text-decoration: none;
      padding: 8px 6px;
      border-radius: 6px;
      display: block;
      white-space: nowrap;
      font-size: 12px;
      transition: background 0.2s ease, color 0.2s ease;
    }

    .app-nav-link:hover {
      color: #fff;
      background: var(--app-primary-light);
    }

    .app-user-section {
      flex-shrink: 0;
      margin-left: 8px;
    }

    .app-user-info {
      color: #cbd5e1;
      font-size: 12px;
      white-space: nowrap;
    }

    .app-role {
      color: #fff;
      background: #475569;
      padding: 3px 8px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
    }

    .app-user-section .btn {
      white-space: nowrap;
      padding: 6px 10px;
    }

    /* Main content */

    .app-main {
      padding-top: 32px;
      padding-bottom: 40px;
      min-height: calc(100vh - 65px);
    }

    /* Cards */

    .card,
    .dashboard-card {
      border: 1px solid rgba(226, 232, 240, 0.8);
      border-radius: 12px;
      box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .card-header {
      background: #fff;
      border-bottom: 1px solid var(--app-border);
      font-weight: 600;
    }

    /* Forms and controls */

    .form-control,
    .form-select {
      border-color: #cbd5e1;
      border-radius: 7px;
      min-height: 38px;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #64748b;
      box-shadow: 0 0 0 0.2rem rgba(100, 116, 139, 0.12);
    }

    .btn {
      border-radius: 7px;
      font-weight: 500;
    }

    /* Tables */

    .table {
      vertical-align: middle;
    }

    .table thead th {
      background: #f8fafc;
      color: #475569;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      white-space: nowrap;
    }

    .table td {
      color: #334155;
    }

    /* Alerts */

    .alert {
      border: none;
      border-radius: 9px;
    }

    /* Responsive navigation */

    @media (max-width: 1199.98px) and (min-width: 992px) {
      .app-navbar .container-fluid {
        padding-left: 12px;
        padding-right: 12px;
      }

      .app-navbar .navbar-brand {
        font-size: 17px;
        margin-right: 8px;
      }

      .app-nav-link {
        padding-left: 4px;
        padding-right: 4px;
        font-size: 11px;
      }

      .app-user-info {
        font-size: 11px;
      }

      .app-user-section {
        margin-left: 4px;
        gap: 8px !important;
      }
    }

    @media (max-width: 991.98px) {
      .app-navbar .navbar-collapse {
        padding-top: 15px;
      }

      .app-navbar .navbar-nav {
        gap: 4px;
        flex-wrap: wrap;
      }

      .app-nav-link {
        display: block;
        padding: 9px 10px;
        font-size: 14px;
      }

      .app-user-section {
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        margin: 12px 0 0;
        padding-top: 14px;
        align-items: flex-start !important;
      }

      .app-main {
        padding-top: 24px;
      }
    }

    @media (max-width: 575.98px) {
      body {
        font-size: 13px;
      }

      .app-navbar .container-fluid {
        padding-left: 16px;
        padding-right: 16px;
      }

      .app-navbar .navbar-brand {
        font-size: 17px;
      }

      .app-main {
        padding-top: 18px;
        padding-bottom: 24px;
      }

      .table-responsive {
        border-radius: 8px;
      }
    }

    @stack('styles')
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg app-navbar">
    <div class="container-fluid">

      <a class="navbar-brand"
        href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('staff.dashboard') }}">
        Inventory Management
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNavbar"
        aria-controls="appNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="appNavbar">

        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

          <li class="nav-item">
            <a href="{{ route('categories.index') }}" class="app-nav-link">Categories</a>
          </li>

          <li class="nav-item">
            <a href="{{ route('suppliers.index') }}" class="app-nav-link">Suppliers</a>
          </li>

          <li class="nav-item">
            <a href="{{ route('products.index') }}" class="app-nav-link">Products</a>
          </li>

          @if(auth()->user()->role === 'admin')

            <li class="nav-item">
              <a href="{{ route('purchases.index') }}" class="app-nav-link">Purchases</a>
            </li>

            <li class="nav-item">
              <a href="{{ route('users.index') }}" class="app-nav-link">Staff Management</a>
            </li>

            <li class="nav-item">
              <a href="{{ route('reports.sales') }}" class="app-nav-link">Sales Report</a>
            </li>

            <li class="nav-item">
              <a href="{{ route('reports.inventory') }}" class="app-nav-link">Inventory Report</a>
            </li>

          @endif

          <li class="nav-item">
            <a href="{{ route('sales.index') }}" class="app-nav-link">Sales</a>
          </li>

        </ul>

        <div class="d-flex align-items-lg-center gap-3 flex-column flex-lg-row app-user-section">

          <div class="app-user-info">
            {{ auth()->user()->name }}
            <span class="app-role">{{ ucfirst(auth()->user()->role) }}</span>
          </div>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
          </form>

        </div>

      </div>
    </div>
  </nav>

  <main class="container app-main">
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  @stack('scripts')

</body>

</html>