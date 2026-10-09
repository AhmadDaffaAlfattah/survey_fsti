<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartisipasiSurvei extends Model
{
    protected $table = 'partisipasi_survei';

    public $timestamps = false;

    protected $fillable = [
        'kuisioner_id',
        'pengguna_id',
        'status_selesai',
        'waktu_selesai',
    ];

    protected $casts = [
        'status_selesai' => 'boolean',
        'waktu_selesai' => 'datetime',
    ];

    public function kuisioner(): BelongsTo
    {
        return $this->belongsTo(Kuisioner::class, 'kuisioner_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
