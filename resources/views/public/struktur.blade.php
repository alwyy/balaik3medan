@extends('layouts.app')

@section('content')
<style nonce="{{ $cspNonce ?? '' }}">
/* ==========================================================================
   STRUKTUR ORGANISASI BALAI K3 MEDAN (COMPACT HIERARCHICAL CHART)
   ========================================================================== */
.org-container {
    padding: 40px 16px 60px;
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.org-header-area {
    text-align: center;
    margin-bottom: 35px;
}

.org-header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(9, 55, 125, 0.08);
    color: var(--color-primary, #09377D);
    border: 1px solid rgba(9, 55, 125, 0.2);
    padding: 5px 14px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 12px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.org-header-area h1 {
    color: var(--color-primary, #09377D);
    margin: 0 0 10px;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.01em;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.org-header-subtitle {
    font-size: 14.5px;
    color: #64748b;
    max-width: 650px;
    margin: 0 auto;
    line-height: 1.5;
}

/* KONTROL TAB FILTER / TAMPILAN */
.org-view-controls {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 30px;
}

.btn-org-tab {
    padding: 8px 18px;
    border-radius: 9999px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.btn-org-tab.active,
.btn-org-tab:hover {
    background: var(--color-primary, #09377D);
    color: #ffffff;
    border-color: var(--color-primary, #09377D);
    box-shadow: 0 4px 12px rgba(9, 55, 125, 0.18);
}

/* ==========================================================================
   BAGAN POHON STRUKTUR HIERARKIS (COMPACT TREE CHART)
   ========================================================================== */
.org-chart-wrap {
    position: relative;
    padding: 10px 0 30px;
}

/* LEVEL 1: PIMPINAN (ESELON III) */
.org-node-level-1 {
    display: flex;
    justify-content: center;
    position: relative;
    margin-bottom: 40px;
}

.org-node-level-1::after {
    content: '';
    position: absolute;
    bottom: -40px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 40px;
    background: #94a3b8;
}

/* KARTU PEJABAT KOMPAK */
.compact-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
    padding: 16px 20px;
    position: relative;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    text-align: center;
}

.compact-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(9, 55, 125, 0.12);
    border-color: #5FBAE2;
}

.compact-card.card-pimpinan {
    width: 420px;
    max-width: 95%;
    border-top: 4px solid #09377D;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
}

.grade-badge {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 4px 11px;
    border-radius: 6px;
    margin-bottom: 9px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.badge-eselon-3 {
    background: rgba(9, 55, 125, 0.08);
    color: #09377D;
    border: 1px solid rgba(9, 55, 125, 0.2);
}

.badge-eselon-4 {
    background: rgba(108, 194, 156, 0.15);
    color: #1e6648;
    border: 1px solid rgba(108, 194, 156, 0.4);
}

.badge-fungsional {
    background: rgba(95, 186, 226, 0.15);
    color: #09377D;
    border: 1px solid rgba(95, 186, 226, 0.4);
}

.card-title-compact {
    font-size: 15px;
    font-weight: 800;
    color: #09377D;
    margin-bottom: 7px;
    line-height: 1.4;
    text-transform: uppercase;
    letter-spacing: 0.02em;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.card-name-compact {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 3px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.card-nip-compact {
    font-size: 13px;
    color: #64748b;
    font-family: var(--font-mono, monospace);
    font-weight: 500;
}

/* ==========================================================================
   LEVEL 2: DUA SAYAP UTAMA (FUNGSIONAL & SUBBAG UMUM)
   ========================================================================== */
.org-wings-level-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px;
    position: relative;
    padding-top: 25px;
}

/* GARIS CABANG HORIZONTAL ANTARA SAYAP */
.org-wings-level-2::before {
    content: '';
    position: absolute;
    top: 0;
    left: calc(25% - 8px);
    right: calc(25% - 8px);
    height: 2px;
    background: #94a3b8;
}

.org-wing-column {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.org-wing-column::before {
    content: '';
    position: absolute;
    top: -25px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 25px;
    background: #94a3b8;
}

.compact-card.card-wing-leader {
    width: 100%;
    max-width: 500px;
    border-top: 4px solid #5FBAE2;
    margin-bottom: 20px;
    position: relative;
}

.compact-card.card-wing-leader::after {
    content: '';
    position: absolute;
    bottom: -20px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 20px;
    background: #94a3b8;
}

.compact-card.card-wing-leader.leader-umum {
    border-top-color: #6CC29C;
}

/* ==========================================================================
   LEVEL 3: SUB-UNIT / BIDANG TUGAS & CHIPS PERSONIL
   ========================================================================== */
.sub-units-grid {
    display: flex;
    flex-direction: column;
    gap: 14px;
    width: 100%;
    max-width: 500px;
}

.sub-unit-card {
    position: relative;
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    padding: 15px 16px;
    text-align: left;
    transition: all 0.2s ease;
}

.sub-unit-card:not(:last-child)::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 15px;
    background: #94a3b8;
}

.sub-unit-card:hover {
    border-color: #cbd5e1;
    background: #fcfdfe;
}

.sub-unit-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 11px;
    border-bottom: 1px dashed #e2e8f0;
    padding-bottom: 8px;
}

.sub-unit-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #1e293b;
    text-transform: uppercase;
    letter-spacing: 0.02em;
    display: flex;
    align-items: center;
    gap: 7px;
}

.sub-unit-count {
    font-size: 12px;
    font-weight: 700;
    background: #f1f5f9;
    color: #334155;
    padding: 3px 9px;
    border-radius: 9999px;
    border: 1px solid #e2e8f0;
    white-space: nowrap;
}

/* ==========================================================================
   DAFTAR PERSONIL: GROUPING BERDASARKAN JABATAN / PERAN
   ========================================================================== */
.personil-list-wrap {
    display: flex;
    flex-direction: column;
    gap: 8px;
    width: 100%;
}

/* Item tunggal / berurutan (Penguji Ahli Muda & Pertama) */
.personil-name-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 7px 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    box-sizing: border-box;
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.35;
    transition: all 0.15s ease;
}

.personil-name-item:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
}

/* Blok kelompok peran/jabatan dengan daftar nama di bawahnya */
.personil-group-block {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 9px 12px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    width: 100%;
    box-sizing: border-box;
    transition: all 0.15s ease;
}

.personil-group-block:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
}

.personil-group-role {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    color: var(--color-primary, #09377D);
    line-height: 1.25;
    padding-bottom: 5px;
    border-bottom: 1px dashed #e2e8f0;
}

.personil-group-names {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.personil-group-name {
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.35;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 2px 0;
}

.personil-dot {
    width: 4px;
    height: 4px;
    background: #94a3b8;
    border-radius: 50%;
    flex-shrink: 0;
}

.personil-no {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 19px;
    height: 19px;
    background: #e2e8f0;
    color: #475569;
    font-size: 10.5px;
    font-weight: 700;
    border-radius: 5px;
    flex-shrink: 0;
}

/* ==========================================================================
   KETERANGAN & STATISTIK (DATA TABLES)
   ========================================================================== */
.org-keterangan {
    max-width: 900px;
    margin: 35px auto 40px;
    font-size: 14px;
    line-height: 1.75;
    color: #334155;
    text-align: justify;
    background: #ffffff;
    padding: 20px 26px;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    border-left: 4px solid var(--color-primary, #09377D);
    border: 1px solid #e2e8f0;
    border-left-width: 4px;
}

.data-wrapper {
    max-width: 960px;
    margin: auto;
    padding: 0 16px 50px;
}

.tables-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 25px;
}

.table-title {
    text-align: left;
    font-size: 17px;
    font-weight: 700;
    margin: 0 0 12px;
    color: #09377D;
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #ffffff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
    margin-bottom: 20px;
    font-size: 13px;
}

.data-table thead th {
    background: #09377D;
    color: #ffffff;
    padding: 10px 12px;
    text-align: center;
    font-weight: 600;
    font-size: 12.5px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.data-table td {
    padding: 8px 12px;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
}

.data-table tbody tr:hover {
    background: #f8fafc;
}

.data-table td:first-child {
    text-align: center;
    width: 42px;
    font-weight: 500;
}

.data-table td:last-child {
    text-align: center;
    width: 80px;
    font-weight: 600;
    color: #0f172a;
}

.data-table tfoot td {
    background: #f8fafc;
    font-weight: 700;
    text-align: center;
    color: #09377D;
    border-top: 1px solid #e2e8f0;
}

/* SHARED SUBPAGE DECORATION */
.subpage-decor-wrapper {
    position: relative;
    overflow: clip;
    isolation: isolate;
}

.subpage-decor {
    position: absolute;
    pointer-events: none;
    user-select: none;
    z-index: 1;
    opacity: 0.06;
}

.subpage-decor.decor-top-left {
    top: -50px;
    left: -60px;
    width: 340px;
    max-width: 34vw;
    height: auto;
    transform: rotate(-12deg);
}

.subpage-decor.decor-bottom-right {
    bottom: -60px;
    right: -60px;
    width: 380px;
    max-width: 38vw;
    height: auto;
    transform: rotate(12deg);
}

.subpage-decor-img {
    display: block;
    width: 100%;
    height: auto;
}

@media (max-width: 768px) {
    .subpage-decor.decor-top-left {
        width: 280px;
        max-width: 65vw;
        left: -100px;
    }

    .subpage-decor.decor-bottom-right {
        width: 300px;
        max-width: 70vw;
        right: -120px;
    }
}

/* ==========================================================================
   RESPONSIVITAS MOBILE
   ========================================================================== */
@media (max-width: 900px) {
    .org-wings-level-2 {
        grid-template-columns: 1fr;
        gap: 35px;
    }
    .org-wings-level-2::before {
        display: none;
    }
    .org-wing-column::before {
        top: -20px;
        height: 20px;
    }
    .tables-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 640px) {
    .org-container {
        padding: 30px 14px 50px;
    }
    .org-header-area h1 {
        font-size: 24px;
    }
    .compact-card.card-pimpinan {
        width: 100%;
        padding: 18px 18px;
    }
    .grade-badge {
        font-size: 11px;
        padding: 3.5px 10px;
    }
    .card-title-compact {
        font-size: 14.5px;
        line-height: 1.4;
    }
    .card-name-compact {
        font-size: 15.5px;
    }
    .card-nip-compact {
        font-size: 12.5px;
    }
    .sub-units-grid {
        max-width: 100%;
    }
    .sub-unit-title {
        font-size: 14px;
    }
    .sub-unit-count {
        font-size: 11.5px;
    }
    .personil-list-wrap {
        gap: 6px;
    }
    .personil-name-item {
        padding: 6.5px 10px;
        font-size: 13px;
    }
    .personil-group-block {
        padding: 8px 10px;
    }
    .personil-group-role {
        font-size: 10.5px;
    }
    .personil-group-name {
        font-size: 13px;
    }
    .personil-no {
        width: 18px;
        height: 18px;
        font-size: 10px;
    }
}

.org-accordion-toggle {
    width: 100%;
    background: transparent;
    border: none;
    padding: 0;
    text-align: left;
    cursor: pointer;
    font: inherit;
    color: inherit;
}

.org-accordion-chevron {
    display: none;
    font-size: 13px;
    color: #475569;
    transition: transform 0.2s ease;
}

@media (max-width: 768px) {
    .org-accordion-chevron {
        display: inline-block;
    }
    .sub-unit-card:not(.is-open) .personil-list-wrap {
        display: none;
    }
    .sub-unit-card.is-open .org-accordion-chevron {
        transform: rotate(180deg);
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

    <div class="org-container">

    <!-- HEADER -->
    <div class="org-header-area">
        <h1>Struktur Organisasi Balai K3 Medan</h1>
        <p class="org-header-subtitle">
            Bagan tata kelola dan susunan sumber daya aparatur Balai Keselamatan dan Kesehatan Kerja Medan berdasarkan Permenaker RI No. 1 Tahun 2022.
        </p>
    </div>

    <!-- VIEW TAB CONTROLS -->
    <div class="org-view-controls">
        <button type="button" class="btn-org-tab active" id="tabChartBtn" data-org-view="chart">
            <span>Struktur Pegawai</span>
        </button>
        <button type="button" class="btn-org-tab" id="tabDataBtn" data-org-view="data">
            <span>Rekapitulasi Pegawai</span>
        </button>
    </div>

    @php
        $sData = $struktur ?? \App\Models\StrukturModel::getData();
        $rekapData = $rekap ?? \App\Models\StrukturModel::getRekapitulasi($sData);
        $pimpinan = $sData['pimpinan'] ?? [];
        $sayapList = $sData['sayap'] ?? [];
        $demografi = $rekapData['demografi'] ?? [];
    @endphp
    {{-- TODO(verifikasi ejaan): Seluruh ejaan nama pegawai berasal dari data/struktur.json dan menunggu verifikasi pemilik --}}

    <!-- ==========================================================================
         BAGAN HIERARKI POHON KOMPAK (DESKTOP) & ACCORDION (MOBILE)
         ========================================================================== -->
    <div class="org-chart-wrap" id="orgChartView">

        <!-- LEVEL 1: PIMPINAN (ESELON III) -->
        <div class="org-node-level-1">
            <div class="compact-card card-pimpinan">
                <span class="grade-badge badge-eselon-3">{{ $pimpinan['kelompok'] ?? 'Pimpinan Balai' }} &bull; {{ $pimpinan['eselon'] ?? 'Eselon III' }}</span>
                <div class="card-title-compact">{{ $pimpinan['jabatan'] ?? 'Kepala Balai Keselamatan dan Kesehatan Kerja Medan' }}</div>
                <div class="card-name-compact">{{ $pimpinan['nama'] ?? '' }}</div>
                @if (!empty($pimpinan['nip']))
                    <div class="card-nip-compact">NIP. {{ $pimpinan['nip'] }}</div>
                @endif
            </div>
        </div>

        <!-- LEVEL 2: DUA SAYAP UTAMA BERDAMPINGAN -->
        <div class="org-wings-level-2">
            @foreach ($sayapList as $wingIdx => $wing)
                @php
                    $isUmum = ($wing['id'] ?? '') === 'subbag-umum';
                    $koord = $wing['koordinator'] ?? [];
                @endphp
                <div class="org-wing-column">
                    <div class="compact-card card-wing-leader {{ $isUmum ? 'leader-umum' : 'leader-fungsional' }}">
                        <span class="grade-badge {{ $isUmum ? 'badge-eselon-4' : 'badge-fungsional' }}">{{ $wing['badge'] ?? '' }}</span>
                        <div class="card-title-compact">{{ $wing['judul'] ?? '' }}</div>
                        <div class="card-name-compact">{{ $koord['nama'] ?? '' }}</div>
                        <div class="card-nip-compact">
                            {{ !empty($koord['nip']) ? 'NIP. ' . $koord['nip'] : ($koord['jabatan'] ?? '') }}
                        </div>
                    </div>

                    <div class="sub-units-grid">
                        @foreach (($wing['unit'] ?? []) as $uIdx => $unit)
                            @php $pegawaiList = $unit['pegawai'] ?? []; @endphp
                            <div class="sub-unit-card {{ $wingIdx === 0 && $uIdx === 0 ? 'is-open' : '' }}">
                                <button type="button"
                                        class="org-accordion-toggle"
                                        aria-expanded="{{ $wingIdx === 0 && $uIdx === 0 ? 'true' : 'false' }}">
                                    <div class="sub-unit-header">
                                        <span class="sub-unit-title">{{ $unit['judul'] ?? '' }}</span>
                                        <span style="display:inline-flex;align-items:center;gap:6px;">
                                            <span class="sub-unit-count">{{ count($pegawaiList) }} Personil</span>
                                            <span class="org-accordion-chevron" aria-hidden="true">&#9662;</span>
                                        </span>
                                    </div>
                                </button>
                                <div class="personil-list-wrap">
                                    @foreach ($pegawaiList as $pIdx => $peg)
                                        <div class="personil-name-item" style="justify-content:space-between;gap:8px;">
                                            <span style="display:inline-flex;align-items:center;gap:8px;">
                                                <span class="personil-no">{{ $pIdx + 1 }}</span>
                                                <span>{{ $peg['nama'] ?? '' }}</span>
                                            </span>
                                            <span style="font-size:11.5px;color:#64748b;">{{ $peg['jabatan'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <!-- KETERANGAN REGULASI DASAR -->
    <div class="org-keterangan">
        <strong>DASAR HUKUM ORGANISASI &amp; TUGAS POKOK</strong><br>
        Sesuai <strong>{{ $sData['dasar_hukum'] ?? 'Pasal 47 Permenaker Nomor 1 Tahun 2022' }}</strong>, Balai Keselamatan dan Kesehatan Kerja (K3) Medan adalah Unit Pelaksana Teknis (UPT) Kementerian Ketenagakerjaan RI dengan total kekuatan <strong>{{ $rekapData['total'] ?? 0 }} personil</strong> terdata dari <code>data/struktur.json</code>.
    </div>

    <!-- ==========================================================================
         TABEL REKAPITULASI DATA PERSONIL (DIHITUNG OTOMATIS DARI data/struktur.json)
         ========================================================================== -->
    <div class="data-wrapper" id="orgDataView">

        <div class="tables-grid">
            <!-- TABEL 1: OTOMATIS PER KELOMPOK -->
            <div>
                <h2 class="table-title">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    <span>Rekap Otomatis per Kelompok</span>
                </h2>
                <table class="data-table">
                    <thead>
                        <tr><th>No</th><th>Kelompok</th><th>Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @php $rowNo = 1; @endphp
                        @foreach (($rekapData['by_kelompok'] ?? []) as $kel => $cnt)
                            <tr><td>{{ $rowNo++ }}</td><td><strong>{{ $kel }}</strong></td><td>{{ $cnt }} orang</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="2">Total Personil Terdata</td><td>{{ $rekapData['total'] ?? 0 }} orang</td></tr>
                    </tfoot>
                </table>
            </div>

            <!-- TABEL 2: OTOMATIS PER JABATAN -->
            <div>
                <h2 class="table-title">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Rekap Otomatis per Jabatan</span>
                </h2>
                <table class="data-table">
                    <thead>
                        <tr><th>No</th><th>Jabatan</th><th>Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @php $jNo = 1; @endphp
                        @foreach (($rekapData['by_jabatan'] ?? []) as $jab => $cnt)
                            <tr><td>{{ $jNo++ }}</td><td>{{ $jab }}</td><td>{{ $cnt }} orang</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="2">Total</td><td>{{ $rekapData['total'] ?? 0 }} orang</td></tr>
                    </tfoot>
                </table>
            </div>

            <!-- TABEL 3: GOLONGAN -->
            <div>
                <h2 class="table-title">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    <span>Menurut Golongan / Pangkat</span>
                </h2>
                <table class="data-table">
                    <thead>
                        <tr><th>No</th><th>Pangkat / Golongan</th><th>Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @foreach (($demografi['golongan'] ?? []) as $gIdx => $gItem)
                            <tr><td>{{ $gIdx + 1 }}</td><td>{{ $gItem['label'] ?? '' }}</td><td>{{ $gItem['jumlah'] ?? 0 }} orang</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- TABEL 4: PENDIDIKAN & GENDER -->
            <div>
                <h2 class="table-title">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                    <span>Pendidikan &amp; Komposisi Gender</span>
                </h2>
                <table class="data-table">
                    <thead>
                        <tr><th>Kategori</th><th>Rincian</th><th>Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @foreach (($demografi['pendidikan'] ?? []) as $pItem)
                            <tr><td>Pendidikan</td><td>{{ $pItem['label'] ?? '' }}</td><td>{{ $pItem['jumlah'] ?? 0 }} orang</td></tr>
                        @endforeach
                        @foreach (($demografi['gender'] ?? []) as $genItem)
                            <tr><td>Gender</td><td>{{ $genItem['label'] ?? '' }}</td><td>{{ $genItem['jumlah'] ?? 0 }} orang</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
</div>

<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function() {
    const chartView = document.getElementById('orgChartView');
    const dataView = document.getElementById('orgDataView');
    const tabChartBtn = document.getElementById('tabChartBtn');
    const tabDataBtn = document.getElementById('tabDataBtn');

    function switchOrgView(view) {
        if (!chartView || !dataView || !tabChartBtn || !tabDataBtn) return;
        if (view === 'chart') {
            chartView.style.display = 'block';
            dataView.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            tabChartBtn.classList.add('active');
            tabDataBtn.classList.remove('active');
        } else {
            dataView.scrollIntoView({ behavior: 'smooth', block: 'start' });
            tabDataBtn.classList.add('active');
            tabChartBtn.classList.remove('active');
        }
    }

    document.querySelectorAll('[data-org-view]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            switchOrgView(btn.getAttribute('data-org-view'));
        });
    });

    document.querySelectorAll('.org-accordion-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const card = toggle.closest('.sub-unit-card');
            if (!card) return;
            const isOpen = card.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });
});
</script>


@endsection
