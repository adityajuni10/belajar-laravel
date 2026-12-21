@extends('layouts.app')

@section('judul', 'Tentang - j1laravel')

@section('konten')
    <div class="mx-auto max-w-6xl space-y-8">

        {{-- BAGIAN 1: HEADER TENTANG PROJECT --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-950 via-blue-900 to-sky-700 p-7 text-white shadow-sm sm:p-10">
            <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-2xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium backdrop-blur-xs">
                        <span class="h-2 w-2 rounded-full bg-sky-300"></span>
                        Tentang Aplikasi • j1laravel
                    </div>

                    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                        Dibangun untuk belajar modern web development dengan Laravel 12.
                    </h1>

                    <p class="mt-3 text-sm leading-relaxed text-blue-100">
                        <strong class="font-semibold text-white">j1laravel</strong> adalah aplikasi web manajemen pesan dan ruang diskusi sederhana yang menerapkan arsitektur MVC, autentikasi pengguna, pengelolaan file gambar, serta tampilan antarmuka bersih berbasis Tailwind CSS.
                    </p>
                </div>

                <div class="hidden shrink-0 md:block">
                    <img
                        src="{{ asset('images/logo_ti.jpg') }}"
                        alt="Logo TI"
                        class="h-24 w-24 rounded-full object-cover shadow-lg ring-2 ring-white/25"
                    >
                </div>
            </div>
        </div>

        {{-- BAGIAN 2: PROFIL PENGEMBANG & TECH STACK --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">

            {{-- Kartu Kiri: Profil Pengembang --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 md:col-span-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-950 text-xl font-bold text-white shadow-xs">
                        {{ strtoupper(substr($pembuat, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Pengembang</p>
                        <h2 class="text-xl font-bold text-slate-900">{{ $pembuat }}</h2>
                        <p class="text-sm text-slate-500">{{ $prodi }}</p>
                    </div>
                </div>

                <p class="mt-5 text-sm leading-relaxed text-slate-600">
                    Project ini dikembangkan sebagai bagian dari eksplorasi backend dan fullstack web development di lingkungan Jurusan Teknologi Informasi—mulai dari perancangan routing, relasi database Eloquent, validasi form, hingga penyusunan antarmuka responsif.
                </p>

                <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-5">
                    <a
                        href="{{ route('kontak') }}"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700"
                    >
                        Coba Kirim Pesan
                    </a>
                    <a
                        href="{{ route('beranda') }}"
                        class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                    >
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

            {{-- Kartu Kanan: Tech Stack --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 md:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Teknologi</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">Tech Stack Utama</h2>
                <p class="mt-1 text-xs text-slate-500">Fondasi yang digunakan untuk menjalankan j1laravel</p>

                <div class="mt-5 flex flex-wrap gap-2.5">
                    @foreach ($stack as $item)
                        <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-semibold text-slate-800 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                            {{ $item }}
                        </span>
                    @endforeach
                </div>

                <div class="mt-6 rounded-2xl border border-slate-100 bg-slate-50/80 p-4 text-xs leading-relaxed text-slate-600">
                    Seluruh halaman memakai layout induk <code class="rounded bg-white px-1.5 py-0.5 font-semibold text-indigo-950">layouts.app</code> agar navigasi, gaya kartu, dan warna tetap konsisten di setiap menu.
                </div>
            </div>

        </div>

        {{-- BAGIAN 3: FITUR YANG SUDAH DIBANGUN --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">Fitur Utama Aplikasi</h2>
                <p class="text-xs text-slate-500">Ringkasan modul yang sudah aktif dan berjalan di sistem</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Fitur 1 --}}
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-5 transition hover:border-blue-200 hover:bg-white">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Autentikasi & Akses</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Proteksi edit dan hapus pesan sehingga hanya pemilik akun yang bisa mengelola pesannya sendiri.
                    </p>
                </div>

                {{-- Fitur 2 --}}
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-5 transition hover:border-blue-200 hover:bg-white">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">CRUD & Upload Gambar</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Kirim, ubah, dan hapus pesan lengkap dengan lampiran foto yang otomatis tersimpan di storage publik.
                    </p>
                </div>

                {{-- Fitur 3 --}}
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-5 transition hover:border-blue-200 hover:bg-white">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Pencarian & Pagination</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Filter pesan berdasarkan nama atau isi pesan dengan pilihan jumlah tampilan per halaman yang fleksibel.
                    </p>
                </div>

                {{-- Fitur 4 --}}
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-5 transition hover:border-blue-200 hover:bg-white">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Mini Dashboard</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Ringkasan statistik pesan, jumlah pengguna terdaftar, dan preview 3 pesan terbaru secara real-time.
                    </p>
                </div>
            </div>
        </div>

    </div>
@endsection
