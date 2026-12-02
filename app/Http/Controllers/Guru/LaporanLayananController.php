<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\Kelas;
use App\Services\LaporanLayananBkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

/** Menampilkan rekap layanan dari stored procedure dan SQL VIEW kepada guru BK. */
class LaporanLayananController extends Controller
{
    /** Menampilkan laporan hanya untuk kelas binaan guru yang sedang masuk. */
    public function index(Request $request, LaporanLayananBkService $laporan)
    {
        $guru = GuruBk::with('kelas')->findOrFail(session('user_id'));
        $validator = Validator::make($request->query(), [
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], ['sampai.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal.']);

        if ($validator->fails()) {
            return redirect()->route('guru.laporan-layanan')->withErrors($validator)->withInput();
        }

        $filter = $validator->validated();
        $kelasIds = $guru->kelas->pluck('id');
        if (!empty($filter['kelas_id']) && !$kelasIds->contains((int) $filter['kelas_id'])) {
            abort(403, 'Anda hanya dapat melihat laporan kelas binaan.');
        }

        try {
            $rekap = $laporan->rekap($filter['kelas_id'] ?? null, $filter['dari'] ?? null, $filter['sampai'] ?? null);
            $barisView = $laporan->dariView($filter['kelas_id'] ?? null, $filter['dari'] ?? null, $filter['sampai'] ?? null);
            $jumlahPerSiswa = [];
            foreach ($barisView->unique('siswa_id') as $baris) {
                $jumlahPerSiswa[$baris->siswa_id] = $laporan->jumlahLayananSiswa((int) $baris->siswa_id);
            }
        } catch (Throwable $exception) {
            Log::error('Gagal mengambil laporan layanan BK.', ['exception_class' => $exception::class]);
            return back()->with('error', 'Laporan belum tersedia. Pastikan objek SQL BK telah dipasang pada database.');
        }

        $kelas = Kelas::whereIn('id', $kelasIds)->orderBy('nama')->get();
        return view('guru.laporan-layanan', compact('rekap', 'barisView', 'jumlahPerSiswa', 'kelas', 'filter'));
    }
}
