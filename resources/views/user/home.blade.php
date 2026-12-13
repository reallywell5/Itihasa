@extends('layouts.user')

@section('title', 'Beranda — Museum & Warisan Nusantara')

@section('transparent_header')
@endsection

@section('full_bleed')
@endsection

@section('content')

{{-- ===================================================================== --}}
{{-- 1. HERO SECTION (FULL-BLEED EDITORIAL)                                --}}
{{-- ===================================================================== --}}
<section class="relative min-h-[85vh] w-full flex items-end overflow-hidden bg-[#121212]">
    {{-- BACKGROUND VIDEO --}}
    <video id="hero-bg-video"
           autoplay
           muted
           loop
           playsinline
           preload="auto"
           class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none">
        <source src="{{ asset('images/' . rawurlencode('Adobe Express - video museum.mp4')) }}" type="video/mp4">
        <source src="{{ asset('images/' . rawurlencode('Video Museum.mp4')) }}" type="video/mp4">
    </video>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const v = document.getElementById('hero-bg-video');
            if (v) {
                v.muted = true;
                v.play().catch(() => {});
            }
        });
    </script>

    {{-- SUBTLE DARK EDITORIAL GRADIENT OVERLAY FOR TEXT READABILITY --}}
    <div class="absolute inset-0 bg-gradient-to-t from-[#121212]/90 via-[#121212]/40 to-[#121212]/25"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#121212]/70 via-[#121212]/25 to-transparent"></div>

    {{-- HERO EDITORIAL CONTENT --}}
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-32 pb-14 sm:pb-20">
        <div class="max-w-3xl">
            <h1 class="animate-editorial animate-delay-1 font-serif text-[38px] sm:text-5xl lg:text-[68px] xl:text-[76px] font-normal text-white leading-[1.06] tracking-[-0.02em]">
                Menjaga <span class="italic font-normal text-[#F5EFE6]">Jejak</span><br class="hidden sm:block">
                Peradaban <span class="italic font-normal text-[#C59B27]">Nusantara</span>
            </h1>

            <p class="animate-editorial animate-delay-2 font-sans mt-5 text-sm sm:text-base text-neutral-200/95 leading-relaxed max-w-xl font-normal">
                Temukan museum dan rencanakan kunjungan Anda.
            </p>

            {{-- PRIMARY CTA BUTTON --}}
            <div class="animate-editorial animate-delay-3 font-sans mt-8 flex flex-wrap items-center gap-3.5">
                <a href="#pameran"
                   class="px-6 py-3 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-sm font-medium tracking-wide transition duration-300 shadow-sm">
                    Jelajahi museum
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 2. QUICK INFO BAR (INFORMASI KUNJUNGAN RINGKAS — 3 KOLOM)             --}}
{{-- ===================================================================== --}}
@php
    $minCatalogPrice = $minCatalogPrice ?? $museums->map(fn($m) => $m->relationLoaded('tickets') ? $m->tickets->min('price') : $m->lowestTicketPrice())->filter(fn($p) => $p !== null)->min();
    $totalMuseumCount = $totalMuseumCount ?? (method_exists($museums, 'total') ? $museums->total() : $museums->count());
@endphp

