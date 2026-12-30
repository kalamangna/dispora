<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    private const GENERIC_ERROR = 'Username atau kata sandi tidak sesuai. Periksa kembali penulisan huruf besar dan kecil.';

    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:64'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.max' => 'Kata sandi terlalu panjang.',
        ]);

        $username = trim($validated['username']);
        $throttleKey = $this->throttleKey($username, $request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['username' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik."])
                ->onlyInput('username');
        }

        $credentials = [
            'username' => $username,
            'password' => $validated['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            AuditLog::record(
                AuditLog::MODULE_AUTH,
                AuditLog::ACTION_LOGIN_FAILED,
                'Percobaan masuk gagal.',
                attemptedUsername: $username,
            );

            return back()
                ->withErrors(['username' => self::GENERIC_ERROR])
                ->onlyInput('username');
        }

        $user = Auth::user();
        if (! $user?->hasAdminAccess()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            AuditLog::record(
                AuditLog::MODULE_AUTH,
                AuditLog::ACTION_LOGIN_FAILED,
                'Gagal masuk: akun tanpa akses admin.',
                attemptedUsername: $username,
            );

            return back()
                ->withErrors(['username' => self::GENERIC_ERROR])
                ->onlyInput('username');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        AuditLog::record(
            AuditLog::MODULE_AUTH,
            AuditLog::ACTION_LOGIN,
            'Masuk ke panel admin.',
            actor: $user,
        );

        return redirect()->intended(route('admin.posts.index'));
    }

    private function throttleKey(string $username, Request $request): string
    {
        return Str::transliterate(Str::lower($username).'|'.$request->ip());
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user !== null) {
            AuditLog::record(
                AuditLog::MODULE_AUTH,
                AuditLog::ACTION_LOGOUT,
                'Keluar dari panel admin.',
                actor: $user,
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah keluar dari panel admin.');
    }
}
