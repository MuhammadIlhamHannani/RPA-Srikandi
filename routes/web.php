<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PembelianAyamController;
use App\Http\Controllers\PenjualanAyamController;
use App\Http\Controllers\OperasionalController;
use App\Http\Controllers\RingkasanController;
use App\Http\Controllers\DetailController;

// Arahkan halaman utama ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard hanya bisa diakses setelah login dan verifikasi
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Grup route yang butuh autentikasi
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pembelian-ayam', PembelianAyamController::class);
    Route::resource('penjualan-ayam', PenjualanAyamController::class);
    Route::resource('operasional', OperasionalController::class);

    Route::get('/ringkasan', [RingkasanController::class, 'index'])->name('ringkasan.index');
    Route::get('/detail-harian', [DetailController::class, 'index'])->name('detail-harian.index');
});

// Route auth dari Laravel Breeze
require __DIR__.'/auth.php';
