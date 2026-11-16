@extends('layouts.user')

@section('title', 'Museum of Itihasa — The Archaeology of Heritage')

@section('full_bleed')
@endsection

@section('content')

{{-- ========================================================================= --}}
{{-- EDITORIAL CURATORIAL THEME WRAPPER (MATCHING THE REFERENCE PHOTO EXACTLY) --}}
{{-- ========================================================================= --}}
<div class="w-full bg-[#DDD6CC] text-[#1A1918] antialiased selection:bg-[#1A1918] selection:text-[#DDD6CC] min-h-screen">

    {{-- ===================================================================== --}}
    {{-- TOP CURATORIAL STICKY NAVIGATION BAR WITH INTEGRATED SEARCH & CATALOG --}}
    {{-- ===================================================================== --}}
    <header class="w-full border-b border-[#1A1918]/20 bg-[#DDD6CC]/95 sticky top-0 z-50 backdrop-blur-md shadow-xs"
            x-data="{
                mobileSearchOpen: false,
                filterOpen: {{ request()->hasAny(['search', 'city', 'category', 'price_range']) ? 'true' : 'false' }},
                query: '{{ request('search') }}',
                city: '{{ request('city') }}',
                category: '{{ request('category') }}',
                price: '{{ request('price_range') }}',
                clearSearch() {
                    this.query = '';
                    if (this.$refs.navSearchInput) this.$refs.navSearchInput.focus();
                }
            }">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-8 lg:px-12 h-16 md:h-20 flex items-center justify-between gap-3 lg:gap-6">
            
            {{-- BRAND LOGO & TITLE: MUSEUM OF ITIHASA 01 --}}
            <a href="{{ route('user.home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-lg border border-[#1A1918]/30 p-1.5 bg-[#E6DFD5] flex items-center justify-center transition group-hover:border-[#8C4E22]">
                    <img src="{{ asset('images/logo-itihasa.png') }}" alt="Logo Itihasa" class="w-full h-full object-contain filter contrast-125">
                </div>
                <div class="flex items-baseline gap-1.5 sm:gap-2">
                    <span class="font-space font-bold text-base sm:text-2xl tracking-tight text-[#1A1918] uppercase">MUSEUM</span>
                    <span class="font-cormorant italic text-sm sm:text-xl text-[#75685B] font-normal lowercase">of</span>
                    <span class="font-space font-extrabold text-base sm:text-2xl tracking-tight text-[#1A1918] uppercase">ITIHASA</span>
                    <span class="font-mono-tech text-[10px] sm:text-xs text-[#8A7968] align-super relative -top-2">01</span>
                </div>
            </a>

            {{-- KATALOG PENCARIAN & RESERVASI (INTEGRATED IN NAVBAR) --}}
            <div class="hidden md:flex items-center flex-1 max-w-md lg:max-w-xl mx-2 lg:mx-6 relative">
                <form method="GET" action="{{ route('user.home') }}#collections" class="w-full relative">
                    <div class="flex items-center bg-[#E5DDD2] border border-[#1A1918]/30 rounded-sm shadow-inner focus-within:border-[#8C4E22] transition p-1">
                        
                        {{-- SEARCH ICON --}}
                        <div class="pl-2.5 pr-2 text-[#8C4E22] flex items-center pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                        </div>

                        {{-- SEARCH INPUT --}}
                        <input type="text"
                               name="search"
                               x-ref="navSearchInput"
                               x-model="query"
                               placeholder="Cari museum, artefak, kota..."
                               class="w-full bg-transparent text-xs font-space text-[#1A1918] placeholder:text-[#8A7968] focus:outline-none py-1">

                        {{-- CLEAR BUTTON --}}
                        <button type="button"
                                x-show="query && query.length > 0"
                                x-cloak
                                @click="clearSearch()"
                                class="px-1 text-[#8A7968] hover:text-[#1A1918] text-xs transition">
                            ✕
                        </button>

                        {{-- FILTER DROPDOWN TRIGGER BUTTON --}}
                        <button type="button"
                                @click="filterOpen = !filterOpen"
                                class="flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-mono-tech font-bold uppercase tracking-wider rounded border transition shrink-0 ml-1 {{ request()->hasAny(['city', 'category', 'price_range']) ? 'bg-[#8C4E22] text-[#DDD6CC] border-[#8C4E22]' : 'bg-[#DDD6CC] text-[#1A1918] border-[#1A1918]/25 hover:bg-[#D7CEC3]' }}">
                            <span>FILTER</span>
                            <span x-text="filterOpen ? '▲' : '▼'" class="text-[8px]"></span>
                            @php
                                $activeFilterCount = collect(['city', 'category', 'price_range'])->filter(fn($k) => request()->filled($k))->count();
                            @endphp
                            @if($activeFilterCount > 0)
                                <span class="w-4 h-4 rounded-full bg-[#1A1918] text-[#DDD6CC] text-[9px] flex items-center justify-center font-bold">
                                    {{ $activeFilterCount }}
                                </span>
                            @endif
                        </button>

                        {{-- SUBMIT BUTTON --}}
                        <button type="submit"
                                class="ml-1 px-3 py-1 rounded bg-[#1A1918] text-[#DDD6CC] hover:bg-[#8C4E22] font-mono-tech text-[10px] font-bold uppercase tracking-wider transition shrink-0">
                            CARI
                        </button>
                    </div>

                    {{-- DROPDOWN FILTER DRAWER (KATALOG PENCARIAN & RESERVASI) --}}
                    <div x-show="filterOpen"
                         x-cloak
                         @click.outside="filterOpen = false"
                         x-transition:enter="transition ease-out duration-150 transform"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100 transform"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute top-full left-0 right-0 mt-2 p-4 bg-[#1A1918] text-[#DDD6CC] border border-[#C78657]/40 rounded-sm shadow-2xl z-50 space-y-3 font-space">
                        
                        <div class="flex items-center justify-between pb-2 border-b border-[#C78657]/20">
                            <span class="font-mono-tech text-[10px] tracking-widest uppercase text-[#C78657] font-bold">
                                KATALOG PENCARIAN & RESERVASI
                            </span>
                            <button type="button" @click="filterOpen = false" class="text-xs text-[#8A7968] hover:text-[#DDD6CC]">
                                ✕ Tutup
                            </button>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 text-left">
                            {{-- FILTER KOTA --}}
                            <div>
                                <label class="block font-mono-tech text-[9px] uppercase tracking-wider text-[#A69989] mb-1">
                                    [01] KOTA
                                </label>
                                <select name="city"
                                        x-model="city"
                                        @change="$el.form.submit()"
                                        class="w-full px-2 py-1.5 rounded border border-[#C78657]/30 bg-[#252321] text-[11px] font-space text-[#DDD6CC] focus:outline-none focus:border-[#C78657]">
                                    <option value="">Semua Wilayah</option>
                                    @foreach($cities ?? [] as $c)
                                        <option value="{{ $c }}" {{ request('city') == $c ? 'selected' : '' }}>
                                            {{ $c }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- FILTER KATEGORI --}}
                            <div>
                                <label class="block font-mono-tech text-[9px] uppercase tracking-wider text-[#A69989] mb-1">
                                    [02] KATEGORI
                                </label>
                                <select name="category"
                                        x-model="category"
                                        @change="$el.form.submit()"
                                        class="w-full px-2 py-1.5 rounded border border-[#C78657]/30 bg-[#252321] text-[11px] font-space text-[#DDD6CC] focus:outline-none focus:border-[#C78657]">
                                    <option value="">Semua Kategori</option>
                                    <option value="museum" {{ request('category') == 'museum' ? 'selected' : '' }}>Museum Sejarah</option>
                                    <option value="seni" {{ request('category') == 'seni' ? 'selected' : '' }}>Seni & Galeri</option>
                                    <option value="budaya" {{ request('category') == 'budaya' ? 'selected' : '' }}>Budaya & Etnik</option>
                                    <option value="alam" {{ request('category') == 'alam' ? 'selected' : '' }}>Alam & Sains</option>
                                    <option value="religius" {{ request('category') == 'religius' ? 'selected' : '' }}>Religius</option>
                                </select>
                            </div>

                            {{-- FILTER TARIF --}}
                            <div>
                                <label class="block font-mono-tech text-[9px] uppercase tracking-wider text-[#A69989] mb-1">
                                    [03] TARIF ADMISI
                                </label>
                                <select name="price_range"
                                        x-model="price"
                                        @change="$el.form.submit()"
                                        class="w-full px-2 py-1.5 rounded border border-[#C78657]/30 bg-[#252321] text-[11px] font-space text-[#DDD6CC] focus:outline-none focus:border-[#C78657]">
                                    <option value="">Semua Tarif</option>
                                    <option value="free" {{ request('price_range') == 'free' ? 'selected' : '' }}>Gratis</option>
                                    <option value="under_25k" {{ request('price_range') == 'under_25k' ? 'selected' : '' }}>≤ Rp 25k</option>
                                    <option value="25k_50k" {{ request('price_range') == '25k_50k' ? 'selected' : '' }}>Rp 25k - 50k</option>
                                    <option value="above_50k" {{ request('price_range') == 'above_50k' ? 'selected' : '' }}>&gt; Rp 50k</option>
                                </select>
                            </div>
                        </div>

                        {{-- QUICK ACTIONS --}}
                        <div class="pt-2 border-t border-[#C78657]/20 flex items-center justify-between text-[10px] font-mono-tech">
                            <a href="{{ route('user.home') }}#collections" class="text-red-400 hover:text-red-300 font-bold">
                                [RESET FILTER]
                            </a>
                            <button type="submit"
                                    class="px-3 py-1 rounded bg-gradient-to-r from-[#C78657] to-[#8C4E22] text-[#1A1918] font-bold uppercase tracking-wider">
                                TERAPKAN HASIL →
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- RIGHT NAV ITEMS & CURATORIAL INDICES --}}
            <div class="flex items-center gap-4 lg:gap-8 font-space text-[11px] lg:text-xs tracking-wider uppercase font-semibold text-[#1A1918]">
                <a href="#collections" class="hover:text-[#8C4E22] transition hidden sm:inline">
                    <span>COLLECTIONS</span>
                    <sup class="font-mono-tech text-[9px] text-[#8A7968]">01</sup>
                </a>

                <a href="#visit" class="hover:text-[#8C4E22] transition hidden sm:inline">
                    <span>FAQ</span>
                    <sup class="font-mono-tech text-[9px] text-[#8A7968]">02</sup>
                </a>

                {{-- MOBILE SEARCH BUTTON --}}
                <button @click="mobileSearchOpen = !mobileSearchOpen"
                        type="button"
                        class="md:hidden p-2 text-[#1A1918] hover:bg-[#1A1918]/10 rounded-lg"
                        title="Pencarian & Katalog">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </button>

                {{-- AUTH & PROFILE CONSOLE --}}
                <div class="pl-2 sm:pl-4 border-l border-[#1A1918]/20 flex items-center gap-3">
                    @auth
                        @include('components.notification-bell')
                        <a href="{{ route('user.wishlist') }}" class="hover:text-[#8C4E22] transition" title="Wishlist">
                            ♡
                        </a>
                        <a href="{{ route('user.profile') }}"
                           class="w-8 h-8 rounded-full bg-[#1A1918] text-[#DDD6CC] flex items-center justify-center font-bold text-xs border border-[#C78657]/60 hover:scale-105 transition"
                           title="{{ Auth::user()->name }}">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-[#8C4E22] transition text-[11px] font-bold">
                            MASUK
                        </a>
                        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded bg-[#1A1918] text-[#DDD6CC] hover:bg-[#2F2C29] transition text-[11px] font-bold">
                            DAFTAR
                        </a>
                    @endauth
                </div>

                {{-- MOBILE HAMBURGER TOGGLE --}}
                <button @click="open = true" type="button" class="p-2 text-[#1A1918] hover:bg-[#1A1918]/10 rounded-lg md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

        </div>

        {{-- MOBILE SEARCH & FILTER DRAWER PANEL --}}
        <div x-show="mobileSearchOpen"
             x-cloak
             x-collapse
             class="md:hidden border-t border-[#1A1918]/15 bg-[#1A1918] p-4 text-[#DDD6CC] space-y-3 font-space">
            <form method="GET" action="{{ route('user.home') }}#collections" class="space-y-3">
                <div class="relative flex items-center bg-[#252321] rounded border border-[#C78657]/40 p-1.5">
                    <input type="text"
                           name="search"
                           x-model="query"
                           placeholder="Cari museum, seni, kota..."
                           class="w-full bg-transparent text-xs text-[#DDD6CC] placeholder:text-[#8A7968] focus:outline-none px-2 py-1">
                    <button type="submit" class="px-3 py-1 rounded bg-[#C78657] text-[#1A1918] font-mono-tech text-[10px] font-bold uppercase">
                        CARI
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs">
                    <select name="city" x-model="city" @change="$el.form.submit()" class="px-2 py-1.5 rounded bg-[#252321] border border-[#C78657]/30 text-[#DDD6CC] text-[11px]">
                        <option value="">Semua Kota</option>
                        @foreach($cities ?? [] as $c)
                            <option value="{{ $c }}" {{ request('city') == $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>

                    <select name="category" x-model="category" @change="$el.form.submit()" class="px-2 py-1.5 rounded bg-[#252321] border border-[#C78657]/30 text-[#DDD6CC] text-[11px]">
                        <option value="">Semua Kategori</option>
                        <option value="museum" {{ request('category') == 'museum' ? 'selected' : '' }}>Museum Sejarah</option>
                        <option value="seni" {{ request('category') == 'seni' ? 'selected' : '' }}>Seni & Galeri</option>
                        <option value="budaya" {{ request('category') == 'budaya' ? 'selected' : '' }}>Budaya & Etnik</option>
                        <option value="alam" {{ request('category') == 'alam' ? 'selected' : '' }}>Alam & Sains</option>
                        <option value="religius" {{ request('category') == 'religius' ? 'selected' : '' }}>Religius</option>
                    </select>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-[#C78657]/20 text-[10px] font-mono-tech">
                    <a href="{{ route('user.home') }}#collections" class="text-red-400">Reset Filter</a>
                    <button type="submit" class="text-[#C78657] font-bold uppercase">Terapkan →</button>
                </div>
            </form>
        </div>
    </header>

    {{-- ===================================================================== --}}
    {{-- HERO SECTION: UNIFIED EDITORIAL CURATORIAL STONE CANVAS              --}}
    {{-- ===================================================================== --}}
    <section class="w-full relative border-b border-[#1A1918]/20 overflow-hidden bg-[#DDD6CC]">

        {{-- UNIFIED LUXURY TRAVERTINE & LIMESTONE BACKDROP (CONTINUOUS ACROSS LEFT & RIGHT DIVS) --}}
        <div class="absolute inset-0 pointer-events-none z-0">
            {{-- A. HIGH-RESOLUTION ARCHITECTURAL TRAVERTINE STONE TEXTURE --}}
            <img src="{{ asset('images/editorial/museum-hero-bg.jpg') }}"
                 alt="Architectural Museum Travertine Wall"
                 class="w-full h-full object-cover object-center filter contrast-[1.03] brightness-[1.01] opacity-95">

            {{-- B. AMBIENT GALLERY WARM SPOTLIGHT (WARM ILLUMINATION OVER ARTWORK SPREADING ACROSS HERO) --}}
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_72%_45%,rgba(217,148,89,0.24)_0%,rgba(184,115,51,0.08)_35%,transparent_70%)]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_25%_45%,rgba(255,250,242,0.35)_0%,transparent_60%)]"></div>

            {{-- C. ARCHITECTURAL BLUEPRINT GRID OVERLAY (ARCHIVAL MEASUREMENT GRID) --}}
            <div class="absolute inset-0 opacity-[0.055]"
                 style="background-image: linear-gradient(to right, #1A1918 1px, transparent 1px), linear-gradient(to bottom, #1A1918 1px, transparent 1px); background-size: 50px 50px;">
            </div>

            {{-- D. SOFT CORNER VIGNETTE FOR CURATORIAL EXHIBIT FOCUS --}}
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,transparent_55%,rgba(26,25,24,0.14)_100%)]"></div>
        </div>

        <div class="max-w-[1600px] mx-auto grid grid-cols-1 lg:grid-cols-12 min-h-[580px] lg:min-h-[660px] relative z-10">

            {{-- =============================================================== --}}
            {{-- LEFT COLUMN: TYPOGRAPHY, ABSTRACT & BRONZE CTA                   --}}
            {{-- =============================================================== --}}
            <div class="lg:col-span-6 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-[#1A1918]/15 relative bg-transparent">

                {{-- MONUMENTAL EDITORIAL TITLE (THE ARCHAEOLOGY OF VOID) --}}
                <div class="px-4 sm:px-8 lg:px-12 py-10 sm:py-16 relative flex-1 flex flex-col justify-center">

                    {{-- MAIN HEADLINE --}}
                    <div class="relative">
                        <h1 class="font-bodoni text-5xl sm:text-7xl lg:text-[88px] xl:text-[96px] font-normal text-[#1A1918] leading-[0.88] tracking-[-0.03em] uppercase select-none drop-shadow-[0_2px_4px_rgba(255,255,255,0.4)]">
                            <span class="block">THE</span>
                            <span class="block">ARCHAEOLOGY</span>
                            <span class="block">OF VOID</span>
                        </h1>
                    </div>

                    {{-- SUB-BRAND ACCENT (INDONESIAN HERITAGE IDENTITY) --}}
                    <p class="mt-4 font-space text-xs sm:text-sm tracking-wide text-[#5C5144] font-medium max-w-md">
                        Eksplorasi mahakarya museum bersejarah, candi kuno, dan arsip kebudayaan Nusantara dalam satu platform digital terpadu.
                    </p>

                </div>

                {{-- LOWER EDITORIAL BLOCK: ABSTRACT PARAGRAPH & BRUSHED COPPER CTA --}}
                <div class="border-t border-[#1A1918]/15 p-4 sm:p-8 lg:p-10 bg-[#1A1918]/[0.025] backdrop-blur-[2px]">
                    <div class="space-y-5 max-w-lg">
                        
                        {{-- ABSTRACT PARAGRAPH (UPPERCASE EDITORIAL JUSTIFIED) --}}
                        <p class="font-space text-[10px] sm:text-[11px] leading-relaxed tracking-wider uppercase text-[#443D36] text-justify font-medium">
                            DOKUMENTASI ARSIP PURBAKALA DAN PRESERVASI WARISAN NUSANTARA. TEMUKAN RATUSAN EKSPLORASI MUSEUM TERAKREDITASI, ARTEFAK PERADABAN, SERTA FASILITAS RESERVASI TIKET KUNJUNGAN RESMI SECARA INSTAN.
                        </p>

                        {{-- BRUSHED COPPER METALLIC CTA BUTTON (LIHAT KOLEKSI ->) --}}
                        <div class="flex items-center gap-4">
                            <a href="#collections"
                               class="inline-flex items-center gap-3 px-6 sm:px-8 py-3.5 sm:py-4 rounded bg-gradient-to-r from-[#C78657] via-[#B87333] to-[#9E5B2B] text-[#1A1918] font-space font-bold text-xs sm:text-sm tracking-[0.18em] uppercase border border-[#DF9A68] shadow-[0_6px_20px_rgba(158,91,43,0.35)] hover:brightness-110 active:scale-95 transition duration-200 group">
                                <span>LIHAT KOLEKSI</span>
                                <span class="group-hover:translate-x-1 transition duration-200">→</span>
                            </a>

                            <span class="font-mono-tech text-[10px] sm:text-xs text-[#7A6B5C] font-semibold tracking-wider">
                                [{{ $museums->count() }} ARSIP TERSEDIA]
                            </span>
                        </div>

                    </div>
                </div>

            </div>

            {{-- =============================================================== --}}
            {{-- RIGHT COLUMN: MULTI-LAYERED SCULPTURE & ARTIFACT COMPOSITION    --}}
            {{-- =============================================================== --}}
            <div class="lg:col-span-6 relative flex flex-col justify-center overflow-hidden p-4 sm:p-8 lg:p-10 bg-transparent">

                {{-- CENTER ARTWORK COMPOSITION: FRAMED MONOLITHIC SCULPTURE & FLOATING NUGGET --}}
                <div class="relative z-20 my-auto py-6 sm:py-10 flex items-center justify-center">

                    {{-- AMBIENT WARM SPOTLIGHT GLOW DIRECTLY BEHIND THE SCULPTURE --}}
                    <div class="absolute w-72 sm:w-96 aspect-square rounded-full bg-[radial-gradient(circle,rgba(217,148,89,0.30)_0%,rgba(184,115,51,0.12)_45%,transparent_70%)] pointer-events-none -z-10 blur-xl"></div>

                    {{-- 1. MAIN FRAMED SCULPTURE (BRUTALIST STONE & GOLD CORE) --}}
                    <div class="relative w-full max-w-[340px] sm:max-w-[420px] lg:max-w-[460px] aspect-square rounded-sm p-1.5 sm:p-2 bg-gradient-to-br from-[#E0A06E] via-[#B87333] to-[#7A3E16] shadow-[0_28px_60px_-10px_rgba(0,0,0,0.45),0_12px_24px_-8px_rgba(140,78,34,0.3)] transition-transform duration-500 hover:scale-[1.01]">
                        
                        {{-- INNER BLACK MATTE FRAME --}}
                        <div class="w-full h-full bg-[#1A1918] relative overflow-hidden">
                            {{-- SCULPTURE IMAGE --}}
                            <img src="{{ asset('images/editorial/sculpture-card@2x.jpg') }}"
                                 alt="The Archaeology Sculpture"
                                 class="w-full h-full object-cover object-center filter contrast-110">
                        </div>

                        {{-- 2. FOREGROUND FLOATING RAW BRONZE NUGGET CARD --}}
                        <div class="absolute -bottom-8 -left-6 sm:-bottom-10 sm:-left-10 w-36 sm:w-48 lg:w-52 aspect-square p-1 bg-gradient-to-br from-[#C78657] to-[#1A1918] shadow-[0_22px_45px_rgba(0,0,0,0.5)] border border-[#C78657]/60 transform -rotate-2 hover:rotate-0 transition duration-300">
                            <div class="w-full h-full bg-[#181615] overflow-hidden relative">
                                <img src="{{ asset('images/editorial/nugget-card@2x.jpg') }}"
                                     alt="Raw Bronze Artifact"
                                     class="w-full h-full object-cover object-center filter contrast-115">
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- EXHIBITIONS & ARCHIVAL PLATES (COLLECTION SLIDER / GRID)              --}}
    {{-- ===================================================================== --}}
    <section id="collections" class="w-full py-16 sm:py-20 border-b border-[#1A1918]/20 scroll-mt-20 md:scroll-mt-24">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-8 lg:px-12">

            {{-- HEADER & SLIDER NAVIGATION --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pb-4 border-b border-[#1A1918]/20">
                <div>
                    <h2 class="font-bodoni text-3xl sm:text-4xl lg:text-5xl font-normal text-[#1A1918] uppercase">
                        @if(request('search'))
                            HASIL: "{{ request('search') }}" ({{ $museums->count() }})
                        @elseif(request('city'))
                            KOLEKSI ARSIP DI {{ strtoupper(request('city')) }} ({{ $museums->count() }})
                        @elseif(request('category'))
                            ARSIP {{ strtoupper($categories[request('category')] ?? 'MUSEUM') }} ({{ $museums->count() }})
                        @else
                            KOLEKSI PILIHAN NUSANTARA ({{ $museums->count() }})
                        @endif
                    </h2>
                </div>

                {{-- CONTROLS --}}
                <div class="flex items-center gap-2">
                    <span class="font-mono-tech text-[10px] text-[#7A6B5C] mr-2 hidden sm:inline">NAVIGASI KOLEKSI:</span>
                    <button onclick="scrollLeftSlider()"
                            aria-label="Sebelumnya"
                            class="w-10 h-10 rounded border border-[#1A1918]/30 bg-[#DDD6CC] hover:bg-[#1A1918] hover:text-[#DDD6CC] font-mono-tech text-base transition flex items-center justify-center">
                        ←
                    </button>
                    <button onclick="scrollRightSlider()"
                            aria-label="Berikutnya"
                            class="w-10 h-10 rounded bg-[#1A1918] text-[#DDD6CC] hover:bg-[#C78657] hover:text-[#1A1918] font-mono-tech text-base transition flex items-center justify-center">
                        →
                    </button>
                </div>
            </div>

            {{-- QUICK CHIPS KLASIFIKASI KATEGORI --}}
            <div class="mb-6 flex items-center gap-2 overflow-x-auto no-scrollbar">
                <span class="font-mono-tech text-[10px] uppercase tracking-wider text-[#8A7968] shrink-0">KLASIFIKASI:</span>
                
                <a href="{{ route('user.home') }}#collections"
                   class="px-3 py-1.5 rounded-xs text-[10px] font-mono-tech font-bold shrink-0 transition {{ !request()->hasAny(['search', 'category', 'city', 'price_range']) ? 'bg-[#1A1918] text-[#DDD6CC]' : 'bg-[#E6DFD5] text-[#1A1918] border border-[#1A1918]/25 hover:bg-[#D7CEC3]' }}">
                    I. SEMUA ({{ $museums->count() }})
                </a>

                <a href="{{ route('user.home', ['category' => 'museum']) }}#collections"
                   class="px-3 py-1.5 rounded-xs text-[10px] font-mono-tech font-bold shrink-0 transition {{ request('category') == 'museum' ? 'bg-[#1A1918] text-[#DDD6CC]' : 'bg-[#E6DFD5] text-[#1A1918] border border-[#1A1918]/25 hover:bg-[#D7CEC3]' }}">
                    II. SEJARAH
                </a>

                <a href="{{ route('user.home', ['category' => 'seni']) }}#collections"
                   class="px-3 py-1.5 rounded-xs text-[10px] font-mono-tech font-bold shrink-0 transition {{ request('category') == 'seni' ? 'bg-[#1A1918] text-[#DDD6CC]' : 'bg-[#E6DFD5] text-[#1A1918] border border-[#1A1918]/25 hover:bg-[#D7CEC3]' }}">
                    III. SENI & GALERI
                </a>

                <a href="{{ route('user.home', ['category' => 'budaya']) }}#collections"
                   class="px-3 py-1.5 rounded-xs text-[10px] font-mono-tech font-bold shrink-0 transition {{ request('category') == 'budaya' ? 'bg-[#1A1918] text-[#DDD6CC]' : 'bg-[#E6DFD5] text-[#1A1918] border border-[#1A1918]/25 hover:bg-[#D7CEC3]' }}">
                    IV. BUDAYA
                </a>

                <a href="{{ route('user.home', ['price_range' => 'free']) }}#collections"
                   class="px-3 py-1.5 rounded-xs text-[10px] font-mono-tech font-bold shrink-0 transition {{ request('price_range') == 'free' ? 'bg-[#1A1918] text-[#DDD6CC]' : 'bg-[#E6DFD5] text-[#1A1918] border border-[#1A1918]/25 hover:bg-[#D7CEC3]' }}">
                    V. TIKET GRATIS
                </a>
            </div>

            {{-- ACTIVE FILTER CHIPS --}}
            @if(request()->hasAny(['search', 'category', 'city', 'price_range']) && (request('search') || request('category') || request('city') || request('price_range')))
                <div class="mb-6 flex flex-wrap items-center gap-2 font-mono-tech text-xs bg-[#E6DFD5] p-3 rounded-sm border border-[#1A1918]/15">
                    <span class="text-[#7A6B5C] uppercase tracking-wider font-bold">FILTER AKTIF:</span>

                    @if(request('search'))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-[#1A1918] text-[#DDD6CC] text-[11px]">
                            <span>"{{ request('search') }}"</span>
                            <a href="{{ route('user.home', request()->except('search')) }}#collections" class="hover:text-red-400 font-bold ml-1">✕</a>
                        </span>
                    @endif

                    @if(request('city'))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-[#1A1918] text-[#DDD6CC] text-[11px]">
                            <span>📍 {{ request('city') }}</span>
                            <a href="{{ route('user.home', request()->except('city')) }}#collections" class="hover:text-red-400 font-bold ml-1">✕</a>
                        </span>
                    @endif

                    @if(request('category'))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-[#1A1918] text-[#DDD6CC] text-[11px]">
                            <span>{{ $categories[request('category')] ?? request('category') }}</span>
                            <a href="{{ route('user.home', request()->except('category')) }}#collections" class="hover:text-red-400 font-bold ml-1">✕</a>
                        </span>
                    @endif

                    @if(request('price_range'))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-[#1A1918] text-[#DDD6CC] text-[11px]">
                            <span>TARIF: {{ request('price_range') == 'free' ? 'Gratis' : (request('price_range') == 'under_25k' ? '≤ Rp 25k' : request('price_range')) }}</span>
                            <a href="{{ route('user.home', request()->except('price_range')) }}#collections" class="hover:text-red-400 font-bold ml-1">✕</a>
                        </span>
                    @endif

                    <a href="{{ route('user.home') }}#collections" class="text-red-600 hover:text-red-800 font-bold underline ml-2 text-[11px]">
                        [RESET SEMUA]
                    </a>
                </div>
            @endif

            {{-- MUSEUM ARCHIVE CAROUSEL / SLIDER --}}
            <div id="museumSlider"
                 class="flex gap-6 sm:gap-8 overflow-x-auto no-scrollbar scroll-smooth pb-6 pt-2">
                @forelse($museums as $index => $museum)
                    @php
                        $isOpen = false;
                        $todayBounds = $museum->operatingBoundsForDate(now());
                        $nowTime = now()->format('H:i');
                        if (!$museum->isClosedOnDate(now()) && $todayBounds && $nowTime >= $todayBounds['open'] && $nowTime <= $todayBounds['close']) {
                            $isOpen = true;
                        }
                        $lowestPrice = $museum->lowestTicketPrice();
                    @endphp

                    <div class="min-w-[300px] max-w-[300px] sm:min-w-[360px] sm:max-w-[360px] bg-[#E6DFD5] border border-[#1A1918]/25 rounded-sm overflow-hidden flex flex-col justify-between shrink-0 shadow-sm hover:shadow-xl hover:border-[#8C4E22] transition duration-300 group">
                        
                        {{-- MUSEUM IMAGE WITH BRONZE ACCENT --}}
                        <div class="relative w-full h-56 overflow-hidden bg-[#1A1918]">
                            <img
                                src="{{ $museum->image
                                    ? (Str::startsWith($museum->image, 'storage/')
                                        ? asset($museum->image)
                                        : asset('storage/' . $museum->image))
                                    : asset('images/hero-museum.jpg') }}"
                                alt="{{ $museum->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500 filter contrast-105">

                            {{-- ARCHIVAL SPECIMEN TAG --}}
                            <div class="absolute top-3 left-3 px-2.5 py-1 rounded-sm text-[9px] font-mono-tech font-bold uppercase backdrop-blur-md {{ $isOpen ? 'bg-[#1A1918]/80 text-emerald-400 border border-emerald-500/40' : 'bg-[#1A1918]/80 text-rose-400 border border-rose-500/40' }}">
                                {{ $isOpen ? '● OPEN FOR VISITATION' : '○ ARCHIVE CLOSED' }}
                            </div>

                            {{-- INDEX NUMBER --}}
                            <div class="absolute top-3 right-12 px-2 py-0.5 bg-[#1A1918]/80 text-[#C78657] font-mono-tech text-[9px] border border-[#C78657]/30">
                                #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            {{-- WISHLIST BUTTON --}}
                            @auth
                                @php
                                    $isWishlisted = $museum->wishlists->contains('user_id', auth()->id());
                                @endphp
                                <form action="{{ route('user.wishlist.store', $museum->id) }}" method="POST" class="absolute top-3 right-3">
                                    @csrf
                                    <button type="submit" class="w-7 h-7 rounded-sm flex items-center justify-center text-xs shadow transition
                                        {{ $isWishlisted ? 'bg-red-600 text-white' : 'bg-[#1A1918]/80 text-[#DDD6CC] hover:text-red-400 border border-[#1A1918]' }}"
                                        title="Simpan ke Wishlist">
                                        {{ $isWishlisted ? '♥' : '♡' }}
                                    </button>
                                </form>
                            @endauth

                            {{-- BOTTOM STRIP ON IMAGE --}}
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-[#1A1918] to-transparent p-3 pt-6 flex items-end justify-between">
                                <span class="font-mono-tech text-[9px] text-[#C78657] uppercase tracking-wider">
                                    {{ $museum->category ?? 'SEJARAH' }}
                                </span>
                                <span class="font-mono-tech text-[9px] text-[#DDD6CC]/80">
                                    📍 {{ explode(',', $museum->address)[0] ?? $museum->address }}
                                </span>
                            </div>
                        </div>

                        {{-- ARCHIVAL SPECIMEN DETAILS --}}
                        <div class="p-5 flex flex-col flex-1 justify-between">
                            <div>
                                <h3 class="font-bodoni text-xl font-bold text-[#1A1918] line-clamp-1 group-hover:text-[#8C4E22] transition">
                                    {{ $museum->name }}
                                </h3>

                                <p class="font-space text-xs text-[#544C44] line-clamp-2 mt-2 leading-relaxed min-h-[36px]">
                                    {{ $museum->description ?? $museum->address }}
                                </p>

                                {{-- PRICE STRIP --}}
                                <div class="mt-4 pt-3 border-t border-[#1A1918]/15 flex items-baseline justify-between">
                                    <span class="font-mono-tech text-[10px] text-[#7A6B5C] uppercase">TARIF ADMISI</span>
                                    <span class="font-bodoni font-bold text-lg text-[#1A1918]">
                                        @if($lowestPrice !== null && $lowestPrice > 0)
                                            Rp {{ number_format($lowestPrice, 0, ',', '.') }}
                                        @else
                                            <span class="text-emerald-700 font-mono-tech text-sm uppercase">GRATIS</span>
                                        @endif
                                    </span>
                                </div>
                            </div>

                            {{-- ACTION BUTTONS: TAMU HANYA ARSIP DETAIL, LOGIN TAMPILKAN RESERVASI --}}
                            <div class="mt-5 pt-3 border-t border-[#1A1918]/15">
                                @auth
                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="{{ route('museum.detail', $museum->id) }}"
                                           class="py-2.5 text-center rounded border border-[#1A1918] text-[#1A1918] font-space font-bold text-xs hover:bg-[#1A1918] hover:text-[#DDD6CC] transition">
                                            ARSIP DETAIL
                                        </a>

                                        <a href="{{ route('user.booking', $museum->id) }}"
                                           class="py-2.5 text-center rounded bg-gradient-to-r from-[#C78657] to-[#8C4E22] hover:brightness-110 text-[#1A1918] font-space font-bold text-xs uppercase tracking-wider border border-[#DF9A68]/60 transition shadow-sm">
                                            RESERVASI →
                                        </a>
                                    </div>
                                @else
                                    <a href="{{ route('museum.detail', $museum->id) }}"
                                       class="w-full block py-2.5 text-center rounded border border-[#1A1918] text-[#1A1918] font-space font-bold text-xs hover:bg-[#1A1918] hover:text-[#DDD6CC] transition uppercase tracking-wider">
                                        ARSIP DETAIL →
                                    </a>
                                @endauth
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="w-full text-center py-16 px-4 bg-[#E6DFD5] border border-[#1A1918]/25 rounded-sm">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#1A1918] text-[#C78657] flex items-center justify-center font-mono-tech text-xl">
                            Ø
                        </div>
                        <h3 class="font-bodoni text-xl text-[#1A1918]">Arsip Tidak Ditemukan</h3>
                        <p class="font-space text-xs text-[#544C44] mt-1 max-w-sm mx-auto">
                            Tidak ada arsip museum yang sesuai dengan parameter pencarian. Silakan coba kata kunci lain atau reset filter pencarian.
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('user.home') }}#collections"
                               class="inline-block px-5 py-2.5 rounded bg-[#1A1918] text-[#DDD6CC] text-xs font-space font-bold uppercase tracking-wider hover:bg-[#8C4E22] transition">
                                LIHAT SEMUA ARSIP
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- VISIT GUIDELINES & ARCHIVE FAQ SECTION                                --}}
    {{-- ===================================================================== --}}
    <section id="visit" class="w-full py-16 sm:py-24 border-b border-[#1A1918]/20 bg-[#D4CBC0]/40 scroll-mt-20 md:scroll-mt-24" x-data="{ active: null }">
        <div class="max-w-4xl mx-auto px-4 sm:px-8">

            {{-- HEADER --}}
            <div class="text-center mb-12">
                <h2 class="font-bodoni text-3xl sm:text-4xl lg:text-5xl font-normal text-[#1A1918] uppercase">
                    Frequently Asked Questions
                </h2>
                <p class="font-space text-xs sm:text-sm text-[#544C44] mt-2 max-w-lg mx-auto">
                    Pedoman resmi reservasi tiket, verifikasi kode QR digital, dan tata cara kunjungan museum di platform Itihasa.
                </p>
            </div>

            {{-- ACCORDIONS --}}
            <div class="space-y-3">

                {{-- FAQ 1 --}}
                <div class="bg-[#E6DFD5] border border-[#1A1918]/20 rounded-sm overflow-hidden">
                    <button type="button"
                            @click="active = (active === 1 ? null : 1)"
                            class="w-full px-6 py-4 flex items-center justify-between text-left gap-4 hover:bg-[#DDD6CC] transition">
                        <span class="font-bodoni font-bold text-base sm:text-lg text-[#1A1918]">
                            Bagaimana alur reservasi tiket museum di Itihasa?
                        </span>
                        <span class="font-mono-tech text-xs text-[#8C4E22] shrink-0 font-bold"
                              x-text="active === 1 ? '[—]' : '[+]'"></span>
                    </button>
                    <div x-show="active === 1" x-collapse x-cloak>
                        <div class="px-6 pb-5 pt-1 font-space text-xs sm:text-sm text-[#4A433B] leading-relaxed border-t border-[#1A1918]/10">
                            Pilih museum yang ingin dikunjungi pada katalog arsip, klik tombol <strong>Reservasi</strong>, tentukan tanggal kunjungan dan jumlah kuota tiket, lalu selesaikan pembayaran terintegrasi Midtrans. E-Tiket berformat QR Code resmi akan langsung tersedia di akun Anda.
                        </div>
                    </div>
                </div>

                {{-- FAQ 2 --}}
                <div class="bg-[#E6DFD5] border border-[#1A1918]/20 rounded-sm overflow-hidden">
                    <button type="button"
                            @click="active = (active === 2 ? null : 2)"
                            class="w-full px-6 py-4 flex items-center justify-between text-left gap-4 hover:bg-[#DDD6CC] transition">
                        <span class="font-bodoni font-bold text-base sm:text-lg text-[#1A1918]">
                            Apakah tersedia reservasi rombongan / institusi sekolah?
                        </span>
                        <span class="font-mono-tech text-xs text-[#8C4E22] shrink-0 font-bold"
                              x-text="active === 2 ? '[—]' : '[+]'"></span>
                    </button>
                    <div x-show="active === 2" x-collapse x-cloak>
                        <div class="px-6 pb-5 pt-1 font-space text-xs sm:text-sm text-[#4A433B] leading-relaxed border-t border-[#1A1918]/10">
                            Ya. Sistem secara otomatis mendeteksi pemesanan untuk <strong>6 orang atau lebih</strong> sebagai reservasi rombongan. Anda cukup mendaftarkan satu nama penanggung jawab / ketua rombongan tanpa perlu mengisi identitas puluhan peserta secara individual.
                        </div>
                    </div>
                </div>

                {{-- FAQ 3 --}}
                <div class="bg-[#E6DFD5] border border-[#1A1918]/20 rounded-sm overflow-hidden">
                    <button type="button"
                            @click="active = (active === 3 ? null : 3)"
                            class="w-full px-6 py-4 flex items-center justify-between text-left gap-4 hover:bg-[#DDD6CC] transition">
                        <span class="font-bodoni font-bold text-base sm:text-lg text-[#1A1918]">
                            Bagaimana cara validasi tiket saat tiba di pintu masuk museum?
                        </span>
                        <span class="font-mono-tech text-xs text-[#8C4E22] shrink-0 font-bold"
                              x-text="active === 3 ? '[—]' : '[+]'"></span>
                    </button>
                    <div x-show="active === 3" x-collapse x-cloak>
                        <div class="px-6 pb-5 pt-1 font-space text-xs sm:text-sm text-[#4A433B] leading-relaxed border-t border-[#1A1918]/10">
                            Buka menu <strong>Profil & Tiket Saya</strong> pada ponsel Anda, lalu tunjukkan kode QR kepada petugas pintu masuk museum. Petugas akan memindai tiket dengan sistem scanner Itihasa dan memberikan akses masuk langsung.
                        </div>
                    </div>
                </div>

                {{-- FAQ 4 --}}
                <div class="bg-[#E6DFD5] border border-[#1A1918]/20 rounded-sm overflow-hidden">
                    <button type="button"
                            @click="active = (active === 4 ? null : 4)"
                            class="w-full px-6 py-4 flex items-center justify-between text-left gap-4 hover:bg-[#DDD6CC] transition">
                        <span class="font-bodoni font-bold text-base sm:text-lg text-[#1A1918]">
                            Kanal pembayaran apa saja yang didukung oleh sistem?
                        </span>
                        <span class="font-mono-tech text-xs text-[#8C4E22] shrink-0 font-bold"
                              x-text="active === 4 ? '[—]' : '[+]'"></span>
                    </button>
                    <div x-show="active === 4" x-collapse x-cloak>
                        <div class="px-6 pb-5 pt-1 font-space text-xs sm:text-sm text-[#4A433B] leading-relaxed border-t border-[#1A1918]/10">
                            Kami terintegrasi resmi dengan gateway Midtrans yang menerima pembayaran melalui <strong>QRIS</strong> (GoPay, OVO, DANA, BCA, Mandiri) serta <strong>Virtual Account Bank</strong> otomatis (BCA, Mandiri, BNI, BRI).
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- EDITORIAL FOOTER: CURATORIAL ARCHIVAL BLUEPRINT                      --}}
    {{-- ===================================================================== --}}
    <footer class="w-full bg-[#161514] text-[#DDD6CC] border-t border-[#C78657]/40 py-16">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-8 lg:px-12">
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-[#DDD6CC]/15">
                
                {{-- BRAND & ARCHIVE INFO --}}
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded border border-[#C78657]/40 p-1.5 bg-[#252321] flex items-center justify-center">
                            <img src="{{ asset('images/logo-itihasa.png') }}" alt="Logo Itihasa" class="w-full h-full object-contain filter contrast-125">
                        </div>
                        <div>
                            <h2 class="font-bodoni text-xl font-bold tracking-wider text-[#DDD6CC] uppercase">ITIHASA</h2>
                            <p class="font-mono-tech text-[9px] uppercase tracking-widest text-[#C78657]">HERITAGE ARCHIVE SYSTEM</p>
                        </div>
                    </div>

                    <p class="font-space text-xs text-[#9E9488] leading-relaxed max-w-md">
                        Platform preservasi dan reservasi digital museum warisan sejarah nusantara. Mengabadikan peradaban dan artefak leluhur melalui kurasi digital berstandar internasional.
                    </p>

                    <div class="font-mono-tech text-[10px] text-[#7A6B5C] space-y-1">
                        <p>COORDINATE: [38.2, 809.5] // VOL. IV</p>
                        <p>AUTHENTICATION: ITIHASA ARCHIVES VERIFIED</p>
                    </div>
                </div>

                {{-- QUICK LINKS --}}
                <div class="md:col-span-3 space-y-3 font-space text-xs">
                    <p class="font-mono-tech text-[10px] uppercase tracking-widest text-[#C78657] font-bold">NAVIGASI ARSIP</p>
                    <ul class="space-y-2 text-[#DDD6CC]/80">
                        <li><a href="#collections" class="hover:text-[#C78657] transition">Collections // 01</a></li>
                        <li><a href="#visit" class="hover:text-[#C78657] transition">FAQ // 02</a></li>
                    </ul>
                </div>

                {{-- LEGAL & HELP --}}
                <div class="md:col-span-2 space-y-3 font-space text-xs">
                    <p class="font-mono-tech text-[10px] uppercase tracking-widest text-[#C78657] font-bold">LEGALITAS</p>
                    <ul class="space-y-2 text-[#DDD6CC]/80">
                        <li><a href="{{ route('faq') }}" class="hover:text-[#C78657] transition">Pusat Bantuan</a></li>
                        <li><a href="{{ route('privacy-policy') }}" class="hover:text-[#C78657] transition">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('terms-conditions') }}" class="hover:text-[#C78657] transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                {{-- CONTACT & LOCATION --}}
                <div class="md:col-span-2 space-y-3 font-space text-xs">
                    <p class="font-mono-tech text-[10px] uppercase tracking-widest text-[#C78657] font-bold">LOKASI & KONTAK</p>
                    <div class="space-y-1 text-[#9E9488]">
                        <p>Jakarta, Indonesia</p>
                        <p>contact@itihasa.com</p>
                        <p class="font-mono-tech text-[11px] text-[#C78657]">+62 812-3456-7890</p>
                    </div>
                </div>

            </div>

            {{-- BOTTOM ROW --}}
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 font-mono-tech text-[10px] text-[#7A6B5C]">
                <p>© {{ date('Y') }} ITIHASA ARCHIVE SYSTEM. ALL ARCHIVAL RIGHTS RESERVED.</p>
                <p>DESIGN SYSTEM: EDITORIAL CURATORIAL V.4</p>
            </div>

        </div>
    </footer>

</div>

<style>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>

<script>
function scrollLeftSlider() {
    const slider = document.getElementById('museumSlider');
    if (slider) {
        slider.scrollBy({ left: -380, behavior: 'smooth' });
    }
}

function scrollRightSlider() {
    const slider = document.getElementById('museumSlider');
    if (slider) {
        slider.scrollBy({ left: 380, behavior: 'smooth' });
    }
}

// =========================================================================
// RESPONSIVE SMOOTH SCROLL FOR COLLECTIONS, FAQ & CTA BUTTONS
// =========================================================================
document.addEventListener('DOMContentLoaded', function () {
    // Attach listener to all in-page hash links (Collections, FAQ, Lihat Koleksi, etc.)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const hash = this.getAttribute('href');
            if (hash && hash !== '#' && hash.length > 1) {
                const targetEl = document.querySelector(hash);
                if (targetEl) {
                    e.preventDefault();

                    const header = document.querySelector('header');
                    const headerHeight = header ? header.offsetHeight : 80;
                    const targetPosition = targetEl.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });

                    if (history.pushState) {
                        history.pushState(null, null, hash);
                    }
                }
            }
        });
    });
});
</script>

@endsection
