@extends('layouts.admin')

@section('title', 'Edit Kendaraan')

@section('content')
    @php
        $isUrl = $vehicle->photo_path && \Illuminate\Support\Str::startsWith($vehicle->photo_path, ['http://', 'https://']);
        $previewUrl = $vehicle->photo_path ? ($isUrl ? $vehicle->photo_path : asset('storage/' . $vehicle->photo_path)) : null;
    @endphp

    <a href="{{ route('admin.vehicles.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-2 mb-6">Edit: {{ $vehicle->name }}</h1>

    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori Layanan</label>
                    <select name="service_category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $vehicle->service_category_id === $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach (['available', 'maintenance', 'inactive'] as $st)
                            <option value="{{ $st }}" {{ $vehicle->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kendaraan</label>
                    <input type="text" name="name" required value="{{ old('name', $vehicle->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Plat Nomor</label>
                    <input type="text" name="plate_number" required value="{{ old('plate_number', $vehicle->plate_number) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas</label>
                    <input type="number" name="capacity" required value="{{ old('capacity', $vehicle->capacity) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Dasar / Sewa Harian (Rp)</label>
                    <input type="number" name="base_price" required value="{{ old('base_price', (int) $vehicle->base_price) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            @if ($vehicle->vehicle_type === 'car')
                <div class="rounded-lg bg-indigo-50 border border-indigo-100 p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-800 mb-1">Mode Layanan Mobil</label>
                        <select name="service_mode" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="rental" {{ old('service_mode', $vehicle->service_mode ?? 'rental') === 'rental' ? 'selected' : '' }}>Hanya Sewa Harian</option>
                            <option value="travel" {{ old('service_mode', $vehicle->service_mode ?? 'rental') === 'travel' ? 'selected' : '' }}>Hanya Travel / Antar-Jemput (Taxi)</option>
                            <option value="both" {{ old('service_mode', $vehicle->service_mode ?? 'rental') === 'both' ? 'selected' : '' }}>Sewa Harian &amp; Travel (Keduanya)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-800 mb-1">Tarif Travel / Perjalanan (Rp)</label>
                        <input type="number" name="travel_price" min="0"
                               value="{{ old('travel_price', $vehicle->travel_price !== null ? (int) $vehicle->travel_price : '') }}"
                               placeholder="Kosongkan = sama dgn harga dasar"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Fasilitas (pisahkan dengan koma)</label>
                <input type="text" name="facilities" value="{{ old('facilities', implode(', ', $vehicle->facilities ?? [])) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 space-y-3">
                <p class="text-xs font-semibold uppercase text-slate-500">Foto Kendaraan (kosongkan jika tidak ingin mengganti)</p>

                @if ($previewUrl)
                    <img src="{{ $previewUrl }}" alt="{{ $vehicle->name }}" class="h-36 rounded-lg border border-slate-200 object-cover">
                @endif

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Opsi A: Upload File Gambar Baru (JPG/PNG/WEBP, maks 2 MB)</label>
                    <input type="file" name="photo" accept="image/*" class="block w-full text-xs text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Opsi B: Ganti dengan Link / URL Gambar</label>
                    <input type="url" name="photo_url" value="{{ old('photo_url', $isUrl ? $vehicle->photo_path : '') }}"
                           placeholder="https://example.com/gambar-mobil.jpg"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $vehicle->description) }}</textarea>
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
