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
        Schema::table('tindak_lanjut', function (Blueprint $table) {
            if (!Schema::hasColumn('tindak_lanjut', 'jenis_tindak_lanjut')) {
                $table->string('jenis_tindak_lanjut', 40)
                    ->default('perbaikan')
                    ->after('kategori_indikator_id');
            }

            if (!Schema::hasColumn('tindak_lanjut', 'tahap_ppepp')) {
                $table->string('tahap_ppepp', 30)
                    ->default('evaluasi')
                    ->after('jenis_tindak_lanjut');
            }

            if (!Schema::hasColumn('tindak_lanjut', 'program_studi_id')) {
                $table->foreignId('program_studi_id')
                    ->nullable()
                    ->after('tahap_ppepp')
                    ->constrained('program_studi')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('tindak_lanjut', 'target_selesai')) {
                $table->date('target_selesai')->nullable()->after('penanggung_jawab');
            }

            if (!Schema::hasColumn('tindak_lanjut', 'publikasikan_ke_sivitas')) {
                $table->boolean('publikasikan_ke_sivitas')->default(true)->after('catatan_fakultas');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tindak_lanjut', function (Blueprint $table) {
            if (Schema::hasColumn('tindak_lanjut', 'program_studi_id')) {
                $table->dropForeign(['program_studi_id']);
            }
            $columns = array_filter([
                'jenis_tindak_lanjut',
                'tahap_ppepp',
                'program_studi_id',
                'target_selesai',
                'publikasikan_ke_sivitas',
            ], fn ($col) => Schema::hasColumn('tindak_lanjut', $col));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
