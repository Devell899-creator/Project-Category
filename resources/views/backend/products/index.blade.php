@extends('dashboard.app')
@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Products</h5>

      <!-- Add Category Button aligned to the right -->
      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Products</a>
      </div>

      <!-- Gray-lined Table -->
      <h5 class="card-title fw-semibold my-4">Sample Gray-Lined Table</h5>
      <div class="card">
        <div class="card-body p-4">
 
         @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
        
   
          <table class="table table-bordered" style="border-color: #dee2e6;">
          
            <thead class="table-light">
              <tr>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Image</th>
                <th scope="col">Unit</th>
                <th scope="col">Price</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
                     @forelse ($product as $product)
              <tr>
                <td>{{ $product->title }}</td>
                <td>{{ $product->description }}</td>
                  <td>
                    @if($product->image)
                      <img src="{{ asset('storage/' . $product->image) }}" alt="image" style="width: 100px;">
                    @endif
                  </td>
                  <td>{{ $product->unit }}</td>
                  <td>{{ $product->price }}</td>

  <td>
   <a href="{{ route('products.edit', $product->id ) }}" class="btn btn-sm btn-primary text-light fw-medium">Update</a>

   <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display:inline-block;">
    @csrf
    <button type="submit" class="btn btn-sm btn-danger text-light fw-medium"
        onclick="return confirm('Are you sure you want to delete this banner?')">
        Delete
    </button>
</form>
</td>
              </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center">No products found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
