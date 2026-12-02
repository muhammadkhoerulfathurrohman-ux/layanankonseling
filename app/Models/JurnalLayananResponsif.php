<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JurnalLayananResponsif extends Model
{
    protected $table = 'jurnal_layanan_responsif';

    protected $fillable = [
        'guru_bk_id',
        'siswa_id',
        'tanggal',
        'hari',
        'jenis_layanan',
        'catatan',
        'hasil',
        'tindak_lanjut',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guruBk(): BelongsTo
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }
}