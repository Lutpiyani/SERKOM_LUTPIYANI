@extends('layouts.app')

@section('title', 'Profil Sekolah & Jurusan — SMK AL‑FALAH TANJUNGJAYA')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .bagian {
        padding: 60px 20px;
        background-color: #e6f3ff;
        min-height: 100vh;
    }
    .wadah {
        max-width: 1200px;
        margin: 0 auto;
    }
    .judul-bagian {
        text-align: center;
        color: #0099ff;
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .garis-biru {
        width: 80px;
        height: 3px;
        background: linear-gradient(to right, #0099ff, #0099ff);
        margin: 0 auto 2rem auto;
        border-radius: 2px;
    }
    .sub-judul {
        text-align: center;
        color: #444;
        font-size: 17px;
        max-width: 850px;
        margin: 0 auto 3rem auto;
        line-height: 1.6;
    }

    /* === KEPALA SEKOLAH — TENGAH === */
    .kepala-box {
        max-width: 500px;
        margin: 0 auto 3.5rem auto;
        text-align: center;
        padding: 2rem;
    }
    .foto-kepala {
        width: 200px;
        height: 240px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        margin-bottom: 1.5rem;
    }
    .kepala-box h3 {
        color: #0099ff;
        font-size: 24px;
        margin-bottom: 1rem;
    }
    .nama-kepala {
        font-size: 20px;
        font-weight: bold;
        color: #222;
        margin-bottom: 0.5rem;
    }
    .deskripsi-kepala {
        font-size: 16px;
        color: #666;
    }

    /* === TABEL INFORMASI SEKOLAH === */
    .info-table-wrapper {
        max-width: 800px;
        margin: 0 auto 4rem auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,87,184,0.15);
        overflow: hidden;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
    }
    .info-table th {
        background: linear-gradient(to right, #0099ff, #0099ff);
        color: white;
        padding: 15px 25px;
        text-align: left;
        font-size: 17px;
        font-weight: 600;
    }
    .info-table td {
        padding: 14px 25px;
        border-bottom: 1px solid #e0e0e0;
        font-size: 15px;
        color: #333;
    }
    .info-table tr:last-child td {
        border-bottom: none;
    }
    .info-table td:first-child {
        font-weight: 600;
        color: #0099ff;
        width: 30%;
        background-color: #f0f7ff;
    }

    /* === JURUSAN === */
    .jurusan-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.2rem;
        margin-bottom: 4rem;
    }
    .jurusan-box {
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        padding: 1.4rem;
        text-align: center;
    }
    .jurusan-box strong {
        color: #0099ff;
        font-size: 1.1rem;
        display: block;
        margin-bottom: 0.3rem;
    }
    .jurusan-box span {
        font-size: 0.9rem;
        color: #666;
    }

    /* === GURU === */
    .guru-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }
    .guru-box {
        background: white;
        border-radius: 10px;
        padding: 1.2rem;
        text-align: center;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    .guru-box strong {
        color: #0099ff;
        display: block;
        margin-bottom: 0.3rem;
        font-size: 0.95rem;
    }
    .guru-box span {
        font-size: 0.88rem;
        color: #666;
    }
</style>

<section class="bagian">
    <div class="wadah">

        {{-- 🏫 JUDUL PROFIL SEKOLAH --}}
        <h1 class="judul-bagian">Profil Sekolah</h1>
        <div class="garis-biru"></div>
        @if($profilSekolah?->slogan)
            <p class="sub-judul">{{ $profilSekolah->slogan }}</p>
        @endif
        <p class="sub-judul">
            {{ $profilSekolah?->deskripsi ?? 'SMK Al‑Falah Tanjungjaya berdiri untuk mendidik generasi terampil & berakhlak mulia dengan fasilitas lengkap serta tenaga pengajar yang berkompeten dan berdedikasi tinggi.' }}
        </p>

        {{-- 📸 KEPALA SEKOLAH — DI ATAS --}}
        <div class="kepala-box">
            <img 
                src="{{ asset('assets/images/kepala-sekolah.jpg') }}" 
                alt="Kepala Sekolah SMK Al‑Falah Tanjungjaya" 
                class="foto-kepala"
            >
            <h3>Kepala Sekolah</h3>
            <p class="nama-kepala">{{ $profilSekolah?->kepala_sekolah ?: 'Asep Iman Ruyani, S.Ag.' }}</p>
            <p class="deskripsi-kepala">Memimpin sekolah dengan penuh tanggung jawab dan kasih sayang.</p>
        </div>

        {{-- 📋 TABEL INFORMASI — DI BAWAH KEPALA SEKOLAH --}}
        <div class="info-table-wrapper">
            <table class="info-table">
                <thead>
                    <tr>
                        <th>Informasi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Nama Sekolah</td>
                        <td>{{ $profilSekolah?->nama_sekolah ?? 'SMK AL‑FALAH TANJUNGJAYA' }}</td>
                    </tr>
                    <tr>
                        <td>NPSN</td>
                        <td>12345678</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>Swasta</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>{{ $profilSekolah?->alamat ?? 'Jl. KH. Ahmad Faqih Kp. Kebonkalapa, Desa Cibalanarik, Kec. Tanjungjaya, Kab. Tasikmalaya, Jawa Barat 46184' }}</td>
                    </tr>
                    <tr>
                        <td>Jumlah Guru</td>
                        <td>63 Guru</td>
                    </tr>
                    <tr>
                        <td>Jumlah Siswa</td>
                        <td>1000+ Siswa</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- 🟦 PROGRAM KEAHLIAN --}}
        <h2 class="judul-bagian" style="font-size: 26px;">Program Keahlian / Jurusan</h2>
        <p class="sub-judul" style="margin-bottom: 2rem;">Tersedia {{ $jurusans->count() }} jurusan pilihan untuk mengembangkan bakatmu</p>

        <div class="jurusan-grid">
            @forelse($jurusans as $jurusan)
                <div class="jurusan-box">
                    <strong>{{ $jurusan->singkat ?: strtoupper($jurusan->kode) }}</strong>
                    <span>{{ $jurusan->nama }}</span>
                </div>
            @empty
                <p>Belum ada program keahlian yang ditampilkan.</p>
            @endforelse
        </div>

        {{-- 👨‍🏫 TENAGA PENDIDIK --}}
        <h2 class="judul-bagian" style="font-size: 26px;">Daftar Tenaga Pendidik & Staf Pengajar</h2>
        <p class="sub-judul" style="margin-bottom: 2rem;">Berikut adalah seluruh guru yang bertugas di SMK Al‑Falah Tanjungjaya</p>

        <div class="guru-grid">
            <div class="guru-box"><strong>1. Firman Abdul Rohman, S.Kom</strong><span>Guru Produktif</span></div>
            <div class="guru-box"><strong>2. Samsul Abdul Gani, S.Pd.</strong><span>Guru Matematika</span></div>
            <div class="guru-box"><strong>3. Nana Suryana, S.Pd.</strong><span>Guru PPAI</span></div>
            <div class="guru-box"><strong>4. Dede Lena Suryani, S.Kom.</strong><span>Guru Produktif</span></div>
            <div class="guru-box"><strong>5. Dewi Zakiyatul Ulya, S.Pd.</strong><span>Guru PKN</span></div>
            <div class="guru-box"><strong>6. Dini Rahmawati, S.Pd.</strong><span>Guru Bahasa Inggris</span></div>
            <div class="guru-box"><strong>7. Ade Yusep, S.Pd.</strong><span>Guru Bahasa Sunda</span></div>
            <div class="guru-box"><strong>8. Ai Santi, M.Pd.</strong><span>Guru Bahasa Indonesia</span></div>
        </div>

    </div>
</section>
@endsection