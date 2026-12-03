@extends('layouts.app')

@section('content')
<section class="home" id="home">
    <div class="slider" id="slider">
        <div class="slide active" style="background-image:url('<?= asset('assets/gambar 4.jpeg') ?>')"></div>
        <div class="slide" style="background-image:url('<?= asset('assets/bimbingan teknis.jpg') ?>')"></div>
        <div class="slide" style="background-image:url('<?= asset('assets/overlay.jpg') ?>')"></div>
    </div>

    <!-- OVERLAY -->
    <div class="hero-overlay"></div>

    <!-- HERO TEXT (Taste-Skill Rule 5: data-enter & fold-action) -->
    <div class="home-text" data-enter>
        <div class="hero-badge hero-enter-1">KEMENTERIAN KETENAGAKERJAAN RI</div>
        <h1 class="hero-enter-2">Selamat Datang di Situs Resmi</h1>
        <h2 class="hero-enter-2">Balai Keselamatan dan Kesehatan Kerja Medan</h2>
        <p class="hero-enter-3">Kecepatan, Akurasi, Ketepatan, dan Akuntabel dalam Pelayanan K3</p>
        <div class="hero-actions hero-enter-4">
            <a href="<?= url('layanan') ?>" class="btn btn-primary btn-shimmer">
                Lihat Layanan K3
            </a>
            <a href="<?= url('maklumat') ?>" class="btn btn-secondary">
                Maklumat Pelayanan
            </a>
        </div>
    </div>
</section>

<!-- CARD LAYANAN (KEGIATAN LAYANAN & CAPAIAN KINERJA) -->
<section class="services" id="services">
    <div class="container services-grid">

        <div class="service-card">
            <div class="icon-circle">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
            <h3>Kegiatan Layanan K3</h3>
            <p>
                Paket pelatihan K3 bagi tenaga medis, paramedis,
                dan industri dengan sertifikasi resmi.
            </p>
            <a href="<?= url('layanan') ?>" class="service-card-link">
                Lihat Layanan
            </a>
        </div>

        <div class="service-card">
            <div class="icon-circle">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
            </div>
            <h3>Capaian Kinerja K3</h3>
            <p>
                Pengujian lingkungan kerja, udara, faktor fisik,
                kualitas air, hingga pemeriksaan kesehatan.
            </p>
            <a href="<?= url('capaian-kinerja') ?>" class="service-card-link">
                Lihat Capaian
            </a>
        </div>

    </div>
</section>

