@extends('layouts.admin')

@section('title', 'Konfigurasi Kursi - ' . $vehicle->name)

@section('content')
    <a href="{{ route('admin.vehicles.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Data Kendaraan</a>
    <div class="mt-2 mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Konfigurasi Kursi: {{ $vehicle->name }}</h1>
        <p class="text-sm text-slate-500">
            Plat: {{ $vehicle->plate_number }} &bull; Total {{ $seats->count() }} kursi.
            Nonaktifkan kursi sementara jika sedang rusak atau dalam perawatan agar tidak bisa dipilih pelanggan.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($seats as $seat)
            <div class="bg-white rounded-xl border p-4 shadow-sm {{ $seat->is_active ? 'border-slate-200' : 'border-rose-200 bg-rose-50/40' }}">
                <form action="{{ route('admin.vehicles.seats.update', [$vehicle, $seat]) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold font-mono text-slate-900">{{ $seat->seat_number }}</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $seat->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $seat->is_active ? 'AKTIF' : 'NONAKTIF' }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Tipe Kursi</label>
                        <select name="seat_type" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                            <option value="standard" {{ $seat->seat_type === 'standard' ? 'selected' : '' }}>Standard</option>
                            <option value="vip" {{ $seat->seat_type === 'vip' ? 'selected' : '' }}>VIP</option>
                        </select>
                    </div>

                    <label class="flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ $seat->is_active ? 'checked' : '' }}>
                        <span>Aktif (bisa dipesan)</span>
                    </label>

                    <button type="submit" class="w-full py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">
                        Simpan
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@endsection
