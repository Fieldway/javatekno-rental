@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Laporan Transaksi & Pendapatan</h1>
            <p class="text-sm text-slate-500">Rekap transaksi berdasarkan rentang tanggal.</p>
        </div>

        <form method="GET" class="flex flex-wrap items-end gap-2">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Dari</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
            </div>
            <button type="submit" class="px-4 py-1.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold cursor-pointer">Filter</button>
            <button type="button" onclick="window.print()" class="px-4 py-1.5 rounded-lg bg-slate-800 text-white text-sm font-semibold cursor-pointer">Cetak</button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-indigo-200 p-5 shadow-sm">
            <p class="text-xs uppercase font-medium text-indigo-600">Total Pendapatan Terverifikasi</p>
            <p class="text-2xl font-bold text-indigo-700 mt-1">Rp {{ number_format($verifiedRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs uppercase font-medium text-slate-500">Pendapatan Mobil</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">Rp {{ number_format($carRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs uppercase font-medium text-slate-500">Pendapatan Bus</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">Rp {{ number_format($busRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Pemesan</th>
                    <th class="px-5 py-3">Armada</th>
                    <th class="px-5 py-3">Status Bayar</th>
                    <th class="px-5 py-3 text-right">Nominal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="px-5 py-3 text-xs">{{ $booking->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-3 font-mono font-semibold">{{ $booking->booking_code }}</td>
                        <td class="px-5 py-3">{{ $booking->customer_name }}</td>
                        <td class="px-5 py-3">{{ $booking->vehicle->name }} ({{ strtoupper($booking->booking_type) }})</td>
                        <td class="px-5 py-3 uppercase text-xs font-semibold">{{ $booking->latestPayment->payment_status ?? 'pending' }}</td>
                        <td class="px-5 py-3 text-right font-medium">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Tidak ada transaksi pada rentang tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
