@extends('layouts.app')

@section('title', 'Add Supplier - Inventory Management')

@section('content')

  <div class="container-fluid px-0">

    <div class="mb-4">
      <h2 class="fw-bold mb-1">Add New Supplier</h2>
      <p class="text-muted mb-0">
        Register a supplier for purchasing inventory.
      </p>
    </div>

    <div class="card dashboard-card mx-auto" style="max-width: 750px;">

      <div class="card-header bg-white px-4 py-3">
        <h5 class="fw-bold mb-0">Supplier Information</h5>
      </div>

      <div class="card-body p-4">

        @if($errors->any())
          <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>

            <ul class="mb-0 mt-2">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('suppliers.store') }}" method="POST">
          @csrf

          <div class="mb-4">
            <label for="name" class="form-label fw-semibold">
              Supplier Name <span class="text-danger">*</span>
            </label>

            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
              value="{{ old('name') }}" placeholder="Enter supplier name" required>

            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="phone" class="form-label fw-semibold">
              Phone Number
            </label>

            <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
              value="{{ old('phone') }}" placeholder="Enter phone number">

            @error('phone')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="email" class="form-label fw-semibold">
              Email Address
            </label>

            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
              value="{{ old('email') }}" placeholder="Enter email address">

            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="address" class="form-label fw-semibold">
              Address
            </label>

            <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="4"
              placeholder="Enter supplier address">{{ old('address') }}</textarea>

            @error('address')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex flex-column flex-sm-row gap-2 pt-2">

            <button type="submit" class="btn btn-primary px-4">
              Save Supplier
            </button>

            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary px-4">
              Cancel
            </a>

          </div>

        </form>

      </div>
    </div>

  </div>

@endsection