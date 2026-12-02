<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Jadwal Kunjungan - {{ date('d-m-Y', strtotime($date)) }}</title>
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/main.js'])
    @endif
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            @page { margin: 12mm; size: A4; }
        }
    </style>
</head>
<body class="bg-slate-100 print:bg-white text-slate-800 font-sans p-4 sm:p-8">

    {{-- BAR AKSI ATAS --}}
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Lembar Briefing & Jadwal Kunjungan Operasional</h1>
            <p class="text-xs text-slate-500">Tanggal: {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Lembar Briefing</span>
            </button>
            <button onclick="window.close()" class="px-3 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                Tutup
            </button>
        </div>
    </div>

    @php
        $museumName = $isSuperAdmin
            ? 'PUSAT OPERASIONAL EKOSISTEM MUSEUM NASIONAL'
            : strtoupper($user->museum?->name ?? 'MUSEUM MITRA ITIHASA');
    @endphp

    {{-- LEMBAR DOKUMEN CETAK --}}
    <div class="bg-white text-black p-8 sm:p-10 border border-slate-300 shadow-md max-w-4xl mx-auto font-serif print:border-none print:shadow-none print:p-0 print:max-w-none">

        {{-- KOP SURAT --}}
        <div class="border-b-[3px] border-double border-black pb-3 mb-5 text-center">
            <h2 class="text-xs font-bold tracking-[0.2em] uppercase text-black">
                LEMBAR BRIEFING OPERASIONAL GATE & PEMANDU WISATA
            </h2>
            <h1 class="text-lg font-black tracking-wider uppercase text-black mt-0.5">
                {{ $museumName }}
            </h1>
            <p class="text-xs text-black mt-0.5">
                Jadwal Kedatangan Pengunjung Tanggal: {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- RINGKASAN REKAPITULASI --}}
        <div class="mb-5 text-xs text-black border border-black p-3 bg-white grid grid-cols-4 gap-4 text-center">
            <div>
                <span class="block text-[10px] text-slate-600 uppercase font-sans">Total Pengunjung</span>
                <span class="text-base font-bold font-mono">{{ number_format($totalPax) }} Orang</span>
            </div>
            <div>
                <span class="block text-[10px] text-slate-600 uppercase font-sans">Rombongan (≥6 Pax)</span>
                <span class="text-base font-bold font-mono">{{ $groupBookings->count() }} Grup ({{ $groupBookings->sum('jumlah_anggota') }} Pax)</span>
            </div>
            <div>
                <span class="block text-[10px] text-slate-600 uppercase font-sans">Pengunjung Individu</span>
                <span class="text-base font-bold font-mono">{{ $individualBookings->count() }} Transaksi</span>
            </div>
            <div>
                <span class="block text-[10px] text-slate-600 uppercase font-sans">Waktu Cetak</span>
                <span class="text-xs font-bold font-mono">{{ now()->format('H:i') }} WIB</span>
            </div>
        </div>

        {{-- DAFTAR KEDATANGAN TERJADWAL --}}
        <table class="w-full text-xs text-black border-collapse border border-black mb-6">
            <thead>
                <tr class="bg-slate-100 border-b border-black text-center font-bold">
                    <th class="border border-black px-2 py-1.5 w-8">No</th>
                    <th class="border border-black px-2 py-1.5 w-24">Sesi Waktu</th>
                    <th class="border border-black px-2 py-1.5 text-left">Nama Pemesan / Rombongan</th>
                    <th class="border border-black px-2 py-1.5 w-28">Kota & Kontak</th>
                    <th class="border border-black px-2 py-1.5 text-center w-16">Jumlah Pax</th>
                    <th class="border border-black px-2 py-1.5 text-center w-20">Tipe</th>
                    <th class="border border-black px-2 py-1.5 text-center w-24">Checklist Gate</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $idx => $b)
                    <tr>
                        <td class="border border-black px-2 py-1.5 text-center">{{ $idx + 1 }}</td>
                        <td class="border border-black px-2 py-1.5 text-center font-mono font-bold">{{ $b->time_slot ?? '08:30 - 16:00' }}</td>
                        <td class="border border-black px-2 py-1.5">
                            <span class="font-bold">{{ $b->nama_penanggung_jawab }}</span>
                            @if($b->promo_code)
                                <span class="text-[9px] font-mono text-slate-600">({{ $b->promo_code }})</span>
                            @endif
                        </td>
                        <td class="border border-black px-2 py-1.5 text-center">
                            <div>{{ $b->kota_asal }}</div>
                            <div class="text-[10px] font-mono text-slate-600">{{ $b->no_hp }}</div>
                        </td>
                        <td class="border border-black px-2 py-1.5 text-center font-mono font-bold">{{ $b->jumlah_anggota }} Orang</td>
                        <td class="border border-black px-2 py-1.5 text-center">
                            {{ $b->is_rombongan ? 'ROMBONGAN' : 'INDIVIDU' }}
                        </td>
                        <td class="border border-black px-2 py-1.5 text-center">
                            [ &nbsp; ] Hadir / Scan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border border-black p-4 text-center italic text-xs">
                            Tidak ada pesanan kunjungan yang tercatat untuk tanggal operasional ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- TANDA TANGAN PENGESAHAN --}}
        <div class="grid grid-cols-2 gap-8 text-center text-xs text-black pt-4">
            <div>
                <p class="font-bold">Koordinator Gate / Loket Tiket,</p>
                <div class="h-20"></div>
                <p class="font-bold">( .................................................. )</p>
                <p class="text-[10px] text-slate-600">Petugas On-Duty</p>
            </div>
            <div>
                <p class="font-bold">Kepala Pengelola Museum,</p>
                <div class="h-20"></div>
                <p class="font-bold">( .................................................. )</p>
                <p class="text-[10px] text-slate-600">Penanggung Jawab Harian</p>
            </div>
        </div>

    </div>

</body>
</html>
