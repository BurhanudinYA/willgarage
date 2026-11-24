<?php

use App\Http\Controllers\RiwayatServisController;
use Illuminate\Support\Facades\Route;

Route::get('/riwayat-servis', [RiwayatServisController::class, 'index'])
    ->name('riwayat-servis.index');

// Contoh jika route kasir & transaksi sudah ada di routes/web.php:
// Route::get('/kasir', ...)->name('kasir.index');
// Route::get('/transaksi', ...)->name('transaksi.index');