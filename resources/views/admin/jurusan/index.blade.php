@extends('layouts.admin')

@section('content')
<h1 class="mb-4">🎓 Daftar Jurusan</h1>
<a href="{{ route('admin.jurusan.tambah') }}" class="btn btn-success mb-3">➕ Tambah Jurusan</a>

@if($jurusans->isEmpty())
    <div class="alert alert-info">Belum ada data jurusan.</div>
@else
    <div class="row">
        @foreach($jurusans as $jurusan)
            @php($gambarJurusan = str_starts_with($jurusan->gambar, 'assets/') ? asset($jurusan->gambar) : asset('storage/' . $jurusan->gambar))
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <img src="{{ $gambarJurusan }}" alt="{{ $jurusan->nama }}" class="card-img-top" style="height:180px; object-fit:cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-2">
                            <h5 class="card-title">{{ $jurusan->nama }}</h5>
                            <span class="badge bg-light text-dark">{{ $jurusan->kode }}</span>
                        </div>
                        <p class="card-text">{{ $jurusan->info }}</p>
                        <span class="badge {{ $jurusan->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $jurusan->is_published ? 'Tampil' : 'Sembunyi' }}</span>
                        <span class="badge bg-info text-dark">Urutan {{ $jurusan->urutan }}</span>
                    </div>
                    <div class="card-footer bg-white d-flex gap-1">
                        <a href="{{ route('admin.jurusan.toggle', $jurusan->id) }}" class="btn btn-sm btn-warning" aria-label="Ubah status tampilan">{{ $jurusan->is_published ? '🙈' : '👁️' }}</a>
                        <a href="{{ route('admin.jurusan.edit', $jurusan->id) }}" class="btn btn-sm btn-primary" aria-label="Edit">✏️</a>
                        <form action="{{ route('admin.jurusan.hapus', $jurusan->id) }}" method="POST" onsubmit="return confirm('Yakin hapus jurusan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" aria-label="Hapus">🗑️</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{ $jurusans->links() }}
@endif
@endsection