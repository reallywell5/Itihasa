@extends('layouts.petugas')

@section('title', 'Detail Transaksi Pengunjung')

@section('content')
@php
    $booking = $transaction->booking;
    $museum = $booking->museum;
    $isOffline = (bool) ($booking->is_offline ?? false);
@endphp

<div class="space-y-4 sm:space-y-5">

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-semibold flex items-center justify-between gap-4">
            <span>✓ {{ session('success') }}</span>
            <a href="{{ route('petugas.offline-booking.create') }}"
               class="text-xs font-bold text-emerald-700 hover:underline shrink-0">
                + Transaksi Baru
            </a>
        </div>
    @endif

    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-100 p-5 sm:p-7 shadow-sm">
        <div class="text-center pb-5 mb-5 border-b border-slate-100">
            <div class="flex items-center justify-center gap-2 mb-3">
                @if ($isOffline)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-800 border border-amber-200 text-[10px] font-bold uppercase tracking-wider">
                        Offline · Loket
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-sky-100 text-sky-800 border border-sky-200 text-[10px] font-bold uppercase tracking-wider">
                        Online · QR
                    </span>
                @endif

                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider">
                    {{ $transaction->payment_status === 'paid' ? 'Lunas' : ucfirst($transaction->payment_status) }}
                </span>
            </div>

            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">
                {{ $museum->name }}
            </h1>
            <p class="text-xs text-slate-400 mt-1">{{ $museum->address }}</p>
            <p class="mt-3 font-mono text-sm font-bold text-emerald-700">{{ $transaction->invoice_code }}</p>
        </div>

        <div class="space-y-2.5 text-xs sm:text-sm pb-5 mb-5 border-b border-slate-100">
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Tanggal Kunjungan</span>
                <span class="font-bold text-slate-800">
                    {{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d F Y') }}
                </span>
            </div>
            @if ($booking->time_slot)
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Sesi Kunjungan</span>
                    <span class="font-bold text-slate-800">{{ $booking->time_slot }} WIB</span>
                </div>
            @endif
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Jam Masuk / Validasi</span>
                <span class="font-bold text-slate-800">
                    {{ $transaction->used_at ? $transaction->used_at->format('H:i') . ' WIB' : '-' }}
                </span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Jenis Pemesanan</span>
                <span class="font-bold text-slate-800">
                    {{ $booking->is_rombongan ? 'Rombongan' : 'Individu' }}
                </span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Nama Pengunjung / PJ</span>
                <span class="font-bold text-slate-800">
                    {{ $booking->nama_penanggung_jawab ?: ($booking->user->name ?? 'Pengunjung') }}
                </span>
            </div>
            @if ($booking->is_rombongan && $booking->nama_rombongan)
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Nama Rombongan</span>
                    <span class="font-bold text-emerald-700">{{ $booking->nama_rombongan }}</span>
                </div>
            @endif
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Total Pengunjung</span>
                <span class="font-bold text-slate-800">{{ $booking->jumlah_anggota }} orang</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Metode Pembayaran</span>
                <span class="font-bold text-slate-800 uppercase">
                    {{ $transaction->payment_method === 'cash' ? 'Tunai (Loket)' : strtoupper(str_replace('_', ' ', $transaction->payment_method)) }}
                </span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Petugas Loket / Gate</span>
                <span class="font-bold text-slate-800">{{ $transaction->scannedBy?->name ?? auth()->user()->name }}</span>
            </div>
        </div>

        {{-- RINCIAN TIKET --}}
        <div class="mb-6">
            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 mb-3">Rincian Tiket yang Dibeli</p>
            <div class="bg-slate-50 rounded-xl border border-slate-100 p-4 space-y-2.5 text-xs sm:text-sm">
                @foreach ($booking->ticket_items as $item)
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-slate-800 font-bold">
                                {{ $item['ticket_name'] }} × {{ $item['qty'] }}
                            </span>
                            @if (($item['price'] ?? 0) > 0)
                                <span class="block text-[11px] text-slate-400">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }} / tiket
                                </span>
                            @endif
                        </div>
                        <span class="font-bold text-slate-800">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
                <div class="pt-3 mt-2 border-t border-slate-200 flex justify-between items-baseline">
                    <span class="font-bold text-slate-700">Total Bayar</span>
                    <span class="text-xl font-black text-emerald-700">
                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- AKSI (TANPA CETAK STRUK) --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <a href="{{ route('petugas.pengunjung') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                ← Kembali ke Pengunjung Hari Ini
            </a>

            <a href="{{ route('petugas.offline-booking.create') }}"
               class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                + Transaksi Offline Baru
            </a>
        </div>
    </div>

</div>
@endsection
