@extends('layouts.app')

@section('content')
  <div class="container-fluid py-2">

    {{-- Page heading --}}
    <div class="mb-4 text-center">
      <h2 class="fw-bold mb-1">Add Staff Account</h2>
      <p class="text-muted mb-0">Create a new staff login account.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-12 col-lg-8 col-xl-7">

        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white border-0 px-4 py-3">
            <h5 class="fw-bold mb-1">Account Details</h5>
            <small class="text-muted">Update the selected staff member's information.</small>
          </div>

          <div class="card-body p-4">

            <form action="{{ route('users.update', $user) }}" method="POST">
              @csrf
              @method('PUT')

              {{-- Full name --}}
              <div class="mb-3">
                <label for="name" class="form-label fw-semibold">
                  Full Name <span class="text-danger">*</span>
                </label>

                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                  value="{{ old('name', $user->name) }}" required>

                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Email --}}
              <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                  Email Address <span class="text-danger">*</span>
                </label>

                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email', $user->email) }}" required>

                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <hr class="my-4">

              <p class="fw-semibold mb-1">Change Password</p>

              <p class="text-muted small mb-3">
                Leave both password fields blank if you do not want to change the existing password.
              </p>

              {{-- New password --}}
              <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                  New Password
                </label>

                <input type="password" id="password" name="password"
                  class="form-control @error('password') is-invalid @enderror" placeholder="Enter new password">

                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Confirm password --}}
              <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">
                  Confirm New Password
                </label>

                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                  placeholder="Re-enter new password">
              </div>

              {{-- Buttons --}}
              <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">
                  Save Changes
                </button>

                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                  Cancel
                </a>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>

  </div>
@endsection

@push('styles')
  <style>
    .form-control {
      min-height: 43px;
    }
  </style>
@endpush