<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VehicleSeatController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\WhatsappTemplateController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// ========================
// HALAMAN CUSTOMER (Publik)
// ========================
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/vehicles', [CatalogController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{vehicle:slug}', [CatalogController::class, 'show'])->name('vehicles.show');

Route::redirect('/bookings', '/');
Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('bookings.store');

Route::get('/bookings/{booking:booking_code}/payment', [BookingController::class, 'showPayment'])
    ->name('bookings.payment');
Route::post('/bookings/{booking:booking_code}/payment', [BookingController::class, 'uploadProof'])
    ->middleware('throttle:10,1')
    ->name('bookings.upload-proof');
Route::patch('/bookings/{booking:booking_code}/payment-method', [BookingController::class, 'changePaymentMethod'])
    ->middleware('throttle:20,1')
    ->name('bookings.change-method');
Route::post('/bookings/{booking:booking_code}/midtrans/sync', [MidtransController::class, 'syncStatus'])
    ->middleware('throttle:20,1')
    ->name('bookings.midtrans.sync');
Route::get('/bookings/{booking:booking_code}/ticket', [BookingController::class, 'showTicket'])
    ->name('bookings.ticket');

Route::get('/check-booking', [BookingController::class, 'checkForm'])->name('bookings.check');
Route::post('/check-booking', [BookingController::class, 'checkStatus'])
    ->middleware('throttle:20,1')
    ->name('bookings.check.submit');
Route::post('/bookings/{booking:booking_code}/review', [ReviewController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('bookings.review.store');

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

        // Transaksi & Verifikasi
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/verify-payment', [AdminBookingController::class, 'verifyPayment'])->name('bookings.verify');
        Route::post('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

        // Master Data: Kategori Layanan
        Route::get('/categories', [ServiceCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [ServiceCategoryController::class, 'store'])->name('categories.store');
        Route::patch('/categories/{category}/toggle', [ServiceCategoryController::class, 'toggle'])->name('categories.toggle');

        // Master Data: Kendaraan (Mobil & Bus)
        Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
        Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
        Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
        Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
        Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
        Route::get('/vehicles/{vehicle}/seats', [VehicleSeatController::class, 'index'])->name('vehicles.seats');
        Route::patch('/vehicles/{vehicle}/seats/{seat}', [VehicleSeatController::class, 'update'])->name('vehicles.seats.update');

        // Rekap Data Pelanggan
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

        // Master Data: Rute
        Route::get('/routes', [RouteController::class, 'index'])->name('routes.index');
        Route::post('/routes', [RouteController::class, 'store'])->name('routes.store');
        Route::patch('/routes/{route}/toggle', [RouteController::class, 'toggle'])->name('routes.toggle');

        // Master Data: Jadwal Bus
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::patch('/schedules/{schedule}/status', [ScheduleController::class, 'updateStatus'])->name('schedules.status');

        // Template WhatsApp
        Route::get('/templates', [WhatsappTemplateController::class, 'index'])->name('templates.index');
        Route::put('/templates/{template}', [WhatsappTemplateController::class, 'update'])->name('templates.update');

        // Voucher & Diskon
        Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
        Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
        Route::patch('/vouchers/{voucher}/toggle', [VoucherController::class, 'toggle'])->name('vouchers.toggle');

        // Laporan Pendapatan
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});
