@extends('admin.layouts.app')

@section('extraHead')
<style nonce="{{ $cspNonce ?? '' }}">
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

    .jl-pagination-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid var(--cms-border);
    }

    .jl-pagination-info {
        font-size: 0.82rem;
        color: var(--cms-text-muted);
        font-weight: 500;
    }

    .jl-pagination-pages {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .jl-page-btn {
        min-width: 36px;
        height: 36px;
        padding: 0 11px;
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: var(--cms-text-body);
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }

    .jl-page-btn:hover:not(:disabled):not(.active) {
        border-color: var(--cms-navy);
        color: var(--cms-navy);
        background: #eff6ff;
    }

    .jl-page-btn.active {
        background: linear-gradient(135deg, #09377D 0%, #0d47a1 100%);
        border-color: #09377D;
        color: #ffffff;
        box-shadow: 0 3px 8px rgba(9, 55, 125, 0.22);
    }

    .jl-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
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
                <span>Pratinjau</span>
            </a>
            <a href="{{ route('admin.jenis-layanan.create') }}" class="btn-primary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah</span>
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
            <table class="cms-table" id="jenisLayananTable">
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
                    <tr class="jl-service-row">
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

        <div class="jl-pagination-bar" id="jlPaginationBar" style="display: none;">
            <div class="jl-pagination-info" id="jlPaginationInfo"></div>
            <div class="jl-pagination-pages" id="jlPaginationPages"></div>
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
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@section('extraScripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    var rows = Array.prototype.slice.call(document.querySelectorAll('#jenisLayananTable tbody tr.jl-service-row'));
    var bar = document.getElementById('jlPaginationBar');
    var infoEl = document.getElementById('jlPaginationInfo');
    var pagesEl = document.getElementById('jlPaginationPages');
    if (!rows.length || !bar || !infoEl || !pagesEl) return;

    var perPage = 6;
    var totalPages = Math.ceil(rows.length / perPage);
    var currentPage = 1;

    function renderPage(page) {
        currentPage = Math.max(1, Math.min(totalPages, page));
        var startIdx = (currentPage - 1) * perPage;
        var endIdx = Math.min(rows.length, startIdx + perPage);

        rows.forEach(function (tr, idx) {
            tr.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
        });

        infoEl.textContent = 'Menampilkan ' + (startIdx + 1) + '–' + endIdx + ' dari ' + rows.length + ' layanan';

        if (totalPages <= 1) {
            bar.style.display = 'none';
            return;
        }
        bar.style.display = 'flex';

        var html = '<button type="button" class="jl-page-btn" data-jlpage="' + (currentPage - 1) + '"' + (currentPage === 1 ? ' disabled' : '') + ' aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>';
        for (var p = 1; p <= totalPages; p++) {
            html += '<button type="button" class="jl-page-btn' + (p === currentPage ? ' active' : '') + '" data-jlpage="' + p + '">' + p + '</button>';
        }
        html += '<button type="button" class="jl-page-btn" data-jlpage="' + (currentPage + 1) + '"' + (currentPage === totalPages ? ' disabled' : '') + ' aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right"></i></button>';
        pagesEl.innerHTML = html;
    }

    pagesEl.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-jlpage]');
        if (!btn || btn.disabled) return;
        renderPage(parseInt(btn.getAttribute('data-jlpage'), 10));
    });

    renderPage(1);
})();
</script>
@endsection
