<?php

use App\Http\Controllers\TransactionController;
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
    Route::view('/orders', 'orders.index')->name('orders.index');

    // Owner saja
    Route::middleware('role:owner')->group(function () {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
        Route::resource('users', UserController::class)->except('show');
    });
});

Route::middleware('auth')
    ->controller(TransactionController::class)
    ->prefix('transactions')
    ->name('transactions.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create'); // harus di atas /{transaction}
        Route::post('/', 'store')->name('store');
        Route::get('/{transaction}', 'show')->name('show');
        Route::patch('/{transaction}/status', 'updateStatus')->name('updateStatus');
    });