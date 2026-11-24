<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return redirect()->route('login');
});

Route::get('/login', function() {
    return view('auth.login');
})->name('login');

Route::get('/register', function() {
    return view('auth.register');
})->name('register');

Route::get('/forget-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::get('/reset-password/{token?}', function ($token = 'preview-token') {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');
