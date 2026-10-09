<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporan';

    public $timestamps = false;

    protected $fillable = [
        'periode_survei_id',
        'dibuat_oleh',
        'judul_laporan',
        'format_file',
        'path_file',
        'ringkasan_eksekutif',
        'tanggal_dibuat',
    ];

    protected $casts = [
        'tanggal_dibuat' => 'datetime',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodeSurvei::class, 'periode_survei_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
