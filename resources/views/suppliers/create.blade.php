<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Supplier - Inventory Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}">
        Inventory Management System
      </a>
      <span class="text-white">{{ auth()->user()->name }} (Admin)</span>
    </div>
  </nav>

  <div class="container py-5">

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Add New Supplier</h4>
      </div>

      <div class="card-body">

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('suppliers.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="name" class="form-label">Supplier Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
              placeholder="Enter supplier name" required>
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}"
              placeholder="Enter phone number">
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
              placeholder="Enter email address">
          </div>

          <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea id="address" name="address" class="form-control" rows="4"
              placeholder="Enter supplier address">{{ old('address') }}</textarea>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              Save Supplier
            </button>

            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
              Cancel
            </a>
          </div>

        </form>

      </div>
    </div>

  </div>

</body>

</html>