@extends('layouts.admin')

@section('title', 'Kelola Kendaraan')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Data Kendaraan</h1>
        <a href="{{ route('admin.vehicles.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            Tambah Kendaraan
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Nama & Plat</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Tipe & Mode</th>
                    <th class="px-5 py-3">Kapasitas / Kursi</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($vehicles as $vehicle)
                    <tr>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-slate-900">{{ $vehicle->name }}</p>
                            <p class="text-xs text-slate-500">{{ $vehicle->plate_number }}</p>
                        </td>
                        <td class="px-5 py-3">{{ $vehicle->serviceCategory->name ?? '-' }}</td>
                        <td class="px-5 py-3">
                            <span class="uppercase text-xs font-semibold">{{ $vehicle->vehicle_type }}</span>
                            @if ($vehicle->vehicle_type === 'car')
                                <span class="ml-1 inline-block text-xs px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-medium">
                                    {{ $vehicle->serviceModeLabel() }}
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            {{ $vehicle->capacity }}
                            @if ($vehicle->vehicle_type === 'bus')
                                <span class="text-xs text-slate-500">({{ $vehicle->seats_count }} kursi)</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-medium">
                            <p>Rp {{ number_format($vehicle->base_price, 0, ',', '.') }}
                                <span class="text-xs font-normal text-slate-500">{{ $vehicle->vehicle_type === 'bus' ? '/kursi' : '/hari' }}</span>
                            </p>
                            @if ($vehicle->supportsTravel())
                                <p class="text-xs text-emerald-700">
                                    Travel: Rp {{ number_format($vehicle->effectiveTravelPrice(), 0, ',', '.') }}/trip
                                </p>
                            @endif
                        </td>
                        <td class="px-5 py-3 uppercase text-xs font-semibold">{{ $vehicle->status }}</td>
                        <td class="px-5 py-3 text-right space-x-3 whitespace-nowrap">
                            @if ($vehicle->vehicle_type === 'bus')
                                <a href="{{ route('admin.vehicles.seats', $vehicle) }}" class="text-xs font-semibold text-slate-700 hover:underline">Kelola Kursi</a>
                            @endif
                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
