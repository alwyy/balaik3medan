@extends('admin.layouts.app')

@section('extraHead')
<style>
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
                <span>Pratinjau Halaman</span>
            </a>
            <a href="{{ route('admin.capaian-kinerja.create', ['tipe' => 'bulanan']) }}" class="btn-primary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Laporan Bulanan</span>
            </a>
            <a href="{{ route('admin.capaian-kinerja.create', ['tipe' => 'tahunan']) }}" class="btn-secondary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Laporan Tahunan</span>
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
                <h2 class="editor-card-title">Daftar Laporan Bulanan ({{ count($bulanan) }})</h2>
                <p class="editor-card-desc">Opsi bulan dan tahun pada halaman publik otomatis mengikuti daftar laporan di bawah ini.</p>
            </div>
        </div>

        <div class="cms-table-wrap">
            <table class="cms-table">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Realisasi PNBP</th>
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
                    <span>Simpan Metadata</span>
                </button>
            </div>
        </form>
    </div>
@endsection
