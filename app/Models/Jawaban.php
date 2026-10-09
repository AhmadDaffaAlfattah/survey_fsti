<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jawaban extends Model
{
    protected $table = 'jawaban';

    public $timestamps = false;

    protected $fillable = [
        'kuisioner_id',
        'pertanyaan_id',
        'role_id',
        'program_studi_id',
        'token_submit',
        'nilai_skor',
        'teks_jawaban',
        'waktu_submit',
    ];

    protected $casts = [
        'nilai_skor' => 'integer',
        'waktu_submit' => 'datetime',
    ];

    public function kuisioner(): BelongsTo
    {
        return $this->belongsTo(Kuisioner::class, 'kuisioner_id');
    }

    public function pertanyaan(): BelongsTo
    {
        return $this->belongsTo(Pertanyaan::class, 'pertanyaan_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }
}
