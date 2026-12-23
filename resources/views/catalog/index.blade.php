@extends('layouts.app')

@section('title', 'Katalog Mobil & Bus - JavaTekno Rental')

@section('content')
    <section class="mb-8 rounded-2xl bg-gradient-to-r from-indigo-700 to-blue-600 text-white p-8 shadow-sm">
        <h1 class="text-2xl sm:text-3xl font-bold mb-2">Sewa Mobil & Tiket Bus Online</h1>
        <p class="text-indigo-100 max-w-2xl text-sm sm:text-base">
            Pilih kendaraan favoritmu, tentukan tanggal atau jadwal & kursi bus, lalu pesan langsung tanpa perlu membuat akun.
        </p>

        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('vehicles.index') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition {{ !$activeType ? 'bg-white text-indigo-700' : 'bg-indigo-600/60 text-white hover:bg-indigo-500' }}">
                Semua ({{ $vehicles->count() }})
            </a>
            <a href="{{ route('vehicles.index', ['type' => 'car']) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $activeType === 'car' ? 'bg-white text-indigo-700' : 'bg-indigo-600/60 text-white hover:bg-indigo-500' }}">
                Rental Mobil
            </a>
            <a href="{{ route('vehicles.index', ['type' => 'bus']) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $activeType === 'bus' ? 'bg-white text-indigo-700' : 'bg-indigo-600/60 text-white hover:bg-indigo-500' }}">
                Tiket Bus
            </a>
        </div>
    </section>

    @if ($vehicles->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
            Belum ada kendaraan tersedia pada kategori ini.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($vehicles as $vehicle)
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="h-44 bg-slate-100 relative flex items-center justify-center">
                        @if ($vehicle->photo_path)
                            <img src="{{ \Illuminate\Support\Str::startsWith($vehicle->photo_path, ['http://', 'https://']) ? $vehicle->photo_path : asset('storage/' . $vehicle->photo_path) }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-slate-400 text-sm font-medium">
                                {{ $vehicle->vehicle_type === 'bus' ? 'Armada Bus' : 'Armada Mobil' }}
                            </span>
                        @endif
                        <span class="absolute top-3 left-3 text-xs font-semibold px-2.5 py-1 rounded-full {{ $vehicle->vehicle_type === 'bus' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800' }}">
                            {{ $vehicle->vehicle_type === 'bus' ? 'Bus' : 'Mobil' }}
                        </span>
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <p class="text-xs text-slate-500 mb-1">{{ $vehicle->serviceCategory->name ?? '-' }}</p>
                        <h2 class="text-lg font-bold text-slate-900 mb-2">{{ $vehicle->name }}</h2>

                        <p class="text-sm text-slate-600 mb-3">
                            Kapasitas: <span class="font-semibold">{{ $vehicle->capacity }} {{ $vehicle->vehicle_type === 'bus' ? 'kursi' : 'penumpang' }}</span>
                            &bull; Plat: {{ $vehicle->plate_number }}
                        </p>

                        @if (!empty($vehicle->facilities))
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach (array_slice($vehicle->facilities, 0, 4) as $facility)
                                    <span class="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded">{{ $facility }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs text-slate-500">
                                    {{ $vehicle->vehicle_type === 'bus' ? 'Mulai dari / kursi' : 'Harga / hari' }}
                                </p>
                                <p class="text-base font-bold text-indigo-700">
                                    Rp {{ number_format($vehicle->base_price, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('vehicles.show', $vehicle->slug) }}"
                               class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
                                Detail & Pesan
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
