<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CapaianSheetImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CapaianSheetImporterTest extends TestCase
{
    use RefreshDatabase;
    public function test_sheet_importer_strips_sensitive_columns_and_builds_monthly_filters(): void
    {
        $importer = new CapaianSheetImporter();

        $sheets = [
            'Sosialisasi' => [
                ['Bulan', 'Lokasi / Perusahaan', 'Judul', 'Peserta', 'Biaya', 'Target Pegawai', 'Laporan'],
                ['2', 'PT Contoh Satu', 'SMK3', '25', '450000', 'Adi', 'Selesai'],
                ['3', 'PT Contoh Dua', 'Manajemen Risiko', '40', '550000', 'Alfi', 'Selesai'],
            ],
            'Toolbox Meeting' => [
                ['Tanggal', 'Judul Kegiatan', 'Jumlah Peserta'],
                ['24 Apr 2026', 'Tata Letak Fasilitas K3', '438'],
            ],
        ];

        $report = $importer->buildReportFromSheets($sheets, [
            'tahun' => 2026,
            'periode_label' => 'Januari - Juli 2026',
        ]);

        $this->assertSame(3, $report['sebaran_peserta_webinar']['total']);
        $this->assertSame(503, $report['kpi_utama'][1]['nilai']);

        $sosTable = $report['tabel_kegiatan'][0];
        $this->assertSame('sosialisasi', $sosTable['id']);
        $this->assertSame([2, 3], $sosTable['row_months']);
        $this->assertNotContains('Biaya', $sosTable['kolom']);
        $this->assertNotContains('Target Pegawai', $sosTable['kolom']);
        $this->assertSame(['Lokasi / Perusahaan', 'Judul', 'Peserta', 'Laporan'], $sosTable['kolom']);

        $toolboxTable = $report['tabel_kegiatan'][1];
        $this->assertSame('toolbox', $toolboxTable['id']);
        $this->assertSame([4], $toolboxTable['row_months']);
    }

    public function test_capaian_kinerja_renders_per_activity_month_filters(): void
    {
        $defaultPage = $this->get('/capaian-kinerja');
        $defaultPage->assertStatus(200);
        $defaultPage->assertSee('29 Kegiatan', false);
        $defaultPage->assertSee('4.909 Peserta', false);

        $yearly = $this->get('/capaian-kinerja?tipe=tahunan&tahun=2026');
        $yearly->assertStatus(200);
        $yearly->assertSee('Filter Bulan:', false);
        $yearly->assertSee('Semua Bulan', false);
        $yearly->assertSee('activity-month-pill', false);
        $yearly->assertSee('PT Victorindo Ferro Nusantara', false);
        $yearly->assertSee('Hotel Sinabung Hills Berastagi', false);
        $yearly->assertDontSee('REKAPITULASI PERJADIN', false);
        $yearly->assertDontSee('29,608,660', false);

        $monthlyFeb = $this->get('/capaian-kinerja?tipe=bulanan&tahun=2026&bulan=02');
        $monthlyFeb->assertStatus(200);
        $monthlyFeb->assertSee('Februari 2026', false);
        $monthlyFeb->assertSee('8 Kegiatan', false);
        $monthlyFeb->assertSee('1.388 Peserta', false);
        $monthlyFeb->assertSee('PT Victorindo Ferro Nusantara', false);
    }

    public function test_admin_can_upload_sheet_via_secure_admin_route_and_guest_is_blocked(): void
    {
        $csvContent = "Jenis,Bulan,Lokasi / Perusahaan,Judul,Peserta,Biaya,Laporan\n"
            . "Sosialisasi,2,PT Uji Impor,SMK3,25,450000,Selesai\n";
        $file = UploadedFile::fake()->createWithContent('capaian.csv', $csvContent);

        $this->post(route('admin.capaian-kinerja.import-sheet'), [
            'sheet' => $file,
            'tahun' => 2026,
        ])->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
        $tempFile = tempnam(sys_get_temp_dir(), 'cap_test_');
        \App\Models\CapaianKinerjaModel::setDataFile($tempFile);

        try {
            $previewRes = $this->actingAs($admin)
                ->postJson(route('admin.capaian-kinerja.preview-sheet'), [
                    'sheet' => UploadedFile::fake()->createWithContent('capaian.csv', $csvContent),
                    'tahun' => 2026,
                    'periode_label' => 'Uji Pratinjau 2026',
                ]);

            $previewRes->assertOk()
                ->assertJsonPath('status', 'preview')
                ->assertJsonPath('stripped_columns.0', 'Biaya')
                ->assertJsonPath('available_months.0', 2);

            $res = $this->actingAs($admin)
                ->postJson(route('admin.capaian-kinerja.commit-sheet'), [
                    'report' => $previewRes->json('report'),
                    'tahun' => 2026,
                ]);

            $res->assertOk()
                ->assertJsonPath('status', 'ok')
                ->assertJsonPath('total_kegiatan', 1)
                ->assertJsonPath('total_peserta', 25)
                ->assertJsonPath('monthly_keys.0', '2026-02');
        } finally {
            \App\Models\CapaianKinerjaModel::setDataFile(null);
            @unlink($tempFile);
        }
    }
}
