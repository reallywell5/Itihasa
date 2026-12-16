@extends('layouts.petugas')

@section('title', 'Pembelian Tiket Offline')

@section('content')
<div class="space-y-4 sm:space-y-5">

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider">
                    Loket Walk-in
                </span>
                <span class="text-xs font-semibold text-slate-500">
                    {{ $museum?->name ?? 'Museum Belum Ditetapkan' }}
                </span>
            </div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-800">
                Pembelian Tiket Offline
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Catat pembelian tiket langsung di loket untuk pengunjung individu maupun rombongan.
            </p>
        </div>

        <div class="sm:text-right shrink-0">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Tanggal Kunjungan</span>
            <span class="text-sm font-bold text-slate-800">
                {{ \Carbon\Carbon::parse($todayDate)->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    {{-- GUARD: PETUGAS TANPA MUSEUM --}}
    @if (! $museum)
        <div class="bg-white rounded-2xl border border-red-200 p-6 sm:p-8 text-center max-w-xl mx-auto shadow-sm">
            <div class="w-12 h-12 mx-auto rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl font-bold mb-3">
                !
            </div>
            <h2 class="text-base sm:text-lg font-bold text-slate-800 mb-1.5">Akun Belum Terhubung ke Museum</h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                Akun petugas Anda belum memiliki penugasan museum (<code class="text-xs bg-slate-100 px-1.5 py-0.5 rounded">museum_id</code> kosong).
                Silakan hubungi Admin Museum atau Super Admin untuk menetapkan lokasi tugas Anda sebelum memproses pembelian tiket offline.
            </p>
            <a href="{{ route('petugas.dashboard') }}"
               class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                ← Kembali ke Dashboard
            </a>
        </div>
    @elseif ($tickets->isEmpty())
        <div class="bg-white rounded-2xl border border-amber-200 p-6 sm:p-8 text-center max-w-xl mx-auto shadow-sm">
            <h2 class="text-base sm:text-lg font-bold text-slate-800 mb-1.5">Tiket Belum Tersedia</h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                <strong>{{ $museum->name }}</strong> belum memiliki kategori tiket yang terdaftar. Hubungi Admin Museum untuk menambahkan data tiket terlebih dahulu.
            </p>
        </div>
    @else
        @php
            $ticketsJs = $tickets->map(fn ($t) => [
                'id' => (int) $t->id,
                'name' => $t->ticket_name,
                'price' => (int) $t->price,
                'slot' => (int) $t->slot,
            ])->values()->all();

            $defaultBookingType = old('booking_type', 'individu');
            $defaultTicketId = (int) old('ticket_id', $tickets->first()->id);
            $defaultQty = max(1, (int) old('quantity', 1));
            $defaultAdultTicketId = (int) old('adult_ticket_id', $adultTicket?->id ?? $tickets->first()->id);
            $defaultChildTicketId = (int) old('child_ticket_id', $childTicket?->id ?? $tickets->first()->id);
            $defaultAdultQty = max(0, (int) old('adult_qty', 1));
            $defaultChildQty = max(0, (int) old('child_qty', 0));
            $defaultJumlahAnggota = $defaultAdultQty + $defaultChildQty;
            $defaultSlot = old('time_slot', $timeSlots[0]['time'] ?? '');
            $defaultPayment = old('payment_method', 'cash');
        @endphp

        {{-- ERRORS --}}
        @if ($errors->any())
            <div class="p-4 bg-red-50 text-red-700 border border-red-200 rounded-2xl text-xs space-y-1">
                <p class="font-bold mb-1">Periksa kembali data pemesanan:</p>
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-red-50 text-red-700 border border-red-200 rounded-2xl text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('petugas.offline-booking.store') }}"
              x-data="{
                  bookingType: @js($defaultBookingType),
                  namaLengkap: @js(old('nama_lengkap', '')),
                  namaRombongan: @js(old('nama_rombongan', '')),
                  paymentMethod: @js($defaultPayment),
                  timeSlot: @js($defaultSlot),
                  tickets: @js($ticketsJs),
                  selectedTicketId: {{ $defaultTicketId }},
                  individuQty: {{ $defaultQty }},
                  adultTicketId: {{ $defaultAdultTicketId }},
                  childTicketId: {{ $defaultChildTicketId }},
                  adultQty: {{ $defaultAdultQty }},
                  childQty: {{ $defaultChildQty }},
                  jumlahAnggota: {{ $defaultJumlahAnggota }},

                  init() {
                      this.syncGroupTotal();
                      this.$watch('adultQty', () => this.syncGroupTotal());
                      this.$watch('childQty', () => this.syncGroupTotal());
                  },
                  getTicket(id) {
                      return this.tickets.find(t => t.id === Number(id)) || this.tickets[0] || { id: 0, name: '-', price: 0 };
                  },
                  changeIndividuQty(delta) {
                      this.individuQty = Math.max(1, Number(this.individuQty || 1) + delta);
                  },
                  changeAdultQty(delta) {
                      this.adultQty = Math.max(0, Number(this.adultQty || 0) + delta);
                      this.syncGroupTotal();
                  },
                  changeChildQty(delta) {
                      this.childQty = Math.max(0, Number(this.childQty || 0) + delta);
                      this.syncGroupTotal();
                  },
                  syncGroupTotal() {
                      const a = Math.max(0, parseInt(this.adultQty, 10) || 0);
                      const c = Math.max(0, parseInt(this.childQty, 10) || 0);
                      this.jumlahAnggota = a + c;
                  },
                  get totalTickets() {
                      if (this.bookingType === 'individu') {
                          return Math.max(0, parseInt(this.individuQty, 10) || 0);
                      }
                      return (parseInt(this.adultQty, 10) || 0) + (parseInt(this.childQty, 10) || 0);
                  },
                  get summaryLines() {
                      if (this.bookingType === 'individu') {
                          const t = this.getTicket(this.selectedTicketId);
                          const q = parseInt(this.individuQty, 10) || 0;
                          return q > 0 ? [{ name: t.name, qty: q, price: t.price, subtotal: q * t.price }] : [];
                      }
                      const lines = [];
                      const a = parseInt(this.adultQty, 10) || 0;
                      const c = parseInt(this.childQty, 10) || 0;
                      if (a > 0) {
                          const at = this.getTicket(this.adultTicketId);
                          lines.push({ name: 'Dewasa (' + at.name + ')', qty: a, price: at.price, subtotal: a * at.price });
                      }
                      if (c > 0) {
                          const ct = this.getTicket(this.childTicketId);
                          lines.push({ name: 'Anak-anak (' + ct.name + ')', qty: c, price: ct.price, subtotal: c * ct.price });
                      }
                      return lines;
                  },
                  get totalPrice() {
                      return this.summaryLines.reduce((sum, item) => sum + item.subtotal, 0);
                  },
                  formatRp(val) {
                      return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
                  }
              }">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-5 items-start">

                {{-- KOLOM KIRI --}}
                <div class="space-y-4">

                    {{-- 01. JENIS PEMESANAN --}}
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 mb-1">01. Jenis Pemesanan</p>
                        <h2 class="text-sm sm:text-base font-bold text-slate-800 mb-1">
                            Pilih Mode Pembelian Loket
                        </h2>
                        <p class="text-xs text-slate-400 mb-4">
                            Tentukan apakah pengunjung datang secara perorangan (individu) atau rombongan sekolah/instansi.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative cursor-pointer border rounded-xl p-4 transition flex flex-col justify-between"
                                   :class="bookingType === 'individu' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-600' : 'border-slate-200 bg-slate-50/50 hover:border-emerald-400'">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs sm:text-sm font-bold text-slate-800">Individu (Perorangan)</span>
                                    <input type="radio" name="booking_type" value="individu" x-model="bookingType" class="accent-emerald-600">
                                </div>
                                <p class="text-[11px] text-slate-500">Pembelian tiket langsung untuk pengunjung perorangan atau keluarga kecil.</p>
                            </label>

                            <label class="relative cursor-pointer border rounded-xl p-4 transition flex flex-col justify-between"
                                   :class="bookingType === 'rombongan' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-600' : 'border-slate-200 bg-slate-50/50 hover:border-emerald-400'">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs sm:text-sm font-bold text-slate-800">Rombongan</span>
                                    <input type="radio" name="booking_type" value="rombongan" x-model="bookingType" class="accent-emerald-600">
                                </div>
                                <p class="text-[11px] text-slate-500">Kunjungan sekolah, instansi, atau komunitas dengan rincian Dewasa &amp; Anak-anak.</p>
                            </label>
                        </div>
                    </div>

                    {{-- 02. DATA PENGUNJUNG --}}
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 mb-1">02. Data Pengunjung</p>
                            <h2 class="text-sm sm:text-base font-bold text-slate-800">
                                Identitas Pengunjung
                            </h2>
                        </div>

                        <div>
                            <label for="nama_lengkap" class="block text-xs font-bold text-slate-700 mb-1.5">
                                <span x-text="bookingType === 'rombongan' ? 'Nama Lengkap Penanggung Jawab / Pemesan' : 'Nama Lengkap'"></span>
                                <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="nama_lengkap"
                                   name="nama_lengkap"
                                   x-model="namaLengkap"
                                   required
                                   placeholder="Contoh: Budi Santoso"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>

                        {{-- FIELD KHUSUS ROMBONGAN --}}
                        <div x-show="bookingType === 'rombongan'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div>
                                <label for="nama_rombongan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nama Rombongan <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="nama_rombongan"
                                       name="nama_rombongan"
                                       x-model="namaRombongan"
                                       :required="bookingType === 'rombongan'"
                                       placeholder="Contoh: SMPN 1 Bandung / Komunitas Sejarah"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="jumlah_anggota" class="block text-xs font-bold text-slate-700">
                                        Jumlah Anggota (Pax) <span class="text-red-500">*</span>
                                    </label>
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                                        Otomatis
                                    </span>
                                </div>
                                <input type="number"
                                       id="jumlah_anggota"
                                       name="jumlah_anggota"
                                       :value="jumlahAnggota"
                                       readonly
                                       min="1"
                                       :required="bookingType === 'rombongan'"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-xs sm:text-sm font-bold text-slate-700 cursor-not-allowed focus:outline-none">
                                <p class="text-[11px] text-slate-400 mt-1">
                                    Terisi otomatis saat Anda memilih jumlah tiket Dewasa &amp; Anak-anak di bawah.
                                </p>
                            </div>
                        </div>

                        {{-- METODE BAYAR LOKET & SESI --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Metode Pembayaran Loket <span class="text-red-500">*</span>
                                </label>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="cursor-pointer border rounded-xl px-3 py-2.5 text-xs font-bold flex items-center justify-between transition"
                                           :class="paymentMethod === 'cash' ? 'border-emerald-600 bg-emerald-50 text-emerald-800' : 'border-slate-200 bg-white text-slate-600'">
                                        <span>Tunai</span>
                                        <input type="radio" name="payment_method" value="cash" x-model="paymentMethod" class="accent-emerald-600">
                                    </label>
                                    <label class="cursor-pointer border rounded-xl px-3 py-2.5 text-xs font-bold flex items-center justify-between transition"
                                           :class="paymentMethod === 'qris' ? 'border-emerald-600 bg-emerald-50 text-emerald-800' : 'border-slate-200 bg-white text-slate-600'">
                                        <span>QRIS Loket</span>
                                        <input type="radio" name="payment_method" value="qris" x-model="paymentMethod" class="accent-emerald-600">
                                    </label>
                                </div>
                            </div>

                            @if (! empty($timeSlots))
                                <div>
                                    <label for="time_slot" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Sesi Kunjungan Hari Ini
                                    </label>
                                    <select id="time_slot"
                                            name="time_slot"
                                            x-model="timeSlot"
                                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                        @foreach ($timeSlots as $slot)
                                            <option value="{{ $slot['time'] }}">{{ $slot['label'] }} ({{ $slot['time'] }} WIB)</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- 03. PILIH TIKET --}}
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 mb-1">03. Pilih Tiket</p>
                        <h2 class="text-sm sm:text-base font-bold text-slate-800 mb-1">
                            Kategori &amp; Jumlah Tiket
                        </h2>
                        <p class="text-xs text-slate-400 mb-4">
                            Tarif tiket resmi milik <strong class="text-slate-700">{{ $museum->name }}</strong>.
                        </p>

                        {{-- MODE INDIVIDU --}}
                        <div x-show="bookingType === 'individu'" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($tickets as $ticket)
                                    <label class="cursor-pointer border rounded-xl p-4 transition flex items-center justify-between gap-3"
                                           :class="Number(selectedTicketId) === {{ $ticket->id }} ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-600' : 'border-slate-200 bg-white hover:border-emerald-400'">
                                        <div>
                                            <p class="text-sm font-bold text-slate-800">{{ $ticket->ticket_name }}</p>
                                            <p class="text-xs font-bold text-emerald-700 mt-0.5">
                                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <input type="radio"
                                               name="ticket_id"
                                               value="{{ $ticket->id }}"
                                               x-model.number="selectedTicketId"
                                               :disabled="bookingType !== 'individu'"
                                               class="accent-emerald-600">
                                    </label>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                <div>
                                    <p class="text-xs font-bold text-slate-800">Jumlah Tiket</p>
                                    <p class="text-[11px] text-slate-400">Minimal 1 tiket untuk transaksi individu.</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="changeIndividuQty(-1)"
                                            class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 font-bold text-sm hover:border-emerald-500 hover:text-emerald-700 transition flex items-center justify-center">
                                        −
                                    </button>
                                    <input type="number"
                                           name="quantity"
                                           x-model.number="individuQty"
                                           min="1"
                                           :disabled="bookingType !== 'individu'"
                                           class="w-16 text-center py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <button type="button"
                                            @click="changeIndividuQty(1)"
                                            class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 font-bold text-sm hover:border-emerald-500 hover:text-emerald-700 transition flex items-center justify-center">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- MODE ROMBONGAN (DEWASA & ANAK-ANAK) --}}
                        <div x-show="bookingType === 'rombongan'" x-cloak class="divide-y divide-slate-100">
                            <input type="hidden" name="adult_ticket_id" :value="adultTicketId" :disabled="bookingType !== 'rombongan'">
                            <input type="hidden" name="child_ticket_id" :value="childTicketId" :disabled="bookingType !== 'rombongan'">

                            {{-- DEWASA --}}
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800">
                                        Dewasa
                                        @if ($adultTicket && strtolower($adultTicket->ticket_name) !== 'dewasa')
                                            <span class="text-xs font-medium text-slate-400">({{ $adultTicket->ticket_name }})</span>
                                        @endif
                                    </h3>
                                    <p class="text-xs font-bold text-emerald-700 mt-0.5">
                                        Rp {{ number_format($adultTicket?->price ?? 0, 0, ',', '.') }} / orang
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="changeAdultQty(-1)"
                                            class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 font-bold text-sm hover:border-emerald-500 hover:text-emerald-700 transition flex items-center justify-center">
                                        −
                                    </button>
                                    <input type="number"
                                           name="adult_qty"
                                           x-model.number="adultQty"
                                           @input="syncGroupTotal()"
                                           @change="syncGroupTotal()"
                                           min="0"
                                           :disabled="bookingType !== 'rombongan'"
                                           class="w-16 text-center py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <button type="button"
                                            @click="changeAdultQty(1)"
                                            class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 font-bold text-sm hover:border-emerald-500 hover:text-emerald-700 transition flex items-center justify-center">
                                        +
                                    </button>
                                </div>
                            </div>

                            {{-- ANAK-ANAK --}}
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800">
                                        Anak-anak
                                        @if ($childTicket && ! str_contains(strtolower($childTicket->ticket_name), 'anak'))
                                            <span class="text-xs font-medium text-slate-400">({{ $childTicket->ticket_name }})</span>
                                        @endif
                                    </h3>
                                    <p class="text-xs font-bold text-emerald-700 mt-0.5">
                                        Rp {{ number_format($childTicket?->price ?? 0, 0, ',', '.') }} / orang
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="changeChildQty(-1)"
                                            class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 font-bold text-sm hover:border-emerald-500 hover:text-emerald-700 transition flex items-center justify-center">
                                        −
                                    </button>
                                    <input type="number"
                                           name="child_qty"
                                           x-model.number="childQty"
                                           @input="syncGroupTotal()"
                                           @change="syncGroupTotal()"
                                           min="0"
                                           :disabled="bookingType !== 'rombongan'"
                                           class="w-16 text-center py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <button type="button"
                                            @click="changeChildQty(1)"
                                            class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 font-bold text-sm hover:border-emerald-500 hover:text-emerald-700 transition flex items-center justify-center">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- KOLOM KANAN (STICKY RINGKASAN) --}}
                <div>
                    <div class="sticky top-20 bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3 mb-4 pb-4 border-b border-slate-100">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 mb-0.5">Ringkasan</p>
                                <h2 class="text-base font-bold text-slate-800">
                                    Detail Pesanan
                                </h2>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-100 text-[11px] font-bold text-emerald-800 shrink-0">
                                Jumlah tiket: <span x-text="totalTickets"></span>
                            </span>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">
                                    {{ $museum->name }}
                                </h3>
                                <div class="mt-2 space-y-1 text-xs text-slate-500">
                                    <p>Tanggal: <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($todayDate)->translatedFormat('d F Y') }}</span></p>
                                    <p>
                                        Jenis:
                                        <span class="font-semibold text-slate-800" x-text="bookingType === 'rombongan' ? 'Rombongan' : 'Individu'"></span>
                                        <template x-if="bookingType === 'rombongan' && namaRombongan">
                                            <span> · <span class="text-emerald-700 font-bold" x-text="namaRombongan"></span></span>
                                        </template>
                                    </p>
                                    <p>
                                        Pembayaran:
                                        <span class="font-semibold text-slate-800" x-text="paymentMethod === 'cash' ? 'Tunai (Loket)' : 'QRIS Loket'"></span>
                                    </p>
                                </div>
                            </div>

                            {{-- RINCIAN TIKET REAL-TIME --}}
                            <div class="border-t border-slate-100 pt-3 space-y-2 text-xs">
                                <template x-if="summaryLines.length === 0">
                                    <div class="py-3 text-center text-slate-400">Belum ada tiket dipilih</div>
                                </template>
                                <template x-for="(line, index) in summaryLines" :key="index">
                                    <div class="flex justify-between items-center py-1.5 border-b border-slate-100 last:border-b-0">
                                        <div>
                                            <p class="font-bold text-slate-800" x-text="line.name + ' × ' + line.qty"></p>
                                            <p class="text-[11px] text-slate-400" x-text="formatRp(line.price) + ' / tiket'"></p>
                                        </div>
                                        <span class="font-bold text-slate-800" x-text="formatRp(line.subtotal)"></span>
                                    </div>
                                </template>
                            </div>

                            {{-- TOTAL BAYAR --}}
                            <div class="border-t border-slate-100 pt-4 flex justify-between items-baseline">
                                <span class="font-bold text-xs uppercase tracking-wider text-slate-600">Total bayar</span>
                                <span class="text-2xl font-black text-emerald-700" x-text="formatRp(totalPrice)"></span>
                            </div>
                        </div>

                        <button type="submit"
                                :disabled="totalTickets < 1"
                                class="mt-5 w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition disabled:opacity-40 disabled:cursor-not-allowed shadow-sm">
                            Proses Pembelian Offline
                        </button>
                    </div>
                </div>

            </div>
        </form>
    @endif

</div>
@endsection
