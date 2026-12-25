<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SparepartController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/homepage', function() {
    return redirect()->route('spareparts.index');
})->name('homepage.index');

Route::prefix('spareparts')->name('spareparts.')->group(function () {
    Route::get('/', [SparepartController::class, 'index'])->name('index');
    Route::post('/', [SparepartController::class, 'store'])->name('store');
    Route::post('/{sparepart}/restock', [SparepartController::class, 'restock'])->name('restock');
    Route::delete('/{sparepart}', [SparepartController::class, 'destroy'])->name('destroy');
});
