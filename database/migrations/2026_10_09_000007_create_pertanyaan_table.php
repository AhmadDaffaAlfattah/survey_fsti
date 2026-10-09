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
        Schema::dropIfExists('pertanyaan');

        Schema::create('pertanyaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuisioner_id')->constrained('kuisioner')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('kategori_indikator_id')->constrained('kategori_indikator')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('teks_pertanyaan');
            $table->enum('tipe_jawaban', ['skala_likert_4', 'skala_likert_5', 'teks_esai', 'pilihan_ganda'])->default('skala_likert_5');
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('wajib_diisi')->default(true);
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
        Schema::dropIfExists('pertanyaan');
        Schema::enableForeignKeyConstraints();
    }
};
