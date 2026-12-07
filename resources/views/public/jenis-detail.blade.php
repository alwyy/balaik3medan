@extends('layouts.app')

@section('content')
<style nonce="{{ $cspNonce ?? '' }}">
.detail-page-wrap {
    background: var(--color-bg, #f8fafc);
    color: var(--color-text-body, #334155);
    min-height: calc(100vh - 180px);
    padding: 28px 0 70px;
}

.detail-container {
    max-width: 1120px;
    margin: 0 auto;
    padding: 0 24px;
}

.detail-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    font-size: 13px;
    color: #64748b;
    margin-bottom: 20px;
}

.detail-breadcrumb a {
    color: #09377D;
    text-decoration: none;
    font-weight: 600;
}

.detail-hero-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top: 4px solid #09377D;
    border-radius: 16px;
    padding: 28px;
    margin-bottom: 24px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
}

.detail-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 14px;
}

.detail-badge-cat {
    background: #eff6ff;
    color: #09377D;
    border: 1px solid #bfdbfe;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
}

.detail-badge-kan {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
}

.detail-badge-dev {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
}

.detail-badge-active {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
}

.detail-title {
    font-family: var(--font-title, 'Montserrat', sans-serif);
    font-size: 28px;
    font-weight: 700;
    color: #09377D;
    margin: 0 0 12px;
    line-height: 1.3;
}

.detail-desc {
    font-size: 15.5px;
    line-height: 1.7;
    color: #334155;
    margin: 0;
}

.detail-layout {
    display: grid;
    grid-template-columns: 1.65fr 1fr;
    gap: 24px;
    align-items: start;
}

.detail-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
}

.detail-panel h2 {
    font-family: var(--font-title, 'Montserrat', sans-serif);
    font-size: 18px;
    font-weight: 700;
    color: #09377D;
    margin: 0 0 14px;
}

.param-table-wrap {
    overflow-x: auto;
}

.param-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.param-table th {
    background: #f8fafc;
    color: #09377D;
    text-align: left;
    padding: 11px 12px;
    border-bottom: 2px solid #cbd5e1;
    font-weight: 700;
}

.param-table td {
    padding: 11px 12px;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: top;
}

.detail-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 14px;
}

.detail-info-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
}

.detail-info-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
}

.detail-info-value {
    font-size: 14px;
    color: #0f172a;
    font-weight: 500;
    line-height: 1.5;
}

.detail-sidebar-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
}

.detail-action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 12px 18px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    margin-bottom: 10px;
    cursor: pointer;
    box-sizing: border-box;
    border: none;
}

.detail-action-btn.is-active {
    background: #15803d;
    color: #ffffff;
}

.detail-action-btn.is-dev {
    background: #09377D;
    color: #ffffff;
}

.detail-cart-btn {
    background: #ffffff;
    color: #09377D;
    border: 1px solid #09377D;
}

.detail-secondary-btn {
    background: #f1f5f9;
    color: #09377D;
    border: 1px solid #cbd5e1;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 16px;
}

.related-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.related-card h3 {
    font-size: 15.5px;
    color: #09377D;
    margin: 0 0 8px;
}

@media (max-width: 860px) {
    .detail-layout {
        grid-template-columns: 1fr;
    }
    .detail-title {
        font-size: 22px;
    }
}
</style>

