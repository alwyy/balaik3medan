@extends('layouts.app')

@section('content')
<style>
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
    opacity: 0.045;
}

.subpage-decor-img {
    display: block;
    width: 100%;
    height: auto;
}

/* Dekorasi kiri atas */
.decor-top-left {
    top: 80px;
    left: -230px;
}

/* Dekorasi kanan bawah */
.decor-bottom-right {
    right: -230px;
    bottom: 0;
}

/* Pastikan konten berada di atas dekorasi */
.tugas-wrapper {
    position: relative;
    z-index: 2;
}

@media (max-width: 768px) {
    .subpage-decor {
        width: 280px;
        opacity: 0.035;
    }

    .decor-top-left {
        left: -160px;
        top: 100px;
    }

    .decor-bottom-right {
        right: -160px;
        bottom: 0;
    }
}
</style>

<div class="subpage-decor-wrapper">

    <!-- DEKORASI LINE ABSTRACT (KIRI ATAS & KANAN BAWAH) -->
    <div class="subpage-decor decor-top-left" aria-hidden="true">
        <img src="<?= asset('assets/decor_loop_navy.png') ?>" alt="" class="subpage-decor-img">
    </div>

    <div class="subpage-decor decor-bottom-right" aria-hidden="true">
        <img src="<?= asset('assets/decor_loop_navy.png') ?>" alt="" class="subpage-decor-img">
    </div>

    @php
        $tf = $tfContent ?? \App\Models\TugasFungsiContentModel::getData();
        $resolveAsset = static function (?string $path): string {
            $path = trim((string) $path);
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            return asset($path);
        };
    @endphp
    <div class="tugas-wrapper">

    <!-- ==========================================================================
         BAGIAN ATAS: TUGAS DAN FUNGSI UTAMA
         ========================================================================== -->
    <div class="tugas-header-area">
        <h1>{{ $tf['header']['title'] }}</h1>
        <p class="tugas-header-subtitle">{{ $tf['header']['subtitle'] }}</p>
    </div>

    <!-- KONTEN 2 KOLOM (DOKUMENTASI & URAIAN TUGAS FUNGSI) -->
    <div class="content-wrapper">

        <!-- FOTO DOKUMENTASI UPT -->
        <div class="image-frame">
            <div class="image-grid">
                @foreach($tf['gallery_images'] as $idx => $imgPath)
                <div class="image-grid-item img-skeleton-wrap">
                    <img src="{{ $resolveAsset($imgPath) }}" alt="Dokumentasi Tugas dan Fungsi {{ $idx + 1 }}" loading="lazy">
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
                    <h2>{{ $tf['tugas']['title'] }}</h2>
                </div>
                <p class="block-desc">{{ $tf['tugas']['description'] }}</p>
                <ul class="custom-list">
                    @foreach($tf['tugas']['items'] as $item)
                        @if(trim($item) !== '')
                        <li>
                            <span class="list-dot"></span>
                            <span>{{ $item }}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- BLOK FUNGSI -->
            <div class="section-block">
                <div class="block-header">
                    <div class="block-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    </div>
                    <h2>{{ $tf['fungsi']['title'] }}</h2>
                </div>
                <p class="block-desc">{{ $tf['fungsi']['description'] }}</p>
                <ul class="custom-list">
                    @foreach($tf['fungsi']['items'] as $item)
                        @if(trim($item) !== '')
                        <li>
                            <span class="list-dot"></span>
                            <span>{{ $item }}</span>
                        </li>
                        @endif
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
        <h2>{{ $tf['bottom_section']['title'] }}</h2>
        <p class="bottom-section-subtitle">{{ $tf['bottom_section']['subtitle'] }}</p>
    </div>

    <!-- GRID 3 KOLOM KARTU -->
    <div class="bottom-cards-grid">
        @foreach($tf['bottom_section']['cards'] as $card)
        <div class="bottom-kegiatan-card">
            <div class="bottom-card-media img-skeleton-wrap">
                <img src="{{ $resolveAsset($card['image']) }}" alt="{{ $card['title'] }}" loading="lazy">
            </div>
            <div class="bottom-card-body">
                <h3 class="card-title-bottom">{{ $card['title'] }}</h3>
                <p class="card-desc-bottom">{{ $card['description'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- FOOTER NOTE -->
    <div class="page-footer-note">
        &copy; {{ date('Y') }} {{ $tf['footer_note'] }}
    </div>

</div>
</div>
@endsection
