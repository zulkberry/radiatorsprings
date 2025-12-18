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
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('id_sso');
            $table->unsignedBigInteger('id_cabang')->nullable();
            $table->unsignedBigInteger('id_jabatan')->nullable();
            $table->tinyInteger('status_karyawan')->nullable();
            $table->string('nik', 16)->nullable();
            $table->string('tempat_lahir', 70)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->boolean('jk')->nullable();
            $table->text('alamat_ktp')->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('agama', 30)->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('status', 25)->nullable();
            $table->string('jmlh_anak')->default('0');
            $table->date('tanggal_mulai')->nullable();
            $table->string('no_hp_kel')->nullable();
            $table->string('foto_ktp')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->foreign('id_cabang')->references('id')->on('cabang')->onDelete('cascade');
            $table->foreign('id_jabatan')->references('id')->on('jabatan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};
