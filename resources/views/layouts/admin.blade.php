<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin — SMK Al-Falah Tanjungjaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4f8; }
        .sidebar { background-color: #003366; min-height: 100vh; }
        .sidebar a { color: white; padding: 12px 20px; display: block; text-decoration: none; }
        .sidebar a:hover { background-color: #0057b8; }
        .sidebar a.active { background-color: #ff7a00; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            {{-- SIDEBAR --}}
            <div class="col-md-2 sidebar p-0">
                <h4 class="text-white text-center py-3 border-bottom">SMK Al-Falah</h4>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
                <a href="{{ route('admin.profil') }}" class="{{ request()->routeIs('admin.profil*') ? 'active' : '' }}">🏫 Profil Sekolah</a>
                <a href="{{ route('admin.berita') }}" class="{{ request()->routeIs('admin.berita*') ? 'active' : '' }}">📰 Kelola Berita</a>
                <a href="{{ route('admin.galeri') }}" class="{{ request()->routeIs('admin.galeri*') ? 'active' : '' }}">🖼️ Kelola Galeri</a>
                <a href="{{ route('admin.ekstrakurikuler') }}" class="{{ request()->routeIs('admin.ekstrakurikuler*') ? 'active' : '' }}">⚽ Ekstrakurikuler</a>
                <a href="{{ route('admin.jurusan') }}" class="{{ request()->routeIs('admin.jurusan*') ? 'active' : '' }}">🎓 Kelola Jurusan</a>
                <a href="{{ url('/') }}">🏠 Kembali ke Website</a>
            </div>

            {{-- KONTEN UTAMA --}}
            <div class="col-md-10 p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>