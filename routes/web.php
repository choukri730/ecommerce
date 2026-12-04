<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Accueil (temporaire : redirige vers les produits, on fera une vraie page après)
Route::get('/', fn () => redirect()->route('products.index'))->name('home');

// Catégories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}/products', [ProductController::class, 'byCategory'])->name('categories.products');

// Produits (index, create, store, show, edit, update, destroy)
Route::resource('products', ProductController::class);

// Panier
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
