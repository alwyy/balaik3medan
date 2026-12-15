@extends('layouts.app')

@section('content')
@php
    $hc = $homeContent ?? \App\Models\HomeContentModel::getData();
    $hcHero = $hc['hero'] ?? [];
    $hcSlides = !empty($hcHero['slides']) && is_array($hcHero['slides'])
        ? $hcHero['slides']
        : ['assets/gambar 4.jpeg', 'assets/kunker_menteri.jpg', 'assets/kunker_sekjen.jpg'];
    $hcServices = $hc['service_cards'] ?? [];
    $hcActivity = $hc['activity_section'] ?? [];
    $hcAbout = $hc['about'] ?? [];
@endphp
<section class="home" id="home">
    <div class="slider" id="slider">
        @foreach ($hcSlides as $sIdx => $slidePath)
            @php
                $slideUrl = str_starts_with((string) $slidePath, 'http') ? $slidePath : asset((string) $slidePath);
            @endphp
            <div class="slide {{ $sIdx === 0 ? 'active' : '' }}" style="background-image:url('{{ $slideUrl }}')"></div>
        @endforeach
    </div>

    <!-- OVERLAY -->
    <div class="hero-overlay"></div>

    <!-- HERO TEXT -->
    <div class="home-text" data-enter>
        <h1 class="hero-enter-2">{{ $hcHero['badge'] ?? 'KEMENTERIAN KETENAGAKERJAAN RI' }}</h1>
        <h2 class="hero-enter-2">{{ $hcHero['subtitle'] ?? 'Balai Keselamatan dan Kesehatan Kerja Medan' }}</h2>
        @php
            $mottoText = (string) ($hcHero['motto'] ?? ($contact['motto'] ?? 'Mewujudkan K3 sebagai Budaya Kerja untuk SDM Tangguh dan Generasi Berdaya Saing'));
            $mottoHtml = preg_replace('/\bdan\s+/i', 'dan<br>', e($mottoText), 1);
        @endphp
        <p class="hero-motto-text hero-enter-3">{!! $mottoHtml !!}</p>

        @php
            $kan = $kanStatus ?? ['code' => 'KAN LP-812-IDN', 'standard' => 'SNI ISO/IEC 17025:2017', 'valid_until_label' => '22 Mei 2027', 'is_valid' => true, 'status_label' => 'Berlaku'];
        @endphp

        <div class="hero-actions hero-enter-4">
            <a href="{{ url('jenis') }}" class="btn btn-primary">
                Jenis Layanan
            </a>
            <a href="#contact" class="btn btn-secondary">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<!-- CARD LAYANAN (KEGIATAN LAYANAN & CAPAIAN KINERJA) -->
<section class="services" id="services">
    <div class="container services-grid">

        <div class="service-card">
            <div class="icon-circle">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
            <h3>{{ $hcServices[0]['title'] ?? 'Kegiatan Layanan K3' }}</h3>
            <a href="<?= url($hcServices[0]['link_url'] ?? 'layanan') ?>" class="service-card-link">
                <span>{{ $hcServices[0]['link_text'] ?? 'Lihat Layanan' }}</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
        </div>

        <div class="service-card">
            <div class="icon-circle">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
            </div>
            <h3>{{ $hcServices[1]['title'] ?? 'Capaian Kinerja K3' }}</h3>
            <a href="<?= url($hcServices[1]['link_url'] ?? 'capaian-kinerja') ?>" class="service-card-link">
                <span>{{ $hcServices[1]['link_text'] ?? 'Lihat Capaian' }}</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
        </div>

    </div>
</section>