<!-- SECTION AKTIVITAS INSTAGRAM CAROUSEL (DI BAWAH MENU LAYANAN) -->
<section class="activity-section" id="aktivitas">
    <div class="activity-bg-glow"></div>
    <div class="container activity-header-wrap">
        <h2 class="activity-title">Aktivitas Terkini Balai K3 Medan</h2>
        <p class="activity-subtitle">
            Ikuti dokumentasi kegiatan pelayanan, bimbingan teknis, dan pengujian K3 secara langsung dari media sosial resmi kami.
        </p>
    </div>

    <div class="activity-carousel-wrapper" id="activityCarouselWrapper" aria-roledescription="carousel" aria-label="Aktivitas Instagram Balai K3 Medan">
        
        <!-- BUTTON PREV (KIRI) DENGAN HOVER COLOR EFFECT -->
        <button type="button" class="activity-carousel-btn btn-prev" id="activityPrevBtn" aria-label="Lihat Aktivitas Sebelumnya" title="Sebelumnya">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>

        <!-- VIEWPORT & TRACK -->
        <div class="activity-carousel-viewport" id="activityViewport">
            <div class="activity-carousel-track" id="activityTrack">
                <?php 
                $feedActivities = !empty($activities) ? $activities : [
                    ['id' => 1, 'image' => 'assets/activities/post_1.jpg', 'tag' => '#Resertifikasi', 'title' => 'Pelaksanaan Resertifikasi ISO 9001:2015', 'caption' => 'Dokumentasi kegiatan pelaksanaan resertifikasi ISO 9001:2015 Balai K3 Medan, Senin–Rabu, 16–18 November 2026.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 2, 'image' => 'assets/activities/post_2.jpg', 'tag' => '#ForumKonsultasi', 'title' => 'Forum Konsultasi Publik Secara Daring', 'caption' => 'Dokumentasi kegiatan pelaksanaan Forum Konsultasi Publik Balai K3 Medan yang dilaksanakan secara daring, Selasa, 17 November 2026.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 3, 'image' => 'assets/activities/post_3.jpg', 'tag' => '#MagangHUB', 'title' => 'Selamat Datang Peserta Magang HUB Batch 3 Angkatan 2', 'caption' => 'Selamat datang kepada seluruh peserta Magang HUB Batch 3 Angkatan 2 di Balai Keselamatan dan Kesehatan Kerja Medan.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 4, 'image' => 'assets/activities/post_4.jpg', 'tag' => '#Perpisahan', 'title' => 'Acara Perpisahan Pegawai Balai K3 Medan', 'caption' => 'Dokumentasi kegiatan acara perpisahan pegawai Balai K3 Medan, Rabu, 12 November 2026.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 5, 'image' => 'assets/activities/post_5.jpg', 'tag' => '#SeleksiMagang', 'title' => 'Pelaksanaan Seleksi MagangHUB Balai K3 Medan', 'caption' => 'Dokumentasi kegiatan pelaksanaan seleksi MagangHUB di Balai K3 Medan, Senin–Selasa, 9–10 November 2026.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 6, 'image' => 'assets/activities/post_6.jpg', 'tag' => '#Reakreditasi', 'title' => 'Pelaksanaan Reakreditasi ISO/IEC 17025:2017', 'caption' => 'Dokumentasi kegiatan pelaksanaan reakreditasi ISO/IEC 17025:2017 Balai K3 Medan, Senin–Rabu, 9–11 November 2026.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 7, 'image' => 'assets/activities/post_7.jpg', 'tag' => '#SeleksiUjian', 'title' => 'Kegiatan Seleksi Ujian Tertulis Magang HUB Batch 3', 'caption' => 'Kegiatan seleksi ujian tertulis Magang HUB Batch 3 Angkatan 2 Tahun 2026 di Balai K3 Medan.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 8, 'image' => 'assets/activities/post_8.jpg', 'tag' => '#MaklumatPelayanan', 'title' => 'Maklumat Pelayanan Balai K3 Medan', 'caption' => 'Dengan ini kami seluruh pegawai Balai Keselamatan dan Kesehatan Kerja Medan menyatakan maklumat pelayanan.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 9, 'image' => 'assets/activities/post_9.jpg', 'tag' => '#HariPahlawan', 'title' => 'Memperingati Hari Pahlawan Nasional', 'caption' => 'Memperingati Hari Pahlawan Nasional. Mengenang jasa para pahlawan bangsa Indonesia.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 10, 'image' => 'assets/activities/post_10.jpg', 'tag' => '#KeselamatanKerja', 'title' => 'Video Edukasi Keselamatan & Kesehatan Kerja', 'caption' => 'Video edukasi mengenai pentingnya keselamatan dan kesehatan kerja di lingkungan proyek konstruksi.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 11, 'image' => 'assets/activities/post_11.jpg', 'tag' => '#PameranK3', 'title' => 'Pameran K3 Nasional 2026', 'caption' => 'Dokumentasi kegiatan Pameran K3 Nasional 2026, demo alat ukur dan pengujian faktor fisika lingkungan kerja.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw=='],
                    ['id' => 12, 'image' => 'assets/activities/post_12.jpg', 'tag' => '#BimbinganTeknis', 'title' => 'Bimbingan Teknis Pegawai Balai K3 Medan', 'caption' => 'Kegiatan bimbingan teknis dan rapat koordinasi pegawai Balai Keselamatan dan Kesehatan Kerja Medan.', 'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw==']
                ];
                foreach ($feedActivities as $idx => $act): 
                    $actUrl = \App\Models\InstagramModel::sanitizeUrl($act['url'] ?? null);
                    $actImg = \App\Models\InstagramModel::sanitizeImage($act['image'] ?? null);
                    $actImgSrc = str_starts_with($actImg, 'http') ? $actImg : asset($actImg);
                ?>
                <div class="activity-card" data-activity-id="<?= $idx ?>">
                    <div class="activity-card-media img-skeleton-wrap">
                        <img src="<?= htmlspecialchars($actImgSrc) ?>" alt="<?= htmlspecialchars($act['title']) ?>" loading="lazy" decoding="async">
                        <span class="activity-card-tag"><?= htmlspecialchars($act['tag'] ?? '#KegiatanK3') ?></span>
                    </div>

                    <!-- AVATAR LINGKARAN INSTAGRAM DENGAN LOGO KEMNAKER RESMI -->
                    <div class="activity-avatar" title="@balaik3medan (Akun Resmi Balai K3 Medan)">
                        <div class="activity-avatar-ring">
                            <img src="<?= asset('assets/kemnaker.png') ?>?v=<?= file_exists(public_path('assets/kemnaker.png')) ? filemtime(public_path('assets/kemnaker.png')) : time() ?>" alt="Logo Balai K3 Medan">
                        </div>
                        <span class="activity-avatar-ig-badge" title="Instagram Resmi">
                            <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </span>
                    </div>

                    <!-- KONTEN KARTU -->
                    <div class="activity-card-body">
                        <h3 class="activity-card-title"><?= htmlspecialchars($act['title']) ?></h3>
                        <div class="activity-card-account">
                            <span class="account-handle">@balaik3medan</span>
                            <span class="verified-badge" title="Akun Resmi Terverifikasi">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#5FBAE2">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.5 14.5-4-4 1.41-1.41L10.5 13.67l6.59-6.59L18.5 8.5l-8 8z"/>
                                </svg>
                            </span>
                        </div>
                        <p class="activity-card-snippet"><?= htmlspecialchars($act['caption']) ?></p>
                        
                        <!-- TOMBOL ACTION (SEPERTI REFERENSI) -->
                        <a href="<?= htmlspecialchars($actUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-activity-follow" aria-label="Buka postingan <?= htmlspecialchars($act['title']) ?> di Instagram">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                            </svg>
                            <span>Lihat Postingan</span>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- BUTTON NEXT (KANAN) DENGAN HOVER COLOR EFFECT -->
        <button type="button" class="activity-carousel-btn btn-next" id="activityNextBtn" aria-label="Lihat Aktivitas Berikutnya" title="Berikutnya">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>

    </div>

    <!-- CAROUSEL INDICATORS / DOTS & INSTAGRAM PROFILE LINK -->
    <div class="activity-footer-controls">
        <div class="activity-dots" id="activityDots"></div>
        <div class="activity-ig-cta">
            <a href="https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="btn-ig-visit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                </svg>
                <span>Ikuti Kami di Instagram @balaik3medan</span>
            </a>
        </div>
    </div>
</section>


<!-- ABOUT / PROFIL -->
<section class="about-modern" id="about">
    <div class="container about-container">
        <!-- FOTO WITH SKELETON SHIMMER -->
        <div class="about-image img-skeleton-wrap">
            <img src="<?= asset('assets/galeri77.png') ?>" alt="Tentang Balai K3 Medan" loading="lazy">
        </div>
        <!-- KETERANGAN -->
        <div class="about-desc">
            <div class="section-badge">Profil Lembaga</div>
            <h2>Balai Keselamatan dan Kesehatan Kerja Medan</h2>
            <p>
                Balai Keselamatan dan Kesehatan Kerja (K3) Medan merupakan Unit Pelaksana Teknis (UPT) di lingkungan Kementerian Ketenagakerjaan Republik Indonesia yang berada di bawah dan bertanggung jawab kepada Direktorat Jenderal Pembinaan Pengawasan Ketenagakerjaan dan Keselamatan dan Kesehatan Kerja (Ditjen Binwasnaker dan K3).
            </p>

            <p>
                Pembentukan, tugas, fungsi, dan susunan organisasi Balai K3 Medan berpedoman pada Peraturan Menteri Ketenagakerjaan Republik Indonesia Nomor 1 Tahun 2022 tentang Organisasi dan Tata Kerja Unit Pelaksana Teknis di Bidang Keselamatan dan Kesehatan Kerja.
            </p>

            <p>
                Wilayah kerja Balai K3 Medan meliputi:
                Provinsi Aceh, Sumatera Utara, Sumatera Barat, Riau, Kepulauan Riau, Jambi, Bangka Belitung, Bengkulu, dan Sumatera Selatan.
            </p>
        </div>
    </div>
</section>

<!-- VISI DAN MISI (MODERN BENTO & INTERACTIVE PILAR) -->
<section class="visi-misi-section" id="visi-misi">
    <div class="visi-misi-ambient-glow"></div>
    <div class="container">
        
        <!-- SECTION HEADER -->
        <div class="visi-misi-header" data-enter>
            <h2 class="section-title vm-title">Visi &amp; Misi</h2>
            <p class="vm-subtitle">
                Landasan arah strategis Balai K3 Medan dalam mewujudkan keselamatan, kesehatan, dan produktivitas tenaga kerja di seluruh wilayah Pulau Sumatera.
            </p>
        </div>

        <div class="visi-misi-content-wrap">

            <!-- 1. GRAND VISI BANNER CARD -->
            <div class="vm-card-visi">
                <div class="vm-visi-overlay-pattern"></div>
                <div class="vm-quote-icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21c3 0 7-1 7-8V5c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2 0 4-1 6-3 8z"/>
                        <path d="M15 21c3 0 7-1 7-8V5c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2 0 4-1 6-3 8z"/>
                    </svg>
                </div>
                <blockquote class="vm-visi-text">
                    &ldquo;Terpenuhinya syarat Keselamatan dan Kesehatan Kerja (K3) di tempat kerja guna mewujudkan tenaga kerja yang produktif dan sejahtera.&rdquo;
                </blockquote>
            </div>

            <!-- 2. TIGA PILAR MISI -->
            <div class="vm-misi-grid">
                
                <!-- MISI 1 -->
                <div class="vm-misi-card card-cyan">
                    <div class="vm-misi-card-header">
                        <div class="vm-misi-icon-wrap">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 2v7.5a2 2 0 0 1-.2 1L4.7 20.6a1 1 0 0 0 .9 1.4h12.8a1 1 0 0 0 .9-1.4L14.2 10.5a2 2 0 0 1-.2-1V2"/>
                                <path d="M8.5 2h7"/>
                                <path d="M7 16h10"/>
                            </svg>
                        </div>
                        <span class="vm-misi-number">01</span>
                    </div>
                    <span class="vm-misi-tag">Pengujian &amp; Akreditasi</span>
                    <h3 class="vm-misi-title">Layanan Uji K3 &amp; Laboratorium</h3>
                    <p class="vm-misi-desc">
                        Memberikan layanan pengujian K3 bagi masyarakat industri melalui laboratorium terakreditasi KAN dan SDM kompeten, serta layanan bantuan teknis pemenuhan syarat K3.
                    </p>
                    <div class="vm-misi-footer">
                        <span class="vm-feature-chip">Lab Terakreditasi</span>
                        <span class="vm-feature-chip">Bantuan Teknis</span>
                    </div>
                </div>

                <!-- MISI 2 -->
                <div class="vm-misi-card card-amber">
                    <div class="vm-misi-card-header">
                        <div class="vm-misi-icon-wrap">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                        <span class="vm-misi-number">02</span>
                    </div>
                    <span class="vm-misi-tag">Kapasitas &amp; Pelatihan</span>
                    <h3 class="vm-misi-title">Pelatihan Tenaga Kerja Terampil</h3>
                    <p class="vm-misi-desc">
                        Mempersiapkan tenaga kerja yang terampil di bidang K3 melalui pelatihan sesuai kebutuhan perusahaan dan pemetaan potensi bahaya di lingkungan tempat kerja.
                    </p>
                    <div class="vm-misi-footer">
                        <span class="vm-feature-chip">Uji Kompetensi</span>
                        <span class="vm-feature-chip">Sertifikasi Resmi</span>
                    </div>
                </div>

                <!-- MISI 3 -->
                <div class="vm-misi-card card-emerald">
                    <div class="vm-misi-card-header">
                        <div class="vm-misi-icon-wrap">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="2" y1="12" x2="22" y2="12"/>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                        </div>
                        <span class="vm-misi-number">03</span>
                    </div>
                    <span class="vm-misi-tag">Edukasi &amp; Kemitraan</span>
                    <h3 class="vm-misi-title">Penyebaran Budaya &amp; Informasi K3</h3>
                    <p class="vm-misi-desc">
                        Memberikan kontribusi aktif dalam penyebaran informasi, literasi, dan edukasi K3 kepada masyarakat luas, perguruan tinggi, serta jejaring pengawas ketenagakerjaan.
                    </p>
                    <div class="vm-misi-footer">
                        <span class="vm-feature-chip">Jejaring 9 Provinsi</span>
                        <span class="vm-feature-chip">Edukasi Publik</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- WILAYAH KERJA -->
<section class="wilayah-section" id="wilayah-kerja">
    <div class="container">
        <h2 class="section-title">Wilayah Kerja Balai K3 Medan</h2>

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
                <div class="wilayah-content-header">
                    <h2>Cakupan 9 Provinsi Wilayah Kerja</h2>
                    <p class="wilayah-lead">Berdasarkan Permenaker RI Nomor 1 Tahun 2022, Balai K3 Medan mengampu pelayanan dan pengujian K3 di 9 provinsi Pulau Sumatera:</p>
                </div>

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


<!-- CONTACT -->
<section class="contact-ref" id="contact">

    <div class="contact-overlay"></div>

    <div class="container contact-content">

        <!-- KIRI -->
        <div class="contact-left">
            <img src="<?= asset('assets/logokemnaker.png') ?>" class="contact-logo" alt="Logo Kemnaker">

            <div class="contact-logo-title">
                <span class="contact-line-1">Balai Keselamatan dan</span>
                <span class="contact-line-2">Kesehatan Kerja Medan</span>
            </div>

            <div class="contact-pengaduan-card">
                <div class="contact-pengaduan-header">
                    <span class="contact-pengaduan-header-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </span>
                    <h3 class="contact-pengaduan-title">Layanan Pengaduan &amp; Kendala</h3>
                </div>
                <p class="contact-pengaduan-desc">
                    Jika ada laporan, masukan, atau kendala terkait pelayanan kami, Anda dapat mengisi formulir pengaduan secara online melalui Google Form berikut:
                </p>
                <a href="https://tinyurl.com/FormPengaduanBalaiK3Medan" target="_blank" rel="noopener noreferrer" class="contact-pengaduan-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10 9 9 9 8 9"/>
                    </svg>
                    <span>Isi Google Form Pengaduan</span>
                    <svg class="contact-btn-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 17l9.2-9.2M17 17V8H8"/>
                    </svg>
                </a>
            </div>
        </div> 

        <!-- KANAN -->
        <div class="contact-right">

            <h2>Hubungi Kami</h2>

            <ul class="contact-list">
                <li>
                    <span class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </span>
                    <p>(061) 6850613</p>
                </li>
                <li>
                    <span class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                    </span>
                    <p>balaik3medan@gmail.com</p>
                </li>
                <li>
                    <span class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                    <p>Jl. KL. Yos Sudarso No.64, Titi Papan, Kec. Medan Deli, Kota Medan, Sumatera Utara 20242</p>
                </li>
            </ul>

            <div class="contact-map img-skeleton-wrap">
                <iframe
                    src="https://maps.google.com/maps?q=balai%20k3%20medan&t=&z=15&output=embed"
                    loading="lazy"
                    title="Peta Lokasi Balai K3 Medan">
                </iframe>
            </div>

        </div>

    </div>

</section>

<!-- POP-UP AWAL INSTAGRAM (@balaik3medan) - 3-CARD CAROUSEL -->
<div id="igWelcomePopup" class="ig-popup-backdrop" role="dialog" aria-modal="true" aria-label="Informasi Instagram Balai K3 Medan">
    <div class="ig-popup-stage">
        <button type="button" id="igPopupPrev" class="ig-popup-nav ig-popup-prev" aria-label="Slide sebelumnya">&#10094;</button>

        <div class="ig-popup-track" id="igPopupTrack">
            <?php
            $popupSlides = array_slice($activities ?? $feedActivities ?? [], 0, 15);
            foreach ($popupSlides as $idx => $post):
                $safeImg = \App\Models\InstagramModel::sanitizeImage($post['image'] ?? null, 'assets/pengujian lingkungan kerja.jpg');
                $imgSrc = str_starts_with($safeImg, 'http') ? $safeImg : asset($safeImg);
                $postUrl = \App\Models\InstagramModel::sanitizeUrl($post['url'] ?? null);
                $postTitle = $post['title'] ?? 'Kegiatan Balai K3 Medan';
            ?>
            <div class="ig-popup-card" data-index="<?= $idx ?>">
                <!-- Header -->
                <div class="ig-popup-header">
                    <a href="https://www.instagram.com/balaik3medan" target="_blank" rel="noopener noreferrer" class="ig-popup-author">
                        <span class="ig-popup-avatar">
                            <img src="<?= asset('assets/logokemnaker.png') ?>" alt="Balai K3 Medan">
                        </span>
                        <span class="ig-popup-username">balaik3medan</span>
                        <svg class="ig-popup-verified" width="16" height="16" viewBox="0 0 24 24" fill="#0095f6" aria-label="Terverifikasi">
                            <path d="M12 2l2.4 2.1 3.1-.4.9 3 2.7 1.6-.9 3 1.3 2.9-2.4 2-.3 3.1-3.1.4-2.1 2.4-2.6-1.8-3 .7-1.7-2.6-3.1-.4-.3-3.1-2.4-2 1.3-2.9-.9-3 2.7-1.6.9-3 3.1.4L12 2zm-1.2 13.6l5.4-5.4-1.4-1.4-4 4-1.8-1.8-1.4 1.4 3.2 3.2z"/>
                        </svg>
                    </a>
                    <button type="button" class="ig-popup-close" aria-label="Tutup pop-up">&times;</button>
                </div>

                <!-- Media -->
                <a href="<?= htmlspecialchars($postUrl) ?>" target="_blank" rel="noopener noreferrer" class="ig-popup-media">
                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($postTitle) ?>">
                </a>

                <!-- Caption Highlight -->
                <div class="ig-popup-caption">
                    <h4 class="ig-popup-caption-title"><?= htmlspecialchars($postTitle) ?></h4>
                    <p class="ig-popup-caption-text"><?= htmlspecialchars($post['caption'] ?? '') ?></p>
                </div>

                <!-- Footer -->
                <div class="ig-popup-footer">
                    <a href="https://www.instagram.com/balaik3medan" target="_blank" rel="noopener noreferrer" class="ig-popup-footer-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        @balaik3medan
                    </a>
                    <a href="https://balaik3medan.kemnaker.go.id" target="_blank" rel="noopener noreferrer" class="ig-popup-footer-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                        balaik3medan.kemnaker.go.id
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <button type="button" id="igPopupNext" class="ig-popup-nav ig-popup-next" aria-label="Slide berikutnya">&#10095;</button>
        <div class="ig-popup-dots" id="igPopupDots"></div>
    </div>
</div>

<style>
.ig-popup-backdrop {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(10, 15, 28, 0.62);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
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
    width: 100%;
    max-width: 820px;
    height: min(540px, 88vh);
    padding-bottom: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ig-popup-track {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}
.ig-popup-card {
    position: absolute;
    width: 100%;
    max-width: 354px;
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(11, 77, 162, 0.14);
    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.45s ease, filter 0.45s ease;
    opacity: 0;
    pointer-events: none;
    transform: translateX(0) scale(0.72);
    z-index: 1;
}
.ig-popup-card.is-active {
    opacity: 1;
    pointer-events: auto;
    transform: translateX(0) scale(1);
    z-index: 3;
}
.ig-popup-card.is-prev {
    opacity: 0.65;
    pointer-events: auto;
    transform: translateX(-68%) scale(0.82);
    filter: blur(0.5px);
    z-index: 2;
    cursor: pointer;
}
.ig-popup-card.is-next {
    opacity: 0.65;
    pointer-events: auto;
    transform: translateX(68%) scale(0.82);
    filter: blur(0.5px);
    z-index: 2;
    cursor: pointer;
}
.ig-popup-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
}
.ig-popup-author {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: #0f172a;
    font-weight: 600;
    font-size: 14px;
}
.ig-popup-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #0b4da2;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px;
    flex-shrink: 0;
}
.ig-popup-avatar img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.ig-popup-close {
    background: transparent;
    border: none;
    font-size: 26px;
    line-height: 1;
    color: #475569;
    cursor: pointer;
    padding: 2px 6px;
    border-radius: 8px;
}
.ig-popup-close:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.ig-popup-media {
    position: relative;
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1;
    max-height: 48vh;
    background: #f8fafc;
    overflow: hidden;
}
.ig-popup-media img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background: #f8fafc;
    display: block;
}
.ig-popup-nav {
    position: absolute;
    top: calc(50% - 16px);
    transform: translateY(-50%);
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: none;
    background: #ffffff;
    color: #0f172a;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    z-index: 20;
    transition: transform 0.2s ease, background 0.2s ease;
}
.ig-popup-nav:hover {
    background: #0b4da2;
    color: #ffffff;
    transform: translateY(-50%) scale(1.08);
}
.ig-popup-prev { left: calc(50% - 205px); }
.ig-popup-next { right: calc(50% - 205px); }
@media (max-width: 768px) {
    .ig-popup-card {
        max-width: calc(100vw - 32px);
    }
    .ig-popup-card.is-prev,
    .ig-popup-card.is-next {
        opacity: 0;
        pointer-events: none;
    }
    .ig-popup-prev { left: 8px; }
    .ig-popup-next { right: 8px; }
}
.ig-popup-dots {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 10;
}
.ig-popup-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.55);
    cursor: pointer;
}
.ig-popup-dot.active {
    background: #ffffff;
    transform: scale(1.2);
}
.ig-popup-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    padding: 10px 14px;
    background: #ffffff;
    border-top: 1px solid #f1f5f9;
    font-size: 12px;
}
.ig-popup-caption {
    padding: 10px 16px 6px;
    background: #ffffff;
}
.ig-popup-caption-title {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.ig-popup-caption-text {
    font-size: 12px;
    font-weight: 400;
    color: #475569;
    margin: 0;
    line-height: 1.45;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.ig-popup-footer-item {
    color: #334155;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-weight: 500;
}
.ig-popup-footer-item:hover {
    color: #0b4da2;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('igWelcomePopup');
    const cards = Array.from(document.querySelectorAll('#igPopupTrack .ig-popup-card'));
    const dotsContainer = document.getElementById('igPopupDots');
    const prevBtn = document.getElementById('igPopupPrev');
    const nextBtn = document.getElementById('igPopupNext');
    if (!popup || !cards.length) return;

    let current = 0;

    function updateCards() {
        const total = cards.length;
        const prevIdx = (current - 1 + total) % total;
        const nextIdx = (current + 1) % total;

        cards.forEach((card, idx) => {
            card.classList.remove('is-active', 'is-prev', 'is-next');
            if (idx === current) {
                card.classList.add('is-active');
            } else if (total > 1 && idx === prevIdx) {
                card.classList.add('is-prev');
            } else if (total > 2 && idx === nextIdx) {
                card.classList.add('is-next');
            }
        });

        dotsContainer.innerHTML = '';
        cards.forEach((_, idx) => {
            const dot = document.createElement('span');
            dot.className = 'ig-popup-dot' + (idx === current ? ' active' : '');
            dot.addEventListener('click', () => goTo(idx));
            dotsContainer.appendChild(dot);
        });
    }

    function goTo(index) {
        current = (index + cards.length) % cards.length;
        updateCards();
    }

    function closePopup() {
        popup.classList.remove('is-open');
        clearInterval(autoSlide);
    }

    cards.forEach((card, idx) => {
        card.addEventListener('click', (e) => {
            if (card.classList.contains('is-prev') || card.classList.contains('is-next')) {
                e.preventDefault();
                goTo(idx);
            }
        });
    });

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

    let autoSlide = setInterval(() => goTo(current + 1), 4500);
    const stage = popup.querySelector('.ig-popup-stage');
    stage.addEventListener('mouseenter', () => clearInterval(autoSlide));
    stage.addEventListener('mouseleave', () => {
        autoSlide = setInterval(() => goTo(current + 1), 4500);
    });
});
</script>

@endsection
