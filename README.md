# Sistem Informasi Layanan Responsif BK Berbasis Web

Aplikasi ini membantu sekolah mengelola akun admin, guru BK, siswa, kelas binaan, jadwal layanan responsif, jurnal layanan, konseling, kasus, dan laporan. Hak akses mengikuti peran pengguna yang sudah tersedia. Model Eloquent menghubungkan siswa, kelas, guru BK, jadwal, dan jurnal.

## Teknologi

- PHP 8.3 atau lebih baru dan Laravel 13.
- MySQL 8.0+ (atau MariaDB yang mendukung stored procedure, function, trigger, dan view) melalui Laragon.
- Composer dan Node.js/npm untuk aset antarmuka.

## Instalasi

1. Buka folder project di terminal dan jalankan `composer install`.
2. Salin `.env.example` menjadi `.env`, lalu isi `APP_KEY` dengan menjalankan `php artisan key:generate`.
3. Buat database MySQL kosong bernama `layanan_responsif` melalui phpMyAdmin. Jangan menghapus database yang sudah berisi data.
4. Atur `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env` sesuai Laragon. Jangan membagikan file `.env`.
5. Jalankan migrasi yang belum diterapkan dengan `php artisan migrate`. Perintah ini tidak mereset database.
6. Pasang objek laporan BK sesuai bagian berikut.
7. Jalankan `npm install` dan `npm run build` jika perlu membangun aset.
8. Jalankan aplikasi dengan `php artisan serve` atau melalui virtual host Laragon.

## Memasang objek SQL BK

Setelah migrasi tabel selesai, jalankan `php artisan bk:install-reporting-sql`. Perintah ini memasang `database/sql/bk_reporting.sql` menggunakan koneksi Laravel dan memproses delimiter MySQL. File ini dapat dipasang ulang: trigger, function, dan procedure bernama sama dibuat ulang; tabel audit dipertahankan; view diperbarui. File SQL juga dapat diimpor manual melalui phpMyAdmin (tab **Import**) atau klien MySQL.

Objek SQL ini memakai tabel dan kolom dari migrasi aplikasi. Guru BK yang masuk dapat membuka `/guru/laporan-layanan`. Halaman tersebut memakai `sp_rekap_layanan_bk`, `v_rekap_layanan_bk`, dan `fn_jumlah_layanan_siswa`. Trigger `trg_jadwal_status_audit` mencatat perubahan status pada `jadwal_layanan` ke `riwayat_status_jadwal`.

## Pengujian dan pemeriksaan

- `php artisan route:list` menampilkan daftar route.
- `php artisan migrate:status` memeriksa status migrasi tanpa menjalankan perubahan.
- `php artisan test` menjalankan rangkaian pengujian project.
- `php artisan bk:test-reporting-sql` menguji procedure, function, trigger, VIEW, dan integrasi Laravel. Uji trigger memakai transaksi lalu melakukan rollback.
- Untuk memeriksa SQL, setelah file diimpor jalankan `CALL sp_rekap_layanan_bk(NULL, NULL, NULL);`, `SELECT fn_jumlah_layanan_siswa(<id_siswa>);`, `SELECT * FROM v_rekap_layanan_bk;`, dan `SHOW TRIGGERS LIKE 'jadwal_layanan';` pada phpMyAdmin. Pengujian trigger dilakukan dengan mengubah status jadwal yang memang tersedia, lalu periksa `riwayat_status_jadwal`.

## Struktur penting

- `app/Models`: model dan relasi data.
- `app/Http/Controllers`: alur permintaan dan aturan hak akses.
- `app/Services/LaporanLayananBkService.php`: pemanggilan objek SQL laporan.
- `database/migrations`: perubahan struktur tabel yang terlacak Laravel.
- `database/sql/bk_reporting.sql`: procedure, function, trigger, dan view MySQL.
- `resources/views`: antarmuka Blade.
- `routes/web.php`: route aplikasi dan pembatasan role.
