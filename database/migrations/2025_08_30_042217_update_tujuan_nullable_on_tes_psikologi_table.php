<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tes_psikologi', function (Blueprint $table) {
            $table->text('tujuan')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('tes_psikologi', function (Blueprint $table) {
            $table->text('tujuan')->nullable(false)->change();
        });
    }
};