<div class="detail-page-wrap">
    <div class="detail-container">

        <nav class="detail-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ url('/jenis') }}">Jenis Layanan</a>
            <span aria-hidden="true">/</span>
            <a href="{{ url('/jenis?kategori=' . urlencode($service['kategori'] ?? '')) }}">{{ $categoryInfo['nama'] ?? 'Kategori' }}</a>
            <span aria-hidden="true">/</span>
            <span>{{ $service['nama'] }}</span>
        </nav>

        <header class="detail-hero-card">
            <div class="detail-badges">
                <span class="detail-badge-cat">{{ $categoryInfo['nama'] ?? $service['kategori_nama'] }}</span>
                @if (!empty($service['terakreditasi_kan']))
                    <span class="detail-badge-kan">Terakreditasi {{ $kanStatus['code'] ?? 'KAN LP-812-IDN' }}</span>
                @endif
                @if ($externalEnabled)
                    <span class="detail-badge-active">Permohonan Online Aktif</span>
                @else
                    <span class="detail-badge-dev">Segera hadir (Portal Eksternal)</span>
                @endif
            </div>
            <h1 class="detail-title">{{ $service['nama'] }}</h1>
            <p class="detail-desc">{{ $service['deskripsi'] }}</p>
        </header>

        <div class="detail-layout">
            <div>
                <section class="detail-panel" aria-labelledby="heading-parameter">
                    <h2 id="heading-parameter">Daftar Parameter &amp; Metode</h2>
                    @if (!empty($service['parameter']))
                        <div class="param-table-wrap">
                            <table class="param-table">
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Metode / Acuan</th>
                                        <th>Status KAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($service['parameter'] as $param)
                                        <tr>
                                            <td>
                                                <strong>{{ $param['nama'] }}</strong>
                                                @if (!empty($param['catatan']))
                                                    <div style="font-size: 12px; color: #92400e; margin-top: 4px;">
                                                        Catatan konfirmasi: metode sedang diverifikasi unit terkait.
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ !empty($param['metode']) ? $param['metode'] : 'Menunggu konfirmasi' }}</td>
                                            <td>
                                                @if (!empty($param['kan']))
                                                    <span class="detail-badge-kan">Terakreditasi KAN</span>
                                                @else
                                                    <span style="font-size: 12.5px; color: #64748b;">Non-KAN</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p style="color: #64748b; margin: 0;">Rincian parameter sedang menunggu konfirmasi resmi dari unit teknis terkait.</p>
                    @endif
                </section>

                <section class="detail-panel" aria-labelledby="heading-info">
                    <h2 id="heading-info">Persyaratan, Hasil Dokumen &amp; Estimasi Waktu</h2>
                    <div class="detail-info-grid">
                        <div class="detail-info-box">
                            <div class="detail-info-label">Persyaratan</div>
                            <div class="detail-info-value">
                                {{ !empty($service['persyaratan']) ? $service['persyaratan'] : 'Menunggu konfirmasi resmi' }}
                            </div>
                        </div>
                        <div class="detail-info-box">
                            <div class="detail-info-label">Hasil Dokumen</div>
                            <div class="detail-info-value">
                                {{ !empty($service['hasil_dokumen']) ? $service['hasil_dokumen'] : 'Menunggu konfirmasi resmi' }}
                            </div>
                        </div>
                        <div class="detail-info-box">
                            <div class="detail-info-label">Estimasi Waktu</div>
                            <div class="detail-info-value">
                                {{ !empty($service['estimasi_waktu']) ? $service['estimasi_waktu'] : 'Menunggu konfirmasi resmi' }}
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="detail-sidebar-card" aria-label="Tindakan Layanan">
                <h2 style="font-size: 17px; color: #09377D; margin: 0 0 12px;">Ringkasan Regulasi &amp; Aksi</h2>
                <div style="font-size: 13.5px; margin-bottom: 16px; color: #334155; line-height: 1.6;">
                    <div><strong>Dasar Hukum:</strong> {{ !empty($service['dasar_hukum']) ? $service['dasar_hukum'] : 'Menunggu konfirmasi' }}</div>
                    <div><strong>Metode:</strong> {{ !empty($service['metode']) ? $service['metode'] : 'Menunggu konfirmasi' }}</div>
                </div>

                <a href="{{ url('/jenis/' . $service['slug'] . '/ajukan') }}"
                   class="detail-action-btn {{ $externalEnabled ? 'is-active' : 'is-dev' }}">
                    {{ $service['action']['label'] ?? 'Ajukan Permohonan' }}
                </a>

                <button type="button"
                        id="detailAddToCart"
                        class="detail-action-btn detail-cart-btn"
                        data-slug="{{ $service['slug'] }}">
                    + Tambah ke Order
                </button>
                <div id="detailCartNote" style="font-size: 12px; color: #065f46; min-height: 18px; margin-bottom: 10px;" aria-live="polite"></div>

                <a href="{{ url('/jenis') }}" class="detail-action-btn detail-secondary-btn" style="margin-bottom: 0;">
                    Kembali ke Katalog Layanan
                </a>
            </aside>
        </div>

        @if (!empty($relatedServices))
            <section style="margin-top: 12px;" aria-labelledby="heading-related">
                <h2 id="heading-related" style="font-family: var(--font-title, 'Montserrat', sans-serif); font-size: 20px; color: #09377D; margin: 0 0 14px;">
                    Layanan Terkait
                </h2>
                <div class="related-grid">
                    @foreach ($relatedServices as $rel)
                        <article class="related-card">
                            <div>
                                <div style="font-size: 11.5px; font-weight: 700; color: #64748b; margin-bottom: 6px;">{{ $rel['kategori_nama'] }}</div>
                                <h3>{{ $rel['nama'] }}</h3>
                                <p style="font-size: 13px; color: #475569; margin: 0 0 14px;">{{ $rel['deskripsi'] }}</p>
                            </div>
                            <a href="{{ url('/jenis/' . $rel['slug']) }}" class="detail-action-btn detail-secondary-btn" style="margin-bottom: 0;">Lihat Detail</a>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>

<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('detailAddToCart');
    const note = document.getElementById('detailCartNote');
    const CART_KEY = 'balaik3_service_cart_v1';
    if (!btn) return;

    const slug = btn.getAttribute('data-slug') || '';

    function syncButton() {
        try {
            const raw = localStorage.getItem(CART_KEY);
            const items = raw ? JSON.parse(raw) : [];
            const exists = Array.isArray(items) && items.includes(slug);
            btn.textContent = exists ? '✓ Sudah di Order' : '+ Tambah ke Order';
        } catch (e) {}
    }

    btn.addEventListener('click', function() {
        try {
            const raw = localStorage.getItem(CART_KEY);
            let items = raw ? JSON.parse(raw) : [];
            if (!Array.isArray(items)) items = [];
            if (items.includes(slug)) {
                items = items.filter(s => s !== slug);
                if (note) note.textContent = 'Layanan dihapus dari Order browser Anda.';
            } else {
                items.push(slug);
                if (note) note.textContent = 'Layanan ditambahkan ke Order browser Anda.';
            }
            localStorage.setItem(CART_KEY, JSON.stringify(items));
            syncButton();
        } catch (e) {}
    });

    syncButton();
});
</script>
@endsection
