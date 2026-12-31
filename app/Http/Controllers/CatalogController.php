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
        $categoryId = $request->query('category_id');
        $searchBy = $request->query('search_by', 'name');
        $q = trim((string) $request->query('q', ''));

        $categories = ServiceCategory::where('is_active', true)->orderBy('name')->get();

        $vehicles = Vehicle::with('serviceCategory')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->when($type === 'car', fn ($query) => $query
                ->where('vehicle_type', 'car')
                ->whereIn('service_mode', ['rental', 'both']))
            ->when($type === 'travel', fn ($query) => $query
                ->where('vehicle_type', 'car')
                ->whereIn('service_mode', ['travel', 'both']))
            ->when($type === 'bus', fn ($query) => $query->where('vehicle_type', 'bus'))
            ->when($categoryId, fn ($query) => $query->where('service_category_id', (int) $categoryId))
            ->when($q !== '', function ($query) use ($q, $searchBy) {
                $like = '%' . $q . '%';
                if ($searchBy === 'category') {
                    $query->whereHas('serviceCategory', fn ($sub) => $sub->where('name', 'ilike', $like));
                } elseif ($searchBy === 'plate') {
                    $query->where('plate_number', 'ilike', $like);
                } else {
                    $query->where('name', 'ilike', $like);
                }
            })
            ->orderBy('vehicle_type')
            ->orderBy('name')
            ->get();

        return view('catalog.index', [
            'categories' => $categories,
            'vehicles' => $vehicles,
            'activeType' => $type,
            'activeCategoryId' => $categoryId,
            'searchBy' => $searchBy,
            'searchQuery' => $q,
        ]);
    }

    public function show(Request $request, Vehicle $vehicle): View
    {
        abort_if($vehicle->status !== 'available', 404);
        $vehicle->loadAvg('reviews', 'rating')->loadCount('reviews');

        $vehicle->load([
            'serviceCategory',
            'seats' => fn ($q) => $q->where('is_active', true)->orderBy('row_number')->orderBy('column_number'),
            'reviews' => fn ($q) => $q->latest()->take(15),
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

        // Menentukan mode awal form untuk mobil (rental vs travel)
        $requestedMode = $request->query('mode');
        $defaultMode = 'rental';
        if ($vehicle->vehicle_type === 'car') {
            if ($vehicle->supportsTravel() && (!$vehicle->supportsRental() || $requestedMode === 'travel')) {
                $defaultMode = 'travel';
            }
        }

        $numA = random_int(2, 9);
        $numB = random_int(1, 9);
        $request->session()->put('booking_captcha_answer', $numA + $numB);

        return view('catalog.show', [
            'vehicle' => $vehicle,
            'schedules' => $schedules,
            'selectedSchedule' => $selectedSchedule,
            'bookedSeatIds' => $bookedSeatIds,
            'defaultMode' => $defaultMode,
            'captchaQuestion' => "{$numA} + {$numB}",
        ]);
    }
}
