<?php

namespace App\Support;

class SchoolData
{
    /**
     * Data Profil Sekolah SMK AL‑FALAH TANJUNGJAYA
     */
    public static function profil()
    {
        return [
            'nama_sekolah'     => 'SMK AL‑FALAH TANJUNGJAYA',
            'singkatan'        => 'SMK AL‑FALAH',
            'semboyan'         => 'Menjadi Pribadi Unggul dan Produktif',
            'deskripsi'        => 'Sekolah Menengah Kejuruan berbasis pesantren untuk melahirkan praktisi handal yang berakhlak mulia dan hafal Al‑Qur’an.',
            
            'npsn'             => '20254606',
            'status'           => 'Swasta / Yayasan Pesantren Al‑Falah',
            'akreditasi'       => 'A',
            'tahun_berdiri'    => '',
            'pimpinan'         => '',
            
            'alamat'           => 'Jl. KH. Ahmad Faqih, Kebonkalapa, Cibalanarik',
            'kecamatan'        => 'Tanjungjaya',
            'kabupaten'        => 'Tasikmalaya',
            'provinsi'         => 'Jawa Barat',
            'pos'              => '46184',
            
            'telepon'          => '(0265) 549380',
            'email'            => 'smkaf_tanjungjaya@yahoo.co.id',
            'website'          => 'smkalfalahtanjungjaya.sch.id',
            
            'warna' => [
                'utama'    => '#0a7294',
                'aksen'    => '#ff9800',
                'gelap'    => '#054860',
            ],
            
            'unggulan' => [
                'BERBASIS PESANTREN',
                'SEKOLAH RAMAH & NYAMAN',
                'TERHUBUNG DENGAN DUNIA USAHA/INDUSTRI',
                'PELAYANAN PENEMPATAN KERJA KHUSUS',
            ],
        ];
    }

    /**
     * Daftar Jurusan / Kompetensi Keahlian
     */
    public static function jurusan()
    {
        return [
            [
                'kode'   => 'adm',
                'nama'   => 'Otomatisasi & Tata Kelola Perkantoran',
                'singkat'=> 'Administrasi & Tata Busana',
                'ikon'   => 'briefcase',
                'gambar' => 'assets/img/jurusan/adm.jpg',
                'info'   => 'Keahlian administrasi perkantoran & layanan umum profesional.'
            ],
            [
                'kode'   => 'tsm',
                'nama'   => 'Teknik & Bisnis Sepeda Motor',
                'singkat'=> 'Teknik Motor',
                'ikon'   => 'bicycle',
                'gambar' => 'assets/img/jurusan/motor.jpg',
                'info'   => 'Perbaikan & kewirausahaan kendaraan bermotor.'
            ],
            [
                'kode'   => 'tkj',
                'nama'   => 'Teknik Komputer & Jaringan',
                'singkat'=> 'Jaringan Komputer',
                'ikon'   => 'hdd',
                'gambar' => 'assets/img/jurusan/tkj.jpg',
                'info'   => 'Merakit & konfigurasi jaringan komputer/internet.'
            ],
            [
                'kode'   => 'rpl',
                'nama'   => 'Rekayasa Perangkat Lunak',
                'singkat'=> 'Pemrograman & Aplikasi',
                'ikon'   => 'code',
                'gambar' => 'assets/img/jurusan/rpl.jpg',
                'info'   => 'Membuat program & pengujian sistem.'
            ],
            [
                'kode'   => 'mm',
                'nama'   => 'Multimedia',
                'singkat'=> 'Desain & Produksi Media',
                'ikon'   => 'camera',
                'gambar' => 'assets/img/jurusan/mm.jpg',
                'info'   => 'Desain grafis, animasi, video & konten kreatif.'
            ],
            [
                'kode'   => 'ak',
                'nama'   => 'Akuntansi & Keuangan Lembaga',
                'singkat'=> 'Keuangan & Pembukuan',
                'ikon'   => 'calculator',
                'gambar' => 'assets/img/jurusan/akun.jpg',
                'info'   => 'Pencatatan keuangan & laporan akuntansi.'
            ],
        ];
    }

    /**
     * Daftar Berita / Kabar Sekolah
     */
    public static function berita()
    {
        return [
            [
                'slug'   => 'pemilihan-pmr',
                'judul'  => 'Terpilihnya Ketua & Wakil Ketua PMR',
                'ringkas'=> 'Proses berjalan tertib demi kemajuan organisasi siswa.',
                'gambar' => 'assets/img/berita/pmr.jpg',
                'tgl'    => '2025-01-15',
            ],
            [
                'slug'   => 'pengurus-ipnu',
                'judul'  => 'Terbentuk Pengurus Pemuda Masa Bakti Baru',
                'ringkas'=> 'Selamat & sukses kepengurusan periode baru.',
                'gambar' => 'assets/img/berita/pemuda.jpg',
                'tgl'    => '2024-12-10',
            ],
        ];
    }

    /**
     * Mitra Kerjasama
     */
    public static function mitra()
    {
        return [
            ['nama' => 'Bantex', 'logo' => 'assets/img/mitra/bantex.png'],
            ['nama' => 'CyberLabs', 'logo' => 'assets/img/mitra/cyberlabs.png'],
            ['nama' => 'BNI', 'logo' => 'assets/img/mitra/bni.png'],
            ['nama' => 'Axioo', 'logo' => 'assets/img/mitra/axioo.png'],
            ['nama' => 'NusaEdu', 'logo' => 'assets/img/mitra/nusaedu.png'],
        ];
    }

    /**
     * Info PPDB
     */
    public static function infoPpdb()
    {
        return [
            'judul'  => 'Penerimaan Peserta Didik Baru',
            'tahun'  => 'TAHUN AJARAN 2025/2026',
            'ajakan' => 'Yuk, Bergabung Bersama Kami!',
            'tombol' => 'DAFTAR SEKARANG',
        ];
    }
}