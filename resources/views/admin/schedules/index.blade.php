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

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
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
                    @foreach ($schedules as $schedule)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $schedule->vehicle->name }}</td>
                            <td class="px-5 py-3">{{ $schedule->route->origin }} &rarr; {{ $schedule->route->destination }}</td>
                            <td class="px-5 py-3 text-xs">{{ $schedule->departure_at->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-3 font-medium">Rp {{ number_format($schedule->price_per_seat, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <form action="{{ route('admin.schedules.status', $schedule) }}" method="POST" class="flex gap-1">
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
