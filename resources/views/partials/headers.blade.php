{{-- HEADER GAYA KHAS — BIRU MUDA CERAH & BENTUK UNIK --}}
<header style="
    background: var(--biru-cerah);
    padding: 1rem 0;
    box-shadow: 0 3px 12px rgba(3,155,229,.2);
    position: sticky;
    top: 0;
    z-index: 999;
    border-bottom-left-radius: 24px;
    border-bottom-right-radius: 24px;
">
    <div class="wadah" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <a href="{{ url('/') }}" style="
            display:flex; align-items:center; gap:.6rem;
            color:white; font-weight:bold; font-size:1.25rem;
            text-decoration:none;
        ">
            <span style="
                background:white; color:var(--biru-tebal);
                padding:.4rem .7rem; border-radius:50%; font-weight:bold;
            ">SMK</span>
            <span>Al‑Falah</span>
        </a>

        <nav>
            <ul style="
                list-style:none; display:flex; flex-wrap:wrap; gap:.35rem;
                background:rgba(255,255,255,.18); padding:.4rem .7rem; border-radius:40px;
            ">
                <li><a href="{{ url('/') }}" style="
                    padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;
                    "{{ request()->is('/') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}
                ">Beranda</a></li>

                <li><a href="{{ url('profil') }}" style="
                    padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;
                    "{{ request()->is('profil') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}
                ">Profil</a></li>

                <li><a href="{{ url('galeri') }}" style="
                    padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;
                    "{{ request()->is('galeri') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}
                ">Galeri</a></li>

                <li><a href="{{ url('ekstrakurikuler') }}" style="
                    padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;
                    "{{ request()->is('ekstrakurikuler*') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}
                ">Ekskul</a></li>

                <li><a href="{{ url('berita') }}" style="
                    padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;
                    "{{ request()->is('berita*') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}
                ">Berita</a></li>

                <li><a href="{{ url('kontak') }}" style="
                    padding:.45rem .9rem; border-radius:25px; color:white; text-decoration:none; font-size:.95rem;
                    "{{ request()->is('kontak') ? 'background:white; color:var(--biru-tebal); font-weight:bold;' : '' }}
                ">kontak</a></li>
            </ul>
        </nav>
    </div>
</header>