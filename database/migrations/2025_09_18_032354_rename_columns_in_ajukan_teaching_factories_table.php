<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ajukan_teaching_factories', function (Blueprint $table) {
            if (Schema::hasColumn('ajukan_teaching_factories', 'penanggung_jawab')) {
                $table->renameColumn('penanggung_jawab', 'nama_penanggung_jawab');
            }
            if (Schema::hasColumn('ajukan_teaching_factories', 'jabatan')) {
                $table->renameColumn('jabatan', 'jabatan_penanggung_jawab');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ajukan_teaching_factories', function (Blueprint $table) {
            if (Schema::hasColumn('ajukan_teaching_factories', 'nama_penanggung_jawab')) {
                $table->renameColumn('nama_penanggung_jawab', 'penanggung_jawab');
            }
            if (Schema::hasColumn('ajukan_teaching_factories', 'jabatan_penanggung_jawab')) {
                $table->renameColumn('jabatan_penanggung_jawab', 'jabatan');
            }
        });
    }
};
