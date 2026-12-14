@php
    $activeMode = old('_auth_mode', $initialMode ?? 'login');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $activeMode === 'register' ? 'Daftar' : 'Masuk' }} — Itihasa</title>

    <!-- Google Fonts: Playfair Display & DM Sans (Selaras dengan Editorial Classic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/user.css', 'resources/js/user.js'])
</head>
<body class="min-h-screen bg-itihasa-cream text-itihasa-charcoal font-sans antialiased flex flex-col selection:bg-itihasa-terracotta selection:text-white">

    <!-- ============================================================== -->
    <!-- TOP HEADER BAR                                                 -->
    <!-- ============================================================== -->
    <header class="w-full bg-white border-b border-itihasa-border/80">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('user.home') }}" class="inline-flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo-itihasa.png') }}"
                     alt="Itihasa Logo"
                     class="w-10 h-10 rounded-md object-contain">
                <span class="font-serif text-lg sm:text-xl font-semibold tracking-tight text-itihasa-charcoal group-hover:text-itihasa-terracotta transition-colors">
                    Itihasa
                </span>
            </a>

        </div>
    </header>

    <!-- ============================================================== -->
    <!-- CENTERED AUTH CARD                                             -->
    <!-- ============================================================== -->
    <main class="flex-1 flex items-center justify-center px-4 py-10 sm:py-14">
        <div class="w-full max-w-[430px] bg-white rounded-lg border border-itihasa-border/80 shadow-[0_10px_35px_rgba(30,29,27,0.06)] p-7 sm:p-9">

            <!-- Brand Icon Emblem -->
            <div class="w-14 h-14 mx-auto mb-4 rounded-lg bg-white border border-itihasa-border overflow-hidden flex items-center justify-center">
                <img src="{{ asset('images/logo-itihasa.png') }}"
                     alt="Itihasa"
                     class="w-full h-full object-contain">
            </div>

            <!-- Dynamic Heading & Subtitle -->
            <div class="text-center mb-6">
                <h1 id="auth-heading" class="font-serif text-2xl font-semibold text-itihasa-charcoal">
                    {{ $activeMode === 'register' ? 'Daftar ke Itihasa' : 'Masuk ke Itihasa' }}
                </h1>
                <p id="auth-subtitle" class="text-xs text-itihasa-muted mt-1.5 leading-relaxed max-w-[280px] mx-auto">
                    {{ $activeMode === 'register'
                        ? 'Buat akun baru untuk memesan tiket museum dan menyimpan riwayat kunjungan Anda'
                        : 'Silakan masuk untuk mengakses e-tiket dan riwayat kunjungan Anda' }}
                </p>
            </div>

            <!-- Tab Switcher (Masuk / Daftar) -->
            <div class="grid grid-cols-2 border-b border-itihasa-border mb-6" role="tablist">
                <button
                    type="button"
                    id="tab-login"
                    onclick="switchAuthMode('login')"
                    class="pb-3 text-xs sm:text-sm text-center border-b-2 transition-colors cursor-pointer {{ $activeMode === 'login' ? 'border-itihasa-terracotta text-itihasa-charcoal font-semibold' : 'border-transparent text-itihasa-muted hover:text-itihasa-charcoal font-medium' }}"
                >
                    Masuk
                </button>
                <button
                    type="button"
                    id="tab-register"
                    onclick="switchAuthMode('register')"
                    class="pb-3 text-xs sm:text-sm text-center border-b-2 transition-colors cursor-pointer {{ $activeMode === 'register' ? 'border-itihasa-terracotta text-itihasa-charcoal font-semibold' : 'border-transparent text-itihasa-muted hover:text-itihasa-charcoal font-medium' }}"
                >
                    Daftar
                </button>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-900 text-xs font-medium border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 rounded-lg bg-rose-50 text-itihasa-terracotta text-xs font-medium border border-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <!-- ========================================================== -->
            <!-- FORM 1: MASUK (LOGIN)                                      -->
            <!-- ========================================================== -->
            <div id="form-login-container" class="{{ $activeMode === 'login' ? '' : 'hidden' }}">
                <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_auth_mode" value="login">

                    <!-- Email -->
                    <div>
                        <label for="login_email" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                            Email
                        </label>
                        <input
                            type="email"
                            id="login_email"
                            name="email"
                            value="{{ $activeMode === 'login' ? old('email') : '' }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal placeholder:text-itihasa-muted/50 focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                        >
                        @if($activeMode === 'login')
                            @error('email')
                                <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <!-- Kata Sandi -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="login_password" class="block text-xs font-medium text-itihasa-charcoal">
                                Kata Sandi
                            </label>
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-itihasa-terracotta hover:underline">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <div class="relative">
                            <input
                                type="password"
                                id="login_password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••••"
                                class="w-full px-3.5 py-2.5 pr-10 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal placeholder:text-itihasa-muted/50 focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                            >
                            <button
                                type="button"
                                onclick="togglePassword('login_password', this)"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-itihasa-muted hover:text-itihasa-charcoal"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @if($activeMode === 'login')
                            @error('password')
                                <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <!-- Ingat Saya -->
                    <div class="pt-0.5">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-itihasa-border text-itihasa-terracotta focus:ring-itihasa-terracotta">
                            <span class="text-xs text-itihasa-muted">Ingat saya</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full py-2.5 px-5 bg-itihasa-terracotta hover:bg-itihasa-terracotta-hover text-white text-sm font-semibold rounded-lg shadow-xs transition-all duration-200 flex items-center justify-center cursor-pointer"
                    >
                        <span>Masuk</span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-5">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-itihasa-border"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="bg-white px-3 text-itihasa-muted">atau</span>
                    </div>
                </div>

                <!-- Google OAuth Button -->
                <a
                    href="{{ route('auth.google') }}"
                    class="w-full py-2.5 px-4 bg-white hover:bg-itihasa-cream border border-itihasa-border text-itihasa-charcoal text-sm font-medium rounded-lg transition-all duration-200 flex items-center justify-center gap-2.5"
                >
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>

                <p class="mt-6 text-center text-xs text-itihasa-muted">
                    Belum punya akun?
                    <button type="button" onclick="switchAuthMode('register')" class="font-semibold text-itihasa-terracotta hover:underline cursor-pointer">
                        Daftar sekarang
                    </button>
                </p>
            </div>

            <!-- ========================================================== -->
            <!-- FORM 2: DAFTAR (REGISTER)                                  -->
            <!-- ========================================================== -->
            <div id="form-register-container" class="{{ $activeMode === 'register' ? '' : 'hidden' }}">
                <form action="{{ route('register.process') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <input type="hidden" name="_auth_mode" value="register">

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="reg_name" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="reg_name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                            placeholder="Nama lengkap Anda"
                            class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal placeholder:text-itihasa-muted/50 focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                        >
                        @error('name')
                            <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="reg_email" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                            Email
                        </label>
                        <input
                            type="email"
                            id="reg_email"
                            name="email"
                            value="{{ $activeMode === 'register' ? old('email') : '' }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal placeholder:text-itihasa-muted/50 focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                        >
                        @if($activeMode === 'register')
                            @error('email')
                                <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <!-- Kata Sandi -->
                    <div>
                        <label for="reg_password" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="reg_password"
                                name="password"
                                data-password-strength="reg-pw-strength"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter (huruf & angka)"
                                class="w-full px-3.5 py-2.5 pr-10 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal placeholder:text-itihasa-muted/50 focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                            >
                            <button
                                type="button"
                                onclick="togglePassword('reg_password', this)"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-itihasa-muted hover:text-itihasa-charcoal"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        <div id="reg-pw-strength" class="mt-2 hidden space-y-1.5">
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
                        @if($activeMode === 'register')
                            @error('password')
                                <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <!-- Konfirmasi Kata Sandi -->
                    <div>
                        <label for="reg_password_confirmation" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                            Konfirmasi Kata Sandi
                        </label>
                        <input
                            type="password"
                            id="reg_password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                            class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal placeholder:text-itihasa-muted/50 focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                        >
                    </div>

                    <!-- Persetujuan -->
                    <div class="pt-0.5">
                        <label class="inline-flex items-start gap-2 cursor-pointer select-none">
                            <input type="checkbox" required class="mt-0.5 w-4 h-4 rounded border-itihasa-border text-itihasa-terracotta focus:ring-itihasa-terracotta">
                            <span class="text-[11px] text-itihasa-muted leading-relaxed">
                                Saya menyetujui <a href="{{ route('terms-conditions') }}" class="text-itihasa-charcoal underline hover:text-itihasa-terracotta">Syarat &amp; Ketentuan</a> serta <a href="{{ route('privacy-policy') }}" class="text-itihasa-charcoal underline hover:text-itihasa-terracotta">Kebijakan Privasi</a>.
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full py-2.5 px-5 bg-itihasa-terracotta hover:bg-itihasa-terracotta-hover text-white text-sm font-semibold rounded-lg shadow-xs transition-all duration-200 flex items-center justify-center cursor-pointer"
                    >
                        <span>Daftar</span>
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-itihasa-muted">
                    Sudah punya akun?
                    <button type="button" onclick="switchAuthMode('login')" class="font-semibold text-itihasa-terracotta hover:underline cursor-pointer">
                        Masuk sekarang
                    </button>
                </p>
            </div>

        </div>
    </main>

    <script>
        function switchAuthMode(mode) {
            const loginForm = document.getElementById('form-login-container');
            const registerForm = document.getElementById('form-register-container');
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');
            const heading = document.getElementById('auth-heading');
            const subtitle = document.getElementById('auth-subtitle');

            if (mode === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');

                heading.textContent = 'Masuk ke Itihasa';
                subtitle.textContent = 'Silakan masuk untuk mengakses e-tiket dan riwayat kunjungan Anda';

                tabLogin.classList.add('border-itihasa-terracotta', 'text-itihasa-charcoal', 'font-semibold');
                tabLogin.classList.remove('border-transparent', 'text-itihasa-muted', 'font-medium');

                tabRegister.classList.remove('border-itihasa-terracotta', 'text-itihasa-charcoal', 'font-semibold');
                tabRegister.classList.add('border-transparent', 'text-itihasa-muted', 'font-medium');
            } else {
                registerForm.classList.remove('hidden');
                loginForm.classList.add('hidden');

                heading.textContent = 'Daftar ke Itihasa';
                subtitle.textContent = 'Buat akun baru untuk memesan tiket museum dan menyimpan riwayat kunjungan Anda';

                tabRegister.classList.add('border-itihasa-terracotta', 'text-itihasa-charcoal', 'font-semibold');
                tabRegister.classList.remove('border-transparent', 'text-itihasa-muted', 'font-medium');

                tabLogin.classList.remove('border-itihasa-terracotta', 'text-itihasa-charcoal', 'font-semibold');
                tabLogin.classList.add('border-transparent', 'text-itihasa-muted', 'font-medium');
            }
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.classList.add('text-itihasa-terracotta');
            } else {
                input.type = 'password';
                btn.classList.remove('text-itihasa-terracotta');
            }
        }
    </script>
</body>
</html>
