<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Penjual\PesananController as PenjualPesananController;
use App\Http\Controllers\Penjual\ProdukController as PenjualProdukController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Halaman panduan penggunaan (publik)
Route::view('/panduan', 'panduan')->name('panduan');

Auth::routes();

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

/*
|--------------------------------------------------------------------------
| Semua akun yang sudah login (admin & pengguna)
|--------------------------------------------------------------------------
| Keranjang & checkout: kepemilikan produk divalidasi di CartController dan
| CheckoutController (lewat App\Services\CheckoutValidator), bukan di tampilan.
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Riwayat pesanan sebagai pembeli
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Dashboard pembeli (setelah login); admin otomatis diarahkan ke Panel Admin
    Route::get('/pembeli/dashboard', [PembeliController::class, 'dashboard'])->name('pembeli.dashboard');
    Route::get('/pembeli/notifikasi', [PembeliController::class, 'notifikasi'])->name('pembeli.notifikasi');
    Route::get('/pembeli/profil', [PembeliController::class, 'profil'])->name('pembeli.profil');
    Route::put('/pembeli/profil', [PembeliController::class, 'updateProfil'])->name('pembeli.profil.update');

    // Pendaftaran penjual UMKM
    Route::get('/profile-umkm', [UmkmController::class, 'create'])->name('umkm.create');
    Route::post('/profile-umkm', [UmkmController::class, 'store'])->name('umkm.store');
});

/*
|--------------------------------------------------------------------------
| Panel Penjual (UMKM yang sudah disetujui admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user', 'penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/produk', [PenjualProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [PenjualProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [PenjualProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{product}/edit', [PenjualProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{product}', [PenjualProdukController::class, 'update'])->name('produk.update');
    Route::patch('/produk/{product}/toggle', [PenjualProdukController::class, 'toggle'])->name('produk.toggle');
    Route::delete('/produk/{product}', [PenjualProdukController::class, 'destroy'])->name('produk.destroy');

    // Pesanan masuk (pembayaran lewat chat penjual)
    Route::get('/pesanan', [PenjualPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{order}', [PenjualPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{order}/status', [PenjualPesananController::class, 'updateStatus'])->name('pesanan.status');
    Route::patch('/pesanan/{order}/payment', [PenjualPesananController::class, 'updatePayment'])->name('pesanan.payment');
});

/*
|--------------------------------------------------------------------------
| Panel Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::patch('/products/{product}/toggle', [AdminController::class, 'toggleProduct'])->name('products.toggle');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])->name('orders.payment');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/umkm', [AdminUmkmController::class, 'index'])->name('umkm.index');
    Route::get('/umkm/{umkm}', [AdminUmkmController::class, 'show'])->name('umkm.show');
    Route::patch('/umkm/{umkm}/status', [AdminUmkmController::class, 'updateStatus'])->name('umkm.status');

    Route::get('/reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
});