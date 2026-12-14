@extends('layouts.app')

@section('title', $isSuperAdmin ? 'Pusat Pemantauan & Finansial Ekosistem' : 'Dashboard ' . ($museum->name ?? 'Museum'))

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    {{-- BANNER PENGUMUMAN / BROADCAST RESMI AKTIF (SIMPEL & BERSIH) --}}
    @if(isset($activeBroadcasts) && $activeBroadcasts->isNotEmpty())
        <div class="space-y-2 print:hidden">
            @foreach($activeBroadcasts as $bc)
                <div class="bg-white rounded-xl p-4 border border-blue-200 shadow-xs flex items-start justify-between gap-3" x-data="{ dismissed: false }" x-show="!dismissed">
                    <div class="flex items-start gap-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase shrink-0 bg-blue-50 text-[#1e3a8a] border border-blue-200 mt-0.5">
                            Pengumuman
                        </span>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-slate-800">{{ $bc->title }}</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $bc->message }}</p>
                            <span class="text-[10px] text-slate-400 mt-1 block">
                                Diterbitkan: {{ $bc->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>
                    </div>
                    <button type="button" @click="dismissed = true" class="text-slate-400 hover:text-slate-600 text-xs font-bold p-1 shrink-0">
                        ✕
                    </button>
                </div>
            @endforeach
        </div>
    @endif

    {{-- TOOLBAR FILTER RENTANG WAKTU (BERSIH & MINIMALIS) --}}
    @php
        $accentBg = $isSuperAdmin ? 'bg-[#6d28d9]' : 'bg-[#1e3a8a]';
        $accentHoverBg = $isSuperAdmin ? 'hover:bg-[#5b21b6]' : 'hover:bg-[#172554]';
        $accentText = $isSuperAdmin ? 'text-[#6d28d9]' : 'text-[#1e3a8a]';
    @endphp
    <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-3.5 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-3 print:hidden"
         x-data="{ showCustom: '{{ $period }}' === 'custom' }">
        <div class="flex items-center gap-2 text-xs">
            <span class="text-slate-500 font-medium">Periode:</span>
            <span class="font-bold {{ $accentText }}">{{ $periodLabel }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('admin.dashboard', ['period' => 'all']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $period === 'all' ? $accentBg . ' text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                Semua Waktu
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'today']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $period === 'today' ? $accentBg . ' text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                Hari Ini
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'this_week']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $period === 'this_week' ? $accentBg . ' text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                Minggu Ini
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'this_month']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $period === 'this_month' ? $accentBg . ' text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                Bulan Ini
            </a>
            <button type="button" @click="showCustom = !showCustom"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $period === 'custom' ? $accentBg . ' text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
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
            <button type="submit" class="px-3 py-1.5 {{ $accentBg }} {{ $accentHoverBg }} text-white text-xs font-bold rounded-lg transition">
                Terapkan
            </button>
        </form>
    </div>

    @if($isSuperAdmin)
        {{-- ====================================================================== --}}
        {{-- SUPER ADMIN DASHBOARD (BERSIH, MINIMALIS, UNGU & PUTIH)                --}}
        {{-- ====================================================================== --}}

        {{-- GRID BESAR FOKUS SUPER ADMIN: DANA MASUK APLIKASI & FEE ITIHASA --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            {{-- 1. TOTAL DANA MASUK DI APLIKASI --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">
                        Dana Masuk di Aplikasi
                    </span>
                    <p class="text-3xl sm:text-4xl font-black text-slate-900 mt-2 tracking-tight">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 mt-2">
                        {{ number_format($paidTransactions) }} transaksi lunas • {{ number_format($totalTicketsSold) }} tiket terjual ({{ number_format($totalQrCodes) }} check-in)
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium">Hak Bersih Mitra Museum (95%)</span>
                    <span class="font-bold text-slate-800">
                        Rp {{ number_format($museumsNetPayoutTotal, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- 2. FEE YANG DIDAPATKAN ITIHASA (5%) --}}
            <div class="bg-[#6d28d9] rounded-2xl border border-[#5b21b6] p-6 shadow-xs text-white flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-purple-200 uppercase tracking-wider block">
                        Fee Didapatkan Itihasa (5%)
                    </span>
                    <p class="text-3xl sm:text-4xl font-black text-white mt-2 tracking-tight">
                        Rp {{ number_format($platformFeeTotal, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-purple-100 mt-2">
                        Pendapatan bersih aplikasi dari bagi hasil 5% setiap transaksi lunas
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-purple-500/40 flex items-center justify-between text-xs">
                    <span class="text-purple-200 font-medium">{{ $activeMuseumsCount }} Museum Aktif</span>
                    <span class="font-bold text-white">
                        {{ number_format($pendingTransactions) }} pesanan pending
                    </span>
                </div>
            </div>
        </div>

        {{-- GRAFIK ANALITIK SUPER ADMIN: DIAGRAM BATANG & DIAGRAM LINGKARAN --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            {{-- DIAGRAM BATANG: PENDAPATAN BULAN INI PER MUSEUM --}}
            <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                            Pendapatan Bulan Ini per Museum
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Total omzet transaksi lunas tiap museum pada {{ $currentMonthMuseumRevenue['month_label'] ?? now()->translatedFormat('F Y') }}.
                        </p>
                    </div>
                </div>
                <div class="h-64 relative">
                    <canvas id="superAdminBarChart"></canvas>
                </div>
            </div>

            {{-- DIAGRAM LINGKARAN: DISTRIBUSI PENJUALAN TIAP MUSEUM --}}
            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex flex-col">
                <div class="mb-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Kontribusi Penjualan Museum
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Proporsi dana masuk aplikasi berdasarkan masing-masing museum.
                    </p>
                </div>
                @php
                    $hasMuseumRevenueData = collect($museumRevenueDistribution['data'] ?? [])->sum() > 0;
                @endphp
                @if($hasMuseumRevenueData)
                    <div class="h-64 relative flex-1">
                        <canvas id="superAdminDoughnutChart"></canvas>
                    </div>
                @else
                    <div class="h-64 flex items-center justify-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">
                        Belum ada data penjualan museum pada periode ini.
                    </div>
                @endif
            </div>
        </div>

        {{-- TABEL PERFORMA MUSEUM --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-4 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Performa Keuangan & Tiket Tiap Museum
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Rincian omzet, tiket terjual, dan bagi hasil per museum.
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
                            <th class="px-4 py-3 text-right">Penjualan</th>
                            <th class="px-3 py-3 text-center">Tiket Terjual</th>
                            <th class="px-3 py-3 text-center">Check-in</th>
                            <th class="px-4 py-3 text-right text-[#6d28d9] bg-purple-50/40">Fee 5%</th>
                            <th class="px-4 py-3 text-right">Hak Bersih</th>
                            <th class="px-4 py-3">Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($museumPerformances as $mp)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-semibold text-slate-800">
                                    {{ $mp['name'] }}
                                </td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-800">
                                    {{ $mp['paid_transactions_count'] }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-slate-800">
                                    Rp {{ number_format($mp['revenue'], 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-800">
                                    {{ number_format($mp['tickets_sold']) }}
                                </td>
                                <td class="px-3 py-3 text-center font-semibold text-emerald-700">
                                    {{ number_format($mp['tickets_used']) }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-[#6d28d9] bg-purple-50/30">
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

    @else
        {{-- ====================================================================== --}}
        {{-- ADMIN MUSEUM DASHBOARD (SIMPEL, BERSIH, BIRU AGAK TUA & PUTIH)          --}}
        {{-- ====================================================================== --}}

        {{-- HEADER BERSIH & FOKUS --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-800">
                    Dashboard {{ $museum->name ?? 'Museum' }}
                </h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.schedules.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#1e3a8a] hover:bg-[#172554] text-white text-xs font-semibold shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Jadwal Kunjungan</span>
                </a>
            </div>
        </div>

        {{-- 2 KARTU BESAR FOKUS UTAMA ADMIN MUSEUM --}}
        @php
            $todayAttendanceRate = $todayScheduledPax > 0
                ? min(100, (int) round(($todayVisitors / $todayScheduledPax) * 100))
                : ($todayVisitors > 0 ? 100 : 0);
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            {{-- KARTU 1: KUNJUNGAN HARI INI (PROGRESS GATE) --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Kunjungan Hari Ini (Check-in Gate)
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#1e3a8a] text-[11px] font-bold">
                            {{ $todayAttendanceRate }}% Hadir
                        </span>
                    </div>

                    <p class="text-3xl sm:text-4xl font-black text-slate-900 mt-2 tracking-tight">
                        {{ number_format($todayVisitors) }}
                        <span class="text-lg font-bold text-slate-400">/ {{ number_format($todayScheduledPax) }} Pax</span>
                    </p>

                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden mt-3">
                        <div class="h-full bg-[#1e3a8a] rounded-full transition-all" style="width: {{ $todayAttendanceRate }}%"></div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Total Check-in ({{ $periodLabel }}): <strong class="text-slate-800">{{ number_format($totalQrCodes) }} Pax</strong></span>
                    <span>Tiket Terjual: <strong class="text-slate-800">{{ number_format($totalTicketsSold) }} Pax</strong></span>
                </div>
            </div>

            {{-- KARTU 2: PENDAPATAN MUSEUM --}}
            <div class="bg-[#1e3a8a] rounded-2xl border border-[#172554] p-6 shadow-xs text-white flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-blue-200 uppercase tracking-wider block">
                        Pendapatan Museum
                    </span>
                    <p class="text-3xl sm:text-4xl font-black text-white mt-2 tracking-tight">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-blue-100 mt-2">
                        {{ number_format($paidTransactions) }} transaksi lunas pada periode {{ $periodLabel }}
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-blue-400/30 flex items-center justify-between text-xs">
                    <span class="text-blue-200 font-medium">Menunggu Pembayaran</span>
                    <span class="font-bold text-white">
                        {{ number_format($pendingTransactions) }} pesanan pending
                    </span>
                </div>
            </div>
        </div>

        {{-- 2 GRAFIK ANALITIK OPERASIONAL MUSEUM --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            {{-- DIAGRAM BATANG: TREN PENDAPATAN MUSEUM (6 BULAN TERAKHIR) --}}
            <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <div class="mb-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Tren Pendapatan Museum (6 Bulan Terakhir)
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Pola pendapatan tiket lunas per bulan untuk memantau musim ramai & sepi.
                    </p>
                </div>
                <div class="h-64 relative">
                    <canvas id="adminBarChart"></canvas>
                </div>
            </div>

            {{-- DIAGRAM LINGKARAN: ULASAN PENGUNJUNG --}}
            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex flex-col">
                <div class="mb-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Ulasan Pengunjung
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Distribusi rating ★ {{ $averageRating }} dari {{ number_format($totalReviewsCount) }} ulasan pengunjung.
                    </p>
                </div>
                @php
                    $hasReviewDistributionData = collect($reviewDistribution['data'] ?? [])->sum() > 0;
                @endphp
                @if($hasReviewDistributionData)
                    <div class="h-64 relative flex-1">
                        <canvas id="adminDoughnutChart"></canvas>
                    </div>
                @else
                    <div class="h-64 flex items-center justify-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">
                        Belum ada ulasan pengunjung pada periode ini.
                    </div>
                @endif
            </div>
        </div>

        {{-- 1 TABEL UTAMA: JADWAL KEDATANGAN PENGUNJUNG TERDEKAT --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                        Jadwal Kedatangan Pengunjung
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Daftar rombongan & pengunjung terdekat yang akan datang.
                    </p>
                </div>
                <a href="{{ route('admin.schedules.index') }}" class="text-xs font-bold text-[#1e3a8a] hover:underline shrink-0">
                    Semua Jadwal →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-bold uppercase border-b border-slate-200 text-[10px]">
                        <tr>
                            <th class="px-4 py-2.5">Tanggal & Sesi</th>
                            <th class="px-4 py-2.5">Nama Tamu</th>
                            <th class="px-3 py-2.5 text-center">Tipe</th>
                            <th class="px-3 py-2.5 text-center">Pax</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($upcomingArrivals as $arrival)
                            @php
                                $tx = $arrival->transactions->first();
                                $isUsed = $tx && $tx->used_at;
                                $isToday = $arrival->visit_date && \Carbon\Carbon::parse($arrival->visit_date)->isToday();
                            @endphp
                            <tr class="hover:bg-slate-50 transition {{ $isToday ? 'bg-blue-50/20' : '' }}">
                                <td class="px-4 py-3">
                                    <div class="font-bold {{ $isToday ? 'text-[#1e3a8a]' : 'text-slate-800' }}">
                                        {{ $arrival->visit_date ? \Carbon\Carbon::parse($arrival->visit_date)->translatedFormat('d M Y') : 'Hari Kunjungan' }}
                                        @if($isToday)
                                            <span class="ml-1 px-1.5 py-0.2 rounded text-[9px] font-bold bg-[#1e3a8a] text-white">Hari Ini</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-400 block">{{ $arrival->time_slot ?? 'Sesi Fleksibel' }}</span>
                                </td>

                                <td class="px-4 py-3">
                                    <p class="font-bold text-slate-800 line-clamp-1">
                                        {{ $arrival->nama_penanggung_jawab ?: ($arrival->user->name ?? 'Pengunjung') }}
                                    </p>
                                </td>

                                <td class="px-3 py-3 text-center text-[11px] text-slate-600">
                                    {{ $arrival->is_rombongan || $arrival->jumlah_anggota >= 6 ? 'Rombongan' : 'Perorangan' }}
                                </td>

                                <td class="px-3 py-3 text-center font-bold text-slate-800">
                                    {{ $arrival->jumlah_anggota ?? 1 }}
                                </td>

                                <td class="px-3 py-3 text-center">
                                    @if($isUsed)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700">
                                            Masuk
                                        </span>
                                    @elseif($isToday)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-[#1e3a8a]">
                                            Siap
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-400 text-xs">
                                    Belum ada jadwal kedatangan tamu terdekat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @endif

</div>

@if($isSuperAdmin)
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const formatRupiah = (value) => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);

                const barCanvas = document.getElementById('superAdminBarChart');
                if (barCanvas) {
                    new Chart(barCanvas, {
                        type: 'bar',
                        data: {
                            labels: @json($currentMonthMuseumRevenue['labels'] ?? []),
                            datasets: [
                                {
                                    label: 'Pendapatan Bulan Ini',
                                    data: @json($currentMonthMuseumRevenue['data'] ?? []),
                                    backgroundColor: '#6d28d9',
                                    borderRadius: 6,
                                    maxBarThickness: 48,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 12,
                                        font: { size: 11 }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ctx.dataset.label + ': ' + formatRupiah(ctx.raw)
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: '#f1f5f9' },
                                    ticks: {
                                        font: { size: 10 },
                                        callback: (val) => formatRupiah(val)
                                    }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { font: { size: 10 } }
                                }
                            }
                        }
                    });
                }

                const doughnutCanvas = document.getElementById('superAdminDoughnutChart');
                if (doughnutCanvas) {
                    new Chart(doughnutCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: @json($museumRevenueDistribution['labels'] ?? []),
                            datasets: [{
                                data: @json($museumRevenueDistribution['data'] ?? []),
                                backgroundColor: ['#6d28d9', '#2563eb', '#059669', '#d97706', '#e11d48', '#0891b2', '#4f46e5', '#ea580c'],
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '62%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 10,
                                        padding: 12,
                                        font: { size: 11 }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ctx.label + ': ' + formatRupiah(ctx.raw)
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@else
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const formatRupiah = (value) => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);

                const adminBarCanvas = document.getElementById('adminBarChart');
                if (adminBarCanvas) {
                    new Chart(adminBarCanvas, {
                        type: 'bar',
                        data: {
                            labels: @json($adminMonthlyFinance['labels'] ?? []),
                            datasets: [
                                {
                                    label: 'Pendapatan Tiket',
                                    data: @json($adminMonthlyFinance['gross'] ?? []),
                                    backgroundColor: '#1e3a8a',
                                    borderRadius: 6,
                                    maxBarThickness: 44,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => 'Pendapatan: ' + formatRupiah(ctx.raw)
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: '#f1f5f9' },
                                    ticks: {
                                        font: { size: 10 },
                                        callback: (val) => formatRupiah(val)
                                    }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { font: { size: 10 } }
                                }
                            }
                        }
                    });
                }

                const adminDoughnutCanvas = document.getElementById('adminDoughnutChart');
                if (adminDoughnutCanvas) {
                    new Chart(adminDoughnutCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: @json($reviewDistribution['labels'] ?? []),
                            datasets: [{
                                data: @json($reviewDistribution['data'] ?? []),
                                backgroundColor: ['#059669', '#2563eb', '#d97706', '#ea580c', '#e11d48'],
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '62%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 10,
                                        padding: 12,
                                        font: { size: 11 }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ctx.label + ': ' + ctx.raw + ' Ulasan'
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endif
@endsection
