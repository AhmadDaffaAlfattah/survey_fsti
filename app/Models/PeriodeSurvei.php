<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodeSurvei extends Model
{
    protected $table = 'periode_survei';

    protected $fillable = [
        'dibuat_oleh',
        'nama_periode',
        'tahun_akademik',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function kuisioner(): HasMany
    {
        return $this->hasMany(Kuisioner::class, 'periode_survei_id');
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjut::class, 'periode_survei_id');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'periode_survei_id');
    }
}
