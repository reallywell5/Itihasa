@extends('layouts.user')

@section('title', 'Pemesanan Tiket')

@section('content')

<form id="booking-form" action="{{ route('user.booking.store', $museum->id) }}" method="POST">
@csrf

<section class="py-4 sm:py-8">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b border-neutral-200">
        <div>
            <a href="{{ route('museum.detail', $museum->id) }}"
               class="inline-flex items-center gap-1.5 text-xs text-[#5A5A5A] font-semibold uppercase tracking-wider hover:text-[#1A1A1A] transition duration-200 mb-3">
                <span>←</span>
                <span>Kembali ke Detail Museum</span>
            </a>
            <h1 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A1A1A] tracking-[-0.015em]">
                Pemesanan Tiket <span class="italic">Kunjungan</span>
            </h1>
        </div>

        <p class="text-xs font-medium text-[#B8860B] uppercase tracking-[0.2em]">
            Langkah 1 dari 3
        </p>
    </div>

    {{-- INSTITUTIONAL STEPPER --}}
    <div class="flex justify-center mb-10">
        <div class="flex items-center gap-3 sm:gap-5 w-full max-w-xl">
            <div class="flex flex-col items-center flex-1">
                <div class="w-9 h-9 rounded-md bg-[#8C3B2B] text-white flex items-center justify-center font-semibold text-xs">
                    1
                </div>
                <span class="mt-2 text-[11px] font-semibold uppercase tracking-wider text-[#1A1A1A] text-center">
                    Jadwal &amp; Tiket
                </span>
            </div>

            <div class="flex-1 h-[1px] bg-neutral-300"></div>

            <div class="flex flex-col items-center flex-1">
                <div class="w-9 h-9 rounded-md border border-neutral-300 text-[#5A5A5A] flex items-center justify-center font-semibold text-xs bg-white">
                    2
                </div>
                <span class="mt-2 text-[11px] font-medium uppercase tracking-wider text-[#5A5A5A] text-center">
                    Pembayaran
                </span>
            </div>

            <div class="flex-1 h-[1px] bg-neutral-300"></div>

            <div class="flex flex-col items-center flex-1">
                <div class="w-9 h-9 rounded-md border border-neutral-300 text-[#5A5A5A] flex items-center justify-center font-semibold text-xs bg-white">
                    3
                </div>
                <span class="mt-2 text-[11px] font-medium uppercase tracking-wider text-[#5A5A5A] text-center">
                    E-Tiket QR
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-8 items-start">

        {{-- LEFT COLUMN --}}
        <div class="space-y-6">

            {{-- ERRORS --}}
            @if ($errors->any())
                <div class="p-4 bg-rose-50 text-[#8C3B2B] border border-rose-200 rounded-lg text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-rose-50 text-[#8C3B2B] border border-rose-200 rounded-lg text-xs">
                    {{ session('error') }}
                </div>
            @endif

            {{-- 01. JADWAL (TANGGAL & SESI KUNJUNGAN) --}}
            <div class="bg-white rounded-lg border border-neutral-200 p-6 space-y-6">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-1">01. Jadwal</p>
                    <h2 class="font-serif text-xl font-normal text-[#1A1A1A]">
                        Jadwal Kunjungan
                    </h2>
                </div>

                <div>
                    <label for="visit-date" class="block text-xs font-semibold text-[#1A1A1A] mb-1.5">
                        Tanggal Kunjungan <span class="text-[#8C3B2B]">*</span>
                    </label>
                    <input type="date"
                           name="visit_date"
                           id="visit-date"
                           required
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('visit_date', date('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 rounded-md bg-[#F8F7F4] border border-neutral-200 text-xs sm:text-sm text-[#1A1A1A] focus:bg-white focus:outline-none focus:border-[#8C3B2B] transition">

                    <p id="quota-loading" class="text-xs text-[#5A5A5A] mt-2 hidden">
                        Memeriksa ketersediaan kuota tiket...
                    </p>
                </div>

                <div class="pt-4 border-t border-neutral-200">
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <div>
                            <p class="text-xs font-semibold text-[#1A1A1A]">
                                Pilih Sesi Kunjungan <span class="text-[#8C3B2B]">*</span>
                            </p>
                            <p class="text-xs text-[#5A5A5A] mt-0.5">
                                Pilih sesi kedatangan agar daya tampung ruang pameran tetap nyaman.
                            </p>
                        </div>
                        <span class="text-[10px] uppercase tracking-[0.15em] font-semibold px-2.5 py-1 rounded-md bg-[#F8F7F4] text-[#8C3B2B] border border-neutral-200 shrink-0">
                            Kapasitas Terkelola
                        </span>
                    </div>

                    @php
                        $availableSlots = $museum->getTimeSlots();
                        $defaultSlot = old('time_slot', $availableSlots[0]['time'] ?? '08:30 - 11:00');
                        $colClass = match(count($availableSlots)) {
                            1 => 'sm:grid-cols-1 max-w-sm',
                            2 => 'sm:grid-cols-2',
                            default => 'sm:grid-cols-3',
                        };
                    @endphp

                    <div class="grid grid-cols-1 {{ $colClass }} gap-3">
                        @foreach($availableSlots as $idx => $slot)
                            <label class="relative cursor-pointer border border-neutral-200 bg-[#F8F7F4]/60 rounded-md p-3.5 hover:border-[#8C3B2B] transition flex flex-col justify-between has-[:checked]:border-[#8C3B2B] has-[:checked]:bg-[#F8F7F4] has-[:checked]:ring-1 has-[:checked]:ring-[#8C3B2B]">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-xs font-semibold text-[#1A1A1A]">{{ $slot['label'] }}</span>
                                    <input type="radio" name="time_slot" value="{{ $slot['time'] }}"
                                           class="accent-[#8C3B2B] focus:ring-[#8C3B2B]"
                                           {{ $defaultSlot === $slot['time'] ? 'checked' : '' }} required>
                                </div>
                                <div class="text-xs font-semibold text-[#8C3B2B]">{{ $slot['time'] }} WIB</div>
                                @if(!empty($slot['description']))
                                    <span class="text-[10px] text-[#5A5A5A] mt-1">{{ $slot['description'] }}</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 02. DATA PEMESAN --}}
            <div class="bg-white rounded-lg border border-neutral-200 p-6 space-y-4">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-1">02. Data pemesan</p>
                    <h2 class="font-serif text-xl font-normal text-[#1A1A1A]">
                        Identitas &amp; Kontak Pemesan
                    </h2>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1A1A1A] mb-1.5">
                        Nama Lengkap Penanggung Jawab <span class="text-[#8C3B2B]">*</span>
                    </label>
                    <input type="text"
                           name="nama_penanggung_jawab"
                           value="{{ old('nama_penanggung_jawab', auth()->user()->name) }}"
                           required
                           placeholder="Contoh: Budi Santoso"
                           class="w-full px-3.5 py-2.5 rounded-md bg-[#F8F7F4] border border-neutral-200 text-xs sm:text-sm text-[#1A1A1A] focus:bg-white focus:outline-none focus:border-[#8C3B2B] transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#1A1A1A] mb-1.5">
                            Jumlah Orang (Pax) <span class="text-[#8C3B2B]">*</span>
                        </label>
                        <input type="number"
                               name="jumlah_anggota"
                               id="jumlah_anggota"
                               value="{{ old('jumlah_anggota', 1) }}"
                               min="1"
                               required
                               placeholder="Total pengunjung"
                               class="w-full px-3.5 py-2.5 rounded-md bg-[#F8F7F4] border border-neutral-200 text-xs sm:text-sm text-[#1A1A1A] focus:bg-white focus:outline-none focus:border-[#8C3B2B] transition">
                        <p class="text-[11px] text-[#5A5A5A] mt-1">
                            Harus sesuai dengan jumlah total tiket yang dipilih.
                        </p>
                        <p id="pax-mismatch-error" class="text-[11px] font-semibold text-red-600 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#1A1A1A] mb-1.5">
                            Kota Asal <span class="text-[#8C3B2B]">*</span>
                        </label>
                        <input type="text"
                               name="kota_asal"
                               value="{{ old('kota_asal') }}"
                               required
                               placeholder="Contoh: Bandung"
                               class="w-full px-3.5 py-2.5 rounded-md bg-[#F8F7F4] border border-neutral-200 text-xs sm:text-sm text-[#1A1A1A] focus:bg-white focus:outline-none focus:border-[#8C3B2B] transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1A1A1A] mb-1.5">
                        Nomor WhatsApp / HP <span class="text-[#8C3B2B]">*</span>
                    </label>
                    <input type="tel"
                           name="no_hp"
                           id="no_hp"
                           value="{{ old('no_hp') }}"
                           required
                           placeholder="08xxxxxxxxxx (10-13 digit)"
                           class="w-full px-3.5 py-2.5 rounded-md bg-[#F8F7F4] border border-neutral-200 text-xs sm:text-sm text-[#1A1A1A] focus:bg-white focus:outline-none focus:border-[#8C3B2B] transition">
                    <p id="no-hp-error" class="text-[11px] font-semibold text-red-600 mt-1 hidden"></p>
                </div>
            </div>

            {{-- MANIFEST GROUP SECTION (AUTO SHOWN WHEN >= 6) --}}
            <div id="manifest-section" class="bg-white rounded-lg border border-neutral-200 p-6 hidden">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="font-serif text-xl font-normal text-[#1A1A1A]">
                        Manifes Rombongan
                    </h2>
                    <span id="manifest-count" class="text-xs font-semibold text-[#8C3B2B]"></span>
                </div>

                <p class="text-[#5A5A5A] text-xs mb-4">
                    Pemesanan untuk 6 orang atau lebih wajib mencantumkan nama seluruh anggota rombongan.
                </p>

                <div id="manifest-inputs" class="space-y-2.5"></div>
            </div>

            {{-- 03. PENGIRIMAN E-TIKET DIGITAL --}}
            <div class="bg-white rounded-lg border border-neutral-200 p-6">
                <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-1">03. Pengiriman E-Tiket Digital</p>
                <h2 class="font-serif text-lg font-normal text-[#1A1A1A] mb-1">
                    Pengiriman E-Tiket Digital
                </h2>
                <p class="text-[#5A5A5A] text-xs mb-3">
                    E-Tiket dan kode QR terenkripsi akan dikirimkan serta disimpan ke akun email Anda:
                </p>
                <div class="w-full px-3.5 py-2.5 rounded-md border border-neutral-200 text-xs bg-[#F8F7F4] text-[#1A1A1A] font-medium">
                    {{ auth()->user()->email }}
                </div>
            </div>

            {{-- 04. TIKET (KATEGORI TIKET MASUK) --}}
            <div class="bg-white rounded-lg border border-neutral-200 p-6">
                <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-1">04. Tiket</p>
                <h2 class="font-serif text-xl font-normal text-[#1A1A1A] mb-1">
                    Pilih Kategori Tiket
                </h2>
                <p class="text-[#5A5A5A] text-xs mb-5">
                    Sesuaikan jumlah tiket dengan kuota yang tersedia pada tanggal kunjungan.
                </p>

                <div class="divide-y divide-neutral-200">
                    @foreach($museum->tickets as $ticket)
                        <div class="flex items-center justify-between py-4" id="ticket-row-{{ $ticket->id }}">
                            <div>
                                <h3 class="font-serif font-medium text-base text-[#1A1A1A]">{{ $ticket->ticket_name }}</h3>
                                <p class="text-xs font-semibold text-[#5A5A5A] mt-0.5">
                                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                </p>
                                <p class="text-[11px] font-medium text-[#8C3B2B] mt-1"
                                   id="ticket-{{ $ticket->id }}-quota">
                                    Kuota: {{ $ticket->slot }} pax/hari
                                </p>
                            </div>

                            <input type="hidden"
                                   name="ticket_{{ $ticket->id }}"
                                   id="ticket-{{ $ticket->id }}-input"
                                   value="0"
                                   data-slot="{{ $ticket->slot }}">

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        onclick="changeQty({{ $ticket->id }}, -1)"
                                        class="w-8 h-8 rounded-md border border-neutral-300 bg-[#F8F7F4] text-[#1A1A1A] font-semibold text-sm hover:border-[#1A1A1A] transition flex items-center justify-center">
                                    −
                                </button>

                                <span id="ticket-{{ $ticket->id }}-qty"
                                      class="text-sm font-semibold w-7 text-center text-[#1A1A1A]">
                                    0
                                </span>

                                <button type="button"
                                        id="ticket-{{ $ticket->id }}-plus"
                                        onclick="changeQty({{ $ticket->id }}, 1)"
                                        class="w-8 h-8 rounded-md border border-neutral-300 bg-[#F8F7F4] text-[#1A1A1A] font-semibold text-sm hover:border-[#1A1A1A] transition flex items-center justify-center">
                                    +
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="ticket-mismatch-banner" class="hidden mt-3 p-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs font-semibold"></div>
            </div>

        </div>

        {{-- RIGHT SIDEBAR SUMMARY --}}
        <div>
            <div class="sticky top-28 bg-white rounded-lg border border-neutral-200 p-6 shadow-[0_2px_12px_rgba(0,0,0,0.03)]">
                <p class="text-[10px] uppercase tracking-[0.2em] text-[#8C3B2B] font-semibold mb-1">Ringkasan</p>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A] mb-5 pb-4 border-b border-neutral-200">
                    Detail Pesanan
                </h2>

                <div class="space-y-4">
                    <div>
                        <h3 class="font-serif font-medium text-lg text-[#1A1A1A]">
                            {{ $museum->name }}
                        </h3>
                        <div class="mt-2 space-y-1 text-xs text-[#5A5A5A]">
                            <p id="summary-date">Tanggal: -</p>
                            <p id="summary-session">Sesi: {{ $defaultSlot }} WIB</p>
                            <p id="summary-ticket-count">Jumlah tiket: 0</p>
                        </div>
                    </div>

                    <div id="ticket-summary" class="border-t border-neutral-200 pt-3 space-y-2 text-xs"></div>

                    {{-- KODE PROMO --}}
                    <div class="border-t border-neutral-200 pt-4">
                        <label class="text-[11px] font-semibold text-[#1A1A1A] mb-2 flex items-center justify-between">
                            <span>Kupon Promo / Diskon</span>
                            <span id="promo-applied-badge" class="hidden text-[10px] text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                                ✓ Kupon Aktif
                            </span>
                        </label>
                        <div class="flex gap-1.5">
                            <input type="text"
                                   name="promo_code"
                                   id="promo-code-input"
                                   placeholder="KODE PROMO"
                                   class="flex-1 uppercase font-semibold px-3 py-2 rounded-md bg-[#F8F7F4] border border-neutral-200 text-xs focus:bg-white focus:outline-none focus:border-[#8C3B2B]">
                            <button type="button"
                                    id="btn-apply-promo"
                                    onclick="applyPromo()"
                                    class="px-3.5 py-2 rounded-md bg-[#1A1A1A] hover:bg-[#8C3B2B] text-white text-xs font-medium transition duration-300">
                                Pakai
                            </button>
                        </div>
                        <p id="promo-msg" class="text-[11px] mt-1.5 hidden"></p>
                    </div>

                    {{-- RINCIAN HARGA --}}
                    <div class="border-t border-neutral-200 pt-3 space-y-2 text-xs text-[#5A5A5A]">
                        <div class="flex justify-between">
                            <span>Subtotal Tiket</span>
                            <span id="summary-subtotal" class="font-semibold text-[#1A1A1A]">Rp 0</span>
                        </div>
                        <div id="discount-row" class="flex justify-between text-emerald-700 font-semibold hidden">
                            <span id="discount-label">Diskon Promo</span>
                            <span id="discount-amount">- Rp 0</span>
                        </div>
                    </div>

                    <div class="border-t border-neutral-200 pt-4 flex justify-between items-baseline">
                        <span class="font-semibold text-sm text-[#1A1A1A]">
                            Total bayar
                        </span>
                        <span id="total-price" class="font-sans text-2xl font-semibold text-[#8C3B2B]">
                            Rp 0
                        </span>
                    </div>
                </div>

                {{-- BLACKOUT NOTICE --}}
                <div id="blackout-notice" class="hidden mt-4 p-3.5 bg-rose-50 border border-rose-200 rounded-md text-[#8C3B2B] text-xs font-medium">
                    Museum tutup pada tanggal yang dipilih. Silakan pilih tanggal lain.
                </div>

                <button type="submit"
                        id="btn-submit-booking"
                        class="mt-6 w-full py-3.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white font-medium text-sm tracking-wide transition duration-300 disabled:opacity-40 disabled:cursor-not-allowed shadow-sm">
                    Lanjut ke pembayaran
                </button>
            </div>
        </div>

    </div>

</section>

</form>

<script>
const quotaUrl = "{{ route('user.booking.quota', $museum->id) }}";
const checkPromoUrl = "{{ route('user.booking.check-promo', $museum->id) }}";
const csrfToken = "{{ csrf_token() }}";

let remainingQuota = {};
let currentSubtotal = 0;
let currentTotalQty = 0;
let appliedDiscount = 0;
let appliedPromoCode = '';
let isBookingConfirmed = false;

function changeQty(ticketId, change) {
    let input = document.getElementById('ticket-' + ticketId + '-input');
    let qtyText = document.getElementById('ticket-' + ticketId + '-qty');

    let current = parseInt(input.value);
    let updated = current + change;

    if (updated < 0) updated = 0;

    if (change > 0 && remainingQuota[ticketId] !== undefined && updated > remainingQuota[ticketId]) {
        alert('Sisa kuota tiket ini cuma ' + remainingQuota[ticketId] + ' untuk tanggal yang dipilih.');
        return;
    }

    input.value = updated;
    qtyText.innerText = updated;

    updateTotal();
}

function updateTotal() {
    let total = 0;
    let totalQty = 0;
    let summaryHtml = '';

    @foreach($museum->tickets as $ticket)
        let qty{{ $ticket->id }} = parseInt(
            document.getElementById('ticket-{{ $ticket->id }}-input').value
        );

        if (qty{{ $ticket->id }} > 0) {
            totalQty += qty{{ $ticket->id }};
            let subtotal = qty{{ $ticket->id }} * {{ $ticket->price }};
            total += subtotal;

            summaryHtml += `
                <div class="flex justify-between items-center py-2 border-b border-neutral-200/70">
                    <div>
                        <p class="font-semibold text-[#1A1A1A]">
                            {{ $ticket->ticket_name }} x ${qty{{ $ticket->id }}}
                        </p>
                        <p class="text-[11px] text-[#5A5A5A]">
                            Rp {{ number_format($ticket->price, 0, ',', '.') }} / tiket
                        </p>
                    </div>
                    <span class="font-semibold text-[#1A1A1A]">
                        Rp ${subtotal.toLocaleString('id-ID')}
                    </span>
                </div>
            `;
        }
    @endforeach

    currentSubtotal = total;
    currentTotalQty = totalQty;
    validateTicketMatch();

    const ticketCountEl = document.getElementById('summary-ticket-count');
    if (ticketCountEl) {
        ticketCountEl.innerText = 'Jumlah tiket: ' + totalQty;
    }

    document.getElementById('ticket-summary').innerHTML =
        summaryHtml || `
            <div class="py-3 text-center text-[#5A5A5A]">
                Belum ada tiket dipilih
            </div>
        `;

    document.getElementById('summary-subtotal').innerText =
        'Rp ' + currentSubtotal.toLocaleString('id-ID');

    if (appliedDiscount > 0 && appliedPromoCode) {
        recalculatePromo();
    } else {
        renderFinalPrice();
    }
}

