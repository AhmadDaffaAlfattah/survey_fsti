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
        Schema::dropIfExists('jawaban');

        Schema::create('jawaban', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuisioner_id')->constrained('kuisioner')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('pertanyaan_id')->constrained('pertanyaan')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('role')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studi')->cascadeOnUpdate()->nullOnDelete();
            $table->string('token_submit', 64);
            $table->unsignedTinyInteger('nilai_skor')->nullable();
            $table->text('teks_jawaban')->nullable();
            $table->timestamp('waktu_submit')->useCurrent();

            $table->index(['kuisioner_id', 'pertanyaan_id'], 'idx_jawaban_kuisioner_pertanyaan');
            $table->index('program_studi_id', 'idx_jawaban_prodi');
            $table->index('token_submit', 'idx_jawaban_token');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('jawaban');
        Schema::enableForeignKeyConstraints();
    }
};
