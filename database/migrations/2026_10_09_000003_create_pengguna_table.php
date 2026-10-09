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
        Schema::dropIfExists('pengguna');

        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('role')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studi')->cascadeOnUpdate()->nullOnDelete();
            $table->string('nomor_induk', 50)->unique();
            $table->string('nama_lengkap', 150);
            $table->string('email', 150)->unique();
            $table->string('password_hash', 255);
            $table->string('angkatan', 4)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->rememberToken();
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
        Schema::dropIfExists('pengguna');
        Schema::enableForeignKeyConstraints();
    }
};
