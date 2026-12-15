@extends('admin.layouts.app')

@section('extraHead')
<style nonce="{{ $cspNonce ?? '' }}">
    .badge-type {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 4px;
        font-size: 0.72rem;
        font-weight: 600;
        background: var(--cms-navy-soft);
        color: var(--cms-navy);
        margin-top: 2px;
    }
    .preview-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9990;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        align-items: center;
        justify-content: center;
        padding: 20px;
        overscroll-behavior: contain;
    }
    .preview-modal-backdrop.is-open {
        display: flex;
    }
    .preview-modal-dialog {
        background: #ffffff;
        width: 100%;
        max-width: 1020px;
        max-height: 88vh;
        border-radius: 16px;
        border: 1px solid var(--cms-border);
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: previewModalIn 0.2s ease-out;
    }
    @keyframes previewModalIn {
        from { opacity: 0; transform: translateY(12px) scale(0.985); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .preview-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--cms-border);
        background: #f8fafc;
    }
    .preview-modal-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--cms-navy);
        margin: 0;
    }
    .preview-modal-close {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid var(--cms-border);
        background: #ffffff;
        color: var(--cms-text-muted);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }
    .preview-modal-close:hover {
        color: var(--cms-navy);
        border-color: var(--cms-navy);
        background: var(--cms-navy-soft);
    }
    .preview-modal-body {
        padding: 20px 22px;
        overflow-y: auto;
        overscroll-behavior: contain;
        flex: 1 1 auto;
    }
    .preview-modal-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 14px 22px;
        border-top: 1px solid var(--cms-border);
        background: #f8fafc;
    }
    .preview-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid var(--cms-border);
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 16px;
    }
    .preview-filter-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }
    .preview-filter-label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--cms-text-muted);
        margin-right: 4px;
    }
    .preview-pill {
        border: 1px solid var(--cms-border);
        background: #ffffff;
        color: var(--cms-text-body);
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .preview-pill.active {
        background: var(--cms-navy);
        border-color: var(--cms-navy);
        color: #ffffff;
    }
    .preview-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }
    .preview-kpi-card {
        background: #ffffff;
        border: 1px solid var(--cms-border);
        border-top: 3px solid var(--cms-navy);
        border-radius: 10px;
        padding: 14px 16px;
    }
    .preview-kpi-label { font-size: 11.5px; font-weight: 700; color: var(--cms-text-muted); text-transform: uppercase; }
    .preview-kpi-val { font-size: 20px; font-weight: 800; color: var(--cms-navy); margin: 4px 0; }
    .preview-kpi-desc { font-size: 12px; color: var(--cms-text-muted); }
    .preview-table-box {
        background: #ffffff;
        border: 1px solid var(--cms-border);
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 14px;
    }
    .preview-table-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .preview-table-title { font-size: 15px; font-weight: 700; color: var(--cms-navy); margin: 0; }
    @media (max-width: 900px) {
        .preview-kpi-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 560px) {
        .preview-kpi-grid { grid-template-columns: 1fr; }
    }
    .sheet-import-grid {
        display: grid;
        grid-template-columns: minmax(250px, 1.4fr) 120px minmax(200px, 1fr) auto;
        gap: 14px;
        align-items: end;
    }
    .sheet-file-wrap {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        height: 42px;
        padding: 4px 12px 4px 5px;
        background: #f8fafc;
        border: 1px solid var(--cms-border-strong);
        border-radius: 10px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }
    .sheet-file-wrap:hover {
        border-color: var(--cms-navy);
        background: #ffffff;
    }
    .sheet-file-input {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .sheet-file-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 32px;
        padding: 0 12px;
        border-radius: 7px;
        background: var(--cms-navy-soft);
        color: var(--cms-navy);
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
        pointer-events: none;
    }
    .sheet-file-name {
        font-size: 12.5px;
        color: var(--cms-text-muted);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .sheet-file-name.has-file {
        color: var(--cms-text);
        font-weight: 600;
    }
    .sheet-input-modern {
        height: 42px;
        border-radius: 10px;
    }
    .sheet-actions-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .btn-modern-secondary,
    .btn-modern-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.16s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        white-space: nowrap;
    }
    .btn-modern-secondary {
        background: #ffffff;
        color: var(--cms-navy);
        border: 1.5px solid #cbd5e1;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .btn-modern-secondary:hover {
        background: #eff6ff;
        border-color: var(--cms-navy);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(9, 55, 125, 0.10);
    }
    .btn-modern-primary {
        background: linear-gradient(135deg, #09377D 0%, #0d47a1 100%);
        color: #ffffff;
        border: 1px solid #09377D;
        box-shadow: 0 4px 12px rgba(9, 55, 125, 0.22);
    }
    .btn-modern-primary:hover {
        background: linear-gradient(135deg, #06285c 0%, #09377D 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(9, 55, 125, 0.30);
    }
    .btn-modern-primary:disabled,
    .btn-modern-secondary:disabled {
        opacity: 0.65;
        cursor: wait;
        transform: none;
    }
    @media (max-width: 960px) {
        .sheet-import-grid {
            grid-template-columns: 1fr 1fr;
        }
        .sheet-import-grid > :first-child,
        .sheet-actions-group {
            grid-column: 1 / -1;
        }
    }
    @media (max-width: 560px) {
        .sheet-import-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <h1 class="page-title">Kelola Capaian Kinerja</h1>
            <p class="page-subtitle">Kelola laporan kinerja bulanan &amp; tahunan untuk halaman <code>/capaian-kinerja</code>.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('capaian-kinerja') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau</span>
            </a>
            <a href="{{ route('admin.capaian-kinerja.create', ['tipe' => 'bulanan']) }}" class="btn-primary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Bulanan</span>
            </a>
            <a href="{{ route('admin.capaian-kinerja.create', ['tipe' => 'tahunan']) }}" class="btn-secondary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Tahunan</span>
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="cms-alert cms-alert-success" role="status">
            <i class="fa-regular fa-circle-check" style="margin-top: 2px;"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="cms-alert cms-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
            <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
    @endif

    <div class="editor-card">
        <div class="editor-card-header">
            <div>
                <h2 class="editor-card-title">Impor Otomatis dari File Sheet (.xlsx / .csv / .tsv)</h2>
                <p class="editor-card-desc">Unggah spreadsheet capaian kegiatan. Sistem otomatis menyaring kolom sensitif (biaya, perjadin, target pegawai, nama peserta) dan memecah laporan bulanan secara otomatis.</p>
            </div>
        </div>
        <form id="sheetUploadForm" method="POST" action="{{ route('admin.capaian-kinerja.import-sheet') }}" enctype="multipart/form-data" class="sheet-import-grid">
            @csrf
            <div>
                <label class="form-label" for="sheetFileInput">File Spreadsheet</label>
                <div class="sheet-file-wrap">
                    <input type="file" id="sheetFileInput" name="sheet" accept=".xlsx,.csv,.tsv" required class="sheet-file-input">
                    <span class="sheet-file-btn">
                        <i class="fa-solid fa-file-excel"></i>
                        <span>Pilih File</span>
                    </span>
                    <span class="sheet-file-name" id="sheetFileNameLabel">Belum ada file (.xlsx, .csv, .tsv)</span>
                </div>
            </div>
            <div>
                <label class="form-label" for="sheetTahunInput">Tahun</label>
                <input type="number" id="sheetTahunInput" name="tahun" value="{{ date('Y') }}" min="2000" max="2100" class="form-control sheet-input-modern">
            </div>
            <div>
                <label class="form-label" for="sheetPeriodeInput">Label Periode</label>
                <input type="text" id="sheetPeriodeInput" name="periode_label" placeholder="Contoh: Januari - Juli 2026" class="form-control sheet-input-modern">
            </div>
            <div class="sheet-actions-group">
                <button type="button" id="btnPreviewSheet" class="btn-modern-secondary">
                    <i class="fa-solid fa-eye"></i>
                    <span>Pratinjau</span>
                </button>
                <button type="submit" class="btn-modern-primary">
                    <i class="fa-solid fa-file-import"></i>
                    <span>Impor</span>
                </button>
            </div>
        </form>

        <div id="sheetPreviewError" class="cms-alert cms-alert-danger" style="display:none;margin-top:14px;" role="alert"></div>
    </div>

    <!-- POP-UP MODAL PRATINJAU & FILTER SHEET -->
    <div id="sheetPreviewPanel" class="preview-modal-backdrop" data-lenis-prevent role="dialog" aria-modal="true" aria-labelledby="previewModalTitle" aria-live="polite">
        <div class="preview-modal-dialog" data-lenis-prevent>
            <div class="preview-modal-header">
                <div>
                    <h2 class="preview-modal-title" id="previewModalTitle">Pratinjau &amp; Filter Data Capaian Kinerja</h2>
                    <div style="font-size:12.5px;color:var(--cms-text-muted);margin-top:2px;">Tampilan disesuaikan dengan format halaman publik <code>/capaian-kinerja</code></div>
                </div>
                <button type="button" id="btnClosePreviewModal" class="preview-modal-close" aria-label="Tutup pratinjau">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="preview-modal-body" data-lenis-prevent>
                <div id="previewStrippedNotice" class="cms-alert cms-alert-success" style="display:none;margin-bottom:14px;"></div>

                <div class="preview-filter-bar">
                    <div class="preview-filter-group" id="previewTypeFilterGroup">
                        <span class="preview-filter-label">Jenis Kegiatan:</span>
                    </div>
                    <div class="preview-filter-group" id="previewMonthFilterGroup">
                        <span class="preview-filter-label">Filter Bulan:</span>
                    </div>
                </div>

                <div class="preview-kpi-grid" id="previewKpiGrid"></div>
                <div id="previewTablesContainer"></div>
            </div>

            <div class="preview-modal-footer" style="justify-content:flex-end;">
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" id="btnCancelPreviewModal" class="btn-modern-secondary">
                        <span>Tutup</span>
                    </button>
                    <button type="button" id="btnCommitPreview" class="btn-modern-primary">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Data</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="editor-card">
        <div class="editor-card-header">
            <div>
                <h2 class="editor-card-title">Daftar Laporan Bulanan ({{ count($bulanan) }})</h2>
                <p class="editor-card-desc">Opsi bulan dan tahun pada halaman publik otomatis mengikuti daftar laporan di bawah ini.</p>
            </div>
        </div>

        <div class="cms-table-wrap">
            <table class="cms-table">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Ringkasan Kegiatan</th>
                        <th>Sasaran</th>
                        <th>Mitra</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bulanan as $key => $rep)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: var(--cms-text);">{{ $rep['periode_label'] ?? $key }}</div>
                            <span class="badge-type">{{ $key }}</span>
                        </td>
                        <td>{{ $rep['kpi_utama'][0]['format'] ?? '-' }}</td>
                        <td>{{ count($rep['sasaran_strategis'] ?? []) }} indikator</td>
                        <td>{{ count($rep['perusahaan_mitra'] ?? []) }} perusahaan</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.capaian-kinerja.edit', ['bulanan', $key]) }}" class="btn-sm-edit">Edit</a>
                                <form action="{{ route('admin.capaian-kinerja.destroy', ['bulanan', $key]) }}" method="POST" onsubmit="return confirm('Hapus laporan {{ addslashes($rep['periode_label'] ?? $key) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm-del">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 1.5rem; color: var(--cms-text-muted);">Belum ada laporan bulanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="editor-card">
        <div class="editor-card-header">
            <div>
                <h2 class="editor-card-title">Daftar Laporan Tahunan ({{ count($tahunan) }})</h2>
                <p class="editor-card-desc">Rekapitulasi capaian kinerja tahunan.</p>
            </div>
        </div>

        <div class="cms-table-wrap">
            <table class="cms-table">
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Realisasi PNBP</th>
                        <th>Sasaran</th>
                        <th>Mitra</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tahunan as $key => $rep)
                    <tr>
                        <td><strong style="color: var(--cms-text);">{{ $rep['periode_label'] ?? $key }}</strong></td>
                        <td>{{ $rep['kpi_utama'][0]['format'] ?? '-' }}</td>
                        <td>{{ count($rep['sasaran_strategis'] ?? []) }} indikator</td>
                        <td>{{ count($rep['perusahaan_mitra'] ?? []) }} perusahaan</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.capaian-kinerja.edit', ['tahunan', $key]) }}" class="btn-sm-edit">Edit</a>
                                <form action="{{ route('admin.capaian-kinerja.destroy', ['tahunan', $key]) }}" method="POST" onsubmit="return confirm('Hapus laporan tahun {{ $key }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm-del">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 1.5rem; color: var(--cms-text-muted);">Belum ada laporan tahunan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="editor-card">
        <div class="editor-card-header">
            <div>
                <h2 class="editor-card-title">Metadata Halaman Capaian Kinerja</h2>
                <p class="editor-card-desc">Informasi judul dan periode bawaan pada halaman publik.</p>
            </div>
        </div>

        <form action="{{ route('admin.capaian-kinerja.meta.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="ck_title" class="form-label">Judul Halaman</label>
                    <input type="text" id="ck_title" name="title" class="form-control" value="{{ old('title', $meta['title'] ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="ck_tahun" class="form-label">Tahun Aktif</label>
                    <input type="number" id="ck_tahun" name="tahun_aktif" class="form-control" value="{{ old('tahun_aktif', $meta['tahun_aktif'] ?? date('Y')) }}" required>
                </div>
                <div class="form-group">
                    <label for="ck_periode" class="form-label">Label Periode Aktif</label>
                    <input type="text" id="ck_periode" name="periode_aktif" class="form-control" value="{{ old('periode_aktif', $meta['periode_aktif'] ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="ck_reg" class="form-label">Regulasi</label>
                    <input type="text" id="ck_reg" name="regulasi" class="form-control" value="{{ old('regulasi', $meta['regulasi'] ?? '') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label for="ck_status" class="form-label">Status Verifikasi</label>
                <input type="text" id="ck_status" name="status" class="form-control" value="{{ old('status', $meta['status'] ?? 'Data Terverifikasi') }}" required>
            </div>
            <div style="display: flex; justify-content: flex-end; margin-top: 1rem;">
                <button type="submit" class="btn-primary-cms">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@section('extraScripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    var previewUrl = @json(route('admin.capaian-kinerja.preview-sheet'));
    var commitUrl = @json(route('admin.capaian-kinerja.commit-sheet'));
    var csrfToken = @json(csrf_token());
    var namaBulan = {1:'Januari',2:'Februari',3:'Maret',4:'April',5:'Mei',6:'Juni',7:'Juli',8:'Agustus',9:'September',10:'Oktober',11:'November',12:'Desember'};

    var form = document.getElementById('sheetUploadForm');
    var fileInput = document.getElementById('sheetFileInput');
    var tahunInput = document.getElementById('sheetTahunInput');
    var periodeInput = document.getElementById('sheetPeriodeInput');
    var btnPreview = document.getElementById('btnPreviewSheet');
    var btnCommit = document.getElementById('btnCommitPreview');
    var panel = document.getElementById('sheetPreviewPanel');
    var errBox = document.getElementById('sheetPreviewError');
    var strippedBox = document.getElementById('previewStrippedNotice');
    var typeGroup = document.getElementById('previewTypeFilterGroup');
    var monthGroup = document.getElementById('previewMonthFilterGroup');
    var kpiGrid = document.getElementById('previewKpiGrid');
    var tablesBox = document.getElementById('previewTablesContainer');

    var currentPreviewReport = null;
    var activeTypeFilter = 'all';
    var activeMonthFilter = 'all';
    var fileNameLabel = document.getElementById('sheetFileNameLabel');

    if (fileInput && fileNameLabel) {
        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files.length > 0) {
                fileNameLabel.textContent = fileInput.files[0].name;
                fileNameLabel.classList.add('has-file');
            } else {
                fileNameLabel.textContent = 'Belum ada file (.xlsx, .csv, .tsv)';
                fileNameLabel.classList.remove('has-file');
            }
        });
    }

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function showErr(msg) {
        errBox.textContent = msg;
        errBox.style.display = 'flex';
    }

    function clearErr() {
        errBox.style.display = 'none';
        errBox.textContent = '';
    }

    function renderFilterControls(report, months) {
        var tables = report.tabel_kegiatan || [];
        var typeHtml = '<span class="preview-filter-label">Jenis Kegiatan:</span>' +
            '<button type="button" class="preview-pill' + (activeTypeFilter === 'all' ? ' active' : '') + '" data-ptype="all">Semua Jenis</button>';
        tables.forEach(function (tbl) {
            var id = tbl.id || '';
            var label = (tbl.judul || id).replace(/^Tabel\s+(Kegiatan\s+|Pelaksanaan\s+)?/i, '');
            typeHtml += '<button type="button" class="preview-pill' + (activeTypeFilter === id ? ' active' : '') + '" data-ptype="' + esc(id) + '">' + esc(label) + '</button>';
        });
        typeGroup.innerHTML = typeHtml;

        var monthHtml = '<span class="preview-filter-label">Filter Bulan:</span>' +
            '<button type="button" class="preview-pill' + (activeMonthFilter === 'all' ? ' active' : '') + '" data-pmonth="all">Semua Bulan</button>';
        (months || []).forEach(function (m) {
            var mStr = String(m);
            monthHtml += '<button type="button" class="preview-pill' + (activeMonthFilter === mStr ? ' active' : '') + '" data-pmonth="' + esc(mStr) + '">' + esc(namaBulan[m] || ('Bulan ' + m)) + '</button>';
        });
        monthGroup.innerHTML = monthHtml;
    }

    function renderPreviewBody() {
        if (!currentPreviewReport) return;
        var tables = currentPreviewReport.tabel_kegiatan || [];
        var totalKeg = 0;
        var totalPes = 0;
        var sosKeg = 0;
        var otherKeg = 0;
        var tablesHtml = '';

        tables.forEach(function (tbl) {
            var tid = tbl.id || '';
            if (activeTypeFilter !== 'all' && tid !== activeTypeFilter) {
                return;
            }
            var rows = tbl.rows || [];
            var rowMonths = tbl.row_months || [];
            var pCol = (tbl.peserta_col_index !== null && tbl.peserta_col_index !== undefined && !isNaN(Number(tbl.peserta_col_index)))
                ? Number(tbl.peserta_col_index) : -1;

            var filteredRows = [];
            var tblPeserta = 0;
            rows.forEach(function (r, idx) {
                var rMonth = String(rowMonths[idx] || 0);
                if (activeMonthFilter !== 'all' && rMonth !== activeMonthFilter) {
                    return;
                }
                filteredRows.push(r);
                if (pCol >= 0 && r[pCol] !== undefined) {
                    var num = parseInt(String(r[pCol]).replace(/[^\d]/g, ''), 10);
                    if (!isNaN(num)) tblPeserta += num;
                }
            });

            if (filteredRows.length === 0) return;

            var tblKeg = (tid === 'bimtek' && activeMonthFilter === 'all') ? Number(tbl.total_kegiatan || 1) : filteredRows.length;
            if (tid === 'bimtek' && pCol < 0) {
                tblPeserta = Number(tbl.total_peserta || 0);
            }

            totalKeg += tblKeg;
            totalPes += tblPeserta;
            if (tid === 'sosialisasi') sosKeg += tblKeg;
            else otherKeg += tblKeg;

            tablesHtml += '<div class="preview-table-box">' +
                '<div class="preview-table-head">' +
                '<h3 class="preview-table-title">' + esc(tbl.judul || 'Rincian Kegiatan') + '</h3>' +
                '<span class="badge-type">' + tblKeg.toLocaleString('id-ID') + ' Kegiatan &middot; ' + tblPeserta.toLocaleString('id-ID') + ' Peserta</span>' +
                '</div>' +
                '<div class="cms-table-wrap"><table class="cms-table"><thead><tr><th style="width:44px;">No</th>';

            (tbl.kolom || []).forEach(function (col) {
                tablesHtml += '<th>' + esc(col) + '</th>';
            });
            tablesHtml += '</tr></thead><tbody>';
            filteredRows.forEach(function (r, rIdx) {
                tablesHtml += '<tr><td>' + (rIdx + 1) + '</td>';
                r.forEach(function (cell) {
                    tablesHtml += '<td>' + esc(cell) + '</td>';
                });
                tablesHtml += '</tr>';
            });
            tablesHtml += '</tbody></table></div></div>';
        });

        kpiGrid.innerHTML =
            '<div class="preview-kpi-card"><div class="preview-kpi-label">Total Kegiatan</div><div class="preview-kpi-val">' + totalKeg.toLocaleString('id-ID') + ' Kegiatan</div><div class="preview-kpi-desc">Sesuai filter aktif</div></div>' +
            '<div class="preview-kpi-card"><div class="preview-kpi-label">Total Peserta</div><div class="preview-kpi-val">' + totalPes.toLocaleString('id-ID') + ' Peserta</div><div class="preview-kpi-desc">Akumulasi peserta terfilter</div></div>' +
            '<div class="preview-kpi-card"><div class="preview-kpi-label">Sosialisasi</div><div class="preview-kpi-val">' + sosKeg.toLocaleString('id-ID') + ' Kegiatan</div><div class="preview-kpi-desc">Pembinaan perusahaan &amp; instansi</div></div>' +
            '<div class="preview-kpi-card"><div class="preview-kpi-label">Toolbox / Webinar / Bimtek</div><div class="preview-kpi-val">' + otherKeg.toLocaleString('id-ID') + ' Kegiatan</div><div class="preview-kpi-desc">Program edukasi teknis K3</div></div>';

        tablesBox.innerHTML = tablesHtml || '<div class="cms-alert cms-alert-danger">Tidak ada data yang cocok dengan filter yang dipilih.</div>';
    }

    var btnCloseModal = document.getElementById('btnClosePreviewModal');
    var btnCancelModal = document.getElementById('btnCancelPreviewModal');

    function closePreviewModal() {
        if (panel) panel.classList.remove('is-open');
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
        if (window.__cmsLenis && typeof window.__cmsLenis.start === 'function') {
            window.__cmsLenis.start();
        }
    }

    function openPreviewModal() {
        if (panel) panel.classList.add('is-open');
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        if (window.__cmsLenis && typeof window.__cmsLenis.stop === 'function') {
            window.__cmsLenis.stop();
        }
        var modalBody = panel ? panel.querySelector('.preview-modal-body') : null;
        if (modalBody) modalBody.scrollTop = 0;
    }

    if (btnCloseModal) btnCloseModal.addEventListener('click', closePreviewModal);
    if (btnCancelModal) btnCancelModal.addEventListener('click', closePreviewModal);
    if (panel) {
        panel.addEventListener('click', function (e) {
            if (e.target === panel) closePreviewModal();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && panel && panel.classList.contains('is-open')) {
            closePreviewModal();
        }
    });

    if (btnPreview) {
        btnPreview.addEventListener('click', function () {
            clearErr();
            if (!fileInput.files || !fileInput.files.length) {
                showErr('Pilih file spreadsheet (.xlsx, .csv, atau .tsv) terlebih dahulu.');
                return;
            }
            var fd = new FormData();
            fd.append('sheet', fileInput.files[0]);
            fd.append('tahun', tahunInput.value || '2026');
            if (periodeInput.value) fd.append('periode_label', periodeInput.value);

            btnPreview.disabled = true;
            fetch(previewUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: fd
            }).then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            }).then(function (res) {
                btnPreview.disabled = false;
                if (!res.ok) {
                    showErr((res.data && res.data.message) || 'Gagal membaca file sheet.');
                    return;
                }
                currentPreviewReport = res.data.report;
                activeTypeFilter = 'all';
                activeMonthFilter = 'all';

                var stripped = res.data.stripped_columns || [];
                if (stripped.length > 0) {
                    strippedBox.textContent = 'Kolom sensitif disaring otomatis: ' + stripped.join(', ');
                    strippedBox.style.display = 'flex';
                } else {
                    strippedBox.style.display = 'none';
                }

                renderFilterControls(currentPreviewReport, res.data.available_months || []);
                renderPreviewBody();
                openPreviewModal();
            }).catch(function () {
                btnPreview.disabled = false;
                showErr('Terjadi kesalahan jaringan saat memproses pratinjau sheet.');
            });
        });
    }

    document.addEventListener('click', function (e) {
        var tPill = e.target.closest('[data-ptype]');
        if (tPill && currentPreviewReport) {
            activeTypeFilter = tPill.getAttribute('data-ptype');
            typeGroup.querySelectorAll('.preview-pill').forEach(function (b) { b.classList.toggle('active', b === tPill); });
            renderPreviewBody();
            return;
        }
        var mPill = e.target.closest('[data-pmonth]');
        if (mPill && currentPreviewReport) {
            activeMonthFilter = mPill.getAttribute('data-pmonth');
            monthGroup.querySelectorAll('.preview-pill').forEach(function (b) { b.classList.toggle('active', b === mPill); });
            renderPreviewBody();
        }
    });

    if (btnCommit) {
        btnCommit.addEventListener('click', function () {
            if (!currentPreviewReport) return;
            clearErr();
            btnCommit.disabled = true;
            fetch(commitUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    report: currentPreviewReport,
                    tipe: currentPreviewReport.tipe || 'tahunan',
                    tahun: currentPreviewReport.tahun || Number(tahunInput.value || 2026)
                })
            }).then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            }).then(function (res) {
                btnCommit.disabled = false;
                if (!res.ok) {
                    showErr((res.data && res.data.message) || 'Gagal menyimpan hasil pratinjau.');
                    return;
                }
                window.location.reload();
            }).catch(function () {
                btnCommit.disabled = false;
                showErr('Terjadi kesalahan jaringan saat menyimpan laporan.');
            });
        });
    }
})();
</script>
@endsection
