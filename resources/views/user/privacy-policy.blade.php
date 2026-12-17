@extends('layouts.user')

@section('title', 'Kebijakan Privasi')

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
                Kebijakan <span class="italic font-normal text-[#C59B27]">Privasi</span>
            </h1>
            <p class="font-sans mt-4 text-sm sm:text-base text-neutral-300 leading-relaxed max-w-xl">
                Komitmen Itihasa dalam melindungi data pribadi, riwayat pemesanan, dan keamanan informasi seluruh pengunjung museum.
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('user.home') }}"
                   class="px-5 py-2.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-xs sm:text-sm font-medium tracking-wide transition duration-300 shadow-sm">
                    ← Kembali ke Beranda
                </a>
                <a href="{{ route('terms-conditions') }}"
                   class="px-5 py-2.5 rounded-md border border-white/25 hover:border-[#C59B27] text-white/90 hover:text-[#F5EFE6] text-xs sm:text-sm font-medium tracking-wide transition duration-300">
                    Lihat Syarat &amp; Ketentuan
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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Perlindungan data</p>
                    <p class="text-xs text-[#5A5A5A]">Terenkripsi &amp; hanya untuk layanan tiket</p>
                </div>
            </div>

            <div class="py-5 sm:pl-6 flex items-center justify-start sm:justify-center gap-3">
                <svg class="w-5 h-5 text-[#8C3B2B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#1A1A1A]">Kontak privasi</p>
                    <p class="text-xs text-[#5A5A5A]">support@itihasa.com</p>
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
                        <a href="#privasi-1" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">01. Data yang Kami Kumpulkan</a>
                        <a href="#privasi-2" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">02. Penggunaan Data Pribadi</a>
                        <a href="#privasi-3" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">03. Integrasi Pembayaran &amp; Pihak Ketiga</a>
                        <a href="#privasi-4" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">04. Penyimpanan &amp; Keamanan Data</a>
                        <a href="#privasi-5" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">05. Hak Anda Sebagai Pengguna</a>
                        <a href="#privasi-6" class="block text-[#5A5A5A] hover:text-[#8C3B2B] transition">06. Hubungi Kami</a>
                    </nav>
                </div>

                <div class="bg-[#F8F7F4] border border-neutral-200 rounded-sm p-6">
                    <p class="font-serif text-base font-medium text-[#1A1A1A] mb-1.5">Butuh bantuan terkait data?</p>
                    <p class="text-xs text-[#5A5A5A] leading-relaxed mb-4">
                        Tim dukungan Itihasa siap membantu pertanyaan seputar keamanan akun maupun penghapusan data pribadi Anda.
                    </p>
                    <p class="text-xs text-[#1A1A1A] font-medium">support@itihasa.com</p>
                    <p class="text-xs text-[#5A5A5A] mt-0.5">+62 812-3456-7890</p>
                </div>
            </aside>

            {{-- ISI DOKUMEN --}}
            <div class="lg:col-span-8 space-y-6">

                <article id="privasi-1" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 01</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Data yang Kami Kumpulkan</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed mb-3">
                        Untuk menyediakan layanan pemesanan e-tiket museum secara akurat dan aman, Itihasa mengumpulkan informasi berikut saat Anda mendaftar atau bertransaksi:
                    </p>
                    <ul class="list-disc list-inside space-y-1.5 text-sm text-[#5A5A5A] leading-relaxed pl-1">
                        <li>Nama lengkap dan alamat surel (saat pendaftaran akun atau masuk melalui Google).</li>
                        <li>Nomor WhatsApp/telepon dan kota atau negara asal (saat melakukan pemesanan tiket).</li>
                        <li>Riwayat pemesanan, pembayaran, stempel paspor budaya, dan kunjungan museum.</li>
                        <li>Daftar museum favorit (wishlist), ulasan, foto ulasan, serta rating yang Anda publikasikan.</li>
                    </ul>
                </article>

                <article id="privasi-2" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 02</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Penggunaan Data Pribadi</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Data yang Anda berikan digunakan semata-mata untuk memproses reservasi tiket, menerbitkan E-Tiket QR digital, memvalidasi kehadiran di gerbang masuk museum mitra, mengirimkan notifikasi status transaksi, serta menampilkan riwayat kunjungan dan ulasan pada profil Anda. Itihasa tidak memperjualbelikan atau menggunakan data pribadi di luar operasional platform.
                    </p>
                </article>

                <article id="privasi-3" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 03</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Integrasi Pembayaran &amp; Pihak Ketiga</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Untuk memproses pembayaran tiket secara aman dan terverifikasi, Itihasa menggunakan layanan payment gateway (Midtrans) serta autentikasi Google OAuth (opsional). Data yang diteruskan ke mitra tersebut dibatasi secara ketat hanya pada informasi yang diperlukan untuk memverifikasi identitas akun atau menyelesaikan transaksi pembayaran Anda.
                    </p>
                </article>

                <article id="privasi-4" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 04</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Penyimpanan &amp; Keamanan Data</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Kata sandi pengguna disimpan dalam bentuk hash terenkripsi dan tidak pernah dapat dibaca secara langsung. Data akun disimpan selama akun aktif digunakan, sedangkan catatan transaksi tetap dikelola untuk keperluan arsip akuntansi dan audit resmi museum mitra sesuai ketentuan peraturan yang berlaku.
                    </p>
                </article>

                <article id="privasi-5" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 05</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Hak Anda Sebagai Pengguna</h2>
                    <ul class="list-disc list-inside space-y-1.5 text-sm text-[#5A5A5A] leading-relaxed pl-1">
                        <li>Mengakses dan memperbarui informasi profil kapan saja melalui halaman <strong class="text-[#1A1A1A]">Profil Saya</strong>.</li>
                        <li>Mengajukan penghapusan akun secara mandiri melalui pengaturan akun atau dengan menghubungi tim dukungan.</li>
                        <li>Meminta penjelasan mengenai penggunaan maupun penyimpanan data pribadi Anda di platform Itihasa.</li>
                    </ul>
                </article>

                <article id="privasi-6" class="bg-white border border-neutral-200/90 rounded-sm p-6 sm:p-8 scroll-mt-28">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#C59B27]">Pasal 06</span>
                    <h2 class="font-serif text-2xl font-medium text-[#1A1A1A] mt-1 mb-3">Hubungi Kami</h2>
                    <p class="text-sm text-[#5A5A5A] leading-relaxed">
                        Apabila Anda memiliki pertanyaan, masukan, atau permintaan terkait Kebijakan Privasi ini, silakan hubungi kami melalui surel <strong class="text-[#1A1A1A]">support@itihasa.com</strong> atau telepon <strong class="text-[#1A1A1A]">+62 812-3456-7890</strong>.
                    </p>
                </article>

            </div>
        </div>
    </div>
</section>

@endsection
