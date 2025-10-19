@extends("dashboard.app")
@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add Product</h5>
      
      <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @csrf
        <!-- Title -->
        <div class="mb-3">
          <label for="Title" class="form-label">Title</label>
          <input type="text" name="Title" class="form-control"  value="{{ old('title', $product->title) }}" required>
        </div>
 
        <!-- Description -->
        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

         <!-- Image -->
        <div class="mb-3">
          <label for="image" class="form-label">Image</label>
          <input type="file" name="image" class="form-control" id="Image" accept="image/*" required>
        </div>

        <!-- Unit -->
        <div class="mb-3">
          <label for="unit" class="form-label">Unit</label>
          <input type="text" name="unit" class="form-control" value="{{ old('unit', $product->unit) }}">
        </div>

        <!-- Price -->
        <div class="mb-3">
          <label for="price" class="form-label">Price</label>
          <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
      </form>

      <hr class="my-4">

      <h5 class="card-title fw-semibold mb-3">All Products</h5>

    </div>
  </div>
</div>
@endsection
