@extends('layouts.app')

@section('title', 'Rekap Kas Museum')

@section('content')
@php
    $user = auth()->user();
    $museumName = $isSuperAdmin
        ? 'PUSAT OPERASIONAL EKOSISTEM MUSEUM NASIONAL'
        : strtoupper($user->museum?->name ?? 'MUSEUM MITRA ITIHASA');
    $museumAddress = $isSuperAdmin
        ? 'Jl. Medan Merdeka Barat No. 12, Gambir, Jakarta Pusat 10110'
        : ($user->museum?->address ?? 'Kawasan Cagar Budaya & Wisata Edukasi');
    $museumCity = $isSuperAdmin
        ? 'Jakarta Pusat'
        : ($user->museum?->city ?? 'Bandung');
    $docNumber = 'BA-KAS/' . strtoupper($periodTitle) . '/' . date('Ymd', strtotime($date)) . '/' . strtoupper(substr(md5($filenameSuffix . ($user->museum_id ?? 'ALL')), 0, 5));
    $queryParams = array_filter([
        'period' => $period,
        'date' => in_array($period, ['daily', 'weekly'], true) ? $date : null,
        'month' => $period === 'monthly' ? $month : null,
        'year' => $period === 'yearly' ? $year : null,
    ], fn ($v) => $v !== null);
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- TOP ACTION BAR --}}
    <div class="print:hidden bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-800">
                    Rekap Kas Museum
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Periode aktif: <strong class="text-[#1e3a8a]">{{ $periodLabel }}</strong>
                </p>
            </div>

            {{-- PERIOD TABS: HARIAN, MINGGUAN, BULANAN, TAHUNAN (1 TAHUN) --}}
            <div class="inline-flex flex-wrap items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
                @foreach([
                    'daily' => 'Harian',
                    'weekly' => 'Mingguan',
                    'monthly' => 'Bulanan',
                    'yearly' => 'Tahunan',
                ] as $key => $label)
                    <a href="{{ route('admin.transactions.rekap', ['period' => $key]) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $period === $key ? 'bg-[#1e3a8a] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- FILTER & ACTIONS --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <form method="GET" action="{{ route('admin.transactions.rekap') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="period" value="{{ $period }}">

                @if($period === 'daily')
                    <input type="date" name="date" value="{{ $date }}" max="{{ date('Y-m-d') }}"
                           class="rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 font-semibold focus:outline-none focus:ring-1 focus:ring-[#1e3a8a]">
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#1e3a8a] hover:bg-[#172554] text-white text-xs font-semibold transition">
                        Terapkan
                    </button>
                @elseif($period === 'weekly')
                    <input type="date" name="date" value="{{ $date }}" max="{{ date('Y-m-d') }}"
                           class="rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 font-semibold focus:outline-none focus:ring-1 focus:ring-[#1e3a8a]">
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#1e3a8a] hover:bg-[#172554] text-white text-xs font-semibold transition">
                        Terapkan Minggu
                    </button>
                    <span class="text-[11px] text-slate-500">
                        ({{ $startDate->translatedFormat('d M Y') }} – {{ $endDate->translatedFormat('d M Y') }})
                    </span>
                @elseif($period === 'monthly')
                    <input type="month" name="month" value="{{ $month }}" max="{{ date('Y-m') }}"
                           class="rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 font-semibold focus:outline-none focus:ring-1 focus:ring-[#1e3a8a]">
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#1e3a8a] hover:bg-[#172554] text-white text-xs font-semibold transition">
                        Terapkan Bulan
                    </button>
                @else
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-blue-50 border border-blue-200 text-xs font-semibold text-[#1e3a8a]">
                        <span>Tahun {{ $year }}</span>
                        <span class="text-[10px] font-medium text-blue-700 bg-white px-2 py-0.5 rounded-full border border-blue-100">
                            Batas Rekap 1 Tahun
                        </span>
                    </div>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.transactions.export', $queryParams) }}"
                   class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                    <span>Unduh CSV</span>
                </a>

                <a href="{{ route('admin.transactions.rekap.print', $queryParams) }}"
                   target="_blank"
                   class="px-4 py-2 rounded-lg bg-[#1e3a8a] hover:bg-[#172554] text-white text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Rekap</span>
                </a>
            </div>
        </div>
    </div>

    {{-- TAMPILAN DASHBOARD WEB --}}
    <div class="print:hidden space-y-4">

        {{-- SUMMARY BAR BERSIH & SIMPEL (BEBAS GRID BERLEBIHAN) --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4 text-xs shadow-xs">
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Total Omzet Bersih</span>
                <span class="text-lg font-black text-slate-800">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                <span class="text-[10px] text-slate-400 block mt-0.5">{{ $transactions->count() }} Transaksi</span>
            </div>
            <div class="h-8 w-[1px] bg-slate-200 hidden md:block"></div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Kas Tunai Loket</span>
                <span class="text-lg font-black text-slate-800 font-mono">Rp {{ number_format($totalCash, 0, ',', '.') }}</span>
            </div>
            <div class="h-8 w-[1px] bg-slate-200 hidden md:block"></div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Non-Tunai / QRIS</span>
                <span class="text-lg font-black text-[#1e3a8a] font-mono">Rp {{ number_format($totalDigital, 0, ',', '.') }}</span>
            </div>
            <div class="h-8 w-[1px] bg-slate-200 hidden md:block"></div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Total Pengunjung</span>
                <span class="text-lg font-black text-slate-800">{{ number_format($totalPax, 0, ',', '.') }} Orang</span>
            </div>
        </div>

        {{-- TRANSACTIONS BREAKDOWN TABLE --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                    Rincian Transaksi — {{ $periodLabel }}
                </h2>
                <span class="text-xs text-slate-500">
                    Total: <strong>{{ $transactions->count() }}</strong> data
                </span>
            </div>

            @if($transactions->isEmpty())
                <div class="text-center py-12 text-xs text-slate-400">
                    Tidak ada transaksi lunas pada periode {{ $periodLabel }}.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase border-b border-slate-100">
                            <tr>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">No. Invoice</th>
                                @if($isSuperAdmin)
                                    <th class="px-4 py-3">Museum</th>
                                @endif
                                <th class="px-4 py-3">Pengunjung</th>
                                <th class="px-4 py-3 text-center">Metode</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                                <th class="px-4 py-3 text-right">Diskon</th>
                                <th class="px-4 py-3 text-right">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($transactions as $tx)
                                @php
                                    $m = strtolower($tx->payment_method ?? '');
                                    $isCash = in_array($m, ['cash', 'tunai', 'loket', 'manual']);
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-4 py-3 text-slate-400 whitespace-nowrap">
                                        {{ $period === 'daily' ? $tx->created_at?->format('H:i:s') : $tx->created_at?->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 font-mono font-bold text-slate-800 whitespace-nowrap">
                                        {{ $tx->invoice_code }}
                                    </td>
                                    @if($isSuperAdmin)
                                        <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                            {{ $tx->booking->museum->name ?? '-' }}
                                        </td>
                                    @endif
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <p class="font-bold text-slate-800">{{ $tx->booking->nama_penanggung_jawab ?? ($tx->booking->user->name ?? '-') }}</p>
                                        <span class="text-[10px] text-slate-400">{{ $tx->booking->no_hp ?? '-' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $isCash ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }} text-[10px] font-bold">
                                            {{ $isCash ? 'TUNAI' : strtoupper($tx->payment_method ?? 'DIGITAL') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-600 font-mono whitespace-nowrap">
                                        Rp {{ number_format($tx->subtotal ?? $tx->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-amber-600 font-mono whitespace-nowrap">
                                        @if(($tx->booking->discount_amount ?? 0) > 0)
                                            - Rp {{ number_format($tx->booking->discount_amount, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold font-mono text-slate-900 whitespace-nowrap">
                                        Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 border-t-2 border-slate-200 font-bold text-slate-900">
                            <tr>
                                <td colspan="{{ $isSuperAdmin ? 5 : 4 }}" class="px-4 py-3 text-right uppercase tracking-wider text-xs">
                                    Total Keseluruhan:
                                </td>
                                <td class="px-4 py-3 text-right font-mono">
                                    Rp {{ number_format($transactions->sum(fn($t) => $t->subtotal ?? $t->total_amount), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-amber-700">
                                    - Rp {{ number_format($totalDiscounts, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-emerald-700 text-sm">
                                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

    </div>

    {{-- ========================================================== --}}
    {{-- DOKUMEN RESMI TUTUP KAS (FORMAT CETAK / SURAT FORMAL RESMI)--}}
    {{-- (Hanya aktif saat window.print() di browser)              --}}
    {{-- ========================================================== --}}
    <div id="official-rekap-document"
         class="hidden print:block bg-white text-black p-4 sm:p-10 border border-slate-300 shadow-xl max-w-4xl mx-auto font-serif print:border-none print:shadow-none print:p-0 print:max-w-none">

        {{-- KOP SURAT RESMI (OFFICIAL LETTERHEAD) --}}
        <div class="border-b-[3px] border-double border-black pb-3 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 shrink-0 flex items-center justify-center">
                    <img src="{{ asset('images/logo-itihasa.png') }}"
                         alt="Logo Itihasa"
                         class="w-full h-full object-contain filter grayscale contrast-200">
                </div>

                <div class="flex-1 text-center pr-12">
                    <h2 class="text-xs font-bold tracking-[0.2em] uppercase text-black">
                        SISTEM MANAJEMEN TIKET & OPERASIONAL TERPADU
                    </h2>
                    <h1 class="text-base sm:text-lg font-black tracking-wider uppercase text-black mt-0.5">
                        {{ $museumName }}
                    </h1>
                    <p class="text-[11px] text-black mt-0.5 leading-snug">
                        {{ $museumAddress }}
                    </p>
                    <p class="text-[10px] text-black italic">
                        Layanan Terintegrasi Tiket Digital, Kasir Loket & Pelaporan Keuangan Museum
                    </p>
                </div>
            </div>
        </div>

        {{-- METADATA & NOMOR BERITA ACARA --}}
        <div class="text-center mb-6">
            <h2 class="text-sm sm:text-base font-bold uppercase tracking-wider text-black underline underline-offset-4">
                BERITA ACARA REKAPITULASI KAS MUSEUM ({{ strtoupper($periodTitle) }})
            </h2>
            <p class="text-xs font-bold text-black mt-1 font-mono">
                NOMOR: {{ $docNumber }}
            </p>
        </div>

        {{-- INFORMASI PELAKSANAAN --}}
        <div class="mb-5 text-xs text-black border border-black p-3 bg-white space-y-1 leading-relaxed">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1">
                <div>
                    <span class="font-bold w-36 inline-block">Periode Rekap</span>
                    <span>: {{ $periodLabel }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Waktu Cetak Berkas</span>
                    <span>: {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Petugas Pelapor</span>
                    <span>: {{ $user->name }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Jabatan / Role</span>
                    <span>: {{ $user->isSuperAdmin() ? 'Super Administrator' : 'Administrator Kasir / Loket' }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Unit Operasional</span>
                    <span>: {{ $user->museum?->name ?? 'Pusat Operasional Nasional' }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Sifat Dokumen</span>
                    <span class="font-bold">: RAHASIA / AUDIT KEUANGAN RESMI</span>
                </div>
            </div>
        </div>

        {{-- BAGIAN I: TABEL REKAPITULASI KAS RESMI (IKHTISAR BUKU KAS) --}}
        <div class="mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-black mb-2 flex items-center gap-1.5">
                <span>BAGIAN I.</span>
                <span>IKHTISAR REKAPITULASI PENERIMAAN KAS & PEMBUKUAN</span>
            </h3>

            <table class="w-full text-xs text-black border-collapse border border-black">
                <thead>
                    <tr class="bg-slate-100 border-b border-black">
                        <th class="border border-black px-3 py-2 text-center w-10">No</th>
                        <th class="border border-black px-3 py-2 text-left">Komponen Penerimaan & Keuangan Loket</th>
                        <th class="border border-black px-3 py-2 text-right w-44">Nilai Nominal (Rupiah)</th>
                        <th class="border border-black px-3 py-2 text-left">Catatan Administrasi & Fisik Kas</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">1</td>
                        <td class="border border-black px-3 py-2 font-bold">
                            Penerimaan Uang Tunai Kas Fisik Loket (Cash)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono font-bold">
                            Rp {{ number_format($totalCash, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Fisik uang wajib dihitung dan disetorkan ke brankas/bendahara
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">2</td>
                        <td class="border border-black px-3 py-2 font-bold">
                            Penerimaan Non-Tunai / Digital (QRIS, E-Wallet, Transfer)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono font-bold">
                            Rp {{ number_format($totalDigital, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Otomatis tercatat pada rekening penampung / payment gateway
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">3</td>
                        <td class="border border-black px-3 py-2">
                            Subtotal Pendapatan Penjualan Tiket (Kotor)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono">
                            Rp {{ number_format($transactions->sum(fn($t) => $t->subtotal ?? $t->total_amount), 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Total sebelum pengurangan potongan diskon / promo
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">4</td>
                        <td class="border border-black px-3 py-2 text-slate-700">
                            Potongan Diskon Promosi / Kupon Diskon Resmi
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono">
                            - Rp {{ number_format($totalDiscounts, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Alokasi subsidi promo resmi sistem tiket museum
                        </td>
                    </tr>
                    <tr class="bg-slate-100 font-bold border-t-2 border-black text-black">
                        <td class="border border-black px-3 py-2 text-center font-black">★</td>
                        <td class="border border-black px-3 py-2 font-black uppercase">
                            TOTAL OMZET BERSIH RESMI (NET REVENUE)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono font-black text-sm">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px] font-bold">
                            Total kas masuk sah setelah verifikasi & rekonsiliasi
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-1.5 text-center">5</td>
                        <td class="border border-black px-3 py-1.5">
                            Total Pengunjung Terlayani (Fisik Pax Masuk)
                        </td>
                        <td class="border border-black px-3 py-1.5 text-right font-mono font-bold">
                            {{ number_format($totalPax, 0, ',', '.') }} Orang
                        </td>
                        <td class="border border-black px-3 py-1.5 text-[11px]">
                            Jumlah orang yang telah melalui validasi gerbang masuk
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-1.5 text-center">6</td>
                        <td class="border border-black px-3 py-1.5">
                            Total Transaksi Berhasil (Lunas / Paid)
                        </td>
                        <td class="border border-black px-3 py-1.5 text-right font-mono font-bold">
                            {{ $transactions->count() }} Transaksi
                        </td>
                        <td class="border border-black px-3 py-1.5 text-[11px]">
                            Seluruh tiket sah yang diterbitkan pada tanggal operasional
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- BAGIAN II: DAFTAR RINCIAN TRANSAKSI TIKET --}}
        <div class="mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-black mb-2 flex items-center justify-between">
                <div>
                    <span>BAGIAN II.</span>
                    <span>LAMPIRAN RINCIAN TRANSAKSI TIKET</span>
                </div>
                <span class="text-[11px] font-normal italic">
                    (Jumlah Transaksi: {{ $transactions->count() }} Data)
                </span>
            </h3>

            @if($transactions->isEmpty())
                <div class="border border-black p-4 text-center text-xs italic">
                    Tidak ada transaksi lunas yang tercatat pada tanggal operasional ini.
                </div>
            @else
                <table class="w-full text-[11px] text-black border-collapse border border-black">
                    <thead>
                        <tr class="bg-slate-100 border-b border-black text-center font-bold">
                            <th class="border border-black px-2 py-1.5 w-8">No</th>
                            <th class="border border-black px-2 py-1.5 w-16">Waktu</th>
                            <th class="border border-black px-2 py-1.5 w-28">No. Invoice</th>
                            @if($isSuperAdmin)
                                <th class="border border-black px-2 py-1.5">Museum Mitra</th>
                            @endif
                            <th class="border border-black px-2 py-1.5 text-left">Nama Pemesan / Perwakilan</th>
                            <th class="border border-black px-2 py-1.5 w-16">Metode</th>
                            <th class="border border-black px-2 py-1.5 text-right w-24">Subtotal</th>
                            <th class="border border-black px-2 py-1.5 text-right w-20">Diskon</th>
                            <th class="border border-black px-2 py-1.5 text-right w-24">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $idx => $tx)
                            @php
                                $m = strtolower($tx->payment_method ?? '');
                                $isCash = in_array($m, ['cash', 'tunai', 'loket', 'manual']);
                            @endphp
                            <tr>
                                <td class="border border-black px-2 py-1 text-center">{{ $idx + 1 }}</td>
                                <td class="border border-black px-2 py-1 text-center font-mono">{{ $tx->created_at?->format('H:i') }}</td>
                                <td class="border border-black px-2 py-1 text-center font-mono font-bold">{{ $tx->invoice_code }}</td>
                                @if($isSuperAdmin)
                                    <td class="border border-black px-2 py-1 truncate max-w-[140px]">{{ $tx->booking->museum->name ?? '-' }}</td>
                                @endif
                                <td class="border border-black px-2 py-1">
                                    <span class="font-bold">{{ $tx->booking->nama_penanggung_jawab ?? ($tx->booking->user->name ?? '-') }}</span>
                                    @if($tx->booking->is_rombongan)
                                        <span class="text-[10px] font-sans font-bold">({{ $tx->booking->jumlah_anggota }} pax)</span>
                                    @endif
                                </td>
                                <td class="border border-black px-2 py-1 text-center font-bold">
                                    {{ $isCash ? 'TUNAI' : strtoupper($tx->payment_method ?? 'QRIS') }}
                                </td>
                                <td class="border border-black px-2 py-1 text-right font-mono">
                                    Rp {{ number_format($tx->subtotal ?? $tx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="border border-black px-2 py-1 text-right font-mono">
                                    @if(($tx->booking->discount_amount ?? 0) > 0)
                                        - Rp {{ number_format($tx->booking->discount_amount, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="border border-black px-2 py-1 text-right font-mono font-bold">
                                    Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-100 font-bold border-t-2 border-black text-black">
                            <td colspan="{{ $isSuperAdmin ? 6 : 5 }}" class="border border-black px-3 py-1.5 text-right uppercase">
                                Total Keseluruhan:
                            </td>
                            <td class="border border-black px-2 py-1.5 text-right font-mono">
                                Rp {{ number_format($transactions->sum(fn($t) => $t->subtotal ?? $t->total_amount), 0, ',', '.') }}
                            </td>
                            <td class="border border-black px-2 py-1.5 text-right font-mono">
                                - Rp {{ number_format($totalDiscounts, 0, ',', '.') }}
                            </td>
                            <td class="border border-black px-2 py-1.5 text-right font-mono font-bold text-xs">
                                Rp {{ number_format($totalAmount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>

        {{-- BAGIAN III: PENGESAHAN & TANDA TANGAN 3 PIHAK --}}
        <div class="pt-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-black mb-2">
                <span>BAGIAN III.</span>
                <span>PENGESAHAN & TANDA TANGAN BERITA ACARA</span>
            </h3>

            <p class="text-xs text-black leading-relaxed italic mb-6">
                “Demikian Berita Acara Rekapitulasi Penutupan Kas Harian ini dibuat dengan sebenarnya sesuai dengan data transaksi loket fisik dan sistem digital Itihasa untuk dipergunakan sebagai dokumen pertanggungjawaban keuangan dan pembukuan resmi operasional museum.”
            </p>

            <div class="text-right text-xs text-black mb-4">
                <span>{{ $museumCity }}, {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</span>
            </div>

            <div class="grid grid-cols-3 gap-6 text-center text-xs text-black">
                {{-- KASIR --}}
                <div class="flex flex-col justify-between h-36">
                    <p class="font-bold">Petugas Kasir Loket,</p>
                    <div>
                        <p class="font-bold underline underline-offset-2">{{ $user->name }}</p>
                        <p class="text-[10px] text-slate-600">ID: KAS-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                {{-- BENDAHARA --}}
                <div class="flex flex-col justify-between h-36">
                    <p class="font-bold">Bendahara / Bag. Keuangan,</p>
                    <div>
                        <p class="font-bold">( .................................................. )</p>
                        <p class="text-[10px] text-slate-600">NIP / ID Bendahara</p>
                    </div>
                </div>

                {{-- KEPALA MUSEUM --}}
                <div class="flex flex-col justify-between h-36">
                    <p class="font-bold">Kepala Pengelola Museum,</p>
                    <div>
                        <p class="font-bold">( .................................................. )</p>
                        <p class="text-[10px] text-slate-600">NIP / Tanda Tangan & Cap Resmi</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-2 border-t border-slate-400 text-[10px] text-slate-500 flex justify-between items-center italic">
                <span>Dokumen Sah Sistem Tiket & Kasir Itihasa Heritage</span>
                <span>Halaman 1 dari 1 (Arsip Fisik Keuangan)</span>
            </div>
        </div>

    </div>

</div>
@endsection
