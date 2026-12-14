<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Itihasa Control Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/main.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            background: #f8fafc;
            -webkit-tap-highlight-color: transparent;
        }

        .menu-active {
            background: {{ Auth::user()?->isSuperAdmin() ? '#6d28d9' : '#1e3a8a' }};
            color: #ffffff !important;
            box-shadow: {{ Auth::user()?->isSuperAdmin() ? '0 2px 8px rgba(109, 40, 217, 0.22)' : '0 2px 8px rgba(30, 58, 138, 0.2)' }};
        }

        .menu-active svg {
            color: #ffffff !important;
        }

        .menu-normal {
            color: #475569;
        }

        .menu-normal svg {
            color: #64748b;
        }

        .menu-normal:hover {
            background: {{ Auth::user()?->isSuperAdmin() ? '#f5f3ff' : '#eff6ff' }};
            color: {{ Auth::user()?->isSuperAdmin() ? '#6d28d9' : '#1e3a8a' }};
        }

        .menu-normal:hover svg {
            color: {{ Auth::user()?->isSuperAdmin() ? '#6d28d9' : '#1e3a8a' }};
        }

        [x-cloak] { display: none !important; }

        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
                font-family: 'Times New Roman', Times, serif, 'Plus Jakarta Sans', sans-serif !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            aside, header, nav, .print\:hidden {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
                overflow: visible !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            .flex-1 {
                flex: 1 1 100% !important;
                width: 100% !important;
                min-width: 100% !important;
            }
            .min-h-screen, .flex {
                display: block !important;
                min-height: auto !important;
            }
            @page {
                size: A4 portrait;
                margin: 1.2cm 1.5cm 1.5cm 1.5cm;
            }
        }
    </style>
</head>

