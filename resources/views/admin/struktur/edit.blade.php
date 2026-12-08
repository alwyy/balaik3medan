@extends('admin.layouts.app')

@section('extraHead')
<style>
    /* Slim Rekap Bar */
    .rekap-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        border-left: 4px solid var(--cms-navy);
        border-radius: var(--cms-radius-lg);
        box-shadow: var(--cms-shadow-card);
        padding: 0.85rem 1.2rem;
        margin-bottom: 1.35rem;
    }

    .rekap-strip-left {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--cms-text);
    }

    .rekap-strip-left i {
        color: var(--cms-navy);
    }

    .rekap-strip-right {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .live-total-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 5px;
        background: var(--cms-navy-soft);
        color: var(--cms-navy);
        font-size: 0.78rem;
        font-weight: 600;
    }

    .live-incomplete-pill {
        display: none;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 5px;
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        font-size: 0.76rem;
        font-weight: 500;
    }

    .live-incomplete-pill.show { display: inline-flex; }

    .tab-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border-radius: 4px;
        background: var(--cms-surface-alt);
        border: 1px solid var(--cms-border);
        color: var(--cms-text-muted);
        font-size: 0.7rem;
        font-weight: 600;
    }

    .edit-tab-btn.active .tab-step-num {
        background: rgba(255, 255, 255, 0.2);
        border-color: transparent;
        color: #ffffff;
    }

    .mini-field-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--cms-text-muted);
        margin-bottom: 0.25rem;
    }

    /* Master Options Grid */
    .master-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .master-box {
        background: var(--cms-surface-alt);
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius);
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .master-box.is-full {
        grid-column: 1 / -1;
    }

    .master-box-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--cms-border);
    }

    .master-box-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--cms-text);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .master-box-title i {
        color: var(--cms-text-muted);
        font-size: 0.8rem;
    }

    .master-items-list {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .master-items-list.cols-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem;
    }

    .master-item-row {
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .master-add-bar {
        display: flex;
        gap: 0.45rem;
        margin-top: 0.2rem;
        padding-top: 0.6rem;
        border-top: 1px solid var(--cms-border);
    }

    /* Jabatan Combo Picker */
    .jabatan-picker-wrap {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .jabatan-picker-row {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .jabatan-custom-box {
        display: none;
        align-items: center;
        gap: 0.4rem;
        background: var(--cms-navy-soft);
        border: 1px solid var(--cms-border-strong);
        padding: 0.4rem 0.55rem;
        border-radius: 6px;
    }

    .jabatan-custom-box.open {
        display: flex;
    }

    .auto-badge-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 5px;
        background: var(--cms-navy-soft);
        color: var(--cms-navy);
        font-size: 0.74rem;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Jabatan Group & Compact Tabular Member Rows */
    .jabatan-group-card {
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius);
        background: var(--cms-surface);
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .jabatan-group-card:last-child { margin-bottom: 0; }

    .jabatan-group-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        background: var(--cms-surface-alt);
        border-bottom: 1px solid var(--cms-border);
    }

    .jabatan-group-meta {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .count-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 5px;
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--cms-text-body);
        white-space: nowrap;
    }

    .members-table-head {
        display: grid;
        grid-template-columns: 34px minmax(180px, 1.5fr) minmax(140px, 1.15fr) 115px 110px 105px 32px;
        gap: 0.45rem;
        padding: 0.5rem 0.9rem;
        background: #fcfcfd;
        border-bottom: 1px solid var(--cms-border);
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--cms-text-muted);
    }

    .members-stack {
        display: flex;
        flex-direction: column;
    }

    .member-card-row {
        display: grid;
        grid-template-columns: 34px minmax(180px, 1.5fr) minmax(140px, 1.15fr) 115px 110px 105px 32px;
        gap: 0.45rem;
        align-items: center;
        padding: 0.48rem 0.9rem;
        border-bottom: 1px solid var(--cms-border);
        background: var(--cms-surface);
    }

    .member-card-row:last-child {
        border-bottom: none;
    }

    .member-card-row:hover {
        background: #fafbfc;
    }

    .member-num-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 5px;
        background: var(--cms-surface-alt);
        border: 1px solid var(--cms-border);
        color: var(--cms-text-muted);
        font-size: 0.72rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    .jabatan-group-foot {
        padding: 0.65rem 0.9rem;
        background: var(--cms-surface-alt);
        border-top: 1px solid var(--cms-border);
    }

    /* Tab 5 Rekap Cards & Tables */
    .live-rekap-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }

    .live-mini-card {
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius);
        padding: 0.8rem 0.9rem;
    }

    .live-mini-title {
        font-size: 0.73rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--cms-navy);
        margin-bottom: 0.45rem;
        padding-bottom: 0.35rem;
        border-bottom: 1px solid var(--cms-border);
    }

    .live-mini-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.78rem;
        color: var(--cms-text-body);
        padding: 2px 0;
    }

    .live-mini-row span:first-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .live-mini-count {
        font-weight: 600;
        color: var(--cms-text);
        white-space: nowrap;
    }

    .rekap-preview-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.83rem;
        border: 1px solid var(--cms-border);
        border-radius: 6px;
        overflow: hidden;
    }

    .rekap-preview-table th {
        background: var(--cms-surface-alt);
        color: var(--cms-text-muted);
        padding: 0.55rem 0.8rem;
        text-align: left;
        font-size: 0.74rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid var(--cms-border);
    }

    .rekap-preview-table th:last-child,
    .rekap-preview-table td:last-child {
        text-align: right;
        font-weight: 600;
    }

    .rekap-preview-table td {
        padding: 0.52rem 0.8rem;
        border-bottom: 1px solid var(--cms-border);
        color: var(--cms-text-body);
    }

    .rekap-preview-table tfoot td {
        background: var(--cms-navy-soft);
        color: var(--cms-navy);
        font-weight: 600;
        border-top: 1px solid var(--cms-border);
        border-bottom: none;
    }

    @media (max-width: 1020px) {
        .members-table-head {
            display: none;
        }
        .member-card-row {
            grid-template-columns: 30px 1fr 32px;
            gap: 0.45rem;
            padding: 0.65rem 0.8rem;
        }
        .member-card-row .member-attr-cell {
            grid-column: 1 / -1;
        }
        .live-rekap-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .master-grid,
        .master-items-list.cols-2 {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .live-rekap-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
    @php
        $master = old('master_options', $struktur['master_options'] ?? []);
        $pimpinanData = old('pimpinan', $struktur['pimpinan'] ?? []);
        $fungData = old('fungsional', $struktur['fungsional'] ?? []);
        $umumData = old('umum', $struktur['umum'] ?? []);
        $headerData = old('header', $struktur['header'] ?? []);
        $dasarData = old('dasar_hukum', $struktur['dasar_hukum'] ?? []);
        $rekapTablesData = old('rekap_tables', $struktur['rekap_tables'] ?? []);

        $jabatanPimpinanOpts = array_values(array_filter($master['jabatan_pimpinan'] ?? [], fn ($v) => trim((string)$v) !== ''));
        $jabatanFungsionalOpts = array_values(array_filter($master['jabatan_fungsional'] ?? [], fn ($v) => trim((string)$v) !== ''));
        $jabatanUmumOpts = array_values(array_filter($master['jabatan_umum'] ?? [], fn ($v) => trim((string)$v) !== ''));
        $klasifikasiOpts = array_values(array_filter($master['klasifikasi'] ?? [], fn ($v) => trim((string)$v) !== ''));
        $golonganOpts = array_values(array_filter($master['golongan'] ?? [], fn ($v) => trim((string)$v) !== ''));
        $pendidikanOpts = array_values(array_filter($master['pendidikan'] ?? [], fn ($v) => trim((string)$v) !== ''));
        $genderOpts = array_values(array_filter($master['gender'] ?? [], fn ($v) => trim((string)$v) !== ''));
    @endphp

    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <h1 class="page-title">Edit Struktur Organisasi</h1>
            <p class="page-subtitle">Atur daftar jabatan &amp; atribut, kelola personil per unit kerja, dan pantau rekapitulasi otomatis.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('struktur') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau Halaman</span>
            </a>
            <form action="{{ route('admin.struktur.reset') }}" method="POST" onsubmit="return confirm('Kembalikan data Struktur Organisasi ke pengaturan awal?');">
                @csrf
                <button type="submit" class="btn-danger-outline">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset Bawaan</span>
                </button>
            </form>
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
            <div>
                <strong>Periksa kembali isian berikut:</strong>
                <ul style="margin: 0.35rem 0 0 1.1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- SLIM REKAP STRIP -->
    <div class="rekap-strip" id="liveRekapBox">
        <div class="rekap-strip-left">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Rekapitulasi Otomatis</span>
            <span class="live-total-pill" id="liveTotalBadge">Total: 0 Personil</span>
            <span class="live-incomplete-pill" id="liveIncompleteBadge">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span id="liveIncompleteText">0 personil belum lengkap</span>
            </span>
        </div>
        <div class="rekap-strip-right">
            <button type="button" class="btn-mini-action" data-jump-tab="rekap">
                <i class="fa-solid fa-table"></i>
                <span>Lihat Tabel Lengkap</span>
            </button>
        </div>
    </div>

    <!-- TABS -->
    <div class="edit-tabs" role="tablist">
        <button type="button" class="edit-tab-btn {{ $activeTab === 'pilihan' ? 'active' : '' }}" data-tab="pilihan">
            <span class="tab-step-num">1</span>
            <span>Pilihan Data &amp; Jabatan</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'pimpinan' ? 'active' : '' }}" data-tab="pimpinan">
            <span class="tab-step-num">2</span>
            <span>Pimpinan &amp; Koordinator</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'fungsional' ? 'active' : '' }}" data-tab="fungsional">
            <span class="tab-step-num">3</span>
            <span>Jabatan Fungsional</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'umum' ? 'active' : '' }}" data-tab="umum">
            <span class="tab-step-num">4</span>
            <span>Subbagian Umum</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'rekap' ? 'active' : '' }}" data-tab="rekap">
            <span class="tab-step-num">5</span>
            <span>Tabel Rekapitulasi</span>
        </button>
    </div>

    <form action="{{ route('admin.struktur.update') }}" method="POST" id="strukturEditForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab }}">

        <!-- ============================================================
             TAB 1: MASTER PILIHAN & NAMA JABATAN
             ============================================================ -->
        <div class="tab-panel {{ $activeTab === 'pilihan' ? 'active' : '' }}" data-tab-panel="pilihan">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Master Pilihan Atribut &amp; Jabatan</h2>
                        <p class="editor-card-desc">Daftar ini menjadi pilihan dropdown saat menginput personil pada tab Pimpinan, Jabatan Fungsional, dan Subbagian Umum.</p>
                    </div>
                </div>

                <div class="master-grid">
                    <!-- MASTER NAMA JABATAN: PIMPINAN & KOORDINATOR -->
                    <div class="master-box is-full" data-master-group="jabatan_pimpinan">
                        <div class="master-box-head">
                            <span class="master-box-title"><i class="fa-solid fa-user-tie"></i> Nama Jabatan — Pimpinan &amp; Koordinator</span>
                            <span class="count-pill" data-master-count="jabatan_pimpinan">{{ count($jabatanPimpinanOpts) }} pilihan</span>
                        </div>
                        <div class="master-items-list cols-2" data-master-list="jabatan_pimpinan">
                            @foreach($jabatanPimpinanOpts as $opt)
                                <div class="master-item-row">
                                    <input type="text" class="form-control form-control-sm master-opt-input" data-master-key="jabatan_pimpinan" data-prev-val="{{ $opt }}" name="master_options[jabatan_pimpinan][]" value="{{ $opt }}" required>
                                    <button type="button" class="btn-icon-del" data-remove-master="jabatan_pimpinan" title="Hapus pilihan"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <div class="master-add-bar">
                            <input type="text" class="form-control form-control-sm" data-new-master-input="jabatan_pimpinan" placeholder="Tambah nama jabatan pimpinan / koordinator...">
                            <button type="button" class="btn-add-cms" data-add-master="jabatan_pimpinan">
                                <i class="fa-solid fa-plus"></i>
                                <span>Tambah Jabatan</span>
                            </button>
                        </div>
                    </div>

                    <!-- MASTER NAMA JABATAN: FUNGSIONAL -->
                    <div class="master-box" data-master-group="jabatan_fungsional">
                        <div class="master-box-head">
                            <span class="master-box-title"><i class="fa-solid fa-users-gear"></i> Nama Jabatan — Jabatan Fungsional</span>
                            <span class="count-pill" data-master-count="jabatan_fungsional">{{ count($jabatanFungsionalOpts) }} pilihan</span>
                        </div>
                        <div class="master-items-list" data-master-list="jabatan_fungsional">
                            @foreach($jabatanFungsionalOpts as $opt)
                                <div class="master-item-row">
                                    <input type="text" class="form-control form-control-sm master-opt-input" data-master-key="jabatan_fungsional" data-prev-val="{{ $opt }}" name="master_options[jabatan_fungsional][]" value="{{ $opt }}" required>
                                    <button type="button" class="btn-icon-del" data-remove-master="jabatan_fungsional" title="Hapus pilihan"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <div class="master-add-bar">
                            <input type="text" class="form-control form-control-sm" data-new-master-input="jabatan_fungsional" placeholder="Tambah jabatan fungsional...">
                            <button type="button" class="btn-add-cms" data-add-master="jabatan_fungsional">
                                <i class="fa-solid fa-plus"></i>
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>

                    <!-- MASTER NAMA JABATAN: SUBBAGIAN UMUM -->
                    <div class="master-box" data-master-group="jabatan_umum">
                        <div class="master-box-head">
                            <span class="master-box-title"><i class="fa-solid fa-people-group"></i> Nama Jabatan — Subbagian Umum</span>
                            <span class="count-pill" data-master-count="jabatan_umum">{{ count($jabatanUmumOpts) }} pilihan</span>
                        </div>
                        <div class="master-items-list" data-master-list="jabatan_umum">
                            @foreach($jabatanUmumOpts as $opt)
                                <div class="master-item-row">
                                    <input type="text" class="form-control form-control-sm master-opt-input" data-master-key="jabatan_umum" data-prev-val="{{ $opt }}" name="master_options[jabatan_umum][]" value="{{ $opt }}" required>
                                    <button type="button" class="btn-icon-del" data-remove-master="jabatan_umum" title="Hapus pilihan"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <div class="master-add-bar">
                            <input type="text" class="form-control form-control-sm" data-new-master-input="jabatan_umum" placeholder="Tambah jabatan subbagian umum...">
                            <button type="button" class="btn-add-cms" data-add-master="jabatan_umum">
                                <i class="fa-solid fa-plus"></i>
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>

                    <!-- MASTER KLASIFIKASI -->
                    <div class="master-box" data-master-group="klasifikasi">
                        <div class="master-box-head">
                            <span class="master-box-title"><i class="fa-solid fa-layer-group"></i> Pilihan Klasifikasi Jabatan</span>
                            <span class="count-pill" data-master-count="klasifikasi">{{ count($klasifikasiOpts) }} pilihan</span>
                        </div>
                        <div class="master-items-list" data-master-list="klasifikasi">
                            @foreach($klasifikasiOpts as $opt)
                                <div class="master-item-row">
                                    <input type="text" class="form-control form-control-sm master-opt-input" data-master-key="klasifikasi" data-prev-val="{{ $opt }}" name="master_options[klasifikasi][]" value="{{ $opt }}" required>
                                    <button type="button" class="btn-icon-del" data-remove-master="klasifikasi" title="Hapus pilihan"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <div class="master-add-bar">
                            <input type="text" class="form-control form-control-sm" data-new-master-input="klasifikasi" placeholder="Tambah klasifikasi jabatan...">
                            <button type="button" class="btn-add-cms" data-add-master="klasifikasi"><i class="fa-solid fa-plus"></i><span>Tambah</span></button>
                        </div>
                    </div>

                    <!-- MASTER GOLONGAN -->
                    <div class="master-box" data-master-group="golongan">
                        <div class="master-box-head">
                            <span class="master-box-title"><i class="fa-solid fa-award"></i> Pilihan Golongan / Pangkat</span>
                            <span class="count-pill" data-master-count="golongan">{{ count($golonganOpts) }} pilihan</span>
                        </div>
                        <div class="master-items-list" data-master-list="golongan">
                            @foreach($golonganOpts as $opt)
                                <div class="master-item-row">
                                    <input type="text" class="form-control form-control-sm master-opt-input" data-master-key="golongan" data-prev-val="{{ $opt }}" name="master_options[golongan][]" value="{{ $opt }}" required>
                                    <button type="button" class="btn-icon-del" data-remove-master="golongan" title="Hapus pilihan"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <div class="master-add-bar">
                            <input type="text" class="form-control form-control-sm" data-new-master-input="golongan" placeholder="Tambah golongan / pangkat...">
                            <button type="button" class="btn-add-cms" data-add-master="golongan"><i class="fa-solid fa-plus"></i><span>Tambah</span></button>
                        </div>
                    </div>

                    <!-- MASTER PENDIDIKAN -->
                    <div class="master-box" data-master-group="pendidikan">
                        <div class="master-box-head">
                            <span class="master-box-title"><i class="fa-solid fa-graduation-cap"></i> Pilihan Tingkat Pendidikan</span>
                            <span class="count-pill" data-master-count="pendidikan">{{ count($pendidikanOpts) }} pilihan</span>
                        </div>
                        <div class="master-items-list" data-master-list="pendidikan">
                            @foreach($pendidikanOpts as $opt)
                                <div class="master-item-row">
                                    <input type="text" class="form-control form-control-sm master-opt-input" data-master-key="pendidikan" data-prev-val="{{ $opt }}" name="master_options[pendidikan][]" value="{{ $opt }}" required>
                                    <button type="button" class="btn-icon-del" data-remove-master="pendidikan" title="Hapus pilihan"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <div class="master-add-bar">
                            <input type="text" class="form-control form-control-sm" data-new-master-input="pendidikan" placeholder="Tambah tingkat pendidikan...">
                            <button type="button" class="btn-add-cms" data-add-master="pendidikan"><i class="fa-solid fa-plus"></i><span>Tambah</span></button>
                        </div>
                    </div>

                    <!-- MASTER GENDER (TETAP: HANYA DAPAT DIEDIT) -->
                    <div class="master-box" data-master-group="gender">
                        <div class="master-box-head">
                            <span class="master-box-title"><i class="fa-solid fa-venus-mars"></i> Pilihan Gender</span>
                            <span class="count-pill" data-master-count="gender">{{ count($genderOpts) }} pilihan (tetap)</span>
                        </div>
                        <div class="master-items-list" data-master-list="gender">
                            @foreach($genderOpts as $opt)
                                <div class="master-item-row">
                                    <input type="text" class="form-control form-control-sm master-opt-input" data-master-key="gender" data-prev-val="{{ $opt }}" name="master_options[gender][]" value="{{ $opt }}" required>
                                </div>
                            @endforeach
                        </div>
                        <div style="font-size: 0.75rem; color: var(--cms-text-muted); padding-top: 0.35rem; border-top: 1px solid var(--cms-border);">
                            Pilihan gender bersifat tetap (hanya dapat diedit labelnya, tidak dapat ditambah atau dihapus).
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================
             TAB 2: PIMPINAN & KOORDINATOR
             ============================================================ -->
        <div class="tab-panel {{ $activeTab === 'pimpinan' ? 'active' : '' }}" data-tab-panel="pimpinan">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Judul Halaman</h2>
                        <p class="editor-card-desc">Judul dan pengantar halaman Struktur Organisasi.</p>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="org_title" class="form-label">Judul Halaman</label>
                        <input type="text" id="org_title" name="header[title]" class="form-control" value="{{ $headerData['title'] ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label for="org_subtitle" class="form-label">Subjudul Halaman</label>
                        <input type="text" id="org_subtitle" name="header[subtitle]" class="form-control" value="{{ $headerData['subtitle'] ?? '' }}" required>
                    </div>
                </div>
            </div>

            <!-- PIMPINAN BALAI -->
            <div class="editor-card" data-person-card="pimpinan">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Level 1: Pimpinan Balai</h2>
                        <p class="editor-card-desc">Badge Eselon dibuat otomatis dari pilihan Klasifikasi Jabatan.</p>
                    </div>
                    <span class="auto-badge-pill" data-auto-badge-preview="pimpinan">{{ $pimpinanData['badge'] ?? 'Pimpinan Balai • Eselon III' }}</span>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Jabatan</label>
                        <div class="jabatan-picker-wrap">
                            <div class="jabatan-picker-row">
                                <select name="pimpinan[title]" class="form-control attr-jabatan-select" data-jabatan-scope="jabatan_pimpinan" data-current-val="{{ $pimpinanData['title'] ?? '' }}" required></select>
                                <button type="button" class="btn-mini-action" data-toggle-custom-jabatan title="Ubah atau ketik nama jabatan baru"><i class="fa-solid fa-pen"></i> Ubah/Baru</button>
                            </div>
                            <div class="jabatan-custom-box">
                                <input type="text" class="form-control form-control-sm custom-jabatan-input" placeholder="Ketik nama jabatan baru atau ubah...">
                                <button type="button" class="btn-add-cms" data-apply-custom-jabatan>Pakai</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="pim_name" class="form-label">Nama Pejabat</label>
                        <input type="text" id="pim_name" name="pimpinan[name]" class="form-control person-name-input" value="{{ $pimpinanData['name'] ?? '' }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="pim_nip" class="form-label">NIP</label>
                    <input type="text" id="pim_nip" name="pimpinan[nip]" class="form-control" value="{{ $pimpinanData['nip'] ?? '' }}" required>
                </div>
                <div class="form-grid-4" style="margin-top: 0.75rem; padding-top: 0.85rem; border-top: 1px solid var(--cms-border);">
                    <div>
                        <label class="mini-field-label">Klasifikasi Jabatan</label>
                        <select name="pimpinan[klasifikasi]" class="form-control form-control-sm attr-select" data-attr-key="klasifikasi" data-current-val="{{ $pimpinanData['klasifikasi'] ?? '' }}"></select>
                    </div>
                    <div>
                        <label class="mini-field-label">Golongan / Pangkat</label>
                        <select name="pimpinan[golongan]" class="form-control form-control-sm attr-select" data-attr-key="golongan" data-current-val="{{ $pimpinanData['golongan'] ?? '' }}"></select>
                    </div>
                    <div>
                        <label class="mini-field-label">Tingkat Pendidikan</label>
                        <select name="pimpinan[pendidikan]" class="form-control form-control-sm attr-select" data-attr-key="pendidikan" data-current-val="{{ $pimpinanData['pendidikan'] ?? '' }}"></select>
                    </div>
                    <div>
                        <label class="mini-field-label">Gender</label>
                        <select name="pimpinan[gender]" class="form-control form-control-sm attr-select" data-attr-key="gender" data-current-val="{{ $pimpinanData['gender'] ?? '' }}"></select>
                    </div>
                </div>
            </div>

            <div class="form-grid-2">
                <!-- KOORDINATOR FUNGSIONAL -->
                @php $fungLeader = $fungData['leader'] ?? []; @endphp
                <div class="editor-card" data-person-card="fungsional-leader">
                    <div class="editor-card-header">
                        <div>
                            <h2 class="editor-card-title">Sayap Kiri: Koordinator Fungsional</h2>
                        </div>
                        <span class="auto-badge-pill" data-auto-badge-preview="fungsional-leader">{{ $fungLeader['badge'] ?? 'Koordinator Keahlian' }}</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Jabatan</label>
                        <div class="jabatan-picker-wrap">
                            <div class="jabatan-picker-row">
                                <select name="fungsional[leader][title]" class="form-control attr-jabatan-select" data-jabatan-scope="jabatan_pimpinan" data-current-val="{{ $fungLeader['title'] ?? '' }}" required></select>
                                <button type="button" class="btn-mini-action" data-toggle-custom-jabatan><i class="fa-solid fa-pen"></i> Ubah/Baru</button>
                            </div>
                            <div class="jabatan-custom-box">
                                <input type="text" class="form-control form-control-sm custom-jabatan-input" placeholder="Ketik nama jabatan baru atau ubah...">
                                <button type="button" class="btn-add-cms" data-apply-custom-jabatan>Pakai</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="fung_name" class="form-label">Nama Pejabat</label>
                        <input type="text" id="fung_name" name="fungsional[leader][name]" class="form-control person-name-input" value="{{ $fungLeader['name'] ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label for="fung_nip" class="form-label">Keterangan / Jabatan Fungsional</label>
                        <input type="text" id="fung_nip" name="fungsional[leader][nip]" class="form-control" value="{{ $fungLeader['nip'] ?? '' }}" required>
                    </div>
                    <div class="form-grid-2" style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--cms-border); gap: 0.65rem;">
                        <div>
                            <label class="mini-field-label">Klasifikasi</label>
                            <select name="fungsional[leader][klasifikasi]" class="form-control form-control-sm attr-select" data-attr-key="klasifikasi" data-current-val="{{ $fungLeader['klasifikasi'] ?? '' }}"></select>
                        </div>
                        <div>
                            <label class="mini-field-label">Golongan</label>
                            <select name="fungsional[leader][golongan]" class="form-control form-control-sm attr-select" data-attr-key="golongan" data-current-val="{{ $fungLeader['golongan'] ?? '' }}"></select>
                        </div>
                        <div>
                            <label class="mini-field-label">Pendidikan</label>
                            <select name="fungsional[leader][pendidikan]" class="form-control form-control-sm attr-select" data-attr-key="pendidikan" data-current-val="{{ $fungLeader['pendidikan'] ?? '' }}"></select>
                        </div>
                        <div>
                            <label class="mini-field-label">Gender</label>
                            <select name="fungsional[leader][gender]" class="form-control form-control-sm attr-select" data-attr-key="gender" data-current-val="{{ $fungLeader['gender'] ?? '' }}"></select>
                        </div>
                    </div>
                </div>

                <!-- KASUBBAG UMUM -->
                @php $umumLeader = $umumData['leader'] ?? []; @endphp
                <div class="editor-card" data-person-card="umum-leader">
                    <div class="editor-card-header">
                        <div>
                            <h2 class="editor-card-title">Sayap Kanan: Subbagian Umum</h2>
                        </div>
                        <span class="auto-badge-pill" data-auto-badge-preview="umum-leader">{{ $umumLeader['badge'] ?? 'Manajemen Operasional • Eselon IV' }}</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Jabatan</label>
                        <div class="jabatan-picker-wrap">
                            <div class="jabatan-picker-row">
                                <select name="umum[leader][title]" class="form-control attr-jabatan-select" data-jabatan-scope="jabatan_pimpinan" data-current-val="{{ $umumLeader['title'] ?? '' }}" required></select>
                                <button type="button" class="btn-mini-action" data-toggle-custom-jabatan><i class="fa-solid fa-pen"></i> Ubah/Baru</button>
                            </div>
                            <div class="jabatan-custom-box">
                                <input type="text" class="form-control form-control-sm custom-jabatan-input" placeholder="Ketik nama jabatan baru atau ubah...">
                                <button type="button" class="btn-add-cms" data-apply-custom-jabatan>Pakai</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="umum_name" class="form-label">Nama Pejabat</label>
                        <input type="text" id="umum_name" name="umum[leader][name]" class="form-control person-name-input" value="{{ $umumLeader['name'] ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label for="umum_nip" class="form-label">NIP</label>
                        <input type="text" id="umum_nip" name="umum[leader][nip]" class="form-control" value="{{ $umumLeader['nip'] ?? '' }}" required>
                    </div>
                    <div class="form-grid-2" style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--cms-border); gap: 0.65rem;">
                        <div>
                            <label class="mini-field-label">Klasifikasi</label>
                            <select name="umum[leader][klasifikasi]" class="form-control form-control-sm attr-select" data-attr-key="klasifikasi" data-current-val="{{ $umumLeader['klasifikasi'] ?? '' }}"></select>
                        </div>
                        <div>
                            <label class="mini-field-label">Golongan</label>
                            <select name="umum[leader][golongan]" class="form-control form-control-sm attr-select" data-attr-key="golongan" data-current-val="{{ $umumLeader['golongan'] ?? '' }}"></select>
                        </div>
                        <div>
                            <label class="mini-field-label">Pendidikan</label>
                            <select name="umum[leader][pendidikan]" class="form-control form-control-sm attr-select" data-attr-key="pendidikan" data-current-val="{{ $umumLeader['pendidikan'] ?? '' }}"></select>
                        </div>
                        <div>
                            <label class="mini-field-label">Gender</label>
                            <select name="umum[leader][gender]" class="form-control form-control-sm attr-select" data-attr-key="gender" data-current-val="{{ $umumLeader['gender'] ?? '' }}"></select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Dasar Hukum Organisasi</h2>
                    </div>
                </div>
                <div class="form-group">
                    <label for="dh_heading" class="form-label">Judul Kotak Keterangan</label>
                    <input type="text" id="dh_heading" name="dasar_hukum[heading]" class="form-control" value="{{ $dasarData['heading'] ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label for="dh_body" class="form-label">Uraian Dasar Hukum</label>
                    <textarea id="dh_body" name="dasar_hukum[body]" class="form-control" required>{{ $dasarData['body'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- ============================================================
             TAB 3: JABATAN FUNGSIONAL
             ============================================================ -->
        <div class="tab-panel {{ $activeTab === 'fungsional' ? 'active' : '' }}" data-tab-panel="fungsional">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Sub-Unit Penguji K3</h2>
                        <p class="editor-card-desc">Kelola personil berdasarkan jenjang atau sub-unit Penguji K3.</p>
                    </div>
                    <button type="button" class="btn-add-cms" id="addFungListUnitBtn">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Jabatan Penguji K3</span>
                    </button>
                </div>

                <div id="fungListUnitsContainer">
                    @foreach(($fungData['list_units'] ?? []) as $uIdx => $unit)
                        @php $members = $unit['members'] ?? []; @endphp
                        <div class="jabatan-group-card" data-list-unit-card>
                            <div class="jabatan-group-head">
                                <div style="flex: 1; min-width: 240px;">
                                    <label class="form-label">Nama Jabatan / Sub-Unit</label>
                                    <div class="jabatan-picker-wrap">
                                        <div class="jabatan-picker-row">
                                            <select name="fungsional[list_units][{{ $uIdx }}][title]" class="form-control form-control-sm attr-jabatan-select" data-jabatan-scope="jabatan_fungsional" data-current-val="{{ $unit['title'] ?? '' }}" required></select>
                                            <button type="button" class="btn-mini-action" data-toggle-custom-jabatan><i class="fa-solid fa-pen"></i> Ubah/Baru</button>
                                        </div>
                                        <div class="jabatan-custom-box">
                                            <input type="text" class="form-control form-control-sm custom-jabatan-input" placeholder="Ketik nama jabatan baru atau ubah...">
                                            <button type="button" class="btn-add-cms" data-apply-custom-jabatan>Pakai</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="jabatan-group-meta">
                                    <span class="count-pill" data-group-count>{{ count($members) }} Personil</span>
                                    <button type="button" class="btn-icon-del" data-remove-list-unit title="Hapus sub-unit jabatan"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>

                            <div class="members-table-head">
                                <span>#</span>
                                <span>Nama Lengkap &amp; Gelar</span>
                                <span>Klasifikasi</span>
                                <span>Golongan</span>
                                <span>Pendidikan</span>
                                <span>Gender</span>
                                <span></span>
                            </div>

                            <div class="members-stack" data-members-container data-name-prefix="fungsional[list_units][{{ $uIdx }}][members]">
                                @foreach($members as $mIdx => $member)
                                    <div class="member-card-row" data-member-row>
                                        <span class="member-num-badge">{{ $mIdx + 1 }}</span>
                                        <input type="text" name="fungsional[list_units][{{ $uIdx }}][members][{{ $mIdx }}][name]" class="form-control form-control-sm person-name-input" value="{{ $member['name'] ?? '' }}" placeholder="Nama Lengkap &amp; Gelar" required>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[list_units][{{ $uIdx }}][members][{{ $mIdx }}][klasifikasi]" class="form-control form-control-sm attr-select" data-attr-key="klasifikasi" data-current-val="{{ $member['klasifikasi'] ?? '' }}" aria-label="Klasifikasi Jabatan"></select>
                                        </div>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[list_units][{{ $uIdx }}][members][{{ $mIdx }}][golongan]" class="form-control form-control-sm attr-select" data-attr-key="golongan" data-current-val="{{ $member['golongan'] ?? '' }}" aria-label="Golongan"></select>
                                        </div>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[list_units][{{ $uIdx }}][members][{{ $mIdx }}][pendidikan]" class="form-control form-control-sm attr-select" data-attr-key="pendidikan" data-current-val="{{ $member['pendidikan'] ?? '' }}" aria-label="Pendidikan"></select>
                                        </div>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[list_units][{{ $uIdx }}][members][{{ $mIdx }}][gender]" class="form-control form-control-sm attr-select" data-attr-key="gender" data-current-val="{{ $member['gender'] ?? '' }}" aria-label="Gender"></select>
                                        </div>
                                        <button type="button" class="btn-icon-del" data-remove-member title="Hapus personil"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>

                            <div class="jabatan-group-foot">
                                <button type="button" class="btn-add-cms" data-add-member data-default-klasifikasi="Fungsional Penguji K3 (Madya, Muda, Pertama)">
                                    <i class="fa-solid fa-user-plus"></i>
                                    <span>Tambah Personil</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- FUNGSIONAL TERAMPIL & TEKNIS -->
            @php $terampilUnit = $fungData['terampil_unit'] ?? ['title' => 'Fungsional Terampil & Teknis', 'groups' => []]; @endphp
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">{{ $terampilUnit['title'] ?? 'Fungsional Terampil & Teknis' }}</h2>
                        <p class="editor-card-desc">Kelompok jabatan fungsional teknis &amp; keterampilan.</p>
                    </div>
                    <button type="button" class="btn-add-cms" id="addTerampilGroupBtn">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Nama Jabatan</span>
                    </button>
                </div>

                <div class="form-group">
                    <label for="terampil_title" class="form-label">Judul Sub-Unit</label>
                    <input type="text" id="terampil_title" name="fungsional[terampil_unit][title]" class="form-control" value="{{ $terampilUnit['title'] ?? '' }}" required>
                </div>

                <div id="terampilGroupsContainer">
                    @foreach(($terampilUnit['groups'] ?? []) as $gIdx => $grp)
                        @php $members = $grp['members'] ?? []; @endphp
                        <div class="jabatan-group-card" data-terampil-group-card>
                            <div class="jabatan-group-head">
                                <div style="flex: 1; min-width: 240px;">
                                    <label class="form-label">Nama Jabatan</label>
                                    <div class="jabatan-picker-wrap">
                                        <div class="jabatan-picker-row">
                                            <select name="fungsional[terampil_unit][groups][{{ $gIdx }}][role]" class="form-control form-control-sm attr-jabatan-select" data-jabatan-scope="jabatan_fungsional" data-current-val="{{ $grp['role'] ?? '' }}" required></select>
                                            <button type="button" class="btn-mini-action" data-toggle-custom-jabatan><i class="fa-solid fa-pen"></i> Ubah/Baru</button>
                                        </div>
                                        <div class="jabatan-custom-box">
                                            <input type="text" class="form-control form-control-sm custom-jabatan-input" placeholder="Ketik nama jabatan baru atau ubah...">
                                            <button type="button" class="btn-add-cms" data-apply-custom-jabatan>Pakai</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="jabatan-group-meta">
                                    <span class="count-pill" data-group-count>{{ count($members) }} Personil</span>
                                    <button type="button" class="btn-icon-del" data-remove-group title="Hapus kelompok jabatan"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>

                            <div class="members-table-head">
                                <span>#</span>
                                <span>Nama Lengkap &amp; Gelar</span>
                                <span>Klasifikasi</span>
                                <span>Golongan</span>
                                <span>Pendidikan</span>
                                <span>Gender</span>
                                <span></span>
                            </div>

                            <div class="members-stack" data-members-container data-name-prefix="fungsional[terampil_unit][groups][{{ $gIdx }}][members]">
                                @foreach($members as $mIdx => $member)
                                    <div class="member-card-row" data-member-row>
                                        <span class="member-num-badge">{{ $mIdx + 1 }}</span>
                                        <input type="text" name="fungsional[terampil_unit][groups][{{ $gIdx }}][members][{{ $mIdx }}][name]" class="form-control form-control-sm person-name-input" value="{{ $member['name'] ?? '' }}" placeholder="Nama Lengkap &amp; Gelar" required>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[terampil_unit][groups][{{ $gIdx }}][members][{{ $mIdx }}][klasifikasi]" class="form-control form-control-sm attr-select" data-attr-key="klasifikasi" data-current-val="{{ $member['klasifikasi'] ?? '' }}" aria-label="Klasifikasi Jabatan"></select>
                                        </div>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[terampil_unit][groups][{{ $gIdx }}][members][{{ $mIdx }}][golongan]" class="form-control form-control-sm attr-select" data-attr-key="golongan" data-current-val="{{ $member['golongan'] ?? '' }}" aria-label="Golongan"></select>
                                        </div>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[terampil_unit][groups][{{ $gIdx }}][members][{{ $mIdx }}][pendidikan]" class="form-control form-control-sm attr-select" data-attr-key="pendidikan" data-current-val="{{ $member['pendidikan'] ?? '' }}" aria-label="Pendidikan"></select>
                                        </div>
                                        <div class="member-attr-cell">
                                            <select name="fungsional[terampil_unit][groups][{{ $gIdx }}][members][{{ $mIdx }}][gender]" class="form-control form-control-sm attr-select" data-attr-key="gender" data-current-val="{{ $member['gender'] ?? '' }}" aria-label="Gender"></select>
                                        </div>
                                        <button type="button" class="btn-icon-del" data-remove-member title="Hapus personil"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>

                            <div class="jabatan-group-foot">
                                <button type="button" class="btn-add-cms" data-add-member data-default-klasifikasi="Fungsional Lainnya (Arsiparis, Prakom, Labkes, Keuangan, BMN)">
                                    <i class="fa-solid fa-user-plus"></i>
                                    <span>Tambah Personil</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ============================================================
             TAB 4: SUBBAGIAN UMUM
             ============================================================ -->
        <div class="tab-panel {{ $activeTab === 'umum' ? 'active' : '' }}" data-tab-panel="umum">
            <div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
                <button type="button" class="btn-add-cms" id="addUmumUnitBtn">
                    <i class="fa-solid fa-folder-plus"></i>
                    <span>Tambah Sub-Unit Bagian Umum</span>
                </button>
            </div>

            <div id="umumUnitsContainer">
                @foreach(($umumData['units'] ?? []) as $uIdx => $unit)
                    <div class="editor-card" data-umum-unit-card>
                        <div class="editor-card-header">
                            <div>
                                <h2 class="editor-card-title" data-umum-unit-heading>Sub-Unit {{ $uIdx + 1 }}: {{ $unit['title'] ?? '' }}</h2>
                                <p class="editor-card-desc">Kelola nama jabatan dan personil pelaksana pada sub-unit ini.</p>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.45rem;">
                                <button type="button" class="btn-add-cms" data-add-umum-group>
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Tambah Nama Jabatan</span>
                                </button>
                                <button type="button" class="btn-icon-del" data-remove-umum-unit title="Hapus sub-unit"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Judul Sub-Unit</label>
                            <input type="text" name="umum[units][{{ $uIdx }}][title]" class="form-control umum-unit-title-input" value="{{ $unit['title'] ?? '' }}" required>
                        </div>

                        <div data-umum-groups-container>
                            @foreach(($unit['groups'] ?? []) as $gIdx => $grp)
                                @php $members = $grp['members'] ?? []; @endphp
                                <div class="jabatan-group-card" data-umum-group-card>
                                    <div class="jabatan-group-head">
                                        <div style="flex: 1; min-width: 240px;">
                                            <label class="form-label">Nama Jabatan</label>
                                            <div class="jabatan-picker-wrap">
                                                <div class="jabatan-picker-row">
                                                    <select name="umum[units][{{ $uIdx }}][groups][{{ $gIdx }}][role]" class="form-control form-control-sm attr-jabatan-select" data-jabatan-scope="jabatan_umum" data-current-val="{{ $grp['role'] ?? '' }}" required></select>
                                                    <button type="button" class="btn-mini-action" data-toggle-custom-jabatan><i class="fa-solid fa-pen"></i> Ubah/Baru</button>
                                                </div>
                                                <div class="jabatan-custom-box">
                                                    <input type="text" class="form-control form-control-sm custom-jabatan-input" placeholder="Ketik nama jabatan baru atau ubah...">
                                                    <button type="button" class="btn-add-cms" data-apply-custom-jabatan>Pakai</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="jabatan-group-meta">
                                            <span class="count-pill" data-group-count>{{ count($members) }} Personil</span>
                                            <button type="button" class="btn-icon-del" data-remove-group title="Hapus kelompok jabatan"><i class="fa-solid fa-trash"></i></button>
                                        </div>
                                    </div>

                                    <div class="members-table-head">
                                        <span>#</span>
                                        <span>Nama Lengkap &amp; Gelar</span>
                                        <span>Klasifikasi</span>
                                        <span>Golongan</span>
                                        <span>Pendidikan</span>
                                        <span>Gender</span>
                                        <span></span>
                                    </div>

                                    <div class="members-stack" data-members-container data-name-prefix="umum[units][{{ $uIdx }}][groups][{{ $gIdx }}][members]">
                                        @foreach($members as $mIdx => $member)
                                            <div class="member-card-row" data-member-row>
                                                <span class="member-num-badge">{{ $mIdx + 1 }}</span>
                                                <input type="text" name="umum[units][{{ $uIdx }}][groups][{{ $gIdx }}][members][{{ $mIdx }}][name]" class="form-control form-control-sm person-name-input" value="{{ $member['name'] ?? '' }}" placeholder="Nama Lengkap &amp; Gelar" required>
                                                <div class="member-attr-cell">
                                                    <select name="umum[units][{{ $uIdx }}][groups][{{ $gIdx }}][members][{{ $mIdx }}][klasifikasi]" class="form-control form-control-sm attr-select" data-attr-key="klasifikasi" data-current-val="{{ $member['klasifikasi'] ?? '' }}" aria-label="Klasifikasi Jabatan"></select>
                                                </div>
                                                <div class="member-attr-cell">
                                                    <select name="umum[units][{{ $uIdx }}][groups][{{ $gIdx }}][members][{{ $mIdx }}][golongan]" class="form-control form-control-sm attr-select" data-attr-key="golongan" data-current-val="{{ $member['golongan'] ?? '' }}" aria-label="Golongan"></select>
                                                </div>
                                                <div class="member-attr-cell">
                                                    <select name="umum[units][{{ $uIdx }}][groups][{{ $gIdx }}][members][{{ $mIdx }}][pendidikan]" class="form-control form-control-sm attr-select" data-attr-key="pendidikan" data-current-val="{{ $member['pendidikan'] ?? '' }}" aria-label="Pendidikan"></select>
                                                </div>
                                                <div class="member-attr-cell">
                                                    <select name="umum[units][{{ $uIdx }}][groups][{{ $gIdx }}][members][{{ $mIdx }}][gender]" class="form-control form-control-sm attr-select" data-attr-key="gender" data-current-val="{{ $member['gender'] ?? '' }}" aria-label="Gender"></select>
                                                </div>
                                                <button type="button" class="btn-icon-del" data-remove-member title="Hapus personil"><i class="fa-solid fa-xmark"></i></button>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="jabatan-group-foot">
                                        <button type="button" class="btn-add-cms" data-add-member data-default-klasifikasi="Jabatan Pelaksana & Operasional">
                                            <i class="fa-solid fa-user-plus"></i>
                                            <span>Tambah Personil</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ============================================================
             TAB 5: TABEL REKAPITULASI (AUTO-CALCULATED)
             ============================================================ -->
        <div class="tab-panel {{ $activeTab === 'rekap' ? 'active' : '' }}" data-tab-panel="rekap">
            <div class="live-rekap-grid" id="liveRekapMiniGrid"></div>

            @foreach($rekapTablesData as $tIdx => $table)
                <div class="editor-card" data-rekap-table-idx="{{ $tIdx }}">
                    <div class="editor-card-header">
                        <div>
                            <h2 class="editor-card-title">Tabel {{ $tIdx + 1 }}: {{ $table['title'] }}</h2>
                            <p class="editor-card-desc">Angka terhitung otomatis dari personil pada tab 2, 3, dan 4. Ubah label kolom di bawah jika diperlukan.</p>
                        </div>
                    </div>

                    <div class="form-grid-4" style="margin-bottom: 1rem;">
                        <div>
                            <label class="form-label" for="rt_title_{{ $tIdx }}">Judul Tabel</label>
                            <input type="text" id="rt_title_{{ $tIdx }}" name="rekap_tables[{{ $tIdx }}][title]" class="form-control form-control-sm rekap-meta-input" value="{{ $table['title'] }}" required>
                        </div>
                        <div>
                            <label class="form-label" for="rt_clabel_{{ $tIdx }}">Header Kolom Kategori</label>
                            <input type="text" id="rt_clabel_{{ $tIdx }}" name="rekap_tables[{{ $tIdx }}][col_label]" class="form-control form-control-sm rekap-meta-input" value="{{ $table['col_label'] }}" required>
                        </div>
                        <div>
                            <label class="form-label" for="rt_cval_{{ $tIdx }}">Header Kolom Jumlah</label>
                            <input type="text" id="rt_cval_{{ $tIdx }}" name="rekap_tables[{{ $tIdx }}][col_value]" class="form-control form-control-sm rekap-meta-input" value="{{ $table['col_value'] }}" required>
                        </div>
                        <div>
                            <label class="form-label" for="rt_tlabel_{{ $tIdx }}">Label Baris Total</label>
                            <input type="text" id="rt_tlabel_{{ $tIdx }}" name="rekap_tables[{{ $tIdx }}][total_label]" class="form-control form-control-sm rekap-meta-input" value="{{ $table['total_label'] }}" required>
                        </div>
                    </div>

                    <table class="rekap-preview-table" data-rekap-preview="{{ $tIdx }}">
                        <thead>
                            <tr>
                                <th style="width: 48px; text-align: center;">No</th>
                                <th data-preview-col-label>{{ $table['col_label'] }}</th>
                                <th data-preview-col-value>{{ $table['col_value'] }}</th>
                            </tr>
                        </thead>
                        <tbody data-preview-tbody></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" data-preview-total-label>{{ $table['total_label'] }}</td>
                                <td data-preview-total-value>0 orang</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endforeach
        </div>

        <div class="save-bar">
            <span class="save-bar-note">Perubahan &amp; rekapitulasi otomatis langsung memperbarui halaman <code>/struktur</code>.</span>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Struktur Organisasi</span>
            </button>
        </div>
    </form>
@endsection

@section('extraScripts')
<script>
    (function () {
        var form = document.getElementById('strukturEditForm');
        var tabButtons = document.querySelectorAll('[data-tab]');
        var tabPanels = document.querySelectorAll('[data-tab-panel]');
        var activeTabInput = document.getElementById('activeTabInput');

        function escHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function activateTab(tabName) {
            tabButtons.forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-tab') === tabName);
            });
            tabPanels.forEach(function (panel) {
                panel.classList.toggle('active', panel.getAttribute('data-tab-panel') === tabName);
            });
            if (activeTabInput) {
                activeTabInput.value = tabName;
            }
        }

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activateTab(btn.getAttribute('data-tab'));
            });
        });

        document.querySelectorAll('[data-jump-tab]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activateTab(btn.getAttribute('data-jump-tab'));
            });
        });

        /* =========================================================
         * MASTER OPTIONS STATE & SYNC
         * ========================================================= */
        function getMasterOptions(key) {
            var inputs = document.querySelectorAll('[data-master-list="' + key + '"] .master-opt-input');
            var seen = {};
            var list = [];
            inputs.forEach(function (inp) {
                var val = inp.value.trim();
                if (val && !seen[val]) {
                    seen[val] = true;
                    list.push(val);
                }
            });
            return list;
        }

        function updateMasterCounts() {
            ['jabatan_pimpinan', 'jabatan_fungsional', 'jabatan_umum', 'klasifikasi', 'golongan', 'pendidikan', 'gender'].forEach(function (key) {
                var badge = document.querySelector('[data-master-count="' + key + '"]');
                if (badge) {
                    var cnt = getMasterOptions(key).length;
                    badge.textContent = key === 'gender' ? (cnt + ' pilihan (tetap)') : (cnt + ' pilihan');
                }
            });
        }

        function addMasterOptionRow(key, value) {
            if (key === 'gender') return false;
            var val = String(value || '').trim();
            if (!val) return false;

            var existing = getMasterOptions(key);
            if (existing.indexOf(val) !== -1) {
                return false;
            }

            var listEl = document.querySelector('[data-master-list="' + key + '"]');
            if (!listEl) return false;

            var row = document.createElement('div');
            row.className = 'master-item-row';
            row.innerHTML =
                '<input type="text" class="form-control form-control-sm master-opt-input" data-master-key="' + escHtml(key) + '" data-prev-val="' + escHtml(val) + '" name="master_options[' + escHtml(key) + '][]" value="' + escHtml(val) + '" required>' +
                '<button type="button" class="btn-icon-del" data-remove-master="' + escHtml(key) + '" title="Hapus pilihan"><i class="fa-solid fa-xmark"></i></button>';

            listEl.appendChild(row);
            updateMasterCounts();
            return true;
        }

        function populateSelectElement(selectEl, optionsList, placeholderText) {
            var currentVal = selectEl.hasAttribute('data-current-val')
                ? (selectEl.getAttribute('data-current-val') || '')
                : (selectEl.value || '');
            selectEl.innerHTML = '';

            if (placeholderText) {
                var ph = document.createElement('option');
                ph.value = '';
                ph.textContent = placeholderText;
                selectEl.appendChild(ph);
            }

            var hasCurrent = false;
            optionsList.forEach(function (optVal) {
                var opt = document.createElement('option');
                opt.value = optVal;
                opt.textContent = optVal;
                if (optVal === currentVal) {
                    opt.selected = true;
                    hasCurrent = true;
                }
                selectEl.appendChild(opt);
            });

            if (currentVal && !hasCurrent) {
                var extraOpt = document.createElement('option');
                extraOpt.value = currentVal;
                extraOpt.textContent = currentVal + ' (kustom)';
                extraOpt.selected = true;
                selectEl.appendChild(extraOpt);
            }

            selectEl.setAttribute('data-current-val', selectEl.value || '');
        }

        function refreshAllSelects(scope) {
            var root = scope || document;
            root.querySelectorAll('.attr-jabatan-select').forEach(function (sel) {
                var jabScope = sel.getAttribute('data-jabatan-scope') || 'jabatan_umum';
                populateSelectElement(sel, getMasterOptions(jabScope), '-- Pilih Nama Jabatan --');
            });

            ['klasifikasi', 'golongan', 'pendidikan', 'gender'].forEach(function (key) {
                var opts = getMasterOptions(key);
                var phMap = {
                    klasifikasi: '-- Klasifikasi --',
                    golongan: '-- Golongan --',
                    pendidikan: '-- Pendidikan --',
                    gender: '-- Gender --'
                };
                root.querySelectorAll('.attr-select[data-attr-key="' + key + '"]').forEach(function (sel) {
                    populateSelectElement(sel, opts, phMap[key]);
                });
            });
        }

        function buildLeaderBadge(roleType, klasifikasi) {
            var raw = String(klasifikasi || '').trim();
            var match = raw.match(/\bEselon\s+([ivx]+)\b/i);
            var eselon = match ? ('Eselon ' + match[1].toUpperCase()) : '';

            if (roleType === 'pimpinan') {
                return eselon ? ('Pimpinan Balai • ' + eselon) : (raw ? ('Pimpinan Balai • ' + raw) : 'Pimpinan Balai');
            }
            if (roleType === 'fungsional-leader') {
                return eselon ? ('Koordinator Keahlian • ' + eselon) : 'Koordinator Keahlian';
            }
            if (roleType === 'umum-leader') {
                return eselon ? ('Manajemen Operasional • ' + eselon) : 'Manajemen Operasional';
            }
            return eselon || raw;
        }

        function updateAutoBadges() {
            ['pimpinan', 'fungsional-leader', 'umum-leader'].forEach(function (cardKey) {
                var card = document.querySelector('[data-person-card="' + cardKey + '"]');
                var badgeEl = document.querySelector('[data-auto-badge-preview="' + cardKey + '"]');
                if (!card || !badgeEl) return;
                var klasSel = card.querySelector('[data-attr-key="klasifikasi"]');
                badgeEl.textContent = buildLeaderBadge(cardKey, klasSel ? klasSel.value : '');
            });
        }

        /* =========================================================
         * LIVE REKAPITULASI CALCULATION
         * ========================================================= */
        function collectAllPersonnelFromDom() {
            var people = [];

            ['pimpinan', 'fungsional-leader', 'umum-leader'].forEach(function (cardKey) {
                var card = document.querySelector('[data-person-card="' + cardKey + '"]');
                if (!card) return;
                var nameInp = card.querySelector('.person-name-input');
                var name = nameInp ? nameInp.value.trim() : '';
                if (!name) return;
                people.push({
                    name: name,
                    klasifikasi: (card.querySelector('[data-attr-key="klasifikasi"]') || {}).value || '',
                    golongan: (card.querySelector('[data-attr-key="golongan"]') || {}).value || '',
                    pendidikan: (card.querySelector('[data-attr-key="pendidikan"]') || {}).value || '',
                    gender: (card.querySelector('[data-attr-key="gender"]') || {}).value || ''
                });
            });

            document.querySelectorAll('[data-member-row]').forEach(function (row) {
                var nameInp = row.querySelector('.person-name-input');
                var name = nameInp ? nameInp.value.trim() : '';
                if (!name) return;
                people.push({
                    name: name,
                    klasifikasi: (row.querySelector('[data-attr-key="klasifikasi"]') || {}).value || '',
                    golongan: (row.querySelector('[data-attr-key="golongan"]') || {}).value || '',
                    pendidikan: (row.querySelector('[data-attr-key="pendidikan"]') || {}).value || '',
                    gender: (row.querySelector('[data-attr-key="gender"]') || {}).value || ''
                });
            });

            return people;
        }

        function computeCountsForDimension(people, key) {
            var orderedLabels = getMasterOptions(key);
            var counts = {};
            orderedLabels.forEach(function (lbl) { counts[lbl] = 0; });

            people.forEach(function (p) {
                var val = String(p[key] || '').trim();
                if (!val) return;
                if (typeof counts[val] === 'undefined') {
                    counts[val] = 0;
                    orderedLabels.push(val);
                }
                counts[val]++;
            });

            return { labels: orderedLabels, counts: counts };
        }

        function updateGroupCounts() {
            document.querySelectorAll('.jabatan-group-card').forEach(function (card) {
                var pill = card.querySelector('[data-group-count]');
                if (!pill) return;
                var count = 0;
                card.querySelectorAll('[data-member-row] .person-name-input').forEach(function (inp) {
                    if (inp.value.trim() !== '') count++;
                });
                pill.textContent = count + ' Personil';
            });
        }

        function recalculateRekap() {
            updateGroupCounts();

            var people = collectAllPersonnelFromDom();
            var total = people.length;

            var incomplete = 0;
            people.forEach(function (p) {
                if (!p.klasifikasi || !p.golongan || !p.pendidikan || !p.gender) {
                    incomplete++;
                }
            });

            var totalBadge = document.getElementById('liveTotalBadge');
            if (totalBadge) totalBadge.textContent = 'Total: ' + total + ' Personil';

            var incBadge = document.getElementById('liveIncompleteBadge');
            var incText = document.getElementById('liveIncompleteText');
            if (incBadge && incText) {
                incBadge.classList.toggle('show', incomplete > 0);
                incText.textContent = incomplete + ' personil belum lengkap';
            }

            var dims = [
                { idx: 0, key: 'klasifikasi', title: 'Klasifikasi Jabatan', withPct: false },
                { idx: 1, key: 'golongan', title: 'Golongan / Pangkat', withPct: false },
                { idx: 2, key: 'pendidikan', title: 'Tingkat Pendidikan', withPct: false },
                { idx: 3, key: 'gender', title: 'Gender', withPct: true }
            ];

            var miniGrid = document.getElementById('liveRekapMiniGrid');
            if (miniGrid) {
                miniGrid.innerHTML = '';
            }

            dims.forEach(function (dim) {
                var res = computeCountsForDimension(people, dim.key);

                if (miniGrid) {
                    var miniCard = document.createElement('div');
                    miniCard.className = 'live-mini-card';
                    var html = '<div class="live-mini-title">' + escHtml(dim.title) + '</div>';
                    res.labels.forEach(function (lbl) {
                        var c = res.counts[lbl] || 0;
                        var valStr = dim.withPct
                            ? c + ' (' + (total > 0 ? ((c / total) * 100).toFixed(1) : '0.0') + '%)'
                            : String(c);
                        html += '<div class="live-mini-row"><span title="' + escHtml(lbl) + '">' + escHtml(lbl) + '</span><span class="live-mini-count">' + escHtml(valStr) + '</span></div>';
                    });
                    miniCard.innerHTML = html;
                    miniGrid.appendChild(miniCard);
                }

                var tableEl = document.querySelector('[data-rekap-preview="' + dim.idx + '"]');
                if (tableEl) {
                    var tbody = tableEl.querySelector('[data-preview-tbody]');
                    if (tbody) {
                        tbody.innerHTML = '';
                        res.labels.forEach(function (lbl, rIdx) {
                            var c = res.counts[lbl] || 0;
                            var valText = dim.withPct
                                ? c + ' orang (' + (total > 0 ? ((c / total) * 100).toFixed(1) : '0.0') + '%)'
                                : c + ' orang';
                            var tr = document.createElement('tr');
                            tr.innerHTML = '<td style="text-align:center;">' + (rIdx + 1) + '</td><td>' + escHtml(lbl) + '</td><td>' + escHtml(valText) + '</td>';
                            tbody.appendChild(tr);
                        });
                    }
                    var totalValTd = tableEl.querySelector('[data-preview-total-value]');
                    if (totalValTd) {
                        totalValTd.textContent = dim.withPct
                            ? (total > 0 ? total + ' orang (100%)' : '0 orang (0%)')
                            : (total + ' orang');
                    }
                }
            });
        }

        /* =========================================================
         * DYNAMIC RE-INDEXING
         * ========================================================= */
        function reindexMembersInContainer(container, prefix) {
            container.setAttribute('data-name-prefix', prefix);
            var rows = container.querySelectorAll('[data-member-row]');
            rows.forEach(function (row, mIdx) {
                var num = row.querySelector('.member-num-badge');
                if (num) num.textContent = String(mIdx + 1);

                var nameInp = row.querySelector('.person-name-input');
                if (nameInp) nameInp.name = prefix + '[' + mIdx + '][name]';

                ['klasifikasi', 'golongan', 'pendidikan', 'gender'].forEach(function (attr) {
                    var sel = row.querySelector('[data-attr-key="' + attr + '"]');
                    if (sel) sel.name = prefix + '[' + mIdx + '][' + attr + ']';
                });
            });
        }

        function reindexAllDynamicSections() {
            document.querySelectorAll('#fungListUnitsContainer [data-list-unit-card]').forEach(function (card, uIdx) {
                var titleSel = card.querySelector('.attr-jabatan-select');
                if (titleSel) titleSel.name = 'fungsional[list_units][' + uIdx + '][title]';
                var container = card.querySelector('[data-members-container]');
                if (container) reindexMembersInContainer(container, 'fungsional[list_units][' + uIdx + '][members]');
            });

            document.querySelectorAll('#terampilGroupsContainer [data-terampil-group-card]').forEach(function (card, gIdx) {
                var roleSel = card.querySelector('.attr-jabatan-select');
                if (roleSel) roleSel.name = 'fungsional[terampil_unit][groups][' + gIdx + '][role]';
                var container = card.querySelector('[data-members-container]');
                if (container) reindexMembersInContainer(container, 'fungsional[terampil_unit][groups][' + gIdx + '][members]');
            });

            document.querySelectorAll('#umumUnitsContainer [data-umum-unit-card]').forEach(function (unitCard, uIdx) {
                var unitTitle = unitCard.querySelector('.umum-unit-title-input');
                if (unitTitle) unitTitle.name = 'umum[units][' + uIdx + '][title]';

                var heading = unitCard.querySelector('[data-umum-unit-heading]');
                if (heading && unitTitle) {
                    heading.textContent = 'Sub-Unit ' + (uIdx + 1) + ': ' + (unitTitle.value.trim() || 'Tanpa Judul');
                }

                unitCard.querySelectorAll('[data-umum-group-card]').forEach(function (grpCard, gIdx) {
                    var roleSel = grpCard.querySelector('.attr-jabatan-select');
                    if (roleSel) roleSel.name = 'umum[units][' + uIdx + '][groups][' + gIdx + '][role]';
                    var container = grpCard.querySelector('[data-members-container]');
                    if (container) reindexMembersInContainer(container, 'umum[units][' + uIdx + '][groups][' + gIdx + '][members]');
                });
            });
        }

        function createMemberRowElement(defaultKlasifikasi) {
            var row = document.createElement('div');
            row.className = 'member-card-row';
            row.setAttribute('data-member-row', '');
            row.innerHTML =
                '<span class="member-num-badge">1</span>' +
                '<input type="text" class="form-control form-control-sm person-name-input" placeholder="Nama Lengkap &amp; Gelar" required>' +
                '<div class="member-attr-cell"><select class="form-control form-control-sm attr-select" data-attr-key="klasifikasi" data-current-val="' + escHtml(defaultKlasifikasi || '') + '" aria-label="Klasifikasi Jabatan"></select></div>' +
                '<div class="member-attr-cell"><select class="form-control form-control-sm attr-select" data-attr-key="golongan" data-current-val="" aria-label="Golongan"></select></div>' +
                '<div class="member-attr-cell"><select class="form-control form-control-sm attr-select" data-attr-key="pendidikan" data-current-val="" aria-label="Pendidikan"></select></div>' +
                '<div class="member-attr-cell"><select class="form-control form-control-sm attr-select" data-attr-key="gender" data-current-val="" aria-label="Gender"></select></div>' +
                '<button type="button" class="btn-icon-del" data-remove-member title="Hapus personil"><i class="fa-solid fa-xmark"></i></button>';
            refreshAllSelects(row);
            return row;
        }

        function createJabatanGroupElement(cardAttrName, defaultKlasifikasi) {
            var card = document.createElement('div');
            card.className = 'jabatan-group-card';
            card.setAttribute(cardAttrName, '');
            var removeAttr = cardAttrName === 'data-list-unit-card' ? 'data-remove-list-unit' : 'data-remove-group';
            var jabScope = cardAttrName === 'data-umum-group-card' ? 'jabatan_umum' : 'jabatan_fungsional';

            card.innerHTML =
                '<div class="jabatan-group-head">' +
                    '<div style="flex: 1; min-width: 240px;">' +
                        '<label class="form-label">' + (cardAttrName === 'data-list-unit-card' ? 'Nama Jabatan / Sub-Unit' : 'Nama Jabatan') + '</label>' +
                        '<div class="jabatan-picker-wrap">' +
                            '<div class="jabatan-picker-row">' +
                                '<select class="form-control form-control-sm attr-jabatan-select" data-jabatan-scope="' + jabScope + '" data-current-val="" required></select>' +
                                '<button type="button" class="btn-mini-action" data-toggle-custom-jabatan><i class="fa-solid fa-pen"></i> Ubah/Baru</button>' +
                            '</div>' +
                            '<div class="jabatan-custom-box">' +
                                '<input type="text" class="form-control form-control-sm custom-jabatan-input" placeholder="Ketik nama jabatan baru atau ubah...">' +
                                '<button type="button" class="btn-add-cms" data-apply-custom-jabatan>Pakai</button>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                    '<div class="jabatan-group-meta">' +
                        '<span class="count-pill" data-group-count>0 Personil</span>' +
                        '<button type="button" class="btn-icon-del" ' + removeAttr + ' title="Hapus jabatan"><i class="fa-solid fa-trash"></i></button>' +
                    '</div>' +
                '</div>' +
                '<div class="members-table-head">' +
                    '<span>#</span><span>Nama Lengkap &amp; Gelar</span><span>Klasifikasi</span><span>Golongan</span><span>Pendidikan</span><span>Gender</span><span></span>' +
                '</div>' +
                '<div class="members-stack" data-members-container></div>' +
                '<div class="jabatan-group-foot">' +
                    '<button type="button" class="btn-add-cms" data-add-member data-default-klasifikasi="' + escHtml(defaultKlasifikasi) + '">' +
                        '<i class="fa-solid fa-user-plus"></i><span>Tambah Personil</span>' +
                    '</button>' +
                '</div>';

            refreshAllSelects(card);
            return card;
        }

        function createUmumUnitElement() {
            var card = document.createElement('div');
            card.className = 'editor-card';
            card.setAttribute('data-umum-unit-card', '');
            card.innerHTML =
                '<div class="editor-card-header">' +
                    '<div>' +
                        '<h2 class="editor-card-title" data-umum-unit-heading>Sub-Unit Baru</h2>' +
                        '<p class="editor-card-desc">Kelola nama jabatan dan personil pelaksana pada sub-unit ini.</p>' +
                    '</div>' +
                    '<div style="display: flex; align-items: center; gap: 0.45rem;">' +
                        '<button type="button" class="btn-add-cms" data-add-umum-group><i class="fa-solid fa-plus"></i><span>Tambah Nama Jabatan</span></button>' +
                        '<button type="button" class="btn-icon-del" data-remove-umum-unit title="Hapus sub-unit"><i class="fa-solid fa-trash"></i></button>' +
                    '</div>' +
                '</div>' +
                '<div class="form-group">' +
                    '<label class="form-label">Judul Sub-Unit</label>' +
                    '<input type="text" class="form-control umum-unit-title-input" value="Sub-Unit Baru" required>' +
                '</div>' +
                '<div data-umum-groups-container></div>';

            var grpContainer = card.querySelector('[data-umum-groups-container]');
            grpContainer.appendChild(createJabatanGroupElement('data-umum-group-card', 'Jabatan Pelaksana & Operasional'));
            return card;
        }

        /* =========================================================
         * EVENT DELEGATION
         * ========================================================= */
        document.addEventListener('click', function (e) {
            var addMasterBtn = e.target.closest('[data-add-master]');
            if (addMasterBtn) {
                var key = addMasterBtn.getAttribute('data-add-master');
                var inp = document.querySelector('[data-new-master-input="' + key + '"]');
                if (inp && inp.value.trim()) {
                    if (addMasterOptionRow(key, inp.value.trim())) {
                        inp.value = '';
                        refreshAllSelects();
                        recalculateRekap();
                    }
                }
                return;
            }

            var remMasterBtn = e.target.closest('[data-remove-master]');
            if (remMasterBtn) {
                var mKey = remMasterBtn.getAttribute('data-remove-master');
                var listEl = document.querySelector('[data-master-list="' + mKey + '"]');
                if (listEl && listEl.querySelectorAll('.master-item-row').length <= 1) {
                    alert('Minimal harus tersisa 1 pilihan.');
                    return;
                }
                remMasterBtn.closest('.master-item-row').remove();
                updateMasterCounts();
                refreshAllSelects();
                recalculateRekap();
                return;
            }

            var toggleJabBtn = e.target.closest('[data-toggle-custom-jabatan]');
            if (toggleJabBtn) {
                var wrap = toggleJabBtn.closest('.jabatan-picker-wrap');
                var box = wrap.querySelector('.jabatan-custom-box');
                var sel = wrap.querySelector('.attr-jabatan-select');
                var inp = box.querySelector('.custom-jabatan-input');
                box.classList.toggle('open');
                if (box.classList.contains('open')) {
                    inp.value = sel.value || '';
                    inp.focus();
                }
                return;
            }

            var applyJabBtn = e.target.closest('[data-apply-custom-jabatan]');
            if (applyJabBtn) {
                var wrap = applyJabBtn.closest('.jabatan-picker-wrap');
                var box = wrap.querySelector('.jabatan-custom-box');
                var sel = wrap.querySelector('.attr-jabatan-select');
                var inp = box.querySelector('.custom-jabatan-input');
                var newTitle = inp.value.trim();
                if (!newTitle) return;

                var jabScope = sel.getAttribute('data-jabatan-scope') || 'jabatan_umum';
                addMasterOptionRow(jabScope, newTitle);
                sel.setAttribute('data-current-val', newTitle);
                refreshAllSelects();
                sel.value = newTitle;
                sel.setAttribute('data-current-val', newTitle);
                box.classList.remove('open');
                return;
            }

            var addMemBtn = e.target.closest('[data-add-member]');
            if (addMemBtn) {
                var card = addMemBtn.closest('.jabatan-group-card');
                var container = card.querySelector('[data-members-container]');
                var defKlas = addMemBtn.getAttribute('data-default-klasifikasi') || '';
                var newRow = createMemberRowElement(defKlas);
                container.appendChild(newRow);
                reindexAllDynamicSections();
                recalculateRekap();
                var nameInp = newRow.querySelector('.person-name-input');
                if (nameInp) nameInp.focus();
                return;
            }

            var remMemBtn = e.target.closest('[data-remove-member]');
            if (remMemBtn) {
                remMemBtn.closest('[data-member-row]').remove();
                reindexAllDynamicSections();
                recalculateRekap();
                return;
            }

            if (e.target.closest('#addFungListUnitBtn')) {
                var listContainer = document.getElementById('fungListUnitsContainer');
                var newCard = createJabatanGroupElement('data-list-unit-card', 'Fungsional Penguji K3 (Madya, Muda, Pertama)');
                listContainer.appendChild(newCard);
                reindexAllDynamicSections();
                recalculateRekap();
                return;
            }

            var remListUnit = e.target.closest('[data-remove-list-unit]');
            if (remListUnit) {
                var listContainer = document.getElementById('fungListUnitsContainer');
                if (listContainer.querySelectorAll('[data-list-unit-card]').length <= 1) {
                    alert('Minimal harus terdapat 1 sub-unit Penguji K3.');
                    return;
                }
                remListUnit.closest('[data-list-unit-card]').remove();
                reindexAllDynamicSections();
                recalculateRekap();
                return;
            }

            if (e.target.closest('#addTerampilGroupBtn')) {
                var terampilContainer = document.getElementById('terampilGroupsContainer');
                var newGrp = createJabatanGroupElement('data-terampil-group-card', 'Fungsional Lainnya (Arsiparis, Prakom, Labkes, Keuangan, BMN)');
                terampilContainer.appendChild(newGrp);
                reindexAllDynamicSections();
                recalculateRekap();
                return;
            }

            var remGrpBtn = e.target.closest('[data-remove-group]');
            if (remGrpBtn) {
                var grpCard = remGrpBtn.closest('.jabatan-group-card');
                var parent = grpCard.parentElement;
                if (parent.querySelectorAll('.jabatan-group-card').length <= 1) {
                    alert('Minimal harus terdapat 1 kelompok jabatan pada bagian ini.');
                    return;
                }
                grpCard.remove();
                reindexAllDynamicSections();
                recalculateRekap();
                return;
            }

            var addUmumGrp = e.target.closest('[data-add-umum-group]');
            if (addUmumGrp) {
                var unitCard = addUmumGrp.closest('[data-umum-unit-card]');
                var grpContainer = unitCard.querySelector('[data-umum-groups-container]');
                grpContainer.appendChild(createJabatanGroupElement('data-umum-group-card', 'Jabatan Pelaksana & Operasional'));
                reindexAllDynamicSections();
                recalculateRekap();
                return;
            }

            if (e.target.closest('#addUmumUnitBtn')) {
                var umumContainer = document.getElementById('umumUnitsContainer');
                umumContainer.appendChild(createUmumUnitElement());
                reindexAllDynamicSections();
                recalculateRekap();
                return;
            }

            var remUmumUnit = e.target.closest('[data-remove-umum-unit]');
            if (remUmumUnit) {
                var umumContainer = document.getElementById('umumUnitsContainer');
                if (umumContainer.querySelectorAll('[data-umum-unit-card]').length <= 1) {
                    alert('Minimal harus terdapat 1 sub-unit pada Subbagian Umum.');
                    return;
                }
                remUmumUnit.closest('[data-umum-unit-card]').remove();
                reindexAllDynamicSections();
                recalculateRekap();
            }
        });

        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('master-opt-input')) {
                var mKey = e.target.getAttribute('data-master-key');
                var prevVal = e.target.getAttribute('data-prev-val') || '';
                var newVal = e.target.value.trim();

                if (prevVal && newVal && prevVal !== newVal) {
                    var selector = mKey.indexOf('jabatan_') === 0
                        ? '.attr-jabatan-select[data-jabatan-scope="' + mKey + '"]'
                        : '.attr-select[data-attr-key="' + mKey + '"]';
                    document.querySelectorAll(selector).forEach(function (sel) {
                        var cur = sel.getAttribute('data-current-val') || sel.value || '';
                        if (cur === prevVal) {
                            sel.setAttribute('data-current-val', newVal);
                        }
                    });
                }
                if (newVal !== '') {
                    e.target.setAttribute('data-prev-val', newVal);
                }
                refreshAllSelects();
                updateAutoBadges();
                recalculateRekap();
                return;
            }

            if (e.target.classList.contains('person-name-input')) {
                recalculateRekap();
                return;
            }

            if (e.target.classList.contains('umum-unit-title-input')) {
                var unitCard = e.target.closest('[data-umum-unit-card]');
                if (unitCard) {
                    reindexAllDynamicSections();
                }
                return;
            }

            if (e.target.classList.contains('rekap-meta-input')) {
                var card = e.target.closest('[data-rekap-table-idx]');
                if (card) {
                    var idx = card.getAttribute('data-rekap-table-idx');
                    var preview = card.querySelector('[data-rekap-preview="' + idx + '"]');
                    var cLabel = card.querySelector('#rt_clabel_' + idx);
                    var cVal = card.querySelector('#rt_cval_' + idx);
                    var tLabel = card.querySelector('#rt_tlabel_' + idx);
                    if (preview && cLabel) preview.querySelector('[data-preview-col-label]').textContent = cLabel.value;
                    if (preview && cVal) preview.querySelector('[data-preview-col-value]').textContent = cVal.value;
                    if (preview && tLabel) preview.querySelector('[data-preview-total-label]').textContent = tLabel.value;
                }
            }
        });

        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('attr-select') || e.target.classList.contains('attr-jabatan-select')) {
                e.target.setAttribute('data-current-val', e.target.value || '');
                updateAutoBadges();
                recalculateRekap();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && e.target.hasAttribute('data-new-master-input')) {
                e.preventDefault();
                var key = e.target.getAttribute('data-new-master-input');
                var btn = document.querySelector('[data-add-master="' + key + '"]');
                if (btn) btn.click();
            } else if (e.key === 'Enter' && e.target.classList.contains('custom-jabatan-input')) {
                e.preventDefault();
                var applyBtn = e.target.closest('.jabatan-custom-box').querySelector('[data-apply-custom-jabatan]');
                if (applyBtn) applyBtn.click();
            }
        });

        if (form) {
            form.addEventListener('submit', function () {
                reindexAllDynamicSections();
            });
            form.addEventListener('invalid', function (e) {
                var panel = e.target.closest('[data-tab-panel]');
                if (panel) {
                    activateTab(panel.getAttribute('data-tab-panel'));
                }
            }, true);
        }

        updateMasterCounts();
        refreshAllSelects();
        updateAutoBadges();
        reindexAllDynamicSections();
        recalculateRekap();
    })();
</script>
@endsection