<section id="kunjungan" class="w-full bg-[#F8F7F4] border-b border-neutral-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-neutral-200">

            {{-- KOLOM 1: JAM OPERASIONAL PER MUSEUM --}}
            <div class="py-5 sm:pr-6 flex items-center justify-start sm:justify-center gap-3">
                <svg class="w-5 h-5 text-[#8C3B2B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Jam operasional per museum</p>
                    <p class="text-xs text-[#5A5A5A]">Selasa – Minggu, sesuai jadwal destinasi</p>
                </div>
            </div>

            {{-- KOLOM 2: TIKET MASUK --}}
            <div class="py-5 sm:px-6 flex items-center justify-start sm:justify-center gap-3">
                <svg class="w-5 h-5 text-[#8C3B2B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Tiket masuk</p>
                    <p class="text-xs text-[#5A5A5A]">
                        @if($minCatalogPrice !== null && $minCatalogPrice > 0)
                            Mulai Rp {{ number_format($minCatalogPrice, 0, ',', '.') }}
                        @elseif($minCatalogPrice === 0)
                            Tersedia akses gratis &amp; reguler
                        @else
                            Tarif resmi terintegrasi E-Tiket
                        @endif
                    </p>
                </div>
            </div>

            {{-- KOLOM 3: LOKASI MUSEUM --}}
            <div class="py-5 sm:pl-6 flex items-center justify-start sm:justify-center gap-3">
                <svg class="w-5 h-5 text-[#8C3B2B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Lokasi museum</p>
                    <p class="text-xs text-[#5A5A5A]">{{ count($cities ?? []) }} wilayah • {{ $totalMuseumCount }} museum terdaftar</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 3. SECTION PAMERAN & MUSEUM PILIHAN (KATALOG 3 KOLOM TANPA BINGKAI)   --}}
{{-- ===================================================================== --}}
<section id="pameran" class="w-full bg-[#F8F7F4] py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">

        {{-- HEADER & LIVE SEARCH FORM (TANPA FILTER DROPDOWN) --}}
        <div class="pb-8 border-b border-neutral-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A1A1A] tracking-[-0.015em]">
                    @if(request('search'))
                        Hasil Pencarian: <span class="italic">"{{ request('search') }}"</span>
                    @elseif(request('city'))
                        Destinasi di <span class="italic">{{ ucfirst(request('city')) }}</span>
                    @elseif(request('category'))
                        {{ $categories[request('category')] ?? 'Pameran & Museum' }}
                    @else
                        Pameran &amp; Museum Pilihan
                    @endif
                </h2>

                @if(request('search'))
                    <a href="{{ route('user.home') }}#pameran"
                       class="inline-block mt-1.5 text-xs font-medium text-[#8C3B2B] hover:underline">
                        Tampilkan semua museum ×
                    </a>
                @endif
            </div>

            <div class="relative w-full md:w-80"
                 x-data="{
                    q: @js(request('search', '')),
                    results: [],
                    openResults: false,
                    loading: false,
                    async fetchResults() {
                        const term = (this.q || '').trim();
                        if (!term) {
                            this.results = [];
                            this.openResults = false;
                            return;
                        }
                        this.loading = true;
                        try {
                            const res = await fetch('{{ route('museums.search') }}?q=' + encodeURIComponent(term));
                            this.results = await res.json();
                            this.openResults = true;
                        } catch (e) {
                            this.results = [];
                        } finally {
                            this.loading = false;
                        }
                    }
                 }"
                 @click.outside="openResults = false">
                <form method="GET" action="{{ route('user.home') }}#pameran" class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-neutral-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </span>
                    <input type="text"
                           name="search"
                           x-model="q"
                           @input.debounce.200ms="fetchResults()"
                           @focus="if (results.length > 0 || q.trim().length > 0) openResults = true"
                           autocomplete="off"
                           placeholder="Cari museum"
                           class="w-full pl-10 pr-4 py-2.5 rounded-md border border-neutral-200 bg-white text-sm text-[#1A1A1A] placeholder:text-neutral-400 focus:outline-none focus:border-[#8C3B2B] transition duration-200">
                </form>

                {{-- LIVE SEARCH DROPDOWN --}}
                <div x-show="openResults"
                     x-cloak
                     x-transition
                     class="absolute right-0 mt-2 w-full bg-white rounded-lg border border-neutral-200 shadow-xl overflow-hidden z-40 text-[#1A1A1A]">
                    <template x-if="loading">
                        <div class="px-4 py-3 text-xs text-[#5A5A5A]">Mencari museum...</div>
                    </template>
                    <template x-if="!loading && results.length === 0">
                        <div class="px-4 py-3 text-xs text-[#5A5A5A]">
                            Tidak ada museum yang cocok dengan "<span class="font-medium text-[#1A1A1A]" x-text="q"></span>".
                        </div>
                    </template>
                    <template x-if="!loading && results.length > 0">
                        <div class="divide-y divide-neutral-100 max-h-80 overflow-y-auto">
                            <template x-for="item in results" :key="item.id">
                                <a :href="item.detail_url"
                                   class="flex items-center gap-3 px-3.5 py-2.5 hover:bg-[#F8F7F4] transition">
                                    <img :src="item.image" :alt="item.name" class="w-11 h-11 rounded-md object-cover shrink-0 bg-neutral-100">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-serif text-sm font-medium text-[#1A1A1A] truncate" x-text="item.name"></p>
                                        <p class="text-[11px] text-[#5A5A5A] truncate">
                                            <span x-text="item.category"></span> · <span x-text="item.price"></span>
                                        </p>
                                    </div>
                                </a>
                            </template>
                            <a :href="'{{ route('user.home') }}?search=' + encodeURIComponent(q) + '#pameran'"
                               class="block px-3.5 py-2 text-center text-xs font-medium text-[#8C3B2B] bg-[#F8F7F4] hover:bg-neutral-100 transition">
                                Tampilkan di katalog →
                            </a>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- 1-ROW HORIZONTAL BORDERLESS MUSEUM CATALOG SLIDER (WITH PER-CARD PHOTO SLIDER) --}}
        @if($museums->isNotEmpty())
            <div class="mt-8"
                 x-data="{
                    canPrev: false,
                    canNext: true,
                    updateArrows() {
                        const el = this.$refs.track;
                        if (!el) return;
                        this.canPrev = el.scrollLeft > 4;
                        this.canNext = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
                    },
                    slide(dir) {
                        const el = this.$refs.track;
                        if (!el) return;
                        const card = el.querySelector('article');
                        const step = card ? (card.offsetWidth + 32) : (el.clientWidth * 0.85);
                        el.scrollBy({ left: dir * step, behavior: 'smooth' });
                    }
                 }"
                 x-init="$nextTick(() => updateArrows())"
                 @resize.window="updateArrows()">

                {{-- SLIDER CONTROLS --}}
                <div class="flex items-center justify-end mb-4">
                    <div class="flex items-center gap-2">
                        <button type="button"
                                @click="slide(-1)"
                                :disabled="!canPrev"
                                aria-label="Museum sebelumnya"
                                class="w-9 h-9 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] hover:border-[#8C3B2B] hover:text-[#8C3B2B] disabled:opacity-35 disabled:cursor-not-allowed transition flex items-center justify-center text-sm">
                            ←
                        </button>
                        <button type="button"
                                @click="slide(1)"
                                :disabled="!canNext"
                                aria-label="Museum berikutnya"
                                class="w-9 h-9 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] hover:border-[#8C3B2B] hover:text-[#8C3B2B] disabled:opacity-35 disabled:cursor-not-allowed transition flex items-center justify-center text-sm">
                            →
                        </button>
                    </div>
                </div>

                {{-- 1-ROW HORIZONTAL SCROLL-SNAP TRACK --}}
                <div x-ref="track"
                     @scroll.debounce.50ms="updateArrows()"
                     class="flex gap-8 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($museums as $museum)
                        @php
                            $lowestPrice = $museum->relationLoaded('tickets') ? $museum->tickets->min('price') : $museum->lowestTicketPrice();
                            $cityShort = trim(explode(',', $museum->address)[0] ?? $museum->address);

                            $cardPhotos = collect();
                            $mainCardImg = $museum->image
                                ? (Str::startsWith($museum->image, 'storage/')
                                    ? asset($museum->image)
                                    : asset('storage/' . $museum->image))
                                : asset('images/institutional/hero-museum.jpg');
                            $cardPhotos->push($mainCardImg);
                            foreach ($museum->galleries as $gal) {
                                $cardPhotos->push(asset('storage/' . $gal->image_path));
                            }
                        @endphp

                        <article class="group flex flex-col shrink-0 snap-start w-[85%] sm:w-[calc(50%-16px)] lg:w-[calc(33.333%-21.333px)]">
                            {{-- SOFT-ROUNDED PHOTO SLIDER (NO OUTER CARD FRAME) --}}
                            <div x-data="{
                                    photoIdx: 0,
                                    photoTotal: {{ $cardPhotos->count() }},
                                    prevPhoto() { this.photoIdx = (this.photoIdx - 1 + this.photoTotal) % this.photoTotal; },
                                    nextPhoto() { this.photoIdx = (this.photoIdx + 1) % this.photoTotal; }
                                 }"
                                 class="relative aspect-[4/3] w-full overflow-hidden rounded-lg bg-neutral-200">
                                <a href="{{ route('museum.detail', $museum->id) }}" class="block w-full h-full overflow-hidden">
                                    <div class="flex w-full h-full transition-transform duration-500 ease-out"
                                         :style="'transform: translateX(-' + (photoIdx * 100) + '%)'">
                                        @foreach($cardPhotos as $photoUrl)
                                            <img src="{{ $photoUrl }}"
                                                 alt="{{ $museum->name }}"
                                                 class="w-full h-full shrink-0 object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                        @endforeach
                                    </div>
                                </a>

                                @if($cardPhotos->count() > 1)
                                    {{-- PREV / NEXT PHOTO BUTTONS --}}
                                    <button type="button"
                                            @click.prevent.stop="prevPhoto()"
                                            aria-label="Foto sebelumnya"
                                            class="absolute left-2.5 top-1/2 -translate-y-1/2 z-10 w-7 h-7 rounded-full bg-[#121212]/60 hover:bg-[#8C3B2B] text-white text-xs flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition duration-200">
                                        ‹
                                    </button>
                                    <button type="button"
                                            @click.prevent.stop="nextPhoto()"
                                            aria-label="Foto berikutnya"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 z-10 w-7 h-7 rounded-full bg-[#121212]/60 hover:bg-[#8C3B2B] text-white text-xs flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition duration-200">
                                        ›
                                    </button>

                                    {{-- DOTS INDICATOR --}}
                                    <div class="absolute bottom-2.5 inset-x-0 z-10 flex items-center justify-center gap-1.5">
                                        @foreach($cardPhotos as $pIdx => $photoUrl)
                                            <button type="button"
                                                    @click.prevent.stop="photoIdx = {{ $pIdx }}"
                                                    aria-label="Foto {{ $pIdx + 1 }}"
                                                    class="h-1.5 rounded-full transition-all duration-200"
                                                    :class="photoIdx === {{ $pIdx }} ? 'w-4 bg-white' : 'w-1.5 bg-white/55 hover:bg-white/90'"></button>
                                        @endforeach
                                    </div>
                                @endif

                                @auth
                                    @php
                                        $isWishlisted = $museum->wishlists->contains('user_id', auth()->id());
                                    @endphp
                                    <form action="{{ route('user.wishlist.store', $museum->id) }}" method="POST" data-wishlist-form class="absolute top-3 right-3 z-10">
                                        @csrf
                                        <button type="submit"
                                                data-loading-icon-only
                                                data-active-class="bg-white/95 border-red-200 text-red-600 shadow-xs"
                                                data-inactive-class="bg-white/90 border-neutral-200 text-[#1A1A1A] hover:text-red-600"
                                                title="Simpan ke Wishlist"
                                                class="w-8 h-8 rounded-md flex items-center justify-center text-sm border transition duration-300 cursor-pointer {{ $isWishlisted ? 'bg-white/95 border-red-200 text-red-600 shadow-xs' : 'bg-white/90 border-neutral-200 text-[#1A1A1A] hover:text-red-600' }}">
                                            {{ $isWishlisted ? '♥' : '♡' }}
                                        </button>
                                    </form>
                                @endauth
                            </div>

                            {{-- NAME, CITY, PRICE, ACTION DIRECTLY BELOW PHOTO --}}
                            <div class="pt-4 flex flex-col flex-1 justify-between">
                                <div>
                                    <h3 class="font-serif text-xl sm:text-[22px] font-normal text-[#1A1A1A] tracking-tight leading-snug group-hover:text-[#8C3B2B] transition-colors duration-300">
                                        <a href="{{ route('museum.detail', $museum->id) }}">
                                            {{ $museum->name }}
                                        </a>
                                    </h3>
                                    <p class="text-xs text-[#5A5A5A] mt-1">
                                        {{ $cityShort }}
                                    </p>
                                </div>

                                <div class="mt-3 pt-3 border-t border-neutral-200/80 flex items-center justify-between gap-3">
                                    <span class="text-sm font-medium text-[#1A1A1A]">
                                        @if($lowestPrice !== null && $lowestPrice > 0)
                                            Mulai Rp {{ number_format($lowestPrice, 0, ',', '.') }}
                                        @else
                                            <span class="text-emerald-700">Gratis</span>
                                        @endif
                                    </span>

                                    <a href="{{ route('user.booking', $museum->id) }}"
                                       class="inline-flex items-center gap-1.5 text-xs font-medium text-[#8C3B2B] hover:text-[#1A1A1A] transition duration-200">
                                        <span>Pesan tiket</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @else
            <div class="mt-10 py-16 px-6 text-center bg-white border border-neutral-200 rounded-lg">
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-2">Katalog Kosong</p>
                <h3 class="font-serif text-2xl font-normal text-[#1A1A1A]">
                    Pameran atau Museum Tidak Ditemukan
                </h3>
                <p class="text-sm text-[#5A5A5A] mt-2 max-w-md mx-auto">
                    Tidak ada entri yang cocok dengan kata kunci atau filter yang dipilih. Silakan atur ulang pencarian untuk menampilkan seluruh koleksi kami.
                </p>
                <a href="{{ route('user.home') }}#pameran"
                   class="mt-6 inline-block px-5 py-2.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-xs font-medium transition duration-300">
                    Tampilkan Semua
                </a>
            </div>
        @endif

    </div>
</section>

{{-- ===================================================================== --}}
{{-- 4. SECTION SOROTAN KOLEKSI (COLLECTION HIGHLIGHTS — DARK BENTO GRID)  --}}
{{-- ===================================================================== --}}
<section id="koleksi" class="w-full bg-[#161616] text-white py-20 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-neutral-800">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#C59B27] mb-2">
                    Sorotan Koleksi Pilihan
                </p>
                <h2 class="font-serif text-3xl sm:text-4xl font-normal text-white tracking-[-0.015em]">
                    Mahakarya &amp; <span class="italic">Artefak Peradaban</span>
                </h2>
            </div>
            <p class="text-sm text-neutral-400 max-w-md leading-relaxed">
                Dari tinggalan prasejarah dan perunggu ritual hingga seni pahat batu klasik yang merekam peradaban agung Nusantara.
            </p>
        </div>

        {{-- ASYMMETRIC EDITORIAL BENTO GRID --}}
        <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- FEATURED LARGE BENTO CARD (KIRI) --}}
            <a href="#pameran"
               class="lg:col-span-7 group relative overflow-hidden rounded-sm border border-neutral-800 bg-[#121212] min-h-[380px] sm:min-h-[500px] flex items-end">
                <img src="{{ asset('images/institutional/highlight-heirlooms.jpg') }}"
                     alt="Khazanah Nekara Perunggu, Keris Pusaka & Perhiasan Emas Nusantara"
                     class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-[#121212]/95 via-[#121212]/35 to-transparent"></div>

                <div class="relative z-10 p-6 sm:p-8 max-w-xl">
                    <span class="inline-block px-2.5 py-1 rounded-sm bg-[#B8860B] text-white text-[10px] font-semibold uppercase tracking-widest mb-3">
                        Khazanah Emas &amp; Perunggu
                    </span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-normal text-white tracking-tight group-hover:text-[#C59B27] transition-colors duration-300">
                        Nekara Ritual &amp; <span class="italic">Pusaka Kerajaan Kuno</span>
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm text-neutral-300 leading-relaxed">
                        Karya metalurgi tinggi abad lampau meliputi nekara perunggu upacara, keris berpamoran klasik, serta perhiasan kebesaran keraton.
                    </p>
                    <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#C59B27]">
                        <span>Lihat Pameran Terkait</span>
                        <span class="group-hover:translate-x-1 transition-transform duration-300">→</span>
                    </span>
                </div>
            </a>

            {{-- RIGHT COLUMN: 2 STACKED EDITORIAL CARDS --}}
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">

                {{-- CARD 2 --}}
                <a href="{{ route('user.home', ['category' => 'museum']) }}#pameran"
                   class="group relative overflow-hidden rounded-sm border border-neutral-800 bg-[#121212] min-h-[238px] flex items-end">
                    <img src="{{ asset('images/editorial/sculpture-generated.jpg') }}"
                         alt="Seni Pahat Batu & Ruang Galeri Monolit"
                         class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121212]/95 via-[#121212]/40 to-transparent"></div>

                    <div class="relative z-10 p-6 w-full">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#C59B27] block mb-1.5">
                            Arkeologi &amp; Seni Pahat
                        </span>
                        <div class="flex items-end justify-between gap-3">
                            <h3 class="font-serif text-xl font-semibold text-white tracking-tight group-hover:text-[#C59B27] transition-colors duration-300">
                                Monolit Batu &amp; Inti Perunggu
                            </h3>
                            <span class="text-sm text-white group-hover:translate-x-1 transition-transform duration-300">→</span>
                        </div>
                    </div>
                </a>

                {{-- CARD 3 --}}
                <a href="{{ route('user.home', ['category' => 'budaya']) }}#pameran"
                   class="group relative overflow-hidden rounded-sm border border-neutral-800 bg-[#121212] min-h-[238px] flex items-end">
                    <img src="{{ asset('images/institutional/tokoh-kebangsaan.jpg') }}"
                         alt="Sejarah Tokoh Kebangsaan & Wastra Nusantara"
                         class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121212]/95 via-[#121212]/40 to-transparent"></div>

                    <div class="relative z-10 p-6 w-full">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#C59B27] block mb-1.5">
                            Sejarah &amp; Etnografi
                        </span>
                        <div class="flex items-end justify-between gap-3">
                            <h3 class="font-serif text-xl font-semibold text-white tracking-tight group-hover:text-[#C59B27] transition-colors duration-300">
                                Tokoh Kebangsaan &amp; Tradisi Wastra
                            </h3>
                            <span class="text-sm text-white group-hover:translate-x-1 transition-transform duration-300">→</span>
                        </div>
                    </div>
                </a>

            </div>

        </div>

    </div>
</section>

{{-- ===================================================================== --}}
{{-- 5. BERITA & ARTIKEL KURATORIAL (3-UP COMPACT 4:3 AUTO-SLIDER) + FAQ   --}}
{{-- ===================================================================== --}}
@php
    $newsMuseums = $museums->values();
@endphp

<section id="tentang" class="w-full bg-[#F8F7F4] py-20 sm:py-24 border-b border-neutral-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">

        @if($newsMuseums->isNotEmpty())
            <div x-data="{
                    timer: null,
                    startAuto() {
                        this.stopAuto();
                        this.timer = setInterval(() => { this.next(); }, 4500);
                    },
                    stopAuto() {
                        if (this.timer) {
                            clearInterval(this.timer);
                            this.timer = null;
                        }
                    },
                    next() {
                        const el = this.$refs.newsTrack;
                        if (!el) return;
                        if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 8) {
                            el.scrollTo({ left: 0, behavior: 'smooth' });
                        } else {
                            const card = el.querySelector('article');
                            const step = card ? (card.offsetWidth + 32) : (el.clientWidth * 0.85);
                            el.scrollBy({ left: step, behavior: 'smooth' });
                        }
                    },
                    prev() {
                        const el = this.$refs.newsTrack;
                        if (!el) return;
                        if (el.scrollLeft <= 8) {
                            el.scrollTo({ left: el.scrollWidth, behavior: 'smooth' });
                        } else {
                            const card = el.querySelector('article');
                            const step = card ? (card.offsetWidth + 32) : (el.clientWidth * 0.85);
                            el.scrollBy({ left: -step, behavior: 'smooth' });
                        }
                    }
                 }"
                 x-init="startAuto()"
                 @mouseenter="stopAuto()"
                 @mouseleave="startAuto()">

                {{-- SECTION HEADER + MANUAL SLIDE ARROWS --}}
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#8C3B2B] mb-1.5">
                            Publikasi Kuratorial
                        </p>
                        <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A1A1A] tracking-[-0.015em]">
                            Berita &amp; <span class="italic">Artikel</span>
                        </h2>
                    </div>

                    @if($newsMuseums->count() > 1)
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="prev()"
                                    aria-label="Berita sebelumnya"
                                    class="w-9 h-9 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] hover:border-[#8C3B2B] hover:text-[#8C3B2B] transition flex items-center justify-center text-sm">
                                ←
                            </button>
                            <button type="button"
                                    @click="next()"
                                    aria-label="Berita berikutnya"
                                    class="w-9 h-9 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] hover:border-[#8C3B2B] hover:text-[#8C3B2B] transition flex items-center justify-center text-sm">
                                →
                            </button>
                        </div>
                    @endif
                </div>

                {{-- 3-UP COMPACT 4:3 NON-CLICKABLE NEWS & ARTICLES AUTO-SLIDER --}}
                <div x-ref="newsTrack"
                     class="flex gap-8 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($newsMuseums as $newsMuseum)
                        @php
                            $newsImg = $newsMuseum->image
                                ? (Str::startsWith($newsMuseum->image, 'storage/')
                                    ? asset($newsMuseum->image)
                                    : asset('storage/' . $newsMuseum->image))
                                : asset('images/institutional/hero-museum.jpg');
                        @endphp
                        <article class="shrink-0 snap-start w-[85%] sm:w-[calc(50%-16px)] lg:w-[calc(33.333%-21.333px)] select-none">
                            {{-- GAMBAR 4:3 UKURAN COMPACT --}}
                            <div class="aspect-[4/3] w-full overflow-hidden rounded-xl bg-neutral-200">
                                <img src="{{ $newsImg }}"
                                     alt="{{ $newsMuseum->name }}"
                                     class="w-full h-full object-cover">
                            </div>

                            {{-- JUDUL & PENJELASAN SINGKAT LANGSUNG DI BAWAH GAMBAR (TIDAK BISA DIKLIK) --}}
                            <div class="pt-4">
                                <h3 class="font-serif text-lg sm:text-xl font-medium text-[#1A1A1A] tracking-tight leading-snug">
                                    {{ $newsMuseum->name }}
                                </h3>
                                <p class="mt-1.5 text-xs sm:text-sm text-[#5A5A5A] leading-relaxed line-clamp-3">
                                    {{ $newsMuseum->description }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- PANDUAN RINGKAS / FAQ ACCORDION --}}
        <div class="mt-16 max-w-3xl mx-auto" x-data="{ activeFaq: null }">
            <div class="text-center mb-10">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#B8860B] mb-2">
                    Pedoman Pengunjung
                </p>
                <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#1A1A1A] tracking-tight">
                    Pertanyaan Umum <span class="italic">Kunjungan</span>
                </h2>
            </div>

            <div class="bg-white border border-neutral-200 rounded-lg divide-y divide-neutral-200 overflow-hidden">

                {{-- FAQ 1 --}}
                <div>
                    <button type="button"
                            @click="activeFaq = (activeFaq === 1 ? null : 1)"
                            class="w-full px-6 py-4 flex items-center justify-between text-left gap-4 hover:bg-[#F8F7F4] transition duration-200">
                        <span class="font-serif font-medium text-base text-[#1A1A1A]">
                            Bagaimana alur pemesanan tiket museum secara daring?
                        </span>
                        <span class="text-xs font-semibold text-[#B8860B] shrink-0"
                              x-text="activeFaq === 1 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeFaq === 1" x-collapse x-cloak>
                        <div class="px-6 pb-5 pt-1 text-xs sm:text-sm text-[#5A5A5A] leading-relaxed border-t border-neutral-100">
                            Pilih museum tujuan pada daftar pameran, klik <strong>Pesan Tiket</strong>, tentukan tanggal kunjungan dan kategori tiket, lalu selesaikan pembayaran melalui Midtrans (QRIS / Virtual Account). E-Tiket QR Code akan tersedia langsung di halaman Profil Anda.
                        </div>
                    </div>
                </div>

                {{-- FAQ 2 --}}
                <div>
                    <button type="button"
                            @click="activeFaq = (activeFaq === 2 ? null : 2)"
                            class="w-full px-6 py-4 flex items-center justify-between text-left gap-4 hover:bg-[#F8F7F4] transition duration-200">
                        <span class="font-serif font-medium text-base text-[#1A1A1A]">
                            Apakah tersedia pemesanan untuk rombongan sekolah atau instansi?
                        </span>
                        <span class="text-xs font-semibold text-[#B8860B] shrink-0"
                              x-text="activeFaq === 2 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeFaq === 2" x-collapse x-cloak>
                        <div class="px-6 pb-5 pt-1 text-xs sm:text-sm text-[#5A5A5A] leading-relaxed border-t border-neutral-100">
                            Ya. Pemesanan untuk <strong>6 orang atau lebih</strong> akan otomatis ditandai sebagai reservasi rombongan dengan manifes daftar nama peserta untuk mempercepat verifikasi petugas di gerbang masuk.
                        </div>
                    </div>
                </div>

                {{-- FAQ 3 --}}
                <div>
                    <button type="button"
                            @click="activeFaq = (activeFaq === 3 ? null : 3)"
                            class="w-full px-6 py-4 flex items-center justify-between text-left gap-4 hover:bg-[#F8F7F4] transition duration-200">
                        <span class="font-serif font-medium text-base text-[#1A1A1A]">
                            Bagaimana proses masuk di gerbang museum menggunakan E-Tiket?
                        </span>
                        <span class="text-xs font-semibold text-[#B8860B] shrink-0"
                              x-text="activeFaq === 3 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeFaq === 3" x-collapse x-cloak>
                        <div class="px-6 pb-5 pt-1 text-xs sm:text-sm text-[#5A5A5A] leading-relaxed border-t border-neutral-100">
                            Buka menu <strong>Profil &amp; Tiket Saya</strong> pada perangkat Anda dan tunjukkan QR Code tiket kepada petugas loket. Anda juga dapat mengunduh E-Tiket sebagai gambar untuk akses luring (*offline*).
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
