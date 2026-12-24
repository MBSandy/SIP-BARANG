<?php

use App\Enums\UserRole;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangDatangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ReferensiController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:' . UserRole::BagianAset->value)->group(function (): void {
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');
        Route::get('/stok', [BarangController::class, 'stokGudang'])->name('stok.index');

        Route::get('/referensi', [ReferensiController::class, 'index'])->name('referensi.index');
        Route::post('/referensi/{type}', [ReferensiController::class, 'store'])->name('referensi.store');
        Route::delete('/referensi/{type}/{id}', [ReferensiController::class, 'destroy'])->name('referensi.destroy');

        Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

        Route::get('/barang-datang', [BarangDatangController::class, 'index'])->name('barang-datang.index');
        Route::post('/barang-datang', [BarangDatangController::class, 'store'])->name('barang-datang.store');
        Route::get('/kartu-stok', [KartuStokController::class, 'index'])->name('kartu-stok.index');

        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    });

    Route::middleware('role:' . UserRole::AdminBidang->value)->group(function (): void {
        Route::get('/katalog', [BarangController::class, 'katalog'])->name('katalog.index');
    });

    Route::middleware('role:' . UserRole::KepalaBagianAset->value)->group(function (): void {
        Route::get('/monitoring', [BarangController::class, 'monitoring'])->name('monitoring.index');
    });
});
