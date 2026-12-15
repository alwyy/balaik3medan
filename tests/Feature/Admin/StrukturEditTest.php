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
            ->assertSee('Pilihan Klasifikasi Jabatan')
            ->assertDontSee('Pilihan Golongan / Pangkat')
            ->assertDontSee('Pilihan Tingkat Pendidikan')
            ->assertDontSee('Pilihan Gender')
            ->assertSee('Rekapitulasi Otomatis');

        $payload = StrukturContentModel::defaults();
        $payload['master_options']['jabatan_fungsional'][] = 'Penguji K3 Ahli Utama';
        $payload['pimpinan']['name'] = 'dr. Budi Santoso, M.K.M';
        $payload['pimpinan']['klasifikasi'] = 'Eselon II – Kepala Balai';
        unset($payload['pimpinan']['badge'], $payload['fungsional']['leader']['badge'], $payload['umum']['leader']['badge']);
        $payload['dasar_hukum']['heading'] = 'DASAR HUKUM DIPERBARUI';

        // Ganti unit pertama list_units menjadi 2 personil dengan atribut klasifikasi
        $payload['fungsional']['list_units'][0]['members'] = [
            [
                'name' => 'Personil Satu',
                'klasifikasi' => 'Fungsional Penguji K3 (Madya, Muda, Pertama)',
            ],
            [
                'name' => 'Personil Dua',
                'klasifikasi' => 'Fungsional Penguji K3 (Madya, Muda, Pertama)',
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
        $this->assertCount(1, $saved['rekap_tables']);
        $this->assertEquals('38 orang', $saved['rekap_tables'][0]['total_value']);

        $publicPage = $this->get(route('struktur'));
        $publicPage->assertOk();
        $publicPage->assertSee('dr. Budi Santoso, M.K.M');
        $publicPage->assertSee('Personil Satu');
        $publicPage->assertSee('Penguji K3 Ahli Utama');
        $publicPage->assertSee('Dr. Ir. Pegawai Utama');
        $publicPage->assertSee('2 Personil');
        $publicPage->assertSee('DASAR HUKUM DIPERBARUI');
        $publicPage->assertSee('Menurut Jenjang Jabatan');
        $publicPage->assertSee('38 orang');
        $publicPage->assertDontSee('Menurut Golongan / Pangkat');
        $publicPage->assertDontSee('Menurut Tingkat Pendidikan');
        $publicPage->assertDontSee('Komposisi Gender');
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
        $this->assertEquals('dr. Santi Yuliandari, M.Kes.', $defaults['pimpinan']['name']);
        $this->assertCount(1, $defaults['rekap_tables']);
        $this->assertEquals('41 orang', $defaults['rekap_tables'][0]['total_value']);
    }

    public function test_legacy_golongan_pendidikan_and_gender_attributes_are_stripped(): void
    {
        $legacy = StrukturContentModel::defaults();
        $legacy['master_options']['golongan'] = ['Golongan III'];
        $legacy['master_options']['pendidikan'] = ['Sarjana (S1 / D4)'];
        $legacy['master_options']['gender'] = ['Laki-laki', 'Perempuan'];
        $legacy['pimpinan']['golongan'] = 'Golongan IV';
        $legacy['pimpinan']['pendidikan'] = 'S2';
        $legacy['pimpinan']['gender'] = 'Perempuan';
        $legacy['fungsional']['list_units'][0]['members'][0]['golongan'] = 'Golongan III';
        $legacy['fungsional']['list_units'][0]['members'][0]['pendidikan'] = 'S2';
        $legacy['fungsional']['list_units'][0]['members'][0]['gender'] = 'Perempuan';
        $legacy['rekap_tables'][] = [
            'title' => 'Menurut Golongan / Pangkat',
            'col_label' => 'Pangkat / Golongan',
            'col_value' => 'Jumlah',
            'rows' => [],
            'total_label' => 'Total',
            'total_value' => '43 orang',
        ];

        $normalized = StrukturContentModel::normalizeStructure($legacy);

        $this->assertArrayNotHasKey('golongan', $normalized['master_options']);
        $this->assertArrayNotHasKey('pendidikan', $normalized['master_options']);
        $this->assertArrayNotHasKey('gender', $normalized['master_options']);
        $this->assertArrayNotHasKey('golongan', $normalized['pimpinan']);
        $this->assertArrayNotHasKey('pendidikan', $normalized['pimpinan']);
        $this->assertArrayNotHasKey('gender', $normalized['pimpinan']);
        $this->assertArrayNotHasKey('golongan', $normalized['fungsional']['list_units'][0]['members'][0]);
        $this->assertArrayNotHasKey('pendidikan', $normalized['fungsional']['list_units'][0]['members'][0]);
        $this->assertArrayNotHasKey('gender', $normalized['fungsional']['list_units'][0]['members'][0]);
        $this->assertCount(1, $normalized['rekap_tables']);
    }
}
