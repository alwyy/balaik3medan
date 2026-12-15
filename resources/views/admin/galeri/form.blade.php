@extends('admin.layouts.app')

@section('content')
    @php
        $isEdit = $post !== null;
        $action = $isEdit ? route('admin.galeri.update', $post['id']) : route('admin.galeri.store');
        $currentImg = $post['image'] ?? '';
        $imgSrc = $currentImg !== '' ? ((str_starts_with($currentImg, 'http://') || str_starts_with($currentImg, 'https://')) ? $currentImg : asset($currentImg)) : '';
    @endphp

    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.galeri.index') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Daftar Galeri</span>
            </a>
            <h1 class="page-title">{{ $isEdit ? 'Edit Kegiatan: ' . $post['title'] : 'Tambah Dokumentasi Kegiatan' }}</h1>
            <p class="page-subtitle">Tampil pada halaman <code>/galeri</code> dan carousel Aktivitas Terkini di Beranda.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="cms-alert cms-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
            <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
    @endif

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="editor-card">
            <div class="form-group">
                <label for="gl_title" class="form-label">Judul Kegiatan</label>
                <input type="text" id="gl_title" name="title" class="form-control" value="{{ old('title', $post['title'] ?? '') }}" required>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="gl_tag" class="form-label">Tagar / Kategori</label>
                    <input type="text" id="gl_tag" name="tag" class="form-control" value="{{ old('tag', $post['tag'] ?? '#KegiatanK3') }}" required>
                </div>
                <div class="form-group">
                    <label for="gl_date" class="form-label">Tanggal Tampil</label>
                    <input type="text" id="gl_date" name="date" class="form-control" value="{{ old('date', $post['date'] ?? date('d M Y')) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="gl_caption" class="form-label">Keterangan / Caption</label>
                <textarea id="gl_caption" name="caption" class="form-control" required>{{ old('caption', $post['caption'] ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="gl_url" class="form-label">Tautan Postingan Instagram</label>
                <input type="url" id="gl_url" name="url" class="form-control" value="{{ old('url', $post['url'] ?? 'https://www.instagram.com/balaik3medan') }}" required>
            </div>

            <div class="form-group">
                <label for="gl_img" class="form-label">Foto Kegiatan {{ $isEdit ? '(Opsional jika tidak diganti)' : '(Wajib)' }}</label>
                @if($isEdit && $imgSrc !== '')
                    <div style="margin-bottom: 0.65rem;">
                        <img src="{{ $imgSrc }}" alt="Preview" style="width: 180px; height: 120px; object-fit: cover; border-radius: 6px; border: 1px solid var(--cms-border);">
                    </div>
                @endif
                <input type="file" id="gl_img" name="image_file" class="form-control" accept="image/jpeg,image/png,image/webp" {{ $isEdit ? '' : 'required' }}>
                <span class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</span>
            </div>
        </div>

        <div class="save-bar">
            <a href="{{ route('admin.galeri.index') }}" class="btn-secondary-cms">Batal</a>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kegiatan' }}</span>
            </button>
        </div>
    </form>
@endsection
