@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
  <div class="container-fluid px-0">

    <div class="mb-4">
      <h2 class="fw-bold mb-1">Add New Product</h2>
      <p class="text-muted mb-0">Enter the product details below.</p>
    </div>

    <div class="card mx-auto" style="max-width: 850px;">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Product Information</h5>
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

        <form action="{{ route('products.store') }}" method="POST">
          @csrf

          <div class="row g-3">

            <div class="col-12">
              <label class="form-label fw-semibold">Product Name *</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">SKU *</label>
              <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror"
                value="{{ old('sku') }}" required>
              <small class="text-muted">SKU must be unique for each product.</small>
              @error('sku')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Category *</label>
              <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>
              @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Cost Price (₹) *</label>
              <input type="number" name="cost_price" class="form-control @error('cost_price') is-invalid @enderror"
                value="{{ old('cost_price') }}" min="0" step="0.01" required>
              @error('cost_price')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Sale Price (₹) *</label>
              <input type="number" name="sale_price" class="form-control @error('sale_price') is-invalid @enderror"
                value="{{ old('sale_price') }}" min="0" step="0.01" required>
              @error('sale_price')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold">Reorder Level *</label>
              <input type="number" name="reorder_level" class="form-control @error('reorder_level') is-invalid @enderror"
                value="{{ old('reorder_level', 5) }}" min="0" step="1" required>
              <small class="text-muted">
                Low-stock warning appears when stock reaches this level or below.
              </small>
              @error('reorder_level')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>

          <div class="alert alert-info mt-4 mb-4">
            <strong>Stock information:</strong>
            Initial stock quantity will be set to 0. Stock can only be changed through purchases and sales.
          </div>

          <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">
              Save Product
            </button>

            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
              Cancel
            </a>
          </div>

        </form>
      </div>
    </div>

  </div>
@endsection