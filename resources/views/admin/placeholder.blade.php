@extends('admin.layouts.app')

@section('content')
<div class="content-card">
    <h1 class="page-title">{{ $title ?? 'Manajemen Konten' }}</h1>
    <p class="page-subtitle">{{ $description ?? 'Halaman editor modul ini sedang dipersiapkan.' }}</p>

    <div class="subcard-box" style="text-align: center; padding: 2rem; margin-top: 1.25rem;">
        <p style="font-size: 0.92rem; color: var(--cms-text); font-weight: 600; margin-bottom: 0.35rem;">
            Fitur ini akan tersedia pada tahap pengembangan berikutnya.
        </p>
        <p style="font-size: 0.84rem; color: var(--cms-text-muted); margin-bottom: 1.25rem;">
            Struktur tampilan CMS sudah siap dihubungkan dengan halaman penyuntingan konten.
        </p>
        <a href="{{ route('admin.dashboard') }}" class="btn-primary-cms">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>
</div>
@endsection
