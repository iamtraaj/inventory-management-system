@extends('layouts.app')

@section('content')
  <div class="container-fluid py-2">

    {{-- Page heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <h2 class="fw-bold mb-1">Staff Management</h2>
        <p class="text-muted mb-0">Create, update and manage staff accounts.</p>
      </div>

      <a href="{{ route('users.create') }}" class="btn btn-primary">
        + Add Staff
      </a>
    </div>

    {{-- Success message --}}
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    {{-- Staff table --}}
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0 px-4 py-3">
        <h5 class="fw-bold mb-1">Staff Accounts</h5>
        <small class="text-muted">Manage account details and access status.</small>
      </div>

      <div class="card-body px-4">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Email Address</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody>
              @forelse($users as $user)
                <tr>
                  <td class="fw-semibold">{{ $user->name }}</td>

                  <td>{{ $user->email }}</td>

                  <td>
                    @if($user->is_active)
                      <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        Active
                      </span>
                    @else
                      <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                        Inactive
                      </span>
                    @endif
                  </td>

                  <td>{{ $user->created_at->format('d M Y') }}</td>

                  <td>
                    <div class="d-flex flex-wrap gap-2">
                      <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                        Edit
                      </a>

                      <form action="{{ route('users.toggle-status', $user) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to change this account status?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                          class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                          {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-5">
                    No staff accounts found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $users->links() }}
        </div>
      </div>
    </div>

  </div>
@endsection

@push('styles')
  <style>
    @media (max-width: 575.98px) {
      .card-body {
        padding: 1rem !important;
      }

      table {
        min-width: 700px;
      }
    }
  </style>
@endpush