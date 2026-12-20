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
    /**
     * Menampilkan daftar layanan & katalog kendaraan (Mobil / Bus).
     */
    public function index(Request $request): View
    {
        $type = $request->query('type'); // null, 'car', atau 'bus'

        $categories = ServiceCategory::where('is_active', true)->get();

        $vehicles = Vehicle::with('serviceCategory')
            ->where('status', 'available')
            ->when(in_array($type, ['car', 'bus'], true), function ($query) use ($type) {
                $query->where('vehicle_type', $type);
            })
            ->orderBy('vehicle_type')
            ->orderBy('name')
            ->get();

        return view('catalog.index', [
            'categories' => $categories,
            'vehicles' => $vehicles,
            'activeType' => $type,
        ]);
    }

    /**
     * Menampilkan detail kendaraan.
     * - Jika Bus: memuat jadwal keberangkatan + daftar kursi & status terpesan.
     * - Jika Mobil: menampilkan form pilih tanggal sewa & lokasi jemput/kembali.
     */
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
                // Ambil ID kursi yang sudah aktif dipesan pada jadwal ini
                $bookedSeatIds = BookingSeat::where('schedule_id', $selectedSchedule->id)
                    ->where('is_active', true)
                    ->pluck('vehicle_seat_id')
                    ->all();
            }
        }

        return view('catalog.show', [
            'vehicle' => $vehicle,
            'schedules' => $schedules,
            'selectedSchedule' => $selectedSchedule,
            'bookedSeatIds' => $bookedSeatIds,
        ]);
    }
}
