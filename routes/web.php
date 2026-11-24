<?php

use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Kasir & Transaksi
Route::get('/kasir', [TransaksiController::class, 'kasir'])->name('kasir.index');

Route::prefix('transaksi')->name('transaksi.')->group(function () {
    Route::get('/', [TransaksiController::class, 'index'])->name('index');
    Route::post('/', [TransaksiController::class, 'store'])->name('store');
});