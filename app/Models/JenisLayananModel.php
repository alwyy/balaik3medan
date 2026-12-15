<?php

namespace App\Models;

use App\Support\JsonDataStore;
use DateTimeImmutable;
use DateTimeZone;

/**
 * JenisLayananModel
 * Model & Data Access Layer untuk menu Jenis Layanan Balai K3 Medan.
 * Terhubung ke storage/app/data/jenis_layanan.json (seed dari data/jenis_layanan.json).
 */
class JenisLayananModel
{
    private const DATA_FILE = 'jenis_layanan.json';
    private static ?string $customDataFile = null;

    public static function setDataFile(?string $path): void
    {
        self::$customDataFile = $path;
    }

    /**
     * Membaca seluruh data layanan dari penyimpanan CMS / JSON.
     */
    public static function getData(): array
    {
        if (self::$customDataFile !== null) {
            if (!file_exists(self::$customDataFile)) {
                return [];
            }
            $decoded = json_decode((string) file_get_contents(self::$customDataFile), true);
            return is_array($decoded) ? $decoded : [];
        }
        return JsonDataStore::read(self::DATA_FILE, []);
    }

    /**
     * Menghitung status akreditasi KAN LP-812-IDN berdasarkan tanggal berlaku.
     */
    public static function getKanAccreditationStatus(?DateTimeImmutable $referenceDate = null): array
    {
        $kan = config('layanan.kan', [
            'code' => 'KAN LP-812-IDN',
            'standard' => 'SNI ISO/IEC 17025:2017',
            'valid_until' => '2027-05-22',
            'valid_until_label' => '22 Mei 2027',
        ]);

        $tz = new DateTimeZone('Asia/Jakarta');
        $today = $referenceDate ?? new DateTimeImmutable('today', $tz);
        $expiry = new DateTimeImmutable((string) ($kan['valid_until'] ?? '2027-05-22'), $tz);
        $isExpired = $today > $expiry;

        return [
            'code' => (string) ($kan['code'] ?? 'KAN LP-812-IDN'),
            'standard' => (string) ($kan['standard'] ?? 'SNI ISO/IEC 17025:2017'),
            'valid_until' => (string) ($kan['valid_until'] ?? '2027-05-22'),
            'valid_until_label' => (string) ($kan['valid_until_label'] ?? '22 Mei 2027'),
            'is_valid' => !$isExpired,
            'status_label' => $isExpired ? 'Perlu diperbarui' : 'Berlaku',
        ];
    }

    /**
     * Mengambil metadata layanan.
     */
    public static function getMeta(): array
    {
        $data = self::getData();
        return $data['meta'] ?? [
            'title' => 'Jenis Layanan K3 – Balai K3 Medan',
            'deskripsi' => 'Layanan teknis pengujian lingkungan kerja, pemeriksaan kesehatan kerja, pelatihan, dan konsultasi K3.',
            'status' => 'Aktif Terintegrasi',
        ];
    }

    /**
     * Mengambil daftar kategori utama (kelompok besar: Lingkungan Kerja, Kesehatan Pekerja, Lingkungan Hidup & Air, Pembinaan & Konsultasi).
     */
    public static function getMainCategories(): array
    {
        $data = self::getData();
        $rawMain = $data['kategori_utama'] ?? [];
        $result = [
            [
                'id' => 'all',
                'slug' => 'all',
                'nama' => 'Semua Bidang',
                'deskripsi' => 'Seluruh layanan pengujian, kesehatan pekerja, lingkungan hidup, dan pembinaan K3.',
            ],
        ];

        foreach ($rawMain as $cat) {
            if (!is_array($cat)) {
                continue;
            }
            $id = (string) ($cat['slug'] ?? ($cat['id'] ?? ''));
            $nama = (string) ($cat['nama'] ?? '');
            if ($id !== '' && $nama !== '') {
                $result[] = [
                    'id' => $id,
                    'slug' => $id,
                    'nama' => $nama,
                    'deskripsi' => (string) ($cat['deskripsi'] ?? ''),
                ];
            }
        }

        return $result;
    }

