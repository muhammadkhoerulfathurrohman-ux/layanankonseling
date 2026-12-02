<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/** Memasang procedure, function, trigger, dan view laporan BK dari file SQL. */
Artisan::command('bk:install-reporting-sql', function () {
    if (DB::connection()->getDriverName() !== 'mysql') {
        $this->error('Objek laporan BK hanya dapat dipasang pada koneksi MySQL.');
        return Command::FAILURE;
    }

    $path = database_path('sql/bk_reporting.sql');
    $sql = file_get_contents($path);
    if ($sql === false) {
        $this->error('File database/sql/bk_reporting.sql tidak dapat dibaca.');
        return Command::FAILURE;
    }

    $delimiter = ';';
    $buffer = '';
    $executed = 0;

    foreach (preg_split('/\R/', $sql) as $line) {
        if (preg_match('/^\s*(--|#)/', $line)) {
            continue;
        }
        if (preg_match('/^\s*DELIMITER\s+(\S+)\s*$/i', $line, $match)) {
            $delimiter = $match[1];
            continue;
        }

        $buffer .= $line."\n";
        $trimmed = rtrim($buffer);
        if (!str_ends_with($trimmed, $delimiter)) {
            continue;
        }

        $statement = trim(substr($trimmed, 0, -strlen($delimiter)));
        $buffer = '';
        if ($statement === '') {
            continue;
        }

        DB::unprepared($statement);
        $executed++;
    }

    if (trim($buffer) !== '') {
        $this->error('File SQL berakhir dengan pernyataan yang belum lengkap.');
        return Command::FAILURE;
    }

    $this->info("Pemasangan objek laporan BK berhasil ($executed pernyataan SQL).");
    return Command::SUCCESS;
})->purpose('Pasang objek laporan BK dari database/sql/bk_reporting.sql');

