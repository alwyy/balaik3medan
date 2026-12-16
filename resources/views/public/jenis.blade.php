@extends('layouts.app')

@section('content')
<?php
/**
 * Jenis Layanan K3 - Balai K3 Medan
 * Desain Resmi Pemerintahan (Clean, Authoritative & Monochromatic Navy)
 * Bebas Data Dummy - Seluruh kategori dan jenis layanan terhubung dinamis ke CMS (data/jenis_layanan.json).
 * Menghilangkan icon berlebih agar tampilan fokus pada informasi parameter uji dan dasar hukum resmi.
 */

$meta = $meta ?? [];
$services = $services ?? [];
$mainCategories = $mainCategories ?? \App\Models\JenisLayananModel::getMainCategories();
$activeMainCategory = $activeMainCategory ?? 'all';
$categories = $categories ?? [];
$allServices = $allServices ?? $services;
$activeCategory = $activeCategory ?? 'all';
$onlyKan = $onlyKan ?? false;
$externalEnabled = (bool) ($externalEnabled ?? config('layanan.external.enabled', false));
$externalTargets = (array) ($externalTargets ?? config('layanan.external.targets', []));
$fallbackEmail = (string) ($fallbackEmail ?? config('layanan.external.fallback_email', 'tu.balaik3medan@kemnaker.go.id'));
$gdriveTemplateUrl = trim((string) ($gdriveTemplateUrl ?? config('layanan.templates.surat_permohonan_gdrive_url', '')));
if ($gdriveTemplateUrl !== '' && (!preg_match('#^https?://#i', $gdriveTemplateUrl) || !filter_var($gdriveTemplateUrl, FILTER_VALIDATE_URL))) {
    $gdriveTemplateUrl = '';
}
$kanStatus = $kanStatus ?? \App\Models\JenisLayananModel::getKanAccreditationStatus();
$accreditedParamCount = $accreditedParamCount ?? \App\Models\JenisLayananModel::countAccreditedParameters();

// Konfigurasi WhatsApp Resmi
$waNumber = preg_replace('/[^0-9]/', '', $meta['whatsapp_nomor'] ?? '6285262229195');
?>

<style nonce="{{ $cspNonce ?? '' }}">
/* ==========================================================================
   HALAMAN JENIS LAYANAN K3 (CLEAN GOVERNMENT EDITORIAL DESIGN)
   ========================================================================== */
