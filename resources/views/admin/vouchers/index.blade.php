@extends('layouts.admin')

@section('title', 'Voucher & Diskon')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Voucher & Diskon</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-4">Tambah Voucher</h2>
            <form action="{{ route('admin.vouchers.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kode Voucher *</label>
                    <input type="text" name="code" required value="{{ old('code') }}" placeholder="HEMAT10"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase font-mono">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Promo *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Diskon Akhir Tahun"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tipe</label>
                        <select name="discount_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="percent">Persen (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nilai *</label>
                        <input type="number" name="discount_value" required min="1" value="{{ old('discount_value', 10) }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Min. Order (Rp)</label>
                        <input type="number" name="min_order_amount" min="0" value="{{ old('min_order_amount', 0) }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Maks. Diskon (Rp)</label>
                        <input type="number" name="max_discount_amount" min="0" value="{{ old('max_discount_amount') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Kuota Pakai</label>
                        <input type="number" name="usage_limit" min="1" placeholder="Tanpa batas"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Berlaku Sampai</label>
                        <input type="date" name="valid_until" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                    Simpan Voucher
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Diskon</th>
                        <th class="px-5 py-3">Min. Order</th>
                        <th class="px-5 py-3">Terpakai</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td class="px-5 py-3">
                                <p class="font-mono font-bold text-indigo-700">{{ $voucher->code }}</p>
                                <p class="text-xs text-slate-500">{{ $voucher->name }}</p>
                            </td>
                            <td class="px-5 py-3 text-xs font-semibold">
                                {{ $voucher->discount_type === 'percent' ? (float) $voucher->discount_value . '%' : 'Rp ' . number_format($voucher->discount_value, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3 text-xs">Rp {{ number_format($voucher->min_order_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-xs">
                                {{ $voucher->used_count }} / {{ $voucher->usage_limit ?? 'Bebas' }}
                            </td>
                            <td class="px-5 py-3 text-xs font-semibold">{{ $voucher->is_active ? 'AKTIF' : 'NONAKTIF' }}</td>
                            <td class="px-5 py-3 text-right">
                                <form action="{{ route('admin.vouchers.toggle', $voucher) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs text-indigo-600 hover:underline cursor-pointer">
                                        {{ $voucher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada voucher.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
