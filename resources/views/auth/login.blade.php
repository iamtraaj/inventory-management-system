<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Inventory Management System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      background: #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: Arial, sans-serif;
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      padding: 35px;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .login-title {
      font-weight: 700;
      color: #1e293b;
    }

    .form-control {
      padding: 11px;
    }

    .btn-login {
      padding: 11px;
      font-weight: 600;
    }
  </style>
</head>

<body>

  <div class="login-card">

    <div class="text-center mb-4">
      <h3 class="login-title">Inventory Management</h3>
      <p class="text-muted mb-0">Sign in to your account</p>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>

        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
          value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>

        <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password"
          required>
      </div>

      <button type="submit" class="btn btn-primary btn-login w-100">
        Sign In
      </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
      Inventory and Sales Management System
    </p>

  </div>

</body>

</html>