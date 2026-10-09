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
        Schema::dropIfExists('kuisioner');

        Schema::create('kuisioner', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_survei_id')->constrained('periode_survei')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('role')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('dibuat_oleh')->constrained('pengguna')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->string('slug', 200)->unique();
            $table->enum('status', ['draft', 'publikasi', 'ditutup'])->default('draft');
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
        Schema::dropIfExists('kuisioner');
        Schema::enableForeignKeyConstraints();
    }
};
