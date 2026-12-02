<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

// ... les routes li kaynin déjà (/ w test/...) tbqa kif ma hiya ...

// Catégories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}/products', [ProductController::class, 'byCategory'])->name('categories.products');
// Produits
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
// Panier
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::resource('products', ProductController::class);
Route::resource('products', ProductController::class)->except(['show', 'edit', 'update', 'destroy']);
Route::get('categories/{category}/products', [ProductController::class, 'byCategory'])->name('categories.products');
Route::resource('products', ProductController::class)->parameters([
    'products' => 'product:name'
]);
Route::resource('products', ProductController::class);