.services-page-wrap {
    background: var(--color-bg, #f8fafc);
    color: var(--color-text-body, #334155);
    min-height: calc(100vh - 180px);
    padding: 24px 0 70px;
    position: relative;
    overflow: hidden;
}

/* Dekorasi Watermark Logo Kemnaker (Kiri Atas & Kanan Bawah) */
.services-decor {
    position: absolute;
    pointer-events: none;
    z-index: 1;
    user-select: none;
    opacity: 0.06;
}

.services-decor.decor-top-left {
    top: -50px;
    left: -60px;
    width: 340px;
    max-width: 34vw;
    height: auto;
    transform: rotate(-12deg);
}

.services-decor.decor-bottom-right {
    bottom: -60px;
    right: -60px;
    width: 380px;
    max-width: 38vw;
    height: auto;
    transform: rotate(12deg);
}

.services-decor-img {
    width: 100%;
    height: auto;
    display: block;
}

.services-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
    z-index: 2;
}

/* ==========================================================================
   HEADER SECTION
   ========================================================================== */
.services-header {
    text-align: center;
    max-width: 820px;
    margin: 0 auto 30px;
}

.services-badge {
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

.services-title {
    font-size: 32px;
    font-weight: 800;
    color: var(--color-primary, #09377D);
    letter-spacing: -0.015em;
    margin-bottom: 10px;
    line-height: 1.25;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.services-subtitle {
    font-size: 15px;
    color: var(--color-text-muted, #475569);
    line-height: 1.6;
    margin: 0 auto;
    max-width: 740px;
}

/* ==========================================================================
   TWO-COLUMN WORKSPACE: LEFT FILTER SIDEBAR + RIGHT ELONGATED LIST CARDS
   ========================================================================== */
.services-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 24px;
    align-items: start;
    margin-bottom: 34px;
}

.services-controls-panel {
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.05);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    padding: 18px 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    overflow: visible;
    max-height: none;
}

.sidebar-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
}

.sidebar-title {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: var(--color-primary, #09377D);
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.sidebar-desc {
    margin: 4px 0 0;
    font-size: 12px;
    line-height: 1.5;
    color: #64748b;
}

.btn-reset-sidebar {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #09377D;
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
    flex-shrink: 0;
}

.btn-reset-sidebar:hover {
    background: #e2e8f0;
}

.sidebar-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sidebar-group-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
}

.services-search-row {
    position: relative;
}

.search-input-icon {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    pointer-events: none;
    display: flex;
}

.services-search-input {
    width: 100%;
    padding: 9px 32px 9px 34px;
    border: 1.5px solid var(--color-border, #e2e8f0);
    border-radius: 9px;
    font-size: 13px;
    background: #f8fafc;
    color: var(--color-text-body, #0f172a);
    font-family: inherit;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.services-search-input:focus {
    outline: none;
    background: #ffffff;
    border-color: var(--color-primary, #09377D);
    box-shadow: 0 0 0 3px rgba(9, 55, 125, 0.12);
}

.btn-clear-search-input {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: #e2e8f0;
    border: none;
    color: #334155;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
}

.btn-clear-search-input.is-visible {
    display: inline-flex;
}

.filter-search-hint {
    margin: 0;
    font-size: 11.5px;
    line-height: 1.45;
    color: #64748b;
}

.services-tabs-row {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.service-tab-btn {
    width: 100%;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
    padding: 6px 10px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.18s ease;
    user-select: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-align: left;
    gap: 6px;
}

.service-tab-btn:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: var(--color-primary, #09377D);
}

.service-tab-btn.active {
    background: var(--color-primary, #09377D);
    border-color: var(--color-primary, #09377D);
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(9, 55, 125, 0.18);
}

.sidebar-kan-info {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    padding: 10px 12px;
    font-size: 11.5px;
    line-height: 1.5;
    color: #475569;
}

.sidebar-kan-info strong {
    color: #09377D;
}

.services-main-col {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.services-status-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    background: #ffffff;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 12px;
    padding: 12px 16px;
    font-size: 12.5px;
    color: #475569;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
}

.services-status-bar strong {
    color: var(--color-primary, #09377D);
}

.active-filter-caption {
    font-size: 12px;
    color: #64748b;
    margin-top: 2px;
}

/* ==========================================================================
   ELONGATED EXTRA-COMPACT LIST CARDS
   ========================================================================== */
.services-grid-wrap {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 10px;
}

.service-card-item {
    background: #ffffff;
    border: 1px solid var(--color-border, #e2e8f0);
    border-left: 3.5px solid var(--color-primary, #09377D);
    border-radius: 10px;
    padding: 10px 14px;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 10px 12px;
    align-items: center;
    position: relative;
    cursor: pointer;
    transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease, background-color 0.16s ease;
}

.service-card-item:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(9, 55, 125, 0.08);
    border-color: #93c5fd;
    border-left-color: #09377D;
}

.service-card-item.is-selected {
    background: #f5f9ff;
    border-color: #09377D;
    box-shadow: 0 0 0 2px rgba(9, 55, 125, 0.14), 0 6px 16px rgba(9, 55, 125, 0.10);
}

.service-card-body {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.service-card-header {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.service-card-header-left {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
    min-width: 0;
}

/* Modern Selectable Checkbox */
.service-check-pill {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 2px;
    border-radius: 6px;
    cursor: pointer;
    user-select: none;
    flex-shrink: 0;
}

.service-select-checkbox {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
    margin: 0;
    pointer-events: none;
}

.service-check-box {
    width: 19px;
    height: 19px;
    border-radius: 5px;
    border: 2px solid #94a3b8;
    background: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    transition: all 0.16s ease;
}

.service-check-pill:hover .service-check-box {
    border-color: #09377D;
    background: #eff6ff;
}

.service-check-box svg {
    opacity: 0;
    transform: scale(0.6);
    transition: all 0.16s ease;
}

.service-select-checkbox:focus-visible + .service-check-box {
    outline: 2px solid #09377D;
    outline-offset: 2px;
}

.service-card-item.is-selected .service-check-box {
    background: #09377D;
    border-color: #09377D;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(9, 55, 125, 0.25);
}

.service-card-item.is-selected .service-check-box svg {
    opacity: 1;
    transform: scale(1);
}

.service-check-label {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
}

.service-num-badge {
    font-size: 13px;
    font-weight: 800;
    color: var(--color-primary, #09377D);
    background: rgba(9, 55, 125, 0.06);
    border: 1px solid rgba(9, 55, 125, 0.16);
    padding: 3px 10px;
    border-radius: 6px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.service-category-tag {
    font-size: 10.5px;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 9999px;
}

.service-card-title {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin: 0;
    line-height: 1.25;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.service-card-desc {
    font-size: 12px;
    line-height: 1.4;
    color: var(--color-text-body, #475569);
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Lingkup Parameter Uji Collapsible (Show More / Show Less) */
.service-scope-wrap {
    margin-top: 1px;
}

.btn-toggle-scope {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f8fafc;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 6px;
    padding: 3px 9px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--color-primary, #09377D);
    cursor: pointer;
    font-family: inherit;
    transition: all 0.2s ease;
    user-select: none;
}

.btn-toggle-scope:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.scope-btn-icon {
    display: inline-flex;
    transition: transform 0.25s ease;
}

.service-scope-content {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease, padding 0.25s ease, margin 0.25s ease;
    background: #f8fafc;
    border: 1px solid transparent;
    border-radius: 8px;
    padding: 0 14px;
}

.service-scope-wrap.is-open .service-scope-content {
    max-height: 500px;
    opacity: 1;
    border-color: #edf2f7;
    padding: 12px 14px;
    margin-top: 6px;
}

.service-scope-wrap.is-open .btn-toggle-scope {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.service-scope-wrap.is-open .scope-btn-icon {
    transform: rotate(180deg);
}

.service-scope-title {
    font-size: 11px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
}

.service-scope-list {
    margin: 0;
    padding-left: 16px;
    font-size: 12.5px;
    color: #475569;
    line-height: 1.5;
}

.service-scope-list li {
    margin-bottom: 4px;
}

.service-scope-list li:last-child {
    margin-bottom: 0;
}

/* Metadata Inline Strip */
.service-card-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 3px 14px;
    padding-top: 4px;
    border-top: 1px dashed var(--color-border, #e2e8f0);
    font-size: 11.5px;
}

.meta-row {
    display: inline-flex;
    align-items: baseline;
    gap: 5px;
}

.meta-label {
    color: #64748b;
    font-weight: 500;
}

.meta-value {
    color: #334155;
    font-weight: 600;
}

.service-badges-group {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
}

.badge-kan {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
}

.badge-status-dev {
    display: inline-flex;
    align-items: center;
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
}

.badge-status-active {
    display: inline-flex;
    align-items: center;
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
}

.services-filter-extras {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
}

.kan-toggle-label {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 600;
    color: #1e293b;
    cursor: pointer;
    padding: 9px 11px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    box-sizing: border-box;
}

.kan-toggle-label input {
    accent-color: #09377D;
    width: 15px;
    height: 15px;
    flex-shrink: 0;
}

.service-card-actions {
    display: flex;
    flex-direction: row;
    gap: 6px;
    flex-shrink: 0;
    align-self: center;
}

.service-btn-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: var(--color-primary, #09377D);
    border: 1px solid #cbd5e1;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 11px;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.service-btn-detail:hover {
    background: #e2e8f0;
}

.service-btn-ajukan {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12.5px;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                box-shadow 0.25s ease,
                background-color 0.2s ease;
    white-space: nowrap;
}

.service-btn-ajukan:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(9, 55, 125, 0.22);
}

/* Pagination Bar (6 Layanan per Halaman) */
.services-pagination-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.05);
    border-radius: 16px;
    padding: 12px 18px;
    margin-top: 6px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
}

.pagination-info {
    font-size: 12.5px;
    color: #475569;
}

.pagination-info strong {
    color: #09377D;
}

.pagination-controls {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}

.page-btn {
    min-width: 34px;
    height: 34px;
    padding: 0 12px;
    border-radius: 50px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #09377D;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.16s ease;
}

.page-btn:hover:not(:disabled) {
    background: #eff6ff;
    border-color: #09377D;
}

.page-btn.active {
    background: #09377D;
    border-color: #09377D;
    color: #ffffff;
    font-weight: 700;
}

.page-btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.service-btn-ajukan.is-active {
    background: #15803d;
    color: #ffffff;
}

.service-btn-ajukan.is-active:hover {
    background: #166534;
    color: #ffffff;
}

.service-btn-ajukan.is-dev {
    background: var(--color-primary, #09377D);
    color: #ffffff;
}

.service-btn-ajukan.is-dev:hover {
    background: #124b9e;
    color: #ffffff;
}

.services-select-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

.selection-counter-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 999px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #09377D;
    font-size: 12.5px;
    font-weight: 600;
}

.btn-select-toolbar {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #09377D;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-select-toolbar:hover {
    background: #eff6ff;
    border-color: #09377D;
}

.btn-select-toolbar.primary {
    background: #09377D;
    border-color: #09377D;
    color: #ffffff;
}

.btn-select-toolbar.primary:hover {
    background: #124b9e;
}

.service-cart-panel {
    display: none;
    background: #ffffff;
    border: 1px solid #bfdbfe;
    border-left: 4px solid #09377D;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 24px;
    box-shadow: 0 4px 14px rgba(9, 55, 125, 0.08);
}

.service-cart-panel.has-items {
    display: block;
}

.service-cart-top {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.service-cart-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 12px;
}

.cart-chip-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eff6ff;
    color: #09377D;
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 600;
}

.cart-chip-remove {
    background: none;
    border: none;
    color: #09377D;
    font-weight: 700;
    cursor: pointer;
    padding: 0 2px;
}

.service-cart-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

/* Sticky Floating Bottom Selection Dock */
.service-selection-dock {
    position: fixed;
    left: 50%;
    bottom: 20px;
    transform: translate(-50%, 140%);
    opacity: 0;
    pointer-events: none;
    width: min(760px, calc(100% - 170px));
    background: rgba(9, 55, 125, 0.96);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 16px;
    padding: 12px 18px;
    box-shadow: 0 18px 42px rgba(6, 35, 82, 0.35);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    z-index: 9990;
    transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
}

.service-selection-dock.is-visible {
    transform: translate(-50%, 0);
    opacity: 1;
    pointer-events: auto;
}

.dock-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.dock-count-badge {
    background: #ffffff;
    color: #09377D;
    font-weight: 800;
    font-size: 13px;
    padding: 5px 12px;
    border-radius: 999px;
    white-space: nowrap;
}

.dock-summary-text {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.92);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dock-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.dock-btn-clear {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    padding: 8px 13px;
    border-radius: 9px;
    cursor: pointer;
}

.dock-btn-clear:hover {
    background: rgba(255, 255, 255, 0.24);
}

.dock-btn-proceed {
    background: #ffffff;
    color: #09377D;
    border: none;
    font-size: 13px;
    font-weight: 700;
    padding: 9px 16px;
    border-radius: 9px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
}

.dock-btn-proceed:hover {
    background: #eff6ff;
}

/* Modal Permohonan, Template Gmail & Link Google Drive */
.order-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 100001;
    background: rgba(10, 15, 28, 0.65);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.22s ease, visibility 0.22s ease;
}

.order-modal-backdrop.is-open {
    opacity: 1;
    visibility: visible;
}

.order-modal-dialog {
    width: 100%;
    max-width: 780px;
    max-height: calc(100vh - 32px);
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 24px 64px rgba(15, 23, 42, 0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transform: translateY(14px) scale(0.98);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.order-modal-backdrop.is-open .order-modal-dialog {
    transform: translateY(0) scale(1);
}

.order-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 22px;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
}

.order-modal-header h2 {
    margin: 0 0 4px;
    font-size: 19px;
    font-weight: 800;
    color: #09377D;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.order-modal-header p {
    margin: 0;
    font-size: 13px;
    color: #475569;
}

.order-modal-close {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.order-modal-close:hover {
    background: #f1f5f9;
    color: #09377D;
}

.order-modal-body {
    padding: 20px 22px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.order-step-box {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    background: #ffffff;
}

.order-step-box.gdrive-box {
    background: #f0f7ff;
    border-color: #bfdbfe;
    border-left: 4px solid #09377D;
}

.order-step-title {
    font-size: 14px;
    font-weight: 700;
    color: #09377D;
    margin: 0 0 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.order-step-desc {
    font-size: 13px;
    color: #334155;
    margin: 0 0 12px;
    line-height: 1.55;
}

.gdrive-actions-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.btn-gdrive-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #09377D;
    color: #ffffff;
    padding: 10px 16px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-gdrive-link:hover {
    background: #124b9e;
    color: #ffffff;
}

.btn-draft-doc {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #ffffff;
    color: #09377D;
    border: 1px solid #93c5fd;
    padding: 9px 14px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-draft-doc:hover {
    background: #eff6ff;
}

.gdrive-note {
    font-size: 12px;
    color: #475569;
    margin-top: 8px;
}

.order-form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px 14px;
    margin-bottom: 14px;
}

.order-field {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.order-field.full {
    grid-column: 1 / -1;
}

.order-field label {
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}

.order-field input,
.order-field textarea {
    width: 100%;
    padding: 8px 11px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    font-family: inherit;
    background: #f8fafc;
    color: #0f172a;
    box-sizing: border-box;
}

.order-field input:focus,
.order-field textarea:focus {
    outline: none;
    background: #ffffff;
    border-color: #09377D;
    box-shadow: 0 0 0 3px rgba(9, 55, 125, 0.1);
}

.gmail-preview-wrap {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
}

.gmail-preview-meta {
    font-size: 12.5px;
    color: #334155;
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 1px dashed #cbd5e1;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.gmail-preview-text {
    width: 100%;
    min-height: 170px;
    border: none;
    background: transparent;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', monospace;
    font-size: 12px;
    line-height: 1.5;
    color: #1e293b;
    resize: vertical;
}

.gmail-preview-text:focus {
    outline: none;
}

.order-modal-footer {
    padding: 14px 22px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    justify-content: space-between;
}

.order-send-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.btn-gmail-send {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #09377D;
    color: #ffffff;
    padding: 10px 18px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.2s ease;
}

.btn-gmail-send:hover {
    background: #124b9e;
    color: #ffffff;
}

.btn-copy-template {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #ffffff;
    color: #09377D;
    border: 1px solid #cbd5e1;
    padding: 9px 14px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.btn-copy-template:hover {
    background: #f1f5f9;
}

@media (max-width: 640px) {
    .order-form-grid {
        grid-template-columns: 1fr;
    }
    .service-selection-dock {
        width: calc(100% - 24px);
        flex-direction: column;
        align-items: stretch;
        bottom: 12px;
        padding: 12px 14px;
    }
    .dock-actions {
        justify-content: space-between;
    }
    .dock-btn-proceed {
        flex: 1;
        justify-content: center;
    }
}

.param-sub-meta {
    display: block;
    font-size: 11.5px;
    color: #64748b;
    margin-top: 2px;
}

/* State Pencarian / Filter Kosong */
.services-empty-state {
    display: none;
    text-align: center;
    padding: 48px 20px;
    background: #ffffff;
    border-radius: 14px;
    border: 1px dashed var(--color-border, #cbd5e1);
    grid-column: 1 / -1;
}

.services-empty-state h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin: 0 0 6px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.services-empty-state p {
    font-size: 14px;
    color: #64748b;
    margin: 0 0 16px;
}

.btn-reset-filter {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: var(--color-primary, #09377D);
    font-size: 13px;
    font-weight: 600;
    padding: 7px 16px;
    border-radius: 8px;
    cursor: pointer;
}

/* ==========================================================================
   CTA BANNER RESMI
   ========================================================================== */
.services-cta-box {
    background: #ffffff;
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: var(--radius-xl, 14px);
    padding: 32px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    border-left: 4px solid var(--color-primary, #09377D);
}

.services-cta-text {
    flex: 1;
    min-width: 0;
}

.services-cta-text h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin: 0 0 6px;
    font-family: var(--font-title, 'Montserrat', sans-serif);
}

.services-cta-text p {
    font-size: 14px;
    color: var(--color-text-muted, #64748b);
    margin: 0;
    line-height: 1.55;
}

.services-cta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--color-primary, #09377D);
    color: #ffffff;
    padding: 11px 24px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.services-cta-actions {
    display: flex;
    flex-wrap: nowrap;
    gap: 10px;
    align-items: center;
    flex-shrink: 0;
}

.services-cta-actions .btn-draft-doc {
    white-space: nowrap;
}

.services-cta-btn:hover {
    background: #124b9e;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(9, 55, 125, 0.25);
}

/* ==========================================================================
   RESPONSIVE BREAKPOINTS
   ========================================================================== */
@media (max-width: 960px) {
    .services-layout {
        grid-template-columns: 1fr;
    }
    .services-controls-panel {
        position: static;
        max-height: none;
    }
    .services-tabs-row {
        flex-direction: row;
        flex-wrap: wrap;
    }
    .service-tab-btn {
        width: auto;
    }
    .services-cta-box {
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 640px) {
    .services-title {
        font-size: 24px;
    }
    .services-controls-panel {
        padding: 16px 14px;
    }
    .service-card-item {
        grid-template-columns: auto 1fr;
        padding: 14px 14px;
        gap: 10px 12px;
    }
    .service-card-actions {
        grid-column: 1 / -1;
        flex-direction: row;
        width: 100%;
    }
    .service-card-actions a {
        flex: 1;
    }

    .services-cta-box {
        width: 100%;
        box-sizing: border-box;
        padding: 22px 18px;
        gap: 18px;
    }

    .services-cta-actions {
        width: 100%;
        flex-wrap: wrap;
    }

    .services-cta-actions .btn-draft-doc,
    .services-cta-btn {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
        padding: 11px 12px;
        font-size: 12px;
        white-space: normal;
        text-align: center;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }
}
</style>

<div class="services-page-wrap">

    <!-- Dekorasi Watermark Logo Kemnaker -->
    <div class="services-decor decor-top-left" aria-hidden="true">
        <img src="{{ asset('assets/logokemnaker_blue.png') }}" alt="" class="services-decor-img">
    </div>
    <div class="services-decor decor-bottom-right" aria-hidden="true">
        <img src="{{ asset('assets/logokemnaker_blue.png') }}" alt="" class="services-decor-img">
    </div>

    <div class="services-container">

        <!-- HEADER SECTION -->
        <header class="services-header">
            <h1 class="services-title">{{ $meta['title'] ?? 'Jenis Layanan Pengujian & Pembinaan K3' }}</h1>
            <p class="services-subtitle">
                {{ $meta['deskripsi'] ?? 'Layanan teknis pengujian lingkungan kerja, pemeriksaan kesehatan tenaga kerja, bimbingan teknis, dan pendampingan SMK3 oleh Balai K3 Medan.' }}
            </p>
        </header>

        <!-- ==================================================================
             TWO-COLUMN WORKSPACE: FILTER SIDEBAR KIRI + DAFTAR KARTU MEMANJANG
             ================================================================== -->
        <div class="services-layout">

            <!-- SIDEBAR FILTER KIRI -->
            <aside class="services-controls-panel" aria-label="Menu Filter Layanan K3">
                <div class="sidebar-header-row">
                    <div>
                        <h2 class="sidebar-title">Filter &amp; Pencarian</h2>
                    </div>
                    <button type="button" class="btn-reset-sidebar" id="btnResetSidebar" style="display: none;">Reset</button>
                </div>

                <!-- Pencarian Cepat -->
                <div class="sidebar-group">
                    <label for="serviceSearchInput" class="sidebar-group-label">Cari Layanan / Parameter</label>
                    <div class="services-search-row">
                        <span class="search-input-icon" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                        </span>
                        <input type="text"
                               id="serviceSearchInput"
                               class="services-search-input"
                               placeholder="Contoh: kebisingan, kimia, air..."
                               value="{{ $searchKeyword }}"
                               autocomplete="off">
                        <button type="button" class="btn-clear-search-input" id="btnClearSearchInput" aria-label="Hapus kata kunci pencarian">x</button>
                    </div>
                </div>

                <!-- Level 1: Kategori Utama (Kelompok Bidang) -->
                <div class="sidebar-group">
                    <div class="sidebar-group-label">Kategori Bidang Utama</div>
                    <div class="services-tabs-row" id="mainCategoryTabsRow" role="tablist" aria-label="Kategori Bidang Utama K3">
                        @foreach ($mainCategories as $mCat)
                            <button type="button"
                                    class="service-tab-btn service-main-tab-btn {{ $activeMainCategory === $mCat['id'] ? 'active' : '' }}"
                                    data-main-category="{{ $mCat['id'] }}"
                                    role="tab"
                                    aria-selected="{{ $activeMainCategory === $mCat['id'] ? 'true' : 'false' }}">
                                <span>{{ $mCat['nama'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Level 2: Subkategori Layanan -->
                <div class="sidebar-group">
                    <div class="sidebar-group-label">Subkategori Layanan</div>
                    <div class="services-tabs-row" id="serviceTabsRow" role="tablist" aria-label="Subkategori Layanan K3">
                        @foreach ($categories as $cat)
                            <button type="button"
                                    class="service-tab-btn service-sub-tab-btn {{ $activeCategory === $cat['id'] ? 'active' : '' }}"
                                    data-category="{{ $cat['id'] }}"
                                    data-parent="{{ $cat['parent'] ?? 'all' }}"
                                    role="tab"
                                    aria-selected="{{ $activeCategory === $cat['id'] ? 'true' : 'false' }}">
                                <span>{{ $cat['nama'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Filter Terakreditasi KAN -->
                <div class="sidebar-group">
                    <div class="sidebar-group-label">Status Akreditasi</div>
                    <label class="kan-toggle-label" for="kanFilterCheckbox">
                        <input type="checkbox" id="kanFilterCheckbox" {{ $onlyKan ? 'checked' : '' }}>
                        <span>Hanya Terakreditasi KAN ({{ $kanStatus['code'] ?? 'KAN LP-812-IDN' }})</span>
                    </label>
                </div>

                <!-- Keterangan Akreditasi & Total Parameter -->
                <div class="sidebar-kan-info">
                    <div><strong>{{ $accreditedParamCount }}</strong> parameter uji terakreditasi KAN.</div>
                    <div>Akreditasi <strong>{{ $kanStatus['code'] ?? 'KAN LP-812-IDN' }}</strong> ({{ $kanStatus['status_label'] ?? 'Berlaku' }} s.d. {{ $kanStatus['valid_until_label'] ?? '22 Mei 2027' }}).</div>
                </div>
            </aside>

            <!-- KOLOM KANAN: STATUS BAR, RINGKASAN PILIHAN & KARTU MEMANJANG -->
            <div class="services-main-col">

                <!-- Status Bar Informasi + Keterangan Filter Aktif + Toolbar Pilih -->
                <div class="services-status-bar">
                    <div>
                        <div>
                            Menampilkan <strong id="serviceCountDisplay">{{ count($services) }}</strong> dari {{ count($allServices) }} jenis layanan
                        </div>
                        <div class="active-filter-caption" id="activeFilterSummary">
                            Filter aktif: Semua Bidang | Klik kotak centang atau kartu untuk memilih 1 atau banyak layanan
                        </div>
                    </div>

                    <div class="services-select-toolbar" aria-label="Kontrol pilih layanan">
                        <span class="selection-counter-pill">
                            <strong id="topSelectedCount">0</strong> layanan dipilih
                        </span>
                        <button type="button" class="btn-select-toolbar" id="btnSelectVisible">Pilih Semua Tampil</button>
                        <button type="button" class="btn-select-toolbar" id="btnClearSelectionTop" style="display: none;">Batal Pilih</button>
                        <button type="button" class="btn-select-toolbar primary" id="btnOpenOrderModalTop">Format Gmail &amp; Surat</button>
                    </div>
                </div>

                <!-- PANEL RINGKASAN PILIHAN LAYANAN (SINGLE / MULTI-SELECT) -->
                <aside class="service-cart-panel" id="serviceCartPanel" aria-live="polite" aria-label="Daftar Layanan Dipilih">
                    <div class="service-cart-top">
                        <div>
                            <strong style="color: #09377D;">Layanan Dipilih (<span id="cartCountLabel">0</span> layanan)</strong>
                            <div style="font-size: 12px; color: #64748b;">Anda dapat memilih 1 atau beberapa layanan sekaligus, unduh template surat fisik (Google Drive), lalu kirim ke Gmail TU Balai K3 Medan.</div>
                        </div>
                        <button type="button" class="btn-reset-filter" id="btnClearCart">Kosongkan Pilihan</button>
                    </div>
                    <div class="service-cart-chips" id="cartChipsContainer"></div>
                    <div class="service-cart-actions">
                        <button type="button" id="btnOpenOrderModalPanel" class="service-btn-ajukan is-dev" style="border:none; cursor:pointer;">
                            Buat Template Gmail &amp; Unduh Surat Fisik
                        </button>
                        @if ($gdriveTemplateUrl !== '')
                            <a href="{{ $gdriveTemplateUrl }}" target="_blank" rel="noopener noreferrer" class="btn-draft-doc" style="text-decoration:none;">
                                Download Template Surat Fisik (Google Drive)
                            </a>
                        @else
                            <button type="button" class="btn-draft-doc" id="btnDownloadDraftPanel">
                                Download Draft Surat Fisik (.doc)
                            </button>
                        @endif
                    </div>
                </aside>

                <!-- DAFTAR KARTU MEMANJANG -->
                <div class="services-grid-wrap" id="servicesGrid">

                    @forelse ($allServices as $srv)
                        @php
                            $sSlug = $srv['slug'] ?? '';
                            $sMainCatId = $srv['kategori_utama'] ?? 'lainnya';
                            $sMainCatName = $srv['kategori_utama_nama'] ?? '';
                            $sCatId = $srv['kategori'] ?? '';
                            $sCatName = $srv['kategori_nama'] ?? '';
                            $sJudul = $srv['nama'] ?? '';
                            $sDesc = $srv['deskripsi'] ?? '';
                            $sHukum = $srv['dasar_hukum'] ?? null;
                            $sMetode = $srv['metode'] ?? null;
                            $sKan = !empty($srv['terakreditasi_kan']);
                            $sParams = $srv['parameter'] ?? [];

                            $targetKey = (string) ($srv['action']['target_key'] ?? ($srv['alur'] ?? 'pengujian'));
                            $targetUrl = trim((string) ($externalTargets[$targetKey]['url'] ?? ''));
                            $isActionActive = $externalEnabled && $targetUrl !== '';

                            $paramWords = [];
                            foreach ($sParams as $pItem) {
                                $paramWords[] = ($pItem['nama'] ?? '') . ' ' . ($pItem['metode'] ?? '');
                            }
                            $sKeywords = mb_strtolower($sJudul . ' ' . $sDesc . ' ' . $sMainCatName . ' ' . $sCatName . ' ' . ($sMetode ?? '') . ' ' . implode(' ', $paramWords));
                        @endphp
                        <article class="service-card-item"
                                 data-slug="{{ $sSlug }}"
                                 data-main-category="{{ $sMainCatId }}"
                                 data-category="{{ $sCatId }}"
                                 data-kan="{{ $sKan ? '1' : '0' }}"
                                 data-keywords="{{ $sKeywords }}">

                            <label class="service-check-pill" title="Pilih layanan {{ $sJudul }}">
                                <input type="checkbox"
                                       class="service-select-checkbox"
                                       data-slug="{{ $sSlug }}"
                                       aria-label="Pilih layanan {{ $sJudul }}">
                                <span class="service-check-box" aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </span>
                                <span class="service-check-label">Pilih</span>
                            </label>

                            <div class="service-card-body">
                                <div class="service-card-header">
                                    <div class="service-card-header-left">
                                        <span class="service-category-tag">{{ $sMainCatName }} / {{ $sCatName }}</span>
                                        <div class="service-badges-group">
                                            @if ($sKan)
                                                <span class="badge-kan">Terakreditasi KAN</span>
                                            @endif
                                            @if ($isActionActive)
                                                <span class="badge-status-active">Aktif Online</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <h2 class="service-card-title">{{ $sJudul }}</h2>

                                @if (!empty($sParams))
                                    <div class="service-scope-wrap">
                                        <button type="button"
                                                class="btn-toggle-scope"
                                                data-total="{{ count($sParams) }}"
                                                aria-expanded="false">
                                            <span class="scope-btn-text">Lihat Parameter Uji ({{ count($sParams) }} Parameter)</span>
                                            <span class="scope-btn-icon" aria-hidden="true">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="6 9 12 15 18 9"/>
                                                </svg>
                                            </span>
                                        </button>
                                        <div class="service-scope-content">
                                            <div class="service-scope-title">Parameter &amp; Metode:</div>
                                            <ul class="service-scope-list">
                                                @foreach ($sParams as $param)
                                                    <li>
                                                        <strong>{{ $param['nama'] }}</strong>
                                                        @if (!empty($param['kan']))
                                                            <span class="badge-kan" style="padding: 1px 6px; font-size: 10px;">KAN</span>
                                                        @endif
                                                        <span class="param-sub-meta">
                                                            Metode: {{ !empty($param['metode']) ? $param['metode'] : 'Menunggu konfirmasi' }}
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="service-card-actions">
                                <a href="{{ url('/jenis/' . $sSlug . '/ajukan') }}"
                                   class="service-btn-ajukan {{ $isActionActive ? 'is-active' : 'is-dev' }}">
                                    {{ $srv['action']['label'] ?? 'Ajukan' }}
                                </a>
                            </div>

                        </article>
                    @empty
                        <div class="services-empty-state" style="display: block;">
                            <h3>Belum Ada Data Layanan</h3>
                            <p>Data jenis layanan belum tersedia pada sistem Balai K3 Medan.</p>
                        </div>
                    @endforelse

                    <!-- State Pencarian Kosong (Client-side) -->
                    <div class="services-empty-state" id="serviceEmptySearch">
                        <h3>Layanan Tidak Ditemukan</h3>
                        <p>Tidak ada jenis layanan atau parameter uji yang cocok dengan filter atau kata kunci Anda.</p>
                        <button type="button" class="btn-reset-filter" id="btnResetSearch">Reset Pencarian &amp; Filter</button>
                    </div>

                </div>

                <!-- MENU PAGINATION PER 6 LAYANAN -->
                <nav class="services-pagination-bar" id="servicesPaginationBar" aria-label="Navigasi halaman daftar layanan">
                    <div class="pagination-info" id="paginationInfoText">
                        Halaman <strong>1</strong>
                    </div>
                    <div class="pagination-controls" id="paginationControls"></div>
                </nav>

            </div>
        </div>

        <!-- ==================================================================
             CTA BANNER RESMI & LINK TEMPLATE SURAT GDRIVE
             ================================================================== -->
        @php
            $mailSubject = 'Konsultasi Permohonan Layanan K3 – Balai K3 Medan';
            $mailBody = "Yth. Kepala Balai K3 Medan c.q. Subbagian Tata Usaha,\n\n"
                . "Kami bermaksud berkonsultasi mengenai layanan pengujian K3 / pemeriksaan kesehatan kerja / pelatihan K3.\n\n"
                . "Hormat kami,\n[Nama Pemohon / Instansi / Nomor Kontak]";
            $gmailGeneral = 'https://mail.google.com/mail/?view=cm&fs=1'
                . '&to=' . rawurlencode($fallbackEmail)
                . '&su=' . rawurlencode($mailSubject)
                . '&body=' . rawurlencode($mailBody);
            $mailtoGeneral = 'mailto:' . rawurlencode($fallbackEmail)
                . '?subject=' . rawurlencode($mailSubject)
                . '&body=' . rawurlencode($mailBody);
        @endphp
        <section class="services-cta-box" aria-label="Permohonan Layanan K3">
            <div class="services-cta-text">
                <h3>Membutuhkan Pengujian Teknis atau Pembinaan K3?</h3>
                <p>
                    Pilih satu atau beberapa layanan di atas untuk membuat template email otomatis ke <strong>{{ $fallbackEmail }}</strong> dan mengunduh template surat permohonan fisik.
                </p>
            </div>
            <div class="services-cta-actions">
                @if ($gdriveTemplateUrl !== '')
                    <a href="{{ $gdriveTemplateUrl }}" target="_blank" rel="noopener noreferrer" class="btn-draft-doc" style="text-decoration:none;">
                        Template Surat Fisik (GDrive)
                    </a>
                @endif
                <a href="{{ $gmailGeneral }}" target="_blank" rel="noopener noreferrer" class="services-cta-btn">
                    Kirim via Gmail TU
                </a>
            </div>
        </section>

    </div>
</div>

<!-- FLOATING BOTTOM SELECTION DOCK -->
<div class="service-selection-dock" id="serviceSelectionDock" role="region" aria-label="Ringkasan layanan terpilih">
    <div class="dock-info">
        <span class="dock-count-badge"><span id="dockCountNum">0</span> Dipilih</span>
        <span class="dock-summary-text" id="dockSummaryText">Belum ada layanan dipilih</span>
    </div>
    <div class="dock-actions">
        <button type="button" class="dock-btn-clear" id="btnClearDock">Kosongkan</button>
        <button type="button" class="dock-btn-proceed" id="btnOpenOrderModalDock">
            <span>Format Gmail &amp; Surat</span>
        </button>
    </div>
</div>

<!-- MODAL PERMOHONAN LAYANAN: TEMPLATE GMAIL & LINK GOOGLE DRIVE -->
<div class="order-modal-backdrop" id="serviceOrderModal" data-lenis-prevent role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
    <div class="order-modal-dialog">
        <div class="order-modal-header">
            <div>
                <h2 id="orderModalTitle">Permohonan Layanan K3</h2>
                <p>Tujuan: <strong>{{ $fallbackEmail }}</strong></p>
            </div>
            <button type="button" class="order-modal-close" id="btnCloseOrderModal" aria-label="Tutup dialog">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="order-modal-body">
            <!-- Langkah 1: Layanan Terpilih -->
            <div class="order-step-box">
                <h3 class="order-step-title">1. Layanan K3 yang Dipilih (<span id="modalSelectedCount">0</span>)</h3>
                <div class="service-cart-chips" id="modalSelectedChips" style="margin-bottom:0;"></div>
            </div>

            <!-- Langkah 2: Template Surat Fisik -->
            <div class="order-step-box gdrive-box">
                <h3 class="order-step-title">2. Template Surat Permohonan</h3>
                <div class="gdrive-actions-row">
                    @if ($gdriveTemplateUrl !== '')
                        <a href="{{ $gdriveTemplateUrl }}" target="_blank" rel="noopener noreferrer" class="btn-gdrive-link" id="btnGdriveDownload">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span>Template Surat</span>
                        </a>
                    @else
                        <button type="button" class="btn-gdrive-link" id="btnGdriveNotice">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span>Template Surat</span>
                        </button>
                    @endif
                    <button type="button" class="btn-draft-doc" id="btnDownloadDraftDoc">
                        Unduh Draft (.doc)
                    </button>
                </div>
            </div>

            <!-- Langkah 3: Data Pemohon & Template Gmail -->
            <div class="order-step-box">
                <h3 class="order-step-title">3. Lengkapi Data Pemohon &amp; Preview Template Gmail</h3>
                <div class="order-form-grid">
                    <div class="order-field">
                        <label for="orderCompanyInput">Nama Perusahaan / Instansi</label>
                        <input type="text" id="orderCompanyInput" placeholder="Contoh: PT Nusantara Industri" autocomplete="organization">
                    </div>
                    <div class="order-field">
                        <label for="orderPicInput">Nama Pemohon / PIC</label>
                        <input type="text" id="orderPicInput" placeholder="Contoh: Budi Santoso" autocomplete="name">
                    </div>
                    <div class="order-field">
                        <label for="orderJabatanInput">Jabatan</label>
                        <input type="text" id="orderJabatanInput" placeholder="Contoh: HSE / HRD Manager">
                    </div>
                    <div class="order-field">
                        <label for="orderPhoneInput">No. Telepon / WhatsApp</label>
                        <input type="text" id="orderPhoneInput" placeholder="Contoh: 0812-xxxx-xxxx" autocomplete="tel">
                    </div>
                    <div class="order-field full">
                        <label for="orderAddressInput">Alamat Lokasi Pengujian / Instansi</label>
                        <input type="text" id="orderAddressInput" placeholder="Contoh: Jl. ... Kab./Kota ..., Sumatera Utara">
                    </div>
                    <div class="order-field full">
                        <label for="orderNotesInput">Rencana Jadwal / Keterangan Tambahan</label>
                        <input type="text" id="orderNotesInput" placeholder="Contoh: Rencana pelaksanaan minggu ke-2 bulan ini, jumlah titik/peserta ...">
                    </div>
                </div>

                <div class="gmail-preview-wrap">
                    <div class="gmail-preview-meta">
                        <div><strong>Kepada (Gmail TU):</strong> {{ $fallbackEmail }}</div>
                        <div><strong>Subjek:</strong> <span id="gmailSubjectPreview">Permohonan Layanan K3 – Balai K3 Medan</span></div>
                    </div>
                    <textarea class="gmail-preview-text" id="gmailTemplatePreview" readonly aria-label="Preview isi template email Gmail"></textarea>
                </div>
            </div>
        </div>

        <div class="order-modal-footer">
            <button type="button" class="btn-reset-filter" id="btnAddMoreServices">Pilih Lain</button>
            <div class="order-send-actions">
                <button type="button" class="btn-copy-template" id="btnCopyGmailTemplate">Salin</button>
                <a href="{{ $mailtoGeneral }}" id="cartMailtoBtn" class="btn-copy-template" style="text-decoration:none;" target="_blank" rel="noopener noreferrer">
                    Email
                </a>
                <a href="{{ $gmailGeneral }}" id="btnSendGmail" class="btn-gmail-send" target="_blank" rel="noopener noreferrer">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                    <span>Kirim Gmail</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     SCRIPT FILTER, CHECKBOX MULTI-SELECT, TEMPLATE GMAIL & DRAFT SURAT
     ========================================================================== -->
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('serviceSearchInput');
    const kanCheckbox = document.getElementById('kanFilterCheckbox');
    const mainTabButtons = document.querySelectorAll('.service-main-tab-btn');
    const subTabButtons = document.querySelectorAll('.service-sub-tab-btn');
    const serviceCards = document.querySelectorAll('.service-card-item');
    const emptyState = document.getElementById('serviceEmptySearch');
    const countDisplay = document.getElementById('serviceCountDisplay');
    const btnResetSearch = document.getElementById('btnResetSearch');
    const btnResetSidebar = document.getElementById('btnResetSidebar');
    const btnClearSearchInput = document.getElementById('btnClearSearchInput');
    const activeFilterSummary = document.getElementById('activeFilterSummary');
    const paginationBar = document.getElementById('servicesPaginationBar');
    const paginationInfoText = document.getElementById('paginationInfoText');
    const paginationControls = document.getElementById('paginationControls');

    const cartPanel = document.getElementById('serviceCartPanel');
    const cartCountLabel = document.getElementById('cartCountLabel');
    const cartChipsContainer = document.getElementById('cartChipsContainer');
    const cartMailtoBtn = document.getElementById('cartMailtoBtn');
    const btnClearCart = document.getElementById('btnClearCart');

    const topSelectedCount = document.getElementById('topSelectedCount');
    const btnSelectVisible = document.getElementById('btnSelectVisible');
    const btnClearSelectionTop = document.getElementById('btnClearSelectionTop');
    const btnOpenOrderModalTop = document.getElementById('btnOpenOrderModalTop');
    const btnOpenOrderModalPanel = document.getElementById('btnOpenOrderModalPanel');
    const btnOpenOrderModalDock = document.getElementById('btnOpenOrderModalDock');
    const btnClearDock = document.getElementById('btnClearDock');

    const selectionDock = document.getElementById('serviceSelectionDock');
    const dockCountNum = document.getElementById('dockCountNum');
    const dockSummaryText = document.getElementById('dockSummaryText');

    const orderModal = document.getElementById('serviceOrderModal');
    const btnCloseOrderModal = document.getElementById('btnCloseOrderModal');
    const btnAddMoreServices = document.getElementById('btnAddMoreServices');
    const modalSelectedCount = document.getElementById('modalSelectedCount');
    const modalSelectedChips = document.getElementById('modalSelectedChips');
    const gmailSubjectPreview = document.getElementById('gmailSubjectPreview');
    const gmailTemplatePreview = document.getElementById('gmailTemplatePreview');
    const btnSendGmail = document.getElementById('btnSendGmail');
    const btnCopyGmailTemplate = document.getElementById('btnCopyGmailTemplate');
    const btnDownloadDraftDoc = document.getElementById('btnDownloadDraftDoc');
    const btnDownloadDraftPanel = document.getElementById('btnDownloadDraftPanel');
    const btnGdriveNotice = document.getElementById('btnGdriveNotice');
    const gdriveNoticeMsg = document.getElementById('gdriveNoticeMsg');

    const inputCompany = document.getElementById('orderCompanyInput');
    const inputPic = document.getElementById('orderPicInput');
    const inputJabatan = document.getElementById('orderJabatanInput');
    const inputPhone = document.getElementById('orderPhoneInput');
    const inputAddress = document.getElementById('orderAddressInput');
    const inputNotes = document.getElementById('orderNotesInput');

    const fallbackEmail = @json($fallbackEmail);
    const gdriveTemplateUrl = @json($gdriveTemplateUrl);
    const catalogIndex = @json(collect($allServices)->mapWithKeys(fn($s) => [$s['slug'] => $s['nama']])->all());
    const catalogCategoryIndex = @json(collect($allServices)->mapWithKeys(fn($s) => [$s['slug'] => ($s['kategori_nama'] ?? ($s['kategori'] ?? ''))])->all());
    const allowedSlugs = Object.keys(catalogIndex);
    const CART_KEY = 'balaik3_service_cart_v1';
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const PAGE_SIZE = 6;
    let currentMainCategory = @json($activeMainCategory);
    let currentCategory = @json($activeCategory);
    let onlyKan = @json((bool) $onlyKan);
    let currentPage = Math.max(1, parseInt(new URLSearchParams(window.location.search).get('page') || '1', 10) || 1);
    let searchTimer = null;

    function syncSubcategoryVisibility() {
        subTabButtons.forEach(btn => {
            const subId = btn.getAttribute('data-category') || '';
            const parentId = btn.getAttribute('data-parent') || 'all';
            const visible = (subId === 'all') || (currentMainCategory === 'all') || (parentId === currentMainCategory);
            btn.style.display = visible ? 'flex' : 'none';
        });
    }

    function loadCart() {
        try {
            const raw = localStorage.getItem(CART_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            if (!Array.isArray(parsed)) return [];
            return parsed.filter(slug => typeof slug === 'string' && allowedSlugs.includes(slug));
        } catch (e) {
            return [];
        }
    }

    function saveCart(slugs) {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(slugs));
        } catch (e) {}
    }

    function setSlugSelected(slug, isSelected) {
        if (!allowedSlugs.includes(slug)) return;
        const current = loadCart();
        const exists = current.includes(slug);
        if (isSelected && !exists) {
            saveCart(current.concat([slug]));
        } else if (!isSelected && exists) {
            saveCart(current.filter(item => item !== slug));
        }
        renderCart();
    }

    function toggleSlug(slug) {
        if (!allowedSlugs.includes(slug)) return;
        const current = loadCart();
        setSlugSelected(slug, !current.includes(slug));
    }

    function getApplicantData() {
        return {
            company: (inputCompany ? inputCompany.value.trim() : '') || '[Nama Perusahaan / Instansi]',
            pic: (inputPic ? inputPic.value.trim() : '') || '[Nama Pemohon / PIC]',
            jabatan: (inputJabatan ? inputJabatan.value.trim() : '') || '[Jabatan]',
            phone: (inputPhone ? inputPhone.value.trim() : '') || '[No. Telepon / WhatsApp]',
            address: (inputAddress ? inputAddress.value.trim() : '') || '[Alamat Lokasi Pengujian / Instansi]',
            notes: (inputNotes ? inputNotes.value.trim() : '') || '[Rencana Jadwal / Jumlah Titik atau Peserta]'
        };
    }

    function padCell(text, width) {
        const str = String(text ?? '');
        return str.length >= width ? str : str + ' '.repeat(width - str.length);
    }

    function buildServicesAsciiTable(items) {
        const rows = items.length > 0
            ? items.map((slug, idx) => ({
                no: String(idx + 1),
                name: String(catalogIndex[slug] || slug),
                cat: String(catalogCategoryIndex[slug] || '-')
            }))
            : [{ no: '1', name: '[Pilih minimal 1 jenis layanan K3]', cat: '-' }];

        const noWidth = Math.max(2, ...rows.map(r => r.no.length));
        const nameWidth = Math.max(25, ...rows.map(r => r.name.length));
        const catWidth = Math.max(12, ...rows.map(r => r.cat.length));

        const sep = '+-' + '-'.repeat(noWidth) + '-+-' + '-'.repeat(nameWidth) + '-+-' + '-'.repeat(catWidth) + '-+';
        const header = '| ' + padCell('No', noWidth) + ' | ' + padCell('Jenis Layanan / Parameter', nameWidth) + ' | ' + padCell('Kategori', catWidth) + ' |';
        const bodyRows = rows.map(r =>
            '| ' + padCell(r.no, noWidth) + ' | ' + padCell(r.name, nameWidth) + ' | ' + padCell(r.cat, catWidth) + ' |'
        );

        return [sep, header, sep, ...bodyRows, sep];
    }

    function buildEmailPayload(items) {
        const data = getApplicantData();
        const count = items.length;
        const serviceTableLines = buildServicesAsciiTable(items);

        const subject = count > 0
            ? 'Permohonan Layanan K3 (' + count + ' Layanan) – ' + data.company
            : 'Permohonan Layanan K3 – ' + data.company;

        const gdriveLine = gdriveTemplateUrl
            ? 'Link Template Surat Fisik (Google Drive): ' + gdriveTemplateUrl
            : 'Lampiran: Surat Permohonan Fisik resmi (diisi, ditandatangani, dan distempel instansi).';

        const body = [
            'Kepada Yth.',
            'Kepala Balai Keselamatan dan Kesehatan Kerja Medan',
            'c.q. Subbagian Tata Usaha (' + fallbackEmail + ')',
            'Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244',
            '',
            'Dengan hormat,',
            '',
            'Bersama ini kami mengajukan permohonan layanan K3 pada Balai Keselamatan dan Kesehatan Kerja Medan dengan rincian sebagai berikut:',
            '',
            'A. DATA PEMOHON / INSTANSI',
            '- Nama Perusahaan/Instansi : ' + data.company,
            '- Nama Pemohon / PIC       : ' + data.pic,
            '- Jabatan                  : ' + data.jabatan,
            '- No. Telepon / WhatsApp   : ' + data.phone,
            '- Alamat Lokasi            : ' + data.address,
            '',
            'B. JENIS LAYANAN / PARAMETER YANG DIPILIH (' + count + ' Layanan)',
            ...serviceTableLines,
            '',
            'C. RENCANA JADWAL / KETERANGAN TAMBAHAN',
            data.notes,
            '',
            'Sebagai kelengkapan administrasi, bersama email ini turut kami lampirkan Surat Permohonan Fisik yang telah diisi dan ditandatangani.',
            gdriveLine,
            '',
            'Demikian permohonan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.',
            '',
            'Hormat kami,',
            data.pic,
            data.company
        ].join("\n");

        const htmlRows = (count > 0
            ? items.map((slug, idx) => ({
                no: idx + 1,
                name: catalogIndex[slug] || slug,
                cat: catalogCategoryIndex[slug] || '-'
            }))
            : [{ no: 1, name: '[Pilih minimal 1 jenis layanan K3]', cat: '-' }]
        ).map(r =>
            '<tr>'
            + '<td style="border:1px solid #cbd5e1;padding:6px 10px;text-align:center;">' + escapeDocHtml(r.no) + '</td>'
            + '<td style="border:1px solid #cbd5e1;padding:6px 10px;">' + escapeDocHtml(r.name) + '</td>'
            + '<td style="border:1px solid #cbd5e1;padding:6px 10px;">' + escapeDocHtml(r.cat) + '</td>'
            + '</tr>'
        ).join('');

        const htmlBody = [
            '<div style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#0f172a;line-height:1.55;">',
            '<p>Kepada Yth.<br>Kepala Balai Keselamatan dan Kesehatan Kerja Medan<br>c.q. Subbagian Tata Usaha (' + escapeDocHtml(fallbackEmail) + ')<br>Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244</p>',
            '<p>Dengan hormat,</p>',
            '<p>Bersama ini kami mengajukan permohonan layanan K3 pada Balai Keselamatan dan Kesehatan Kerja Medan dengan rincian sebagai berikut:</p>',
            '<p><strong>A. DATA PEMOHON / INSTANSI</strong></p>',
            '<table style="border-collapse:collapse;margin-bottom:12px;font-size:13px;">',
            '<tr><td style="padding:3px 10px 3px 0;">Nama Perusahaan/Instansi</td><td style="padding:3px 6px;">:</td><td style="padding:3px 0;">' + escapeDocHtml(data.company) + '</td></tr>',
            '<tr><td style="padding:3px 10px 3px 0;">Nama Pemohon / PIC</td><td style="padding:3px 6px;">:</td><td style="padding:3px 0;">' + escapeDocHtml(data.pic) + '</td></tr>',
            '<tr><td style="padding:3px 10px 3px 0;">Jabatan</td><td style="padding:3px 6px;">:</td><td style="padding:3px 0;">' + escapeDocHtml(data.jabatan) + '</td></tr>',
            '<tr><td style="padding:3px 10px 3px 0;">No. Telepon / WhatsApp</td><td style="padding:3px 6px;">:</td><td style="padding:3px 0;">' + escapeDocHtml(data.phone) + '</td></tr>',
            '<tr><td style="padding:3px 10px 3px 0;">Alamat Lokasi</td><td style="padding:3px 6px;">:</td><td style="padding:3px 0;">' + escapeDocHtml(data.address) + '</td></tr>',
            '</table>',
            '<p><strong>B. JENIS LAYANAN / PARAMETER YANG DIPILIH (' + escapeDocHtml(count) + ' Layanan)</strong></p>',
            '<table style="border-collapse:collapse;width:100%;max-width:680px;margin-bottom:12px;font-size:13px;">',
            '<thead><tr style="background:#09377D;color:#ffffff;">',
            '<th style="border:1px solid #09377D;padding:7px 10px;text-align:center;width:44px;">No</th>',
            '<th style="border:1px solid #09377D;padding:7px 10px;text-align:left;">Jenis Layanan / Parameter</th>',
            '<th style="border:1px solid #09377D;padding:7px 10px;text-align:left;">Kategori</th>',
            '</tr></thead>',
            '<tbody>' + htmlRows + '</tbody>',
            '</table>',
            '<p><strong>C. RENCANA JADWAL / KETERANGAN TAMBAHAN</strong><br>' + escapeDocHtml(data.notes) + '</p>',
            '<p>Sebagai kelengkapan administrasi, bersama email ini turut kami lampirkan Surat Permohonan Fisik yang telah diisi dan ditandatangani.<br>' + escapeDocHtml(gdriveLine) + '</p>',
            '<p>Demikian permohonan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>',
            '<p>Hormat kami,<br><strong>' + escapeDocHtml(data.pic) + '</strong><br>' + escapeDocHtml(data.company) + '</p>',
            '</div>'
        ].join('');

        return { subject, body, htmlBody };
    }

    function updateEmailTemplates(items) {
        const payload = buildEmailPayload(items);
        if (gmailSubjectPreview) {
            gmailSubjectPreview.textContent = payload.subject;
        }
        if (gmailTemplatePreview) {
            gmailTemplatePreview.value = payload.body;
        }

        const gmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1'
            + '&to=' + encodeURIComponent(fallbackEmail)
            + '&su=' + encodeURIComponent(payload.subject)
            + '&body=' + encodeURIComponent(payload.body);

        const mailtoUrl = 'mailto:' + encodeURIComponent(fallbackEmail)
            + '?subject=' + encodeURIComponent(payload.subject)
            + '&body=' + encodeURIComponent(payload.body);

        if (btnSendGmail) {
            btnSendGmail.href = gmailUrl;
        }
        if (cartMailtoBtn) {
            cartMailtoBtn.href = mailtoUrl;
        }
    }

    function renderChipsInto(container, items) {
        if (!container) return;
        container.textContent = '';
        if (items.length === 0) {
            const emptyMsg = document.createElement('span');
            emptyMsg.style.fontSize = '12.5px';
            emptyMsg.style.color = '#64748b';
            emptyMsg.textContent = 'Belum ada layanan yang dipilih. Tutup dialog ini dan klik kartu layanan untuk memilih.';
            container.appendChild(emptyMsg);
            return;
        }
        items.forEach(slug => {
            const chip = document.createElement('span');
            chip.className = 'cart-chip-item';

            const label = document.createElement('span');
            label.textContent = catalogIndex[slug] || slug;
            chip.appendChild(label);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'cart-chip-remove';
            removeBtn.setAttribute('aria-label', 'Hapus ' + (catalogIndex[slug] || slug));
            removeBtn.textContent = 'x';
            removeBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const updated = loadCart().filter(item => item !== slug);
                saveCart(updated);
                renderCart();
            });
            chip.appendChild(removeBtn);

            container.appendChild(chip);
        });
    }

    function updateSelectVisibleButton() {
        if (!btnSelectVisible) return;
        const items = loadCart();
        const visibleSlugs = Array.from(serviceCards)
            .filter(c => c.style.display !== 'none')
            .map(c => c.getAttribute('data-slug') || '')
            .filter(Boolean);
        const allVisibleSelected = visibleSlugs.length > 0 && visibleSlugs.every(s => items.includes(s));
        btnSelectVisible.textContent = allVisibleSelected ? 'Batal Pilih Tampil' : 'Pilih Semua Tampil';
    }

    function renderCart() {
        const items = loadCart();
        if (cartCountLabel) cartCountLabel.textContent = items.length;
        if (topSelectedCount) topSelectedCount.textContent = items.length;
        if (dockCountNum) dockCountNum.textContent = items.length;
        if (modalSelectedCount) modalSelectedCount.textContent = items.length;

        if (cartPanel) {
            cartPanel.classList.toggle('has-items', items.length > 0);
        }
        if (btnClearSelectionTop) {
            btnClearSelectionTop.style.display = items.length > 0 ? 'inline-flex' : 'none';
        }
        if (selectionDock) {
            selectionDock.classList.toggle('is-visible', items.length > 0);
        }
        if (dockSummaryText) {
            if (items.length === 0) {
                dockSummaryText.textContent = 'Belum ada layanan dipilih';
            } else if (items.length === 1) {
                dockSummaryText.textContent = catalogIndex[items[0]] || items[0];
            } else {
                dockSummaryText.textContent = (catalogIndex[items[0]] || items[0]) + ' + ' + (items.length - 1) + ' layanan lainnya';
            }
        }

        renderChipsInto(cartChipsContainer, items);
        renderChipsInto(modalSelectedChips, items);
        updateEmailTemplates(items);

        serviceCards.forEach(card => {
            const slug = card.getAttribute('data-slug') || '';
            const exists = items.includes(slug);
            card.classList.toggle('is-selected', exists);

            const cb = card.querySelector('.service-select-checkbox');
            if (cb) cb.checked = exists;

            const lbl = card.querySelector('.service-check-label');
            if (lbl) lbl.textContent = exists ? 'Dipilih' : 'Pilih';
        });

        updateSelectVisibleButton();
    }

    function openOrderModal() {
        if (!orderModal) return;
        updateEmailTemplates(loadCart());
        orderModal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeOrderModal() {
        if (!orderModal) return;
        orderModal.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    function escapeDocHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function downloadDraftWordDoc() {
        const items = loadCart();
        const data = getApplicantData();
        const listHtml = items.length > 0
            ? items.map((slug, idx) => '<li>' + escapeDocHtml(catalogIndex[slug] || slug) + '</li>').join('')
            : '<li>[Tuliskan jenis layanan K3 yang diajukan]</li>';

        const docHtml = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Surat Permohonan Layanan K3</title>'
            + '<style>body{font-family:Calibri,Arial,sans-serif;font-size:11.5pt;line-height:1.5;color:#111;}'
            + 'h2{text-align:center;margin:0 0 4px;}p.kop{text-align:center;border-bottom:2px solid #000;padding-bottom:8px;margin-bottom:18px;}'
            + 'table{border-collapse:collapse;width:100%;margin:10px 0;}td{padding:4px 6px;vertical-align:top;}'
            + '.ttd{margin-top:36px;width:45%;margin-left:auto;text-align:left;}</style></head><body>'
            + '<h2>[KOP SURAT PERUSAHAAN / INSTANSI]</h2>'
            + '<p class="kop">[Alamat Lengkap Perusahaan | Telepon | Email]</p>'
            + '<p>Nomor &nbsp;&nbsp;: [Nomor Surat]<br>Lampiran : 1 (Satu) Berkas<br>Hal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <strong>Permohonan Layanan K3 Balai Keselamatan dan Kesehatan Kerja Medan</strong></p>'
            + '<p>Kepada Yth.<br><strong>Kepala Balai Keselamatan dan Kesehatan Kerja Medan</strong><br>Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244<br>Email: ' + escapeDocHtml(fallbackEmail) + '</p>'
            + '<p>Dengan hormat,</p>'
            + '<p>Sehubungan dengan pemenuhan norma Keselamatan dan Kesehatan Kerja (K3) di lingkungan kerja kami, bersama ini kami mengajukan permohonan layanan pada Balai Keselamatan dan Kesehatan Kerja Medan dengan rincian sebagai berikut:</p>'
            + '<table>'
            + '<tr><td width="34%">Nama Perusahaan / Instansi</td><td>: ' + escapeDocHtml(data.company) + '</td></tr>'
            + '<tr><td>Nama Pemohon / PIC</td><td>: ' + escapeDocHtml(data.pic) + '</td></tr>'
            + '<tr><td>Jabatan</td><td>: ' + escapeDocHtml(data.jabatan) + '</td></tr>'
            + '<tr><td>No. Telepon / WhatsApp</td><td>: ' + escapeDocHtml(data.phone) + '</td></tr>'
            + '<tr><td>Alamat Lokasi Pelaksanaan</td><td>: ' + escapeDocHtml(data.address) + '</td></tr>'
            + '<tr><td>Rencana Jadwal / Catatan</td><td>: ' + escapeDocHtml(data.notes) + '</td></tr>'
            + '</table>'
            + '<p><strong>Jenis Layanan K3 yang Diajukan:</strong></p>'
            + '<ol>' + listHtml + '</ol>'
            + '<p>Demikian surat permohonan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>'
            + '<div class="ttd"><p>[Kota], [Tanggal Surat]<br>Hormat kami,<br><br><br><br><strong>' + escapeDocHtml(data.pic) + '</strong><br>' + escapeDocHtml(data.jabatan) + '<br>' + escapeDocHtml(data.company) + '</p></div>'
            + '</body></html>';

        const blob = new Blob(['\ufeff', docHtml], { type: 'application/msword' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'Template-Surat-Permohonan-BalaiK3Medan.doc';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function updateFilterStatusUI(query) {
        const hasFilter = (currentMainCategory !== 'all') || (currentCategory !== 'all') || onlyKan || (query !== '');
        if (btnResetSidebar) {
            btnResetSidebar.style.display = hasFilter ? 'inline-flex' : 'none';
        }
        if (btnClearSearchInput) {
            btnClearSearchInput.classList.toggle('is-visible', query !== '');
        }
        if (activeFilterSummary) {
            const parts = [];
            const activeMainBtn = Array.from(mainTabButtons).find(b => b.getAttribute('data-main-category') === currentMainCategory);
            const activeSubBtn = Array.from(subTabButtons).find(b => b.getAttribute('data-category') === currentCategory);
            if (currentMainCategory !== 'all' && activeMainBtn) {
                parts.push('Bidang: ' + activeMainBtn.textContent.trim());
            }
            if (currentCategory !== 'all' && activeSubBtn) {
                parts.push('Subkategori: ' + activeSubBtn.textContent.trim());
            }
            if (onlyKan) {
                parts.push('Hanya Terakreditasi KAN');
            }
            if (query !== '') {
                parts.push('Kata kunci: "' + query + '"');
            }
            activeFilterSummary.textContent = parts.length > 0
                ? 'Filter aktif: ' + parts.join(' | ')
                : 'Filter aktif: Semua Layanan | Klik kotak centang atau kartu untuk memilih 1 atau banyak layanan';
        }
    }

    function resetAllFilters() {
        if (searchInput) searchInput.value = '';
        if (kanCheckbox) kanCheckbox.checked = false;
        onlyKan = false;
        currentMainCategory = 'all';
        currentCategory = 'all';
        mainTabButtons.forEach(b => {
            const isAll = (b.getAttribute('data-main-category') === 'all');
            b.classList.toggle('active', isAll);
            b.setAttribute('aria-selected', isAll ? 'true' : 'false');
        });
        subTabButtons.forEach(b => {
            const isAll = (b.getAttribute('data-category') === 'all');
            b.classList.toggle('active', isAll);
            b.setAttribute('aria-selected', isAll ? 'true' : 'false');
        });
        syncSubcategoryVisibility();
        applyFilterAndSearch(false);
    }

    function renderPagination(totalMatching, totalPages, startIdx, endIdx) {
        if (!paginationBar || !paginationControls || !paginationInfoText) return;

        if (totalMatching === 0) {
            paginationBar.style.display = 'none';
            return;
        }

        paginationBar.style.display = 'flex';
        const fromNum = startIdx + 1;
        const toNum = Math.min(endIdx, totalMatching);
        paginationInfoText.innerHTML = 'Menampilkan <strong>' + fromNum + '-' + toNum + '</strong> dari <strong>' + totalMatching + '</strong> layanan | Halaman <strong>' + currentPage + '</strong> dari <strong>' + totalPages + '</strong>';

        paginationControls.textContent = '';

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'page-btn';
        prevBtn.textContent = 'Sebelumnya';
        prevBtn.disabled = currentPage <= 1;
        prevBtn.addEventListener('click', function() {
            if (currentPage > 1) {
                currentPage--;
                applyFilterAndSearch(true, true);
            }
        });
        paginationControls.appendChild(prevBtn);

        for (let p = 1; p <= totalPages; p++) {
            const pBtn = document.createElement('button');
            pBtn.type = 'button';
            pBtn.className = 'page-btn' + (p === currentPage ? ' active' : '');
            pBtn.textContent = String(p);
            pBtn.setAttribute('aria-label', 'Halaman ' + p);
            if (p === currentPage) {
                pBtn.setAttribute('aria-current', 'page');
            }
            pBtn.addEventListener('click', function() {
                if (currentPage !== p) {
                    currentPage = p;
                    applyFilterAndSearch(true, true);
                }
            });
            paginationControls.appendChild(pBtn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'page-btn';
        nextBtn.textContent = 'Berikutnya';
        nextBtn.disabled = currentPage >= totalPages;
        nextBtn.addEventListener('click', function() {
            if (currentPage < totalPages) {
                currentPage++;
                applyFilterAndSearch(true, true);
            }
        });
        paginationControls.appendChild(nextBtn);
    }

    function applyFilterAndSearch(keepPage = false, scrollToTop = false) {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        if (!keepPage) {
            currentPage = 1;
        }

        const matchingCards = [];
        serviceCards.forEach(card => {
            const cardMainCat = card.getAttribute('data-main-category') || '';
            const cardCat = card.getAttribute('data-category') || '';
            const cardKan = card.getAttribute('data-kan') === '1';
            const cardKeywords = (card.getAttribute('data-keywords') || '').toLowerCase();
            const textContent = card.innerText.toLowerCase();

            const matchesMainCategory = (currentMainCategory === 'all') || (cardMainCat === currentMainCategory);
            const matchesCategory = (currentCategory === 'all') || (cardCat === currentCategory);
            const matchesKan = !onlyKan || cardKan;
            const matchesSearch = !query || textContent.includes(query) || cardKeywords.includes(query);

            if (matchesMainCategory && matchesCategory && matchesKan && matchesSearch) {
                matchingCards.push(card);
            } else {
                card.style.display = 'none';
            }
        });

        const totalMatching = matchingCards.length;
        const totalPages = Math.max(1, Math.ceil(totalMatching / PAGE_SIZE));
        currentPage = Math.min(Math.max(1, currentPage), totalPages);
        const startIdx = (currentPage - 1) * PAGE_SIZE;
        const endIdx = startIdx + PAGE_SIZE;

        const visibleCards = [];
        matchingCards.forEach((card, idx) => {
            if (idx >= startIdx && idx < endIdx) {
                card.style.display = 'grid';
                card.style.opacity = '1';
                card.style.transform = 'none';
                visibleCards.push(card);
            } else {
                card.style.display = 'none';
            }
        });

        if (countDisplay) countDisplay.textContent = visibleCards.length + ' (' + totalMatching + ' cocok)';
        if (emptyState) emptyState.style.display = (totalMatching === 0) ? 'block' : 'none';
        renderPagination(totalMatching, totalPages, startIdx, endIdx);
        updateFilterStatusUI(query);
        updateSelectVisibleButton();

        if (!prefersReducedMotion && visibleCards.length > 0 && typeof Motion !== 'undefined') {
            try {
                Motion.animate(
                    visibleCards,
                    { opacity: [0, 1], y: [8, 0] },
                    {
                        duration: 0.24,
                        delay: typeof Motion.stagger === 'function' ? Motion.stagger(0.025) : 0
                    }
                );
            } catch (err) {}
        }

        const url = new URL(window.location);
        if (currentMainCategory !== 'all') url.searchParams.set('kelompok', currentMainCategory);
        else url.searchParams.delete('kelompok');
        if (currentCategory !== 'all') url.searchParams.set('kategori', currentCategory);
        else url.searchParams.delete('kategori');
        if (onlyKan) url.searchParams.set('kan', '1');
        else url.searchParams.delete('kan');
        if (query) url.searchParams.set('q', query);
        else url.searchParams.delete('q');
        if (currentPage > 1) url.searchParams.set('page', String(currentPage));
        else url.searchParams.delete('page');
        window.history.replaceState({}, '', url);

        if (scrollToTop) {
            const gridEl = document.getElementById('servicesGrid');
            if (gridEl) {
                const topY = gridEl.getBoundingClientRect().top + window.scrollY - 120;
                if (window.lenis) {
                    window.lenis.scrollTo(Math.max(0, topY), { duration: 0.7 });
                } else {
                    window.scrollTo({ top: Math.max(0, topY), behavior: 'smooth' });
                }
            }
        }
    }

    mainTabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            mainTabButtons.forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');

            currentMainCategory = this.getAttribute('data-main-category') || 'all';
            currentCategory = 'all';
            subTabButtons.forEach(sb => {
                const isAll = (sb.getAttribute('data-category') === 'all');
                sb.classList.toggle('active', isAll);
                sb.setAttribute('aria-selected', isAll ? 'true' : 'false');
            });
            syncSubcategoryVisibility();
            applyFilterAndSearch();
        });
    });

    subTabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            subTabButtons.forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');

            currentCategory = this.getAttribute('data-category') || 'all';
            applyFilterAndSearch();
        });
    });

    if (kanCheckbox) {
        kanCheckbox.addEventListener('change', function() {
            onlyKan = this.checked;
            applyFilterAndSearch();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(applyFilterAndSearch, 180);
        });
    }

    if (btnClearSearchInput) {
        btnClearSearchInput.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            applyFilterAndSearch();
        });
    }

    if (btnResetSearch) {
        btnResetSearch.addEventListener('click', resetAllFilters);
    }

    if (btnResetSidebar) {
        btnResetSidebar.addEventListener('click', resetAllFilters);
    }

    document.querySelectorAll('.btn-toggle-scope').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const wrap = this.closest('.service-scope-wrap');
            if (!wrap) return;

            const isOpen = wrap.classList.toggle('is-open');
            this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            const textEl = this.querySelector('.scope-btn-text');
            const total = this.getAttribute('data-total') || '';

            if (textEl) {
                textEl.textContent = isOpen
                    ? 'Sembunyikan Parameter Uji'
                    : (total ? 'Lihat Parameter Uji (' + total + ' Parameter)' : 'Lihat Parameter Uji');
            }
        });
    });

    // Klik checkbox langsung
    document.querySelectorAll('.service-select-checkbox').forEach(cb => {
        cb.addEventListener('change', function(e) {
            e.stopPropagation();
            const slug = this.getAttribute('data-slug') || '';
            setSlugSelected(slug, this.checked);
        });
    });

    // Klik area kartu untuk memilih/batal memilih (kecuali tombol/link/parameter di dalamnya)
    serviceCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.closest('a, button, input, label.service-check-pill, .service-scope-wrap')) {
                return;
            }
            const slug = this.getAttribute('data-slug') || '';
            toggleSlug(slug);
        });
    });

    if (btnSelectVisible) {
        btnSelectVisible.addEventListener('click', function() {
            const current = loadCart();
            const visibleSlugs = Array.from(serviceCards)
                .filter(c => c.style.display !== 'none')
                .map(c => c.getAttribute('data-slug') || '')
                .filter(slug => allowedSlugs.includes(slug));
            const allSelected = visibleSlugs.length > 0 && visibleSlugs.every(s => current.includes(s));

            let updated;
            if (allSelected) {
                updated = current.filter(s => !visibleSlugs.includes(s));
            } else {
                updated = Array.from(new Set(current.concat(visibleSlugs)));
            }
            saveCart(updated);
            renderCart();
        });
    }

    [btnClearCart, btnClearSelectionTop, btnClearDock].forEach(btn => {
        if (btn) {
            btn.addEventListener('click', function() {
                saveCart([]);
                renderCart();
            });
        }
    });

    [btnOpenOrderModalTop, btnOpenOrderModalPanel, btnOpenOrderModalDock].forEach(btn => {
        if (btn) {
            btn.addEventListener('click', openOrderModal);
        }
    });

    if (btnCloseOrderModal) btnCloseOrderModal.addEventListener('click', closeOrderModal);
    if (btnAddMoreServices) btnAddMoreServices.addEventListener('click', closeOrderModal);
    if (orderModal) {
        orderModal.addEventListener('click', function(e) {
            if (e.target === orderModal) closeOrderModal();
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && orderModal && orderModal.classList.contains('is-open')) {
            closeOrderModal();
        }
    });

    [inputCompany, inputPic, inputJabatan, inputPhone, inputAddress, inputNotes].forEach(inp => {
        if (inp) {
            inp.addEventListener('input', function() {
                updateEmailTemplates(loadCart());
            });
        }
    });

    if (btnCopyGmailTemplate) {
        btnCopyGmailTemplate.addEventListener('click', function() {
            const payload = buildEmailPayload(loadCart());
            const fullText = 'Subjek: ' + payload.subject + "\n\n" + payload.body;
            const markCopied = () => {
                const orig = btnCopyGmailTemplate.textContent;
                btnCopyGmailTemplate.textContent = 'Tersalin';
                setTimeout(() => { btnCopyGmailTemplate.textContent = orig; }, 2000);
            };

            if (navigator.clipboard && window.ClipboardItem && navigator.clipboard.write) {
                const item = new ClipboardItem({
                    'text/html': new Blob([payload.htmlBody], { type: 'text/html' }),
                    'text/plain': new Blob([fullText], { type: 'text/plain' })
                });
                navigator.clipboard.write([item]).then(markCopied).catch(() => {
                    navigator.clipboard.writeText(fullText).then(markCopied).catch(() => {});
                });
            } else if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(fullText).then(markCopied).catch(() => {});
            } else if (gmailTemplatePreview) {
                gmailTemplatePreview.select();
                document.execCommand('copy');
                markCopied();
            }
        });
    }

    if (btnDownloadDraftDoc) btnDownloadDraftDoc.addEventListener('click', downloadDraftWordDoc);
    if (btnDownloadDraftPanel) btnDownloadDraftPanel.addEventListener('click', downloadDraftWordDoc);
    if (btnGdriveNotice && gdriveNoticeMsg) {
        btnGdriveNotice.addEventListener('click', function() {
            gdriveNoticeMsg.style.color = '#09377D';
            gdriveNoticeMsg.style.fontWeight = '600';
            downloadDraftWordDoc();
        });
    }

    syncSubcategoryVisibility();
    renderCart();
    applyFilterAndSearch(true);
});
</script>

@endsection