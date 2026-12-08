<?php

namespace Tests\Feature\Admin;

use App\Models\TugasFungsiContentModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TugasFungsiEditTest extends TestCase
{
    use RefreshDatabase;

    private string $tempDataFile;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->tempDataFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'tf_test_' . uniqid('', true) . '.json';
        TugasFungsiContentModel::setDataFile($this->tempDataFile);
    }

    protected function tearDown(): void
    {
        TugasFungsiContentModel::setDataFile(null);
        if (file_exists($this->tempDataFile)) {
            @unlink($this->tempDataFile);
        }
        parent::tearDown();
    }

    public function test_guest_and_non_admin_cannot_access_tugas_fungsi_editor(): void
    {
        $this->get(route('admin.tugas-fungsi.edit'))->assertRedirect(route('admin.login'));

        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);
        $this->actingAs($editor)->get(route('admin.tugas-fungsi.edit'))->assertForbidden();
    }

    public function test_admin_can_view_and_update_tugas_fungsi_content(): void
    {
        Storage::fake('public_uploads');
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.tugas-fungsi.edit'))
            ->assertOk()
            ->assertSee('Edit Tugas &amp; Fungsi', false);

        $defaults = TugasFungsiContentModel::defaults();

        $response = $this->actingAs($admin)->put(route('admin.tugas-fungsi.update'), [
            'header' => [
                'title' => 'Tugas & Fungsi Terbaru',
                'subtitle' => 'Permenaker RI No. 1 Tahun 2022 (Revisi)',
            ],
            'tugas' => [
                'title' => 'Tugas Pokok Balai',
                'description' => 'Melaksanakan tugas teknis berikut:',
                'items_text' => "Pengujian faktor fisika\nPelayanan konsultasi K3 terpadu",
            ],
            'fungsi' => [
                'title' => 'Fungsi Utama',
                'description' => 'Menyelenggarakan fungsi:',
                'items_text' => "Perencanaan program\nPelaporan kinerja",
            ],
            'bottom_section' => [
                'title' => 'Dokumentasi Layanan',
                'subtitle' => 'Kegiatan lapangan terbaru.',
                'cards' => $defaults['bottom_section']['cards'],
            ],
            'footer_note' => 'Balai K3 Medan Resmi',
            'gallery_files' => [
                0 => UploadedFile::fake()->image('dok1.jpg', 800, 500),
            ],
        ]);

        $response->assertRedirect(route('admin.tugas-fungsi.edit'));
        $response->assertSessionHas('status');

        $publicPage = $this->get(route('tugas-fungsi'));
        $publicPage->assertOk();
        $publicPage->assertSee('Tugas &amp; Fungsi Terbaru', false);
        $publicPage->assertSee('Pengujian faktor fisika');
        $publicPage->assertSee('Pelaporan kinerja');

        $saved = TugasFungsiContentModel::getData();
        $this->assertStringStartsWith('uploads/tugas-fungsi/', $saved['gallery_images'][0]);
        Storage::disk('public_uploads')->assertExists(str_replace('uploads/', '', $saved['gallery_images'][0]));
    }

    public function test_admin_can_reset_tugas_fungsi_to_defaults(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $modified = TugasFungsiContentModel::defaults();
        $modified['header']['title'] = 'Judul Sementara TF';
        TugasFungsiContentModel::saveData($modified);

        $this->actingAs($admin)
            ->post(route('admin.tugas-fungsi.reset'))
            ->assertRedirect(route('admin.tugas-fungsi.edit'));

        $this->assertEquals('Tugas dan Fungsi Balai K3 Medan', TugasFungsiContentModel::getData()['header']['title']);
    }
}
