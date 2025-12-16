<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;
use App\Http\Controllers\AuthController;

// Welcome page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// POS - accessible by both kasir and admin
Route::middleware(['auth'])->group(function () {
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/checkout', [PosController::class, 'store'])->name('pos.checkout');
});

// Shared routes for both admin and kasir
Route::middleware(['auth'])->group(function () {
    Route::get('/orders/history', [PosController::class, 'history'])->name('orders.history');
    Route::get('/orders/{id}', [PosController::class, 'historyDetail'])->name('orders.detail');
});

// Admin area - Products management
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/products', [PosController::class, 'adminIndex'])->name('products.manage');
    Route::post('/products', [PosController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{id}', [PosController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [PosController::class, 'destroyProduct'])->name('products.destroy');
    // Route::get('/reports', [PosController::class, 'reports'])->name('reports.index'); // Hidden - Laporan Keuangan
});
