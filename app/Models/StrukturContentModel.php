<?php

namespace App\Models;

use App\Support\JsonContentStore;

/**
 * StrukturContentModel
 * Model konten halaman Struktur Organisasi (/struktur).
 */
class StrukturContentModel extends JsonContentStore
{
    protected static function defaultFileName(): string
    {
        return 'struktur.json';
    }

    public static function getData(): array
    {
        $data = parent::getData();

        return self::normalizeStructure($data);
    }

    public static function saveData(array $data): bool
    {
        $normalized = self::normalizeStructure($data);

        return parent::saveData($normalized);
    }

    public static function buildLeaderBadge(string $roleType, string $klasifikasi): string
    {
        $eselon = '';
        if (preg_match('/\b(Eselon\s+[IVX]+)\b/i', $klasifikasi, $matches)) {
            $eselon = ucfirst(strtolower(preg_replace('/\s+/', ' ', $matches[1])));
            // Pastikan angka romawi tetap huruf besar
            $eselon = preg_replace_callback('/\bEselon\s+([ivx]+)\b/i', static fn ($m) => 'Eselon ' . strtoupper($m[1]), $eselon);
        }

        return match ($roleType) {
            'pimpinan' => $eselon !== ''
                ? 'Pimpinan Balai • ' . $eselon
                : ($klasifikasi !== '' ? 'Pimpinan Balai • ' . $klasifikasi : 'Pimpinan Balai'),
            'fungsional' => $eselon !== ''
                ? 'Koordinator Keahlian • ' . $eselon
                : 'Koordinator Keahlian',
            'umum' => $eselon !== ''
                ? 'Manajemen Operasional • ' . $eselon
                : 'Manajemen Operasional',
            default => $eselon !== '' ? $eselon : $klasifikasi,
        };
    }

