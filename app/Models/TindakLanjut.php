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
        'dibuat_oleh',
        'judul_rekomendasi',
        'deskripsi_masalah',
        'rencana_tindakan',
        'penanggung_jawab',
        'status',
        'catatan_fakultas',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodeSurvei::class, 'periode_survei_id');
    }

    public function kategoriIndikator(): BelongsTo
    {
        return $this->belongsTo(KategoriIndikator::class, 'kategori_indikator_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
