@extends('layouts.app')

@section('title', 'Pembayaran ' . $booking->booking_code)

@section('content')
    @php
        $payment = $booking->latestPayment;
        $statusLabel = [
            'pending' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-800'],
            'waiting_verification' => ['Menunggu Verifikasi Admin', 'bg-sky-100 text-sky-800'],
            'verified' => ['Terverifikasi / Lunas', 'bg-emerald-100 text-emerald-800'],
            'rejected' => ['Ditolak', 'bg-rose-100 text-rose-800'],
            'expired' => ['Kedaluwarsa', 'bg-slate-200 text-slate-700'],
        ];
        $badge = $statusLabel[$payment->payment_status ?? 'pending'] ?? ['Pending', 'bg-slate-100 text-slate-700'];
    @endphp

    <div class="max-w-3xl mx-auto space-y-6">
        @php $status = $payment->payment_status ?? 'pending'; $now = ['waiting_verification' => 2, 'verified' => 3][$status] ?? 1; @endphp
        @if ($status !== 'expired')
            <ol class="flex gap-2" aria-label="Tahap pemesanan">
                @foreach (['Dipesan', 'Bayar', 'Verifikasi', 'E-tiket'] as $step)
                    <li class="step {{ $loop->index <= $now ? 'done' : '' }}">{{ $step }}</li>
                @endforeach
            </ol>
        @endif
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Kode Booking Anda</p>
                    <h1 class="text-2xl font-bold text-indigo-700 font-mono">{{ $booking->booking_code }}</h1>
                    <button type="button" class="tool mt-2" data-copy="{{ $booking->booking_code }}">Salin kode</button>
                </div>
                <span class="self-start text-xs font-semibold px-3 py-1.5 rounded-full {{ $badge[1] }}">
                    {{ $badge[0] }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4 text-sm">
                <div>
                    <p class="text-slate-500">Pemesan</p>
                    <p class="font-semibold text-slate-900">{{ $booking->customer_name }}</p>
                    <p class="text-xs text-slate-500">KTP: {{ $maskedKtp }} &bull; WA: {{ $booking->customer_whatsapp }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Armada</p>
                    <p class="font-semibold text-slate-900">{{ $booking->vehicle->name }}</p>
                    <p class="text-xs text-slate-500">
                        {{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}
                    </p>
                </div>
                <div>
                    <p class="text-slate-500">Jadwal / Tanggal</p>
                    @if ($booking->booking_type === 'bus' && $booking->schedule)
                        <p class="font-semibold text-slate-900">{{ $booking->schedule->departure_at->format('d M Y, H:i') }}</p>
                        <p class="text-xs text-slate-500">
                            Kursi: {{ $booking->bookingSeats->pluck('vehicleSeat.seat_number')->implode(', ') }}
                        </p>
                    @else
                        <p class="font-semibold text-slate-900">
                            {{ $booking->start_date->format('d M Y') }} s/d {{ $booking->end_date->format('d M Y') }}
                        </p>
                    @endif
                </div>
                <div>
                    <p class="text-slate-500">Total Pembayaran</p>
                    <p class="text-xl font-bold text-indigo-700">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-500">Metode: Transfer Manual</p>
                </div>
            </div>

            <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 text-sm">
                <p class="font-semibold text-slate-900 mb-1">Instruksi Transfer (Mode Simulasi)</p>
                <p class="text-slate-600">Bank BCA: <strong>1234-5678-9012</strong> a.n. JavaTekno Rental <button type="button" class="tool ml-2" data-copy="123456789012">Salin rekening</button></p>
                <p class="text-xs text-slate-500 mt-1">
                    Simpan kode booking <strong>{{ $booking->booking_code }}</strong> dan 4 digit terakhir WA Anda (<strong>{{ substr($booking->customer_whatsapp, -4) }}</strong>) untuk mengecek status kapan saja.
                </p>
                <div class="mt-3">
                    <a href="{{ route('bookings.ticket', $booking->booking_code) }}" target="_blank"
                       class="inline-block px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                        Lihat / Cetak E-Ticket &amp; Invoice
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-2">Upload Bukti Transfer</h2>

            @if ($payment && $payment->proof_image_path)
                <div class="mb-4">
                    <p class="text-sm text-slate-600 mb-2">Bukti yang sudah diunggah:</p>
                    <img src="{{ asset('storage/' . $payment->proof_image_path) }}" alt="Bukti Transfer"
                         class="max-h-64 rounded-lg border border-slate-200">
                </div>
            @endif

            @if (!$payment || $payment->payment_status !== 'verified')
                <form action="{{ route('bookings.upload-proof', $booking->booking_code) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Foto Bukti (JPG/PNG/WEBP, maks 2 MB)</label>
                        <input type="file" name="proof_image" accept="image/*" required
                               class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100">
                    </div>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition cursor-pointer">
                        Unggah Bukti Pembayaran
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
