<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';

    protected $fillable = [
        'kuisioner_id',
        'kategori_indikator_id',
        'teks_pertanyaan',
        'tipe_jawaban',
        'urutan',
        'wajib_diisi',
    ];

    protected $casts = [
        'wajib_diisi' => 'boolean',
        'urutan' => 'integer',
    ];

    public function kuisioner(): BelongsTo
    {
        return $this->belongsTo(Kuisioner::class, 'kuisioner_id');
    }

    public function kategoriIndikator(): BelongsTo
    {
        return $this->belongsTo(KategoriIndikator::class, 'kategori_indikator_id');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(Jawaban::class, 'pertanyaan_id');
    }
}
