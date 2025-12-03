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
        Schema::create('ajukan_teaching_factories', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi'); // Nama Sekolah / Universitas
            $table->string('nama_penanggung_jawab'); // Nama Penanggung Jawab
            $table->string('jabatan_penanggung_jawab'); // Jabatan
            $table->string('email'); // Email
            $table->string('whatsapp'); // Nomor WhatsApp
            $table->text('alamat_instansi'); // Alamat Lengkap
            $table->integer('jumlah_peserta'); // Jumlah Peserta
            $table->text('deskripsi_kolaborasi')->nullable(); // Rencana Kolaborasi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ajukan_teaching_factories');
    }
};
