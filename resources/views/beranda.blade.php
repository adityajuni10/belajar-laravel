@extends('layouts.app')

@section('judul', 'Beranda - Belajar Laravel')

@section('konten')
    <h1>Halo, {{ $nama }}!</h1>
    <p>Roadmap belajar Laravel hari ini (klik untuk lihat detail):</p>

    <ul>
        @foreach ($materi as $id => $item)
            <li>
                <a href="{{ route('materi.detail', $id) }}">
                    {{ $item['judul'] }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection