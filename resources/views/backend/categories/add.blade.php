@extends("dashboard.app")
@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add Category</h5>
      
      <form action="{{ route('categories.create') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Category Name -->
        <div class="mb-3">
          <label for="category_name" class="form-label">Category Name</label>
          <input type="text" name="name" class="form-control" id="category_name" required>
        </div>

        <!-- Category Image -->
        <div class="mb-3">
          <label for="category_image" class="form-label">Category Image</label>
          <input type="file" name="image" class="form-control" id="category_image" accept="image/*" required>
          
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
      </form>

      <hr class="my-4">

      <h5 class="card-title fw-semibold mb-3">All Categories</h5>

    </div>
  </div>
</div>
@endsection