<!-- SECTION AKTIVITAS INSTAGRAM CAROUSEL -->
<section class="activity-section" id="aktivitas">
    <div class="container activity-header-wrap">
        <span class="section-label">Media Sosial</span>
        <h2 class="activity-title">{{ $hcActivity['title'] ?? 'Aktivitas Terkini' }}</h2>
    </div>

    <div class="activity-carousel-wrapper" id="activityCarouselWrapper" aria-roledescription="carousel" aria-label="Aktivitas Instagram Balai K3 Medan">
        
        <!-- BUTTON PREV -->
        <button type="button" class="activity-carousel-btn btn-prev" id="activityPrevBtn" aria-label="Lihat Aktivitas Sebelumnya" title="Sebelumnya">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>

        <!-- VIEWPORT & TRACK -->
        <div class="activity-carousel-viewport" id="activityViewport">
            <div class="activity-carousel-track" id="activityTrack">
                <?php 
                $feedActivities = !empty($activities) ? $activities : [
                    ['id' => 1, 'image' => 'assets/activities/post_1.jpg', 'tag' => '#MaklumatPelayanan', 'title' => 'Maklumat Pelayanan Balai K3 Medan', 'url' => 'https://www.instagram.com/balaik3medan/p/Dfq9tfmsW0z/'],
                    ['id' => 2, 'image' => 'assets/activities/post_2.jpg', 'tag' => '#SosialisasiK3', 'title' => 'Sosialisasi Penerapan K3 (SMK3 & Manajemen Risiko)', 'url' => 'https://www.instagram.com/balaik3medan/p/DUC7bEhk_QG/'],
                    ['id' => 3, 'image' => 'assets/activities/post_3.jpg', 'tag' => '#ProgramGratis', 'title' => 'Program Gratis Pengujian K3 Tahun 2026', 'url' => 'https://www.instagram.com/balaik3medan/p/DTu5FyUk6TC/'],
                    ['id' => 4, 'image' => 'assets/activities/post_4.jpg', 'tag' => '#KeselamatanKerja', 'title' => 'Kembali Selamat Bersama Keluarga', 'url' => 'https://www.instagram.com/balaik3medan/reel/DghLNZYMMI1/'],
                    ['id' => 5, 'image' => 'assets/activities/post_5.jpg', 'tag' => '#PelatihanK3', 'title' => 'Pelatihan K3 Dasar Mahasiswa STIKES Sentral', 'url' => 'https://www.instagram.com/balaik3medan/p/Dgek7FfE8nI/'],
                    ['id' => 6, 'image' => 'assets/activities/post_6.jpg', 'tag' => '#SelamatSukses', 'title' => 'Pelantikan Direktur Pembinaan Pengawas Ketenagakerjaan & Penguji K3', 'url' => 'https://www.instagram.com/balaik3medan/p/DgMZVNeFmuU/'],
                    ['id' => 7, 'image' => 'assets/activities/post_7.jpg', 'tag' => '#PatuhAPD', 'title' => 'Jangan Skip APD di Tempat Kerja', 'url' => 'https://www.instagram.com/balaik3medan/p/DgMDSAqMNHb/'],
                    ['id' => 8, 'image' => 'assets/activities/post_8.jpg', 'tag' => '#PengujianK3', 'title' => 'Sepekan Kegiatan Pengujian Lingkungan Kerja & K3', 'url' => 'https://www.instagram.com/balaik3medan/p/Df9WfGqk9UB/'],
                    ['id' => 9, 'image' => 'assets/activities/post_9.jpg', 'tag' => '#Resertifikasi', 'title' => 'Kegiatan Resertifikasi ISO 9001:2015 Balai K3 Medan', 'url' => 'https://www.instagram.com/balaik3medan/p/Df6kQVYlige/'],
                    ['id' => 10, 'image' => 'assets/activities/post_10.jpg', 'tag' => '#ForumKonsultasi', 'title' => 'Forum Konsultasi Publik Tahun 2026', 'url' => 'https://www.instagram.com/balaik3medan/p/Df3-qxnliML/'],
                    ['id' => 11, 'image' => 'assets/activities/post_11.jpg', 'tag' => '#MagangHUB', 'title' => 'Selamat Datang Peserta Magang HUB Batch 3 Angkatan 2', 'url' => 'https://www.instagram.com/balaik3medan/p/DfzH2R9k0FY/'],
                    ['id' => 12, 'image' => 'assets/activities/post_12.jpg', 'tag' => '#Purnabakti', 'title' => 'Acara Perpisahan & Purnabakti Pegawai Balai K3 Medan', 'url' => 'https://www.instagram.com/balaik3medan/p/Dftt9cqE-UP/']
                ];
                foreach ($feedActivities as $idx => $act): 
                    $actUrl = \App\Models\InstagramModel::sanitizeUrl($act['url'] ?? null);
                    $actImg = \App\Models\InstagramModel::sanitizeImage($act['image'] ?? null);
                    $actImgSrc = str_starts_with($actImg, 'http') ? $actImg : asset($actImg);
                ?>
                <div class="activity-card" data-activity-id="<?= $idx ?>">
                    <div class="activity-card-media img-skeleton-wrap">
                        <img src="<?= htmlspecialchars($actImgSrc) ?>" alt="<?= htmlspecialchars($act['title']) ?>" loading="lazy" decoding="async">
                    </div>

                    <div class="activity-card-body">
                        <span class="activity-card-tag"><?= htmlspecialchars($act['tag'] ?? '#KegiatanK3') ?></span>
                        <h3 class="activity-card-title"><?= htmlspecialchars($act['title']) ?></h3>
                        <a href="<?= htmlspecialchars($actUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-activity-follow" aria-label="Buka postingan <?= htmlspecialchars($act['title']) ?> di Instagram">
                            <span>Lihat Postingan</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- BUTTON NEXT -->
        <button type="button" class="activity-carousel-btn btn-next" id="activityNextBtn" aria-label="Lihat Aktivitas Berikutnya" title="Berikutnya">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>

    </div>

    <!-- CAROUSEL INDICATORS / DOTS & INSTAGRAM CTA -->
    <div class="activity-footer-controls">
        <div class="activity-dots" id="activityDots"></div>
        <div class="activity-ig-cta">
            <a href="https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="btn-flow">
                <span>Ikuti @balaik3medan</span>
                <span class="icon-flow" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </a>
        </div>
    </div>
