<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Inventory Management System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      margin: 0;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #e2e8f0, #f8fafc);
      font-family: Arial, sans-serif;
    }

    .login-card {
      width: 100%;
      max-width: 440px;
      padding: 40px;
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 12px 35px rgba(15, 23, 42, 0.10);
    }

    .login-icon {
      width: 64px;
      height: 64px;
      margin: 0 auto 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 16px;
      background: #eff6ff;
      color: #2563eb;
      font-size: 28px;
      font-weight: bold;
    }

    .login-title {
      font-size: 25px;
      font-weight: 700;
      color: #172554;
      margin-bottom: 8px;
    }

    .login-subtitle {
      color: #64748b;
      font-size: 14px;
    }

    .form-label {
      color: #334155;
      font-weight: 600;
      font-size: 14px;
      margin-bottom: 8px;
    }

    .form-control {
      min-height: 46px;
      padding: 11px 13px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
    }

    .form-control:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .btn-login {
      min-height: 47px;
      font-weight: 600;
      border-radius: 8px;
      background: #1e40af;
      border-color: #1e40af;
    }

    .btn-login:hover {
      background: #1e3a8a;
      border-color: #1e3a8a;
    }

    .login-footer {
      border-top: 1px solid #e2e8f0;
      padding-top: 18px;
      color: #64748b;
      font-size: 12px;
    }

    @media (max-width: 480px) {
      .login-card {
        padding: 28px 22px;
      }

      .login-title {
        font-size: 22px;
      }
    }
  </style>
</head>

<body>

  <div class="login-card">

    <div class="text-center mb-4">

      <div class="login-icon">
        IMS
      </div>

      <h3 class="login-title">Inventory Management</h3>

      <p class="login-subtitle mb-0">
        Sign in to access your account
      </p>

    </div>

    {{-- Validation messages --}}
    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    {{-- Login form --}}
    <form method="POST" action="{{ route('login.submit') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">
          Email Address
        </label>

        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
          value="{{ old('email') }}" placeholder="Enter your email" autocomplete="username" required autofocus>

        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-4">
        <label for="password" class="form-label">
          Password
        </label>

        <input type="password" name="password" id="password"
          class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password"
          autocomplete="current-password" required>

        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary btn-login w-100">
        Sign In
      </button>

    </form>

    <div class="login-footer text-center mt-4">
      Inventory and Sales Management System
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>