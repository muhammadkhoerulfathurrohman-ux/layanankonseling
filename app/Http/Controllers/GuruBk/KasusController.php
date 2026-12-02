<?php

namespace App\Http\Controllers\GuruBk;

use App\Http\Controllers\Controller;
use App\Models\JadwalLayanan;
use App\Models\Kasus;
use App\Models\Siswa;
use App\Models\GuruBk;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KasusController extends Controller
{
    private function siswaBinaanIds(GuruBk $guru)
    {
        return $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');
    }

    private function kasusBinaan(GuruBk $guru)
    {
        $siswaIds = $this->siswaBinaanIds($guru);

        return Kasus::where(function ($query) use ($guru, $siswaIds) {
            $query->where('guru_bk_id', $guru->id)
                ->orWhere(function ($legacy) use ($siswaIds) {
                    $legacy->whereNull('guru_bk_id')->whereIn('siswa_id', $siswaIds);
                });
        });
    }

    public function index(Request $request)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $query = $this->kasusBinaan($guru)->with(['siswa.kelas', 'guruBk'])->latest('tanggal');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        return view('guru.kasus.index', ['kasus' => $query->get()]);
    }

    public function create()
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        return view('guru.kasus.create', [
            'siswas' => Siswa::with('kelas')->orderBy('nama')->get(),
            'gurus' => collect([$guru]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_kasus' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'required|in:menunggu,diproses,selesai',
            'tindak_lanjut' => 'nullable|string',
        ]);
        $guru = GuruBk::findOrFail(session('user_id'));
        Kasus::create($validated + ['guru_bk_id' => $guru->id]);
        return redirect()->route('guru.kasus.index')->with('success', 'Kasus siswa berhasil dicatat.');
    }

    public function rekap(Request $request)
    {
        $request->validate([
            'dari' => 'nullable|date_format:Y-m',
            'sampai' => 'nullable|date_format:Y-m',
        ]);
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $this->siswaBinaanIds($guru);
        $query = JadwalLayanan::with('siswa.kelas')->where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds);

        $filterStatus = $request->input('status', 'terjadwal');
        if (in_array($filterStatus, ['terjadwal', 'selesai', 'ditunda', 'dibatalkan'], true)) {
            $query->where('status', $filterStatus);
        }
        if ($request->filled('jenis')) {
            $query->where('jenis_layanan', $request->jenis);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', Carbon::createFromFormat('Y-m', $request->dari)->startOfMonth()->toDateString());
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', Carbon::createFromFormat('Y-m', $request->sampai)->endOfMonth()->toDateString());
        }

        $jadwals = $query->orderByDesc('tanggal')->orderByDesc('jam')->get();
        $stats = [
            'total' => $jadwals->count(),
            'terjadwal' => $jadwals->where('status', 'terjadwal')->count(),
            'selesai' => $jadwals->where('status', 'selesai')->count(),
        ];
        $chartJenis = $jadwals->groupBy('jenis_layanan')->map->count()->sortDesc()->all();
        $chartKelas = $jadwals->groupBy(fn ($jadwal) => $jadwal->siswa->kelas->nama ?? 'Tanpa Kelas')->map->count()->sortDesc()->all();
        $chartTren = $jadwals->groupBy(fn ($jadwal) => $jadwal->tanggal->format('Y-m'))->map->count()->sortKeys()->all();

        return view('guru.kasus.rekap', [
            'jadwals' => $jadwals,
            'stats' => $stats,
            'chartJenis' => $chartJenis,
            'chartKelas' => $chartKelas,
            'chartTren' => $chartTren,
            'jenisList' => JadwalLayanan::JENIS_LAYANAN,
        ]);
    }

    public function show($id)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        return view('guru.kasus.show', ['kasus' => $this->kasusBinaan($guru)->with(['siswa.kelas', 'guruBk'])->findOrFail($id)]);
    }

    public function edit($id)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        return view('guru.kasus.edit', [
            'kasus' => $this->kasusBinaan($guru)->findOrFail($id),
            'siswas' => Siswa::with('kelas')->orderBy('nama')->get(),
            'gurus' => collect([$guru]),
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_kasus' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'required|in:menunggu,diproses,selesai',
            'tindak_lanjut' => 'nullable|string',
        ]);
        $guru = GuruBk::findOrFail(session('user_id'));
        $kasus = $this->kasusBinaan($guru)->findOrFail($id);
        $kasus->fill($validated);
        $kasus->guru_bk_id = $guru->id;
        $kasus->save();
        return redirect()->route('guru.kasus.index')->with('success', 'Kasus berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $this->kasusBinaan($guru)->findOrFail($id)->delete();
        return redirect()->route('guru.kasus.index')->with('success', 'Kasus berhasil dihapus.');
    }
}
