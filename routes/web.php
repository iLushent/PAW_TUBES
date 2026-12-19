<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [ProductController::class, 'index'])->name('menu');
Route::get('/menu/{product}', [ProductController::class, 'show'])->name('menu.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Pembeli
    Route::middleware('role:pembeli')->group(function () {
        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
        Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
        Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/keranjang/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    });

    // Owner & Staf
    Route::middleware('role:owner,admin,staff,kasir')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/pesanan', [Staff\OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/input-baru', [Staff\OrderController::class, 'create'])->name('orders.create');
        Route::post('/pesanan/input-baru', [Staff\OrderController::class, 'store'])->name('orders.store');
        Route::get('/pesanan/export-pdf', [Staff\OrderController::class, 'exportPdf'])->name('orders.export_pdf');
        Route::get('/pesanan/{order}', [Staff\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}/status', [Staff\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/pesanan/{order}/pembayaran', [Staff\OrderController::class, 'updatePayment'])->name('orders.payment');
    });

    // Owner saja
    Route::middleware('role:owner,admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('users', Admin\UserController::class)->except('show');

        Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/export', [Admin\ReportController::class, 'export'])->name('reports.export');
        Route::get('/laporan/export-pdf', [Admin\ReportController::class, 'exportPdf'])->name('reports.export_pdf');
    });
});
