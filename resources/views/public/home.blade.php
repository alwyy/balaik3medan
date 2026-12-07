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

    <!-- HERO TEXT -->
    <div class="home-text" data-enter>
        <h1 class="hero-enter-2">KEMENTERIAN KETENAGAKERJAAN RI</h1>
        <h2 class="hero-enter-2">Balai Keselamatan dan Kesehatan Kerja Medan</h2>
        @php
            $mottoText = (string) ($contact['motto'] ?? 'Mewujudkan K3 sebagai Budaya Kerja untuk SDM Tangguh dan Generasi Berdaya Saing');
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
                    ['id' => 1, 'image' => 'assets/activities/post_1.jpg', 'tag' => '#MaklumatPelayanan', 'title' => 'Maklumat Pelayanan Balai K3 Medan', 'caption' => 'Wujud komitmen nyata dalam menghadirkan pelayanan publik yang prima, transparan, dan akuntabel, Balai Keselamatan dan Kesehatan Kerja (K3) Medan resmi menetapkan Maklumat Pelayanan.', 'url' => 'https://www.instagram.com/balaik3medan/p/Dfq9tfmsW0z/'],
                    ['id' => 2, 'image' => 'assets/activities/post_2.jpg', 'tag' => '#SosialisasiK3', 'title' => 'Sosialisasi Penerapan K3 (SMK3 & Manajemen Risiko)', 'caption' => 'Rekanaker dan Pimpinan Perusahaan, ingin menerapkan Sistem Manajemen K3 (SMK3) atau memperkuat Manajemen Risiko di tempat kerja agar lebih aman dan efisien?', 'url' => 'https://www.instagram.com/balaik3medan/p/DUC7bEhk_QG/'],
                    ['id' => 3, 'image' => 'assets/activities/post_3.jpg', 'tag' => '#ProgramGratis', 'title' => 'Program Gratis Pengujian K3 Tahun 2026', 'caption' => 'HORAS SUMATERA UTARA! Program Gratis Pengujian K3 Tahun 2026 Balai K3 Medan untuk perusahaan di wilayah Sumatera Utara.', 'url' => 'https://www.instagram.com/balaik3medan/p/DTu5FyUk6TC/'],
                    ['id' => 4, 'image' => 'assets/activities/post_4.jpg', 'tag' => '#KeselamatanKerja', 'title' => 'Kembali Selamat Bersama Keluarga', 'caption' => 'Di balik setiap pekerja yang berangkat mencari nafkah, ada seorang istri dan anak yang menunggu kepulangannya di rumah. Pastikan diri tetap selamat untuk kembali kepada keluarga.', 'url' => 'https://www.instagram.com/balaik3medan/reel/DghLNZYMMI1/'],
                    ['id' => 5, 'image' => 'assets/activities/post_5.jpg', 'tag' => '#PelatihanK3', 'title' => 'Pelatihan K3 Dasar Mahasiswa STIKES Sentral', 'caption' => 'Balai K3 Medan telah melaksanakan kegiatan Pelatihan K3 Dasar bagi peserta dari Mahasiswa STIKES Sentral Padang Sidimpuan pada tanggal 30 November – 02 Desember 2026.', 'url' => 'https://www.instagram.com/balaik3medan/p/Dgek7FfE8nI/'],
                    ['id' => 6, 'image' => 'assets/activities/post_6.jpg', 'tag' => '#SelamatSukses', 'title' => 'Pelantikan Direktur Pembinaan Pengawas Ketenagakerjaan & Penguji K3', 'caption' => 'Segenap pimpinan dan keluarga besar Balai K3 Medan mengucapkan Selamat dan Sukses atas dilantiknya Bapak Asep Noor Hasan, S.Si., M.M.', 'url' => 'https://www.instagram.com/balaik3medan/p/DgMZVNeFmuU/'],
                    ['id' => 7, 'image' => 'assets/activities/post_7.jpg', 'tag' => '#PatuhAPD', 'title' => 'Jangan Skip APD di Tempat Kerja', 'caption' => 'Kalau Sobat Nakers nggak skip APD di tempat kerja, ini baru namanya kemenangan! Pakai APD bukan sekadar formalitas, melainkan bentuk perlindungan diri.', 'url' => 'https://www.instagram.com/balaik3medan/p/DgMDSAqMNHb/'],
                    ['id' => 8, 'image' => 'assets/activities/post_8.jpg', 'tag' => '#PengujianK3', 'title' => 'Sepekan Kegiatan Pengujian Lingkungan Kerja & K3', 'caption' => 'Sepanjang Pekan ke-3 November 2026, tim penguji lapangan Balai K3 Medan kembali melaksanakan Sepekan Kegiatan Pengujian Lingkungan Kerja & K3.', 'url' => 'https://www.instagram.com/balaik3medan/p/Df9WfGqk9UB/'],
                    ['id' => 9, 'image' => 'assets/activities/post_9.jpg', 'tag' => '#Resertifikasi', 'title' => 'Kegiatan Resertifikasi ISO 9001:2015 Balai K3 Medan', 'caption' => 'Balai K3 Medan melaksanakan kegiatan Resertifikasi ISO 9001:2015 sebagai bentuk komitmen dalam mempertahankan dan meningkatkan penerapan Sistem Manajemen Mutu.', 'url' => 'https://www.instagram.com/balaik3medan/p/Df6kQVYlige/'],
                    ['id' => 10, 'image' => 'assets/activities/post_10.jpg', 'tag' => '#ForumKonsultasi', 'title' => 'Forum Konsultasi Publik Tahun 2026', 'caption' => 'Pada hari Selasa, 17 November 2026, Balai K3 Medan telah menyelenggarakan Kegiatan Forum Konsultasi Publik (FKP) Tahun 2026 secara daring.', 'url' => 'https://www.instagram.com/balaik3medan/p/Df3-qxnliML/'],
                    ['id' => 11, 'image' => 'assets/activities/post_11.jpg', 'tag' => '#MagangHUB', 'title' => 'Selamat Datang Peserta Magang HUB Batch 3 Angkatan 2', 'caption' => 'Selamat bergabung dan selamat memulai perjalanan baru bagi seluruh peserta magang HUB Batch 3 Angkatan 2 Tahun 2026 di Balai K3 Medan.', 'url' => 'https://www.instagram.com/balaik3medan/p/DfzH2R9k0FY/'],
                    ['id' => 12, 'image' => 'assets/activities/post_12.jpg', 'tag' => '#Purnabakti', 'title' => 'Acara Perpisahan & Purnabakti Pegawai Balai K3 Medan', 'caption' => 'Pada hari Kamis, 12 November 2026, keluarga besar Balai K3 Medan menggelar Acara Perpisahan Pegawai dalam rangka melepas masa purnabakti dua sosok rekan terbaik.', 'url' => 'https://www.instagram.com/balaik3medan/p/Dftt9cqE-UP/']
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

                        <!-- TOMBOL ACTION LANGSUNG KE POSTINGAN IG -->
                        <a href="<?= htmlspecialchars($actUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-activity-follow" aria-label="Buka postingan <?= htmlspecialchars($act['title']) ?> di Instagram">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

<!-- POP-UP AWAL INSTAGRAM (@balaik3medan) - FEED IG LANGSUNG -->
<div id="igWelcomePopup" class="ig-popup-backdrop" role="dialog" aria-modal="true" aria-label="Informasi Instagram Balai K3 Medan">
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
