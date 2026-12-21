<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $bookings = Booking::with(['vehicle', 'latestPayment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $verifiedRevenue = Payment::where('payment_status', 'verified')
            ->whereDate('verified_at', '>=', $startDate)
            ->whereDate('verified_at', '<=', $endDate)
            ->sum('amount');

        $carRevenue = $bookings->filter(fn ($b) => $b->booking_type === 'car' && $b->latestPayment?->payment_status === 'verified')->sum('total_amount');
        $busRevenue = $bookings->filter(fn ($b) => $b->booking_type === 'bus' && $b->latestPayment?->payment_status === 'verified')->sum('total_amount');

        return view('admin.reports.index', compact(
            'bookings',
            'startDate',
            'endDate',
            'verifiedRevenue',
            'carRevenue',
            'busRevenue'
        ));
    }
}
