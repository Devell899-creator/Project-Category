<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
     public function index(){
      $product = Product::all();

      return view('backend.products.index',compact('product'));
  }

   public function create(){

    return view('backend.products.create');
  }

  public function edit($id){
      $product = Product::findOrFail($id);

      return view('backend.products.edit', compact('product'));
  }

  public function store(Request $request)
  {
   
    $request->validate ([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string|max:255',
        'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        'unit' => 'nullable|string',
        'price' => 'nullable|numeric',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
    }

    Product::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $imagePath,
        'unit' => $request->unit,
        'price' => $request->price,
    ]);

    return redirect()->route('products.create')->with('success', 'Product updated successfully!');
  }

  public function update(Request $request, $id)
  {
    $request->validate ([
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
        'unit' => 'required|string',
        'price' => 'required|string',
    ]);

    $product = Product::findOrFail($id);

     if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
        $product->image = $imagePath;
    }

    $product->title       = $request->title;
    $product->description = $request->description;
    $product->unit        = $request->unit;
    $product->price       = $request->price;
    $product->save();

      return redirect()->route('products.create')->with('success', 'Product updated successfully!');
  }

  public function destroy($id)
  {
    $product = Product::findOrFail($id);
    $product->delete();
    return redirect()->back()->with('success', 'Product deleted successfully!');
  }
}
