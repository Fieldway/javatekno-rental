@extends('layouts.admin')

@section('title', 'Tambah Kendaraan')

@section('content')
    <a href="{{ route('admin.vehicles.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-2 mb-6">Tambah Kendaraan Baru</h1>

    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori Layanan</label>
                    <select name="service_category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ strtoupper($cat->vehicle_type) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipe</label>
                    <select name="vehicle_type" id="vehicle_type_select" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="car" {{ old('vehicle_type', 'car') === 'car' ? 'selected' : '' }}>Mobil</option>
                        <option value="bus" {{ old('vehicle_type') === 'bus' ? 'selected' : '' }}>Bus (kursi otomatis dibuat)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kendaraan</label>
                    <input type="text" name="name" required value="{{ old('name') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Plat Nomor</label>
                    <input type="text" name="plate_number" required value="{{ old('plate_number') }}" placeholder="AE 1234 XY" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas (kursi/orang)</label>
                    <input type="number" name="capacity" required min="1" max="80" value="{{ old('capacity', 7) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Dasar / Sewa Harian (Rp)</label>
                    <input type="number" name="base_price" required min="0" value="{{ old('base_price') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div id="car-mode-box" class="rounded-lg bg-indigo-50 border border-indigo-100 p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1">Mode Layanan Mobil</label>
                    <select name="service_mode" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="rental" {{ old('service_mode', 'rental') === 'rental' ? 'selected' : '' }}>Hanya Sewa Harian</option>
                        <option value="travel" {{ old('service_mode') === 'travel' ? 'selected' : '' }}>Hanya Travel / Antar-Jemput (Taxi)</option>
                        <option value="both" {{ old('service_mode') === 'both' ? 'selected' : '' }}>Sewa Harian &amp; Travel (Keduanya)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1">Tarif Travel / Perjalanan (Rp)</label>
                    <input type="number" name="travel_price" min="0" value="{{ old('travel_price') }}" placeholder="Kosongkan = sama dgn harga dasar"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Fasilitas (pisahkan dengan koma)</label>
                <input type="text" name="facilities" value="{{ old('facilities') }}" placeholder="AC, WiFi, USB Charger" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="available">Available</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 space-y-3">
                <p class="text-xs font-semibold uppercase text-slate-500">Foto Kendaraan (pilih salah satu)</p>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Opsi A: Upload File Gambar (JPG/PNG/WEBP, maks 2 MB)</label>
                    <input type="file" name="photo" accept="image/*" class="block w-full text-xs text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Opsi B: Tempel Link / URL Gambar</label>
                    <input type="url" name="photo_url" value="{{ old('photo_url') }}" placeholder="https://example.com/gambar-mobil.jpg"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                Simpan Kendaraan
            </button>
        </form>
    </div>

    <script>
        const typeSelect = document.getElementById('vehicle_type_select');
        const modeBox = document.getElementById('car-mode-box');
        const syncModeBox = () => {
            modeBox.style.display = typeSelect.value === 'car' ? '' : 'none';
        };
        typeSelect.addEventListener('change', syncModeBox);
        syncModeBox();
    </script>
@endsection
