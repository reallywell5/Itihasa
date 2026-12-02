@extends('layouts.petugas')

@section('title', 'Serah Terima Shift Kerja')

@section('content')
<div class="space-y-4 sm:space-y-6">

    {{-- ALERT SUCCESS / ERROR --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold border border-blue-100">
                    Protokol Pergantian Jaga
                </span>
                @if($museum)
                    <span class="text-xs text-slate-400 font-semibold">• {{ $museum->name }}</span>
                @endif
            </div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-800 mt-1">
                Berita Acara Serah Terima Shift
            </h1>
            <p class="text-xs text-slate-400 mt-0.5 max-w-xl">
                Rekonsiliasi pindaian tiket hari ini, pencatatan fisik kas loket, serta penyerahan inventaris gate ke petugas shift berikutnya.
            </p>
        </div>

        <div class="flex items-center gap-2 text-xs font-mono font-semibold text-slate-500 bg-slate-50 px-3 py-2 rounded-xl border border-slate-100 shrink-0">
            <span>Petugas: {{ $user->name }}</span>
            <span>•</span>
            <span>ID: PTG-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>

    {{-- 4 STATISTIK SHIFT HARI INI --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                Total Pindaian Shift Ini
            </span>
            <div class="text-2xl font-black text-slate-800">
                {{ number_format($totalScans) }} <span class="text-xs font-semibold text-slate-400">Scan</span>
            </div>
            <span class="text-[10px] text-slate-400 mt-1 block">
                Upaya scan di gate hari ini
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-100 bg-gradient-to-br from-white to-emerald-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block mb-1">
                Tiket Sah Masuk
            </span>
            <div class="text-2xl font-black text-emerald-800">
                {{ number_format($successfulScans) }} <span class="text-xs font-semibold text-emerald-600">Tiket</span>
            </div>
            <span class="text-[10px] text-emerald-600 mt-1 block">
                Terverifikasi lolos gerbang
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-blue-100 bg-gradient-to-br from-white to-blue-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 block mb-1">
                Total Pengunjung Masuk (Pax)
            </span>
            <div class="text-2xl font-black text-blue-900">
                {{ number_format($totalPax) }} <span class="text-xs font-semibold text-blue-600">Orang</span>
            </div>
            <span class="text-[10px] text-blue-600 mt-1 block">
                Termasuk anggota rombongan
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-amber-100 bg-gradient-to-br from-white to-amber-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700 block mb-1">
                Uang Tunai Loket Fisik
            </span>
            <div class="text-xl sm:text-2xl font-black text-amber-900 font-mono">
                Rp {{ number_format($cashCollected, 0, ',', '.') }}
            </div>
            <span class="text-[10px] text-amber-700 mt-1 block">
                Harus cocok dengan hitungan kasir
            </span>
        </div>
    </div>

    {{-- DUA KOLOM: FORM SERAH TERIMA & RIWAYAT BERITA ACARA --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- FORM SERAH TERIMA SHIFT (7/12) --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-slate-800">
                    Formulir Berita Acara Pergantian Jaga
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Pastikan fisik uang laci dihitung bersama petugas shift berikutnya sebelum meninggalkan pos.
                </p>
            </div>

            <form method="POST" action="{{ route('petugas.shift-handover.store') }}" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-bold text-slate-700 mb-1">
                        Petugas Shift Pengganti (On-Coming Officer)
                    </label>
                    <select name="incoming_officer_id"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Pilih Rekan Pengganti Shift (Opsional) --</option>
                        @foreach($colleagues as $colleague)
                            <option value="{{ $colleague->id }}" {{ old('incoming_officer_id') == $colleague->id ? 'selected' : '' }}>
                                {{ $colleague->name }} (ID: PTG-{{ str_pad($colleague->id, 4, '0', STR_PAD_LEFT) }})
                            </option>
                        @endforeach
                    </select>
                    @error('incoming_officer_id')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">
                            Fisik Kas Laci Tunai (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="cash_counted"
                               value="{{ old('cash_counted', $cashCollected) }}"
                               min="0" step="1000"
                               required
                               placeholder="Contoh: 150000"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 font-mono font-bold focus:ring-2 focus:ring-emerald-500">
                        <p class="text-[10px] text-slate-400 mt-1">Uang riil yang diserahterimakan di laci kasir.</p>
                        @error('cash_counted')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">
                            Kondisi Fasilitas & Hardware Gate <span class="text-red-500">*</span>
                        </label>
                        <select name="gate_condition"
                                required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-emerald-500">
                            <option value="normal" {{ old('gate_condition') === 'normal' ? 'selected' : '' }}>✓ Normal & Berfungsi Baik</option>
                            <option value="perlu_perhatian" {{ old('gate_condition') === 'perlu_perhatian' ? 'selected' : '' }}>▲ Perlu Perhatian / Pembersihan</option>
                            <option value="kendala" {{ old('gate_condition') === 'kendala' ? 'selected' : '' }}>✕ Ada Kendala / Masalah Hardware</option>
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1">Status barcode scanner & barrier gerbang.</p>
                        @error('gate_condition')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">
                        Catatan Kejadian, Rombongan Tertunda, atau Instruksi Khusus <span class="text-red-500">*</span>
                    </label>
                    <textarea name="notes" rows="4" required
                              placeholder="Tuliskan catatan penting operasional (misal: rombongan SMPN 1 sisa 10 pax belum hadir, scanner gate 2 baterai menipis, barang tertinggal di laci loket)..."
                              class="w-full rounded-xl border border-slate-200 p-3 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 leading-relaxed">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Simpan Berita Acara & Kirim ke Pengawas</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- RIWAYAT SERAH TERIMA TERAKHIR (5/12) --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-slate-800">
                    Riwayat Berita Acara Shift
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Catatan arsip serah terima petugas di museum Anda.
                </p>
            </div>

            <div class="space-y-3">
                @forelse($recentHandovers as $handover)
                    @php
                        $d = $handover->data ?? [];
                    @endphp
                    <div class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/60 hover:bg-slate-50 transition space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">{{ $handover->title }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $handover->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $handover->message }}</p>
                        @if(! empty($d['notes']))
                            <div class="bg-white p-2 rounded-lg border border-slate-100 text-[11px] text-slate-700 italic">
                                "{{ $d['notes'] }}"
                            </div>
                        @endif
                        <div class="flex items-center gap-2 text-[10px] text-slate-400 pt-1">
                            @if(isset($d['cash_counted']))
                                <span>Fisik Kas: Rp {{ number_format($d['cash_counted'], 0, ',', '.') }}</span>
                                <span>•</span>
                            @endif
                            @if(isset($d['total_pax']))
                                <span>{{ $d['total_pax'] }} Pax</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-xs italic">
                        Belum ada riwayat serah terima shift yang tercatat hari ini.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