function renderFinalPrice() {
    let finalPrice = Math.max(0, currentSubtotal - appliedDiscount);
    document.getElementById('total-price').innerText =
        'Rp ' + finalPrice.toLocaleString('id-ID');

    let discountRow = document.getElementById('discount-row');
    let discountAmount = document.getElementById('discount-amount');
    let promoBadge = document.getElementById('promo-applied-badge');

    if (appliedDiscount > 0) {
        discountRow.classList.remove('hidden');
        discountAmount.innerText = '- Rp ' + appliedDiscount.toLocaleString('id-ID');
        promoBadge.classList.remove('hidden');
    } else {
        discountRow.classList.add('hidden');
        promoBadge.classList.add('hidden');
    }
}

async function applyPromo() {
    const promoInput = document.getElementById('promo-code-input');
    const promoCode = promoInput.value.trim().toUpperCase();
    const promoMsg = document.getElementById('promo-msg');
    const visitDate = document.getElementById('visit-date').value;

    if (!promoCode) {
        promoMsg.className = 'text-[11px] mt-1.5 text-amber-700 block';
        promoMsg.innerText = 'Masukkan kode promo terlebih dahulu.';
        return;
    }

    if (currentSubtotal <= 0) {
        promoMsg.className = 'text-[11px] mt-1.5 text-amber-700 block';
        promoMsg.innerText = 'Pilih minimal 1 tiket sebelum menerapkan kupon.';
        return;
    }

    promoMsg.className = 'text-[11px] mt-1.5 text-[#5A5A5A] block';
    promoMsg.innerText = 'Memeriksa kupon promo...';

    try {
        const res = await fetch(checkPromoUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                promo_code: promoCode,
                total_price: currentSubtotal,
                visit_date: visitDate,
            }),
        });

        const data = await res.json();

        if (res.ok && data.valid) {
            appliedDiscount = data.discount;
            appliedPromoCode = data.code;
            promoMsg.className = 'text-[11px] mt-1.5 text-emerald-700 font-semibold block';
            promoMsg.innerText = '✓ ' + data.message + ' (Hemat Rp ' + data.discount.toLocaleString('id-ID') + ')';
            renderFinalPrice();
        } else {
            appliedDiscount = 0;
            appliedPromoCode = '';
            promoMsg.className = 'text-[11px] mt-1.5 text-[#8C3B2B] block';
            promoMsg.innerText = data.message || 'Kupon tidak dapat digunakan.';
            renderFinalPrice();
        }
    } catch (err) {
        console.error(err);
        promoMsg.className = 'text-[11px] mt-1.5 text-[#8C3B2B] block';
        promoMsg.innerText = 'Terjadi kesalahan saat memeriksa kode promo.';
    }
}

