<?php

namespace Tests\Feature;

use App\Models\GuruBk;
use App\Models\JadwalLayanan;
use App\Models\Jurnal;
use App\Models\Kelas;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruJurnalPerencanaanTest extends TestCase
{
    use RefreshDatabase;

    private function guruDenganRencana(string $suffix = '1', string $status = 'terjadwal'): array
    {
        $guru = GuruBk::create([
            'nip' => '19800101000000'.$suffix,
            'nama' => 'Guru '.$suffix,
            'email' => 'guru'.$suffix.'@example.test',
            'password' => bcrypt('password123'),
        ]);
        $kelas = Kelas::create(['nama' => 'X RPL '.$suffix]);
        $guru->kelas()->attach($kelas->id);
        $siswa = Siswa::create([
            'nis' => '100'.$suffix,
            'nama' => 'Siswa '.$suffix,
            'kelas_id' => $kelas->id,
            'password' => bcrypt('password123'),
        ]);
        $jadwal = JadwalLayanan::create([
            'siswa_id' => $siswa->id,
            'guru_bk_id' => $guru->id,
            'tanggal' => now()->toDateString(),
            'hari' => 'Jumat',
            'jam' => '09:00',
            'jenis_layanan' => 'Konseling Individu',
            'tempat' => 'Ruang BK',
            'status' => $status,
            'keterangan' => 'Catatan rencana pengujian',
        ]);

        return compact('guru', 'kelas', 'siswa', 'jadwal');
    }

    private function masukSebagai(GuruBk $guru): self
    {
        return $this->withSession([
            'logged_in' => true,
            'role' => 'guru',
            'user_id' => $guru->id,
            'name' => $guru->nama,
        ]);
    }

    public function test_riwayat_hanya_menampilkan_rencana_guru_login_dan_prefill_tersedia(): void
    {
        $milikSaya = $this->guruDenganRencana('1');
        $milikGuruLain = $this->guruDenganRencana('2');

        $response = $this->masukSebagai($milikSaya['guru'])->get(route('guru.dashboard', ['tab' => 'jurnal']));
        $response->assertOk()->assertSee('Siswa 1')->assertDontSee('Siswa 2');

        $response = $this->get(route('guru.jurnal.create', $milikSaya['jadwal']->id));
        $response->assertRedirectContains('jadwal_id='.$milikSaya['jadwal']->id);
        $this->get(route('guru.dashboard', ['tab' => 'jurnal', 'jadwal_id' => $milikSaya['jadwal']->id]))
            ->assertOk()->assertSee('Catatan rencana pengujian')->assertSee('value="'.$milikSaya['siswa']->id.'"', false)
            ->assertSee('role="dialog"', false)->assertSee('aria-modal="true"', false);

        $this->get(route('guru.jurnal.create', $milikGuruLain['jadwal']->id))->assertForbidden();
    }

    public function test_create_mode_still_creates_a_new_planning_record(): void
    {
        $data = $this->guruDenganRencana('9');
        $this->masukSebagai($data['guru'])->get(route('guru.perencanaan'))
            ->assertOk()->assertSee('Buat Rencana Layanan Responsif')->assertSee('Simpan Perencanaan');

        $this->post(route('guru.perencanaan.store'), [
            'siswa_id' => $data['siswa']->id,
            'jenis_layanan' => 'Konseling Individu',
            'tanggal' => '2026-11-30',
            'jam' => '10:00',
            'jam_selesai' => '10:45',
            'tempat' => 'Ruang BK 2',
            'status' => 'terjadwal',
            'catatan' => 'Perencanaan baru',
        ])->assertRedirect(route('guru.perencanaan'));

        $this->assertSame(2, JadwalLayanan::where('siswa_id', $data['siswa']->id)->count());
        $baru = JadwalLayanan::where('siswa_id', $data['siswa']->id)->where('jam', '10:00')->firstOrFail();
        $this->assertNull($baru->revisi_dari_id);
        $this->assertSame('10:45', substr($baru->jam_selesai, 0, 5));
        $this->assertSame('Perencanaan baru', $baru->keterangan);
    }

    public function test_guru_can_delete_owned_planning_without_journal_or_revision(): void
    {
        $data = $this->guruDenganRencana('10');

        $this->masukSebagai($data['guru'])->get(route('guru.perencanaan'))
            ->assertOk()
            ->assertSee('Hapus')
            ->assertSee(route('guru.perencanaan.destroy', $data['jadwal']->id))
            ->assertSee('Apakah kamu yakin ingin menghapus perencanaan ini beserta jurnal yang terhubung?')
            ->assertSee('Batal')->assertSee('Ya, Hapus')
            ->assertSee('data-confirm-delete', false)
            ->assertSee('<button type="button" id="batalHapusPerencanaan"', false)
            ->assertSee("batalHapusPerencanaan.addEventListener('click', tutupModalHapusPerencanaan)", false)
            ->assertSee("konfirmasiHapusPerencanaan.addEventListener('click', () => formPerencanaanYangDihapus?.submit())", false);

        $this->masukSebagai($data['guru'])->delete(route('guru.perencanaan.destroy', $data['jadwal']->id))
            ->assertRedirect(route('guru.perencanaan'))->assertSessionHas('success');

        $this->assertDatabaseMissing('jadwal_layanan', ['id' => $data['jadwal']->id]);
    }

    public function test_deleting_one_revision_version_only_deletes_its_own_journal_and_respects_ownership(): void
    {
        $owner = $this->guruDenganRencana('11');
        $other = $this->guruDenganRencana('12');
        $this->masukSebagai($owner['guru'])->delete(route('guru.perencanaan.destroy', $other['jadwal']->id))
            ->assertNotFound();

        $revisi = $owner['jadwal']->replicate();
        $revisi->tanggal = now()->addDay()->toDateString();
        $revisi->revisi_dari_id = $owner['jadwal']->id;
        $revisi->tanggal_awal = $owner['jadwal']->tanggal;
        $revisi->save();

        $jurnalAsli = Jurnal::create([
            'guru_bk_id' => $owner['guru']->id, 'siswa_id' => $owner['siswa']->id,
            'jadwal_id' => $owner['jadwal']->id, 'tanggal' => now()->toDateString(),
            'jenis_layanan' => 'Konseling Individu', 'permasalahan' => 'Jurnal asli', 'kegiatan' => 'Isi asli',
        ]);
        $jurnalRevisi = Jurnal::create([
            'guru_bk_id' => $owner['guru']->id, 'siswa_id' => $owner['siswa']->id,
            'jadwal_id' => $revisi->id, 'tanggal' => now()->toDateString(),
            'jenis_layanan' => 'Konseling Individu', 'permasalahan' => 'Jurnal revisi', 'kegiatan' => 'Isi revisi',
        ]);
        $jurnalGuruLain = Jurnal::create([
            'guru_bk_id' => $other['guru']->id, 'siswa_id' => $other['siswa']->id,
            'jadwal_id' => $other['jadwal']->id, 'tanggal' => now()->toDateString(),
            'jenis_layanan' => 'Konseling Individu', 'permasalahan' => 'Jurnal guru lain', 'kegiatan' => 'Isi guru lain',
        ]);

        $hapusRevisiResponse = $this->masukSebagai($owner['guru'])->delete(route('guru.perencanaan.destroy', $revisi->id));
        $hapusRevisiResponse->assertRedirect(route('guru.perencanaan'))->assertSessionHas('success');
        $this->assertDatabaseHas('jadwal_layanan', ['id' => $owner['jadwal']->id]);
        $this->assertDatabaseHas('jurnals', ['id' => $jurnalAsli->id, 'jadwal_id' => $owner['jadwal']->id]);
        $this->assertDatabaseMissing('jadwal_layanan', ['id' => $revisi->id]);
        $this->assertDatabaseMissing('jurnals', ['id' => $jurnalRevisi->id]);

        $hapusAsliResponse = $this->masukSebagai($owner['guru'])->delete(route('guru.perencanaan.destroy', $owner['jadwal']->id));
        $hapusAsliResponse->assertRedirect(route('guru.perencanaan'))->assertSessionHas('success');
        $this->assertDatabaseMissing('jadwal_layanan', ['id' => $owner['jadwal']->id]);
        $this->assertDatabaseMissing('jurnals', ['id' => $jurnalAsli->id]);
        $this->assertDatabaseHas('jadwal_layanan', ['id' => $other['jadwal']->id]);
        $this->assertDatabaseHas('jurnals', ['id' => $jurnalGuruLain->id, 'jadwal_id' => $other['jadwal']->id]);
    }

    public function test_simpan_dari_rencana_menghubungkan_jurnal_menuntaskan_rencana_dan_mencegah_duplikat(): void
    {
        $data = $this->guruDenganRencana('3');
        $this->masukSebagai($data['guru'])->post(route('guru.jurnal.store'), [
            'jadwal_id' => $data['jadwal']->id,
            'siswa_id' => $data['siswa']->id,
            'tanggal' => now()->toDateString(),
            'jam' => '09:30',
            'tempat' => 'Ruang Konseling',
            'jenis_layanan' => 'Konseling Individu',
            'permasalahan' => 'Kesulitan beradaptasi',
            'kegiatan' => 'Diskusi dan konseling individu',
        ])->assertRedirectContains(route('guru.dashboard', ['tab' => 'jurnal']).'#riwayatRencana');

        $jurnal = Jurnal::where('jadwal_id', $data['jadwal']->id)->firstOrFail();
        $this->assertSame($data['guru']->id, $jurnal->guru_bk_id);
        $this->assertSame('09:30', $jurnal->jam);
        $this->assertSame('Ruang Konseling', $jurnal->tempat);
        $this->assertSame('selesai', $data['jadwal']->fresh()->status);
        $this->get(route('guru.dashboard', ['tab' => 'jurnal', 'status_jurnal' => 'semua']))
            ->assertOk()->assertSee('Sudah Terisi')->assertSee('Belum diisi')->assertSee('(0)');

        $this->masukSebagai($data['guru'])->post(route('guru.jurnal.store'), [
            'jadwal_id' => $data['jadwal']->id,
            'siswa_id' => $data['siswa']->id,
            'tanggal' => now()->toDateString(),
            'jenis_layanan' => 'Konseling Individu',
            'permasalahan' => 'Uraian ulang',
            'kegiatan' => 'Kegiatan ulang',
        ])->assertRedirectContains('#jurnal-'.$jurnal->id);

        $this->assertSame(1, Jurnal::where('jadwal_id', $data['jadwal']->id)->count());
    }

    public function test_rencana_dibatalkan_tidak_dapat_diisi_jurnal(): void
    {
        $data = $this->guruDenganRencana('4', 'dibatalkan');
        $this->masukSebagai($data['guru'])->get(route('guru.jurnal.create', $data['jadwal']->id))
            ->assertRedirect(route('guru.dashboard', ['tab' => 'jurnal']))
            ->assertSessionHas('error');
    }

    public function test_rencana_kedaluwarsa_ditolak_backend(): void
    {
        $data = $this->guruDenganRencana('6');
        $data['jadwal']->update(['tanggal' => now()->subDay()->toDateString()]);

        $this->masukSebagai($data['guru'])->post(route('guru.jurnal.store'), [
            'jadwal_id' => $data['jadwal']->id,
            'siswa_id' => $data['siswa']->id,
            'tanggal' => now()->toDateString(),
            'jenis_layanan' => 'Konseling Individu',
            'permasalahan' => 'Masalah yang perlu ditangani',
            'kegiatan' => 'Diskusi dan konseling individu',
        ])->assertSessionHasErrors('jadwal_id');

        $this->assertSame(0, Jurnal::where('jadwal_id', $data['jadwal']->id)->count());
    }

    public function test_jurnal_tanpa_perencanaan_ditolak_dan_jurnal_terhubung_ke_rencananya(): void
    {
        $data = $this->guruDenganRencana('7');

        $this->masukSebagai($data['guru'])->post(route('guru.jurnal.store'), [
            'siswa_id' => $data['siswa']->id,
            'tanggal' => now()->toDateString(),
            'jenis_layanan' => 'Konseling Individu',
            'permasalahan' => 'Masalah yang perlu ditangani',
            'kegiatan' => 'Diskusi dan konseling individu',
        ])->assertSessionHasErrors('jadwal_id');

        $this->masukSebagai($data['guru'])->post(route('guru.jurnal.store'), [
            'jadwal_id' => $data['jadwal']->id,
            'siswa_id' => $data['siswa']->id,
            'tanggal' => now()->toDateString(),
            'jenis_layanan' => 'Konseling Individu',
            'permasalahan' => 'Masalah yang perlu ditangani',
            'kegiatan' => 'Diskusi dan konseling individu',
        ]);

        $jurnal = Jurnal::where('jadwal_id', $data['jadwal']->id)->firstOrFail();
        $this->assertSame($data['jadwal']->id, $jurnal->jadwal_id);
    }

    public function test_koreksi_tanggal_membuat_catatan_revisi_tanpa_mengubah_rencana_awal(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-06 09:00:00', 'Asia/Jakarta'));
        try {
            $data = $this->guruDenganRencana('8');
            $asli = $data['jadwal'];
            $asli->update(['tanggal' => '2026-11-30', 'hari' => 'Senin']);

            $this->masukSebagai($data['guru'])->post(route('guru.jurnal.store'), [
                'jadwal_id' => $asli->id,
                'siswa_id' => $data['siswa']->id,
                'tanggal' => '2026-11-06',
                'jenis_layanan' => 'Konseling Individu',
                'permasalahan' => 'Masalah yang perlu ditangani',
                'kegiatan' => 'Diskusi dan konseling individu',
            ])->assertSessionHasErrors('jadwal_id');
            $this->assertSame(0, Jurnal::where('jadwal_id', $asli->id)->count());

            $this->masukSebagai($data['guru'])->get(route('guru.jurnal.create', $asli->id))
                ->assertRedirect(route('guru.perencanaan.edit-tanggal', $asli->id))
                ->assertSessionHasErrors('tanggal');

            $this->get(route('guru.perencanaan.edit-tanggal', $asli->id))
                ->assertRedirect(route('guru.perencanaan', ['edit' => $asli->id]));

            $formEdit = $this->get(route('guru.perencanaan', ['edit' => $asli->id]));
            $formEdit->assertOk()
                ->assertSee('Edit Perencanaan Layanan Responsif')
                ->assertSee('Simpan Perubahan')
                ->assertSee('value="2026-11-30"', false)
                ->assertSee('value="09:00"', false)
                ->assertSee('Catatan rencana pengujian')
                ->assertSee('value="'.$data['siswa']->id.'"', false);
            $this->assertSame($asli->id, $formEdit->viewData('editingJadwal')->id);

            $this->put(route('guru.perencanaan.update', $asli->id), [
                'siswa_id' => $data['siswa']->id,
                'jenis_layanan' => 'Konseling Individu',
                'tanggal' => '2026-11-30',
                'jam' => '09:00',
                'tempat' => 'Ruang BK',
                'status' => 'terjadwal',
                'catatan' => 'Catatan rencana pengujian',
            ])->assertRedirect(route('guru.perencanaan'))->assertSessionHas('info');
            $this->assertSame(1, JadwalLayanan::where('siswa_id', $data['siswa']->id)->count());

            $this->put(route('guru.perencanaan.update', $asli->id), [
                'siswa_id' => $data['siswa']->id,
                'jenis_layanan' => 'Konseling Individu',
                'tanggal' => '2026-11-06',
                'jam' => '09:00',
                'jam_selesai' => '10:00',
                'tempat' => 'Ruang BK',
                'status' => 'terjadwal',
                'catatan' => 'Catatan rencana pengujian',
            ])
                ->assertRedirect(route('guru.perencanaan'))
                ->assertSessionHas('success');

            $revisi = JadwalLayanan::where('revisi_dari_id', $asli->id)->firstOrFail();
            $this->assertSame('2026-11-30', $asli->fresh()->tanggal->toDateString());
            $this->assertSame('2026-11-30', $revisi->tanggal_awal->toDateString());
            $this->assertSame('2026-11-06', $revisi->tanggal->toDateString());
            $this->assertSame('09:00', substr($revisi->jam, 0, 5));
            $this->assertSame('10:00', substr($revisi->jam_selesai, 0, 5));
            $this->assertSame('Konseling Individu', $revisi->jenis_layanan);
            $this->assertSame('Ruang BK', $revisi->tempat);
            $this->assertSame('Catatan rencana pengujian', $revisi->keterangan);
            $this->assertSame(2, JadwalLayanan::where('siswa_id', $data['siswa']->id)->count());

            $this->post(route('guru.jurnal.store'), [
                'jadwal_id' => $revisi->id,
                'siswa_id' => $data['siswa']->id,
                'tanggal' => '2026-11-06',
                'jenis_layanan' => 'Konseling Individu',
                'permasalahan' => 'Masalah yang perlu ditangani',
                'kegiatan' => 'Diskusi dan konseling individu',
            ])->assertRedirectContains('#riwayatRencana');

            $jurnal = Jurnal::where('jadwal_id', $revisi->id)->firstOrFail();
            $this->assertNull($asli->fresh()->jurnal);
            $this->assertSame($revisi->id, $jurnal->jadwal_id);
            $this->assertSame(1, Jurnal::where('jadwal_id', $revisi->id)->count());

            $riwayat = $this->get(route('guru.dashboard', ['tab' => 'jurnal', 'status_jurnal' => 'semua']));
            $riwayat->assertOk()
                ->assertSee('30')
                ->assertSee('06')
                ->assertSee('Perencanaan Asli')
                ->assertSee('Perencanaan Revisi')
                ->assertSee('Digantikan oleh Perencanaan Revisi')
                ->assertSee('Sudah Terisi');
            $catatan = $riwayat->viewData('riwayatPerencanaan')->getCollection();
            $this->assertCount(2, $catatan);
            $tersimpan = $riwayat->viewData('catatanTersimpan');
            $this->assertSame(2, $tersimpan->total());
            $this->assertCount(2, $tersimpan->getCollection());
            $catatanAsli = $catatan->firstWhere('id', $asli->id);
            $catatanRevisi = $catatan->firstWhere('id', $revisi->id);
            $this->assertNotNull($catatanAsli);
            $this->assertNotNull($catatanRevisi);
            $this->assertNull($catatanAsli->jurnal);
            $this->assertSame($jurnal->id, $catatanRevisi->jurnal->id);

            $belumDiisi = $this->get(route('guru.dashboard', ['tab' => 'jurnal', 'status_jurnal' => 'belum']));
            $belumDiisi->assertOk();
            $this->assertSame(0, $belumDiisi->viewData('riwayatPerencanaan')->total());
            $this->assertSame(0, $belumDiisi->viewData('jumlahRencana')->belum);

            $this->put(route('guru.perencanaan.update', $revisi->id), [
                'siswa_id' => $data['siswa']->id,
                'jenis_layanan' => 'Konseling Individu',
                'tanggal' => '2026-11-07',
                'jam' => '09:00',
                'tempat' => 'Ruang BK',
                'status' => 'terjadwal',
            ])->assertSessionHasErrors('perencanaan');
            $this->assertSame(2, JadwalLayanan::where('siswa_id', $data['siswa']->id)->count());

            $this->put(route('guru.perencanaan.revisi-tanggal', $revisi->id), ['tanggal' => '2026-11-07'])
                ->assertSessionHasErrors('tanggal');
            $this->assertSame(2, JadwalLayanan::where('siswa_id', $data['siswa']->id)->count());

            Carbon::setTestNow(Carbon::parse('2026-11-30 09:00:00', 'Asia/Jakarta'));
            $this->get(route('guru.jurnal.create', $asli->id))
                ->assertRedirectContains('jadwal_id='.$asli->id);
            $this->post(route('guru.jurnal.store'), [
                'jadwal_id' => $asli->id,
                'siswa_id' => $data['siswa']->id,
                'tanggal' => '2026-11-30',
                'jenis_layanan' => 'Konseling Individu',
                'permasalahan' => 'Jurnal asli ditulis terpisah',
                'kegiatan' => 'Kegiatan pada perencanaan asli',
            ]);
            $jurnalAsli = Jurnal::where('jadwal_id', $asli->id)->firstOrFail();
            $this->assertSame('2026-11-30', $jurnalAsli->tanggal->toDateString());
            $this->assertSame('2026-11-06', $jurnal->fresh()->tanggal->toDateString());
            $this->assertSame(1, Jurnal::where('jadwal_id', $asli->id)->count());
            $this->assertSame(1, Jurnal::where('jadwal_id', $revisi->id)->count());
            $this->assertNotSame($jurnalAsli->id, $jurnal->id);

            $catatanAkhir = $this->get(route('guru.dashboard', ['tab' => 'jurnal', 'status_jurnal' => 'semua']));
            $catatanAkhir->assertOk()
                ->assertSee('Perencanaan Asli · Jurnal Sudah Terisi')
                ->assertSee('Perencanaan Revisi · Jurnal Sudah Terisi')
                ->assertSee('Jurnal asli ditulis terpisah')
                ->assertSee('Masalah yang perlu ditangani');
            $this->assertSame(2, $catatanAkhir->viewData('catatanTersimpan')->total());
            $this->assertSame(2, Jurnal::whereIn('jadwal_id', [$asli->id, $revisi->id])->count());
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_gagal_validasi_membuka_kembali_drawer_dengan_input_lama(): void
    {
        $data = $this->guruDenganRencana('5');
        $url = route('guru.dashboard', ['tab' => 'jurnal', 'jadwal_id' => $data['jadwal']->id]);
        $this->from($url)->masukSebagai($data['guru'])->post(route('guru.jurnal.store'), [
            'form_context' => 'create',
            'jadwal_id' => $data['jadwal']->id,
            'siswa_id' => $data['siswa']->id,
            'jenis_layanan' => 'Konseling Individu',
            'tanggal' => now()->toDateString(),
            'permasalahan' => 'Isi lama permasalahan',
            'kegiatan' => 'x',
        ])->assertRedirect($url)->assertSessionHasErrors('kegiatan');

        $this->get($url)->assertOk()->assertSee('role="dialog"', false)
            ->assertSee('Catatan rencana pengujian')->assertSee('Isi lama permasalahan');
    }

    public function test_riwayat_dan_daftar_jurnal_memakai_pagination_terpisah_dan_filter_server(): void
    {
        $guru = GuruBk::create([
            'nip' => '1980010100000099', 'nama' => 'Guru Paging',
            'email' => 'paging@example.test', 'password' => bcrypt('password123'),
        ]);
        $kelas = Kelas::create(['nama' => 'XI RPL']);
        $guru->kelas()->attach($kelas->id);

        for ($index = 1; $index <= 30; $index++) {
            $siswa = Siswa::create([
                'nis' => '20'.str_pad((string) $index, 3, '0', STR_PAD_LEFT),
                'nama' => 'Siswa Paging '.$index,
                'kelas_id' => $kelas->id,
                'password' => bcrypt('password123'),
            ]);
            $jadwal = JadwalLayanan::create([
                'siswa_id' => $siswa->id,
                'guru_bk_id' => $guru->id,
                'tanggal' => now()->subDays($index)->toDateString(),
                'hari' => 'Senin', 'jam' => '09:51',
                'jenis_layanan' => 'Konseling Individu', 'tempat' => 'Ruang BK',
                'status' => $index === 30 ? 'dibatalkan' : 'terjadwal',
            ]);
            if ($index <= 12) {
                Jurnal::create([
                    'guru_bk_id' => $guru->id, 'siswa_id' => $siswa->id, 'jadwal_id' => $jadwal->id,
                    'tanggal' => now()->subDays($index)->toDateString(), 'jenis_layanan' => 'Konseling Individu',
                    'permasalahan' => 'Permasalahan siswa', 'kegiatan' => 'Kegiatan konseling',
                ]);
            }
        }

        $this->masukSebagai($guru);
        $response = $this->get(route('guru.dashboard', [
            'tab' => 'jurnal', 'status_jurnal' => 'semua', 'q' => 'Ruang BK', 'riwayat_page' => 2,
        ]));
        $response->assertOk();
        $response->assertSee('Okt');
        $this->assertSame(8, $response->viewData('riwayatPerencanaan')->count());
        $this->assertSame(30, $response->viewData('riwayatPerencanaan')->total());
        $this->assertSame(10, $response->viewData('jurnalRecords')->perPage());
        $this->assertSame(12, $response->viewData('jumlahRencana')->sudah);
        $this->assertSame(18, $response->viewData('jumlahRencana')->belum);
        $this->assertSame(17, $response->viewData('jumlahRencana')->terlambat);
        $this->assertStringContainsString('status_jurnal=semua', $response->getContent());
        $this->assertStringContainsString('q=Ruang', $response->getContent());
        $this->assertStringContainsString('riwayat_page=3', $response->getContent());
        $this->assertStringContainsString('jurnal_page=2', $response->getContent());

        $search = $this->get(route('guru.dashboard', ['tab' => 'jurnal', 'status_jurnal' => 'semua', 'q' => 'Siswa Paging 25']));
        $search->assertOk()->assertSee('Siswa Paging 25')->assertDontSee('Siswa Paging 2 <');
        $this->assertSame(1, $search->viewData('riwayatPerencanaan')->total());

        $defaultTab = $this->get(route('guru.dashboard', ['tab' => 'jurnal']));
        $items = $defaultTab->viewData('riwayatPerencanaan')->items();
        $this->assertCount(8, $items);
        $this->assertSame(now()->subDays(30)->toDateString(), $items[0]->tanggal->toDateString());
    }
}
