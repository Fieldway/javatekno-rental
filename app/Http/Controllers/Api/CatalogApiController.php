<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Route as TravelRoute;
use App\Models\Schedule;
use App\Models\ServiceCategory;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogApiController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = ServiceCategory::where('is_active', true)->orderBy('name')->get();
        return response()->json(['data' => $categories]);
    }

    public function routes(): JsonResponse
    {
        $routes = TravelRoute::where('is_active', true)->orderBy('origin')->orderBy('destination')->get();
        return response()->json(['data' => $routes]);
    }

    public function vehicles(Request $request): JsonResponse
    {
        $type = $request->query('type');
        $q = trim((string) $request->query('q', ''));

        $vehicles = Vehicle::with('serviceCategory')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->when(in_array($type, ['car', 'bus'], true), fn ($query) => $query->where('vehicle_type', $type))
            ->when($q !== '', fn ($query) => $query->where('name', 'ilike', '%' . $q . '%'))
            ->orderBy('vehicle_type')
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $vehicles]);
    }

    public function vehicleDetail(Vehicle $vehicle): JsonResponse
    {
        abort_if($vehicle->status !== 'available', 404);

        $vehicle->load([
            'serviceCategory',
            'seats' => fn ($q) => $q->where('is_active', true)->orderBy('row_number')->orderBy('column_number'),
            'reviews' => fn ($q) => $q->latest()->take(10),
        ])->loadAvg('reviews', 'rating')->loadCount('reviews');

        $schedules = [];
        if ($vehicle->vehicle_type === 'bus') {
            $schedules = Schedule::with('route')
                ->where('vehicle_id', $vehicle->id)
                ->where('status', 'scheduled')
                ->where('departure_at', '>=', now()->subHours(1))
                ->orderBy('departure_at')
                ->get()
                ->map(function ($schedule) {
                    $schedule->booked_seat_ids = BookingSeat::where('schedule_id', $schedule->id)
                        ->where('is_active', true)
                        ->pluck('vehicle_seat_id')
                        ->values();
                    return $schedule;
                });
        }

        return response()->json([
            'data' => $vehicle,
            'schedules' => $schedules,
        ]);
    }

    public function checkBooking(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_code' => ['required', 'string', 'max:32'],
            'whatsapp_last4' => ['required', 'digits:4'],
        ]);

        $code = strtoupper(trim($validated['booking_code']));
        $booking = Booking::with(['vehicle:id,name,plate_number,vehicle_type', 'schedule.route', 'bookingSeats.vehicleSeat', 'latestPayment:id,booking_id,payment_method,payment_status,amount,paid_at,verified_at'])
            ->where('booking_code', $code)
            ->first();

        if (!$booking || substr($booking->customer_whatsapp, -4) !== $validated['whatsapp_last4']) {
            return response()->json(['message' => 'Kode booking atau 4 digit terakhir WhatsApp tidak cocok.'], 404);
        }

        return response()->json([
            'data' => [
                'booking_code' => $booking->booking_code,
                'booking_type' => $booking->booking_type,
                'booking_status' => $booking->booking_status,
                'customer_name' => $booking->customer_name,
                'pickup_location' => $booking->pickup_location,
                'dropoff_location' => $booking->dropoff_location,
                'start_date' => $booking->start_date?->toDateString(),
                'end_date' => $booking->end_date?->toDateString(),
                'subtotal_amount' => $booking->subtotal_amount,
                'discount_amount' => $booking->discount_amount,
                'total_amount' => $booking->total_amount,
                'voucher_code' => $booking->voucher_code,
                'vehicle' => $booking->vehicle,
                'seats' => $booking->bookingSeats->pluck('vehicleSeat.seat_number')->values(),
                'payment' => $booking->latestPayment,
            ],
        ]);
    }
}
