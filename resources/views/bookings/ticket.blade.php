<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket & Invoice {{ $booking->booking_code }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-8 px-4 print:bg-white print:py-0 print:px-0">
    @php
        $payment = $booking->latestPayment;
        $isPaid = $payment && $payment->payment_status === 'verified';
        $qrPayload = route('bookings.check', ['code' => $booking->booking_code]);
    @endphp

    <div class="max-w-2xl mx-auto">
        {{-- Tombol aksi (disembunyikan saat dicetak / Save as PDF) --}}
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4 print:hidden">
            <a href="{{ url()->previous() }}" class="text-sm text-indigo-600 hover:underline">
                &larr; Kembali
            </a>
            <button type="button" onclick="window.print()"
                    class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>

        {{-- Lembar E-Ticket & Invoice --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden print:shadow-none print:border-slate-300">
            {{-- Header --}}
            <div class="bg-slate-900 text-white px-6 py-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">JavaTekno Rental</p>
                    <h1 class="text-xl font-bold mt-0.5">
                        {{ $booking->booking_type === 'bus' ? 'E-Ticket & Invoice Bus' : 'Invoice Penyewaan Mobil' }}
                    </h1>
                    <p class="text-xs text-slate-300 mt-1 font-mono">Kode Booking: {{ $booking->booking_code }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide {{ $isPaid ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-slate-900' }}">
                    {{ $isPaid ? 'LUNAS' : 'BELUM LUNAS' }}
                </span>
            </div>

            {{-- Isi Utama --}}
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm pb-5 border-b border-dashed border-slate-300">
                    <div>
                        <p class="text-xs uppercase text-slate-400">Nama Pemesan</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $booking->customer_name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">KTP: {{ $maskedKtp }}</p>
                        <p class="text-xs text-slate-500">WA: {{ $booking->customer_whatsapp }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-slate-400">Armada</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $booking->vehicle->name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Plat: {{ $booking->vehicle->plate_number }} &bull; {{ strtoupper($booking->booking_type) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-slate-400">Rute / Lokasi</p>
                        <p class="font-medium text-slate-800 mt-0.5">
                            {{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-slate-400">
                            {{ $booking->booking_type === 'bus' ? 'Jadwal & Nomor Kursi' : 'Periode Sewa' }}
                        </p>
                        @if ($booking->booking_type === 'bus' && $booking->schedule)
                            <p class="font-medium text-slate-800 mt-0.5">
                                {{ $booking->schedule->departure_at->format('d M Y, H:i') }} WIB
                            </p>
                            <p class="text-xs font-bold text-indigo-700 mt-0.5">
                                Kursi: {{ $booking->bookingSeats->pluck('vehicleSeat.seat_number')->implode(', ') }}
                            </p>
                        @else
                            <p class="font-medium text-slate-800 mt-0.5">
                                {{ $booking->start_date->format('d M Y') }} s/d {{ $booking->end_date->format('d M Y') }}
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Rincian Biaya --}}
                <div class="text-sm space-y-2">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($booking->subtotal_amount, 0, ',', '.') }}</span>
                    </div>
                    @if ($booking->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Diskon</span>
                            <span>- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-bold text-slate-900 pt-2 border-t border-slate-200">
                        <span>Total Pembayaran</span>
                        <span class="text-indigo-700">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-slate-500">
                        Metode: {{ config('payment.methods.' . ($payment->payment_method ?? '') . '.label', str_replace('_', ' ', strtoupper($payment->payment_method ?? 'manual_transfer'))) }}
                        @if ($payment && $payment->verified_at)
                            &bull; Diverifikasi: {{ $payment->verified_at->format('d M Y, H:i') }} WIB
                        @endif
                    </p>
                </div>

                {{-- QR Code Verifikasi --}}
                <div class="flex flex-col sm:flex-row items-center gap-4 pt-5 border-t border-dashed border-slate-300">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($qrPayload) }}"
                         alt="QR Code {{ $booking->booking_code }}"
                         class="w-24 h-24 rounded-lg border border-slate-200 p-1 bg-white">
                    <div class="text-xs text-slate-600 text-center sm:text-left space-y-1">
                        <p class="font-semibold text-slate-900">Verifikasi Tiket Digital</p>
                        <p>Pindai QR code atau kunjungi halaman <strong>Cek Pesanan</strong> dengan kode booking <strong>{{ $booking->booking_code }}</strong> dan 4 digit terakhir WhatsApp pemesan.</p>
                        <p class="text-slate-400">Dicetak pada {{ now()->format('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
