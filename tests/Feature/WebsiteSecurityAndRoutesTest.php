<?php

namespace Tests\Feature;

use App\Models\CapaianKinerjaModel;
use App\Models\InstagramModel;
use Tests\TestCase;

class WebsiteSecurityAndRoutesTest extends TestCase
{
    public function test_all_public_routes_return_ok_and_include_security_headers(): void
    {
        $routes = [
            '/',
            '/galeri',
            '/capaian-kinerja',
            '/capaian',
            '/jadwal',
            '/jenis',
            '/layanan',
            '/maklumat',
            '/standar',
            '/struktur',
            '/tugas-fungsi',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; object-src 'none'");
        }
    }

    public function test_legacy_php_redirects_use_allowlist(): void
    {
        $this->get('/index.php')->assertRedirect('/');
        $this->get('/home.php')->assertRedirect('/');
        $this->get('/galeri.php')->assertRedirect('/galeri');
        $this->get('/capaian-kinerja.php')->assertRedirect('/capaian-kinerja');
        $this->get('/nonexistent-legacy.php')->assertStatus(404);
    }

    public function test_jenis_and_layanan_neutralize_reflected_xss_in_kategori_param(): void
    {
        $payload = "';alert(1);//";

        foreach (['/jenis', '/layanan'] as $endpoint) {
            $response = $this->get($endpoint . '?kategori=' . urlencode($payload));
            $response->assertStatus(200);
            $response->assertDontSee("let currentCategory = '';alert(1);//';", false);
            $response->assertSee('let currentCategory = "all";', false);
        }
    }

    public function test_capaian_kinerja_rejects_unsafe_logo_urls_and_domains(): void
    {
        $this->assertSame('', CapaianKinerjaModel::resolveLogoUrl([
            'logo_custom' => 'javascript:alert(1)',
            'domain' => 'evil.com/path?x=1',
        ]));

        $this->assertSame('', CapaianKinerjaModel::resolveLogoUrl([
            'logo_custom' => '../.env',
            'domain' => '',
        ]));

        $this->assertSame('assets/logo_pamin.png', CapaianKinerjaModel::resolveLogoUrl([
            'logo_custom' => 'assets/logo_pamin.png',
        ]));

        $this->assertSame('https://logo.clearbit.com/prodia.co.id', CapaianKinerjaModel::resolveLogoUrl([
            'domain' => 'prodia.co.id',
        ]));
    }

    public function test_instagram_model_sanitizes_urls_and_images(): void
    {
        $this->assertSame(
            'https://www.instagram.com/balaik3medan',
            InstagramModel::sanitizeUrl('javascript:alert(1)')
        );

        $this->assertSame(
            'assets/activities/post_1.jpg',
            InstagramModel::sanitizeImage('../../.env')
        );

        $this->assertSame(
            'https://instagram.com/p/123',
            InstagramModel::sanitizeUrl('https://instagram.com/p/123')
        );
    }

    public function test_all_consolidated_assets_exist_in_public_assets_only(): void
    {
        $this->assertDirectoryDoesNotExist(base_path('assets'));
        $this->assertDirectoryDoesNotExist(base_path('uploads'));
        $this->assertFileDoesNotExist(base_path('index.html'));
        $this->assertFileDoesNotExist(base_path('script.js'));
        $this->assertFileDoesNotExist(base_path('style.css'));
        $this->assertFileDoesNotExist(public_path('assets/galeri7.jpeg'));

        $activities = json_decode(file_get_contents(base_path('data/activities.json')), true);
        $this->assertIsArray($activities);
        foreach ($activities as $act) {
            $img = $act['image'] ?? '';
            if (str_starts_with($img, 'assets/')) {
                $this->assertFileExists(public_path($img), "Missing asset: {$img}");
            }
        }
    }
}
