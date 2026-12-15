@extends('layouts.app')

@section('content')
<?php
/**
 * Capaian Kinerja & Sasaran Strategis - Balai K3 Medan
 * Desain Resmi Pemerintahan (Clean, Authoritative, Minimalist Navy)
 * Bebas Data Dummy - Seluruh opsi dan konten dinamis 100% terhubung ke data riil yang dipush dari CMS.
 * Pengurangan icon berlebih: Tipografi resmi, data-first, dan responsif di semua perangkat.
 */

$meta = $bundle['meta'] ?? [];
$activeReport = $report ?? null;
$options = $options ?? [];

$hasMonthly = !empty($options['has_monthly']);
$hasYearly = !empty($options['has_yearly']);
$monthlyYears = $options['monthly_years'] ?? [];
$monthlyMap = $options['monthly_map'] ?? [];
$yearlyYears = $options['yearly_years'] ?? [];
$yearlyMap = $options['yearly_map'] ?? [];

$currentTipe = $activeTipe ?? ($options['default_tipe'] ?? 'bulanan');
$currentTahun = (int)($activeTahun ?? ($options['default_tahun'] ?? 2026));
$currentBulan = (string)($activeBulan ?? ($options['default_bulan'] ?? '01'));

$availableMonthsForCurrentYear = $monthlyMap[$currentTahun] ?? [];

$periodeLabel = $activeReport['periode_label'] ?? ($currentTipe === 'tahunan' ? 'Tahun ' . $currentTahun : 'Periode Laporan');
$badgePeriode = $activeReport['badge_periode'] ?? ($currentTipe === 'tahunan' ? 'Laporan Tahunan' : 'Laporan Bulanan');
$summary = $activeReport['ringkasan_eksekutif'] ?? [];
$kpiList = $activeReport['kpi_utama'] ?? [];
$sasaranList = $activeReport['sasaran_strategis'] ?? [];
$sebaran = $activeReport['sebaran_peserta_webinar'] ?? [];
$tabelKegiatan = $activeReport['tabel_kegiatan'] ?? [];
$companies = $activeReport['perusahaan_mitra'] ?? [];
?>

<style nonce="{{ $cspNonce ?? '' }}">
/* ==========================================================================
   HALAMAN CAPAIAN KINERJA - DATA-FIRST RESMI (MINIMALIS & RESPONTIF)
   ========================================================================== */
