<?php

namespace App\Models;

use App\Support\JsonContentStore;

/**
 * MaklumatContentModel
 * Model konten halaman Maklumat Pelayanan (/maklumat) berbasis dokumen PDF.
 */
class MaklumatContentModel extends JsonContentStore
{
    protected static function defaultFileName(): string
    {
        return 'maklumat.json';
    }

    public static function defaults(): array
    {
        return [
            'title' => 'MAKLUMAT PELAYANAN',
            'description' => 'Dokumen resmi Maklumat Pelayanan Balai Keselamatan dan Kesehatan Kerja Medan.',
            'pdf_file' => '',
            'kop_line_1' => 'KEMENTERIAN KETENAGAKERJAAN',
            'kop_line_2' => 'DIREKTORAT JENDERAL PEMBINAAN PENGAWASAN KETENAGAKERJAAN DAN K3',
            'kop_brand' => 'BALAI KESELAMATAN DAN KESEHATAN KERJA MEDAN',
            'pembuka' => "DENGAN INI KAMI SELURUH PEGAWAI\nBALAI KESELAMATAN DAN KESEHATAN KERJA MEDAN MENYATAKAN",
            'isi' => '"SIAP MENYELENGGARAKAN PELAYANAN SESUAI STANDAR PELAYANAN YANG TELAH DITETAPKAN DAN KAMI SIAP MENERIMA KRITIK, SARAN, DAN SANKSI GUNA PERBAIKAN PELAYANAN"',
            'jabatan' => 'KEPALA BALAI K3 MEDAN',
            'nama_pejabat' => 'dr. Muzakir, M.K.M.',
            'nip' => 'NIP. 19740214 200501 1 002',
            'barcode_url' => 'https://tte.kemnaker.go.id/qr-code/4a2a73af8179b4e361b31c86929ced62',
            'barcode_image' => 'assets/barcode.png',
        ];
    }
}
