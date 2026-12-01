<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi');
            $table->string('foto');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('ekstrakurikulers')->insert([
            ['nama' => 'Pramuka', 'deskripsi' => 'Disiplin & kepemimpinan.', 'foto' => 'assets/images/ekskul-pramuka.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Voli', 'deskripsi' => 'Cabang Olahraga.', 'foto' => 'assets/images/ekskul-voli.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Futsal', 'deskripsi' => 'Cabang Olahraga.', 'foto' => 'assets/images/ekskul-futsal.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Sanggar & Seni', 'deskripsi' => 'Tari & musik daerah.', 'foto' => 'assets/images/ekskul-sanggar.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ippnu', 'deskripsi' => 'Belajar Berjuang Bertakwa.', 'foto' => 'assets/images/ekskul-ippnu.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Pmr', 'deskripsi' => 'Berkarya & Memberikan Pertolongan.', 'foto' => 'assets/images/ekskul-pmr.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Paskibra', 'deskripsi' => 'Kedisiplinan, Kepemimpinan & Nasionalisme.', 'foto' => 'assets/images/ekskul-paskibra.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Pks', 'deskripsi' => 'Patroli Keamanan Sekolah.', 'foto' => 'assets/images/ekskul-pks.jpg', 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikulers');
    }
};