</section>


<!-- ABOUT / PROFIL -->
<section class="about-modern" id="about">
    <div class="container about-container">
        <!-- FOTO -->
        @php
            $aboutImg = (string) ($hcAbout['image'] ?? 'assets/kunker_pakmen.jpg');
            $aboutImgUrl = str_starts_with($aboutImg, 'http') ? $aboutImg : asset($aboutImg);
            $aboutParagraphs = !empty($hcAbout['paragraphs']) && is_array($hcAbout['paragraphs'])
                ? $hcAbout['paragraphs']
                : [
                    'Balai Keselamatan dan Kesehatan Kerja (K3) Medan merupakan Unit Pelaksana Teknis (UPT) di bawah Direktorat Jenderal Pembinaan Pengawasan Ketenagakerjaan dan Keselamatan dan Kesehatan Kerja (Ditjen Binwasnaker dan K3), Kementerian Ketenagakerjaan Republik Indonesia, berdasarkan Permenaker RI Nomor 1 Tahun 2022.',
                    'Wilayah kerja Balai K3 Medan meliputi 9 provinsi: Aceh, Sumatera Utara, Sumatera Barat, Riau, Kepulauan Riau, Jambi, Bangka Belitung, Bengkulu, dan Sumatera Selatan.',
                ];
        @endphp
        <div class="about-image img-skeleton-wrap">
            <img src="{{ $aboutImgUrl }}" alt="{{ $hcAbout['title'] ?? 'Tentang Balai K3 Medan' }}" loading="lazy">
        </div>
        <!-- KETERANGAN -->
        <div class="about-desc">
            <span class="section-label">{{ $hcAbout['badge'] ?? 'Profil Lembaga' }}</span>
            <h2>{{ $hcAbout['title'] ?? 'Balai Keselamatan dan Kesehatan Kerja Medan' }}</h2>
            @foreach ($aboutParagraphs as $para)
                <p>{{ $para }}</p>
            @endforeach
        </div>
    </div>
</section>

