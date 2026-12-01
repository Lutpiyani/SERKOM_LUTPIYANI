<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('profils', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->text('slogan');
            $table->text('deskripsi');
            $table->text('alamat');
            $table->string('kepala_sekolah')->nullable();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('profils'); }
};