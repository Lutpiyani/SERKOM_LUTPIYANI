@extends('layouts.admin')

@section('content')
<h1 class="mb-4">📊 Dashboard Admin</h1>

<div class="row">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $jumlahBerita ?? 0 }}</h3>
                <p>Total Berita</p>
                <a href="{{ route('admin.berita') }}" class="btn btn-primary">Kelola Berita</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $jumlahGaleri ?? 0 }}</h3>
                <p>Total Foto Galeri</p>
                <a href="{{ route('admin.galeri') }}" class="btn btn-primary">Kelola Galeri</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $jumlahEkstrakurikuler ?? 0 }}</h3>
                <p>Total Ekstrakurikuler</p>
                <a href="{{ route('admin.ekstrakurikuler') }}" class="btn btn-primary">Kelola Ekstrakurikuler</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3>Profil</h3>
                <p>Informasi Sekolah</p>
                <a href="{{ route('admin.profil') }}" class="btn btn-primary">Kelola Profil</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $jumlahJurusan ?? 0 }}</h3>
                <p>Total Jurusan</p>
                <a href="{{ route('admin.jurusan') }}" class="btn btn-primary">Kelola Jurusan</a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5>Selamat Datang di Panel Admin</h5>
        <p class="text-muted">Gunakan menu di samping untuk mengelola konten website SMK Al-Falah Tanjungjaya.</p>
    </div>
</div>
@endsection