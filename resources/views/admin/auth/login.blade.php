<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - JavaTekno Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
        <div class="text-center mb-6">
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-600 text-white font-bold mb-3">JT</span>
            <h1 class="text-xl font-bold text-slate-900">Login Administrator</h1>
            <p class="text-sm text-slate-500">Masuk untuk mengelola armada & verifikasi pesanan.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Admin</label>
                <input type="email" name="email" required autofocus value="{{ old('email') }}"
                       placeholder="admin@javatekno-rental.test"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                <span>Ingat saya</span>
            </label>
            <button type="submit"
                    class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm transition cursor-pointer">
                Masuk ke Dashboard
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">&larr; Kembali ke halaman customer</a>
        </p>
    </div>
</body>
</html>
