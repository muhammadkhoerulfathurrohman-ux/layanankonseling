<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with('kelas')->orderBy('nama')->get();
        return view('admin.siswa.index', compact('siswas'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['required', 'regex:/^[0-9]+$/', 'digits_between:3,15', Rule::unique('siswa', 'nis')],
            'nama' => ['required', 'string', 'max:255', 'regex:/^[\p{L} ]+$/u'],
            'kelas_id' => 'required|exists:kelas,id',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.regex' => 'NIS hanya boleh berisi angka.',
            'nis.digits_between' => 'NIS harus terdiri dari 3 sampai 15 digit angka.',
            'nis.unique' => 'NIS sudah terdaftar, gunakan nomor lain.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.regex' => 'Nama hanya boleh berisi huruf dan spasi.',
            'kelas_id.required' => 'Silakan pilih kelas terlebih dahulu.',
        ]);

        $siswa = new Siswa([
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'kelas_id' => $validated['kelas_id'],
            'password' => Hash::make('siswa123'),
        ]);

        // Support databases upgraded from the older required NISN schema.
        if (Schema::hasColumn('siswa', 'nisn')) {
            do {
                $nisnLegacy = 'LEGACY-'.$validated['nis'].'-'.Str::random(8);
            } while (Siswa::where('nisn', $nisnLegacy)->exists());
            $siswa->setAttribute('nisn', $nisnLegacy);
        }

        $siswa->save();

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan. Password awal: siswa123.');
    }

    public function show(Request $request, Siswa $siswa)
    {
        $siswa->load(['kelas.guruBks' => fn ($query) => $query->orderBy('nama')]);

        $totalRencana = $siswa->jadwalLayanans()->count();
        $totalJurnal = $siswa->jurnals()->count();
        $rencanaSelesai = $siswa->jadwalLayanans()->where('status', 'selesai')->count();
        $rencanaTerjadwal = $siswa->jadwalLayanans()->where('status', 'terjadwal')->count();
        $tanggalRencanaTerakhir = $siswa->jadwalLayanans()->max('tanggal');
        $tanggalJurnalTerakhir = $siswa->jurnals()->max('tanggal');
        $tanggalLayananTerakhir = collect([$tanggalRencanaTerakhir, $tanggalJurnalTerakhir])
            ->filter()
            ->sortDesc()
            ->first();

        $jadwalTerbaru = $siswa->jadwalLayanans()
            ->whereDoesntHave('jurnal')
            ->with('guruBk')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn ($layanan) => (object) [
                'tanggal' => $layanan->tanggal,
                'jenis_layanan' => $layanan->jenis_layanan,
                'jenis_layanan_ket' => $layanan->jenis_layanan_ket ?? null,
                'guru_nama' => $layanan->guruBk?->nama,
                'status' => $layanan->status,
            ]);

        $jurnalTerbaru = $siswa->jurnals()
            ->with('guruBk')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn ($jurnal) => (object) [
                'tanggal' => $jurnal->tanggal,
                'jenis_layanan' => $jurnal->jenis_layanan,
                'jenis_layanan_ket' => $jurnal->jenis_layanan_ket,
                'guru_nama' => $jurnal->guruBk?->nama,
                'status' => 'selesai',
            ]);

        $layananTerbaru = $jadwalTerbaru
            ->merge($jurnalTerbaru)
            ->sortByDesc(fn ($layanan) => $layanan->tanggal?->timestamp ?? 0)
            ->take(5)
            ->values();

        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')
            ->orderByDesc('tanggal_mulai')
            ->first();

        $urlDaftar = route('admin.siswa.index');
        $kembali = $request->query('kembali');
        if (is_string($kembali)) {
            $bagianKembali = parse_url($kembali);
            $pathDaftar = parse_url($urlDaftar, PHP_URL_PATH);
            if (($bagianKembali['host'] ?? null) === $request->getHost()
                && ($bagianKembali['path'] ?? null) === $pathDaftar) {
                $urlDaftar = $kembali;
            }
        }

        $ringkasan = [
            'total_rencana' => $totalRencana,
            'terjadwal' => $rencanaTerjadwal,
            'selesai' => $rencanaSelesai,
            'total_jurnal' => $totalJurnal,
            'tanggal_terakhir' => $tanggalLayananTerakhir,
        ];

        return view('admin.siswa.show', compact('siswa', 'ringkasan', 'layananTerbaru', 'tahunAjaranAktif', 'urlDaftar'));
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::orderBy('nama')->get();
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => [
                'required',
                'regex:/^[0-9]+$/',
                'digits_between:3,15',
                Rule::unique('siswa', 'nis')->ignore($siswa->id),
            ],
            'nama'     => ['required', 'string', 'max:255', 'regex:/^[\p{L} ]+$/u'],
            'kelas_id' => 'required|exists:kelas,id',
        ], [
            'nis.required'       => 'NIS wajib diisi.',
            'nis.regex'          => 'NIS hanya boleh berisi angka.',
            'nis.digits_between' => 'NIS harus terdiri dari 3 sampai 15 digit angka.',
            'nis.unique'         => 'NIS sudah terdaftar, gunakan nomor lain.',
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'nama.regex'         => 'Nama hanya boleh berisi huruf dan spasi.',
            'kelas_id.required'  => 'Silakan pilih kelas terlebih dahulu.',
        ]);

        $siswa->update([
            'nis'      => $request->nis,
            'nama'     => $request->nama,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
