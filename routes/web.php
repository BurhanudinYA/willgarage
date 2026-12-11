<?php

use App\Http\Controllers\ServiceAppointmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
})->name('homepage.index');

Route::middleware(['role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
});

Route::prefix('appointments')->name('appointments.')->middleware(['role:admin,service_advisor,mechanic,customer'])->group(function () {
    Route::get('/', [ServiceAppointmentController::class, 'index'])->name('index');
    Route::post('/', [ServiceAppointmentController::class, 'store'])
        ->middleware('role:admin,service_advisor,customer')
        ->name('store');
    Route::patch('/{appointment}/status', [ServiceAppointmentController::class, 'updateStatus'])
        ->middleware('role:admin,service_advisor,mechanic')
        ->name('update-status');
});