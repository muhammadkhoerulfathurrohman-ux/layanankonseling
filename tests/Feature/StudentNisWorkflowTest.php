<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentNisWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_edit_student_using_only_nis_then_student_can_log_in(): void
    {
        // Simulasikan database lama yang masih memiliki kolom legacy wajib.
        Schema::table('siswa', function (Blueprint $table): void {
            $table->string('nisn')->unique();
        });

        $kelas = Kelas::create(['nama' => 'X QA']);
        $this->withSession(['logged_in' => true, 'role' => 'admin']);

        $this->get(route('admin.siswa.create'))->assertOk();
        $this->post(route('admin.siswa.store'), [
            'nis' => '1234567',
            'nama' => 'Siswa NIS QA',
            'kelas_id' => $kelas->id,
        ])->assertRedirect(route('admin.siswa.index'));

        $siswa = Siswa::where('nis', '1234567')->firstOrFail();
        $this->assertStringStartsWith('LEGACY-', (string) $siswa->getAttribute('nisn'));
        $this->assertTrue(Hash::check('siswa123', $siswa->password));
        $this->assertDatabaseCount('siswa', 1);
        $this->get(route('admin.siswa.edit', $siswa))->assertOk();

        $this->put(route('admin.siswa.update', $siswa), [
            'nis' => '7654321',
            'nama' => 'Siswa NIS QA Diperbarui',
            'kelas_id' => $kelas->id,
        ])->assertRedirect(route('admin.siswa.index'));

        $siswa->refresh();
        $this->assertSame('7654321', $siswa->nis);
        $this->assertSame('Siswa NIS QA Diperbarui', $siswa->nama);
        $this->assertTrue(Hash::check('siswa123', $siswa->password));
        $this->assertDatabaseCount('siswa', 1);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.process'), [
            'username' => '7654321',
            'password' => 'siswa123',
        ])->assertRedirect(route('siswa.dashboard'));

        foreach ([
            'siswa.dashboard', 'siswa.jadwal', 'siswa.status',
            'siswa.riwayat', 'siswa.profil', 'siswa.form.index',
        ] as $page) {
            $this->get(route($page))->assertOk();
        }
    }

    public function test_admin_student_forms_reject_non_numeric_nis_and_names_with_digits_on_create_and_edit(): void
    {
        $kelas = Kelas::create(['nama' => 'X QA']);
        $siswa = Siswa::create([
            'nis' => '1234567',
            'nama' => 'Muhammad Khoerul Fathurrohman',
            'kelas_id' => $kelas->id,
            'password' => Hash::make('siswa123'),
        ]);
        $this->withSession(['logged_in' => true, 'role' => 'admin']);

        $invalidData = [
            'nis' => 'ABC123',
            'nama' => 'Muhammad123',
            'kelas_id' => $kelas->id,
        ];

        $this->post(route('admin.siswa.store'), $invalidData)
            ->assertSessionHasErrors([
                'nis' => 'NIS hanya boleh berisi angka.',
                'nama' => 'Nama hanya boleh berisi huruf dan spasi.',
            ]);

        $this->put(route('admin.siswa.update', $siswa), $invalidData)
            ->assertSessionHasErrors([
                'nis' => 'NIS hanya boleh berisi angka.',
                'nama' => 'Nama hanya boleh berisi huruf dan spasi.',
            ]);

        $this->assertDatabaseCount('siswa', 1);
        $this->assertSame('1234567', $siswa->fresh()->nis);
        $this->assertSame('Muhammad Khoerul Fathurrohman', $siswa->fresh()->nama);
    }
}
