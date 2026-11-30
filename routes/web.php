<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Owner & Staf
    Route::get('/orders', fn () => 'Halaman order (placeholder)')->name('orders.index');

    // Owner saja
    Route::middleware('role:owner')->group(function () {
        Route::get('/dashboard', fn () => 'Halo, ' . auth()->user()->name)->name('dashboard');
        Route::resource('users', UserController::class)->except('show');
    });
});