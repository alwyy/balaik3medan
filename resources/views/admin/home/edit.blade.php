@extends('admin.layouts.app')

@section('extraHead')
<style>
    .slides-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1rem;
    }

    .slide-thumb-card {
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius);
        overflow: hidden;
        background: var(--cms-surface-alt);
        display: flex;
        flex-direction: column;
    }

    .slide-thumb-card img {
        width: 100%;
        height: 126px;
        object-fit: cover;
        display: block;
    }

    .slide-thumb-foot {
        padding: 0.5rem 0.7rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--cms-text-muted);
        background: var(--cms-surface);
        border-top: 1px solid var(--cms-border);
    }

    .slide-thumb-name {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-remove-slide {
        background: none;
        border: none;
        color: var(--cms-danger);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        flex-shrink: 0;
        font-family: inherit;
    }

    .btn-remove-slide:hover {
        text-decoration: underline;
    }

    .about-img-preview {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        padding: 0.85rem;
        border: 1px solid var(--cms-border);
        border-radius: var(--cms-radius);
        background: var(--cms-surface-alt);
    }

    .about-img-preview img {
        width: 136px;
        height: 92px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--cms-border);
        flex-shrink: 0;
    }

    .province-code-pill {
        display: inline-block;
        font-size: 0.73rem;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--cms-navy);
        background: var(--cms-navy-soft);
        padding: 4px 8px;
        border-radius: 5px;
        min-width: 72px;
        text-align: center;
    }

    .section-divider {
        border: none;
        border-top: 1px solid var(--cms-border);
        margin: 1.25rem 0;
    }

    @media (max-width: 760px) {
        .slides-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
    @php
        $resolveImg = static function (string $path): string {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            return asset($path);
        };
    @endphp

    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <h1 class="page-title">Edit Beranda Utama</h1>
            <p class="page-subtitle">Kelola konten yang tampil berurutan di halaman depan portal Balai K3 Medan.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau Beranda</span>
            </a>

            <form action="{{ route('admin.home.reset') }}" method="POST" onsubmit="return confirm('Kembalikan seluruh teks dan foto Beranda Utama ke pengaturan awal?');">
                @csrf
                <button type="submit" class="btn-danger-outline">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset Bawaan</span>
                </button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="cms-alert cms-alert-success" role="status">
            <i class="fa-regular fa-circle-check" style="margin-top: 2px;"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="cms-alert cms-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
            <div>
                <strong>Periksa kembali isian berikut:</strong>
                <ul style="margin: 0.35rem 0 0 1.1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="edit-tabs" role="tablist" aria-label="Bagian Beranda">
        <button type="button" class="edit-tab-btn {{ $activeTab === 'hero' ? 'active' : '' }}" data-tab="hero">
            <span>1. Hero &amp; Slider</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'layanan' ? 'active' : '' }}" data-tab="layanan">
            <span>2. Kartu Layanan &amp; IG</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'profil' ? 'active' : '' }}" data-tab="profil">
            <span>3. Profil Lembaga</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'visimisi' ? 'active' : '' }}" data-tab="visimisi">
            <span>4. Visi &amp; Misi</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'wilayah' ? 'active' : '' }}" data-tab="wilayah">
            <span>5. Wilayah Kerja</span>
        </button>
        <button type="button" class="edit-tab-btn {{ $activeTab === 'kontak' ? 'active' : '' }}" data-tab="kontak">
            <span>6. Kontak &amp; Pengaduan</span>
        </button>
    </div>

    <form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" id="homeEditForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab }}">

        <!-- TAB 1: HERO & SLIDER -->
        <div class="tab-panel {{ $activeTab === 'hero' ? 'active' : '' }}" data-tab-panel="hero">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Teks Sambutan Hero</h2>
                        <p class="editor-card-desc">Tampil di bagian paling atas beranda di atas foto latar slider.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="hero_badge" class="form-label">Badge Instansi</label>
                    <input type="text" id="hero_badge" name="hero[badge]" class="form-control" value="{{ old('hero.badge', $home['hero']['badge']) }}" required>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="hero_title" class="form-label">Judul Baris Utama</label>
                        <input type="text" id="hero_title" name="hero[title]" class="form-control" value="{{ old('hero.title', $home['hero']['title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="hero_subtitle" class="form-label">Nama Instansi / Subjudul</label>
                        <input type="text" id="hero_subtitle" name="hero[subtitle]" class="form-control" value="{{ old('hero.subtitle', $home['hero']['subtitle']) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="hero_motto" class="form-label">Motto / Tagline Pelayanan</label>
                    <input type="text" id="hero_motto" name="hero[motto]" class="form-control" value="{{ old('hero.motto', $home['hero']['motto']) }}" required>
                </div>

                <hr class="section-divider">

                <div class="form-grid-2">
                    <div class="subcard-box">
                        <div class="subcard-head">
                            <span class="subcard-title">Tombol Aksi Utama</span>
                        </div>
                        <div class="form-group">
                            <label for="primary_cta_text" class="form-label">Teks Tombol</label>
                            <input type="text" id="primary_cta_text" name="hero[primary_cta_text]" class="form-control" value="{{ old('hero.primary_cta_text', $home['hero']['primary_cta_text']) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="primary_cta_url" class="form-label">Tujuan Link</label>
                            <input type="text" id="primary_cta_url" name="hero[primary_cta_url]" class="form-control" value="{{ old('hero.primary_cta_url', $home['hero']['primary_cta_url']) }}" required>
                            <span class="form-hint">Contoh: <code>layanan</code> atau URL lengkap <code>https://...</code></span>
                        </div>
                    </div>

                    <div class="subcard-box">
                        <div class="subcard-head">
                            <span class="subcard-title">Tombol Aksi Sekunder</span>
                        </div>
                        <div class="form-group">
                            <label for="secondary_cta_text" class="form-label">Teks Tombol</label>
                            <input type="text" id="secondary_cta_text" name="hero[secondary_cta_text]" class="form-control" value="{{ old('hero.secondary_cta_text', $home['hero']['secondary_cta_text']) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="secondary_cta_url" class="form-label">Tujuan Link</label>
                            <input type="text" id="secondary_cta_url" name="hero[secondary_cta_url]" class="form-control" value="{{ old('hero.secondary_cta_url', $home['hero']['secondary_cta_url']) }}" required>
                            <span class="form-hint">Contoh: <code>maklumat</code> atau <code>#about</code></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Foto Slider Beranda</h2>
                        <p class="editor-card-desc">Kelola foto latar yang berganti otomatis di bagian hero. Minimal 1 foto aktif.</p>
                    </div>
                </div>

                <div class="slides-grid" id="existingSlidesGrid">
                    @foreach(old('existing_slides', $home['hero']['slides']) as $slide)
                        <div class="slide-thumb-card" data-slide-card>
                            <img src="{{ $resolveImg($slide) }}" alt="Slide beranda">
                            <input type="hidden" name="existing_slides[]" value="{{ $slide }}">
                            <div class="slide-thumb-foot">
                                <span class="slide-thumb-name" title="{{ $slide }}">{{ basename($slide) }}</span>
                                <button type="button" class="btn-remove-slide" data-remove-slide>Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-group">
                    <label for="new_slides" class="form-label">Tambah Foto Slider Baru</label>
                    <input type="file" id="new_slides" name="new_slides[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                    <span class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 4 MB per foto.</span>
                </div>
            </div>
        </div>

        <!-- TAB 2: KARTU LAYANAN & AKTIVITAS IG -->
        <div class="tab-panel {{ $activeTab === 'layanan' ? 'active' : '' }}" data-tab-panel="layanan">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Dua Kartu Pintasan di Bawah Hero</h2>
                        <p class="editor-card-desc">Kartu sebelah kiri (Kegiatan Layanan) dan kanan (Capaian Kinerja).</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    @foreach($home['service_cards'] as $cIdx => $card)
                        <div class="subcard-box">
                            <div class="subcard-head">
                                <span class="subcard-title">Kartu {{ $cIdx + 1 }}</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="sc_title_{{ $cIdx }}">Judul Kartu</label>
                                <input type="text" id="sc_title_{{ $cIdx }}" name="service_cards[{{ $cIdx }}][title]" class="form-control" value="{{ old("service_cards.$cIdx.title", $card['title']) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="sc_desc_{{ $cIdx }}">Deskripsi Singkat</label>
                                <textarea id="sc_desc_{{ $cIdx }}" name="service_cards[{{ $cIdx }}][description]" class="form-control" required>{{ old("service_cards.$cIdx.description", $card['description']) }}</textarea>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label" for="sc_ltext_{{ $cIdx }}">Teks Tautan</label>
                                    <input type="text" id="sc_ltext_{{ $cIdx }}" name="service_cards[{{ $cIdx }}][link_text]" class="form-control" value="{{ old("service_cards.$cIdx.link_text", $card['link_text']) }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="sc_lurl_{{ $cIdx }}">Tujuan Link</label>
                                    <input type="text" id="sc_lurl_{{ $cIdx }}" name="service_cards[{{ $cIdx }}][link_url]" class="form-control" value="{{ old("service_cards.$cIdx.link_url", $card['link_url']) }}" required>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Header Seksi Aktivitas Instagram</h2>
                        <p class="editor-card-desc">Judul dan tombol ajakan ikuti di atas carousel postingan Instagram.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="act_title" class="form-label">Judul Seksi</label>
                    <input type="text" id="act_title" name="activity_section[title]" class="form-control" value="{{ old('activity_section.title', $home['activity_section']['title']) }}" required>
                </div>

                <div class="form-group">
                    <label for="act_subtitle" class="form-label">Subjudul / Pengantar</label>
                    <textarea id="act_subtitle" name="activity_section[subtitle]" class="form-control" required>{{ old('activity_section.subtitle', $home['activity_section']['subtitle']) }}</textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="act_cta_text" class="form-label">Teks Tombol Instagram</label>
                        <input type="text" id="act_cta_text" name="activity_section[cta_text]" class="form-control" value="{{ old('activity_section.cta_text', $home['activity_section']['cta_text']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="act_cta_url" class="form-label">URL Profil Instagram</label>
                        <input type="text" id="act_cta_url" name="activity_section[cta_url]" class="form-control" value="{{ old('activity_section.cta_url', $home['activity_section']['cta_url']) }}" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: PROFIL LEMBAGA -->
        <div class="tab-panel {{ $activeTab === 'profil' ? 'active' : '' }}" data-tab-panel="profil">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Profil Lembaga</h2>
                        <p class="editor-card-desc">Tampil di bawah carousel Instagram: foto di sisi kiri dan 3 paragraf profil di sisi kanan.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="about_badge" class="form-label">Label Badge</label>
                        <input type="text" id="about_badge" name="about[badge]" class="form-control" value="{{ old('about.badge', $home['about']['badge']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="about_title" class="form-label">Judul Profil</label>
                        <input type="text" id="about_title" name="about[title]" class="form-control" value="{{ old('about.title', $home['about']['title']) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Profil Saat Ini</label>
                    <div class="about-img-preview">
                        <img src="{{ $resolveImg($home['about']['image']) }}" alt="Foto Profil Lembaga">
                        <div style="flex: 1; min-width: 220px;">
                            <div style="font-size: 0.78rem; color: var(--cms-text-muted); margin-bottom: 0.4rem;">
                                File aktif: <code>{{ $home['about']['image'] }}</code>
                            </div>
                            <input type="file" name="about_image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <span class="form-hint">Biarkan kosong jika tidak ingin mengganti foto. Maksimal 4 MB.</span>
                        </div>
                    </div>
                </div>

                @php
                    $paragraphs = old('about.paragraphs', $home['about']['paragraphs']);
                    $paragraphs = array_pad(array_values($paragraphs), 3, '');
                @endphp
                @foreach($paragraphs as $pIdx => $pText)
                    <div class="form-group">
                        <label for="about_p_{{ $pIdx }}" class="form-label">Paragraf {{ $pIdx + 1 }}{{ $pIdx === 0 ? ' (Wajib)' : ' (Opsional)' }}</label>
                        <textarea id="about_p_{{ $pIdx }}" name="about[paragraphs][{{ $pIdx }}]" class="form-control" {{ $pIdx === 0 ? 'required' : '' }}>{{ $pText }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- TAB 4: VISI & MISI -->
        <div class="tab-panel {{ $activeTab === 'visimisi' ? 'active' : '' }}" data-tab-panel="visimisi">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Visi &amp; Tiga Pilar Misi</h2>
                        <p class="editor-card-desc">Banner kutipan Visi berada di atas, diikuti 3 kartu Pilar Misi (01, 02, 03) berjejer di bawahnya.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="vm_title" class="form-label">Judul Seksi</label>
                        <input type="text" id="vm_title" name="visi_misi[title]" class="form-control" value="{{ old('visi_misi.title', $home['visi_misi']['title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="vm_subtitle" class="form-label">Subjudul Pengantar</label>
                        <input type="text" id="vm_subtitle" name="visi_misi[subtitle]" class="form-control" value="{{ old('visi_misi.subtitle', $home['visi_misi']['subtitle']) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="vm_visi" class="form-label">Teks Visi Utama</label>
                    <textarea id="vm_visi" name="visi_misi[visi]" class="form-control" required>{{ old('visi_misi.visi', $home['visi_misi']['visi']) }}</textarea>
                </div>

                <hr class="section-divider">

                @foreach($home['visi_misi']['misi'] as $mIdx => $misi)
                    @php
                        $chipsDefault = implode(', ', $misi['chips'] ?? []);
                    @endphp
                    <div class="subcard-box">
                        <div class="subcard-head">
                            <span class="subcard-title">Pilar Misi {{ sprintf('%02d', $mIdx + 1) }}</span>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="misi_tag_{{ $mIdx }}">Label / Tag Atas</label>
                                <input type="text" id="misi_tag_{{ $mIdx }}" name="visi_misi[misi][{{ $mIdx }}][tag]" class="form-control" value="{{ old("visi_misi.misi.$mIdx.tag", $misi['tag']) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="misi_title_{{ $mIdx }}">Judul Misi</label>
                                <input type="text" id="misi_title_{{ $mIdx }}" name="visi_misi[misi][{{ $mIdx }}][title]" class="form-control" value="{{ old("visi_misi.misi.$mIdx.title", $misi['title']) }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="misi_desc_{{ $mIdx }}">Uraian Misi</label>
                            <textarea id="misi_desc_{{ $mIdx }}" name="visi_misi[misi][{{ $mIdx }}][description]" class="form-control" required>{{ old("visi_misi.misi.$mIdx.description", $misi['description']) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="misi_chips_{{ $mIdx }}">Chip Sorotan (pisahkan dengan koma)</label>
                            <input type="text" id="misi_chips_{{ $mIdx }}" name="visi_misi[misi][{{ $mIdx }}][chips_text]" class="form-control" value="{{ old("visi_misi.misi.$mIdx.chips_text", $chipsDefault) }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- TAB 5: WILAYAH KERJA -->
        <div class="tab-panel {{ $activeTab === 'wilayah' ? 'active' : '' }}" data-tab-panel="wilayah">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Wilayah Kerja 9 Provinsi</h2>
                        <p class="editor-card-desc">Judul dan daftar provinsi di samping peta interaktif Sumatera pada beranda.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="wilayah_title" class="form-label">Judul Seksi</label>
                        <input type="text" id="wilayah_title" name="wilayah[section_title]" class="form-control" value="{{ old('wilayah.section_title', $home['wilayah']['section_title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="wilayah_lead_title" class="form-label">Subjudul Cakupan</label>
                        <input type="text" id="wilayah_lead_title" name="wilayah[lead_title]" class="form-control" value="{{ old('wilayah.lead_title', $home['wilayah']['lead_title']) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="wilayah_lead_desc" class="form-label">Keterangan Wilayah Kerja</label>
                    <textarea id="wilayah_lead_desc" name="wilayah[lead_description]" class="form-control" required>{{ old('wilayah.lead_description', $home['wilayah']['lead_description']) }}</textarea>
                </div>

                <hr class="section-divider">

                <div class="cms-table-wrap">
                    <table class="cms-table">
                        <thead>
                            <tr>
                                <th style="width: 100px;">Kode</th>
                                <th>Nama Provinsi</th>
                                <th style="width: 240px;">Badge Opsional</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($home['wilayah']['provinces'] as $prIdx => $prov)
                                <tr>
                                    <td>
                                        <span class="province-code-pill">{{ $prov['code'] }}</span>
                                        <input type="hidden" name="wilayah[provinces][{{ $prIdx }}][code]" value="{{ $prov['code'] }}">
                                    </td>
                                    <td>
                                        <input type="text" name="wilayah[provinces][{{ $prIdx }}][name]" class="form-control form-control-sm" value="{{ old("wilayah.provinces.$prIdx.name", $prov['name']) }}" required aria-label="Nama provinsi {{ $prov['code'] }}">
                                    </td>
                                    <td>
                                        <input type="text" name="wilayah[provinces][{{ $prIdx }}][badge]" class="form-control form-control-sm" value="{{ old("wilayah.provinces.$prIdx.badge", $prov['badge'] ?? '') }}" placeholder="Contoh: Kantor Balai">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 6: KONTAK & PENGADUAN -->
        <div class="tab-panel {{ $activeTab === 'kontak' ? 'active' : '' }}" data-tab-panel="kontak">
            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Layanan Pengaduan Online</h2>
                        <p class="editor-card-desc">Kartu ajakan pengaduan di sisi kiri sebelum footer beranda.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="pengaduan_title" class="form-label">Judul Kartu Pengaduan</label>
                        <input type="text" id="pengaduan_title" name="contact[pengaduan_title]" class="form-control" value="{{ old('contact.pengaduan_title', $home['contact']['pengaduan_title']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="pengaduan_btn_text" class="form-label">Teks Tombol Pengaduan</label>
                        <input type="text" id="pengaduan_btn_text" name="contact[pengaduan_btn_text]" class="form-control" value="{{ old('contact.pengaduan_btn_text', $home['contact']['pengaduan_btn_text']) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="pengaduan_desc" class="form-label">Deskripsi Ajakan Pengaduan</label>
                    <textarea id="pengaduan_desc" name="contact[pengaduan_desc]" class="form-control" required>{{ old('contact.pengaduan_desc', $home['contact']['pengaduan_desc']) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="pengaduan_url" class="form-label">URL Formulir Pengaduan</label>
                    <input type="url" id="pengaduan_url" name="contact[pengaduan_url]" class="form-control" value="{{ old('contact.pengaduan_url', $home['contact']['pengaduan_url']) }}" required>
                </div>
            </div>

            <div class="editor-card">
                <div class="editor-card-header">
                    <div>
                        <h2 class="editor-card-title">Informasi Kontak &amp; Peta Lokasi</h2>
                        <p class="editor-card-desc">Nomor telepon, email resmi, alamat kantor, dan embed Google Maps.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="contact_heading" class="form-label">Judul Seksi Kontak</label>
                        <input type="text" id="contact_heading" name="contact[heading]" class="form-control" value="{{ old('contact.heading', $home['contact']['heading']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_phone" class="form-label">Nomor Telepon</label>
                        <input type="text" id="contact_phone" name="contact[phone]" class="form-control" value="{{ old('contact.phone', $home['contact']['phone']) }}" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="contact_email" class="form-label">Email Resmi</label>
                        <input type="email" id="contact_email" name="contact[email]" class="form-control" value="{{ old('contact.email', $home['contact']['email']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_map_embed" class="form-label">URL Embed Google Maps</label>
                        <input type="url" id="contact_map_embed" name="contact[map_embed_url]" class="form-control" value="{{ old('contact.map_embed_url', $home['contact']['map_embed_url']) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="contact_address" class="form-label">Alamat Lengkap</label>
                    <textarea id="contact_address" name="contact[address]" class="form-control" required>{{ old('contact.address', $home['contact']['address']) }}</textarea>
                </div>
            </div>
        </div>

        <div class="save-bar">
            <span class="save-bar-note">Perubahan langsung tampil di halaman Beranda Utama setelah disimpan.</span>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan Beranda</span>
            </button>
        </div>
    </form>
@endsection

@section('extraScripts')
<script>
    (function () {
        var tabButtons = document.querySelectorAll('[data-tab]');
        var tabPanels = document.querySelectorAll('[data-tab-panel]');
        var activeTabInput = document.getElementById('activeTabInput');

        function activateTab(tabName) {
            tabButtons.forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-tab') === tabName);
            });
            tabPanels.forEach(function (panel) {
                panel.classList.toggle('active', panel.getAttribute('data-tab-panel') === tabName);
            });
            if (activeTabInput) {
                activeTabInput.value = tabName;
            }
        }

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activateTab(btn.getAttribute('data-tab'));
            });
        });

        document.querySelectorAll('[data-remove-slide]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var grid = document.getElementById('existingSlidesGrid');
                if (grid && grid.querySelectorAll('[data-slide-card]').length <= 1) {
                    alert('Minimal harus ada 1 foto slider aktif (atau tambahkan foto baru terlebih dahulu).');
                    return;
                }
                var card = btn.closest('[data-slide-card]');
                if (card) {
                    card.remove();
                }
            });
        });

        var form = document.getElementById('homeEditForm');
        if (form) {
            form.addEventListener('invalid', function (e) {
                var panel = e.target.closest('[data-tab-panel]');
                if (panel) {
                    activateTab(panel.getAttribute('data-tab-panel'));
                }
            }, true);
        }
    })();
</script>
@endsection
