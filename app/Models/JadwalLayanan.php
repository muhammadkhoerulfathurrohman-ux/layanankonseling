<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JadwalLayanan extends Model
{
    public const JENIS_LAYANAN = [
        'Konseling Individu',
        'Konseling Kelompok',
        'Konsultasi Individu',
        'Konsultasi Kelompok',
        'Mediasi',
        'Rujukan',
        'Lainnya',
    ];

    protected $table = 'jadwal_layanan';

    protected $fillable = ['siswa_id', 'guru_bk_id', 'tanggal', 'hari', 'jam', 'jam_selesai', 'jenis_layanan', 'jenis_layanan_ket', 'tempat', 'status', 'keterangan', 'revisi_dari_id', 'tanggal_awal'];

    protected $casts = ['tanggal' => 'date', 'tanggal_awal' => 'date'];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guruBk(): BelongsTo
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }

    public function jurnal(): HasOne
    {
        return $this->hasOne(Jurnal::class, 'jadwal_id');
    }

    public function revisiDari(): BelongsTo
    {
        return $this->belongsTo(self::class, 'revisi_dari_id');
    }

    public function revisi(): HasMany
    {
        return $this->hasMany(self::class, 'revisi_dari_id');
    }
}
