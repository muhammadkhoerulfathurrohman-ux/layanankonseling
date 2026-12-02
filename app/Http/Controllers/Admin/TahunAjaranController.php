<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        TahunAjaran::sinkronkanStatus();

        $tahunAjaran = TahunAjaran::latest()->get();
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

        return view('admin.tahun-ajaran.index', compact('tahunAjaran', 'statistikTahunAjaran'));
    }

    public function create()
    {
        return view('admin.tahun-ajaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required|string|max:20',
            'semester' => 'required|in:1,2',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($validated['tanggal_selesai'] < today()->toDateString()) {
            $validated['status'] = 'nonaktif';
        }

        TahunAjaran::create($validated);

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function print()
    {
        TahunAjaran::sinkronkanStatus();

        $tahunAjaran = TahunAjaran::latest()->get();
        $periodeAktif = $tahunAjaran->firstWhere('status', 'aktif');

        return view('admin.tahun-ajaran.print', compact('tahunAjaran', 'periodeAktif'));
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('admin.tahun-ajaran.edit', compact('tahunAjaran'));
    }

    public function update(Request $request, TahunAjaran $tahunAjaran)
    {
        $validated = $request->validate([
            'tahun' => 'required|string|max:20',
            'semester' => 'required|in:1,2',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($validated['tanggal_selesai'] < today()->toDateString()) {
            $validated['status'] = 'nonaktif';
        }

        $tahunAjaran->update($validated);

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        $tahunAjaran->delete();
        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}