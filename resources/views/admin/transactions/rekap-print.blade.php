<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Berita Acara Rekapitulasi Kas - {{ date('d-m-Y', strtotime($date)) }}</title>
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/main.js'])
    @endif
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            @page { margin: 15mm; size: A4; }
        }
    </style>
</head>
<body class="bg-slate-100 print:bg-white text-slate-800 font-sans p-4 sm:p-8">

    {{-- BAR AKSI ATAS (TIDAK MUNCUL DI PRINT) --}}
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Pratinjau Dokumen Berita Acara Rekap Kas</h1>
            <p class="text-xs text-slate-500">Tanggal Operasional: {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
            <button onclick="window.close()" class="px-3 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                Tutup
            </button>
        </div>
    </div>

    @php
        $user = auth()->user();
        $museumName = $isSuperAdmin
            ? 'PUSAT OPERASIONAL EKOSISTEM MUSEUM NASIONAL'
            : strtoupper($user->museum?->name ?? 'MUSEUM MITRA ITIHASA');
        $museumAddress = $isSuperAdmin
            ? 'Jl. Medan Merdeka Barat No. 12, Gambir, Jakarta Pusat 10110'
            : ($user->museum?->address ?? 'Kawasan Cagar Budaya & Wisata Edukasi');
        $museumCity = $isSuperAdmin
            ? 'Jakarta Pusat'
            : ($user->museum?->city ?? 'Bandung');
        $docNumber = 'BA-KAS/' . date('Ymd', strtotime($date)) . '/' . strtoupper(substr(md5($date . ($user->museum_id ?? 'ALL')), 0, 5));
    @endphp

    {{-- LEMBAR DOKUMEN BERITA ACARA RESMI --}}
    <div class="bg-white text-black p-8 sm:p-12 border border-slate-300 shadow-md max-w-4xl mx-auto font-serif print:border-none print:shadow-none print:p-0 print:max-w-none">

        {{-- KOP SURAT RESMI --}}
        <div class="border-b-[3px] border-double border-black pb-3 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 shrink-0 flex items-center justify-center">
                    <img src="{{ asset('images/logo-itihasa.png') }}"
                         alt="Logo Itihasa"
                         class="w-full h-full object-contain filter grayscale contrast-200"
                         onerror="this.style.display='none'">
                </div>

                <div class="flex-1 text-center pr-12">
                    <h2 class="text-xs font-bold tracking-[0.2em] uppercase text-black">
                        SISTEM MANAJEMEN TIKET & OPERASIONAL TERPADU
                    </h2>
                    <h1 class="text-base sm:text-lg font-black tracking-wider uppercase text-black mt-0.5">
                        {{ $museumName }}
                    </h1>
                    <p class="text-[11px] text-black mt-0.5 leading-snug">
                        {{ $museumAddress }}
                    </p>
                    <p class="text-[10px] text-black italic">
                        Layanan Terintegrasi Tiket Digital, Kasir Loket & Pelaporan Keuangan Harian
                    </p>
                </div>
            </div>
        </div>

        {{-- METADATA & NOMOR BERITA ACARA --}}
        <div class="text-center mb-6">
            <h2 class="text-sm sm:text-base font-bold uppercase tracking-wider text-black underline underline-offset-4">
                BERITA ACARA REKAPITULASI PENUTUPAN KAS HARIAN
            </h2>
            <p class="text-xs font-bold text-black mt-1 font-mono">
                NOMOR: {{ $docNumber }}
            </p>
        </div>

        {{-- INFORMASI PELAKSANAAN --}}
        <div class="mb-5 text-xs text-black border border-black p-3 bg-white space-y-1 leading-relaxed">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1">
                <div>
                    <span class="font-bold w-36 inline-block">Hari, Tanggal Kunjungan</span>
                    <span>: {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Waktu Cetak Berkas</span>
                    <span>: {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Petugas Pelapor</span>
                    <span>: {{ $user->name }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Jabatan / Role</span>
                    <span>: {{ $user->isSuperAdmin() ? 'Super Administrator' : 'Administrator Kasir / Loket' }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Unit Operasional</span>
                    <span>: {{ $user->museum?->name ?? 'Pusat Operasional Nasional' }}</span>
                </div>
                <div>
                    <span class="font-bold w-36 inline-block">Sifat Dokumen</span>
                    <span class="font-bold">: RAHASIA / AUDIT KEUANGAN RESMI</span>
                </div>
            </div>
        </div>

        {{-- BAGIAN I: TABEL REKAPITULASI KAS RESMI --}}
        <div class="mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-black mb-2 flex items-center gap-1.5">
                <span>BAGIAN I.</span>
                <span>IKHTISAR REKAPITULASI PENERIMAAN KAS & PEMBUKUAN</span>
            </h3>

            <table class="w-full text-xs text-black border-collapse border border-black">
                <thead>
                    <tr class="bg-slate-100 border-b border-black">
                        <th class="border border-black px-3 py-2 text-center w-10">No</th>
                        <th class="border border-black px-3 py-2 text-left">Komponen Penerimaan & Keuangan Loket</th>
                        <th class="border border-black px-3 py-2 text-right w-44">Nilai Nominal (Rupiah)</th>
                        <th class="border border-black px-3 py-2 text-left">Catatan Administrasi & Fisik Kas</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">1</td>
                        <td class="border border-black px-3 py-2 font-bold">
                            Penerimaan Uang Tunai Kas Fisik Loket (Cash)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono font-bold">
                            Rp {{ number_format($totalCash, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Fisik uang wajib dihitung dan disetorkan ke brankas/bendahara
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">2</td>
                        <td class="border border-black px-3 py-2 font-bold">
                            Penerimaan Non-Tunai / Digital (QRIS, E-Wallet, Transfer)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono font-bold">
                            Rp {{ number_format($totalDigital, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Otomatis tercatat pada rekening penampung / payment gateway
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">3</td>
                        <td class="border border-black px-3 py-2">
                            Subtotal Pendapatan Penjualan Tiket (Kotor)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono">
                            Rp {{ number_format($transactions->sum(fn($t) => $t->subtotal ?? $t->total_amount), 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Total sebelum pengurangan potongan diskon / promo
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-2 text-center">4</td>
                        <td class="border border-black px-3 py-2 text-slate-700">
                            Potongan Diskon Promosi / Kupon Diskon Resmi
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono">
                            - Rp {{ number_format($totalDiscounts, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px]">
                            Alokasi subsidi promo resmi sistem tiket museum
                        </td>
                    </tr>
                    <tr class="bg-slate-100 font-bold border-t-2 border-black text-black">
                        <td class="border border-black px-3 py-2 text-center font-black">★</td>
                        <td class="border border-black px-3 py-2 font-black uppercase">
                            TOTAL OMZET BERSIH RESMI (NET REVENUE)
                        </td>
                        <td class="border border-black px-3 py-2 text-right font-mono font-black text-sm">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </td>
                        <td class="border border-black px-3 py-2 text-[11px] font-bold">
                            Total kas masuk sah setelah verifikasi & rekonsiliasi
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-1.5 text-center">5</td>
                        <td class="border border-black px-3 py-1.5">
                            Total Pengunjung Terlayani (Fisik Pax Masuk)
                        </td>
                        <td class="border border-black px-3 py-1.5 text-right font-mono font-bold">
                            {{ number_format($totalPax, 0, ',', '.') }} Orang
                        </td>
                        <td class="border border-black px-3 py-1.5 text-[11px]">
                            Jumlah orang yang telah melalui validasi gerbang masuk
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black px-3 py-1.5 text-center">6</td>
                        <td class="border border-black px-3 py-1.5">
                            Total Transaksi Berhasil (Lunas / Paid)
                        </td>
                        <td class="border border-black px-3 py-1.5 text-right font-mono font-bold">
                            {{ $transactions->count() }} Transaksi
                        </td>
                        <td class="border border-black px-3 py-1.5 text-[11px]">
                            Seluruh tiket sah yang diterbitkan pada tanggal operasional
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- BAGIAN II: DAFTAR RINCIAN TRANSAKSI TIKET --}}
        <div class="mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-black mb-2 flex items-center justify-between">
                <div>
                    <span>BAGIAN II.</span>
                    <span>LAMPIRAN RINCIAN TRANSAKSI TIKET</span>
                </div>
                <span class="text-[11px] font-normal italic">
                    (Jumlah Transaksi: {{ $transactions->count() }} Data)
                </span>
            </h3>

            @if($transactions->isEmpty())
                <div class="border border-black p-4 text-center text-xs italic">
                    Tidak ada transaksi lunas yang tercatat pada tanggal operasional ini.
                </div>
            @else
                <table class="w-full text-[11px] text-black border-collapse border border-black">
                    <thead>
                        <tr class="bg-slate-100 border-b border-black text-center font-bold">
                            <th class="border border-black px-2 py-1.5 w-8">No</th>
                            <th class="border border-black px-2 py-1.5 w-16">Waktu</th>
                            <th class="border border-black px-2 py-1.5 w-28">No. Invoice</th>
                            @if($isSuperAdmin)
                                <th class="border border-black px-2 py-1.5">Museum Mitra</th>
                            @endif
                            <th class="border border-black px-2 py-1.5 text-left">Nama Pemesan / Perwakilan</th>
                            <th class="border border-black px-2 py-1.5 w-16">Metode</th>
                            <th class="border border-black px-2 py-1.5 text-right w-24">Subtotal</th>
                            <th class="border border-black px-2 py-1.5 text-right w-20">Diskon</th>
                            <th class="border border-black px-2 py-1.5 text-right w-24">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $idx => $tx)
                            @php
                                $m = strtolower($tx->payment_method ?? '');
                                $isCash = in_array($m, ['cash', 'tunai', 'loket', 'manual']);
                            @endphp
                            <tr>
                                <td class="border border-black px-2 py-1 text-center">{{ $idx + 1 }}</td>
                                <td class="border border-black px-2 py-1 text-center font-mono">{{ $tx->created_at?->format('H:i') }}</td>
                                <td class="border border-black px-2 py-1 text-center font-mono font-bold">{{ $tx->invoice_code }}</td>
                                @if($isSuperAdmin)
                                    <td class="border border-black px-2 py-1 truncate max-w-[140px]">{{ $tx->booking->museum->name ?? '-' }}</td>
                                @endif
                                <td class="border border-black px-2 py-1">
                                    <span class="font-bold">{{ $tx->booking->nama_penanggung_jawab ?? ($tx->booking->user->name ?? '-') }}</span>
                                    @if($tx->booking?->is_rombongan)
                                        <span class="text-[10px] font-sans font-bold">({{ $tx->booking->jumlah_anggota }} pax)</span>
                                    @endif
                                </td>
                                <td class="border border-black px-2 py-1 text-center font-bold">
                                    {{ $isCash ? 'TUNAI' : strtoupper($tx->payment_method ?? 'QRIS') }}
                                </td>
                                <td class="border border-black px-2 py-1 text-right font-mono">
                                    Rp {{ number_format($tx->subtotal ?? $tx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="border border-black px-2 py-1 text-right font-mono">
                                    @if(($tx->booking->discount_amount ?? 0) > 0)
                                        - Rp {{ number_format($tx->booking->discount_amount, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="border border-black px-2 py-1 text-right font-mono font-bold">
                                    Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-100 font-bold border-t-2 border-black text-black">
                            <td colspan="{{ $isSuperAdmin ? 6 : 5 }}" class="border border-black px-3 py-1.5 text-right uppercase">
                                Total Keseluruhan:
                            </td>
                            <td class="border border-black px-2 py-1.5 text-right font-mono">
                                Rp {{ number_format($transactions->sum(fn($t) => $t->subtotal ?? $t->total_amount), 0, ',', '.') }}
                            </td>
                            <td class="border border-black px-2 py-1.5 text-right font-mono">
                                - Rp {{ number_format($totalDiscounts, 0, ',', '.') }}
                            </td>
                            <td class="border border-black px-2 py-1.5 text-right font-mono font-bold text-xs">
                                Rp {{ number_format($totalAmount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>

        {{-- BAGIAN III: PENGESAHAN & TANDA TANGAN 3 PIHAK --}}
        <div class="pt-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-black mb-2">
                <span>BAGIAN III.</span>
                <span>PENGESAHAN & TANDA TANGAN BERITA ACARA</span>
            </h3>

            <p class="text-xs text-black leading-relaxed italic mb-6">
                “Demikian Berita Acara Rekapitulasi Penutupan Kas Harian ini dibuat dengan sebenarnya sesuai dengan data transaksi loket fisik dan sistem digital Itihasa untuk dipergunakan sebagai dokumen pertanggungjawaban keuangan dan pembukuan resmi operasional museum.”
            </p>

            <div class="text-right text-xs text-black mb-4">
                <span>{{ $museumCity }}, {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</span>
            </div>

            <div class="grid grid-cols-3 gap-6 text-center text-xs text-black">
                {{-- KASIR --}}
                <div class="flex flex-col justify-between h-36">
                    <p class="font-bold">Petugas Kasir Loket,</p>
                    <div>
                        <p class="font-bold underline underline-offset-2">{{ $user->name }}</p>
                        <p class="text-[10px] text-slate-600">ID: KAS-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                {{-- BENDAHARA --}}
                <div class="flex flex-col justify-between h-36">
                    <p class="font-bold">Bendahara / Bag. Keuangan,</p>
                    <div>
                        <p class="font-bold">( .................................................. )</p>
                        <p class="text-[10px] text-slate-600">NIP / ID Bendahara</p>
                    </div>
                </div>

                {{-- KEPALA MUSEUM --}}
                <div class="flex flex-col justify-between h-36">
                    <p class="font-bold">Kepala Pengelola Museum,</p>
                    <div>
                        <p class="font-bold">( .................................................. )</p>
                        <p class="text-[10px] text-slate-600">NIP / Tanda Tangan & Cap Resmi</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-2 border-t border-slate-400 text-[10px] text-slate-500 flex justify-between items-center italic">
                <span>Dokumen Sah Sistem Tiket & Kasir Itihasa Heritage</span>
                <span>Halaman 1 dari 1 (Arsip Fisik Keuangan)</span>
            </div>
        </div>

    </div>

</body>
</html>
