@extends('layouts.app')

@section('title', 'Add Category - Inventory Management')

@section('content')

  <div class="container-fluid px-0">

    <div class="mb-4">
      <h2 class="fw-bold mb-1">Add New Category</h2>
      <p class="text-muted mb-0">
        Create a category to organize your inventory products.
      </p>
    </div>

    <div class="card dashboard-card mx-auto" style="max-width: 750px;">

      <div class="card-header bg-white px-4 py-3">
        <h5 class="fw-bold mb-0">Category Information</h5>
      </div>

      <div class="card-body p-4">

        {{-- Validation Errors --}}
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

        <form action="{{ route('categories.store') }}" method="POST">
          @csrf

          {{-- Category Name --}}
          <div class="mb-4">

            <label for="name" class="form-label fw-semibold">
              Category Name <span class="text-danger">*</span>
            </label>

            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
              value="{{ old('name') }}" placeholder="e.g. Electronics" required>

            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
              Enter a unique name for this category.
            </small>

          </div>

          {{-- Description --}}
          <div class="mb-4">

            <label for="description" class="form-label fw-semibold">
              Description
            </label>

            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror"
              rows="4" placeholder="Enter a brief description of this category">{{ old('description') }}</textarea>

            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror

          </div>

          {{-- Form Actions --}}
          <div class="d-flex flex-column flex-sm-row gap-2 pt-2">

            <button type="submit" class="btn btn-primary px-4">
              Save Category
            </button>

            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">
              Cancel
            </a>

          </div>

        </form>

      </div>

    </div>

  </div>

@endsection