<!-- WILAYAH KERJA -->
<section class="wilayah-section" id="wilayah-kerja">
    <div class="container">
        <div class="wilayah-section-head">
            <span class="section-label">Wilayah Kerja</span>
            <h2 class="section-title">Cakupan 9 Provinsi Wilayah Kerja</h2>
        </div>

        <div class="wilayah-container">

            <!-- PETA INTERAKTIF (LEAFLET.JS) -->
            <div class="wilayah-map-wrap" id="wilayahMapWrap" data-lenis-prevent>
                <div id="wilayah-map" class="wilayah-map-container" data-lenis-prevent aria-label="Peta Interaktif Wilayah Kerja Balai K3 Medan"></div>
                
                <div class="map-hint-pill">
                    <span class="hint-dot"></span>
                    <span>Klik wilayah</span>
                </div>

                <!-- TOMBOL RESET TAMPILAN -->
                <button type="button" class="btn-map-reset" id="btnResetMap" title="Kembalikan Tampilan Seluruh Sumatera">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                    <span>Reset</span>
                </button>
            </div>

            <!-- DAFTAR 9 PROVINSI INTERAKTIF -->
            <div class="wilayah-content">
                <p class="wilayah-lead">Permenaker RI Nomor 1 Tahun 2022:</p>

                <!-- DAFTAR RESMI 9 PROVINSI -->
                <div class="wilayah-list" id="wilayahList" role="list">
                    <button type="button" class="wilayah-item is-pusat active" data-province="sumut" role="listitem" title="Lihat lokasi Sumatera Utara">
                        <span class="wilayah-dot dot-pusat"></span>
                        <div class="wilayah-item-text">
                            <strong>Sumatera Utara</strong>
                        </div>
                        <span class="wilayah-badge-tag">Kantor Balai</span>
                    </button>

                    <button type="button" class="wilayah-item" data-province="aceh" role="listitem" title="Lihat lokasi Aceh">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Aceh</strong>
                        </div>
                    </button>

                    <button type="button" class="wilayah-item" data-province="riau" role="listitem" title="Lihat lokasi Riau">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Riau</strong>
                        </div>
                    </button>

                    <button type="button" class="wilayah-item" data-province="kepri" role="listitem" title="Lihat lokasi Kepulauan Riau">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Kepulauan Riau</strong>
                        </div>
                    </button>

                    <button type="button" class="wilayah-item" data-province="sumbar" role="listitem" title="Lihat lokasi Sumatera Barat">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Sumatera Barat</strong>
                        </div>
                    </button>

                    <button type="button" class="wilayah-item" data-province="jambi" role="listitem" title="Lihat lokasi Jambi">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Jambi</strong>
                        </div>
                    </button>

                    <button type="button" class="wilayah-item" data-province="bengkulu" role="listitem" title="Lihat lokasi Bengkulu">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Bengkulu</strong>
                        </div>
                    </button>

                    <button type="button" class="wilayah-item" data-province="sumsel" role="listitem" title="Lihat lokasi Sumatera Selatan">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Sumatera Selatan</strong>
                        </div>
                    </button>

                    <button type="button" class="wilayah-item" data-province="babel" role="listitem" title="Lihat lokasi Kepulauan Bangka Belitung">
                        <span class="wilayah-dot"></span>
                        <div class="wilayah-item-text">
                            <strong>Kepulauan Bangka Belitung</strong>
                        </div>
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FAQ & MAKLUMAT SECTION (SEBELUM FOOTER) -->
<section class="faq-section" id="faq">
    <div class="container">
        <div class="info-grid">
            <div>
                <div class="faq-header">
                    <span class="section-label">Informasi</span>
                    <h2 class="faq-title">Pertanyaan yang Sering Diajukan</h2>
                </div>

                <div class="faq-list">
                    <div class="faq-item is-open">
                        <button type="button" class="faq-question" aria-expanded="true">
                            <span>Bagaimana cara mengajukan permohonan pengujian K3 di Balai K3 Medan?</span>
                            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            Permohonan pengujian dapat diajukan melalui menu Jenis Layanan pada halaman ini dengan memilih layanan yang dibutuhkan, lalu mengikuti prosedur permohonan resmi atau menghubungi kontak layanan Balai K3 Medan.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" aria-expanded="false">
                            <span>Provinsi mana saja yang menjadi wilayah kerja Balai K3 Medan?</span>
                            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            Berdasarkan Permenaker RI Nomor 1 Tahun 2022, wilayah kerja Balai K3 Medan mencakup 9 provinsi di Pulau Sumatera: Aceh, Sumatera Utara, Sumatera Barat, Riau, Kepulauan Riau, Jambi, Bengkulu, Sumatera Selatan, dan Kepulauan Bangka Belitung.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" aria-expanded="false">
                            <span>Kapan jam operasional pelayanan Balai K3 Medan?</span>
                            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            Pelayanan dibuka setiap hari Senin sampai Kamis pukul 07.30 - 16.00 WIB dan hari Jumat pukul 07.30 - 16.30 WIB (Sabtu, Minggu, dan Hari Libur Nasional tutup).
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" aria-expanded="false">
                            <span>Apakah laboratorium pengujian Balai K3 Medan telah terakreditasi?</span>
                            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            Ya, laboratorium pengujian Balai K3 Medan telah terakreditasi oleh Komite Akreditasi Nasional (KAN) sesuai standar SNI ISO/IEC 17025:2017.
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="faq-header">
                    <span class="section-label">Komitmen Layanan</span>
                    <h2 class="faq-title">Maklumat Pelayanan</h2>
                </div>

                <div class="maklumat-home-outer">
                    <div class="maklumat-home-frame maklumat-home-frame--img">
                        <a href="<?= url('maklumat') ?>">
                            <img class="maklumat-home-img" src="<?= asset('assets/maklumat_2026.jpg') ?>" alt="Maklumat Pelayanan Balai Keselamatan dan Kesehatan Kerja Medan: dengan ini kami seluruh pegawai menyatakan siap menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan dan siap menerima kritik, saran, dan sanksi guna perbaikan pelayanan. Medan, 29 Oktober 2026, dr. Santi Yuliandari, M.Kes." width="1440" height="1800" loading="lazy">
                        </a>
                    </div>
                </div>
                <div class="maklumat-home-cta">
                    <a href="<?= url('maklumat') ?>" class="btn-flow">
                        <span>Lihat Maklumat</span>
                        <span class="icon-flow" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- POP-UP AWAL INSTAGRAM (@balaik3medan) - FEED IG LANGSUNG -->
