@extends('layouts.app')
@section('title','Detail Ekstrakurikuler')

@section('content')
    @include('partials.page-title', ['judul'=>'Nama Ekstrakurikuler','sub'=>'Informasi lengkap kegiatan'])

<section class="container">
    <div style="margin-top:2rem; background:white; border-radius:8px; padding:1.5rem; box-shadow:0 2px 8px rgba(0,0,0,.1);">
        <div style="height:200px; background:var(--biru); border-radius:6px; margin-bottom:1.5rem;"></div>
        <h2 style="color:var(--biru); border-bottom:2px solid var(--oranye); padding-bottom:.3rem;">Judul / Nama Ekskul</h2>
        <p style="margin-top:1rem;">Deskripsi lengkap: pembina, jadwal, tempat, tujuan kegiatan dan prestasi yang pernah diraih.</p>
        <p style="margin-top:.5rem;"><strong>Jadwal:</strong> Setiap hari ...</p>
        <p><strong>Pembina:</strong> Guru / Instruktur</p>
        <a href="{{ url('ekstrakurikuler') }}" class="btn" style="margin-top:1rem;">← Kembali ke Daftar</a>
    </div>
</section>
@endsection