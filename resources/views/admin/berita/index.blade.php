@extends('layouts.admin')

@section('content')
<h1 class="mb-4">📰 Daftar Berita</h1>
<a href="{{ route('admin.berita.tambah') }}" class="btn btn-success mb-3">➕ Tambah Berita Baru</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($beritas->isEmpty())
    <div class="alert alert-info">Belum ada berita.</div>
@else
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="280">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($beritas as $berita)
                    <tr>
                        <td>{{ $berita->judul }}</td>
                        <td>
                            @if($berita->is_published)
                                <span class="badge bg-success">Dipublikasikan</span>
                            @else
                                <span class="badge bg-secondary">Diarsipkan</span>
                            @endif
                        </td>
                        <td>{{ $berita->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.berita.toggle', $berita->id) }}" class="btn btn-sm btn-warning">
                                {{ $berita->is_published ? '🙈 Sembunyikan' : '👁️ Tampilkan' }}
                            </a>
                            <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-sm btn-primary">✏️ Edit</a>
                            <form action="{{ route('admin.berita.hapus', $berita->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        {{ $beritas->links() }}
    </div>
@endif
@endsection