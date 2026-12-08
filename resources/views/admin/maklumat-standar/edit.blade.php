@extends('admin.layouts.app')

@section('extraHead')
<style>
    .empty-pdf-box {
        background: var(--cms-surface-alt);
        border: 1px dashed var(--cms-border-strong);
        border-radius: var(--cms-radius);
        padding: 1.5rem;
        text-align: center;
        margin-top: 0.5rem;
    }

    .pdf-frame {
        width: 100%;
        height: 500px;
        border: 1px solid var(--cms-border);
        border-radius: 6px;
        background: #ffffff;
    }
</style>
@endsection

@section('content')
    @php
        $hasPdf = !empty($maklumat['pdf_file']);
        $pdfUrl = $hasPdf ? asset($maklumat['pdf_file']) : '';
    @endphp

    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <h1 class="page-title">Edit Maklumat &amp; Standar Pelayanan</h1>
            <p class="page-subtitle">Kelola dokumen Maklumat Pelayanan dan ringkasan pasal Standar Pelayanan.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('maklumat') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau Maklumat</span>
            </a>
            <a href="{{ route('standar') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau Standar</span>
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

    <div class="edit-tabs" role="tablist">
        <button type="button" class="edit-tab-btn {{ $activeTab === 'maklumat' ? 'active' : '' }}" data-tab="maklumat">
            <i class="fa-regular fa-file-lines"></i>
            <span>Maklumat Pelayanan</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'standar' ? 'active' : '' }}" data-tab="standar">
            <i class="fa-solid fa-scale-balanced"></i>
            <span>Standar Pelayanan</span>
        </button>
    </div>

    <!-- PANEL 1: MAKLUMAT PELAYANAN (PDF) -->
    <div class="tab-panel {{ $activeTab === 'maklumat' ? 'active' : '' }}" data-tab-panel="maklumat">
        <form action="{{ route('admin.maklumat-standar.maklumat.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="active_tab" value="maklumat">

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Dokumen PDF Maklumat Pelayanan</h2>
                        <p class="editor-card-desc">Judul, keterangan singkat, dan dokumen PDF yang tampil di halaman <code>/maklumat</code>.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="mk_title" class="form-label">Judul Halaman</label>
                        <input type="text" id="mk_title" name="title" class="form-control" value="{{ old('title', $maklumat['title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="mk_pdf" class="form-label">Unggah File PDF {{ $hasPdf ? '(Ganti PDF saat ini)' : '' }}</label>
                        <input type="file" id="mk_pdf" name="pdf_file" class="form-control" accept="application/pdf,.pdf">
                        <span class="form-hint">Format <code>.pdf</code>, ukuran maksimal 10 MB.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="mk_desc" class="form-label">Keterangan Singkat (Opsional)</label>
                    <input type="text" id="mk_desc" name="description" class="form-control" value="{{ old('description', $maklumat['description'] ?? '') }}">
                </div>

                @if($hasPdf)
                    <div class="subcard-box" style="margin-top: 1rem;">
                        <div class="subcard-head">
                            <div>
                                <span class="subcard-title">File PDF Aktif: {{ basename($maklumat['pdf_file']) }}</span>
                                <div style="font-size: 0.76rem; color: var(--cms-text-muted); margin-top: 2px;">
                                    Path: <code>{{ $maklumat['pdf_file'] }}</code>
                                </div>
                            </div>
                            <div class="edit-actions-top">
                                <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms" style="padding: 0.36rem 0.75rem; font-size: 0.78rem;">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>Buka PDF</span>
                                </a>
                                <button type="submit" form="deleteMaklumatPdfForm" class="btn-danger-outline" style="padding: 0.36rem 0.75rem; font-size: 0.78rem;" onclick="return confirm('Hapus file PDF Maklumat Pelayanan ini?');">
                                    <i class="fa-regular fa-trash-can"></i>
                                    <span>Hapus PDF</span>
                                </button>
                            </div>
                        </div>

                        <iframe src="{{ $pdfUrl }}#toolbar=1&view=FitH" title="Pratinjau PDF Maklumat Pelayanan" class="pdf-frame"></iframe>
                    </div>
                @else
                    <div class="empty-pdf-box">
                        <i class="fa-regular fa-file-pdf" style="font-size: 1.5rem; color: var(--cms-navy); margin-bottom: 0.45rem;"></i>
                        <div style="font-weight: 600; font-size: 0.88rem; color: var(--cms-text);">Belum ada file PDF yang diunggah</div>
                        <div style="font-size: 0.8rem; color: var(--cms-text-muted); margin-top: 2px;">
                            Pilih file PDF di atas lalu klik simpan untuk menampilkannya di halaman <code>/maklumat</code>.
                        </div>
                    </div>
                @endif
            </div>

            <div class="save-bar">
                <span class="save-bar-note">Perubahan memperbarui halaman <code>/maklumat</code>.</span>
                <button type="submit" class="btn-save-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Maklumat</span>
                </button>
            </div>
        </form>
        <form id="deleteMaklumatPdfForm" action="{{ route('admin.maklumat-standar.maklumat.delete-pdf') }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>

    <!-- PANEL 2: STANDAR PELAYANAN -->
    <div class="tab-panel {{ $activeTab === 'standar' ? 'active' : '' }}" data-tab-panel="standar">
        <form action="{{ route('admin.maklumat-standar.standar.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="active_tab" value="standar">

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">1. Header &amp; 4 Sorotan Utama</h2>
                        <p class="editor-card-desc">Judul besar, subjudul, dan 4 kartu ringkas di bagian atas halaman <code>/standar</code>.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="st_title" class="form-label">Judul Halaman</label>
                    <input type="text" id="st_title" name="header[title]" class="form-control" value="{{ old('header.title', $standar['header']['title']) }}" required>
                </div>
                <div class="form-group">
                    <label for="st_subtitle" class="form-label">Subjudul</label>
                    <textarea id="st_subtitle" name="header[subtitle]" class="form-control" required>{{ old('header.subtitle', $standar['header']['subtitle']) }}</textarea>
                </div>

                <div class="form-grid-2">
                    @foreach($standar['highlights'] as $hIdx => $hl)
                        <div class="subcard-box">
                            <div class="subcard-head">
                                <span class="subcard-title">Kartu Sorotan {{ $hIdx + 1 }}</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="hl_t_{{ $hIdx }}">Judul</label>
                                <input type="text" id="hl_t_{{ $hIdx }}" name="highlights[{{ $hIdx }}][title]" class="form-control" value="{{ old("highlights.$hIdx.title", $hl['title']) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="hl_d_{{ $hIdx }}">Keterangan</label>
                                <input type="text" id="hl_d_{{ $hIdx }}" name="highlights[{{ $hIdx }}][desc]" class="form-control" value="{{ old("highlights.$hIdx.desc", $hl['desc']) }}" required>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">2. Banner Fokus K3 &amp; Tautan JDIH</h2>
                        <p class="editor-card-desc">Banner sorotan di tengah halaman dan kartu unduhan dokumen resmi JDIH di bawah daftar pasal.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="fb_title" class="form-label">Judul Banner Fokus K3</label>
                        <input type="text" id="fb_title" name="featured_banner[title]" class="form-control" value="{{ old('featured_banner.title', $standar['featured_banner']['title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="fb_btn" class="form-label">Teks Tombol Banner</label>
                        <input type="text" id="fb_btn" name="featured_banner[button_text]" class="form-control" value="{{ old('featured_banner.button_text', $standar['featured_banner']['button_text']) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="fb_desc" class="form-label">Deskripsi Banner</label>
                    <textarea id="fb_desc" name="featured_banner[description]" class="form-control" required>{{ old('featured_banner.description', $standar['featured_banner']['description']) }}</textarea>
                </div>

                <div class="subcard-box" style="margin-top: 1rem;">
                    <div class="subcard-head">
                        <span class="subcard-title">Kartu Unduh Dokumen JDIH</span>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="dl_title" class="form-label">Judul Kartu</label>
                            <input type="text" id="dl_title" name="download_card[title]" class="form-control" value="{{ old('download_card.title', $standar['download_card']['title']) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="dl_btn" class="form-label">Teks Tombol</label>
                            <input type="text" id="dl_btn" name="download_card[button_text]" class="form-control" value="{{ old('download_card.button_text', $standar['download_card']['button_text']) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="dl_desc" class="form-label">Deskripsi</label>
                        <textarea id="dl_desc" name="download_card[description]" class="form-control" required>{{ old('download_card.description', $standar['download_card']['description']) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="dl_url" class="form-label">URL Dokumen Resmi</label>
                        <input type="url" id="dl_url" name="download_card[button_url]" class="form-control" value="{{ old('download_card.button_url', $standar['download_card']['button_url']) }}" required>
                    </div>
                </div>
            </div>

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">3. Daftar Kartu Pasal ({{ count($standar['pasal_items']) }} Item)</h2>
                        <p class="editor-card-desc">Setiap kartu tampil di bawah filter kategori &amp; pencarian cepat di halaman Standar.</p>
                    </div>
                    <button type="button" class="btn-add-cms" id="addPasalBtn">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Pasal</span>
                    </button>
                </div>

                @php
                    $pasalItemsList = old('pasal_items', $standar['pasal_items']);
                    $nextPasalIdx = empty($pasalItemsList) ? 0 : (max(array_map('intval', array_keys($pasalItemsList))) + 1);
                @endphp
                <div id="pasalItemsContainer">
                    @foreach($pasalItemsList as $pIdx => $pasal)
                        @php $pCat = old("pasal_items.$pIdx.category", $pasal['category'] ?? 'k3'); @endphp
                        <div class="subcard-box" data-pasal-row>
                            <div class="subcard-head">
                                <span class="subcard-title">Pasal #{{ $loop->iteration }} &mdash; {{ old("pasal_items.$pIdx.badge", $pasal['badge'] ?? '') }}</span>
                                <button type="button" class="btn-sm-del" data-remove-pasal>Hapus</button>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Nomor / Badge Pasal</label>
                                    <input type="text" name="pasal_items[{{ $pIdx }}][badge]" class="form-control" value="{{ old("pasal_items.$pIdx.badge", $pasal['badge'] ?? '') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Klaster Kategori</label>
                                    <select name="pasal_items[{{ $pIdx }}][category]" class="form-control" required>
                                        <option value="k3" {{ $pCat === 'k3' ? 'selected' : '' }}>Fokus Bidang K3 (Pasal 36-49)</option>
                                        <option value="umum" {{ $pCat === 'umum' ? 'selected' : '' }}>Ketentuan Umum</option>
                                        <option value="vokasi" {{ $pCat === 'vokasi' ? 'selected' : '' }}>Pelatihan Vokasi</option>
                                        <option value="kesempatan" {{ $pCat === 'kesempatan' ? 'selected' : '' }}>Kesempatan Kerja</option>
                                        <option value="tatakerja" {{ $pCat === 'tatakerja' ? 'selected' : '' }}>Tata Kerja &amp; Fungsional</option>
                                        <option value="penutup" {{ $pCat === 'penutup' ? 'selected' : '' }}>Ketentuan Penutup</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Label Tag Kartu</label>
                                    <input type="text" name="pasal_items[{{ $pIdx }}][category_tag]" class="form-control" value="{{ old("pasal_items.$pIdx.category_tag", $pasal['category_tag'] ?? '') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Kata Kunci Pencarian</label>
                                    <input type="text" name="pasal_items[{{ $pIdx }}][keywords]" class="form-control" value="{{ old("pasal_items.$pIdx.keywords", $pasal['keywords'] ?? '') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Judul Pasal</label>
                                <input type="text" name="pasal_items[{{ $pIdx }}][title]" class="form-control" value="{{ old("pasal_items.$pIdx.title", $pasal['title'] ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ringkasan Isi</label>
                                <textarea name="pasal_items[{{ $pIdx }}][desc]" class="form-control" required>{{ old("pasal_items.$pIdx.desc", $pasal['desc'] ?? '') }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="save-bar">
                <span class="save-bar-note">Perubahan memperbarui halaman <code>/standar</code>.</span>
                <div class="edit-actions-top">
                    <button type="submit" form="resetStandarForm" class="btn-danger-outline" onclick="return confirm('Kembalikan Standar Pelayanan ke pengaturan awal?');">Reset Bawaan</button>
                    <button type="submit" class="btn-save-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Standar Pelayanan</span>
                    </button>
                </div>
            </div>
        </form>
        <form id="resetStandarForm" action="{{ route('admin.maklumat-standar.reset') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="target" value="standar">
        </form>
    </div>
@endsection

@section('extraScripts')
<script>
    (function () {
        var tabButtons = document.querySelectorAll('[data-tab]');
        var tabPanels = document.querySelectorAll('[data-tab-panel]');
        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-tab');
                tabButtons.forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-tab') === target); });
                tabPanels.forEach(function (p) { p.classList.toggle('active', p.getAttribute('data-tab-panel') === target); });
            });
        });

        var container = document.getElementById('pasalItemsContainer');
        var addBtn = document.getElementById('addPasalBtn');
        var nextIndex = {{ $nextPasalIdx }};

        if (container) {
            container.addEventListener('click', function (e) {
                if (e.target.matches('[data-remove-pasal]')) {
                    if (container.querySelectorAll('[data-pasal-row]').length <= 1) {
                        alert('Minimal harus ada 1 item pasal.');
                        return;
                    }
                    e.target.closest('[data-pasal-row]').remove();
                }
            });
        }

        if (addBtn && container) {
            addBtn.addEventListener('click', function () {
                var idx = nextIndex++;
                var row = document.createElement('div');
                row.className = 'subcard-box';
                row.setAttribute('data-pasal-row', '');
                row.innerHTML =
                    '<div class="subcard-head"><span class="subcard-title">Pasal Baru</span>' +
                    '<button type="button" class="btn-sm-del" data-remove-pasal>Hapus</button></div>' +
                    '<div class="form-grid-2">' +
                    '<div class="form-group"><label class="form-label">Nomor / Badge Pasal</label><input type="text" name="pasal_items[' + idx + '][badge]" class="form-control" required></div>' +
                    '<div class="form-group"><label class="form-label">Klaster Kategori</label><select name="pasal_items[' + idx + '][category]" class="form-control" required>' +
                    '<option value="k3">Fokus Bidang K3</option><option value="umum">Ketentuan Umum</option><option value="vokasi">Pelatihan Vokasi</option>' +
                    '<option value="kesempatan">Kesempatan Kerja</option><option value="tatakerja">Tata Kerja &amp; Fungsional</option><option value="penutup">Ketentuan Penutup</option></select></div>' +
                    '<div class="form-group"><label class="form-label">Label Tag Kartu</label><input type="text" name="pasal_items[' + idx + '][category_tag]" class="form-control" required></div>' +
                    '<div class="form-group"><label class="form-label">Kata Kunci Pencarian</label><input type="text" name="pasal_items[' + idx + '][keywords]" class="form-control"></div>' +
                    '</div>' +
                    '<div class="form-group"><label class="form-label">Judul Pasal</label><input type="text" name="pasal_items[' + idx + '][title]" class="form-control" required></div>' +
                    '<div class="form-group"><label class="form-label">Ringkasan Isi</label><textarea name="pasal_items[' + idx + '][desc]" class="form-control" required></textarea></div>';
                container.appendChild(row);
            });
        }
    })();
</script>
@endsection
