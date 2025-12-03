<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajukan_pelatihans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('asal_institusi');
            $table->string('program_studi')->nullable();
            $table->string('jenis_pelatihan'); // ganti string biar lebih efisien
            $table->string('jenis_sertifikasi');
            $table->string('skema_pelatihan');
            $table->text('alasan')->nullable();
            $table->string('whatsapp');
            $table->string('email');
            $table->string('cv_path');
            $table->string('surat_pengantar_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajukan_pelatihans');
    }
};
