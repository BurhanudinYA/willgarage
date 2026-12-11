<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');

Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/export', [TransaksiController::class, 'export'])->name('transaksi.export');
Route::post('/transaksi/{id}/restock', [TransaksiController::class, 'restock'])->name('transaksi.restock');