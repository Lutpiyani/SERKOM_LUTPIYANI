@extends('layouts.admin')

@section('content')
<h1 class="mb-4">⚽ Daftar Ekstrakurikuler</h1>
<a href="{{ route('admin.ekstrakurikuler.tambah') }}" class="btn btn-success mb-3">➕ Tambah Ekstrakurikuler</a>

@if($ekstrakurikulers->isEmpty())
    <div class="alert alert-info">Belum ada data ekstrakurikuler.</div>
@else
    <div class="row">
        @foreach($ekstrakurikulers as $kegiatan)
            @php($fotoUrl = str_starts_with($kegiatan->foto, 'assets/') ? asset($kegiatan->foto) : asset('storage/' . $kegiatan->foto))
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100">
                    <img src="{{ $fotoUrl }}" alt="{{ $kegiatan->nama }}" class="card-img-top" style="height:160px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $kegiatan->nama }}</h5>
                        <p class="card-text">{{ $kegiatan->deskripsi }}</p>
                        <span class="badge {{ $kegiatan->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $kegiatan->is_published ? 'Tampil' : 'Sembunyi' }}</span>
                    </div>
                    <div class="card-footer bg-white d-flex gap-1">
                        <a href="{{ route('admin.ekstrakurikuler.toggle', $kegiatan->id) }}" class="btn btn-sm btn-warning" aria-label="Ubah status tampilan">{{ $kegiatan->is_published ? '🙈' : '👁️' }}</a>
                        <a href="{{ route('admin.ekstrakurikuler.edit', $kegiatan->id) }}" class="btn btn-sm btn-primary" aria-label="Edit">✏️</a>
                        <form action="{{ route('admin.ekstrakurikuler.hapus', $kegiatan->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kegiatan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" aria-label="Hapus">🗑️</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{ $ekstrakurikulers->links() }}
@endif
@endsection