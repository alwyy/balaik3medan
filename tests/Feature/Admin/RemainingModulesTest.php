<?php

namespace Tests\Feature\Admin;

use App\Models\CapaianKinerjaModel;
use App\Models\InstagramModel;
use App\Models\JadwalContentModel;
use App\Models\JenisLayananModel;
use App\Models\MaklumatContentModel;
use App\Models\StandarContentModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RemainingModulesTest extends TestCase
{
    use RefreshDatabase;

    private array $tempFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $dir = sys_get_temp_dir();
        $uid = uniqid('', true);

        $this->tempFiles = [
            'maklumat' => $dir . DIRECTORY_SEPARATOR . "maklumat_$uid.json",
            'standar' => $dir . DIRECTORY_SEPARATOR . "standar_$uid.json",
            'jadwal' => $dir . DIRECTORY_SEPARATOR . "jadwal_$uid.json",
            'jenis' => $dir . DIRECTORY_SEPARATOR . "jenis_$uid.json",
            'galeri' => $dir . DIRECTORY_SEPARATOR . "galeri_$uid.json",
            'capaian' => $dir . DIRECTORY_SEPARATOR . "capaian_$uid.json",
        ];

        // Salin dataset awal untuk modul yang berbasiskan file JSON eksisting
        copy(base_path('data/jenis_layanan.json'), $this->tempFiles['jenis']);
        copy(base_path('data/activities.json'), $this->tempFiles['galeri']);
        copy(base_path('data/capaian_kinerja.json'), $this->tempFiles['capaian']);

        MaklumatContentModel::setDataFile($this->tempFiles['maklumat']);
        StandarContentModel::setDataFile($this->tempFiles['standar']);
        JadwalContentModel::setDataFile($this->tempFiles['jadwal']);
        JenisLayananModel::setDataFile($this->tempFiles['jenis']);
        InstagramModel::setDataFile($this->tempFiles['galeri']);
        CapaianKinerjaModel::setDataFile($this->tempFiles['capaian']);
    }

    protected function tearDown(): void
    {
        MaklumatContentModel::setDataFile(null);
        StandarContentModel::setDataFile(null);
        JadwalContentModel::setDataFile(null);
        JenisLayananModel::setDataFile(null);
        InstagramModel::setDataFile(null);
        CapaianKinerjaModel::setDataFile(null);

        foreach ($this->tempFiles as $file) {
            if (file_exists($file)) {
                @unlink($file);
            }
        }
        parent::tearDown();
    }

    public function test_guest_and_non_admin_blocked_on_all_remaining_modules(): void
    {
        $routes = [
            route('admin.maklumat-standar.edit'),
            route('admin.jadwal.edit'),
            route('admin.jenis-layanan.index'),
            route('admin.galeri.index'),
            route('admin.capaian-kinerja.index'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);
        foreach ($routes as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_update_maklumat_and_standar(): void
    {
        Storage::fake('public_uploads');
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.maklumat-standar.edit'))
            ->assertOk()
            ->assertSee('Edit Maklumat &amp; Standar Pelayanan', false);

        // Menolak file selain PDF
        $this->actingAs($admin)
            ->from(route('admin.maklumat-standar.edit'))
            ->put(route('admin.maklumat-standar.maklumat.update'), [
                'title' => 'MAKLUMAT PELAYANAN',
                'pdf_file' => UploadedFile::fake()->image('bukan_pdf.jpg'),
            ])
            ->assertRedirect(route('admin.maklumat-standar.edit'))
            ->assertSessionHasErrors('pdf_file');

        // Unggah file PDF resmi
        $this->actingAs($admin)
            ->put(route('admin.maklumat-standar.maklumat.update'), [
                'title' => 'MAKLUMAT PELAYANAN PDF 2026',
                'description' => 'Dokumen resmi bertanda tangan.',
                'pdf_file' => UploadedFile::fake()->create('maklumat_resmi.pdf', 150, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.maklumat-standar.edit'));

        $saved = MaklumatContentModel::getData();
        $this->assertStringStartsWith('uploads/maklumat/', $saved['pdf_file']);
        $diskPath = str_replace('uploads/', '', $saved['pdf_file']);
        Storage::disk('public_uploads')->assertExists($diskPath);

        $this->get(route('maklumat'))
            ->assertOk()
            ->assertSee('MAKLUMAT PELAYANAN PDF 2026')
            ->assertSee('Buka Dokumen PDF')
            ->assertSee($saved['pdf_file']);

        // Hapus PDF
        $this->actingAs($admin)
            ->delete(route('admin.maklumat-standar.maklumat.delete-pdf'))
            ->assertRedirect(route('admin.maklumat-standar.edit'));

        Storage::disk('public_uploads')->assertMissing($diskPath);
        $this->assertSame('', MaklumatContentModel::getData()['pdf_file']);

        $this->get(route('maklumat'))
            ->assertOk()
            ->assertDontSee('Buka Dokumen PDF');

        $stPayload = StandarContentModel::defaults();
        $stPayload['header']['title'] = 'Standar Pelayanan Terbaru 2026';

        $this->actingAs($admin)
            ->put(route('admin.maklumat-standar.standar.update'), $stPayload)
            ->assertRedirect(route('admin.maklumat-standar.edit'));

        $this->get(route('standar'))
            ->assertOk()
            ->assertSee('Standar Pelayanan Terbaru 2026');
    }

    public function test_admin_can_update_jadwal_pelayanan(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.jadwal.edit'))
            ->assertOk()
            ->assertSee('Edit Jam Pelayanan');

        $payload = JadwalContentModel::defaults();
        $payload['days'][0]['jam'] = '08.00 - 16.30 WIB';
        $payload['footer_location'] = 'Medan, Desember 2026';

        $this->actingAs($admin)
            ->put(route('admin.jadwal.update'), $payload)
            ->assertRedirect(route('admin.jadwal.edit'));

        $this->get(route('jadwal'))
            ->assertOk()
            ->assertSee('08.00 - 16.30 WIB')
            ->assertSee('Medan, Desember 2026');
    }

    public function test_admin_can_crud_jenis_layanan(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.jenis-layanan.index'))
            ->assertOk()
            ->assertSee('Kelola Jenis Layanan K3');

        // Tambah layanan baru
        $this->actingAs($admin)
            ->post(route('admin.jenis-layanan.store'), [
                'nomor' => '07',
                'kategori_id' => 'lingkungan-kerja',
                'judul' => 'Pengujian Getaran Mesin Khusus',
                'ringkasan' => 'Pengujian getaran mekanis industri.',
                'dasar_hukum' => 'Permenaker No. 5/2018',
                'lingkup_parameter_text' => "Getaran whole body\nGetaran hand arm",
                'objek_layanan' => 'Pabrik manufaktur',
                'status' => 'Tersedia',
            ])
            ->assertRedirect(route('admin.jenis-layanan.index'));

        $this->get(route('jenis'))
            ->assertOk()
            ->assertSee('Pengujian Getaran Mesin Khusus');

        $created = JenisLayananModel::getServiceById('pengujian-getaran-mesin-khusus');
        $this->assertNotNull($created);

        // Update layanan
        $this->actingAs($admin)
            ->put(route('admin.jenis-layanan.update', 'pengujian-getaran-mesin-khusus'), [
                'nomor' => '07',
                'kategori_id' => 'lingkungan-kerja',
                'judul' => 'Pengujian Getaran Revisi',
                'ringkasan' => 'Ringkasan diperbarui.',
                'dasar_hukum' => 'Permenaker No. 5/2018',
                'lingkup_parameter_text' => 'Getaran total',
                'objek_layanan' => 'Pabrik',
                'status' => 'Tersedia',
            ])
            ->assertRedirect(route('admin.jenis-layanan.index'));

        $this->get(route('jenis'))->assertSee('Pengujian Getaran Revisi');

        // Hapus layanan
        $this->actingAs($admin)
            ->delete(route('admin.jenis-layanan.destroy', 'pengujian-getaran-mesin-khusus'))
            ->assertRedirect(route('admin.jenis-layanan.index'));

        $this->assertNull(JenisLayananModel::getServiceById('pengujian-getaran-mesin-khusus'));
    }

    public function test_admin_can_crud_galeri_kegiatan(): void
    {
        Storage::fake('public_uploads');
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.galeri.index'))
            ->assertOk()
            ->assertSee('Kelola Galeri Kegiatan');

        // Tambah kegiatan dengan foto
        $this->actingAs($admin)
            ->post(route('admin.galeri.store'), [
                'title' => 'Workshop K3 Konstruksi 2026',
                'tag' => '#WorkshopK3',
                'date' => '02 Des 2026',
                'caption' => 'Pelatihan keselamatan kerja konstruksi.',
                'url' => 'https://www.instagram.com/balaik3medan',
                'image_file' => UploadedFile::fake()->image('kegiatan.jpg', 800, 800),
            ])
            ->assertRedirect(route('admin.galeri.index'));

        $posts = InstagramModel::getAllPosts();
        $this->assertEquals('Workshop K3 Konstruksi 2026', $posts[0]['title']);
        Storage::disk('public_uploads')->assertExists(str_replace('uploads/', '', $posts[0]['image']));

        $this->get(route('galeri'))
            ->assertOk()
            ->assertSee('Workshop K3 Konstruksi 2026');

        // Hapus kegiatan
        $this->actingAs($admin)
            ->delete(route('admin.galeri.destroy', $posts[0]['id']))
            ->assertRedirect(route('admin.galeri.index'));
    }

    public function test_admin_can_create_edit_and_delete_capaian_kinerja_report(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.capaian-kinerja.index'))
            ->assertOk()
            ->assertSee('Kelola Capaian Kinerja');

        // Tambah laporan bulanan Februari 2026
        $this->actingAs($admin)
            ->post(route('admin.capaian-kinerja.store'), [
                'tipe' => 'bulanan',
                'tahun' => 2026,
                'bulan' => '02',
                'periode_label' => 'Februari 2026',
                'badge_periode' => 'Laporan Bulanan',
                'ringkasan_eksekutif' => [
                    'judul' => 'Capaian Kinerja Periode Februari 2026',
                    'deskripsi' => 'Laporan resmi Februari 2026.',
                ],
                'kpi_utama' => [
                    ['id' => 'pnbp', 'label' => 'Realisasi PNBP', 'nilai' => 42500000, 'keterangan' => 'PNBP Feb'],
                    ['id' => 'perusahaan', 'label' => 'Perusahaan Terlayani', 'nilai' => 12, 'keterangan' => 'Perusahaan'],
                    ['id' => 'peserta', 'label' => 'Peserta Edukasi K3', 'nilai' => 300, 'keterangan' => 'Peserta'],
                    ['id' => 'sosialisasi', 'label' => 'Kegiatan Sosialisasi', 'nilai' => 8, 'keterangan' => 'Sesi'],
                ],
                'sasaran_strategis' => [
                    [
                        'sasaran' => 'Pengujian K3',
                        'indikator' => 'Obyek Teruji',
                        'target' => 100,
                        'satuan' => 'Badan Usaha',
                        'realisasi' => 25,
                        'keterangan' => 'Capaian triwulan I',
                    ],
                ],
                'sebaran_peserta_webinar' => [
                    'judul' => 'Peserta Webinar Feb 2026',
                    'kategori' => [
                        ['label' => 'Perusahaan', 'jumlah' => 200, 'warna' => '#09377D'],
                        ['label' => 'Umum', 'jumlah' => 100, 'warna' => '#5FBAE2'],
                    ],
                ],
            ])
            ->assertRedirect(route('admin.capaian-kinerja.index'));

        $rep = CapaianKinerjaModel::getReportData('bulanan', 2026, '02');
        $this->assertNotNull($rep);
        $this->assertEquals('Rp 42.500.000', $rep['kpi_utama'][0]['format']);
        $this->assertSame(100, $rep['sasaran_strategis'][0]['target']);
        $this->assertSame(25, $rep['sasaran_strategis'][0]['realisasi']);
        $this->assertEquals(25.0, $rep['sasaran_strategis'][0]['persen']);
        $this->assertEquals(300, $rep['sebaran_peserta_webinar']['total']);

        $this->get(route('capaian-kinerja', ['tipe' => 'bulanan', 'tahun' => 2026, 'bulan' => '02']))
            ->assertOk()
            ->assertSee('Capaian Kinerja Periode Februari 2026');

        // Hapus laporan Februari 2026
        $this->actingAs($admin)
            ->delete(route('admin.capaian-kinerja.destroy', ['bulanan', '2026-02']))
            ->assertRedirect(route('admin.capaian-kinerja.index'));
    }

    public function test_standar_validation_error_preserves_standar_tab_and_capaian_rejects_invalid_month(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $stPayload = StandarContentModel::defaults();
        $stPayload['download_card']['button_url'] = 'bukan-url-valid';
        $stPayload['pasal_items'][0]['title'] = 'Judul Tersimpan Sementara';

        $standarRes = $this->actingAs($admin)
            ->from(route('admin.maklumat-standar.edit'))
            ->followingRedirects()
            ->put(route('admin.maklumat-standar.standar.update'), array_merge($stPayload, [
                'active_tab' => 'standar',
            ]));

        $standarRes->assertOk();
        $standarRes->assertSee('Judul Tersimpan Sementara');
        $standarRes->assertSee('tab-panel active" data-tab-panel="standar"', false);

        $this->actingAs($admin)
            ->from(route('admin.capaian-kinerja.create', ['tipe' => 'bulanan']))
            ->post(route('admin.capaian-kinerja.store'), [
                'tipe' => 'bulanan',
                'tahun' => 2026,
                'bulan' => '13',
                'periode_label' => 'Invalid 2026',
                'badge_periode' => 'Laporan Bulanan',
                'ringkasan_eksekutif' => ['judul' => 'A', 'deskripsi' => 'B'],
                'kpi_utama' => [
                    ['id' => 'pnbp', 'label' => 'A', 'nilai' => 0, 'keterangan' => 'A'],
                    ['id' => 'perusahaan', 'label' => 'B', 'nilai' => 0, 'keterangan' => 'B'],
                    ['id' => 'peserta', 'label' => 'C', 'nilai' => 0, 'keterangan' => 'C'],
                    ['id' => 'sosialisasi', 'label' => 'D', 'nilai' => 0, 'keterangan' => 'D'],
                ],
                'sasaran_strategis' => [
                    ['sasaran' => 'S', 'indikator' => 'I', 'target' => 1, 'satuan' => 'U', 'realisasi' => 1, 'keterangan' => 'K'],
                ],
                'sebaran_peserta_webinar' => [
                    'judul' => 'W',
                    'kategori' => [['label' => 'Umum', 'jumlah' => 1, 'warna' => '#09377D']],
                ],
            ])
            ->assertSessionHasErrors('bulan');

        $this->assertStringEndsWith(
            '/uploads/mitra/logo.png',
            CapaianKinerjaModel::resolveLogoUrl(['logo_custom' => 'uploads/mitra/logo.png'])
        );
    }

    public function test_all_public_routes_render_successfully(): void
    {
        foreach (['/', '/galeri', '/capaian-kinerja', '/jadwal', '/jenis', '/layanan', '/maklumat', '/standar', '/struktur', '/tugas-fungsi'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }
}
