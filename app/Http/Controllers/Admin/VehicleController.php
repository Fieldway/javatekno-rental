<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\Vehicle;
use App\Models\VehicleSeat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $searchBy = $request->query('search_by', 'name');
        $q = trim((string) $request->query('q', ''));
        $type = $request->query('type');

        $vehicles = Vehicle::with('serviceCategory')
            ->withCount('seats')
            ->when(in_array($type, ['car', 'bus'], true), fn ($query) => $query->where('vehicle_type', $type))
            ->when($q !== '', function ($query) use ($q, $searchBy) {
                $like = '%' . $q . '%';
                if ($searchBy === 'plate') {
                    $query->where('plate_number', 'ilike', $like);
                } elseif ($searchBy === 'category') {
                    $query->whereHas('serviceCategory', fn ($sub) => $sub->where('name', 'ilike', $like));
                } else {
                    $query->where('name', 'ilike', $like);
                }
            })
            ->orderBy('vehicle_type')
            ->orderBy('name')
            ->get();

        return view('admin.vehicles.index', compact('vehicles', 'searchBy', 'q', 'type'));
    }

    public function create(): View
    {
        $categories = ServiceCategory::where('is_active', true)->orderBy('name')->get();
        return view('admin.vehicles.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:vehicles,plate_number'],
            'vehicle_type' => ['required', 'in:car,bus'],
            'service_mode' => ['nullable', 'in:rental,travel,both'],
            'capacity' => ['required', 'integer', 'min:1', 'max:80'],
            'facilities' => ['nullable', 'string', 'max:500'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'travel_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:available,maintenance,inactive'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'photo_url' => ['nullable', 'url', 'max:1000'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('vehicles', 'public');
        } elseif (!empty($validated['photo_url'])) {
            $photoPath = trim($validated['photo_url']);
        }

        $facilities = !empty($validated['facilities'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['facilities']))))
            : [];

        $serviceMode = $validated['vehicle_type'] === 'car'
            ? ($validated['service_mode'] ?? 'rental')
            : 'rental';

        $travelPrice = $validated['vehicle_type'] === 'car' && isset($validated['travel_price']) && $validated['travel_price'] !== ''
            ? $validated['travel_price']
            : null;

        DB::transaction(function () use ($validated, $photoPath, $facilities, $serviceMode, $travelPrice) {
            $vehicle = Vehicle::create([
                'service_category_id' => $validated['service_category_id'],
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
                'plate_number' => strtoupper($validated['plate_number']),
                'vehicle_type' => $validated['vehicle_type'],
                'service_mode' => $serviceMode,
                'capacity' => $validated['capacity'],
                'facilities' => $facilities,
                'base_price' => $validated['base_price'],
                'travel_price' => $travelPrice,
                'photo_path' => $photoPath,
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
            ]);

            if ($vehicle->vehicle_type === 'bus') {
                $this->generateBusSeats($vehicle, (int) $validated['capacity']);
            }
        });

        return redirect()->route('admin.vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle): View
    {
        $categories = ServiceCategory::orderBy('name')->get();
        return view('admin.vehicles.edit', compact('vehicle', 'categories'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:vehicles,plate_number,' . $vehicle->id],
            'service_mode' => ['nullable', 'in:rental,travel,both'],
            'capacity' => ['required', 'integer', 'min:1', 'max:80'],
            'facilities' => ['nullable', 'string', 'max:500'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'travel_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:available,maintenance,inactive'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'photo_url' => ['nullable', 'url', 'max:1000'],
        ]);

        $photoPath = $vehicle->photo_path;

        if ($request->hasFile('photo')) {
            if ($photoPath && !Str::startsWith($photoPath, ['http://', 'https://'])) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('vehicles', 'public');
        } elseif (!empty($validated['photo_url'])) {
            if ($photoPath && !Str::startsWith($photoPath, ['http://', 'https://'])) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = trim($validated['photo_url']);
        }

        $facilities = !empty($validated['facilities'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['facilities']))))
            : [];

        $serviceMode = $vehicle->vehicle_type === 'car'
            ? ($validated['service_mode'] ?? ($vehicle->service_mode ?? 'rental'))
            : 'rental';

        $travelPrice = $vehicle->vehicle_type === 'car' && isset($validated['travel_price']) && $validated['travel_price'] !== ''
            ? $validated['travel_price']
            : null;

        $vehicle->update([
            'service_category_id' => $validated['service_category_id'],
            'name' => $validated['name'],
            'plate_number' => strtoupper($validated['plate_number']),
            'service_mode' => $serviceMode,
            'capacity' => $validated['capacity'],
            'facilities' => $facilities,
            'base_price' => $validated['base_price'],
            'travel_price' => $travelPrice,
            'photo_path' => $photoPath,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.vehicles.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    private function generateBusSeats(Vehicle $vehicle, int $capacity): void
    {
        $columns = ['A', 'B', 'C', 'D'];
        $created = 0;
        $row = 1;

        while ($created < $capacity) {
            foreach ($columns as $idx => $col) {
                if ($created >= $capacity) {
                    break;
                }
                VehicleSeat::create([
                    'vehicle_id' => $vehicle->id,
                    'seat_number' => $row . $col,
                    'row_number' => $row,
                    'column_number' => $idx + 1,
                    'seat_type' => 'standard',
                    'is_active' => true,
                ]);
                $created++;
            }
            $row++;
        }
    }
}
