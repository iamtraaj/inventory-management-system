@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Product</h2>
        <p class="text-muted mb-0">Update the details for {{ $product->name }}.</p>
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

            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-semibold">Product Name *</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $product->name) }}"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">SKU *</label>
                        <input
                            type="text"
                            name="sku"
                            class="form-control @error('sku') is-invalid @enderror"
                            value="{{ old('sku', $product->sku) }}"
                            required
                        >
                        @error('sku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Category *</label>
                        <select
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                                >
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
                        <input
                            type="number"
                            name="cost_price"
                            class="form-control @error('cost_price') is-invalid @enderror"
                            value="{{ old('cost_price', $product->cost_price) }}"
                            min="0"
                            step="0.01"
                            required
                        >
                        @error('cost_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Sale Price (₹) *</label>
                        <input
                            type="number"
                            name="sale_price"
                            class="form-control @error('sale_price') is-invalid @enderror"
                            value="{{ old('sale_price', $product->sale_price) }}"
                            min="0"
                            step="0.01"
                            required
                        >
                        @error('sale_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Reorder Level *</label>
                        <input
                            type="number"
                            name="reorder_level"
                            class="form-control @error('reorder_level') is-invalid @enderror"
                            value="{{ old('reorder_level', $product->reorder_level) }}"
                            min="0"
                            step="1"
                            required
                        >
                        @error('reorder_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Current Stock</label>
                        <input
                            type="number"
                            class="form-control bg-light"
                            value="{{ $product->stock_qty }}"
                            disabled
                        >
                        <small class="text-muted">
                            Stock is read-only. Use Purchases and Sales to change stock.
                        </small>
                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Update Product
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