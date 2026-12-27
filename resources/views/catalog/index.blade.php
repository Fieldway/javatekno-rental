@extends('layouts.app')

@section('title', 'Katalog Mobil & Bus - JavaTekno Rental')

@section('content')
    <section class="hero mb-6 rounded-2xl text-white p-6 sm:p-10 pb-10 grid lg:grid-cols-5 gap-8 items-center">
        <div class="lg:col-span-3">
            <h1 class="text-3xl sm:text-5xl leading-tight mb-4">Mau jalan ke mana? Kendaraannya kami siapkan.</h1>
            <p class="text-slate-300 max-w-md">Sewa mobil atau pesan kursi bus tanpa perlu membuat akun.</p>
            <a href="#armada" class="inline-block mt-5 pill on">Lihat armada</a>
        </div>
        <form method="GET" action="{{ route('vehicles.index') }}" class="lg:col-span-2 bg-white text-slate-800 rounded-2xl p-5 space-y-3">
            <div class="grid grid-cols-2 gap-1 bg-slate-100 p-1 rounded-xl">
                <label class="seg"><input type="radio" name="type" value="car" {{ $activeType !== 'bus' ? 'checked' : '' }}><span>Rental mobil</span></label>
                <label class="seg"><input type="radio" name="type" value="bus" {{ $activeType === 'bus' ? 'checked' : '' }}><span>Tiket bus</span></label>
            </div>
            <input type="hidden" name="search_by" value="name">
            <input type="text" name="q" aria-label="Nama kendaraan" placeholder="Nama kendaraan (boleh kosong)" class="w-full px-3">
            <button type="submit" class="w-full rounded-xl bg-indigo-600 text-white cursor-pointer">Cari kendaraan</button>
        </form>
        <div class="marka" aria-hidden="true"></div>
    </section>

    <form method="GET" action="{{ route('vehicles.index') }}" class="mb-6 bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1">Tipe</label>
                <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="car" {{ $activeType === 'car' ? 'selected' : '' }}>Mobil</option>
                    <option value="bus" {{ $activeType === 'bus' ? 'selected' : '' }}>Bus</option>
                </select>
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-slate-500 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $activeCategoryId === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1">Cari Berdasarkan</label>
                <select name="search_by" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="name" {{ $searchBy === 'name' ? 'selected' : '' }}>Nama</option>
                    <option value="category" {{ $searchBy === 'category' ? 'selected' : '' }}>Kategori</option>
                    <option value="plate" {{ $searchBy === 'plate' ? 'selected' : '' }}>Plat Nomor</option>
                </select>
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-slate-500 mb-1">Kata Kunci</label>
                <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Ketik pencarian..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div class="lg:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('vehicles.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div id="armada" class="scroll-mt-24 mb-4 flex flex-wrap items-center gap-2">
        <h2 class="text-2xl font-extrabold mr-auto">Pilihan armada</h2>
        @if (!$vehicles->isEmpty())
            <button type="button" id="only-fav" class="tool" aria-pressed="false">♥ Favorit saya</button>
            <select id="sort" class="tool" aria-label="Urutkan">
                <option value="">Urutan awal</option>
                <option value="low">Harga termurah</option>
                <option value="high">Harga tertinggi</option>
                <option value="cap">Kapasitas terbesar</option>
            </select>
            <button type="button" id="compare-btn" class="tool disabled:opacity-50" disabled>Bandingkan (0/3)</button>
        @endif
    </div>
    <p id="fav-empty" hidden class="mb-4 text-slate-500">Belum ada favorit. Matikan filter lalu tekan ♡ pada kendaraan.</p>

    @if ($vehicles->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
            Tidak ada kendaraan yang cocok dengan filter pencarian.
        </div>
    @else
        <div id="vehicle-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($vehicles as $vehicle)
                <article data-id="{{ $vehicle->id }}" data-name="{{ $vehicle->name }}" data-price="{{ (int) $vehicle->base_price }}" data-cap="{{ $vehicle->capacity }}"
                    data-type="{{ $vehicle->vehicle_type === 'bus' ? 'Bus' : 'Mobil' }}" data-cat="{{ $vehicle->serviceCategory->name ?? '-' }}"
                    data-label="Rp {{ number_format($vehicle->base_price, 0, ',', '.') }} {{ $vehicle->vehicle_type === 'bus' ? '/ kursi' : '/ hari' }}" class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="h-44 bg-slate-100 relative flex items-center justify-center">
                        <button type="button" class="fav" aria-label="Favorit {{ $vehicle->name }}">♡</button>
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

                        <label class="mb-3 flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" class="cmp h-4 w-4"> Bandingkan</label>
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

    <dialog id="compare">
        <h2 class="text-lg font-bold mb-3">Perbandingan kendaraan</h2>
        <div class="overflow-x-auto"><table id="compare-table" class="w-full text-sm"></table></div>
        <form method="dialog" class="mt-4 text-right"><button class="tool">Tutup</button></form>
    </dialog>

    <section class="mt-14">
        <h2 class="text-2xl font-extrabold mb-4">Cara memesan</h2>
        <ol class="grid gap-4 md:grid-cols-3">
            @foreach ([['Pilih kendaraan', 'Cari mobil atau bus, lalu tentukan tanggal atau jadwal dan kursi.'], ['Isi data dan bayar', 'Lengkapi data pemesan, transfer, lalu unggah buktinya.'], ['Terima e-tiket', 'Setelah diverifikasi admin, buka lewat menu Cek Pesanan.']] as [$title, $text])
                <li class="bg-white rounded-xl border border-slate-200 p-5">
                    <span class="inline-grid place-items-center h-10 w-10 rounded-full bg-marka font-extrabold">{{ $loop->iteration }}</span>
                    <h3 class="font-bold mt-3 mb-1">{{ $title }}</h3>
                    <p class="text-sm text-slate-600">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mt-12 max-w-3xl">
        <h2 class="text-2xl font-extrabold mb-4">Pertanyaan yang sering diajukan</h2>
        @foreach (['Apakah harus membuat akun?' => 'Tidak. Cukup isi data pemesan saat memesan.', 'Bagaimana cara mengecek pesanan?' => 'Buka menu Cek Pesanan lalu masukkan kode booking Anda.', 'Bagaimana cara membayar?' => 'Ikuti instruksi transfer di halaman pembayaran, lalu unggah bukti transfer.'] as $q => $a)
            <details class="bg-white border border-slate-200 rounded-xl p-4 mb-2">
                <summary class="font-semibold cursor-pointer">{{ $q }}</summary>
                <p class="mt-2 text-sm text-slate-600">{{ $a }}</p>
            </details>
        @endforeach
    </section>
@endsection
