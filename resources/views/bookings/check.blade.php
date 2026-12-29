@extends('layouts.app')

@section('title', 'Cek Status Pesanan - JavaTekno Rental')

@section('content')
    <div class="max-w-xl mx-auto space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h1 class="text-xl font-bold text-slate-900 mb-1">Cek Status Pemesanan</h1>
            <p class="text-sm text-slate-500 mb-5">
                Masukkan kode booking dan 4 digit terakhir nomor WhatsApp yang Anda gunakan saat memesan.
            </p>

            <form action="{{ route('bookings.check.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Booking</label>
                    <input type="text" name="booking_code" required
                           value="{{ old('booking_code', $prefillCode) }}"
                           placeholder="JT-20261220-XXXXX"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase font-mono focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">4 Digit Terakhir Nomor WhatsApp</label>
                    <input type="text" name="whatsapp_last4" required maxlength="4" pattern="[0-9]{4}"
                           value="{{ old('whatsapp_last4') }}"
                           placeholder="7890"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono focus:border-indigo-500 focus:outline-none">
                </div>
                <button type="submit"
                        class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm transition cursor-pointer">
                    Lihat Status Pesanan
                </button>
            </form>
        </div>

        @if ($booking)
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <p class="text-xs text-slate-500">Kode Booking</p>
                        <p class="text-lg font-bold font-mono text-indigo-700">{{ $booking->booking_code }}</p>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 uppercase">
                        {{ $booking->booking_status }}
                    </span>
                </div>

                <div class="text-sm space-y-1.5 text-slate-700">
                    <p>Nama: <strong>{{ $booking->customer_name }}</strong> (KTP: {{ $maskedKtp }})</p>
                    <p>Armada: <strong>{{ $booking->vehicle->name }}</strong></p>
                    <p>
                        Rute / Lokasi: {{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}
                        (<a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->pickup_location) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">Peta Jemput</a>
                        /
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->dropoff_location) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">Peta Tujuan</a>)
                    </p>
                    @if ($booking->booking_type === 'bus' && $booking->bookingSeats->isNotEmpty())
                        <p>Kursi: <strong>{{ $booking->bookingSeats->pluck('vehicleSeat.seat_number')->implode(', ') }}</strong></p>
                    @else
                        <p>Tanggal: {{ $booking->start_date->format('d M Y') }} s/d {{ $booking->end_date->format('d M Y') }}</p>
                    @endif
                    <p>Total: <strong class="text-indigo-700">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong></p>
                    <p>Status Pembayaran: <strong class="uppercase">{{ $booking->latestPayment->payment_status ?? 'pending' }}</strong></p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('bookings.payment', $booking->booking_code) }}"
                       class="inline-block text-sm font-medium text-indigo-600 hover:underline">
                        Buka halaman pembayaran / unggah bukti transfer &rarr;
                    </a>
                    <a href="{{ route('bookings.ticket', $booking->booking_code) }}" target="_blank"
                       class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                        Cetak E-Ticket / Invoice
                    </a>
                </div>
            </div>

            @if (in_array($booking->booking_status, ['confirmed', 'ongoing', 'completed'], true))
                <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-2">Rating & Ulasan Armada</h2>
                    @if ($booking->review)
                        <p class="text-sm text-slate-700">
                            Anda memberi nilai <strong>{{ $booking->review->rating }}/5</strong>.
                        </p>
                        @if ($booking->review->comment)
                            <p class="text-xs text-slate-500 mt-1">{{ $booking->review->comment }}</p>
                        @endif
                    @else
                        <form action="{{ route('bookings.review.store', $booking->booking_code) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Rating (1 sampai 5)</label>
                                <select name="rating" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    <option value="5">5 - Sangat Puas</option>
                                    <option value="4">4 - Puas</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="2">2 - Kurang</option>
                                    <option value="1">1 - Buruk</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Ulasan (Opsional)</label>
                                <textarea name="comment" rows="2" placeholder="Ceritakan pengalaman perjalanan Anda..."
                                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold cursor-pointer">
                                Kirim Ulasan
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        @endif
    </div>
@endsection
