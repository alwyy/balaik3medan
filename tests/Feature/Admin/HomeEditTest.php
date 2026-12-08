<?php

namespace Tests\Feature\Admin;

use App\Models\HomeContentModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeEditTest extends TestCase
{
    use RefreshDatabase;

    private string $tempDataFile;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->tempDataFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'home_content_test_' . uniqid('', true) . '.json';
        HomeContentModel::setDataFile($this->tempDataFile);
    }

    protected function tearDown(): void
    {
        HomeContentModel::setDataFile(null);
        if (file_exists($this->tempDataFile)) {
            @unlink($this->tempDataFile);
        }
        parent::tearDown();
    }

    public function test_guest_cannot_access_home_edit_routes(): void
    {
        $this->get(route('admin.home.edit'))->assertRedirect(route('admin.login'));
        $this->put(route('admin.home.update'), [])->assertRedirect(route('admin.login'));
        $this->post(route('admin.home.reset'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_home_edit(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);

        $this->actingAs($editor)
            ->get(route('admin.home.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_view_home_edit_page(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->get(route('admin.home.edit'));

        $response->assertOk();
        $response->assertSee('Edit Beranda Utama');
        $response->assertSee('KEMENTERIAN KETENAGAKERJAAN RI');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_admin_can_update_homepage_content_and_changes_reflect_on_public_home(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $payload = HomeContentModel::defaults();
        $payload['hero']['badge'] = 'BALAI K3 MEDAN TERBARU';
        $payload['hero']['title'] = 'Portal Resmi Pengujian K3';
        $payload['hero']['motto'] = 'Cepat, Tepat, dan Terpercaya';
        $payload['about']['title'] = 'Tentang Balai K3 Medan';
        $payload['visi_misi']['visi'] = 'Menjadi balai K3 unggulan di Sumatera.';
        $payload['contact']['phone'] = '(061) 7778889';
        $payload['contact']['email'] = 'halo@balaik3medan.go.id';

        // Sesuaikan format input misi (chips_text) dan existing_slides
        $existingSlides = $payload['hero']['slides'];
        unset($payload['hero']['slides']);
        foreach ($payload['visi_misi']['misi'] as $idx => $misi) {
            $payload['visi_misi']['misi'][$idx]['chips_text'] = implode(', ', $misi['chips']);
            unset($payload['visi_misi']['misi'][$idx]['chips']);
        }

        $response = $this->actingAs($admin)->put(route('admin.home.update'), array_merge($payload, [
            'active_tab' => 'hero',
            'existing_slides' => $existingSlides,
        ]));

        $response->assertRedirect(route('admin.home.edit'));
        $response->assertSessionHas('status');

        $publicHome = $this->get(route('home'));
        $publicHome->assertOk();
        $publicHome->assertSee('BALAI K3 MEDAN TERBARU');
        $publicHome->assertSee('Portal Resmi Pengujian K3');
        $publicHome->assertSee('Cepat, Tepat, dan Terpercaya');
        $publicHome->assertSee('Menjadi balai K3 unggulan di Sumatera.');
        $publicHome->assertSee('(061) 7778889');
        $publicHome->assertSee('halo@balaik3medan.go.id');
    }

    public function test_admin_can_upload_slider_and_profile_images(): void
    {
        Storage::fake('public_uploads');
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $payload = HomeContentModel::defaults();
        $existingSlides = [$payload['hero']['slides'][0]];
        unset($payload['hero']['slides']);
        foreach ($payload['visi_misi']['misi'] as $idx => $misi) {
            $payload['visi_misi']['misi'][$idx]['chips_text'] = implode(', ', $misi['chips']);
            unset($payload['visi_misi']['misi'][$idx]['chips']);
        }

        $response = $this->actingAs($admin)->put(route('admin.home.update'), array_merge($payload, [
            'active_tab' => 'hero',
            'existing_slides' => $existingSlides,
            'new_slides' => [
                UploadedFile::fake()->image('slider_baru.jpg', 1200, 600),
            ],
            'about_image_file' => UploadedFile::fake()->image('profil_baru.png', 800, 600),
        ]));

        $response->assertRedirect(route('admin.home.edit'));

        $saved = HomeContentModel::getData();
        $this->assertCount(2, $saved['hero']['slides']);
        $this->assertStringStartsWith('uploads/home/', $saved['hero']['slides'][1]);
        $this->assertStringStartsWith('uploads/home/', $saved['about']['image']);

        Storage::disk('public_uploads')->assertExists(str_replace('uploads/', '', $saved['hero']['slides'][1]));
        Storage::disk('public_uploads')->assertExists(str_replace('uploads/', '', $saved['about']['image']));
    }

    public function test_unsafe_javascript_url_is_rejected(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $payload = HomeContentModel::defaults();
        $payload['hero']['primary_cta_url'] = 'javascript:alert(1)';
        $existingSlides = $payload['hero']['slides'];
        unset($payload['hero']['slides']);
        foreach ($payload['visi_misi']['misi'] as $idx => $misi) {
            $payload['visi_misi']['misi'][$idx]['chips_text'] = implode(', ', $misi['chips']);
            unset($payload['visi_misi']['misi'][$idx]['chips']);
        }

        $response = $this->actingAs($admin)->from(route('admin.home.edit'))->put(route('admin.home.update'), array_merge($payload, [
            'existing_slides' => $existingSlides,
        ]));

        $response->assertRedirect(route('admin.home.edit'));
        $response->assertSessionHasErrors('hero.primary_cta_url');
    }

    public function test_admin_can_reset_homepage_content_to_defaults(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $modified = HomeContentModel::defaults();
        $modified['hero']['title'] = 'Judul Sementara';
        HomeContentModel::saveData($modified);

        $this->assertEquals('Judul Sementara', HomeContentModel::getData()['hero']['title']);

        $response = $this->actingAs($admin)->post(route('admin.home.reset'));
        $response->assertRedirect(route('admin.home.edit'));

        $this->assertEquals('Selamat Datang di Situs Resmi', HomeContentModel::getData()['hero']['title']);
    }

    public function test_validation_error_preserves_active_tab_and_old_slides(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $payload = HomeContentModel::defaults();
        $payload['contact']['email'] = 'not-an-email';
        unset($payload['hero']['slides']);
        foreach ($payload['visi_misi']['misi'] as $idx => $misi) {
            $payload['visi_misi']['misi'][$idx]['chips_text'] = implode(', ', $misi['chips']);
            unset($payload['visi_misi']['misi'][$idx]['chips']);
        }

        $response = $this->actingAs($admin)
            ->from(route('admin.home.edit'))
            ->followingRedirects()
            ->put(route('admin.home.update'), array_merge($payload, [
                'active_tab' => 'kontak',
                'existing_slides' => ['assets/gambar 4.jpeg'],
            ]));

        $response->assertOk();
        $response->assertSee('data-tab="kontak"', false);
        $response->assertSee('<input type="hidden" name="active_tab" id="activeTabInput" value="kontak">', false);
    }
}
