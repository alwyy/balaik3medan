@extends('admin.layouts.app')

@section('extraHead')
<style>
    .cat-pill {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 5px;
        font-size: 0.74rem;
        font-weight: 600;
        background: var(--cms-navy-soft);
        color: var(--cms-navy);
    }

    .status-pill {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 5px;
        font-size: 0.74rem;
        font-weight: 600;
        background: var(--cms-success-bg);
        border: 1px solid var(--cms-success-border);
        color: var(--cms-success-text);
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
            <h1 class="page-title">Kelola Jenis Layanan K3</h1>
            <p class="page-subtitle">Tambah, ubah, atau hapus daftar layanan pengujian &amp; pembinaan di halaman <code>/jenis</code>.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('jenis') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau Halaman</span>
            </a>
            <a href="{{ route('admin.jenis-layanan.create') }}" class="btn-primary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Layanan</span>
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
                <h2 class="editor-card-title">Daftar Layanan Aktif ({{ count($services) }})</h2>
                <p class="editor-card-desc">Layanan yang tampil pada katalog <code>/jenis</code> beserta kategori dan jumlah parameternya.</p>
            </div>
        </div>

        <div class="cms-table-wrap">
            <table class="cms-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Judul &amp; Ringkasan</th>
                        <th style="width: 190px;">Kategori</th>
                        <th style="width: 120px;">Parameter</th>
                        <th style="width: 110px;">Status</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $srv)
                    <tr>
                        <td><strong>{{ $srv['nomor'] ?? '-' }}</strong></td>
                        <td>
                            <div style="font-weight: 600; color: var(--cms-text); margin-bottom: 2px;">{{ $srv['judul'] }}</div>
                            <div style="font-size: 0.78rem; color: var(--cms-text-muted);">{{ $srv['ringkasan'] }}</div>
                        </td>
                        <td><span class="cat-pill">{{ $srv['kategori_nama'] ?? $srv['kategori_id'] }}</span></td>
                        <td>{{ count($srv['lingkup_parameter'] ?? []) }} parameter</td>
                        <td><span class="status-pill">{{ $srv['status'] ?? 'Tersedia' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.jenis-layanan.edit', $srv['id']) }}" class="btn-sm-edit">Edit</a>
                                <form action="{{ route('admin.jenis-layanan.destroy', $srv['id']) }}" method="POST" onsubmit="return confirm('Hapus layanan {{ addslashes($srv['judul']) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm-del">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--cms-text-muted);">Belum ada layanan terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="editor-card">
        <div class="editor-card-header">
            <div>
                <h2 class="editor-card-title">Informasi Umum &amp; Nomor WhatsApp Resmi</h2>
                <p class="editor-card-desc">Header halaman <code>/jenis</code> dan nomor WhatsApp tujuan saat pengunjung mengajukan layanan.</p>
            </div>
        </div>

        <form action="{{ route('admin.jenis-layanan.meta.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jl_title" class="form-label">Judul Halaman</label>
                    <input type="text" id="jl_title" name="title" class="form-control" value="{{ old('title', $meta['title'] ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="jl_wa" class="form-label">Nomor WhatsApp Resmi (diawali 62)</label>
                    <input type="text" id="jl_wa" name="whatsapp_nomor" class="form-control" value="{{ old('whatsapp_nomor', $meta['whatsapp_nomor'] ?? '6285262229195') }}" required>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jl_reg" class="form-label">Regulasi Induk</label>
                    <input type="text" id="jl_reg" name="regulasi_induk" class="form-control" value="{{ old('regulasi_induk', $meta['regulasi_induk'] ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="jl_status" class="form-label">Status Halaman</label>
                    <input type="text" id="jl_status" name="status" class="form-control" value="{{ old('status', $meta['status'] ?? 'Aktif Terintegrasi') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label for="jl_desc" class="form-label">Deskripsi Pengantar</label>
                <textarea id="jl_desc" name="deskripsi" class="form-control" required>{{ old('deskripsi', $meta['deskripsi'] ?? '') }}</textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; margin-top: 1rem;">
                <button type="submit" class="btn-primary-cms">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Info Umum</span>
                </button>
            </div>
        </form>
    </div>
@endsection
