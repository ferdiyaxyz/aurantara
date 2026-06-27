<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParfumController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\KontakController;


// ── AUTH (public) ──────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/login',    [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/admin/tambah', [AuthController::class, 'tambahAdmin']);
    Route::post('/admin/login', [AuthController::class, 'adminLogin']);
});

// ── PUBLIC ─────────────────────────────────────────────────────────────
Route::get('/parfums', [ParfumController::class, 'index']);
Route::get('/parfums/search', [ParfumController::class, 'search']);
Route::get('/parfums/filter/{kategori}', [ParfumController::class, 'filter']);
Route::get('/parfums/bestseller', [ParfumController::class, 'bestSeller']);
Route::get('/parfums/{id}', [ParfumController::class, 'show']);

Route::post('/parfums', [ParfumController::class, 'store']);
Route::put('/parfums/{id}', [ParfumController::class, 'update']);
Route::delete('/parfums/{id}', [ParfumController::class, 'destroy']);

// ── PROTECTED (require login / sanctum) ────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Profile
    Route::get('/profile',  [ProfileController::class, 'profile']);
    Route::put('/profile',  [ProfileController::class, 'updateProfile']);

    // Cart
    Route::get('/cart',           [CartController::class, 'index']);
    Route::post('/cart',          [CartController::class, 'add']);
    Route::delete('/cart/{id}',   [CartController::class, 'remove']);

    // Orders
    Route::get('/orders',       [OrderController::class, 'index']);
    Route::get('/orders/{id}',  [OrderController::class, 'show']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);

    // Wishlist
    Route::get('/wishlist',          [WishlistController::class, 'index']);
    Route::post('/wishlist',         [WishlistController::class, 'store']);
    Route::delete('/wishlist/{id}',  [WishlistController::class, 'destroy']);
});

// Review
Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/reviews/{id}', [ReviewController::class, 'show']);
Route::get('/reviews/parfum/{id}', [ReviewController::class, 'getByParfum']);
Route::get('/parfum/{id}/rating', [ReviewController::class, 'getRating']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

});

// Cart
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'add']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'remove']);
    Route::get('/cart-total', [CartController::class, 'total']);
});

// Orders
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/checkout', [OrderController::class, 'checkout']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancel']);
    Route::get('/admin/orders', [OrderController::class, 'allOrders']);
    Route::put('/admin/orders/{id}/status', [OrderController::class, 'updateStatus']);  
});

// Kontak
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/kontak', [KontakController::class, 'store']);
    Route::get('/kontak-saya', [KontakController::class, 'myMessages']);
    Route::get('/kontak', [KontakController::class, 'index']);

});