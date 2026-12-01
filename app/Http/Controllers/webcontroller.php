<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilSekolah;

class WebController extends Controller
{
    public function beranda()
    {
        $profil = ProfilSekolah::first();
        if (!$profil) {
            $profil = (object)[
                'nama_sekolah' => 'SMK AL FALAH TANJUNGJAYA',
                'slogan'       => 'Menjadi Pribadi Unggul dan Produktif',
                'deskripsi'    => 'Sekolah Menengah Kejuruan berbasis pesantren.',
                'alamat'       => 'Jl. KH. Ahmad Faqih, Tanjungjaya, Tasikmalaya'
            ];
        }
        return view('beranda', compact('profil'));
    }

    public function profil()
    {
        return view('profil');
    }

    public function kurikulum()
    {
        return view('kurikulum');
    }

    public function galeri()
    {
        return view('galeri');
    }

    public function ekskul()
    {
        return view('ekskul');
    }

    public function berita()
    {
        return view('berita');
    }

    public function kontak()
    {
        return view('kontak');
    }
}