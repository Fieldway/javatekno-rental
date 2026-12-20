<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// Halaman utama & katalog kendaraan (tanpa login)
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/vehicles', [CatalogController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{vehicle:slug}', [CatalogController::class, 'show'])->name('vehicles.show');

// Placeholder sementara agar link navbar/form tidak error sebelum Langkah 4 (Checkout)
// Route::post('/bookings', ...)->name('bookings.store');
// Route::get('/check-booking', ...)->name('bookings.check');
