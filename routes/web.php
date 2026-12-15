<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\OrderHistoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\AdminController;

// ================= RUTE PUBLIK & KATALOG (P-2.1) =================
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'catalog'])->name('catalog.index');
Route::get('/produk/{id}', [CatalogController::class, 'show'])->name('catalog.show');

// ================= AUTENTIKASI PELANGGAN (P-1.1 & P-1.2) =================
Route::get('/register', [AuthController::class, 'showRegister'])->name('customer.register');
Route::post('/register', [AuthController::class, 'register'])->name('customer.register.post');
Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('customer.login');
Route::post('/login', [AuthController::class, 'customerLogin'])->name('customer.login.post');
Route::post('/logout', [AuthController::class, 'customerLogout'])->name('customer.logout');

// Lupa Kata Sandi Pelanggan
Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])->name('customer.password.request');
Route::post('/lupa-kata-sandi', [AuthController::class, 'resetPassword'])->name('customer.password.update');

// ================= RUTE PELANGGAN TERPROTEKSI (P-3.1, P-3.2, P-4.1, P-5.1) =================
Route::middleware('auth:web')->group(function () {
    Route::get('/profil', [AuthController::class, 'showProfile'])->name('customer.profile');
    Route::patch('/profil/alamat', [AuthController::class, 'updateAddress'])->name('customer.profile.address');
    Route::patch('/profil/password', [AuthController::class, 'updatePassword'])->name('customer.profile.password');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{id}', [CartController::class, 'updateQty'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    Route::get('/payment/{id}', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('/payment/{id}', [PaymentController::class, 'store'])->name('payment.store');

    Route::get('/riwayat', [OrderHistoryController::class, 'index'])->name('orders.history');
    Route::get('/riwayat/{id}/invoice', [OrderHistoryController::class, 'invoice'])->name('orders.invoice');
});

// ================= AUTENTIKASI ADMIN =================
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

// ================= PANEL ADMIN TERPROTEKSI =================
Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{id}/verify', [OrderController::class, 'verifyPayment'])->name('orders.verify');
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/orders/{id}/invoice', [OrderController::class, 'printInvoice'])->name('orders.invoice');

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

    Route::get('/admins', [AdminController::class, 'index'])->name('admins.index');
    Route::post('/admins', [AdminController::class, 'store'])->name('admins.store');
    Route::put('/admins/{id}', [AdminController::class, 'update'])->name('admins.update');
    Route::delete('/admins/{id}', [AdminController::class, 'destroy'])->name('admins.destroy');
});