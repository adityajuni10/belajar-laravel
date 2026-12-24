@extends('layouts.app')

@section('judul', 'Login - j1laravel')

@section('konten')
    <div class="mx-auto flex min-h-[75vh] max-w-4xl items-center justify-center py-4">
        <div class="grid w-full grid-cols-1 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm md:grid-cols-12">

            {{-- PANEL KIRI: VISUAL WELCOME BACK --}}
            <div class="relative hidden flex-col justify-between overflow-hidden bg-indigo-950 p-8 text-white md:col-span-5 md:flex">
                <img
                    src="{{ asset('images/vibecode.png') }}"
                    alt="Workspace Coding"
                    class="absolute inset-0 h-full w-full object-cover object-center opacity-45"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-indigo-950 via-indigo-950/75 to-indigo-950/50"></div>

                {{-- Brand Atas --}}
                <div class="relative z-10 flex items-center gap-3">
                    <img
                        src="{{ asset('images/logo_ti.jpg') }}"
                        alt="Logo TI"
                        class="h-10 w-10 rounded-full object-cover ring-2 ring-white/25"
                    >
                    <span class="text-base font-bold tracking-tight">j1laravel</span>
                </div>

                {{-- Teks Tengah / Bawah --}}
                <div class="relative z-10 my-auto py-8 text-center">
                    <h2 class="text-2xl font-bold tracking-tight">Selamat Datang Kembali</h2>
                    <p class="mt-3 text-sm leading-relaxed text-blue-100/90">
                        Masuk menggunakan akunmu untuk mengelola pesan, mengirim lampiran, dan memantau aktivitas terbaru.
                    </p>
                </div>

                <div class="relative z-10 text-center text-xs text-blue-200/75">
                    Teknologi Informasi • Laravel 12
                </div>
            </div>

            {{-- PANEL KANAN: FORM LOGIN --}}
            <div class="p-7 sm:p-10 md:col-span-7">
                <div class="mb-7 text-center md:text-left">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">LOGIN</h1>
                    <p class="mt-1 text-sm text-slate-500">Masukkan email dan password akunmu.</p>
                </div>

                {{-- Alert Sukses / Error Umum --}}
                @if (session('sukses'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('sukses') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Alert Lockout Rate Limiter (tersinkron dengan server saat refresh) --}}
                @if (($lockoutSeconds ?? 0) > 0)
                    <div
                        id="lockout-alert"
                        data-seconds="{{ $lockoutSeconds }}"
                        data-locked-email="{{ $lockoutEmail }}"
                        class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900"
                    >
                        <div class="flex items-start gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.65 18.5h16.7a1 1 0 00.86-1.64l-7.5-13a1 1 0 00-1.72 0z" />
                            </svg>
                            <div class="space-y-2">
                                <p id="lockout-message" class="font-semibold">
                                    Terlalu banyak percobaan login gagal. Silakan tunggu
                                    <span id="lockout-timer" class="inline-block rounded-md bg-amber-200/80 px-2 py-0.5 font-mono font-bold text-amber-950">
                                        {{ sprintf('%02d:%02d', intdiv($lockoutSeconds, 60), $lockoutSeconds % 60) }}
                                    </span>
                                    lagi.
                                </p>
                                <p class="text-xs leading-relaxed text-amber-800">
                                    Masih lupa password untuk akun <strong>{{ $lockoutEmail }}</strong>? Kamu bisa langsung meresetnya sekarang tanpa menunggu.
                                </p>
                                <a
                                    href="{{ route('password.request') }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-amber-700"
                                >
                                    Reset Password via OTP &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $lockoutEmail ?? '') }}"
                            required
                            autofocus
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input Password + Toggle Mata --}}
                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="Masukkan password"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-4 pr-11 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                            >
                            <button
                                type="button"
                                onclick="togglePassword('password')"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600"
                                title="Tampilkan/Sembunyikan Password"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me & Lupa Password --}}
                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-slate-600">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            >
                            <span>Ingat saya</span>
                        </label>

                        <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:underline">
                            Lupa password?
                        </a>
                    </div>
                    {{-- Tombol Submit --}}
                    <button
                        type="submit"
                        id="btn-login"
                        @disabled(($lockoutSeconds ?? 0) > 0 && strtolower(trim((string) old('email', $lockoutEmail ?? ''))) === strtolower(trim((string) ($lockoutEmail ?? ''))))
                        class="w-full cursor-pointer rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 disabled:cursor-not-allowed disabled:bg-slate-400 disabled:hover:bg-slate-400"
                    >
                        Log In
                    </button>
                </form>

                {{-- Link ke Register --}}
                <p class="mt-6 text-center text-sm text-slate-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">
                        Daftar sekarang
                    </a>
                </p>
            </div>

        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        document.addEventListener('DOMContentLoaded', () => {
            const alertBox = document.getElementById('lockout-alert');
            if (!alertBox) return;

            const timerEl = document.getElementById('lockout-timer');
            const messageEl = document.getElementById('lockout-message');
            const btnLogin = document.getElementById('btn-login');
            const emailInput = document.getElementById('email');

            const initialSeconds = parseInt(alertBox.dataset.seconds || '0', 10);
            const lockedEmail = (alertBox.dataset.lockedEmail || '').trim().toLowerCase();
            if (initialSeconds <= 0) return;

            // Pakai timestamp akhir agar tetap akurat walau tab browser sempat pindah/background
            const endTime = Date.now() + (initialSeconds * 1000);

            const formatTime = (totalSeconds) => {
                const menit = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
                const detik = String(totalSeconds % 60).padStart(2, '0');
                return `${menit}:${detik}`;
            };

            const getRemaining = () => Math.max(0, Math.ceil((endTime - Date.now()) / 1000));

            const syncButtonState = (remaining) => {
                if (!btnLogin) return;
                const currentEmail = (emailInput?.value || '').trim().toLowerCase();
                const isSameLockedEmail = lockedEmail !== '' && currentEmail === lockedEmail;
                btnLogin.disabled = remaining > 0 && isSameLockedEmail;
            };

            let intervalId = null;

            const tick = () => {
                const remaining = getRemaining();
                if (timerEl) {
                    timerEl.textContent = formatTime(remaining);
                }

                syncButtonState(remaining);

                if (remaining <= 0) {
                    if (intervalId !== null) {
                        clearInterval(intervalId);
                    }
                    alertBox.classList.remove('border-amber-200', 'bg-amber-50', 'text-amber-900');
                    alertBox.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-800');
                    if (messageEl) {
                        messageEl.textContent = 'Masa tunggu selesai. Kamu sudah bisa mencoba login kembali.';
                    }
                }
            };

            emailInput?.addEventListener('input', () => syncButtonState(getRemaining()));

            tick();
            intervalId = setInterval(tick, 1000);
        });
    </script>
@endsection
