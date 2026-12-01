@extends('layouts/app')

@section('title', 'Hubungi Kami — SMK AL‑FALAH TANJUNGJAYA')

@section('content')
<section class="bagian">
    <div class="wadah" style="max-width:800px;">
        <h1 class="judul-bagian" style="text-align:center; color:#0057b8; font-size:1.8rem;">Hubungi Kami</h1>
        <div style="width:80px; height:3px; background:#ff7a00; margin:.5rem auto 2rem auto;"></div>

        <div style="background:#fff; padding:2rem; border-radius:12px; box-shadow:0 4px 12px rgba(0,87,184,.1);">
            <h3 style="color:#0057b8; margin-bottom:1.5rem;">Alamat Sekolah</h3>
            <p style="font-size:1.05rem; line-height:1.8; margin-bottom:2rem;">
                📍 <strong>SMK Al-Falah Tanjungjaya</strong><br>
                Jl. Raya Tanjungjaya, Kec. Tanjungjaya,<br>
                Kab. Tasikmalaya, Jawa Barat — 46185
            </p>

            <h3 style="color:#0057b8; margin-bottom:1rem;">Kontak Kami</h3>
            <div style="display:grid; gap:1rem; margin-bottom:2rem;">
                <a href="https://wa.me/6287861939679" target="_blank" style="display:flex; align-items:center; gap:.8rem; padding:1rem; background:#25d366; color:white; border-radius:8px; text-decoration:none; font-weight:bold;">
                    📱 WhatsApp: 0878-6193-9679
                </a>
                <a href="mailto:info@smkalfalah.sch.id" style="display:flex; align-items:center; gap:.8rem; padding:1rem; background:#ea4335; color:white; border-radius:8px; text-decoration:none; font-weight:bold;">
                    ✉️ Email: info@smkalfalah.sch.id
                </a>
                <a href="tel:0265123456" style="display:flex; align-items:center; gap:.8rem; padding:1rem; background:#0057b8; color:white; border-radius:8px; text-decoration:none; font-weight:bold;">
                    ☎️ Telp: (0265) 123456
                </a>
            </div>

            <h3 style="color:#0057b8; margin-bottom:1rem;">Jam Operasional</h3>
            <p style="line-height:1.8;">
                Senin – Jumat : 07.00 – 15.00 WIB<br>
                Sabtu – Minggu : Libur
            </p>
        </div>
    </div>
</section>
@endsection