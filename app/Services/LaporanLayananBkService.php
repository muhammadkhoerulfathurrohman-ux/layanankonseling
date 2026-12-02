<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Menyediakan laporan layanan BK melalui objek SQL MySQL yang dipasang terpisah. */
class LaporanLayananBkService
{
    /**
     * Mengambil rekap jadwal melalui stored procedure.
     *
     * @param int|null $kelasId Filter kelas, atau null untuk seluruh kelas.
     * @param string|null $mulai Tanggal awal format YYYY-MM-DD.
     * @param string|null $selesai Tanggal akhir format YYYY-MM-DD.
     * @return Collection<int, object>
     */
    public function rekap(?int $kelasId, ?string $mulai, ?string $selesai): Collection
    {
        return collect(DB::select('CALL sp_rekap_layanan_bk(?, ?, ?)', [$kelasId, $mulai, $selesai]));
    }

    /** Membaca laporan gabungan yang disediakan SQL VIEW. */
    public function dariView(?int $kelasId, ?string $mulai, ?string $selesai): Collection
    {
        return DB::table('v_rekap_layanan_bk')
            ->when($kelasId, fn ($query) => $query->where('kelas_id', $kelasId))
            ->when($mulai, fn ($query) => $query->whereDate('tanggal', '>=', $mulai))
            ->when($selesai, fn ($query) => $query->whereDate('tanggal', '<=', $selesai))
            ->orderByDesc('tanggal')->orderByDesc('jam')->get();
    }

    /** Menghitung jurnal layanan siswa melalui stored function MySQL. */
    public function jumlahLayananSiswa(int $siswaId): int
    {
        $hasil = DB::selectOne('SELECT fn_jumlah_layanan_siswa(?) AS jumlah', [$siswaId]);
        return (int) ($hasil->jumlah ?? 0);
    }
}
