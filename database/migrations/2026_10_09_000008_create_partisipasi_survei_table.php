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
        Schema::dropIfExists('partisipasi_survei');

        Schema::create('partisipasi_survei', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuisioner_id')->constrained('kuisioner')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnUpdate()->cascadeOnDelete();
            $table->boolean('status_selesai')->default(true);
            $table->timestamp('waktu_selesai')->useCurrent();

            $table->unique(['kuisioner_id', 'pengguna_id'], 'unique_partisipasi_user');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('partisipasi_survei');
        Schema::enableForeignKeyConstraints();
    }
};
