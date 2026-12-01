<?php

use App\Http\Controllers\ServiceAppointmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
})->name('homepage.index');

Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);

Route::prefix('appointments')->name('appointments.')->group(function () {
    Route::get('/', [ServiceAppointmentController::class, 'index'])->name('index');
    Route::post('/', [ServiceAppointmentController::class, 'store'])->name('store');
    Route::patch('/{appointment}/status', [ServiceAppointmentController::class, 'updateStatus'])->name('update-status');
});