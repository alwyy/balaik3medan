@php
    $pageTitle = $title ?? 'Balai Keselamatan dan Kesehatan Kerja Medan – Kemnaker RI';
    $pageDescription = $metaDescription ?? 'Website Resmi Balai Keselamatan dan Kesehatan Kerja (K3) Medan - Unit Pelaksana Teknis Kementerian Ketenagakerjaan Republik Indonesia.';
    $canonicalUrl = url()->current();
    $nonceAttr = !empty($cspNonce) ? 'nonce="' . e($cspNonce) . '"' : '';
@endphp
<!DOCTYPE html>
<html lang="id" data-type="service">
<head>
    <meta charset="UTF-8">
    <title>{{ $pageTitle }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Balai K3 Medan – Kemnaker RI">
    <meta property="og:image" content="{{ asset('assets/logokemnaker_blue.png') }}">
    <meta name="page-type" content="service">
    <meta name="site-kind" content="place">

    <!-- Anti Dark Reader / Viewport Rendering Safeguards -->
    <meta name="color-scheme" content="light">
    <meta name="darkreader-lock" content="true">

    <!-- Favicon / Web Icon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/logokemnaker_blue.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/logokemnaker_blue.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logokemnaker_blue.png') }}">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ file_exists(public_path('style.css')) ? filemtime(public_path('style.css')) : time() }}">

    <!-- Font Awesome Icons 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts: Plus Jakarta Sans (Unified System Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- GSAP 3.12.5 & ScrollTrigger (GreenSock) -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <!-- Lenis Smooth Scroll 1.1.20 (Darkroom Engineering) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>

    <!-- Motion.dev (MIT) - Animation Library -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>

    <!-- Anime.js v4 (MIT) - Animation Library -->
    <script src="https://cdn.jsdelivr.net/npm/animejs@4.5.0/dist/bundles/anime.umd.min.js"></script>

    <!-- Chart.js (MIT) - Shadcn-style Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Leaflet.js (BSD-2-Clause) - Peta Interaktif Wilayah Kerja -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

    <style nonce="{{ $cspNonce ?? '' }}">
        :root {
            color-scheme: light;
        }
        html, body {
            background-color: var(--color-bg, #f8fafc) !important;
            color-scheme: light;
            min-height: 100vh;
            width: 100%;
        }
    </style>

    @yield('extraHead')
</head>
<body class="{{ empty($isHome) ? 'subpage-body' : 'home-body' }}">

<!-- TOP SHIMMER PROGRESS BAR -->
<div id="top-shimmer-bar" class="top-shimmer-bar"></div>

<!-- ACCESSIBLE SKIP LINK -->
<a href="#main-content" class="skip-link">Loncat ke konten utama</a>

<!-- NAVBAR -->
<header class="navbar {{ empty($isHome) ? 'subpage-nav' : '' }}" id="navbar" role="banner">
    <div class="container">

        <!-- LOGO -->
        <a href="{{ url('/') }}" class="logo-area" aria-label="Beranda Balai K3 Medan">
            <img src="{{ asset('assets/logokemnaker.png') }}" alt="Logo Kemnaker">
            <div class="logo-text">
                <span class="logo-line-1">Balai Keselamatan dan</span>
                <span class="logo-line-2">Kesehatan Kerja Medan</span>
            </div>
        </a>

        <!-- HAMBURGER MENU -->
        <div class="hamburger" id="hamburger" aria-label="Toggle menu navigasi" role="button" tabindex="0">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <!-- NAVIGASI MENU -->
        <nav class="nav-menu" id="navMenu" role="navigation" aria-label="Menu Utama">

            <!-- BERANDA -->
            <a href="{{ url('/') }}" class="nav-link {{ ($activePage ?? '') === 'home' ? 'active' : '' }}">Beranda</a>

            <!-- TENTANG KAMI -->
            <div class="dropdown">
                <a href="#" class="nav-link drop-btn {{ in_array($activePage ?? '', ['about', 'tugas-fungsi', 'struktur']) ? 'active' : '' }}">Tentang Kami <span class="nav-arrow" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span></a>
                <div class="dropdown-menu">
                    <a href="{{ url('/#about') }}">Profil Balai K3</a>
                    <a href="{{ url('tugas-fungsi') }}">Tugas &amp; Fungsi</a>
                    <a href="{{ url('struktur') }}">Struktur Organisasi</a>
                </div>
            </div>

            <!-- PELAYANAN PUBLIK -->
            <div class="dropdown">
                <a href="#" class="nav-link drop-btn {{ in_array($activePage ?? '', ['maklumat', 'standar', 'jadwal', 'jenis', 'layanan']) ? 'active' : '' }}">Pelayanan Publik <span class="nav-arrow" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span></a>
                <div class="dropdown-menu">
                    <a href="{{ url('maklumat') }}">Maklumat Pelayanan</a>
                    <a href="{{ url('standar') }}">Standar Pelayanan</a>
                    <a href="{{ url('jadwal') }}">Jam Pelayanan</a>
                    <a href="{{ url('jenis') }}">Jenis Layanan</a>
                </div>
            </div>

            <!-- INFORMASI -->
            <div class="dropdown">
                <a href="#" class="nav-link drop-btn {{ in_array($activePage ?? '', ['galeri', 'capaian-kinerja']) ? 'active' : '' }}">Informasi <span class="nav-arrow" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span></a>
                <div class="dropdown-menu">
                    <a href="{{ url('galeri') }}">Galeri Kegiatan</a>
                    <a href="{{ url('capaian-kinerja') }}">Capaian Kinerja</a>
                </div>
            </div>

            <!-- KONTAK -->
            <a href="#contact" class="nav-link {{ ($activePage ?? '') === 'kontak' ? 'active' : '' }}">Kontak</a>

            <!-- PENGADUAN -->
            <a href="https://tinyurl.com/FormPengaduanBalaiK3Medan" target="_blank" rel="noopener noreferrer" class="nav-link">Pengaduan</a>

        </nav>

    </div>
</header>

<!-- MAIN CONTENT WRAPPER -->
<main id="main-content" role="main">@yield('content')</main>

<!-- FOOTER RESMI BALAI K3 MEDAN (SAMA DI SEMUA MENU) -->
<footer class="site-footer {{ empty($isHome) ? 'subpage-footer' : 'home-footer' }}" role="contentinfo">
    <section class="contact-ref" id="contact">
        <div class="contact-overlay"></div>

        <div class="container contact-content">
            <!-- KIRI -->
            <div class="contact-left">
                <img src="{{ asset('assets/logokemnaker.png') }}" class="contact-logo" alt="Logo Kemnaker">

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
                        Sampaikan pengaduan atau masukan terkait pelayanan melalui formulir online berikut:
                    </p>
                    <a href="{{ config('layanan.contact.pengaduan_url', 'https://tinyurl.com/FormPengaduanBalaiK3Medan') }}" target="_blank" rel="noopener noreferrer" class="contact-pengaduan-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <polyline points="10 9 9 9 8 9"/>
                        </svg>
                        <span>Isi Google Form Pengaduan</span>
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
                        <p>{{ $contact['phone'] ?? config('layanan.contact.phone', '(062) 85151222588') }}</p>
                    </li>
                    <li>
                        <span class="contact-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                        </span>
                        <p><a href="mailto:{{ $contact['email'] ?? config('layanan.contact.email', 'tu.balaik3medan@kemnaker.go.id') }}" style="color:inherit;text-decoration:none;">{{ $contact['email'] ?? config('layanan.contact.email', 'tu.balaik3medan@kemnaker.go.id') }}</a></p>
                    </li>
                    <li>
                        <span class="contact-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </span>
                        <p>{{ $contact['address'] ?? config('layanan.contact.address', 'Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244') }}</p>
                    </li>
                </ul>

                <div class="contact-map img-skeleton-wrap">
                    <iframe
                        src="https://maps.google.com/maps?q=Jl.%20Medan-Belawan%20Km.%2011%2C5%20No.%2064%20Medan%2020244&t=&z=15&output=embed"
                        loading="lazy"
                        title="Peta Lokasi Balai K3 Medan">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- COPYRIGHT BAR (MUNCUL DI SEMUA SUB MENU & HOME) -->
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; {{ date('Y') }} Balai Keselamatan dan Kesehatan Kerja Medan &mdash; Kementerian Ketenagakerjaan RI. Hak Cipta Dilindungi.</p>
        </div>
    </div>
</footer>

<!-- FLOATING ACTION (WHATSAPP) -->
<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('layanan.contact.whatsapp', '6285151222588')) }}" target="_blank" rel="noopener noreferrer" id="wa-float" aria-label="Hubungi via WhatsApp">
    <img src="{{ asset('assets/wa.png') }}" alt="WhatsApp">
</a>

<!-- SCROLL KE ATAS -->
<button id="scrollTop" aria-label="Kembali ke atas">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15"/>
    </svg>
</button>

<!-- SCRIPT UTAMA -->
<script src="{{ asset('script.js') }}?v={{ file_exists(public_path('script.js')) ? filemtime(public_path('script.js')) : time() }}"></script>

@yield('extraScripts')
</body>
</html>