<div id="igWelcomePopup" class="ig-popup-backdrop" data-lenis-prevent role="dialog" aria-modal="true" aria-label="Informasi Instagram Balai K3 Medan">
    <div class="ig-popup-stage">
        <div class="ig-popup-card">
            <div class="ig-popup-header">
                <a href="https://www.instagram.com/balaik3medan" target="_blank" rel="noopener noreferrer" class="ig-popup-author">
                    <span class="ig-popup-avatar">
                        <img src="<?= asset('assets/logokemnaker.png') ?>" alt="Balai K3 Medan">
                    </span>
                    <span class="ig-popup-username">balaik3medan</span>
                    <svg class="ig-popup-verified" width="14" height="14" viewBox="0 0 24 24" fill="#3897f0" aria-label="Terverifikasi">
                        <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </a>
                <button type="button" class="ig-popup-close" aria-label="Tutup pop-up">&times;</button>
            </div>

            <div class="ig-popup-body">
                <div class="ig-popup-track" id="igPopupTrack">
                    <?php
                    $popupSlides = array_slice($activities ?? $feedActivities ?? [], 0, 12);
                    foreach ($popupSlides as $idx => $post):
                        $safeImg = \App\Models\InstagramModel::sanitizeImage($post['image'] ?? null, 'assets/activities/post_1.jpg');
                        $imgSrc = str_starts_with($safeImg, 'http') ? $safeImg : asset($safeImg);
                        $postUrl = \App\Models\InstagramModel::sanitizeUrl($post['url'] ?? null);
                        $postTitle = $post['title'] ?? 'Kegiatan Balai K3 Medan';
                    ?>
                    <div class="ig-popup-slide<?= $idx === 0 ? ' is-active' : '' ?>" data-index="<?= $idx ?>">
                        <a href="<?= htmlspecialchars($postUrl) ?>" target="_blank" rel="noopener noreferrer" class="ig-popup-media" aria-label="Buka postingan <?= htmlspecialchars($postTitle) ?> di Instagram">
                            <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($postTitle) ?>">
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>

                <button type="button" id="igPopupPrev" class="ig-popup-nav ig-popup-prev" aria-label="Slide sebelumnya">&#10094;</button>
                <button type="button" id="igPopupNext" class="ig-popup-nav ig-popup-next" aria-label="Slide berikutnya">&#10095;</button>
                <div class="ig-popup-dots" id="igPopupDots"></div>
            </div>
        </div>
    </div>
</div>

