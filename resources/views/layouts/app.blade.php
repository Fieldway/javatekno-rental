<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JavaTekno Rental - Mobil & Bus')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-indigo-700">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white text-sm">JT</span>
                <span>JavaTekno Rental</span>
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium text-slate-600">
                <a href="{{ route('vehicles.index') }}" class="hover:text-indigo-600">Semua Armada</a>
                <a href="{{ route('vehicles.index', ['type' => 'car']) }}" class="hover:text-indigo-600">Rental Mobil</a>
                <a href="{{ route('vehicles.index', ['type' => 'bus']) }}" class="hover:text-indigo-600">Tiket Bus</a>
                <span class="text-slate-300">|</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Pesan Tanpa Login
                </span>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-sm text-slate-500 flex flex-col sm:flex-row justify-between gap-2">
            <span>&copy; {{ date('Y') }} JavaTekno Rental System.</span>
            <span>Pemesanan mobil & bus online cepat tanpa registrasi.</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
