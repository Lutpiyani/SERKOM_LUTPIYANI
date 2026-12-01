<?php

namespace App\Http\Controllers;

use App\Models\ProfilSekolah;
use App\Models\Jurusan;
use App\Support\SchoolData;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = SchoolData::profil();
        $profilSekolah = ProfilSekolah::first();
        $jurusans = Jurusan::where('is_published', true)->orderBy('urutan')->get();
        return view('profil', compact('profil', 'profilSekolah', 'jurusans'));
    }
}