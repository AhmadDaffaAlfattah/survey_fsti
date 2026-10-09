<?php

namespace App\Models;

use Database\Factories\MahasiswaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nim',
    'nama',
    'email',
    'prodi',
    'angkatan',
    'jenis_kelamin',
    'no_hp',
    'alamat',
])]
class Mahasiswa extends Model
{
    /** @use HasFactory<MahasiswaFactory> */
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'nama',
        'email',
        'prodi',
        'angkatan',
        'jenis_kelamin',
        'no_hp',
        'alamat',
    ];
}
