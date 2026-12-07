<?php

namespace App\Models;

use App\Support\JsonDataStore;

class StrukturModel
{
    private const DATA_FILE = 'struktur.json';

    public static function getData(): array
    {
        return JsonDataStore::read(self::DATA_FILE, []);
    }

    /**
     * Menghitung rekapitulasi jumlah pegawai secara otomatis berdasarkan jabatan dan kelompok.
     */
    public static function getRekapitulasi(array $data): array
    {
        $byJabatan = [];
        $byKelompok = [];
        $total = 0;

        $countPerson = static function (array $person) use (&$byJabatan, &$byKelompok, &$total): void {
            $jabatan = trim((string) ($person['jabatan'] ?? 'Lainnya'));
            $kelompok = trim((string) ($person['kelompok'] ?? 'Lainnya'));
            $byJabatan[$jabatan] = ($byJabatan[$jabatan] ?? 0) + 1;
            $byKelompok[$kelompok] = ($byKelompok[$kelompok] ?? 0) + 1;
            $total++;
        };

        if (!empty($data['pimpinan']) && is_array($data['pimpinan'])) {
            $countPerson($data['pimpinan']);
        }

        foreach (($data['sayap'] ?? []) as $sayap) {
            if (!empty($sayap['koordinator']) && is_array($sayap['koordinator'])) {
                $countPerson($sayap['koordinator']);
            }
            foreach (($sayap['unit'] ?? []) as $unit) {
                foreach (($unit['pegawai'] ?? []) as $pegawai) {
                    if (is_array($pegawai)) {
                        $countPerson($pegawai);
                    }
                }
            }
        }

        return [
            'total' => $total,
            'by_jabatan' => $byJabatan,
            'by_kelompok' => $byKelompok,
            'demografi' => $data['rekap_demografi'] ?? [],
        ];
    }
}
