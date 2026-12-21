<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Pesan;
use App\Models\User;

class HalamanController extends Controller
{
    private array $daftarMateri = [
        1 => [
            'judul' => 'Routing di web.php',
            'deskripsi' => 'Mengatur alamat URL dan menghubungkannya ke method di Controller.',
        ],
        2 => [
            'judul' => 'Controller & MVC',
            'deskripsi' => 'Memisahkan logika aplikasi dari tampilan agar kode lebih rapi.',
        ],
        3 => [
            'judul' => 'Blade Templating',
            'deskripsi' => 'Membuat layout induk dan menampilkan data dinamis ke HTML.',
        ],
        4 => [
            'judul' => 'Database & Eloquent CRUD',
            'deskripsi' => 'Mengelola tabel database pakai Migration dan Model tanpa nulis SQL manual.',
        ],
    ];

    public function beranda()
    {
        $totalPesan = Pesan::count();
        $totalUser = User::count();
        $pesanSaya = auth()->check()
            ? Pesan::where('user_id', auth()->id())->count()
            : 0;

        $pesanTerbaru = Pesan::with('user')
            ->latest()
            ->take(3)
            ->get();

        return view('beranda', compact(
            'totalPesan',
            'totalUser',
            'pesanSaya',
            'pesanTerbaru'
        ));
    }


    public function detail($id)
    {
        if (!isset($this->daftarMateri[$id])) {
            abort(404);
        }

        return view('detail', [
            'materi' => $this->daftarMateri[$id],
        ]);
    }

    public function tentang()
    {
        return view('tentang', [
            'pembuat' => 'Adit',
            'prodi' => 'Teknologi Rekayasa Perangkat Lunak',
            'stack' => ['Laravel 12', 'PHP 8.2', 'Blade', 'Tailwind CSS', 'MySQL'],
        ]);
    }

    public function kontak(Request $request)
    {
        $cari = $request->input('cari');
        $opsiPerPage = [5, 10, 20, 30, 50];
        $perPage = (int) $request->input('per_page', 10);

        // Pastikan nilai per_page hanya boleh dari daftar yang diizinkan
        if (!in_array($perPage, $opsiPerPage)) {
            $perPage = 10;
        }

        $daftarPesan = Pesan::with('user')
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('pesan', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('kontak', compact('daftarPesan', 'cari', 'perPage', 'opsiPerPage'));
    }


    public function kirimKontak(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|min:3',
            'pesan' => 'required|min:5',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.min' => 'Nama minimal 3 karakter.',
            'pesan.required' => 'Pesan tidak boleh kosong.',
            'pesan.min' => 'Pesan minimal 5 karakter.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('pesan-gambar', 'public');
        }

        $data['user_id'] = $request->user()?->id;

        Pesan::create($data);

        return back()->with('sukses', "Terima kasih {$data['nama']}, pesanmu sudah tersimpan di database!");
    }

    public function editPesan(Request $request, Pesan $pesan)
    {
        if ($pesan->user_id !== $request->user()->id) {
            abort(403, 'Kamu tidak punya izin mengedit pesan ini.');
        }

        return view('edit-pesan', [
            'pesan' => $pesan,
        ]);
    }

        
        public function updatePesan(Request $request, $id)
        {
            $pesan = Pesan::findOrFail($id);

            // Pastikan hanya pemilik pesan yang boleh mengedit
            if ($pesan->user_id !== auth()->id()) {
                abort(403, 'Anda tidak punya akses untuk mengedit pesan ini.');
        }

        $validated = $request->validate([
            'nama' => 'required|min:3|max:100',
            'pesan' => 'required|min:5',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Default: pertahankan gambar lama
        $pathGambar = $pesan->gambar;

        // Skenario 1: User mengunggah gambar baru (ganti foto lama atau tambah foto)
        if ($request->hasFile('gambar')) {
            if ($pesan->gambar) {
                Storage::disk('public')->delete($pesan->gambar);
            }

            $pathGambar = $request->file('gambar')->store('pesan-gambar', 'public');
        }
        // Skenario 2: Tidak upload baru, tapi user mencentang "Hapus gambar saat ini"
        elseif ($request->boolean('hapus_gambar')) {
            if ($pesan->gambar) {
                Storage::disk('public')->delete($pesan->gambar);
            }

            $pathGambar = null;
        }

        $pesan->update([
            'nama' => $validated['nama'],
            'pesan' => $validated['pesan'],
            'gambar' => $pathGambar,
        ]);

        return redirect()->route('kontak')->with('sukses', 'Pesan berhasil diperbarui!');
    }


    public function hapusPesan(Request $request, Pesan $pesan)
    {
        if ($pesan->user_id !== $request->user()->id) {
            abort(403, 'Kamu tidak punya izin menghapus pesan ini.');
        }

        if ($pesan->gambar) {
            Storage::disk('public')->delete($pesan->gambar);
        }

        $pesan->delete();

        return back()->with('sukses', 'Pesan berhasil dihapus!');
    }
}