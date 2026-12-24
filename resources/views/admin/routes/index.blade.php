@extends('layouts.admin')

@section('title', 'Kelola Rute')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Rute & Lokasi Tujuan</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-4">Tambah Rute</h2>
            <form action="{{ route('admin.routes.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kota Asal</label>
                    <input type="text" name="origin" required placeholder="Ponorogo" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kota Tujuan</label>
                    <input type="text" name="destination" required placeholder="Yogyakarta" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Durasi (menit)</label>
                        <input type="number" name="estimated_duration_minutes" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jarak (km)</label>
                        <input type="number" step="0.1" name="distance_km" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                    Simpan Rute
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-4">
            <form method="GET" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-2 items-end">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Filter Berdasarkan</label>
                    <select name="search_by" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="vehicle" {{ $searchBy === 'vehicle' ? 'selected' : '' }}>Nama Kendaraan</option>
                        <option value="origin" {{ $searchBy === 'origin' ? 'selected' : '' }}>Kota Asal</option>
                        <option value="destination" {{ $searchBy === 'destination' ? 'selected' : '' }}>Kota Tujuan</option>
                    </select>
                </div>
                <div class="flex-1 min-w-[160px]">
                    <label class="block text-xs text-slate-500 mb-1">Kata Kunci</label>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Ketik pencarian..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.routes.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs">Reset</a>
            </form>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Rute</th>
                            <th class="px-5 py-3">Kendaraan Terjadwal</th>
                            <th class="px-5 py-3">Durasi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($routes as $route)
                            @php
                                $vehicleNames = $route->schedules->pluck('vehicle.name')->filter()->unique()->values();
                            @endphp
                            <tr>
                                <td class="px-5 py-3 font-medium">{{ $route->origin }} &rarr; {{ $route->destination }}</td>
                                <td class="px-5 py-3 text-xs text-slate-600">
                                    {{ $vehicleNames->isNotEmpty() ? $vehicleNames->implode(', ') : '-' }}
                                </td>
                                <td class="px-5 py-3 text-xs">{{ $route->estimated_duration_minutes ? $route->estimated_duration_minutes . ' mnt' : '-' }}</td>
                                <td class="px-5 py-3 text-xs font-semibold">{{ $route->is_active ? 'AKTIF' : 'NONAKTIF' }}</td>
                                <td class="px-5 py-3 text-right">
                                    <form action="{{ route('admin.routes.toggle', $route) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs text-indigo-600 hover:underline cursor-pointer">
                                            {{ $route->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Tidak ada rute sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
