@extends('layouts.app')

@section('judul', 'Login - Belajar Laravel')

@section('konten')
    <h1>Login</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div style="margin-bottom: 12px;">
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
            @error('email') <small style="color: #dc2626;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" style="width: 100%; padding: 8px; box-sizing: border-box;">
            @error('password') <small style="color: #dc2626;">{{ $message }}</small> @enderror
        </div>

        <button type="submit" style="background: #0f172a; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer;">
            Masuk
        </button>
    </form>

    <p style="margin-top: 16px; font-size: 14px;">
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
@endsection