@extends('layouts.app')

@section('content')
<style nonce="{{ $cspNonce ?? '' }}">
.ajukan-wrap {
    background: var(--color-bg, #f8fafc);
    min-height: calc(100vh - 180px);
    padding: 40px 20px 72px;
}

.ajukan-card {
    max-width: 760px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top: 4px solid #f59e0b;
    border-radius: 16px;
    padding: 32px 28px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
}

.ajukan-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    font-size: 12.5px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 999px;
    margin-bottom: 16px;
}

.ajukan-title {
    font-family: var(--font-title, 'Montserrat', sans-serif);
    font-size: 24px;
    font-weight: 700;
    color: #09377D;
    margin: 0 0 12px;
}

.ajukan-lead {
    font-size: 15px;
    color: #334155;
    line-height: 1.7;
    margin: 0 0 22px;
}

.ajukan-summary {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
    margin-bottom: 24px;
    font-size: 14px;
    line-height: 1.6;
}

.ajukan-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.ajukan-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #09377D;
    color: #ffffff;
    font-weight: 700;
    font-size: 14px;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
}

.ajukan-btn-primary:hover {
    background: #124b9e;
    color: #ffffff;
}

.ajukan-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: #09377D;
    border: 1px solid #cbd5e1;
    font-weight: 600;
    font-size: 14px;
    padding: 12px 18px;
    border-radius: 10px;
    text-decoration: none;
}
</style>

<div class="ajukan-wrap">
    <div class="ajukan-card">
        <div class="ajukan-badge">
            <i class="fa-solid fa-clock" aria-hidden="true"></i>
            <span>Segera hadir &bull; Fitur Dalam Pengembangan</span>
        </div>

        <h1 class="ajukan-title">Portal Pengajuan Online Dalam Pengembangan</h1>
        <p class="ajukan-lead">
            Sistem pengajuan layanan online eksternal untuk <strong>{{ $service['nama'] }}</strong> saat ini masih dalam tahap pengembangan dan integrasi. Untuk sementara, permohonan dapat dikirim langsung melalui surat elektronik resmi Balai K3 Medan.
        </p>

        <div class="ajukan-summary">
            <div><strong>Layanan Dipilih:</strong> {{ $service['nama'] }}</div>
            <div><strong>Kategori:</strong> {{ $service['kategori_nama'] ?? $service['kategori'] }}</div>
            <div><strong>Email Resmi Tujuan:</strong> {{ $fallbackEmail }}</div>
            @if (!empty($contactInfo['address']))
                <div><strong>Alamat Kantor:</strong> {{ $contactInfo['address'] }}</div>
            @endif
        </div>

        <div class="ajukan-actions">
            <a href="{{ $mailtoUrl }}" target="_blank" rel="noopener noreferrer" class="ajukan-btn-primary">
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                <span>Kirim Permohonan via Email ({{ $fallbackEmail }})</span>
            </a>
            <a href="{{ url('/kontak') }}" class="ajukan-btn-secondary">Halaman Kontak Resmi</a>
            <a href="{{ url('/jenis/' . $service['slug']) }}" class="ajukan-btn-secondary">Kembali ke Detail</a>
        </div>
    </div>
</div>
@endsection
