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
    Schema::table('ajukan_teaching_factories', function (Blueprint $table) {
        if (!Schema::hasColumn('ajukan_teaching_factories', 'nama_instansi')) {
            $table->string('nama_instansi')->after('id');
        }
        if (!Schema::hasColumn('ajukan_teaching_factories', 'nama_penanggung_jawab')) {
            $table->string('nama_penanggung_jawab')->after('nama_instansi');
        }
        if (!Schema::hasColumn('ajukan_teaching_factories', 'jabatan_penanggung_jawab')) {
            $table->string('jabatan_penanggung_jawab')->after('nama_penanggung_jawab');
        }
        if (!Schema::hasColumn('ajukan_teaching_factories', 'alamat_instansi')) {
            $table->text('alamat_instansi')->after('whatsapp');
        }
        if (!Schema::hasColumn('ajukan_teaching_factories', 'jumlah_peserta')) {
            $table->integer('jumlah_peserta')->after('alamat_instansi');
        }
        if (!Schema::hasColumn('ajukan_teaching_factories', 'deskripsi_kolaborasi')) {
            $table->text('deskripsi_kolaborasi')->nullable()->after('jumlah_peserta');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ajukan_teaching_factories', function (Blueprint $table) {
            //
        });
    }
};
