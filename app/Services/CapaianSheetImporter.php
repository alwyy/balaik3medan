<?php

namespace App\Services;

use App\Models\CapaianKinerjaModel;
use InvalidArgumentException;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

/**
 * CapaianSheetImporter
 * Backend service CMS untuk membaca file spreadsheet (.csv, .tsv, .xlsx),
 * menyaring kolom sensitif (biaya/perjadin/target pegawai/nama peserta),
 * mengelompokkan kegiatan & bulan secara otomatis, lalu menyimpannya ke CapaianKinerjaModel.
 */
class CapaianSheetImporter
{
    private const SENSITIVE_HEADER_KEYWORDS = [
        'biaya',
        'perjadin',
        'penyerapan',
        'anggaran',
        'target pegawai',
        'petugas',
        'nama peserta',
        'nik',
        'nip',
    ];

    private const TYPE_CONFIG = [
        'sosialisasi' => [
            'id' => 'sosialisasi',
            'label' => 'Sosialisasi',
            'judul' => 'Tabel Pelaksanaan Sosialisasi',
            'warna' => '#3B82F6',
        ],
        'toolbox' => [
            'id' => 'toolbox',
            'label' => 'Toolbox Meeting',
            'judul' => 'Tabel Kegiatan Toolbox Meeting',
            'warna' => '#F59E0B',
        ],
        'webinar' => [
            'id' => 'webinar',
            'label' => 'Webinar',
            'judul' => 'Tabel Kegiatan Webinar',
            'warna' => '#EF4444',
        ],
        'bimtek' => [
            'id' => 'bimtek',
            'label' => 'Bimtek',
            'judul' => 'Tabel Kegiatan Bimtek',
            'warna' => '#10B981',
        ],
    ];

    private const MONTH_ALIASES = [
        'jan' => 1, 'januari' => 1, 'january' => 1,
        'feb' => 2, 'februari' => 2, 'february' => 2,
        'mar' => 3, 'maret' => 3, 'march' => 3,
        'apr' => 4, 'april' => 4,
        'mei' => 5, 'may' => 5,
        'jun' => 6, 'juni' => 6, 'june' => 6,
        'jul' => 7, 'juli' => 7, 'july' => 7,
        'agu' => 8, 'ags' => 8, 'agustus' => 8, 'aug' => 8, 'august' => 8,
        'sep' => 9, 'sept' => 9, 'september' => 9,
        'okt' => 10, 'oktober' => 10, 'oct' => 10, 'october' => 10,
        'nov' => 11, 'november' => 11,
        'des' => 12, 'desember' => 12, 'dec' => 12, 'december' => 12,
    ];

