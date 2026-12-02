<?php

namespace Tests\Feature;

use App\Models\GuruBk;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CetakSuratTahunAjaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_cetak_surat_menampilkan_tahun_ajaran_aktif(): void
    {
        $guru = GuruBk::create([
            'nip' => '198001012006041001',
            'nama' => 'Guru BK Test',
            'email' => 'guru@example.com',
            'password' => bcrypt('password'),
        ]);

        TahunAjaran::create([
            'tahun' => '2025/2026',
            'semester' => '1',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-01-31',
            'status' => 'aktif',
        ]);

        $siswa = Siswa::create([
            'nis' => '1001',
            'nama' => 'Andi Wijaya',
            'kelas_id' => null,
            'password' => bcrypt('password'),
        ]);

        $this->withSession([
            'logged_in' => true,
            'role' => 'guru',
            'user_id' => $guru->id,
            'name' => $guru->nama,
        ]);

        $response = $this->get(route('guru.cetak.surat', ['siswa_id' => $siswa->id]));

        $response->assertOk();
        $response->assertSee('2025/2026');
        $response->assertSee('Semester Ganjil');
    }
}
