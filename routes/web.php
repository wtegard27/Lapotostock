<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; // <-- Ini baris baru yang ditambahkan
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MerekController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/favorit', [KatalogController::class, 'favorites'])->name('favorit.index');
    Route::post('/favorit/{laptop}/toggle', [KatalogController::class, 'toggleFavorite'])->name('favorit.toggle');

    Route::get('/booking-saya', [BookingController::class, 'userIndex'])->name('bookings.user');
    Route::post('/katalog/{laptop}/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/booking-saya/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

// Katalog, Detail & Favorit Laptop
Route::middleware(['auth'])->group(function () {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/katalog/{laptop}', [KatalogController::class, 'show'])->name('katalog.show');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/favorit', [KatalogController::class, 'favorites'])->name('favorit.index');
    Route::post('/favorit/{laptop}/toggle', [KatalogController::class, 'toggleFavorite'])->name('favorit.toggle');
});

Route::get('/transaksis', [TransaksiController::class, 'index'])->name('transaksis.index');
Route::get('/transaksis/create', [TransaksiController::class, 'create'])->name('transaksis.create');
Route::post('/transaksis', [TransaksiController::class, 'store'])->name('transaksis.store');
Route::get('/transaksis/{transaksi}', [TransaksiController::class, 'show'])->name('transaksis.show');

// Rekomendasi Laptop Metode SAW (Semua Role Login)
// Katalog, Bandingkan & Rekomendasi SAW (Semua Role Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi.index');
    Route::post('/rekomendasi', [RekomendasiController::class, 'hitung'])->name('rekomendasi.hitung');

    Route::get('/bandingkan', [KatalogController::class, 'compare'])->name('katalog.compare');
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/katalog/{laptop}', [KatalogController::class, 'show'])->name('katalog.show');
});

// CRUD Data Laptop & Manajemen Stok (Owner & Karyawan)
Route::middleware(['auth', 'role:owner,karyawan'])->group(function () {
    Route::get('/bookings', [BookingController::class, 'manageIndex'])->name('bookings.manage');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::resource('laptops', LaptopController::class)->except(['show']);
    Route::get('/stoks', [StokController::class, 'index'])->name('stoks.index');
    Route::post('/stoks', [StokController::class, 'store'])->name('stoks.store');
});

// CRUD Data Laptop (Owner & Karyawan)
Route::middleware(['auth', 'role:owner,karyawan'])->group(function () {
    Route::resource('laptops', LaptopController::class)->except(['show']);
});

// Halaman awal langsung arahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout (semua role yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Route Khusus Owner 
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner/dashboard', [DashboardController::class, 'owner'])->name('owner.dashboard');
    Route::resource('karyawans', KaryawanController::class)->except(['show']);
    Route::resource('mereks', MerekController::class)->except(['show']);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// Route Khusus Karyawan (sudah diubah memanggil DashboardController)
Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'karyawan'])->name('dashboard');
});

// Route Khusus User / Pelanggan (sudah diubah memanggil DashboardController)
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');
});