    /**
     * Mengambil daftar subkategori dinamis beserta referensi kategori utamanya.
     */
    public static function getCategories(): array
    {
        $data = self::getData();
        $predefined = $data['kategori_list'] ?? [];
        $services = $data['layanan'] ?? [];
        $mainMap = [];
        foreach (($data['kategori_utama'] ?? []) as $mc) {
            $mId = (string) ($mc['slug'] ?? ($mc['id'] ?? ''));
            if ($mId !== '') {
                $mainMap[$mId] = (string) ($mc['nama'] ?? $mId);
            }
        }

        $result = [
            [
                'id' => 'all',
                'slug' => 'all',
                'nama' => 'Semua Subkategori',
                'parent' => 'all',
                'parent_nama' => 'Semua Bidang',
            ],
        ];
        $seen = ['all' => true];

        foreach ($predefined as $cat) {
            $id = (string) ($cat['slug'] ?? ($cat['id'] ?? ''));
            $nama = (string) ($cat['nama'] ?? '');
            $parent = (string) ($cat['parent'] ?? 'lainnya');
            if ($id !== '' && $nama !== '' && !isset($seen[$id])) {
                $seen[$id] = true;
                $result[] = [
                    'id' => $id,
                    'slug' => $id,
                    'nama' => $nama,
                    'parent' => $parent,
                    'parent_nama' => $mainMap[$parent] ?? ucwords(str_replace('-', ' ', $parent)),
                ];
            }
        }

        foreach ($services as $srv) {
            $catId = (string) ($srv['kategori'] ?? ($srv['kategori_id'] ?? 'umum'));
            $catName = (string) ($srv['kategori_nama'] ?? ucwords(str_replace('-', ' ', $catId)));
            $parent = (string) ($srv['kategori_utama'] ?? 'lainnya');
            if (!isset($seen[$catId])) {
                $seen[$catId] = true;
                $result[] = [
                    'id' => $catId,
                    'slug' => $catId,
                    'nama' => $catName,
                    'parent' => $parent,
                    'parent_nama' => $mainMap[$parent] ?? ucwords(str_replace('-', ' ', $parent)),
                ];
            }
        }

        return $result;
    }

    /**
     * Mengambil peta [kategori_slug => nama].
     */
    public static function getCategoryNameMap(): array
    {
        $map = [];
        foreach (self::getCategories() as $cat) {
            $map[$cat['id']] = $cat['nama'];
        }
        return $map;
    }

    /**
     * Mengambil peta [subkategori_slug => ['parent' => ..., 'parent_nama' => ...]].
     */
    public static function getSubcategoryParentMap(): array
    {
        $map = [];
        foreach (self::getCategories() as $cat) {
            if ($cat['id'] === 'all') {
                continue;
            }
            $map[$cat['id']] = [
                'parent' => (string) ($cat['parent'] ?? 'lainnya'),
                'parent_nama' => (string) ($cat['parent_nama'] ?? 'Lainnya'),
            ];
        }
        return $map;
    }

