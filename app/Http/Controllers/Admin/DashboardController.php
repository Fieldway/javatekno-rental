<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'waiting_verification' => Payment::where('payment_status', 'waiting_verification')->count(),
            'confirmed_bookings' => Booking::whereIn('booking_status', ['confirmed', 'ongoing', 'completed'])->count(),
            'total_revenue' => Payment::where('payment_status', 'verified')->sum('amount'),
            'total_vehicles' => Vehicle::count(),
        ];

        $recentBookings = Booking::with(['vehicle', 'latestPayment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
        ]);
    }
}
