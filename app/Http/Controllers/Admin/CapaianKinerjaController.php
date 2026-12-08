<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapaianKinerjaModel;
use App\Support\JsonContentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CapaianKinerjaController extends Controller
{
    public function index(): View
    {
        $data = CapaianKinerjaModel::getData();
        $bulanan = $data['laporan_bulanan'] ?? [];
        $tahunan = $data['laporan_tahunan'] ?? [];
        krsort($bulanan);
        krsort($tahunan);

        return view('admin.capaian-kinerja.index', [
            'title' => 'Kelola Capaian Kinerja - CMS Balai K3 Medan',
            'meta' => $data['meta'] ?? [
                'title' => 'Sasaran Strategis & Capaian Kinerja Balai K3 Medan',
                'tahun_aktif' => (int) date('Y'),
                'periode_aktif' => 'Januari ' . date('Y'),
                'regulasi' => 'Permenaker No. 1/2022',
                'status' => 'Data Terverifikasi',
            ],
            'bulanan' => $bulanan,
            'tahunan' => $tahunan,
        ]);
    }

    public function updateMeta(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'tahun_aktif' => ['required', 'integer', 'min:2020', 'max:2100'],
            'periode_aktif' => ['required', 'string', 'max:80'],
            'regulasi' => ['required', 'string', 'max:120'],
            'status' => ['required', 'string', 'max:80'],
        ]);

        $data = CapaianKinerjaModel::getData();
        $data['meta'] = [
            'title' => trim($validated['title']),
            'tahun_aktif' => (int) $validated['tahun_aktif'],
            'periode_aktif' => trim($validated['periode_aktif']),
            'regulasi' => trim($validated['regulasi']),
            'status' => trim($validated['status']),
        ];
        CapaianKinerjaModel::saveData($data);

        return redirect()
            ->route('admin.capaian-kinerja.index')
            ->with('status', 'Metadata Capaian Kinerja berhasil diperbarui.');
    }

    public function create(Request $request): View
    {
        $tipe = $request->query('tipe', 'bulanan');
        if (!in_array($tipe, ['bulanan', 'tahunan'], true)) {
            $tipe = 'bulanan';
        }

        return view('admin.capaian-kinerja.form', [
            'title' => 'Tambah Laporan Capaian Kinerja - CMS Balai K3 Medan',
            'isEdit' => false,
            'tipe' => $tipe,
            'reportKey' => null,
            'report' => $this->defaultTemplate($tipe),
            'months' => CapaianKinerjaModel::getMonthNames(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReport($request, true);
        $tipe = $validated['tipe'];
        $tahun = (int) $validated['tahun'];
        $bulan = sprintf('%02d', (int) ($validated['bulan'] ?? '01'));
        $key = $tipe === 'tahunan' ? (string) $tahun : sprintf('%d-%s', $tahun, $bulan);

        $report = $this->buildReportPayload($request, $validated, $tipe, $tahun, $bulan, $key, []);
        CapaianKinerjaModel::pushReport($tipe, $key, $report);

        return redirect()
            ->route('admin.capaian-kinerja.index')
            ->with('status', 'Laporan "' . $report['periode_label'] . '" berhasil ditambahkan.');
    }

    public function edit(string $tipe, string $key): View
    {
        abort_if(!in_array($tipe, ['bulanan', 'tahunan'], true), 404);

        $data = CapaianKinerjaModel::getData();
        $bucket = $tipe === 'tahunan' ? 'laporan_tahunan' : 'laporan_bulanan';
        $report = $data[$bucket][$key] ?? null;
        abort_if($report === null, 404);

        return view('admin.capaian-kinerja.form', [
            'title' => 'Edit Laporan: ' . ($report['periode_label'] ?? $key) . ' - CMS Balai K3 Medan',
            'isEdit' => true,
            'tipe' => $tipe,
            'reportKey' => $key,
            'report' => $report,
            'months' => CapaianKinerjaModel::getMonthNames(),
        ]);
    }

    public function update(Request $request, string $tipe, string $key): RedirectResponse
    {
        abort_if(!in_array($tipe, ['bulanan', 'tahunan'], true), 404);

        $data = CapaianKinerjaModel::getData();
        $bucket = $tipe === 'tahunan' ? 'laporan_tahunan' : 'laporan_bulanan';
        $existing = $data[$bucket][$key] ?? null;
        abort_if($existing === null, 404);

        $validated = $this->validateReport($request, false);
        $tahun = (int) ($existing['tahun'] ?? $key);
        $bulan = sprintf('%02d', (int) ($existing['bulan'] ?? '01'));

        $report = $this->buildReportPayload($request, $validated, $tipe, $tahun, $bulan, $key, $existing);
        CapaianKinerjaModel::pushReport($tipe, $key, $report);

        return redirect()
            ->route('admin.capaian-kinerja.index')
            ->with('status', 'Laporan "' . $report['periode_label'] . '" berhasil diperbarui.');
    }

    public function destroy(string $tipe, string $key): RedirectResponse
    {
        abort_if(!in_array($tipe, ['bulanan', 'tahunan'], true), 404);
        $deleted = CapaianKinerjaModel::deleteReport($tipe, $key);
        abort_if(!$deleted, 404);

        return redirect()
            ->route('admin.capaian-kinerja.index')
            ->with('status', 'Laporan berhasil dihapus.');
    }

    private function validateReport(Request $request, bool $isCreate): array
    {
        $rules = [
            'periode_label' => ['required', 'string', 'max:80'],
            'badge_periode' => ['required', 'string', 'max:60'],
            'ringkasan_eksekutif.judul' => ['required', 'string', 'max:180'],
            'ringkasan_eksekutif.deskripsi' => ['required', 'string', 'max:600'],

            'kpi_utama' => ['required', 'array', 'size:4'],
            'kpi_utama.*.id' => ['required', 'string', 'max:40'],
            'kpi_utama.*.label' => ['required', 'string', 'max:80'],
            'kpi_utama.*.nilai' => ['required', 'integer', 'min:0'],
            'kpi_utama.*.keterangan' => ['required', 'string', 'max:200'],

            'sasaran_strategis' => ['required', 'array', 'min:1'],
            'sasaran_strategis.*.sasaran' => ['required', 'string', 'max:200'],
            'sasaran_strategis.*.indikator' => ['required', 'string', 'max:250'],
            'sasaran_strategis.*.target' => ['required', 'numeric', 'min:0'],
            'sasaran_strategis.*.satuan' => ['required', 'string', 'max:40'],
            'sasaran_strategis.*.realisasi' => ['required', 'numeric', 'min:0'],
            'sasaran_strategis.*.keterangan' => ['required', 'string', 'max:400'],

            'sebaran_peserta_webinar.judul' => ['required', 'string', 'max:180'],
            'sebaran_peserta_webinar.kategori' => ['required', 'array', 'min:1'],
            'sebaran_peserta_webinar.kategori.*.label' => ['required', 'string', 'max:80'],
            'sebaran_peserta_webinar.kategori.*.jumlah' => ['required', 'integer', 'min:0'],
            'sebaran_peserta_webinar.kategori.*.warna' => ['required', 'string', 'max:20'],

            'perusahaan_mitra' => ['nullable', 'array'],
            'perusahaan_mitra.*.nama' => ['required', 'string', 'max:160'],
            'perusahaan_mitra.*.singkatan' => ['required', 'string', 'max:80'],
            'perusahaan_mitra.*.domain' => ['nullable', 'string', 'max:120'],
            'perusahaan_mitra.*.logo_custom_existing' => ['nullable', 'string', 'max:255'],
            'perusahaan_mitra.*.bidang' => ['required', 'string', 'max:160'],
            'perusahaan_mitra.*.layanan' => ['required', 'string', 'max:160'],
            'perusahaan_mitra.*.lokasi' => ['required', 'string', 'max:140'],
            'perusahaan_mitra.*.status' => ['required', 'string', 'max:80'],
            'mitra_logo_files' => ['nullable', 'array'],
            'mitra_logo_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($isCreate) {
            $rules['tipe'] = ['required', 'in:bulanan,tahunan'];
            $rules['tahun'] = ['required', 'integer', 'min:2020', 'max:2100'];
            $rules['bulan'] = ['required_if:tipe,bulanan', 'nullable', 'regex:/^(0?[1-9]|1[0-2])$/'];
        }

        return $request->validate($rules);
    }

    private function buildReportPayload(
        Request $request,
        array $validated,
        string $tipe,
        int $tahun,
        string $bulan,
        string $key,
        array $existing
    ): array {
        $kpis = [];
        foreach ($validated['kpi_utama'] as $kpi) {
            $nilai = (int) $kpi['nilai'];
            $id = $kpi['id'];
            $format = match ($id) {
                'pnbp' => 'Rp ' . number_format($nilai, 0, ',', '.'),
                'perusahaan' => $nilai . ' Perusahaan',
                'peserta' => number_format($nilai, 0, ',', '.') . ' Orang',
                'sosialisasi' => $nilai . ' Sesi',
                default => (string) $nilai,
            };

            $kpis[] = [
                'id' => $id,
                'label' => trim($kpi['label']),
                'nilai' => $nilai,
                'format' => $format,
                'keterangan' => trim($kpi['keterangan']),
            ];
        }

        $sasarans = [];
        foreach (array_values($validated['sasaran_strategis']) as $idx => $ss) {
            $target = (float) $ss['target'];
            $realisasi = (float) $ss['realisasi'];
            $persen = $target > 0 ? round(($realisasi / $target) * 100, 2) : 0.0;

            $sasarans[] = [
                'no' => $idx + 1,
                'sasaran' => trim($ss['sasaran']),
                'indikator' => trim($ss['indikator']),
                'target' => floor($target) == $target ? (int) $target : $target,
                'satuan' => trim($ss['satuan']),
                'realisasi' => floor($realisasi) == $realisasi ? (int) $realisasi : $realisasi,
                'persen' => $persen,
                'keterangan' => trim($ss['keterangan']),
            ];
        }

        $webinarCats = $validated['sebaran_peserta_webinar']['kategori'];
        $totalPeserta = array_sum(array_map(fn ($c) => (int) $c['jumlah'], $webinarCats));
        $normalizedCats = [];
        foreach ($webinarCats as $cat) {
            $jml = (int) $cat['jumlah'];
            $normalizedCats[] = [
                'label' => trim($cat['label']),
                'jumlah' => $jml,
                'persen' => $totalPeserta > 0 ? round(($jml / $totalPeserta) * 100, 1) : 0.0,
                'warna' => trim($cat['warna']),
            ];
        }

        $mitras = [];
        $periodeLabel = trim($validated['periode_label']);
        foreach (($validated['perusahaan_mitra'] ?? []) as $mIdx => $mitra) {
            $existingLogo = trim((string) ($mitra['logo_custom_existing'] ?? ''));
            $uploadedLogo = $request->file("mitra_logo_files.$mIdx");
            $logoPath = JsonContentStore::storeUploadedImage($uploadedLogo, 'mitra', $existingLogo);
            if ($logoPath !== $existingLogo && $existingLogo !== '') {
                JsonContentStore::deleteUploadedFile($existingLogo);
            }

            $mitras[] = [
                'id' => Str::slug($mitra['singkatan'] ?: $mitra['nama']) ?: ('mitra-' . ($mIdx + 1)),
                'nama' => trim($mitra['nama']),
                'singkatan' => trim($mitra['singkatan']),
                'domain' => trim((string) ($mitra['domain'] ?? '')),
                'logo_custom' => $logoPath,
                'bidang' => trim($mitra['bidang']),
                'layanan' => trim($mitra['layanan']),
                'lokasi' => trim($mitra['lokasi']),
                'periode' => $periodeLabel,
                'status' => trim($mitra['status']),
            ];
        }

        $result = [
            'id' => $key,
            'tipe' => $tipe,
            'tahun' => $tahun,
            'periode_label' => $periodeLabel,
            'badge_periode' => trim($validated['badge_periode']),
            'ringkasan_eksekutif' => [
                'judul' => trim($validated['ringkasan_eksekutif']['judul']),
                'deskripsi' => trim($validated['ringkasan_eksekutif']['deskripsi']),
            ],
            'kpi_utama' => $kpis,
            'sasaran_strategis' => $sasarans,
            'sebaran_peserta_webinar' => [
                'judul' => trim($validated['sebaran_peserta_webinar']['judul']),
                'total' => $totalPeserta,
                'kategori' => $normalizedCats,
            ],
            'perusahaan_mitra' => $mitras,
        ];

        if ($tipe === 'bulanan') {
            $result['bulan'] = $bulan;
        }

        return $result;
    }

    private function defaultTemplate(string $tipe): array
    {
        $tahun = (int) date('Y');
        $bulan = date('m');
        $namaBulan = CapaianKinerjaModel::getMonthNames()[$bulan] ?? 'Januari';
        $label = $tipe === 'tahunan' ? 'Tahun ' . $tahun : $namaBulan . ' ' . $tahun;

        return [
            'tipe' => $tipe,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'periode_label' => $label,
            'badge_periode' => $tipe === 'tahunan' ? 'Laporan Tahunan' : 'Laporan Bulanan',
            'ringkasan_eksekutif' => [
                'judul' => 'Capaian Kinerja Periode ' . $label,
                'deskripsi' => 'Pelaksanaan program keselamatan dan kesehatan kerja, realisasi pengujian teknis lingkungan kerja, pembinaan ketenagakerjaan, serta capaian PNBP Balai K3 Medan.',
            ],
            'kpi_utama' => [
                ['id' => 'pnbp', 'label' => 'Realisasi PNBP', 'nilai' => 0, 'keterangan' => 'Penerimaan jasa pengujian teknis K3'],
                ['id' => 'perusahaan', 'label' => 'Perusahaan Terlayani', 'nilai' => 0, 'keterangan' => 'Badan usaha terlayani uji lingkungan kerja'],
                ['id' => 'peserta', 'label' => 'Peserta Edukasi K3', 'nilai' => 0, 'keterangan' => 'Peserta sosialisasi & webinar K3'],
                ['id' => 'sosialisasi', 'label' => 'Kegiatan Sosialisasi', 'nilai' => 0, 'keterangan' => 'Sesi pembinaan tatap muka offline'],
            ],
            'sasaran_strategis' => [
                ['sasaran' => 'Terlaksananya Pelayanan Pengujian K3', 'indikator' => 'Jumlah obyek K3 yang mendapatkan layanan pengujian K3', 'target' => 350, 'satuan' => 'Badan Usaha', 'realisasi' => 0, 'keterangan' => '-'],
                ['sasaran' => 'Terlaksananya Pelayanan Pengujian K3', 'indikator' => 'Jumlah tenaga kerja yang ditingkatkan kapasitasnya atau memperoleh pembinaan K3', 'target' => 300, 'satuan' => 'Orang', 'realisasi' => 0, 'keterangan' => '-'],
                ['sasaran' => 'Terlaksananya Pelayanan Pengujian K3', 'indikator' => 'Jumlah obyek K3 yang mendapatkan pendampingan SMK3', 'target' => 20, 'satuan' => 'Obyek', 'realisasi' => 0, 'keterangan' => '-'],
                ['sasaran' => 'Terlaksananya Dukungan Manajemen Ditjen Binwasnaker dan K3', 'indikator' => 'Layanan Dukungan Manajemen Internal', 'target' => 1, 'satuan' => 'Layanan', 'realisasi' => 1, 'keterangan' => 'Terlaksana optimal.'],
            ],
            'sebaran_peserta_webinar' => [
                'judul' => 'Rincian Peserta Webinar Nasional (Toolbox Meeting)',
                'kategori' => [
                    ['label' => 'Instansi Pemerintah', 'jumlah' => 0, 'warna' => '#09377D'],
                    ['label' => 'Masyarakat Umum', 'jumlah' => 0, 'warna' => '#1E40AF'],
                    ['label' => 'Perusahaan', 'jumlah' => 0, 'warna' => '#2563EB'],
                    ['label' => 'Akademisi', 'jumlah' => 0, 'warna' => '#4F46E5'],
                    ['label' => 'Mahasiswa', 'jumlah' => 0, 'warna' => '#93C5FD'],
                ],
            ],
            'perusahaan_mitra' => [],
        ];
    }
}