async function recalculatePromo() {
    if (!appliedPromoCode) return;
    const visitDate = document.getElementById('visit-date').value;

    try {
        const res = await fetch(checkPromoUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                promo_code: appliedPromoCode,
                total_price: currentSubtotal,
                visit_date: visitDate,
            }),
        });

        const data = await res.json();
        if (res.ok && data.valid) {
            appliedDiscount = data.discount;
        } else {
            appliedDiscount = 0;
        }
        renderFinalPrice();
    } catch (err) {
        renderFinalPrice();
    }
}

async function fetchQuota(visitDate) {
    const loadingEl = document.getElementById('quota-loading');
    const blackoutNotice = document.getElementById('blackout-notice');
    const submitBtn = document.getElementById('btn-submit-booking');

    loadingEl.classList.remove('hidden');

    try {
        const res = await fetch(quotaUrl + '?visit_date=' + visitDate, {
            headers: { 'Accept': 'application/json' }
        });

        if (!res.ok) throw new Error('Gagal mengambil data kuota');

        const data = await res.json();
        let isMuseumClosed = false;
        let closedNotes = '';

        Object.keys(data).forEach(function (ticketId) {
            const info = data[ticketId];
            remainingQuota[ticketId] = info.sisa;

            if (info.is_closed) {
                isMuseumClosed = true;
                if (info.notes) closedNotes = info.notes;
            }

            const quotaLabel = document.getElementById('ticket-' + ticketId + '-quota');
            const plusBtn = document.getElementById('ticket-' + ticketId + '-plus');
            const qtyInput = document.getElementById('ticket-' + ticketId + '-input');
            const qtyText = document.getElementById('ticket-' + ticketId + '-qty');

            if (info.sisa <= 0 || info.is_closed) {
                quotaLabel.innerText = info.is_closed ? 'Tutup pada tanggal ini' : 'Kuota habis untuk tanggal ini';
                quotaLabel.classList.add('text-[#8C3B2B]');
                quotaLabel.classList.remove('text-[#B8860B]');
                plusBtn.disabled = true;
                plusBtn.classList.add('opacity-40', 'cursor-not-allowed');

                qtyInput.value = 0;
                qtyText.innerText = 0;
            } else {
                quotaLabel.innerText = 'Sisa kuota: ' + info.sisa + ' / ' + info.slot + ' pax';
                quotaLabel.classList.remove('text-[#8C3B2B]');
                quotaLabel.classList.add('text-[#B8860B]');
                plusBtn.disabled = false;
                plusBtn.classList.remove('opacity-40', 'cursor-not-allowed');

                if (parseInt(qtyInput.value) > info.sisa) {
                    qtyInput.value = info.sisa;
                    qtyText.innerText = info.sisa;
                }
            }
        });

        if (isMuseumClosed) {
            blackoutNotice.innerHTML = 'Museum tutup pada tanggal yang dipilih.' + (closedNotes ? ' (' + closedNotes + ')' : '') + ' Silakan pilih tanggal kunjungan lain.';
            blackoutNotice.classList.remove('hidden');
            submitBtn.disabled = true;
        } else {
            blackoutNotice.classList.add('hidden');
            submitBtn.disabled = false;
        }

        updateTotal();
    } catch (err) {
        console.error(err);
    } finally {
        loadingEl.classList.add('hidden');
    }
}

