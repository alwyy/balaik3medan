<?php

namespace Tests\Feature\Admin;

use App\Models\StrukturContentModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StrukturEditTest extends TestCase
{
    use RefreshDatabase;

    private string $tempDataFile;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->tempDataFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'struktur_test_' . uniqid('', true) . '.json';
        StrukturContentModel::setDataFile($this->tempDataFile);
    }

    protected function tearDown(): void
    {
        StrukturContentModel::setDataFile(null);
        if (file_exists($this->tempDataFile)) {
            @unlink($this->tempDataFile);
        }
        parent::tearDown();
    }

    public function test_guest_and_non_admin_cannot_access_struktur_editor(): void
    {
        $this->get(route('admin.struktur.edit'))->assertRedirect(route('admin.login'));

        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);
        $this->actingAs($editor)->get(route('admin.struktur.edit'))->assertForbidden();
    }

    public function test_admin_can_view_and_update_struktur_with_auto_rekapitulasi_and_custom_jabatan(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.struktur.edit'))
            ->assertOk()
            ->assertSee('Edit Struktur Organisasi')
            ->assertSee('Nama Jabatan — Pimpinan & Koordinator')
            ->assertSee('Nama Jabatan — Jabatan Fungsional')
            ->assertSee('Nama Jabatan — Subbagian Umum')
            ->assertSee('2 pilihan (tetap)')
            ->assertDontSee('data-add-master="gender"', false)
            ->assertDontSee('data-remove-master="gender"', false)
            ->assertSee('Rekapitulasi Otomatis');

        $payload = StrukturContentModel::defaults();
        $payload['master_options']['jabatan_fungsional'][] = 'Penguji K3 Ahli Utama';
        $payload['pimpinan']['name'] = 'dr. Budi Santoso, M.K.M';
        $payload['pimpinan']['klasifikasi'] = 'Eselon II – Kepala Balai';
        unset($payload['pimpinan']['badge'], $payload['fungsional']['leader']['badge'], $payload['umum']['leader']['badge']);
        $payload['dasar_hukum']['heading'] = 'DASAR HUKUM DIPERBARUI';

        // Ganti unit pertama list_units menjadi 2 personil dengan atribut lengkap
        $payload['fungsional']['list_units'][0]['members'] = [
            [
                'name' => 'Personil Satu',
                'klasifikasi' => 'Fungsional Penguji K3 (Madya, Muda, Pertama)',
                'golongan' => 'Golongan III (Penata Tk I, Penata, Penata Muda)',
                'pendidikan' => 'Sarjana (S1 / D4)',
                'gender' => 'Laki-laki',
            ],
            [
                'name' => 'Personil Dua',
                'klasifikasi' => 'Fungsional Penguji K3 (Madya, Muda, Pertama)',
                'golongan' => 'Golongan III (Penata Tk I, Penata, Penata Muda)',
                'pendidikan' => 'Pasca Sarjana (S2) & Profesi Dokter',
                'gender' => 'Perempuan',
            ],
        ];
        unset($payload['fungsional']['list_units'][0]['names']);

        // Tambah sub-unit jabatan baru pada list_units (tidak lagi terbatas 2)
        $payload['fungsional']['list_units'][] = [
            'title' => 'Penguji K3 Ahli Utama',
            'members' => [
                [
                    'name' => 'Dr. Ir. Pegawai Utama',
                    'klasifikasi' => 'Fungsional Penguji K3 (Madya, Muda, Pertama)',
                    'golongan' => 'Golongan IV (Pembina IV/a)',
                    'pendidikan' => 'Pasca Sarjana (S2) & Profesi Dokter',
                    'gender' => 'Laki-laki',
                ],
            ],
        ];

        $response = $this->actingAs($admin)->put(route('admin.struktur.update'), array_merge($payload, [
            'active_tab' => 'fungsional',
        ]));

        $response->assertRedirect(route('admin.struktur.edit'));
        $response->assertSessionHas('status');

        $saved = StrukturContentModel::getData();
        $this->assertContains('Penguji K3 Ahli Utama', $saved['master_options']['jabatan_fungsional']);
        $this->assertEquals('Pimpinan Balai • Eselon II', $saved['pimpinan']['badge']);
        $this->assertEquals('Koordinator Keahlian', $saved['fungsional']['leader']['badge']);
        $this->assertEquals('Manajemen Operasional • Eselon IV', $saved['umum']['leader']['badge']);

        // Hitung total otomatis: sebelumnya 43, unit[0] berubah dari 8 -> 2 (-6), tambah 1 unit baru (+1) = 38 orang
        $this->assertEquals('38 orang', $saved['rekap_tables'][0]['total_value']);
        $this->assertEquals('38 orang (100%)', $saved['rekap_tables'][3]['total_value']);

        $publicPage = $this->get(route('struktur'));
        $publicPage->assertOk();
        $publicPage->assertSee('dr. Budi Santoso, M.K.M');
        $publicPage->assertSee('Personil Satu');
        $publicPage->assertSee('Penguji K3 Ahli Utama');
        $publicPage->assertSee('Dr. Ir. Pegawai Utama');
        $publicPage->assertSee('2 Personil');
        $publicPage->assertSee('DASAR HUKUM DIPERBARUI');
        $publicPage->assertSee('38 orang');
    }

    public function test_admin_can_reset_struktur_to_defaults_with_consistent_rekap(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $modified = StrukturContentModel::defaults();
        $modified['pimpinan']['name'] = 'Nama Sementara';
        StrukturContentModel::saveData($modified);

        $this->actingAs($admin)
            ->post(route('admin.struktur.reset'))
            ->assertRedirect(route('admin.struktur.edit'));

        $defaults = StrukturContentModel::getData();
        $this->assertEquals('dr. Santi Yuliandri, M.Kes', $defaults['pimpinan']['name']);
        $this->assertEquals('43 orang', $defaults['rekap_tables'][0]['total_value']);
        $this->assertEquals('43 orang', $defaults['rekap_tables'][1]['total_value']);
        $this->assertEquals('43 orang', $defaults['rekap_tables'][2]['total_value']);
        $this->assertEquals('43 orang (100%)', $defaults['rekap_tables'][3]['total_value']);
        $this->assertEquals('23 orang (53.5%)', $defaults['rekap_tables'][3]['rows'][0]['value']);
        $this->assertEquals('20 orang (46.5%)', $defaults['rekap_tables'][3]['rows'][1]['value']);
    }

    public function test_gender_options_are_fixed_at_two_and_only_editable(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $payload = StrukturContentModel::defaults();
        $payload['master_options']['gender'] = ['Pria', 'Wanita'];

        $this->actingAs($admin)
            ->put(route('admin.struktur.update'), $payload)
            ->assertRedirect(route('admin.struktur.edit'));

        $saved = StrukturContentModel::getData();
        $this->assertSame(['Pria', 'Wanita'], $saved['master_options']['gender']);

        // Jika mencoba menghapus menjadi 1 item, sistem tetap menjaga 2 pilihan
        $payload['master_options']['gender'] = ['Pria'];
        $this->actingAs($admin)
            ->put(route('admin.struktur.update'), $payload)
            ->assertRedirect(route('admin.struktur.edit'));

        $savedAfter = StrukturContentModel::getData();
        $this->assertCount(2, $savedAfter['master_options']['gender']);

        // Jika mencoba menambah lebih dari 2 item, validasi menolak
        $payload['master_options']['gender'] = ['Pria', 'Wanita', 'Lainnya'];
        $this->actingAs($admin)
            ->put(route('admin.struktur.update'), $payload)
            ->assertSessionHasErrors('master_options.gender');
    }
}
