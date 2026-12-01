<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('singkat')->nullable();
            $table->string('ikon', 50)->nullable();
            $table->string('gambar');
            $table->text('info');
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('jurusans')->insert([
            ['kode' => 'dkv', 'nama' => 'Desain Komunikasi Visual', 'singkat' => 'DKV', 'ikon' => 'camera', 'gambar' => 'assets/images/jurusan-dkv.jpg', 'info' => 'Cabang ilmu seni dan desain.', 'urutan' => 1, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'tkj', 'nama' => 'Teknik Komputer & Jaringan', 'singkat' => 'TKJ', 'ikon' => 'hdd', 'gambar' => 'assets/images/jurusan-tkj.jpg', 'info' => 'Merakit dan mengelola jaringan komputer.', 'urutan' => 2, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'rpl', 'nama' => 'Rekayasa Perangkat Lunak', 'singkat' => 'RPL', 'ikon' => 'code', 'gambar' => 'assets/images/jurusan-rpl.jpg', 'info' => 'Membuat aplikasi dan situs web.', 'urutan' => 3, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'ak', 'nama' => 'Akuntansi & Keuangan', 'singkat' => 'Akuntansi', 'ikon' => 'calculator', 'gambar' => 'assets/images/jurusan-ak.jpg', 'info' => 'Pembukuan dan laporan keuangan.', 'urutan' => 4, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'tb', 'nama' => 'Tata Busana', 'singkat' => 'TB', 'ikon' => 'scissors', 'gambar' => 'assets/images/jurusan-tb.jpg', 'info' => 'Desain dan jahit busana.', 'urutan' => 5, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'tsm', 'nama' => 'Teknik & Bisnis Sepeda Motor', 'singkat' => 'TBSM', 'ikon' => 'bicycle', 'gambar' => 'assets/images/jurusan-tbsm.jpg', 'info' => 'Perawatan dan bisnis otomotif.', 'urutan' => 6, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'mp', 'nama' => 'Manajemen Perkantoran & Layanan Bisnis', 'singkat' => 'MP', 'ikon' => 'briefcase', 'gambar' => 'assets/images/jurusan-mplb.jpg', 'info' => 'Administrasi dan layanan perkantoran.', 'urutan' => 7, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('jurusans');
    }
};