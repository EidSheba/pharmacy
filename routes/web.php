<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SocialAuthController;

// Google OAuth
Route::get('/auth/google',          [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Front-end Routes
Route::get('/', fn() => view('home'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/products', fn() => view('products'))->name('products');
Route::get('/products/{id}', fn($id) => view('product-detail', ['id' => (int)$id]))->name('product.show');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::get('/wishlist', fn() => view('wishlist'))->name('wishlist');
Route::get('/cart', fn() => view('cart'))->name('cart');
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/register', fn() => view('auth.register'))->name('register');
Route::get('/account', fn() => view('account'))->name('account');
Route::get('/orders', fn() => view('orders'))->name('orders');

// Admin Dashboard (auth handled by JS)
Route::get('/admin', fn() => view('admin.dashboard'))->name('admin.dashboard');
Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard.full');

// Admin Product Management
Route::get('/admin/products', fn() => view('admin.products'))->name('admin.products');
Route::get('/admin/coupons',  fn() => view('admin.coupons'))->name('admin.coupons');
Route::get('/admin/slider',   fn() => view('admin.slider'))->name('admin.slider');
Route::get('/admin/products/create', fn() => view('admin.product-form'))->name('admin.products.create');
Route::get('/admin/products/{id}/edit', fn($id) => view('admin.product-form', ['id' => $id]))->name('admin.products.edit');
Route::post('/admin/products/store', [ProductController::class, 'store'])->name('admin.products.store');
Route::put('/admin/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.delete');
