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
        Schema::dropIfExists('periode_survei');

        Schema::create('periode_survei', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dibuat_oleh')->constrained('pengguna')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_periode', 150);
            $table->string('tahun_akademik', 20);
            $table->enum('semester', ['ganjil', 'genap', 'pendek'])->default('ganjil');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['draft', 'aktif', 'selesai'])->default('draft');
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
        Schema::dropIfExists('periode_survei');
        Schema::enableForeignKeyConstraints();
    }
};
