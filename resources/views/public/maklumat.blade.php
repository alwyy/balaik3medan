@extends('layouts.app')

@section('content')
<style nonce="{{ $cspNonce ?? '' }}">
.maklumat-section {
    padding: 28px 20px 56px;
    background: var(--color-bg, #f8fafc);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    position: relative;
    overflow: hidden;
    min-height: calc(100vh - 180px);
}

/* DEKORASI WATERMARK LOGO KEMNAKER (KIRI ATAS & KANAN BAWAH) */
.abstract-line-decor {
    position: absolute;
    pointer-events: none;
    z-index: 1;
    user-select: none;
    opacity: 0.06;
    transition: opacity 0.3s ease;
}

.abstract-line-decor.decor-top-left {
    top: -50px;
    left: -60px;
    width: 340px;
    max-width: 34vw;
    height: auto;
    transform: rotate(-12deg);
}

.abstract-line-decor.decor-bottom-right {
    bottom: -60px;
    right: -60px;
    width: 380px;
    max-width: 38vw;
    height: auto;
    transform: rotate(12deg);
}

.abstract-line-img {
    width: 100%;
    height: auto;
    display: block;
}

/* KARTU PUTIH PEMBUNGKUS PROPORTIONAL CONTAINER QUERY (SEPERTI SERTIFIKAT / BBK3 JAKARTA) */
.maklumat-outer-card {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 760px;
    background: #ffffff;
    border-radius: 18px;
    padding: clamp(10px, 2.2vw, 18px);
    border: 1px solid rgba(226, 232, 240, 0.9);
    box-shadow: 0 14px 40px rgba(15, 23, 42, 0.10), 0 4px 12px rgba(0, 0, 0, 0.05);
    box-sizing: border-box;
    container-type: inline-size;
}

.maklumat-frame {
    position: relative;
    z-index: 2;
    background: #ffffff;
    width: 100%;
    padding: 3.4cqw 5.2cqw 5cqw;
    box-sizing: border-box;
    overflow: hidden;
    /* BINGKAI EMAS / GOLD ORNATE FRAME PROPORSIONAL */
    border-style: solid;
    border-width: 5.8cqw;
    border-image-source: url('<?= asset('assets/gold_frame.png') ?>');
    border-image-slice: 81 80 80 80;
    border-image-repeat: stretch;
    background-clip: padding-box;
}

/* VERSI GAMBAR APA ADANYA (MAKLUMAT_2026.jpg) DI DALAM BINGKAI EMAS */
.maklumat-frame--img {
    padding: 0;
    border-width: 4.2cqw;
    line-height: 0;
}
.maklumat-img { display: block; width: 100%; height: auto; }

/* WATERMARK OPACITY WARNA LOGO KEMNAKER */
.maklumat-watermark {
    position: absolute;
    top: 52%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 54cqw;
    max-width: 72%;
    pointer-events: none;
    user-select: none;
    z-index: 1;
    opacity: 0.08;
    display: flex;
    align-items: center;
    justify-content: center;
}

.maklumat-watermark-img {
    width: 100%;
    height: auto;
    object-fit: contain;
}

.maklumat-header,
.maklumat-title,
.maklumat-content {
    position: relative;
    z-index: 2;
}

@media (max-width: 992px) {
    .abstract-line-decor {
        opacity: 0.12;
    }
    .abstract-line-decor.decor-top-left {
        top: -60px;
        left: -80px;
        width: 320px;
    }
    .abstract-line-decor.decor-bottom-right {
        bottom: -70px;
        right: -90px;
        width: 360px;
    }
}

@media (max-width: 768px) {
    .maklumat-section {
        padding: 18px 14px 36px;
    }
    .abstract-line-decor {
        opacity: 0.08;
    }
    .abstract-line-decor.decor-top-left {
        top: -70px;
        left: -90px;
        width: 240px;
    }
    .abstract-line-decor.decor-bottom-right {
        bottom: -70px;
        right: -90px;
        width: 260px;
    }
}

/* KOP SURAT & 3 LOGO SEJAJAR PROPORSIONAL */
.maklumat-header {
    margin-bottom: 2.6cqw;
    text-align: center;
}

.maklumat-logos-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4.2cqw;
    margin: 0 auto 2cqw;
    padding: 0;
}

