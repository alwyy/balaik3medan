<?php

namespace App\Models;

use App\Support\JsonContentStore;

/**
 * HomeContentModel
 * Model & Data Access Layer untuk seluruh konten halaman Beranda (/) Balai K3 Medan.
 * Menyimpan perubahan ke data/home_content.json dan fallback otomatis ke nilai bawaan.
 */
class HomeContentModel extends JsonContentStore
{
    protected static function defaultFileName(): string
    {
        return 'home_content.json';
    }

    public static function defaults(): array
    {
        return [
            'hero' => [
                'badge' => 'KEMENTERIAN KETENAGAKERJAAN RI',
                'title' => 'Selamat Datang di Situs Resmi',
                'subtitle' => 'Balai Keselamatan dan Kesehatan Kerja Medan',
                'motto' => 'Mewujudkan K3 sebagai Budaya Kerja untuk SDM Tangguh dan Generasi Berdaya Saing',
                'primary_cta_text' => 'Lihat Layanan K3',
                'primary_cta_url' => 'layanan',
                'secondary_cta_text' => 'Maklumat Pelayanan',
                'secondary_cta_url' => 'maklumat',
                'slides' => [
                    'assets/gambar 4.jpeg',
                    'assets/kunker_menteri.jpg',
                    'assets/kunker_sekjen.jpg',
                ],
            ],
            'service_cards' => [
                [
                    'title' => 'Kegiatan Layanan K3',
                    'description' => 'Paket pelatihan K3 bagi tenaga medis, paramedis, dan industri dengan sertifikasi resmi.',
                    'link_text' => 'Lihat Layanan',
                    'link_url' => 'layanan',
                ],
                [
                    'title' => 'Capaian Kinerja K3',
                    'description' => 'Pengujian lingkungan kerja, udara, faktor fisik, kualitas air, hingga pemeriksaan kesehatan.',
                    'link_text' => 'Lihat Capaian',
                    'link_url' => 'capaian-kinerja',
                ],
            ],
            'activity_section' => [
                'title' => 'Aktivitas Terkini Balai K3 Medan',
                'subtitle' => 'Ikuti dokumentasi kegiatan pelayanan, bimbingan teknis, dan pengujian K3 secara langsung dari media sosial resmi kami.',
                'cta_text' => 'Ikuti Kami di Instagram @balaik3medan',
                'cta_url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw==',
            ],
            'about' => [
                'badge' => 'Profil Lembaga',
                'title' => 'Balai Keselamatan dan Kesehatan Kerja Medan',
                'image' => 'assets/kunker_pakmen.jpg',
                'paragraphs' => [
                    'Balai Keselamatan dan Kesehatan Kerja (K3) Medan merupakan Unit Pelaksana Teknis (UPT) di lingkungan Kementerian Ketenagakerjaan Republik Indonesia yang berada di bawah dan bertanggung jawab kepada Direktorat Jenderal Pembinaan Pengawasan Ketenagakerjaan dan Keselamatan dan Kesehatan Kerja (Ditjen Binwasnaker dan K3).',
                    'Pembentukan, tugas, fungsi, dan susunan organisasi Balai K3 Medan berpedoman pada Peraturan Menteri Ketenagakerjaan Republik Indonesia Nomor 1 Tahun 2022 tentang Organisasi dan Tata Kerja Unit Pelaksana Teknis di Bidang Keselamatan dan Kesehatan Kerja.',
                    'Wilayah kerja Balai K3 Medan meliputi: Provinsi Aceh, Sumatera Utara, Sumatera Barat, Riau, Kepulauan Riau, Jambi, Bangka Belitung, Bengkulu, dan Sumatera Selatan.',
                ],
            ],
            'visi_misi' => [
                'title' => 'Visi & Misi',
                'subtitle' => 'Landasan arah strategis Balai K3 Medan dalam mewujudkan keselamatan, kesehatan, dan produktivitas tenaga kerja di seluruh wilayah Pulau Sumatera.',
                'visi' => 'Terpenuhinya syarat Keselamatan dan Kesehatan Kerja (K3) di tempat kerja guna mewujudkan tenaga kerja yang produktif dan sejahtera.',
                'misi' => [
                    [
                        'tag' => 'Pengujian & Akreditasi',
                        'title' => 'Layanan Uji K3 & Laboratorium',
                        'description' => 'Memberikan layanan pengujian K3 bagi masyarakat industri melalui laboratorium terakreditasi KAN dan SDM kompeten, serta layanan bantuan teknis pemenuhan syarat K3.',
                        'chips' => ['Lab Terakreditasi', 'Bantuan Teknis'],
                    ],
                    [
                        'tag' => 'Kapasitas & Pelatihan',
                        'title' => 'Pelatihan Tenaga Kerja Terampil',
                        'description' => 'Mempersiapkan tenaga kerja yang terampil di bidang K3 melalui pelatihan sesuai kebutuhan perusahaan dan pemetaan potensi bahaya di lingkungan tempat kerja.',
                        'chips' => ['Uji Kompetensi', 'Sertifikasi Resmi'],
                    ],
                    [
                        'tag' => 'Edukasi & Kemitraan',
                        'title' => 'Penyebaran Budaya & Informasi K3',
                        'description' => 'Memberikan kontribusi aktif dalam penyebaran informasi, literasi, dan edukasi K3 kepada masyarakat luas, perguruan tinggi, serta jejaring pengawas ketenagakerjaan.',
                        'chips' => ['Jejaring 9 Provinsi', 'Edukasi Publik'],
                    ],
                ],
            ],
            'wilayah' => [
                'section_title' => 'Wilayah Kerja Balai K3 Medan',
                'lead_title' => 'Cakupan 9 Provinsi Wilayah Kerja',
                'lead_description' => 'Berdasarkan Permenaker RI Nomor 1 Tahun 2022, Balai K3 Medan mengampu pelayanan dan pengujian K3 di 9 provinsi Pulau Sumatera:',
                'provinces' => [
                    ['code' => 'sumut', 'name' => 'Sumatera Utara', 'is_pusat' => true, 'badge' => 'Kantor Balai'],
                    ['code' => 'aceh', 'name' => 'Aceh', 'is_pusat' => false, 'badge' => ''],
                    ['code' => 'riau', 'name' => 'Riau', 'is_pusat' => false, 'badge' => ''],
                    ['code' => 'kepri', 'name' => 'Kepulauan Riau', 'is_pusat' => false, 'badge' => ''],
                    ['code' => 'sumbar', 'name' => 'Sumatera Barat', 'is_pusat' => false, 'badge' => ''],
                    ['code' => 'jambi', 'name' => 'Jambi', 'is_pusat' => false, 'badge' => ''],
                    ['code' => 'bengkulu', 'name' => 'Bengkulu', 'is_pusat' => false, 'badge' => ''],
                    ['code' => 'sumsel', 'name' => 'Sumatera Selatan', 'is_pusat' => false, 'badge' => ''],
                    ['code' => 'babel', 'name' => 'Kepulauan Bangka Belitung', 'is_pusat' => false, 'badge' => ''],
                ],
            ],
            'contact' => [
                'pengaduan_title' => 'Layanan Pengaduan & Kendala',
                'pengaduan_desc' => 'Jika ada laporan, masukan, atau kendala terkait pelayanan kami, Anda dapat mengisi formulir pengaduan secara online melalui Google Form berikut:',
                'pengaduan_btn_text' => 'Isi Google Form Pengaduan',
                'pengaduan_url' => 'https://tinyurl.com/FormPengaduanBalaiK3Medan',
                'heading' => 'Hubungi Kami',
                'phone' => '(061) 6850613',
                'email' => 'balaik3medan@gmail.com',
                'address' => 'Jl. KL. Yos Sudarso No.64, Titi Papan, Kec. Medan Deli, Kota Medan, Sumatera Utara 20242',
                'map_embed_url' => 'https://maps.google.com/maps?q=balai%20k3%20medan&t=&z=15&output=embed',
            ],
        ];
    }
}
