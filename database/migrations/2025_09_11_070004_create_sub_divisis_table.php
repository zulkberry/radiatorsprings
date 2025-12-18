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
        Schema::create('sub_divisi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_divisi');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('singkatan')->nullable();
            $table->string('slug');
            $table->integer('level');
            $table->timestamps();

            $table->foreign('id_divisi')->references('id')->on('divisi')->onDelete('cascade');

            // optional: tambahkan foreign key ke dirinya sendiri
            $table->foreign('parent_id')
                ->references('id')
                ->on('sub_divisi')
                ->onDelete('cascade'); // atau set null sesuai kebutuhan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_divisis');
    }
};
