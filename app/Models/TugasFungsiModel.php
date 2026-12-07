<?php

namespace App\Models;

use App\Support\JsonDataStore;

class TugasFungsiModel
{
    private const DATA_FILE = 'tugas_fungsi.json';

    public static function getData(): array
    {
        return JsonDataStore::read(self::DATA_FILE, [
            'dasar_hukum' => 'Permenaker RI No. 1 Tahun 2022 tentang Organisasi dan Tata Kerja UPT di Kementerian Ketenagakerjaan',
            'pasal_rujukan' => 'Pasal 45 – 49',
            'tugas' => 'Melaksanakan pengujian, peningkatan kapasitas dan uji kompetensi personil, pemeriksaan kesehatan kerja, konsultansi, dan peningkatan jejaring di bidang K3.',
            'fungsi' => [],
        ]);
    }
}
