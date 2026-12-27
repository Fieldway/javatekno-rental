@extends('layouts.admin')

@section('title', 'Daftar Pemesanan')

@section('content')
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-900">Daftar Pemesanan</h1>
        <p class="text-sm text-slate-500">Verifikasi bukti pembayaran dan kelola status perjalanan.</p>
    </div>

    <form method="GET" class="mb-5 bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-3 items-end">
            <div class="xl:col-span-3">
                <label class="block text-xs text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua Status</option>
                    @foreach (['pending', 'confirmed', 'ongoing', 'completed', 'rejected', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ $activeStatus === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="xl:col-span-3">
                <label class="block text-xs text-slate-500 mb-1">Cari Berdasarkan</label>
                <select name="search_by" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="booking_code" {{ $searchBy === 'booking_code' ? 'selected' : '' }}>Kode Booking</option>
                    <option value="customer_name" {{ $searchBy === 'customer_name' ? 'selected' : '' }}>Nama Pemesan</option>
                    <option value="customer_whatsapp" {{ $searchBy === 'customer_whatsapp' ? 'selected' : '' }}>Nomor WhatsApp</option>
                    <option value="vehicle" {{ $searchBy === 'vehicle' ? 'selected' : '' }}>Nama Kendaraan</option>
                </select>
            </div>
            <div class="xl:col-span-4">
                <label class="block text-xs text-slate-500 mb-1">Kata Kunci</label>
                <input type="text" name="q" value="{{ $q }}" placeholder="Ketik kode / nama..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div class="xl:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs">Reset</a>
            </div>
        </div>
    </form>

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
                            <td colspan="8" class="px-5 py-8 text-center text-slate-500">Tidak ada pemesanan sesuai filter.</td>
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
