<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - JavaTekno Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 lg:flex">
    <header class="bg-slate-900 text-white sticky top-0 z-30 lg:h-screen lg:w-60 lg:shrink-0 lg:overflow-y-auto">
        <div class="h-16 px-4 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-extrabold">
                <span class="h-9 w-9 grid place-items-center rounded-lg bg-marka text-slate-900 text-sm">JT</span> JT Admin
            </a>
            <button type="button" class="lg:hidden px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold" aria-controls="menu" aria-expanded="false"
                onclick="this.setAttribute('aria-expanded', !document.getElementById('menu').classList.toggle('hidden'))">Menu</button>
        </div>
        <div class="marka mx-4 opacity-70"></div>
        <div id="menu" class="hidden lg:block p-3 max-h-[calc(100dvh-5rem)] overflow-y-auto lg:max-h-none">
            <nav class="grid gap-1 sm:grid-cols-2 lg:grid-cols-1 text-sm">
                @foreach (['dashboard' => 'Dashboard', 'bookings' => 'Pemesanan', 'categories' => 'Kategori', 'vehicles' => 'Kendaraan', 'routes' => 'Rute', 'schedules' => 'Jadwal', 'templates' => 'Template WA', 'reports' => 'Laporan'] as $key => $label)
                    <a href="{{ route($key === 'dashboard' ? 'admin.dashboard' : "admin.$key.index") }}"
                       class="nav-admin {{ request()->routeIs($key === 'dashboard' ? 'admin.dashboard' : "admin.$key.*") ? 'on' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="mt-4 pt-4 border-t border-white/10 text-sm">
                <a href="{{ route('home') }}" target="_blank" class="nav-admin">Web Publik</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left nav-admin hover:!bg-rose-600 cursor-pointer">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 min-w-0 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
