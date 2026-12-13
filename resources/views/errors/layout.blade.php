<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code', 'Error') — @yield('title', 'Terjadi Kesalahan') | Itihasa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"DM Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#F8F7F4] text-[#1A1A1A] font-sans antialiased flex flex-col justify-between selection:bg-[#8C3B2B] selection:text-white">

    {{-- TOP BRAND BAR --}}
    <header class="w-full border-b border-neutral-200/80 bg-white/80 backdrop-blur-sm">
        <div class="max-w-5xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                <img src="{{ asset('images/logo-itihasa.png') }}"
                     alt="Logo Itihasa"
                     onerror="this.style.display='none'"
                     class="w-10 h-10 rounded-md object-contain">
                <div>
                    <span class="font-serif text-lg font-semibold tracking-wide text-[#1A1A1A] group-hover:text-[#8C3B2B] transition">
                        Itihasa
                    </span>
                    <span class="hidden sm:inline-block text-[10px] uppercase tracking-[0.2em] text-[#B8860B] font-semibold ml-2">
                        Museum &amp; Warisan Budaya
                    </span>
                </div>
            </a>

            <span class="text-[11px] font-mono font-semibold text-neutral-500 px-2.5 py-1 rounded bg-[#F8F7F4] border border-neutral-200">
                HTTP @yield('code', 'ERR')
            </span>
        </div>
    </header>

    {{-- MAIN ERROR CONTENT (FULL-SCREEN EDITORIAL, TANPA KOTAK, PROPORTIONAL) --}}
    <main class="flex-1 w-full flex items-center justify-center px-5 py-10">
        <div class="w-full max-w-lg text-center">
            <span class="inline-block text-[10px] font-semibold uppercase tracking-[0.25em] text-[#B8860B] mb-2">
                @yield('eyebrow', 'Pemberitahuan Sistem')
            </span>

            <div class="font-serif text-5xl sm:text-6xl font-bold text-[#1A1A1A] tracking-tight leading-none">
                @yield('code', 'Error')
            </div>

            <div class="w-12 h-[2px] bg-[#8C3B2B] mx-auto my-4"></div>

            <h1 class="font-serif text-xl sm:text-2xl font-medium text-[#1A1A1A]">
                @yield('title', 'Terjadi Kesalahan')
            </h1>

            <p class="text-xs sm:text-sm text-[#5A5A5A] leading-relaxed mt-2.5 max-w-md mx-auto">
                @yield('message', 'Maaf, permintaan Anda tidak dapat diproses saat ini. Silakan coba beberapa saat lagi.')
            </p>

            @hasSection('extra')
                <div class="mt-4">
                    @yield('extra')
                </div>
            @endif

            <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                @hasSection('primary_action')
                    @yield('primary_action')
                @else
                    <a href="{{ url('/') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-xs font-semibold tracking-wide transition">
                        <span>Kembali ke Beranda</span>
                    </a>
                @endif

                <button type="button"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ url('/') }}'; }"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded-md border border-neutral-300 bg-white/70 hover:bg-white text-[#1A1A1A] text-xs font-semibold tracking-wide transition">
                    <span>← Halaman Sebelumnya</span>
                </button>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="w-full py-5 text-center text-[11px] text-[#5A5A5A] border-t border-neutral-200/70">
        &copy; {{ date('Y') }} <span class="font-serif font-semibold text-[#1A1A1A]">Itihasa</span>. Platform Reservasi &amp; Eksplorasi Museum Nusantara.
    </footer>

</body>
</html>
