@extends('layouts.app')

@section('judul', 'Tentang - Belajar Laravel')

@section('konten')
    <h1>Halaman Tentang</h1>
    <p>Project ini dibuat oleh <strong>{{ $pembuat }}</strong> ({{ $prodi }}).</p>
    <p>Teknologi yang dipakai: {{ implode(', ', $stack) }}.</p>
@endsection