@extends('admin.layouts.app')

@section('content')
<div class="content-card">
    <h1 class="page-title">{{ $title ?? 'Manajemen' }}</h1>
    <p class="page-subtitle">{{ $description ?? 'Halaman ini sedang dalam tahap pengembangan.' }}</p>

    <div style="background-color: var(--color-slate-light); border: 1px dashed var(--color-border); padding: 2rem; border-radius: 6px; text-align: center; margin-top: 1.5rem;">
        <p style="font-size: 0.95rem; color: var(--color-slate-muted);">
            Fitur dalam modul ini akan tersedia pada tahap pengembangan berikutnya.
        </p>
    </div>
</div>
@endsection
