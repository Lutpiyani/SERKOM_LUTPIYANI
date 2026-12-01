@extends('layouts/app')

@section('title', 'Beranda — SMK AL‑FALAH TANJUNGJAYA')

@section('content')
<section style="
    position: relative;
    background: linear-gradient(rgba(3, 155, 229, .78), rgba(79, 195, 247, .78)),
                "url('{{ asset('assets/images/banner-sekolah.jpg') }}') center/cover no-repeat;
    color: #222;
    min-height: 85vh;
    display: flex;
    align-items: center;
    padding: 40px 20px;
">
    <div class="wadah" style="max-width:1200px; margin:0 auto; width:100%;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:3rem; flex-wrap:wrap;">
            
            {{-- 📝 BAGIAN TEKS --}}
            <div style="flex:1; min-width:320px; text-align:center;">

                {{-- ✅ NAMA SEKOLAH DI ATAS --}}
                <h2 style="font-size:clamp(1.8rem,4vw,2.5rem); font-weight:800; color:#222; margin-bottom:1.5rem;">
                    SMK Al-Falah Tanjungjaya
                </h2>

                {{-- ✅ TEKS VISI --}}
                <p style="font-size:1.1rem; line-height:1.8; color:#333; max-width:650px; margin:0 auto 2rem auto;">
                    siap mendidik siswa/siswi menjadi pribadi yang memiliki keunggulan agar siap menghadapi persaingan global dengan kekuatan akhlak dan kompetensi yang memadai.
                </p>

                {{-- 🟠 TOMBOL --}}
                <a href="{{ url('profil') }}" class="tombol" style="font-size:1.1rem; padding:.9rem 2.2rem; background:#ff7a00; border:none; color:white; border-radius:50px; text-decoration:none; display:inline-block;">
                    Kenali Kami Lebih Dekat
                </a>

            </div>

            {{-- 🖼️ FOTO DI KANAN DENGAN DEKORASI BELAKANG --}}
            <div style="
                flex: 0 0 320px;
                display: flex;
                justify-content: center;
                position: relative;
            ">
                {{-- ✅ TEKS BACGORUN DI BELAKANG FOTO --}}
                <div style="
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    font-size: 2.8rem;
                    font-weight: 900;
                    color: rgba(255, 255, 255, 0.65);
                    z-index: 1;
                    pointer-events: none;
                    white-space: nowrap;
                ">
                    BACGORUN
                </div>

                {{-- 🔵 BENTUK DEKORATIF BIRU --}}
                <div style="
                    position: absolute;
                    top: -15px;
                    left: -10px;
                    width: 90px;
                    height: 90px;
                    background: rgba(0, 87, 184, 0.25);
                    border-radius: 50%;
                    z-index: 1;
                "></div>

                {{-- 🟠 BENTUK DEKORATIF ORANYE --}}
                <div style="
                    position: absolute;
                    bottom: -10px;
                    right: -15px;
                    width: 70px;
                    height: 70px;
                    background: rgba(255, 122, 0, 0.25);
                    border-radius: 50%;
                    z-index: 1;
                "></div>

                {{-- ⚪ BENTUK DEKORATIF PUTIH --}}
                <div style="
                    position: absolute;
                    top: 20%;
                    right: -20px;
                    width: 45px;
                    height: 45px;
                    background: rgba(255, 255, 255, 0.5);
                    border-radius: 50%;
                    z-index: 1;
                "></div>

                {{-- 🖼️ FOTO SISWA --}}
                <img 
                    src="{{ asset('assets/images/banner-siswa.png') }}" 
                    alt="Ilustrasi SMK Al-Falah" 
                    style="
                        width: 100%;
                        height: auto;
                        object-fit: contain;
                        position: relative;
                        z-index: 2;
                    "
                >
            </div>

        </div>
    </div>
</section>

