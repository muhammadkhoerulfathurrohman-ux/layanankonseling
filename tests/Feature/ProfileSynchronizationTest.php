<?php

namespace Tests\Feature;

use App\Models\GuruBk;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileSynchronizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_profile_updates_are_visible_in_admin_and_identity_is_read_only(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Nama Lama Guru',
            'email' => 'lama.guru@example.test',
            'password' => bcrypt('password123'),
            'foto_profil' => 'foto-profil/guru/guru.jpg',
        ]);

        $this->withSession([
            'logged_in' => true,
            'role' => 'guru',
            'user_id' => $guru->id,
            'name' => $guru->nama,
        ])->put(route('guru.profil.update'), [
            'nama' => 'Nama Baru Guru',
            'email' => 'baru.guru@example.test',
            'nip' => '9999999999999999',
        ])->assertRedirect(route('guru.profil'));

        $this->assertDatabaseHas('guru_bk', [
            'id' => $guru->id,
            'nip' => '1980010100000001',
            'nama' => 'Nama Baru Guru',
            'email' => 'baru.guru@example.test',
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'admin'])
            ->get(route('admin.gurubk.index'))
            ->assertOk()
            ->assertSee('Nama Baru Guru')
            ->assertSee('baru.guru@example.test')
            ->assertSee('storage/foto-profil/guru/guru.jpg');
    }

    public function test_student_profile_updates_are_visible_in_admin_and_nis_is_read_only(): void
    {
        $kelas = Kelas::create(['nama' => 'XI RPL 1']);
        $siswa = Siswa::create([
            'nis' => '1234567',
            'nama' => 'Nama Lama Siswa',
            'kelas_id' => $kelas->id,
            'password' => bcrypt('password123'),
            'foto_profil' => 'foto-profil/siswa/siswa.jpg',
        ]);

        $this->withSession([
            'logged_in' => true,
            'role' => 'siswa',
            'user_id' => $siswa->id,
            'name' => $siswa->nama,
        ])->put(route('siswa.profil.update'), [
            'nama' => 'Nama Baru Siswa',
            'nis' => '7654321',
        ])->assertRedirect(route('siswa.profil'));

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'nis' => '1234567',
            'nama' => 'Nama Baru Siswa',
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'admin'])
            ->get(route('admin.siswa.index'))
            ->assertOk()
            ->assertSee('Nama Baru Siswa')
            ->assertSee('storage/foto-profil/siswa/siswa.jpg');
    }

    public function test_guru_email_must_be_unique_but_may_keep_its_own_email(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru A',
            'email' => 'guru.a@example.test',
            'password' => bcrypt('password123'),
        ]);
        GuruBk::create([
            'nip' => '1980010100000002',
            'nama' => 'Guru B',
            'email' => 'guru.b@example.test',
            'password' => bcrypt('password123'),
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'guru', 'user_id' => $guru->id]);
        $this->put(route('guru.profil.update'), [
            'nama' => 'Guru A',
            'email' => 'guru.a@example.test',
        ])->assertRedirect(route('guru.profil'))->assertSessionHasNoErrors();

        $this->from(route('guru.profil'))->put(route('guru.profil.update'), [
            'nama' => 'Guru A',
            'email' => 'guru.b@example.test',
        ])->assertRedirect(route('guru.profil'))->assertSessionHasErrors('email');
    }

    public function test_guru_can_only_update_the_profile_identified_by_its_own_session(): void
    {
        $guruA = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru A',
            'email' => 'guru.a@example.test',
            'password' => bcrypt('password123'),
        ]);
        $guruB = GuruBk::create([
            'nip' => '1980010100000002',
            'nama' => 'Guru B',
            'email' => 'guru.b@example.test',
            'password' => bcrypt('password123'),
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'guru', 'user_id' => $guruA->id])
            ->put(route('guru.profil.update'), [
                'nama' => 'Nama milik sesi A',
                'email' => 'guru.a@example.test',
                'guru_bk_id' => $guruB->id,
            ])->assertRedirect(route('guru.profil'));

        $this->assertSame('Nama milik sesi A', $guruA->fresh()->nama);
        $this->assertSame('Guru B', $guruB->fresh()->nama);
    }

    public function test_guru_profile_page_renders_the_shared_profile_sections(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru BK Contoh',
            'email' => 'guru@example.test',
            'password' => bcrypt('password123'),
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'guru', 'user_id' => $guru->id, 'name' => $guru->nama])
            ->get(route('guru.profil'))
            ->assertOk()
            ->assertSee('Informasi profil')
            ->assertSee('Keamanan akun')
            ->assertSee('Password saat ini')
            ->assertSee('Perbarui password')
            ->assertSee('NIP adalah identitas login dan hanya dapat diubah oleh admin.');
    }

    public function test_student_profile_still_renders_with_the_shared_components(): void
    {
        $kelas = Kelas::create(['nama' => 'XI RPL 1']);
        $siswa = Siswa::create([
            'nis' => '1234567',
            'nama' => 'Siswa Contoh',
            'kelas_id' => $kelas->id,
            'password' => bcrypt('password123'),
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'siswa', 'user_id' => $siswa->id, 'name' => $siswa->nama])
            ->get(route('siswa.profil'))
            ->assertOk()
            ->assertSee('Informasi profil')
            ->assertSee('Ubah password')
            ->assertSee('Kelas XI RPL 1')
            ->assertSee('Pilih foto');
    }

    public function test_guru_password_validation_uses_a_separate_error_bag_and_keeps_password_input_private(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru BK Contoh',
            'email' => 'guru@example.test',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->withSession(['logged_in' => true, 'role' => 'guru', 'user_id' => $guru->id, 'name' => $guru->nama])
            ->from(route('guru.profil'))
            ->post(route('guru.profil.sandi'), [
                'current_password' => 'password123',
                'password' => 'short',
                'password_confirmation' => 'short',
            ]);

        $response->assertRedirect(route('guru.profil'))
            ->assertSessionHasErrorsIn('updatePassword', ['password'])
            ->assertSessionHas('errors', fn ($errors) => !$errors->getBag('default')->any());
        $response->assertSessionHas('_old_input', function (array $oldInput): bool {
            return !array_key_exists('current_password', $oldInput)
                && !array_key_exists('password', $oldInput)
                && !array_key_exists('password_confirmation', $oldInput);
        });
        $this->assertTrue(Hash::check('password123', $guru->fresh()->password));
    }

    public function test_guru_wrong_current_password_returns_an_error_in_the_password_bag(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru BK Contoh',
            'email' => 'guru@example.test',
            'password' => bcrypt('password123'),
        ]);

        $this->withSession(['logged_in' => true, 'role' => 'guru', 'user_id' => $guru->id, 'name' => $guru->nama])
            ->from(route('guru.profil'))
            ->post(route('guru.profil.sandi'), [
                'current_password' => 'salah',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertRedirect(route('guru.profil'))
            ->assertSessionHasErrorsIn('updatePassword', ['current_password'])
            ->assertSessionHas('errors', fn ($errors) => !$errors->getBag('default')->any());
    }

    public function test_guru_can_update_password_and_remains_logged_in(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru BK Contoh',
            'email' => 'guru@example.test',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->withSession(['logged_in' => true, 'role' => 'guru', 'user_id' => $guru->id, 'name' => $guru->nama])
            ->post(route('guru.profil.sandi'), [
                'current_password' => 'password123',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ]);

        $response->assertRedirect(route('guru.profil'))
            ->assertSessionHas('success', 'Password berhasil diperbarui.')
            ->assertSessionHas('role', 'guru')
            ->assertSessionHas('user_id', $guru->id);
        $this->assertTrue(Hash::check('PasswordBaru123', $guru->fresh()->password));
    }
}
