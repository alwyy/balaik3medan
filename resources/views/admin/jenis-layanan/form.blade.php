@extends('admin.layouts.app')

@section('content')
    @php
        $isEdit = $service !== null;
        $action = $isEdit ? route('admin.jenis-layanan.update', $service['id']) : route('admin.jenis-layanan.store');
    @endphp

    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.jenis-layanan.index') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Daftar Jenis Layanan</span>
            </a>
            <h1 class="page-title">{{ $isEdit ? 'Edit Layanan: ' . $service['judul'] : 'Tambah Layanan K3 Baru' }}</h1>
            <p class="page-subtitle">Detail kartu layanan yang ditampilkan di halaman <code>/jenis</code>.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="cms-alert cms-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
            <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
    @endif

    <form action="{{ $action }}" method="POST">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="editor-card">
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="srv_nomor" class="form-label">Nomor Urut</label>
                    <input type="text" id="srv_nomor" name="nomor" class="form-control" value="{{ old('nomor', $service['nomor'] ?? '07') }}" required>
                </div>
                <div class="form-group">
                    <label for="srv_kat" class="form-label">Kategori</label>
                    <select id="srv_kat" name="kategori_id" class="form-control" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat['id'] }}" {{ old('kategori_id', $service['kategori_id'] ?? '') === $cat['id'] ? 'selected' : '' }}>
                                {{ $cat['nama'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="srv_judul" class="form-label">Judul Layanan</label>
                <input type="text" id="srv_judul" name="judul" class="form-control" value="{{ old('judul', $service['judul'] ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="srv_ringkasan" class="form-label">Ringkasan Layanan</label>
                <textarea id="srv_ringkasan" name="ringkasan" class="form-control" required>{{ old('ringkasan', $service['ringkasan'] ?? '') }}</textarea>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="srv_hukum" class="form-label">Dasar Hukum</label>
                    <input type="text" id="srv_hukum" name="dasar_hukum" class="form-control" value="{{ old('dasar_hukum', $service['dasar_hukum'] ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="srv_status" class="form-label">Status Ketersediaan</label>
                    <input type="text" id="srv_status" name="status" class="form-control" value="{{ old('status', $service['status'] ?? 'Tersedia') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="srv_objek" class="form-label">Sasaran / Objek Layanan</label>
                <input type="text" id="srv_objek" name="objek_layanan" class="form-control" value="{{ old('objek_layanan', $service['objek_layanan'] ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="srv_params" class="form-label">Lingkup Parameter Pengujian / Materi</label>
                <textarea id="srv_params" name="lingkup_parameter_text" class="form-control" style="min-height: 140px;" required>{{ old('lingkup_parameter_text', implode("\n", $service['lingkup_parameter'] ?? [])) }}</textarea>
                <span class="form-hint">Masukkan satu parameter per baris.</span>
            </div>
        </div>

        <div class="save-bar">
            <a href="{{ route('admin.jenis-layanan.index') }}" class="btn-secondary-cms">Batal</a>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Layanan' }}</span>
            </button>
        </div>
    </form>
@endsection
