@extends('layouts.admin')

@section('content')
<h1 class="mb-4">✏️ Edit Berita</h1>
<a href="{{ route('admin.berita') }}" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Judul Berita</label>
                <input type="text" name="judul" value="{{ $berita->judul }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Isi Berita</label>
                <textarea name="konten" rows="6" class="form-control" required>{{ $berita->konten }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Foto Baru (kosongkan jika tidak diganti)</label>
                <input type="file" name="foto" class="form-control">
                @if($berita->foto)
                    <small>Foto saat ini: <img src="{{ asset('storage/' . $berita->foto) }}" style="height:80px; margin-left:8px;"></small>
                @endif
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" name="is_published" class="form-check-input" id="pub" {{ $berita->is_published ? 'checked' : '' }}>
                <label class="form-check-label" for="pub">Dipublikasikan</label>
            </div>
            <button typ