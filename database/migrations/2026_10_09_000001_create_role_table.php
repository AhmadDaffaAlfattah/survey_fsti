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
        Schema::dropIfExists('role');

        Schema::create('role', function (Blueprint $table) {
            $table->id();
            $table->string('kode_role', 30)->unique();
            $table->string('nama_role', 100);
            $table->boolean('perlu_login')->default(true);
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
        Schema::dropIfExists('role');
        Schema::enableForeignKeyConstraints();
    }
};
