@extends('layouts.admin')

@section('title', 'Kelola Kendaraan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Data Kendaraan</h1>
        <a href="{{ route('admin.vehicles.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            Tambah Kendaraan
        </a>
    </div>

    <form method="GET" class="mb-5 bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-3 items-end">
            <div class="xl:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Tipe</label>
                <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua</option>
                    <option value="car" {{ $type === 'car' ? 'selected' : '' }}>Mobil</option>
                    <option value="bus" {{ $type === 'bus' ? 'selected' : '' }}>Bus</option>
                </select>
            </div>
            <div class="xl:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="xl:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua</option>
                    @foreach (['available', 'maintenance', 'inactive'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="xl:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Cari Berdasarkan</label>
                <select name="search_by" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="name" {{ $searchBy === 'name' ? 'selected' : '' }}>Nama</option>
                    <option value="plate" {{ $searchBy === 'plate' ? 'selected' : '' }}>Plat Nomor</option>
                    <option value="category" {{ $searchBy === 'category' ? 'selected' : '' }}>Kategori</option>
                </select>
            </div>
            <div class="xl:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Kata Kunci</label>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div class="xl:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.vehicles.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs">Reset</a>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Nama & Plat</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Tipe</th>
                    <th class="px-5 py-3">Kapasitas / Kursi</th>
                    <th class="px-5 py-3">Harga Dasar</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($vehicles as $vehicle)
                    <tr>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-slate-900">{{ $vehicle->name }}</p>
                            <p class="text-xs text-slate-500">{{ $vehicle->plate_number }}</p>
                        </td>
                        <td class="px-5 py-3">{{ $vehicle->serviceCategory->name ?? '-' }}</td>
                        <td class="px-5 py-3 uppercase text-xs">{{ $vehicle->vehicle_type }}</td>
                        <td class="px-5 py-3">
                            {{ $vehicle->capacity }}
                            @if ($vehicle->vehicle_type === 'bus')
                                <span class="text-xs text-slate-500">({{ $vehicle->seats_count }} kursi)</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-medium">Rp {{ number_format($vehicle->base_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 uppercase text-xs font-semibold">{{ $vehicle->status }}</td>
                        <td class="px-5 py-3 text-right space-x-3 whitespace-nowrap">
                            @if ($vehicle->vehicle_type === 'bus')
                                <a href="{{ route('admin.vehicles.seats', $vehicle) }}" class="text-xs font-semibold text-slate-700 hover:underline">Kelola Kursi</a>
                            @endif
                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500">Tidak ada kendaraan sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
