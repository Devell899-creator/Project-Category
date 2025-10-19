<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoryModel;
class CategoriesController extends Controller
{
  
  
  public function index(){
      $categories = CategoryModel::all();
      return view('backend.categories.index', compact('categories'));
  }
  
  public function create()
{
    return view('backend.categories.create');
}

 
    public function edit($id){
      $category = CategoryModel::findOrFail($id);
      return view('backend.categories.edit', compact('category'));
    }

 public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpg,jpeg,png,gif'
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
    }

    // Save to DB
    CategoryModel::create([
        'name' => $request->name,
        'image' => $imagePath,
    ]);

         return redirect()->back()->with('success', 'Category added successfully!');
      }

  public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
    ]);

    $category = CategoryModel::findOrFail($id);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
        $category->image = $imagePath;
    }

    $category->name = $request->name;
    $category->save();

    return redirect()->route('categories.create')->with('success', 'Category updated successfully!');
}

public function destroy($id)
{
    $category = CategoryModel::findOrFail($id);
    $category->delete();
    return redirect()->back()->with('success', 'Category deleted successfully!');
}

}
