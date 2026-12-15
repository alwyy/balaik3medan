<?php

namespace App\Models;

use App\Support\JsonContentStore;

/**
 * JadwalContentModel
 * Model konten halaman Jam & Jadwal Pelayanan (/jadwal).
 */
class JadwalContentModel extends JsonContentStore
{
    protected static function defaultFileName(): string
    {
        return 'jadwal.json';
    }

    public static function defaults(): array
    {
        return [
            'header_title' => 'KEMENTERIAN KETENAGAKERJAAN',
            'sub_title' => 'BALAI KESELAMATAN DAN KESEHATAN KERJA MEDAN',
            'main_title' => 'JADWAL PELAYANAN',
            'days' => [
                ['hari' => 'Senin', 'jam' => '07.30 - 16.00 WIB', 'is_libur' => false],
                ['hari' => 'Selasa', 'jam' => '07.30 - 16.00 WIB', 'is_libur' => false],
                ['hari' => 'Rabu', 'jam' => '07.30 - 16.00 WIB', 'is_libur' => false],
                ['hari' => 'Kamis', 'jam' => '07.30 - 16.00 WIB', 'is_libur' => false],
                ['hari' => 'Jumat', 'jam' => '07.30 - 16.30 WIB', 'is_libur' => false],
                ['hari' => 'Sabtu', 'jam' => 'Libur', 'is_libur' => true],
                ['hari' => 'Minggu', 'jam' => 'Libur', 'is_libur' => true],
            ],
            'footer_location' => 'Medan, 2026',
            'footer_signatory' => 'Kepala Balai K3 Medan',
        ];
    }
}