    /**
     * Pastikan seluruh unit/group memiliki array `members` & `names` sinkron,
     * serta hitung ulang tabel rekapitulasi secara otomatis dari seluruh personil.
     */
    public static function normalizeStructure(array $data): array
    {
        $defaults = self::defaults();

        $master = $data['master_options'] ?? [];
        $data['master_options'] = [];
        foreach ($defaults['master_options'] as $key => $defaultList) {
            $raw = $master[$key] ?? $defaultList;
            $cleaned = array_values(array_unique(array_filter(
                array_map(static fn ($item) => trim((string) $item), is_array($raw) ? $raw : []),
                static fn ($item) => $item !== ''
            )));
            $data['master_options'][$key] = !empty($cleaned) ? $cleaned : $defaultList;
        }

        $data['master_options']['jabatan'] = array_values(array_unique(array_merge(
            $data['master_options']['jabatan_pimpinan'],
            $data['master_options']['jabatan_fungsional'],
            $data['master_options']['jabatan_umum']
        )));

        $memberLookup = self::defaultMemberAttributesIndex($defaults);

        $normalizeLeaderNode = static function ($node, array $fallback, string $roleType): array {
            $merged = is_array($node) ? array_merge($fallback, $node) : $fallback;
            $klasifikasi = trim((string) ($merged['klasifikasi'] ?? ''));

            return [
                'badge' => self::buildLeaderBadge($roleType, $klasifikasi),
                'title' => trim((string) ($merged['title'] ?? '')),
                'name' => trim((string) ($merged['name'] ?? '')),
                'nip' => trim((string) ($merged['nip'] ?? '')),
                'klasifikasi' => $klasifikasi,
            ];
        };

        $data['pimpinan'] = $normalizeLeaderNode($data['pimpinan'] ?? null, $defaults['pimpinan'], 'pimpinan');

        foreach (['fungsional', 'umum'] as $wing) {
            $data[$wing]['leader'] = $normalizeLeaderNode(
                $data[$wing]['leader'] ?? null,
                $defaults[$wing]['leader'],
                $wing
            );
        }

        $hydrateMembers = static function (array $item, array $fallbackAttrs = []) use ($memberLookup): array {
            $members = [];
            if (!empty($item['members']) && is_array($item['members'])) {
                foreach ($item['members'] as $m) {
                    if (!is_array($m)) {
                        continue;
                    }
                    $name = trim((string) ($m['name'] ?? ''));
                    if ($name === '') {
                        continue;
                    }
                    $known = $memberLookup[mb_strtolower($name)] ?? [];
                    $members[] = [
                        'name' => $name,
                        'klasifikasi' => trim((string) ($m['klasifikasi'] ?? ($known['klasifikasi'] ?? ($fallbackAttrs['klasifikasi'] ?? '')))),
                    ];
                }
            } elseif (!empty($item['names']) && is_array($item['names'])) {
                foreach ($item['names'] as $rawName) {
                    $name = trim((string) $rawName);
                    if ($name === '') {
                        continue;
                    }
                    $known = $memberLookup[mb_strtolower($name)] ?? [];
                    $members[] = [
                        'name' => $name,
                        'klasifikasi' => trim((string) ($known['klasifikasi'] ?? ($fallbackAttrs['klasifikasi'] ?? ''))),
                    ];
                }
            }

            return $members;
        };

        $listUnits = [];
        foreach (($data['fungsional']['list_units'] ?? $defaults['fungsional']['list_units']) as $unit) {
            if (!is_array($unit)) {
                continue;
            }
            $members = $hydrateMembers($unit, [
                'klasifikasi' => 'Fungsional Penguji K3 (Madya, Muda, Pertama)',
            ]);
            $listUnits[] = [
                'title' => trim((string) ($unit['title'] ?? '')),
                'names' => array_values(array_map(static fn ($m) => $m['name'], $members)),
                'members' => $members,
            ];
        }
        $data['fungsional']['list_units'] = !empty($listUnits) ? $listUnits : $defaults['fungsional']['list_units'];

        $terampilGroups = [];
        foreach (($data['fungsional']['terampil_unit']['groups'] ?? $defaults['fungsional']['terampil_unit']['groups']) as $grp) {
            if (!is_array($grp)) {
                continue;
            }
            $members = $hydrateMembers($grp);
            $terampilGroups[] = [
                'role' => trim((string) ($grp['role'] ?? '')),
                'names' => array_values(array_map(static fn ($m) => $m['name'], $members)),
                'members' => $members,
            ];
        }
        $data['fungsional']['terampil_unit'] = [
            'title' => trim((string) ($data['fungsional']['terampil_unit']['title'] ?? $defaults['fungsional']['terampil_unit']['title'])),
            'groups' => !empty($terampilGroups) ? $terampilGroups : $defaults['fungsional']['terampil_unit']['groups'],
        ];

        $umumUnits = [];
        foreach (($data['umum']['units'] ?? $defaults['umum']['units']) as $unit) {
            if (!is_array($unit)) {
                continue;
            }
            $groups = [];
            foreach (($unit['groups'] ?? []) as $grp) {
                if (!is_array($grp)) {
                    continue;
                }
                $members = $hydrateMembers($grp);
                $groups[] = [
                    'role' => trim((string) ($grp['role'] ?? '')),
                    'names' => array_values(array_map(static fn ($m) => $m['name'], $members)),
                    'members' => $members,
                ];
            }
            $umumUnits[] = [
                'title' => trim((string) ($unit['title'] ?? '')),
                'groups' => $groups,
            ];
        }
        $data['umum']['units'] = !empty($umumUnits) ? $umumUnits : $defaults['umum']['units'];

        $data['rekap_tables'] = self::buildRekapTables($data);

        return $data;
    }

