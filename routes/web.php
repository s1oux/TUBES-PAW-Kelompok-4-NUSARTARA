<?php

use App\Http\Controllers\Admin\BahanBakuController;
use App\Http\Controllers\Admin\KategoriMenuController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Customer\MidtransController;
use App\Http\Controllers\Customer\PesananController as CustomerPesananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicMenuController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (tanpa login) ----------
Route::get('/', [PublicMenuController::class, 'index'])->name('home');
Route::get('/api/menu', [PublicMenuController::class, 'api'])->name('api.menu');

// ---------- Tamu: masuk & daftar ----------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
    Route::get('/lupa-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// ---------- Semua pengguna yang sudah login ----------
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// ---------- Pemilik + Tim Catering ----------
Route::middleware(['auth', 'role:pemilik,tim_catering'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', KategoriMenuController::class)->except('show')->parameters(['kategori' => 'kategori']);
    Route::resource('menu', MenuController::class)->except('show')->parameters(['menu' => 'menu']);
    Route::patch('menu/{menu}/toggle-tersedia', [MenuController::class, 'toggleTersedia'])->name('menu.toggle-tersedia');
    Route::resource('bahan-baku', BahanBakuController::class)->except('show')->parameters(['bahan-baku' => 'bahanBaku']);

    Route::get('pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('pesanan/{pesanan}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.status');
    Route::patch('pesanan/{pesanan}/bayar', [AdminPesananController::class, 'updateBayar'])->name('pesanan.bayar');
});

// ---------- Khusus Pemilik ----------
Route::middleware(['auth', 'role:pemilik'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->except('show')->parameters(['users' => 'user']);
    Route::get('pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('pelanggan/{pelanggan}', [PelangganController::class, 'show'])->name('pelanggan.show');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::patch('pesanan/{pesanan}/verifikasi', [AdminPesananController::class, 'verifikasiBayar'])->name('pesanan.verifikasi');
});

// ---------- Khusus Pelanggan ----------
Route::middleware(['auth', 'role:pelanggan'])->prefix('pesanan-saya')->name('pesanan.')->group(function () {
    Route::get('/', [CustomerPesananController::class, 'index'])->name('index');
    Route::get('/buat', [CustomerPesananController::class, 'create'])->name('create');
    Route::post('/', [CustomerPesananController::class, 'store'])->name('store');
    Route::get('/{pesanan}', [CustomerPesananController::class, 'show'])->name('show');
    Route::post('/{pesanan}/bukti-bayar', [CustomerPesananController::class, 'uploadBukti'])->name('bukti');
    Route::post('/{pesanan}/midtrans/snap', [MidtransController::class, 'createSnapToken'])->name('midtrans.snap');
    Route::post('/{pesanan}/midtrans/confirm', [MidtransController::class, 'confirmPayment'])->name('midtrans.confirm');
    Route::patch('/{pesanan}/batal', [CustomerPesananController::class, 'batal'])->name('batal');
});
