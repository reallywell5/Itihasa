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

    <div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-8 items-start">

        {{-- LEFT COLUMN: QR / USED STAMP / REVIEW --}}
        <div class="bg-white rounded-lg border border-neutral-200 p-6 sm:p-7 text-center shadow-[0_2px_12px_rgba(0,0,0,0.03)]">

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
                <div id="qr-wrapper" class="w-60 h-60 mx-auto bg-white rounded-lg border border-neutral-200 flex items-center justify-center p-3 mb-3">
                    {!! QrCode::size(210)->generate($transaction->invoice_code) !!}
                </div>

                {{-- PERINGATAN QR CODE SEKALI PAKAI --}}
                <div class="mb-4 px-3 py-2 rounded-md bg-amber-50 border border-amber-200 text-amber-900 text-[11px] font-medium flex items-center justify-center gap-1.5">
                    <span>⚠️</span>
                    <span>Peringatan: QR Code ini hanya bisa dipakai satu kali (1x).</span>
                </div>

                <p class="text-[10px] text-[#5A5A5A] font-semibold uppercase tracking-widest mb-1">
                    Kode Invoice Tiket
                </p>

                <h2 class="text-base sm:text-lg font-bold font-mono text-[#1A1A1A]">
                    {{ $transaction->invoice_code }}
                </h2>

                <div class="mt-2.5 inline-flex px-3 py-1 rounded-md bg-[#F8F7F4] border border-neutral-200 text-[#8C3B2B] font-semibold text-xs">
                    {{ $transaction->booking->museum->name }}
                </div>

                @if ($transaction->booking->is_rombongan)
                    <div class="mt-2 block">
                        <span class="inline-flex px-2.5 py-0.5 rounded-md bg-[#F8F7F4] border border-neutral-200 text-[#1A1A1A] font-semibold text-[11px]">
                            Rombongan · {{ $transaction->booking->jumlah_anggota }} orang
                        </span>
                    </div>
                @endif

                <div class="mt-6 space-y-2.5">
                    <button type="button"
                            id="btn-download-eticket"
                            onclick="downloadEticketImage()"
                            class="w-full inline-flex items-center justify-center gap-2 bg-[#8C3B2B] hover:bg-[#732F21] text-white px-4 py-3 rounded-md transition duration-300 font-medium text-sm tracking-wide cursor-pointer shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-4-4m4 4l4-4"/>
                        </svg>
                        <span id="btn-download-label">Unduh Tiket Digital (Gambar)</span>
                    </button>

                    <a href="{{ route('user.ticket.download', $transaction->id) }}"
                       class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 rounded-md border border-neutral-300 bg-[#F8F7F4] text-[#1A1A1A] hover:bg-neutral-100 transition duration-300 font-medium text-xs tracking-wide">
                        <span>Versi Cetak / Dokumen Tiket</span>
                    </a>

                    <p class="text-[11px] text-[#5A5A5A] leading-relaxed">
                        Simpan gambar tiket di perangkat Anda untuk pemindaian luring di pintu masuk.
                    </p>
                </div>
            @endif

        </div>

        {{-- RIGHT COLUMN: DETAIL KUNJUNGAN --}}
        <div class="space-y-6">

            <div class="bg-white rounded-lg border border-neutral-200 p-6 sm:p-8">
                <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-1">Detail</p>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A] mb-5 pb-3 border-b border-neutral-200">
                    Informasi Tiket &amp; Kunjungan
                </h2>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between items-center py-1.5 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Nama Pemesan</span>
                        <span class="font-semibold text-[#1A1A1A]">{{ $transaction->booking->user->name }}</span>
                    </div>

                    <div class="flex justify-between items-center py-1.5 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Museum Tujuan</span>
                        <span class="font-semibold text-[#1A1A1A]">{{ $transaction->booking->museum->name }}</span>
                    </div>

                    <div class="flex justify-between items-center py-1.5 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Tanggal Kunjungan</span>
                        <span class="font-semibold text-[#1A1A1A]">
                            {{ $transaction->booking->visit_date ? \Carbon\Carbon::parse($transaction->booking->visit_date)->translatedFormat('d F Y') : '-' }}
                        </span>
                    </div>

                    <div class="py-2 border-b border-neutral-100 space-y-2">
                        <p class="text-[10px] uppercase tracking-wider font-semibold text-[#8C3B2B]">Rincian Varian Tiket</p>
                        <div class="bg-[#F8F7F4] p-3.5 rounded-md border border-neutral-200 space-y-1.5 text-xs">
                            @foreach($transaction->booking->ticket_items ?? [] as $item)
                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-[#1A1A1A]">{{ $item['ticket_name'] ?? 'Tiket' }} x{{ $item['qty'] ?? 1 }}</span>
                                    <span class="font-semibold text-[#1A1A1A]">
                                        @if(($item['subtotal'] ?? 0) > 0)
                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                        @else
                                            {{ $item['qty'] ?? 1 }} Tiket
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($transaction->booking->is_rombongan && !empty($transaction->booking->manifest))
                        <div class="py-2 border-b border-neutral-100 space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] uppercase tracking-wider font-semibold text-[#8C3B2B]">Manifes Peserta Rombongan</span>
                                <span class="text-[11px] font-semibold text-[#5A5A5A]">{{ count($transaction->booking->manifest) }} orang</span>
                            </div>
                            <div class="bg-[#F8F7F4] p-3.5 rounded-md border border-neutral-200 max-h-44 overflow-y-auto text-xs">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                    @foreach ($transaction->booking->manifest as $index => $nama)
                                        <div class="flex items-center gap-1.5 text-[#1A1A1A]">
                                            <span class="text-[10px] font-semibold text-[#8C3B2B] w-4 shrink-0">{{ $index + 1 }}.</span>
                                            <span class="truncate">{{ $nama }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex justify-between items-center py-1.5 border-b border-neutral-100 text-[#5A5A5A]">
                        <span>Total Pembayaran</span>
                        <span class="font-sans font-semibold text-[#8C3B2B] text-lg">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-1.5">
                        <span class="text-[#5A5A5A]">Status Gerbang</span>
                        @if($isUsed)
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-neutral-100 text-[#5A5A5A] border border-neutral-200">
                                ✓ Sudah Digunakan
                            </span>
                        @elseif($isExpired)
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-rose-50 text-[#8C3B2B] border border-rose-200">
                                ✕ Kedaluwarsa
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                                ● Siap Dipindai
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- PERINGATAN KETIDAKSESUAIAN KATEGORI USIA --}}
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 flex items-start gap-3">
                <span class="text-lg shrink-0">⚠️</span>
                <div class="text-xs text-amber-950 leading-relaxed">
                    <p class="font-bold text-amber-900 mb-0.5">Peringatan Kategori Usia Tiket</p>
                    <p>
                        Pastikan tiket yang Anda beli <strong>sudah sesuai dengan kategori usia pengunjung yang sebenarnya</strong>. Apabila saat pemeriksaan di pintu masuk ditemukan ketidaksesuaian dengan kategori usia sebenarnya, pengunjung akan dikenai <strong>denda 2x lipat</strong>.
                    </p>
                </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('user.profile') }}"
                   class="py-3 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] font-medium text-xs tracking-wide text-center hover:bg-[#F8F7F4] transition duration-300">
                    ← Riwayat Tiket
                </a>

                <a href="{{ route('user.home') }}"
                   class="py-3 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white font-medium text-xs tracking-wide text-center transition duration-300 shadow-sm">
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
    'invoiceCode' => $transaction->invoice_code,
    'visitorName' => $transaction->booking->nama_penanggung_jawab ?? $transaction->booking->user->name,
    'paxLabel' => ($transaction->booking->jumlah_anggota ?? 1) . ' Orang',
    'totalLabel' => 'Rp ' . number_format($transaction->total_amount, 0, ',', '.'),
]) }};

