<?php

namespace App\Models;

use App\Support\JsonContentStore;

/**
 * TugasFungsiContentModel
 * Model konten halaman Tugas dan Fungsi (/tugas-fungsi).
 */
class TugasFungsiContentModel extends JsonContentStore
{
    protected static function defaultFileName(): string
    {
        return 'tugas_fungsi.json';
    }

    public static function defaults(): array
    {
        return [
            'header' => [
                'title' => 'Tugas dan Fungsi Balai K3 Medan',
                'subtitle' => 'Berdasarkan Peraturan Menteri Ketenagakerjaan RI Nomor 1 Tahun 2022',
            ],
            'gallery_images' => [
                'assets/kegiatan k3.jpeg',
                'assets/galeri8.jpeg',
            ],
            'tugas' => [
                'title' => 'Tugas Pokok',
                'description' => 'Sesuai Pasal 45 Permenaker No. 1/2022, Balai K3 Medan mempunyai tugas melaksanakan:',
                'items' => [
                    'Pengujian keselamatan dan kesehatan kerja',
                    'Peningkatan kapasitas dan uji kompetensi personil K3',
                    'Pemeriksaan kesehatan kerja',
                    'Pelayanan konsultasi K3',
                    'Peningkatan jejaring K3',
                ],
            ],
            'fungsi' => [
                'title' => 'Fungsi Operasional',
                'description' => 'Dalam melaksanakan tugas, Balai K3 Medan menyelenggarakan fungsi:',
                'items' => [
                    'Penyusunan rencana, program, dan anggaran',
                    'Analisis dan pengujian K3',
                    'Peningkatan kapasitas personil K3',
                    'Pemeriksaan kesehatan kerja',
                    'Konsultasi dan rekomendasi K3',
                    'Pengelolaan tata usaha, kepegawaian, dan BMN',
                    'Evaluasi dan pelaporan berkala',
                ],
            ],
            'bottom_section' => [
                'title' => 'Kegiatan dan Pelayanan K3',
                'subtitle' => 'Dokumentasi pengujian lingkungan kerja, bimbingan teknis, dan kunjungan edukasi K3.',
                'cards' => [
                    [
                        'image' => 'assets/bimbingan teknis.jpg',
                        'title' => 'Bimbingan Teknis Audit SMK3',
                        'description' => 'Pembinaan auditor internal SMK3 bagi personil perusahaan.',
                    ],
                    [
                        'image' => 'assets/field trip.jpg',
                        'title' => 'Field Trip Mahasiswa/i',
                        'description' => 'Kunjungan studi edukasi laboratorium bersama Universitas Efarina.',
                    ],
                    [
                        'image' => 'assets/pengujian lingkungan kerja.jpg',
                        'title' => 'Pengujian Lingkungan Kerja',
                        'description' => 'Pengukuran faktor fisika, kimia, dan ergonomi langsung di industri.',
                    ],
                ],
            ],
            'footer_note' => 'Balai Keselamatan dan Kesehatan Kerja Medan — Kementerian Ketenagakerjaan RI',
        ];
    }
}
