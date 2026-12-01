@extends('layouts.admin')

@section('content')
<h1 class="mb-4">➕ Tambah Ekstrakurikuler</h1>
<a href="{{ route('admin.ekstrakurikuler') }}" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form action="{{ route('admin.ekstrakurikuler.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" required>
                @error('nama')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Foto</label>
                <input type="file" name="foto" class="form-control" accept="image/*" required>
                <small class="text-muted">JPG, PNG, atau WebP. Maksimal 2 MB.</small>
                @error('foto')<small class="text-danger d-block">{{ $message }}</small>@enderror
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" name="is_published" value="1" class="form-check-input" id="pub" checked>
                <label class="form-check-label" for="pub">Tampilkan di website</label>
            </div>
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
        </form>
    </div>
</div>
@endsection