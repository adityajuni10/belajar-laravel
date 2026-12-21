@extends('layouts.app')

@section('judul', 'Kontak - j1laravel')

@section('konten')
    <div class="mx-auto w-full max-w-6xl min-w-0 space-y-6 sm:space-y-10">

        {{-- BAGIAN 1: SPLIT-SCREEN CARD --}}
        <div class="grid grid-cols-1 gap-4 overflow-hidden rounded-3xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5 lg:grid-cols-2 lg:gap-6 lg:p-6">

            {{-- Sisi Kiri: Brand Header + Form Kirim Pesan --}}
            <div class="flex min-w-0 flex-col justify-center px-2 py-4 sm:px-6 lg:px-10">
                {{-- Logo TI + Tulisan j1laravel --}}
                <div class="mb-6 flex items-center gap-3 sm:mb-8">
                    <img
                        src="{{ asset('images/logo_ti.jpg') }}"
                        alt="Logo TI"
                        class="h-11 w-11 shrink-0 rounded-full object-cover shadow-xs"
                    >
                    <span class="text-2xl tracking-tight text-indigo-950">
                        <span class="font-bold">j1</span><span class="font-light text-slate-600">laravel</span>
                    </span>
                </div>

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">Kirim Pesan</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Tulis masukan, pertanyaan, atau lampirkan gambar ke daftar pesan masuk.
                    </p>
                </div>

                @if (session('sukses'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('sukses') }}
                    </div>
                @endif

                <form action="{{ route('kontak.kirim') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="nama" class="mb-1.5 block text-xs font-semibold text-slate-700">Nama</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', auth()->user()?->name) }}"
                            placeholder="Masukkan namamu"
                            class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/15"
                        >
                        @error('nama')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pesan" class="mb-1.5 block text-xs font-semibold text-slate-700">Pesan</label>
                        <textarea
                            id="pesan"
                            name="pesan"
                            rows="4"
                            placeholder="Tulis pesanmu di sini..."
                            class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/15"
                        >{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gambar" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Lampiran Gambar <span class="font-normal text-slate-400">(Opsional, maks 2MB)</span>
                        </label>
                        <input
                            type="file"
                            id="gambar"
                            name="gambar"
                            accept="image/*"
                            class="block w-full min-w-0 max-w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-l-xl file:border-0 file:bg-indigo-950 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-900 sm:file:px-4"
                        >
                        @error('gambar')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full cursor-pointer rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700 active:scale-[0.99]"
                        >
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Panel Foto: Tampil di atas form saat HP, pindah ke kanan saat laptop --}}
            <div class="relative order-first h-52 min-w-0 overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-950 via-blue-900 to-sky-700 sm:h-64 lg:order-last lg:h-auto lg:min-h-[480px]">
                <img
                    src="{{ asset('images/sule_remake.png') }}"
                    alt="Workspace j1laravel"
                    onerror="this.style.display='none'"
                    class="h-full w-full object-cover object-center"
                >
                {{-- Overlay halus di bagian bawah foto --}}
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white lg:bottom-6 lg:left-6 lg:right-6">
                    <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-medium backdrop-blur-xs">
                        Teknologi Informasi • Laravel 12
                    </span>
                    <p class="mt-2 text-base font-semibold leading-snug lg:text-lg">
                        Ruang diskusi & pesan masuk project j1laravel.
                    </p>
                </div>
            </div>
        </div>

        {{-- BAGIAN 2: DAFTAR PESAN MASUK --}}
        <div class="min-w-0 overflow-hidden rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-8">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-xl font-bold text-slate-900">Daftar Pesan Masuk</h2>
                    <p class="text-xs text-slate-500">Menampilkan {{ $daftarPesan->count() }} dari total {{ $daftarPesan->total() }} pesan</p>
                </div>
            </div>

            {{-- Bar Pencarian & Per Page --}}
            <form action="{{ route('kontak') }}" method="GET" class="mb-6 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
                <input
                    type="text"
                    name="cari"
                    value="{{ $cari }}"
                    placeholder="Cari nama atau isi pesan..."
                    class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/15 sm:flex-1"
                >

                <div class="flex flex-wrap items-center gap-2 sm:contents">
                    <select
                        name="per_page"
                        onchange="this.form.submit()"
                        class="min-w-0 flex-1 cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:outline-none sm:flex-none sm:px-3.5"
                    >
                        @foreach ($opsiPerPage as $jumlah)
                            <option value="{{ $jumlah }}" @selected($perPage == $jumlah)>
                                Tampilkan {{ $jumlah }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="submit"
                        class="cursor-pointer rounded-xl bg-indigo-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-900"
                    >
                        Cari
                    </button>

                    @if ($cari || $perPage != 10)
                        <a
                            href="{{ route('kontak') }}"
                            class="rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-100"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- List Kartu Pesan --}}
            <div class="columns-1 gap-4 space-y-4 md:columns-2">
                @forelse ($daftarPesan as $item)
                    <div class="flex min-w-0 break-inside-avoid flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 transition hover:border-blue-200 hover:bg-white hover:shadow-xs sm:p-5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    {{-- Avatar Inisial Otomatis --}}
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-xs font-bold text-white">
                                        {{ strtoupper(substr($item->nama, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $item->nama }}</p>
                                        @if ($item->user)
                                            <p class="truncate text-xs text-sky-600">{{ $item->user->email }}</p>
                                        @endif
                                    </div>
                                </div>
                                <span class="shrink-0 text-xs text-slate-400">
                                    {{ $item->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <p class="mt-3 break-words text-sm leading-relaxed text-slate-700">{{ $item->pesan }}</p>

                            @if ($item->gambar)
                                <div class="mt-3 overflow-hidden rounded-xl border border-slate-200">
                                    <img
                                        src="{{ asset('storage/' . $item->gambar) }}"
                                        alt="Lampiran pesan"
                                        class="max-h-56 w-full object-cover"
                                    >
                                </div>
                            @endif
                        </div>

                        @if (auth()->check() && auth()->id() === $item->user_id)
                            <div class="mt-4 flex items-center gap-4 border-t border-slate-200/70 pt-3">
                                <a
                                    href="{{ route('pesan.edit', $item->id) }}"
                                    class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline"
                                >
                                    Edit
                                </a>

                                <form action="{{ route('pesan.hapus', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="cursor-pointer text-xs font-semibold text-red-600 hover:text-red-700 hover:underline"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                        {{ $cari ? "Tidak ada pesan yang cocok dengan \"{$cari}\"." : 'Belum ada pesan yang masuk.' }}
                    </div>
                @endforelse
            </div>

            @if ($daftarPesan->hasPages())
                <div class="mt-6 overflow-x-auto">
                    {{ $daftarPesan->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection