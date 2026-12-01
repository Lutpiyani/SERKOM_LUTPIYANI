<?php
use App\Models\Berita;
use Illuminate\Support\Str;
?>
@extends('layouts.app')
@section('title', 'Berita & Pengumuman — SMK AL-FALAH TANJUNGJAYA')
@section('content')

<section class="bagian">
    <div class="wadah">
        <h1 class="judul-bagian" style="text-align:center; color:#0057b8; font-size:1.8rem;">Berita & Pengumuman Terkini</h1>
        <div style="width:80px; height:3px; background:#ff7a00; margin:.5rem auto 1rem auto; border-radius:2px;"></div>
        <p style="text-align:center; max-width:750px; margin:0 auto 2.5rem; color:#666;">Kumpulan informasi kegiatan, prestasi dan perkembangan terbaru sekolah.</p>

        @php
            $beritas = App\Models\Berita::where('is_published', true)->latest()->get();
        @endphp

        @if($beritas->isEmpty())
            <div style="text-align:center; padding:4rem 2rem; background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,87,184,.1);">
                <div style="font-size:3rem; margin-bottom:1rem;">📰</div>
                <h3 style="color:#0057b8; margin-bottom:.5rem;">Segera Hadir!</h3>
                <p style="color:#888;">Belum ada berita saat ini. Silakan kunjungi kembali nanti.</p>
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px,1fr)); gap:2rem;">
                @foreach($beritas as $berita)
                <div style="background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,87,184,.1); transition:transform .3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    
                    @if($berita->foto)
                        <img src="{{ asset('storage/' . $berita->foto) }}" alt="{{ $berita->judul }}" style="width:100%; height:220px; object-fit:cover;" onerror="this.style.display='none'">
                    @else
                        <div style="width:100%; height:220px; background:linear-gradient(135deg, #029be5, #0057b8); display:flex; align-items:center; justify-content:center; font-size:3rem; color:white;">📰</div>
                    @endif
                    
                    <div style="padding:1.5rem;">
                        <span style="font-size:.9rem; color:#888;">
                            {{ $berita->created_at->format('d F Y') }}
                        </span>
                        <h3 style="color:#0057b8; margin:.8rem 0; font-size:1.25rem;">{{ $berita->judul }}</h3>
                        <p style="color:#555; line-height:1.6; margin-bottom:1rem;">{{ Str::limit($berita->konten, 100) }}</p>
                        <a href="{{ url('berita/' . $berita->id) }}" style="color:#ff7a00; font-weight:bold; text-decoration:none;">Baca Selengkapnya →</a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection