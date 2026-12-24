@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="mb-4">
      <h2 class="fw-bold">Edit Staff Account</h2>
      <p class="text-muted">Update staff account details.</p>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form action="{{ route('users.update', $user) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            @error('name')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            @error('email')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <hr>

          <p class="text-muted small">
            Leave the password fields blank if you do not want to change the password.
          </p>

          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control">
            @error('password')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control">
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              Save Changes
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-secondary">
              Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection