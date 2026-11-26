<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage.index');
