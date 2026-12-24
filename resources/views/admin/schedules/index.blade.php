@extends('layouts.admin')

@section('title', 'Jadwal Keberangkatan Bus')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Jadwal Keberangkatan Bus</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-4">Tambah Jadwal</h2>
            <form action="{{ route('admin.schedules.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Unit Bus</label>
                    <select name="vehicle_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($buses as $bus)
                            <option value="{{ $bus->id }}">{{ $bus->name }} ({{ $bus->plate_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Rute</label>
                    <select name="route_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($routes as $route)
                            <option value="{{ $route->id }}">{{ $route->origin }} &rarr; {{ $route->destination }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Waktu Berangkat</label>
                    <input type="datetime-local" name="departure_at" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Estimasi Tiba (opsional)</label>
                    <input type="datetime-local" name="arrival_at" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Harga / Kursi (Rp)</label>
                    <input type="number" name="price_per_seat" required min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                    Simpan Jadwal
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-4">
            <form method="GET" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-2 items-end">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Status</label>
                    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="">Semua</option>
                        @foreach (['scheduled', 'departed', 'completed', 'cancelled'] as $st)
                            <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Cari Berdasarkan</label>
                    <select name="search_by" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="vehicle" {{ $searchBy === 'vehicle' ? 'selected' : '' }}>Nama Bus</option>
                        <option value="route" {{ $searchBy === 'route' ? 'selected' : '' }}>Rute</option>
                    </select>
                </div>
                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs text-slate-500 mb-1">Kata Kunci</label>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Ketik pencarian..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.schedules.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs">Reset</a>
            </form>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Bus</th>
                            <th class="px-5 py-3">Rute</th>
                            <th class="px-5 py-3">Berangkat</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($schedules as $schedule)
                            <tr>
                                <td class="px-5 py-3 font-medium">{{ $schedule->vehicle->name }}</td>
                                <td class="px-5 py-3">{{ $schedule->route->origin }} &rarr; {{ $schedule->route->destination }}</td>
                                <td class="px-5 py-3 text-xs">{{ $schedule->departure_at->format('d M Y, H:i') }}</td>
                                <td class="px-5 py-3 font-medium">Rp {{ number_format($schedule->price_per_seat, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    <form action="{{ route('admin.schedules.status', $schedule) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                            @foreach (['scheduled', 'departed', 'completed', 'cancelled'] as $st)
                                                <option value="{{ $st }}" {{ $schedule->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Tidak ada jadwal sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
