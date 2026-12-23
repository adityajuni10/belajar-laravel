<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'j1laravel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col overflow-x-clip bg-slate-50 font-sans text-slate-800 antialiased">

    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex h-16 items-center justify-between gap-4">

                {{-- Kiri: Logo + Menu Desktop --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                        <img
                            src="{{ asset('images/logo_ti.jpg') }}"
                            alt="Logo TI"
                            class="h-9 w-9 rounded-full object-cover ring-1 ring-slate-200"
                        >
                        <span class="text-lg font-bold tracking-tight text-slate-900">j1laravel</span>
                    </a>

                    {{-- Menu Navigasi (Tampil di md ke atas) --}}
                    <div class="hidden items-center gap-1 md:flex">
                        <a
                            href="{{ route('beranda') }}"
                            class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('beranda') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                        >
                            Beranda
                        </a>
                        <a
                            href="{{ route('tentang') }}"
                            class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('tentang') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                        >
                            Tentang
                        </a>
                        <a
                            href="{{ route('kontak') }}"
                            class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('kontak') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                        >
                            Kontak
                        </a>
                    </div>
                </div>

                {{-- Kanan: User Info & Tombol Aksi (Desktop) --}}
                <div class="hidden items-center gap-3 md:flex">
                    @auth
                        <div class="flex flex-col gap-2">
                            {{--
                            <a
                                href="{{ route('password.edit') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-center text-sm font-semibold text-slate-700"
                            >
                                Ganti Password
                            </a>
                            --}}
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full rounded-xl border border-red-100 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600"
                                >
                                    Logout
                                </button>
                            </form>
                        </div>

                    @else
                        <a
                            href="{{ route('login') }}"
                            class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            Login
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700"
                        >
                            Daftar
                        </a>
                    @endauth
                </div>

                {{-- Tombol Hamburger (Hanya muncul di HP / di bawah md) --}}
                <button
                    type="button"
                    id="mobile-menu-btn"
                    onclick="toggleMobileMenu()"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 md:hidden"
                    aria-label="Buka Menu"
                >
                    <svg id="icon-open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="icon-close" class="hidden h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Dropdown Menu Mobile --}}
        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 pb-5 pt-3 md:hidden">
            <div class="space-y-1">
                <a
                    href="{{ route('beranda') }}"
                    class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('beranda') ? 'bg-blue-50 text-blue-600' : 'text-slate-700 hover:bg-slate-50' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('tentang') }}"
                    class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('tentang') ? 'bg-blue-50 text-blue-600' : 'text-slate-700 hover:bg-slate-50' }}"
                >
                    Tentang
                </a>
                <a
                    href="{{ route('kontak') }}"
                    class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('kontak') ? 'bg-blue-50 text-blue-600' : 'text-slate-700 hover:bg-slate-50' }}"
                >
                    Kontak
                </a>
            </div>

            <div class="mt-4 border-t border-slate-100 pt-4">
                @auth
                    <p class="mb-3 px-1 text-xs text-slate-500">
                        Login sebagai <strong class="font-semibold text-slate-800">{{ auth()->user()->name }}</strong>
                    </p>
                    <div class="flex flex-col gap-2">
                        <a
                            href="{{ route('password.edit') }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-center text-sm font-semibold text-slate-700"
                        >
                            Ganti Password
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="w-full rounded-xl border border-red-100 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a
                            href="{{ route('login') }}"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-700"
                        >
                            Login
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="rounded-xl bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white"
                        >
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="flex-1 px-4 py-6 sm:px-6 sm:py-8">
        @yield('konten')
    </main>

    {{-- Footer selalu nempel rapi di bawah --}}
    <footer class="border-t border-slate-200/80 bg-white py-5 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} <span class="font-semibold text-indigo-950">j1laravel</span> — Teknologi Informasi
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Konfirmasi untuk semua form dengan class "form-hapus"
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!form.classList.contains('form-hapus')) return;

            e.preventDefault();

            Swal.fire({
                title: 'Yakin mau hapus pesan ini?',
                text: 'Pesan yang sudah dihapus tidak bisa dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Notifikasi toast otomatis jika ada session('sukses')
        @if (session('sukses'))
            Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: @json(session('sukses')),
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
             @endif
        });
    </script>


    <script>
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
            document.getElementById('icon-open').classList.toggle('hidden');
            document.getElementById('icon-close').classList.toggle('hidden');
        }
    </script>

</body>
</html>