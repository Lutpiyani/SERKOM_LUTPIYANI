@extends('layouts.admin')

@section('content')
<h1 class="mb-4">➕ Tambah Berita</h1>
<a href="{{ route('admin.berita') }}" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Judul Berita</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Isi Berita</label>
                <textarea name="konten" rows="6" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Foto</label>
                <input type="file" name="foto" class="form-control">
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" name="is_published" class="form-check-input" id="pub" checked>
                <label class="form-check-label" for="pub">Langsung Publikasikan</label>
            </div>
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
        </form>
    </div>
</div>
@endsection