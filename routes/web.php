<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CafeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CafeController::class, 'beranda'])->name('beranda');
Route::get('/menu', [CafeController::class, 'menu'])->name('menu');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::get('/keranjang', [OrderController::class, 'cart'])->name('cart');
    Route::post('/keranjang/tambah/{menu}', [OrderController::class, 'addToCart'])->name('cart.add');
    Route::post('/keranjang/ubah/{menu}', [OrderController::class, 'updateCart'])->name('cart.update');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/riwayat', [OrderController::class, 'history'])->name('history');
    Route::get('/bayar/{order}', [OrderController::class, 'payment'])->name('payment');
    Route::post('/bayar/{order}/konfirmasi', [OrderController::class, 'markPaid'])->name('payment.paid');
});

Route::get('/struk/{order}', [OrderController::class, 'receipt'])->middleware('auth')->name('receipt');

Route::middleware(['auth', 'role:kasir,manajer,admin'])->group(function () {
    Route::get('/pesanan', [OrderController::class, 'manageOrders'])->name('orders.manage');
});

Route::middleware(['auth', 'role:kasir,admin'])->group(function () {
    Route::post('/pesanan/{order}/lunas', [OrderController::class, 'confirmPayment'])->name('orders.confirmPay');
    Route::post('/pesanan/{order}/status', [OrderController::class, 'advanceStatus'])->name('orders.advance');
});

Route::middleware(['auth', 'role:manajer,admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [AdminController::class, 'report'])->name('report');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/pesanan/{order}/arsip', [OrderController::class, 'toggleArchive'])->name('orders.archive');
    Route::post('/pesanan/arsip-massal', [OrderController::class, 'bulkArchive'])->name('orders.bulkArchive');

    Route::get('/kelola-menu', [AdminController::class, 'menus'])->name('admin.menus');
    Route::post('/kelola-menu', [AdminController::class, 'storeMenu'])->name('admin.menus.store');
    Route::put('/kelola-menu/{menu}', [AdminController::class, 'updateMenu'])->name('admin.menus.update');
    Route::delete('/kelola-menu/{menu}', [AdminController::class, 'destroyMenu'])->name('admin.menus.destroy');

    Route::get('/kategori', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::put('/kategori/{category}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/kategori/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');

    Route::get('/akun', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/akun', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/akun/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/akun/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
});