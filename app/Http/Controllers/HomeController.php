<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Ekstrakurikuler;
use App\Models\Jurusan;
use App\Models\ProfilSekolah;
use App\Support\SchoolData;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman Utama / Beranda
     */
    public function index()
    {
        $profil   = SchoolData::profil();
        $profilSekolah = ProfilSekolah::first();
        $jurusans = Jurusan::where('is_published', true)->orderBy('urutan')->get();
        $berita   = SchoolData::berita();
        $mitra    = SchoolData::mitra();
        $ppdb     = SchoolData::infoPpdb();
        $galeris  = Galeri::where('is_published', true)->latest()->take(6)->get();
        $ekstrakurikulers = Ekstrakurikuler::where('is_published', true)->latest()->take(4)->get();

        return view('home', compact(
            'profil',
            'profilSekolah',
            'jurusans',
            'berita',
            'mitra',
            'ppdb',
            'galeris',
            'ekstrakurikulers'
        ));
    }
}