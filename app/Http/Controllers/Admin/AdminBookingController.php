<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\WhatsappTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $searchBy = $request->query('search_by', 'booking_code');
        $q = trim((string) $request->query('q', ''));

        $bookings = Booking::with(['vehicle', 'schedule.route', 'latestPayment'])
            ->when($status, fn ($query) => $query->where('booking_status', $status))
            ->when($q !== '', function ($query) use ($q, $searchBy) {
                $like = '%' . $q . '%';
                if ($searchBy === 'customer_name') {
                    $query->where('customer_name', 'ilike', $like);
                } elseif ($searchBy === 'customer_whatsapp') {
                    $query->where('customer_whatsapp', 'like', $like);
                } elseif ($searchBy === 'vehicle') {
                    $query->whereHas('vehicle', fn ($sub) => $sub->where('name', 'ilike', $like));
                } else {
                    $query->where('booking_code', 'ilike', $like);
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'activeStatus' => $status,
            'searchBy' => $searchBy,
            'q' => $q,
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['vehicle', 'schedule.route', 'bookingSeats.vehicleSeat', 'latestPayment.verifier']);

        $templates = WhatsappTemplate::where('is_active', true)->get();

        $waData = [
            'nama' => $booking->customer_name,
            'kode_booking' => $booking->booking_code,
            'kendaraan' => $booking->vehicle->name,
            'total' => number_format($booking->total_amount, 0, ',', '.'),
            'catatan' => $booking->admin_notes ?: '-',
        ];

        $waLinks = $templates->map(function ($template) use ($booking, $waData) {
            $message = $template->render($waData);
            return [
                'name' => $template->name,
                'code' => $template->code,
                'message' => $message,
                'url' => 'https://wa.me/' . $booking->customer_whatsapp . '?text=' . rawurlencode($message),
            ];
        });

        return view('admin.bookings.show', [
            'booking' => $booking,
            'waLinks' => $waLinks,
        ]);
    }

    public function verifyPayment(Request $request, Booking $booking): RedirectResponse
    {
        $payment = $booking->latestPayment;
        abort_if(!$payment, 404);

        DB::transaction(function () use ($request, $booking, $payment) {
            $payment->update([
                'payment_status' => 'verified',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'paid_at' => $payment->paid_at ?? now(),
                'rejection_reason' => null,
            ]);

            $booking->update([
                'booking_status' => 'confirmed',
                'admin_notes' => $request->input('admin_notes', $booking->admin_notes),
            ]);
        });

        return back()->with('success', 'Pembayaran terverifikasi dan pesanan resmi dikonfirmasi!');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $booking, $validated) {
            if ($booking->latestPayment) {
                $booking->latestPayment->update([
                    'payment_status' => 'rejected',
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                    'rejection_reason' => $validated['rejection_reason'],
                ]);
            }

            $booking->update([
                'booking_status' => 'rejected',
                'admin_notes' => $validated['rejection_reason'],
            ]);

            $booking->bookingSeats()->update(['is_active' => false]);
        });

        return back()->with('success', 'Pesanan ditolak dan kursi bus (jika ada) sudah dibuka kembali.');
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'booking_status' => ['required', 'in:pending,confirmed,ongoing,completed,cancelled'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $booking->update($validated);

            if ($validated['booking_status'] === 'cancelled') {
                $booking->bookingSeats()->update(['is_active' => false]);
            }
        });

        return back()->with('success', 'Status perjalanan berhasil diperbarui.');
    }
}
