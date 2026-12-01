@extends('layouts/app')

@section('title', 'Baca Berita — SMK AL‑FALAH TANJUNGJAYA')

@section('content')
<section class="bagian">
    <div class="wadah" style="max-width:800px;">
        
        @php
            $berita = App\Models\Berita::findOrFail(request()->segment(2));
        @endphp

        {{-- Tombol Kembali --}}
        <a href="{{ url('berita') }}" style="display:inline-block; margin-bottom:1.5rem; color:#0057b8; text-decoration:none;">
            ← Kembali ke Daftar Berita
        </a>

        {{-- Foto Utama --}}
        @if($berita->foto)
            <img src="{{ asset('storage/' . $berita->foto) }}" alt="{{ $berita->judul }}" style="width:100%; height:auto; border-radius:12px; margin-bottom:2rem;">
        @endif

        {{-- Info --}}
        <span style="color:#888; font-size:.9rem;">
            <i class="bi bi-calendar3"></i> {{ $berita->created_at->format('d F Y') }}
        </span>

        {{-- Judul --}}
        <h1 style="color:#0057b8; font-size:1.8rem; margin:.8rem 0 2rem;">{{ $berita->judul }}</h1>

        {{-- Isi Berita --}}
        <div style="font-size:1rem; line-height:1.9; color:#333;">
            {!! nl2br(e($berita->konten)) !!}
        </div>

        <hr style="margin-top:2.5rem; border:none; border-top:1px solid #eee;">
        
        {{-- Navigasi Bawah --}}
        <div style="text-align:center; margin-top:1.5rem;">
            <a href="{{ url('berita') }}" style="display:inline-block; padding:.7rem 1.5rem; background:#0057b8; color:white; border-radius:6px; text-decoration:none;">
                ← Lihat Semua Berita
            </a>
        </div>

    </div>
</section>
@endsection