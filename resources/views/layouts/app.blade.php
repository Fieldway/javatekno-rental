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
<body class="cust min-h-screen bg-slate-50 text-slate-800 flex flex-col">
    <header class="bg-white border-b border-slate-200 sm:sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-col sm:flex-row items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-extrabold text-lg text-slate-900 shrink-0">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-marka text-slate-900 text-sm">JT</span>
                <span>JavaTekno Rental</span>
            </a>

            <nav class="hidden sm:flex items-center justify-between sm:justify-end gap-3 sm:gap-6 text-sm font-semibold whitespace-nowrap text-slate-600">
                <a href="{{ route('vehicles.index') }}" class="hover:text-indigo-600">Armada</a>
                <a href="{{ route('vehicles.index', ['type' => 'car']) }}" class="hover:text-indigo-600">Mobil</a>
                <a href="{{ route('vehicles.index', ['type' => 'bus']) }}" class="hover:text-indigo-600">Bus</a>
                <a href="{{ route('bookings.check') }}" class="px-4 py-2 rounded-full bg-indigo-600 text-white hover:bg-indigo-700">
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

    <footer class="bg-slate-900 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 text-sm text-slate-300 flex flex-col sm:flex-row justify-between gap-2">
            <span>&copy; {{ date('Y') }} JavaTekno Rental System.</span>
            <span>Pemesanan mobil & bus online cepat tanpa registrasi.</span>
        </div>
    </footer>

    @php $waNumber = ''; // TODO: isi nomor WA admin, format 628xxxx @endphp
    <a href="{{ $waNumber ? 'https://wa.me/' . $waNumber : '#' }}" class="fixed right-4 bottom-20 sm:bottom-6 z-40 rounded-full bg-emerald-600 text-white px-5 py-3 text-sm font-bold shadow-md">Bantuan WA</a>
    <nav aria-label="Menu bawah" class="sm:hidden fixed bottom-0 inset-x-0 z-40 grid grid-cols-4 bg-white border-t border-slate-200 text-xs font-bold text-center">
        <a href="{{ route('vehicles.index') }}" class="py-4">Armada</a>
        <a href="{{ route('vehicles.index', ['type' => 'car']) }}" class="py-4">Mobil</a>
        <a href="{{ route('vehicles.index', ['type' => 'bus']) }}" class="py-4">Bus</a>
        <a href="{{ route('bookings.check') }}" class="py-4 bg-marka">Cek Pesanan</a>
    </nav>

    @stack('scripts')
</body>
</html>
