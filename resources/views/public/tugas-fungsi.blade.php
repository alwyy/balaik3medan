@extends('layouts.app')

@section('content')
<style nonce="{{ $cspNonce ?? '' }}">
.tugas-wrapper {
    max-width: 1200px;
    margin: auto;
    padding: 35px 20px 60px;
    position: relative;
    z-index: 2;
}

/* ==========================================================================
   HEADER SECTION
   ========================================================================== */
.tugas-header-area {
    text-align: center;
    margin-bottom: 32px;
}

.tugas-header-area h1 {
    font-size: 28px;
    color: var(--color-primary, #09377D);
    margin: 0 0 8px;
    font-weight: 700;
    letter-spacing: -0.01em;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.tugas-header-subtitle {
    font-size: 14.5px;
    color: #64748b;
    max-width: 620px;
    margin: 0 auto;
    line-height: 1.5;
}

/* ==========================================================================
   KONTEN UTAMA: TUGAS & FUNGSI (2 KOLOM)
   ========================================================================== */
.content-wrapper {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 32px;
    align-items: start;
    margin-bottom: 45px;
}

.image-frame {
    background: #ffffff;
    padding: 12px;
    border-radius: var(--radius-xl, 16px);
    border: 1px solid var(--color-border, #e2e8f0);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}

.image-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.image-grid-item {
    width: 100%;
    aspect-ratio: 16 / 10;
    border-radius: var(--radius-lg, 10px);
    overflow: hidden;
    background: #f1f5f9;
}

.image-grid img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}

.image-grid-item:hover img {
    transform: scale(1.02);
}

/* KOTAK INFORMASI TUGAS & FUNGSI */
.text-content {
    background: #ffffff;
    padding: 28px 26px;
    border-radius: var(--radius-xl, 16px);
    border: 1px solid var(--color-border, #e2e8f0);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}

.section-block {
    margin-bottom: 24px;
}

.section-block:last-child {
    margin-bottom: 0;
}

.block-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.block-icon {
    width: 26px;
    height: 26px;
    border-radius: 6px;
    background: var(--color-primary, #09377D);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.block-header h2 {
    font-size: 18px;
    color: var(--color-primary, #09377D);
    margin: 0;
    font-weight: 700;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.block-desc {
    color: #475569;
    font-size: 13.5px;
    line-height: 1.5;
    margin: 0 0 10px;
}

/* DAFTAR BULLET DOT SENADA */
.custom-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.custom-list li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 14px;
    color: #334155;
    line-height: 1.45;
}

.list-dot {
    width: 5px;
    height: 5px;
    background: var(--color-primary, #09377D);
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 8px;
}

/* ==========================================================================
   SEPARATOR SECTION
   ========================================================================== */
.section-divider {
    border: 0;
    height: 1px;
    background: #e2e8f0;
    margin: 35px 0 40px;
}

/* ==========================================================================
   BAGIAN BAWAH: 3 KOLOM KEGIATAN & PELAYANAN K3
   ========================================================================== */
.bottom-section-header {
    text-align: center;
    margin-bottom: 26px;
}

.bottom-section-header h2 {
    font-size: 24px;
    color: var(--color-primary, #09377D);
    font-weight: 700;
    margin: 0 0 6px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.bottom-section-subtitle {
    font-size: 14px;
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.5;
}

.bottom-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-bottom: 40px;
}

.bottom-kegiatan-card {
    background: #ffffff;
    border-radius: var(--radius-xl, 14px);
    overflow: hidden;
    border: 1px solid var(--color-border, #e2e8f0);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.2s ease;
    display: flex;
    flex-direction: column;
}

.bottom-kegiatan-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 51, 102, 0.08);
    border-color: #cbd5e1;
}

.bottom-card-media {
    height: 190px;
    overflow: hidden;
    background: #f1f5f9;
}

.bottom-card-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}

.bottom-kegiatan-card:hover .bottom-card-media img {
    transform: scale(1.02);
}

.bottom-card-body {
    padding: 16px 18px 18px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.card-title-bottom {
    font-size: 15px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    line-height: 1.35;
    margin: 0 0 6px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.card-desc-bottom {
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.5;
    margin: 0;
}

/* ==========================================================================
   FOOTER NOTE
   ========================================================================== */
.page-footer-note {
    text-align: center;
    padding-top: 16px;
    font-size: 13px;
    color: #94a3b8;
    border-top: 1px solid #f1f5f9;
}

/* ==========================================================================
   RESPONSIVITAS MOBILE & TABLET
   ========================================================================== */
@media (max-width: 992px) {
    .content-wrapper {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    .bottom-cards-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .tugas-wrapper {
        padding: 25px 14px 45px;
    }
    .tugas-header-area h1 {
        font-size: 24px;
    }
    .tugas-header-subtitle {
        font-size: 13.5px;
    }
    .text-content {
        padding: 20px 16px;
    }
    .bottom-cards-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    .bottom-section-header h2 {
        font-size: 20px;
    }
    .bottom-section-subtitle {
        font-size: 13px;
    }
}

/* =========================================================
   ABSTRACT DECORATION FIX
   ========================================================= */

.subpage-decor-wrapper {
    position: relative;
    overflow: clip;
    isolation: isolate;
}

.subpage-decor {
    position: absolute;
    width: 420px;
    height: auto;
    z-index: 0;
    pointer-events: none;
    opacity: 0.06;
}

.subpage-decor-img {
    display: block;
    width: 100%;
    height: auto;
}

/* Dekorasi kiri atas */
.decor-top-left {
    top: -40px;
    left: -60px;
    width: 340px;
    max-width: 34vw;
    transform: rotate(-12deg);
}

/* Dekorasi kanan bawah */
.decor-bottom-right {
    right: -60px;
    bottom: -50px;
    width: 380px;
    max-width: 38vw;
    transform: rotate(12deg);
}

/* Pastikan konten berada di atas dekorasi */
.tugas-wrapper {
    position: relative;
    z-index: 2;
}

@media (max-width: 768px) {
    .subpage-decor {
        width: 220px;
        opacity: 0.045;
    }

    .decor-top-left {
        left: -60px;
        top: -20px;
    }

    .decor-bottom-right {
        right: -60px;
        bottom: -20px;
    }
}
</style>

<div class="subpage-decor-wrapper">

    <!-- DEKORASI WATERMARK LOGO KEMNAKER (KIRI ATAS & KANAN BAWAH) -->
    <div class="subpage-decor decor-top-left" aria-hidden="true">
        <img src="<?= asset('assets/logokemnaker_blue.png') ?>" alt="" class="subpage-decor-img">
    </div>

    <div class="subpage-decor decor-bottom-right" aria-hidden="true">
        <img src="<?= asset('assets/logokemnaker_blue.png') ?>" alt="" class="subpage-decor-img">
    </div>

    <div class="tugas-wrapper">

    <!-- ==========================================================================
         BAGIAN ATAS: TUGAS DAN FUNGSI UTAMA
         ========================================================================== -->
    @php
        $tfCms = $tfContent ?? \App\Models\TugasFungsiContentModel::getData();
        $tfLegacy = $tugasFungsi ?? \App\Models\TugasFungsiModel::getData();
        $tfHeader = $tfCms['header'] ?? [];
        $tfGallery = $tfCms['gallery_images'] ?? ['assets/kegiatan k3.jpeg', 'assets/galeri8.jpeg'];
        $tfTugas = $tfCms['tugas'] ?? [];
        $tfFungsi = $tfCms['fungsi'] ?? [];
        $tfFungsiItems = !empty($tfFungsi['items']) ? $tfFungsi['items'] : ($tfLegacy['fungsi'] ?? []);
    @endphp
    <div class="tugas-header-area">
        <h1>{{ $tfHeader['title'] ?? 'Tugas dan Fungsi Balai K3 Medan' }}</h1>
        <p class="tugas-header-subtitle">
            {{ $tfHeader['subtitle'] ?? 'Berdasarkan Peraturan Menteri Ketenagakerjaan RI Nomor 1 Tahun 2022' }}
        </p>
    </div>

    <!-- KONTEN 2 KOLOM (DOKUMENTASI & URAIAN TUGAS FUNGSI) -->
    <div class="content-wrapper">

        <!-- FOTO DOKUMENTASI UPT -->
        <div class="image-frame">
            <div class="image-grid">
                @foreach (array_slice($tfGallery, 0, 2) as $gImg)
                    @php
                        $gImgUrl = str_starts_with((string) $gImg, 'http') ? $gImg : asset((string) $gImg);
                    @endphp
                    <div class="image-grid-item img-skeleton-wrap">
                        <img src="{{ $gImgUrl }}" alt="Dokumentasi Pelayanan Balai K3 Medan" loading="lazy">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- URAIAN RESMI TUGAS & FUNGSI -->
        <div class="text-content">
            <!-- BLOK TUGAS -->
            <div class="section-block">
                <div class="block-header">
                    <div class="block-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h2>{{ $tfTugas['title'] ?? 'Tugas Pokok' }}</h2>
                </div>
                <p class="block-desc">
                    {{ $tfTugas['description'] ?? (($tfLegacy['dasar_hukum'] ?? 'Permenaker RI No. 1 Tahun 2022') . ' (' . ($tfLegacy['pasal_rujukan'] ?? 'Pasal 45 – 49') . ').') }}
                </p>
                @if (!empty($tfTugas['items']) && is_array($tfTugas['items']))
                    <ul class="custom-list">
                        @foreach ($tfTugas['items'] as $tIdx => $tItem)
                            <li>
                                <div style="display:flex;align-items:flex-start;gap:9px;">
                                    <span style="font-weight:800;color:var(--color-primary,#09377D);min-width:24px;">{{ sprintf('%02d', $tIdx + 1) }}</span>
                                    <span>{{ is_array($tItem) ? ($tItem['deskripsi'] ?? '') : $tItem }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @elseif (!empty($tfLegacy['tugas']))
                    <p class="block-desc" style="color:#0f172a;font-weight:600;">
                        {{ $tfLegacy['tugas'] }}
                    </p>
                @endif
            </div>

            <!-- BLOK FUNGSI -->
            <div class="section-block">
                <div class="block-header">
                    <div class="block-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    </div>
                    <h2>{{ $tfFungsi['title'] ?? '8 Fungsi Operasional' }}</h2>
                </div>
                <p class="block-desc">
                    {{ $tfFungsi['description'] ?? 'Dalam melaksanakan tugasnya, Balai K3 Medan menyelenggarakan fungsi berikut:' }}
                </p>
                <ul class="custom-list">
                    @foreach ($tfFungsiItems as $fnIdx => $fn)
                        @php
                            $fnNum = is_array($fn) ? ($fn['nomor'] ?? sprintf('%02d', $fnIdx + 1)) : sprintf('%02d', $fnIdx + 1);
                            $fnDesc = is_array($fn) ? ($fn['deskripsi'] ?? '') : (string) $fn;
                            $fnLinks = is_array($fn) ? ($fn['kategori_links'] ?? []) : [];
                        @endphp
                        <li style="flex-direction:column;gap:4px;">
                            <div style="display:flex;align-items:flex-start;gap:9px;">
                                <span style="font-weight:800;color:var(--color-primary,#09377D);min-width:24px;">{{ $fnNum }}</span>
                                <span>{{ $fnDesc }}</span>
                            </div>
                            @if (!empty($fnLinks))
                                <div style="display:flex;flex-wrap:wrap;gap:6px;padding-left:33px;margin-top:2px;">
                                    @foreach ($fnLinks as $catLink)
                                        <a href="{{ url('jenis?kategori=' . urlencode($catLink['slug'])) }}" style="font-size:12px;font-weight:600;color:#09377D;background:rgba(9,55,125,0.06);border:1px solid rgba(9,55,125,0.18);padding:2px 10px;border-radius:9999px;text-decoration:none;">
                                            {{ $catLink['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>

    </div>

    <!-- SEPARATOR SECTION -->
    <hr class="section-divider">

    <!-- ==========================================================================
         BAGIAN BAWAH: 3 KOLOM KEGIATAN & PELAYANAN K3
         ========================================================================== -->
    <div class="bottom-section-header">
        <h2>Kegiatan dan Pelayanan K3</h2>
        <p class="bottom-section-subtitle">
            Dokumentasi pengujian lingkungan kerja, bimbingan teknis, dan kunjungan edukasi K3.
        </p>
    </div>

    <!-- GRID 3 KOLOM KARTU -->
    <div class="bottom-cards-grid">

        <!-- KARTU 1: BIMTEK -->
        <div class="bottom-kegiatan-card">
            <div class="bottom-card-media img-skeleton-wrap">
                <img src="<?= asset('assets/bimbingan teknis.jpg') ?>" alt="Bimbingan Teknis Audit Internal SMK3" loading="lazy">
            </div>
            <div class="bottom-card-body">
                <h3 class="card-title-bottom">Bimbingan Teknis Audit SMK3</h3>
                <p class="card-desc-bottom">
                    Pembinaan auditor internal SMK3 bagi personil perusahaan.
                </p>
            </div>
        </div>

        <!-- KARTU 2: FIELD TRIP & JEJARING EDUKASI -->
        <div class="bottom-kegiatan-card">
            <div class="bottom-card-media img-skeleton-wrap">
                <img src="<?= asset('assets/field trip.jpg') ?>" alt="Field Trip Mahasiswa Universitas Efarina" loading="lazy">
            </div>
            <div class="bottom-card-body">
                <h3 class="card-title-bottom">Field Trip Mahasiswa/i</h3>
                <p class="card-desc-bottom">
                    Kunjungan studi edukasi laboratorium bersama Universitas Efarina.
                </p>
            </div>
        </div>

        <!-- KARTU 3: PENGUJIAN LINGKUNGAN KERJA -->
        <div class="bottom-kegiatan-card">
            <div class="bottom-card-media img-skeleton-wrap">
                <img src="<?= asset('assets/pengujian lingkungan kerja.jpg') ?>" alt="Pengujian K3 Lingkungan Kerja Industri" loading="lazy">
            </div>
            <div class="bottom-card-body">
                <h3 class="card-title-bottom">Pengujian Lingkungan Kerja</h3>
                <p class="card-desc-bottom">
                    Pengukuran faktor fisika, kimia, dan ergonomi langsung di industri.
                </p>
            </div>
        </div>

    </div>

    <!-- FOOTER NOTE -->
    <div class="page-footer-note">
        &copy; 2026 Balai Keselamatan dan Kesehatan Kerja Medan &mdash; Kementerian Ketenagakerjaan RI
    </div>

</div>
</div>
@endsection
