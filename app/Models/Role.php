<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'role';

    protected $fillable = [
        'kode_role',
        'nama_role',
        'perlu_login',
    ];

    protected $casts = [
        'perlu_login' => 'boolean',
    ];

    public function pengguna(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function kuisioner(): HasMany
    {
        return $this->hasMany(Kuisioner::class, 'role_id');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(Jawaban::class, 'role_id');
    }
}
