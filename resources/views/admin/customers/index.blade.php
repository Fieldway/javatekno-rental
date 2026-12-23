@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Pelanggan</h1>
            <p class="text-sm text-slate-500">Rekap pelanggan otomatis dari seluruh transaksi pemesanan.</p>
        </div>

        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / WhatsApp..."
                   class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                Cari
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Nama Pelanggan</th>
                    <th class="px-5 py-3">WhatsApp</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Jumlah Pesanan</th>
                    <th class="px-5 py-3">Total Transaksi Aktif</th>
                    <th class="px-5 py-3">Terakhir Pesan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-semibold text-slate-900">{{ $customer->customer_name }}</td>
                        <td class="px-5 py-3 font-mono text-xs">
                            <a href="https://wa.me/{{ $customer->customer_whatsapp }}" target="_blank" rel="noopener"
                               class="text-indigo-600 hover:underline">
                                {{ $customer->customer_whatsapp }}
                            </a>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $customer->customer_email ?: '-' }}</td>
                        <td class="px-5 py-3 font-medium">{{ $customer->total_bookings }}</td>
                        <td class="px-5 py-3 font-medium">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-xs text-slate-500">
                            {{ \Carbon\Carbon::parse($customer->last_booking_at)->format('d M Y, H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-5 py-4 border-t border-slate-100">
            {{ $customers->links() }}
        </div>
    </div>
@endsection
