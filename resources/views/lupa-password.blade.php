@extends('layouts.app')

@section('judul', 'Lupa Password - j1laravel')

@section('konten')
    <div class="mx-auto flex min-h-[75vh] max-w-md items-center justify-center py-4">
        <div class="w-full overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

            {{-- Header Kartu --}}
            <div class="bg-gradient-to-br from-indigo-950 via-blue-900 to-sky-700 p-7 text-center text-white">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-xs">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold tracking-tight">Lupa Password?</h1>
                <p class="mt-1.5 text-xs leading-relaxed text-blue-100">
                    Masukkan email akunmu yang terdaftar. Kami akan mengirimkan kode OTP 6 digit untuk mereset password.
                </p>
            </div>

            {{-- Form Input Email --}}
            <div class="p-7">
                <form action="{{ route('password.otp.send') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Email Terdaftar
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-200"
                    >
                        Kirim Kode OTP
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 transition hover:text-blue-600">
                        &larr; Kembali ke halaman Login
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
