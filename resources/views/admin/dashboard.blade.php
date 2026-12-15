@extends('admin.layouts.app')

@section('extraHead')
<style nonce="{{ $cspNonce ?? '' }}">
    .stats-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius-lg);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .stat-cell {
        padding: 1.05rem 1.25rem;
        border-right: 1px solid var(--cms-border);
        text-decoration: none;
        display: block;
        transition: background-color 0.12s ease;
    }

    .stat-cell:hover {
        background: #fafbfc;
    }

    .stat-cell:last-child {
        border-right: none;
    }

    .stat-label {
        font-size: 0.76rem;
        font-weight: 500;
        color: var(--cms-text-muted);
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-family: var(--cms-font-display);
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--cms-text);
        line-height: 1.15;
        letter-spacing: -0.02em;
    }

    .stat-note {
        font-size: 0.74rem;
        color: #94a3b8;
        margin-top: 0.25rem;
    }

    .dir-card {
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius-lg);
        overflow: hidden;
    }

    .dir-card-head {
        padding: 1.05rem 1.35rem;
        border-bottom: 1px solid var(--cms-border);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .dir-card-title {
        font-family: var(--cms-font-display);
        font-size: 0.96rem;
        font-weight: 700;
        color: var(--cms-text);
    }

    .dir-card-sub {
        font-size: 0.8rem;
        color: var(--cms-text-muted);
    }

    .dir-mod-cell {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .dir-mod-icon {
        width: 32px;
        height: 32px;
        border-radius: 7px;
        background: #f1f5f9;
        color: var(--cms-navy);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.84rem;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .dir-mod-name {
        font-weight: 600;
        color: var(--cms-text);
        font-size: 0.87rem;
        line-height: 1.3;
    }

    .dir-mod-desc {
        font-size: 0.78rem;
        color: var(--cms-text-muted);
        margin-top: 2px;
    }

    .dir-cat-label {
        display: inline-block;
        font-size: 0.74rem;
        font-weight: 500;
        color: var(--cms-text-body);
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 5px;
        white-space: nowrap;
    }

    .dir-meta-text {
        font-size: 0.8rem;
        color: var(--cms-text-muted);
        white-space: nowrap;
    }

    .dir-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .btn-icon-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 6px;
        border: 1px solid var(--cms-border);
        background: #ffffff;
        color: var(--cms-text-muted);
        text-decoration: none;
        font-size: 0.76rem;
        transition: color 0.12s ease, border-color 0.12s ease;
    }

    .btn-icon-link:hover {
        color: var(--cms-navy);
        border-color: var(--cms-border-strong);
    }

    @media (max-width: 820px) {
        .stats-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .stat-cell:nth-child(2) { border-right: none; }
        .stat-cell:nth-child(1),
        .stat-cell:nth-child(2) { border-bottom: 1px solid var(--cms-border); }
    }

    @media (max-width: 640px) {
        .stats-strip { grid-template-columns: 1fr; }
        .stat-cell { border-right: none; border-bottom: 1px solid var(--cms-border); }
        .stat-cell:last-child { border-bottom: none; }
        .col-hide-sm { display: none; }
    }
</style>
@endsection

@section('content')
    <div class="edit-topbar">
        <div>
            <h1 class="page-title">Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="page-subtitle">Ringkasan konten dan akses cepat pengelolaan portal Balai K3 Medan.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('admin.galeri.create') }}" class="btn-secondary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Galeri</span>
            </a>
            <a href="{{ route('admin.jenis-layanan.create') }}" class="btn-primary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Layanan</span>
            </a>
        </div>
    </div>

    <div class="stats-strip" aria-label="Ringkasan Konten">
        <a href="{{ route('admin.struktur.edit', ['tab' => 'fungsional']) }}" class="stat-cell">
            <div class="stat-label">Personil Struktur</div>
            <div class="stat-value">{{ $stats['personil'] ?? 0 }}</div>
            <div class="stat-note">Pimpinan, fungsional &amp; umum</div>
        </a>
        <a href="{{ route('admin.jenis-layanan.index') }}" class="stat-cell">
            <div class="stat-label">Jenis Layanan K3</div>
            <div class="stat-value">{{ $stats['layanan'] ?? 0 }}</div>
            <div class="stat-note">Layanan pengujian aktif</div>
        </a>
        <a href="{{ route('admin.galeri.index') }}" class="stat-cell">
            <div class="stat-label">Galeri Kegiatan</div>
            <div class="stat-value">{{ $stats['galeri'] ?? 0 }}</div>
            <div class="stat-note">Dokumentasi terpublikasi</div>
        </a>
        <a href="{{ route('admin.capaian-kinerja.index') }}" class="stat-cell">
            <div class="stat-label">Laporan Kinerja</div>
            <div class="stat-value">{{ $stats['laporan'] ?? 0 }}</div>
            <div class="stat-note">{{ $stats['laporan_bulanan'] ?? 0 }} bulanan &middot; {{ $stats['laporan_tahunan'] ?? 0 }} tahunan</div>
        </a>
    </div>

    @php
        $modules = [
            [
                'icon' => 'fa-regular fa-image',
                'name' => 'Beranda Utama',
                'desc' => 'Hero, slider foto, kartu layanan, profil lembaga, visi misi, wilayah kerja, dan kontak.',
                'category' => 'Halaman Utama',
                'meta' => ($stats['slides'] ?? 0) . ' slide aktif',
                'edit_url' => route('admin.home.edit'),
                'public_url' => route('home'),
            ],
            [
                'icon' => 'fa-solid fa-list-check',
                'name' => 'Tugas & Fungsi',
                'desc' => 'Dasar regulasi, poin tugas pokok, fungsi operasional, dan dokumentasi kegiatan.',
                'category' => 'Kelembagaan',
                'meta' => 'Profil & regulasi',
                'edit_url' => route('admin.tugas-fungsi.edit'),
                'public_url' => route('tugas-fungsi'),
            ],
            [
                'icon' => 'fa-solid fa-sitemap',
                'name' => 'Struktur Organisasi',
                'desc' => 'Master jabatan, pimpinan, personil fungsional & subbagian umum, dan rekap otomatis.',
                'category' => 'Kelembagaan',
                'meta' => ($stats['personil'] ?? 0) . ' personil',
                'edit_url' => route('admin.struktur.edit'),
                'public_url' => route('struktur'),
            ],
            [
                'icon' => 'fa-regular fa-file-lines',
                'name' => 'Maklumat & Standar Pelayanan',
                'desc' => 'Dokumen PDF maklumat pelayanan dan daftar ringkasan pasal standar pelayanan.',
                'category' => 'Pelayanan',
                'meta' => (!empty($stats['has_pdf']) ? 'PDF' : 'Tanpa PDF') . ' · ' . ($stats['pasal'] ?? 0) . ' pasal',
                'edit_url' => route('admin.maklumat-standar.edit'),
                'public_url' => route('standar'),
            ],
            [
                'icon' => 'fa-regular fa-clock',
                'name' => 'Jam Pelayanan',
                'desc' => 'Jadwal operasional Senin hingga Minggu, status hari libur, dan penandatangan.',
                'category' => 'Pelayanan',
                'meta' => '7 hari',
                'edit_url' => route('admin.jadwal.edit'),
                'public_url' => route('jadwal'),
            ],
            [
                'icon' => 'fa-solid fa-flask',
                'name' => 'Jenis Layanan K3',
                'desc' => 'Katalog layanan pengujian & pembinaan, parameter uji, dan nomor WhatsApp resmi.',
                'category' => 'Pelayanan',
                'meta' => ($stats['layanan'] ?? 0) . ' layanan',
                'edit_url' => route('admin.jenis-layanan.index'),
                'public_url' => route('jenis'),
            ],
            [
                'icon' => 'fa-regular fa-images',
                'name' => 'Galeri Kegiatan & Aktivitas IG',
                'desc' => 'Foto kegiatan Balai K3 Medan untuk halaman galeri dan carousel beranda.',
                'category' => 'Publikasi',
                'meta' => ($stats['galeri'] ?? 0) . ' foto',
                'edit_url' => route('admin.galeri.index'),
                'public_url' => route('galeri'),
            ],
            [
                'icon' => 'fa-solid fa-chart-column',
                'name' => 'Capaian Kinerja & Mitra',
                'desc' => 'Laporan realisasi PNBP bulanan/tahunan, sasaran strategis, peserta, dan mitra.',
                'category' => 'Kinerja',
                'meta' => ($stats['laporan'] ?? 0) . ' laporan',
                'edit_url' => route('admin.capaian-kinerja.index'),
                'public_url' => route('capaian-kinerja'),
            ],
        ];
    @endphp

    <div class="dir-card">
        <div class="dir-card-head">
            <div>
                <h2 class="dir-card-title">Daftar Halaman &amp; Konten</h2>
                <p class="dir-card-sub">Pilih halaman yang ingin diperbarui atau buka pratinjau situs publik.</p>
            </div>
        </div>

        <div class="cms-table-wrap">
            <table class="cms-table">
                <thead>
                    <tr>
                        <th>Halaman</th>
                        <th class="col-hide-sm" style="width: 140px;">Bagian</th>
                        <th class="col-hide-sm" style="width: 150px;">Isi Saat Ini</th>
                        <th style="width: 130px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($modules as $mod)
                        <tr>
                            <td>
                                <div class="dir-mod-cell">
                                    <span class="dir-mod-icon" aria-hidden="true">
                                        <i class="{{ $mod['icon'] }}"></i>
                                    </span>
                                    <div>
                                        <div class="dir-mod-name">{{ $mod['name'] }}</div>
                                        <div class="dir-mod-desc">{{ $mod['desc'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="col-hide-sm">
                                <span class="dir-cat-label">{{ $mod['category'] }}</span>
                            </td>
                            <td class="col-hide-sm">
                                <span class="dir-meta-text">{{ $mod['meta'] }}</span>
                            </td>
                            <td>
                                <div class="dir-actions">
                                    <a href="{{ $mod['public_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-icon-link" title="Lihat halaman publik">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    <a href="{{ $mod['edit_url'] }}" class="btn-sm-edit">Kelola</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
