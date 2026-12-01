<?php
use App\Models\Galeri;
?>
@extends('layouts.app')
@section('title', 'Galeri Kegiatan — SMK AL-FALAH TANJUNGJAYA')
@section('content')
<section class="bagian">
    <div class="wadah">
        <h1 class="judul-bagian">Galeri Kegiatan Sekolah</h1>
        <p style="text-align:center; max-width:750px; margin:0 auto 2.5rem;">Dokumentasi gedung, pembelajaran & acara sekolah SMK Al-Falah Tanjungjaya.</p>
        
        @php
            $galeris = App\Models\Galeri::where('is_published', true)->latest()->get();
        @endphp

        @if($galeris->isEmpty())
            <div style="text-align:center; padding:4rem 2rem; background:#f8f9fa; border-radius:12px;">
                <div style="font-size:3rem; margin-bottom:1rem;">🖼️</div>
                <h3 style="color:#003366; margin-bottom:0.5rem;">Belum Ada Foto</h3>
                <p style="color:#666;">Foto galeri akan ditampilkan di sini setelah ditambahkan oleh admin.</p>
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:1.5rem;">
                @foreach($galeris as $galeri)
                <div style="background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                    @if($galeri->foto)
                        <img src="{{ asset('storage/' . $galeri->foto) }}" alt="{{ $galeri->judul }}" style="width:100%; height:200px; object-fit:cover;">
                    @else
                        <div style="width:100%; height:200px; background:#e9ecef; display:flex; align-items:center; justify-content:center; font-size:2.5rem;">📷</div>
                    @endif
                    <div style="padding:1rem;">
                        <h4 style="margin:0; color:#003366;">{{ $galeri->judul }}</h4>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection