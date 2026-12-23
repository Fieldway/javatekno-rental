<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JavaTekno Rental - Mobil & Bus')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (config('services.turnstile.site_key') && config('services.turnstile.secret_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-indigo-700 shrink-0">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white text-sm">JT</span>
                <span>JavaTekno Rental</span>
            </a>

            <nav class="flex items-center gap-4 sm:gap-5 text-sm font-medium text-slate-600">
                <a href="{{ route('vehicles.index') }}" class="hover:text-indigo-600">Armada</a>
                <a href="{{ route('vehicles.index', ['type' => 'car']) }}" class="hover:text-indigo-600 hidden sm:inline">Mobil</a>
                <a href="{{ route('vehicles.index', ['type' => 'bus']) }}" class="hover:text-indigo-600 hidden sm:inline">Bus</a>
                <a href="{{ route('bookings.check') }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200">
                    Cek Pesanan
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold mb-1">Periksa kembali data Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
