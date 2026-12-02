<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuruBkKelas extends Model
{
    protected $table = 'guru_bk_kelas';

    protected $fillable = ['guru_bk_id', 'kelas_id'];

    public function guruBk(): BelongsTo
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}