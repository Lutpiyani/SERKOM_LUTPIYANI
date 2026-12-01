<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Ekstrakurikuler;
use App\Models\Jurusan;
use App\Models\ProfilSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // === DASHBOARD ===
    public function index()
    {
        $jumlahBerita = Berita::count();
        $jumlahGaleri = Galeri::count();
        $jumlahEkstrakurikuler = Ekstrakurikuler::count();
        $jumlahJurusan = Jurusan::count();
        return view('admin.dashboard', compact('jumlahBerita', 'jumlahGaleri', 'jumlahEkstrakurikuler', 'jumlahJurusan'));
    }

    // === PROFIL SEKOLAH ===
    public function profilEdit()
    {
        $profil = ProfilSekolah::firstOrCreate([], [
            'nama_sekolah' => 'SMK AL-FALAH TANJUNGJAYA',
            'slogan' => 'Unggul dan Berakhlak Mulia',
            'deskripsi' => 'SMK Al-Falah Tanjungjaya berdiri untuk mendidik generasi terampil dan berakhlak mulia.',
            'alamat' => 'Jl. KH. Ahmad Faqih Kp. Kebonkalapa, Desa Cibalanarik, Kec. Tanjungjaya, Kab. Tasikmalaya, Jawa Barat 46184',
            'kepala_sekolah' => 'Asep Iman Ruyani, S.Ag.',
        ]);

        return view('admin.profil.edit', compact('profil'));
    }

    public function profilUpdate(Request $request)
    {
        $data = $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'slogan' => 'required|string|max:1000',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string|max:1000',
            'kepala_sekolah' => 'nullable|string|max:255',
        ]);

        ProfilSekolah::firstOrCreate([], $data)->update($data);

        return redirect()->route('admin.profil')->with('success', 'Profil sekolah berhasil diperbarui!');
    }

    // === BERITA ===
    public function beritaIndex()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    public function beritaCreate()
    {
        return view('admin.berita.create');
    }

    public function beritaStore(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'konten'    => 'required|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        $data = $request->only(['judul', 'konten', 'is_published']);
        $data['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        Berita::create($data);
        return redirect()->route('admin.berita')->with('success', 'Berita berhasil ditambahkan! ✅');
    }

    public function beritaEdit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function beritaUpdate(Request $request, $id)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'konten'    => 'required|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        $berita = Berita::findOrFail($id);
        $data = $request->only(['judul', 'konten', 'is_published']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            if ($berita->foto) {
                Storage::delete('public/' . $berita->foto);
            }
            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        $berita->update($data);
        return redirect()->route('admin.berita')->with('success', 'Berita berhasil diperbarui! ✅');
    }

    public function beritaDestroy($id)
    {
        $berita = Berita::findOrFail($id);
        if ($berita->foto) {
            Storage::delete('public/' . $berita->foto);
        }
        $berita->delete();
        return redirect()->route('admin.berita')->with('success', 'Berita berhasil dihapus! ✅');
    }

    public function beritaTogglePublish($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->update(['is_published' => !$berita->is_published]);
        return redirect()->route('admin.berita')->with('success', $berita->is_published ? 'Berita dipublikasikan!' : 'Berita disembunyikan!');
    }

    // === GALERI ===
    public function galeriIndex()
    {
        $galeris = Galeri::latest()->paginate(12);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function galeriCreate()
    {
        return view('admin.galeri.create');
    }

    public function galeriStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'foto'  => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        $data = $request->only(['judul', 'is_published']);
        $data['is_published'] = $request->boolean('is_published', true);
        $data['foto'] = $request->file('foto')->store('galeri', 'public');

        Galeri::create($data);
        return redirect()->route('admin.galeri')->with('success', 'Foto berhasil ditambahkan! ✅');
    }

    public function galeriEdit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function galeriUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        $galeri = Galeri::findOrFail($id);
        $galeri->judul = $request->judul;
        $galeri->is_published = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            Storage::delete('public/' . $galeri->foto);
            $galeri->foto = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->save();
        return redirect()->route('admin.galeri')->with('success', 'Foto berhasil diperbarui! ✅');
    }

    public function galeriDestroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        Storage::delete('public/' . $galeri->foto);
        $galeri->delete();
        return redirect()->route('admin.galeri')->with('success', 'Foto berhasil dihapus! ✅');
    }

    public function galeriTogglePublish($id)
    {
        $galeri = Galeri::findOrFail($id);
        $galeri->update(['is_published' => !$galeri->is_published]);
        return redirect()->route('admin.galeri')->with('success', $galeri->is_published ? 'Foto dipublikasikan!' : 'Foto disembunyikan!');
    }

    // === EKSTRAKURIKULER ===
    public function ekstrakurikulerIndex()
    {
        $ekstrakurikulers = Ekstrakurikuler::latest()->paginate(12);
        return view('admin.ekstrakurikuler.index', compact('ekstrakurikulers'));
    }

    public function ekstrakurikulerCreate()
    {
        return view('admin.ekstrakurikuler.create');
    }

    public function ekstrakurikulerStore(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);
        $data['foto'] = $request->file('foto')->store('ekstrakurikuler', 'public');
        $data['is_published'] = $request->boolean('is_published', true);

        Ekstrakurikuler::create($data);
        return redirect()->route('admin.ekstrakurikuler')->with('success', 'Ekstrakurikuler berhasil ditambahkan!');
    }

    public function ekstrakurikulerEdit($id)
    {
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        return view('admin.ekstrakurikuler.edit', compact('ekstrakurikuler'));
    }

    public function ekstrakurikulerUpdate(Request $request, $id)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            $this->deleteUploadedImage($ekstrakurikuler->foto);
            $data['foto'] = $request->file('foto')->store('ekstrakurikuler', 'public');
        }

        $ekstrakurikuler->update($data);
        return redirect()->route('admin.ekstrakurikuler')->with('success', 'Ekstrakurikuler berhasil diperbarui!');
    }

    public function ekstrakurikulerDestroy($id)
    {
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        $this->deleteUploadedImage($ekstrakurikuler->foto);
        $ekstrakurikuler->delete();

        return redirect()->route('admin.ekstrakurikuler')->with('success', 'Ekstrakurikuler berhasil dihapus!');
    }

    public function ekstrakurikulerTogglePublish($id)
    {
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        $ekstrakurikuler->update(['is_published' => !$ekstrakurikuler->is_published]);

        return redirect()->route('admin.ekstrakurikuler')->with('success', $ekstrakurikuler->is_published ? 'Ekstrakurikuler ditampilkan!' : 'Ekstrakurikuler disembunyikan!');
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && !str_starts_with($path, 'assets/')) {
            Storage::disk('public')->delete($path);
        }
    }

    // === JURUSAN ===
    public function jurusanIndex()
    {
        $jurusans = Jurusan::orderBy('urutan')->paginate(12);
        return view('admin.jurusan.index', compact('jurusans'));
    }

    public function jurusanCreate()
    {
        return view('admin.jurusan.create');
    }

    public function jurusanStore(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:20|unique:jurusans,kode',
            'nama' => 'required|string|max:255',
            'singkat' => 'nullable|string|max:255',
            'info' => 'required|string',
            'ikon' => 'nullable|string|max:50',
            'urutan' => 'required|integer|min:1|max:999',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);
        $data['gambar'] = $request->file('gambar')->store('jurusan', 'public');
        $data['is_published'] = $request->boolean('is_published', true);

        Jurusan::create($data);
        return redirect()->route('admin.jurusan')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function jurusanEdit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function jurusanUpdate(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $data = $request->validate([
            'kode' => 'required|string|max:20|unique:jurusans,kode,' . $jurusan->id,
            'nama' => 'required|string|max:255',
            'singkat' => 'nullable|string|max:255',
            'info' => 'required|string',
            'ikon' => 'nullable|string|max:50',
            'urutan' => 'required|integer|min:1|max:999',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('gambar')) {
            $this->deleteUploadedImage($jurusan->gambar);
            $data['gambar'] = $request->file('gambar')->store('jurusan', 'public');
        }

        $jurusan->update($data);
        return redirect()->route('admin.jurusan')->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function jurusanDestroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $this->deleteUploadedImage($jurusan->gambar);
        $jurusan->delete();

        return redirect()->route('admin.jurusan')->with('success', 'Jurusan berhasil dihapus!');
    }

    public function jurusanTogglePublish($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update(['is_published' => !$jurusan->is_published]);

        return redirect()->route('admin.jurusan')->with('success', $jurusan->is_published ? 'Jurusan ditampilkan!' : 'Jurusan disembunyikan!');
    }
}