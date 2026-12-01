<?php

use Illuminate\Support\Facades\Route;

Route::prefix('services')->group(function () {
    Route::get('/', function () {
        return view('services.index');
    })->name('services.index');

    Route::get('/vehicles/create', function () {
        return view('services.create-vehicle');
    })->name('services.vehicles.create');

    Route::get('/booking', function () {
        return view('services.booking');
    })->name('services.booking');
});