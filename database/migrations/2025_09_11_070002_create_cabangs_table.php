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
        Schema::create('cabang', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->integer('dewan_komisaris')->nullable();
            $table->integer('direktur_utama')->nullable();
            $table->integer('wakil_direktur')->nullable();
            $table->integer('kepala_cabang')->nullable();
            $table->integer('kepala_teknisi')->nullable();
            $table->string('singkatan', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabangs');
    }
};
