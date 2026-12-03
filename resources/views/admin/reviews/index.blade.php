@extends('layouts.app')

@section('title', auth()->user()->isSuperAdmin() ? 'Pemantauan Ulasan' : 'Ulasan dan Bintang')

@section('content')
<div class="max-w-7xl mx-auto space-y-5" x-data="{ replyModal: false, selectedReviewId: null, selectedReviewUser: '', selectedReviewComment: '', currentReply: '' }">

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border {{ auth()->user()->isSuperAdmin() ? 'border-purple-100' : 'border-slate-100' }} p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">
                {{ auth()->user()->isSuperAdmin() ? 'Pemantauan Ulasan Museum' : 'Ulasan dan Bintang Pengunjung' }}
            </h1>
            <p class="text-xs text-slate-400 mt-0.5 max-w-xl">
                {{ auth()->user()->isSuperAdmin() ? 'Memantau sentimen pengunjung, rating kepuasan, dan ulasan terlapor dari seluruh museum mitra secara terpusat.' : 'Kelola ulasan dan bintang kepuasan pengunjung, tindak lanjuti laporan pengunjung, dan berikan respon resmi pengelola.' }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold">
                Total: {{ $totalCount }} Ulasan
            </span>
        </div>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold rounded-xl px-4 py-3">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl px-4 py-3">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER TABS (PUSAT MODERASI) --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-2 shadow-sm flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.reviews.index', ['filter' => 'all']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ ($filter ?? 'all') === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}">
            Semua Ulasan ({{ $totalCount }})
        </a>

        <a href="{{ route('admin.reviews.index', ['filter' => 'reported']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center gap-1.5 {{ ($filter ?? 'all') === 'reported' ? 'bg-red-600 text-white shadow-sm' : 'text-red-600 hover:bg-red-50' }}">
            <span>Ulasan Terlapor</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ ($filter ?? 'all') === 'reported' ? 'bg-white text-red-700' : 'bg-red-100 text-red-800' }} font-bold">
                {{ $reportedCount }}
            </span>
        </a>

        <a href="{{ route('admin.reviews.index', ['filter' => 'hidden']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center gap-1.5 {{ ($filter ?? 'all') === 'hidden' ? 'bg-amber-600 text-white shadow-sm' : 'text-amber-700 hover:bg-amber-50' }}">
            <span>Disembunyikan</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ ($filter ?? 'all') === 'hidden' ? 'bg-white text-amber-800' : 'bg-amber-100 text-amber-900' }} font-bold">
                {{ $hiddenCount }}
            </span>
        </a>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if ($reviews->isEmpty())
            <div class="text-center py-12 text-xs text-slate-400">
                Tidak ada data ulasan pada filter ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3">Pengunjung</th>
                            <th class="px-4 py-3">Museum</th>
                            <th class="px-4 py-3 text-center">Rating</th>
                            <th class="px-4 py-3">Komentar & Respon Resmi</th>
                            <th class="px-4 py-3 text-center">Status Tayang</th>
                            <th class="px-4 py-3 text-center">Laporan</th>
                            <th class="px-4 py-3 text-right">Moderasi & Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($reviews as $review)
                            <tr class="hover:bg-slate-50/70 transition align-top {{ $review->is_hidden ? 'bg-amber-50/20' : '' }}">
                                <td class="px-4 py-3.5 font-bold text-slate-800 whitespace-nowrap">
                                    {{ $review->user->name ?? 'Pengunjung' }}
                                    <div class="text-[10px] text-slate-400 font-normal">
                                        {{ $review->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">
                                    {{ $review->museum->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    <div class="inline-flex flex-col items-center gap-0.5">
                                        <div class="flex items-center gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= (int) $review->rating)
                                                    <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                @else
                                                    <svg class="w-3.5 h-3.5 fill-slate-200 text-slate-200" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="text-[10px] font-bold text-slate-500">{{ $review->rating }} / 5</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 max-w-md">
                                    <p class="leading-relaxed">
                                        {{ $review->comment ?: '-' }}
                                    </p>

                                    {{-- ATTACHED PHOTOS --}}
                                    @if(!empty($review->photos) && is_array($review->photos))
                                        <div class="flex gap-1.5 mt-2">
                                            @foreach($review->photoUrls() as $pUrl)
                                                <a href="{{ $pUrl }}" target="_blank" class="w-8 h-8 rounded-lg overflow-hidden border border-slate-200 inline-block hover:scale-110 transition shadow-xs" title="Lihat foto penuh">
                                                    <img src="{{ $pUrl }}" class="w-full h-full object-cover">
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- OFFICIAL ADMIN REPLY (FITUR B ADMIN) --}}
                                    @if($review->admin_reply)
                                        <div class="mt-2.5 p-2.5 rounded-xl bg-blue-50/70 border border-blue-200 text-slate-700 text-[11px]">
                                            <div class="flex items-center justify-between gap-2 font-bold text-blue-900 mb-1">
                                                <span>Respon Resmi Pengelola:</span>
                                                <span class="text-[9px] text-blue-600 font-normal">
                                                    {{ $review->admin_replied_at?->translatedFormat('d M Y, H:i') }}
                                                </span>
                                            </div>
                                            <p class="leading-normal">{{ $review->admin_reply }}</p>
                                        </div>
                                    @endif
                                </td>

                                {{-- STATUS TAYANG --}}
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    @if($review->is_hidden)
                                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold">
                                            Disembunyikan
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                            Publik Aktif
                                        </span>
                                    @endif
                                </td>

                                {{-- LAPORAN --}}
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    @if ($review->reports_count > 0)
                                        <div class="inline-flex flex-col items-center">
                                            <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 border border-red-200 text-[10px] font-bold">
                                                {{ $review->reports_count }} Laporan
                                            </span>
                                            @if($review->reports->isNotEmpty())
                                                <span class="text-[9px] text-slate-400 mt-0.5 max-w-[120px] truncate" title="{{ $review->reports->pluck('reason')->filter()->implode(', ') }}">
                                                    {{ $review->reports->first()->reason ?? 'Spam/Pelecehan' }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>

                                {{-- MODERASI & AKSI --}}
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                        @if(! auth()->user()->isSuperAdmin())
                                            {{-- BALAS / EDIT BALASAN --}}
                                            <button type="button"
                                                    @click="
                                                        replyModal = true;
                                                        selectedReviewId = {{ $review->id }};
                                                        selectedReviewUser = '{{ addslashes($review->user->name ?? 'Pengunjung') }}';
                                                        selectedReviewComment = '{{ addslashes($review->comment ?? '') }}';
                                                        currentReply = '{{ addslashes($review->admin_reply ?? '') }}';
                                                    "
                                                    class="px-2.5 py-1 rounded-lg {{ $review->admin_reply ? 'bg-blue-50 hover:bg-blue-100 text-blue-700' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }} text-[11px] font-bold transition">
                                                {{ $review->admin_reply ? 'Edit Tanggapan' : 'Tanggapi' }}
                                            </button>

                                            {{-- ABAIKAN LAPORAN (JIKA ADA LAPORAN) --}}
                                            @if($review->reports_count > 0)
                                                <form action="{{ route('admin.reviews.dismiss-reports', $review->id) }}" method="POST"
                                                      onsubmit="return confirm('Abaikan dan bersihkan semua laporan pengunjung untuk ulasan ini?')">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold transition"
                                                            title="Abaikan laporan pengunjung jika tidak terbukti melanggar">
                                                        Abaikan Laporan
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- TOGGLE SEMBUNYIKAN / TAMPILKAN --}}
                                            <form action="{{ route('admin.reviews.toggle-hide', $review->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg {{ $review->is_hidden ? 'bg-amber-100 hover:bg-amber-200 text-amber-800' : 'bg-slate-100 hover:bg-slate-200 text-slate-600' }} text-[11px] font-bold transition"
                                                        title="{{ $review->is_hidden ? 'Tampilkan kembali ke publik' : 'Sembunyikan dari publik' }}">
                                                    {{ $review->is_hidden ? 'Tampilkan' : 'Sembunyikan' }}
                                                </button>
                                            </form>

                                            {{-- HAPUS PERMANEN --}}
                                            <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus permanen ulasan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-bold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 text-[10px] font-bold border border-purple-100">
                                                Mode Pantau
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(method_exists($reviews, 'links'))
                <div class="p-4 border-t border-slate-100">
                    {{ $reviews->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- MODAL BALAS ULASAN (FITUR B ADMIN) --}}
    <div x-show="replyModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div @click.away="replyModal = false"
             class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl text-left border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-800">
                    Tanggapan Resmi Pengelola Museum
                </h3>
                <button type="button" @click="replyModal = false" class="text-slate-400 hover:text-slate-600 text-base font-bold">
                    &times;
                </button>
            </div>

            <div class="mt-4 p-3 bg-slate-50 rounded-xl text-xs text-slate-600 space-y-1">
                <div class="font-bold text-slate-800" x-text="selectedReviewUser"></div>
                <div class="italic text-slate-500" x-text="'“' + selectedReviewComment + '”'"></div>
            </div>

            <form :action="'{{ url('admin/reviews') }}/' + selectedReviewId + '/reply'" method="POST" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Pesan Tanggapan Resmi <span class="text-red-500">*</span>
                    </label>
                    <textarea name="admin_reply" rows="4" required maxlength="1000"
                              x-model="currentReply"
                              placeholder="Tuliskan respon resmi yang ramah, profesional, dan solutif..."
                              class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-800 focus:outline-none"></textarea>
                    <span class="text-[10px] text-slate-400">Tanggapan ini akan tampil secara publik di bawah ulasan pengunjung.</span>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="replyModal = false"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition shadow">
                        Publikasikan Respon
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
