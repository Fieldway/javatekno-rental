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
        $isVerified = $payment && $payment->payment_status === 'verified';
        $qrisPayload = 'QRIS|JAVATEKNO|' . $booking->booking_code . '|' . (int) $booking->total_amount;
    @endphp

    <div class="max-w-3xl mx-auto space-y-6">
        {{-- Ringkasan Booking --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Kode Booking Anda</p>
                    <h1 class="text-2xl font-bold text-indigo-700 font-mono">{{ $booking->booking_code }}</h1>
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
                    <p class="text-xs mt-1 space-x-2">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->pickup_location) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">Peta Jemput</a>
                        <span class="text-slate-300">|</span>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->dropoff_location) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">Peta Tujuan</a>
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
                    <p class="text-slate-500">Total yang Harus Dibayar</p>
                    <div class="flex items-center gap-2">
                        <p class="text-xl font-bold text-indigo-700">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                        <button type="button" onclick="copyText('{{ (int) $booking->total_amount }}', this)"
                                class="text-xs px-2 py-0.5 rounded border border-slate-300 text-slate-600 hover:bg-slate-100 cursor-pointer">
                            Salin
                        </button>
                    </div>
                    @if ($booking->discount_amount > 0)
                        <p class="text-xs text-emerald-700">Diskon ({{ $booking->voucher_code }}): -Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</p>
                    @endif
                    <p class="text-xs text-slate-500">Metode: <strong>{{ $activeMethod['label'] }}</strong></p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
                <p class="text-xs text-slate-500">
                    Simpan kode booking <strong>{{ $booking->booking_code }}</strong> dan 4 digit terakhir WA (<strong>{{ substr($booking->customer_whatsapp, -4) }}</strong>) untuk cek status.
                </p>
                <a href="{{ route('bookings.ticket', $booking->booking_code) }}" target="_blank"
                   class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                    Lihat / Cetak E-Ticket &amp; Invoice
                </a>
            </div>
        </div>

        {{-- Tujuan Pembayaran (Transfer Bank / QRIS) --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Tujuan Pembayaran: {{ $activeMethod['label'] }}</h2>
                    <p class="text-xs text-slate-500">Mode simulasi/testing. Anda dapat mengganti nomor rekening asli di <code>config/payment.php</code>.</p>
                </div>
            </div>

            @if (!$isVerified)
                <form action="{{ route('bookings.change-method', $booking->booking_code) }}" method="POST" class="flex flex-wrap items-center gap-2 text-xs">
                    @csrf
                    @method('PATCH')
                    <label class="text-slate-500">Ganti metode:</label>
                    <select name="payment_method" onchange="this.form.submit()"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium">
                        @foreach ($paymentMethods as $key => $method)
                            <option value="{{ $key }}" {{ $activeMethodKey === $key ? 'selected' : '' }}>
                                {{ $method['label'] }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif

            @if ($activeMethod['type'] === 'qris')
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 flex flex-col items-center text-center space-y-3">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500">QRIS Standard (Simulasi)</p>
                    <p class="font-bold text-slate-900">{{ $activeMethod['merchant_name'] }}</p>
                    <p class="text-xs font-mono text-slate-500">NMID: {{ $activeMethod['nmid'] }}</p>

                    @if (!empty($activeMethod['qris_image_url']))
                        <img src="{{ $activeMethod['qris_image_url'] }}" alt="QRIS {{ $activeMethod['merchant_name'] }}"
                             class="w-56 h-56 rounded-xl border border-slate-300 bg-white p-2 object-contain">
                    @else
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($qrisPayload) }}"
                             alt="QRIS Simulasi {{ $booking->booking_code }}"
                             class="w-56 h-56 rounded-xl border border-slate-300 bg-white p-3">
                    @endif

                    <p class="text-sm font-semibold text-indigo-700">Nominal: Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                </div>
            @else
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5 space-y-3">
                    <div>
                        <p class="text-xs text-slate-500">Nama Bank</p>
                        <p class="font-bold text-slate-900">{{ $activeMethod['bank_name'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Nomor Rekening Tujuan</p>
                        <div class="flex flex-wrap items-center gap-3 mt-0.5">
                            <p class="text-2xl font-bold font-mono tracking-wider text-indigo-700">{{ $activeMethod['account_number'] }}</p>
                            <button type="button" onclick="copyText('{{ $activeMethod['account_number'] }}', this)"
                                    class="px-3 py-1 rounded-lg bg-white border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-100 cursor-pointer">
                                Salin Rekening
                            </button>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Atas Nama</p>
                        <p class="font-semibold text-slate-900">{{ $activeMethod['account_name'] }}</p>
                    </div>
                </div>
            @endif

            <div class="text-sm text-slate-700">
                <p class="font-semibold text-slate-900 mb-1.5">Langkah Pembayaran</p>
                <ol class="list-decimal list-inside space-y-1 text-xs sm:text-sm text-slate-600">
                    @foreach ($activeMethod['instructions'] as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>
            </div>
        </div>

        {{-- Upload Bukti Transfer / QRIS --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-2">Upload Bukti Pembayaran</h2>

            @if ($payment && $payment->proof_image_path)
                <div class="mb-4">
                    <p class="text-sm text-slate-600 mb-2">Bukti yang sudah diunggah:</p>
                    <img src="{{ asset('storage/' . $payment->proof_image_path) }}" alt="Bukti Pembayaran"
                         class="max-h-64 rounded-lg border border-slate-200">
                </div>
            @endif

            @if (!$isVerified)
                <form action="{{ route('bookings.upload-proof', $booking->booking_code) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Foto / Screenshot Bukti (JPG/PNG/WEBP, maks 2 MB)</label>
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

@push('scripts')
<script>
    function copyText(text, btn) {
        navigator.clipboard?.writeText(text).then(() => {
            const old = btn.textContent;
            btn.textContent = 'Tersalin';
            setTimeout(() => btn.textContent = old, 1500);
        });
    }
</script>
@endpush