function downloadEticketImage() {
    const btn = document.getElementById('btn-download-eticket');
    const label = document.getElementById('btn-download-label');
    const qrSvg = document.querySelector('#qr-wrapper svg');

    if (!qrSvg) {
        window.location.href = "{{ route('user.ticket.download', $transaction->id) }}";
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
            const width = 800;
            const height = 1080;
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');

            // Background
            ctx.fillStyle = '#FAF7F2';
            ctx.fillRect(0, 0, width, height);

            // Card container
            const cardX = 40;
            const cardY = 40;
            const cardW = width - 80;
            const cardH = height - 80;
            ctx.fillStyle = '#FFFFFF';
            roundRect(ctx, cardX, cardY, cardW, cardH, 32, true, false);
            ctx.strokeStyle = '#EADBC8';
            ctx.lineWidth = 3;
            roundRect(ctx, cardX, cardY, cardW, cardH, 32, false, true);

            // Header navy banner
            ctx.fillStyle = '#102A43';
            roundRectTop(ctx, cardX, cardY, cardW, 150, 32);

            ctx.fillStyle = '#D4AF37';
            ctx.font = 'bold 18px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('E-TIKET RESMI ITIHASA', width / 2, cardY + 52);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 30px sans-serif';
            ctx.fillText(eticketData.museumName, width / 2, cardY + 100);

            ctx.fillStyle = '#CBD5E1';
            ctx.font = '16px sans-serif';
            ctx.fillText('Tanggal Kunjungan: ' + eticketData.visitDate, width / 2, cardY + 130);

            // QR Code Frame
            const qrSize = 310;
            const qrX = (width - qrSize) / 2;
            const qrY = cardY + 185;
            ctx.fillStyle = '#F9F7F2';
            roundRect(ctx, qrX - 24, qrY - 24, qrSize + 48, qrSize + 48, 24, true, false);
            ctx.strokeStyle = '#EADBC8';
            ctx.lineWidth = 2;
            roundRect(ctx, qrX - 24, qrY - 24, qrSize + 48, qrSize + 48, 24, false, true);
            ctx.drawImage(qrImg, qrX, qrY, qrSize, qrSize);

            URL.revokeObjectURL(svgUrl);

            // Invoice code
            ctx.fillStyle = '#64748B';
            ctx.font = 'bold 14px sans-serif';
            ctx.fillText('KODE INVOICE TIKET', width / 2, qrY + qrSize + 58);

            ctx.fillStyle = '#102A43';
            ctx.font = 'bold 28px monospace';
            ctx.fillText(eticketData.invoiceCode, width / 2, qrY + qrSize + 92);

            // One-time QR Warning Box (Kuning)
            const warn1Y = qrY + qrSize + 115;
            ctx.fillStyle = '#FFFBEB';
            roundRect(ctx, cardX + 48, warn1Y, cardW - 96, 48, 12, true, false);
            ctx.strokeStyle = '#FCD34D';
            ctx.lineWidth = 1.5;
            roundRect(ctx, cardX + 48, warn1Y, cardW - 96, 48, 12, false, true);
            ctx.fillStyle = '#92400E';
            ctx.font = 'bold 16px sans-serif';
            ctx.fillText('PERINGATAN: QR Code hanya dapat digunakan 1 kali (1x).', width / 2, warn1Y + 30);

            // Visitor & Ticket Details
            const infoY = warn1Y + 75;
            ctx.textAlign = 'left';
            ctx.fillStyle = '#64748B';
            ctx.font = '16px sans-serif';
            ctx.fillText('Pemesan / Perwakilan', cardX + 52, infoY);
            ctx.textAlign = 'right';
            ctx.fillStyle = '#102A43';
            ctx.font = 'bold 17px sans-serif';
            ctx.fillText(eticketData.visitorName, cardX + cardW - 52, infoY);

            ctx.textAlign = 'left';
            ctx.fillStyle = '#64748B';
            ctx.font = '16px sans-serif';
            ctx.fillText('Jumlah Pengunjung', cardX + 52, infoY + 36);
            ctx.textAlign = 'right';
            ctx.fillStyle = '#102A43';
            ctx.font = 'bold 17px sans-serif';
            ctx.fillText(eticketData.paxLabel, cardX + cardW - 52, infoY + 36);

            ctx.textAlign = 'left';
            ctx.fillStyle = '#64748B';
            ctx.font = '16px sans-serif';
            ctx.fillText('Total Pembayaran', cardX + 52, infoY + 72);
            ctx.textAlign = 'right';
            ctx.fillStyle = '#B88A44';
            ctx.font = 'bold 18px sans-serif';
            ctx.fillText(eticketData.totalLabel, cardX + cardW - 52, infoY + 72);

            // Age Category 2x Fine Warning Box
            const warn2Y = infoY + 102;
            ctx.fillStyle = '#FFFBEB';
            roundRect(ctx, cardX + 48, warn2Y, cardW - 96, 86, 14, true, false);
            ctx.strokeStyle = '#FCD34D';
            ctx.lineWidth = 1.5;
            roundRect(ctx, cardX + 48, warn2Y, cardW - 96, 86, 14, false, true);
            ctx.textAlign = 'center';
            ctx.fillStyle = '#92400E';
            ctx.font = 'bold 15px sans-serif';
            ctx.fillText('PERINGATAN KATEGORI USIA TIKET', width / 2, warn2Y + 28);
            ctx.font = '14px sans-serif';
            ctx.fillText('Pastikan tiket sesuai kategori usia pengunjung yang sebenarnya.', width / 2, warn2Y + 52);
            ctx.font = 'bold 14px sans-serif';
            ctx.fillText('Ketidaksesuaian saat pemeriksaan dikenai DENDA 2X LIPAT.', width / 2, warn2Y + 72);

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
                if (label) label.innerText = 'Unduh Tiket Digital (Gambar)';
            }, 'image/png');
        };
        qrImg.onerror = function () {
            URL.revokeObjectURL(svgUrl);
            window.location.href = "{{ route('user.ticket.download', $transaction->id) }}";
        };
        qrImg.src = svgUrl;
    } catch (e) {
        window.location.href = "{{ route('user.ticket.download', $transaction->id) }}";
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
