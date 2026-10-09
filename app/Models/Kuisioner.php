<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kuisioner extends Model
{
    protected $table = 'kuisioner';

    protected $fillable = [
        'periode_survei_id',
        'role_id',
        'dibuat_oleh',
        'judul',
        'deskripsi',
        'slug',
        'status',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodeSurvei::class, 'periode_survei_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function pertanyaan(): HasMany
    {
        return $this->hasMany(Pertanyaan::class, 'kuisioner_id')->orderBy('urutan', 'asc');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(Jawaban::class, 'kuisioner_id');
    }

    public function partisipasi(): HasMany
    {
        return $this->hasMany(PartisipasiSurvei::class, 'kuisioner_id');
    }
}