function validateWhatsappNumber(forceShow = false) {
    const input = document.getElementById('no_hp');
    const errorEl = document.getElementById('no-hp-error');
    const raw = (input.value || '').trim();

    if (!raw && !forceShow) {
        errorEl.classList.add('hidden');
        input.classList.remove('border-red-500', 'ring-1', 'ring-red-400');
        return true;
    }

    if (!/^\+?[0-9]+$/.test(raw)) {
        errorEl.innerText = 'Nomor WhatsApp hanya boleh berisi angka (boleh diawali +).';
        errorEl.classList.remove('hidden');
        input.classList.add('border-red-500', 'ring-1', 'ring-red-400');
        return false;
    }

    const digits = raw.replace(/\D/g, '');
    let msg = '';

    if (raw.startsWith('0')) {
        if (digits.length < 10) {
            msg = `Nomor WhatsApp terlalu pendek (${digits.length} digit). Umumnya berjumlah 10–13 digit.`;
        } else if (digits.length > 13) {
            msg = `Nomor WhatsApp kelebihan digit (${digits.length} digit). Maksimal 13 digit untuk awalan 08xx.`;
        }
    } else if (raw.startsWith('62') || raw.startsWith('+62')) {
        if (digits.length < 11) {
            msg = `Nomor WhatsApp terlalu pendek (${digits.length} digit). Umumnya 11–14 digit untuk kode +62.`;
        } else if (digits.length > 14) {
            msg = `Nomor WhatsApp kelebihan digit (${digits.length} digit). Maksimal 14 digit untuk kode +62.`;
        }
    } else {
        if (digits.length < 10 || digits.length > 13) {
            msg = `Jumlah nomor WhatsApp tidak sesuai (${digits.length} digit). Umumnya 10–13 digit.`;
        }
    }

    if (msg) {
        errorEl.innerText = msg;
        errorEl.classList.remove('hidden');
        input.classList.add('border-red-500', 'ring-1', 'ring-red-400');
        return false;
    }

    errorEl.classList.add('hidden');
    input.classList.remove('border-red-500', 'ring-1', 'ring-red-400');
    return true;
}

