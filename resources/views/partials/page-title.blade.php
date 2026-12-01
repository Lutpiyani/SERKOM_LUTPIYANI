{{-- JUDUL HALAMAN — GAYA MELENGKONG UNIK --}}
<section style="
    background: linear-gradient(135deg, var(--biru-cerah), var(--biru-tebal));
    color:white;
    padding:2.4rem 0;
    clip-path: polygon(0 0, 100% 0, 100% 82%, 0 100%);
">
    <div class="wadah">
        <h1 style="font-size:1.7rem; font-weight:700;">{{ $judul ?? 'Halaman' }}</h1>
        @isset($sub)
            <p style="opacity:.93; margin-top:.4rem;">{{ $sub }}</p>
        @endisset
    </div>
</section>