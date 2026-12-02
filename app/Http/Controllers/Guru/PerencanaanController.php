<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\Siswa;
use App\Models\JadwalLayanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PerencanaanController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');
        $guru = GuruBk::findOrFail(session('user_id'));
        $kelasBinaan = $guru->kelas()->withCount('siswas')->orderBy('nama')->get();
        $kelasIds = $kelasBinaan->pluck('id');
        $siswas = $kelasIds->isNotEmpty()
            ? Siswa::with('kelas')->whereIn('kelas_id', $kelasIds)->orderBy('nama')->get()
            : collect();
        $kelasList = $kelasBinaan->map(function ($kelas) {
            $kelas->tingkat = explode(' ', trim($kelas->nama))[0] ?? '';
            return $kelas;
        });
        $jadwals = JadwalLayanan::with(['siswa.kelas', 'jurnal', 'revisi', 'revisiDari'])
            ->where('guru_bk_id', $guru->id)
            ->whereIn('siswa_id', $siswas->pluck('id'))
            ->orderBy('tanggal', 'desc')->orderBy('jam', 'desc')
            ->get();
        $jenisLayananList = ['Konseling Individu', 'Konseling Kelompok', 'Konsultasi', 'Mediasi', 'Rujukan', 'Lainnya'];
        $editingJadwal = null;
        if ($request->filled('edit')) {
            $editingJadwal = JadwalLayanan::with(['siswa.kelas', 'jurnal', 'revisi'])
                ->where('guru_bk_id', $guru->id)
                ->whereIn('siswa_id', $siswas->pluck('id'))
                ->findOrFail($request->integer('edit'));

            while ($editingJadwal->revisi->isNotEmpty()) {
                $editingJadwal = $editingJadwal->revisi->sortByDesc('id')->first();
                $editingJadwal->load(['siswa.kelas', 'jurnal', 'revisi']);
            }

            if ($editingJadwal->jurnal || $editingJadwal->status === 'dibatalkan') {
                return redirect()->route('guru.perencanaan.show', $editingJadwal->id)
                    ->withErrors(['perencanaan' => 'Perencanaan yang sudah berjurnal atau dibatalkan tidak dapat diedit.']);
            }
        }

        return view('guru.perencanaan', compact('guru', 'siswas', 'kelasList', 'jadwals', 'jenisLayananList', 'editingJadwal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_layanan' => 'required|string',
            'jenis_layanan_ket' => 'required_if:jenis_layanan,Lainnya|nullable|string',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jam_selesai' => 'nullable|date_format:H:i',
            'status' => 'required|in:terjadwal,selesai,ditunda,dibatalkan',
        ], [
            'siswa_id.required' => 'Silakan pilih siswa dari hasil pencarian.',
            'jenis_layanan_ket.required_if' => 'Silakan tuliskan keterangan jenis layanan lainnya.',
        ]);

        $guru = GuruBk::findOrFail(session('user_id'));
        $kelasIds = $guru->kelas()->pluck('kelas.id');
        $siswaBinaan = $kelasIds->isNotEmpty()
            && Siswa::whereIn('kelas_id', $kelasIds)->whereKey($validated['siswa_id'])->exists();
        if (!$siswaBinaan) {
            return back()->withErrors(['siswa_id' => 'Siswa bukan bagian dari kelas binaan Anda.'])->withInput();
        }

        $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        DB::transaction(function () use ($validated, $guru, $request, $namaHari) {
            JadwalLayanan::create([
                'siswa_id' => $validated['siswa_id'],
                'guru_bk_id' => $guru->id,
                'tanggal' => $validated['tanggal'],
                'hari' => $request->input('hari') ?: $namaHari[(int) date('w', strtotime($validated['tanggal']))],
                'jam' => $validated['jam'],
                'jam_selesai' => $validated['jam_selesai'] ?? null,
                'jenis_layanan' => $validated['jenis_layanan'],
                'jenis_layanan_ket' => $validated['jenis_layanan'] === 'Lainnya' ? ($validated['jenis_layanan_ket'] ?? null) : null,
                'tempat' => $request->input('tempat') ?: 'Ruang BK',
                'status' => $validated['status'],
                'keterangan' => $request->input('catatan'),
            ]);
        });

        return redirect()->route('guru.perencanaan')->with('success', 'Rencana layanan responsif berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_layanan' => 'required|string',
            'jenis_layanan_ket' => 'required_if:jenis_layanan,Lainnya|nullable|string',
            'tanggal' => 'required|date|before_or_equal:2100-12-31',
            'jam' => 'required',
            'jam_selesai' => 'nullable|date_format:H:i',
            'tempat' => 'required|string|max:255',
            'status' => 'required|in:terjadwal,selesai,ditunda,dibatalkan',
            'catatan' => 'nullable|string',
        ], [
            'siswa_id.required' => 'Silakan pilih siswa dari hasil pencarian.',
            'jenis_layanan_ket.required_if' => 'Silakan tuliskan keterangan jenis layanan lainnya.',
        ]);

        $guru = GuruBk::findOrFail(session('user_id'));
        $kelasIds = $guru->kelas()->pluck('kelas.id');
        $siswaBinaan = $kelasIds->isNotEmpty()
            && Siswa::whereIn('kelas_id', $kelasIds)->whereKey($validated['siswa_id'])->exists();
        if (!$siswaBinaan) {
            return back()->withErrors(['siswa_id' => 'Siswa bukan bagian dari kelas binaan Anda.'])->withInput();
        }

        $siswaIds = $kelasIds->isNotEmpty()
            ? Siswa::whereIn('kelas_id', $kelasIds)->pluck('id')
            : collect();
        $jadwalId = JadwalLayanan::where('guru_bk_id', $guru->id)
            ->whereIn('siswa_id', $siswaIds)
            ->whereKey($id)->value('id');
        abort_unless($jadwalId, 404);

        $tanggalBaru = Carbon::parse($validated['tanggal'], 'Asia/Jakarta')->toDateString();
        $hariBaru = Carbon::parse($tanggalBaru, 'Asia/Jakarta')->locale('id')->translatedFormat('l');
        $revisi = DB::transaction(function () use ($jadwalId, $tanggalBaru, $hariBaru, $validated) {
            $jadwal = JadwalLayanan::with(['jurnal', 'revisi'])->whereKey($jadwalId)->lockForUpdate()->firstOrFail();

            if ($jadwal->jurnal) {
                throw ValidationException::withMessages(['perencanaan' => 'Perencanaan yang sudah memiliki jurnal tidak dapat diedit.']);
            }
            if ($jadwal->status === 'dibatalkan') {
                throw ValidationException::withMessages(['perencanaan' => 'Perencanaan yang dibatalkan tidak dapat diedit.']);
            }
            if ($jadwal->revisi->isNotEmpty()) {
                throw ValidationException::withMessages(['perencanaan' => 'Versi ini sudah memiliki revisi. Buka versi perencanaan terbaru untuk mengeditnya.']);
            }

            $perubahan = [
                'siswa_id' => (int) $validated['siswa_id'],
                'tanggal' => $tanggalBaru,
                'hari' => $hariBaru,
                'jam' => $validated['jam'],
                'jam_selesai' => $validated['jam_selesai'] ?? null,
                'jenis_layanan' => $validated['jenis_layanan'],
                'jenis_layanan_ket' => $validated['jenis_layanan'] === 'Lainnya' ? ($validated['jenis_layanan_ket'] ?? null) : null,
                'tempat' => $validated['tempat'],
                'status' => $validated['status'],
                'keterangan' => $validated['catatan'] ?? null,
            ];
            $nilaiSaatIni = [
                'siswa_id' => (int) $jadwal->siswa_id,
                'tanggal' => $jadwal->tanggal->toDateString(),
                'hari' => $jadwal->hari,
                'jam' => $jadwal->jam ? substr($jadwal->jam, 0, 5) : null,
                'jam_selesai' => $jadwal->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : null,
                'jenis_layanan' => $jadwal->jenis_layanan,
                'jenis_layanan_ket' => $jadwal->jenis_layanan === 'Lainnya' ? $jadwal->jenis_layanan_ket : null,
                'tempat' => $jadwal->tempat,
                'status' => $jadwal->status,
                'keterangan' => $jadwal->keterangan,
            ];
            if ($nilaiSaatIni === $perubahan) {
                return null;
            }

            $revisi = $jadwal->replicate();
            $revisi->fill($perubahan);
            $revisi->revisi_dari_id = $jadwal->id;
            $revisi->tanggal_awal = $jadwal->tanggal_awal?->toDateString() ?? $jadwal->tanggal->toDateString();
            $revisi->save();

            return $revisi;
        });

        if (!$revisi) {
            return redirect()->route('guru.perencanaan')->with('info', 'Tidak ada perubahan pada perencanaan.');
        }

        return redirect()->route('guru.perencanaan')->with('success', 'Perubahan tersimpan sebagai perencanaan revisi. Catatan perencanaan sebelumnya tetap tersimpan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate(['status' => 'required|in:terjadwal,selesai,ditunda,dibatalkan']);
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');
        $jadwal = JadwalLayanan::with(['jurnal', 'revisi'])->where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds)->findOrFail($id);
        if ($jadwal->revisi->isNotEmpty()) {
            return back()->withErrors(['status' => 'Perencanaan asli yang sudah digantikan revisi tetap tersimpan sebagai arsip.']);
        }
        if ($jadwal->jurnal && $validated['status'] !== 'selesai') {
            return back()->withErrors([
                'status' => 'Rencana ini sudah memiliki jurnal, status tidak dapat diubah. Hapus jurnalnya terlebih dahulu bila ingin mengubah status.',
            ]);
        }

        $jadwal->update($validated);
        return redirect()->route('guru.perencanaan')->with('success', 'Status perencanaan diperbarui.');
    }

    public function destroy($id)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');

        $jurnalDihapus = DB::transaction(function () use ($guru, $siswaIds, $id) {
            $jadwal = JadwalLayanan::where('guru_bk_id', $guru->id)
                ->whereIn('siswa_id', $siswaIds)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $parentId = $jadwal->revisi_dari_id;
            $child = $jadwal->revisi()->lockForUpdate()->first();

            // A journal belongs to exactly one schedule version (unique jadwal_id).
            // Remove only that version's journal; other revision records remain untouched.
            $jurnal = $jadwal->jurnal()->lockForUpdate()->first();
            if ($jurnal) {
                $jurnal->delete();
            }

            $jadwal->delete();

            // If a middle version is removed, reconnect its child to the previous version.
            // Deleting the root simply promotes its remaining child to the new root.
            if ($child && $parentId) {
                $child->revisi_dari_id = $parentId;
                $child->save();
            }

            return (bool) $jurnal;
        });

        return redirect()->route('guru.perencanaan')->with(
            'success',
            $jurnalDihapus
                ? 'Perencanaan dan jurnal yang terhubung berhasil dihapus. Versi perencanaan lainnya tetap tersimpan.'
                : 'Perencanaan berhasil dihapus. Versi perencanaan lainnya tetap tersimpan.'
        );
    }

    public function editTanggal($id)
    {
        return redirect()->route('guru.perencanaan', ['edit' => $id]);
    }

    public function revisiTanggal(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date|before_or_equal:2100-12-31',
        ]);
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');
        $jadwalId = JadwalLayanan::where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds)
            ->whereKey($id)->value('id');
        abort_unless($jadwalId, 404);

        $tanggalBaru = Carbon::parse($validated['tanggal'], 'Asia/Jakarta')->toDateString();
        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();
        $revisi = DB::transaction(function () use ($jadwalId, $tanggalBaru) {
            $jadwal = JadwalLayanan::whereKey($jadwalId)->lockForUpdate()->firstOrFail();

            if ($jadwal->jurnal) {
                throw ValidationException::withMessages(['tanggal' => 'Perencanaan yang sudah memiliki jurnal tidak dapat direvisi.']);
            }
            if ($jadwal->status === 'dibatalkan') {
                throw ValidationException::withMessages(['tanggal' => 'Perencanaan yang dibatalkan tidak dapat direvisi.']);
            }
            if ($jadwal->revisi()->exists()) {
                throw ValidationException::withMessages(['tanggal' => 'Perencanaan ini sudah direvisi. Gunakan catatan revisi terbaru.']);
            }
            if ($jadwal->tanggal->toDateString() === $tanggalBaru) {
                throw ValidationException::withMessages(['tanggal' => 'Tanggal baru harus berbeda dari tanggal perencanaan saat ini.']);
            }

            $revisi = $jadwal->replicate();
            $revisi->tanggal = $tanggalBaru;
            $revisi->hari = Carbon::parse($tanggalBaru, 'Asia/Jakarta')->locale('id')->translatedFormat('l');
            $revisi->status = 'terjadwal';
            $revisi->revisi_dari_id = $jadwal->id;
            $revisi->tanggal_awal = $jadwal->tanggal_awal?->toDateString() ?? $jadwal->tanggal->toDateString();
            $revisi->save();

            return $revisi;
        });

        $pesan = $tanggalBaru === $tanggalHariIni
            ? 'Tanggal perencanaan berhasil diperbarui. Anda sekarang dapat mengisi jurnal layanan.'
            : 'Tanggal perencanaan berhasil diperbarui. Jurnal dapat diisi pada tanggal pelaksanaan yang baru.';
        return redirect()->route('guru.perencanaan')->with('success', $pesan);
    }

    public function show($id)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');
        $jadwal = JadwalLayanan::with(['siswa.kelas', 'guruBk', 'revisiDari', 'revisi', 'jurnal'])
            ->where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds)->findOrFail($id);
        return view('guru.perencanaan-show', compact('jadwal'));
    }
}
