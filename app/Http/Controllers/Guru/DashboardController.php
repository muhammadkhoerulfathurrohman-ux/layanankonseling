<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\JadwalLayanan;
use App\Models\Jurnal;
use App\Models\Kasus;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->query('tab') === 'kasus') {
            return redirect()->route('guru.kasus.rekap');
        }

        $guru = GuruBk::findOrFail(session('user_id'));
        $kelasBinaan = $guru->kelas()->withCount('siswas')->orderBy('nama')->get();
        $kelasIds = $kelasBinaan->pluck('id');
        $punyaBinaan = $kelasIds->isNotEmpty();

        $kelasList = $kelasBinaan->map(function ($kelas) {
            $kelas->tingkat = explode(' ', trim($kelas->nama))[0] ?? '';
            return $kelas;
        });
        $siswas = $punyaBinaan
            ? Siswa::with('kelas')->whereIn('kelas_id', $kelasIds)->orderBy('nama')->get()
            : collect();
        $siswaIds = $siswas->pluck('id');

        $jadwals = $punyaBinaan
            ? JadwalLayanan::with('siswa.kelas')->where('guru_bk_id', $guru->id)
                ->whereIn('siswa_id', $siswaIds)->orderBy('tanggal')->orderBy('jam')->get()
            : collect();
        $jadwalHariIniList = $jadwals->filter(fn ($jadwal) =>
            $jadwal->status === 'terjadwal' && $jadwal->tanggal->isToday()
        )->sortBy('jam')->values();
        $jadwalHariIni = $jadwalHariIniList->count();

        Carbon::setLocale('id');
        $statusJurnal = in_array($request->query('status_jurnal'), ['belum', 'sudah', 'semua'], true)
            ? $request->query('status_jurnal')
            : 'belum';
        $kataKunci = trim((string) $request->query('q', ''));

        $jumlahRencana = (object) ['belum' => 0, 'sudah' => 0, 'terlambat' => 0, 'digantikan' => 0];
        if ($punyaBinaan) {
            $jumlahRencana = DB::table('jadwal_layanan as jl')
                ->leftJoin('jurnals as jr', 'jr.jadwal_id', '=', 'jl.id')
                ->where('jl.guru_bk_id', $guru->id)
                ->whereIn('jl.siswa_id', $siswaIds)
                ->selectRaw("SUM(CASE WHEN jr.id IS NULL AND NOT EXISTS (SELECT 1 FROM jadwal_layanan child WHERE child.revisi_dari_id = jl.id) THEN 1 ELSE 0 END) as belum")
                ->selectRaw('SUM(CASE WHEN jr.id IS NOT NULL THEN 1 ELSE 0 END) as sudah')
                ->selectRaw("SUM(CASE WHEN jr.id IS NULL AND jl.status <> 'dibatalkan' AND jl.tanggal < ? AND NOT EXISTS (SELECT 1 FROM jadwal_layanan child WHERE child.revisi_dari_id = jl.id) THEN 1 ELSE 0 END) as terlambat", [now()->toDateString()])
                ->selectRaw('SUM(CASE WHEN jr.id IS NULL AND EXISTS (SELECT 1 FROM jadwal_layanan child WHERE child.revisi_dari_id = jl.id) THEN 1 ELSE 0 END) as digantikan')
                ->first();
            $jumlahRencana = (object) [
                'belum' => (int) ($jumlahRencana->belum ?? 0),
                'sudah' => (int) ($jumlahRencana->sudah ?? 0),
                'terlambat' => (int) ($jumlahRencana->terlambat ?? 0),
                'digantikan' => (int) ($jumlahRencana->digantikan ?? 0),
            ];
        }

        $riwayatQuery = JadwalLayanan::with(['siswa.kelas', 'jurnal', 'revisiDari', 'revisi'])
            ->where('guru_bk_id', $guru->id)
            ->whereIn('siswa_id', $siswaIds);
        if ($statusJurnal === 'belum') {
            $riwayatQuery->whereDoesntHave('jurnal')->whereDoesntHave('revisi');
        } elseif ($statusJurnal === 'sudah') {
            $riwayatQuery->whereHas('jurnal');
        }
        foreach (preg_split('/\\s+/u', $kataKunci, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $kata) {
            $riwayatQuery->where(function ($query) use ($kata) {
                $like = '%'.$kata.'%';
                $query->whereHas('siswa', function ($siswaQuery) use ($like) {
                    $siswaQuery->where('nama', 'like', $like)->orWhere('nis', 'like', $like);
                })->orWhereHas('siswa.kelas', fn ($kelasQuery) => $kelasQuery->where('nama', 'like', $like))
                    ->orWhere('jenis_layanan', 'like', $like)
                    ->orWhere('jenis_layanan_ket', 'like', $like)
                    ->orWhere('tempat', 'like', $like);
            });
        }
        $riwayatPerencanaan = $riwayatQuery
            ->orderBy('tanggal', $statusJurnal === 'belum' ? 'asc' : 'desc')
            ->orderBy('jam', $statusJurnal === 'belum' ? 'asc' : 'desc')
            ->paginate(8, ['*'], 'riwayat_page')
            ->withQueryString()
            ->appends(['tab' => 'jurnal'])
            ->fragment('riwayatRencana');

        $prefillJadwal = null;
        if ($request->filled('jadwal_id')) {
            $prefillJadwal = JadwalLayanan::with(['siswa.kelas', 'jurnal', 'revisi'])->findOrFail($request->integer('jadwal_id'));
            abort_unless((int) $prefillJadwal->guru_bk_id === (int) $guru->id, 403);
            $this->siswaBinaan($guru, (int) $prefillJadwal->siswa_id);
            abort_if($prefillJadwal->status === 'dibatalkan', 403);
            if ($prefillJadwal->jurnal) {
                $returnQuery = array_filter($request->only(['status_jurnal', 'q', 'riwayat_page', 'jurnal_page']), fn ($value) => $value !== null && $value !== '');
                return redirect()->to(route('guru.dashboard', array_merge(['tab' => 'jurnal'], $returnQuery)).'#jurnal-'.$prefillJadwal->jurnal->id);
            }
            if ($prefillJadwal->tanggal->toDateString() !== Carbon::now('Asia/Jakarta')->toDateString()) {
                return redirect()->route('guru.perencanaan.edit-tanggal', $prefillJadwal->id)
                    ->withErrors(['tanggal' => 'Tanggal pelaksanaan pada perencanaan tidak sesuai dengan tanggal hari ini. Silakan sesuaikan tanggal perencanaan terlebih dahulu sebelum mengisi jurnal layanan.']);
            }
        }

        $jenisLayananList = ['Konseling Individu', 'Konseling Kelompok', 'Konsultasi', 'Mediasi', 'Rujukan', 'Lainnya'];
        $jurnalRecords = $punyaBinaan
            ? Jurnal::with(['siswa.kelas', 'jadwalLayanan.revisiDari', 'jadwalLayanan.revisi'])->where('guru_bk_id', $guru->id)
                ->whereIn('siswa_id', $siswaIds)->orderByDesc('tanggal')->orderByDesc('id')
                ->paginate(10, ['*'], 'jurnal_page')->withQueryString()->appends(['tab' => 'jurnal'])->fragment('daftarJurnal')
            : collect();
        $catatanTersimpan = $punyaBinaan
            ? JadwalLayanan::with(['siswa.kelas', 'jurnal', 'revisi.jurnal', 'revisiDari.jurnal'])
                ->where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds)
                ->where(function ($query) {
                    $query->whereHas('jurnal')
                        ->orWhereHas('revisi.jurnal')
                        ->orWhereHas('revisiDari.jurnal');
                })
                ->orderByDesc('tanggal')->orderByDesc('id')
                ->paginate(10, ['*'], 'tersimpan_page')->withQueryString()->appends(['tab' => 'jurnal'])->fragment('daftarJurnal')
            : collect();
        $jurnals = $punyaBinaan
            ? Jurnal::with('siswa.kelas')->where('guru_bk_id', $guru->id)
                ->whereIn('siswa_id', $siswaIds)->orderByDesc('tanggal')->orderByDesc('id')->get()
            : collect();

        $chartLayanan = [];
        $bulan = now()->startOfMonth()->subMonths(5);
        for ($i = 0; $i < 6; $i++) {
            $mulai = $bulan->copy();
            $akhir = $mulai->copy()->endOfMonth();
            $chartLayanan[] = [
                'label' => $mulai->copy()->locale('id')->translatedFormat('M Y'),
                'jurnal' => $punyaBinaan
                    ? Jurnal::where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds)
                        ->whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])->count()
                    : 0,
                'jadwal' => $punyaBinaan
                    ? JadwalLayanan::where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds)
                        ->whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])->count()
                    : 0,
            ];
            $bulan->addMonth();
        }

        $stats = [
            'total_jadwal' => $punyaBinaan ? $jadwals->count() : 0,
            'kelas_binaan' => $punyaBinaan ? $kelasBinaan->count() : 0,
            'siswa_binaan' => $punyaBinaan ? $siswas->count() : 0,
        ];

        return view('guru.dashboard', compact(
            'guru', 'siswas', 'kelasList', 'jadwals', 'jadwalHariIni', 'jadwalHariIniList',
            'jurnals', 'jurnalRecords', 'catatanTersimpan', 'jenisLayananList', 'chartLayanan', 'stats', 'punyaBinaan',
            'riwayatPerencanaan', 'prefillJadwal', 'statusJurnal', 'kataKunci', 'jumlahRencana'
        ));
    }

    public function profil()
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        return view('guru.profil', compact('guru'));
    }

    public function updateProfil(Request $request)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('guru_bk', 'email')->ignore($guru->id)],
            'foto_profil' => 'nullable|image|max:2048',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
            'foto_profil.image' => 'Foto profil harus berupa gambar.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $oldPhoto = $guru->foto_profil;
        if ($request->hasFile('foto_profil')) {
            $fotoBaru = $request->file('foto_profil')->store('foto-profil/guru', 'public');
            if (!$fotoBaru) {
                return back()->withErrors(['foto_profil' => 'Foto gagal disimpan. Silakan coba lagi.'])->withInput();
            }
            $validated['foto_profil'] = $fotoBaru;
        }
        $guru->update($validated);
        if ($request->hasFile('foto_profil') && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }
        session(['name' => $guru->nama, 'foto_profil' => $guru->foto_profil]);
        return redirect()->route('guru.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateFotoProfil(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto_profil.required' => 'Pilih foto profil terlebih dahulu.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $guru = GuruBk::findOrFail(session('user_id'));
        $fotoLama = $guru->foto_profil;
        $fotoBaru = $request->file('foto_profil')->store('foto-profil-guru', 'public');
        if (!$fotoBaru) {
            return back()->withErrors(['foto_profil' => 'Foto gagal disimpan. Silakan coba lagi.']);
        }

        $guru->update(['foto_profil' => $fotoBaru]);
        session(['foto_profil' => $fotoBaru]);
        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('guru.profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function hapusFotoProfil()
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        if ($guru->foto_profil) {
            Storage::disk('public')->delete($guru->foto_profil);
            $guru->update(['foto_profil' => null]);
        }
        session()->forget('foto_profil');

        return redirect()->route('guru.profil')->with('success', 'Foto profil berhasil dihapus.');
    }

    public function updateSandi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.string' => 'Password saat ini harus berupa teks.',
            'password.required' => 'Password baru wajib diisi.',
            'password.string' => 'Password baru harus berupa teks.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);
        $safeInput = $request->only(['nama', 'email']);
        if ($validator->fails()) {
            return redirect()->route('guru.profil')
                ->withErrors($validator, 'updatePassword')
                ->withInput($safeInput);
        }

        $validated = $validator->validated();
        $guru = GuruBk::findOrFail(session('user_id'));
        $storedPassword = (string) $guru->password;
        $isBcrypt = str_starts_with($storedPassword, '$2y$') || str_starts_with($storedPassword, '$2b$') || str_starts_with($storedPassword, '$2a$');
        $currentPasswordMatches = $isBcrypt
            ? Hash::check($validated['current_password'], $storedPassword)
            : hash_equals($storedPassword, $validated['current_password']);
        if (!$currentPasswordMatches) {
            return redirect()->route('guru.profil')
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'], 'updatePassword')
                ->withInput($safeInput);
        }

        $guru->update(['password' => Hash::make($validated['password'])]);
        return redirect()->route('guru.profil')->with('success', 'Password berhasil diperbarui.');
    }

    public function storeJadwal(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'hari' => 'nullable|string|max:30',
            'jam' => 'required',
            'tempat' => 'required|string',
            'jenis_layanan' => 'required|string',
            'jenis_layanan_ket' => 'required_if:jenis_layanan,Lainnya|nullable|string',
            'status' => 'required|in:terjadwal,selesai,ditunda,dibatalkan',
            'keterangan' => 'nullable|string',
        ]);
        $guru = GuruBk::findOrFail(session('user_id'));
        $this->siswaBinaan($guru, $validated['siswa_id']);
        $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        JadwalLayanan::create([
            'siswa_id' => $validated['siswa_id'],
            'guru_bk_id' => $guru->id,
            'tanggal' => $validated['tanggal'],
            'hari' => $validated['hari'] ?: $namaHari[(int) date('w', strtotime($validated['tanggal']))],
            'jam' => $validated['jam'],
            'jenis_layanan' => $validated['jenis_layanan'],
            'jenis_layanan_ket' => $validated['jenis_layanan'] === 'Lainnya' ? ($validated['jenis_layanan_ket'] ?? null) : null,
            'tempat' => $validated['tempat'],
            'status' => $validated['status'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Perencanaan layanan responsif berhasil dibuat.');
    }

    public function updateJadwalStatus(Request $request, $id)
    {
        $validated = $request->validate(['status' => 'required|in:terjadwal,selesai,ditunda,dibatalkan']);
        $guru = GuruBk::findOrFail(session('user_id'));
        $jadwal = JadwalLayanan::with(['jurnal', 'revisi'])->where('guru_bk_id', $guru->id)
            ->findOrFail($id);
        if ($jadwal->revisi->isNotEmpty()) {
            return back()->withErrors(['status' => 'Perencanaan asli yang sudah digantikan revisi tetap tersimpan sebagai arsip.']);
        }
        if ($jadwal->jurnal && $validated['status'] !== 'selesai') {
            return back()->withErrors(['status' => 'Perencanaan yang sudah memiliki jurnal tidak dapat diubah statusnya.']);
        }
        $jadwal->update($validated);
        return back()->with('success', 'Status jadwal diperbarui.');
    }

    public function storeKasus(Request $request)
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
        $this->siswaBinaan($guru, $validated['siswa_id']);
        Kasus::create($validated + ['guru_bk_id' => $guru->id]);
        return back()->with('success', 'Kasus siswa berhasil dicatat.');
    }

    public function updateKasus(Request $request, $id)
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
        $this->siswaBinaan($guru, $validated['siswa_id']);
        $kasus = $this->kasusBinaanQuery($guru)->findOrFail($id);
        $kasus->update($validated);
        return back()->with('success', 'Kasus berhasil diperbarui.');
    }

    public function destroyKasus($id)
    {
        $guru = GuruBk::findOrFail(session('user_id'));
        $this->kasusBinaanQuery($guru)->findOrFail($id)->delete();
        return back()->with('success', 'Kasus berhasil dihapus.');
    }

    public function rekapKasus(Request $request)
    {
        $request->validate(['dari' => 'nullable|date_format:Y-m', 'sampai' => 'nullable|date_format:Y-m']);
        $guru = GuruBk::findOrFail(session('user_id'));
        $siswaIds = $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');
        $query = JadwalLayanan::with('siswa.kelas')->where('guru_bk_id', $guru->id)->whereIn('siswa_id', $siswaIds);
        if (in_array($request->input('status'), ['terjadwal', 'selesai', 'ditunda', 'dibatalkan'], true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenis')) $query->where('jenis_layanan', $request->jenis);
        if ($request->filled('dari')) $query->whereDate('tanggal', '>=', Carbon::createFromFormat('Y-m', $request->dari)->startOfMonth()->toDateString());
        if ($request->filled('sampai')) $query->whereDate('tanggal', '<=', Carbon::createFromFormat('Y-m', $request->sampai)->endOfMonth()->toDateString());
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
            'jadwals' => $jadwals, 'stats' => $stats, 'chartJenis' => $chartJenis,
            'chartKelas' => $chartKelas, 'chartTren' => $chartTren,
            'jenisList' => JadwalLayanan::JENIS_LAYANAN,
        ]);
    }

    public function printRekapKasus(Request $request)
    {
        return $this->rekapKasus($request);
    }

    private function siswaBinaan(GuruBk $guru, $siswaId): Siswa
    {
        $kelasIds = $guru->kelas()->pluck('kelas.id');
        return Siswa::whereIn('kelas_id', $kelasIds)->findOrFail($siswaId);
    }

    private function kasusBinaanQuery(GuruBk $guru)
    {
        $siswaIds = $guru->kelas()->with('siswas')->get()->flatMap->siswas->pluck('id');
        return Kasus::whereIn('siswa_id', $siswaIds);
    }
}
