<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\JadwalLayanan;
use App\Models\Jurnal;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class JurnalController extends Controller
{
    private function guru(): GuruBk
    {
        return GuruBk::findOrFail(session('user_id'));
    }

    private function siswaBinaan(GuruBk $guru, int $siswaId): Siswa
    {
        $kelasIds = $guru->kelas()->pluck('kelas.id');
        return Siswa::whereIn('kelas_id', $kelasIds)->findOrFail($siswaId);
    }

    private function validasi(Request $request, bool $wajibJadwal = true): array
    {
        return $request->validate([
            'jadwal_id' => [$wajibJadwal ? 'required' : 'nullable', 'integer', Rule::exists('jadwal_layanan', 'id')],
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'jam' => 'nullable|string|max:20',
            'tempat' => 'nullable|string|max:255',
            'jenis_layanan' => 'required|string|max:100',
            'jenis_layanan_ket' => 'required_if:jenis_layanan,Lainnya|nullable|string|max:255',
            'permasalahan' => 'required|string|min:5',
            'kegiatan' => 'required|string|min:5',
            'hasil' => 'nullable|string',
            'tindak_lanjut' => 'nullable|string',
        ], [
            'jadwal_id.exists' => 'Rencana layanan yang dipilih tidak ditemukan.',
            'siswa_id.required' => 'Pilih siswa dari daftar binaan Anda.',
            'jenis_layanan_ket.required_if' => 'Keterangan jenis layanan lainnya wajib diisi.',
            'permasalahan.min' => 'Uraian permasalahan minimal 5 karakter.',
            'kegiatan.min' => 'Uraian kegiatan minimal 5 karakter.',
        ]);
    }

    public function createFromPlan(Request $request, $id)
    {
        $guru = $this->guru();
        $jadwal = JadwalLayanan::with('siswa.kelas')->findOrFail($id);
        abort_unless((int) $jadwal->guru_bk_id === (int) $guru->id, 403);

        if ($jadwal->status === 'dibatalkan') {
            return redirect()->route('guru.dashboard', ['tab' => 'jurnal'])
                ->with('error', 'Rencana yang dibatalkan tidak dapat diisi jurnal.');
        }

        if ($jadwal->jurnal) {
            $query = array_merge(['tab' => 'jurnal'], array_filter($request->only(['status_jurnal', 'q', 'riwayat_page', 'jurnal_page']), fn ($value) => $value !== null && $value !== ''));
            return redirect()->to(route('guru.dashboard', $query).'#jurnal-'.$jadwal->jurnal->id);
        }

        if ($jadwal->tanggal->toDateString() !== Carbon::now('Asia/Jakarta')->toDateString()) {
            return redirect()->route('guru.perencanaan.edit-tanggal', $jadwal->id)
                ->withErrors(['tanggal' => 'Tanggal pelaksanaan pada perencanaan tidak sesuai dengan tanggal hari ini. Silakan sesuaikan tanggal perencanaan terlebih dahulu sebelum mengisi jurnal layanan.']);
        }

        $this->siswaBinaan($guru, (int) $jadwal->siswa_id);
        $query = array_filter($request->only(['status_jurnal', 'q', 'riwayat_page', 'jurnal_page']), fn ($value) => $value !== null && $value !== '');
        $query = array_merge(['tab' => 'jurnal'], $query, ['jadwal_id' => $jadwal->id]);
        return redirect()->to(route('guru.dashboard', $query).'#formJurnalBaru');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $guru = $this->guru();
        $this->siswaBinaan($guru, (int) $data['siswa_id']);
        $jadwal = null;

        if (!empty($data['jadwal_id'])) {
            $jadwal = JadwalLayanan::with(['jurnal', 'revisi'])->lockForUpdate()->findOrFail($data['jadwal_id']);
            abort_unless((int) $jadwal->guru_bk_id === (int) $guru->id, 403);
            if ($jadwal->status === 'dibatalkan') {
                return back()->withErrors(['jadwal_id' => 'Rencana yang dibatalkan tidak dapat diisi jurnal.'])->withInput();
            }
            if ($jadwal->jurnal) {
                return redirect()->to(route('guru.dashboard', $this->returnQuery($request)).'#jurnal-'.$jadwal->jurnal->id)
                    ->with('success', 'Rencana tersebut sudah memiliki jurnal.');
            }
            if ($jadwal->tanggal->toDateString() !== Carbon::now('Asia/Jakarta')->toDateString()) {
                return back()->withErrors(['jadwal_id' => 'Tanggal pelaksanaan pada perencanaan tidak sesuai dengan tanggal hari ini. Silakan sesuaikan tanggal perencanaan terlebih dahulu sebelum mengisi jurnal.'])->withInput();
            }

            // Identitas layanan dari rencana tidak dapat diganti melalui request.
            $data['siswa_id'] = $jadwal->siswa_id;
            $data['jenis_layanan'] = $jadwal->jenis_layanan;
            $data['jenis_layanan_ket'] = $jadwal->jenis_layanan_ket;
            $data['tanggal'] = $jadwal->tanggal->toDateString();
            $data['jam'] = $request->input('jam', $jadwal->jam);
            $data['tempat'] = $request->input('tempat', $jadwal->tempat);
        }

        $data['guru_bk_id'] = $guru->id;
        if (($data['jenis_layanan'] ?? null) !== 'Lainnya') {
            $data['jenis_layanan_ket'] = null;
        }

        $jurnal = DB::transaction(function () use ($data, $jadwal, $guru, $request) {
            $jadwalAktif = JadwalLayanan::with(['jurnal', 'revisi'])
                ->whereKey($jadwal->id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $jadwalAktif->guru_bk_id === (int) $guru->id, 403);

            if ($jadwalAktif->jurnal) {
                return $jadwalAktif->jurnal;
            }
            if ($jadwalAktif->status === 'dibatalkan'
                || $jadwalAktif->tanggal->toDateString() !== Carbon::now('Asia/Jakarta')->toDateString()) {
                throw ValidationException::withMessages(['jadwal_id' => 'Perencanaan berubah atau tanggalnya tidak sesuai. Periksa kembali perencanaan aktif sebelum mengisi jurnal.']);
            }

            $data['jadwal_id'] = $jadwalAktif->id;
            $data['guru_bk_id'] = $guru->id;
            $data['siswa_id'] = $jadwalAktif->siswa_id;
            $data['jenis_layanan'] = $jadwalAktif->jenis_layanan;
            $data['jenis_layanan_ket'] = $jadwalAktif->jenis_layanan_ket;
            $data['tanggal'] = $jadwalAktif->tanggal->toDateString();
            $data['jam'] = $request->input('jam', $jadwalAktif->jam);
            $data['tempat'] = $request->input('tempat', $jadwalAktif->tempat);
            if ($data['jenis_layanan'] !== 'Lainnya') {
                $data['jenis_layanan_ket'] = null;
            }

            $jurnalBaru = Jurnal::create($data);
            $jadwalAktif->update(['status' => 'selesai']);

            return $jurnalBaru;
        });

        if (!$jurnal->wasRecentlyCreated) {
            return redirect()->to(route('guru.dashboard', $this->returnQuery($request)).'#jurnal-'.$jurnal->id)
                ->with('success', 'Rencana tersebut sudah memiliki jurnal.');
        }

        return redirect()->to(route('guru.dashboard', $this->returnQuery($request)).'#riwayatRencana')
            ->with('success', 'Catatan jurnal layanan berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $data = $this->validasi($request, false);
        $guru = $this->guru();
        $jurnal = Jurnal::with('jadwalLayanan')->where('guru_bk_id', $guru->id)->findOrFail($id);
        $this->siswaBinaan($guru, (int) $data['siswa_id']);
        if ($jurnal->jadwalLayanan) {
            if (!empty($data['jadwal_id']) && (int) $data['jadwal_id'] !== (int) $jurnal->jadwal_id) {
                throw ValidationException::withMessages(['jadwal_id' => 'Jurnal tetap terhubung ke perencanaan asalnya.']);
            }
            $data['siswa_id'] = $jurnal->jadwalLayanan->siswa_id;
            $data['tanggal'] = $jurnal->jadwalLayanan->tanggal->toDateString();
            $data['jenis_layanan'] = $jurnal->jadwalLayanan->jenis_layanan;
            $data['jenis_layanan_ket'] = $jurnal->jadwalLayanan->jenis_layanan_ket;
        }
        unset($data['jadwal_id']);
        if ($data['jenis_layanan'] !== 'Lainnya') {
            $data['jenis_layanan_ket'] = null;
        }
        DB::transaction(function () use ($jurnal, $data) {
            $jurnal->update($data);
            $jadwal = $jurnal->jadwalLayanan;
            if ($jadwal && $jadwal->status !== 'dibatalkan') {
                $jadwal->update(['status' => 'selesai']);
            }
        });

        return redirect()->route('guru.dashboard', ['tab' => 'jurnal'])->with('success', 'Catatan jurnal layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = $this->guru();
        DB::transaction(function () use ($guru, $id) {
            $jurnal = Jurnal::with('jadwalLayanan')->where('guru_bk_id', $guru->id)->findOrFail($id);
            $jadwal = $jurnal->jadwalLayanan;
            $jurnal->delete();

            if ($jadwal && $jadwal->status === 'selesai') {
                $jadwal->update(['status' => 'terjadwal']);
            }
        });

        return redirect()->route('guru.dashboard', ['tab' => 'jurnal'])->with('success', 'Catatan jurnal layanan berhasil dihapus.');
    }

    private function returnQuery(Request $request): array
    {
        $query = array_filter($request->only(['status_jurnal', 'q', 'riwayat_page', 'jurnal_page']), fn ($value) => $value !== null && $value !== '');
        return array_merge(['tab' => 'jurnal'], $query);
    }
}