<style nonce="{{ $cspNonce ?? '' }}">
.ig-popup-backdrop {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(10, 15, 28, 0.68);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}
.ig-popup-backdrop.is-open {
    opacity: 1;
    visibility: visible;
}
.ig-popup-stage {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: min(480px, calc((100vh - 115px) * 0.8));
    max-height: calc(100vh - 3rem);
    margin: 1.5rem;
    opacity: 0;
    transform: scale(0.92) translateY(20px);
    transition: opacity 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275),
                transform 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.ig-popup-backdrop.is-open .ig-popup-stage {
    opacity: 1;
    transform: scale(1) translateY(0);
}
.ig-popup-card {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 3rem);
}
.ig-popup-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    border-bottom: 1px solid #efefef;
    background: #ffffff;
    flex-shrink: 0;
}
.ig-popup-author {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #262626;
    font-weight: 700;
    font-size: 0.9rem;
    line-height: 1;
}
.ig-popup-author:hover {
    color: #8e8e8e;
}
.ig-popup-verified {
    display: block;
    flex-shrink: 0;
}
.ig-popup-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    overflow: hidden;
    background: linear-gradient(45deg, #15406a, #0b4da2);
    padding: 2px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ig-popup-avatar img {
    width: 75%;
    height: 75%;
    object-fit: contain;
    display: block;
}
.ig-popup-close {
    background: none;
    border: none;
    font-size: 24px;
    line-height: 1;
    color: #262626;
    cursor: pointer;
    padding: 4px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease;
}
.ig-popup-close:hover {
    background: #f0f0f0;
}
.ig-popup-body {
    position: relative;
    width: 100%;
    flex: 1 1 auto;
    min-height: 0;
    aspect-ratio: 4 / 5;
    background: #fafafa;
    overflow: hidden;
}
.ig-popup-track {
    display: flex;
    width: 100%;
    height: 100%;
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}
.ig-popup-slide {
    min-width: 100%;
    width: 100%;
    height: 100%;
    flex-shrink: 0;
}
.ig-popup-media {
    display: block;
    width: 100%;
    height: 100%;
    background: #fafafa;
}
.ig-popup-media img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}
.ig-popup-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    border: none;
    color: #262626;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transition: all 0.2s ease;
    opacity: 0.8;
}
.ig-popup-nav:hover {
    opacity: 1;
    transform: translateY(-50%) scale(1.1);
}
.ig-popup-prev { left: 10px; }
.ig-popup-next { right: 10px; }
.ig-popup-dots {
    position: absolute;
    bottom: 12px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 5px;
    z-index: 10;
}
.ig-popup-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    transition: all 0.3s ease;
    cursor: pointer;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}
.ig-popup-dot.active {
    background: #ffffff;
    transform: scale(1.3);
}
@media (max-width: 520px) {
    .ig-popup-stage {
        max-width: calc(100vw - 2rem);
        max-height: calc(100vh - 2rem);
        margin: 1rem;
    }
    .ig-popup-card {
        max-height: calc(100vh - 2rem);
    }
}
</style>

<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('igWelcomePopup');
    const track = document.getElementById('igPopupTrack');
    const slides = Array.from(document.querySelectorAll('#igPopupTrack .ig-popup-slide'));
    const dotsContainer = document.getElementById('igPopupDots');
    const prevBtn = document.getElementById('igPopupPrev');
    const nextBtn = document.getElementById('igPopupNext');
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!popup || !track || !slides.length) return;

    let current = 0;

    function updateCards() {
        track.style.transform = 'translateX(-' + (current * 100) + '%)';
        slides.forEach((slide, idx) => {
            slide.classList.toggle('is-active', idx === current);
        });

        dotsContainer.textContent = '';
        slides.forEach((_, idx) => {
            const dot = document.createElement('span');
            dot.className = 'ig-popup-dot' + (idx === current ? ' active' : '');
            dot.addEventListener('click', () => goTo(idx));
            dotsContainer.appendChild(dot);
        });
    }

    function goTo(index) {
        current = (index + slides.length) % slides.length;
        updateCards();
    }

    function closePopup() {
        popup.classList.remove('is-open');
        clearInterval(autoSlide);
    }

    popup.querySelectorAll('.ig-popup-close').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            closePopup();
        });
    });

    prevBtn.addEventListener('click', (e) => { e.stopPropagation(); goTo(current - 1); });
    nextBtn.addEventListener('click', (e) => { e.stopPropagation(); goTo(current + 1); });
    popup.addEventListener('click', (e) => {
        if (e.target === popup) {
            closePopup();
        }
    });
    document.addEventListener('keydown', (e) => {
        if (!popup.classList.contains('is-open')) return;
        if (e.key === 'Escape') closePopup();
        if (e.key === 'ArrowLeft') goTo(current - 1);
        if (e.key === 'ArrowRight') goTo(current + 1);
    });

    updateCards();
    requestAnimationFrame(() => popup.classList.add('is-open'));

    let autoSlide = prefersReducedMotion ? null : setInterval(() => goTo(current + 1), 4500);
    const stage = popup.querySelector('.ig-popup-stage');
    stage.addEventListener('mouseenter', () => clearInterval(autoSlide));
    stage.addEventListener('mouseleave', () => {
        if (!prefersReducedMotion) {
            clearInterval(autoSlide);
            autoSlide = setInterval(() => goTo(current + 1), 4500);
        }
    });
});
</script>

@endsection
