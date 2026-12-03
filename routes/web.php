<?php

use App\Http\Controllers\Admin\AlatOutdoorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PenyewaanAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PenyewaanController;
use Illuminate\Support\Facades\Route;

// Public Landing & Katalog Alat Outdoor
Route::get('/', [KatalogController::class, 'home'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');

// Auth: Login & Registrasi Akun
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pelanggan Routes (Keranjang -> Checkout & Upload KTP -> Bayar & Upload Bukti -> Riwayat)
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::post('/keranjang/update', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/hapus/{id_alat}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    Route::get('/checkout', [PenyewaanController::class, 'checkoutForm'])->name('checkout.form');
    Route::post('/checkout', [PenyewaanController::class, 'checkoutStore'])->name('checkout.store');

    Route::get('/pembayaran/{id_sewa}', [PenyewaanController::class, 'pembayaranForm'])->name('pembayaran.form');
    Route::post('/pembayaran/{id_sewa}', [PenyewaanController::class, 'pembayaranStore'])->name('pembayaran.store');

    Route::get('/penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan.index');
    Route::get('/penyewaan/{id_sewa}', [PenyewaanController::class, 'show'])->name('penyewaan.show');
    Route::post('/penyewaan/{id_sewa}/batalkan', [PenyewaanController::class, 'batalkan'])->name('penyewaan.batalkan');
});

// Admin Routes (Dashboard -> Kelola Alat & Kategori -> Verifikasi Bayar & KTP -> Pengambilan -> Pengembalian & Denda)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id_kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id_kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/alat', [AlatOutdoorController::class, 'index'])->name('alat.index');
    Route::get('/alat/create', [AlatOutdoorController::class, 'create'])->name('alat.create');
    Route::post('/alat', [AlatOutdoorController::class, 'store'])->name('alat.store');
    Route::get('/alat/{id_alat}/edit', [AlatOutdoorController::class, 'edit'])->name('alat.edit');
    Route::put('/alat/{id_alat}', [AlatOutdoorController::class, 'update'])->name('alat.update');
    Route::delete('/alat/{id_alat}', [AlatOutdoorController::class, 'destroy'])->name('alat.destroy');

    Route::get('/penyewaan', [PenyewaanAdminController::class, 'index'])->name('penyewaan.index');
    Route::get('/penyewaan/{id_sewa}', [PenyewaanAdminController::class, 'show'])->name('penyewaan.show');
    Route::post('/penyewaan/{id_sewa}/verifikasi', [PenyewaanAdminController::class, 'verifikasi'])->name('penyewaan.verifikasi');
    Route::post('/penyewaan/{id_sewa}/ambil', [PenyewaanAdminController::class, 'ambilAlat'])->name('penyewaan.ambil');
    Route::post('/penyewaan/{id_sewa}/pengembalian', [PenyewaanAdminController::class, 'prosesPengembalian'])->name('penyewaan.pengembalian');
    Route::post('/penyewaan/{id_sewa}/batalkan', [PenyewaanAdminController::class, 'batalkan'])->name('penyewaan.batalkan');

    Route::get('/pengembalian', [PenyewaanAdminController::class, 'pengembalianIndex'])->name('pengembalian.index');
});
