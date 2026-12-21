<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route as TravelRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(): View
    {
        $routes = TravelRoute::withCount('schedules')->orderBy('origin')->orderBy('destination')->get();
        return view('admin.routes.index', compact('routes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'origin' => ['required', 'string', 'max:100'],
            'destination' => ['required', 'string', 'max:100'],
            'estimated_duration_minutes' => ['nullable', 'integer', 'min:1'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $exists = TravelRoute::where('origin', $validated['origin'])
            ->where('destination', $validated['destination'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['origin' => 'Rute asal dan tujuan tersebut sudah terdaftar.']);
        }

        TravelRoute::create($validated + ['is_active' => true]);
        return back()->with('success', 'Rute baru berhasil ditambahkan.');
    }

    public function toggle(TravelRoute $route): RedirectResponse
    {
        $route->update(['is_active' => !$route->is_active]);
        return back()->with('success', 'Status rute diperbarui.');
    }
}
