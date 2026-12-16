<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pengaturan Gateway Layanan Eksternal (Development / Production)
    |--------------------------------------------------------------------------
    */
    'external' => [
        'enabled' => filter_var(env('LAYANAN_EXTERNAL_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'targets' => [
            'pengujian' => [
                'url' => (string) env('LAYANAN_PENGUJIAN_URL', ''),
                'label' => 'Permohonan Pengujian K3',
            ],
            'pelatihan' => [
                'url' => (string) env('LAYANAN_PELATIHAN_URL', ''),
                'label' => 'Pendaftaran Pelatihan & Bimtek K3',
            ],
            'kesehatan' => [
                'url' => (string) env('LAYANAN_KESEHATAN_URL', ''),
                'label' => 'Permohonan Pemeriksaan Kesehatan Kerja',
            ],
        ],
        'allowed_hosts' => array_values(array_filter(array_map(
            static fn (string $host): string => strtolower(trim($host)),
            explode(',', (string) env('LAYANAN_ALLOWED_HOSTS', ''))
        ))),
        'fallback_email' => (string) env('LAYANAN_FALLBACK_EMAIL', 'tu.balaik3medan@kemnaker.go.id'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Template Surat Permohonan Fisik (Google Drive)
    |--------------------------------------------------------------------------
    */
    'templates' => [
        'surat_permohonan_gdrive_url' => (string) env(
            'LAYANAN_TEMPLATE_SURAT_GDRIVE_URL',
            'https://docs.google.com/document/d/1_V4L8X6ZjvTPYYidjli7kJ-IgIlO_IcvzSwGvLPyi_c/export?format=docx'
        ),
        'surat_permohonan_label' => 'Download Template Surat Fisik (Google Drive)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Akreditasi Laboratorium Resmi (KAN)
    |--------------------------------------------------------------------------
    */
    'kan' => [
        'code' => 'KAN LP-812-IDN',
        'standard' => 'SNI ISO/IEC 17025:2017',
        'valid_until' => '2027-05-22',
        'valid_until_label' => '22 Mei 2027',
    ],

    /*
    |--------------------------------------------------------------------------
    | Identitas, Kontak, dan Media Sosial Resmi Balai K3 Medan
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'institution' => 'Balai Keselamatan dan Kesehatan Kerja (K3) Medan',
        'ministry' => 'Kementerian Ketenagakerjaan Republik Indonesia',
        'address' => 'Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244',
        'email' => 'tu.balaik3medan@kemnaker.go.id',
        'website' => 'https://balaik3medan.kemnaker.go.id',
        'website_label' => 'balaik3medan.kemnaker.go.id',
        'phone' => '(062) 85151222588 ',
        'whatsapp' => (string) env('LAYANAN_WHATSAPP_NUMBER', '6285151222588'),
        'motto' => 'Mewujudkan K3 sebagai Budaya Kerja untuk SDM Tangguh dan Generasi Berdaya Saing',
        'pengaduan_url' => 'https://tinyurl.com/FormPengaduanBalaiK3Medan',
        'social' => [
            'instagram' => [
                'handle' => '@balaik3medan',
                'url' => 'https://www.instagram.com/balaik3medan',
            ],
            'facebook' => [
                'name' => 'Balai Keselamatan dan Kesehatan Kerja Medan',
                'url' => null, // TODO(konfirmasi): URL resmi halaman Facebook
            ],
            'youtube' => [
                'name' => 'Balai K3 Medan',
                'url' => null, // TODO(konfirmasi): URL resmi kanal YouTube
            ],
        ],
        // TODO(konfirmasi): Koordinat lintang & bujur pasti kantor Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244
        'coordinates' => [
            'lat' => null,
            'lng' => null,
            'fallback_center' => [3.685, 98.665],
        ],
    ],
];
