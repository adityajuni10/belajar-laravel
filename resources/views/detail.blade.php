@extends('layouts.app')

@section('judul', $materi['judul'])

@section('konten')
    <h1>{{ $materi['judul'] }}</h1>
    <p>{{ $materi['deskripsi'] }}</p>

    <a href="{{ route('beranda') }}">&larr; Kembali ke Beranda</a>
@endsection