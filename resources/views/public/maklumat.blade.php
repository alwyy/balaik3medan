@extends('layouts.app')

@section('content')
<style nonce="{{ $cspNonce ?? '' }}">
.maklumat-section {
    padding: 28px 20px 56px;
    background: var(--color-bg, #f8fafc);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    position: relative;
    overflow: hidden;
    min-height: calc(100vh - 180px);
}

/* DEKORASI WATERMARK LOGO KEMNAKER (KIRI ATAS & KANAN BAWAH) */
.abstract-line-decor {
    position: absolute;
    pointer-events: none;
    z-index: 1;
    user-select: none;
    opacity: 0.06;
    transition: opacity 0.3s ease;
}

.abstract-line-decor.decor-top-left {
    top: -50px;
    left: -60px;
    width: 340px;
    max-width: 34vw;
    height: auto;
    transform: rotate(-12deg);
}

.abstract-line-decor.decor-bottom-right {
    bottom: -60px;
    right: -60px;
    width: 380px;
    max-width: 38vw;
    height: auto;
    transform: rotate(12deg);
}

.abstract-line-img {
    width: 100%;
    height: auto;
    display: block;
}

/* KARTU PUTIH PEMBUNGKUS PROPORTIONAL CONTAINER QUERY (SEPERTI SERTIFIKAT / BBK3 JAKARTA) */
.maklumat-outer-card {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 760px;
    background: #ffffff;
    border-radius: 18px;
    padding: clamp(10px, 2.2vw, 18px);
    border: 1px solid rgba(226, 232, 240, 0.9);
    box-shadow: 0 14px 40px rgba(15, 23, 42, 0.10), 0 4px 12px rgba(0, 0, 0, 0.05);
    box-sizing: border-box;
    container-type: inline-size;
}

.maklumat-frame {
    position: relative;
    z-index: 2;
    background: #ffffff;
    width: 100%;
    padding: 3.4cqw 5.2cqw 5cqw;
    box-sizing: border-box;
    overflow: hidden;
    /* BINGKAI EMAS / GOLD ORNATE FRAME PROPORSIONAL */
    border-style: solid;
    border-width: 5.8cqw;
    border-image-source: url('<?= asset('assets/gold_frame.png') ?>');
    border-image-slice: 81 80 80 80;
    border-image-repeat: stretch;
    background-clip: padding-box;
}

/* WATERMARK OPACITY WARNA LOGO KEMNAKER */
.maklumat-watermark {
    position: absolute;
    top: 52%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 54cqw;
    max-width: 72%;
    pointer-events: none;
    user-select: none;
    z-index: 1;
    opacity: 0.08;
    display: flex;
    align-items: center;
    justify-content: center;
}

.maklumat-watermark-img {
    width: 100%;
    height: auto;
    object-fit: contain;
}

.maklumat-header,
.maklumat-title,
.maklumat-content {
    position: relative;
    z-index: 2;
}

@media (max-width: 992px) {
    .abstract-line-decor {
        opacity: 0.12;
    }
    .abstract-line-decor.decor-top-left {
        top: -60px;
        left: -80px;
        width: 320px;
    }
    .abstract-line-decor.decor-bottom-right {
        bottom: -70px;
        right: -90px;
        width: 360px;
    }
}

@media (max-width: 768px) {
    .maklumat-section {
        padding: 18px 14px 36px;
    }
    .abstract-line-decor {
        opacity: 0.08;
    }
    .abstract-line-decor.decor-top-left {
        top: -70px;
        left: -90px;
        width: 240px;
    }
    .abstract-line-decor.decor-bottom-right {
        bottom: -70px;
        right: -90px;
        width: 260px;
    }
}

/* KOP SURAT & 3 LOGO SEJAJAR PROPORSIONAL */
.maklumat-header {
    margin-bottom: 2.6cqw;
    text-align: center;
}

.maklumat-logos-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4.2cqw;
    margin: 0 auto 2cqw;
    padding: 0;
}