    /**
     * Kumpulkan seluruh personil (pimpinan, koordinator, kasubbag, fungsional, dan umum).
     */
    public static function collectAllPersonnel(array $data): array
    {
        $all = [];

        foreach (['pimpinan', 'fungsional.leader', 'umum.leader'] as $leaderPath) {
            $node = $leaderPath === 'pimpinan'
                ? ($data['pimpinan'] ?? [])
                : ($data[explode('.', $leaderPath)[0]]['leader'] ?? []);
            $name = trim((string) ($node['name'] ?? ''));
            if ($name !== '') {
                $all[] = [
                    'name' => $name,
                    'klasifikasi' => trim((string) ($node['klasifikasi'] ?? '')),
                ];
            }
        }

        foreach (($data['fungsional']['list_units'] ?? []) as $unit) {
            foreach (($unit['members'] ?? []) as $m) {
                if (trim((string) ($m['name'] ?? '')) !== '') {
                    $all[] = $m;
                }
            }
        }

        foreach (($data['fungsional']['terampil_unit']['groups'] ?? []) as $grp) {
            foreach (($grp['members'] ?? []) as $m) {
                if (trim((string) ($m['name'] ?? '')) !== '') {
                    $all[] = $m;
                }
            }
        }

        foreach (($data['umum']['units'] ?? []) as $unit) {
            foreach (($unit['groups'] ?? []) as $grp) {
                foreach (($grp['members'] ?? []) as $m) {
                    if (trim((string) ($m['name'] ?? '')) !== '') {
                        $all[] = $m;
                    }
                }
            }
        }

        return $all;
    }

    /**
     * Hitung tabel rekapitulasi secara otomatis dari daftar seluruh personil.
     */
    public static function buildRekapTables(array $data): array
    {
        $defaults = self::defaults();
        $existingTables = $data['rekap_tables'] ?? $defaults['rekap_tables'];
        $master = $data['master_options'] ?? $defaults['master_options'];
        $personnel = self::collectAllPersonnel($data);
        $total = count($personnel);

        $dimensions = [
            0 => ['key' => 'klasifikasi', 'with_pct' => false],
        ];

        $tables = [];
        foreach ($dimensions as $idx => $dim) {
            $field = $dim['key'];
            $meta = $existingTables[$idx] ?? $defaults['rekap_tables'][$idx];
            $defaultMeta = $defaults['rekap_tables'][$idx];

            $labels = $master[$field] ?? $defaults['master_options'][$field];
            $counts = [];
            foreach ($labels as $lbl) {
                $counts[$lbl] = 0;
            }

            foreach ($personnel as $person) {
                $val = trim((string) ($person[$field] ?? ''));
                if ($val === '') {
                    continue;
                }
                if (!array_key_exists($val, $counts)) {
                    $counts[$val] = 0;
                }
                $counts[$val]++;
            }

            $rows = [];
            foreach ($counts as $label => $count) {
                if ($dim['with_pct']) {
                    $pct = $total > 0 ? number_format(($count / $total) * 100, 1) : '0.0';
                    $valText = $count . ' orang (' . $pct . '%)';
                } else {
                    $valText = $count . ' orang';
                }
                $rows[] = [
                    'label' => $label,
                    'value' => $valText,
                ];
            }

            $totalValue = $dim['with_pct']
                ? ($total > 0 ? $total . ' orang (100%)' : '0 orang (0%)')
                : ($total . ' orang');

            $tables[] = [
                'title' => trim((string) ($meta['title'] ?? $defaultMeta['title'])),
                'col_label' => trim((string) ($meta['col_label'] ?? $defaultMeta['col_label'])),
                'col_value' => trim((string) ($meta['col_value'] ?? $defaultMeta['col_value'])),
                'rows' => $rows,
                'total_label' => trim((string) ($meta['total_label'] ?? $defaultMeta['total_label'])),
                'total_value' => $totalValue,
            ];
        }

        return $tables;
    }

    /**
     * Index lookup atribut bawaan per nama pegawai untuk migrasi otomatis dari format lama.
     */
    private static function defaultMemberAttributesIndex(array $defaults): array
    {
        $index = [];
        $push = static function (array $m) use (&$index): void {
            $key = mb_strtolower(trim((string) ($m['name'] ?? '')));
            if ($key !== '') {
                $index[$key] = $m;
            }
        };

        foreach ($defaults['fungsional']['list_units'] as $unit) {
            foreach ($unit['members'] as $m) {
                $push($m);
            }
        }
        foreach ($defaults['fungsional']['terampil_unit']['groups'] as $grp) {
            foreach ($grp['members'] as $m) {
                $push($m);
            }
        }
        foreach ($defaults['umum']['units'] as $unit) {
            foreach ($unit['groups'] as $grp) {
                foreach ($grp['members'] as $m) {
                    $push($m);
                }
            }
        }

        return $index;
    }

