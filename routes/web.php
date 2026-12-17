<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('kategoris', KategoriController::class)->except(['show']);
Route::resource('produks', ProdukController::class);
Route::delete('produks/{produk}/hapus-gambar', [ProdukController::class, 'hapusGambar'])->name('produks.hapus-gambar');

Route::resource('pelanggans', PelangganController::class)->except(['show']);
Route::resource('transaksis', TransaksiController::class)->except(['edit']);

Route::get('/laporan-join', [LaporanController::class, 'index'])->name('laporan.index');