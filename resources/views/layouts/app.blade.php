<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('judul', 'Belajar Laravel')</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f8fafc; color: #1e293b; }
        nav { background: #0f172a; padding: 14px 24px; display: flex; gap: 20px; }
        nav a { color: #cbd5e1; text-decoration: none; font-weight: 600; }
        nav a:hover { color: #ffffff; }
        main { max-width: 800px; margin: 32px auto; padding: 24px; background: #ffffff; border-radius: 8px; }
        footer { text-align: center; color: #64748b; padding: 16px; font-size: 14px; }
    </style>
</head>
<body>
    <nav style="align-items: center;">
        <a href="{{ route('beranda') }}" style="{{ request()->routeIs('beranda') ? 'color: #38bdf8;' : '' }}">Beranda</a>
        <a href="{{ route('tentang') }}" style="{{ request()->routeIs('tentang') ? 'color: #38bdf8;' : '' }}">Tentang</a>
        <a href="{{ route('kontak') }}" style="{{ request()->routeIs('kontak') ? 'color: #38bdf8;' : '' }}">Kontak</a>

        <div style="margin-left: auto; display: flex; gap: 16px; align-items: center;">
            @auth
                <span style="color: #94a3b8; font-size: 14px;">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="background: #dc2626; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: 600;">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" style="{{ request()->routeIs('login') ? 'color: #38bdf8;' : '' }}">Login</a>
                <a href="{{ route('register') }}" style="{{ request()->routeIs('register') ? 'color: #38bdf8;' : '' }}">Register</a>
            @endauth
        </div>
    </nav>

    <main>
        @yield('konten')
    </main>

    <footer>
        &copy; 2026 Belajar Laravel
    </footer>
</body>
</html>