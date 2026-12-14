@extends('layouts.app')

@section('title', 'Edit Kode Promo & Kupon Diskon')

@section('content')
<div class="max-w-3xl mx-auto space-y-5" x-data="{ discountType: '{{ old('discount_type', $promo->discount_type) }}' }">

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">
                Edit Kupon Promo: <span class="font-mono text-[#1e3a8a]">{{ $promo->code }}</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Perbarui nilai diskon, kuota, atau perpanjang masa berlaku kupon promo kapan pun diperlukan.
            </p>
        </div>

        <a href="{{ route('admin.promos.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
            ← Kembali
        </a>
    </div>

    {{-- ALERT --}}
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl px-4 py-3">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl px-4 py-3">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            @if($isSuperAdmin)
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Museum (Opsional: Kosongkan untuk Global)
                    </label>
                    <select name="museum_id" class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                        <option value="" {{ old('museum_id', $promo->museum_id) ? '' : 'selected' }}>Kupon Berlaku untuk Semua Museum (Global)</option>
                        @foreach($museums as $m)
                            <option value="{{ $m->id }}" {{ (string) old('museum_id', $promo->museum_id) === (string) $m->id ? 'selected' : '' }}>
                                {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Kode Kupon <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="code" required
                           value="{{ old('code', $promo->code) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs font-mono font-bold uppercase text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Judul Promo <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" required
                           value="{{ old('title', $promo->title) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Tipe Diskon <span class="text-red-500">*</span>
                    </label>
                    <select name="discount_type" x-model="discountType" required
                            class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                        <option value="percent">Persentase (%)</option>
                        <option value="fixed">Nominal Tetap (Rp)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nilai Diskon <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="discount_value" required min="1"
                           value="{{ old('discount_value', $promo->discount_value) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Min. Belanja (Rp)
                    </label>
                    <input type="number" name="min_total_price" min="0"
                           value="{{ old('min_total_price', $promo->min_total_price) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>

                <div x-show="discountType === 'percent'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Maks. Diskon (Rp)
                    </label>
                    <input type="number" name="max_discount" min="1" placeholder="Opsional"
                           value="{{ old('max_discount', $promo->max_discount) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Batas Kuota <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="quota" required min="1"
                           value="{{ old('quota', $promo->quota) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Tgl Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="start_date" required
                           value="{{ old('start_date', $promo->start_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Tgl Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="end_date" required
                           value="{{ old('end_date', $promo->end_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-200 p-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $promo->is_active) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-[#1e3a8a] focus:ring-[#1e3a8a]">
                    <span>Aktifkan kupon promo ini</span>
                </label>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('admin.promos.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#1e3a8a] hover:bg-[#172554] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
