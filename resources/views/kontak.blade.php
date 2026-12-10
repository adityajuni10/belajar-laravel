@extends('layouts.app')

@section('judul', 'Kontak - Belajar Laravel')

@section('konten')
    <h1>Kirim Pesan</h1>

    @if (session('sukses'))
        <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('sukses') }}
        </div>
    @endif

    <form action="{{ route('kontak.kirim') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 12px;">
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama" value="{{ old('nama', auth()->user()?->name) }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
            @error('nama')
                <small style="color: #dc2626;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label for="pesan">Pesan:</label><br>
            <textarea id="pesan" name="pesan" rows="4" style="width: 100%; padding: 8px; box-sizing: border-box;">{{ old('pesan') }}</textarea>
            <div style="margin-bottom: 12px">
                <label for="gambar" style="display: block; margin-bottom: 4px;">Lampiran Gambar (Opsional, maks 2MB):</label>
                <input type="file" id="gambar" name="gambar" accept="image/*">
                @error('gambar')
                    <small style="color: #dc2626; display: block; margin-top: 4px;">{{ $message }}</small>
                @enderror
            </div>
            @error('pesan')
                <small style="color: #dc2626;">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" style="background: #0f172a; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer;">
            Kirim
        </button>
    </form>

    <hr style="margin: 28px 0; border: none; border-top: 1px solid #e2e8f0;">

    <h2>Daftar Pesan Masuk</h2>

    <form action="{{ route('kontak') }}" method="GET" style="margin-bottom: 16px; display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
        <input
            type="text"
            name="cari"
            value="{{ $cari }}"
            placeholder="Cari nama atau isi pesan..."
            style="padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 4px; flex: 1; min-width: 200px;"
        >

        <select
            name="per_page"
            onchange="this.form.submit()"
            style="padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff;"
        >
            @foreach ($opsiPerPage as $jumlah)
                <option value="{{ $jumlah }}" @selected($perPage == $jumlah)>
                    Tampilkan {{ $jumlah }}
                </option>
            @endforeach
        </select>

        <button type="submit" style="padding: 6px 14px; cursor: pointer;">Cari</button>

        @if ($cari || $perPage != 10)
            <a href="{{ route('kontak') }}" style="padding: 6px 10px; text-decoration: none; color: #dc2626;">Reset</a>
        @endif
    </form>


    @forelse ($daftarPesan as $item)
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 6px; margin-bottom: 10px;">
            <strong>{{ $item->nama }}</strong>
            @if ($item->user)
                <small style="background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-size: 11px;">
                    {{ $item->user->email }}
                </small>
            @endif
            <small style="color: #64748b;">— {{ $item->created_at->diffForHumans() }}</small>
            <p style="margin: 6px 0 10px;">{{ $item->pesan }}</p>
            @if ($item->gambar)
                <div style="margin-bottom: 10px;">
                    <img
                        src="{{ asset('storage/' . $item->gambar) }}"
                        alt="Lampiran pesan"
                        style="max-width: 280px; border-radius: 6px; border: 1px solid #cbd5e1;"
                    >
                </div>
            @endif


            @if (auth()->check() && auth()->id() === $item->user_id)
                <div style="display: flex; gap: 10px; align-items: center;">
                    <a href="{{ route('pesan.edit', $item->id) }}" style="font-size: 13px; color: #2563eb; text-decoration: none; font-weight: 600;">
                        Edit
                    </a>

                    <form action="{{ route('pesan.hapus', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus pesan ini?')" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; padding: 0; color: #dc2626; font-size: 13px; font-weight: 600; cursor: pointer;">
                            Hapus
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <p style="color: #64748b;">
            {{ $cari ? "Tidak ada pesan yang cocok dengan \"{$cari}\"." : 'Belum ada pesan yang masuk.' }}
        </p>
    @endforelse

    @if ($daftarPesan->hasPages())
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            @if ($daftarPesan->onFirstPage())
                <span style="color: #94a3b8;">&laquo; Sebelumnya</span>
            @else
                <a href="{{ $daftarPesan->previousPageUrl() }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">
                    &laquo; Sebelumnya
                </a>
            @endif

            <small style="color: #64748b;">
                Halaman {{ $daftarPesan->currentPage() }} dari {{ $daftarPesan->lastPage() }}
            </small>

            @if ($daftarPesan->hasMorePages())
                <a href="{{ $daftarPesan->nextPageUrl() }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">
                    Selanjutnya &raquo;
                </a>
            @else
                <span style="color: #94a3b8;">Selanjutnya &raquo;</span>
            @endif
        </div>
    @endif

@endsection