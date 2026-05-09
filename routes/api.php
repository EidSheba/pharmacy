<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\SliderBannerController;
use App\Http\Controllers\DashboardController;

// ═══════════════════════════════════════════════════
// Public Routes (no auth required)
// ═══════════════════════════════════════════════════
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public product browsing
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/featured', [ProductController::class, 'featured']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::get('/products/{productId}/reviews', [ReviewController::class, 'show']);
Route::get('/reviews/top-rated', [ReviewController::class, 'topRated']);
Route::get('/slider-banners', [SliderBannerController::class, 'index']);
Route::post('/coupons/validate', [CouponController::class, 'validate']);

// Public settings
Route::get('/settings/contact/get', [SettingController::class, 'getContact']);
Route::get('/settings/offers/get', [SettingController::class, 'getOffers']);
Route::get('/settings', [SettingController::class, 'index']);

// ═══════════════════════════════════════════════════
// Protected Routes (need Token)
// ═══════════════════════════════════════════════════
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

    // Admin Product Management
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    // Admin Image Management
    Route::post('/products/{productId}/images', [ProductImageController::class, 'store']);
    Route::put('/product-images/{id}', [ProductImageController::class, 'update']);
    Route::delete('/product-images/{id}', [ProductImageController::class, 'destroy']);
    Route::delete('/products/{productId}/images', [ProductImageController::class, 'deleteAll']);

    // Admin Category Management
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    // Cart (user)
    Route::get('/cart', [CartController::class, 'index']);
    Route::get('/cart/count', [CartController::class, 'count']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'remove']);
    Route::delete('/cart/clear/all', [CartController::class, 'clear']);

    // Wishlist (user)
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::get('/wishlist/count', [WishlistController::class, 'count']);
    Route::get('/wishlist/check/{productId}', [WishlistController::class, 'check']);
    Route::post('/wishlist/add', [WishlistController::class, 'add']);
    Route::delete('/wishlist/{id}', [WishlistController::class, 'remove']);
    Route::delete('/wishlist/clear/all', [WishlistController::class, 'clear']);

    // Orders
    Route::get('/orders', [OrderController::class, 'myOrders']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::get('/admin/orders', [OrderController::class, 'allOrders']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews/{id}/approve', [ReviewController::class, 'approve']);
    Route::post('/reviews/{id}/reject', [ReviewController::class, 'reject']);

    // Coupons (admin)
    Route::get('/coupons', [CouponController::class, 'index']);
    Route::post('/coupons', [CouponController::class, 'store']);
    Route::put('/coupons/{id}', [CouponController::class, 'update']);
    Route::delete('/coupons/{id}', [CouponController::class, 'destroy']);

    // Settings (admin)
    Route::get('/settings/{key}', [SettingController::class, 'show']);
    Route::put('/settings/{key}', [SettingController::class, 'update']);
    Route::put('/settings/contact/update', [SettingController::class, 'updateContact']);
    Route::put('/settings/offers/update', [SettingController::class, 'updateOffers']);

    // Slider Banners (admin)
    Route::get('/slider-banners/all', [SliderBannerController::class, 'all']);
    Route::post('/slider-banners', [SliderBannerController::class, 'store']);
    Route::post('/slider-banners/{id}', [SliderBannerController::class, 'update']); // POST for file upload
    Route::delete('/slider-banners/{id}', [SliderBannerController::class, 'destroy']);

    // Dashboard (admin)
    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
    Route::get('/dashboard/sales', [DashboardController::class, 'sales']);
    Route::get('/dashboard/top-products', [DashboardController::class, 'topProducts']);
    Route::get('/dashboard/category-stats', [DashboardController::class, 'categoryStats']);
    Route::get('/dashboard/order-status', [DashboardController::class, 'orderStatus']);
    Route::get('/dashboard/inventory', [DashboardController::class, 'inventory']);
    Route::get('/dashboard/top-customers', [DashboardController::class, 'topCustomers']);
    Route::get('/dashboard/report', [DashboardController::class, 'report']);
    Route::get('/dashboard/export', [DashboardController::class, 'exportReport']);
});
