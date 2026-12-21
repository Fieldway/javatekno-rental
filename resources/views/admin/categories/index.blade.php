@extends('layouts.admin')

@section('title', 'Kategori Layanan')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Kategori Layanan</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-4">Tambah Kategori</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Layanan</label>
                    <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tipe Kendaraan</label>
                    <select name="vehicle_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="car">Mobil</option>
                        <option value="bus">Bus</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                    Simpan Kategori
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Tipe</th>
                        <th class="px-5 py-3">Armada</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $category->name }}</td>
                            <td class="px-5 py-3 uppercase text-xs">{{ $category->vehicle_type }}</td>
                            <td class="px-5 py-3">{{ $category->vehicles_count }}</td>
                            <td class="px-5 py-3 text-xs font-semibold">{{ $category->is_active ? 'AKTIF' : 'NONAKTIF' }}</td>
                            <td class="px-5 py-3 text-right">
                                <form action="{{ route('admin.categories.toggle', $category) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs text-indigo-600 hover:underline cursor-pointer">
                                        {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
