<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruBkController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\GuruBkKelasController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\RegisterController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\JurnalController;
use App\Http\Controllers\Guru\CetakController;
use App\Http\Controllers\Guru\LaporanLayananController;
use App\Http\Controllers\Guru\PerencanaanController;
use App\Http\Controllers\GuruBk\KasusController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ============================================
// LANDING & AUTH
// ============================================
Route::get('/', fn() => view('landing'))->name('landing');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================
// AREA ADMIN
// ============================================
Route::middleware('authcheck:admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin/siswa')->name('admin.siswa.')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('index');
        Route::get('/create', [SiswaController::class, 'create'])->name('create');
        Route::post('/', [SiswaController::class, 'store'])->name('store');
        Route::get('/{siswa}', [SiswaController::class, 'show'])->name('show');
        Route::get('/{siswa}/edit', [SiswaController::class, 'edit'])->name('edit');
        Route::put('/{siswa}', [SiswaController::class, 'update'])->name('update');
        Route::delete('/{siswa}', [SiswaController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/guru-bk')->name('admin.gurubk.')->group(function () {
        Route::get('/', [GuruBkController::class, 'index'])->name('index');
        Route::get('/create', [GuruBkController::class, 'create'])->name('create');
        Route::post('/', [GuruBkController::class, 'store'])->name('store');
        Route::get('/{guruBk}/edit', [GuruBkController::class, 'edit'])->name('edit');
        Route::put('/{guruBk}', [GuruBkController::class, 'update'])->name('update');
        Route::delete('/{guruBk}', [GuruBkController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/kelas')->name('admin.kelas.')->group(function () {
        Route::get('/', [KelasController::class, 'index'])->name('index');
        Route::get('/create', [KelasController::class, 'create'])->name('create');
        Route::post('/', [KelasController::class, 'store'])->name('store');
        Route::get('/{kelas}/edit', [KelasController::class, 'edit'])->name('edit');
        Route::put('/{kelas}', [KelasController::class, 'update'])->name('update');
        Route::delete('/{kelas}', [KelasController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/jurusan')->name('admin.jurusan.')->group(function () {
        Route::get('/', [JurusanController::class, 'index'])->name('index');
        Route::get('/create', [JurusanController::class, 'create'])->name('create');
        Route::post('/', [JurusanController::class, 'store'])->name('store');
        Route::get('/{jurusan}/edit', [JurusanController::class, 'edit'])->name('edit');
        Route::put('/{jurusan}', [JurusanController::class, 'update'])->name('update');
        Route::delete('/{jurusan}', [JurusanController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/tahun-ajaran')->name('admin.tahun-ajaran.')->group(function () {
        Route::get('/', [TahunAjaranController::class, 'index'])->name('index');
        Route::get('/print', [TahunAjaranController::class, 'print'])->name('print');
        Route::get('/create', [TahunAjaranController::class, 'create'])->name('create');
        Route::post('/', [TahunAjaranController::class, 'store'])->name('store');
        Route::get('/{tahunAjaran}/edit', [TahunAjaranController::class, 'edit'])->name('edit');
        Route::put('/{tahunAjaran}', [TahunAjaranController::class, 'update'])->name('update');
        Route::delete('/{tahunAjaran}', [TahunAjaranController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/guru-bk-kelas')->name('admin.guru-bk-kelas.')->group(function () {
        Route::get('/', [GuruBkKelasController::class, 'index'])->name('index');
        Route::post('/', [GuruBkKelasController::class, 'store'])->name('store');
        Route::delete('/{id}', [GuruBkKelasController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/akun')->name('admin.akun.')->group(function () {
        Route::get('/', [AkunController::class, 'index'])->name('index');
        Route::post('/reset/{role}/{id}', [AkunController::class, 'resetPassword'])->name('reset');
    });
});

// ============================================
// AREA GURU BK
// ============================================
Route::middleware('authcheck:guru')->group(function () {

    // Dashboard dengan tab
    Route::get('/guru/dashboard', [GuruDashboardController::class, 'index'])->name('guru.dashboard');
    Route::get('/guru/laporan-layanan', [LaporanLayananController::class, 'index'])->name('guru.laporan-layanan');
    Route::get('/guru/profil', [GuruDashboardController::class, 'profil'])->name('guru.profil');
    Route::put('/guru/profil', [GuruDashboardController::class, 'updateProfil'])->name('guru.profil.update');
    Route::post('/guru/profil/foto', [GuruDashboardController::class, 'updateFotoProfil'])->name('guru.profil.foto');
    Route::delete('/guru/profil/foto', [GuruDashboardController::class, 'hapusFotoProfil'])->name('guru.profil.foto.hapus');
    Route::post('/guru/profil/sandi', [GuruDashboardController::class, 'updateSandi'])->name('guru.profil.sandi');

    // Perencanaan Layanan Responsif (via tab dashboard, route POST ke jadwal)
    Route::post('/guru/jadwal', [GuruDashboardController::class, 'storeJadwal'])->name('guru.jadwal.store');
    Route::post('/guru/jadwal/{id}/status', [GuruDashboardController::class, 'updateJadwalStatus'])->name('guru.jadwal.status');
    // Buku catatan layanan responsif BK
    Route::post('/guru/jurnal', [JurnalController::class, 'store'])->name('guru.jurnal.store');
    Route::get('/guru/jurnal/rencana/{id}', [JurnalController::class, 'createFromPlan'])->name('guru.jurnal.create');
    Route::put('/guru/jurnal/{id}', [JurnalController::class, 'update'])->name('guru.jurnal.update');
    Route::delete('/guru/jurnal/{id}', [JurnalController::class, 'destroy'])->name('guru.jurnal.destroy');

    // Rekap Kasus
    Route::get('/guru/rekap-kasus', [KasusController::class, 'rekap'])->name('guru.rekap.kasus');
    Route::get('/guru/rekap-kasus/print', [KasusController::class, 'rekap'])->name('guru.rekap.print');

    // Halaman Perencanaan standalone (alternatif URL)
    Route::get('/guru/perencanaan', [PerencanaanController::class, 'index'])->name('guru.perencanaan');
    Route::post('/guru/perencanaan', [PerencanaanController::class, 'store'])->name('guru.perencanaan.store');
    Route::put('/guru/perencanaan/{id}', [PerencanaanController::class, 'update'])->name('guru.perencanaan.update');
    Route::delete('/guru/perencanaan/{id}', [PerencanaanController::class, 'destroy'])->name('guru.perencanaan.destroy');
    Route::post('/guru/perencanaan/{id}/status', [PerencanaanController::class, 'updateStatus'])->name('guru.perencanaan.status');
    Route::get('/guru/perencanaan/{id}/edit-tanggal', [PerencanaanController::class, 'editTanggal'])->name('guru.perencanaan.edit-tanggal');
    Route::put('/guru/perencanaan/{id}/revisi-tanggal', [PerencanaanController::class, 'revisiTanggal'])->name('guru.perencanaan.revisi-tanggal');
    Route::get('/guru/perencanaan/{id}', [PerencanaanController::class, 'show'])->name('guru.perencanaan.show');

    // Pencetakan & Laporan
    Route::prefix('guru/cetak')->name('guru.cetak.')->group(function () {
        Route::get('/surat', [CetakController::class, 'surat'])->name('surat');
        Route::get('/laporan', [CetakController::class, 'laporan'])->name('laporan');
        Route::get('/statistik', [CetakController::class, 'statistik'])->name('statistik');
    });

    // CRUD Kasus via controller terpisah
    Route::prefix('guru/kasus')->name('guru.kasus.')->group(function () {
        Route::get('/', [KasusController::class, 'index'])->name('index');
        Route::get('/create', [KasusController::class, 'create'])->name('create');
        Route::post('/', [KasusController::class, 'store'])->name('store');
        Route::get('/rekap', [KasusController::class, 'rekap'])->name('rekap');
        Route::get('/{id}/edit', [KasusController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KasusController::class, 'update'])->name('update');
        Route::delete('/{id}', [KasusController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [KasusController::class, 'show'])->name('show');
    });
});

// ============================================
// AREA SISWA
// ============================================
Route::middleware('authcheck:siswa')->group(function () {
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');
    Route::get('/siswa/jadwal', [SiswaDashboardController::class, 'jadwal'])->name('siswa.jadwal');
    Route::get('/siswa/status', [SiswaDashboardController::class, 'status'])->name('siswa.status');
    // Keep the historical route name used by role smoke checks, serving the current status page.
    Route::get('/siswa/form', [SiswaDashboardController::class, 'status'])->name('siswa.form.index');
    Route::get('/siswa/riwayat', [SiswaDashboardController::class, 'riwayat'])->name('siswa.riwayat');
    Route::get('/siswa/profil', [SiswaDashboardController::class, 'profil'])->name('siswa.profil');
    Route::put('/siswa/profil', [SiswaDashboardController::class, 'updateProfil'])->name('siswa.profil.update');
    Route::get('/siswa/password', [SiswaDashboardController::class, 'editPassword'])->name('siswa.password.edit');
    Route::put('/siswa/password', [SiswaDashboardController::class, 'updatePassword'])->name('siswa.password.update');
    Route::post('/siswa/profil/foto', [SiswaDashboardController::class, 'updateFotoProfil'])->name('siswa.profil.foto');
    Route::delete('/siswa/profil/foto', [SiswaDashboardController::class, 'hapusFotoProfil'])->name('siswa.profil.foto.hapus');
    Route::post('/siswa/profil/sandi', [SiswaDashboardController::class, 'updateSandi'])->name('siswa.profil.sandi');
});
