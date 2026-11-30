<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakLanjut extends Model
{
    protected $table = 'tindak_lanjut';

    protected $fillable = [
        'periode_survei_id',
        'kategori_indikator_id',
        'jenis_tindak_lanjut',
        'tahap_ppepp',
        'program_studi_id',
        'dibuat_oleh',
        'judul_rekomendasi',
        'deskripsi_masalah',
        'rencana_tindakan',
        'penanggung_jawab',
        'target_selesai',
        'status',
        'catatan_fakultas',
        'publikasikan_ke_sivitas',
    ];

    protected $casts = [
        'target_selesai' => 'date:Y-m-d',
        'publikasikan_ke_sivitas' => 'boolean',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodeSurvei::class, 'periode_survei_id');
    }

    public function kategoriIndikator(): BelongsTo
    {
        return $this->belongsTo(KategoriIndikator::class, 'kategori_indikator_id');
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
