<?php

use App\Http\Controllers\RiwayatServisController;
use Illuminate\Support\Facades\Route;

Route::get('/riwayat-servis', [RiwayatServisController::class, 'index'])
    ->name('riwayat-servis.index');

