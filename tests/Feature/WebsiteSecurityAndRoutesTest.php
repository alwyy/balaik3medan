<?php

namespace Tests\Feature;

use App\Models\CapaianKinerjaModel;
use App\Models\InstagramModel;
use App\Models\JenisLayananModel;
use App\Models\StrukturModel;
use App\Support\JsonDataStore;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\Route;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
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
            '/kontak',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

            $csp = (string) $response->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("default-src 'self'", $csp);
            $this->assertStringContainsString("script-src 'self' 'nonce-", $csp);
            $this->assertStringContainsString("style-src 'self' 'nonce-", $csp);
            $this->assertStringContainsString("img-src 'self'", $csp);
            $this->assertStringContainsString("connect-src 'self'", $csp);
            $this->assertStringContainsString("form-action 'self'", $csp);
            $this->assertStringContainsString("object-src 'none'", $csp);
            $this->assertMatchesRegularExpression("/script-src[^;]*'nonce-[A-Za-z0-9+\/=]+'/", $csp);
            $this->assertDoesNotMatchRegularExpression("/script-src[^;]*'unsafe-inline'/", $csp);
        }
    }

    public function test_sitemap_and_robots_are_served(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $sitemap->assertSee('<urlset', false);
        $sitemap->assertSee('/jenis</loc>', false);

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Sitemap:', $robots);
    }

    public function test_no_env_calls_exist_outside_config_directory(): void
    {
        $dirs = ['app', 'bootstrap', 'routes', 'resources', 'scripts'];
        foreach ($dirs as $dir) {
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path($dir)));
            foreach ($it as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $content = file_get_contents($file->getPathname());
                    $this->assertDoesNotMatchRegularExpression(
                        '/\b(?:getenv|env)\s*\(/',
                        $content,
                        'Found env()/getenv() outside config/ in ' . $file->getPathname()
                    );
                }
            }
        }
    }

    public function test_public_routes_do_not_expose_cms_write_methods(): void
    {
        $adminPrefix = trim((string) config('admin.prefix', 'admin-balaik3medan'), '/');

        foreach (Route::getRoutes() as $route) {
            $methods = $route->methods();
            $uri = $route->uri();
            if ($uri === 'storage/{path}') {
                continue;
            }
            if (str_starts_with($uri, $adminPrefix . '/') || $uri === $adminPrefix) {
                $middlewares = $route->gatherMiddleware();
                $isGuestLogin = ($uri === $adminPrefix . '/login') && in_array('guest', $middlewares, true);
                $isProtectedAdmin = in_array('auth', $middlewares, true) && in_array('admin.role:admin', $middlewares, true);
                $this->assertTrue(
                    $isGuestLogin || $isProtectedAdmin,
                    "Admin route {$uri} is missing auth/admin.role middleware"
                );
                continue;
            }
            $this->assertSame(['GET', 'HEAD'], $methods, "Unexpected write route exposed: {$uri}");
        }
    }

    public function test_json_data_store_reads_and_seeds_storage_app_data(): void
    {
        $data = JsonDataStore::read('jenis_layanan.json');
        $this->assertNotEmpty($data);
        $this->assertFileExists(storage_path('app/data/jenis_layanan.json'));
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
            $response = $this->get($endpoint . '?kategori=' . urlencode($payload) . '&kelompok=' . urlencode($payload));
            $response->assertStatus(200);
            $response->assertDontSee("let currentCategory = '';alert(1);//';", false);
            $response->assertSee('let currentCategory = "all";', false);
            $response->assertSee('let currentMainCategory = "all";', false);
        }

        $filteredMain = $this->get('/jenis?kelompok=lingkungan-kerja');
        $filteredMain->assertStatus(200);
        $filteredMain->assertSee('let currentMainCategory = "lingkungan-kerja";', false);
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

        $normalized = InstagramModel::normalizeApiMedia([
            [
                'id' => 'vid1',
                'media_type' => 'VIDEO',
                'media_url' => 'https://video.cdninstagram.com/reel.mp4',
                'thumbnail_url' => 'https://scontent.cdninstagram.com/thumb.jpg',
                'caption' => "Judul Video K3\nDeskripsi lengkap video.",
                'permalink' => 'https://www.instagram.com/p/ABC123/',
                'timestamp' => '2026-11-16T10:00:00+0000',
            ],
        ]);
        $this->assertCount(1, $normalized);
        $this->assertSame('https://scontent.cdninstagram.com/thumb.jpg', $normalized[0]['image']);
        $this->assertSame('https://www.instagram.com/p/ABC123/', $normalized[0]['url']);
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

    public function test_home_replaces_visi_misi_with_tugas_fungsi_and_shows_updated_identity(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertDoesNotMatchRegularExpression('/\b(visi|misi)\b/i', $html);
        $this->assertStringNotContainsString('id="tugas-fungsi"', $html);
        $this->assertStringNotContainsString('tugas-fungsi-section', $html);
        $this->assertStringContainsString('/tugas-fungsi', $html);

        $tfPage = $this->get('/tugas-fungsi');
        $tfPage->assertStatus(200);
        $tfHtml = $tfPage->getContent();
        foreach (['01', '02', '03', '04', '05', '06', '07', '08'] as $num) {
            $this->assertStringContainsString($num, $tfHtml);
        }
        $this->assertStringContainsString('KAN LP-812-IDN', $html);
        $this->assertStringContainsString('Mewujudkan K3 sebagai Budaya Kerja untuk SDM Tangguh dan Generasi Berdaya Saing', $html);
        $this->assertStringContainsString('tu.balaik3medan@kemnaker.go.id', $html);
        $this->assertStringContainsString('Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244', $html);

        // Bagian Hero bersih tanpa badge KAN LP berlaku / stats AI card, tanpa section tugas-fungsi / kategori di landing, dan navbar dropdown biasa
        $this->assertStringNotContainsString('hero-kan-badge', $html);
        $this->assertStringNotContainsString('hero-stats-strip', $html);
        $this->assertStringNotContainsString('id="layanan-unggulan"', $html);
        $this->assertStringNotContainsString('id="kategori-layanan"', $html);
        $this->assertStringNotContainsString('Layanan Unggulan Balai K3 Medan', $html);
        $this->assertStringNotContainsString('nav-megamenu-groups', $html);
        $this->assertStringContainsString('Jenis Layanan', $html);
        $this->assertStringContainsString('Hubungi Kami', $html);
        $this->assertStringContainsString('id="igWelcomePopup"', $html);
        $this->assertStringNotContainsString('id="postReaderModal"', $html);
        $this->assertStringNotContainsString('ig-popup-caption', $html);
    }

    public function test_kan_accreditation_status_computes_correctly_before_and_after_expiry(): void
    {
        $tz = new DateTimeZone('Asia/Jakarta');
        $before = JenisLayananModel::getKanAccreditationStatus(new DateTimeImmutable('2027-05-22', $tz));
        $after = JenisLayananModel::getKanAccreditationStatus(new DateTimeImmutable('2027-05-23', $tz));

        $this->assertTrue($before['is_valid']);
        $this->assertSame('Berlaku', $before['status_label']);
        $this->assertFalse($after['is_valid']);
        $this->assertSame('Perlu diperbarui', $after['status_label']);
    }

    public function test_struktur_rekapitulasi_counts_employees_automatically(): void
    {
        $data = StrukturModel::getData();
        $rekap = StrukturModel::getRekapitulasi($data);
        $this->assertGreaterThan(0, $rekap['total']);
        $this->assertSame(43, $rekap['total']);
    }

    public function test_jenis_catalog_and_detail_return_200_and_removed_alur_returns_404(): void
    {
        $catalog = $this->get('/jenis');
        $catalog->assertStatus(200);
        $catalog->assertSee('Pengujian Kebisingan Tempat Kerja');
        $catalog->assertDontSee('Segera hadir');
        $catalog->assertSee('Terakreditasi KAN');
        $catalog->assertSee('Order');
        $catalog->assertDontSee('Keranjang');
        $catalog->assertDontSee('/alur-layanan');

        $detail = $this->get('/jenis/kebisingan');
        $detail->assertStatus(200);
        $detail->assertSee('Kebisingan Sesaat');
        $detail->assertSee('Kebisingan TWA');
        $detail->assertSee('Permenaker No. 5 Tahun 2018');
        $detail->assertSee('Order');
        $detail->assertDontSee('Keranjang');
        $detail->assertDontSee('/alur-layanan');

        $this->get('/alur-layanan')->assertStatus(404);
        $this->get('/jenis/slug-tidak-dikenal-404')->assertStatus(404);
        $this->get('/jenis/slug-tidak-dikenal-404/ajukan')->assertStatus(404);
    }

    public function test_no_tarif_or_rp_on_public_service_and_info_pages(): void
    {
        $routes = [
            '/',
            '/jenis',
            '/jenis/kebisingan',
            '/jenis/kebisingan/ajukan',
            '/tugas-fungsi',
            '/struktur',
            '/kontak',
        ];

        foreach ($routes as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
            $html = strip_tags($res->getContent());
            $this->assertDoesNotMatchRegularExpression('/\btarif\b/i', $html, "Unexpected word 'tarif' on {$uri}");
            $this->assertDoesNotMatchRegularExpression('/\bRp\.?\s*\d/i', $html, "Unexpected currency Rp on {$uri}");
        }
    }

    public function test_ajukan_when_disabled_renders_development_page_with_mailto_fallback(): void
    {
        config(['layanan.external.enabled' => false]);

        $response = $this->get('/jenis/kebisingan/ajukan');
        $response->assertStatus(200);
        $response->assertSee('Fitur Dalam Pengembangan');
        $response->assertSee('tu.balaik3medan@kemnaker.go.id');
        $response->assertSee('/kontak');
    }

    public function test_ajukan_when_enabled_validates_allowed_hosts_and_whitelists_params(): void
    {
        config([
            'layanan.external.enabled' => true,
            'layanan.external.targets.pengujian.url' => 'https://portal.kemnaker.go.id/ajukan',
            'layanan.external.allowed_hosts' => ['portal.kemnaker.go.id'],
        ]);

        $redirect = $this->get('/jenis/kebisingan/ajukan?next=https://evil.example&foo=bar');
        $redirect->assertStatus(302);

        $location = (string) $redirect->headers->get('Location');
        $this->assertStringStartsWith('https://portal.kemnaker.go.id/ajukan?', $location);
        $this->assertStringContainsString('layanan=kebisingan', $location);
        $this->assertStringContainsString('kategori=pengujian-fisika', $location);
        $this->assertStringContainsString('sumber=balaik3medan', $location);
        $this->assertStringNotContainsString('evil.example', $location);
        $this->assertStringNotContainsString('foo=bar', $location);

        // Host di luar allowlist harus ditolak (anti open-redirect)
        config(['layanan.external.allowed_hosts' => ['hanya-host-lain.kemnaker.go.id']]);
        $this->get('/jenis/kebisingan/ajukan')->assertStatus(403);

        // Skema non-HTTPS harus ditolak
        config([
            'layanan.external.targets.pengujian.url' => 'http://portal.kemnaker.go.id/ajukan',
            'layanan.external.allowed_hosts' => ['portal.kemnaker.go.id'],
        ]);
        $this->get('/jenis/kebisingan/ajukan')->assertStatus(403);
    }

    public function test_jenis_layanan_json_integrity_and_kan_accreditation(): void
    {
        $raw = file_get_contents(base_path('data/jenis_layanan.json'));
        $this->assertIsString($raw);
        $this->assertDoesNotMatchRegularExpression('/\btarif\b/i', $raw);
        $this->assertDoesNotMatchRegularExpression('/\bRp\.?\s*\d/i', $raw);

        $json = json_decode($raw, true);
        $this->assertIsArray($json);
        $mainCategories = array_column($json['kategori_utama'] ?? [], 'id');
        $this->assertCount(4, $mainCategories);
        $categories = array_column($json['kategori_list'] ?? [], 'id');
        $this->assertCount(10, $categories);

        foreach (($json['kategori_list'] ?? []) as $subCat) {
            $this->assertContains($subCat['parent'] ?? '', $mainCategories, 'Subcategory must belong to valid parent');
        }

        $seenSlugs = [];
        foreach (($json['layanan'] ?? []) as $srv) {
            $slug = $srv['slug'] ?? '';
            $this->assertNotSame('', $slug);
            $this->assertArrayNotHasKey($slug, $seenSlugs, "Duplicate slug: {$slug}");
            $seenSlugs[$slug] = true;
            $this->assertContains($srv['kategori'] ?? '', $categories, "Invalid category on {$slug}");
        }

        $this->assertGreaterThan(0, JenisLayananModel::countAccreditedParameters());
    }

    public function test_security_headers_csp_form_action_tracks_external_enabled_setting(): void
    {
        config([
            'layanan.external.enabled' => false,
            'layanan.external.allowed_hosts' => ['portal.kemnaker.go.id'],
        ]);
        $disabledCsp = (string) $this->get('/jenis')->headers->get('Content-Security-Policy');
        $this->assertStringNotContainsString('https://portal.kemnaker.go.id', $disabledCsp);

        config([
            'layanan.external.enabled' => true,
            'layanan.external.allowed_hosts' => ['portal.kemnaker.go.id'],
        ]);
        $enabledCsp = (string) $this->get('/jenis')->headers->get('Content-Security-Policy');
        $this->assertStringContainsString('https://portal.kemnaker.go.id', $enabledCsp);
    }
}
