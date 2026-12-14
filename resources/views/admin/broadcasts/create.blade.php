@extends('layouts.app')

@section('title', 'Buat Broadcast & Pengumuman Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-5" x-data="{
    title: '{{ old('title', '') }}',
    message: '{{ old('message', '') }}',
    category: '{{ old('category', 'umum') }}',
    urgency: '{{ old('urgency', 'info') }}',
    target_role: '{{ old('target_role', 'all') }}',
    expires_at: '{{ old('expires_at', '') }}',

    applyPreset(type) {
        const pad = (n) => String(n).padStart(2, '0');
        const formatLocal = (d) => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;

        if (type === '1d_maintenance') {
            this.title = 'Pemberitahuan: Pemeliharaan Server Pusat & Sinkronisasi Sistem';
            this.message = 'Akan dilakukan pemeliharaan server pusat dan optimalisasi jaringan QR scanner malam ini pukul 23.00 - 02.00 WIB. Selama proses berlangsung, transaksi pembayaran online mungkin mengalami jeda verifikasi sesaat.';
            this.category = 'pemeliharaan';
            this.urgency = 'warning';
            this.target_role = 'all';
            const d = new Date();
            d.setHours(d.getHours() + 3);
            this.expires_at = formatLocal(d);
        } else if (type === '2_sop_kebijakan') {
            this.title = 'Pemberlakuan Kebijakan Standar Operasional & Kemitraan Baru';
            this.message = 'Diberitahukan kepada seluruh Admin Museum dan Petugas Gate, panduan kepatuhan operasional, verifikasi rombongan, dan rekap serah terima shift kerja terbaru telah aktif dan wajib ditaati bersama.';
            this.category = 'kebijakan';
            this.urgency = 'info';
            this.target_role = 'all';
            this.expires_at = '';
        } else if (type === 'darurat_gate') {
            this.title = 'Instruksi Darurat: Transisi Validasi Tiket Manual Gate';
            this.message = 'Terdapat pemeliharaan koneksi internet sementara di area gerbang masuk. Petugas Gate diinstruksikan melakukan validasi tiket rombongan secara fisik dan pencatatan manual sementara hingga sinkronisasi pulih.';
            this.category = 'darurat';
            this.urgency = 'danger';
            this.target_role = 'staff';
            const d = new Date();
            d.setHours(d.getHours() + 2);
            this.expires_at = formatLocal(d);
        }
    },

    setQuickTime(preset) {
        const pad = (n) => String(n).padStart(2, '0');
        const formatLocal = (d) => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;

        if (preset === 'plus2') {
            const d = new Date();
            d.setHours(d.getHours() + 2);
            this.expires_at = formatLocal(d);
        } else if (preset === 'malam') {
            const d = new Date();
            d.setDate(d.getDate() + 1);
            d.setHours(3, 0, 0, 0);
            this.expires_at = formatLocal(d);
        } else if (preset === 'today_end') {
            const d = new Date();
            d.setHours(23, 59, 0, 0);
            this.expires_at = formatLocal(d);
        } else if (preset === 'permanent') {
            this.expires_at = '';
        }
    }
}">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.broadcasts.index') }}" class="text-xs text-purple-600 hover:underline font-semibold flex items-center gap-1 mb-1">
                ← Kembali ke Daftar Broadcast
            </a>
            <h1 class="text-xl font-bold text-slate-800">
                Terbitkan Pengumuman Resmi Super Admin
            </h1>
            <p class="text-xs text-slate-400">
                Kirim instruksi operasional, info darurat, atau SOP yang langsung tayang pada dashboard Admin Museum dan Petugas Gate.
            </p>
        </div>
    </div>

    {{-- ERROR ALERT --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden p-6">
        <form action="{{ route('admin.broadcasts.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- TEMPLATE CEPAT SKENARIO SUPER ADMIN --}}
            <div class="p-3.5 bg-purple-50/60 border border-purple-200/80 rounded-xl space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-purple-900">Template Cepat Skenario Internal Platform:</span>
                    <span class="text-[10px] text-purple-600">Klik salah satu untuk mengisi form otomatis</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-left">
                    <button type="button" @click="applyPreset('1d_maintenance')"
                            class="p-2.5 rounded-xl border border-amber-200 bg-amber-50/70 hover:bg-amber-100 text-amber-900 text-xs font-bold text-left transition flex items-center gap-2">
                        <span class="text-base">⚙️</span>
                        <div>
                            <div class="leading-tight">1.d Maintenance Server</div>
                            <div class="text-[10px] text-amber-700 font-normal">Insidentil server (+3 jam malam)</div>
                        </div>
                    </button>
                    <button type="button" @click="applyPreset('2_sop_kebijakan')"
                            class="p-2.5 rounded-xl border border-blue-200 bg-blue-50/70 hover:bg-blue-100 text-blue-900 text-xs font-bold text-left transition flex items-center gap-2">
                        <span class="text-base">📜</span>
                        <div>
                            <div class="leading-tight">2. SOP Platform Baru</div>
                            <div class="text-[10px] text-blue-700 font-normal">Kebijakan nasional permanen</div>
                        </div>
                    </button>
                    <button type="button" @click="applyPreset('darurat_gate')"
                            class="p-2.5 rounded-xl border border-red-200 bg-red-50/70 hover:bg-red-100 text-red-900 text-xs font-bold text-left transition flex items-center gap-2">
                        <span class="text-base">🚨</span>
                        <div>
                            <div class="leading-tight">Darurat Gate Offline</div>
                            <div class="text-[10px] text-red-700 font-normal">Instruksi validasi manual (+2 jam)</div>
                        </div>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Judul Pengumuman <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" x-model="title" required
                       placeholder="Cth: Penyesuaian SOP Tiket dan Kuota Libur Nasional"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-purple-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Isi Instruksi / Pesan <span class="text-red-500">*</span>
                </label>
                <textarea name="message" rows="5" x-model="message" required
                          placeholder="Tuliskan instruksi atau pengumuman secara rinci..."
                          class="w-full rounded-xl border border-slate-200 p-3 text-xs leading-relaxed focus:ring-2 focus:ring-purple-600 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Tingkat Urgensi <span class="text-red-500">*</span>
                    </label>
                    <select name="urgency" x-model="urgency" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-purple-600 focus:outline-none">
                        <option value="info">Info Standar (Biru)</option>
                        <option value="warning">Peringatan Penting (Kuning)</option>
                        <option value="danger">Kritis / Mendesak (Merah)</option>
                        <option value="success">Kabar Baik / Sukses (Hijau)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Target Penerima <span class="text-red-500">*</span>
                    </label>
                    <select name="target_role" x-model="target_role" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-purple-600 focus:outline-none">
                        <option value="all">Seluruh Tim (Admin + Petugas)</option>
                        <option value="admin">Khusus Admin Museum</option>
                        <option value="staff">Khusus Petugas Gate</option>
                    </select>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-xs font-bold text-slate-700">
                        Masa Berlaku Tayang (Jam Batas Kedaluwarsa)
                    </label>
                    <span class="text-[10px] text-slate-400">Kosongkan jika pengumuman berlaku terus-menerus.</span>
                </div>
                <input type="datetime-local" name="expires_at" x-model="expires_at"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-purple-600 focus:outline-none">

                {{-- QUICK TIME CHIPS --}}
                <div class="flex flex-wrap items-center gap-1.5 mt-2">
                    <span class="text-[10px] text-slate-500 font-semibold mr-0.5">Pilihan Jam Cepat:</span>
                    <button type="button" @click="setQuickTime('plus2')"
                            class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition">
                        +2 Jam dari Sekarang
                    </button>
                    <button type="button" @click="setQuickTime('malam')"
                            class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition">
                        Malam Ini (s/d 03:00 Subuh)
                    </button>
                    <button type="button" @click="setQuickTime('today_end')"
                            class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition">
                        Akhir Hari (23:59)
                    </button>
                    <button type="button" @click="setQuickTime('permanent')"
                            class="px-2.5 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-700 text-[11px] font-semibold transition">
                        Kosongkan (Permanen)
                    </button>
                </div>
            </div>

            <div class="pt-2 flex items-center gap-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                       class="rounded text-purple-600 focus:ring-purple-500">
                <label for="is_active" class="text-xs font-semibold text-slate-700">
                    Langsung aktifkan dan tayangkan saat diterbitkan
                </label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.broadcasts.index') }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow transition">
                    Terbitkan Sekarang
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