function validateTicketMatch(forceShow = false) {
    const paxInput = document.getElementById('jumlah_anggota');
    const paxError = document.getElementById('pax-mismatch-error');
    const ticketBanner = document.getElementById('ticket-mismatch-banner');
    const manualPax = parseInt(paxInput.value, 10) || 0;

    if (currentTotalQty === 0 && !forceShow) {
        paxError.classList.add('hidden');
        ticketBanner.classList.add('hidden');
        paxInput.classList.remove('border-red-500', 'ring-1', 'ring-red-400');
        return true;
    }

    if (manualPax !== currentTotalQty) {
        const msg = `⚠️ Jumlah tiket yang diinput (${manualPax}) tidak sesuai dengan jumlah tiket yang dipilih (${currentTotalQty}).`;
        paxError.innerText = msg;
        paxError.classList.remove('hidden');
        ticketBanner.innerText = msg;
        ticketBanner.classList.remove('hidden');
        paxInput.classList.add('border-red-500', 'ring-1', 'ring-red-400');
        return false;
    }

    paxError.classList.add('hidden');
    ticketBanner.classList.add('hidden');
    paxInput.classList.remove('border-red-500', 'ring-1', 'ring-red-400');
    return true;
}

document.getElementById('no_hp').addEventListener('input', () => validateWhatsappNumber(false));
document.getElementById('no_hp').addEventListener('blur', () => validateWhatsappNumber(true));
document.getElementById('jumlah_anggota').addEventListener('input', () => validateTicketMatch(false));
document.getElementById('jumlah_anggota').addEventListener('change', () => validateTicketMatch(false));

