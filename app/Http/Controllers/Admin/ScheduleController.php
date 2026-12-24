<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route as TravelRoute;
use App\Models\Schedule;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $searchBy = $request->query('search_by', 'vehicle');
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $schedules = Schedule::with(['vehicle', 'route'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q, $searchBy) {
                $like = '%' . $q . '%';
                if ($searchBy === 'route') {
                    $query->whereHas('route', fn ($sub) => $sub->where('origin', 'ilike', $like)->orWhere('destination', 'ilike', $like));
                } else {
                    $query->whereHas('vehicle', fn ($sub) => $sub->where('name', 'ilike', $like));
                }
            })
            ->orderByDesc('departure_at')
            ->get();

        $buses = Vehicle::where('vehicle_type', 'bus')->where('status', 'available')->orderBy('name')->get();
        $routes = TravelRoute::where('is_active', true)->orderBy('origin')->get();

        return view('admin.schedules.index', compact('schedules', 'buses', 'routes', 'searchBy', 'q', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_at' => ['required', 'date'],
            'arrival_at' => ['nullable', 'date', 'after:departure_at'],
            'price_per_seat' => ['required', 'numeric', 'min:0'],
        ]);

        $exists = Schedule::where('vehicle_id', $validated['vehicle_id'])
            ->where('departure_at', $validated['departure_at'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['departure_at' => 'Bus tersebut sudah memiliki jadwal pada waktu yang sama.']);
        }

        Schedule::create($validated + ['status' => 'scheduled']);
        return back()->with('success', 'Jadwal keberangkatan berhasil dibuat.');
    }

    public function updateStatus(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:scheduled,departed,completed,cancelled'],
        ]);

        $schedule->update($validated);
        return back()->with('success', 'Status jadwal diperbarui.');
    }
}
