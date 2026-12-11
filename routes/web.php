<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CheckoutOrderController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;


// ========================================
// HALAMAN CUSTOMER
// ========================================

// Home sekaligus menampilkan katalog produk
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Redirect katalog lama ke bagian katalog di Home
Route::redirect('/katalog', '/#katalog')
    ->name('katalog.index');

// PROSES PEMESANAN CUSTOMER
Route::post('/checkout/orders', [CheckoutOrderController::class, 'store'])
    ->name('checkout.orders.store');


// ========================================
// ADMIN
// ========================================

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');


    // ROUTE KHUSUS ADMIN
    Route::middleware('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
            
        Route::resource('orders', OrderController::class);

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');


        // CRUD KATALOG PRODUK
        Route::resource('products', ProductController::class)
            ->except(['show']);

    });

});