<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\Siswa;
use App\Models\Kasus;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class CetakController extends Controller
{
    private function siswaBinaanIds(GuruBk $guru)
    {
        return $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');
    }

    public function surat(Request $request)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $this->siswaBinaanIds($guru);
        $siswas = Siswa::with('kelas')->whereIn('id', $siswaIds)->orderBy('nama')->get();
        $jenis = $request->input('jenis', 'panggilan_siswa');
        $siswa = $request->filled('siswa_id')
            ? Siswa::with('kelas')->whereIn('id', $siswaIds)->find($request->siswa_id)
            : null;
        $tahunAjaranList = TahunAjaran::orderByDesc('tanggal_mulai')->get();
        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        $tahunAjaranId = $request->input('tahun_ajaran_id', $tahunAjaranAktif?->id);
        $tahunAjaran = $tahunAjaranId ? TahunAjaran::find($tahunAjaranId) : $tahunAjaranAktif;
        $data = [
            'nomor' => $request->input('nomor', '421.9/' . date('Ymd') . '/BK-SMKN11'),
            'tanggal' => $request->input('tanggal', now()->format('Y-m-d')),
            'waktu' => $request->input('waktu', '08:00'),
            'tempat' => $request->input('tempat', 'Ruang Bimbingan dan Konseling'),
            'keperluan' => $request->input('keperluan', 'Konseling dan pembinaan karakter siswa'),
            'tahun_ajaran' => $tahunAjaran ? $tahunAjaran->tahun . ' / Semester ' . ($tahunAjaran->semester == '1' ? 'Ganjil' : 'Genap') : 'Tahun ajaran belum diatur',
            'tahun_ajaran_id' => $tahunAjaran?->id,
        ];
        return view('guru.cetak.surat', compact('guru', 'siswas', 'jenis', 'siswa', 'data', 'tahunAjaranList'));
    }

    public function laporan(Request $request)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $this->siswaBinaanIds($guru);
        $kasusList = Kasus::with('siswa.kelas')->whereIn('siswa_id', $siswaIds)->latest('tanggal')->get();
        $kasus = $request->filled('kasus_id')
            ? Kasus::with(['siswa.kelas', 'guruBk'])->whereIn('siswa_id', $siswaIds)->find($request->kasus_id)
            : null;
        return view('guru.cetak.laporan', compact('guru', 'kasusList', 'kasus'));
    }

    public function statistik(Request $request)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $this->siswaBinaanIds($guru);
        $query = Kasus::with('siswa.kelas')->whereIn('siswa_id', $siswaIds);
        if ($request->filled('dari')) $query->whereDate('tanggal', '>=', $request->dari);
        if ($request->filled('sampai')) $query->whereDate('tanggal', '<=', $request->sampai);
        $kasus = $query->orderBy('tanggal')->get();
        $stats = [
            'total' => $kasus->count(),
            'diproses' => $kasus->where('status', 'diproses')->count(),
            'selesai' => $kasus->where('status', 'selesai')->count(),
        ];
        $perJenis = $kasus->groupBy('jenis_kasus')->map->count()->sortDesc();
        $perKelas = $kasus->groupBy(fn ($kasusItem) => $kasusItem->siswa->kelas->nama ?? 'Tanpa Kelas')->map->count()->sortDesc();
        return view('guru.cetak.statistik', compact('guru', 'kasus', 'stats', 'perJenis', 'perKelas'));
    }
}
