<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatServisController;
use App\Http\Controllers\ServiceAppointmentController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('homepage')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forget-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forget-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage');

    Route::get('/kasir', [KasirController::class, 'kasir'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');

    Route::get('/riwayat-servis', [RiwayatServisController::class, 'index'])->name('riwayat-servis.index');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/export', [TransaksiController::class, 'export'])->name('transaksi.export');
    Route::post('/transaksi/{id}/restock', [TransaksiController::class, 'restock'])->name('transaksi.restock');

    Route::prefix('spareparts')->name('spareparts.')->group(function () {
        Route::get('/', [SparepartController::class, 'index'])->name('index');
        Route::post('/', [SparepartController::class, 'store'])->name('store');
        Route::post('/{sparepart}/restock', [SparepartController::class, 'restock'])->name('restock');
        Route::delete('/{sparepart}', [SparepartController::class, 'destroy'])->name('destroy');
    });

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('vehicles', VehicleController::class);

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
    });

    Route::prefix('appointments')->name('appointments.')->middleware('role:admin,service_advisor,mechanic,customer')->group(function () {
        Route::get('/', [ServiceAppointmentController::class, 'index'])->name('index');
        Route::post('/', [ServiceAppointmentController::class, 'store'])
            ->middleware('role:admin,service_advisor,customer')
            ->name('store');
        Route::patch('/{appointment}/status', [ServiceAppointmentController::class, 'updateStatus'])
            ->middleware('role:admin,service_advisor,mechanic')
            ->name('update-status');
    });
});

Route::get('/about-us', [AboutUsController::class, 'index'])->name('about-us.index');

Route::resource('services', ServiceController::class)->except(['create', 'show', 'edit']);
