<?php

namespace App\Http\Controllers;

use App\Models\BookingSeat;
use App\Models\Schedule;
use App\Models\ServiceCategory;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');
        $categories = ServiceCategory::where('is_active', true)->get();

        $vehicles = Vehicle::with('serviceCategory')
            ->where('status', 'available')
            ->when(in_array($type, ['car', 'bus'], true), fn ($q) => $q->where('vehicle_type', $type))
            ->orderBy('vehicle_type')
            ->orderBy('name')
            ->get();

        return view('catalog.index', [
            'categories' => $categories,
            'vehicles' => $vehicles,
            'activeType' => $type,
        ]);
    }

    public function show(Request $request, Vehicle $vehicle): View
    {
        abort_if($vehicle->status !== 'available', 404);

        $vehicle->load([
            'serviceCategory',
            'seats' => fn ($q) => $q->where('is_active', true)->orderBy('row_number')->orderBy('column_number'),
        ]);

        $schedules = collect();
        $selectedSchedule = null;
        $bookedSeatIds = [];

        if ($vehicle->vehicle_type === 'bus') {
            $schedules = Schedule::with('route')
                ->where('vehicle_id', $vehicle->id)
                ->where('status', 'scheduled')
                ->where('departure_at', '>=', now()->subHours(1))
                ->orderBy('departure_at')
                ->get();

            $selectedScheduleId = $request->query('schedule_id');
            $selectedSchedule = $selectedScheduleId
                ? $schedules->firstWhere('id', (int) $selectedScheduleId)
                : $schedules->first();

            if ($selectedSchedule) {
                $bookedSeatIds = BookingSeat::where('schedule_id', $selectedSchedule->id)
                    ->where('is_active', true)
                    ->pluck('vehicle_seat_id')
                    ->all();
            }
        }

        // Anti-bot Math CAPTCHA sederhana berbasis session (berfungsi langsung tanpa API key)
        $numA = random_int(2, 9);
        $numB = random_int(1, 9);
        $request->session()->put('booking_captcha_answer', $numA + $numB);

        return view('catalog.show', [
            'vehicle' => $vehicle,
            'schedules' => $schedules,
            'selectedSchedule' => $selectedSchedule,
            'bookedSeatIds' => $bookedSeatIds,
            'captchaQuestion' => "{$numA} + {$numB}",
        ]);
    }
}
