<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\GuruBk;
use App\Models\Kelas;
use App\Models\TahunAjaran;

class AdminController extends Controller
{
    public function index()
    {
        TahunAjaran::sinkronkanStatus();

        $totalSiswa   = Siswa::count();
        $totalGuru    = GuruBk::count();
        $totalKelas   = Kelas::count();

        $siswaTerbaru = Siswa::with('kelas')->latest()->take(5)->get();
        $guruList     = GuruBk::latest()->take(5)->get();
        $kelasList    = Kelas::with('siswas')->withCount('siswas')->orderBy('nama')->get();
        $tahunAktif   = TahunAjaran::where('status', 'aktif')->first();
        $tahunAjaran  = TahunAjaran::latest()->get();
        $statistikTahunAjaran = $tahunAjaran->map(function (TahunAjaran $periode) {
            $mulai = $periode->tanggal_mulai->copy()->startOfDay();
            $selesai = $periode->tanggal_selesai->copy()->endOfDay();

            return [
                'label' => $periode->tahun . ' - ' . ($periode->semester === '1' ? 'Ganjil' : 'Genap'),
                'siswa' => Siswa::whereBetween('created_at', [$mulai, $selesai])->count(),
                'guru' => GuruBk::whereBetween('created_at', [$mulai, $selesai])->count(),
                'kelas' => Kelas::whereBetween('created_at', [$mulai, $selesai])->count(),
            ];
        })->values();

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalKelas',
            'siswaTerbaru', 'guruList', 'kelasList', 'tahunAktif',
            'tahunAjaran', 'statistikTahunAjaran'
        ));
    }
}