.capaian-page-wrap {
    background: var(--color-bg, #f8fafc);
    color: var(--color-text-body, #334155);
    min-height: calc(100vh - 180px);
    padding: 24px 0 70px;
    position: relative;
    overflow: hidden;
}

/* Dekorasi Watermark Logo Kemnaker (Kiri Atas & Kanan Bawah) */
.capaian-decor {
    position: absolute;
    pointer-events: none;
    z-index: 1;
    user-select: none;
    opacity: 0.06;
}

.capaian-decor.decor-top-left {
    top: -50px;
    left: -60px;
    width: 340px;
    max-width: 34vw;
    height: auto;
    transform: rotate(-12deg);
}

.capaian-decor.decor-bottom-right {
    bottom: -60px;
    right: -60px;
    width: 380px;
    max-width: 38vw;
    height: auto;
    transform: rotate(12deg);
}

.capaian-decor-img {
    width: 100%;
    height: auto;
    display: block;
}

.capaian-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
    z-index: 2;
}

/* ==========================================================================
   HEADER SECTION (MINIMALIST)
   ========================================================================== */
.capaian-header {
    text-align: center;
    max-width: 840px;
    margin: 0 auto 26px;
}

.capaian-badge {
    display: inline-block;
    background: rgba(9, 55, 125, 0.06);
    border: 1px solid rgba(9, 55, 125, 0.16);
    color: var(--color-primary, #09377D);
    padding: 5px 14px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 12px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.capaian-title {
    font-size: 32px;
    font-weight: 800;
    color: var(--color-primary, #09377D);
    letter-spacing: -0.015em;
    margin-bottom: 10px;
    line-height: 1.25;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.capaian-subtitle {
    font-size: 15px;
    color: var(--color-text-muted, #475569);
    line-height: 1.6;
    margin: 0 auto;
    max-width: 740px;
}

/* ==========================================================================
   MENU FILTER PERIODE CMS: BULANAN & TAHUNAN (DINAMIS 100% SESUAI DATA)
   ========================================================================== */
.report-period-panel {
    background: #ffffff;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: var(--radius-xl, 14px);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    padding: 18px 22px;
    margin-bottom: 28px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.report-period-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 12px;
}

/* Segmented Control untuk Tipe Laporan */
.report-type-toggle {
    display: inline-flex;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 10px;
    gap: 4px;
}

.report-type-btn {
    border: none;
    background: transparent;
    color: #475569;
    padding: 7px 18px;
    border-radius: 7px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: var(--font-title, 'Montserrat', sans-serif);
    transition: all 0.2s ease;
    user-select: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.report-type-btn.active {
    background: var(--color-primary, #09377D);
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(9, 55, 125, 0.25);
}

.report-type-btn:hover:not(.active) {
    color: var(--color-primary, #09377D);
    background: rgba(9, 55, 125, 0.05);
}

.report-type-btn .count-tag {
    font-size: 11px;
    padding: 1px 6px;
    border-radius: 9999px;
    font-weight: 700;
    background: rgba(0, 0, 0, 0.08);
}

.report-type-btn.active .count-tag {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}

.report-cms-status {
    font-size: 12.5px;
    color: #64748b;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-dot-pulse {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
}

/* Baris Selector Periode */
.report-selectors-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.selector-group {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.selector-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--color-text-muted, #64748b);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.pills-container {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
}

.period-pill {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
    padding: 6px 14px;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.18s ease;
    user-select: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.period-pill:hover {
    border-color: #cbd5e1;
    color: var(--color-primary, #09377D);
    background: #ffffff;
}

.period-pill.active {
    background: var(--color-primary, #09377D);
    color: #ffffff;
    border-color: var(--color-primary, #09377D);
    box-shadow: 0 2px 6px rgba(9, 55, 125, 0.2);
}

/* Active Context Banner Bar */
.report-active-bar {
    background: #f8fafc;
    border: 1px solid #edf2f7;
    border-radius: 8px;
    padding: 9px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 13px;
}

.active-bar-text {
    color: #334155;
}

.active-bar-text strong {
    color: var(--color-primary, #09377D);
}

.active-bar-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #64748b;
    font-size: 12px;
}

/* ==========================================================================
   KPI HIGHLIGHT CARDS (MURNI TIPOGRAFI, BEBAS ICON)
   ========================================================================== */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 26px;
}

.kpi-card {
    background: #ffffff;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 12px;
    padding: 22px 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    display: flex;
    flex-direction: column;
    position: relative;
    border-top: 3px solid var(--color-primary, #09377D);
}

.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(9, 55, 125, 0.07);
    border-color: #cbd5e1;
}

.kpi-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--color-text-muted, #64748b);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
}

.kpi-value {
    font-size: 26px;
    font-weight: 800;
    color: var(--color-primary, #09377D);
    line-height: 1.15;
    margin-bottom: 6px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
    letter-spacing: -0.02em;
}

.kpi-desc {
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.45;
    margin-top: auto;
}

/* ==========================================================================
   CONTENT BOX (BOX TITLES BEBAS DARI ICON)
   ========================================================================== */
.content-box {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid var(--color-border, #e2e8f0);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    padding: 26px 28px;
    margin-bottom: 26px;
}

.box-title-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--color-border, #e2e8f0);
}

.box-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin: 0;
    line-height: 1.3;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.box-tag {
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 9999px;
    background: #f8fafc;
    color: #475569;
    border: 1px solid #e2e8f0;
}

/* ==========================================================================
   TARGET VS REALISASI SASARAN STRATEGIS
   ========================================================================== */
.targets-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.target-item {
    background: #f8fafc;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 10px;
    padding: 16px 18px;
    transition: all 0.2s ease;
}

.target-item:hover {
    border-color: #cbd5e1;
    background: #ffffff;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}

.target-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 8px;
}

.target-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin-bottom: 2px;
}

.target-indicator {
    font-size: 13px;
    color: var(--color-text-body, #334155);
    font-weight: 500;
}

.target-badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    display: inline-block;
    background: rgba(9, 55, 125, 0.06);
    color: var(--color-primary, #09377D);
    border: 1px solid rgba(9, 55, 125, 0.16);
}

.target-badge.badge-success {
    background: rgba(16, 185, 129, 0.08);
    color: #065f46;
    border-color: rgba(16, 185, 129, 0.25);
}

.target-badge.badge-running {
    background: rgba(9, 55, 125, 0.06);
    color: var(--color-primary, #09377D);
    border-color: rgba(9, 55, 125, 0.16);
}

.target-badge.badge-scheduled {
    background: #f1f5f9;
    color: #64748b;
    border-color: #e2e8f0;
}

.progress-wrap {
    margin: 8px 0 6px;
}

.progress-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12.5px;
    margin-bottom: 5px;
    font-weight: 600;
}

.progress-target-text {
    color: #64748b;
}

.progress-realisasi-text {
    color: var(--color-primary, #09377D);
}

.progress-bar-bg {
    width: 100%;
    height: 7px;
    background: #e2e8f0;
    border-radius: 9999px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    border-radius: 9999px;
    background: var(--color-primary, #09377D);
    transition: width 0.6s ease;
}

.target-keterangan {
    font-size: 12.5px;
    line-height: 1.45;
    color: #64748b;
    padding-top: 6px;
    border-top: 1px dashed #e2e8f0;
    margin-top: 6px;
}

/* ==========================================================================
   SEBARAN PESERTA WEBINAR
   ========================================================================== */
.analytics-panel {
    display: grid;
    grid-template-columns: 310px 1fr;
    gap: 32px;
    align-items: center;
}

.chart-doughnut-wrap {
    position: relative;
    width: 100%;
    height: 240px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chart-center-metric {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    pointer-events: none;
}

.center-num {
    font-size: 28px;
    font-weight: 800;
    color: var(--color-primary, #09377D);
    line-height: 1;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.center-lbl {
    font-size: 11px;
    color: #64748b;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 3px;
}

.category-breakdown-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.category-row {
    background: #f8fafc;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 8px;
    padding: 10px 14px;
}

.cat-row-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
    margin-bottom: 6px;
}

.cat-label-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: var(--color-primary, #09377D);
}

.cat-dot {
    width: 9px;
    height: 9px;
    border-radius: 2px;
    flex-shrink: 0;
}

.cat-stat-nums {
    font-size: 12.5px;
    color: #475569;
}

.cat-stat-nums strong {
    color: var(--color-primary, #09377D);
}

.cat-progress-bg {
    width: 100%;
    height: 5px;
    background: #e2e8f0;
    border-radius: 9999px;
    overflow: hidden;
}

.cat-progress-bar {
    height: 100%;
    border-radius: 9999px;
}

/* ==========================================================================
   PERUSAHAAN TERLAYANI
   ========================================================================== */
.companies-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}

.company-card {
    background: #ffffff;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: flex;
    flex-direction: column;
}

.company-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(9, 55, 125, 0.06);
    border-color: #cbd5e1;
}

.company-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.company-logo-frame {
    width: 48px;
    height: 48px;
    background: #f8fafc;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 5px;
    flex-shrink: 0;
    overflow: hidden;
}

.company-logo-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    filter: grayscale(100%) opacity(0.75);
    transition: filter 0.2s ease, transform 0.2s ease;
}

.company-card:hover .company-logo-img {
    filter: grayscale(0%) opacity(1);
    transform: scale(1.04);
}

.company-logo-fallback-web {
    border-radius: 5px;
}

.company-avatar-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 800;
    color: #64748b;
    background: #f1f5f9;
    border-radius: 6px;
}

.company-title-info {
    flex: 1;
    min-width: 0;
}

.company-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin-bottom: 2px;
    line-height: 1.3;
}

.company-bidang {
    font-size: 12.5px;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.company-badges {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.comp-badge-service {
    background: #f1f5f9;
    color: var(--color-primary, #09377D);
    border: 1px solid #e2e8f0;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11.5px;
    font-weight: 600;
}

.comp-badge-status {
    background: rgba(9, 55, 125, 0.06);
    color: var(--color-primary, #09377D);
    border: 1px solid rgba(9, 55, 125, 0.15);
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11.5px;
    font-weight: 600;
}

.company-details-table {
    margin-top: auto;
    font-size: 12.5px;
    display: flex;
    flex-direction: column;
    gap: 5px;
    background: #f8fafc;
    padding: 8px 10px;
    border-radius: 6px;
    border: 1px solid #edf2f7;
}

.comp-detail-row {
    display: flex;
    align-items: center;
    gap: 8px;
}

.comp-detail-row .label {
    width: 65px;
    flex-shrink: 0;
    color: #64748b;
    font-weight: 500;
}

.comp-detail-row .val {
    color: #334155;
    font-weight: 600;
    flex: 1;
}

/* ==========================================================================
   EMPTY STATE (KETIKA PERIODE BELUM ADA DATA DARI CMS)
   ========================================================================== */
.empty-report-card {
    background: #ffffff;
    border: 1px dashed var(--color-border, #cbd5e1);
    border-radius: 14px;
    padding: 48px 24px;
    text-align: center;
    margin-bottom: 30px;
}

.empty-report-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin: 0 0 8px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.empty-report-card p {
    font-size: 14px;
    color: #64748b;
    max-width: 540px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ==========================================================================
   RESPONSIVE
   ========================================================================== */
@media (max-width: 992px) {
    .analytics-panel {
        grid-template-columns: 1fr;
    }
    .kpi-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .companies-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 640px) {
    .capaian-title {
        font-size: 24px;
    }
    .kpi-grid {
        grid-template-columns: 1fr;
    }
    .content-box {
        padding: 20px 16px;
    }
    .report-period-panel {
        padding: 16px 14px;
    }
    .target-header {
        flex-direction: column;
    }
    .report-type-toggle {
        width: 100%;
    }
    .report-type-btn {
        flex: 1;
        text-align: center;
        padding: 8px 10px;
        font-size: 13px;
    }
}

/* ==========================================================================
   FORMAT TABEL LAPORAN FORMAL (PRATINJAU & CETAK A4)
   ========================================================================== */
.formal-report-wrapper {
    display: none;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 36px 40px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    margin-bottom: 30px;
}

.formal-report-wrapper.is-visible {
    display: block;
}

.formal-report-sheet {
    width: 100%;
    color: #0f172a;
    font-family: 'Times New Roman', Times, Georgia, serif;
    font-size: 10.5pt;
    line-height: 1.4;
}

.print-page-shell {
    width: 100%;
    border-collapse: collapse;
    border: none;
}

.print-page-margin-head,
.print-page-margin-foot {
    display: none;
}

.print-margin-cell {
    padding: 0;
    border: none;
}

.print-shell-content {
    padding: 0;
    border: none;
    vertical-align: top;
}

.formal-kop {
    display: grid;
    grid-template-columns: 76px 1fr 76px;
    align-items: center;
    gap: 14px;
    padding-bottom: 10px;
    border-bottom: 4px double #09377D;
    margin-bottom: 14px;
    font-family: 'Times New Roman', Times, Georgia, serif;
}

.formal-kop-logo {
    width: 76px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.formal-kop-logo-img {
    width: 70px;
    height: auto;
    display: block;
    object-fit: contain;
}

.formal-kop-spacer {
    width: 76px;
}

.formal-kop-text {
    text-align: center;
    color: #0f172a;
    line-height: 1.25;
}

.formal-kop-ministry {
    font-size: 11.5pt;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.formal-kop-dg {
    font-size: 14pt;
    font-weight: 700;
    letter-spacing: 0.025em;
    text-transform: uppercase;
    margin-top: 1px;
}

.formal-kop-unit {
    font-size: 11.5pt;
    font-weight: 700;
    letter-spacing: 0.02em;
    text-transform: uppercase;
    margin-top: 2px;
}

.formal-kop-addr {
    margin-top: 5px;
    font-family: 'Times New Roman', Times, Georgia, serif;
    font-size: 9.5pt;
    color: #1e293b;
    line-height: 1.35;
}

.formal-kop-web {
    color: #0f172a;
    text-decoration: none;
    font-weight: 600;
}

.formal-report-header {
    text-align: center;
    margin-bottom: 12px;
}

.formal-report-title {
    font-family: 'Times New Roman', Times, Georgia, serif;
    font-size: 13pt;
    font-weight: 700;
    color: #09377D;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin: 0 0 2px;
}

.formal-org-name {
    font-size: 11pt;
    font-weight: 700;
    color: #0f172a;
    text-transform: uppercase;
    letter-spacing: 0.02em;
    margin: 0 0 6px;
}

.formal-filter-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    font-size: 10pt;
    color: #1e293b;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-left: 3px solid #09377D;
    padding: 6px 10px;
    margin-bottom: 12px;
}

.formal-table-scroll {
    width: 100%;
    overflow-x: auto;
}

.formal-report-table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Times New Roman', Times, Georgia, serif;
    font-size: 10pt;
    color: #1e293b;
    border: 1px solid #09377D;
    background: #ffffff;
}

.formal-report-table th {
    background-color: #09377D;
    color: #ffffff;
    font-weight: 700;
    text-align: center;
    padding: 7px 10px;
    border: 1px solid #062352;
    vertical-align: middle;
}

.formal-report-table td {
    padding: 5.5px 9px;
    border: 1px solid #cbd5e1;
    vertical-align: top;
    line-height: 1.35;
}

.formal-report-table td.formal-no {
    text-align: center;
    font-weight: 600;
    color: #334155;
    width: 36px;
}

.formal-report-table tr.formal-section-row td {
    background-color: #e6ecf5;
    color: #09377D;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.02em;
    padding: 6.5px 10px;
    text-align: left;
    border: 1px solid #cbd5e1;
}

.formal-report-table tr.formal-item-row td {
    background-color: #ffffff;
}

.formal-item-sub {
    display: block;
    font-size: 8.8pt;
    color: #475569;
    margin-top: 2px;
}

.formal-report-table td.formal-num {
    text-align: right;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.formal-report-table tr.formal-spacer-row td {
    height: 7px;
    padding: 0;
    background-color: #ffffff;
    border-left: 1px solid #cbd5e1;
    border-right: 1px solid #cbd5e1;
    border-top: 1px solid #cbd5e1;
    border-bottom: 1px solid #cbd5e1;
}

.formal-report-table tr.formal-total-row td {
    background-color: #09377D;
    color: #ffffff;
    font-weight: 700;
    padding: 6.5px 10px;
    border: 1px solid #062352;
}

.formal-report-table td.formal-total-label {
    text-align: center;
}

.formal-report-footer {
    margin-top: 18px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    font-family: 'Times New Roman', Times, Georgia, serif;
    font-size: 10pt;
    color: #1e293b;
    break-inside: avoid;
    page-break-inside: avoid;
}

.formal-report-source {
    font-size: 9.2pt;
    font-style: italic;
    color: #475569;
    max-width: 52%;
    line-height: 1.4;
}

.formal-signature-box {
    text-align: center;
    width: 240px;
    line-height: 1.4;
}

.formal-signature-line {
    margin-top: 54px;
    border-top: 1px solid #0f172a;
    margin-bottom: 4px;
}

/* ==========================================================================
   TOOLBAR ACTION ICONS & DROPDOWN EKSPOR MINIMALIS
   ========================================================================== */
.period-pill .pill-icon {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
    stroke: currentColor;
}

.export-dropdown-wrap {
    position: relative;
    display: inline-flex;
}

.export-dropdown-chevron {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
    transition: transform 0.18s ease;
}

.export-dropdown-wrap.is-open .export-dropdown-chevron {
    transform: rotate(180deg);
}

.export-dropdown-wrap.is-open #btnExportDropdown {
    border-color: var(--color-primary, #09377D);
    color: var(--color-primary, #09377D);
    background: #ffffff;
}

.export-dropdown-menu {
    position: absolute;
    top: calc(100% + 6px);
    right: 0;
    min-width: 186px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    box-shadow: 0 10px 24px rgba(9, 55, 125, 0.12);
    padding: 5px;
    display: none;
    flex-direction: column;
    gap: 2px;
    z-index: 40;
}

.export-dropdown-wrap.is-open .export-dropdown-menu {
    display: flex;
}

.export-dropdown-item {
    display: flex;
    align-items: center;
    gap: 9px;
    width: 100%;
    padding: 8px 10px;
    border: none;
    border-radius: 6px;
    background: transparent;
    color: #1e293b;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}

.export-dropdown-item:hover,
.export-dropdown-item:focus-visible {
    background: #eef3fa;
    color: var(--color-primary, #09377D);
    outline: none;
}

.export-dropdown-item .pill-icon {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
    color: var(--color-primary, #09377D);
}

.export-dropdown-ext {
    margin-left: auto;
    font-size: 10.5px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
}

@media (max-width: 768px) {
    .formal-report-wrapper {
        padding: 20px 16px;
    }
    .formal-kop {
        grid-template-columns: 48px 1fr;
        gap: 10px;
    }
    .formal-kop-logo {
        width: 48px;
    }
    .formal-kop-logo-img {
        width: 46px;
    }
    .formal-kop-spacer {
        display: none;
    }
    .formal-kop-ministry {
        font-size: 11px;
    }
    .formal-kop-dg {
        font-size: 13.5px;
    }
    .formal-kop-unit {
        font-size: 11px;
    }
    .formal-kop-addr {
        font-size: 9.5px;
    }
    .formal-report-footer {
        flex-direction: column;
        align-items: flex-start;
    }
    .formal-report-source {
        max-width: 100%;
    }
    .formal-signature-box {
        align-self: flex-end;
    }
}

@media print {
    @page {
        size: A4 portrait;
        margin: 0;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    body {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    #navbar,
    .navbar,
    .mobile-drawer,
    .drawer-backdrop,
    .ig-welcome-overlay,
    .site-footer,
    footer,
    #wa-float,
    #scrollTop,
    .capaian-decor,
    .capaian-header,
    .report-period-panel,
    #reportContentWrap {
        display: none !important;
        visibility: hidden !important;
    }

    .capaian-page-wrap,
    .capaian-container {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
        min-height: auto !important;
    }

    #formalReportWrapper {
        display: block !important;
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        padding: 0 15mm !important;
        margin: 0 !important;
        overflow: visible !important;
    }

    .print-page-margin-head {
        display: table-header-group !important;
    }

    .print-page-margin-foot {
        display: table-footer-group !important;
    }

    .print-margin-cell {
        height: 14mm !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
    }

    .formal-report-sheet {
        min-width: 0;
        width: 100%;
    }

    .formal-report-table {
        font-size: 9.5pt;
    }

    .formal-section-tbody,
    tr.formal-section-row,
    tr.formal-total-row,
    tr.formal-item-row {
        break-inside: avoid;
        page-break-inside: avoid;
    }
}
</style>

<div class="capaian-page-wrap">

    <!-- Dekorasi Watermark Logo Kemnaker (Kiri Atas & Kanan Bawah) -->
    <div class="capaian-decor decor-top-left" aria-hidden="true">
        <img src="{{ asset('assets/logokemnaker_blue.png') }}" alt="" class="capaian-decor-img">
    </div>
    <div class="capaian-decor decor-bottom-right" aria-hidden="true">
        <img src="{{ asset('assets/logokemnaker_blue.png') }}" alt="" class="capaian-decor-img">
    </div>

    <div class="capaian-container">

        <!-- HEADER SECTION -->
        <header class="capaian-header">
            <h1 class="capaian-title" id="capaianTitleText">{{ $meta['title'] ?? 'Sasaran Strategis & Capaian Kinerja Balai K3 Medan' }}</h1>
            <p class="capaian-subtitle" id="capaianDescText">
                {{ $summary['deskripsi'] ?? 'Pelaksanaan kegiatan keselamatan dan kesehatan kerja serta realisasi pengujian lingkungan kerja Balai K3 Medan.' }}
            </p>
        </header>

        <!-- ==================================================================
             MENU FILTER PERIODE CMS: MONTHLY REPORT & YEARLY REPORT
             (OTOMATIS BERIKUT DATA YANG ADA / DIPUSH DARI CMS)
             ================================================================== -->
        <section class="report-period-panel" aria-label="Menu Periode Laporan Kinerja">
            
            <!-- Baris Atas: Toggle Tipe Laporan (Bulanan vs Tahunan) -->
            <div class="report-period-top">
                <div class="report-type-toggle" role="tablist">
                    <button type="button" 
                            class="report-type-btn {{ $currentTipe === 'bulanan' ? 'active' : '' }}" 
                            data-type="bulanan" 
                            id="btnTypeBulanan"
                            role="tab"
                            aria-selected="{{ $currentTipe === 'bulanan' ? 'true' : 'false' }}">
                        <span>Laporan Bulanan</span>
                        @if ($options['monthly_count'] ?? 0)
                            <span class="count-tag">{{ $options['monthly_count'] }}</span>
                        @endif
                    </button>
                    <button type="button" 
                            class="report-type-btn {{ $currentTipe === 'tahunan' ? 'active' : '' }}" 
                            data-type="tahunan" 
                            id="btnTypeTahunan"
                            role="tab"
                            aria-selected="{{ $currentTipe === 'tahunan' ? 'true' : 'false' }}">
                        <span>Laporan Tahunan</span>
                        @if ($options['yearly_count'] ?? 0)
                            <span class="count-tag">{{ $options['yearly_count'] }}</span>
                        @endif
                    </button>
                </div>

                <div class="report-cms-status" style="gap:8px;flex-wrap:wrap;">
                    <button type="button" id="btnToggleFormalView" class="period-pill" aria-pressed="false" title="Pratinjau format tabel formal">
                        <svg class="pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                            <line x1="9" y1="10" x2="9" y2="20"/>
                        </svg>
                        <span class="btn-pill-label">Tabel Formal</span>
                    </button>

                    <div class="export-dropdown-wrap" id="exportDropdownWrap">
                        <button type="button" id="btnExportDropdown" class="period-pill" aria-haspopup="true" aria-expanded="false" aria-controls="exportDropdownMenu" title="Pilih format unduhan laporan">
                            <svg class="pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span>Ekspor</span>
                            <svg class="export-dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                        <div class="export-dropdown-menu" id="exportDropdownMenu" role="menu" aria-labelledby="btnExportDropdown">
                            <button type="button" id="btnExportCapaianExcel" class="export-dropdown-item" role="menuitem" title="Unduh laporan dalam format tabel formal Excel (.xls)">
                                <svg class="pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                    <line x1="8" y1="13" x2="16" y2="13"/>
                                    <line x1="8" y1="17" x2="16" y2="17"/>
                                    <line x1="12" y1="11" x2="12" y2="19"/>
                                </svg>
                                <span>Excel</span>
                                <span class="export-dropdown-ext">.xls</span>
                            </button>
                            <button type="button" id="btnExportCapaianCsv" class="export-dropdown-item" role="menuitem" title="Unduh data laporan aktif sebagai CSV (.csv)">
                                <svg class="pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                    <line x1="16" y1="13" x2="8" y2="13"/>
                                    <line x1="16" y1="17" x2="8" y2="17"/>
                                </svg>
                                <span>CSV</span>
                                <span class="export-dropdown-ext">.csv</span>
                            </button>
                        </div>
                    </div>

                    <button type="button" id="btnPrintCapaian" class="period-pill" title="Cetak laporan format tabel formal">
                        <svg class="pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 6 2 18 2 18 9"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <rect x="6" y="14" width="12" height="8"/>
                        </svg>
                        <span>Cetak Laporan</span>
                    </button>
                </div>
            </div>

            <!-- Baris Selector: Tahun & Bulan (Opsi Dinamis Berdasarkan Data Riil) -->
            <div class="report-selectors-row" id="reportSelectorsRow">
                
                <!-- Selector Tahun (Muncul jika ada tahun yang tersedia) -->
                <div class="selector-group" id="yearSelectorGroup">
                    <span class="selector-label">Tahun:</span>
                    <div class="pills-container" id="yearPillsWrap">
                        @php
                            $activeYearsList = ($currentTipe === 'tahunan') ? $yearlyYears : $monthlyYears;
                        @endphp
                        @if (!empty($activeYearsList))
                            @foreach ($activeYearsList as $thn)
                                <button type="button" 
                                        class="period-pill {{ $currentTahun === (int)$thn ? 'active' : '' }}" 
                                        data-year="{{ $thn }}">
                                    {{ $thn }}
                                </button>
                            @endforeach
                        @else
                            <span style="font-size: 12.5px; color: #94a3b8; font-style: italic;">Belum ada data tahun</span>
                        @endif
                    </div>
                </div>

                <!-- Selector Bulan (Hanya muncul pada mode Laporan Bulanan dan hanya untuk bulan yang ada datanya) -->
                <div class="selector-group" id="monthSelectorGroup" style="{{ $currentTipe === 'tahunan' ? 'display: none;' : '' }}">
                    <span class="selector-label">Bulan:</span>
                    <div class="pills-container" id="monthPillsWrap">
                        @if (!empty($availableMonthsForCurrentYear))
                            @foreach ($availableMonthsForCurrentYear as $bId => $bData)
                                <button type="button" 
                                        class="period-pill {{ $currentBulan === (string)$bId ? 'active' : '' }}" 
                                        data-month="{{ $bId }}">
                                    {{ $bData['nama'] }}
                                </button>
                            @endforeach
                        @else
                            <span style="font-size: 12.5px; color: #94a3b8; font-style: italic;">Belum ada data bulan</span>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Active Context Banner Bar -->
            <div class="report-active-bar">
                <div class="active-bar-text">
                    Menampilkan: <strong id="activePeriodLabel">{{ $periodeLabel }}</strong> &mdash; 
                    <span id="activeBadgeLabel" style="color: #64748b;">{{ $badgePeriode }}</span>
                </div>
                <div class="active-bar-meta">
                    <span>Regulasi: <strong>{{ $meta['regulasi'] ?? 'Permenaker No. 1/2022' }}</strong></span>
                    <span>&bull;</span>
                    <span>Status: <strong>Data Terverifikasi</strong></span>
                </div>
            </div>

        </section>

        <!-- KONTENER TABEL LAPORAN FORMAL (UNTUK PRATINJAU & CETAK A4) -->
        <div class="formal-report-wrapper" id="formalReportWrapper" aria-label="Format Tabel Laporan Formal">
            <div class="formal-report-sheet" id="formalReportSheet">
                <table class="print-page-shell">
                    <thead class="print-page-margin-head" aria-hidden="true">
                        <tr><td class="print-margin-cell"></td></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="print-shell-content">
                                <div class="formal-kop" id="formalKopHeader">
                                    <div class="formal-kop-logo">
                                        <img src="{{ asset('assets/logokemnaker_blue.png') }}"
                                             id="formalKopLogoImg"
                                             alt="Logo Kementerian Ketenagakerjaan RI"
                                             class="formal-kop-logo-img"
                                             width="70"
                                             height="70"
                                             loading="eager"
                                             decoding="sync">
                                    </div>
                                    <div class="formal-kop-text">
                                        <div class="formal-kop-ministry">KEMENTERIAN KETENAGAKERJAAN RI</div>
                                        <div class="formal-kop-dg">DIREKTORAT JENDERAL</div>
                                        <div class="formal-kop-unit">
                                            PEMBINAAN PENGAWASAN KETENAGAKERJAAN DAN<br>
                                            KESELAMATAN DAN KESEHATAN KERJA
                                        </div>
                                        <div class="formal-kop-addr">
                                            Jalan Jenderal Gatot Subroto Kav. 51, Daerah Khusus Ibukota Jakarta 12950, Telp. 5255733, Ext. 604, 257<br>
                                            Telp. 021 5275240, 5260955, Fax. 5279365, 5213571<br>
                                            Website: <span class="formal-kop-web">kemnaker.go.id</span>
                                        </div>
                                    </div>
                                    <div class="formal-kop-spacer" aria-hidden="true"></div>
                                </div>
                                <div id="formalReportBody"></div>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="print-page-margin-foot" aria-hidden="true">
                        <tr><td class="print-margin-cell"></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- KONTENER KONTEN LAPORAN (ATAU EMPTY STATE JIKA BELUM ADA DATA) -->
        <div id="reportContentWrap">
            @if ($activeReport)
                <!-- ==================================================================
                     KPI HIGHLIGHT CARDS (MURNI TIPOGRAFI, BEBAS ICON)
                     ================================================================== -->
                <section class="kpi-grid" id="kpiGridContainer" aria-label="Ringkasan Indikator Kinerja Utama">
                    @foreach ($kpiList as $item)
                        <div class="kpi-card" data-kpi-id="{{ $item['id'] ?? '' }}">
                            <div class="kpi-label">{{ $item['label'] ?? '' }}</div>
                            <div class="kpi-value">{{ $item['format'] ?? number_format($item['nilai'] ?? 0) }}</div>
                            <div class="kpi-desc">{{ $item['keterangan'] ?? '' }}</div>
                        </div>
                    @endforeach
                </section>

                <!-- ==================================================================
                     SECTION 1: SASARAN STRATEGIS & TARGET VS REALISASI
                     ================================================================== -->
                @if (!empty($sasaranList))
                <section class="content-box">
                    <div class="box-title-wrap">
                        <h2 class="box-title">
                            Sasaran Strategis &amp; Target vs Realisasi
                        </h2>
                        <span class="box-tag" id="sasaranBoxTag">Perjanjian Kinerja Resmi {{ $currentTahun }}</span>
                    </div>

                    <div class="targets-list" id="targetsListContainer">
                        @foreach ($sasaranList as $sas)
                            @php
                                $targetVal = $sas['target'] ?? 0;
                                $realVal = $sas['realisasi'] ?? 0;
                                $persen = $sas['persen'] ?? 0;
                                $barWidth = min(100, max(0, $persen));
                                $badgeClass = ($persen >= 100) ? 'badge-success' : (($persen > 0) ? 'badge-running' : 'badge-scheduled');
                                $badgeText = ($persen >= 100) ? number_format($persen, 1) . '% (Tercapai)' : (($persen > 0) ? number_format($persen, 2) . '% (Berjalan)' : 'Terjadwal TW-II');
                            @endphp
                            <article class="target-item">
                                <div class="target-header">
                                    <div>
                                        <div class="target-title">{{ $sas['sasaran'] ?? '' }}</div>
                                        <div class="target-indicator">
                                            <strong>Indikator:</strong> {{ $sas['indikator'] ?? '' }}
                                        </div>
                                    </div>
                                    <span class="target-badge {{ $badgeClass }}">{{ $badgeText }}</span>
                                </div>

                                <div class="progress-wrap">
                                    <div class="progress-meta">
                                        <span class="progress-target-text">
                                            Target: <strong>{{ number_format($targetVal) }} {{ $sas['satuan'] ?? '' }}</strong>
                                        </span>
                                        <span class="progress-realisasi-text">
                                            Realisasi: <strong>{{ number_format($realVal) }} {{ $sas['satuan'] ?? '' }}</strong>
                                        </span>
                                    </div>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill" style="width: {{ $barWidth }}%;"></div>
                                    </div>
                                </div>

                                <div class="target-keterangan">
                                    {{ $sas['keterangan'] ?? '' }}
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- ==================================================================
                     SECTION 2: REKAPITULASI & SEBARAN KEGIATAN / PESERTA
                     ================================================================== -->
                @php
                    $sebaranSatuan = $sebaran['satuan'] ?? 'Peserta';
                    $sebaranUnitText = ($sebaranSatuan === 'Peserta') ? 'Orang' : $sebaranSatuan;
                    $hasPesertaCol = !empty($sebaran['kategori']) && collect($sebaran['kategori'])->contains(fn($k) => isset($k['peserta']));
                @endphp
                <section class="content-box">
                    <div class="box-title-wrap">
                        <h2 class="box-title" id="sebaranTitle">
                            {{ $sebaran['judul'] ?? 'Jumlah Kegiatan Terlaksana' }}
                        </h2>
                        <span class="box-tag" id="sebaranTotalTag">Total: {{ number_format($sebaran['total'] ?? 0) }} {{ $sebaranSatuan }}</span>
                    </div>

                    <div class="analytics-panel">
                        <!-- Kolom Kiri: Doughnut Chart dengan Metric Angka di Tengah -->
                        <div class="chart-doughnut-wrap">
                            <canvas id="chartSebaranPeserta"></canvas>
                            <div class="chart-center-metric">
                                <div class="center-num" id="chartCenterNum">{{ number_format($sebaran['total'] ?? 0) }}</div>
                                <div class="center-lbl">{{ $sebaranSatuan }}</div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Rincian Lengkap Kategori dengan Bar Proporsional -->
                        <div class="category-breakdown-list" id="categoryBreakdownContainer">
                            @if (!empty($sebaran['kategori']))
                                @foreach ($sebaran['kategori'] as $kat)
                                    @php
                                        $barW = min(100, max(0, $kat['persen'] ?? 0));
                                        $rawColor = (string) ($kat['warna'] ?? '#09377D');
                                        $color = preg_match('/^#[0-9a-fA-F]{3,8}$/', $rawColor) ? $rawColor : '#09377D';
                                    @endphp
                                    <div class="category-row">
                                        <div class="cat-row-top">
                                            <div class="cat-label-wrap">
                                                <span class="cat-dot" style="background: {{ $color }};"></span>
                                                <span>{{ $kat['label'] ?? '' }}</span>
                                            </div>
                                            <div class="cat-stat-nums">
                                                <strong>{{ number_format($kat['jumlah'] ?? 0) }}</strong> {{ $sebaranUnitText }}
                                                @if (isset($kat['peserta']))
                                                    &middot; {{ number_format($kat['peserta'], 0, ',', '.') }} Peserta
                                                @endif
                                                ({{ number_format($kat['persen'] ?? 0, 1) }}%)
                                            </div>
                                        </div>
                                        <div class="cat-progress-bg">
                                            <div class="cat-progress-bar" style="width: {{ $barW }}%; background: {{ $color }};"></div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    @if (!empty($sebaran['kategori']))
                        <div style="margin-top:20px;overflow-x:auto;">
                            <table style="width:100%;border-collapse:collapse;font-size:13px;" aria-label="Tabel rekapitulasi capaian kegiatan">
                                <thead>
                                    <tr style="background:#f1f5f9;color:#09377D;text-align:left;">
                                        <th style="padding:9px 12px;border:1px solid #e2e8f0;">Program / Kategori</th>
                                        <th style="padding:9px 12px;border:1px solid #e2e8f0;text-align:right;">Jumlah ({{ $sebaranUnitText }})</th>
                                        @if ($hasPesertaCol)
                                            <th style="padding:9px 12px;border:1px solid #e2e8f0;text-align:right;">Jumlah Peserta</th>
                                        @endif
                                        <th style="padding:9px 12px;border:1px solid #e2e8f0;text-align:right;">Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sebaran['kategori'] as $kat)
                                        <tr>
                                            <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $kat['label'] ?? '' }}</td>
                                            <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:right;">{{ number_format($kat['jumlah'] ?? 0, 0, ',', '.') }}</td>
                                            @if ($hasPesertaCol)
                                                <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:right;">{{ number_format($kat['peserta'] ?? 0, 0, ',', '.') }}</td>
                                            @endif
                                            <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:right;">{{ number_format($kat['persen'] ?? 0, 1) }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <!-- ==================================================================
                     SECTION 2B: TABEL RINCIAN KEGIATAN TERLAKSANA
                     ================================================================== -->
                @if (!empty($tabelKegiatan))
                    @php
                        $namaBulanId = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
                    @endphp
                    @foreach ($tabelKegiatan as $tblIdx => $tbl)
                        @php
                            $rowMonths = $tbl['row_months'] ?? [];
                            $uniqueMonths = collect($rowMonths)->map(fn($m) => (int)$m)->filter(fn($m) => $m >= 1 && $m <= 12)->unique()->sort()->values()->all();
                            $pesertaColIdx = isset($tbl['peserta_col_index']) && is_numeric($tbl['peserta_col_index']) ? (int)$tbl['peserta_col_index'] : -1;
                        @endphp
                        <section class="content-box activity-table-card"
                                 data-total-kegiatan="{{ (int)($tbl['total_kegiatan'] ?? 0) }}"
                                 data-total-peserta="{{ (int)($tbl['total_peserta'] ?? 0) }}"
                                 data-peserta-col="{{ $pesertaColIdx }}">
                            <div class="box-title-wrap">
                                <div>
                                    <h2 class="box-title">{{ $tbl['judul'] ?? 'Rincian Kegiatan' }}</h2>
                                    @if (!empty($tbl['catatan']))
                                        <p style="margin:4px 0 0;font-size:13px;color:#64748b;">{{ $tbl['catatan'] }}</p>
                                    @endif
                                </div>
                                <span class="box-tag activity-box-tag">
                                    {{ number_format($tbl['total_kegiatan'] ?? 0, 0, ',', '.') }} Kegiatan &middot; {{ number_format($tbl['total_peserta'] ?? 0, 0, ',', '.') }} Peserta
                                </span>
                            </div>

                            @if (count($uniqueMonths) > 1)
                                <div class="activity-month-filter" style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;margin-bottom:14px;">
                                    <span class="selector-label" style="margin-right:4px;">Filter Bulan:</span>
                                    <button type="button" class="period-pill activity-month-pill active" data-month="all">Semua Bulan</button>
                                    @foreach ($uniqueMonths as $mNum)
                                        <button type="button" class="period-pill activity-month-pill" data-month="{{ $mNum }}">{{ $namaBulanId[$mNum] ?? ('Bulan ' . $mNum) }}</button>
                                    @endforeach
                                </div>
                            @endif

                            @if (!empty($tbl['rows']))
                                <div style="overflow-x:auto;">
                                    <table style="width:100%;border-collapse:collapse;font-size:13px;" aria-label="{{ $tbl['judul'] ?? 'Tabel Kegiatan' }}">
                                        <thead>
                                            <tr style="background:#f1f5f9;color:#09377D;text-align:left;">
                                                <th style="padding:9px 12px;border:1px solid #e2e8f0;width:44px;text-align:center;">No</th>
                                                @foreach (($tbl['kolom'] ?? []) as $colName)
                                                    <th style="padding:9px 12px;border:1px solid #e2e8f0;">{{ $colName }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tbl['rows'] as $rIdx => $row)
                                                @php
                                                    $rMonth = isset($rowMonths[$rIdx]) ? (int)$rowMonths[$rIdx] : 0;
                                                @endphp
                                                <tr data-month="{{ $rMonth }}">
                                                    <td class="activity-row-no" style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#64748b;">{{ $rIdx + 1 }}</td>
                                                    @foreach ($row as $cIdx => $cell)
                                                        <td data-col="{{ $cIdx }}" style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $cell }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </section>
                    @endforeach
                @endif

                <!-- ==================================================================
                     SECTION 3: PERUSAHAAN MITRA TERLAYANI (SAMPEL REPRESENTATIF)
                     ================================================================== -->
                @if (!empty($companies))
                <section class="content-box">
                    <div class="box-title-wrap">
                        <h2 class="box-title">
                            Perusahaan &amp; Instansi Mitra (Sampel Representatif)
                        </h2>
                        <span class="box-tag" id="companiesTotalTag">Sampel: {{ count($companies) }} Perusahaan/Instansi</span>
                    </div>

                    <div class="companies-grid" id="companiesGridContainer">
                        @php
                            $defaultWebLogo = asset('assets/image_not_found.jpg');
                        @endphp
                        @foreach ($companies as $comp)
                            @php
                                $logoUrl = $comp['resolved_logo'] ?? '';
                                $domain = $comp['domain'] ?? '';
                                $initials = $comp['initials'] ?? 'K3';
                            @endphp
                            <article class="company-card">
                                <div class="company-header">
                                    <div class="company-logo-frame" title="{{ $comp['nama'] ?? '' }}">
                                        <img src="{{ !empty($logoUrl) ? $logoUrl : $defaultWebLogo }}" 
                                             alt="Logo {{ $comp['singkatan'] ?? $comp['nama'] }}" 
                                             class="company-logo-img{{ empty($logoUrl) ? ' company-logo-fallback-web' : '' }}"
                                             loading="lazy"
                                             decoding="async"
                                             @if (!empty($logoUrl))
                                                 data-domain="{{ $domain }}"
                                             @else
                                                 data-logo-fallback-done="1"
                                             @endif
                                             data-initials="{{ $initials }}">
                                    </div>

                                    <div class="company-title-info">
                                        <h3 class="company-name">{{ $comp['nama'] ?? '' }}</h3>
                                        <div class="company-bidang">{{ $comp['bidang'] ?? '' }}</div>
                                    </div>
                                </div>

                                <div class="company-badges">
                                    <span class="comp-badge-service">{{ $comp['layanan'] ?? 'Pengujian K3' }}</span>
                                    <span class="comp-badge-status">{{ $comp['status'] ?? 'Selesai Terverifikasi' }}</span>
                                </div>

                                <div class="company-details-table">
                                    <div class="comp-detail-row">
                                        <span class="label">Lokasi:</span>
                                        <span class="val">{{ $comp['lokasi'] ?? 'Sumatera Utara' }}</span>
                                    </div>
                                    <div class="comp-detail-row">
                                        <span class="label">Periode:</span>
                                        <span class="val">{{ $comp['periode'] ?? $periodeLabel }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
                @endif
            @else
                <!-- EMPTY STATE: JIKA BELUM ADA DATA YANG DIPUSH DARI CMS -->
                <div class="empty-report-card" id="emptyReportState">
                    <h3>Data Laporan Belum Dipublikasikan</h3>
                    <p>
                        Belum ada data capaian kinerja yang diunggah dari CMS untuk periode yang dipilih.
                        Data akan otomatis tampil di halaman ini begitu admin mempublikasikan laporan melalui CMS.
                    </p>
                </div>
            @endif
        </div>

    </div>
</div>

<!-- ==========================================================================
     SCRIPT SINKRONISASI DATA DINAMIS & RESPONSIF DARI CMS
     ========================================================================== -->
<script nonce="{{ $cspNonce ?? '' }}">
window.CAPAIAN_BUNDLE = @json($bundle);
const DEFAULT_WEB_LOGO = @json(asset('assets/image_not_found.jpg'));
const KEMNAKER_LOGO_URL = @json(asset('assets/logokemnaker_blue.png'));

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function safeLogoUrl(url) {
    const val = String(url ?? '').trim();
    if (!val) return '';
    if (/^https?:\/\//i.test(val)) return val;
    if (!val.includes('..') && !val.includes(':') && /^assets\/[a-zA-Z0-9_./ -]+$/.test(val)) {
        return val;
    }
    return '';
}

function safeCssColor(color) {
    const val = String(color ?? '').trim();
    return /^#[0-9a-fA-F]{3,8}$/.test(val) ? val : '#09377D';
}

function isValidDomain(domain) {
    return /^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)+$/i.test(String(domain ?? '').trim());
}

/**
 * Fallback Bertingkat Logo Perusahaan dari Internet (fallback akhir: logo web)
 */
function handleCompanyLogoError(img) {
    if (img.dataset.logoFallbackDone === '1') {
        return;
    }
    const domain = (img.getAttribute('data-domain') || '').trim();
    const retryCount = parseInt(img.getAttribute('data-retry') || '0', 10);

    if (isValidDomain(domain) && retryCount === 0) {
        img.setAttribute('data-retry', '1');
        img.src = 'https://www.google.com/s2/favicons?domain=' + encodeURIComponent(domain) + '&sz=128';
    } else if (isValidDomain(domain) && retryCount === 1) {
        img.setAttribute('data-retry', '2');
        img.src = 'https://unavatar.io/' + encodeURIComponent(domain) + '?fallback=false';
    } else {
        img.dataset.logoFallbackDone = '1';
        img.removeAttribute('data-domain');
        img.classList.add('company-logo-fallback-web');
        img.src = DEFAULT_WEB_LOGO;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    let currentTipe = @json($currentTipe);
    let currentTahun = @json($currentTahun);
    let currentBulan = @json($currentBulan);

    const btnTypeBulanan = document.getElementById('btnTypeBulanan');
    const btnTypeTahunan = document.getElementById('btnTypeTahunan');
    const monthSelectorGroup = document.getElementById('monthSelectorGroup');
    const yearPillsWrap = document.getElementById('yearPillsWrap');
    const monthPillsWrap = document.getElementById('monthPillsWrap');
    const reportContentWrap = document.getElementById('reportContentWrap');

    let doughnutChartInstance = null;

    const bundle = window.CAPAIAN_BUNDLE || {};
    const options = bundle.options || {};
    const bulananMap = bundle.bulanan || {};
    const tahunanMap = bundle.tahunan || {};

    // Render pills tahun sesuai tipe aktif
    function updateYearPills() {
        if (!yearPillsWrap) return;
        const years = (currentTipe === 'tahunan') ? (options.yearly_years || []) : (options.monthly_years || []);
        
        if (years.length === 0) {
            yearPillsWrap.innerHTML = '<span style="font-size: 12.5px; color: #94a3b8; font-style: italic;">Belum ada data tahun</span>';
            return;
        }

        let html = '';
        years.forEach(thn => {
            const safeYear = parseInt(thn, 10) || 2026;
            const activeCls = (currentTahun === safeYear) ? 'active' : '';
            html += `<button type="button" class="period-pill ${activeCls}" data-year="${safeYear}">${safeYear}</button>`;
        });
        yearPillsWrap.innerHTML = html;
    }

    // Render pills bulan sesuai tahun yang dipilih
    function updateMonthPills() {
        if (!monthPillsWrap) return;
        if (currentTipe === 'tahunan') {
            if (monthSelectorGroup) monthSelectorGroup.style.display = 'none';
            return;
        }

        if (monthSelectorGroup) monthSelectorGroup.style.display = 'flex';
        const monthsForYear = (options.monthly_map && options.monthly_map[currentTahun]) ? options.monthly_map[currentTahun] : {};
        const monthKeys = Object.keys(monthsForYear);

        if (monthKeys.length === 0) {
            monthPillsWrap.innerHTML = '<span style="font-size: 12.5px; color: #94a3b8; font-style: italic;">Belum ada data bulan</span>';
            return;
        }

        let html = '';
        monthKeys.forEach(bId => {
            const bData = monthsForYear[bId];
            const activeCls = (currentBulan === String(bId)) ? 'active' : '';
            html += `<button type="button" class="period-pill ${activeCls}" data-month="${escapeHtml(bId)}">${escapeHtml(bData.nama || bId)}</button>`;
        });
        monthPillsWrap.innerHTML = html;
    }

    // Mengambil dataset aktif
    function getActiveDataset(tipe, tahun, bulan) {
        if (tipe === 'tahunan') {
            return tahunanMap[String(tahun)] || null;
        } else {
            const key = tahun + '-' + String(bulan).padStart(2, '0');
            return bulananMap[key] || null;
        }
    }

    // Update Chart.js
    function initOrUpdateChart(sebaranData, totalPeserta) {
        if (typeof Chart === 'undefined') return;

        Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
        Chart.defaults.color = '#64748b';

        const doughnutCanvas = document.getElementById('chartSebaranPeserta');
        if (!doughnutCanvas) return;

        const categories = (sebaranData && sebaranData.kategori) ? sebaranData.kategori : [];
        const labels = categories.map(item => item.label);
        const dataValues = categories.map(item => item.jumlah);
        const bgColors = categories.map(item => item.warna || '#09377D');

        const centerNumEl = document.getElementById('chartCenterNum');
        if (centerNumEl) {
            centerNumEl.textContent = (totalPeserta || 0).toLocaleString('id-ID');
        }

        if (doughnutChartInstance) {
            doughnutChartInstance.data.labels = labels;
            doughnutChartInstance.data.datasets[0].data = dataValues;
            doughnutChartInstance.data.datasets[0].backgroundColor = bgColors;
            doughnutChartInstance.update();
            return;
        }

        doughnutChartInstance = new Chart(doughnutCanvas, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: bgColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#09377D',
                        titleFont: { size: 12.5, weight: 'bold' },
                        bodyFont: { size: 12 },
                        padding: 10,
                        cornerRadius: 6,
                        callbacks: {
                            label: function(context) {
                                const val = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total ? ((val / total) * 100).toFixed(1) : 0;
                                const unit = (sebaranData && sebaranData.satuan) ? String(sebaranData.satuan).toLowerCase() : 'orang';
                                return ' ' + context.label + ': ' + val.toLocaleString('id-ID') + ' ' + unit + ' (' + percentage + '%)';
                            }
                        }
                    }
                },
                cutout: '72%'
            }
        });
    }

    // Render ulang tampilan utama saat opsi diubah
    function renderReportView(tipe, tahun, bulan) {
        updateYearPills();
        updateMonthPills();

        const dataset = getActiveDataset(tipe, tahun, bulan);

        const activePeriodLabel = document.getElementById('activePeriodLabel');
        const activeBadgeLabel = document.getElementById('activeBadgeLabel');
        const capaianDescText = document.getElementById('capaianDescText');

        if (dataset) {
            if (activePeriodLabel) activePeriodLabel.textContent = dataset.periode_label || '';
            if (activeBadgeLabel) activeBadgeLabel.textContent = dataset.badge_periode || (tipe === 'tahunan' ? 'Laporan Tahunan' : 'Laporan Bulanan');
            if (capaianDescText && dataset.ringkasan_eksekutif) {
                capaianDescText.textContent = dataset.ringkasan_eksekutif.deskripsi || '';
            }

            // Bangun tampilan data lengkap (seluruh nilai dinamis di-escape)
            let html = `
                <!-- KPI GRID -->
                <section class="kpi-grid" id="kpiGridContainer" aria-label="Ringkasan Indikator Kinerja Utama">
            `;
            (dataset.kpi_utama || []).forEach(item => {
                const kpiVal = item.format || (Number(item.nilai || 0)).toLocaleString('id-ID');
                html += `
                    <div class="kpi-card" data-kpi-id="${escapeHtml(item.id || '')}">
                        <div class="kpi-label">${escapeHtml(item.label || '')}</div>
                        <div class="kpi-value">${escapeHtml(kpiVal)}</div>
                        <div class="kpi-desc">${escapeHtml(item.keterangan || '')}</div>
                    </div>
                `;
            });
            html += `</section>`;

            // SASARAN STRATEGIS (Tampilkan hanya jika ada datanya)
            const sasaranList = dataset.sasaran_strategis || [];
            if (sasaranList.length > 0) {
                html += `
                    <section class="content-box">
                        <div class="box-title-wrap">
                            <h2 class="box-title">Sasaran Strategis &amp; Target vs Realisasi</h2>
                            <span class="box-tag">Perjanjian Kinerja Resmi ${escapeHtml(tahun)}</span>
                        </div>
                        <div class="targets-list">
                `;
                sasaranList.forEach(sas => {
                    const targetVal = Number(sas.target || 0);
                    const realVal = Number(sas.realisasi || 0);
                    const persen = Number(sas.persen || 0);
                    const barWidth = Math.min(100, Math.max(0, persen));
                    const badgeClass = (persen >= 100) ? 'badge-success' : ((persen > 0) ? 'badge-running' : 'badge-scheduled');
                    const badgeText = (persen >= 100) ? persen.toFixed(1) + '% (Tercapai)' : ((persen > 0) ? persen.toFixed(2) + '% (Berjalan)' : 'Terjadwal TW-II');

                    html += `
                        <article class="target-item">
                            <div class="target-header">
                                <div>
                                    <div class="target-title">${escapeHtml(sas.sasaran || '')}</div>
                                    <div class="target-indicator"><strong>Indikator:</strong> ${escapeHtml(sas.indikator || '')}</div>
                                </div>
                                <span class="target-badge ${badgeClass}">${escapeHtml(badgeText)}</span>
                            </div>
                            <div class="progress-wrap">
                                <div class="progress-meta">
                                    <span class="progress-target-text">Target: <strong>${targetVal.toLocaleString('id-ID')} ${escapeHtml(sas.satuan || '')}</strong></span>
                                    <span class="progress-realisasi-text">Realisasi: <strong>${realVal.toLocaleString('id-ID')} ${escapeHtml(sas.satuan || '')}</strong></span>
                                </div>
                                <div class="progress-bar-bg">
                                    <div class="progress-bar-fill" style="width: ${barWidth}%;"></div>
                                </div>
                            </div>
                            <div class="target-keterangan">${escapeHtml(sas.keterangan || '')}</div>
                        </article>
                    `;
                });
                html += `</div></section>`;
            }

            // REKAPITULASI & SEBARAN KEGIATAN / PESERTA
            const seb = dataset.sebaran_peserta_webinar || {};
            const sebSatuan = seb.satuan || 'Peserta';
            const sebUnitText = (sebSatuan === 'Peserta') ? 'Orang' : sebSatuan;
            const sebKategori = seb.kategori || [];
            const hasPesertaCol = sebKategori.some(k => k.peserta != null);
            html += `
                <section class="content-box">
                    <div class="box-title-wrap">
                        <h2 class="box-title">${escapeHtml(seb.judul || 'Jumlah Kegiatan Terlaksana')}</h2>
                        <span class="box-tag">Total: ${Number(seb.total || 0).toLocaleString('id-ID')} ${escapeHtml(sebSatuan)}</span>
                    </div>
                    <div class="analytics-panel">
                        <div class="chart-doughnut-wrap">
                            <canvas id="chartSebaranPeserta"></canvas>
                            <div class="chart-center-metric">
                                <div class="center-num" id="chartCenterNum">${Number(seb.total || 0).toLocaleString('id-ID')}</div>
                                <div class="center-lbl">${escapeHtml(sebSatuan)}</div>
                            </div>
                        </div>
                        <div class="category-breakdown-list">
            `;
            sebKategori.forEach(kat => {
                const katPersen = Number(kat.persen || 0);
                const barW = Math.min(100, Math.max(0, katPersen));
                const col = safeCssColor(kat.warna);
                const pesertaInfo = (kat.peserta != null) ? ` &middot; ${Number(kat.peserta).toLocaleString('id-ID')} Peserta` : '';
                html += `
                    <div class="category-row">
                        <div class="cat-row-top">
                            <div class="cat-label-wrap">
                                <span class="cat-dot" style="background: ${col};"></span>
                                <span>${escapeHtml(kat.label || '')}</span>
                            </div>
                            <div class="cat-stat-nums">
                                <strong>${Number(kat.jumlah || 0).toLocaleString('id-ID')}</strong> ${escapeHtml(sebUnitText)}${pesertaInfo} (${katPersen.toFixed(1)}%)
                            </div>
                        </div>
                        <div class="cat-progress-bg">
                            <div class="cat-progress-bar" style="width: ${barW}%; background: ${col};"></div>
                        </div>
                    </div>
                `;
            });
            html += `</div></div>`;
            if (sebKategori.length > 0) {
                html += `<div style="margin-top:20px;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;font-size:13px;" aria-label="Tabel rekapitulasi capaian kegiatan"><thead><tr style="background:#f1f5f9;color:#09377D;text-align:left;"><th style="padding:9px 12px;border:1px solid #e2e8f0;">Program / Kategori</th><th style="padding:9px 12px;border:1px solid #e2e8f0;text-align:right;">Jumlah (${escapeHtml(sebUnitText)})</th>${hasPesertaCol ? '<th style="padding:9px 12px;border:1px solid #e2e8f0;text-align:right;">Jumlah Peserta</th>' : ''}<th style="padding:9px 12px;border:1px solid #e2e8f0;text-align:right;">Persentase</th></tr></thead><tbody>`;
                sebKategori.forEach(kat => {
                    html += `<tr><td style="padding:8px 12px;border:1px solid #e2e8f0;">${escapeHtml(kat.label || '')}</td><td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:right;">${Number(kat.jumlah || 0).toLocaleString('id-ID')}</td>${hasPesertaCol ? `<td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:right;">${Number(kat.peserta || 0).toLocaleString('id-ID')}</td>` : ''}<td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:right;">${Number(kat.persen || 0).toFixed(1)}%</td></tr>`;
                });
                html += `</tbody></table></div>`;
            }
            html += `</section>`;

            // TABEL RINCIAN KEGIATAN TERLAKSANA
            const namaBulanId = {1:'Januari',2:'Februari',3:'Maret',4:'April',5:'Mei',6:'Juni',7:'Juli',8:'Agustus',9:'September',10:'Oktober',11:'November',12:'Desember'};
            const tabelList = dataset.tabel_kegiatan || [];
            tabelList.forEach(tbl => {
                const cols = tbl.kolom || [];
                const rows = tbl.rows || [];
                const rowMonths = Array.isArray(tbl.row_months) ? tbl.row_months : [];
                const uniqueMonths = Array.from(new Set(rowMonths.map(m => Number(m)).filter(m => m >= 1 && m <= 12))).sort((a, b) => a - b);
                const pesertaColIdx = (tbl.peserta_col_index !== null && tbl.peserta_col_index !== undefined && !isNaN(Number(tbl.peserta_col_index))) ? Number(tbl.peserta_col_index) : -1;

                html += `
                    <section class="content-box activity-table-card"
                             data-total-kegiatan="${Number(tbl.total_kegiatan || 0)}"
                             data-total-peserta="${Number(tbl.total_peserta || 0)}"
                             data-peserta-col="${pesertaColIdx}">
                        <div class="box-title-wrap">
                            <div>
                                <h2 class="box-title">${escapeHtml(tbl.judul || 'Rincian Kegiatan')}</h2>
                                ${tbl.catatan ? `<p style="margin:4px 0 0;font-size:13px;color:#64748b;">${escapeHtml(tbl.catatan)}</p>` : ''}
                            </div>
                            <span class="box-tag activity-box-tag">${Number(tbl.total_kegiatan || 0).toLocaleString('id-ID')} Kegiatan &middot; ${Number(tbl.total_peserta || 0).toLocaleString('id-ID')} Peserta</span>
                        </div>
                `;
                if (uniqueMonths.length > 1) {
                    html += `<div class="activity-month-filter" style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;margin-bottom:14px;"><span class="selector-label" style="margin-right:4px;">Filter Bulan:</span><button type="button" class="period-pill activity-month-pill active" data-month="all">Semua Bulan</button>`;
                    uniqueMonths.forEach(mNum => {
                        html += `<button type="button" class="period-pill activity-month-pill" data-month="${mNum}">${escapeHtml(namaBulanId[mNum] || ('Bulan ' + mNum))}</button>`;
                    });
                    html += `</div>`;
                }
                if (rows.length > 0) {
                    html += `<div style="overflow-x:auto;"><table style="width:100%;border-collapse:collapse;font-size:13px;" aria-label="${escapeHtml(tbl.judul || 'Tabel Kegiatan')}"><thead><tr style="background:#f1f5f9;color:#09377D;text-align:left;"><th style="padding:9px 12px;border:1px solid #e2e8f0;width:44px;text-align:center;">No</th>`;
                    cols.forEach(c => {
                        html += `<th style="padding:9px 12px;border:1px solid #e2e8f0;">${escapeHtml(c)}</th>`;
                    });
                    html += `</tr></thead><tbody>`;
                    rows.forEach((row, rIdx) => {
                        const rMonth = Number(rowMonths[rIdx] || 0);
                        html += `<tr data-month="${rMonth}"><td class="activity-row-no" style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#64748b;">${rIdx + 1}</td>`;
                        row.forEach((cell, cIdx) => {
                            html += `<td data-col="${cIdx}" style="padding:8px 12px;border:1px solid #e2e8f0;">${escapeHtml(cell)}</td>`;
                        });
                        html += `</tr>`;
                    });
                    html += `</tbody></table></div>`;
                }
                html += `</section>`;
            });

            // PERUSAHAAN MITRA (SAMPEL REPRESENTATIF)
            const compList = dataset.perusahaan_mitra || [];
            if (compList.length > 0) {
                html += `
                    <section class="content-box">
                        <div class="box-title-wrap">
                            <h2 class="box-title">Perusahaan &amp; Instansi Mitra (Sampel Representatif)</h2>
                            <span class="box-tag">Sampel: ${compList.length} Perusahaan/Instansi</span>
                        </div>
                        <div class="companies-grid">
                `;
                compList.forEach(comp => {
                    const logo = safeLogoUrl(comp.resolved_logo);
                    const domain = isValidDomain(comp.domain) ? String(comp.domain).trim() : '';
                    const initials = comp.initials || 'K3';
                    html += `
                        <article class="company-card">
                            <div class="company-header">
                                <div class="company-logo-frame" title="${escapeHtml(comp.nama || '')}">
                                    <img src="${escapeHtml(logo || DEFAULT_WEB_LOGO)}" 
                                         alt="Logo ${escapeHtml(comp.singkatan || comp.nama || '')}" 
                                         class="company-logo-img${logo ? '' : ' company-logo-fallback-web'}"
                                         loading="lazy"
                                         decoding="async"
                                         ${logo ? `data-domain="${escapeHtml(domain)}"` : 'data-logo-fallback-done="1"'}
                                         data-initials="${escapeHtml(initials)}">
                                </div>
                                <div class="company-title-info">
                                    <h3 class="company-name">${escapeHtml(comp.nama || '')}</h3>
                                    <div class="company-bidang">${escapeHtml(comp.bidang || '')}</div>
                                </div>
                            </div>
                            <div class="company-badges">
                                <span class="comp-badge-service">${escapeHtml(comp.layanan || 'Pengujian K3')}</span>
                                <span class="comp-badge-status">${escapeHtml(comp.status || 'Selesai Terverifikasi')}</span>
                            </div>
                            <div class="company-details-table">
                                <div class="comp-detail-row">
                                    <span class="label">Lokasi:</span>
                                    <span class="val">${escapeHtml(comp.lokasi || 'Sumatera Utara')}</span>
                                </div>
                                <div class="comp-detail-row">
                                    <span class="label">Periode:</span>
                                    <span class="val">${escapeHtml(comp.periode || dataset.periode_label || '')}</span>
                                </div>
                            </div>
                        </article>
                    `;
                });
                html += `</div></section>`;
            }

            if (reportContentWrap) {
                reportContentWrap.innerHTML = html;
                bindCompanyLogoFallbacks(reportContentWrap);
            }
            doughnutChartInstance = null;
            initOrUpdateChart(seb, seb.total || 0);

        } else {
            // Render Clean Empty State
            if (activePeriodLabel) activePeriodLabel.textContent = (tipe === 'tahunan' ? 'Tahun ' + tahun : 'Periode Terpilih');
            if (activeBadgeLabel) activeBadgeLabel.textContent = (tipe === 'tahunan' ? 'Laporan Tahunan' : 'Laporan Bulanan');
            
            if (reportContentWrap) {
                reportContentWrap.innerHTML = `
                    <div class="empty-report-card" id="emptyReportState">
                        <h3>Data Laporan Belum Dipublikasikan</h3>
                    </div>
                `;
            }
        }

        renderFormalReportSheet(dataset, bundle.meta || {});

        // Update URL secara transparan
        const url = new URL(window.location);
        url.searchParams.set('tipe', tipe);
        url.searchParams.set('tahun', tahun);
        if (tipe === 'bulanan') {
            url.searchParams.set('bulan', bulan);
        } else {
            url.searchParams.delete('bulan');
        }
        window.history.replaceState({}, '', url);
    }

    // Toggle Tipe Laporan
    if (btnTypeBulanan && btnTypeTahunan) {
        btnTypeBulanan.addEventListener('click', function() {
            if (currentTipe === 'bulanan') return;
            currentTipe = 'bulanan';
            btnTypeBulanan.classList.add('active');
            btnTypeTahunan.classList.remove('active');
            
            const firstMYear = (options.monthly_years && options.monthly_years[0]) ? options.monthly_years[0] : currentTahun;
            currentTahun = firstMYear;
            const monthsForYear = (options.monthly_map && options.monthly_map[currentTahun]) ? Object.keys(options.monthly_map[currentTahun]) : [];
            currentBulan = monthsForYear[0] || '01';

            renderReportView(currentTipe, currentTahun, currentBulan);
        });

        btnTypeTahunan.addEventListener('click', function() {
            if (currentTipe === 'tahunan') return;
            currentTipe = 'tahunan';
            btnTypeTahunan.classList.add('active');
            btnTypeBulanan.classList.remove('active');
            
            const firstYYear = (options.yearly_years && options.yearly_years[0]) ? options.yearly_years[0] : currentTahun;
            currentTahun = firstYYear;

            renderReportView(currentTipe, currentTahun, currentBulan);
        });
    }

    // Event Handler Pemilihan Tahun
    if (yearPillsWrap) {
        yearPillsWrap.addEventListener('click', function(e) {
            const btn = e.target.closest('.period-pill');
            if (!btn) return;
            currentTahun = parseInt(btn.getAttribute('data-year') || '2026', 10);
            
            if (currentTipe === 'bulanan') {
                const monthsForYear = (options.monthly_map && options.monthly_map[currentTahun]) ? Object.keys(options.monthly_map[currentTahun]) : [];
                if (!monthsForYear.includes(currentBulan)) {
                    currentBulan = monthsForYear[0] || '01';
                }
            }

            renderReportView(currentTipe, currentTahun, currentBulan);
        });
    }

    // Event Handler Pemilihan Bulan
    if (monthPillsWrap) {
        monthPillsWrap.addEventListener('click', function(e) {
            const btn = e.target.closest('.period-pill');
            if (!btn) return;
            currentBulan = btn.getAttribute('data-month') || '01';
            renderReportView(currentTipe, currentTahun, currentBulan);
        });
    }

    function bindCompanyLogoFallbacks(root) {
        (root || document).querySelectorAll('img.company-logo-img').forEach(function(img) {
            if (img.dataset.logoBound) return;
            img.dataset.logoBound = '1';
            img.addEventListener('error', function() {
                handleCompanyLogoError(img);
            });
            if (img.complete && img.naturalWidth === 0) {
                handleCompanyLogoError(img);
            }
        });
    }

    bindCompanyLogoFallbacks(document);

    // Guard formula injection untuk CSV dan Excel
    function safeSpreadsheetCell(val) {
        let s = String(val ?? '');
        if (/^[=+\-@\t\r]/.test(s)) {
            s = "'" + s;
        }
        return s;
    }

    function csvCell(val) {
        return '"' + safeSpreadsheetCell(val).replace(/"/g, '""') + '"';
    }

    function buildFormalReportModel(ds, metaInfo) {
        const metaObj = metaInfo || {};
        const periodLabel = ds ? (ds.periode_label || '-') : '-';
        const printDate = new Date().toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        const model = {
            orgTop: 'KEMENTERIAN KETENAGAKERJAAN RI',
            orgDg: 'DIREKTORAT JENDERAL',
            orgUnit1: 'PEMBINAAN PENGAWASAN KETENAGAKERJAAN DAN',
            orgUnit2: 'KESELAMATAN DAN KESEHATAN KERJA',
            kopAddr1: 'Jalan Jenderal Gatot Subroto Kav. 51, Daerah Khusus Ibukota Jakarta 12950, Telp. 5255733, Ext. 604, 257',
            kopAddr2: 'Telp. 021 5275240, 5260955, Fax. 5279365, 5213571',
            kopWeb: 'kemnaker.go.id',
            orgName: 'BALAI KESELAMATAN DAN KESEHATAN KERJA MEDAN',
            reportTitle: 'LAPORAN CAPAIAN KINERJA DAN PELAYANAN',
            periodLabel: periodLabel,
            periodText: 'Periode: ' + periodLabel,
            regulasiText: metaObj.regulasi || 'Permenaker No. 1/2022',
            statusText: metaObj.status || 'Data Terverifikasi',
            metaText: 'Regulasi: ' + (metaObj.regulasi || 'Permenaker No. 1/2022') + ' | Status: ' + (metaObj.status || 'Data Terverifikasi'),
            printDateShort: printDate,
            printedAt: 'Dicetak pada: ' + printDate,
            columns: ['No', 'Keterangan / Indikator', 'Target / Rincian', 'Realisasi / Jumlah', 'Capaian / Status'],
            sections: []
        };

        if (!ds) {
            return model;
        }

        const kpiList = Array.isArray(ds.kpi_utama) ? ds.kpi_utama : [];
        model.sections.push({
            title: 'RINGKASAN INDIKATOR KINERJA UTAMA',
            rows: kpiList.map(k => ({
                col1: k.label || '-',
                sub1: '',
                col2: k.keterangan || '-',
                col3: k.format || Number(k.nilai || 0).toLocaleString('id-ID'),
                col4: 'Terverifikasi'
            })),
            summaryLabel: 'Total Indikator Kinerja Utama',
            summaryCol2: '-',
            summaryCol3: kpiList.length + ' Indikator',
            summaryCol4: kpiList.length > 0 ? '100%' : '0%'
        });

        const sasList = Array.isArray(ds.sasaran_strategis) ? ds.sasaran_strategis : [];
        if (sasList.length > 0) {
            const sasSum = sasList.reduce((acc, s) => acc + Number(s.persen || 0), 0);
            const sasAvg = sasSum / sasList.length;
            const sasDone = sasList.filter(s => Number(s.persen || 0) >= 100).length;
            model.sections.push({
                title: 'SASARAN STRATEGIS DAN CAPAIAN KINERJA',
                rows: sasList.map(s => ({
                    col1: (s.no ? s.no + '. ' : '') + (s.indikator || s.sasaran || '-'),
                    sub1: s.sasaran ? ('Sasaran: ' + s.sasaran) : '',
                    col2: Number(s.target || 0).toLocaleString('id-ID') + (s.satuan ? ' ' + s.satuan : ''),
                    col3: Number(s.realisasi || 0).toLocaleString('id-ID') + (s.satuan ? ' ' + s.satuan : ''),
                    col4: Number(s.persen || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + '%'
                })),
                summaryLabel: 'Rata-Rata Capaian Sasaran Strategis',
                summaryCol2: sasList.length + ' Indikator',
                summaryCol3: sasDone + ' Tercapai Penuh',
                summaryCol4: sasAvg.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%'
            });
        }

        const seb = ds.sebaran_peserta_webinar || {};
        const sebList = Array.isArray(seb.kategori) ? seb.kategori : [];
        const sebSatuan = seb.satuan || 'Orang';
        const totalSeb = (seb.total != null)
            ? Number(seb.total)
            : sebList.reduce((acc, c) => acc + Number(c.jumlah || 0), 0);
        const totalPct = sebList.reduce((acc, c) => acc + Number(c.persen || 0), 0);
        model.sections.push({
            title: (seb.judul || 'REKAPITULASI KEGIATAN TERLAKSANA').toUpperCase(),
            rows: sebList.map(c => ({
                col1: c.label || '-',
                sub1: '',
                col2: (c.peserta != null) ? (Number(c.peserta).toLocaleString('id-ID') + ' Peserta') : (seb.judul || 'Kegiatan K3'),
                col3: Number(c.jumlah || 0).toLocaleString('id-ID') + ' ' + sebSatuan,
                col4: Number(c.persen || 0).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '%'
            })),
            summaryLabel: 'Total ' + (seb.judul || 'Kegiatan Terlaksana'),
            summaryCol2: sebList.length + ' Kategori',
            summaryCol3: totalSeb.toLocaleString('id-ID') + ' ' + sebSatuan,
            summaryCol4: sebList.length > 0 ? totalPct.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '%' : '0%'
        });

        const tabelList = Array.isArray(ds.tabel_kegiatan) ? ds.tabel_kegiatan : [];
        tabelList.forEach(tbl => {
            const rows = Array.isArray(tbl.rows) ? tbl.rows : [];
            model.sections.push({
                title: (tbl.judul || 'RINCIAN KEGIATAN').toUpperCase(),
                rows: rows.map(r => ({
                    col1: r[1] || r[0] || '-',
                    sub1: r[2] && r.length >= 3 ? (r[0] || '') : '',
                    col2: r.length >= 3 ? (r[2] || '-') : (r[0] || '-'),
                    col3: r.length >= 4 ? (r[2] + ' Peserta') : (r.length === 3 && /^\d+$/.test(String(r[2])) ? (r[2] + ' Peserta') : '-'),
                    col4: r.length >= 4 ? (r[3] || 'Selesai') : 'Terlaksana'
                })),
                summaryLabel: 'Total ' + (tbl.judul || 'Kegiatan'),
                summaryCol2: (tbl.catatan || '-'),
                summaryCol3: Number(tbl.total_kegiatan || 0).toLocaleString('id-ID') + ' Kegiatan',
                summaryCol4: Number(tbl.total_peserta || 0).toLocaleString('id-ID') + ' Peserta'
            });
        });

        const compList = Array.isArray(ds.perusahaan_mitra) ? ds.perusahaan_mitra : [];
        if (compList.length > 0) {
            model.sections.push({
                title: 'PERUSAHAAN & INSTANSI MITRA (SAMPEL REPRESENTATIF)',
                rows: compList.map(c => ({
                    col1: c.nama || '-',
                    sub1: c.bidang || '',
                    col2: (c.layanan || 'Layanan K3') + (c.lokasi ? ' - ' + c.lokasi : ''),
                    col3: c.periode || ds.periode_label || '-',
                    col4: c.status || 'Selesai'
                })),
                summaryLabel: 'Sampel Perusahaan / Instansi Mitra',
                summaryCol2: '-',
                summaryCol3: compList.length + ' Sampel',
                summaryCol4: 'Terverifikasi'
            });
        }

        return model;
    }

    function renderFormalReportSheet(ds, metaInfo) {
        const body = document.getElementById('formalReportBody');
        if (!body) return;

        const model = buildFormalReportModel(ds, metaInfo);

        if (!ds) {
            body.innerHTML = `
                <div class="formal-report-header">
                    <div class="formal-report-title">${escapeHtml(model.reportTitle)}</div>
                    <div class="formal-org-name">${escapeHtml(model.orgName)}</div>
                    <div class="formal-filter-info">
                        <span><strong>Periode Laporan:</strong> Data belum tersedia</span>
                    </div>
                </div>
            `;
            return;
        }

        let tbodiesHtml = '';

        model.sections.forEach((sec, idx) => {
            let secRows = '';
            if (idx > 0) {
                secRows += `<tr class="formal-spacer-row"><td colspan="5"></td></tr>`;
            }
            secRows += `
                <tr class="formal-section-row">
                    <td colspan="5">${escapeHtml(sec.title)}</td>
                </tr>
            `;
            if (sec.rows.length === 0) {
                secRows += `
                    <tr class="formal-item-row">
                        <td class="formal-no">-</td>
                        <td colspan="4">Belum ada data pada bagian ini.</td>
                    </tr>
                `;
            } else {
                sec.rows.forEach((r, rowIdx) => {
                    secRows += `
                        <tr class="formal-item-row">
                            <td class="formal-no">${rowIdx + 1}</td>
                            <td>
                                ${escapeHtml(r.col1)}
                                ${r.sub1 ? `<span class="formal-item-sub">${escapeHtml(r.sub1)}</span>` : ''}
                            </td>
                            <td>${escapeHtml(r.col2)}</td>
                            <td class="formal-num">${escapeHtml(r.col3)}</td>
                            <td class="formal-num">${escapeHtml(r.col4)}</td>
                        </tr>
                    `;
                });
            }
            secRows += `
                <tr class="formal-total-row">
                    <td colspan="2" class="formal-total-label">${escapeHtml(sec.summaryLabel)}</td>
                    <td class="formal-num">${escapeHtml(sec.summaryCol2)}</td>
                    <td class="formal-num">${escapeHtml(sec.summaryCol3)}</td>
                    <td class="formal-num">${escapeHtml(sec.summaryCol4)}</td>
                </tr>
            `;
            tbodiesHtml += `<tbody class="formal-section-tbody">${secRows}</tbody>`;
        });

        body.innerHTML = `
            <div class="formal-report-header">
                <div class="formal-report-title">${escapeHtml(model.reportTitle)}</div>
                <div class="formal-org-name">${escapeHtml(model.orgName)}</div>
            </div>
            <div class="formal-filter-info">
                <span><strong>Periode Laporan:</strong> ${escapeHtml(model.periodLabel)}</span>
                <span><strong>Regulasi:</strong> ${escapeHtml(model.regulasiText)} &nbsp;|&nbsp; <strong>Status:</strong> ${escapeHtml(model.statusText)}</span>
            </div>
            <div class="formal-table-scroll">
                <table class="formal-report-table">
                    <colgroup>
                        <col style="width: 5%;">
                        <col style="width: 41%;">
                        <col style="width: 23%;">
                        <col style="width: 17%;">
                        <col style="width: 14%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>${escapeHtml(model.columns[0])}</th>
                            <th>${escapeHtml(model.columns[1])}</th>
                            <th>${escapeHtml(model.columns[2])}</th>
                            <th>${escapeHtml(model.columns[3])}</th>
                            <th>${escapeHtml(model.columns[4])}</th>
                        </tr>
                    </thead>
                    ${tbodiesHtml}
                </table>
            </div>
            <div class="formal-report-footer">
                <div class="formal-report-source">
                    Dokumen resmi dari Portal Balai Keselamatan dan Kesehatan Kerja Medan &mdash; Kementerian Ketenagakerjaan RI
                </div>
                <div class="formal-signature-box">
                    <div>Medan, ${escapeHtml(model.printDateShort)}</div>
                    <div>Mengetahui,</div>
                    <div class="formal-signature-line"></div>
                    <div><strong>Balai Keselamatan dan Kesehatan Kerja Medan</strong></div>
                </div>
            </div>
        `;
    }

    function buildExcelWorkbookHtml(model) {
        const cellVal = v => escapeHtml(safeSpreadsheetCell(v));
        let bodyRows = `
            <tr><td colspan="5" style="text-align:center;font-size:10pt;font-weight:normal;color:#0f172a;border:none;">${cellVal(model.orgTop)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:12.5pt;font-weight:bold;color:#0f172a;border:none;">${cellVal(model.orgDg)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:10.5pt;font-weight:bold;color:#0f172a;border:none;">${cellVal(model.orgUnit1)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:10.5pt;font-weight:bold;color:#0f172a;border:none;">${cellVal(model.orgUnit2)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:8.5pt;color:#334155;border:none;">${cellVal(model.kopAddr1)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:8.5pt;color:#334155;border:none;">${cellVal(model.kopAddr2)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:8.5pt;color:#0f172a;text-decoration:none;border:none;border-bottom:3pt solid #09377D;padding-bottom:6px;">${cellVal('Website: ' + model.kopWeb)}</td></tr>
            <tr><td colspan="5" style="height:8px;border:none;"></td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:11.5pt;font-weight:bold;color:#09377D;border:none;">${cellVal(model.reportTitle)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:10.5pt;font-weight:bold;color:#0f172a;border:none;">${cellVal(model.orgName)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:10pt;font-weight:bold;color:#1e293b;border:none;">${cellVal(model.periodText)}</td></tr>
            <tr><td colspan="5" style="text-align:center;font-size:9pt;color:#64748b;border:none;">${cellVal(model.metaText)}</td></tr>
            <tr><td colspan="5" style="height:10px;border:none;"></td></tr>
            <tr>
                <th style="background-color:#09377D;color:#ffffff;font-weight:bold;text-align:center;border:1px solid #062352;padding:8px 8px;">${cellVal(model.columns[0])}</th>
                <th style="background-color:#09377D;color:#ffffff;font-weight:bold;text-align:center;border:1px solid #062352;padding:8px 10px;">${cellVal(model.columns[1])}</th>
                <th style="background-color:#09377D;color:#ffffff;font-weight:bold;text-align:center;border:1px solid #062352;padding:8px 10px;">${cellVal(model.columns[2])}</th>
                <th style="background-color:#09377D;color:#ffffff;font-weight:bold;text-align:center;border:1px solid #062352;padding:8px 10px;">${cellVal(model.columns[3])}</th>
                <th style="background-color:#09377D;color:#ffffff;font-weight:bold;text-align:center;border:1px solid #062352;padding:8px 10px;">${cellVal(model.columns[4])}</th>
            </tr>
        `;

        model.sections.forEach((sec, idx) => {
            if (idx > 0) {
                bodyRows += `<tr><td colspan="5" style="height:10px;background-color:#ffffff;border-left:1px solid #cbd5e1;border-right:1px solid #cbd5e1;"></td></tr>`;
            }
            bodyRows += `
                <tr>
                    <td colspan="5" style="background-color:#e6ecf5;color:#09377D;font-weight:bold;border:1px solid #cbd5e1;padding:7px 10px;">${cellVal(sec.title)}</td>
                </tr>
            `;
            sec.rows.forEach((r, rowIdx) => {
                const labelText = r.sub1 ? (r.col1 + ' (' + r.sub1 + ')') : r.col1;
                bodyRows += `
                    <tr>
                        <td style="background-color:#ffffff;color:#334155;border:1px solid #cbd5e1;padding:6px 8px;text-align:center;">${rowIdx + 1}</td>
                        <td style="background-color:#ffffff;color:#1e293b;border:1px solid #cbd5e1;padding:6px 10px;mso-number-format:'\\@';">${cellVal(labelText)}</td>
                        <td style="background-color:#ffffff;color:#1e293b;border:1px solid #cbd5e1;padding:6px 10px;mso-number-format:'\\@';">${cellVal(r.col2)}</td>
                        <td style="background-color:#ffffff;color:#1e293b;border:1px solid #cbd5e1;padding:6px 10px;text-align:right;mso-number-format:'\\@';">${cellVal(r.col3)}</td>
                        <td style="background-color:#ffffff;color:#1e293b;border:1px solid #cbd5e1;padding:6px 10px;text-align:right;mso-number-format:'\\@';">${cellVal(r.col4)}</td>
                    </tr>
                `;
            });
            bodyRows += `
                <tr>
                    <td colspan="2" style="background-color:#09377D;color:#ffffff;font-weight:bold;border:1px solid #062352;padding:7px 10px;text-align:center;mso-number-format:'\\@';">${cellVal(sec.summaryLabel)}</td>
                    <td style="background-color:#09377D;color:#ffffff;font-weight:bold;border:1px solid #062352;padding:7px 10px;text-align:right;mso-number-format:'\\@';">${cellVal(sec.summaryCol2)}</td>
                    <td style="background-color:#09377D;color:#ffffff;font-weight:bold;border:1px solid #062352;padding:7px 10px;text-align:right;mso-number-format:'\\@';">${cellVal(sec.summaryCol3)}</td>
                    <td style="background-color:#09377D;color:#ffffff;font-weight:bold;border:1px solid #062352;padding:7px 10px;text-align:right;mso-number-format:'\\@';">${cellVal(sec.summaryCol4)}</td>
                </tr>
            `;
        });

        bodyRows += `
            <tr><td colspan="5" style="height:10px;border:none;"></td></tr>
            <tr>
                <td colspan="3" style="font-size:9pt;color:#475569;border:none;">Sumber: Portal Resmi Balai K3 Medan</td>
                <td colspan="2" style="font-size:9pt;color:#475569;text-align:right;border:none;">${cellVal(model.printedAt)}</td>
            </tr>
        `;

        const xTag = (name, body) => '<' + 'x:' + name + '>' + body + '</' + 'x:' + name + '>';
        const excelXmlMeta = '<!--[if gte mso 9]><xml>'
            + xTag('ExcelWorkbook', xTag('ExcelWorksheets', xTag('ExcelWorksheet',
                xTag('Name', 'Laporan Capaian Kinerja')
                + xTag('WorksheetOptions', '<' + 'x:DisplayGridlines/>')
            )))
            + '</xml><![endif]-->';

        return `<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="UTF-8">
${excelXmlMeta}
</head>
<body style="font-family:'Times New Roman',Times,serif;font-size:10.5pt;">
<table style="border-collapse:collapse;width:100%;">
<colgroup>
<col style="width:45px;">
<col style="width:340px;">
<col style="width:210px;">
<col style="width:140px;">
<col style="width:120px;">
</colgroup>
<tbody>
${bodyRows}
</tbody>
</table>
</body>
</html>`;
    }

    const formalReportWrapper = document.getElementById('formalReportWrapper');
    const btnToggleFormalView = document.getElementById('btnToggleFormalView');
    let isFormalView = false;

    if (btnToggleFormalView && formalReportWrapper && reportContentWrap) {
        btnToggleFormalView.addEventListener('click', function() {
            isFormalView = !isFormalView;
            formalReportWrapper.classList.toggle('is-visible', isFormalView);
            reportContentWrap.style.display = isFormalView ? 'none' : '';
            btnToggleFormalView.classList.toggle('active', isFormalView);
            btnToggleFormalView.setAttribute('aria-pressed', isFormalView ? 'true' : 'false');
            const labelEl = btnToggleFormalView.querySelector('.btn-pill-label');
            if (labelEl) {
                labelEl.textContent = isFormalView ? 'Tampilan Dashboard' : 'Tabel Formal';
            }
            if (!isFormalView && doughnutChartInstance) {
                doughnutChartInstance.resize();
            }
        });
    }

    const exportDropdownWrap = document.getElementById('exportDropdownWrap');
    const btnExportDropdown = document.getElementById('btnExportDropdown');

    function setExportDropdownOpen(open) {
        if (!exportDropdownWrap || !btnExportDropdown) return;
        exportDropdownWrap.classList.toggle('is-open', open);
        btnExportDropdown.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (btnExportDropdown && exportDropdownWrap) {
        btnExportDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            const isOpen = exportDropdownWrap.classList.contains('is-open');
            setExportDropdownOpen(!isOpen);
        });

        document.addEventListener('click', function(e) {
            if (!exportDropdownWrap.contains(e.target)) {
                setExportDropdownOpen(false);
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                setExportDropdownOpen(false);
            }
        });
    }

    function triggerBlobDownload(content, mimeType, filename) {
        const blob = new Blob(['\uFEFF' + content], { type: mimeType });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    }

    const btnExportExcel = document.getElementById('btnExportCapaianExcel');
    if (btnExportExcel) {
        btnExportExcel.addEventListener('click', function() {
            setExportDropdownOpen(false);
            const ds = getActiveDataset(currentTipe, currentTahun, currentBulan);
            if (!ds) return;
            const model = buildFormalReportModel(ds, bundle.meta || {});
            const filename = 'laporan-capaian-kinerja-' + currentTipe + '-' + currentTahun + (currentTipe === 'bulanan' ? '-' + currentBulan : '') + '.xls';
            triggerBlobDownload(buildExcelWorkbookHtml(model), 'application/vnd.ms-excel;charset=utf-8;', filename);
        });
    }

    const btnExportCsv = document.getElementById('btnExportCapaianCsv');
    if (btnExportCsv) {
        btnExportCsv.addEventListener('click', function() {
            setExportDropdownOpen(false);
            const ds = getActiveDataset(currentTipe, currentTahun, currentBulan);
            if (!ds) return;
            const model = buildFormalReportModel(ds, bundle.meta || {});
            const rows = [
                [model.orgTop],
                [model.orgDg],
                [model.orgUnit1 + ' ' + model.orgUnit2],
                [model.kopAddr1],
                [model.kopAddr2],
                ['Website: ' + model.kopWeb],
                [],
                [model.reportTitle],
                [model.orgName],
                [model.periodText],
                [model.metaText],
                [],
                model.columns
            ];

            model.sections.forEach(sec => {
                rows.push([sec.title, '', '', '', '']);
                sec.rows.forEach((r, rowIdx) => {
                    const labelText = r.sub1 ? (r.col1 + ' (' + r.sub1 + ')') : r.col1;
                    rows.push([String(rowIdx + 1), labelText, r.col2, r.col3, r.col4]);
                });
                rows.push(['', sec.summaryLabel, sec.summaryCol2, sec.summaryCol3, sec.summaryCol4]);
                rows.push([]);
            });

            rows.push(['Sumber: Portal Resmi Balai K3 Medan', '', '', '', model.printedAt]);

            const csv = rows.map(r => r.map(csvCell).join(',')).join('\r\n');
            const filename = 'laporan-capaian-kinerja-' + currentTipe + '-' + currentTahun + (currentTipe === 'bulanan' ? '-' + currentBulan : '') + '.csv';
            triggerBlobDownload(csv, 'text/csv;charset=utf-8;', filename);
        });
    }

    const preloadKopLogo = new Image();
    preloadKopLogo.src = KEMNAKER_LOGO_URL;

    const btnPrint = document.getElementById('btnPrintCapaian');
    if (btnPrint) {
        btnPrint.addEventListener('click', function() {
            const ds = getActiveDataset(currentTipe, currentTahun, currentBulan);
            renderFormalReportSheet(ds, bundle.meta || {});
            const kopImg = document.getElementById('formalKopLogoImg');
            if (kopImg && typeof kopImg.decode === 'function') {
                Promise.race([
                    kopImg.decode().catch(function() {}),
                    new Promise(function(resolve) { setTimeout(resolve, 150); })
                ]).then(function() {
                    window.print();
                });
            } else {
                window.print();
            }
        });
    }

    window.addEventListener('beforeprint', function() {
        const ds = getActiveDataset(currentTipe, currentTahun, currentBulan);
        renderFormalReportSheet(ds, bundle.meta || {});
    });

    // Filter bulan per jenis kegiatan
    document.addEventListener('click', function(e) {
        const pill = e.target.closest('.activity-month-pill');
        if (!pill) return;

        const card = pill.closest('.activity-table-card');
        if (!card) return;

        const selectedMonth = String(pill.dataset.month || 'all');
        card.querySelectorAll('.activity-month-pill').forEach(btn => {
            btn.classList.toggle('active', btn === pill);
        });

        const pesertaCol = Number(card.dataset.pesertaCol);
        const rows = card.querySelectorAll('tbody tr');
        let visibleCount = 0;
        let visiblePeserta = 0;

        rows.forEach(tr => {
            const rowMonth = String(tr.dataset.month || '');
            const show = (selectedMonth === 'all' || rowMonth === selectedMonth);
            tr.style.display = show ? '' : 'none';
            if (show) {
                visibleCount++;
                const noCell = tr.querySelector('.activity-row-no');
                if (noCell) noCell.textContent = String(visibleCount);

                if (pesertaCol >= 0) {
                    const pCell = tr.querySelector('td[data-col="' + pesertaCol + '"]');
                    if (pCell) {
                        const num = parseInt(String(pCell.textContent || '').replace(/[^\d]/g, ''), 10);
                        if (!isNaN(num)) visiblePeserta += num;
                    }
                }
            }
        });

        const tag = card.querySelector('.activity-box-tag');
        if (tag) {
            if (selectedMonth === 'all') {
                const totKeg = Number(card.dataset.totalKegiatan || visibleCount);
                const totPes = Number(card.dataset.totalPeserta || visiblePeserta);
                tag.textContent = totKeg.toLocaleString('id-ID') + ' Kegiatan \u00b7 ' + totPes.toLocaleString('id-ID') + ' Peserta';
            } else if (pesertaCol >= 0) {
                tag.textContent = visibleCount.toLocaleString('id-ID') + ' Kegiatan \u00b7 ' + visiblePeserta.toLocaleString('id-ID') + ' Peserta';
            } else {
                tag.textContent = visibleCount.toLocaleString('id-ID') + ' Baris Data';
            }
        }
    });

    // Initial Chart & Formal Report Sheet render
    const initialDataset = getActiveDataset(currentTipe, currentTahun, currentBulan);
    renderFormalReportSheet(initialDataset, bundle.meta || {});
    if (initialDataset && initialDataset.sebaran_peserta_webinar) {
        initOrUpdateChart(initialDataset.sebaran_peserta_webinar, initialDataset.sebaran_peserta_webinar.total || 0);
    }
});
</script>

@endsection
