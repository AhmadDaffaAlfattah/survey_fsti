<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramStudi extends Model
{
    protected $table = 'program_studi';

    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
        'jenjang',
    ];

    public function pengguna(): HasMany
    {
        return $this->hasMany(User::class, 'program_studi_id');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(Jawaban::class, 'program_studi_id');
    }
}
