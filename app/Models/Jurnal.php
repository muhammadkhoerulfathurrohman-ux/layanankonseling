<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jurnal extends Model
{
    protected $table = 'jurnals';

    protected $fillable = [
        'guru_bk_id', 'siswa_id', 'jadwal_id', 'tanggal', 'jam', 'tempat', 'jenis_layanan', 'jenis_layanan_ket',
        'permasalahan', 'kegiatan', 'hasil', 'tindak_lanjut',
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

    public function jadwalLayanan(): BelongsTo
    {
        return $this->belongsTo(JadwalLayanan::class, 'jadwal_id');
    }
}
