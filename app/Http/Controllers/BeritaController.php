<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        return view('berita.index');
    }

    public function show($id)
    {
        $berita = [
            1 => [
                'judul' => 'Kegiatan Pembelajaran Semester Baru',
                'tanggal' => '30 Agustus 2026',
                'foto' => asset('assets/images/berita-semester-baru.jpg'),
                'isi' => '
                <p>Semester baru telah dimulai! Seluruh siswa/siswi SMK Al-Falah Tanjungjaya kembali mengikuti kegiatan pembelajaran dengan semangat baru. Suasana sekolah terlihat hidup dan penuh keceriaan.</p>
                <p>Pembelajaran berjalan dengan teratur, siswa mulai beradaptasi dengan jadwal baru dan guru-guru telah menyiapkan materi pembelajaran yang menarik dan relevan.</p>
                <p>Semoga di semester ini seluruh siswa dapat meraih prestasi yang lebih baik dari sebelumnya. Tetap semangat belajar!</p>
                '
            ],
            2 => [
                'judul' => 'Prestasi Lomba & Ekstrakurikuler',
                'tanggal' => '25 Agustus 2026',
                'foto' => asset('assets/images/berita-prestasi.jpg'),
                'isi' => '
                <p>Selamat kepada paskibra SMK Al-Falah Tanjungjaya yang telah meraih kejuaraan di tingkat SMA/MA/SMK!</p>
                <p>Berbagai cabang lomba berhasil dimenangkan, mulai dari olahraga, seni, hingga keilmuan. Ini membuktikan bahwa siswa kami tidak hanya cerdas secara akademik, tetapi juga berbakat di bidang lain.</p>
                <p>Semoga prestasi ini menjadi motivasi untuk terus berlatih dan berprestasi hingga tingkat yang lebih tinggi lagi.</p>
                '
            ],
            3 => [
                'judul' => 'Perbaikan & Kenyamanan Sekolah',
                'tanggal' => '18 Agustus 2026',
                'foto' => asset('assets/images/berita-lingkungan.jpg'),
                'isi' => '
                <p>Pihak sekolah terus berupaya mempercantik dan memperbaiki fasilitas demi kenyamanan belajar para siswa. Mulai dari pengecatan ulang gedung, perawatan taman, hingga peningkatan fasilitas kelas.</p>
                <p>Lingkungan sekolah yang bersih, rapi, dan asri diharapkan dapat membuat siswa merasa nyaman dan betah saat belajar. Kenyamanan adalah kunci untuk meningkatkan konsentrasi dan prestasi.</p>
                <p>Mari kita jaga bersama kebersihan dan fasilitas sekolah yang sudah ada.</p>
                '
            ]
        ];

        $data = $berita[$id] ?? [
            'judul' => 'Berita Tidak Ditemukan',
            'tanggal' => '',
            'foto' => asset('assets/images/banner-sekolah.jpg'),
            'isi' => '<p>Maaf, berita yang Anda cari tidak tersedia.</p>'
        ];

        return view('berita.show', $data);
    }
}