<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /**
     * Halaman Galeri Foto Sekolah
     */
    public function index()
    {
        // Bisa tambah data dinamis nanti, contoh susunan:
        $foto = [
            ['judul' => 'Lingkungan Sekolah', 'gambar' => 'assets/img/galeri/sekolah.jpg'],
            ['judul' => 'Kegiatan Belajar',  'gambar' => 'assets/img/galeri/belajar.jpg'],
            ['judul' => 'Fasilitas Lab',     'gambar' => 'assets/img/galeri/lab.jpg'],
            ['judul' => 'Prestasi & Lomba',  'gambar' => 'assets/img/galeri/prestasi.jpg'],
            ['judul' => 'Kegiatan Pesantren','gambar' => 'assets/img/galeri/pesantren.jpg'],
            ['judul' => 'Ekstrakurikuler',   'gambar' => 'assets/img/galeri/ekskul.jpg'],
        ];

        return view('galeri', compact('foto'));
    }
}