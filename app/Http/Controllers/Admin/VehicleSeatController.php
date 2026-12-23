<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleSeat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleSeatController extends Controller
{
    public function index(Vehicle $vehicle): View
    {
        abort_if($vehicle->vehicle_type !== 'bus', 404, 'Konfigurasi kursi hanya tersedia untuk armada bus.');

        $seats = $vehicle->seats()
            ->orderBy('row_number')
            ->orderBy('column_number')
            ->get();

        return view('admin.vehicles.seats', compact('vehicle', 'seats'));
    }

    public function update(Request $request, Vehicle $vehicle, VehicleSeat $seat): RedirectResponse
    {
        abort_if($seat->vehicle_id !== $vehicle->id, 404);

        $validated = $request->validate([
            'seat_type' => ['required', 'in:standard,vip'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $seat->update([
            'seat_type' => $validated['seat_type'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Kursi {$seat->seat_number} berhasil diperbarui.");
    }
}
