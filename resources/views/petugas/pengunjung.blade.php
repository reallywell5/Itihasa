@extends('layouts.petugas')

@section('title', 'Pengunjung Hari Ini')

@section('content')
@php
    $offlineCount = $transactions->filter(fn ($t) => (bool) ($t->booking->is_offline ?? false))->count();
    $onlineCount = $transactions->count() - $offlineCount;
@endphp

<div class="space-y-4 sm:space-y-5">

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-800">
                Daftar Pengunjung Hari Ini
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Pantau seluruh pengunjung yang masuk melalui pemindaian QR Online maupun pembelian langsung di Loket Offline.
            </p>
        </div>

        <a href="{{ route('petugas.offline-booking.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm shrink-0">
            + Pembelian Offline
        </a>
    </div>

    {{-- RINGKASAN KANAL ONLINE VS OFFLINE --}}
    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <div class="bg-white rounded-xl border border-slate-100 p-3.5 sm:p-4 shadow-sm">
            <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Transaksi</p>
            <p class="text-xl sm:text-2xl font-black text-slate-800 mt-1">{{ $transactions->count() }}</p>
        </div>
        <div class="bg-white rounded-xl border border-sky-100 p-3.5 sm:p-4 shadow-sm">
            <p class="text-[10px] sm:text-[11px] font-bold text-sky-600 uppercase tracking-wider">Online · QR</p>
            <p class="text-xl sm:text-2xl font-black text-sky-700 mt-1">{{ $onlineCount }}</p>
        </div>
        <div class="bg-white rounded-xl border border-amber-100 p-3.5 sm:p-4 shadow-sm">
            <p class="text-[10px] sm:text-[11px] font-bold text-amber-600 uppercase tracking-wider">Offline · Loket</p>
            <p class="text-xl sm:text-2xl font-black text-amber-700 mt-1">{{ $offlineCount }}</p>
        </div>
    </div>

    {{-- TABLE --}}
    <div x-data="{ search: '', channel: 'all' }" class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
        <div class="p-3.5 sm:p-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
            {{-- FILTER TAB ONLINE / OFFLINE --}}
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button"
                        @click="channel = 'all'"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition"
                        :class="channel === 'all' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    Semua ({{ $transactions->count() }})
                </button>
                <button type="button"
                        @click="channel = 'online'"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition"
                        :class="channel === 'online' ? 'bg-sky-600 text-white shadow-sm' : 'bg-sky-50 text-sky-700 hover:bg-sky-100'">
                    Online · QR ({{ $onlineCount }})
                </button>
                <button type="button"
                        @click="channel = 'offline'"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition"
                        :class="channel === 'offline' ? 'bg-amber-600 text-white shadow-sm' : 'bg-amber-50 text-amber-800 hover:bg-amber-100'">
                    Offline · Loket ({{ $offlineCount }})
                </button>
            </div>

            {{-- SEARCH BAR --}}
            <div class="relative w-full md:w-64">
                <input type="text"
                       x-model="search"
                       placeholder="Cari nama / rombongan / invoice..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-600">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                </svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">Pengunjung</th>
                        <th class="px-4 py-3">Sumber</th>
                        <th class="px-4 py-3">Kode Invoice</th>
                        <th class="px-4 py-3">Rincian Tiket</th>
                        <th class="px-4 py-3">Jam Masuk</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($transactions as $transaction)
                        @php
                            $booking = $transaction->booking;
                            $isOffline = (bool) ($booking->is_offline ?? false);
                            $visitorName = $booking->nama_penanggung_jawab ?: ($booking->user->name ?? 'Pengunjung');
                            $searchHaystack = strtolower($visitorName.' '.($booking->nama_rombongan ?? '').' '.$transaction->invoice_code);
                        @endphp
                        <tr x-show="(channel === 'all' || channel === '{{ $isOffline ? 'offline' : 'online' }}') && (!search || @js($searchHaystack).includes(search.toLowerCase()))"
                            class="hover:bg-slate-50/70 transition align-middle">
                            <td class="px-4 py-3 font-bold text-slate-800">
                                {{ $visitorName }}
                                @if ($booking->is_rombongan && $booking->nama_rombongan)
                                    <span class="block text-[10px] text-emerald-700 font-semibold">
                                        Rombongan: {{ $booking->nama_rombongan }} ({{ $booking->jumlah_anggota }} pax)
                                    </span>
                                @else
                                    <span class="block text-[10px] text-slate-400 font-normal">
                                        {{ $booking->museum->name ?? '' }} · {{ $booking->jumlah_anggota ?? 1 }} pax
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($isOffline)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 border border-amber-200 text-[10px] font-bold">
                                        Offline · Loket
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-sky-100 text-sky-800 border border-sky-200 text-[10px] font-bold">
                                        Online · QR
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-[11px] text-slate-600 whitespace-nowrap">
                                {{ $transaction->invoice_code }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="space-y-0.5">
                                    @foreach($booking->ticket_items ?? [] as $item)
                                        <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold mr-1">
                                            {{ $item['ticket_name'] ?? 'Tiket' }} (x{{ $item['qty'] ?? 1 }})
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-500 whitespace-nowrap">
                                {{ $transaction->used_at ? $transaction->used_at->format('H:i') . ' WIB' : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('petugas.offline-booking.receipt', $transaction->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-[11px] font-bold transition">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-xs text-slate-400">
                                Belum ada data pengunjung yang masuk hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
