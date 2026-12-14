@extends('layouts.petugas')

@section('title', 'Berita Acara Serah Terima Shift')

@section('content')
<div class="space-y-4 sm:space-y-5">

    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3.5 text-xs font-semibold flex items-center justify-between">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
        </div>
    @endif

    {{-- HEADER SIMPEL --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-800">
                Berita Acara Serah Terima Shift
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $museum->name ?? 'Museum Mitra' }} • Petugas: {{ $user->name }}
            </p>
        </div>
        <div class="text-[11px] font-mono text-slate-500 bg-slate-50 px-2.5 py-1 rounded border border-slate-200 self-start sm:self-auto">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- RINGKASAN DATA HARI INI (BARIS SIMPEL TANPA BANYAK GRID) --}}
    <div class="bg-white rounded-xl border border-slate-200 p-3.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div>
            <span class="text-slate-400">Total Scan:</span>
            <span class="font-bold text-slate-800 ml-1">{{ $totalScans }} ({{ $successfulScans }} Berhasil)</span>
        </div>
        <div class="h-4 w-[1px] bg-slate-200 hidden sm:block"></div>
        <div>
            <span class="text-slate-400">Tamu Masuk:</span>
            <span class="font-bold text-emerald-700 ml-1">{{ $totalPax }} Pax</span>
        </div>
        <div class="h-4 w-[1px] bg-slate-200 hidden sm:block"></div>
        <div>
            <span class="text-slate-400">Kas Loket Fisik:</span>
            <span class="font-bold text-slate-800 ml-1 font-mono">Rp {{ number_format($cashCollected, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- FORMULIR SERAH TERIMA --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
        <h2 class="text-sm font-bold text-slate-800 mb-3 pb-2 border-b border-slate-100">
            Formulir Pergantian Jaga
        </h2>

        <form method="POST" action="{{ route('petugas.shift-handover.store') }}" class="space-y-3.5 text-xs">
            @csrf

            {{-- PETUGAS PENGGANTI --}}
            <div>
                <label class="block font-semibold text-slate-700 mb-1">
                    Petugas Shift Pengganti (Opsional)
                </label>
                <select name="incoming_officer_id"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-1 focus:ring-emerald-600">
                    <option value="">-- Pilih Rekan Pengganti Shift --</option>
                    @foreach($colleagues as $colleague)
                        <option value="{{ $colleague->id }}" {{ old('incoming_officer_id') == $colleague->id ? 'selected' : '' }}>
                            {{ $colleague->name }}
                        </option>
                    @endforeach
                </select>
                @error('incoming_officer_id')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- KAS & KONDISI GATE --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">
                        Fisik Kas Laci Tunai (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="cash_counted"
                           value="{{ old('cash_counted', $cashCollected) }}"
                           min="0" step="1000"
                           required
                           placeholder="0"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 font-mono font-bold focus:outline-none focus:ring-1 focus:ring-emerald-600">
                    @error('cash_counted')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">
                        Kondisi Hardware Gate <span class="text-red-500">*</span>
                    </label>
                    <select name="gate_condition"
                            required
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-1 focus:ring-emerald-600">
                        <option value="normal" {{ old('gate_condition') === 'normal' ? 'selected' : '' }}>✓ Normal & Berfungsi Baik</option>
                        <option value="perlu_perhatian" {{ old('gate_condition') === 'perlu_perhatian' ? 'selected' : '' }}>▲ Perlu Perhatian</option>
                        <option value="kendala" {{ old('gate_condition') === 'kendala' ? 'selected' : '' }}>✕ Ada Kendala Teknis</option>
                    </select>
                    @error('gate_condition')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- CATATAN --}}
            <div>
                <label class="block font-semibold text-slate-700 mb-1">
                    Catatan Operasional / Pesan Shift <span class="text-red-500">*</span>
                </label>
                <textarea name="notes" rows="3" required
                          placeholder="Tuliskan catatan penting operasional shift ini..."
                          class="w-full rounded-lg border border-slate-200 p-3 text-xs text-slate-800 focus:outline-none focus:ring-1 focus:ring-emerald-600 leading-relaxed">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                Simpan Berita Acara Shift
            </button>
        </form>
    </div>

    {{-- RIWAYAT SERAH TERIMA TERAKHIR (LIST SEDERHANA) --}}
    @if($recentHandovers->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                Riwayat Berita Acara Terbaru
            </h2>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($recentHandovers as $handover)
                    @php
                        $d = $handover->data ?? [];
                    @endphp
                    <div class="py-2.5 first:pt-0 last:pb-0 space-y-1">
                        <div class="flex items-center justify-between text-slate-800 font-semibold">
                            <span>{{ $handover->title }}</span>
                            <span class="text-[10px] text-slate-400 font-normal font-mono">{{ $handover->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600">{{ $handover->message }}</p>
                        @if(!empty($d['notes']))
                            <p class="text-slate-500 text-[11px] bg-slate-50 p-2 rounded border border-slate-100 italic">
                                "{{ $d['notes'] }}"
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection