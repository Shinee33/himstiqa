<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PreOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfitCalculatorController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('adminajakayaknya')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Products + PO fields
        Route::delete('produk/hapus-massal', [ProductController::class, 'bulkDestroy'])->name('products.bulk-destroy');
        Route::resource('produk', ProductController::class)
            ->parameters(['produk' => 'product'])
            ->names('products')
            ->except(['show']);

        // Jenis Baju (Categories)
        Route::resource('jenis-baju', CategoryController::class)
            ->parameters(['jenis-baju' => 'category'])
            ->names('categories')
            ->except(['show']);

        // Pre-Order Management
        Route::get('/pre-order', [PreOrderController::class, 'index'])->name('preorder.index');

        // Hero Slides (Promosi / Banner / Video)
        Route::resource('hero-slide', HeroSlideController::class)
            ->parameters(['hero-slide' => 'heroSlide'])
            ->names('hero-slides')
            ->except(['show']);

        // Orders
        Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

        // Profit / Price Calculator
        Route::get('/kalkulator', [ProfitCalculatorController::class, 'index'])->name('profit.index');
        Route::get('/kalkulator/baru', [ProfitCalculatorController::class, 'create'])->name('profit.create');
        Route::post('/kalkulator', [ProfitCalculatorController::class, 'store'])->name('profit.store');
        Route::get('/kalkulator/{profitCalculator}/edit', [ProfitCalculatorController::class, 'edit'])->name('profit.edit');
        Route::put('/kalkulator/{profitCalculator}', [ProfitCalculatorController::class, 'update'])->name('profit.update');
        Route::delete('/kalkulator/{profitCalculator}', [ProfitCalculatorController::class, 'destroy'])->name('profit.destroy');
        Route::post('/kalkulator/compute', [ProfitCalculatorController::class, 'compute'])->name('profit.compute');

        // Settings
        Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    });
});
