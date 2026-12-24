@extends('layouts.app')

@section('content')
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold">Staff Management</h2>
        <p class="text-muted mb-0">Manage staff accounts</p>
      </div>

      <a href="{{ route('users.create') }}" class="btn btn-primary">
        Add Staff
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody>
              @forelse($users as $user)
                <tr>
                  <td>{{ $user->name }}</td>
                  <td>{{ $user->email }}</td>
                  <td>
                    @if($user->is_active)
                      <span class="badge bg-success">Active</span>
                    @else
                      <span class="badge bg-danger">Inactive</span>
                    @endif
                  </td>
                  <td>{{ $user->created_at->format('d M Y') }}</td>
                  <td>
                    <div class="d-flex gap-2">
                      <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">
                        Edit
                      </a>

                      <form action="{{ route('users.toggle-status', $user) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-success' }}"
                          onclick="return confirm('Are you sure you want to change this account status?')">
                          {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    No staff accounts found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $users->links() }}
      </div>
    </div>
  </div>
@endsection