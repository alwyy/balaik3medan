@extends('layouts.app')

@section('content')
@php
    $c = $contact ?? config('layanan.contact', []);
    $kan = $kanStatus ?? \App\Models\JenisLayananModel::getKanAccreditationStatus();
    $coords = $c['coordinates'] ?? ['lat' => null, 'lng' => null, 'fallback_center' => [3.685, 98.665]];
    $hasExactCoords = !is_null($coords['lat'] ?? null) && !is_null($coords['lng'] ?? null);
@endphp

<style nonce="{{ $cspNonce ?? '' }}">
.kontak-page-wrap {
    background: var(--color-bg, #f8fafc);
    padding: 36px 0 70px;
    min-height: calc(100vh - 180px);
}
.kontak-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 0 24px;
}
.kontak-header {
    text-align: center;
    max-width: 780px;
    margin: 0 auto 36px;
}
.kontak-title {
    font-size: 32px;
    font-weight: 800;
    color: var(--color-primary, #09377D);
    margin: 0 0 10px;
}
.kontak-subtitle {
    font-size: 15px;
    color: #475569;
    line-height: 1.6;
    margin: 0;
}
.kontak-grid {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 28px;
    align-items: start;
}
.kontak-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top: 4px solid var(--color-primary, #09377D);
    border-radius: 16px;
    padding: 28px 26px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}
.kontak-card h2 {
    font-size: 19px;
    font-weight: 700;
    color: var(--color-primary, #09377D);
    margin: 0 0 18px;
}
.kontak-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.kontak-item {
    display: flex;
    flex-direction: column;
    gap: 3px;
    padding-bottom: 12px;
    border-bottom: 1px dashed #e2e8f0;
}
.kontak-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.kontak-lbl {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
}
.kontak-val {
    font-size: 14.5px;
    font-weight: 600;
    color: #0f172a;
}
.kontak-val a {
    color: var(--color-primary, #09377D);
    text-decoration: none;
}
.kontak-val a:hover {
    text-decoration: underline;
}
.kontak-cert-box {
    margin-top: 20px;
    padding: 16px 18px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
}
.kontak-cert-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 4px 12px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 700;
    background: rgba(16, 185, 129, 0.12);
    color: #065f46;
    border: 1px solid rgba(16, 185, 129, 0.3);
    margin-bottom: 8px;
}
.kontak-map-box {
    width: 100%;
    height: 360px;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #cbd5e1;
    background: #e2e8f0;
}
.kontak-map-note {
    margin-top: 12px;
    font-size: 12.5px;
    color: #475569;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
}
@media (max-width: 900px) {
    .kontak-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="kontak-page-wrap">
    <div class="kontak-container">
        <header class="kontak-header">
            <h1 class="kontak-title">Kontak &amp; Lokasi Kantor</h1>
            <p class="kontak-subtitle">
                Hubungi Balai Keselamatan dan Kesehatan Kerja (K3) Medan untuk informasi layanan pengujian, pemeriksaan kesehatan kerja, bimbingan teknis, dan konsultasi K3.
            </p>
        </header>

        <div class="kontak-grid">
            <section class="kontak-card" aria-label="Informasi Kontak Resmi">
                <h2>Informasi Resmi</h2>
                <ul class="kontak-list">
                    <li class="kontak-item">
                        <span class="kontak-lbl">Alamat Kantor</span>
                        <span class="kontak-val">{{ $c['address'] ?? 'Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244' }}</span>
                    </li>
                    <li class="kontak-item">
                        <span class="kontak-lbl">Email Resmi</span>
                        <span class="kontak-val">
                            <a href="mailto:{{ $c['email'] ?? 'tu.balaik3medan@kemnaker.go.id' }}">{{ $c['email'] ?? 'tu.balaik3medan@kemnaker.go.id' }}</a>
                        </span>
                    </li>
                    <li class="kontak-item">
                        <span class="kontak-lbl">Website Resmi</span>
                        <span class="kontak-val">
                            <a href="{{ $c['website'] ?? 'https://balaik3medan.kemnaker.go.id' }}" target="_blank" rel="noopener noreferrer">{{ $c['website_label'] ?? 'balaik3medan.kemnaker.go.id' }}</a>
                        </span>
                    </li>
                    <li class="kontak-item">
                        <span class="kontak-lbl">Telepon</span>
                        <span class="kontak-val">{{ $c['phone'] ?? '(061) 6850613' }}</span>
                    </li>
                    <li class="kontak-item">
                        <span class="kontak-lbl">Media Sosial Resmi</span>
                        <span class="kontak-val">
                            Instagram: <a href="{{ $c['social']['instagram']['url'] ?? 'https://www.instagram.com/balaik3medan' }}" target="_blank" rel="noopener noreferrer">{{ $c['social']['instagram']['handle'] ?? '@balaik3medan' }}</a><br>
                            Facebook: {{ $c['social']['facebook']['name'] ?? 'Balai Keselamatan dan Kesehatan Kerja Medan' }}<br>
                            YouTube: {{ $c['social']['youtube']['name'] ?? 'Balai K3 Medan' }}
                        </span>
                    </li>
                </ul>

                <div class="kontak-cert-box">
                    <div class="kontak-cert-badge">
                        <span>{{ $kan['code'] ?? 'KAN LP-812-IDN' }} &bull; {{ $kan['status_label'] ?? 'Berlaku' }}</span>
                    </div>
                    <p style="margin:0;font-size:13.5px;color:#334155;line-height:1.5;">
                        Terakreditasi <strong>{{ $kan['standard'] ?? 'SNI ISO/IEC 17025:2017' }}</strong>, berlaku s.d. <strong>{{ $kan['valid_until_label'] ?? '22 Mei 2027' }}</strong>.
                    </p>
                    {{-- TODO(konfirmasi): ISO 9001:2015 (QMS40937) tercatat kedaluwarsa 18 Desember 2023 di Buku Panduan sehingga tidak ditampilkan sebagai sertifikasi berlaku --}}
                </div>
            </section>

            <section class="kontak-card" aria-label="Peta Lokasi Kantor">
                <h2>Peta Lokasi Balai K3 Medan</h2>
                <div id="kontak-office-map" class="kontak-map-box" aria-label="Peta Interaktif Lokasi Balai K3 Medan"></div>
                <div class="kontak-map-note">
                    @if ($hasExactCoords)
                        Koordinat terverifikasi: {{ $coords['lat'] }}, {{ $coords['lng'] }}.
                    @else
                        Menampilkan area Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244 (koordinat tepat menunggu konfirmasi resmi).
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>

<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function() {
    const mapEl = document.getElementById('kontak-office-map');
    if (!mapEl || typeof L === 'undefined') return;

    const exactLat = @json($coords['lat'] ?? null);
    const exactLng = @json($coords['lng'] ?? null);
    const fallbackCenter = @json($coords['fallback_center'] ?? [3.685, 98.665]);
    const center = (exactLat !== null && exactLng !== null) ? [exactLat, exactLng] : fallbackCenter;

    const map = L.map(mapEl, { attributionControl: false }).setView(center, 14);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

    if (exactLat !== null && exactLng !== null) {
        L.marker([exactLat, exactLng]).addTo(map)
            .bindPopup('<strong>Balai K3 Medan</strong><br>Jl. Medan-Belawan Km. 11,5 No. 64 Medan 20244')
            .openPopup();
    }
});
</script>
@endsection
