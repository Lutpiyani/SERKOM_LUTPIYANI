@extends('layouts.admin')

@section('content')
<h1 class="mb-4">✏️ Edit Foto Galeri</h1>
<a href="{{ route('admin.galeri') }}" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Judul Foto</label>
                <input type="text" name="judul" value="{{ $galeri->judul }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Foto Saat Ini</label>
                @if($galeri->foto)
                    <img src="{{ asset('storage/' . $galeri->foto) }}" alt="{{ $galeri->judul }}" style="max-height:150px; border-radius:6px;">
                @else
                    <span class="text-muted">Belum ada foto</span>
                @endif
            </div>
            <div class="mb-3">
                <label class="form-label">Ganti Foto Baru (kosongkan jika tidak diganti)</label>
                <input type="file" name="foto" class="form-control">
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" name="is_published" class="form-check-input" id="pub" {{ $galeri->is_published ? 'checked' : '' }}>
                <label class="form-check-label" for="pub">Tampilkan di Galeri</label>
            </div>
            <button type="submit" class="btn btn-primary">💾 Perbarui</button>
        </form>
    </div>
</div>
@endsection