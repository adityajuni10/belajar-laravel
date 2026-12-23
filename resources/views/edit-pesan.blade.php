@extends('layouts.app')

@section('judul', 'Edit Pesan - j1laravel')

@section('konten')
    <div class="mx-auto max-w-2xl space-y-6">

        {{-- HEADER --}}
        <div class="rounded-3xl bg-gradient-to-br from-indigo-950 via-blue-900 to-sky-700 p-6 text-white shadow-sm sm:p-7">
            <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium">
                Pembaruan Data
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Edit Pesan</h1>
            <p class="mt-1 text-sm text-blue-100">
                Ubah isi pesan atau perbarui lampiran gambar yang sudah kamu kirim.
            </p>
        </div>

        {{-- KARTU FORM --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            {{-- PENTING: Pastikan nama route & variabel ($pesan) sesuai dengan file lamamu --}}
            <form id="form-edit-pesan" action="{{ route('pesan.update', $pesan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div>
                    <label for="nama" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                        Nama
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $pesan->nama) }}"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/15"
                    >
                    @error('nama')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div

                {{-- Pesan --}}
                <div>
                    <label for="pesan" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                        Pesan
                    </label>
                    <textarea
                        id="pesan"
                        name="pesan"
                        rows="4"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/15"
                    >{{ old('pesan', $pesan->pesan) }}</textarea>
                    @error('pesan')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar Lampiran --}}
                <div class="space-y-3 rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                    <label for="gambar" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
                        Gambar Lampiran
                    </label>

                    @if ($pesan->gambar)
                        <div class="space-y-2.5">
                            <img
                                src="{{ asset('storage/' . $pesan->gambar) }}"
                                alt="Gambar saat ini"
                                class="max-h-52 rounded-xl border border-slate-200 object-cover"
                            >

                            {{-- PENTING: Cek atribut name="" checkbox ini agar sama dengan di Controller --}}
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
                                <input
                                    type="checkbox"
                                    id="hapus_gambar"
                                    name="hapus_gambar"
                                    value="1"
                                    class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500"
                                >
                                <span>Hapus gambar saat ini</span>
                            </label>
                        </div>
                    @endif

                    <div>
                        <input
                            type="file"
                            id="gambar"
                            name="gambar"
                            accept="image/*"
                            class="block w-full max-w-full overflow-hidden rounded-xl border border-slate-200 bg-white text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-l-xl file:border-0 file:bg-indigo-950 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-900"
                        >
                        <p class="mt-1.5 text-xs text-slate-500">
                            Biarkan kosong jika tidak ingin mengganti gambar. (JPG/PNG/WEBP, maks 2MB)
                        </p>
                        @error('gambar')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a
                        href="{{ route('kontak') }}"
                        class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-200"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const formEdit = document.getElementById('form-edit-pesan');
        const checkboxHapus = document.getElementById('hapus_gambar');

        if (!formEdit || !checkboxHapus) return;

        formEdit.addEventListener('submit', (e) => {
            if (!checkboxHapus.checked) return;

            e.preventDefault();

            Swal.fire({
                title: 'Anda yakin ingin menghapus foto ini?',
                text: 'Foto lampiran akan dihapus permanen saat perubahan disimpan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus Foto',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    formEdit.submit();
                }
            });
        });
    });
</script>

@endsection
