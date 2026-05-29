<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;

// ======================================
// 1. RUTE PUBLIK (Bisa Diakses Sebelum Login)
// ======================================
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('dashboard');
        }
        return redirect()->route('user.index');
    }
    $produk = Produk::all();
    return view('welcome', compact('produk'));
});

Route::get('/home', [UserController::class, 'index'])->name('user.index');
Route::get('/produk', [CartController::class, 'produk'])->name('produk.user');
Route::get('/tentang', function () { return view('user.tentang'); });
Route::get('/kontak', function () { return view('user.kontak'); });

// ======================================
// 2. RUTE PELANGGAN & USER LOGIN (Wajib Auth)
// ======================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ALUR KERANJANG & CHECKOUT (Sesuai Fitur Utama)
    Route::get('/cart', [CartController::class, 'cart'])->name('cart.index'); 
    Route::get('/add-cart/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    
    // Proses Pembelian & Invoice Pelanggan
    Route::post('/checkout', [CartController::class, 'prosesCheckout'])->name('checkout.proses');
    Route::get('/checkout/invoice/{id}', [CartController::class, 'invoice'])->name('checkout.invoice');
    Route::get('/riwayat', [UserController::class, 'riwayat'])->name('user.riwayat');
});

// ======================================
// 3. RUTE KHUSUS ADMIN (Dilindungi AdminMiddleware)
// ======================================
Route::middleware(['auth', 'admin'])->group(function () {
    // Halaman Utama Panel Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // Managemen Produk (CRUD)
    Route::post('/produk/store', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    
    // Managemen Kategori (CRUD)
    Route::post('/kategori/store', [KategoriController::class, 'store'])->name('kategori.store');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Panel Kontrol Pesanan & Akun oleh Admin
    Route::delete('/admin/transaksi/{id}', [AdminController::class, 'destroyTransaksi'])->name('admin.transaksi.destroy');
    Route::post('/reset-password/{id}', [AdminController::class, 'resetPassword'])->name('admin.reset.password');
});

require __DIR__.'/auth.php';