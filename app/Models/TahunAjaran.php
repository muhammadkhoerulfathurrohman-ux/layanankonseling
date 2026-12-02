<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';
    protected $fillable = ['tahun', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public static function sinkronkanStatus(): void
    {
        $hariIni = Carbon::today();
        $periodeBerjalan = static::whereDate('tanggal_mulai', '<=', $hariIni)
            ->whereDate('tanggal_selesai', '>=', $hariIni)
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->first();

        static::where('status', 'aktif')->update(['status' => 'nonaktif']);

        if ($periodeBerjalan) {
            $periodeBerjalan->update(['status' => 'aktif']);
        }
    }
}