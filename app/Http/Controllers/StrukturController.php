<?php

namespace App\Http\Controllers;

use App\Models\StrukturContentModel;

class StrukturController extends Controller
{
    public function index()
    {
        $cms = StrukturContentModel::getData();
        $pimpinanCms = $cms['pimpinan'] ?? [];
        $rawDasar = $cms['dasar_hukum'] ?? 'Pasal 47 Permenaker Nomor 1 Tahun 2022';
        $dasarHukum = is_string($rawDasar)
            ? $rawDasar
            : trim(((string) ($rawDasar['title'] ?? $rawDasar['heading'] ?? '')) . ' ' . ((string) ($rawDasar['text'] ?? $rawDasar['body'] ?? '')));
        if ($dasarHukum === '') {
            $dasarHukum = 'Pasal 47 Permenaker Nomor 1 Tahun 2022';
        }

        $cleanNip = static function ($val): string {
            return trim((string) preg_replace('/^NIP\.?\s*/i', '', trim((string) $val)));
        };

        $struktur = [
            'dasar_hukum' => $dasarHukum,
            'pimpinan' => [
                'kelompok' => 'Pimpinan Balai',
                'eselon' => $pimpinanCms['klasifikasi'] ?? 'Eselon III',
                'jabatan' => $pimpinanCms['title'] ?? 'Kepala Balai Keselamatan dan Kesehatan Kerja Medan',
                'nama' => $pimpinanCms['name'] ?? '',
                'nip' => $cleanNip($pimpinanCms['nip'] ?? ''),
            ],
            'sayap' => [],
        ];

        $byKelompok = [];
        $byJabatan = [];
        $totalPersonil = 0;

        $countPerson = static function (string $kelompok, string $jabatan) use (&$byKelompok, &$byJabatan, &$totalPersonil): void {
            $totalPersonil++;
            $kelKey = $kelompok !== '' ? $kelompok : 'Lainnya';
            $jabKey = $jabatan !== '' ? $jabatan : 'Lainnya';
            $byKelompok[$kelKey] = ($byKelompok[$kelKey] ?? 0) + 1;
            $byJabatan[$jabKey] = ($byJabatan[$jabKey] ?? 0) + 1;
        };

        if (!empty($pimpinanCms['name'])) {
            $countPerson('Pimpinan Balai', (string) ($pimpinanCms['jabatan'] ?? $pimpinanCms['title'] ?? 'Kepala Balai'));
        }

        $buildMembers = static function (array $rawMembers, string $defaultRole) use (&$countPerson): array {
            $pegawai = [];
            foreach ($rawMembers as $mem) {
                $nama = is_array($mem) ? ($mem['name'] ?? '') : (string) $mem;
                $jabatan = is_array($mem) ? ($mem['jabatan'] ?? $defaultRole) : $defaultRole;
                $kelompok = is_array($mem) ? ($mem['klasifikasi'] ?? $defaultRole) : $defaultRole;
                if ($nama !== '') {
                    $pegawai[] = [
                        'nama' => $nama,
                        'jabatan' => $jabatan,
                    ];
                    $countPerson((string) $kelompok, (string) $jabatan);
                }
            }
            return $pegawai;
        };

        foreach (['umum' => 'subbag-umum', 'fungsional' => 'fungsional'] as $cmsWingKey => $wingId) {
            $wing = $cms[$cmsWingKey] ?? [];
            $leader = $wing['leader'] ?? [];

            if (!empty($leader['name'])) {
                $countPerson((string) ($leader['klasifikasi'] ?? ($leader['title'] ?? 'Koordinator')), (string) ($leader['jabatan'] ?? $leader['title'] ?? 'Koordinator'));
            }

            $units = [];

            foreach (($wing['list_units'] ?? []) as $grp) {
                $roleTitle = (string) ($grp['title'] ?? '');
                $units[] = [
                    'judul' => $roleTitle,
                    'pegawai' => $buildMembers($grp['members'] ?? [], $roleTitle),
                ];
            }

            foreach (($wing['terampil_unit']['groups'] ?? []) as $grp) {
                $roleTitle = (string) ($grp['role'] ?? $grp['title'] ?? '');
                $units[] = [
                    'judul' => $roleTitle,
                    'pegawai' => $buildMembers($grp['members'] ?? [], $roleTitle),
                ];
            }

            foreach (($wing['units'] ?? []) as $unitBlock) {
                foreach (($unitBlock['groups'] ?? []) as $grp) {
                    $roleTitle = (string) ($grp['role'] ?? $grp['title'] ?? '');
                    $units[] = [
                        'judul' => $roleTitle,
                        'pegawai' => $buildMembers($grp['members'] ?? [], $roleTitle),
                    ];
                }
            }

            $rawKoordNip = $cleanNip($leader['nip'] ?? '');
            $isNumericNip = $rawKoordNip !== '' && preg_match('/\d{8,}/', $rawKoordNip);

            $struktur['sayap'][] = [
                'id' => $wingId,
                'badge' => $leader['badge'] ?? '',
                'judul' => $leader['title'] ?? ucfirst($cmsWingKey),
                'koordinator' => [
                    'nama' => $leader['name'] ?? '',
                    'nip' => $isNumericNip ? $rawKoordNip : '',
                    'jabatan' => !$isNumericNip && $rawKoordNip !== '' ? $rawKoordNip : ($leader['jabatan'] ?? ''),
                ],
                'unit' => $units,
            ];
        }

        return view('public.struktur', [
            'title' => 'Struktur Organisasi – Balai Keselamatan dan Kesehatan Kerja Medan',
            'activePage' => 'struktur',
            'isHome' => false,
            'struktur' => $struktur,
            'rekap' => [
                'total' => $totalPersonil,
                'by_kelompok' => $byKelompok,
                'by_jabatan' => $byJabatan,
            ],
        ]);
    }
}
