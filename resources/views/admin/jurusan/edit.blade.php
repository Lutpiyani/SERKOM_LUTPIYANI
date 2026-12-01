@extends('layouts.admin')

@section('content')
<h1 class="mb-4">✏️ Edit Jurusan</h1>
<a href="{{ route('admin.jurusan') }}" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card" style="max-width:750px;">
    <div class="card-body">
        <form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kode Jurusan</label>
                    <input type="text" name="kode" value="{{ old('kode', $jurusan->kode) }}" class="form-control" required>
                    @error('kode')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nama Jurusan</label>
                    <input type="text" name="nama" value="{{ old('nama', $jurusan->nama) }}" class="form-control" required>
                    @error('nama')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Singkat (opsional)</label>
                <input type="text" name="singkat" value="{{ old('singkat', $jurusan->singkat) }}" class="form-control">
                @error('singkat')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="info" rows="4" class="form-control" required>{{ old('info', $jurusan->info) }}</textarea>
                @error('info')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ikon (opsional)</label>
                    <input type="text" name="ikon" value="{{ old('ikon', $jurusan->ikon) }}" class="form-control">
                    @error('ikon')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $jurusan->urutan) }}" min="1" class="form-control" required>
                    @error('urutan')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Ganti Foto (opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <small class="text-muted">JPG, PNG, atau WebP. Maksimal 2 MB.</small>
                @error('gambar')<small class="text-danger d-block">{{ $message }}</small>@enderror
            </div>
            <div class="mb-3">
                @php($gambarJurusan = str_starts_with($jurusan->gambar, 'assets/') ? asset($jurusan->gambar) : asset('storage/' . $jurusan->gambar))
                <img src="{{ $gambarJurusan }}" alt="{{ $jurusan->nama }}" style="height:100px; object-fit:cover;">
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" name="is_published" value="1" class="form-check-input" id="pub" {{ old('is_published', $jurusan->is_published) ? 'checked' : '' }}>
                <label class="form-check-label" for="pub">Tampilkan di website</label>
            </div>
            <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection