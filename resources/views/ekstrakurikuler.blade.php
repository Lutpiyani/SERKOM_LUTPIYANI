@extends('layouts/app')
@section('title','Ekstrakurikuler — SMK AL‑FALAH TANJUNGJAYA')
@section('content')
<section class="bagian">
    <div class="wadah">
        <h1 class="judul-bagian">Kegiatan Ekstrakurikuler</h1>
        <p style="text-align:center; max-width:750px; margin:0 auto 2.5rem;">Kembangkan bakat &amp; kebersamaan di luar jam pelajaran.</p>
        <div class="grid-foto">
            @forelse($ekstrakurikulers as $kegiatan)
                @php($fotoUrl = str_starts_with($kegiatan->foto, 'assets/') ? asset($kegiatan->foto) : asset('storage/' . $kegiatan->foto))
                <div class="kartu-foto">
                    <img src="{{ $fotoUrl }}" alt="{{ $kegiatan->nama }}">
                    <div style="padding:1rem; background:white;">
                        <h4 style="color:var(--biru-tebal); margin:.3rem 0;">{{ $kegiatan->nama }}</h4>
                        <p style="font-size:.9rem; color:var(--teks-ringan);">{{ $kegiatan->deskripsi }}</p>
                    </div>
                </div>
            @empty
                <p>Belum ada kegiatan ekstrakurikuler yang ditampilkan.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection