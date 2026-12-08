@extends('layouts.app')

@section('judul', 'Edit Pesan - Belajar Laravel')

@section('konten')
    <h1>Edit Pesan</h1>

    <form action="{{ route('pesan.update', $pesan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 12px;">
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $pesan->nama) }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
            @error('nama')
                <small style="color: #dc2626;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label for="pesan">Pesan:</label><br>
            <textarea id="pesan" name="pesan" rows="4" style="width: 100%; padding: 8px; box-sizing: border-box;">{{ old('pesan', $pesan->pesan) }}</textarea>
            @error('pesan')
                <small style="color: #dc2626;">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" style="background: #0f172a; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer;">
            Simpan Perubahan
        </button>
        <a href="{{ route('kontak') }}" style="margin-left: 12px; color: #64748b; text-decoration: none;">Batal</a>
    </form>
@endsection