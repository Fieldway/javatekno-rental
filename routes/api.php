<?php

use App\Http\Controllers\Api\CatalogApiController;
use Illuminate\Support\Facades\Route;

// REST API publik (siap digunakan oleh aplikasi mobile Flutter)
Route::prefix('v1')->group(function () {
    Route::get('/categories', [CatalogApiController::class, 'categories']);
    Route::get('/routes', [CatalogApiController::class, 'routes']);
    Route::get('/vehicles', [CatalogApiController::class, 'vehicles']);
    Route::get('/vehicles/{vehicle:slug}', [CatalogApiController::class, 'vehicleDetail']);

    Route::get('/bookings/check', [CatalogApiController::class, 'checkBooking'])
        ->middleware('throttle:20,1');
});
