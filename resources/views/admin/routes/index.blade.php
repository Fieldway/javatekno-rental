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

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Rute</th>
                        <th class="px-5 py-3">Durasi</th>
                        <th class="px-5 py-3">Jarak</th>
                        <th class="px-5 py-3">Jadwal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($routes as $route)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $route->origin }} &rarr; {{ $route->destination }}</td>
                            <td class="px-5 py-3">{{ $route->estimated_duration_minutes ? $route->estimated_duration_minutes . ' mnt' : '-' }}</td>
                            <td class="px-5 py-3">{{ $route->distance_km ? $route->distance_km . ' km' : '-' }}</td>
                            <td class="px-5 py-3">{{ $route->schedules_count }}</td>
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
