<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('magang', function (Blueprint $table) {
    $table->id();
    $table->string('nama_sekolah');
    $table->string('nama_peserta');
    $table->string('nis_nim');
    $table->string('jurusan');
    $table->string('jenis_program');
    $table->string('lama_magang');
    $table->text('divisi');
    $table->string('email');
    $table->string('whatsapp');
    $table->text('motivasi');
    $table->string('cv');
    $table->string('surat_rekomendasi');
    $table->string('transkrip')->nullable();
    $table->string('portofolio')->nullable();
    $table->timestamps();
});
 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('magang');
    }
};
