@extends('admin.layouts.app')

@section('extraHead')
<style nonce="{{ $cspNonce ?? '' }}">
    .libur-check {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--cms-text-body);
        cursor: pointer;
        white-space: nowrap;
    }

    .libur-check input {
        width: 15px;
        height: 15px;
        accent-color: var(--cms-danger);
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
            <h1 class="page-title">Edit Jam Pelayanan</h1>
            <p class="page-subtitle">Atur jadwal operasional harian dan keterangan penandatangan di halaman <code>/jadwal</code>.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('jadwal') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau</span>
            </a>
            <form action="{{ route('admin.jadwal.reset') }}" method="POST" onsubmit="return confirm('Kembalikan jadwal pelayanan ke pengaturan awal?');">
                @csrf
                <button type="submit" class="btn-danger-outline">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset</span>
                </button>
            </form>
            <button type="submit" form="jadwalEditForm" class="btn-primary-cms">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>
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
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.update') }}" method="POST" id="jadwalEditForm">
        @csrf
        @method('PUT')

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">Kop &amp; Judul Kartu Jadwal</h2>
                    <p class="editor-card-desc">Tampil di bawah baris logo instansi pada halaman jadwal.</p>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jd_header" class="form-label">Header Instansi</label>
                    <input type="text" id="jd_header" name="header_title" class="form-control" value="{{ old('header_title', $jadwal['header_title']) }}" required>
                </div>
                <div class="form-group">
                    <label for="jd_sub" class="form-label">Subjudul Unit</label>
                    <input type="text" id="jd_sub" name="sub_title" class="form-control" value="{{ old('sub_title', $jadwal['sub_title']) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label for="jd_main" class="form-label">Judul Utama Tabel</label>
                <input type="text" id="jd_main" name="main_title" class="form-control" value="{{ old('main_title', $jadwal['main_title']) }}" required>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">Jam Operasional Senin &ndash; Minggu</h2>
                    <p class="editor-card-desc">Centang "Hari Libur" untuk menandai hari non-operasional.</p>
                </div>
            </div>

            <div class="cms-table-wrap">
                <table class="cms-table">
                    <thead>
                        <tr>
                            <th style="width: 190px;">Hari</th>
                            <th>Jam Pelayanan</th>
                            <th style="width: 140px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwal['days'] as $dIdx => $day)
                            <tr>
                                <td>
                                    <input type="text" name="days[{{ $dIdx }}][hari]" class="form-control form-control-sm" value="{{ old("days.$dIdx.hari", $day['hari']) }}" required aria-label="Nama hari">
                                </td>
                                <td>
                                    <input type="text" name="days[{{ $dIdx }}][jam]" class="form-control form-control-sm" value="{{ old("days.$dIdx.jam", $day['jam']) }}" required aria-label="Jam pelayanan">
                                </td>
                                <td>
                                    <label class="libur-check">
                                        <input type="checkbox" name="days[{{ $dIdx }}][is_libur]" value="1" {{ old("days.$dIdx.is_libur", $day['is_libur']) ? 'checked' : '' }}>
                                        <span>Hari Libur</span>
                                    </label>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">Footer Kartu Jadwal</h2>
                    <p class="editor-card-desc">Tempat, tahun, dan keterangan penandatangan di bawah tabel.</p>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jd_loc" class="form-label">Tempat &amp; Tahun</label>
                    <input type="text" id="jd_loc" name="footer_location" class="form-control" value="{{ old('footer_location', $jadwal['footer_location']) }}" required>
                </div>
                <div class="form-group">
                    <label for="jd_sig" class="form-label">Penandatangan</label>
                    <input type="text" id="jd_sig" name="footer_signatory" class="form-control" value="{{ old('footer_signatory', $jadwal['footer_signatory']) }}" required>
                </div>
            </div>
        </div>

        <div class="save-bar">
            <span class="save-bar-note">Perubahan langsung tampil di halaman <code>/jadwal</code>.</span>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Jam Pelayanan</span>
            </button>
        </div>
    </form>
@endsection
