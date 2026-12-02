<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Konseling extends Model
{
    protected $table = 'konselings';
    protected $fillable = ['siswa_id', 'guru_bk_id', 'kategori', 'pesan', 'status', 'balasan'];
    public function siswa() { return $this->belongsTo(Siswa::class, 'siswa_id'); }
    public function guruBk() { return $this->belongsTo(GuruBk::class, 'guru_bk_id'); }
}