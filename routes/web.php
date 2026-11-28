<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\RiwayatServisController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/kasir', [KasirController::class, 'kasir'])
    ->name('kasir.index');

Route::get('/riwayat-servis', [RiwayatServisController::class, 'index'])
    ->name('riwayat-servis.index');

Route::get('/transaksi', function () {
    return redirect()->route('kasir.index');
})->name('transaksi.index');

Route::post('/transaksi', function (Request $request) {
    return back()->with('success', 'Transaksi berhasil diproses (dummy).');
})->name('transaksi.store');