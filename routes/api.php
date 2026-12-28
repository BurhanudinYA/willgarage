<?php

use App\Http\Controllers\Api\SparepartApiController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('spareparts', SparepartApiController::class);
});
