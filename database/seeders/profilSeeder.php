<?php
namespace Database\Seeders;
use App\Models\ProfilSekolah;
use Illuminate\Database\Seeder;
class ProfilSeeder extends Seeder
{
    public function run()
    {
        ProfilSekolah::create([
            'nama_sekolah' => 'SMK AL FALAH TANJUNGJAYA',
            'slogan'       => 'Unggul dan Berakhlak Mulia',
            'deskripsi'    => 'Sekolah kejuruan berbasis pesantren Tasikmalaya',
            'alamat'       => 'Jl. KH. Ahmad Faqih, Kebonkalapa, Tanjungjaya',
            'kepala_sekolah' => 'Bapak/Ibu Kepala Sekolah'
        ]);
    }
}