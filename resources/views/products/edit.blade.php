<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Product - Inventory Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('products.index') }}">Inventory Management</a>
      <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-sm">Back to Products</a>
    </div>
  </nav>

  <div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width: 750px;">
      <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Product</h4>
      </div>

      <div class="card-body p-4">

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('products.update', $product) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Product Name *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">SKU *</label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Category *</label>
            <select name="category_id" class="form-select" required>
              <option value="">Select Category</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Cost Price (₹) *</label>
              <input type="number" name="cost_price" class="form-control"
                value="{{ old('cost_price', $product->cost_price) }}" min="0" step="0.01" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Sale Price (₹) *</label>
              <input type="number" name="sale_price" class="form-control"
                value="{{ old('sale_price', $product->sale_price) }}" min="0" step="0.01" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Reorder Level *</label>
            <input type="number" name="reorder_level" class="form-control"
              value="{{ old('reorder_level', $product->reorder_level) }}" min="0" step="1" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Current Stock</label>
            <input type="number" class="form-control" value="{{ $product->stock_qty }}" disabled>
            <small class="text-muted">
              Stock is read-only. Use Purchases and Sales to change stock.
            </small>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
          </div>

        </form>
      </div>
    </div>
  </div>

</body>

</html>