<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'role_id',
        'program_studi_id',
        'nomor_induk',
        'nama_lengkap',
        'email',
        'password_hash',
        'angkatan',
        'status_aktif',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    /**
     * Override kolom password agar menggunakan password_hash sesuai skema database.
     */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function partisipasiSurvei(): HasMany
    {
        return $this->hasMany(PartisipasiSurvei::class, 'pengguna_id');
    }

    // Role helper checks
    public function isGjm(): bool
    {
        return $this->role && $this->role->kode_role === 'gjm';
    }

    public function isFakultas(): bool
    {
        return $this->role && $this->role->kode_role === 'fakultas';
    }

    public function isMahasiswa(): bool
    {
        return $this->role && $this->role->kode_role === 'mahasiswa';
    }

    public function isTendik(): bool
    {
        return $this->role && $this->role->kode_role === 'tendik';
    }

    public function isDosen(): bool
    {
        return $this->role && $this->role->kode_role === 'dosen';
    }
}