document.getElementById('booking-form').addEventListener('submit', function (e) {
    if (isBookingConfirmed) {
        return;
    }

    e.preventDefault();

    const isWaValid = validateWhatsappNumber(true);
    if (!isWaValid) {
        document.getElementById('no_hp').scrollIntoView({ behavior: 'smooth', block: 'center' });
        const errMsg = document.getElementById('no-hp-error').innerText || 'Nomor WhatsApp tidak sesuai.';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Nomor WhatsApp Tidak Sesuai',
                text: errMsg,
                confirmButtonColor: '#102A43',
            });
        } else {
            alert(errMsg);
        }
        return;
    }

    if (currentTotalQty <= 0) {
        document.getElementById('ticket-mismatch-banner').innerText = '⚠️ Pilih minimal 1 tiket pada kategori tiket terlebih dahulu.';
        document.getElementById('ticket-mismatch-banner').classList.remove('hidden');
        document.getElementById('ticket-mismatch-banner').scrollIntoView({ behavior: 'smooth', block: 'center' });
        const errMsg = 'Silakan pilih minimal 1 tiket sebelum melanjutkan ke pembayaran.';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Tiket Belum Dipilih',
                text: errMsg,
                confirmButtonColor: '#102A43',
            });
        } else {
            alert(errMsg);
        }
        return;
    }

    const isPaxValid = validateTicketMatch(true);
    if (!isPaxValid) {
        document.getElementById('jumlah_anggota').scrollIntoView({ behavior: 'smooth', block: 'center' });
        const errMsg = document.getElementById('pax-mismatch-error').innerText || 'Jumlah tiket tidak sesuai.';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Jumlah Tiket Tidak Sesuai',
                text: errMsg,
                confirmButtonColor: '#102A43',
            });
        } else {
            alert(errMsg);
        }
        return;
    }

    const form = this;
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi Kategori Usia Tiket',
            html: `
                <div class="text-left text-xs sm:text-sm space-y-2.5 leading-relaxed text-slate-700">
                    <p>Pastikan tiket yang Anda pesan <strong>sudah sesuai dengan kategori usia pengunjung yang sebenarnya</strong> (Dewasa, Pelajar/Mahasiswa, atau Anak-anak).</p>
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 font-semibold">
                        ⚠️ Peringatan: Jika tidak sesuai dengan kategori usia sebenarnya saat verifikasi di loket museum, pengunjung akan dikenai <strong>denda 2x lipat</strong>.
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Ya, Sudah Sesuai & Lanjut Bayar',
            cancelButtonText: 'Periksa Kembali',
            confirmButtonColor: '#102A43',
            cancelButtonColor: '#94a3b8',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                isBookingConfirmed = true;
                form.submit();
            }
        });
    } else {
        if (confirm("Peringatan: Pastikan tiket sudah sesuai kategori usia sebenarnya. Ketidaksesuaian saat verifikasi di loket akan dikenai denda 2x lipat.\n\nLanjutkan ke pembayaran?")) {
            isBookingConfirmed = true;
            form.submit();
        }
    }
});

const initialVisitDate = document.getElementById('visit-date').value;
if (initialVisitDate) {
    document.getElementById('summary-date').innerText = 'Tanggal: ' + initialVisitDate;
    fetchQuota(initialVisitDate);
}

document.getElementById('visit-date').addEventListener('change', function () {
    document.getElementById('summary-date').innerText =
        'Tanggal: ' + this.value;

    if (this.value) {
        fetchQuota(this.value);
    }
});

document.querySelectorAll('input[name="time_slot"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        const sessionEl = document.getElementById('summary-session');
        if (sessionEl && this.checked) {
            sessionEl.innerText = 'Sesi: ' + this.value + ' WIB';
        }
    });
});

let manifestValues = @json(old('manifest', []));

function renderManifestInputs(count) {
    const section = document.getElementById('manifest-section');
    const container = document.getElementById('manifest-inputs');
    const countLabel = document.getElementById('manifest-count');

    if (count < 6) {
        section.classList.add('hidden');
        container.innerHTML = '';
        return;
    }

    section.classList.remove('hidden');
    countLabel.innerText = count + ' nama dibutuhkan';

    let html = '';
    for (let i = 0; i < count; i++) {
        const savedValue = manifestValues[i] || '';
        html += `
            <input type="text"
                   name="manifest[]"
                   value="${savedValue}"
                   required
                   maxlength="255"
                   placeholder="Nama anggota ke-${i + 1}"
                   oninput="manifestValues[${i}] = this.value"
                   class="w-full px-3.5 py-2.5 rounded-sm bg-[#F8F7F4] border border-neutral-200 text-xs sm:text-sm text-[#1A1A1A] focus:bg-white focus:outline-none focus:border-[#B8860B] transition">
        `;
    }

    container.innerHTML = html;
}

document.getElementById('jumlah_anggota').addEventListener('input', function () {
    const count = parseInt(this.value) || 0;
    renderManifestInputs(count);
});

const initialJumlah = parseInt(document.getElementById('jumlah_anggota').value) || 0;
if (initialJumlah >= 6) {
    renderManifestInputs(initialJumlah);
}

updateTotal();
</script>

@endsection
