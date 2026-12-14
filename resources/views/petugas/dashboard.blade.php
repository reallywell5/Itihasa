@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="space-y-4 sm:space-y-5">

    {{-- BROADCAST RESMI SUPER ADMIN --}}
    @if(isset($activeBroadcasts) && $activeBroadcasts->isNotEmpty())
        <div class="space-y-2.5">
            @foreach($activeBroadcasts as $bc)
                @php
                    $style = match($bc->urgency) {
                        'danger' => 'bg-red-50 border-red-200 text-red-900',
                        'warning' => 'bg-amber-50 border-amber-200 text-amber-900',
                        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
                        default => 'bg-blue-50 border-blue-200 text-blue-900',
                    };
                    $badgeStyle = match($bc->urgency) {
                        'danger' => 'bg-red-600 text-white',
                        'warning' => 'bg-amber-600 text-white',
                        'success' => 'bg-emerald-600 text-white',
                        default => 'bg-blue-600 text-white',
                    };
                @endphp
                <div class="rounded-2xl border p-4 shadow-sm flex items-start justify-between gap-3 {{ $style }}" x-data="{ dismissed: false }" x-show="!dismissed">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md text-[9px] font-extrabold uppercase tracking-wider {{ $badgeStyle }}">
                                Pengumuman Resmi
                            </span>
                            <h4 class="font-bold text-xs uppercase">{{ $bc->title }}</h4>
                        </div>
                        <p class="text-xs leading-relaxed">{{ $bc->message }}</p>
                    </div>
                    <button type="button" @click="dismissed = true" class="text-slate-400 hover:text-slate-600 text-xs font-bold p-1">✕</button>
                </div>
            @endforeach
        </div>
    @endif

    {{-- 2 TOMBOL AKSI UTAMA PETUGAS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <a href="{{ route('petugas.qrcodes.scan') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl p-5 shadow-xs transition flex items-center justify-between gap-4">
            <div>
                <p class="text-sm sm:text-base font-bold">Scan QR Tiket Masuk</p>
                <p class="text-xs text-emerald-100 mt-0.5">Pindai tiket pengunjung di gerbang masuk</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            </div>
        </a>

        <a href="{{ route('petugas.validasi') }}"
           class="bg-white hover:border-emerald-600 border border-slate-200 text-slate-800 rounded-2xl p-5 shadow-xs transition flex items-center justify-between gap-4">
            <div>
                <p class="text-sm sm:text-base font-bold">Validasi Manual / Loket</p>
                <p class="text-xs text-slate-500 mt-0.5">Cek kode invoice atau validasi tiket di tempat</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>
    </div>

    {{-- 2 KARTU RINGKASAN SHIFT HARI INI --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">
                    Pengunjung Masuk Hari Ini
                </span>
                <p class="text-3xl font-black text-slate-900 mt-1.5">
                    {{ number_format($todayVisitors) }} <span class="text-sm font-semibold text-slate-500">Pax</span>
                </p>
                <p class="text-xs text-emerald-700 font-semibold mt-1">
                    Tervalidasi melalui gate hari ini
                </p>
            </div>
            <a href="{{ route('petugas.pengunjung') }}" class="text-xs font-bold text-emerald-700 hover:underline shrink-0">
                Daftar Hadir →
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">
                    Uang Tunai Shift Ini
                </span>
                <p class="text-3xl font-black text-slate-900 mt-1.5">
                    Rp {{ number_format($todayCashCollected, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    Total tunai loket hari ini
                </p>
            </div>
            <a href="{{ route('petugas.shift-handover.index') }}" class="text-xs font-bold text-emerald-700 hover:underline shrink-0">
                Serah Terima Shift →
            </a>
        </div>
    </div>

    {{-- 1 TABEL UTAMA: JADWAL KEDATANGAN HARI INI --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                    Jadwal Kedatangan Hari Ini
                </h2>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Daftar pengunjung & rombongan yang dijadwalkan masuk hari ini ({{ now()->translatedFormat('d M Y') }}).
                </p>
            </div>
            <a href="{{ route('petugas.riwayat') }}" class="text-xs text-emerald-700 hover:underline font-bold shrink-0">
                Riwayat Scan →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase border-b border-slate-200 text-[10px]">
                    <tr>
                        <th class="px-4 py-3">Sesi / Waktu</th>
                        <th class="px-4 py-3">Nama Tamu / Instansi</th>
                        <th class="px-4 py-3 text-center">Tipe</th>
                        <th class="px-4 py-3 text-center">Pax</th>
                        <th class="px-4 py-3 text-right">Status Gate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($todayArrivals as $arrival)
                        @php
                            $tx = $arrival->transactions->first();
                            $isUsed = $tx && $tx->used_at;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition align-middle">
                            <td class="px-4 py-3 font-semibold text-slate-700 whitespace-nowrap">
                                {{ $arrival->time_slot ?? 'Sesi Fleksibel' }}
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-800">
                                {{ $arrival->nama_penanggung_jawab ?: ($arrival->user->name ?? 'Pengunjung') }}
                            </td>
                            <td class="px-4 py-3 text-center text-[11px] text-slate-600">
                                {{ $arrival->is_rombongan || ($arrival->jumlah_anggota ?? 1) >= 6 ? 'Rombongan' : 'Perorangan' }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-slate-800">
                                {{ $arrival->jumlah_anggota ?? 1 }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if($isUsed)
                                    <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                                        Sudah Masuk
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-700 text-[10px] font-bold">
                                        Belum Masuk
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-xs text-slate-400">
                                Belum ada jadwal kedatangan pengunjung untuk hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
