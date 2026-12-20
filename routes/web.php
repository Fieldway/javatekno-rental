<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// Katalog kendaraan (tanpa login)
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/vehicles', [CatalogController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{vehicle:slug}', [CatalogController::class, 'show'])->name('vehicles.show');

// Proses pemesanan (dibatasi rate limit: maks 10 request per menit)
Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('bookings.store');

// Halaman pembayaran & upload bukti transfer (pakai session verifikasi / kode booking)
Route::get('/bookings/{booking:booking_code}/payment', [BookingController::class, 'showPayment'])
    ->name('bookings.payment');
Route::post('/bookings/{booking:booking_code}/payment', [BookingController::class, 'uploadProof'])
    ->middleware('throttle:10,1')
    ->name('bookings.upload-proof');

// Pengecekan status pesanan (verifikasi kode booking + 4 digit terakhir WA)
Route::get('/check-booking', [BookingController::class, 'checkForm'])->name('bookings.check');
Route::post('/check-booking', [BookingController::class, 'checkStatus'])
    ->middleware('throttle:20,1')
    ->name('bookings.check.submit');
