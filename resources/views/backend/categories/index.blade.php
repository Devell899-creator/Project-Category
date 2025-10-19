@extends('dashboard.app')
@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Categories</h5>

      <!-- Add Category Button aligned to the right -->
      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Add Category</a>
      </div>

      <!-- Gray-lined Table -->
      <h5 class="card-title fw-semibold my-4">Sample Gray-Lined Table</h5>
      <div class="card">
        <div class="card-body p-4">
 
         
        
   
          <table class="table table-bordered" style="border-color: #dee2e6;">
          
            <thead class="table-light">
              <tr>
                <th scope="col">Name</th>
                <th scope="col">Image</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
                     @foreach ($categories as $category)
              <tr>
                <td>{{ $category->name }}</td>
                <td><img src="{{ asset('storage/'. $category->image) }}" alt="image" style="width: 100px"></td>
   <td>


   <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display:inline-block;">
    @csrf
    <button type="submit" class="btn btn-sm btn-danger text-light fw-medium"
        onclick="return confirm('Are you sure you want to delete this banner?')">
        Delete
    </button>
</form>
  <a href="{{ route('categories.edit', $category->id ) }}" class="btn btn-sm btn-primary text-light fw-medium">Update</a>

</td>
              </tr>
            </tbody>
                @endforeach
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
