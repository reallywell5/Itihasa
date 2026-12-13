<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi — Itihasa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/user.css', 'resources/js/user.js'])
</head>
<body class="min-h-screen bg-itihasa-cream text-itihasa-charcoal font-sans antialiased flex flex-col">

    <header class="w-full bg-white border-b border-itihasa-border/80">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('user.home') }}" class="inline-flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo-itihasa.png') }}" alt="Itihasa Logo" class="w-10 h-10 rounded-md object-contain">
                <span class="font-serif text-lg sm:text-xl font-semibold tracking-tight text-itihasa-charcoal group-hover:text-itihasa-terracotta transition-colors">
                    Itihasa
                </span>
            </a>

            <a href="{{ route('login') }}" class="text-xs sm:text-sm font-medium text-itihasa-muted hover:text-itihasa-charcoal transition-colors">
                Kembali ke Masuk
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10 sm:py-14">
        <div class="w-full max-w-[430px] bg-white rounded-lg border border-itihasa-border/80 shadow-[0_10px_35px_rgba(30,29,27,0.06)] p-7 sm:p-9">
            <div class="w-14 h-14 mx-auto mb-4 rounded-lg bg-white border border-itihasa-border overflow-hidden flex items-center justify-center">
                <img src="{{ asset('images/logo-itihasa.png') }}" alt="Itihasa" class="w-full h-full object-contain">
            </div>

            <div class="text-center mb-6">
                <h1 class="font-serif text-2xl font-semibold text-itihasa-charcoal">
                    Atur Ulang Kata Sandi
                </h1>
                <p class="text-xs text-itihasa-muted mt-1.5 leading-relaxed">
                    Buat kata sandi baru minimal 8 karakter yang terdiri dari huruf dan angka.
                </p>
            </div>

            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        required
                        class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                    >
                    @error('email')
                        <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                        Kata Sandi Baru
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        data-password-strength="reset-pw-strength"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter (huruf & angka)"
                        class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                    >
                    <div id="reset-pw-strength" class="mt-2 hidden space-y-1.5">
                        <div class="flex items-center gap-1.5">
                            <div class="flex-1 h-1.5 rounded-full bg-neutral-200 overflow-hidden">
                                <div data-pw-bar class="h-full w-0 bg-rose-500 transition-all duration-200"></div>
                            </div>
                            <span data-pw-label class="text-[11px] font-semibold text-itihasa-muted">Lemah</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-itihasa-muted">
                            <span data-pw-rule="length">○ Min. 8 karakter</span>
                            <span data-pw-rule="letter">○ Huruf</span>
                            <span data-pw-rule="number">○ Angka</span>
                        </div>
                    </div>
                    @error('password')
                        <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi baru"
                        class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-2.5 px-5 bg-itihasa-terracotta hover:bg-itihasa-terracotta-hover text-white text-sm font-semibold rounded-lg shadow-xs transition-all duration-200 cursor-pointer"
                >
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </div>
    </main>

</body>
</html>
