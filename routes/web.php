<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    AdminController,
    KasirController,
    PelangganController,
    SepatuController,
    KategoriController,
    TransaksiController,
    DetailTransaksiController,
    LaporanPenjualanController
};

// Route utama
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// CRUD routes
Route::resource('admin', AdminController::class);
Route::resource('kasir', KasirController::class);
Route::resource('pelanggan', PelangganController::class);
Route::resource('sepatu', SepatuController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('transaksi', TransaksiController::class);
Route::resource('detail-transaksi', DetailTransaksiController::class);

// Laporan hanya index
Route::get('laporan-penjualan', [LaporanPenjualanController::class, 'index'])
    ->name('laporan-penjualan.index');