    /**
     * Menormalisasi struktur item layanan agar kompatibel dengan format baru maupun lama.
     */
    public static function normalizeService(array $item, array $categoryMap = [], array $parentMap = []): array
    {
        $slug = (string) ($item['slug'] ?? ($item['id'] ?? ''));
        $kategori = (string) ($item['kategori'] ?? ($item['kategori_id'] ?? 'umum'));
        $nama = (string) ($item['nama'] ?? ($item['judul'] ?? ''));
        $deskripsi = (string) ($item['deskripsi'] ?? ($item['ringkasan'] ?? ''));
        $kategoriNama = (string) ($item['kategori_nama'] ?? ($categoryMap[$kategori] ?? ucwords(str_replace('-', ' ', $kategori))));
        $parentInfo = $parentMap[$kategori] ?? ['parent' => 'lainnya', 'parent_nama' => 'Lainnya'];
        $kategoriUtama = (string) ($item['kategori_utama'] ?? $parentInfo['parent']);
        $kategoriUtamaNama = (string) ($item['kategori_utama_nama'] ?? $parentInfo['parent_nama']);

        $rawParams = $item['parameter'] ?? ($item['lingkup_parameter'] ?? []);
        $parameters = [];
        foreach ($rawParams as $p) {
            if (is_array($p)) {
                $parameters[] = [
                    'nama' => (string) ($p['nama'] ?? ''),
                    'metode' => $p['metode'] ?? null,
                    'kan' => (bool) ($p['kan'] ?? false),
                    'catatan' => $p['catatan'] ?? null,
                ];
            } elseif (is_string($p) && $p !== '') {
                $parameters[] = [
                    'nama' => $p,
                    'metode' => null,
                    'kan' => false,
                    'catatan' => null,
                ];
            }
        }

        return array_merge($item, [
            'id' => $slug,
            'slug' => $slug,
            'kategori' => $kategori,
            'kategori_id' => $kategori,
            'kategori_nama' => $kategoriNama,
            'kategori_utama' => $kategoriUtama,
            'kategori_utama_nama' => $kategoriUtamaNama,
            'nama' => $nama,
            'judul' => $nama,
            'deskripsi' => $deskripsi,
            'ringkasan' => $deskripsi,
            'dasar_hukum' => $item['dasar_hukum'] ?? null,
            'metode' => $item['metode'] ?? null,
            'terakreditasi_kan' => (bool) ($item['terakreditasi_kan'] ?? false),
            'unggulan' => (bool) ($item['unggulan'] ?? false),
            'parameter' => $parameters,
            'persyaratan' => $item['persyaratan'] ?? null,
            'hasil_dokumen' => $item['hasil_dokumen'] ?? null,
            'estimasi_waktu' => $item['estimasi_waktu'] ?? null,
            'alur' => (string) ($item['alur'] ?? 'pengujian'),
            'action' => is_array($item['action'] ?? null) ? $item['action'] : [
                'mode' => 'external_gateway',
                'enabled' => false,
                'label' => 'Ajukan Permohonan',
                'target_key' => 'pengujian',
                'status' => 'development',
            ],
        ]);
    }

    /**
     * Mengambil daftar layanan dengan opsi filter subkategori, kategori utama, kata kunci, dan status KAN.
     */
    public static function getServices(?string $categoryId = null, ?string $keyword = null, bool $onlyKan = false, ?string $mainCategoryId = null): array
    {
        $data = self::getData();
        $rawServices = $data['layanan'] ?? [];
        $categoryMap = self::getCategoryNameMap();
        $parentMap = self::getSubcategoryParentMap();

        $services = array_map(
            static fn (array $item): array => self::normalizeService($item, $categoryMap, $parentMap),
            array_filter($rawServices, 'is_array')
        );

        if (!empty($mainCategoryId) && $mainCategoryId !== 'all') {
            $services = array_values(array_filter($services, static function ($item) use ($mainCategoryId) {
                return $item['kategori_utama'] === $mainCategoryId;
            }));
        }

        if (!empty($categoryId) && $categoryId !== 'all') {
            $services = array_values(array_filter($services, static function ($item) use ($categoryId) {
                return $item['kategori'] === $categoryId;
            }));
        }

        if ($onlyKan) {
            $services = array_values(array_filter($services, static function ($item) {
                return !empty($item['terakreditasi_kan']);
            }));
        }

        if (!empty($keyword)) {
            $kw = mb_strtolower(trim($keyword));
            $services = array_values(array_filter($services, static function ($item) use ($kw) {
                $paramNames = array_map(static fn ($p) => $p['nama'] . ' ' . ($p['metode'] ?? ''), $item['parameter']);
                $searchContent = mb_strtolower(
                    $item['nama'] . ' ' .
                    $item['deskripsi'] . ' ' .
                    $item['kategori_nama'] . ' ' .
                    $item['kategori_utama_nama'] . ' ' .
                    ($item['metode'] ?? '') . ' ' .
                    implode(' ', $paramNames)
                );
                return str_contains($searchContent, $kw);
            }));
        }

        return array_values($services);
    }

