<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuruBk extends Model
{
    use HasFactory;

    protected $table = 'guru_bk';

    protected $fillable = ['nip', 'nama', 'email', 'password', 'foto_profil'];

    protected $hidden = ['password'];

    public function jadwalLayanans(): HasMany
    {
        return $this->hasMany(JadwalLayanan::class, 'guru_bk_id');
    }

    public function konselings(): HasMany
    {
        return $this->hasMany(Konseling::class, 'guru_bk_id');
    }

    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'guru_bk_kelas', 'guru_bk_id', 'kelas_id')->withPivot('id');
    }
}
