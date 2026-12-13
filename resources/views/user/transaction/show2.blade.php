@extends('layouts.user')

@section('title', 'Tiket QR Digital')

@section('content')

@php
    $visitDate = \Carbon\Carbon::parse($transaction->booking->visit_date);
    $closingTime = $transaction->booking->museum->closing_time ?? '23:59:59';
    $closingDateTime = \Carbon\Carbon::parse($transaction->booking->visit_date . ' ' . $closingTime);
    $isExpired = now()->greaterThan($closingDateTime) || $transaction->booking->status === 'expired';
    $isUsed = (bool) $transaction->used_at;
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
                @if($isUsed)
                    Tiket Telah <span class="italic">Digunakan</span>
                @elseif($isExpired)
                    Tiket <span class="italic">Kedaluwarsa</span>
                @else
                    E-Tiket <span class="italic">Digital QR</span>
                @endif
            </h1>
        </div>

        <p class="text-xs font-medium text-[#8C3B2B] uppercase tracking-[0.2em]">
            Langkah 3 dari 3
        </p>
    </div>

    {{-- INSTITUTIONAL STEPPER --}}
    <div class="flex justify-center mb-10">
        <div class="flex items-center gap-3 sm:gap-5 w-full max-w-xl">
            <div class="flex flex-col items-center flex-1">
                <div class="w-9 h-9 rounded-md bg-[#F8F7F4] border border-[#8C3B2B] text-[#8C3B2B] flex items-center justify-center font-semibold text-xs">
                    ✓
                </div>
                <span class="mt-2 text-[11px] font-medium uppercase tracking-wider text-[#5A5A5A] text-center">
                    Jadwal &amp; Tiket
                </span>
            </div>

            <div class="flex-1 h-[1px] bg-[#8C3B2B]"></div>

            <div class="flex flex-col items-center flex-1">
                <div class="w-9 h-9 rounded-md bg-[#F8F7F4] border border-[#8C3B2B] text-[#8C3B2B] flex items-center justify-center font-semibold text-xs">
                    ✓
                </div>
                <span class="mt-2 text-[11px] font-medium uppercase tracking-wider text-[#5A5A5A] text-center">
                    Pembayaran
                </span>
            </div>

            <div class="flex-1 h-[1px] bg-[#8C3B2B]"></div>

            <div class="flex flex-col items-center flex-1">
                <div class="w-9 h-9 rounded-md bg-[#8C3B2B] text-white flex items-center justify-center font-semibold text-xs">
                    3
                </div>
                <span class="mt-2 text-[11px] font-semibold uppercase tracking-wider text-[#1A1A1A] text-center">
                    E-Tiket QR
                </span>
            </div>
        </div>
    </div>

    {{-- UNIFIED 1-PAGE E-TICKET CARD --}}
    <div class="max-w-5xl mx-auto bg-white rounded-lg border border-neutral-200 shadow-[0_2px_14px_rgba(0,0,0,0.03)] overflow-hidden grid grid-cols-1 lg:grid-cols-[330px_1fr]">

        {{-- LEFT COLUMN: QR / USED STAMP / REVIEW --}}
        <div class="p-6 text-center bg-[#F8F7F4]/60 border-b lg:border-b-0 lg:border-r border-neutral-200 flex flex-col justify-center">

            @if($isUsed)
                <div class="w-full bg-white rounded-md border border-emerald-300 p-6 mb-5 text-center">
                    <div class="w-12 h-12 mx-auto rounded-md bg-emerald-700 text-white flex items-center justify-center text-xl font-bold mb-3">
                        ✓
                    </div>
                    <h3 class="font-serif text-lg font-semibold text-[#1A1A1A]">Tiket Telah Digunakan</h3>
                    <p class="text-xs text-[#5A5A5A] mt-1">
                        Divalidasi pada {{ $transaction->used_at->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                    <span class="inline-block mt-3 px-3 py-1 rounded-md bg-neutral-100 text-[#5A5A5A] text-[10px] font-semibold tracking-wider uppercase">
                        QR Dinonaktifkan
                    </span>
                </div>

                @if($transaction->booking->review)
                    <div class="bg-white rounded-md border border-neutral-200 p-5 text-left">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] uppercase tracking-wider font-semibold text-[#B8860B]">Ulasan Anda</span>
                            <div class="flex text-[#B8860B] text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $transaction->booking->review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-[#1A1A1A] italic leading-relaxed">
                            "{{ $transaction->booking->review->comment ?? 'Pengalaman berkunjung yang sangat berkesan.' }}"
                        </p>
                        <p class="text-[10px] text-[#5A5A5A] mt-2">
                            ✓ Terima kasih telah memberikan ulasan.
                        </p>
                    </div>
                @else
                    <div class="bg-white rounded-md border border-neutral-200 p-5 text-left">
                        <h4 class="font-serif text-lg font-semibold text-[#1A1A1A] mb-1">Beri Ulasan Museum</h4>
                        <p class="text-xs text-[#5A5A5A] mb-4">
                            Bagikan kesan kunjungan Anda ke {{ $transaction->booking->museum->name }}.
                        </p>

                        <form action="{{ route('reviews.store', $transaction->booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3" x-data="{ photoCount: 0, previews: [] }">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-[#1A1A1A] mb-1">Rating Kunjungan</label>
                                <div class="flex flex-row-reverse justify-end gap-1">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="hidden peer" required>
                                        <label for="star{{ $i }}" class="cursor-pointer text-2xl text-neutral-300 peer-checked:text-[#B8860B] hover:text-[#B8860B] hover:[&~label]:text-[#B8860B] transition">★</label>
                                    @endfor
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#1A1A1A] mb-1">Komentar / Pengalaman</label>
                                <textarea name="comment" rows="3" placeholder="Ceritakan pengalaman menarik selama berkunjung..."
                                          class="w-full rounded-md border border-neutral-200 p-2.5 text-xs text-[#1A1A1A] focus:outline-none focus:border-[#B8860B] bg-[#F8F7F4] focus:bg-white"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#1A1A1A] mb-1">Foto Pengalaman (Maks 3)</label>
                                <label class="w-full px-3 py-2 rounded-md bg-[#F8F7F4] border border-neutral-200 text-xs text-[#5A5A5A] hover:border-[#B8860B] transition cursor-pointer flex items-center justify-between">
                                    <span class="text-[11px]" x-text="photoCount > 0 ? photoCount + ' foto dipilih' : 'Pilih hingga 3 foto (JPG, PNG, WEBP)'"></span>
                                    <span class="px-2 py-0.5 rounded-md bg-white text-[#1A1A1A] text-[10px] font-semibold border border-neutral-200">Upload</span>
                                    <input type="file" name="photos[]" multiple accept="image/*" class="hidden"
                                           @change="
                                               previews = [];
                                               let files = Array.from($event.target.files).slice(0, 3);
                                               photoCount = files.length;
                                               files.forEach(f => {
                                                   let r = new FileReader();
                                                   r.onload = (e) => previews.push(e.target.result);
                                                   r.readAsDataURL(f);
                                               });
                                           ">
                                </label>
                                <template x-if="previews.length > 0">
                                    <div class="flex gap-2 mt-2">
                                        <template x-for="(p, idx) in previews" :key="idx">
                                            <div class="w-12 h-12 rounded-md overflow-hidden border border-[#B8860B]">
                                                <img :src="p" class="w-full h-full object-cover">
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <button type="submit"
                                    class="w-full py-2.5 rounded-md bg-[#1A1A1A] hover:bg-[#B8860B] text-white text-xs font-semibold uppercase tracking-wider transition duration-300">
                                Kirim Ulasan
                            </button>
                        </form>
                    </div>
                @endif

            @elseif($isExpired)
                <div class="w-full bg-white rounded-md border border-rose-200 p-6 mb-5 text-center">
                    <div class="w-12 h-12 mx-auto rounded-md bg-[#8C3B2B] text-white flex items-center justify-center text-xl font-bold mb-3">
                        ✕
                    </div>
                    <h3 class="font-serif text-lg font-semibold text-[#1A1A1A]">Tiket Kedaluwarsa</h3>
                    <p class="text-xs text-[#5A5A5A] mt-1">
                        Jadwal kunjungan telah berakhir pada {{ $visitDate->translatedFormat('d F Y') }}
                    </p>
                    <span class="inline-block mt-3 px-3 py-1 rounded-md bg-rose-50 text-[#8C3B2B] text-[10px] font-semibold tracking-wider uppercase">
                        Tidak Dapat Digunakan
                    </span>
                </div>

                <a href="{{ route('museum.detail', $transaction->booking->museum_id) }}"
                   class="w-full inline-block py-3 rounded-md bg-[#1A1A1A] hover:bg-[#B8860B] text-white font-semibold text-xs uppercase tracking-wider transition duration-300">
                    Pesan Tiket Baru
                </a>

            @else
                {{-- STATUS AKTIF: SCAN QR CODE --}}
                <div id="qr-wrapper" class="w-48 h-48 mx-auto bg-white rounded-lg border border-neutral-200 flex items-center justify-center p-2.5 mb-3 shadow-xs">
                    {!! QrCode::size(174)->generate($transaction->invoice_code) !!}
                </div>

                <p class="text-[10px] text-[#5A5A5A] font-semibold uppercase tracking-widest mb-1">
                    Kode Invoice Tiket
                </p>

                <div class="flex items-center justify-center gap-2 flex-wrap">
                    <h2 class="text-sm sm:text-base font-bold font-mono text-[#1A1A1A]">
                        {{ $transaction->invoice_code }}
                    </h2>
                    <button type="button"
                            onclick="window.itihasaCopyText('{{ $transaction->invoice_code }}', this, 'Tersalin')"
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-neutral-300 bg-white hover:border-[#8C3B2B] hover:text-[#8C3B2B] text-[11px] font-medium text-[#1A1A1A] transition cursor-pointer"
                            title="Salin kode invoice">
                        <span>Salin</span>
                    </button>
                </div>

                <p class="text-[11px] text-[#5A5A5A] mt-2.5">
                    Berlaku 1x scan · Naikkan kecerahan layar saat di gerbang.
                </p>

                <div class="mt-4">
                    <button type="button"
                            id="btn-download-eticket"
                            onclick="downloadEticketImage()"
                            class="w-full inline-flex items-center justify-center gap-2 bg-[#8C3B2B] hover:bg-[#732F21] text-white px-4 py-2.5 rounded-md transition duration-300 font-medium text-xs sm:text-sm tracking-wide cursor-pointer shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-4-4m4 4l4-4"/>
                        </svg>
                        <span id="btn-download-label">Unduh Tiket Digital</span>
                    </button>
                </div>
            @endif

        </div>

        {{-- RIGHT COLUMN: DETAIL KUNJUNGAN --}}
        <div class="p-6 sm:p-7 flex flex-col justify-between gap-5">

            <div class="space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-3.5 border-b border-neutral-200">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold">Detail Kunjungan</p>
                        <h2 class="font-serif text-xl sm:text-2xl font-normal text-[#1A1A1A] leading-snug mt-0.5">
                            {{ $transaction->booking->museum->name }}
                        </h2>
                    </div>

                    @if($isUsed)
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-neutral-100 text-[#5A5A5A] border border-neutral-200">
                            ✓ Sudah Digunakan
                        </span>
                    @elseif($isExpired)
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-rose-50 text-[#8C3B2B] border border-rose-200">
                            ✕ Kedaluwarsa
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                            ● Siap Dipindai
                        </span>
                    @endif
                </div>

                {{-- INFO GRID 2 KOLOM --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="bg-[#F8F7F4] rounded-md p-2.5 border border-neutral-200/70">
                        <p class="text-[10px] text-[#5A5A5A] uppercase tracking-wider">Pemesan</p>
                        <p class="font-semibold text-[#1A1A1A] mt-0.5 truncate">{{ $transaction->booking->nama_penanggung_jawab ?? $transaction->booking->user->name }}</p>
                    </div>
                    <div class="bg-[#F8F7F4] rounded-md p-2.5 border border-neutral-200/70">
                        <p class="text-[10px] text-[#5A5A5A] uppercase tracking-wider">Tanggal</p>
                        <p class="font-semibold text-[#1A1A1A] mt-0.5">
                            {{ $transaction->booking->visit_date ? \Carbon\Carbon::parse($transaction->booking->visit_date)->translatedFormat('d M Y') : '-' }}
                        </p>
                    </div>
                    <div class="bg-[#F8F7F4] rounded-md p-2.5 border border-neutral-200/70">
                        <p class="text-[10px] text-[#5A5A5A] uppercase tracking-wider">Sesi</p>
                        <p class="font-semibold text-[#1A1A1A] mt-0.5">{{ $transaction->booking->time_slot ?: 'Jam Operasional' }}</p>
                    </div>
                    <div class="bg-[#F8F7F4] rounded-md p-2.5 border border-neutral-200/70">
                        <p class="text-[10px] text-[#5A5A5A] uppercase tracking-wider">Total Bayar</p>
                        <p class="font-semibold text-[#8C3B2B] mt-0.5">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- RINCIAN VARIAN TIKET --}}
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-semibold text-[#5A5A5A] mb-1.5">Rincian Varian Tiket</p>
                    <div class="bg-[#F8F7F4] px-3.5 py-2.5 rounded-md border border-neutral-200 divide-y divide-neutral-200/70 text-xs">
                        @foreach($transaction->booking->ticket_items ?? [] as $item)
                            <div class="flex justify-between items-center py-1.5 first:pt-0 last:pb-0">
                                <span class="font-medium text-[#1A1A1A]">{{ $item['ticket_name'] ?? 'Tiket' }} <span class="text-[#5A5A5A]">x{{ $item['qty'] ?? 1 }}</span></span>
                                <span class="font-semibold text-[#1A1A1A]">
                                    @if(($item['subtotal'] ?? 0) > 0)
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    @else
                                        Gratis ({{ $item['qty'] ?? 1 }} Tiket)
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- PERINGATAN RINGKAS --}}
                <div class="bg-amber-50 border border-amber-200 rounded-md px-3.5 py-2.5 flex items-center gap-2.5 text-[11px] text-amber-950">
                    <span class="shrink-0">⚠️</span>
                    <span>
                        Pastikan kategori usia tiket sesuai pengunjung sebenarnya (ketidaksesuaian saat verifikasi dikenai <strong>denda 2x lipat</strong>).
                    </span>
                </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-neutral-100">
                <a href="{{ route('user.profile') }}"
                   class="py-2.5 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] font-medium text-xs tracking-wide text-center hover:bg-[#F8F7F4] transition duration-300">
                    ← Riwayat Tiket
                </a>

                <a href="{{ route('user.home') }}"
                   class="py-2.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white font-medium text-xs tracking-wide text-center transition duration-300 shadow-sm">
                    Kembali ke Beranda
                </a>
            </div>

        </div>

    </div>

</section>

<script>
const eticketData = {{ \Illuminate\Support\Js::from([
    'museumName' => $transaction->booking->museum->name,
    'visitDate' => $transaction->booking->visit_date ? \Carbon\Carbon::parse($transaction->booking->visit_date)->translatedFormat('d F Y') : '-',
    'sessionLabel' => $transaction->booking->time_slot ?: 'Jam Operasional',
    'invoiceCode' => $transaction->invoice_code,
    'visitorName' => $transaction->booking->nama_penanggung_jawab ?? $transaction->booking->user->name,
    'paxLabel' => ($transaction->booking->jumlah_anggota ?? 1) . ' Orang',
    'totalLabel' => 'Rp ' . number_format($transaction->total_amount, 0, ',', '.'),
    'logoUrl' => asset('images/logo-itihasa.png'),
]) }};

function downloadEticketImage() {
    const btn = document.getElementById('btn-download-eticket');
    const label = document.getElementById('btn-download-label');
    const qrSvg = document.querySelector('#qr-wrapper svg');

    if (!qrSvg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: 'QR Tidak Ditemukan', text: 'QR Code tidak ditemukan di halaman ini.', confirmButtonColor: '#8C3B2B' });
        } else {
            alert('QR Code tidak ditemukan di halaman ini.');
        }
        return;
    }

    if (btn) btn.disabled = true;
    if (label) label.innerText = 'Menyiapkan Gambar...';

    try {
        const svgClone = qrSvg.cloneNode(true);
        if (!svgClone.getAttribute('xmlns')) {
            svgClone.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
        }
        const svgData = new XMLSerializer().serializeToString(svgClone);
        const svgBlob = new Blob([svgData], { type: 'image/svg+xml;charset=utf-8' });
        const svgUrl = URL.createObjectURL(svgBlob);

        const qrImg = new Image();
        qrImg.onload = function () {
            const renderTicketCanvas = (logoImg) => {
                const width = 760;
                const height = 1060;
                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');

                // Outer archival backdrop
                ctx.fillStyle = '#EAE4D7';
                ctx.fillRect(0, 0, width, height);

                // Ticket geometry with side perforation notches
                const tx = 36;
                const ty = 36;
                const tw = width - 72;
                const th = height - 72;
                const notchY = ty + 590;
                const notchR = 20;

                const traceTicketPath = () => {
                    const r = 14;
                    ctx.beginPath();
                    ctx.moveTo(tx + r, ty);
                    ctx.lineTo(tx + tw - r, ty);
                    ctx.quadraticCurveTo(tx + tw, ty, tx + tw, ty + r);
                    ctx.lineTo(tx + tw, notchY - notchR);
                    ctx.arc(tx + tw, notchY, notchR, -Math.PI / 2, Math.PI / 2, true);
                    ctx.lineTo(tx + tw, ty + th - r);
                    ctx.quadraticCurveTo(tx + tw, ty + th, tx + tw - r, ty + th);
                    ctx.lineTo(tx + r, ty + th);
                    ctx.quadraticCurveTo(tx, ty + th, tx, ty + th - r);
                    ctx.lineTo(tx, notchY + notchR);
                    ctx.arc(tx, notchY, notchR, Math.PI / 2, -Math.PI / 2, true);
                    ctx.lineTo(tx, ty + r);
                    ctx.quadraticCurveTo(tx, ty, tx + r, ty);
                    ctx.closePath();
                };

                // Drop shadow + warm parchment ticket paper (#FCF9F2)
                ctx.save();
                ctx.shadowColor = 'rgba(20, 19, 18, 0.14)';
                ctx.shadowBlur = 24;
                ctx.shadowOffsetY = 8;
                ctx.fillStyle = '#FCF9F2';
                traceTicketPath();
                ctx.fill();
                ctx.restore();

                ctx.strokeStyle = '#D6CEBE';
                ctx.lineWidth = 1.5;
                traceTicketPath();
                ctx.stroke();

                // Classic Double Archival Border inside ticket
                ctx.strokeStyle = '#C59B27';
                ctx.lineWidth = 1.5;
                roundRect(ctx, tx + 16, ty + 16, tw - 32, th - 32, 8, false, true);
                ctx.strokeStyle = 'rgba(140, 59, 43, 0.25)';
                ctx.lineWidth = 1;
                roundRect(ctx, tx + 22, ty + 22, tw - 44, th - 44, 6, false, true);

                // Top Terracotta & Obsidian Ticket Header Band
                ctx.fillStyle = '#141312';
                roundRectTop(ctx, tx + 22, ty + 22, tw - 44, 118, 6);
                ctx.fillStyle = '#8C3B2B';
                ctx.fillRect(tx + 22, ty + 136, tw - 44, 4);

                const padX = tx + 50;
                const rightX = tx + tw - 50;

                // Logo + ITIHASA Heritage Emblem
                if (logoImg) {
                    ctx.fillStyle = '#FFFFFF';
                    roundRect(ctx, padX, ty + 48, 60, 60, 8, true, false);
                    ctx.drawImage(logoImg, padX + 4, ty + 52, 52, 52);
                }

                const brandX = logoImg ? padX + 76 : padX;
                ctx.textAlign = 'left';
                ctx.fillStyle = '#C59B27';
                ctx.font = 'bold 11px sans-serif';
                ctx.fillText('KARTU TANDA MASUK RESMI', brandX, ty + 66);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 28px Georgia, serif';
                ctx.fillText('ITIHASA', brandX, ty + 98);

                ctx.fillStyle = '#D6CEBE';
                ctx.font = '12px sans-serif';
                ctx.fillText('Museum & Warisan Budaya Nusantara', brandX, ty + 118);

                // Right-aligned Admit Stamp
                ctx.textAlign = 'right';
                ctx.fillStyle = '#C59B27';
                ctx.font = 'bold 12px monospace';
                ctx.fillText('ADMIT • ' + eticketData.paxLabel.toUpperCase(), rightX, ty + 78);
                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 13px monospace';
                ctx.fillText(eticketData.invoiceCode, rightX, ty + 100);

                // Museum Destination Title
                let curY = ty + 196;
                ctx.textAlign = 'center';
                ctx.fillStyle = '#8C3B2B';
                ctx.font = 'bold 11px sans-serif';
                ctx.fillText('DESTINASI KUNJUNGAN', width / 2, curY);

                curY += 38;
                ctx.fillStyle = '#141312';
                ctx.font = 'bold 31px Georgia, serif';
                ctx.fillText(eticketData.museumName, width / 2, curY);

                // Ornamental gold divider
                curY += 24;
                ctx.strokeStyle = '#C59B27';
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.moveTo(width / 2 - 70, curY);
                ctx.lineTo(width / 2 + 70, curY);
                ctx.stroke();

                // Ticket Metadata Rows (Classic Ledger Style)
                const drawField = (x, y, labelText, valueText, align = 'left', valColor = '#141312') => {
                    ctx.textAlign = align;
                    ctx.fillStyle = '#7A7265';
                    ctx.font = 'bold 11px sans-serif';
                    ctx.fillText(labelText.toUpperCase(), x, y);

                    ctx.fillStyle = valColor;
                    ctx.font = 'bold 19px Georgia, serif';
                    ctx.fillText(valueText, x, y + 26);
                };

                curY += 46;
                drawField(padX, curY, 'Nama Pemegang Tiket', eticketData.visitorName, 'left');
                drawField(rightX, curY, 'Tanggal Kunjungan', eticketData.visitDate, 'right');

                curY += 76;
                ctx.strokeStyle = '#E6DEC8';
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(padX, curY - 18);
                ctx.lineTo(rightX, curY - 18);
                ctx.stroke();

                drawField(padX, curY, 'Sesi Kedatangan', eticketData.sessionLabel, 'left');
                drawField(rightX, curY, 'Jumlah Pengunjung', eticketData.paxLabel, 'right');

                curY += 76;
                ctx.strokeStyle = '#E6DEC8';
                ctx.beginPath();
                ctx.moveTo(padX, curY - 18);
                ctx.lineTo(rightX, curY - 18);
                ctx.stroke();

                drawField(padX, curY, 'Tarif / Pembayaran', eticketData.totalLabel, 'left', '#8C3B2B');
                drawField(rightX, curY, 'Status Tiket', 'TERKONFIRMASI • LUNAS', 'right', '#15803D');

                // Ticket Age Category Note
                curY += 66;
                ctx.textAlign = 'center';
                ctx.fillStyle = '#7A7265';
                ctx.font = 'italic 12px Georgia, serif';
                ctx.fillText('Kategori usia tiket wajib sesuai pengunjung sebenarnya (ketidaksesuaian dikenai denda 2x).', width / 2, curY);

                // Perforated Tear-Off Line
                ctx.save();
                ctx.strokeStyle = '#B8AF9E';
                ctx.lineWidth = 2;
                ctx.setLineDash([8, 7]);
                ctx.beginPath();
                ctx.moveTo(tx + 28, notchY);
                ctx.lineTo(tx + tw - 28, notchY);
                ctx.stroke();
                ctx.restore();

                // Bottom Gate Stub (QR Code Area)
                const stubTop = notchY + 34;
                ctx.textAlign = 'center';
                ctx.fillStyle = '#8C3B2B';
                ctx.font = 'bold 11px sans-serif';
                ctx.fillText('POTONGAN GERBANG MASUK  •  BERLAKU 1X PINDAI', width / 2, stubTop);

                const qrSize = 215;
                const qrX = (width - qrSize) / 2;
                const qrY = stubTop + 22;

                // White QR pad with gold corner accents
                ctx.fillStyle = '#FFFFFF';
                roundRect(ctx, qrX - 14, qrY - 14, qrSize + 28, qrSize + 28, 8, true, false);
                ctx.strokeStyle = '#C59B27';
                ctx.lineWidth = 1.5;
                roundRect(ctx, qrX - 14, qrY - 14, qrSize + 28, qrSize + 28, 8, false, true);
                ctx.drawImage(qrImg, qrX, qrY, qrSize, qrSize);

                URL.revokeObjectURL(svgUrl);

                // Serial / Invoice Stamp below QR
                const serialY = qrY + qrSize + 44;
                ctx.fillStyle = '#141312';
                ctx.font = 'bold 20px monospace';
                ctx.fillText(eticketData.invoiceCode, width / 2, serialY);

                ctx.fillStyle = '#7A7265';
                ctx.font = '11px sans-serif';
                ctx.fillText('Tunjukkan tiket ini kepada petugas loket saat memasuki area museum', width / 2, serialY + 24);

                // Trigger instant PNG download
                canvas.toBlob(function (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'Tiket-' + eticketData.invoiceCode + '.png';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    setTimeout(() => URL.revokeObjectURL(url), 1000);

                    if (btn) btn.disabled = false;
                    if (label) label.innerText = 'Unduh Tiket Digital';
                }, 'image/png');
            };

            if (eticketData.logoUrl) {
                const logoImg = new Image();
                logoImg.crossOrigin = 'anonymous';
                logoImg.onload = () => renderTicketCanvas(logoImg);
                logoImg.onerror = () => renderTicketCanvas(null);
                logoImg.src = eticketData.logoUrl;
            } else {
                renderTicketCanvas(null);
            }
        };
        qrImg.onerror = function () {
            URL.revokeObjectURL(svgUrl);
            if (btn) btn.disabled = false;
            if (label) label.innerText = 'Unduh Tiket Digital (Gambar)';
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Gagal Mengunduh', text: 'Gagal menyiapkan gambar tiket. Silakan coba lagi atau simpan tangkapan layar QR Code.', confirmButtonColor: '#8C3B2B' });
            } else {
                alert('Gagal menyiapkan gambar tiket. Silakan coba lagi.');
            }
        };
        qrImg.src = svgUrl;
    } catch (e) {
        if (btn) btn.disabled = false;
        if (label) label.innerText = 'Unduh Tiket Digital (Gambar)';
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: 'Gagal Mengunduh', text: 'Terjadi kesalahan saat menyiapkan gambar tiket.', confirmButtonColor: '#8C3B2B' });
        } else {
            alert('Terjadi kesalahan saat menyiapkan gambar tiket.');
        }
    }
}

function roundRect(ctx, x, y, width, height, radius, fill, stroke) {
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.lineTo(x + width - radius, y);
    ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
    ctx.lineTo(x + width, y + height - radius);
    ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
    ctx.lineTo(x + radius, y + height);
    ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
    ctx.lineTo(x, y + radius);
    ctx.quadraticCurveTo(x, y, x + radius, y);
    ctx.closePath();
    if (fill) ctx.fill();
    if (stroke) ctx.stroke();
}

function roundRectTop(ctx, x, y, width, height, radius) {
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.lineTo(x + width - radius, y);
    ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
    ctx.lineTo(x + width, y + height);
    ctx.lineTo(x, y + height);
    ctx.lineTo(x, y + radius);
    ctx.quadraticCurveTo(x, y, x + radius, y);
    ctx.closePath();
    ctx.fill();
}
</script>

@endsection
