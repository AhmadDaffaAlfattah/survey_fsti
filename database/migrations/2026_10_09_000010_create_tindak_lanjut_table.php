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
        Schema::dropIfExists('tindak_lanjut');

        Schema::create('tindak_lanjut', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_survei_id')->constrained('periode_survei')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('kategori_indikator_id')->nullable()->constrained('kategori_indikator')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('dibuat_oleh')->constrained('pengguna')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('judul_rekomendasi', 255);
            $table->text('deskripsi_masalah');
            $table->text('rencana_tindakan');
            $table->string('penanggung_jawab', 150)->nullable();
            $table->enum('status', ['direncanakan', 'dalam_proses', 'selesai', 'ditolak'])->default('direncanakan');
            $table->text('catatan_fakultas')->nullable();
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
        Schema::dropIfExists('tindak_lanjut');
        Schema::enableForeignKeyConstraints();
    }
};
