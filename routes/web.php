<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductController;

Route::get("/", [HomeController::class, "index"])->name("index");

Route::get("/dashboard", [DashboardController::class, "index"])->name("index");

Route::get('categories', [CategoriesController::class, 'index'])->name('categories.index');

Route::post("/categories/store", [CategoriesController::class, "store"])->name("categories.store");

Route::get("/categories/create", [CategoriesController::class, "create"])->name("categories.create");

Route::get('/categories/edit/{id}', [CategoriesController::class, 'edit'])->name('categories.edit');

Route::post('/categories/update/{id}', [CategoriesController::class, 'update'])->name('categories.update');

Route::post('/categories/delete/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::post("/products/store", [ProductController::class, "store"])->name("products.store");

Route::get("/products/create", [ProductController::class, "create"])->name("products.create");

Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');

Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');

Route::post('/products/delete/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
