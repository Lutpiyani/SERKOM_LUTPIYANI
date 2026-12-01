<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Models\Ekstrakurikuler;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// === HALAMAN DEPAN WEBSITE ===
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');

Route::get('/profil', [ProfilController::class, 'index'])->name('profil');

Route::get('/galeri', function () {
    return view('galeri');
})->name('galeri');

Route::get('/ekstrakurikuler', function () {
    $ekstrakurikulers = Ekstrakurikuler::where('is_published', true)->latest()->get();
    return view('ekstrakurikuler', compact('ekstrakurikulers'));
})->name('ekstrakurikuler');

Route::get('/berita', function () {
    return view('berita.index');
})->name('berita');

Route::get('/berita/{id}', function () {
    return view('berita.show');
});

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::get('/ppdb', function () {
    return view('ppdb');
})->name('ppdb');

Route::get('/kurikulum', function () {
    return view('kurikulum');
})->name('kurikulum');

// === ADMIN ROUTES ===
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

// Profil Sekolah Admin
Route::get('/admin/profil', [AdminController::class, 'profilEdit'])->name('admin.profil');
Route::put('/admin/profil', [AdminController::class, 'profilUpdate'])->name('admin.profil.update');

// Berita Admin
Route::get('/admin/berita', [AdminController::class, 'beritaIndex'])->name('admin.berita');
Route::get('/admin/berita/tambah', [AdminController::class, 'beritaCreate'])->name('admin.berita.tambah');
Route::post('/admin/berita', [AdminController::class, 'beritaStore'])->name('admin.berita.store');
Route::get('/admin/berita/{id}/edit', [AdminController::class, 'beritaEdit'])->name('admin.berita.edit');
Route::put('/admin/berita/{id}', [AdminController::class, 'beritaUpdate'])->name('admin.berita.update');
Route::delete('/admin/berita/{id}', [AdminController::class, 'beritaDestroy'])->name('admin.berita.hapus');
Route::get('/admin/berita/{id}/toggle', [AdminController::class, 'beritaTogglePublish'])->name('admin.berita.toggle');

// Galeri Admin
Route::get('/admin/galeri', [AdminController::class, 'galeriIndex'])->name('admin.galeri');
Route::get('/admin/galeri/tambah', [AdminController::class, 'galeriCreate'])->name('admin.galeri.tambah');
Route::post('/admin/galeri', [AdminController::class, 'galeriStore'])->name('admin.galeri.store');
Route::get('/admin/galeri/{id}/edit', [AdminController::class, 'galeriEdit'])->name('admin.galeri.edit');
Route::put('/admin/galeri/{id}', [AdminController::class, 'galeriUpdate'])->name('admin.galeri.update');
Route::delete('/admin/galeri/{id}', [AdminController::class, 'galeriDestroy'])->name('admin.galeri.hapus');
Route::get('/admin/galeri/{id}/toggle', [AdminController::class, 'galeriTogglePublish'])->name('admin.galeri.toggle');

// Ekstrakurikuler Admin
Route::get('/admin/ekstrakurikuler', [AdminController::class, 'ekstrakurikulerIndex'])->name('admin.ekstrakurikuler');
Route::get('/admin/ekstrakurikuler/tambah', [AdminController::class, 'ekstrakurikulerCreate'])->name('admin.ekstrakurikuler.tambah');
Route::post('/admin/ekstrakurikuler', [AdminController::class, 'ekstrakurikulerStore'])->name('admin.ekstrakurikuler.store');
Route::get('/admin/ekstrakurikuler/{id}/edit', [AdminController::class, 'ekstrakurikulerEdit'])->name('admin.ekstrakurikuler.edit');
Route::put('/admin/ekstrakurikuler/{id}', [AdminController::class, 'ekstrakurikulerUpdate'])->name('admin.ekstrakurikuler.update');
Route::delete('/admin/ekstrakurikuler/{id}', [AdminController::class, 'ekstrakurikulerDestroy'])->name('admin.ekstrakurikuler.hapus');
Route::get('/admin/ekstrakurikuler/{id}/toggle', [AdminController::class, 'ekstrakurikulerTogglePublish'])->name('admin.ekstrakurikuler.toggle');

// Jurusan Admin
Route::get('/admin/jurusan', [AdminController::class, 'jurusanIndex'])->name('admin.jurusan');
Route::get('/admin/jurusan/tambah', [AdminController::class, 'jurusanCreate'])->name('admin.jurusan.tambah');
Route::post('/admin/jurusan', [AdminController::class, 'jurusanStore'])->name('admin.jurusan.store');
Route::get('/admin/jurusan/{id}/edit', [AdminController::class, 'jurusanEdit'])->name('admin.jurusan.edit');
Route::put('/admin/jurusan/{id}', [AdminController::class, 'jurusanUpdate'])->name('admin.jurusan.update');
Route::delete('/admin/jurusan/{id}', [AdminController::class, 'jurusanDestroy'])->name('admin.jurusan.hapus');
Route::get('/admin/jurusan/{id}/toggle', [AdminController::class, 'jurusanTogglePublish'])->name('admin.jurusan.toggle');