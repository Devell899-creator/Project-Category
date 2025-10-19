<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoryModel;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(){
       $categories = CategoryModel::all();
       $product = Product::all();
       return view('frontend.index', compact('categories', 'product'));
    }
}