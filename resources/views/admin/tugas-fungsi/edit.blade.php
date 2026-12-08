@extends('admin.layouts.app')

@section('extraHead')
<style>
    .img-preview-box {
        width: 100%;
        height: 140px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid var(--cms-border);
        margin-bottom: 0.65rem;
        background: var(--cms-surface-alt);
        display: block;
    }

    .section-divider {
        border: none;
        border-top: 1px solid var(--cms-border);
        margin: 1.25rem 0;
    }
</style>
@endsection

@section('content')
    @php
        $resolveImg = static fn (string $path) => (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) ? $path : asset($path);
    @endphp

    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <h1 class="page-title">Edit Tugas &amp; Fungsi</h1>
            <p class="page-subtitle">Kelola uraian tugas pokok, fungsi operasional, serta dokumentasi halaman Tugas &amp; Fungsi.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('tugas-fungsi') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau Halaman</span>
            </a>
            <form action="{{ route('admin.tugas-fungsi.reset') }}" method="POST" onsubmit="return confirm('Kembalikan konten Tugas & Fungsi ke pengaturan awal?');">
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

    <form action="{{ route('admin.tugas-fungsi.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">1. Judul Halaman &amp; Dasar Regulasi</h2>
                    <p class="editor-card-desc">Tampil di bagian atas halaman <code>/tugas-fungsi</code>.</p>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="tf_title" class="form-label">Judul Halaman</label>
                    <input type="text" id="tf_title" name="header[title]" class="form-control" value="{{ old('header.title', $tf['header']['title']) }}" required>
                </div>
                <div class="form-group">
                    <label for="tf_subtitle" class="form-label">Subjudul / Dasar Hukum</label>
                    <input type="text" id="tf_subtitle" name="header[subtitle]" class="form-control" value="{{ old('header.subtitle', $tf['header']['subtitle']) }}" required>
                </div>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">2. Tugas Pokok &amp; Fungsi Operasional</h2>
                    <p class="editor-card-desc">Blok Tugas Pokok di atas dan Fungsi Operasional di bawahnya pada kolom kanan.</p>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="subcard-box">
                    <div class="subcard-head">
                        <span class="subcard-title">Blok Tugas Pokok</span>
                    </div>
                    <div class="form-group">
                        <label for="tugas_title" class="form-label">Judul Blok</label>
                        <input type="text" id="tugas_title" name="tugas[title]" class="form-control" value="{{ old('tugas.title', $tf['tugas']['title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="tugas_desc" class="form-label">Kalimat Pengantar</label>
                        <input type="text" id="tugas_desc" name="tugas[description]" class="form-control" value="{{ old('tugas.description', $tf['tugas']['description']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="tugas_items" class="form-label">Daftar Poin Tugas</label>
                        <textarea id="tugas_items" name="tugas[items_text]" class="form-control" style="min-height: 150px;" required>{{ old('tugas.items_text', implode("\n", $tf['tugas']['items'])) }}</textarea>
                        <span class="form-hint">Pisahkan setiap poin dengan baris baru (Enter).</span>
                    </div>
                </div>

                <div class="subcard-box">
                    <div class="subcard-head">
                        <span class="subcard-title">Blok Fungsi Operasional</span>
                    </div>
                    <div class="form-group">
                        <label for="fungsi_title" class="form-label">Judul Blok</label>
                        <input type="text" id="fungsi_title" name="fungsi[title]" class="form-control" value="{{ old('fungsi.title', $tf['fungsi']['title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="fungsi_desc" class="form-label">Kalimat Pengantar</label>
                        <input type="text" id="fungsi_desc" name="fungsi[description]" class="form-control" value="{{ old('fungsi.description', $tf['fungsi']['description']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="fungsi_items" class="form-label">Daftar Poin Fungsi</label>
                        <textarea id="fungsi_items" name="fungsi[items_text]" class="form-control" style="min-height: 150px;" required>{{ old('fungsi.items_text', implode("\n", $tf['fungsi']['items'])) }}</textarea>
                        <span class="form-hint">Pisahkan setiap poin dengan baris baru (Enter).</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">3. Foto Dokumentasi Samping</h2>
                    <p class="editor-card-desc">Dua foto vertikal di kolom kiri sebelah uraian Tugas Pokok &amp; Fungsi.</p>
                </div>
            </div>

            <div class="form-grid-2">
                @foreach($tf['gallery_images'] as $gIdx => $gPath)
                    <div class="subcard-box">
                        <img src="{{ $resolveImg($gPath) }}" alt="Foto dokumentasi {{ $gIdx + 1 }}" class="img-preview-box">
                        <label for="gallery_file_{{ $gIdx }}" class="form-label">
                            {{ $gIdx === 0 ? 'Foto Atas (Kolom Kiri)' : 'Foto Bawah (Kolom Kiri)' }}
                        </label>
                        <input type="file" id="gallery_file_{{ $gIdx }}" name="gallery_files[{{ $gIdx }}]" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <span class="form-hint">Aktif: <code>{{ $gPath }}</code></span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">4. Seksi Kegiatan dan Pelayanan K3</h2>
                    <p class="editor-card-desc">Tiga kartu kegiatan berjejer beserta catatan penutup di bawah halaman.</p>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="bottom_title" class="form-label">Judul Seksi Bawah</label>
                    <input type="text" id="bottom_title" name="bottom_section[title]" class="form-control" value="{{ old('bottom_section.title', $tf['bottom_section']['title']) }}" required>
                </div>
                <div class="form-group">
                    <label for="bottom_subtitle" class="form-label">Subjudul Seksi Bawah</label>
                    <input type="text" id="bottom_subtitle" name="bottom_section[subtitle]" class="form-control" value="{{ old('bottom_section.subtitle', $tf['bottom_section']['subtitle']) }}" required>
                </div>
            </div>

            <hr class="section-divider">

            <div class="form-grid-3">
                @php $cardPositions = ['Kartu Kiri', 'Kartu Tengah', 'Kartu Kanan']; @endphp
                @foreach($tf['bottom_section']['cards'] as $cIdx => $card)
                    <div class="subcard-box">
                        <img src="{{ $resolveImg($card['image']) }}" alt="{{ $card['title'] }}" class="img-preview-box">
                        <div class="form-group">
                            <label class="form-label" for="bcard_file_{{ $cIdx }}">{{ $cardPositions[$cIdx] ?? ('Kartu ' . ($cIdx + 1)) }} &mdash; Ganti Foto</label>
                            <input type="file" id="bcard_file_{{ $cIdx }}" name="bottom_card_files[{{ $cIdx }}]" class="form-control" accept="image/jpeg,image/png,image/webp">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="bcard_title_{{ $cIdx }}">Judul Kartu</label>
                            <input type="text" id="bcard_title_{{ $cIdx }}" name="bottom_section[cards][{{ $cIdx }}][title]" class="form-control" value="{{ old("bottom_section.cards.$cIdx.title", $card['title']) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="bcard_desc_{{ $cIdx }}">Deskripsi Singkat</label>
                            <textarea id="bcard_desc_{{ $cIdx }}" name="bottom_section[cards][{{ $cIdx }}][description]" class="form-control" required>{{ old("bottom_section.cards.$cIdx.description", $card['description']) }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>

            <hr class="section-divider">

            <div class="form-group">
                <label for="footer_note" class="form-label">Catatan Penutup</label>
                <input type="text" id="footer_note" name="footer_note" class="form-control" value="{{ old('footer_note', $tf['footer_note']) }}" required>
            </div>
        </div>

        <div class="save-bar">
            <span class="save-bar-note">Perubahan langsung memperbarui halaman <code>/tugas-fungsi</code>.</span>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Tugas &amp; Fungsi</span>
            </button>
        </div>
    </form>
@endsection
