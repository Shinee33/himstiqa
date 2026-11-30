<?php

use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// ── Public Storefront ───────────────────────────────────────────────────
Route::get('/', [StorefrontController::class, 'index'])->name('storefront.index');
Route::get('/produk/{product:slug}', [StorefrontController::class, 'show'])->name('storefront.show');

// ── Customer Auth ───────────────────────────────────────────────────────
Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [CustomerAuthController::class, 'login'])->name('login.attempt');
Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [CustomerAuthController::class, 'register'])->name('register.store');
Route::post('/keluar', [CustomerAuthController::class, 'logout'])->name('logout');

// ── Cart (open to all, merge on login) ─────────────────────────────────
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/ubah', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{productId}', [CartController::class, 'remove'])->name('cart.remove');

// ── Checkout (login required inside controller) ─────────────────────────
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout', [CartController::class, 'placeOrder'])->name('checkout.store');
Route::get('/pesanan/{order:order_number}', [CartController::class, 'orderSuccess'])->name('order.success');

// ── My Orders (login required) ──────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/pesanan-saya', [CartController::class, 'myOrders'])->name('orders.my');
});

// ── Separated Admin Panel (/adminajakayaknya) ───────────────────────────
require __DIR__.'/admin.php';
