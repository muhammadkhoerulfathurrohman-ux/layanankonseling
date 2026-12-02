<?php

namespace Tests\Feature;

use App\Models\GuruBk;
use App\Models\Kasus;
use App\Models\JadwalLayanan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAuthenticationSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_can_log_in_open_its_dashboard_and_log_out(): void
    {
        $roles = [
            [
                'username' => 'admin@example.test',
                'record' => User::create([
                    'name' => 'Admin QA',
                    'email' => 'admin@example.test',
                    'password' => bcrypt('password123'),
                ]),
                'dashboard' => 'admin.dashboard',
            ],
            [
                'username' => '1980010100000001',
                'record' => GuruBk::create([
                    'nip' => '1980010100000001',
                    'nama' => 'Guru QA',
                    'email' => 'guru@example.test',
                    'password' => bcrypt('password123'),
                ]),
                'dashboard' => 'guru.dashboard',
            ],
            [
                'username' => '1001',
                'record' => Siswa::create([
                    'nis' => '1001',
                    'nama' => 'Siswa QA',
                    'kelas_id' => null,
                    'password' => bcrypt('password123'),
                ]),
                'dashboard' => 'siswa.dashboard',
            ],
        ];

        foreach ($roles as $role) {
            $this->post(route('login.process'), [
                'username' => $role['username'],
                'password' => 'password123',
            ])->assertRedirect(route($role['dashboard']));

            $this->get(route($role['dashboard']))->assertOk();

            if ($role['dashboard'] === 'admin.dashboard') {
                foreach ([
                    'admin.siswa.index', 'admin.siswa.create',
                    'admin.gurubk.index', 'admin.gurubk.create',
                    'admin.kelas.index', 'admin.kelas.create',
                    'admin.guru-bk-kelas.index', 'admin.tahun-ajaran.index',
                    'admin.tahun-ajaran.create', 'admin.akun.index',
                ] as $page) {
                    $this->get(route($page))->assertOk();
                }
            } elseif ($role['dashboard'] === 'guru.dashboard') {
                foreach ([
                    'guru.profil', 'guru.perencanaan', 'guru.kasus.index',
                    'guru.kasus.create', 'guru.kasus.rekap', 'guru.cetak.surat',
                    'guru.cetak.laporan', 'guru.cetak.statistik',
                ] as $page) {
                    $this->get(route($page))->assertOk();
                }
            } else {
                foreach ([
                    'siswa.jadwal', 'siswa.status', 'siswa.riwayat',
                    'siswa.profil', 'siswa.form.index',
                ] as $page) {
                    $this->get(route($page))->assertOk();
                }
            }

            $this->post(route('logout'))->assertRedirect(route('login'));
            $this->get(route($role['dashboard']))->assertRedirect(route('login'));
        }
    }

    public function test_password_resets_use_the_configured_default_for_each_role(): void
    {
        $admin = User::create([
            'name' => 'Admin QA',
            'email' => 'admin@example.test',
            'password' => bcrypt('old-password'),
        ]);
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru QA',
            'email' => 'guru@example.test',
            'password' => bcrypt('old-password'),
        ]);
        $siswa = Siswa::create([
            'nis' => '1001',
            'nama' => 'Siswa QA',
            'kelas_id' => null,
            // Simulate an existing account whose legacy password was its NIS.
            'password' => bcrypt('1001'),
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'admin'])
            ->post(route('admin.akun.reset', ['role' => 'admin', 'id' => $admin->id]))
            ->assertRedirect();
        $this->assertTrue(Hash::check('admin123', $admin->fresh()->password));

        $this->post(route('admin.akun.reset', ['role' => 'guru', 'id' => $guru->id]))
            ->assertRedirect();
        $this->assertTrue(Hash::check('gurubk123', $guru->fresh()->password));

        $this->post(route('admin.akun.reset', ['role' => 'siswa', 'id' => $siswa->id]))
            ->assertRedirect();
        $this->assertTrue(Hash::check('siswa123', $siswa->fresh()->password));

        $this->post(route('login.process'), [
            'username' => $siswa->nis,
            'password' => 'siswa123',
        ])->assertRedirect(route('siswa.dashboard'));
        $this->assertSame('siswa', session('role'));

        $this->post(route('logout'));
        $this->post(route('login.process'), [
            'username' => $siswa->nis,
            'password' => $siswa->nis,
        ])->assertSessionHasErrors('username');

        $this->withSession(['logged_in' => true, 'role' => 'admin'])
            ->post(route('admin.akun.reset', ['role' => 'unexpected', 'id' => $siswa->id]))
            ->assertNotFound();
    }

    public function test_new_default_passwords_authenticate_all_three_roles(): void
    {
        $admin = User::factory()->create();
        $guru = GuruBk::create([
            'nip' => '1980010100000003',
            'nama' => 'Guru Default QA',
            'email' => 'guru-default@example.test',
            'password' => Hash::make('gurubk123'),
        ]);
        $siswa = Siswa::create([
            'nis' => '1003',
            'nama' => 'Siswa Default QA',
            'kelas_id' => null,
            'password' => Hash::make('siswa123'),
        ]);

        foreach ([
            [$admin->email, 'admin123', 'admin.dashboard'],
            [$guru->nip, 'gurubk123', 'guru.dashboard'],
            [$siswa->nis, 'siswa123', 'siswa.dashboard'],
        ] as [$username, $password, $dashboard]) {
            $this->post(route('login.process'), compact('username', 'password'))
                ->assertRedirect(route($dashboard));
            $this->get(route($dashboard))->assertOk();
            $this->post(route('logout'))->assertRedirect(route('login'));
        }
    }

    public function test_guru_case_crud_persists_the_follow_up_field(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru QA',
            'email' => 'guru@example.test',
            'password' => bcrypt('password123'),
        ]);
        $siswa = Siswa::create([
            'nis' => '1001',
            'nama' => 'Siswa QA',
            'kelas_id' => null,
            'password' => bcrypt('password123'),
        ]);
        $this->withSession([
            'logged_in' => true,
            'role' => 'guru',
            'user_id' => $guru->id,
        ]);

        $this->get(route('guru.kasus.index'))->assertOk();
        $this->get(route('guru.kasus.create'))->assertOk();
        $this->post(route('guru.kasus.store'), [
            'siswa_id' => $siswa->id,
            'jenis_kasus' => 'Akademik',
            'deskripsi' => 'Kronologi QA',
            'tanggal' => '2026-10-01',
            'status' => 'diproses',
            'tindak_lanjut' => 'Tindak lanjut QA',
        ])->assertRedirect(route('guru.kasus.index'));

        $kasus = Kasus::firstOrFail();
        $this->assertSame('Tindak lanjut QA', $kasus->tindak_lanjut);
        $this->get(route('guru.kasus.show', $kasus->id))->assertOk();
        $this->get(route('guru.kasus.edit', $kasus->id))->assertOk();

        $this->put(route('guru.kasus.update', $kasus->id), [
            'siswa_id' => $siswa->id,
            'jenis_kasus' => 'Akademik',
            'deskripsi' => 'Kronologi diperbarui',
            'tanggal' => '2026-10-02',
            'status' => 'selesai',
            'tindak_lanjut' => 'Tindak lanjut diperbarui',
        ])->assertRedirect(route('guru.kasus.index'));
        $this->assertSame('Tindak lanjut diperbarui', $kasus->fresh()->tindak_lanjut);

        $this->delete(route('guru.kasus.destroy', $kasus->id))
            ->assertRedirect(route('guru.kasus.index'));
        $this->assertDatabaseMissing('kasus', ['id' => $kasus->id]);
    }

    public function test_guru_can_only_update_owned_schedule_with_a_valid_status(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru QA',
            'email' => 'guru@example.test',
            'password' => bcrypt('password123'),
        ]);
        $guruLain = GuruBk::create([
            'nip' => '1980010100000002',
            'nama' => 'Guru Lain QA',
            'email' => 'guru-lain@example.test',
            'password' => bcrypt('password123'),
        ]);
        $siswa = Siswa::create([
            'nis' => '1001',
            'nama' => 'Siswa QA',
            'kelas_id' => null,
            'password' => bcrypt('password123'),
        ]);
        $jadwal = JadwalLayanan::create([
            'guru_bk_id' => $guru->id,
            'siswa_id' => $siswa->id,
            'tanggal' => '2026-10-01',
            'jam' => '09:00',
            'jenis_layanan' => 'Konseling Individu',
            'status' => 'terjadwal',
            'keterangan' => 'Catatan QA',
        ]);
        $jadwalGuruLain = JadwalLayanan::create([
            'guru_bk_id' => $guruLain->id,
            'siswa_id' => $siswa->id,
            'tanggal' => '2026-10-02',
            'jam' => '10:00',
            'jenis_layanan' => 'Konseling Individu',
            'status' => 'terjadwal',
        ]);

        $this->assertSame('Catatan QA', $jadwal->fresh()->keterangan);
        $this->withSession([
            'logged_in' => true,
            'role' => 'guru',
            'user_id' => $guru->id,
        ]);

        $this->post(route('guru.jadwal.status', $jadwal->id), ['status' => 'invalid'])
            ->assertSessionHasErrors('status');
        $this->assertSame('terjadwal', $jadwal->fresh()->status);

        $this->post(route('guru.jadwal.status', $jadwal->id), ['status' => 'selesai'])
            ->assertRedirect();
        $this->assertSame('selesai', $jadwal->fresh()->status);

        $this->post(route('guru.jadwal.status', $jadwalGuruLain->id), ['status' => 'selesai'])
            ->assertNotFound();
        $this->assertSame('terjadwal', $jadwalGuruLain->fresh()->status);
    }
}
