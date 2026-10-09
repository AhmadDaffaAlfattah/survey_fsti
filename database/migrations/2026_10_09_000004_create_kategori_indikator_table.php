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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('kategori_indikator');

        Schema::create('kategori_indikator', function (Blueprint $table) {
            $table->id();
            $table->string('kode_indikator', 30)->nullable()->unique();
            $table->string('nama_indikator', 150);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('kategori_indikator');
        Schema::enableForeignKeyConstraints();
    }
};