    private static function member(string $name, string $klasifikasi): array
    {
        return [
            'name' => $name,
            'klasifikasi' => $klasifikasi,
        ];
    }

    public static function defaults(): array
    {
        $kEselon3 = 'Eselon III – Kepala Balai';
        $kEselon4 = 'Eselon IV – Kepala Subbagian Umum';
        $kPenguji = 'Fungsional Penguji K3 (Madya, Muda, Pertama)';
        $kFungLain = 'Fungsional Lainnya (Arsiparis, Prakom, Labkes, Keuangan, BMN)';
        $kPelaksana = 'Jabatan Pelaksana & Operasional';

        $mudaMembers = [
            self::member('dr. Wayu Putri Wulandari', $kPenguji),
            self::member('Fadjar Budi Suhartono, S.K.M', $kPenguji),
            self::member('Agus Munandar, S.T', $kPenguji),
            self::member('Jufri Cardo Pasaribu, S.T', $kPenguji),
            self::member('Prihatmoko Saptinis H, M.K.M', $kPenguji),
            self::member('Irza Menka Deviliany K, S.T', $kPenguji),
            self::member('Shofia Rija Napitupulu, S.T', $kPenguji),
            self::member('dr. Olin Aditama, M.K.K', $kPenguji),
        ];

        $pertamaMembers = [
            self::member('Sudana, S.K.M', $kPenguji),
            self::member('Aulia Fadhli Sani Lubis, S.T', $kPenguji),
            self::member('Astri Requita Br Tarigan, S.Si', $kPenguji),
            self::member('Desni J. Sihotang, S.K.M', $kPenguji),
            self::member('Agus Alfianto Sitinjak, SKM', $kPenguji),
            self::member('Jeremy Ocmiidia Eykel Putra', $kPenguji),
            self::member('Siagian, S.T.', $kPenguji),
        ];

        $jabatanPimpinan = [
            'Plt. Kepala Balai Keselamatan dan Kesehatan Kerja Medan',
            'Kepala Balai Keselamatan dan Kesehatan Kerja Medan',
            'Kelompok Jabatan Fungsional',
            'Kepala Subbagian Umum',
        ];
        $jabatanFungsional = [
            'Penguji K3 Ahli Madya',
            'Penguji K3 Ahli Muda',
            'Penguji K3 Ahli Pertama',
            'Teknisi Litkayasa Penyelia',
            'Pranata Komputer Mahir',
            'Arsiparis Ahli Pertama',
            'Pranata Laboratorium Kesehatan Terampil',
        ];
        $jabatanUmum = [
            'Analis Pengelolaan Keuangan APBN Ahli Pertama',
            'Penata Laksana Barang Terampil (BMN)',
            'Pranata Keuangan APBN Terampil',
            'Pengolah Data dan Informasi',
            'Pengadministrasi Perkantoran',
            'Penata Kelola Sistem & TI',
            'Penata Layanan Operasional',
            'Penelaah Teknis Kebijakan',
            'Teknisi Sarana dan Prasarana',
            'Operator Layanan Operasional',
        ];

        return [
            'master_options' => [
                'jabatan_pimpinan' => $jabatanPimpinan,
                'jabatan_fungsional' => $jabatanFungsional,
                'jabatan_umum' => $jabatanUmum,
                'jabatan' => array_merge($jabatanPimpinan, $jabatanFungsional, $jabatanUmum),
                'klasifikasi' => [
                    $kEselon3,
                    $kEselon4,
                    $kPenguji,
                    $kFungLain,
                    $kPelaksana,
                ],
            ],
            'header' => [
                'title' => 'Struktur Organisasi Balai K3 Medan',
                'subtitle' => 'Bagan tata kelola dan susunan sumber daya aparatur Balai Keselamatan dan Kesehatan Kerja Medan berdasarkan Permenaker RI No. 1 Tahun 2022.',
            ],
            'pimpinan' => [
                'badge' => 'Pimpinan Balai • Eselon III',
                'title' => 'Plt. Kepala Balai Keselamatan dan Kesehatan Kerja Medan',
                'name' => 'dr. Santi Yuliandri, M.Kes',
                'nip' => 'NIP. 19830702 200901 2 003',
                'klasifikasi' => $kEselon3,
            ],
            'fungsional' => [
                'leader' => [
                    'badge' => 'Koordinator Keahlian',
                    'title' => 'Kelompok Jabatan Fungsional',
                    'name' => 'Syaiful, S.Si, M.K.M',
                    'nip' => 'Penguji K3 Ahli Madya (Sub-Koordinator)',
                    'klasifikasi' => $kPenguji,
                ],
                'list_units' => [
                    [
                        'title' => 'Penguji K3 Ahli Muda',
                        'names' => array_map(static fn ($m) => $m['name'], $mudaMembers),
                        'members' => $mudaMembers,
                    ],
                    [
                        'title' => 'Penguji K3 Ahli Pertama',
                        'names' => array_map(static fn ($m) => $m['name'], $pertamaMembers),
                        'members' => $pertamaMembers,
                    ],
                ],
                'terampil_unit' => [
                    'title' => 'Fungsional Terampil & Teknis',
                    'groups' => [
                        [
                            'role' => 'Teknisi Litkayasa Penyelia',
                            'names' => ['Abdul Rahman'],
                            'members' => [
                                self::member('Abdul Rahman', $kPelaksana),
                            ],
                        ],
                        [
                            'role' => 'Pranata Komputer Mahir',
                            'names' => ['Jernita Tambunan, A.Md'],
                            'members' => [
                                self::member('Jernita Tambunan, A.Md', $kFungLain),
                            ],
                        ],
                        [
                            'role' => 'Arsiparis Ahli Pertama',
                            'names' => ['Gunawan Wibisono, S.T', 'Muhammad Arif, S.T'],
                            'members' => [
                                self::member('Gunawan Wibisono, S.T', $kFungLain),
                                self::member('Muhammad Arif, S.T', $kFungLain),
                            ],
                        ],
                        [
                            'role' => 'Pranata Laboratorium Kesehatan Terampil',
                            'names' => ['Roida Pangaribuan, A.Md, A.K'],
                            'members' => [
                                self::member('Roida Pangaribuan, A.Md, A.K', $kFungLain),
                            ],
                        ],
                    ],
                ],
            ],
            'umum' => [
                'leader' => [
                    'badge' => 'Manajemen Operasional • Eselon IV',
                    'title' => 'Kepala Subbagian Umum',
                    'name' => 'Muhammad Rizki Nasution, S.H',
                    'nip' => 'NIP. 19810412 201101 1 006',
                    'klasifikasi' => $kEselon4,
                ],
                'units' => [
                    [
                        'title' => 'Keuangan, BMN & Pengadaan',
                        'groups' => [
                            [
                                'role' => 'Analis Pengelolaan Keuangan APBN Ahli Pertama',
                                'names' => ['Miftakhul Zahra Shofrina, S.E'],
                                'members' => [
                                    self::member('Miftakhul Zahra Shofrina, S.E', $kFungLain),
                                ],
                            ],
                            [
                                'role' => 'Penata Laksana Barang Terampil (BMN)',
                                'names' => ['Friska Jenifer Manurung, A.Md'],
                                'members' => [
                                    self::member('Friska Jenifer Manurung, A.Md', $kFungLain),
                                ],
                            ],
                            [
                                'role' => 'Pranata Keuangan APBN Terampil',
                                'names' => ['Efrianti Br Purba, A.Md'],
                                'members' => [
                                    self::member('Efrianti Br Purba, A.Md', $kFungLain),
                                ],
                            ],
                        ],
                    ],
                    [
                        'title' => 'Tata Usaha, SDM & TI',
                        'groups' => [
                            [
                                'role' => 'Pengolah Data dan Informasi',
                                'names' => ['Nur Khalilah, A.Md'],
                                'members' => [
                                    self::member('Nur Khalilah, A.Md', $kPelaksana),
                                ],
                            ],
                            [
                                'role' => 'Pengadministrasi Perkantoran',
                                'names' => ['Syamsuddin'],
                                'members' => [
                                    self::member('Syamsuddin', $kPelaksana),
                                ],
                            ],
                            [
                                'role' => 'Penata Kelola Sistem & TI',
                                'names' => [
                                    'Rizal Ofgani Purba, S.T',
                                    'Ridwan Hermawan Syah, S.T',
                                    'Muhammad Abi Muzaki, S.Kom',
                                ],
                                'members' => [
                                    self::member('Rizal Ofgani Purba, S.T', $kPelaksana),
                                    self::member('Ridwan Hermawan Syah, S.T', $kPelaksana),
                                    self::member('Muhammad Abi Muzaki, S.Kom', $kPelaksana),
                                ],
                            ],
                        ],
                    ],
                    [
                        'title' => 'Layanan Operasional & Sarpras',
                        'groups' => [
                            [
                                'role' => 'Penata Layanan Operasional',
                                'names' => [
                                    'Indria Primiaty, S.Si, M.M',
                                    'Frida Simorangkir, S.K.M',
                                    'Melva Septika, S.K.M',
                                    'Tri Yudika, S.K.M',
                                    'Royto Siagian, S.E',
                                    'Irpan Subhan, S.K.M',
                                    'Sri Juli Indiyati, S.K.M',
                                ],
                                'members' => [
                                    self::member('Indria Primiaty, S.Si, M.M', $kPelaksana),
                                    self::member('Frida Simorangkir, S.K.M', $kPelaksana),
                                    self::member('Melva Septika, S.K.M', $kPelaksana),
                                    self::member('Tri Yudika, S.K.M', $kPelaksana),
                                    self::member('Royto Siagian, S.E', $kPelaksana),
                                    self::member('Irpan Subhan, S.K.M', $kPelaksana),
                                    self::member('Sri Juli Indiyati, S.K.M', $kPelaksana),
                                ],
                            ],
                            [
                                'role' => 'Penelaah Teknis Kebijakan',
                                'names' => [
                                    'Rina Agustin, S.Pd',
                                    'Hasmela Revi, M.Kes',
                                ],
                                'members' => [
                                    self::member('Rina Agustin, S.Pd', $kPelaksana),
                                    self::member('Hasmela Revi, M.Kes', $kPelaksana),
                                ],
                            ],
                            [
                                'role' => 'Teknisi Sarana dan Prasarana',
                                'names' => [
                                    'Dimas Anggit B, S.T',
                                    'Zeffry, S.T',
                                ],
                                'members' => [
                                    self::member('Dimas Anggit B, S.T', $kPelaksana),
                                    self::member('Zeffry, S.T', $kPelaksana),
                                ],
                            ],
                            [
                                'role' => 'Operator Layanan Operasional',
                                'names' => ['Dedy Haryandy'],
                                'members' => [
                                    self::member('Dedy Haryandy', $kPelaksana),
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'dasar_hukum' => [
                'heading' => 'DASAR HUKUM ORGANISASI & TUGAS POKOK',
                'body' => 'Sesuai Pasal 47 Permenaker Nomor 1 Tahun 2022, Balai Keselamatan dan Kesehatan Kerja (K3) Medan adalah Unit Pelaksana Teknis (UPT) Kementerian Ketenagakerjaan RI yang bertugas melaksanakan pengujian lingkungan kerja, pemeriksaan kesehatan kerja, pengkajian, bimbingan teknis, dan sertifikasi K3. Struktur Balai terdiri atas Subbagian Umum dan Kelompok Jabatan Fungsional dengan total kekuatan 43 personil aparatur negara.',
            ],
            'rekap_tables' => [
                [
                    'title' => 'Menurut Jenjang Jabatan',
                    'col_label' => 'Klasifikasi Jabatan',
                    'col_value' => 'Jumlah',
                    'rows' => [
                        ['label' => $kEselon3, 'value' => '1 orang'],
                        ['label' => $kEselon4, 'value' => '1 orang'],
                        ['label' => $kPenguji, 'value' => '16 orang'],
                        ['label' => $kFungLain, 'value' => '7 orang'],
                        ['label' => $kPelaksana, 'value' => '18 orang'],
                    ],
                    'total_label' => 'Total Pegawai & PPPK',
                    'total_value' => '43 orang',
                ],
            ],
        ];
    }
}