<section class="bagian" style="background:#e6f3ff;">
    <div class="wadah">
        <h2 class="judul-bagian">Profil Sekolah</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:2rem; align-items:start;">
            <div>
                <h3 style="color:var(--biru-tebal); margin-bottom:.8rem;">{{ $profilSekolah?->nama_sekolah ?? $profil['nama_sekolah'] }}</h3>
                <p style="font-weight:600; color:var(--teks-ringan);">{{ $profilSekolah?->slogan ?? $profil['semboyan'] }}</p>
                <p style="line-height:1.8;">{{ $profilSekolah?->deskripsi ?? $profil['deskripsi'] }}</p>
                <a href="{{ route('profil') }}" class="tombol" style="display:inline-block; margin-top:.5rem;">Lihat Profil Lengkap</a>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:1.2rem;">
                <div>
                    <strong style="display:block; color:var(--biru-tebal);">NPSN</strong>
                    <span>{{ $profil['npsn'] }}</span>
                </div>
                <div>
                    <strong style="display:block; color:var(--biru-tebal);">Akreditasi</strong>
                    <span>{{ $profil['akreditasi'] }}</span>
                </div>
                <div>
                    <strong style="display:block; color:var(--biru-tebal);">Kepala Sekolah</strong>
                    <span>{{ $profilSekolah?->kepala_sekolah ?: 'Asep Iman Ruyani, S.Ag.' }}</span>
                </div>
                <div style="grid-column:1 / -1;">
                    <strong style="display:block; color:var(--biru-tebal);">Alamat</strong>
                    <span>{{ $profilSekolah?->alamat ?? $profil['alamat'] }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bagian">
    <div class="wadah">
        <h2 class="judul-bagian">Sekilas Lingkungan Kami</h2>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem; align-items:center;">
            <a href="{{ url('galeri') }}" class="kotak-baik" style="text-decoration:none;">
                <img src="{{ asset('assets/images/gedung-depan.jpg') }}" alt="Lingkungan Belajar" style="width:100%; height:280px; object-fit:cover;">
            </a>
            <div>
                <h3 style="color:var(--biru-tebal); font-size:1.4rem;">Lingkungan Belajar Nyaman & Asri</h3>
                <p style="margin-top:1rem; line-height:1.8;">Kami menyediakan tempat luas, bersih, lengkap dengan lab komputer & perpustakaan agar siswa berkembang dengan tenang dan bahagia.</p>
                <a href="{{ url('galeri') }}" style="display:inline-block; margin-top:1.3rem; color:var(--tombol-cerah); font-weight:bold; text-decoration:none;">Lihat Selengkapnya di Galeri ➡</a>
            </div>
        </div>

        <h3 style="text-align:center; color:var(--biru-tebal); margin:3rem 0 1.5rem;">Foto Kegiatan Terbaru</h3>
        <div class="grid-foto">
            @forelse($galeris as $galeri)
                <div class="kartu-foto">
                    @if($galeri->foto)
                        <img src="{{ asset('storage/' . $galeri->foto) }}" alt="{{ $galeri->judul }}">
                    @else
                        <div style="width:100%; height:200px; background:#e9ecef; display:flex; align-items:center; justify-content:center; font-size:2.5rem;">📷</div>
                    @endif
                </div>
            @empty
                <p style="grid-column:1 / -1; text-align:center; color:var(--teks-ringan);">Belum ada foto kegiatan.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="bagian" style="background:rgba(79,195,247,.08);">
    <div class="wadah">
        <h2 class="judul-bagian">Program Keahlian Kami</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px,1fr)); gap:1.7rem;">
            @forelse($jurusans as $jurusan)
                @php($gambarJurusan = str_starts_with($jurusan->gambar, 'assets/') ? asset($jurusan->gambar) : asset('storage/' . $jurusan->gambar))
                <a href="{{ route('profil') }}" class="kotak-baik" style="text-decoration:none;">
                    <img src="{{ $gambarJurusan }}" alt="{{ $jurusan->nama }}" style="width:100%; height:180px; object-fit:cover;">
                    <div style="padding:1.2rem;">
                        <h4 style="color:var(--biru-tebal); margin:.5rem 0;">{{ $jurusan->nama }}</h4>
                        <p style="font-size:.95rem; color:var(--teks-ringan);">{{ $jurusan->info }}</p>
                    </div>
                </a>
            @empty
                <p style="grid-column:1 / -1; text-align:center; color:var(--teks-ringan);">Belum ada program keahlian yang ditampilkan.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="bagian">
    <div class="wadah">
        <h2 class="judul-bagian">Ekstrakurikuler</h2>
        <p style="text-align:center; max-width:750px; margin:0 auto 2rem; color:var(--teks-ringan);">Kembangkan bakat, minat, dan kebersamaan di luar jam pelajaran.</p>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px,1fr)); gap:1.5rem;">
            @forelse($ekstrakurikulers as $kegiatan)
                @php($fotoUrl = str_starts_with($kegiatan->foto, 'assets/') ? asset($kegiatan->foto) : asset('storage/' . $kegiatan->foto))
                <a href="{{ route('ekstrakurikuler') }}" class="kotak-baik" style="text-decoration:none;">
                    <img src="{{ $fotoUrl }}" alt="{{ $kegiatan->nama }}" style="width:100%; height:180px; object-fit:cover;">
                    <div style="padding:1.2rem;">
                        <h4 style="color:var(--biru-tebal); margin:.3rem 0;">{{ $kegiatan->nama }}</h4>
                        <p style="font-size:.95rem; color:var(--teks-ringan);">{{ $kegiatan->deskripsi }}</p>
                    </div>
                </a>
            @empty
                <p style="grid-column:1 / -1; text-align:center; color:var(--teks-ringan);">Belum ada kegiatan ekstrakurikuler.</p>
            @endforelse
        </div>
        <div style="text-align:center; margin-top:2rem;">
            <a href="{{ route('ekstrakurikuler') }}" class="tombol">Lihat Semua Ekstrakurikuler</a>
        </div>
    </div>