    /**
     * Membaca file sheet untuk pratinjau & filter tanpa langsung menyimpan ke storage.
     */
    public function previewFile(string $filePath, array $options = []): array
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new InvalidArgumentException('File sheet tidak ditemukan atau tidak dapat dibaca.');
        }

        $ext = strtolower((string) ($options['extension'] ?? pathinfo($filePath, PATHINFO_EXTENSION)));
        $sheets = match ($ext) {
            'csv', 'tsv', 'txt' => ['data' => $this->parseDelimitedFile($filePath)],
            'xlsx' => $this->parseXlsxFile($filePath),
            default => throw new InvalidArgumentException('Format file tidak didukung. Gunakan .xlsx, .csv, atau .tsv.'),
        };

        $strippedColumns = [];
        foreach ($sheets as $rawRows) {
            if (!empty($rawRows[0]) && is_array($rawRows[0])) {
                foreach ($rawRows[0] as $h) {
                    $hStr = trim((string) $h);
                    if ($hStr !== '' && $this->isSensitiveHeader($hStr)) {
                        $strippedColumns[$hStr] = true;
                    }
                }
            }
        }

        $report = $this->buildReportFromSheets($sheets, $options);
        $months = [];
        foreach ($report['tabel_kegiatan'] ?? [] as $tbl) {
            foreach ($tbl['row_months'] ?? [] as $m) {
                $mInt = (int) $m;
                if ($mInt >= 1 && $mInt <= 12) {
                    $months[$mInt] = true;
                }
            }
        }
        $monthList = array_keys($months);
        sort($monthList);

        return [
            'status' => 'preview',
            'report' => $report,
            'stripped_columns' => array_keys($strippedColumns),
            'available_months' => $monthList,
        ];
    }

    /**
     * Menyimpan laporan hasil pratinjau (beserta pemecahan laporan bulanan jika tahunan).
     */
    public function commitReport(array $report, array $options = []): array
    {
        $tipe = ($options['tipe'] ?? ($report['tipe'] ?? 'tahunan')) === 'bulanan' ? 'bulanan' : 'tahunan';
        $tahun = (int) ($options['tahun'] ?? ($report['tahun'] ?? date('Y')));
        $bulan = sprintf('%02d', (int) ($options['bulan'] ?? ($report['bulan'] ?? 1)));
        $key = $tipe === 'tahunan' ? (string) $tahun : sprintf('%d-%s', $tahun, $bulan);

        $saved = CapaianKinerjaModel::pushReport($tipe, $key, $report);
        if (!$saved) {
            throw new RuntimeException('Gagal menyimpan hasil impor ke penyimpanan data capaian kinerja.');
        }

        $monthlyKeys = [];
        if ($tipe === 'tahunan') {
            $monthlyReports = $this->buildMonthlyReportsFromYearly($report);
            foreach ($monthlyReports as $mKey => $mReport) {
                if (CapaianKinerjaModel::pushReport('bulanan', $mKey, $mReport)) {
                    $monthlyKeys[] = $mKey;
                }
            }
        }

        return [
            'status' => 'ok',
            'tipe' => $tipe,
            'key' => $key,
            'monthly_keys' => $monthlyKeys,
            'periode_label' => $report['periode_label'] ?? ('Tahun ' . $tahun),
            'total_kegiatan' => $report['sebaran_peserta_webinar']['total'] ?? 0,
            'total_peserta' => $report['kpi_utama'][1]['nilai'] ?? 0,
            'tabel_count' => count($report['tabel_kegiatan'] ?? []),
        ];
    }

    /**
     * Membaca file sheet dan langsung menyimpan hasilnya ke storage laporan.
     */
    public function importFile(string $filePath, array $options = []): array
    {
        $preview = $this->previewFile($filePath, $options);
        return $this->commitReport($preview['report'], $options);
    }

    /**
     * Mengubah array sheet [sheetName => rows[]] menjadi struktur laporan lengkap.
     */
    public function buildReportFromSheets(array $sheets, array $options = []): array
    {
        $tahun = (int) ($options['tahun'] ?? date('Y'));
        $periodeLabel = trim((string) ($options['periode_label'] ?? ('Tahun ' . $tahun)));
        $tipe = ($options['tipe'] ?? 'tahunan') === 'bulanan' ? 'bulanan' : 'tahunan';

        $grouped = [];
        foreach (array_keys(self::TYPE_CONFIG) as $k) {
            $grouped[$k] = [
                'headers' => [],
                'records' => [],
            ];
        }

        foreach ($sheets as $sheetName => $rawRows) {
            if (count($rawRows) < 2) {
                continue;
            }

            $headers = array_map(fn ($h) => trim((string) $h), $rawRows[0]);
            $sheetType = $this->detectActivityType((string) $sheetName);
            $typeColIdx = $this->findColumnIndex($headers, ['jenis', 'jenis kegiatan', 'kategori', 'program']);

            for ($i = 1; $i < count($rawRows); $i++) {
                $row = $rawRows[$i];
                if ($this->isEmptyRow($row)) {
                    continue;
                }

                $rowType = $sheetType;
                if ($rowType === null && $typeColIdx !== null) {
                    $rowType = $this->detectActivityType((string) ($row[$typeColIdx] ?? ''));
                }
                if ($rowType === null) {
                    $rowType = 'sosialisasi';
                }

                if (empty($grouped[$rowType]['headers'])) {
                    $grouped[$rowType]['headers'] = $headers;
                }
                $grouped[$rowType]['records'][] = $row;
            }
        }

        $tabelKegiatan = [];
        $summaryByType = [];
        $companySamples = [];
        $totalAllKegiatan = 0;
        $totalAllPeserta = 0;

        foreach (self::TYPE_CONFIG as $typeKey => $cfg) {
            $headers = $grouped[$typeKey]['headers'];
            $records = $grouped[$typeKey]['records'];
            if (empty($records)) {
                continue;
            }

            $visibleCols = [];
            $monthColIdx = $this->findColumnIndex($headers, ['bulan', 'month']);
            $dateColIdx = $this->findColumnIndex($headers, ['tanggal', 'tgl', 'date']);
            $pesertaColRawIdx = $this->findColumnIndex($headers, ['jumlah peserta', 'peserta', 'total peserta']);
            $companyColRawIdx = $this->findColumnIndex($headers, ['nama perusahaan', 'perusahaan', 'lokasi / perusahaan', 'lokasi', 'instansi']);
            $judulColRawIdx = $this->findColumnIndex($headers, ['judul kegiatan', 'judul', 'topik / judul', 'topik']);

            foreach ($headers as $idx => $hName) {
                if ($hName === '' || $this->isSensitiveHeader($hName)) {
                    continue;
                }
                $norm = strtolower($hName);
                if (in_array($norm, ['jenis', 'jenis kegiatan', 'kategori', 'program', 'bulan', 'month'], true)) {
                    continue;
                }
                $visibleCols[] = $idx;
            }

            if (empty($visibleCols)) {
                continue;
            }

            $outHeaders = array_map(fn ($idx) => $headers[$idx], $visibleCols);
            $pesertaOutIdx = $pesertaColRawIdx !== null ? array_search($pesertaColRawIdx, $visibleCols, true) : false;

            $outRows = [];
            $rowMonths = [];
            $typePesertaSum = 0;

            foreach ($records as $rec) {
                $monthNum = 0;
                if ($monthColIdx !== null && isset($rec[$monthColIdx])) {
                    $monthNum = $this->extractMonth((string) $rec[$monthColIdx]);
                }
                if ($monthNum === 0 && $dateColIdx !== null && isset($rec[$dateColIdx])) {
                    $monthNum = $this->extractMonth((string) $rec[$dateColIdx]);
                }

                $outRow = [];
                foreach ($visibleCols as $cIdx) {
                    $outRow[] = trim((string) ($rec[$cIdx] ?? ''));
                }

                if ($pesertaColRawIdx !== null) {
                    $rawNum = preg_replace('/[^\d]/', '', (string) ($rec[$pesertaColRawIdx] ?? '0'));
                    $typePesertaSum += (int) $rawNum;
                }

                if (count($companySamples) < 6 && $companyColRawIdx !== null) {
                    $compName = trim((string) ($rec[$companyColRawIdx] ?? ''));
                    if ($compName !== '' && !isset($companySamples[$compName])) {
                        $layanan = $judulColRawIdx !== null ? trim((string) ($rec[$judulColRawIdx] ?? $cfg['label'])) : $cfg['label'];
                        $companySamples[$compName] = [
                            'id' => preg_replace('/[^a-z0-9]+/', '', strtolower($compName)) ?: 'mitra',
                            'nama' => $compName,
                            'singkatan' => $compName,
                            'domain' => '',
                            'logo_custom' => '',
                            'bidang' => 'Mitra Pembinaan K3',
                            'layanan' => $cfg['label'] . ($layanan !== '' ? ' - ' . $layanan : ''),
                            'lokasi' => 'Sumatera Utara',
                            'periode' => $periodeLabel,
                            'status' => 'Selesai',
                        ];
                    }
                }

                $outRows[] = $outRow;
                $rowMonths[] = $monthNum;
            }

            $typeKegiatanCount = count($outRows);
            $totalAllKegiatan += $typeKegiatanCount;
            $totalAllPeserta += $typePesertaSum;

            $summaryByType[$typeKey] = [
                'label' => $cfg['label'],
                'jumlah' => $typeKegiatanCount,
                'peserta' => $typePesertaSum,
                'warna' => $cfg['warna'],
            ];

            $tabelKegiatan[] = [
                'id' => $cfg['id'],
                'judul' => $cfg['judul'],
                'total_kegiatan' => $typeKegiatanCount,
                'total_peserta' => $typePesertaSum,
                'peserta_col_index' => $pesertaOutIdx !== false ? $pesertaOutIdx : null,
                'catatan' => 'Data terimpor otomatis (' . $periodeLabel . ')',
                'kolom' => $outHeaders,
                'row_months' => $rowMonths,
                'rows' => $outRows,
            ];
        }

        if ($totalAllKegiatan === 0) {
            throw new InvalidArgumentException('Tidak ada baris data kegiatan yang valid di dalam file sheet.');
        }

        $kategoriSebaran = [];
        foreach ($summaryByType as $item) {
            $kategoriSebaran[] = [
                'label' => $item['label'],
                'jumlah' => $item['jumlah'],
                'peserta' => $item['peserta'],
                'persen' => round(($item['jumlah'] / $totalAllKegiatan) * 100, 1),
                'warna' => $item['warna'],
            ];
        }

        $sosCount = $summaryByType['sosialisasi']['jumlah'] ?? 0;
        $sosPeserta = $summaryByType['sosialisasi']['peserta'] ?? 0;
        $otherCount = $totalAllKegiatan - $sosCount;
        $otherPeserta = $totalAllPeserta - $sosPeserta;

        return [
            'id' => $tipe === 'tahunan' ? (string) $tahun : sprintf('%d-%02d', $tahun, (int) ($options['bulan'] ?? 1)),
            'tipe' => $tipe,
            'tahun' => $tahun,
            'periode_label' => $periodeLabel,
            'badge_periode' => $tipe === 'tahunan' ? 'Rekapitulasi ' . $tahun : 'Laporan Bulanan',
            'ringkasan_eksekutif' => [
                'judul' => 'Capaian Pelaksanaan Kegiatan K3 (' . $periodeLabel . ')',
                'deskripsi' => 'Rekapitulasi pelaksanaan program pembinaan, edukasi, dan sosialisasi Keselamatan dan Kesehatan Kerja (K3) Balai K3 Medan.',
            ],
            'kpi_utama' => [
                [
                    'id' => 'total_kegiatan',
                    'label' => 'Total Kegiatan Terlaksana',
                    'nilai' => $totalAllKegiatan,
                    'format' => number_format($totalAllKegiatan, 0, ',', '.') . ' Kegiatan',
                    'keterangan' => 'Akumulasi seluruh program kegiatan K3',
                ],
                [
                    'id' => 'total_peserta',
                    'label' => 'Total Peserta Edukasi K3',
                    'nilai' => $totalAllPeserta,
                    'format' => number_format($totalAllPeserta, 0, ',', '.') . ' Peserta',
                    'keterangan' => 'Akumulasi peserta seluruh program pembinaan K3',
                ],
                [
                    'id' => 'sosialisasi',
                    'label' => 'Kegiatan Sosialisasi',
                    'nilai' => $sosCount,
                    'format' => number_format($sosCount, 0, ',', '.') . ' Kegiatan',
                    'keterangan' => number_format($sosPeserta, 0, ',', '.') . ' peserta dari perusahaan dan instansi',
                ],
                [
                    'id' => 'edukasi_teknis',
                    'label' => 'Toolbox, Webinar & Bimtek',
                    'nilai' => $otherCount,
                    'format' => number_format($otherCount, 0, ',', '.') . ' Kegiatan',
                    'keterangan' => number_format($otherPeserta, 0, ',', '.') . ' peserta program edukasi teknis',
                ],
            ],
            'sasaran_strategis' => [],
            'sebaran_peserta_webinar' => [
                'judul' => 'Jumlah Kegiatan Terlaksana',
                'satuan' => 'Kegiatan',
                'total' => $totalAllKegiatan,
                'kategori' => $kategoriSebaran,
            ],
            'tabel_kegiatan' => $tabelKegiatan,
            'perusahaan_mitra' => array_values($companySamples),
        ];
    }

    /**
     * Memecah laporan tahunan menjadi laporan bulanan (YYYY-MM) berdasarkan row_months.
     */
    public function buildMonthlyReportsFromYearly(array $yearlyReport): array
    {
        $tahun = (int) ($yearlyReport['tahun'] ?? date('Y'));
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $monthsFound = [];
        foreach ($yearlyReport['tabel_kegiatan'] ?? [] as $tbl) {
            foreach ($tbl['row_months'] ?? [] as $m) {
                $mInt = (int) $m;
                if ($mInt >= 1 && $mInt <= 12) {
                    $monthsFound[$mInt] = true;
                }
            }
        }
        ksort($monthsFound);

        $colorMap = [];
        foreach (self::TYPE_CONFIG as $cfg) {
            $colorMap[$cfg['id']] = ['label' => $cfg['label'], 'warna' => $cfg['warna']];
        }

        $monthlyReports = [];
        foreach (array_keys($monthsFound) as $mNum) {
            $blnStr = sprintf('%02d', $mNum);
            $key = sprintf('%d-%s', $tahun, $blnStr);
            $periodeLabel = ($namaBulan[$mNum] ?? ('Bulan ' . $mNum)) . ' ' . $tahun;

            $tabelBulan = [];
            $summaryByType = [];
            $totalKeg = 0;
            $totalPes = 0;

            foreach ($yearlyReport['tabel_kegiatan'] ?? [] as $tbl) {
                $rowMonths = $tbl['row_months'] ?? [];
                $rows = $tbl['rows'] ?? [];
                $filteredRows = [];
                $filteredMonths = [];

                foreach ($rows as $idx => $row) {
                    if ((int) ($rowMonths[$idx] ?? 0) === $mNum) {
                        $filteredRows[] = $row;
                        $filteredMonths[] = $mNum;
                    }
                }

                if (empty($filteredRows)) {
                    continue;
                }

                $typeId = (string) ($tbl['id'] ?? 'kegiatan');
                $pesertaIdx = isset($tbl['peserta_col_index']) && is_numeric($tbl['peserta_col_index'])
                    ? (int) $tbl['peserta_col_index']
                    : null;

                $kegCount = ($typeId === 'bimtek') ? 1 : count($filteredRows);
                $pesSum = 0;
                if ($pesertaIdx !== null) {
                    foreach ($filteredRows as $r) {
                        $pesSum += (int) preg_replace('/[^\d]/', '', (string) ($r[$pesertaIdx] ?? '0'));
                    }
                } elseif ($typeId === 'bimtek') {
                    $pesSum = (int) ($tbl['total_peserta'] ?? 0);
                }

                $totalKeg += $kegCount;
                $totalPes += $pesSum;

                $metaCfg = $colorMap[$typeId] ?? ['label' => ucfirst($typeId), 'warna' => '#09377D'];
                $summaryByType[] = [
                    'label' => $metaCfg['label'],
                    'jumlah' => $kegCount,
                    'peserta' => $pesSum,
                    'warna' => $metaCfg['warna'],
                ];

                $tabelBulan[] = [
                    'id' => $typeId,
                    'judul' => $tbl['judul'] ?? ('Tabel ' . $metaCfg['label']),
                    'total_kegiatan' => $kegCount,
                    'total_peserta' => $pesSum,
                    'peserta_col_index' => $pesertaIdx,
                    'catatan' => 'Periode ' . $periodeLabel,
                    'kolom' => $tbl['kolom'] ?? [],
                    'row_months' => $filteredMonths,
                    'rows' => $filteredRows,
                ];
            }

            if ($totalKeg === 0) {
                continue;
            }

            $kategoriSebaran = [];
            $sosCount = 0;
            $sosPes = 0;
            foreach ($summaryByType as $item) {
                if (strtolower($item['label']) === 'sosialisasi') {
                    $sosCount = $item['jumlah'];
                    $sosPes = $item['peserta'];
                }
                $kategoriSebaran[] = [
                    'label' => $item['label'],
                    'jumlah' => $item['jumlah'],
                    'peserta' => $item['peserta'],
                    'persen' => round(($item['jumlah'] / $totalKeg) * 100, 1),
                    'warna' => $item['warna'],
                ];
            }

            $otherCount = $totalKeg - $sosCount;
            $otherPes = $totalPes - $sosPes;

            $monthlyReports[$key] = [
                'id' => $key,
                'tipe' => 'bulanan',
                'tahun' => $tahun,
                'bulan' => $blnStr,
                'periode_label' => $periodeLabel,
                'badge_periode' => 'Laporan Bulanan',
                'ringkasan_eksekutif' => [
                    'judul' => 'Capaian Kinerja Periode ' . $periodeLabel,
                    'deskripsi' => 'Rekapitulasi pelaksanaan kegiatan pembinaan, edukasi, dan sosialisasi K3 Balai K3 Medan periode ' . $periodeLabel . '.',
                ],
                'kpi_utama' => [
                    [
                        'id' => 'total_kegiatan',
                        'label' => 'Total Kegiatan Terlaksana',
                        'nilai' => $totalKeg,
                        'format' => number_format($totalKeg, 0, ',', '.') . ' Kegiatan',
                        'keterangan' => 'Kegiatan terlaksana pada ' . $periodeLabel,
                    ],
                    [
                        'id' => 'total_peserta',
                        'label' => 'Total Peserta Edukasi K3',
                        'nilai' => $totalPes,
                        'format' => number_format($totalPes, 0, ',', '.') . ' Peserta',
                        'keterangan' => 'Akumulasi peserta pada ' . $periodeLabel,
                    ],
                    [
                        'id' => 'sosialisasi',
                        'label' => 'Kegiatan Sosialisasi',
                        'nilai' => $sosCount,
                        'format' => number_format($sosCount, 0, ',', '.') . ' Kegiatan',
                        'keterangan' => number_format($sosPes, 0, ',', '.') . ' peserta sosialisasi',
                    ],
                    [
                        'id' => 'edukasi_teknis',
                        'label' => 'Toolbox, Webinar & Bimtek',
                        'nilai' => $otherCount,
                        'format' => number_format($otherCount, 0, ',', '.') . ' Kegiatan',
                        'keterangan' => number_format($otherPes, 0, ',', '.') . ' peserta edukasi teknis',
                    ],
                ],
                'sasaran_strategis' => [],
                'sebaran_peserta_webinar' => [
                    'judul' => 'Jumlah Kegiatan Terlaksana',
                    'satuan' => 'Kegiatan',
                    'total' => $totalKeg,
                    'kategori' => $kategoriSebaran,
                ],
                'tabel_kegiatan' => $tabelBulan,
                'perusahaan_mitra' => [],
            ];
        }

        return $monthlyReports;
    }

    public function isSensitiveHeader(string $header): bool
    {
        $norm = strtolower(trim($header));
        foreach (self::SENSITIVE_HEADER_KEYWORDS as $kw) {
            if (str_contains($norm, $kw)) {
                return true;
            }
        }
        return false;
    }

    public function extractMonth(string $value): int
    {
        $clean = trim($value);
        if ($clean === '') {
            return 0;
        }

        if (preg_match('/^\d{1,2}$/', $clean)) {
            $m = (int) $clean;
            return ($m >= 1 && $m <= 12) ? $m : 0;
        }

        if (preg_match('/^\d{4}-(\d{2})-\d{2}/', $clean, $matches)) {
            $m = (int) $matches[1];
            return ($m >= 1 && $m <= 12) ? $m : 0;
        }

        if (preg_match('/^\d{1,2}[\/\-](\d{1,2})[\/\-]\d{2,4}$/', $clean, $matches)) {
            $m = (int) $matches[1];
            return ($m >= 1 && $m <= 12) ? $m : 0;
        }

        $lower = strtolower($clean);
        foreach (self::MONTH_ALIASES as $alias => $num) {
            if (preg_match('/\b' . preg_quote($alias, '/') . '\b/i', $lower)) {
                return $num;
            }
        }

        return 0;
    }

    private function detectActivityType(string $text): ?string
    {
        $norm = strtolower(trim($text));
        if (str_contains($norm, 'toolbox')) {
            return 'toolbox';
        }
        if (str_contains($norm, 'webinar')) {
            return 'webinar';
        }
        if (str_contains($norm, 'bimtek') || str_contains($norm, 'bimbingan')) {
            return 'bimtek';
        }
        if (str_contains($norm, 'sosialisasi')) {
            return 'sosialisasi';
        }
        return null;
    }

    private function findColumnIndex(array $headers, array $candidates): ?int
    {
        foreach ($headers as $idx => $header) {
            $norm = strtolower(trim($header));
            foreach ($candidates as $cand) {
                if ($norm === $cand) {
                    return $idx;
                }
            }
        }
        return null;
    }

    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }

    private function parseDelimitedFile(string $filePath): array
    {
        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Gagal membuka file CSV/TSV.');
        }

        $firstLine = fgets($handle) ?: '';
        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
        rewind($handle);

        $delimiter = ',';
        if (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
            $delimiter = "\t";
        } elseif (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        }

        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (!empty($data)) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
            }
            $rows[] = $data;
        }
        fclose($handle);

        return $rows;
    }

    private function parseXlsxFile(string $filePath): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive diperlukan untuk membaca file .xlsx.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new InvalidArgumentException('File .xlsx tidak valid atau rusak.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = @simplexml_load_string($sharedXml);
            if ($xml instanceof SimpleXMLElement) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) ($run->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        $sheetNames = [];
        $wbXml = $zip->getFromName('xl/workbook.xml');
        if ($wbXml !== false) {
            $wb = @simplexml_load_string($wbXml);
            if ($wb instanceof SimpleXMLElement && isset($wb->sheets->sheet)) {
                foreach ($wb->sheets->sheet as $sheet) {
                    $sheetNames[] = (string) ($sheet['name'] ?? ('Sheet' . (count($sheetNames) + 1)));
                }
            }
        }

        $sheets = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = (string) $zip->getNameIndex($i);
            if (!preg_match('#^xl/worksheets/sheet(\d+)\.xml$#', $name, $m)) {
                continue;
            }
            $sheetIndex = ((int) $m[1]) - 1;
            $sheetLabel = $sheetNames[$sheetIndex] ?? ('Sheet' . ($sheetIndex + 1));
            $sheetXml = $zip->getFromIndex($i);
            if ($sheetXml === false) {
                continue;
            }
            $sheets[$sheetLabel] = $this->parseXlsxWorksheetXml($sheetXml, $sharedStrings);
        }

        $zip->close();

        if (empty($sheets)) {
            throw new InvalidArgumentException('Tidak ditemukan worksheet di dalam file .xlsx.');
        }

        return $sheets;
    }

    private function parseXlsxWorksheetXml(string $xmlContent, array $sharedStrings): array
    {
        $xml = @simplexml_load_string($xmlContent);
        if (!$xml instanceof SimpleXMLElement || !isset($xml->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $rowCells = [];
            $maxCol = -1;
            foreach ($rowNode->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colIdx = $ref !== '' ? $this->columnRefToIndex($ref) : ($maxCol + 1);
                $maxCol = max($maxCol, $colIdx);

                $type = (string) ($cell['t'] ?? '');
                $val = '';
                if ($type === 's') {
                    $strIdx = (int) ($cell->v ?? 0);
                    $val = $sharedStrings[$strIdx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($cell->is->t ?? '');
                } else {
                    $val = (string) ($cell->v ?? '');
                }
                $rowCells[$colIdx] = $val;
            }

            if ($maxCol >= 0) {
                $normalized = [];
                for ($c = 0; $c <= $maxCol; $c++) {
                    $normalized[] = $rowCells[$c] ?? '';
                }
                $rows[] = $normalized;
            }
        }

        return $rows;
    }

    private function columnRefToIndex(string $cellRef): int
    {
        if (!preg_match('/^([A-Z]+)/i', $cellRef, $m)) {
            return 0;
        }
        $letters = strtoupper($m[1]);
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $index - 1);
    }
}
