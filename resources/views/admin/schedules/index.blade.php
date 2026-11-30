@extends('layouts.app')

@section('title', 'Jadwal Kunjungan & Kesiapan Tempat')

@section('content')
<div class="space-y-6">

    {{-- HEADER PAGE --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold border border-blue-100">
                    Operasional Gate & Kesiapan Tempat
                </span>
                @if(! $isSuperAdmin && $museum)
                    <span class="text-xs text-slate-400 font-semibold">• {{ $museum->name }}</span>
                @endif
            </div>
            <h1 class="text-xl font-bold text-slate-800 mt-1">
                Jadwal Kedatangan Pengunjung
            </h1>
            <p class="text-xs text-slate-400 mt-0.5 max-w-xl">
                Pantau kedatangan rombongan dan perorangan per sesi waktu untuk mempersiapkan pemandu, alur gerbang tiket, dan kapasitas galeri.
            </p>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.schedules.print', ['date' => $selectedDate ?? date('Y-m-d')]) }}"
               target="_blank"
               class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Lembar Briefing</span>
            </a>
        </div>
    </div>

    {{-- 4 KPI CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                Target Pengunjung Hari Ini
            </span>
            <div class="text-2xl font-black text-slate-800">
                {{ number_format($todayPax) }} <span class="text-xs font-semibold text-slate-500">Pax</span>
            </div>
            <span class="text-[10px] text-emerald-600 mt-1 block">
                {{ \Carbon\Carbon::today()->translatedFormat('l, d M Y') }}
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-blue-100 bg-gradient-to-br from-white to-blue-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 block mb-1">
                Estimasi Tamu Besok
            </span>
            <div class="text-2xl font-black text-blue-900">
                {{ number_format($tomorrowPax) }} <span class="text-xs font-semibold text-blue-600">Pax</span>
            </div>
            <span class="text-[10px] text-blue-600 mt-1 block">
                {{ \Carbon\Carbon::tomorrow()->translatedFormat('l, d M Y') }}
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-purple-100 bg-gradient-to-br from-white to-purple-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700 block mb-1">
                Rombongan Hari Ini
            </span>
            <div class="text-2xl font-black text-purple-900">
                {{ number_format($todayGroupsCount) }} <span class="text-xs font-semibold text-purple-600">Grup</span>
            </div>
            <span class="text-[10px] text-purple-600 mt-1 block">
                Kesiapan pemandu & area parkir
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-100 bg-gradient-to-br from-white to-emerald-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block mb-1">
                Total Reservasi Mendatang
            </span>
            <div class="text-2xl font-black text-emerald-900">
                {{ number_format($totalUpcomingBookings) }} <span class="text-xs font-semibold text-emerald-600">Pesanan</span>
            </div>
            <span class="text-[10px] text-emerald-600 mt-1 block">
                Terverifikasi di sistem
            </span>
        </div>
    </div>

    {{-- FILTER STRIP --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        {{-- PRESET DATE TABS --}}
        <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('admin.schedules.index', ['preset' => 'today']) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $datePreset === 'today' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Hari Ini
            </a>
            <a href="{{ route('admin.schedules.index', ['preset' => 'tomorrow']) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $datePreset === 'tomorrow' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Besok
            </a>
            <a href="{{ route('admin.schedules.index', ['preset' => 'all']) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $datePreset === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Jadwal
            </a>
        </div>

        {{-- CUSTOM DATE FORM --}}
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="date" name="date" value="{{ $selectedDate }}"
                   class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-blue-500">

            <select name="type" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Tipe</option>
                <option value="rombongan" {{ request('type') === 'rombongan' ? 'selected' : '' }}>Rombongan (≥6 pax)</option>
                <option value="individu" {{ request('type') === 'individu' ? 'selected' : '' }}>Individu / Keluarga</option>
            </select>

            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                Terapkan
            </button>
        </form>
    </div>

    {{-- BOOKING SCHEDULE TABLE --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    Daftar Kedatangan Tamu Terjadwal
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Menampilkan {{ $bookings->total() }} pesanan kunjungan aktif.
                </p>
            </div>
            @if($selectedDate)
                <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold border border-blue-100">
                    {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase border-b border-slate-100 text-[10px] tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Tanggal & Sesi</th>
                        @if($isSuperAdmin)
                            <th class="px-4 py-3">Museum Mitra</th>
                        @endif
                        <th class="px-4 py-3">Nama Tamu / Perwakilan</th>
                        <th class="px-4 py-3">Asal & Kontak</th>
                        <th class="px-4 py-3 text-center">Jumlah Pax</th>
                        <th class="px-4 py-3 text-center">Tipe Kunjungan</th>
                        <th class="px-4 py-3 text-center">Status Tiket</th>
                        <th class="px-4 py-3 text-center">Status Gate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                        @php
                            $tx = $booking->transactions->first();
                            $isCheckedIn = $tx && $tx->is_scanned;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800">
                                    {{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d M Y') }}
                                </div>
                                <div class="text-[11px] text-blue-600 font-medium">
                                    {{ $booking->time_slot ?? 'Sesi Standar' }}
                                </div>
                            </td>

                            @if($isSuperAdmin)
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-slate-700">{{ $booking->museum->name ?? '-' }}</span>
                                </td>
                            @endif

                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-800">{{ $booking->nama_penanggung_jawab }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">Invoice: {{ $tx->invoice_code ?? '-' }}</div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="text-slate-700 font-medium">{{ $booking->kota_asal }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $booking->no_hp }}</div>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 font-bold text-slate-800 font-mono text-xs">
                                    {{ $booking->jumlah_anggota }} Pax
                                </span>
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($booking->is_rombongan)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        👥 Rombongan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">
                                        👤 Individu
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($booking->status === 'paid' || $booking->status === 'confirmed')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        Lunas
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($isCheckedIn)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        ✓ Sudah Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-500">
                                        ○ Menunggu Gate
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isSuperAdmin ? 8 : 7 }}" class="px-4 py-10 text-center text-slate-400 italic">
                                Belum ada pesanan kunjungan yang terjadwal untuk filter tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
