@extends('admin.layouts.app')

@section('extraHead')
<style nonce="{{ $cspNonce ?? '' }}">
    .galeri-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .galeri-card {
        background: var(--cms-surface);
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius-lg);
        box-shadow: var(--cms-shadow-card);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease;
    }

    .galeri-card:hover {
        border-color: var(--cms-border-strong);
        box-shadow: 0 6px 20px -4px rgba(15, 23, 42, 0.08);
        transform: translateY(-1px);
    }

    .galeri-card-img {
        width: 100%;
        height: 175px;
        object-fit: cover;
        background: var(--cms-surface-alt);
        display: block;
    }

    .galeri-card-body {
        padding: 1rem 1.1rem;
        flex: 1;
    }

    .galeri-meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.74rem;
        color: var(--cms-text-muted);
    }

    .galeri-tag {
        padding: 2px 8px;
        border-radius: 5px;
        background: var(--cms-navy-soft);
        color: var(--cms-navy);
        font-weight: 600;
    }

    .galeri-card-title {
        font-family: var(--cms-font-display);
        font-size: 0.94rem;
        font-weight: 700;
        color: var(--cms-text);
        margin-bottom: 0.35rem;
        line-height: 1.35;
    }

    .galeri-card-cap {
        font-size: 0.8rem;
        color: var(--cms-text-muted);
        line-height: 1.45;
    }

    .galeri-card-foot {
        padding: 0.65rem 1rem;
        border-top: 1px solid var(--cms-border);
        background: var(--cms-surface-alt);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    @media (max-width: 980px) { .galeri-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 620px) { .galeri-grid { grid-template-columns: 1fr; } }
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
            <h1 class="page-title">Kelola Galeri Kegiatan ({{ count($posts) }})</h1>
            <p class="page-subtitle">Postingan tampil di halaman <code>/galeri</code> dan carousel Aktivitas Terkini di Beranda.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('galeri') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau Galeri</span>
            </a>
            <a href="{{ route('admin.galeri.create') }}" class="btn-primary-cms">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Kegiatan</span>
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="cms-alert cms-alert-success" role="status">
            <i class="fa-regular fa-circle-check" style="margin-top: 2px;"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <div class="galeri-grid">
        @forelse($posts as $post)
            <article class="galeri-card">
                <div>
                    <img src="{{ $resolveImg($post['image'] ?? 'assets/activities/post_1.jpg') }}" alt="{{ $post['title'] }}" class="galeri-card-img">
                    <div class="galeri-card-body">
                        <div class="galeri-meta-row">
                            <span class="galeri-tag">{{ $post['tag'] ?? '#KegiatanK3' }}</span>
                            <span>{{ $post['date'] ?? '-' }}</span>
                        </div>
                        <h3 class="galeri-card-title">{{ $post['title'] }}</h3>
                        <p class="galeri-card-cap">{{ $post['caption'] }}</p>
                    </div>
                </div>
                <div class="galeri-card-foot">
                    <a href="{{ route('admin.galeri.edit', $post['id']) }}" class="btn-sm-edit">Edit</a>
                    <form action="{{ route('admin.galeri.destroy', $post['id']) }}" method="POST" onsubmit="return confirm('Hapus postingan {{ addslashes($post['title']) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm-del">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="editor-card" style="grid-column: 1 / -1; text-align: center; padding: 2.5rem; color: var(--cms-text-muted);">
                Belum ada dokumentasi kegiatan. Klik "Tambah Kegiatan" untuk menambahkan postingan baru.
            </div>
        @endforelse
    </div>
@endsection
