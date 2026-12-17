@extends('layouts.user')

@section('title', 'Syarat & Ketentuan')

@section('transparent_header')
@endsection

@section('full_bleed')
@endsection

@section('content')

{{-- ===================================================================== --}}
{{-- 1. HERO SECTION (EDITORIAL CLASSIC — SENADA BERANDA ITIHASA)          --}}
{{-- ===================================================================== --}}
<section class="relative min-h-[46vh] w-full flex items-end overflow-hidden bg-[#121212]">
    <div class="absolute inset-0 bg-gradient-to-br from-[#121212] via-[#1C1917] to-[#2A1A15]"></div>
    <div class="absolute inset-0 opacity-20"
         style="background-image: radial-gradient(circle at 80% 25%, #C59B27 0%, transparent 45%), radial-gradient(circle at 15% 85%, #8C3B2B 0%, transparent 45%);"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#121212]/90 via-[#121212]/40 to-transparent"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-32 pb-12 sm:pb-16">
        <div class="max-w-3xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#C59B27] mb-3">
                Dokumen Kelembagaan Itihasa
            </p>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-white leading-[1.08] tracking-[-0.02em]">
                Syarat &amp; <span class="italic font-normal text-[#C59B27]">Ketentuan</span>
            </h1>
            <p class="font-sans mt-4 text-sm sm:text-base text-neutral-300 leading-relaxed max-w-xl">
                Pedoman resmi pemesanan tiket, pembayaran digital, perubahan jadwal, pembatalan, dan tata tertib kunjungan museum melalui Itihasa.
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('user.home') }}"
                   class="px-5 py-2.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-xs sm:text-sm font-medium tracking-wide transition duration-300 shadow-sm">
                    ← Kembali ke Beranda
                </a>
                <a href="{{ route('privacy-policy') }}"
                   class="px-5 py-2.5 rounded-md border border-white/25 hover:border-[#C59B27] text-white/90 hover:text-[#F5EFE6] text-xs sm:text-sm font-medium tracking-wide transition duration-300">
                    Lihat Kebijakan Privasi
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 2. QUICK INFO BAR (3 KOLOM — IDENTIK DENGAN BERANDA)                  --}}
{{-- ===================================================================== --}}
<section class="w-full bg-[#F8F7F4] border-b border-neutral-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-neutral-200">
            <div class="py-5 sm:pr-6 flex items-center justify-start sm:justify-center gap-3">
                <svg class="w-5 h-5 text-[#8C3B2B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Terakhir diperbarui</p>
                    <p class="text-xs text-[#5A5A5A]">{{ now()->translatedFormat('d F Y') }}</p>
                </div>
            </div>

            <div class="py-5 sm:px-6 flex items-center justify-start sm:justify-center gap-3">
                <svg class="w-5 h-5 text-[#8C3B2B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Batas pembayaran</p>
                    <p class="text-xs text-[#5A5A5A]">15 menit sejak transaksi dibuat</p>
                </div>
            </div>

            <div class="py-5 sm:pl-6 flex items-center justify-start sm:justify-center gap-3">
                <svg class="w-5 h-5 text-[#8C3B2B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Reschedule mandiri</p>
                    <p class="text-xs text-[#5A5A5A]">Maksimal 1x, minimal H-1 kunjungan</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 3. KONTEN EDITORIAL (2 KOLOM: DAFTAR ISI STICKY + ISI DOKUMEN)        --}}
{{-- ===================================================================== --}}
<section class="w-full bg-[#FAF8F5] py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            {{-- SIDEBAR DAFTAR ISI --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-5">
                <div class="bg-white border border-neutral-200/90 rounded-sm p-6">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#8C3B2B] mb-4">
                        Daftar Isi
                    </p>
                    <nav class="space-y-2.5 text-sm">
                        <a href="#syarat-1" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">01. Pemesanan Tiket</a>
                        <a href="#syarat-2" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">02. Pembayaran &amp; Batas Waktu</a>
                        <a href="#syarat-3" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">03. Pembatalan &amp; Ubah Jadwal</a>
                        <a href="#syarat-4" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">04. Masa Berlaku E-Tiket</a>
                        <a href="#syarat-5" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">05. Tata Tertib Kunjungan</a>
                        <a href="#syarat-6" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">06. Ulasan Pengunjung</a>
                        <a href="#syarat-7" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">07. Batasan Tanggung Jawab</a>
                        <a href="#syarat-8" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">08. Perubahan Ketentuan</a>
                    </nav>
                </div>

                <div class="bg-[#F8F7F4] border border-neutral-200 rounded-sm p-6">
                    <p class="font-serif text-base font-medium text-[#1A1A1A] mb-1.5">Ada pertanyaan seputar tiket?</p>
                    <p class="text-xs text-[#5A5A5A] leading-relaxed mb-4">
                        Kunjungi halaman FAQ atau hubungi layanan pengunjung Itihasa untuk bantuan lebih lanjut.
                    </p>
                    <a href="{{ route('faq') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#8C3B2B] hover:underline">
                        <span>Buka Halaman FAQ</span>
                        <span>→</span>
                    </a>
                </div>
            </aside>

            {{-- ISI DOKUMEN --}}
            <div class="lg:col-span-8 space-y-6">

                <article id="syarat-1" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 01</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Pemesanan Tiket</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Setiap pemesanan tiket museum dilakukan melalui akun Itihasa yang terdaftar. Pengunjung wajib memilih tanggal kunjungan, sesi waktu, serta kategori dan jumlah tiket yang sesuai dengan jumlah orang yang akan berkunjung. Ketersediaan tiket mengikuti kuota harian dan jadwal operasional masing-masing museum mitra.
                    </p>
                </article>

                <article id="syarat-2" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 02</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Pembayaran &amp; Batas Waktu</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Setiap pesanan yang telah dibuat memiliki batas waktu pembayaran selama <strong class="text-[#1A1A1A]">15 menit</strong> melalui metode pembayaran yang tersedia pada Midtrans. Apabila pembayaran tidak diselesaikan hingga batas waktu berakhir, transaksi akan otomatis dinyatakan gagal/kedaluwarsa dan kuota tiket dikembalikan ke sistem.
                    </p>
                </article>

                <article id="syarat-3" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 03</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Pembatalan &amp; Ubah Jadwal</h2>
                    <ul class="list-disc list-inside space-y-1.5 text-sm text-[#5A5A5A] leading-relaxed pl-1">
                        <li>Pesanan yang <strong class="text-[#1A1A1A]">belum dibayar</strong> dapat dibatalkan kapan saja sebelum batas waktu pembayaran berakhir.</li>
                        <li>Pesanan yang <strong class="text-[#1A1A1A]">sudah dibayar</strong> hanya dapat dibatalkan maksimal <strong class="text-[#1A1A1A]">12 jam</strong> sebelum jadwal kunjungan dengan menyertakan alasan pembatalan.</li>
                        <li>Pengunjung dapat melakukan <strong class="text-[#1A1A1A]">ubah jadwal (reschedule) mandiri</strong> maksimal <strong class="text-[#1A1A1A]">1 kali</strong> dan diajukan selambat-lambatnya <strong class="text-[#1A1A1A]">H-1</strong> sebelum tanggal kunjungan awal selama kuota di tanggal baru masih tersedia.</li>
                        <li>Tiket yang sudah dipindai/divalidasi di gerbang masuk museum tidak dapat dibatalkan maupun diubah jadwalnya.</li>
                    </ul>
                </article>

                <article id="syarat-4" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 04</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Masa Berlaku E-Tiket</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        E-Tiket QR hanya berlaku untuk tanggal kunjungan yang tertera pada tiket sesuai jam operasional museum pada hari tersebut. Tiket yang tidak digunakan hingga melewati jam tutup operasional pada tanggal kunjungan akan otomatis berstatus kedaluwarsa.
                    </p>
                </article>

                <article id="syarat-5" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 05</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Tata Tertib Kunjungan</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Pengunjung wajib menunjukkan E-Tiket QR digital kepada petugas loket sebelum memasuki area pameran museum. Selama berada di lingkungan museum, pengunjung wajib menjaga ketertiban, kebersihan, kelestarian koleksi, dan mematuhi peraturan masing-masing museum mitra.
                    </p>
                </article>

                <article id="syarat-6" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 06</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Ulasan Pengunjung</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Ulasan, rating, dan foto pengalaman hanya dapat dikirimkan oleh pengunjung yang telah menyelesaikan kunjungan (tiket tervalidasi). Pengelola museum berhak menyembunyikan atau menghapus ulasan yang mengandung spam, ujaran kebencian, atau informasi menyesatkan.
                    </p>
                </article>

                <article id="syarat-7" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 07</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Batasan Tanggung Jawab</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Itihasa berupaya menyajikan informasi tarif, kuota, dan jadwal operasional museum secara akurat. Namun, Itihasa tidak bertanggung jawab atas perubahan jadwal operasional mendadak atau penutupan sementara di luar kendali platform (misalnya renovasi darurat atau kegiatan kenegaraan).
                    </p>
                </article>

                <article id="syarat-8" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 08</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Perubahan Ketentuan</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Itihasa dapat memperbarui Syarat &amp; Ketentuan ini sewaktu-waktu menyesuaikan perkembangan layanan dan kebijakan mitra museum. Setiap pembaruan berlaku efektif sejak dipublikasikan pada halaman ini.
                    </p>
                </article>

            </div>
        </div>
    </div>
</section>

@endsection
