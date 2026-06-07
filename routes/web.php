<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CheckoutController;

// ── PUBLIC ──────────────────────────────────────────────────
Route::get('/',             [HomeController::class, 'index'])->name('home');
Route::get('produk/{slug}', [HomeController::class, 'detail'])->name('produk.detail');
Route::get('checkout/now/{slug}', [CheckoutController::class, 'buyNow'])->name('checkout.now');
Route::get('checkout/cart',       [CheckoutController::class, 'fromCart'])->name('checkout.cart');
Route::get('search',        [HomeController::class, 'search'])->name('search');

// ── KERANJANG ────────────────────────────────────────────────
Route::get ('cart',        [CartController::class, 'index'])->name('cart');
Route::post('cart/add',    [CartController::class, 'add'])->name('cart.add');
Route::post('cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('cart/clear',  [CartController::class, 'clear'])->name('cart.clear');
Route::get ('cart/count',  [CartController::class, 'count'])->name('cart.count');

// ── USER AUTH ────────────────────────────────────────────────
Route::get ('login',    [AuthController::class, 'loginForm'])->name('login');
Route::post('login',    [AuthController::class, 'login'])->name('login.post');
Route::post('logout',   [AuthController::class, 'logout'])->name('logout');
Route::get ('register', [AuthController::class, 'registerForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');

// ── USER (harus login) ───────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Profile
    Route::get ('profile',          [ProfileController::class, 'index'])->name('profile');
    Route::put ('profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put ('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('profile/pesanan',  [ProfileController::class, 'savePesanan'])->name('profile.pesanan.save');

    Route::post('checkout/store', [CheckoutController::class, 'store'])->name('pesanan.store');

    // Notifikasi
    Route::get ('notifikasi',          [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::post('notifikasi/{id}/read',[NotifikasiController::class, 'read'])->name('notifikasi.read');
    Route::post('notifikasi/read-all', [NotifikasiController::class, 'readAll'])->name('notifikasi.readAll');
    Route::get ('notifikasi/count',    [NotifikasiController::class, 'count'])->name('notifikasi.count');

    // Testimoni
    Route::post('testimoni/submit', [HomeController::class, 'submitTestimoni'])->name('testimoni.submit');
});

// ── ADMIN AUTH ───────────────────────────────────────────────
Route::get ('admin/login',  [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('admin/login',  [AdminController::class, 'login'])->name('admin.login.post');
Route::post('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// ── ADMIN (protected) ────────────────────────────────────────
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Produk
    Route::get   ('produk',           [AdminController::class, 'produk'])->name('produk');
    Route::get   ('produk/tambah',    [AdminController::class, 'produkTambah'])->name('produk.tambah');
    Route::post  ('produk/tambah',    [AdminController::class, 'produkSimpan'])->name('produk.simpan');
    Route::get   ('produk/{id}/edit', [AdminController::class, 'produkEdit'])->name('produk.edit');
    Route::put   ('produk/{id}',      [AdminController::class, 'produkUpdate'])->name('produk.update');
    Route::delete('produk/{id}',      [AdminController::class, 'produkHapus'])->name('produk.hapus');

    // Kategori
    Route::get   ('kategori',            [AdminController::class, 'kategori'])->name('kategori');
    Route::post  ('kategori',            [AdminController::class, 'kategoriSimpan'])->name('kategori.simpan');
    Route::get   ('kategori/{id}/edit',  [AdminController::class, 'kategoriEdit'])->name('kategori.edit');
    Route::put   ('kategori/{id}',       [AdminController::class, 'kategoriUpdate'])->name('kategori.update');
    Route::delete('kategori/{id}',       [AdminController::class, 'kategoriHapus'])->name('kategori.hapus');

    // Best Seller
    Route::get ('best-seller',      [AdminController::class, 'bestSeller'])->name('best-seller');
    Route::put ('best-seller/{id}', [AdminController::class, 'bestSellerToggle'])->name('best-seller.toggle');

    // Settings — DIPERBAIKI: PUT → POST agar file upload berfungsi
    Route::get ('settings',            [AdminController::class, 'settings'])->name('settings');
    Route::post('settings',            [AdminController::class, 'settingsUpdate'])->name('settings.update');
    Route::get ('settings/appearance', [AdminController::class, 'appearance'])->name('settings.appearance');
    Route::put ('settings/appearance', [AdminController::class, 'appearanceUpdate'])->name('settings.appearance.update');

    // Testimoni
    Route::get   ('testimoni',           [AdminController::class, 'testimoni'])->name('testimoni');
    Route::post  ('testimoni/tambah',    [AdminController::class, 'testimoniTambah'])->name('testimoni.tambah');
    Route::get   ('testimoni/{id}/edit', [AdminController::class, 'testimoniEdit'])->name('testimoni.edit');
    Route::put   ('testimoni/{id}',      [AdminController::class, 'testimoniUpdate'])->name('testimoni.update');
    Route::delete('testimoni/{id}',      [AdminController::class, 'testimoniHapus'])->name('testimoni.hapus');

    // Keuangan
    Route::get   ('keuangan',        [AdminController::class, 'keuangan'])->name('keuangan');
    Route::post  ('keuangan/tambah', [AdminController::class, 'keuanganTambah'])->name('keuangan.tambah');
    Route::delete('keuangan/{id}',   [AdminController::class, 'keuanganHapus'])->name('keuangan.hapus');

    // Manajemen User
    Route::get   ('users',            [AdminController::class, 'users'])->name('users');
    Route::delete('users/{id}',       [AdminController::class, 'userHapus'])->name('users.hapus');
    Route::put   ('users/{id}/role',  [AdminController::class, 'userToggleRole'])->name('users.role');

    // Pesanan
    Route::get   ('pesanan',             [AdminController::class, 'pesanan'])->name('pesanan');
    Route::get   ('pesanan/{id}',        [AdminController::class, 'pesananShow'])->name('pesanan.show');
    Route::put   ('pesanan/{id}/status', [AdminController::class, 'pesananUpdateStatus'])->name('pesanan.status');
    Route::delete('pesanan/{id}',        [AdminController::class, 'pesananHapus'])->name('pesanan.hapus');
});