<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - JavaTekno Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 flex flex-col">
    <header class="bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-5 overflow-x-auto">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-sm tracking-tight shrink-0">
                    JT Admin
                </a>
                <nav class="flex items-center gap-4 text-xs sm:text-sm text-slate-300 whitespace-nowrap">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white {{ request()->routeIs('admin.dashboard') ? 'text-white font-semibold' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.bookings.index') }}" class="hover:text-white {{ request()->routeIs('admin.bookings.*') ? 'text-white font-semibold' : '' }}">Pemesanan</a>
                    <a href="{{ route('admin.customers.index') }}" class="hover:text-white {{ request()->routeIs('admin.customers.*') ? 'text-white font-semibold' : '' }}">Pelanggan</a>
                    <a href="{{ route('admin.categories.index') }}" class="hover:text-white {{ request()->routeIs('admin.categories.*') ? 'text-white font-semibold' : '' }}">Kategori</a>
                    <a href="{{ route('admin.vehicles.index') }}" class="hover:text-white {{ request()->routeIs('admin.vehicles.*') ? 'text-white font-semibold' : '' }}">Kendaraan</a>
                    <a href="{{ route('admin.routes.index') }}" class="hover:text-white {{ request()->routeIs('admin.routes.*') ? 'text-white font-semibold' : '' }}">Rute</a>
                    <a href="{{ route('admin.schedules.index') }}" class="hover:text-white {{ request()->routeIs('admin.schedules.*') ? 'text-white font-semibold' : '' }}">Jadwal</a>
                    <a href="{{ route('admin.vouchers.index') }}" class="hover:text-white {{ request()->routeIs('admin.vouchers.*') ? 'text-white font-semibold' : '' }}">Voucher</a>
                    <a href="{{ route('admin.templates.index') }}" class="hover:text-white {{ request()->routeIs('admin.templates.*') ? 'text-white font-semibold' : '' }}">Template WA</a>
                    <a href="{{ route('admin.reports.index') }}" class="hover:text-white {{ request()->routeIs('admin.reports.*') ? 'text-white font-semibold' : '' }}">Laporan</a>
                </nav>
            </div>

            <div class="flex items-center gap-3 text-sm shrink-0">
                <a href="{{ route('home') }}" target="_blank" class="hidden lg:inline text-xs text-slate-300 hover:text-white">Web Publik</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white text-xs font-medium transition cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-8">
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
