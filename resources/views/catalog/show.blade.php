@extends('layouts.app')

@section('title', $vehicle->name . ' - JavaTekno Rental')

@section('content')
    <a href="{{ route('vehicles.index', ['type' => $vehicle->vehicle_type]) }}"
       class="inline-flex items-center gap-1 text-sm text-indigo-600 hover:underline mb-5">
        &larr; Kembali ke daftar {{ $vehicle->vehicle_type === 'bus' ? 'bus' : 'mobil' }}
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Detail Kendaraan --}}
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="h-52 bg-slate-100 flex items-center justify-center">
                    @if ($vehicle->photo_path)
                        <img src="{{ asset('storage/' . $vehicle->photo_path) }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-slate-400 text-sm">
                            {{ $vehicle->vehicle_type === 'bus' ? '🚌 Foto Bus' : '🚗 Foto Mobil' }}
                        </span>
                    @endif
                </div>
                <div class="p-5">
                    <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full mb-2 {{ $vehicle->vehicle_type === 'bus' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800' }}">
                        {{ $vehicle->serviceCategory->name ?? strtoupper($vehicle->vehicle_type) }}
                    </span>
                    <h1 class="text-xl font-bold text-slate-900">{{ $vehicle->name }}</h1>
                    <p class="text-sm text-slate-500 mt-1">Plat: {{ $vehicle->plate_number }} &bull; Kapasitas {{ $vehicle->capacity }} {{ $vehicle->vehicle_type === 'bus' ? 'kursi' : 'orang' }}</p>

                    @if ($vehicle->description)
                        <p class="text-sm text-slate-600 mt-3">{{ $vehicle->description }}</p>
                    @endif

                    @if (!empty($vehicle->facilities))
                        <div class="mt-4">
                            <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Fasilitas</h2>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($vehicle->facilities as $facility)
                                    <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md">{{ $facility }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <p class="text-xs text-slate-500">{{ $vehicle->vehicle_type === 'bus' ? 'Tarif Dasar / Kursi' : 'Tarif Sewa / Hari' }}</p>
                        <p class="text-2xl font-bold text-indigo-700">Rp {{ number_format($vehicle->base_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pilih Jadwal & Kursi (Bus) atau Tanggal & Lokasi (Mobil) --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                @if ($vehicle->vehicle_type === 'bus')
                    <h2 class="text-lg font-bold text-slate-900 mb-1">1. Pilih Jadwal Keberangkatan</h2>
                    <p class="text-sm text-slate-500 mb-4">Klik salah satu jadwal untuk melihat ketersediaan kursi.</p>

                    @if ($schedules->isEmpty())
                        <div class="rounded-lg bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
                            Belum ada jadwal keberangkatan aktif untuk bus ini.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                            @foreach ($schedules as $schedule)
                                @php $isSelected = $selectedSchedule && $selectedSchedule->id === $schedule->id; @endphp
                                <a href="{{ route('vehicles.show', ['vehicle' => $vehicle->slug, 'schedule_id' => $schedule->id]) }}"
                                   class="block rounded-lg border p-4 transition {{ $isSelected ? 'border-indigo-600 bg-indigo-50 ring-1 ring-indigo-600' : 'border-slate-200 hover:border-indigo-300' }}">
                                    <p class="font-semibold text-slate-900">
                                        {{ $schedule->route->origin }} &rarr; {{ $schedule->route->destination }}
                                    </p>
                                    <p class="text-xs text-slate-600 mt-1">
                                        Berangkat: {{ $schedule->departure_at->format('d M Y, H:i') }}
                                    </p>
                                    <p class="text-sm font-bold text-indigo-700 mt-2">
                                        Rp {{ number_format($schedule->price_per_seat, 0, ',', '.') }} / kursi
                                    </p>
                                </a>
                            @endforeach
                        </div>

                        @if ($selectedSchedule)
                            <h2 class="text-lg font-bold text-slate-900 mb-1">2. Pilih Nomor Kursi</h2>
                            <p class="text-sm text-slate-500 mb-4">
                                Kursi berwarna abu-abu sudah dipesan orang lain. Klik kursi putih untuk memilih.
                            </p>

                            <div class="flex flex-wrap gap-4 text-xs text-slate-600 mb-4">
                                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded border border-slate-300 bg-white"></span> Tersedia</span>
                                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-indigo-600"></span> Dipilih</span>
                                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-slate-300"></span> Terpesan</span>
                            </div>

                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 max-w-md">
                                <div class="text-right text-xs font-medium text-slate-500 mb-3 pb-2 border-b border-dashed border-slate-300">
                                    Depan / Sopir
                                </div>

                                <div class="grid grid-cols-4 gap-3" id="seat-grid" data-price="{{ (int) $selectedSchedule->price_per_seat }}">
                                    @foreach ($vehicle->seats as $seat)
                                        @php $isBooked = in_array($seat->id, $bookedSeatIds, true); @endphp
                                        <label class="relative block">
                                            <input type="checkbox"
                                                   name="seat_ids[]"
                                                   value="{{ $seat->id }}"
                                                   data-label="{{ $seat->seat_number }}"
                                                   class="peer sr-only seat-checkbox"
                                                   {{ $isBooked ? 'disabled' : '' }}>
                                            <span class="flex h-11 items-center justify-center rounded-lg border text-sm font-semibold transition
                                                {{ $isBooked
                                                    ? 'bg-slate-200 border-slate-300 text-slate-400 cursor-not-allowed'
                                                    : 'bg-white border-slate-300 text-slate-700 cursor-pointer hover:border-indigo-400 peer-checked:bg-indigo-600 peer-checked:border-indigo-600 peer-checked:text-white' }}">
                                                {{ $seat->seat_number }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-6 p-4 rounded-lg bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                                <div>
                                    <p class="text-slate-600">Kursi dipilih: <strong id="selected-seats-label" class="text-slate-900">Belum ada</strong></p>
                                    <p class="text-slate-600">Estimasi total: <strong id="selected-seats-total" class="text-indigo-700">Rp 0</strong></p>
                                </div>
                                <span class="text-xs px-3 py-1.5 rounded-lg bg-indigo-100 text-indigo-700 font-medium">
                                    Form checkout aktif di Langkah 4
                                </span>
                            </div>
                        @endif
                    @endif
                @else
                    <h2 class="text-lg font-bold text-slate-900 mb-1">Pilih Tanggal Sewa & Lokasi</h2>
                    <p class="text-sm text-slate-500 mb-5">Hitung estimasi biaya sewa mobil sebelum lanjut ke formulir pemesanan.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="car-calc" data-price="{{ (int) $vehicle->base_price }}">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                            <input type="date" id="start_date" min="{{ now()->toDateString() }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Selesai</label>
                            <input type="date" id="end_date" min="{{ now()->toDateString() }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi Penjemputan</label>
                            <input type="text" placeholder="Contoh: Alun-Alun Ponorogo"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi Pengembalian</label>
                            <input type="text" placeholder="Contoh: Bandara Juanda Surabaya"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="mt-6 p-4 rounded-lg bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <p class="text-slate-600">Durasi: <strong id="car-days" class="text-slate-900">0 hari</strong></p>
                            <p class="text-slate-600">Estimasi total: <strong id="car-total" class="text-indigo-700">Rp 0</strong></p>
                        </div>
                        <span class="text-xs px-3 py-1.5 rounded-lg bg-indigo-100 text-indigo-700 font-medium">
                            Form checkout aktif di Langkah 4
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const formatRupiah = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num);

    // Logika hitung estimasi kursi bus
    const seatGrid = document.getElementById('seat-grid');
    if (seatGrid) {
        const pricePerSeat = parseInt(seatGrid.dataset.price || '0', 10);
        const labelEl = document.getElementById('selected-seats-label');
        const totalEl = document.getElementById('selected-seats-total');

        seatGrid.addEventListener('change', () => {
            const checked = Array.from(seatGrid.querySelectorAll('.seat-checkbox:checked'));
            const labels = checked.map((el) => el.dataset.label);
            labelEl.textContent = labels.length ? labels.join(', ') : 'Belum ada';
            totalEl.textContent = formatRupiah(labels.length * pricePerSeat);
        });
    }

    // Logika hitung estimasi hari sewa mobil
    const carCalc = document.getElementById('car-calc');
    if (carCalc) {
        const pricePerDay = parseInt(carCalc.dataset.price || '0', 10);
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const daysEl = document.getElementById('car-days');
        const totalEl = document.getElementById('car-total');

        const recalc = () => {
            if (!startInput.value || !endInput.value) return;
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            const diffDays = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
            const days = diffDays > 0 ? diffDays : 0;
            daysEl.textContent = days + ' hari';
            totalEl.textContent = formatRupiah(days * pricePerDay);
        };

        startInput.addEventListener('change', recalc);
        endInput.addEventListener('change', recalc);
    }
</script>
@endpush
