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
        Schema::dropIfExists('laporan');

        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_survei_id')->constrained('periode_survei')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('dibuat_oleh')->constrained('pengguna')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('judul_laporan', 255);
            $table->string('format_file', 10)->default('pdf');
            $table->string('path_file', 255);
            $table->text('ringkasan_eksekutif')->nullable();
            $table->timestamp('tanggal_dibuat')->useCurrent();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('laporan');
        Schema::enableForeignKeyConstraints();
    }
};
