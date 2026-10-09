<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriIndikator extends Model
{
    protected $table = 'kategori_indikator';

    protected $fillable = [
        'kode_indikator',
        'nama_indikator',
        'deskripsi',
    ];

    public function pertanyaan(): HasMany
    {
        return $this->hasMany(Pertanyaan::class, 'kategori_indikator_id');
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjut::class, 'kategori_indikator_id');
    }
}