</section>

{{-- ✅ BAGIAN BARU: MITRA KERJASAMA --}}
<section class="bagian">
    <div class="wadah">
        <h2 class="judul-bagian" style="text-align:center; color:#0057b8; font-size:1.8rem;">Mitra Kerjasama</h2>
        <div style="width:80px; height:3px; background:#ff7a00; margin:.5rem auto 2rem auto;"></div>

        <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1.5rem; margin-bottom:2rem;">
            {{-- Baris 1 --}}
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/telkom.jpg') }}" alt="Telkom Indonesia" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/bantex.jpg') }}" alt="Bantex" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/cyberlabs.jpg') }}" alt="CyberLabs" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/bni.jpg') }}" alt="BNI" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
            {{-- Baris 2 --}}
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/axioo.jpg') }}" alt="Axioo" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/nusaedu.jpg') }}" alt="NusAedu" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/sansan.jpg') }}" alt="Sandd" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
            <div style="background:#fff; border-radius:8px; padding:1rem; display:flex; align-items:center; justify-content:center; min-height:90px; border:1px solid #ddd;">
                <img src="{{ asset('assets/images/yamaha.jpg') }}" alt="Yamaha" style="max-width:100%; max-height:70px; object-fit:contain;">
            </div>
        </div>

        <div style="text-align:center; margin-top:1rem;">
            <a href="{{ url('profil') }}" style="display:inline-block; padding:.6rem 1.5rem; background:#029be5; color:white; border-radius:4px; text-decoration:none; font-weight:bold;">
                Kerjasama Lainnya ⓘ
            </a>
        </div>
    </div>
</section>

<section style="background:linear-gradient(135deg, var(--biru-cerah), var(--biru-tebal)); color:white; padding:3rem 0; text-align:center;">
    <div class="wadah">
        <h2 style="font-size:1.6rem;">Yuk, Bergabung!</h2>
        <p style="max-width:700px; margin:.7rem auto; opacity:.95;">Bergabunglah in the best learning environment.</p>
        <a href="{{ url('kontak') }}" class="tombol" style="margin-top:1.3rem;">Daftar & Kunjungi Kami</a>
    </div>
</section>
@endsection