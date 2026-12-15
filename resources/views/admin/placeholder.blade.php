@extends('admin.layouts.app')

@section('content')
<div class="content-card">
    <h1 class="page-title">{{ $title ?? 'Manajemen Konten' }}</h1>
    <p class="page-subtitle">{{ $description ?? 'Halaman editor modul ini sedang dipersiapkan.' }}</p>

    <div style="background: var(--cms-surface-alt); border: 1px dashed var(--cms-border-strong); padding: 2rem; border-radius: 8px; text-align: center; margin-top: 1.25rem;">
        <p style="font-size: 0.9rem; color: var(--cms-text); font-weight: 600; margin-bottom: 0.35rem;">
            Fitur ini akan tersedia pada tahap pengembangan berikutnya.
        </p>
        <p style="font-size: 0.82rem; color: var(--cms-text-muted); margin-bottom: 1.15rem;">
            Struktur tampilan CMS sudah siap dihubungkan dengan halaman penyuntingan konten.
        </p>
        <a href="{{ route('admin.dashboard') }}" class="btn-primary-cms">
            &larr; Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
