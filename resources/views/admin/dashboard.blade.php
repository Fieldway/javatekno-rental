@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Ringkasan</h1>
        <p class="text-sm text-slate-500">Pantau transaksi, verifikasi pembayaran, dan pendapatan terverifikasi.</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-5">
        <a href="{{ route('admin.bookings.index') }}" class="tool">Kelola pemesanan</a>
        <a href="{{ route('admin.vehicles.create') }}" class="tool">+ Tambah kendaraan</a>
        <a href="{{ route('admin.schedules.index') }}" class="tool">Atur jadwal bus</a>
        <a href="{{ route('admin.reports.index') }}" class="tool">Lihat laporan</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Total Pemesanan</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-amber-600 uppercase">Menunggu Verifikasi</p>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['waiting_verification'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-emerald-600 uppercase">Pesanan Terkonfirmasi</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['confirmed_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-indigo-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-indigo-600 uppercase">Pendapatan Terverifikasi</p>
            <p class="text-2xl font-bold text-indigo-700 mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Pemesanan Terbaru</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Pemesan</th>
                        <th class="px-5 py-3">Armada</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Pembayaran</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentBookings as $booking)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono font-semibold text-indigo-700">{{ $booking->booking_code }}</td>
                            <td class="px-5 py-3">{{ $booking->customer_name }}</td>
                            <td class="px-5 py-3">{{ $booking->vehicle->name }}</td>
                            <td class="px-5 py-3 font-medium">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 uppercase text-xs font-semibold">{{ $booking->latestPayment->payment_status ?? 'pending' }}</td>
                            <td class="px-5 py-3 uppercase text-xs font-semibold">{{ $booking->booking_status }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-indigo-600 hover:underline font-medium">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada transaksi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
