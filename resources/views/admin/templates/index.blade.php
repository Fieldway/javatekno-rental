@extends('layouts.admin')

@section('title', 'Template WhatsApp')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Template Pesan WhatsApp</h1>
    <p class="text-sm text-slate-500 mb-6">
        Placeholder yang tersedia: <code>{nama}</code>, <code>{kode_booking}</code>, <code>{kendaraan}</code>, <code>{total}</code>, <code>{catatan}</code>.
    </p>

    <div class="space-y-4">
        @foreach ($templates as $template)
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <form action="{{ route('admin.templates.update', $template) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <input type="text" name="name" value="{{ $template->name }}" required
                               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold">
                        <span class="text-xs font-mono text-slate-500">Kode: {{ $template->code }}</span>
                    </div>
                    <textarea name="body" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">{{ $template->body }}</textarea>
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                            <input type="checkbox" name="is_active" value="1" {{ $template->is_active ? 'checked' : '' }}>
                            Aktif
                        </label>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold cursor-pointer">
                            Simpan Template
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
@endsection
