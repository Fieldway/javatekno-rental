@extends('layouts.admin')

@section('title', 'Daftar Pemesanan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Pemesanan</h1>
            <p class="text-sm text-slate-500">Verifikasi bukti pembayaran dan kelola status perjalanan.</p>
        </div>

        <div class="flex flex-wrap gap-2 text-xs">
            @foreach ([null => 'Semua', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'ongoing' => 'Ongoing', 'completed' => 'Completed', 'rejected' => 'Rejected'] as $key => $label)
                <a href="{{ route('admin.bookings.index', $key ? ['status' => $key] : []) }}"
                   class="px-3 py-1.5 rounded-lg border transition {{ $activeStatus === $key ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-600 border-slate-200 hover:border-indigo-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Pemesan & WA</th>
                        <th class="px-5 py-3">Armada</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Bayar</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono font-semibold text-indigo-700">{{ $booking->booking_code }}</td>
                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-900">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->customer_whatsapp }}</p>
                            </td>
                            <td class="px-5 py-3">
                                {{ $booking->vehicle->name }}
                                <span class="text-xs text-slate-400">({{ strtoupper($booking->booking_type) }})</span>
                            </td>
                            <td class="px-5 py-3 text-xs">{{ $booking->start_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 font-medium">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-xs font-semibold uppercase">{{ $booking->latestPayment->payment_status ?? 'pending' }}</td>
                            <td class="px-5 py-3 text-xs font-semibold uppercase">{{ $booking->booking_status }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                   class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-slate-500">Tidak ada pemesanan pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $bookings->links() }}
        </div>
    </div>
@endsection
