<?php

namespace Tests\Feature;

use App\Models\GuruBk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GuruBkCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_guru_bk_credentials_consistently_with_the_forms(): void
    {
        $this->withSession(['logged_in' => true, 'role' => 'admin']);

        $this->post(route('admin.gurubk.store'), [
            'nip' => '1980010100000001',
            'nama' => 'Guru QA',
            'email' => 'guru@example.test',
        ])->assertRedirect(route('admin.gurubk.index'));

        $guru = GuruBk::where('nip', '1980010100000001')->firstOrFail();
        $this->assertTrue(Hash::check('gurubk123', $guru->password));

        $this->put(route('admin.gurubk.update', $guru), [
            'nip' => '1980010100000002',
            'nama' => 'Guru QA diperbarui',
            'email' => 'guru@example.test',
        ])->assertRedirect(route('admin.gurubk.index'));

        $guru->refresh();
        $this->assertTrue(Hash::check('gurubk123', $guru->password));

        $this->post(route('login.process'), [
            'username' => $guru->nip,
            'password' => 'gurubk123',
        ])->assertRedirect(route('guru.dashboard'));
        $this->get(route('guru.dashboard'))->assertOk();
    }

    public function test_guru_bk_email_is_required_and_unique(): void
    {
        $this->withSession(['logged_in' => true, 'role' => 'admin']);
        GuruBk::create([
            'nip' => '1980010100000001',
            'nama' => 'Guru QA',
            'email' => 'guru@example.test',
            'password' => bcrypt('password123'),
        ]);

        $this->from(route('admin.gurubk.create'))
            ->post(route('admin.gurubk.store'), [
                'nip' => '1980010100000002',
                'nama' => 'Guru Tanpa Email',
            ])
            ->assertRedirect(route('admin.gurubk.create'))
            ->assertSessionHasErrors('email');

        $this->from(route('admin.gurubk.create'))
            ->post(route('admin.gurubk.store'), [
                'nip' => '1980010100000002',
                'nama' => 'Guru Email Duplikat',
                'email' => 'guru@example.test',
            ])
            ->assertRedirect(route('admin.gurubk.create'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('guru_bk', 1);
    }
}
