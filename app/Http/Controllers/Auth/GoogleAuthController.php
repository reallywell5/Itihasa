<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()
                ->route('login')
                ->with('error', 'Login dengan Google belum dikonfigurasi oleh administrator.');
        }

        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        $redirectUri = $this->resolveRedirectUri();

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function callback(Request $request): RedirectResponse
    {
        $expectedState = session()->pull('google_oauth_state');
        $receivedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($request->filled('error') || $code === '' || ! $expectedState || ! hash_equals($expectedState, $receivedState)) {
            return redirect()
                ->route('login')
                ->with('error', 'Autentikasi Google dibatalkan atau tidak valid. Silakan coba lagi.');
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $this->resolveRedirectUri(),
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]);

        if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
            return redirect()
                ->route('login')
                ->with('error', 'Gagal memverifikasi token Google. Silakan coba lagi.');
        }

        $userResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $userResponse->successful() || ! $userResponse->json('email')) {
            return redirect()
                ->route('login')
                ->with('error', 'Gagal mengambil informasi akun Google Anda.');
        }

        $googleId = (string) $userResponse->json('sub');
        $email = strtolower((string) $userResponse->json('email'));
        $name = trim((string) ($userResponse->json('name') ?: explode('@', $email)[0]));
        $emailVerified = (bool) $userResponse->json('email_verified', true);

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if (! $user->google_id && $googleId !== '') {
                $user->google_id = $googleId;
            }
            if ($emailVerified && ! $user->hasVerifiedEmail()) {
                $user->email_verified_at = now();
            }
            $user->save();
        } else {
            $user = User::create([
                'name' => strip_tags($name),
                'email' => $email,
                'google_id' => $googleId !== '' ? $googleId : null,
                'password' => Hash::make(Str::random(32)),
                'role' => 'visitor',
            ]);

            if ($emailVerified) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->hasAdminAccess()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isPetugas()) {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->intended(route('user.home'))
            ->with('success', 'Berhasil masuk dengan akun Google.');
    }

    private function resolveRedirectUri(): string
    {
        $configured = (string) config('services.google.redirect', '/auth/google/callback');

        if (str_starts_with($configured, 'http://') || str_starts_with($configured, 'https://')) {
            return $configured;
        }

        return url($configured);
    }
}
