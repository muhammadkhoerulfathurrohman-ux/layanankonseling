<?php

namespace Database\Seeders;

use App\Models\GuruBk;
use App\Models\JadwalLayanan;
use App\Models\Jurnal;
use App\Models\Kelas;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoJurnalSeeder extends Seeder
{
    public function run(): void
    {
        $guru = GuruBk::with('kelas')->find(env('DEMO_GURU_BK_ID')) ?? GuruBk::with('kelas')->orderBy('id')->first();
        if (!$guru) {
            $guru = GuruBk::create([
                'nip' => 'DEMO-GURU-BK-01',
                'nama' => 'Guru BK Demo',
                'email' => 'guru.demo@example.test',
                'password' => Hash::make('password'),
            ]);
            $guru->load('kelas');
        }

        $kelas = $guru->kelas->first() ?? Kelas::firstOrCreate(['nama' => 'Kelas Demo']);
        $guru->kelas()->syncWithoutDetaching([$kelas->id]);
        $kelasIds = $guru->kelas()->pluck('kelas.id');
        $siswas = Siswa::whereIn('kelas_id', $kelasIds)->orderBy('id')->take(10)->get();
        if ($siswas->isEmpty()) {
            foreach (range(1, 10) as $nomor) {
                $siswas->push(Siswa::firstOrCreate(
                    ['nis' => sprintf('DEMO2026%03d', $nomor)],
                    ['nama' => sprintf('Siswa Demo %02d', $nomor), 'kelas_id' => $kelas->id]
                ));
            }
        }

        $jenisLayanan = ['Konseling Individu', 'Konseling Kelompok', 'Konsultasi Individu', 'Mediasi'];
        $hariSelesai = [13, 10, 7, 4, 1];

        foreach (range(0, 9) as $i) {
            $nomor = $i + 1;
            $siswa = $siswas[$i % $siswas->count()];
            $selesai = $i < 5;
            $tanggal = $selesai
                ? Carbon::now('Asia/Jakarta')->subDays($hariSelesai[$i])->startOfDay()
                : Carbon::now('Asia/Jakarta')->startOfDay();
            $jam = sprintf('%02d:%02d:00', 8 + ($i % 5), ($i % 2) * 30);
            $jenis = $jenisLayanan[$i % count($jenisLayanan)];
            $penanda = sprintf('[DEMO-JURNAL-%02d]', $nomor);

            $rencana = JadwalLayanan::updateOrCreate(
                ['guru_bk_id' => $guru->id, 'keterangan' => $penanda],
                [
                    'siswa_id' => $siswa->id,
                    'tanggal' => $tanggal->toDateString(),
                    'hari' => $tanggal->locale('id')->translatedFormat('l'),
                    'jam' => $jam,
                    'jam_selesai' => Carbon::parse($jam)->addMinutes(45)->format('H:i:s'),
                    'jenis_layanan' => $jenis,
                    'tempat' => ['Ruang BK', 'Ruang Konseling', 'Ruang Pertemuan'][$i % 3],
                    'status' => $selesai ? 'selesai' : 'terjadwal',
                ]
            );

            if ($selesai) {
                Jurnal::updateOrCreate(
                    ['jadwal_id' => $rencana->id],
                    [
                        'guru_bk_id' => $guru->id,
                        'siswa_id' => $siswa->id,
                        'tanggal' => $tanggal->toDateString(),
                        'jam' => $jam,
                        'tempat' => $rencana->tempat,
                        'jenis_layanan' => $jenis,
                        'permasalahan' => 'Siswa membutuhkan dukungan dan ruang diskusi yang aman.',
                        'kegiatan' => 'Guru BK melakukan sesi layanan, mendengarkan kebutuhan siswa, dan menyusun langkah tindak lanjut.',
                        'hasil' => 'Siswa merasa lebih tenang dan memahami pilihan langkah yang tersedia.',
                        'tindak_lanjut' => 'Pantau perkembangan siswa pada pertemuan berikutnya.',
                    ]
                );
            } else {
                Jurnal::where('jadwal_id', $rencana->id)->delete();
            }
        }

        $this->command?->info('10 rencana demo jurnal berhasil disiapkan untuk '.$guru->nama.'.');
    }
}
