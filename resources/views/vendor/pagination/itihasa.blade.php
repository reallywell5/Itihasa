@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-xs text-[#5A5A5A]">
            Menampilkan
            <span class="font-semibold text-[#1A1A1A]">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-[#1A1A1A]">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-[#1A1A1A]">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex items-center gap-1.5 flex-wrap">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                      class="px-3 py-1.5 rounded-md border border-neutral-200 bg-neutral-50 text-neutral-400 text-xs font-medium cursor-not-allowed">
                    ← Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   class="px-3 py-1.5 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] hover:border-[#8C3B2B] hover:text-[#8C3B2B] text-xs font-medium transition">
                    ← Sebelumnya
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-xs text-[#5A5A5A]">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-8 px-2.5 py-1.5 rounded-md bg-[#8C3B2B] text-white text-xs font-semibold text-center shadow-xs">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="min-w-8 px-2.5 py-1.5 rounded-md border border-neutral-200 bg-white text-[#1A1A1A] hover:border-[#8C3B2B] hover:text-[#8C3B2B] text-xs font-medium text-center transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   class="px-3 py-1.5 rounded-md border border-neutral-300 bg-white text-[#1A1A1A] hover:border-[#8C3B2B] hover:text-[#8C3B2B] text-xs font-medium transition">
                    Berikutnya →
                </a>
            @else
                <span aria-disabled="true"
                      class="px-3 py-1.5 rounded-md border border-neutral-200 bg-neutral-50 text-neutral-400 text-xs font-medium cursor-not-allowed">
                    Berikutnya →
                </span>
            @endif
        </div>
    </nav>
@endif
