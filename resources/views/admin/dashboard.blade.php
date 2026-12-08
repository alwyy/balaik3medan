@extends('admin.layouts.app')

@section('extraHead')
<style>
    :root {
        --tone-navy: #09377D;
        --tone-navy-soft: #eef4fc;
        --tone-sky: #0369a1;
        --tone-sky-soft: #e0f2fe;
        --tone-teal: #0f766e;
        --tone-teal-soft: #ccfbf1;
        --tone-amber: #b45309;
        --tone-amber-soft: #fef3c7;
    }

    /* Unified Metric Strip with Clean Colored Top Accents */
    .metrics-bar {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius-lg);
        box-shadow: var(--cms-shadow-card);
        margin-bottom: 1.85rem;
        overflow: hidden;
    }

    .metric-cell {
        padding: 1.1rem 1.3rem;
        border-right: 1px solid var(--cms-border);
        border-top: 3px solid var(--tone-navy);
    }

    .metric-cell.tone-sky { border-top-color: var(--tone-sky); }
    .metric-cell.tone-amber { border-top-color: #d97706; }
    .metric-cell.tone-teal { border-top-color: var(--tone-teal); }

    .metric-cell:last-child {
        border-right: none;
    }

    .metric-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.77rem;
        font-weight: 600;
        color: var(--cms-text-muted);
        margin-bottom: 0.28rem;
    }

    .metric-label i {
        font-size: 0.78rem;
        color: var(--tone-navy);
    }

    .metric-cell.tone-sky .metric-label i { color: var(--tone-sky); }
    .metric-cell.tone-amber .metric-label i { color: var(--tone-amber); }
    .metric-cell.tone-teal .metric-label i { color: var(--tone-teal); }

    .metric-value {
        font-family: var(--cms-font-display);
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--cms-text);
        line-height: 1.15;
        letter-spacing: -0.02em;
    }

    .metric-note {
        font-size: 0.74rem;
        color: var(--cms-text-muted);
        margin-top: 0.28rem;
    }

    /* Section Headings */
    .module-section {
        margin-bottom: 1.85rem;
    }

    .module-section:last-child {
        margin-bottom: 0;
    }

    .module-section-head {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 0.85rem;
    }

    .section-num-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background: var(--tone-navy);
        color: #ffffff;
        font-family: var(--cms-font-display);
        font-size: 0.72rem;
        font-weight: 700;
    }

    .module-section.sec-sky .section-num-badge { background: var(--tone-sky); }
    .module-section.sec-teal .section-num-badge { background: var(--tone-teal); }

    .module-section-title {
        font-family: var(--cms-font-display);
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--cms-text);
        letter-spacing: -0.01em;
    }

    /* Card Grids */
    .cards-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .cards-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    /* Structured Cards with Compact Inline Icon & Restrained Color Accent */
    .page-card {
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        border-top: 3px solid var(--tone-navy);
        border-radius: var(--cms-radius-lg);
        box-shadow: var(--cms-shadow-card);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }

    .module-section.sec-sky .page-card { border-top-color: var(--tone-sky); }
    .module-section.sec-teal .page-card { border-top-color: var(--tone-teal); }
    .page-card.card-amber { border-top-color: #d97706 !important; }

    .page-card:hover {
        border-color: var(--cms-border-strong);
        box-shadow: 0 6px 18px -4px rgba(15, 23, 42, 0.09);
        transform: translateY(-1px);
    }

    .page-card-body {
        padding: 1.15rem 1.25rem 1rem;
    }

    .page-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        margin-bottom: 0.55rem;
    }

    .page-card-title-wrap {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .card-inline-icon {
        color: var(--tone-navy);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.94rem;
        width: 18px;
        flex-shrink: 0;
    }

    .module-section.sec-sky .card-inline-icon {
        color: var(--tone-sky);
    }

    .module-section.sec-teal .card-inline-icon {
        color: var(--tone-teal);
    }

    .page-card.card-amber .card-inline-icon {
        color: var(--tone-amber);
    }

    .page-card-title {
        font-family: var(--cms-font-display);
        font-size: 0.96rem;
        font-weight: 700;
        color: var(--cms-text);
        letter-spacing: -0.01em;
        line-height: 1.25;
    }

    .page-card-count {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 5px;
        background: var(--tone-navy-soft);
        color: var(--tone-navy);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .module-section.sec-sky .page-card-count {
        background: var(--tone-sky-soft);
        color: var(--tone-sky);
    }

    .module-section.sec-teal .page-card-count {
        background: var(--tone-teal-soft);
        color: var(--tone-teal);
    }

    .page-card.card-amber .page-card-count {
        background: var(--tone-amber-soft);
        color: var(--tone-amber);
    }

    .page-card-desc {
        font-size: 0.81rem;
        color: var(--cms-text-muted);
        line-height: 1.5;
    }

    .page-card-sections {
        margin-top: 0.85rem;
        padding-top: 0.72rem;
        border-top: 1px dashed var(--cms-border);
        font-size: 0.77rem;
        line-height: 1.7;
        color: var(--cms-text-muted);
    }

    .page-card-sections .sec-label {
        font-weight: 600;
        color: var(--cms-text-body);
        margin-right: 4px;
    }

    .page-card-sections a {
        color: var(--tone-navy);
        text-decoration: none;
        font-weight: 500;
    }

    .module-section.sec-sky .page-card-sections a { color: var(--tone-sky); }
    .module-section.sec-teal .page-card-sections a { color: var(--tone-teal); }
    .page-card.card-amber .page-card-sections a { color: var(--tone-amber); }

    .page-card-sections a:hover {
        text-decoration: underline;
    }

    .page-card-foot {
        padding: 0.72rem 1.25rem;
        border-top: 1px solid var(--cms-border);
        background: var(--cms-surface-alt);
        border-radius: 0 0 var(--cms-radius-lg) var(--cms-radius-lg);
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .card-manage-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.36rem 0.78rem;
        border-radius: 6px;
        border: 1px solid var(--cms-border-strong);
        background: var(--cms-surface);
        font-size: 0.79rem;
        font-weight: 600;
        color: var(--tone-navy);
        text-decoration: none;
        transition: all 0.14s ease;
    }

    .module-section.sec-sky .card-manage-link { color: var(--tone-sky); }
    .module-section.sec-teal .card-manage-link { color: var(--tone-teal); }
    .page-card.card-amber .card-manage-link { color: var(--tone-amber); }

    .card-manage-link:hover {
        background: var(--tone-navy);
        border-color: var(--tone-navy);
        color: #ffffff;
    }

    .module-section.sec-sky .card-manage-link:hover {
        background: var(--tone-sky);
        border-color: var(--tone-sky);
        color: #ffffff;
    }

    .module-section.sec-teal .card-manage-link:hover {
        background: var(--tone-teal);
        border-color: var(--tone-teal);
        color: #ffffff;
    }

    .page-card.card-amber .card-manage-link:hover {
        background: var(--tone-amber);
        border-color: var(--tone-amber);
        color: #ffffff;
    }

    @media (max-width: 1060px) {
        .cards-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 820px) {
        .metrics-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .metric-cell:nth-child(2) { border-right: none; }
        .metric-cell:nth-child(1),
        .metric-cell:nth-child(2) { border-bottom: 1px solid var(--cms-border); }
    }

    @media (max-width: 680px) {
        .metrics-bar,
        .cards-grid-3,
        .cards-grid-2 {
            grid-template-columns: 1fr;
        }
        .metric-cell {
            border-right: none;
            border-bottom: 1px solid var(--cms-border);
        }
        .metric-cell:last-child { border-bottom: none; }
    }
</style>
@endsection

@section('content')
    <div class="edit-topbar">
        <div>
            <h1 class="page-title">Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="page-subtitle">Pilih halaman atau bagian konten di bawah ini untuk langsung melakukan pembaruan.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('admin.capaian-kinerja.index') }}" class="btn-primary-cms">
                <i class="fa-regular fa-pen-to-square"></i>
                <span>Edit Capaian Kerja</span>
            </a>
        </div>
    </div>

    <!-- UNIFIED METRIC STRIP -->
    <div class="metrics-bar" aria-label="Statistik Konten Portal">
        <div class="metric-cell">
            <div class="metric-label">
                <i class="fa-solid fa-users"></i>
                <span>Personil Terdaftar</span>
            </div>
            <div class="metric-value">{{ $stats['personil'] ?? 0 }}</div>
            <div class="metric-note">Pimpinan, fungsional &amp; umum</div>
        </div>
        <div class="metric-cell tone-sky">
            <div class="metric-label">
                <i class="fa-solid fa-flask"></i>
                <span>Jenis Layanan K3</span>
            </div>
            <div class="metric-value">{{ $stats['layanan'] ?? 0 }}</div>
            <div class="metric-note">Katalog layanan pengujian</div>
        </div>
        <div class="metric-cell tone-amber">
            <div class="metric-label">
                <i class="fa-regular fa-images"></i>
                <span>Galeri Kegiatan</span>
            </div>
            <div class="metric-value">{{ $stats['galeri'] ?? 0 }}</div>
            <div class="metric-note">Dokumentasi tayang</div>
        </div>
        <div class="metric-cell tone-teal">
            <div class="metric-label">
                <i class="fa-solid fa-chart-column"></i>
                <span>Laporan Kinerja</span>
            </div>
            <div class="metric-value">{{ $stats['laporan'] ?? 0 }}</div>
            <div class="metric-note">{{ $stats['laporan_bulanan'] ?? 0 }} bulanan, {{ $stats['laporan_tahunan'] ?? 0 }} tahunan</div>
        </div>
    </div>

    <!-- SECTION 1: BERANDA & PROFIL -->
    <section class="module-section">
        <div class="module-section-head">
            <span class="section-num-badge">1</span>
            <h2 class="module-section-title">Beranda &amp; Profil Kelembagaan</h2>
        </div>

        <div class="cards-grid-3">
            <article class="page-card">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-regular fa-window-maximize"></i></span>
                            <h3 class="page-card-title">Beranda Utama</h3>
                        </div>
                        <span class="page-card-count">{{ $stats['slides'] ?? 0 }} slide</span>
                    </div>
                    <p class="page-card-desc">Kelola seluruh blok konten yang tampil di halaman depan portal.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Bagian:</span>
                        <a href="{{ route('admin.home.edit', ['tab' => 'hero']) }}">Hero &amp; Slider</a> &middot;
                        <a href="{{ route('admin.home.edit', ['tab' => 'layanan']) }}">Kartu Layanan</a> &middot;
                        <a href="{{ route('admin.home.edit', ['tab' => 'profil']) }}">Profil</a> &middot;
                        <a href="{{ route('admin.home.edit', ['tab' => 'visimisi']) }}">Visi &amp; Misi</a> &middot;
                        <a href="{{ route('admin.home.edit', ['tab' => 'wilayah']) }}">Wilayah</a> &middot;
                        <a href="{{ route('admin.home.edit', ['tab' => 'kontak']) }}">Kontak</a>
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.home.edit') }}" class="card-manage-link">
                        <span>Kelola Beranda</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>

            <article class="page-card">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-solid fa-list-check"></i></span>
                            <h3 class="page-card-title">Tugas &amp; Fungsi</h3>
                        </div>
                        <span class="page-card-count">Profil</span>
                    </div>
                    <p class="page-card-desc">Ubah dasar regulasi, daftar tugas pokok, fungsi operasional, serta foto dokumentasi kegiatan K3.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Bagian:</span>
                        Judul &amp; Regulasi &middot; Tugas Pokok &amp; Fungsi &middot; 2 Foto Samping &middot; 3 Kartu Kegiatan
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.tugas-fungsi.edit') }}" class="card-manage-link">
                        <span>Kelola Tugas &amp; Fungsi</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>

            <article class="page-card">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-solid fa-sitemap"></i></span>
                            <h3 class="page-card-title">Struktur Organisasi</h3>
                        </div>
                        <span class="page-card-count">{{ $stats['personil'] ?? 0 }} personil</span>
                    </div>
                    <p class="page-card-desc">Atur data pimpinan, personil unit kerja, dan lihat rekapitulasi yang dihitung otomatis.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Bagian:</span>
                        <a href="{{ route('admin.struktur.edit', ['tab' => 'pilihan']) }}">Master Pilihan</a> &middot;
                        <a href="{{ route('admin.struktur.edit', ['tab' => 'pimpinan']) }}">Pimpinan</a> &middot;
                        <a href="{{ route('admin.struktur.edit', ['tab' => 'fungsional']) }}">Fungsional</a> &middot;
                        <a href="{{ route('admin.struktur.edit', ['tab' => 'umum']) }}">Subbagian Umum</a> &middot;
                        <a href="{{ route('admin.struktur.edit', ['tab' => 'rekap']) }}">Tabel Rekap</a>
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.struktur.edit') }}" class="card-manage-link">
                        <span>Kelola Struktur</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>
        </div>
    </section>

    <!-- SECTION 2: PELAYANAN PUBLIK -->
    <section class="module-section sec-sky">
        <div class="module-section-head">
            <span class="section-num-badge">2</span>
            <h2 class="module-section-title">Pelayanan Publik</h2>
        </div>

        <div class="cards-grid-3">
            <article class="page-card">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-regular fa-file-lines"></i></span>
                            <h3 class="page-card-title">Maklumat &amp; Standar</h3>
                        </div>
                        <span class="page-card-count">{{ !empty($stats['has_pdf']) ? 'PDF' : 'Teks' }} &middot; {{ $stats['pasal'] ?? 0 }} pasal</span>
                    </div>
                    <p class="page-card-desc">Unggah dokumen PDF maklumat resmi dan kelola ringkasan pasal standar pelayanan.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Bagian:</span>
                        <a href="{{ route('admin.maklumat-standar.edit', ['tab' => 'maklumat']) }}">Maklumat Pelayanan (PDF)</a> &middot;
                        <a href="{{ route('admin.maklumat-standar.edit', ['tab' => 'standar']) }}">Standar Pelayanan (Pasal)</a>
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.maklumat-standar.edit') }}" class="card-manage-link">
                        <span>Kelola Maklumat &amp; Standar</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>

            <article class="page-card">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-regular fa-clock"></i></span>
                            <h3 class="page-card-title">Jam Pelayanan</h3>
                        </div>
                        <span class="page-card-count">7 hari</span>
                    </div>
                    <p class="page-card-desc">Perbarui jam operasional Senin hingga Minggu, status hari libur, serta keterangan penandatangan.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Bagian:</span>
                        Kop &amp; Judul Kartu &middot; Jadwal Senin&ndash;Minggu &middot; Tempat &amp; Penandatangan
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.jadwal.edit') }}" class="card-manage-link">
                        <span>Kelola Jam Pelayanan</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>

            <article class="page-card">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-solid fa-flask"></i></span>
                            <h3 class="page-card-title">Jenis Layanan K3</h3>
                        </div>
                        <span class="page-card-count">{{ $stats['layanan'] ?? 0 }} layanan</span>
                    </div>
                    <p class="page-card-desc">Kelola katalog layanan pengujian dan pembinaan K3, parameter uji, serta nomor WhatsApp resmi.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Aksi:</span>
                        <a href="{{ route('admin.jenis-layanan.index') }}">Daftar Layanan &amp; Info WA</a> &middot;
                        <a href="{{ route('admin.jenis-layanan.create') }}">+ Tambah Layanan</a>
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.jenis-layanan.index') }}" class="card-manage-link">
                        <span>Kelola Jenis Layanan</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>
        </div>
    </section>

    <!-- SECTION 3: PUBLIKASI & CAPAIAN KINERJA -->
    <section class="module-section sec-teal">
        <div class="module-section-head">
            <span class="section-num-badge">3</span>
            <h2 class="module-section-title">Publikasi &amp; Capaian Kinerja</h2>
        </div>

        <div class="cards-grid-2">
            <article class="page-card card-amber">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-regular fa-images"></i></span>
                            <h3 class="page-card-title">Galeri Kegiatan &amp; Aktivitas IG</h3>
                        </div>
                        <span class="page-card-count">{{ $stats['galeri'] ?? 0 }} foto</span>
                    </div>
                    <p class="page-card-desc">Publikasikan dokumentasi kegiatan terbaru ke halaman galeri dan carousel Aktivitas Terkini di beranda.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Aksi:</span>
                        <a href="{{ route('admin.galeri.index') }}">Daftar Foto Kegiatan</a> &middot;
                        <a href="{{ route('admin.galeri.create') }}">+ Tambah Kegiatan Baru</a>
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.galeri.index') }}" class="card-manage-link">
                        <span>Kelola Galeri Kegiatan</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>

            <article class="page-card">
                <div class="page-card-body">
                    <div class="page-card-head">
                        <div class="page-card-title-wrap">
                            <span class="card-inline-icon"><i class="fa-solid fa-chart-column"></i></span>
                            <h3 class="page-card-title">Capaian Kinerja &amp; Mitra</h3>
                        </div>
                        <span class="page-card-count">{{ $stats['laporan_bulanan'] ?? 0 }} bulanan &middot; {{ $stats['laporan_tahunan'] ?? 0 }} tahunan</span>
                    </div>
                    <p class="page-card-desc">Kelola laporan realisasi PNBP, matriks sasaran strategis, sebaran peserta webinar, dan mitra terlayani.</p>
                    <div class="page-card-sections">
                        <span class="sec-label">Aksi:</span>
                        <a href="{{ route('admin.capaian-kinerja.index') }}">Daftar Laporan &amp; Metadata</a> &middot;
                        <a href="{{ route('admin.capaian-kinerja.create', ['tipe' => 'bulanan']) }}">+ Laporan Bulanan</a> &middot;
                        <a href="{{ route('admin.capaian-kinerja.create', ['tipe' => 'tahunan']) }}">+ Laporan Tahunan</a>
                    </div>
                </div>
                <div class="page-card-foot">
                    <a href="{{ route('admin.capaian-kinerja.index') }}" class="card-manage-link">
                        <span>Kelola Capaian Kinerja</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            </article>
        </div>
    </section>
@endsection
