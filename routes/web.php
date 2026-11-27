<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SparepartController;

Route::get('/', function () {
    return view('welcome');
});

// Route dummy sementara biar topbar & sidebar nggak error
Route::get('/homepage', function () {
    return redirect()->route('spareparts.index');
})->name('homepage.index');

Route::get('/spareparts', [SparepartController::class, 'index'])->name('spareparts.index');
