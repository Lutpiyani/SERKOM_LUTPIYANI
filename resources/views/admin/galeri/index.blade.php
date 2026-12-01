@extends('layouts.admin')
@section('content')
<h1 class="mb-4">🖼️ Daftar Foto Galeri</h1>
<a href="{{ route('admin.galeri.tambah') }}" class="btn btn-success mb-3">➕ Tambah Foto Baru</a>

@if($galeris->isEmpty())
    <div class="alert alert-info">Belum ada foto di galeri.</div>
@else
    <div class="row">
        @foreach($galeris as $foto)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('storage/' . $foto->foto) }}" alt="{{ $foto->judul }}" class="card-img-top" style="height:160px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/200x160?text=Foto'">
                <div class="card-body p-2">
                    <h6 class="card-title mb-1">{{ $foto->judul }}</h6>
                    <span class="badge {{ $foto->is_published ? 'bg-success' : 'bg-secondary' }}">
                        {{ $foto->is_published ? 'Tampil' : 'Sembunyi' }}
                    </span>
                </div>
                <div class="card-footer bg-white border-top-0 d-flex gap-1 p-2">
                    <a href="{{ route('admin.galeri.toggle', $foto->id) }}" class="btn btn-sm btn-warning">
                        {{ $foto->is_published ? '🙈' : '👁️' }}
                    </a>
                    <a href="{{ route('admin.galeri.edit', $foto->id) }}" class="btn btn-sm btn-primary">✏️</a>
                    <form action="{{ route('admin.galeri.hapus', $foto->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">🗑️</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    {{ $galeris->links() }}
@endif
@endsection