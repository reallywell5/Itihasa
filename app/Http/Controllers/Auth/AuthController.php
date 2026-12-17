<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $this->storeIntendedUrlIfNeeded($request);

        return view('auth.login');
    }

    public function showRegister(Request $request)
    {
        $this->storeIntendedUrlIfNeeded($request);

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z\s]+$/',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf dan spasi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $user = User::create([
            'name' => strip_tags($request->name),
            'email' => strtolower($request->email),
            'role' => 'visitor', // <-- role visitor
            'password' => Hash::make($request->password),
        ]);

        rescue(fn () => $user->sendEmailVerificationNotification());

        session()->forget('url.intended');

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun yang baru Anda daftarkan.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $this->ensureIsNotRateLimited($request);

        $credentials = [
            'email' => strtolower($request->email),
            'password' => $request->password,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey($request), 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));

        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect berdasarkan role (Admin, Super Admin, dan Staff selalu masuk ke dashboard masing-masing)
        if (in_array($user->role, ['super_admin', 'admin'])) {
            session()->forget('url.intended');

            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'staff') {
            session()->forget('url.intended');

            return redirect()->route('petugas.dashboard');
        }

        // Pastikan pengunjung (visitor) tidak pernah diarahkan ke halaman khusus Admin/Petugas
        $intended = (string) session('url.intended', '');
        $intendedPath = $intended !== '' ? (parse_url($intended, PHP_URL_PATH) ?: '') : '';
        if (str_starts_with($intendedPath, '/admin') || str_starts_with($intendedPath, '/petugas')) {
            session()->forget('url.intended');
        }

        // Halaman terakhir yang dibuka HANYA diperuntukkan bagi pengunjung (visitor)
        return redirect()->intended(route('user.home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function ensureIsNotRateLimited(Request $request)
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => 'Terlalu banyak percobaan login. Coba lagi dalam '.$seconds.' detik.',
        ]);
    }

    private function throttleKey(Request $request)
    {
        return Str::lower($request->email).'|'.$request->ip();
    }

    /**
     * Simpan halaman terakhir yang dibuka user sebagai intended URL
     * jika belum ada intended URL yang ditetapkan oleh middleware auth.
     */
    private function storeIntendedUrlIfNeeded(Request $request): void
    {
        if (session()->has('url.intended')) {
            return;
        }

        $previous = url()->previous();
        $appUrl = rtrim(url('/'), '/');

        if (! $previous || ! str_starts_with($previous, $appUrl)) {
            return;
        }

        $path = parse_url($previous, PHP_URL_PATH) ?: '/';
        $excludedPaths = ['/login', '/register', '/logout'];

        if (
            ! in_array($path, $excludedPaths, true)
            && ! str_starts_with($path, '/admin')
            && ! str_starts_with($path, '/petugas')
        ) {
            session()->put('url.intended', $previous);
        }
    }
}