.logo-item {
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-item.logo-left img {
    height: 7cqw;
    width: auto;
    object-fit: contain;
    transition: transform 0.25s ease;
}

.logo-item.logo-center img {
    height: 13cqw;
    width: auto;
    object-fit: contain;
    transition: transform 0.25s ease;
}

.logo-item.logo-right img {
    height: 7cqw;
    width: auto;
    object-fit: contain;
    transition: transform 0.25s ease;
}

.logo-item img:hover {
    transform: scale(1.05);
}

.maklumat-header-text h4 {
    margin: 0.3cqw 0;
    font-size: 1.9cqw;
    color: var(--color-text-main, #0f172a);
    font-weight: 700;
    line-height: 1.35;
    text-align: center;
}

.maklumat-brand-title {
    margin-top: 0.5cqw;
}

.maklumat-brand-title span {
    display: block;
    font-size: 2cqw;
    color: var(--color-text-main, #0f172a);
    font-weight: 800;
    line-height: 1.35;
    text-align: center;
    letter-spacing: 0.02em;
}

.maklumat-title {
    text-align: center;
    font-size: 4.1cqw;
    letter-spacing: 0.05em;
    margin: 3.4cqw 0 2.6cqw;
    color: var(--color-primary, #09377D);
    font-weight: 800;
    position: relative;
}

.maklumat-title::after {
    content: '';
    display: block;
    width: 8cqw;
    height: 0.4cqw;
    min-height: 2px;
    background: var(--color-primary, #09377D);
    margin: 1.4cqw auto 0;
    border-radius: 2px;
}

.maklumat-content {
    text-align: center;
    font-size: 2cqw;
    line-height: 1.78;
    color: var(--color-text-body, #334155);
}

.maklumat-content p {
    margin: 0 0 1.4cqw;
}

.maklumat-isi {
    font-weight: 700;
    margin: 2.6cqw auto 3.2cqw;
    max-width: 88%;
    font-size: 2.15cqw;
    line-height: 1.72;
    color: var(--color-text-main, #0f172a);
    padding: 0.8cqw 1.4cqw;
    background: transparent;
    border: none;
}

.maklumat-jabatan {
    margin-top: 2.8cqw;
    font-weight: 700;
    color: var(--color-text-main, #0f172a);
    letter-spacing: 0.03em;
}

.maklumat-ttd {
    margin-top: 1.8cqw;
}

.maklumat-valid-date {
    font-size: 1.7cqw;
    color: #475569;
    margin-bottom: 1.6cqw !important;
}

.barcode-link {
    display: inline-block;
    cursor: pointer;
    border-radius: 1.2cqw;
    padding: 0.5cqw;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
}

.barcode-link:hover {
    transform: translateY(-2px) scale(1.03);
}

.barcode-link .barcode-img-box {
    width: 15.5cqw;
    height: 15.5cqw;
    margin: 0 auto 1.2cqw;
    border-radius: 1.2cqw;
}

.barcode-link img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* ===== LAYOUT 2 KOLOM: BINGKAI + KARTU INFORMASI (GAYA FAQ) ===== */
.maklumat-layout {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1120px;
    display: grid;
    grid-template-columns: minmax(0, 520px) minmax(0, 1fr);
    gap: 2.75rem;
    align-items: start;
}

.maklumat-side-header { margin-bottom: 1.5rem; }

.maklumat-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.9rem;
    margin-bottom: 1.4rem;
}

.maklumat-info-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 1.1rem 1.25rem;
    border: 1px solid rgba(0, 0, 0, 0.05);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.25s ease;
}

.maklumat-info-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(9, 55, 125, 0.07);
    border-color: rgba(9, 55, 125, 0.14);
}

.maklumat-info-label {
    display: block;
    font-size: 0.78rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #64748b;
    margin-bottom: 0.25rem;
}

.maklumat-info-value {
    display: block;
    font-family: var(--font-title);
    font-size: 0.98rem;
    font-weight: 600;
    color: var(--color-primary, #09377D);
    line-height: 1.4;
}

.maklumat-side .faq-item:hover { transform: translateX(8px) scale(1.01); }
.maklumat-side .faq-answer a { color: var(--color-primary, #09377D); font-weight: 600; }

@media (max-width: 992px) {
    .maklumat-layout { grid-template-columns: 1fr; max-width: 640px; gap: 2rem; }
}

@media (max-width: 480px) {
    .maklumat-info-grid { grid-template-columns: 1fr; }
}
</style>

@php
    $mk = $maklumat ?? \App\Models\MaklumatContentModel::getData();
    $tanggalBerlaku = $mk['tanggal_berlaku'] ?? '29 Oktober 2026';
    $mkPdf = !empty($mk['pdf_file']) ? asset($mk['pdf_file']) : '';
@endphp

<!-- MAKLUMAT CONTENT -->
<section class="maklumat-section">

    <!-- DEKORASI LOGO KEMNAKER KIRI ATAS -->
    <div class="abstract-line-decor decor-top-left" aria-hidden="true">
        <img src="<?= asset('assets/logokemnaker_blue.png') ?>" alt="" class="abstract-line-img">
    </div>

    <!-- DEKORASI LOGO KEMNAKER KANAN BAWAH -->
    <div class="abstract-line-decor decor-bottom-right" aria-hidden="true">
        <img src="<?= asset('assets/logokemnaker_blue.png') ?>" alt="" class="abstract-line-img">
    </div>

    <div class="maklumat-layout">

    <div class="maklumat-main">
    <div class="maklumat-outer-card">
    <div class="maklumat-frame maklumat-frame--img">
        <a href="<?= asset('assets/maklumat_2026.jpg') ?>" target="_blank" rel="noopener" title="Buka gambar ukuran penuh">
            <img class="maklumat-img" src="<?= asset('assets/maklumat_2026.jpg') ?>" alt="{{ $mk['title'] ?? 'Maklumat Pelayanan' }} - {{ $mk['description'] ?? 'Balai Keselamatan dan Kesehatan Kerja Medan' }}" width="1440" height="1800">
        </a>
    </div>
    @if ($mkPdf !== '')
        <div style="margin-top:12px;text-align:center;">
            <a href="{{ $mkPdf }}" target="_blank" rel="noopener" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
                <span>Unduh Dokumen Resmi (PDF)</span>
            </a>
        </div>
    @endif
    </div>
    </div>

    <!-- KARTU INFORMASI (GAYA FAQ) -->
    <aside class="maklumat-side">
        <div class="maklumat-side-header">
            <span class="section-label">Informasi Dokumen</span>
            <h2 class="faq-title">{{ $mk['title'] ?? 'Tentang Maklumat Pelayanan' }}</h2>
            @if (!empty($mk['description']))
                <p style="margin:8px 0 0;font-size:14px;color:#475569;">{{ $mk['description'] }}</p>
            @endif
        </div>

        <div class="maklumat-info-grid">
            <div class="maklumat-info-card">
                <span class="maklumat-info-label">Tanggal Ditetapkan</span>
                <span class="maklumat-info-value">{{ $tanggalBerlaku }}</span>
            </div>
            <div class="maklumat-info-card">
                <span class="maklumat-info-label">Status</span>
                <span class="maklumat-info-value">Berlaku</span>
            </div>
            <div class="maklumat-info-card">
                <span class="maklumat-info-label">Penandatangan</span>
                <span class="maklumat-info-value">{{ $mk['nama_pejabat'] ?? 'dr. Santi Yuliandari, M.Kes.' }}<br><small style="font-weight:500;color:#475569;">{{ $mk['jabatan'] ?? 'Kepala Balai K3 Medan' }}</small></span>
            </div>
            <div class="maklumat-info-card">
                <span class="maklumat-info-label">Verifikasi</span>
                <span class="maklumat-info-value">Kode QR SRIKANDI</span>
            </div>
        </div>

        <div class="faq-list" style="max-width:none;">
            <div class="faq-item is-open">
                <button class="faq-question" type="button">
                    <span>Apa itu Maklumat Pelayanan?</span>
                    <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="faq-answer">
                    Pernyataan tertulis dari penyelenggara pelayanan publik tentang kesanggupan melaksanakan pelayanan sesuai standar pelayanan yang telah ditetapkan, sebagaimana diamanatkan UU No. 25 Tahun 2009 tentang Pelayanan Publik.
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" type="button">
                    <span>Bagaimana memverifikasi keaslian dokumen?</span>
                    <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="faq-answer">
                    Pindai atau klik kode QR pada dokumen untuk membuka halaman verifikasi dokumen di srikandi.arsip.go.id.
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" type="button">
                    <span>Ke mana menyampaikan kritik dan saran?</span>
                    <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="faq-answer">
                    Kritik, saran, dan pengaduan dapat disampaikan melalui halaman <a href="<?= url('kontak') ?>">Kontak &amp; Pengaduan</a>.
                </div>
            </div>
        </div>
    </aside>

    </div>
</section>


@endsection
