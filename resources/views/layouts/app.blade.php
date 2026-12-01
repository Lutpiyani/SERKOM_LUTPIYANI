<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMK AL‑FALAH TANJUNGJAYA')</title>
    <style>
        :root {
            --biru-cerah: #4FC3F7;
            --biru-tebal: #039BE5;
            --tombol-cerah: #FF6E40;
            --tombol-hover: #E64A19;
            --latar-halaman: #F4FBFF;
            --putih: #ffffff;
            --teks-utama: #263238;
            --teks-ringan: #546E7A;
        }
        * {margin:0; padding:0; box-sizing:border-box;}
        html {scroll-behavior:smooth;}
        body {
            font-family:'Segoe UI', Roboto, sans-serif;
            background:var(--latar-halaman);
            color:var(--teks-utama);
            line-height:1.7;
            min-height:100vh;
        }
        .wadah {max-width:1160px; margin:0 auto; padding:0 4%;}
        .tombol {
            display:inline-block; background:var(--tombol-cerah); color:white;
            padding:.75rem 1.6rem; border-radius:30px; text-decoration:none; font-weight:600;
            border:none; transition:.3s; box-shadow:0 4px 10px rgba(255,110,64,.25);
        }
        .tombol:hover {background:var(--tombol-hover); transform:translateY(-2px);}
        .bagian {padding:3.2rem 0;}
        .judul-bagian {
            text-align:center; color:var(--biru-tebal); font-size:1.5rem; margin-bottom:2.2rem;
        }
        .judul-bagian::after {
            content:""; display:block; width:70px; height:4px; background:var(--tombol-cerah); margin:.5rem auto 0; border-radius:2px;
        }
        .kotak-baik {
            background:white; border-radius:14px; box-shadow:0 5px 18px rgba(3,155,229,.12); overflow:hidden;
        }
        .grid-foto {
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
            gap:1rem;
        }
        .kartu-foto {
            border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(3,155,229,.15);
        }
        .kartu-foto img {
            width:100%; height:180px; object-fit:cover; display:block; transition:transform .3s;
        }
        .kartu-foto:hover img {transform:scale(1.05);}
    </style>
</head>
<body>

<header style="
    background:var(--biru-cerah); padding:1rem 0; box-shadow:0 3px 12px rgba(3,155,229,.2);
    position:sticky; top:0; z-index:999; border-bottom-left-radius:24px; border-bottom-right-radius:24px;
">
    <div class="wadah" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <a href="{{ url('/') }}" style="display:flex; align-items:center; gap:.7rem; text-decoration:none; color:white;">
            <img src="{{ asset('assets/images/logo-sekolah.jpg') }}" alt="Logo" style="
                width:56px; height:56px; object-fit:contain; border-radius:50%; background:white; padding:4px; flex-shrink:0;
            ">
            <span style="font-weight:800; font-size:1.2rem; white-space:nowrap;">SMK Al‑Falah Tanjungjaya</span>
        </a>
        <nav>
            <ul style="list-style:none; display:flex; flex-wrap:wrap; gap:.35rem; background:rgba(255,255,255,.18); padding:.4rem .7rem; border-radius:40px;">
                <li><a href="{{ url('/') }}" style="padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;" {{ request()->is('/') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}">Beranda</a></li>
                <li><a href="{{ url('profil') }}" style="padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;" {{ request()->is('profil') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}">Profil</a></li>
                <li><a href="{{ url('galeri') }}" style="padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;" {{ request()->is('galeri') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}">Galeri</a></li>
                <li><a href="{{ url('ekstrakurikuler') }}" style="padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;" {{ request()->is('ekstrakurikuler') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}">Ekstrakurikuler</a></li>
                <li><a href="{{ url('berita') }}" style="padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;" {{ request()->segment(1)=='berita' ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}">Berita</a></li>
                <li><a href="{{ url('kontak') }}" style="padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;" {{ request()->is('kontak') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}">Hubungi</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer style="background:var(--biru-tebal); color:white; padding-top:3rem; padding-bottom:1rem; margin-top:2rem; border-top-left-radius:40px; border-top-right-radius:40px;">
    <div class="wadah" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px,1fr)); gap:1.7rem; margin-bottom:2rem;">
        <div>
            <h4 style="border-bottom:2px solid rgba(255,255,255,.25); padding-bottom:.4rem;">Tentang Sekolah</h4>
            <p style="margin-top:.7rem; opacity:.94;">SMK Al‑Falah Tanjungjaya — membangun keterampilan &amp; karakter islami.</p>
        </div>
        <div>
            <h4 style="border-bottom:2px solid rgba(255,255,255,.25); padding-bottom:.4rem;">Alamat</h4>
            <p style="margin-top:.7rem; opacity:.94;">Jl. KH. Ahmad Faqih — Kebonkalapa<br>Kec. Tanjungjaya — Tasikmalaya, Jawa Barat</p>
        </div>
        <div>
            <h4 style="border-bottom:2px solid rgba(255,255,255,.25); padding-bottom:.4rem;">Kontak</h4>
            <p style="margin-top:.7rem; opacity:.94;">📞 (0265) 549380<br>✉ smkaf_tanjungjaya@yahoo.co.id</p>
        </div>
    </div>
    <div style="text-align:center; font-size:.9rem; opacity:.8; border-top:1px solid rgba(255,255,255,.15); padding-top:1rem;">
        &copy; {{ date('Y') }} SMK AL‑FALAH TANJUNGJAYA
    </div>
</footer>
</body>
</html>