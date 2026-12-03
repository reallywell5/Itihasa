@extends('layouts.app')

@section('title', $isSuperAdmin ? 'Pusat Pemantauan & Finansial Ekosistem' : 'Dashboard ' . ($museum->name ?? 'Museum'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- BANNER PENGUMUMAN / BROADCAST RESMI AKTIF --}}
    @if(isset($activeBroadcasts) && $activeBroadcasts->isNotEmpty())
        <div class="space-y-2.5 print:hidden">
            @foreach($activeBroadcasts as $bc)
                @php
                    $style = match($bc->urgency) {
                        'danger' => 'bg-red-600 text-white border-red-700',
                        'warning' => 'bg-amber-500 text-slate-950 border-amber-600',
                        'success' => 'bg-emerald-600 text-white border-emerald-700',
                        default => 'bg-blue-600 text-white border-blue-700',
                    };
                    $badgeText = match($bc->urgency) {
                        'danger' => 'KRITIS',
                        'warning' => 'PERINGATAN',
                        'success' => 'SUKSES',
                        default => 'INFO',
                    };
                @endphp
                <div class="rounded-2xl p-4 sm:p-4.5 shadow-md flex items-start justify-between gap-3 border {{ $style }}" x-data="{ dismissed: false }" x-show="!dismissed">
                    <div class="flex items-start gap-3">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase shrink-0 bg-black/20 tracking-wider mt-0.5">{{ $badgeText }}</span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-xs sm:text-sm uppercase tracking-wide">{{ $bc->title }}</h4>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-black/20 uppercase tracking-widest">
                                    Resmi Super Admin
                                </span>
                            </div>
                            <p class="text-xs mt-1 leading-relaxed opacity-95">{{ $bc->message }}</p>
                            <span class="text-[10px] opacity-75 mt-1.5 block">
                                Diterbitkan: {{ $bc->created_at->translatedFormat('d M Y, H:i') }} WIB
                                @if($bc->expires_at) • Berlaku s/d {{ $bc->expires_at->translatedFormat('d M Y, H:i') }} WIB @endif
                            </span>
                        </div>
                    </div>
                    <button type="button" @click="dismissed = true" class="opacity-75 hover:opacity-100 p-1 text-xs font-bold shrink-0">Tutup</button>
                </div>
            @endforeach
        </div>
    @endif

    {{-- TOOLBAR FILTER RENTANG WAKTU ANALITIK --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-3.5 sm:p-4 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3 print:hidden"
         x-data="{ showCustom: '{{ $period }}' === 'custom' }">
        <div class="flex items-center gap-2 text-xs">
            <span class="font-bold text-slate-700 flex items-center gap-1.5 shrink-0">
                <span>Rentang Waktu:</span>
                <span class="{{ $isSuperAdmin ? 'text-purple-700' : 'text-blue-700' }} font-extrabold">{{ $periodLabel }}</span>
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('admin.dashboard', ['period' => 'all']) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'all' ? ($isSuperAdmin ? 'bg-purple-900 text-white' : 'bg-blue-600 text-white') : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Waktu
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'today']) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'today' ? ($isSuperAdmin ? 'bg-purple-900 text-white' : 'bg-blue-600 text-white') : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Hari Ini
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'this_week']) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'this_week' ? ($isSuperAdmin ? 'bg-purple-900 text-white' : 'bg-blue-600 text-white') : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Minggu Ini
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'this_month']) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'this_month' ? ($isSuperAdmin ? 'bg-purple-900 text-white' : 'bg-blue-600 text-white') : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Bulan Ini
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'this_year']) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'this_year' ? ($isSuperAdmin ? 'bg-purple-900 text-white' : 'bg-blue-600 text-white') : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Tahun Ini
            </a>
            <button type="button" @click="showCustom = !showCustom"
                    class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $period === 'custom' ? ($isSuperAdmin ? 'bg-purple-900 text-white' : 'bg-blue-600 text-white') : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Kustom
            </button>
        </div>

        {{-- FORM CUSTOM DATE RANGE --}}
        <form method="GET" action="{{ route('admin.dashboard') }}" x-show="showCustom" class="w-full md:w-auto flex items-center gap-2 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
            <input type="hidden" name="period" value="custom">
            <input type="date" name="start_date" value="{{ $customStart ?? now()->subDays(7)->toDateString() }}" required
                   class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-mono">
            <span class="text-xs text-slate-400">s/d</span>
            <input type="date" name="end_date" value="{{ $customEnd ?? now()->toDateString() }}" required
                   class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-mono">
            <button type="submit" class="px-3 py-1.5 {{ $isSuperAdmin ? 'bg-purple-600 hover:bg-purple-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white text-xs font-bold rounded-lg transition shadow-xs">
                Terapkan
            </button>
        </form>
    </div>

    @if($isSuperAdmin)
        {{-- ====================================================================== --}}
        {{-- SUPER ADMIN DASHBOARD: TAMPILAN SIMPEL, BERSIH, TANPA BANYAK AKSESORIS --}}
        {{-- ====================================================================== --}}

        {{-- HEADER SUPER ADMIN --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-800">
                    Dashboard Super Admin
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Ringkasan penjualan tiket, pendapatan aplikasi, dan data seluruh museum.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button onclick="window.print()"
                        type="button"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                    Cetak Laporan
                </button>
            </div>
        </div>

        {{-- RINGKASAN UTAMA: 1 BARIS 4 KARTU BERSIH (HAPUS BERBAGAI GRID BERLAPIS) --}}
        <div>
            <div class="mb-2">
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Ringkasan Keuangan Platform & Omzet Global
                </h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                {{-- CARD 1: OMZET PENJUALAN TIKET --}}
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-[11px] font-bold text-slate-500 uppercase">Total Penjualan Tiket</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        {{ number_format($paidTransactions) }} transaksi lunas
                    </p>
                </div>

                {{-- CARD 2: PENDAPATAN APLIKASI (FEE 5%) --}}
                <div class="bg-white rounded-xl border border-purple-200 p-4 shadow-xs">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold text-purple-700 uppercase">Pendapatan Hak Itihasa (Fee 5%)</p>
                    </div>
                    <p class="text-2xl font-black text-purple-700 mt-1">
                        Rp {{ number_format($platformFeeTotal, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-purple-500 mt-1">
                        Keuntungan aplikasi (5%)
                    </p>
                </div>

                {{-- CARD 3: HAK BERSIH MUSEUM (95%) --}}
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-[11px] font-bold text-slate-500 uppercase">Hak Bersih Mitra Museum (95%)</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">
                        Rp {{ number_format($museumsNetPayoutTotal, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Bagian untuk seluruh museum
                    </p>
                </div>

                {{-- CARD 4: TIKET & MUSEUM --}}
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-[11px] font-bold text-slate-500 uppercase">Tiket Terjual</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">
                        {{ number_format($totalTicketsSold) }} Tiket
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        {{ number_format($totalQrCodes) }} dipakai • {{ $activeMuseumsCount }} museum aktif
                    </p>
                </div>
            </div>
        </div>

        {{-- TABEL PENJUALAN TIKET PER MUSEUM --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-4 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Performa Keuangan & Operasional Tiap Museum Mitra
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Rincian data transaksi, nilai penjualan (omzet), tiket terjual, penggunaan tiket, dan bagi hasil per museum.
                    </p>
                </div>
                <span class="text-xs font-semibold text-slate-500">
                    {{ count($museumPerformances) }} Museum
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-bold uppercase border-b border-slate-200 text-[10px]">
                        <tr>
                            <th class="px-4 py-3">Nama Museum</th>
                            <th class="px-3 py-3 text-center">Transaksi</th>
                            <th class="px-4 py-3 text-right">Nilai Penjualan (Omzet)</th>
                            <th class="px-3 py-3 text-center">Tiket Terjual</th>
                            <th class="px-3 py-3 text-center">Tiket Digunakan</th>
                            <th class="px-4 py-3 text-right text-purple-700 bg-purple-50/40">Fee Hak Itihasa (5%)</th>
                            <th class="px-4 py-3 text-right">Hak Bersih Museum</th>
                            <th class="px-4 py-3">Admin Museum</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($museumPerformances as $mp)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-semibold text-slate-800">
                                    {{ $mp['name'] }}
                                    <span class="block text-[10px] text-slate-400 font-normal">{{ $mp['address'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="font-bold text-slate-800">{{ $mp['paid_transactions_count'] }}</span>
                                    <span class="text-[10px] text-slate-400">/ {{ $mp['transactions_count'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-slate-800">
                                    Rp {{ number_format($mp['revenue'], 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-800">
                                    {{ number_format($mp['tickets_sold']) }}
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="font-semibold text-emerald-700">{{ number_format($mp['tickets_used']) }}</span>
                                    <span class="text-[10px] text-slate-400">({{ $mp['usage_rate'] }}%)</span>
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-purple-700 bg-purple-50/30">
                                    Rp {{ number_format($mp['platform_fee'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-slate-700">
                                    Rp {{ number_format($mp['net_revenue'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $mp['admin_name'] ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-slate-400">
                                    Belum ada data museum.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- GRAFIK TREN PENJUALAN 6 BULAN (1 GRAFIK BERSIH, TANPA DONUT CHART BERLEBIHAN) --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Tren Penjualan & Pendapatan Aplikasi (6 Bulan Terakhir)
                    </h3>
                    <p class="text-[11px] text-slate-400">
                        Perbandingan total penjualan tiket dan fee aplikasi 5%.
                    </p>
                </div>
                <div class="flex items-center gap-3 text-xs font-medium text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Total Penjualan
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-purple-700 font-semibold">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span> Fee Aplikasi 5%
                    </span>
                </div>
            </div>
            <div class="h-56">
                <canvas id="superAdminRevenueChart"></canvas>
            </div>
        </div>

        {{-- TABEL TRANSAKSI TERBARU --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Transaksi Tiket Terbaru
                    </h3>
                    <p class="text-[11px] text-slate-400">
                        Aktivitas transaksi pemesanan tiket pengunjung terkini.
                    </p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-purple-700 hover:underline">
                    Semua Transaksi →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-bold uppercase border-b border-slate-200 text-[10px]">
                        <tr>
                            <th class="px-4 py-2.5">Invoice</th>
                            <th class="px-4 py-2.5">Pengunjung</th>
                            <th class="px-4 py-2.5">Museum</th>
                            <th class="px-4 py-2.5 text-right">Total</th>
                            <th class="px-4 py-2.5 text-center">Status</th>
                            <th class="px-4 py-2.5 text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($recentTransactions as $tx)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-mono font-bold text-slate-800">
                                    {{ $tx->invoice_number ?? 'INV-' . $tx->id }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800">
                                    {{ $tx->booking?->user?->name ?? 'Pengunjung' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $tx->booking?->museum?->name ?? 'Museum' }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-slate-800">
                                    Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($tx->payment_status === 'paid')
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                                            Lunas
                                        </span>
                                    @elseif($tx->payment_status === 'pending')
                                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold">
                                            Menunggu
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-[10px] font-bold">
                                            Gagal
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-slate-400 text-[11px]">
                                    {{ $tx->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-400">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else
        {{-- ====================================================================== --}}
        {{-- ADMIN MUSEUM DASHBOARD: FOKUS DATA OPERASIONAL, PENGUNJUNG & JADWAL    --}}
        {{-- (SEDERHANA, PRAKTIS, TIDAK RAMAI - POIN 1 & 3)                         --}}
        {{-- ====================================================================== --}}

        {{-- TOP HEADER RINGKAS --}}
        <div class="bg-gradient-to-br from-slate-900 to-blue-950 rounded-2xl p-5 sm:p-6 text-white shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold tracking-tight">
                    Panel Operasional {{ $museum->name ?? 'Museum' }}
                </h1>
                <p class="text-xs text-blue-200 mt-1 flex flex-wrap items-center gap-2">
                    <span>{{ $totalTicketsCount }} Jenis Tiket</span>
                    <span>•</span>
                    <span>{{ $totalGalleriesCount }} Koleksi Galeri</span>
                    <span>•</span>
                    <span class="text-amber-300 font-bold">★ {{ $averageRating }}</span>
                    <span>({{ $totalReviewsCount }} Ulasan)</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.schedules.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Lembar Jadwal Kunjungan</span>
                </a>
                <a href="{{ route('tickets.create') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition">
                    <span>+ Tiket</span>
                </a>
                <a href="{{ route('galleries.create') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition">
                    <span>+ Galeri</span>
                </a>
            </div>
        </div>

        {{-- 4 METRIK OPERASIONAL UTAMA ADMIN MUSEUM (SEDERHANA, TEPAT SASARAN - POIN 1 & 3) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- 1. PENGUNJUNG CHECK-IN GATE --}}
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:border-emerald-300 transition">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-500">
                    <span>Pengunjung Check-in</span>
                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs">✓</span>
                </div>
                <p class="text-3xl font-black text-emerald-600 mt-2">
                    {{ number_format($totalQrCodes) }}
                </p>
                <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                    <strong class="text-emerald-700">{{ number_format($todayVisitors) }}</strong> pengunjung hadir hari ini
                </p>
            </div>

            {{-- 2. TIKET TERJUAL (TOTAL PAX) --}}
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:border-blue-300 transition">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-500">
                    <span>Tiket Terjual (Pax)</span>
                    <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-xs">🎟️</span>
                </div>
                <p class="text-3xl font-black text-slate-800 mt-2">
                    {{ number_format($totalTicketsSold) }}
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    Dari <strong>{{ number_format($paidTransactions) }}</strong> transaksi lunas
                </p>
            </div>

            {{-- 3. TOTAL PENDAPATAN MUSEUM --}}
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:border-slate-300 transition">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-500">
                    <span>Pendapatan Tiket</span>
                    <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center text-xs font-bold">IDR</span>
                </div>
                <p class="text-2xl font-black text-slate-800 mt-2">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $pendingTransactions }} pesanan menunggu bayar
                </p>
            </div>

            {{-- 4. JADWAL KEDATANGAN HARI INI --}}
            <div class="bg-gradient-to-br from-blue-50/60 to-indigo-50/40 rounded-2xl border border-blue-200 p-5 shadow-sm">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-blue-900">
                    <span>Jadwal Hari Ini</span>
                    <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs">📅</span>
                </div>
                <p class="text-3xl font-black text-blue-950 mt-2">
                    {{ number_format($todayScheduledPax) }} <span class="text-sm font-semibold text-blue-700">Pax</span>
                </p>
                <div class="mt-1 flex items-center justify-between text-xs text-blue-800">
                    <span>Target kedatangan tamu</span>
                    <a href="{{ route('admin.schedules.index') }}" class="font-bold underline hover:text-blue-950">Detail →</a>
                </div>
            </div>
        </div>

        {{-- DUA KOLOM OPERASIONAL UTAMA: JADWAL KEDATANGAN & AKTIVITAS TRANSAKSI --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- KOLOM KIRI (7/12): JADWAL KEDATANGAN PENGUNJUNG HARI INI & TERDEKAT (POIN 3) --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                <span>Jadwal Kedatangan Tamu Hari Ini & Mendatang</span>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                    Operasional Gate
                                </span>
                            </h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Daftar rombongan dan pengunjung yang dijadwalkan berkunjung ke museum Anda.
                            </p>
                        </div>
                        <a href="{{ route('admin.schedules.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline shrink-0">
                            Semua Jadwal →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase border-b border-slate-100 text-[10px] tracking-wider">
                                <tr>
                                    <th class="px-4 py-3">Tanggal & Sesi</th>
                                    <th class="px-4 py-3">Nama Tamu / Rombongan</th>
                                    <th class="px-3 py-3 text-center">Jumlah Pax</th>
                                    <th class="px-3 py-3 text-center">Status Masuk</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($upcomingArrivals as $arrival)
                                    @php
                                        $tx = $arrival->transactions->first();
                                        $isUsed = $tx && $tx->used_at;
                                        $isToday = $arrival->visit_date && \Carbon\Carbon::parse($arrival->visit_date)->isToday();
                                    @endphp
                                    <tr class="hover:bg-slate-50/60 transition align-middle {{ $isToday ? 'bg-blue-50/30' : '' }}">
                                        <td class="px-4 py-3">
                                            <div class="font-bold {{ $isToday ? 'text-blue-800' : 'text-slate-800' }}">
                                                {{ $arrival->visit_date ? \Carbon\Carbon::parse($arrival->visit_date)->translatedFormat('d M Y') : 'Hari Kunjungan' }}
                                                @if($isToday)
                                                    <span class="ml-1 px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-blue-600 text-white">Hari Ini</span>
                                                @endif
                                            </div>
                                            <span class="text-[10px] text-slate-400 block mt-0.5">{{ $arrival->time_slot ?? 'Sesi Fleksibel' }}</span>
                                        </td>

                                        <td class="px-4 py-3">
                                            <p class="font-bold text-slate-800 line-clamp-1">
                                                {{ $arrival->nama_penanggung_jawab ?: ($arrival->user->name ?? 'Pengunjung') }}
                                            </p>
                                            <span class="text-[10px] text-slate-400">
                                                {{ $arrival->is_rombongan || $arrival->jumlah_anggota >= 6 ? 'Rombongan' : 'Perorangan' }}
                                            </span>
                                        </td>

                                        <td class="px-3 py-3 text-center font-extrabold text-slate-800">
                                            {{ $arrival->jumlah_anggota ?? 1 }} Pax
                                        </td>

                                        <td class="px-3 py-3 text-center">
                                            @if($isUsed)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                    Sudah Masuk
                                                </span>
                                            @elseif($isToday)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                                    Siap di Gate
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                                    Menunggu
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-slate-400 text-xs">
                                            Belum ada jadwal kedatangan tamu terdekat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="p-3 bg-slate-50 border-t border-slate-100 text-right">
                    <a href="{{ route('admin.schedules.index') }}" class="text-xs font-bold text-slate-700 hover:text-blue-600 transition">
                        Buka Lembar Kerja Persiapan Petugas Gate →
                    </a>
                </div>
            </div>

            {{-- KOLOM KANAN (5/12): TRANSAKSI TERBARU MASUK --}}
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3.5 pb-2.5 border-b border-slate-100">
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Penjualan Tiket Terkini</h3>
                            <p class="text-[11px] text-slate-400">Transaksi tiket masuk museum terbaru</p>
                        </div>
                        <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Semua →</a>
                    </div>

                    <div class="space-y-2.5">
                        @forelse($recentTransactions as $tx)
                            <div class="p-3 rounded-xl bg-slate-50 hover:bg-blue-50/50 transition flex items-center justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-xs font-bold text-slate-800 truncate">
                                            {{ $tx->booking?->user?->name ?? 'Pengunjung' }}
                                        </p>
                                        <span class="text-[9px] font-mono text-slate-400 shrink-0">({{ $tx->invoice_code }})</span>
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-0.5">
                                        {{ $tx->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-xs font-bold text-slate-800">
                                        Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                    </p>
                                    <span class="text-[9px] font-bold uppercase {{ $tx->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                                        {{ $tx->payment_status === 'paid' ? 'Lunas' : 'Menunggu' }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-8">Belum ada transaksi</p>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('transactions.index') }}" class="mt-4 block text-center py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                    Lihat Seluruh Catatan Transaksi Museum
                </a>
            </div>

        </div>

        {{-- GRAFIK TRANSAKSI BULANAN ADMIN MUSEUM --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Tren Pemesanan Tiket (6 Bulan Terakhir)</h3>
                    <p class="text-[11px] text-slate-400">Total frekuensi pesanan tiket di {{ $museum->name ?? 'Museum' }}</p>
                </div>
                <span class="text-xs text-blue-600 font-bold bg-blue-50 px-2.5 py-1 rounded-lg">Real-time</span>
            </div>
            <div class="h-56">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

    @endif

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
@if($isSuperAdmin)
    // 1. CHART TREN FINANSIAL EKOSISTEM: OMZET GLOBAL VS FEE HAK ITIHASA (SUPER ADMIN)
    const revenueCtx = document.getElementById('superAdminRevenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyFinance['labels']) !!},
                datasets: [
                    {
                        label: 'Omzet Global (Rp)',
                        data: {!! json_encode($monthlyFinance['gross']) !!},
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#4f46e5',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Fee Hak Itihasa 5% (Rp)',
                        data: {!! json_encode($monthlyFinance['fee']) !!},
                        borderColor: '#9333ea',
                        backgroundColor: 'rgba(147, 51, 234, 0.15)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#9333ea',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e1b4b',
                        padding: 10,
                        cornerRadius: 8,
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 11 },
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 10 },
                            callback: function(value) {
                                return 'Rp ' + (value >= 1000000 ? (value / 1000000).toFixed(1) + 'M' : (value / 1000) + 'k');
                            }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: { font: { size: 10 } },
                        grid: { display: false }
                    }
                }
            }
        });
    }
@else
    // 3. CHART AKTIVITAS TRANSAKSI (ADMIN MUSEUM)
    const activityCtx = document.getElementById('activityChart');
    if (activityCtx) {
        new Chart(activityCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyTransactions['labels']) !!},
                datasets: [{
                    label: 'Pesanan Tiket',
                    data: {!! json_encode($monthlyTransactions['data']) !!},
                    backgroundColor: '#2563eb',
                    borderRadius: 8,
                    barThickness: 24
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 11 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 10 } },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: { font: { size: 10 } },
                        grid: { display: false }
                    }
                }
            }
        });
    }
@endif
</script>
@endpush