/** Memverifikasi objek SQL laporan BK dan menjalankan uji trigger yang di-rollback. */
Artisan::command('bk:test-reporting-sql', function () {
    if (DB::connection()->getDriverName() !== 'mysql') {
        $this->error('Pengujian objek laporan BK membutuhkan koneksi MySQL.');
        return Command::FAILURE;
    }

    $wajib = [
        'jadwal_layanan' => ['id', 'siswa_id', 'guru_bk_id', 'tanggal', 'jam', 'jam_selesai', 'hari', 'jenis_layanan', 'status'],
        'siswa' => ['id', 'nis', 'nama', 'kelas_id'],
        'kelas' => ['id', 'nama'],
        'guru_bk' => ['id', 'nama'],
        'jurnals' => ['id', 'jadwal_id', 'siswa_id', 'guru_bk_id', 'tanggal', 'jenis_layanan'],
    ];
    foreach ($wajib as $table => $columns) {
        if (!Illuminate\Support\Facades\Schema::hasTable($table)) {
            throw new RuntimeException("Tabel wajib {$table} belum tersedia.");
        }
        foreach ($columns as $column) {
            if (!Illuminate\Support\Facades\Schema::hasColumn($table, $column)) {
                throw new RuntimeException("Kolom wajib {$table}.{$column} belum tersedia.");
            }
        }
    }
    $this->info('Tabel dan kolom dasar: lulus.');

    $routines = DB::select(
        'SELECT ROUTINE_TYPE AS jenis, ROUTINE_NAME AS nama FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_NAME IN (?, ?)',
        ['sp_rekap_layanan_bk', 'fn_jumlah_layanan_siswa']
    );
    foreach (['sp_rekap_layanan_bk' => 'PROCEDURE', 'fn_jumlah_layanan_siswa' => 'FUNCTION'] as $name => $type) {
        $matches = array_filter($routines, fn ($row) => $row->nama === $name && $row->jenis === $type);
        if (count($matches) !== 1) {
            throw new RuntimeException("Objek {$type} {$name} tidak ada atau terduplikasi.");
        }
    }
    $triggerRows = DB::select(
        'SELECT TRIGGER_NAME FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE() AND TRIGGER_NAME = ?',
        ['trg_jadwal_status_audit']
    );
    $viewRows = DB::select(
        'SELECT TABLE_NAME FROM information_schema.VIEWS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
        ['v_rekap_layanan_bk']
    );
    if (count($triggerRows) !== 1 || count($viewRows) !== 1) {
        throw new RuntimeException('Trigger atau SQL VIEW tidak ada atau terduplikasi.');
    }
    $this->info('Procedure, function, trigger, dan VIEW terdaftar tepat satu kali: lulus.');

    /** @var App\Services\LaporanLayananBkService $laporan */
    $laporan = app(App\Services\LaporanLayananBkService::class);
    $rekap = $laporan->rekap(null, null, null);
    $barisView = $laporan->dariView(null, null, null);
    $idProcedure = collect($rekap)->pluck('jadwal_id')->sort()->values()->all();
    $idView = $barisView->pluck('jadwal_id')->sort()->values()->all();
    if ($idProcedure !== $idView) {
        throw new RuntimeException('Jumlah hasil procedure dan VIEW berbeda.');
    }
    $this->info('Stored procedure dan SQL VIEW melalui service Laravel: lulus ('.$rekap->count().' baris).');

    $contohJadwal = $rekap[0] ?? null;
    if ($contohJadwal) {
        $hasilTerfilter = $laporan->rekap(
            $contohJadwal->kelas_id === null ? null : (int) $contohJadwal->kelas_id,
            $contohJadwal->tanggal,
            $contohJadwal->tanggal
        );
        if (!$hasilTerfilter->contains(fn ($baris) => (int) $baris->jadwal_id === (int) $contohJadwal->jadwal_id)) {
            throw new RuntimeException('Filter kelas dan tanggal stored procedure tidak mengembalikan jadwal yang cocok.');
        }
    }

    $siswaId = DB::table('jurnals')->orderBy('siswa_id')->value('siswa_id')
        ?? DB::table('siswa')->orderBy('id')->value('id');
    if ($siswaId === null) {
        throw new RuntimeException('Tidak tersedia siswa tersimpan untuk menguji stored function.');
    }
    $jumlahAktual = (int) DB::table('jurnals')->where('siswa_id', $siswaId)->count();
    $jumlahFungsi = $laporan->jumlahLayananSiswa((int) $siswaId);
    if ($jumlahAktual !== $jumlahFungsi) {
        throw new RuntimeException('Stored function menghasilkan jumlah yang tidak sesuai data jurnal.');
    }
    $this->info('Stored function melalui Laravel sesuai hitungan jurnal aktual: lulus ('.$jumlahFungsi.').');

    $jadwal = DB::table('jadwal_layanan')->orderBy('id')->first(['id', 'status']);
    if (!$jadwal) {
        throw new RuntimeException('Tidak tersedia jadwal tersimpan untuk menguji trigger.');
    }
    $engine = DB::selectOne(
        'SELECT ENGINE AS engine FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
        ['riwayat_status_jadwal']
    );
    if (!$engine || strtoupper($engine->engine) !== 'INNODB') {
        throw new RuntimeException('Tabel audit trigger harus memakai InnoDB agar pengujian dapat di-rollback.');
    }

    $tujuan = $jadwal->status === 'ditunda' ? 'terjadwal' : 'ditunda';
    $auditSebelum = DB::table('riwayat_status_jadwal')->count();
    $auditPasanganSebelum = DB::table('riwayat_status_jadwal')
        ->where('jadwal_layanan_id', $jadwal->id)
        ->where('status_lama', $jadwal->status)
        ->where('status_baru', $tujuan)
        ->count();
    DB::beginTransaction();
    try {
        DB::table('jadwal_layanan')->where('id', $jadwal->id)->update(['status' => $tujuan]);
        $auditDalamTransaksi = DB::table('riwayat_status_jadwal')
            ->where('jadwal_layanan_id', $jadwal->id)
            ->where('status_lama', $jadwal->status)
            ->where('status_baru', $tujuan)
            ->count();
        if ($auditDalamTransaksi !== $auditPasanganSebelum + 1) {
            throw new RuntimeException('Trigger tidak menambahkan riwayat status saat jadwal diperbarui.');
        }
    } finally {
        DB::rollBack();
    }
    $statusSesudah = DB::table('jadwal_layanan')->where('id', $jadwal->id)->value('status');
    $auditSesudah = DB::table('riwayat_status_jadwal')->count();
    if ($statusSesudah !== $jadwal->status || $auditSesudah !== $auditSebelum) {
        throw new RuntimeException('Rollback pengujian trigger tidak memulihkan data awal.');
    }
    $this->info('Trigger otomatis menulis audit; perubahan jadwal dan audit berhasil di-rollback: lulus.');
    $this->info('Semua pemeriksaan laporan SQL BK lulus.');
    return Command::SUCCESS;
})->purpose('Uji objek laporan BK dan trigger tanpa menyimpan perubahan data');
