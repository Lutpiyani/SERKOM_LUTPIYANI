{{-- KAKI HALAMAN — BENTUK LENGKUNG DI ATAS --}}
<footer style="
    background: var(--biru-tebal);
    color:white;
    padding-top: 3rem;
    padding-bottom:1rem;
    margin-top:2rem;
    border-top-left-radius: 40px;
    border-top-right-radius: 40px;
">
    <div class="wadah" style="
        display:grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap:1.7rem;
        margin-bottom:2rem;
    ">
        <div>
            <h4 style="border-bottom:2px solid rgba(255,255,255,.25); padding-bottom:.4rem;">Tentang Sekolah</h4>
            <p style="margin-top:.7rem; opacity:0.94;">
                SMK Al‑Falah Tanjungjaya — pendidikan kejuruan terpadu keterampilan &amp; nilai luhur, nyaman &amp; cerah untuk berkembang.
            </p>
        </div>
        <div>
            <h4 style="border-bottom:2px solid rgba(255,255,255,.25); padding-bottom:.4rem;">Alamat Lengkap</h4>
            <p style="margin-top:.7rem; opacity:0.94;">
                Jl. KH. Ahmad Faqih — Kebonkalapa<br>
                Kecamatan Tanjungjaya — Tasikmalaya<br>
                Jawa Barat — Kode Pos 46184
            </p>
        </div>
        <div>
            <h4 style="border-bottom:2px solid rgba(255,255,255,.25); padding-bottom:.4rem;">Kontak &amp; Info</h4>
            <p style="margin-top:.7rem; opacity:0.94;">
                📞 Telepon: (0265) 549380<br>
                ✉ Email: smkaf_tanjungjaya@yahoo.co.id
            </p>
            <div style="margin-top:.8rem;">
                <small>Ikuti kami di jejaring sosial resmi</small>
            </div>
        </div>
    </div>
    <div style="text-align:center; font-size:.9rem; opacity:.8; border-top:1px solid rgba(255,255,255,.15); padding-top:1rem;">
        &copy; {{ date('Y') }} SMK AL‑FALAH — Desain asli &amp; dikembangkan sendiri
    </div>
</footer>