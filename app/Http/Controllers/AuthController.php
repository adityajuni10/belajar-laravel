<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 60;

    private static function throttleKey(string $email, ?string $ip): string
    {
        return 'login:' . Str::transliterate(Str::lower(trim($email))) . '|' . ($ip ?? 'unknown');
    }

    public static function clearLoginLockout(Request $request, string $email): void
    {
        $normalizedEmail = Str::lower(trim($email));
        RateLimiter::clear(self::throttleKey($normalizedEmail, $request->ip()));

        if ($request->session()->get('login_lockout_email') === $normalizedEmail) {
            $request->session()->forget('login_lockout_email');
        }
    }
    public function showregister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda');
    }

    public function showLogin(Request $request)
    {
        $lockoutSeconds = 0;
        $lockoutEmail = $request->session()->get('login_lockout_email');

        if ($lockoutEmail) {
            $key = self::throttleKey($lockoutEmail, $request->ip());

            if (RateLimiter::tooManyAttempts($key, self::MAX_LOGIN_ATTEMPTS)) {
                $lockoutSeconds = RateLimiter::availableIn($key);
            }

            if ($lockoutSeconds <= 0) {
                $request->session()->forget('login_lockout_email');
                $lockoutEmail = null;
            }
        }

        return view('auth.login', compact('lockoutSeconds', 'lockoutEmail'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = Str::lower(trim($credentials['email']));
        $key = self::throttleKey($email, $request->ip());

        // 1. Cek apakah kombinasi email + IP ini sedang dalam masa tunggu
        if (RateLimiter::tooManyAttempts($key, self::MAX_LOGIN_ATTEMPTS)) {
            if (RateLimiter::availableIn($key) > 0) {
                $request->session()->put('login_lockout_email', $email);

                return redirect()->route('login')
                    ->onlyInput('email', 'remember');
            }
        }

        // 2. Coba autentikasi (beserta fitur "Ingat saya" / remember me)
        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            RateLimiter::clear($key);
            $request->session()->forget('login_lockout_email');
            $request->session()->regenerate();

            return redirect()->intended(route('beranda'));
        }

        // 3. Jika gagal, tambahkan hitungan kegagalan
        $attempts = RateLimiter::hit($key, self::LOCKOUT_SECONDS);

        if ($attempts >= self::MAX_LOGIN_ATTEMPTS) {
            // Mulai timer tunggu penuh 60 detik sejak kegagalan ke-5
            RateLimiter::clear($key);
            RateLimiter::increment($key, self::LOCKOUT_SECONDS, self::MAX_LOGIN_ATTEMPTS);

            $request->session()->put('login_lockout_email', $email);

            return redirect()->route('login')
                ->onlyInput('email', 'remember');
        }

        // Bersihkan status lockout email lain jika user sedang mencoba email berbeda
        if ($request->session()->get('login_lockout_email') !== $email) {
            $request->session()->forget('login_lockout_email');
        }

        $sisaPercobaan = self::MAX_LOGIN_ATTEMPTS - $attempts;

        return back()->withErrors([
            'email' => "Email atau password salah. Sisa percobaan: {$sisaPercobaan} kali.",
        ])->onlyInput('email', 'remember');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
