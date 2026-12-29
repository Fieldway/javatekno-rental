@extends('layouts.admin')

@section('title', 'Detail ' . $booking->booking_code)

@section('content')
    @php $payment = $booking->latestPayment; @endphp

    <a href="{{ route('admin.bookings.index') }}" class="inline-block text-sm text-indigo-600 hover:underline mb-4">
        &larr; Kembali ke daftar pemesanan
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Info Pesanan & Bukti Bayar --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div>
                        <p class="text-xs text-slate-500">Kode Booking</p>
                        <h1 class="text-2xl font-bold font-mono text-indigo-700">{{ $booking->booking_code }}</h1>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">
                        {{ $booking->booking_status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 text-sm">
                    <div>
                        <p class="text-slate-500">Nama Pemesan</p>
                        <p class="font-semibold">{{ $booking->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">WhatsApp & Email</p>
                        <p class="font-semibold">{{ $booking->customer_whatsapp }}</p>
                        <p class="text-xs text-slate-500">{{ $booking->customer_email ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Nomor KTP (Terenkripsi di DB)</p>
                        <p class="font-mono font-medium">{{ $booking->customer_ktp }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Armada</p>
                        <p class="font-semibold">{{ $booking->vehicle->name }} ({{ strtoupper($booking->booking_type) }})</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Lokasi / Rute</p>
                        <p class="font-medium">{{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}</p>
                        <p class="text-xs mt-0.5 space-x-2">
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->pickup_location) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">Peta Jemput</a>
                            <span class="text-slate-300">|</span>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->dropoff_location) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">Peta Tujuan</a>
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-500">Jadwal / Kursi</p>
                        @if ($booking->booking_type === 'bus' && $booking->schedule)
                            <p class="font-medium">{{ $booking->schedule->departure_at->format('d M Y, H:i') }}</p>
                            <p class="text-xs text-indigo-700 font-semibold">
                                Kursi: {{ $booking->bookingSeats->pluck('vehicleSeat.seat_number')->implode(', ') }}
                            </p>
                        @else
                            <p class="font-medium">{{ $booking->start_date->format('d M Y') }} s/d {{ $booking->end_date->format('d M Y') }}</p>
                        @endif
                    </div>
                    <div class="sm:col-span-2 pt-2 border-t border-slate-100">
                        <p class="text-slate-500">Total Tagihan</p>
                        <p class="text-2xl font-bold text-indigo-700">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h2 class="font-bold text-slate-900 mb-3">Bukti Pembayaran</h2>
                <p class="text-sm text-slate-600 mb-3">
                    Status: <strong class="uppercase">{{ $payment->payment_status ?? 'pending' }}</strong>
                    @if ($payment && $payment->verifier)
                        &bull; Diverifikasi oleh {{ $payment->verifier->name }} ({{ $payment->verified_at?->format('d M Y H:i') }})
                    @endif
                </p>

                @if ($payment && $payment->proof_image_path)
                    <a href="{{ asset('storage/' . $payment->proof_image_path) }}" target="_blank">
                        <img src="{{ asset('storage/' . $payment->proof_image_path) }}" alt="Bukti Transfer"
                             class="max-h-80 rounded-lg border border-slate-200 hover:opacity-90 transition">
                    </a>
                @else
                    <div class="rounded-lg bg-slate-50 border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                        Customer belum mengunggah bukti transfer.
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Aksi Admin & Kirim WhatsApp --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
                <h2 class="font-bold text-slate-900">Verifikasi & Status</h2>

                <a href="{{ route('bookings.ticket', $booking->booking_code) }}" target="_blank"
                   class="block w-full text-center py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
                    Cetak E-Ticket / Invoice
                </a>

                @if (!$payment || $payment->payment_status !== 'verified')
                    <form action="{{ route('admin.bookings.verify', $booking) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition cursor-pointer">
                            Verifikasi Pembayaran & Terima
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="space-y-3 pt-3 border-t border-slate-100">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Ubah Status Perjalanan</label>
                        <select name="booking_status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach (['pending', 'confirmed', 'ongoing', 'completed', 'cancelled'] as $st)
                                <option value="{{ $st }}" {{ $booking->booking_status === $st ? 'selected' : '' }}>
                                    {{ strtoupper($st) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium cursor-pointer">
                        Simpan Status
                    </button>
                </form>

                @if (!in_array($booking->booking_status, ['rejected', 'completed'], true))
                    <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="space-y-2 pt-3 border-t border-slate-100">
                        @csrf
                        <label class="block text-xs font-medium text-rose-600">Tolak Pesanan (buka kembali kursi bus)</label>
                        <textarea name="rejection_reason" rows="2" required placeholder="Alasan penolakan..."
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs"></textarea>
                        <button type="submit" class="w-full py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium cursor-pointer">
                            Tolak Pesanan
                        </button>
                    </form>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
                <h2 class="font-bold text-slate-900">Kirim Konfirmasi WhatsApp</h2>
                <p class="text-xs text-slate-500">Klik tombol di bawah untuk membuka WhatsApp dengan pesan otomatis dari template database:</p>

                @foreach ($waLinks as $wa)
                    <a href="{{ $wa['url'] }}" target="_blank" rel="noopener"
                       class="block w-full text-center py-2 px-3 rounded-lg bg-green-600 hover:bg-green-700 text-white text-xs font-semibold transition">
                        Kirim WA: {{ $wa['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
