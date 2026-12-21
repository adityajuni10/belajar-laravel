@extends('layouts.app')

@section('judul', 'Daftar Akun - j1laravel')

@section('konten')
    <div class="mx-auto flex min-h-[78vh] max-w-5xl items-center justify-center py-4">
        <div class="grid w-full grid-cols-1 gap-6 rounded-3xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4 md:grid-cols-12">

            {{-- PANEL KIRI: KARTU VISUAL BERBINGKAI (SEPERTI REFERENSI) --}}
            <div class="relative hidden min-h-[500px] flex-col justify-between overflow-hidden rounded-2xl bg-indigo-950 p-7 text-white md:col-span-5 md:flex">
                <img
                    src="{{ asset('images/vibecode.png') }}"
                    alt="Workspace Developer"
                    class="absolute inset-0 h-full w-full object-cover object-[50%_25%] opacity-60"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-indigo-950 via-indigo-950/55 to-indigo-950/35"></div>

                {{-- Baris Atas: Logo & Pill Back to Website --}}
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <img
                            src="{{ asset('images/logo_ti.jpg') }}"
                            alt="Logo TI"
                            class="h-9 w-9 rounded-full object-cover ring-2 ring-white/25"
                        >
                        <span class="text-sm font-bold tracking-tight">j1laravel</span>
                    </div>

                    <a
                        href="{{ route('beranda') }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-medium text-white backdrop-blur-xs transition hover:bg-white/20"
                    >
                        Beranda &rarr;
                    </a>
                </div>

                {{-- Baris Bawah: Tagline & Indikator Garis --}}
                <div class="relative z-10">
                    <h2 class="text-2xl font-bold leading-snug tracking-tight">
                        Bangun Ruang Diskusi,<br>Kelola Pesan Lebih Rapi.
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-blue-100/85">
                        Satu akun untuk mengirim pesan, mengunggah lampiran gambar, dan memantau statistik di j1laravel.
                    </p>

                    <div class="mt-5 flex items-center gap-2">
                        <span class="h-1 w-8 rounded-full bg-white"></span>
                        <span class="h-1 w-4 rounded-full bg-white/35"></span>
                        <span class="h-1 w-4 rounded-full bg-white/35"></span>
                    </div>
                </div>
            </div>

            {{-- PANEL KANAN: FORM CREATE AN ACCOUNT --}}
            <div class="flex flex-col justify-center px-4 py-6 sm:px-8 md:col-span-7">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Buat Akun Baru
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">
                            Log in
                        </a>
                    </p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="mt-7 space-y-4">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Masukkan nama lengkap"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password & Konfirmasi Password --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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
                                    placeholder="Minimal 8 karakter"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-4 pr-11 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                                >
                                <button
                                    type="button"
                                    onclick="togglePassword('password')"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600"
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

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                                Konfirmasi Password
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    required
                                    placeholder="Ulangi password"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-4 pr-11 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                                >
                                <button
                                    type="button"
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Submit --}}
                    <button
                        type="submit"
                        class="mt-2 w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-200"
                    >
                        Buat Akun
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
@endsection
