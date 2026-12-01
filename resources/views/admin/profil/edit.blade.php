@extends('layouts.admin')

@section('content')
<h1 class="mb-4">🏫 Profil Sekolah</h1>

@if($errors->any())
    <div class="alert alert-danger">Periksa kembali data yang dimasukkan.</div>
@endif

<div class="card" style="max-width:800px;">
    <div class="card-body">
        <form action="{{ route('admin.profil.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}" class="form-control" required>
                @error('nama_sekolah')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Slogan</label>
                <input type="text" name="slogan" value="{{ old('slogan', $profil->slogan) }}" class="form-control" required>
                @error('slogan')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Sekolah</label>
                <textarea name="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi', $profil->deskripsi) }}</textarea>
                @error('deskripsi')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="3" class="form-control" required>{{ old('alamat', $profil->alamat) }}</textarea>
                @error('alamat')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label">Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah', $profil->kepala_sekolah) }}" class="form-control">
                @error('kepala_sekolah')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <button type="submit" class="btn btn-primary">💾 Simpan Profil</button>
        </form>
    </div>
</div>
@endsection