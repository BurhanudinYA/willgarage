<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('homepage')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forget-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forget-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Route::middleware('auth')->group(function () {
//     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//     Route::get('/homepage', function () {
//         $user = Auth::user();

//         return 'Selamat datang di WillGarage, ' . $user->name . ' (' . $user->role . ')';
//     })->name('homepage');
// });

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/homepage', function () {
        $user = Auth::user();

        return '
            <p>Selamat datang di WillGarage, ' . e($user->name) . ' (' . e($user->role) . ')</p>
            <form method="POST" action="' . route('logout') . '">
                ' . csrf_field() . '
                <button type="submit">Sign Out</button>
            </form>
        ';
    })->name('homepage');
});
