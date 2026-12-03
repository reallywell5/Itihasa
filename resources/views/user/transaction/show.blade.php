@extends('layouts.user')

@section('title', $transaction?->booking?->museum?->name ?? 'Detail Transaksi')

@section('content')

@php
    $museum = $transaction->booking->museum;
@endphp

<section class="py-4 sm:py-8">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b border-neutral-200">
        <div>
            <a href="{{ route('user.profile') }}"
               class="inline-flex items-center gap-1.5 text-xs text-[#5A5A5A] font-semibold uppercase tracking-wider hover:text-[#1A1A1A] transition duration-200 mb-3">
                <span>←</span>
                <span>Kembali ke Profil</span>
            </a>
            <h1 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A1A1A] tracking-[-0.015em]">
                Detail <span class="italic">Transaksi</span>
            </h1>
        </div>

        <p class="text-xs font-medium text-[#8C3B2B] uppercase tracking-[0.2em]">
            {{ $transaction->invoice_code }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-8 items-start">

        {{-- LEFT --}}
        <div>
            {{-- IMAGE --}}
            <div class="relative h-56 sm:h-72 w-full overflow-hidden rounded-lg border border-neutral-200 bg-neutral-100 mb-6">
                <img src="{{ $museum->image
                    ? asset('storage/' . $museum->image)
                    : asset('images/institutional/hero-museum.jpg') }}"
                     alt="{{ $museum->name }}"
                     class="w-full h-full object-cover">
            </div>

            {{-- DETAIL --}}
            <div class="bg-white rounded-lg border border-neutral-200 p-6 sm:p-8 mb-6">
                <div class="pb-5 mb-5 border-b border-neutral-200">
                    <span class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold">
                        Detail Transaksi
                    </span>
                    <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#1A1A1A] mt-1">
                        {{ $museum->name }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#5A5A5A] mt-1">
                        {{ $museum->address }}
                    </p>
                </div>

                {{-- TRANSACTION INFO --}}
                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between items-center py-2 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Kode Invoice</span>
                        <span class="font-mono font-semibold text-[#1A1A1A]">
                            {{ $transaction->invoice_code }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Tanggal Kunjungan</span>
                        <span class="font-semibold text-[#1A1A1A]">
                            {{ $transaction->booking->visit_date ? \Carbon\Carbon::parse($transaction->booking->visit_date)->translatedFormat('d F Y') : '-' }}
                        </span>
                    </div>

                    @if($transaction->booking->time_slot)
                        <div class="flex justify-between items-center py-2 border-b border-neutral-100 text-[#5A5A5A]">
                            <span>Sesi Waktu</span>
                            <span class="font-semibold text-[#1A1A1A] bg-[#F8F7F4] px-2.5 py-0.5 rounded-sm border border-neutral-200 text-[11px]">
                                {{ $transaction->booking->time_slot }}
                            </span>
                        </div>
                    @endif

                    @if($transaction->booking->reschedule_count > 0)
                        <div class="flex justify-between items-center py-2 border-b border-neutral-100 text-[#5A5A5A]">
                            <span>Status Perubahan Jadwal</span>
                            <span class="font-semibold text-[#8C3B2B] bg-amber-50 px-2.5 py-0.5 rounded-sm border border-amber-200 text-[11px]" title="Jadwal awal: {{ $transaction->booking->original_visit_date ? \Carbon\Carbon::parse($transaction->booking->original_visit_date)->translatedFormat('d M Y') : '-' }}">
                                Diubah Mandiri (1x)
                            </span>
                        </div>
                    @endif

                    <div class="flex justify-between items-center py-2 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Metode Pembayaran</span>
                        <span class="font-semibold text-[#1A1A1A] capitalize">
                            {{ str_replace('_', ' ', $transaction->payment_method) }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Status Pembayaran</span>
                        <span class="px-2.5 py-0.5 rounded-sm text-[10px] font-semibold uppercase tracking-wider
                            {{ $transaction->payment_status == 'paid' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($transaction->payment_status == 'pending' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-rose-50 text-[#8C3B2B] border border-rose-200') }}">
                            {{ ucfirst($transaction->payment_status) }}
                        </span>
                    </div>

                    @if ($transaction->booking->is_rombongan)
                        <div class="flex justify-between items-center py-2 border-b border-neutral-100 text-[#5A5A5A]">
                            <span>Tipe Booking</span>
                            <span class="px-2.5 py-0.5 rounded-sm text-[10px] font-semibold bg-[#F8F7F4] text-[#1A1A1A] border border-neutral-200">
                                Rombongan ({{ $transaction->booking->jumlah_anggota }} orang)
                            </span>
                        </div>
                    @endif

                    <div class="pt-3">
                        <p class="text-[10px] uppercase tracking-wider font-semibold text-[#8C3B2B] mb-2">Rincian Pembelian Tiket</p>
                        <div class="space-y-1.5 mb-4 bg-[#F8F7F4] p-4 rounded-md border border-neutral-200 text-xs">
                            @foreach($transaction->booking->ticket_items ?? [] as $item)
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="font-semibold text-[#1A1A1A]">{{ $item['ticket_name'] ?? 'Tiket' }}</span>
                                        <span class="text-[#5A5A5A]"> x{{ $item['qty'] ?? 1 }}</span>
                                    </div>
                                    <span class="font-semibold text-[#1A1A1A]">
                                        @if(($item['subtotal'] ?? 0) > 0)
                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                        @else
                                            {{ $item['qty'] ?? 1 }} tiket
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between items-baseline pt-3 border-t border-neutral-200">
                            <span class="text-[#1A1A1A] font-semibold text-sm">Total Pembayaran</span>
                            <span class="font-sans font-semibold text-[#8C3B2B] text-2xl">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MANIFES ROMBONGAN --}}
            @if ($transaction->booking->is_rombongan && !empty($transaction->booking->manifest))
                <div class="bg-white rounded-sm border border-neutral-200 p-6 mb-6">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-neutral-200">
                        <h2 class="font-serif text-lg font-semibold text-[#1A1A1A]">
                            Manifes Rombongan
                        </h2>
                        <span class="text-xs font-semibold text-[#B8860B]">
                            {{ count($transaction->booking->manifest) }} anggota
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        @foreach ($transaction->booking->manifest as $index => $nama)
                            <div class="flex items-center gap-2.5 py-2 px-3 bg-[#F8F7F4] border border-neutral-200 rounded-sm">
                                <span class="font-semibold text-[#B8860B] w-5 shrink-0">{{ $index + 1 }}.</span>
                                <span class="text-[#1A1A1A] truncate">{{ $nama }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- RIGHT ACTIONS --}}
        <div>
            <div class="sticky top-28 bg-white rounded-lg border border-neutral-200 p-6 shadow-[0_2px_12px_rgba(0,0,0,0.03)]">
                <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-1">Aksi</p>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A] mb-5 pb-4 border-b border-neutral-200">
                    Tiket &amp; Jadwal
                </h2>

                <a href="{{ route('user.ticket', $transaction->id) }}"
                   class="w-full flex justify-center py-3.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white font-medium text-sm tracking-wide transition duration-300 shadow-sm">
                    Lihat E-Tiket QR
                </a>

                @if($transaction->booking->isReschedulable())
                    <div x-data="{ openReschedule: false }">
                        <button type="button" @click="openReschedule = true"
                                class="mt-2.5 w-full flex justify-center items-center gap-1.5 py-3 rounded-md border border-[#8C3B2B]/40 bg-[#F8F7F4] text-[#8C3B2B] font-medium text-xs tracking-wide hover:bg-neutral-100 transition duration-300">
                            <span>Ubah Jadwal Kunjungan</span>
                        </button>

                        {{-- MODAL RESCHEDULE --}}
                        <div x-show="openReschedule" x-cloak
                             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
                            <div @click.away="openReschedule = false" class="bg-white rounded-sm max-w-md w-full p-6 shadow-2xl text-left border border-neutral-200">
                                <div class="flex items-center justify-between pb-3 border-b border-neutral-200">
                                    <h3 class="font-serif text-base font-semibold text-[#1A1A1A]">Ubah Jadwal Kunjungan Mandiri</h3>
                                    <button type="button" @click="openReschedule = false" class="text-[#5A5A5A] hover:text-[#1A1A1A] text-lg font-semibold leading-none">&times;</button>
                                </div>

                                <form method="POST" action="{{ route('bookings.reschedule', $transaction->booking->id) }}" class="mt-4 space-y-4">
                                    @csrf
                                    <div class="bg-[#F8F7F4] rounded-sm p-3 border border-neutral-200 text-[11px] text-[#5A5A5A] leading-relaxed">
                                        <strong class="text-[#1A1A1A]">Kebijakan Pengubahan Jadwal:</strong> Maksimal dilakukan 1 kali dan paling lambat H-1 sebelum tanggal kunjungan awal. Kuota tiket pada tanggal baru harus tersedia.
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#1A1A1A] mb-1.5">Pilih Tanggal Baru <span class="text-[#8C3B2B]">*</span></label>
                                        <input type="date" name="new_visit_date" required min="{{ \Carbon\Carbon::tomorrow()->toDateString() }}"
                                               class="w-full px-3.5 py-2.5 text-xs bg-[#F8F7F4] border border-neutral-200 rounded-sm focus:bg-white focus:border-[#B8860B] focus:outline-none transition">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#1A1A1A] mb-1.5">Pilih Sesi Waktu Baru</label>
                                        <select name="new_time_slot" class="w-full px-3.5 py-2.5 text-xs bg-[#F8F7F4] border border-neutral-200 rounded-sm focus:bg-white focus:border-[#B8860B] focus:outline-none transition">
                                            @foreach(($transaction->booking->museum ?? \App\Models\Museum::find($transaction->booking->museum_id))->getTimeSlots() as $slot)
                                                <option value="{{ $slot['time'] }}" {{ ($transaction->booking->time_slot === $slot['time']) ? 'selected' : '' }}>
                                                    {{ $slot['label'] }} ({{ $slot['time'] }} WIB)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="pt-2 flex items-center justify-end gap-2">
                                        <button type="button" @click="openReschedule = false"
                                                class="px-4 py-2.5 rounded-sm border border-neutral-300 text-xs font-semibold text-[#5A5A5A] hover:bg-[#F8F7F4] transition">
                                            Batal
                                        </button>
                                        <button type="submit"
                                                class="px-4 py-2.5 rounded-sm bg-[#1A1A1A] text-white text-xs font-semibold hover:bg-[#B8860B] transition duration-300">
                                            Simpan Jadwal Baru
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @elseif($transaction->booking->reschedule_count >= 1)
                    <div class="mt-2.5 p-2.5 rounded-sm bg-white border border-neutral-200 text-[11px] text-[#5A5A5A] text-center">
                        Batas maksimal 1x pengubahan jadwal telah digunakan.
                    </div>
                @endif

                <a href="{{ route('user.profile') }}"
                   class="mt-2.5 w-full flex justify-center py-3 rounded-md border border-neutral-300 bg-[#F8F7F4] text-[#1A1A1A] font-medium text-xs tracking-wide hover:bg-neutral-100 transition duration-300">
                    Kembali ke Profil
                </a>
            </div>
        </div>

    </div>

</section>

@endsection