.logo-item {
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-item.logo-left img {
    height: 7cqw;
    width: auto;
    object-fit: contain;
    transition: transform 0.25s ease;
}

.logo-item.logo-center img {
    height: 10cqw;
    width: auto;
    object-fit: contain;
    transition: transform 0.25s ease;
}

.logo-item.logo-right img {
    height: 7cqw;
    width: auto;
    object-fit: contain;
    transition: transform 0.25s ease;
}

.logo-item img:hover {
    transform: scale(1.05);
}

.maklumat-header-text h4 {
    margin: 0.3cqw 0;
    font-size: 1.9cqw;
    color: var(--color-text-main, #0f172a);
    font-weight: 700;
    line-height: 1.35;
    text-align: center;
}

.maklumat-brand-title {
    margin-top: 0.5cqw;
}

.maklumat-brand-title span {
    display: block;
    font-size: 2cqw;
    color: var(--color-text-main, #0f172a);
    font-weight: 800;
    line-height: 1.35;
    text-align: center;
    letter-spacing: 0.02em;
}

.maklumat-title {
    text-align: center;
    font-size: 4.1cqw;
    letter-spacing: 0.05em;
    margin: 3.4cqw 0 2.6cqw;
    color: var(--color-primary, #09377D);
    font-weight: 800;
    position: relative;
}

.maklumat-title::after {
    content: '';
    display: block;
    width: 8cqw;
    height: 0.4cqw;
    min-height: 2px;
    background: var(--color-primary, #09377D);
    margin: 1.4cqw auto 0;
    border-radius: 2px;
}

.maklumat-content {
    text-align: center;
    font-size: 2cqw;
    line-height: 1.78;
    color: var(--color-text-body, #334155);
}

.maklumat-content p {
    margin: 0 0 1.4cqw;
}

.maklumat-isi {
    font-weight: 700;
    margin: 2.6cqw auto 3.2cqw;
    max-width: 88%;
    font-size: 2.15cqw;
    line-height: 1.72;
    color: var(--color-text-main, #0f172a);
    padding: 0.8cqw 1.4cqw;
    background: transparent;
    border: none;
}

.maklumat-jabatan {
    margin-top: 2.8cqw;
    font-weight: 700;
    color: var(--color-text-main, #0f172a);
    letter-spacing: 0.03em;
}

.maklumat-ttd {
    margin-top: 1.8cqw;
}

.maklumat-valid-date {
    font-size: 1.7cqw;
    color: #475569;
    margin-bottom: 1.6cqw !important;
}

.barcode-link {
    display: inline-block;
    cursor: pointer;
    border-radius: 1.2cqw;
    padding: 0.5cqw;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
}

.barcode-link:hover {
    transform: translateY(-2px) scale(1.03);
}

.barcode-link .barcode-img-box {
    width: 15.5cqw;
    height: 15.5cqw;
    margin: 0 auto 1.2cqw;
    border-radius: 1.2cqw;
}

.barcode-link img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
</style>

<!-- MAKLUMAT CONTENT -->
<section class="maklumat-section">

    <!-- DEKORASI LOGO KEMNAKER KIRI ATAS -->
    <div class="abstract-line-decor decor-top-left" aria-hidden="true">
        <img src="<?= asset('assets/logokemnaker_blue.png') ?>" alt="" class="abstract-line-img">
    </div>

    <!-- DEKORASI LOGO KEMNAKER KANAN BAWAH -->
    <div class="abstract-line-decor decor-bottom-right" aria-hidden="true">
        <img src="<?= asset('assets/logokemnaker_blue.png') ?>" alt="" class="abstract-line-img">
    </div>

    <div class="maklumat-outer-card">
    <div class="maklumat-frame">

        <!-- WATERMARK OPACITY WARNA DARI LOGO KEMNAKER -->
        <div class="maklumat-watermark" aria-hidden="true">
            <img src="<?= asset('assets/kemnaker_mark.png') ?>?v=<?= file_exists(public_path('assets/kemnaker_mark.png')) ? filemtime(public_path('assets/kemnaker_mark.png')) : time() ?>" alt="" class="maklumat-watermark-img">
        </div>

        <div class="maklumat-header">
            <!-- 3 LOGO SEJAJAR HORIZONTAL (SESUAI UKURAN & POSISI ACUAN) -->
            <div class="maklumat-logos-row">
                <div class="logo-item logo-left">
                    <img src="<?= asset('assets/binwasnaker.png') ?>" alt="Binwasnaker">
                </div>
                <div class="logo-item logo-center">
                    <img src="<?= asset('assets/kemnaker_mark.png') ?>?v=<?= file_exists(public_path('assets/kemnaker_mark.png')) ? filemtime(public_path('assets/kemnaker_mark.png')) : time() ?>" alt="Kemnaker">
                </div>
                <div class="logo-item logo-right">
                    <img src="<?= asset('assets/penguji k3.png') ?>" alt="Penguji K3">
                </div>
            </div>

            <!-- TEKS KOP SURAT KEMENTERIAN DI BAWAHNYA -->
            <div class="maklumat-header-text">
                <h4>KEMENTERIAN KETENAGAKERJAAN</h4>
                <h4>DIREKTORAT JENDERAL PEMBINAAN PENGAWASAN<br>KETENAGAKERJAAN DAN K3</h4>
                <div class="maklumat-brand-title">
                    <span>BALAI KESELAMATAN DAN KESEHATAN KERJA MEDAN</span>
                </div>
            </div>
        </div>

        <h1 class="maklumat-title">MAKLUMAT PELAYANAN</h1>

        <div class="maklumat-content">
            <p>
                DENGAN INI KAMI SELURUH PEGAWAI<br>
                BALAI KESELAMATAN DAN KESEHATAN KERJA MEDAN
                MENYATAKAN
            </p>

            <div class="maklumat-isi">
                "SIAP MENYELENGGARAKAN PELAYANAN SESUAI STANDAR PELAYANAN
                YANG TELAH DITETAPKAN DAN KAMI SIAP MENERIMA KRITIK,
                SARAN, DAN SANKSI GUNA PERBAIKAN PELAYANAN"
            </div>

            <p class="maklumat-jabatan">KEPALA BALAI K3 MEDAN</p>

            <div class="maklumat-ttd">
                @php
                    // TODO(konfirmasi): Tanggal penetapan resmi Maklumat Pelayanan
                    $tanggalBerlaku = null;
                @endphp
                <p class="maklumat-valid-date">
                    <strong>Tanggal Berlaku:</strong>
                    {{ $tanggalBerlaku ?? 'Belum ditetapkan (menunggu konfirmasi resmi)' }}
                </p>
                <a href="https://tte.kemnaker.go.id/qr-code/4a2a73af8179b4e361b31c86929ced62" target="_blank" rel="noopener noreferrer" class="barcode-link" title="Verifikasi Tanda Tangan Elektronik Kemnaker">
                    <div class="barcode-img-box img-skeleton-wrap">
                        <img src="<?= asset('assets/barcode.png') ?>" alt="Barcode Tanda Tangan Elektronik" loading="lazy">
                    </div>
                </a>
                <p>
                    <strong>dr. Muzakir, M.K.M.</strong><br>
                    NIP. 19740214 200501 1 002
                </p>
            </div>
        </div>

    </div>
    </div>
</section>


@endsection
