@extends("dashboard.app")
@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add Product</h5>
      
      <form action="{{ route('products.create') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Title -->
        <div class="mb-3">
          <label for="Title" class="form-label">Title</label>
          <input type="text" name="Title" class="form-control" id="Title" required>
        </div>
 
        <!-- Description -->
        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" class="form-control" id="description"></textarea>
        </div>

         <!-- Image -->
        <div class="mb-3">
          <label for="image" class="form-label">Image</label>
          <input type="file" name="image" class="form-control" id="Image" accept="image/*" required>
        </div>

        <!-- Unit -->
        <div class="mb-3">
          <label for="unit" class="form-label">Unit</label>
          <input type="text" name="unit" class="form-control" id="Unit">
        </div>

        <!-- Price -->
        <div class="mb-3">
          <label for="price" class="form-label">Price</label>
          <input type="number" name="price" class="form-control" id="Price" step="0.01">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
      </form>

      <hr class="my-4">

      <h5 class="card-title fw-semibold mb-3">All Products</h5>

    </div>
  </div>
</div>
@endsection
