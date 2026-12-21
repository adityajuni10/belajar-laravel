@extends('layouts.app')

@section('judul', 'Beranda - j1laravel')

@section('konten')
    <div class="mx-auto max-w-6xl space-y-8">

        {{-- BAGIAN 1: HERO / SAPAAN DASHBOARD --}}
        <div class="relative overflow-hidden rounded-3xl bg-indigo-950 p-7 text-white shadow-sm sm:p-10">
            {{-- Layer 1: Background Gambar vibecode.png --}}
            <img
                src="{{ asset('images/vibecode.png') }}"
                alt="Background Vibe Coding"
                class="absolute inset-0 h-full w-full object-cover object-[50%_25%]"
            >

            {{-- Layer 2: Overlay Gradasi (kiri gelap agar teks jelas, tengah-kanan lebih transparan) --}}
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-950/95 via-indigo-950/55 to-slate-950/35"></div>

            {{-- Layer 3: Konten Utama di atas gambar (z-10) --}}
            <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium backdrop-blur-xs">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Teknologi Informasi • Laravel 12
                    </div>

                    @auth
                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                            Selamat datang kembali, {{ auth()->user()->name }}!
                        </h1>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100">
                            Pantau ringkasan pesan masuk terbaru atau langsung kirim pesan dan lampiran baru di ruang diskusi <strong class="font-semibold text-white">j1laravel</strong>.
                        </p>
                    @else
                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                            Selamat datang di j1laravel
                        </h1>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100">
                            Aplikasi web manajemen pesan & ruang diskusi berbasis Laravel 12. Masuk ke akunmu untuk mengirim, mengedit, dan mengelola pesan.
                        </p>
                    @endauth

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('kontak') }}"
                            class="rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-indigo-950 shadow-xs transition hover:bg-blue-50"
                        >
                            + Kirim Pesan Baru
                        </a>

                        @auth
                            <a
                                href="{{ route('tentang') }}"
                                class="rounded-xl border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/20"
                            >
                                Tentang Project
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="rounded-xl border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/20"
                            >
                                Login Sekarang
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Logo TI di sisi kanan --}}
                <div class="hidden shrink-0 md:block">
                        <img
                            src="{{ asset('images/logo_ti.jpg') }}"
                            alt="Logo TI"
                            class="h-24 w-24 rounded-full object-cover shadow-md"
                        >
                    </div>
                </div>
            </div>

        {{-- BAGIAN 2: KARTU STATISTIK REAL-TIME --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            {{-- Stat 1: Total Pesan --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-blue-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pesan</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalPesan }}</p>
                <p class="mt-1 text-xs text-slate-500">Tersimpan di database</p>
            </div>

            {{-- Stat 2: Pengguna Terdaftar --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-blue-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pengguna</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalUser }}</p>
                <p class="mt-1 text-xs text-slate-500">Akun aktif terdaftar</p>
            </div>

            {{-- Stat 3: Pesan Kamu --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-blue-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pesan Kamu</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                @auth
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ $pesanSaya }}</p>
                    <p class="mt-1 text-xs text-slate-500">Dikirim oleh {{ auth()->user()->email }}</p>
                @else
                    <p class="mt-3 text-3xl font-bold text-slate-400">-</p>
                    <p class="mt-1 text-xs text-slate-500">
                        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Login</a> untuk melihat statistikmu
                    </p>
                @endauth
            </div>
        </div>

        {{-- BAGIAN 3: PREVIEW PESAN TERBARU --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Pesan Terbaru</h2>
                    <p class="text-xs text-slate-500">3 aktivitas pesan terakhir yang masuk ke sistem</p>
                </div>

                <a
                    href="{{ route('kontak') }}"
                    class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                >
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 items-start gap-4 md:grid-cols-3">
                @forelse ($pesanTerbaru as $item)
                    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 transition hover:border-blue-200 hover:bg-white">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 overflow-hidden">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-xs font-bold text-white">
                                    {{ strtoupper(substr($item->nama, 0, 1)) }}
                                </div>
                                <div class="truncate">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $item->nama }}</p>
                                    @if ($item->user)
                                        <p class="truncate text-xs text-sky-600">{{ $item->user->email }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-slate-700">
                            {{ $item->pesan }}
                        </p>

                        <div class="mt-3 flex items-center justify-between border-t border-slate-200/70 pt-2.5 text-xs text-slate-400">
                            <span>{{ $item->created_at->diffForHumans() }}</span>

                            @if ($item->gambar)
                                <span class="rounded-md bg-blue-50 px-2 py-0.5 font-medium text-blue-600">
                                    Ada gambar
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                        Belum ada pesan yang masuk. Yuk jadi yang pertama kirim pesan di halaman Kontak!
                    </div>
                @endforelse
            </div>
        </div>

    </div>
@endsection
