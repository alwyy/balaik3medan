@extends('admin.layouts.app')

@section('content')
    @php
        $action = $isEdit ? route('admin.capaian-kinerja.update', [$tipe, $reportKey]) : route('admin.capaian-kinerja.store');
    @endphp

    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.capaian-kinerja.index') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Daftar Capaian Kinerja</span>
            </a>
            <h1 class="page-title">{{ $isEdit ? 'Edit Laporan: ' . ($report['periode_label'] ?? $reportKey) : 'Tambah Laporan ' . ucfirst($tipe) }}</h1>
            <p class="page-subtitle">Lengkapi ringkasan eksekutif, KPI utama, sasaran strategis, sebaran peserta, dan mitra terlayani.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="cms-alert cms-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
            <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
    @endif

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">1. Periode &amp; Ringkasan Eksekutif</h2>
                    <p class="editor-card-desc">Menentukan pilihan bulan/tahun di menu filter serta narasi pembuka laporan.</p>
                </div>
            </div>

            @if(!$isEdit)
                <input type="hidden" name="tipe" value="{{ $tipe }}">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="ck_tahun_in" class="form-label">Tahun</label>
                        <input type="number" id="ck_tahun_in" name="tahun" class="form-control" value="{{ old('tahun', $report['tahun']) }}" required>
                    </div>
                    @if($tipe === 'bulanan')
                        <div class="form-group">
                            <label for="ck_bulan_in" class="form-label">Bulan</label>
                            <select id="ck_bulan_in" name="bulan" class="form-control" required>
                                @foreach($months as $num => $name)
                                    <option value="{{ $num }}" {{ old('bulan', $report['bulan']) === $num ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
            @endif

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="ck_plabel" class="form-label">Label Periode Tampil</label>
                    <input type="text" id="ck_plabel" name="periode_label" class="form-control" value="{{ old('periode_label', $report['periode_label']) }}" required>
                </div>
                <div class="form-group">
                    <label for="ck_badge" class="form-label">Badge Jenis Laporan</label>
                    <input type="text" id="ck_badge" name="badge_periode" class="form-control" value="{{ old('badge_periode', $report['badge_periode']) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="ck_rjudul" class="form-label">Judul Ringkasan Eksekutif</label>
                <input type="text" id="ck_rjudul" name="ringkasan_eksekutif[judul]" class="form-control" value="{{ old('ringkasan_eksekutif.judul', $report['ringkasan_eksekutif']['judul']) }}" required>
            </div>
            <div class="form-group">
                <label for="ck_rdesc" class="form-label">Deskripsi Ringkasan</label>
                <textarea id="ck_rdesc" name="ringkasan_eksekutif[deskripsi]" class="form-control" required>{{ old('ringkasan_eksekutif.deskripsi', $report['ringkasan_eksekutif']['deskripsi']) }}</textarea>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">2. Empat Kartu KPI Utama</h2>
                    <p class="editor-card-desc">Format tampilan (Rp, Perusahaan, Orang, Sesi) dihitung otomatis dari angka yang dimasukkan.</p>
                </div>
            </div>

            <div class="form-grid-2">
                @foreach($report['kpi_utama'] as $kIdx => $kpi)
                    <div class="subcard-box">
                        <input type="hidden" name="kpi_utama[{{ $kIdx }}][id]" value="{{ $kpi['id'] }}">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Label KPI</label>
                                <input type="text" name="kpi_utama[{{ $kIdx }}][label]" class="form-control" value="{{ old("kpi_utama.$kIdx.label", $kpi['label']) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nilai Angka</label>
                                <input type="number" min="0" name="kpi_utama[{{ $kIdx }}][nilai]" class="form-control" value="{{ old("kpi_utama.$kIdx.nilai", $kpi['nilai']) }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="kpi_utama[{{ $kIdx }}][keterangan]" class="form-control" value="{{ old("kpi_utama.$kIdx.keterangan", $kpi['keterangan']) }}" required>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">3. Matriks Sasaran Strategis</h2>
                    <p class="editor-card-desc">Tabel target vs realisasi di tengah halaman. Persentase capaian dihitung otomatis.</p>
                </div>
            </div>

            @foreach($report['sasaran_strategis'] as $sIdx => $ss)
                <div class="subcard-box">
                    <div class="subcard-head">
                        <span class="subcard-title">Indikator #{{ $sIdx + 1 }}</span>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Sasaran Strategis</label>
                            <input type="text" name="sasaran_strategis[{{ $sIdx }}][sasaran]" class="form-control" value="{{ old("sasaran_strategis.$sIdx.sasaran", $ss['sasaran']) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Indikator Kinerja</label>
                            <input type="text" name="sasaran_strategis[{{ $sIdx }}][indikator]" class="form-control" value="{{ old("sasaran_strategis.$sIdx.indikator", $ss['indikator']) }}" required>
                        </div>
                    </div>
                    <div class="form-grid-3">
                        <div class="form-group">
                            <label class="form-label">Target</label>
                            <input type="number" step="any" min="0" name="sasaran_strategis[{{ $sIdx }}][target]" class="form-control" value="{{ old("sasaran_strategis.$sIdx.target", $ss['target']) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Realisasi</label>
                            <input type="number" step="any" min="0" name="sasaran_strategis[{{ $sIdx }}][realisasi]" class="form-control" value="{{ old("sasaran_strategis.$sIdx.realisasi", $ss['realisasi']) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="sasaran_strategis[{{ $sIdx }}][satuan]" class="form-control" value="{{ old("sasaran_strategis.$sIdx.satuan", $ss['satuan']) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keterangan Capaian</label>
                        <input type="text" name="sasaran_strategis[{{ $sIdx }}][keterangan]" class="form-control" value="{{ old("sasaran_strategis.$sIdx.keterangan", $ss['keterangan']) }}" required>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">4. Sebaran Peserta Edukasi / Webinar</h2>
                    <p class="editor-card-desc">Total peserta dan persentase diagram donat dihitung otomatis.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="ck_wjudul" class="form-label">Judul Grafik</label>
                <input type="text" id="ck_wjudul" name="sebaran_peserta_webinar[judul]" class="form-control" value="{{ old('sebaran_peserta_webinar.judul', $report['sebaran_peserta_webinar']['judul']) }}" required>
            </div>

            <div class="form-grid-2">
                @foreach($report['sebaran_peserta_webinar']['kategori'] as $wIdx => $wCat)
                    <div class="subcard-box">
                        <input type="hidden" name="sebaran_peserta_webinar[kategori][{{ $wIdx }}][warna]" value="{{ old("sebaran_peserta_webinar.kategori.$wIdx.warna", $wCat['warna'] ?? '#09377D') }}">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Kategori Peserta</label>
                                <input type="text" name="sebaran_peserta_webinar[kategori][{{ $wIdx }}][label]" class="form-control" value="{{ old("sebaran_peserta_webinar.kategori.$wIdx.label", $wCat['label']) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jumlah Peserta</label>
                                <input type="number" min="0" name="sebaran_peserta_webinar[kategori][{{ $wIdx }}][jumlah]" class="form-control" value="{{ old("sebaran_peserta_webinar.kategori.$wIdx.jumlah", $wCat['jumlah']) }}" required>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">5. Perusahaan Mitra Terlayani</h2>
                    <p class="editor-card-desc">Jika logo custom tidak diunggah, sistem otomatis mengambil logo dari domain perusahaan.</p>
                </div>
                <button type="button" class="btn-add-cms" id="addMitraBtn">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Mitra</span>
                </button>
            </div>

            @php
                $mitraList = old('perusahaan_mitra', $report['perusahaan_mitra'] ?? []);
                $nextMitraIdx = empty($mitraList) ? 0 : (max(array_map('intval', array_keys($mitraList))) + 1);
            @endphp
            <div id="mitraContainer">
                @foreach($mitraList as $mIdx => $mitra)
                    <div class="subcard-box" data-mitra-row>
                        <div class="subcard-head">
                            <span class="subcard-title">{{ old("perusahaan_mitra.$mIdx.nama", $mitra['nama'] ?? 'Mitra') }}</span>
                            <button type="button" class="btn-sm-del" data-remove-mitra>Hapus</button>
                        </div>
                        <input type="hidden" name="perusahaan_mitra[{{ $mIdx }}][logo_custom_existing]" value="{{ old("perusahaan_mitra.$mIdx.logo_custom_existing", $mitra['logo_custom'] ?? '') }}">
                        <div class="form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Nama Perusahaan</label>
                                <input type="text" name="perusahaan_mitra[{{ $mIdx }}][nama]" class="form-control" value="{{ old("perusahaan_mitra.$mIdx.nama", $mitra['nama'] ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nama Singkat</label>
                                <input type="text" name="perusahaan_mitra[{{ $mIdx }}][singkatan]" class="form-control" value="{{ old("perusahaan_mitra.$mIdx.singkatan", $mitra['singkatan'] ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Domain (untuk auto-logo)</label>
                                <input type="text" name="perusahaan_mitra[{{ $mIdx }}][domain]" class="form-control" value="{{ old("perusahaan_mitra.$mIdx.domain", $mitra['domain'] ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Bidang Usaha</label>
                                <input type="text" name="perusahaan_mitra[{{ $mIdx }}][bidang]" class="form-control" value="{{ old("perusahaan_mitra.$mIdx.bidang", $mitra['bidang'] ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Layanan Diterima</label>
                                <input type="text" name="perusahaan_mitra[{{ $mIdx }}][layanan]" class="form-control" value="{{ old("perusahaan_mitra.$mIdx.layanan", $mitra['layanan'] ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="perusahaan_mitra[{{ $mIdx }}][lokasi]" class="form-control" value="{{ old("perusahaan_mitra.$mIdx.lokasi", $mitra['lokasi'] ?? '') }}" required>
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <input type="text" name="perusahaan_mitra[{{ $mIdx }}][status]" class="form-control" value="{{ old("perusahaan_mitra.$mIdx.status", $mitra['status'] ?? 'Selesai Terverifikasi') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Upload Logo Custom (Opsional)</label>
                                <input type="file" name="mitra_logo_files[{{ $mIdx }}]" class="form-control" accept="image/jpeg,image/png,image/webp">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="save-bar">
            <a href="{{ route('admin.capaian-kinerja.index') }}" class="btn-secondary-cms">Batal</a>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan Laporan' : 'Simpan Laporan Baru' }}</span>
            </button>
        </div>
    </form>
@endsection

@section('extraScripts')
<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        var container = document.getElementById('mitraContainer');
        var addBtn = document.getElementById('addMitraBtn');
        var nextIdx = {{ $nextMitraIdx }};

        if (container) {
            container.addEventListener('click', function (e) {
                if (e.target.matches('[data-remove-mitra]')) {
                    e.target.closest('[data-mitra-row]').remove();
                }
            });
        }

        if (addBtn && container) {
            addBtn.addEventListener('click', function () {
                var idx = nextIdx++;
                var card = document.createElement('div');
                card.className = 'subcard-box';
                card.setAttribute('data-mitra-row', '');
                card.innerHTML =
                    '<div class="subcard-head"><span class="subcard-title">Mitra Baru</span><button type="button" class="btn-sm-del" data-remove-mitra>Hapus</button></div>' +
                    '<input type="hidden" name="perusahaan_mitra[' + idx + '][logo_custom_existing]" value="">' +
                    '<div class="form-grid-3">' +
                    '<div class="form-group"><label class="form-label">Nama Perusahaan</label><input type="text" name="perusahaan_mitra[' + idx + '][nama]" class="form-control" required></div>' +
                    '<div class="form-group"><label class="form-label">Nama Singkat</label><input type="text" name="perusahaan_mitra[' + idx + '][singkatan]" class="form-control" required></div>' +
                    '<div class="form-group"><label class="form-label">Domain (untuk auto-logo)</label><input type="text" name="perusahaan_mitra[' + idx + '][domain]" class="form-control"></div>' +
                    '<div class="form-group"><label class="form-label">Bidang Usaha</label><input type="text" name="perusahaan_mitra[' + idx + '][bidang]" class="form-control" required></div>' +
                    '<div class="form-group"><label class="form-label">Layanan Diterima</label><input type="text" name="perusahaan_mitra[' + idx + '][layanan]" class="form-control" required></div>' +
                    '<div class="form-group"><label class="form-label">Lokasi</label><input type="text" name="perusahaan_mitra[' + idx + '][lokasi]" class="form-control" required></div>' +
                    '</div><div class="form-grid-2">' +
                    '<div class="form-group"><label class="form-label">Status</label><input type="text" name="perusahaan_mitra[' + idx + '][status]" class="form-control" value="Selesai Terverifikasi" required></div>' +
                    '<div class="form-group"><label class="form-label">Upload Logo Custom (Opsional)</label><input type="file" name="mitra_logo_files[' + idx + ']" class="form-control" accept="image/jpeg,image/png,image/webp"></div>' +
                    '</div>';
                container.appendChild(card);
            });
        }
    })();
</script>
@endsection
