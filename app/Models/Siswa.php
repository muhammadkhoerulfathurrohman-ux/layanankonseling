<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = ['nis', 'nama', 'kelas_id', 'password', 'foto_profil'];

    protected $hidden = ['password'];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function konselings(): HasMany
    {
        return $this->hasMany(Konseling::class, 'siswa_id');
    }

    public function jadwalLayanans(): HasMany
    {
        return $this->hasMany(JadwalLayanan::class, 'siswa_id');
    }

    public function jurnals(): HasMany
    {
        return $this->hasMany(Jurnal::class, 'siswa_id');
    }

}
