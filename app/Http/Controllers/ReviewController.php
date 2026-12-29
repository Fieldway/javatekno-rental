<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        $verifiedCodes = $request->session()->get('verified_bookings', []);
        if (!in_array($booking->booking_code, $verifiedCodes, true)) {
            abort(403, 'Silakan verifikasi pesanan Anda terlebih dahulu.');
        }

        if (!in_array($booking->booking_status, ['confirmed', 'ongoing', 'completed'], true)) {
            return back()->withErrors(['rating' => 'Ulasan hanya dapat dikirim untuk pesanan yang sudah dikonfirmasi atau selesai.']);
        }

        if ($booking->review()->exists()) {
            return back()->with('success', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'vehicle_id' => $booking->vehicle_id,
            'customer_name' => $booking->customer_name,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('bookings.check', ['code' => $booking->booking_code])
            ->with('success', 'Terima kasih! Rating dan ulasan Anda berhasil disimpan.');
    }
}
