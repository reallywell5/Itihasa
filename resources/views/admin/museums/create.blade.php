@extends('layouts.app')

@section('title', 'Tambah Museum Baru')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border border-purple-100 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-purple-700 mb-1">
                <a href="{{ route('museums.index') }}" class="hover:underline">
                    Direktori Museum
                </a>
                <span>/</span>
                <span class="text-slate-400">Pendaftaran Baru</span>
            </div>

            <h1 class="text-xl font-bold text-slate-800">
                Tambah Museum Baru
            </h1>

            <p class="text-xs text-slate-400 mt-0.5 max-w-xl">
                Daftarkan destinasi museum baru ke ekosistem Itihasa beserta profil dasar dan jam operasional.
            </p>
        </div>

        <a href="{{ route('museums.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
            ← Kembali ke Direktori
        </a>
    </div>

    <form action="{{ route('museums.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="grid lg:grid-cols-3 gap-8">

            {{-- LEFT --}}
            <div class="lg:col-span-2 bg-white border border-zinc-200 rounded-2xl shadow-sm p-8 space-y-6">

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- NAMA --}}
                <div>
                    <label class="block text-sm font-semibold text-zinc-700 mb-2">
                        Nama Museum
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Museum Nasional Indonesia"
                           class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">
                </div>

                {{-- KATEGORI --}}
                <div>
                    <label class="block text-sm font-semibold text-zinc-700 mb-2">
                        Kategori Museum
                    </label>

                    <select name="category"
                            class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>
                            Pilih kategori...
                        </option>
                        <option value="museum" {{ old('category') === 'museum' ? 'selected' : '' }}>Museum</option>
                        <option value="seni" {{ old('category') === 'seni' ? 'selected' : '' }}>Seni</option>
                        <option value="budaya" {{ old('category') === 'budaya' ? 'selected' : '' }}>Budaya</option>
                        <option value="alam" {{ old('category') === 'alam' ? 'selected' : '' }}>Alam</option>
                        <option value="religius" {{ old('category') === 'religius' ? 'selected' : '' }}>Religius</option>
                    </select>
                </div>

                {{-- ALAMAT --}}
                <div>
                    <label class="block text-sm font-semibold text-zinc-700 mb-2">
                        Alamat Museum
                    </label>

                    <textarea name="address"
                              rows="4"
                              placeholder="Masukkan alamat lengkap..."
                              class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">{{ old('address') }}</textarea>
                </div>

                {{-- KOORDINAT --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-2">
                            Latitude (Opsional)
                        </label>
                        <input type="number"
                               step="any"
                               name="latitude"
                               value="{{ old('latitude') }}"
                               placeholder="Contoh: -6.9211000"
                               class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-2">
                            Longitude (Opsional)
                        </label>
                        <input type="number"
                               step="any"
                               name="longitude"
                               value="{{ old('longitude') }}"
                               placeholder="Contoh: 107.6096000"
                               class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div>
                    <label class="block text-sm font-semibold text-zinc-700 mb-2">
                        Deskripsi Museum
                    </label>

                    <textarea name="description"
                              rows="6"
                              placeholder="Ceritakan sejarah, koleksi, dan keunikan museum..."
                              class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">{{ old('description') }}</textarea>
                </div>

                {{-- JAM --}}
                @include('admin.museums.schedule-fields', ['schedule' => old('operational_hours', [])])

                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-2">
                            Jam Buka
                        </label>

                        <input type="time"
                               id="opening_time"
                               name="opening_time"
                               value="{{ old('opening_time') }}"
                               class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-2">
                            Jam Tutup
                        </label>

                        <input type="time"
                               id="closing_time"
                               name="closing_time"
                               value="{{ old('closing_time') }}"
                               class="w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm">
                    </div>

                </div>

                {{-- FASILITAS --}}
                <div>
                    <label class="block text-sm font-semibold text-zinc-700 mb-2">
                        Fasilitas Museum
                    </label>

                    <div id="facility-list" class="space-y-2 mb-3">
                        @foreach (old('facilities', ['']) as $facility)
                            <div class="flex gap-2 facility-row">
                                <input type="text"
                                    name="facilities[]"
                                    value="{{ $facility }}"
                                    placeholder="Contoh: Area Parkir"
                                    class="flex-1 rounded-xl border border-zinc-200 px-4 py-2.5 text-sm">
                                <button type="button" onclick="removeFacilityRow(this)"
                                        class="px-3 rounded-xl border border-red-200 text-red-500 text-xs font-semibold hover:bg-red-50 transition">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" onclick="addFacilityRow()"
                            class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                        + Tambah Fasilitas
                    </button>
                </div>

            </div>

            {{-- RIGHT --}}
            <div class="space-y-6">

                {{-- IMAGE --}}
                <div class="bg-white border border-zinc-200 rounded-2xl shadow-sm p-6">

                    <label class="block text-sm font-semibold text-zinc-700 mb-4">
                        Foto Museum
                    </label>

                    <div class="w-full h-56 rounded-2xl border border-dashed border-zinc-300 overflow-hidden bg-zinc-50 flex items-center justify-center">
                        <img id="preview-image"
                             src="{{ asset('images/default-museum.jpg') }}"
                             alt="Preview"
                             class="w-full h-full object-cover">
                    </div>

                    <input type="file"
                           id="image"
                           name="image"
                           accept="image/*"
                           class="mt-4 w-full text-sm">

                    <p class="text-xs text-zinc-400 mt-2">
                        Upload gambar museum.
                    </p>

                </div>

                {{-- STATUS --}}
                <div class="bg-white border border-zinc-200 rounded-2xl shadow-sm p-6 space-y-4">

                    <h3 class="font-bold text-zinc-900">
                        Preview Operasional
                    </h3>

                    <div class="flex justify-between">
                        <span class="text-sm text-zinc-500">Jam Operasional</span>

                        <span id="operational-preview"
                              class="text-sm font-semibold text-zinc-900">
                            -
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-sm text-zinc-500">Status</span>

                        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold">
                            Menunggu Publish
                        </span>
                    </div>

                </div>

                {{-- ACTION --}}
                <div class="bg-white border border-zinc-200 rounded-2xl shadow-sm p-6 space-y-3">

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-zinc-900 text-white font-semibold hover:bg-zinc-800 transition">
                        Simpan Museum
                    </button>

                    <a href="{{ route('museums.index') }}"
                       class="w-full flex justify-center py-3 rounded-xl border border-zinc-200 text-zinc-700 font-semibold hover:bg-zinc-50 transition">
                        Batal
                    </a>

                </div>

            </div>

        </div>
    </form>
</div>

<script>
const imageInput = document.getElementById('image');

imageInput.addEventListener('change', function(e) {
    if (!e.target.files.length) return;

    const reader = new FileReader();

    reader.onload = function(event) {
        document.getElementById('preview-image').src = event.target.result;
    };

    reader.readAsDataURL(e.target.files[0]);
});

function updateOperationalPreview() {
    const open = document.getElementById('opening_time').value;
    const close = document.getElementById('closing_time').value;

    if (open && close) {
        document.getElementById('operational-preview').innerText =
            `${open} - ${close}`;
    }
}

document.getElementById('opening_time').addEventListener('change', updateOperationalPreview);
document.getElementById('closing_time').addEventListener('change', updateOperationalPreview);

function addFacilityRow() {
    const list = document.getElementById('facility-list');
    const row = document.createElement('div');
    row.className = 'flex gap-2 facility-row';
    row.innerHTML = `
        <input type="text" name="facilities[]" placeholder="Contoh: Kafe"
               class="flex-1 rounded-xl border border-zinc-200 px-4 py-2.5 text-sm">
        <button type="button" onclick="removeFacilityRow(this)"
                class="px-3 rounded-xl border border-red-200 text-red-500 text-xs font-semibold hover:bg-red-50 transition">
            Hapus
        </button>
    `;
    list.appendChild(row);
}

function removeFacilityRow(button) {
    const rows = document.querySelectorAll('.facility-row');
    if (rows.length <= 1) {
        button.closest('.facility-row').querySelector('input').value = '';
        return;
    }
    button.closest('.facility-row').remove();
}
</script>
@endsection
