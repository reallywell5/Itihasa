<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — Itihasa</title>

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
                    Lupa Kata Sandi
                </h1>
                <p class="text-xs text-itihasa-muted mt-1.5 leading-relaxed">
                    Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
                </p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-900 text-xs font-medium border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium text-itihasa-charcoal mb-1.5">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full px-3.5 py-2.5 bg-white border border-itihasa-border rounded-lg text-sm text-itihasa-charcoal placeholder:text-itihasa-muted/50 focus:outline-none focus:border-itihasa-terracotta focus:ring-2 focus:ring-itihasa-terracotta/15 transition"
                    >
                    @error('email')
                        <p class="text-xs text-itihasa-terracotta mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full py-2.5 px-5 bg-itihasa-terracotta hover:bg-itihasa-terracotta-hover text-white text-sm font-semibold rounded-lg shadow-xs transition-all duration-200 cursor-pointer"
                >
                    Kirim Tautan Reset
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-itihasa-muted">
                Ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="font-semibold text-itihasa-terracotta hover:underline">
                    Masuk sekarang
                </a>
            </p>
        </div>
    </main>

</body>
</html>
