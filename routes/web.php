<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about-us', [AboutUsController::class, 'index'])->name('about-us.index');

Route::resource('services', ServiceController::class)->except(['create', 'show', 'edit']);