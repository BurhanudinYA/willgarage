<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\RiwayatServisController;
use Illuminate\Support\Facades\Route;

Route::get('/kasir', [KasirController::class, 'kasir'])
    ->name('kasir.index');

Route::get('/riwayat-servis', [RiwayatServisController::class, 'index'])
    ->name('riwayat-servis.index');

Route::get('/transaksi', function () {
    return redirect()->route('kasir.index');
})->name('transaksi.index');

Route::post('/transaksi', [KasirController::class, 'store'])
    ->name('transaksi.store');