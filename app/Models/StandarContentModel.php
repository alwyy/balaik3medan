<?php

namespace App\Models;

use App\Support\JsonContentStore;

/**
 * StandarContentModel
 * Model konten halaman Standar Pelayanan & Tata Kerja (/standar).
 */
class StandarContentModel extends JsonContentStore
{
    protected static function defaultFileName(): string
    {
        return 'standar.json';
    }

    public static function defaults(): array
    {
        return [
            'header' => [
                'title' => 'Standar Pelayanan & Tata Kerja Organisasi',
                'subtitle' => 'Ringkasan sistematis Peraturan Menteri Ketenagakerjaan RI No. 1 Tahun 2022 tentang Organisasi dan Tata Kerja Unit Pelaksana Teknis (UPT) di lingkungan Kementerian Ketenagakerjaan Republik Indonesia.',
            ],
            'highlights' => [
                ['title' => 'Dasar Hukum', 'desc' => 'Permenaker No. 1 Tahun 2022'],
                ['title' => 'Klasifikasi UPT', 'desc' => 'Balai K3 Regional Medan'],
                ['title' => 'Struktur Regulasi', 'desc' => '68 Pasal Terverifikasi'],
                ['title' => 'Akuntabilitas', 'desc' => 'SPIP & Pengawasan Mutu ISO'],
            ],
            'featured_banner' => [
                'title' => 'Dasar Hukum Utama: UPT Bidang Keselamatan & Kesehatan Kerja (Pasal 36 – 49)',
                'description' => 'Pasal 36 s/d 49 menetapkan kedudukan resmi, struktur organisasi, wilayah kerja, serta tugas pokok Balai K3 Medan dalam pengujian teknis lingkungan kerja, kalibrasi instrumen, pemeriksaan kesehatan kerja, dan bimbingan teknis K3 regional.',
                'button_text' => 'Lihat Pasal Bidang K3 →',
            ],
            'pasal_items' => [
                [
                    'category' => 'umum',
                    'keywords' => 'definisi istilah unit pelaksana teknis upt wilayah kerja kementerian menteri',
                    'badge' => 'Pasal 1',
                    'category_tag' => 'Ketentuan Umum',
                    'title' => 'Definisi & Istilah Pokok Organisasi',
                    'desc' => 'Mengatur pengertian dan batasan definisi istilah penting, mencakup Unit Pelaksana Teknis (UPT), pembagian wilayah kerja kedinasan, struktur Kementerian Ketenagakerjaan, dan wewenang Menteri.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'pelatihan vokasi produktivitas binalavotas balai besar kelas I II klasifikasi',
                    'badge' => 'Pasal 2 – 3',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Kedudukan & Klasifikasi UPT Pelatihan Vokasi',
                    'desc' => 'Menetapkan kedudukan UPT Bidang Pelatihan Vokasi dan Produktivitas di bawah naungan Ditjen Binalavotas dengan klasifikasi: Balai Besar, Balai Kelas I, dan Balai Kelas II.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'tugas fungsi balai besar pelatihan vokasi produktivitas sertifikasi kompetensi uji coba konsultansi',
                    'badge' => 'Pasal 4 – 5',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Tugas & Fungsi Balai Besar Pelatihan Vokasi',
                    'desc' => 'Mengatur pelaksanaan program pelatihan vokasi, penguatan produktivitas, uji kompetensi dan sertifikasi, pengembangan metode inovasi pelatihan, konsultansi, serta perluasan jejaring kemitraan.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'susunan organisasi struktur bagian umum jabatan fungsional balai besar vokasi',
                    'badge' => 'Pasal 6 – 9',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Susunan Organisasi Balai Besar Pelatihan Vokasi',
                    'desc' => 'Mengatur susunan organisasi Balai Besar Pelatihan Vokasi yang mencakup Bagian Umum, Subbagian Tata Usaha, dan Kelompok Jabatan Fungsional instruktur/asesor.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'lokasi balai besar vokasi medan serang bekasi bandung semarang makassar',
                    'badge' => 'Pasal 10',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Penetapan Lokasi Balai Besar Pelatihan Vokasi',
                    'desc' => 'Menetapkan sebaran lokasi resmi Balai Besar Pelatihan Vokasi dan Produktivitas di kota Medan, Serang, Bekasi, Bandung, Semarang, dan Makassar.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'tugas fungsi balai kelas I pelatihan vokasi sertifikasi kompetensi',
                    'badge' => 'Pasal 11 – 12',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Tugas & Fungsi Balai Pelatihan Vokasi Kelas I',
                    'desc' => 'Mengatur pelaksanaan pelatihan keterampilan vokasi, sertifikasi kompetensi kerja, layanan konsultansi teknis, dan penguatan jejaring kemitraan industri tingkat provinsi.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'susunan organisasi balai kelas I subbagian umum fungsional',
                    'badge' => 'Pasal 13 – 14',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Susunan Organisasi Balai Kelas I',
                    'desc' => 'Mengatur struktur tata kelola Balai Kelas I yang terdiri atas Subbagian Umum dan Kelompok Jabatan Fungsional pelaksana teknis pelatihan.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'lokasi balai pelatihan vokasi kelas I',
                    'badge' => 'Pasal 15',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Penetapan Lokasi Balai Pelatihan Vokasi Kelas I',
                    'desc' => 'Menetapkan wilayah kerja dan lokasi administratif penempatan Balai Pelatihan Vokasi dan Produktivitas Kelas I di berbagai provinsi di Indonesia.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'tugas fungsi susunan balai kelas II pelatihan vokasi',
                    'badge' => 'Pasal 16 – 20',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Tugas, Organisasi & Lokasi Balai Kelas II',
                    'desc' => 'Mengatur rincian tugas operasional, susunan organisasi, tata kerja, serta penetapan lokasi Balai Pelatihan Vokasi dan Produktivitas Kelas II.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'vokasi',
                    'keywords' => 'satuan pelayanan satpel nonstruktural jangkauan layanan vokasi',
                    'badge' => 'Pasal 21',
                    'category_tag' => 'Pelatihan Vokasi',
                    'title' => 'Satuan Pelayanan Nonstruktural',
                    'desc' => 'Mengatur dasar pembentukan Satuan Pelayanan (Satpel) sebagai unit kerja nonstruktural guna memperluas jangkauan akses pelatihan dan sertifikasi ke daerah.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'kesempatan',
                    'keywords' => 'perluasan kesempatan kerja tenaga kerja mandiri kawasan wirausaha tkm',
                    'badge' => 'Pasal 22 – 30',
                    'category_tag' => 'Kesempatan Kerja',
                    'title' => 'Balai Besar Perluasan Kesempatan Kerja',
                    'desc' => 'Mengatur kedudukan, tugas, fungsi pendampingan Tenaga Kerja Mandiri (TKM) lanjutan, program padat karya, model kawasan pemberdayaan, struktur Bagian Umum, dan lokasinya.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'kesempatan',
                    'keywords' => 'balai perluasan kesempatan kerja tkm pemula rintisan wirausaha',
                    'badge' => 'Pasal 31 – 35',
                    'category_tag' => 'Kesempatan Kerja',
                    'title' => 'Balai Perluasan Kesempatan Kerja',
                    'desc' => 'Mengatur tugas inkubasi bisnis dan penciptaan tenaga kerja mandiri pemula, tata kelola susunan organisasi unit kerja, dan penetapan wilayah kerjanya.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'k3',
                    'keywords' => 'kedudukan klasifikasi upt k3 balai besar k3 balai k3 binwasnaker',
                    'badge' => 'Pasal 36 – 37',
                    'category_tag' => 'Regulasi Inti K3',
                    'title' => 'Kedudukan & Klasifikasi UPT Bidang K3',
                    'desc' => 'Menetapkan bahwa UPT Bidang Keselamatan dan Kesehatan Kerja berada langsung di bawah Direktorat Jenderal Pembinaan Pengawasan Ketenagakerjaan dan K3, diklasifikasikan menjadi: Balai Besar K3 dan Balai K3 Regional.',
                    'is_k3' => true,
                ],
                [
                    'category' => 'k3',
                    'keywords' => 'tugas fungsi balai besar k3 pengujian kalibrasi kesehatan kerja ergonomi konsultansi',
                    'badge' => 'Pasal 38 – 39',
                    'category_tag' => 'Regulasi Inti K3',
                    'title' => 'Tugas & Fungsi Balai Besar K3',
                    'desc' => 'Mengatur penyelenggaraan pengujian teknis faktor fisika, kimia, biologi, ergonomi, keselamatan kerja, pengujian kesehatan tenaga kerja, kalibrasi instrumen laboratorium, serta layanan konsultansi K3 rujukan nasional.',
                    'is_k3' => true,
                ],
                [
                    'category' => 'k3',
                    'keywords' => 'susunan organisasi balai besar k3 bagian umum jakarta',
                    'badge' => 'Pasal 40 – 44',
                    'category_tag' => 'Regulasi Inti K3',
                    'title' => 'Struktur Organisasi & Lokasi Balai Besar K3',
                    'desc' => 'Mengatur susunan organisasi Balai Besar K3 (Bagian Umum, Subbagian Tata Usaha, Tim Kerja Teknis, dan Jabatan Fungsional Penguji K3) serta penetapan kedudukan di DKI Jakarta.',
                    'is_k3' => true,
                ],
                [
                    'category' => 'k3',
                    'keywords' => 'tugas fungsi balai k3 medan regional pengujian lingkungan kerja kesehatan kerja ergonomi keselamatan kerja',
                    'badge' => 'Pasal 45 – 46',
                    'category_tag' => 'Regulasi Balai K3 Medan',
                    'title' => 'Tugas & Fungsi Balai K3 Regional Medan',
                    'desc' => 'Menjadi payung hukum langsung pelaksanaan pengujian lingkungan kerja (NAB faktor fisika & kimia), pemeriksaan kesehatan kerja tenaga kerja, identifikasi ergonomi & keselamatan instalasi, serta konsultansi teknis di wilayah kerja regional.',
                    'is_k3' => true,
                ],
                [
                    'category' => 'k3',
                    'keywords' => 'susunan organisasi balai k3 kepala balai subbagian tata usaha penguji k3 fungsional',
                    'badge' => 'Pasal 47 – 48',
                    'category_tag' => 'Regulasi Balai K3 Medan',
                    'title' => 'Susunan Organisasi Balai K3 Regional',
                    'desc' => 'Mengatur struktur tata kelola Balai K3 yang terdiri atas: Kepala Balai, Subbagian Tata Usaha (administrasi, keuangan & kepegawaian), dan Kelompok Jabatan Fungsional Penguji K3.',
                    'is_k3' => true,
                ],
                [
                    'category' => 'k3',
                    'keywords' => 'lokasi balai k3 medan bandung surabaya surakarta samarinda makassar',
                    'badge' => 'Pasal 49',
                    'category_tag' => 'Wilayah Kerja K3',
                    'title' => 'Penetapan Lokasi Resmi Balai K3 di Indonesia',
                    'desc' => 'Menetapkan 6 Balai K3 Regional di Indonesia: Balai K3 Medan (membawahi wilayah Sumatera), Bandung, Surabaya, Surakarta, Samarinda, dan Makassar.',
                    'is_k3' => true,
                ],
                [
                    'category' => 'tatakerja',
                    'keywords' => 'kelompok jabatan fungsional penguji k3 instruktur pengantar kerja formasi analisis beban kerja',
                    'badge' => 'Pasal 50 – 52',
                    'category_tag' => 'Jabatan Fungsional',
                    'title' => 'Kelompok Jabatan Fungsional UPT',
                    'desc' => 'Mengatur kedudukan pejabat fungsional (Penguji K3, Analis Kebijakan, Pengelola Pengadaan), penjenjangan karir, kompetensi profesi, dan penetapan formasi berdasarkan Analisis Beban Kerja (ABK).',
                    'is_k3' => false,
                ],
                [
                    'category' => 'tatakerja',
                    'keywords' => 'tata kerja akuntabilitas koordinasi pengawasan spip sistem pengendalian internal',
                    'badge' => 'Pasal 53 – 59',
                    'category_tag' => 'Tata Kerja & SPIP',
                    'title' => 'Tata Kerja, Akuntabilitas & Sistem Pengendalian Internal',
                    'desc' => 'Mengatur prinsip kerja koordinatif dan hierarkis, pelaporan berkala berjenjang, kepatuhan audit kinerja, serta kewajiban implementasi Sistem Pengendalian Internal Pemerintah (SPIP) di lingkungan UPT.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'penutup',
                    'keywords' => 'ketentuan jabatan eselon struktural pengangkatan pemberhentian pejabat',
                    'badge' => 'Pasal 60 – 61',
                    'category_tag' => 'Ketentuan Jabatan',
                    'title' => 'Pengangkatan & Pemberhentian Pejabat UPT',
                    'desc' => 'Mengatur jenjang eselon jabatan struktural (Kepala UPT & Kasubbag TU) serta mekanisme pengangkatan dan pemberhentian aparatur sesuai regulasi kepegawaian aparatur sipil negara.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'penutup',
                    'keywords' => 'ketentuan lain lampiran nomenklatur wilayah kerja peta',
                    'badge' => 'Pasal 62 – 63',
                    'category_tag' => 'Ketentuan Lain-lain',
                    'title' => 'Lampiran Nomenklatur & Wilayah Kerja',
                    'desc' => 'Mengatur bahwa peta rincian wilayah kerja, bagan struktur organisasi, dan nomenklatur jabatan UPT merupakan bagian lampiran yang mengikat dari Peraturan Menteri.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'penutup',
                    'keywords' => 'ketentuan peralihan peraturan sebelumnya keberlanjutan tugas upt',
                    'badge' => 'Pasal 64 – 65',
                    'category_tag' => 'Ketentuan Peralihan',
                    'title' => 'Ketentuan Peralihan Operasional',
                    'desc' => 'Menjamin kepastian hukum bahwa seluruh operasional pelayanan dan penugasan aparatur tetap berjalan secara sah selama penyesuaian menuju struktur tata kerja yang baru.',
                    'is_k3' => false,
                ],
                [
                    'category' => 'penutup',
                    'keywords' => 'ketentuan penutup pencabutan peraturan lama berlaku resmi permenaker',
                    'badge' => 'Pasal 66 – 68',
                    'category_tag' => 'Ketentuan Penutup',
                    'title' => 'Pencabutan Aturan Lama & Mulai Berlaku',
                    'desc' => 'Mencabut Permenaker No. 13 Tahun 2015 serta menyatakan Peraturan Menteri Ketenagakerjaan No. 1 Tahun 2022 resmi diundangkan dan berkekuatan hukum penuh.',
                    'is_k3' => false,
                ],
            ],
            'download_card' => [
                'title' => 'Dokumen Resmi Permenaker No. 1 Tahun 2022',
                'description' => 'Salinan resmi Naskah Peraturan Menteri Ketenagakerjaan RI lengkap dengan lampiran struktur bagan organisasi dan peta wilayah kerja dapat diakses melalui portal JDIH Kemnaker.',
                'button_text' => 'Akses Portal JDIH Kemnaker',
                'button_url' => 'https://jdih.kemnaker.go.id',
            ],
        ];
    }
}
