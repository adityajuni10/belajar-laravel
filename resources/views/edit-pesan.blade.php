@extends('layouts.app')

@section('judul', 'Edit Pesan - Belajar Laravel')

@section('konten')
    <h1>Edit Pesan</h1>

    <form action="{{ route('pesan.update', $pesan->id) }}" method="POST" enctype="multipart/form-data">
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

        <div style="margin-bottom: 14px;">
    <label style="display: block; font-weight: bold; margin-bottom: 6px;">Gambar Lampiran</label>

            {{-- Tampilkan gambar lama jika pesan ini punya gambar --}}
            @if ($pesan->gambar)
                <div style="margin-bottom: 8px;">
                    <img
                        src="{{ asset('storage/' . $pesan->gambar) }}"
                        alt="Gambar saat ini"
                        style="max-width: 220px; border-radius: 6px; display: block; margin-bottom: 6px;"
                    >
                    <label style="color: #dc2626; cursor: pointer;">
                        <input type="checkbox" name="hapus_gambar" value="1">
                        Hapus gambar saat ini
                    </label>
                </div>
            @endif

            {{-- Input untuk ganti gambar atau upload baru --}}
            <input type="file" name="gambar" accept="image/*">
            <small style="display: block; color: #64748b; margin-top: 4px;">
                Biarkan kosong jika tidak ingin mengganti gambar. (JPG/PNG/WEBP, maks 2MB)
            </small>

            @error('gambar')
                <div style="color: #dc2626; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" style="background: #0f172a; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer;">
            Simpan Perubahan
        </button>
        <a href="{{ route('kontak') }}" style="margin-left: 12px; color: #64748b; text-decoration: none;">Batal</a>
    </form>
@endsection