<body x-data="{ mobileMenuOpen: false }" class="text-slate-700 font-sans antialiased">
<div class="flex min-h-screen">

    {{-- ======================================================= --}}
    {{-- DESKTOP SIDEBAR (lg+)                                   --}}
    {{-- ======================================================= --}}
    <aside class="print:hidden hidden lg:flex w-64 xl:w-72 bg-white border-r border-slate-100 flex-col shrink-0 sticky top-0 h-screen z-30 shadow-sm">
        {{-- LOGO --}}
        <div class="h-16 px-5 flex items-center gap-3 border-b border-slate-100">
            <img src="{{ asset('images/logo-itihasa.png') }}"
                 alt="Itihasa Logo"
                 class="w-11 h-11 rounded-md object-contain">
            <div>
                <h1 class="text-base font-bold text-slate-800 leading-none">Itihasa</h1>
                <p class="text-[9px] uppercase tracking-widest text-slate-400 font-bold mt-1">
                    {{ Auth::user()?->isSuperAdmin() ? 'Super Admin' : 'Admin Panel' }}
                </p>
            </div>
        </div>

        {{-- NAVIGATION LINKS --}}
        <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
            @if(Auth::user()?->isSuperAdmin())
                {{-- ======================================================= --}}
                {{-- MENU EKSKLUSIF SUPER ADMIN (EKOSISTEM GLOBAL)             --}}
                {{-- ======================================================= --}}
                {{-- MENU SUPER ADMIN                                          --}}
                {{-- ======================================================= --}}
                <p class="px-3.5 pt-1 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.dashboard') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <p class="px-3.5 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Manajemen Data
                </p>

                <a href="{{ route('museums.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('museums.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Data Museum</span>
                </a>

                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('users.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-4M9 20H4v-2a4 4 0 015-4m4-4a4 4 0 11-8 0 4 4 0 018 0m6 0a4 4 0 11-8 0"/>
                    </svg>
                    <span>Pengguna & Admin</span>
                </a>

                <a href="{{ route('admin.broadcasts.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.broadcasts.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    <span>Pengumuman</span>
                </a>

                <a href="{{ route('admin.promos.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.promos.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span>Kupon Promo Global</span>
                </a>

                <p class="px-3.5 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Keuangan & Ulasan
                </p>

                <a href="{{ route('transactions.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('transactions.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>Transaksi Tiket</span>
                </a>

                <a href="{{ route('payments.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('payments.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Pembayaran</span>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.reviews.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.539 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <span>Ulasan Pengunjung</span>
                </a>

                <a href="{{ route('admin.audit-logs.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.audit-logs.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Audit Log</span>
                </a>

            @else
                {{-- ======================================================= --}}
                {{-- MENU EKSKLUSIF ADMIN MUSEUM (OPERASIONAL LOKAL)           --}}
                {{-- ======================================================= --}}
                <p class="px-3.5 pt-1 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.dashboard') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/>
                    </svg>
                    <span>Dashboard Museum</span>
                </a>

                <p class="px-3.5 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Operasional & Tiket
                </p>

                <a href="{{ route('admin.schedules.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.schedules.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Jadwal Kunjungan</span>
                </a>

                <a href="{{ route('tickets.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('tickets.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 012 2v3a2 2 0 010 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 010-4V7a2 2 0 012-2z"/>
                    </svg>
                    <span>Varian Tiket</span>
                </a>

                <a href="{{ route('admin.promos.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.promos.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span>Kupon Promo</span>
                </a>

                <a href="{{ route('admin.special-dates.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.special-dates.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Kalender Libur</span>
                </a>

                <a href="{{ route('admin.petugas.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.petugas.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Petugas Loket</span>
                </a>

                <p class="px-3.5 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Profil & Publikasi
                </p>

                <a href="{{ route('admin.museum.profile.edit') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.museum.profile.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Profil Museum</span>
                </a>

                <a href="{{ route('galleries.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('galleries.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/>
                    </svg>
                    <span>Galeri Museum</span>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.reviews.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.539 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <span>Ulasan Pengunjung</span>
                </a>

                <a href="{{ route('admin.broadcasts.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.broadcasts.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    <span>Pengumuman Museum</span>
                </a>

                <p class="px-3.5 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Keuangan
                </p>

                <a href="{{ route('admin.transactions.rekap') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('admin.transactions.rekap') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Rekap Kas Harian</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('transactions.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>Riwayat Transaksi</span>
                </a>

                <a href="{{ route('payments.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-xs font-semibold transition-all
                   {{ request()->routeIs('payments.*') ? 'menu-active' : 'menu-normal' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Pembayaran</span>
                </a>
            @endif
        </nav>

        {{-- LOGOUT BUTTON --}}
        <div class="p-3 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all w-full text-left text-red-600 hover:bg-red-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ======================================================= --}}
    {{-- TABLET ICON SIDEBAR (md to lg)                          --}}
    {{-- ======================================================= --}}
    <aside class="print:hidden hidden md:flex lg:hidden w-16 bg-white border-r border-slate-100 flex-col items-center py-4 shrink-0 sticky top-0 h-screen z-30 shadow-sm">
        <a href="{{ route('admin.dashboard') }}" class="mb-4">
            <img src="{{ asset('images/logo-itihasa.png') }}" alt="Itihasa" class="w-10 h-10 rounded-md object-contain">
        </a>

        <div class="flex-1 space-y-2 flex flex-col items-center">
            @if(Auth::user()?->isSuperAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'menu-active' : 'menu-normal' }}" title="Dashboard">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/></svg>
                </a>

                <a href="{{ route('museums.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('museums.*') ? 'menu-active' : 'menu-normal' }}" title="Data Museum">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </a>

                <a href="{{ route('users.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('users.*') ? 'menu-active' : 'menu-normal' }}" title="Pengguna & Admin">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-4M9 20H4v-2a4 4 0 015-4m4-4a4 4 0 11-8 0 4 4 0 018 0m6 0a4 4 0 11-8 0"/></svg>
                </a>

                <a href="{{ route('admin.broadcasts.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.broadcasts.*') ? 'menu-active' : 'menu-normal' }}" title="Pengumuman">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </a>

                <a href="{{ route('admin.promos.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.promos.*') ? 'menu-active' : 'menu-normal' }}" title="Kupon Promo Global">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('transactions.*') ? 'menu-active' : 'menu-normal' }}" title="Transaksi Tiket">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </a>

                <a href="{{ route('payments.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('payments.*') ? 'menu-active' : 'menu-normal' }}" title="Pembayaran">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.reviews.*') ? 'menu-active' : 'menu-normal' }}" title="Ulasan Pengunjung">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.539 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </a>
            @else
                <a href="{{ route('admin.dashboard') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'menu-active' : 'menu-normal' }}" title="Dashboard Museum">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/></svg>
                </a>

                <a href="{{ route('admin.schedules.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.schedules.*') ? 'menu-active' : 'menu-normal' }}" title="Jadwal Kunjungan">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </a>

                <a href="{{ route('admin.museum.profile.edit') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.museum.profile.*') ? 'menu-active' : 'menu-normal' }}" title="Profil Museum">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </a>

                <a href="{{ route('admin.petugas.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.petugas.*') ? 'menu-active' : 'menu-normal' }}" title="Petugas Loket">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </a>

                <a href="{{ route('tickets.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('tickets.*') ? 'menu-active' : 'menu-normal' }}" title="Varian Tiket">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 012 2v3a2 2 0 010 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 010-4V7a2 2 0 012-2z"/></svg>
                </a>

                <a href="{{ route('admin.promos.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.promos.*') ? 'menu-active' : 'menu-normal' }}" title="Kupon Promo">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </a>

                <a href="{{ route('admin.special-dates.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.special-dates.*') ? 'menu-active' : 'menu-normal' }}" title="Kalender Libur">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </a>

                <a href="{{ route('galleries.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('galleries.*') ? 'menu-active' : 'menu-normal' }}" title="Galeri">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/></svg>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.reviews.*') ? 'menu-active' : 'menu-normal' }}" title="Ulasan dan Bintang">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.539 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </a>

                <a href="{{ route('admin.transactions.rekap') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('admin.transactions.rekap') ? 'menu-active' : 'menu-normal' }}" title="Rekap Kas">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('transactions.*') ? 'menu-active' : 'menu-normal' }}" title="Transaksi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </a>

                <a href="{{ route('payments.index') }}"
                   class="p-2.5 rounded-xl transition {{ request()->routeIs('payments.*') ? 'menu-active' : 'menu-normal' }}" title="Pembayaran">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button type="submit" class="p-2.5 rounded-xl text-red-500 hover:bg-red-50" title="Logout">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </button>
        </form>
    </aside>

    {{-- ======================================================= --}}
    {{-- MOBILE SLIDE-OVER DRAWER (< md)                         --}}
    {{-- ======================================================= --}}
    <div x-cloak x-show="mobileMenuOpen"
         class="fixed inset-0 z-50 md:hidden flex"
         role="dialog" aria-modal="true">
        {{-- BACKDROP --}}
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

        {{-- DRAWER CONTENT --}}
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-16 flex-1 w-full max-w-xs bg-white flex flex-col justify-between shadow-2xl z-10">

            <div>
                {{-- DRAWER HEADER --}}
                <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo-itihasa.png') }}" alt="Itihasa" class="w-10 h-10 rounded-md object-contain">
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">Itihasa</h2>
                            <p class="text-[9px] uppercase font-bold text-slate-400">
                                {{ Auth::user()?->isSuperAdmin() ? 'Super Admin' : 'Admin Panel' }}
                            </p>
                        </div>
                    </div>
                    <button @click="mobileMenuOpen = false" class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- DRAWER USER PROFILE CARD --}}
                <div class="p-4 bg-slate-50 border-b border-slate-200">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full {{ Auth::user()?->isSuperAdmin() ? 'bg-[#6d28d9]' : 'bg-[#1e3a8a]' }} text-white flex items-center justify-center font-bold text-xs shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-800 truncate">
                                {{ Auth::user()->name }}
                            </p>
                            <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold uppercase {{ Auth::user()?->isSuperAdmin() ? 'bg-purple-50 text-purple-800 border border-purple-200' : 'bg-blue-50 text-blue-900 border border-blue-200' }}">
                                {{ Auth::user()?->isSuperAdmin() ? 'Super Admin' : (Auth::user()?->museum?->name ?? 'Admin Museum') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- DRAWER LINKS --}}
                <nav class="p-3 space-y-1 overflow-y-auto max-h-[calc(100vh-230px)]">
                    @if(Auth::user()?->isSuperAdmin())
                        <p class="px-3 pt-1 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Menu Utama
                        </p>

                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.dashboard') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/></svg>
                            <span>Dashboard</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Manajemen Data
                        </p>

                        <a href="{{ route('museums.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('museums.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Data Museum</span>
                        </a>

                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('users.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-4M9 20H4v-2a4 4 0 015-4m4-4a4 4 0 11-8 0 4 4 0 018 0m6 0a4 4 0 11-8 0"/></svg>
                            <span>Pengguna & Admin</span>
                        </a>

                        <a href="{{ route('admin.broadcasts.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.broadcasts.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            <span>Pengumuman</span>
                        </a>

                        <a href="{{ route('admin.promos.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.promos.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span>Kupon Promo Global</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Keuangan & Ulasan
                        </p>

                        <a href="{{ route('transactions.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('transactions.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span>Transaksi Tiket</span>
                        </a>

                        <a href="{{ route('payments.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('payments.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <span>Pembayaran</span>
                        </a>

                        <a href="{{ route('admin.reviews.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.reviews.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.539 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            <span>Ulasan Pengunjung</span>
                        </a>

                    @else
                        <p class="px-3 pt-1 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Menu Utama
                        </p>

                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.dashboard') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/></svg>
                            <span>Dashboard Museum</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Operasional & Tiket
                        </p>

                        <a href="{{ route('admin.schedules.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.schedules.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Jadwal Kunjungan</span>
                        </a>

                        <a href="{{ route('tickets.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('tickets.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 012 2v3a2 2 0 010 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 010-4V7a2 2 0 012-2z"/></svg>
                            <span>Varian Tiket</span>
                        </a>

                        <a href="{{ route('admin.promos.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.promos.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span>Kupon Promo</span>
                        </a>

                        <a href="{{ route('admin.special-dates.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.special-dates.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Kalender Libur</span>
                        </a>

                        <a href="{{ route('admin.petugas.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.petugas.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>Petugas Loket</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Profil & Publikasi
                        </p>

                        <a href="{{ route('admin.museum.profile.edit') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.museum.profile.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Profil Museum</span>
                        </a>

                        <a href="{{ route('galleries.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('galleries.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/></svg>
                            <span>Galeri Museum</span>
                        </a>

                        <a href="{{ route('admin.reviews.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.reviews.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.539 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            <span>Ulasan Pengunjung</span>
                        </a>

                        <a href="{{ route('admin.broadcasts.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.broadcasts.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            <span>Pengumuman Museum</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Keuangan
                        </p>

                        <a href="{{ route('admin.transactions.rekap') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('admin.transactions.rekap') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Rekap Kas Harian</span>
                        </a>

                        <a href="{{ route('transactions.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('transactions.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span>Riwayat Transaksi</span>
                        </a>

                        <a href="{{ route('payments.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold transition
                           {{ request()->routeIs('payments.*') ? 'menu-active' : 'menu-normal' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <span>Pembayaran</span>
                        </a>
                    @endif
                </nav>
            </div>

            {{-- DRAWER FOOTER LOGOUT --}}
            <div class="p-3 border-t border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 rounded-xl text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 transition">
                        <span>Logout dari Akun</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================================================= --}}
    {{-- MAIN CONTENT AREA                                       --}}
    {{-- ======================================================= --}}
    <div class="flex-1 flex flex-col min-w-0 pb-16 md:pb-0">

        {{-- TOP NAVBAR --}}
        <header class="print:hidden h-14 sm:h-16 bg-white border-b border-slate-100 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div class="flex items-center gap-3">
                {{-- MOBILE HAMBURGER BUTTON --}}
                <button @click="mobileMenuOpen = true"
                        type="button"
                        class="md:hidden p-1.5 -ml-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-800 leading-tight">
                        @yield('title')
                    </h2>
                </div>
            </div>

            {{-- HEADER ACTIONS (PROFILE) --}}
            <div class="flex items-center gap-2 sm:gap-3">
                {{-- PROFILE DROPDOWN --}}
                <div class="relative" x-data="{ profileMenuOpen: false }" @click.outside="profileMenuOpen = false">
                <button type="button"
                        @click="profileMenuOpen = !profileMenuOpen"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-white shadow-xs hover:bg-slate-50 transition focus:outline-none focus:ring-2 {{ Auth::user()?->isSuperAdmin() ? 'focus:ring-[#6d28d9]' : 'focus:ring-[#1e3a8a]' }}"
                        aria-expanded="profileMenuOpen"
                        aria-haspopup="true">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-slate-800 leading-none">
                            {{ Auth::user()->name ?? 'Administrator' }}
                        </p>
                        <p class="text-[10px] text-slate-500 font-semibold mt-0.5">
                            {{ Auth::user()?->isSuperAdmin() ? 'Super Admin' : (Auth::user()?->museum?->name ?? 'Admin Museum') }}
                        </p>
                    </div>

                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full {{ Auth::user()?->isSuperAdmin() ? 'bg-[#6d28d9]' : 'bg-[#1e3a8a]' }} text-white flex items-center justify-center font-bold text-xs shadow-xs ring-2 ring-white">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <svg class="w-3.5 h-3.5 text-slate-400 transition transform hidden sm:block" :class="profileMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                {{-- DROPDOWN MENU PANEL --}}
                <div x-show="profileMenuOpen"
                     x-cloak
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-64 rounded-xl bg-white shadow-lg border border-slate-200 py-2 z-50 divide-y divide-slate-100"
                     style="display: none;">

                    {{-- USER INFO HEADER --}}
                    <div class="px-4 py-3">
                        <p class="text-xs font-bold text-slate-800 truncate">
                            {{ Auth::user()->name ?? 'Administrator' }}
                        </p>
                        <p class="text-[11px] text-slate-500 font-mono truncate mt-0.5">
                            {{ Auth::user()->email ?? '-' }}
                        </p>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-extrabold uppercase tracking-wider {{ Auth::user()?->isSuperAdmin() ? 'bg-purple-50 text-purple-800 border border-purple-200' : 'bg-blue-50 text-blue-900 border border-blue-200' }}">
                                {{ Auth::user()?->isSuperAdmin() ? 'Super Admin' : 'Admin Museum' }}
                            </span>
                        </div>
                    </div>

                    {{-- MENU LINKS --}}
                    <div class="py-1">
                        <a href="{{ route('admin.profile.edit') }}"
                           class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Profil & Akun Saya</span>
                        </a>

                        @if(Auth::user()?->isSuperAdmin())
                            <a href="{{ route('users.index') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span>Manajemen Pengguna</span>
                            </a>
                        @else
                            <a href="{{ route('admin.museum.profile.edit') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span>Profil Museum</span>
                            </a>
                        @endif
                    </div>

                    {{-- LOGOUT BUTTON --}}
                    <div class="py-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition text-left">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Keluar (Logout)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            </div>
        </header>

        {{-- PAGE CONTENT CONTAINER --}}
        <main class="flex-1 p-3 sm:p-5 lg:p-6 overflow-y-auto">
            <div class="w-full max-w-7xl mx-auto">
                @include('components.broadcast-alerts')
                @yield('content')
            </div>
        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>
