<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// ========================
// HALAMAN CUSTOMER (Publik)
// ========================
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/vehicles', [CatalogController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{vehicle:slug}', [CatalogController::class, 'show'])->name('vehicles.show');

Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('bookings.store');

Route::get('/bookings/{booking:booking_code}/payment', [BookingController::class, 'showPayment'])
    ->name('bookings.payment');
Route::post('/bookings/{booking:booking_code}/payment', [BookingController::class, 'uploadProof'])
    ->middleware('throttle:10,1')
    ->name('bookings.upload-proof');

Route::get('/check-booking', [BookingController::class, 'checkForm'])->name('bookings.check');
Route::post('/check-booking', [BookingController::class, 'checkStatus'])
    ->middleware('throttle:20,1')
    ->name('bookings.check.submit');

// ========================
// HALAMAN ADMINISTRATOR
// ========================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/verify-payment', [AdminBookingController::class, 'verifyPayment'])->name('bookings.verify');
        Route::post('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    });
});
