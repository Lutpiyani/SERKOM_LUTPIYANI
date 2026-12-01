@extends('layouts.admin')
@section('content')
<h1 class="mb-4">➕ Tambah Foto Galeri</h1>
<a href="{{ route('admin.galeri') }}" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card" style="max-width:550px;">
    <div class="card-body">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Judul Foto</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Pilih Foto <span class="text-danger">*</span></label>
                <input type="file" name="foto" class="form-control" required accept="image/*">
                <small class="text-muted">Format: JPG, PNG, WebP — Maksimal 2MB</small>
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" name="is_published" class="form-check-input" id="pub" checked>
                <label class="form-check-label" for="pub">Langsung Tampilkan di Website</label>
            </div>
            <button type="submit" class="btn btn-primary">💾 Simpan Foto</button>
        </form>
    </div>
</div>
@endsection