    /**
     * Mengelompokkan layanan berdasarkan Kategori Utama -> Subkategori -> Layanan.
     */
    public static function getGroupedCatalog(): array
    {
        $mainCategories = array_values(array_filter(
            self::getMainCategories(),
            static fn (array $mc): bool => ($mc['id'] ?? '') !== 'all'
        ));
        $subCategories = array_values(array_filter(
            self::getCategories(),
            static fn (array $sc): bool => ($sc['id'] ?? '') !== 'all'
        ));
        $allServices = self::getServices();

        $servicesBySub = [];
        foreach ($allServices as $srv) {
            $subId = $srv['kategori'] ?? 'umum';
            $servicesBySub[$subId][] = $srv;
        }

        $tree = [];
        foreach ($mainCategories as $mc) {
            $mcId = $mc['id'];
            $subs = [];
            $totalServices = 0;
            $hasKan = false;

            foreach ($subCategories as $sc) {
                if (($sc['parent'] ?? '') !== $mcId) {
                    continue;
                }
                $subServices = $servicesBySub[$sc['id']] ?? [];
                $subHasKan = false;
                foreach ($subServices as $item) {
                    if (!empty($item['terakreditasi_kan'])) {
                        $subHasKan = true;
                        $hasKan = true;
                        break;
                    }
                }
                $totalServices += count($subServices);
                $subs[] = [
                    'id' => $sc['id'],
                    'slug' => $sc['slug'],
                    'nama' => $sc['nama'],
                    'has_kan' => $subHasKan,
                    'layanan' => $subServices,
                ];
            }

            $tree[] = [
                'id' => $mcId,
                'slug' => $mc['slug'],
                'nama' => $mc['nama'],
                'deskripsi' => $mc['deskripsi'] ?? '',
                'total_layanan' => $totalServices,
                'has_kan' => $hasKan,
                'subkategori' => $subs,
            ];
        }

        return $tree;
    }

    /**
     * Menghitung jumlah parameter terakreditasi KAN dari seluruh layanan di JSON.
     */
    public static function countAccreditedParameters(): int
    {
        $count = 0;
        foreach (self::getServices() as $srv) {
            foreach ($srv['parameter'] as $param) {
                if (!empty($param['kan'])) {
                    $count++;
                }
            }
        }
        return $count;
    }

    /**
     * Mengambil detail satu layanan berdasarkan slug / ID.
     */
    public static function getServiceBySlug(string $slug): ?array
    {
        foreach (self::getServices() as $srv) {
            if ($srv['slug'] === $slug) {
                return $srv;
            }
        }
        return null;
    }

    public static function getServiceById($id): ?array
    {
        return self::getServiceBySlug((string) $id);
    }

    /**
     * Mengambil layanan terkait pada kategori yang sama.
     */
    public static function getRelatedServices(string $kategori, string $excludeSlug, int $limit = 3): array
    {
        $sameCategory = array_filter(
            self::getServices($kategori),
            static fn ($item) => $item['slug'] !== $excludeSlug
        );
        return array_slice(array_values($sameCategory), 0, $limit);
    }

    /**
     * Menyimpan seluruh dataset layanan ke storage/app/data/jenis_layanan.json.
     * Hanya dipanggil oleh admin/CLI terotorisasi, tidak pernah dari rute publik.
     */
    public static function saveData(array $data): bool
    {
        if (self::$customDataFile !== null) {
            $dir = dirname(self::$customDataFile);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            return @file_put_contents(
                self::$customDataFile,
                json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                LOCK_EX
            ) !== false;
        }
        return JsonDataStore::write(self::DATA_FILE, $data);
    }

    public static function pushService(array $serviceData): bool
    {
        $data = self::getData();
        if (!isset($data['layanan'])) {
            $data['layanan'] = [];
        }

        $slug = $serviceData['slug'] ?? ($serviceData['id'] ?? null);
        if (!$slug) {
            $slug = 'layanan-' . (count($data['layanan']) + 1);
            $serviceData['slug'] = $slug;
        }

        $foundIndex = -1;
        foreach ($data['layanan'] as $idx => $item) {
            if (($item['slug'] ?? ($item['id'] ?? '')) === $slug) {
                $foundIndex = $idx;
                break;
            }
        }

        if ($foundIndex >= 0) {
            $data['layanan'][$foundIndex] = array_merge($data['layanan'][$foundIndex], $serviceData);
        } else {
            $data['layanan'][] = $serviceData;
        }

        return self::saveData($data);
    }

    public static function deleteService(string $slug): bool
    {
        $data = self::getData();
        if (!isset($data['layanan'])) {
            return false;
        }

        $initialCount = count($data['layanan']);
        $data['layanan'] = array_values(array_filter($data['layanan'], static function ($item) use ($slug) {
            return ($item['slug'] ?? ($item['id'] ?? '')) !== $slug;
        }));

        if (count($data['layanan']) < $initialCount) {
            return self::saveData($data);
        }

        return false;
    }
}
