<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Konseling;
use App\Models\JadwalLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->findOrFail(session('user_id'));
        $layanans = Konseling::where('siswa_id', $siswa->id)->latest()->get();
        $stats = [
            'menunggu' => $layanans->where('status', 'menunggu')->count(),
            'diproses' => $layanans->where('status', 'diproses')->count(),
            'selesai' => $layanans->where('status', 'selesai')->count(),
        ];
        $jadwalTerdekat = JadwalLayanan::with('guruBk')
            ->where('siswa_id', $siswa->id)
            ->where('status', 'terjadwal')
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->first();

        $jadwalsTerdekat = JadwalLayanan::with('guruBk')
            ->where('siswa_id', $siswa->id)
            ->where('status', 'terjadwal')
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->take(4)
            ->get();
        $ringkasan = [
            'jumlah_layanan' => $layanans->count(),
            'jadwal_tersedia' => JadwalLayanan::where('siswa_id', $siswa->id)
                ->where('status', 'terjadwal')->whereDate('tanggal', '>=', today())->count(),
            'layanan_terakhir' => $layanans->first(),
        ];

        return view('siswa.dashboard', compact('siswa', 'stats', 'jadwalTerdekat', 'jadwalsTerdekat', 'ringkasan'));
    }

    public function jadwal()
    {
        $siswa = Siswa::with('kelas')->findOrFail(session('user_id'));
        $baseQuery = JadwalLayanan::where('siswa_id', $siswa->id);
        $aggregate = (clone $baseQuery)->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'terjadwal' AND tanggal >= ? THEN 1 ELSE 0 END) as akan_datang, SUM(CASE WHEN status IN ('terjadwal', 'ditunda') THEN 1 ELSE 0 END) as tab_akan_datang, SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai", [today()->toDateString()])->first();
        $jadwalBerikutnya = (clone $baseQuery)->with('guruBk')
            ->where('status', 'terjadwal')->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')->orderBy('jam')->first();

        $filter = request()->query('filter', 'akan_datang');
        if (!in_array($filter, ['akan_datang', 'selesai', 'semua'], true)) $filter = 'akan_datang';
        $query = (clone $baseQuery)->with('guruBk');
        if ($filter === 'akan_datang') $query->whereIn('status', ['terjadwal', 'ditunda']);
        if ($filter === 'selesai') $query->where('status', 'selesai');
        if ($filter === 'akan_datang') {
            $query->orderByRaw('CASE WHEN tanggal < ? THEN 0 ELSE 1 END', [today()->toDateString()])
                ->orderBy('tanggal')->orderBy('jam');
        } else {
            $query->orderByDesc('tanggal')->orderByDesc('jam');
        }
        $jadwals = $query->paginate(10)->withQueryString()->fragment('daftar-jadwal');
        $jadwalCounts = [
            'total' => (int) ($aggregate->total ?? 0),
            'akan_datang' => (int) ($aggregate->akan_datang ?? 0),
            'tab_akan_datang' => (int) ($aggregate->tab_akan_datang ?? 0),
            'selesai' => (int) ($aggregate->selesai ?? 0),
        ];

        $bulanQuery = request()->query('bulan');
        $bulanKalender = is_string($bulanQuery) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulanQuery)
            ? $bulanQuery
            : now()->format('Y-m');
        $calendarMonth = Carbon::createFromFormat('!Y-m', $bulanKalender)->locale('id')->startOfMonth();
        $calendarStart = $calendarMonth->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $calendarMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        $calendarWeeks = [];
        $calendarCursor = $calendarStart->copy();
        while ($calendarCursor <= $calendarEnd) {
            $week = [];
            for ($day = 0; $day < 7; $day++) {
                $week[] = $calendarCursor->copy()->locale('id');
                $calendarCursor->addDay();
            }
            $calendarWeeks[] = $week;
        }
        $calendarMarks = (clone $baseQuery)->select(['tanggal', 'status', 'jenis_layanan', 'jenis_layanan_ket'])
            ->whereBetween('tanggal', [$calendarStart->toDateString(), $calendarEnd->toDateString()])
            ->get()->groupBy(fn ($item) => Carbon::parse($item->tanggal)->format('Y-m-d'));

        return view('siswa.jadwal', compact(
            'siswa', 'jadwals', 'jadwalBerikutnya', 'jadwalCounts', 'filter',
            'bulanKalender', 'calendarMonth', 'calendarWeeks', 'calendarMarks'
        ));
    }

    public function status()
    {
        $siswa = Siswa::find(session('user_id'));
        $layanans = Konseling::with('guruBk')->where('siswa_id', $siswa->id)->latest()->get();
        $counts = [
            'menunggu' => $layanans->where('status', 'menunggu')->count(),
            'diproses' => $layanans->where('status', 'diproses')->count(),
            'selesai' => $layanans->where('status', 'selesai')->count(),
        ];
        return view('siswa.status', compact('siswa', 'layanans', 'counts'));
    }

    public function riwayat()
    {
        $siswa = Siswa::with('kelas')->findOrFail(session('user_id'));
        $riwayat = JadwalLayanan::with('guruBk')->where('siswa_id', $siswa->id)->where('status', 'selesai')->get()->map(fn ($j) => [
            'tanggal' => $j->tanggal ? Carbon::parse($j->tanggal)->locale('id') : null,
            'jenis' => $j->jenis_layanan === 'Lainnya' && $j->jenis_layanan_ket ? $j->jenis_layanan . ' · ' . $j->jenis_layanan_ket : $j->jenis_layanan,
            'guru' => $j->guruBk->nama ?? '-', 'sumber' => 'Perencanaan Layanan Responsif', 'status' => 'selesai',
        ])->concat(Konseling::with('guruBk')->where('siswa_id', $siswa->id)->where('status', 'selesai')->get()->map(fn ($k) => [
            'tanggal' => $k->updated_at ? Carbon::parse($k->updated_at)->locale('id') : null,
            'jenis' => $k->kategori, 'guru' => $k->guruBk->nama ?? '-', 'sumber' => 'Layanan BK', 'status' => 'selesai',
        ]))->sortByDesc(fn ($item) => $item['tanggal']?->timestamp ?? 0)->values();

        $filterJenis = request()->query('jenis', '');
        $filterBulan = request()->query('bulan', '');
        $jenisOptions = $riwayat->pluck('jenis')->filter()->unique()->sort()->values();
        $bulanOptions = $riwayat->filter(fn ($item) => $item['tanggal'])->map(fn ($item) => $item['tanggal']->format('Y-m'))->unique()->sortDesc()->values();
        $filtered = $riwayat->filter(function ($item) use ($filterJenis, $filterBulan) {
            return (!$filterJenis || $item['jenis'] === $filterJenis)
                && (!$filterBulan || ($item['tanggal'] && $item['tanggal']->format('Y-m') === $filterBulan));
        })->values();
        $page = LengthAwarePaginator::resolveCurrentPage();
        $riwayatPage = new LengthAwarePaginator(
            $filtered->forPage($page, 10)->values(), $filtered->count(), 10, $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        $riwayatPage->withQueryString()->fragment('daftar-riwayat');
        $jenisTerbanyak = $riwayat->countBy('jenis')->sortDesc()->keys()->first();
        $tanggalTerakhir = $riwayat->first()['tanggal'] ?? null;
        $riwayatStats = ['total' => $riwayat->count(), 'terakhir' => $tanggalTerakhir, 'jenis_terbanyak' => $jenisTerbanyak];
        return view('siswa.riwayat', compact('siswa', 'riwayatPage', 'riwayatStats', 'jenisOptions', 'bulanOptions', 'filterJenis', 'filterBulan'));
    }

    public function profil()
    {
        $siswa = Siswa::with('kelas')->find(session('user_id'));
        return view('siswa.profil', compact('siswa'));
    }

    public function updateProfil(Request $request)
    {
        $siswa = Siswa::findOrFail(session('user_id'));
        if (is_string($request->input('nama'))) {
            $request->merge(['nama' => preg_replace('/\s+/u', ' ', trim($request->input('nama')))]);
        }

        $validated = $request->validate([
            'nama' => 'required|string|min:3|max:100',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_foto' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.string' => 'Nama lengkap harus berupa teks.',
            'nama.min' => 'Nama lengkap minimal 3 karakter.',
            'nama.max' => 'Nama lengkap maksimal 100 karakter.',
            'foto_profil.image' => 'Foto profil harus berupa gambar.',
            'foto_profil.mimes' => 'Foto profil harus berformat JPG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
            'hapus_foto.boolean' => 'Pilihan hapus foto tidak valid.',
        ]);

        $oldPhoto = $siswa->foto_profil;
        $newPhoto = null;
        if ($request->hasFile('foto_profil')) {
            $newPhoto = $request->file('foto_profil')->store('foto-profil/siswa', 'public');
            if (!$newPhoto) {
                return back()->withErrors(['foto_profil' => 'Foto gagal disimpan. Silakan coba lagi.'])->withInput();
            }
        }

        $hapusFoto = (bool) ($validated['hapus_foto'] ?? false) && !$request->hasFile('foto_profil');
        try {
            DB::transaction(function () use ($siswa, $validated, $newPhoto, $hapusFoto): void {
                $siswa->nama = $validated['nama'];
                if ($newPhoto) {
                    $siswa->foto_profil = $newPhoto;
                } elseif ($hapusFoto) {
                    $siswa->foto_profil = null;
                }
                $siswa->save();
            });
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }
            throw $exception;
        }

        if ($oldPhoto && ($newPhoto || $hapusFoto)) {
            Storage::disk('public')->delete($oldPhoto);
        }
        session(['name' => $siswa->nama, 'foto_profil' => $siswa->foto_profil]);
        return redirect()->route('siswa.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function editPassword()
    {
        return redirect()->to(route('siswa.profil') . '#keamanan');
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.string' => 'Password saat ini harus berupa teks.',
            'password.required' => 'Password baru wajib diisi.',
            'password.string' => 'Password baru harus berupa teks.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors();
            if ($request->filled('password') && $request->input('password') !== $request->input('password_confirmation')) {
                $errors->add('password_confirmation', 'Konfirmasi password baru tidak cocok.');
            }
            return redirect()->to(route('siswa.profil') . '#keamanan')
                ->withErrors($errors, 'updatePassword');
        }
        $validated = $validator->validated();
        $siswa = Siswa::findOrFail(session('user_id'));
        if (!Hash::check($validated['current_password'], $siswa->password)) {
            return redirect()->to(route('siswa.profil') . '#keamanan')
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'], 'updatePassword');
        }
        $siswa->update(['password' => Hash::make($validated['password'])]);
        return redirect()->to(route('siswa.profil') . '#keamanan')->with('success', 'Password berhasil diperbarui.');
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

        $siswa = Siswa::findOrFail(session('user_id'));
        $fotoLama = $siswa->foto_profil;
        $fotoBaru = $request->file('foto_profil')->store('foto-profil/siswa', 'public');

        if (!$fotoBaru) {
            return back()->withErrors(['foto_profil' => 'Foto gagal disimpan. Silakan coba lagi.']);
        }

        $siswa->update(['foto_profil' => $fotoBaru]);
        session(['foto_profil' => $fotoBaru]);

        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('siswa.profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function hapusFotoProfil()
    {
        $siswa = Siswa::findOrFail(session('user_id'));

        if ($siswa->foto_profil) {
            Storage::disk('public')->delete($siswa->foto_profil);
            $siswa->update(['foto_profil' => null]);
        }

        session()->forget('foto_profil');

        return redirect()->route('siswa.profil')->with('success', 'Foto profil berhasil dihapus.');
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
            'password.min' => 'Sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi sandi baru tidak cocok.',
            'password.different' => 'Sandi baru harus berbeda dari sandi saat ini.',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors();
            if ($request->filled('password') && $request->input('password') !== $request->input('password_confirmation')) {
                $errors->add('password_confirmation', 'Konfirmasi password baru tidak cocok.');
            }
            return redirect()->to(route('siswa.profil') . '#keamanan')
                ->withErrors($errors, 'updatePassword');
        }
        $validated = $validator->validated();

        $siswa = Siswa::findOrFail(session('user_id'));
        $storedPassword = (string) $siswa->password;
        $isBcrypt = str_starts_with($storedPassword, '$2y$') || str_starts_with($storedPassword, '$2b$') || str_starts_with($storedPassword, '$2a$');
        $currentPasswordMatches = $isBcrypt
            ? Hash::check($validated['current_password'], $storedPassword)
            : hash_equals($storedPassword, $validated['current_password']);

        if (!$currentPasswordMatches) {
            return redirect()->to(route('siswa.profil') . '#keamanan')
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'], 'updatePassword');
        }

        $siswa->update(['password' => Hash::make($validated['password'])]);

        return redirect()->to(route('siswa.profil') . '#keamanan')->with('success', 'Password berhasil diperbarui.');
    }
}
