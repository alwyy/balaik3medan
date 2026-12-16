@extends('admin.layouts.app')

@section('extraHead')
<style nonce="{{ $cspNonce ?? '' }}">
    .libur-check {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--cms-text-body);
        cursor: pointer;
        white-space: nowrap;
    }

    .libur-check input {
        width: 15px;
        height: 15px;
        accent-color: var(--cms-danger);
    }

    .time-picker-trigger {
        position: relative;
        display: flex;
        align-items: center;
    }

    .time-picker-input {
        padding-right: 34px;
        cursor: pointer;
        background-color: #ffffff;
        font-weight: 600;
        color: var(--cms-text);
    }

    .time-picker-input.is-libur {
        background-color: #f8fafc;
        color: var(--cms-text-muted);
        font-weight: 500;
        cursor: not-allowed;
    }

    .time-picker-icon-btn {
        position: absolute;
        right: 7px;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border: none;
        background: transparent;
        color: #1665e8;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .time-picker-icon-btn:hover:not(:disabled) {
        background: #eff6ff;
    }

    .time-picker-icon-btn:disabled {
        color: #94a3b8;
        cursor: not-allowed;
    }

    /* Analog Clock Time Picker Modal (inspired by Material clock UI) */
    .tp-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.42);
        backdrop-filter: blur(0px);
        -webkit-backdrop-filter: blur(0px);
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.22s cubic-bezier(0.22, 1, 0.36, 1),
                    visibility 0.22s cubic-bezier(0.22, 1, 0.36, 1),
                    backdrop-filter 0.22s cubic-bezier(0.22, 1, 0.36, 1),
                    -webkit-backdrop-filter 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tp-backdrop.open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .tp-modal {
        width: 100%;
        max-width: 340px;
        background: #ffffff;
        border: 1px solid #e6ecf5;
        border-radius: 18px;
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.24);
        overflow: hidden;
        user-select: none;
        opacity: 0;
        transform: scale(0.93) translateY(12px);
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                    opacity 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tp-backdrop.open .tp-modal {
        opacity: 1;
        transform: scale(1) translateY(0);
    }

    .tp-top-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.9rem 1.25rem 0.25rem;
    }

    .tp-title {
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
    }

    .tp-close {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .tp-close:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .tp-digital-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        padding: 0.35rem 1.25rem 0.7rem;
    }

    .tp-day-label {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
    }

    .tp-day-sub {
        display: block;
        font-size: 0.72rem;
        font-weight: 500;
        color: #94a3b8;
        margin-bottom: 1px;
    }

    .tp-digital-clock {
        display: inline-flex;
        align-items: baseline;
        gap: 2px;
        font-variant-numeric: tabular-nums;
    }

    .tp-digit-btn {
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 2.05rem;
        font-weight: 700;
        line-height: 1;
        color: #334155;
        padding: 2px 4px;
        border-radius: 8px;
        cursor: pointer;
        transition: color 0.15s ease, background-color 0.15s ease;
    }

    .tp-digit-btn.active {
        color: #1665e8;
        background: #eff6ff;
    }

    .tp-digit-colon {
        font-size: 1.9rem;
        font-weight: 700;
        color: #334155;
    }

    .tp-wib-tag {
        margin-left: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #1665e8;
    }

    .tp-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-bottom: 1px solid #e6ecf5;
    }

    .tp-tab-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0.62rem 0.5rem;
        border: none;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        background: transparent;
        font-family: inherit;
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .tp-tab-btn.active {
        color: #1665e8;
        border-bottom-color: #1665e8;
    }

    .tp-clock-wrap {
        padding: 1.25rem 1.25rem 0.85rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    .tp-clock-face {
        position: relative;
        width: 224px;
        height: 224px;
        border-radius: 50%;
        background: #eceff4;
        cursor: pointer;
        touch-action: none;
    }

    .tp-clock-center {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1665e8;
        transform: translate(-50%, -50%);
        z-index: 3;
    }

    .tp-clock-hand {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 2px;
        height: 84px;
        background: #1665e8;
        transform-origin: 50% 0%;
        z-index: 1;
        transition: transform 0.14s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tp-clock-hand.is-dragging {
        transition: none;
    }

    .tp-clock-knob {
        position: absolute;
        left: 50%;
        bottom: -17px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #1665e8;
        transform: translateX(-50%);
    }

    .tp-clock-num {
        position: absolute;
        width: 32px;
        height: 32px;
        margin-left: -16px;
        margin-top: -16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.84rem;
        font-weight: 600;
        color: #1e293b;
        z-index: 2;
        pointer-events: none;
        transition: color 0.12s ease;
    }

    .tp-clock-num.selected {
        color: #ffffff;
    }

    .tp-ampm-row {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: -14px;
        padding: 0 0.25rem;
    }

    .tp-ampm-btn {
        min-width: 44px;
        height: 32px;
        padding: 0 0.65rem;
        border-radius: 8px;
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .tp-ampm-btn.active {
        background: #1665e8;
        color: #ffffff;
    }

    .tp-footer {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.65rem;
        padding: 0.75rem 1.25rem 1.15rem;
    }

    .tp-btn-cancel {
        height: 40px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1e293b;
        font-family: inherit;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .tp-btn-cancel:hover {
        background: #f8fafc;
    }

    .tp-btn-apply {
        height: 40px;
        border-radius: 10px;
        border: none;
        background: #1665e8;
        color: #ffffff;
        font-family: inherit;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(22, 101, 232, 0.28);
        transition: background-color 0.15s ease, transform 0.12s ease;
    }

    .tp-btn-apply:hover {
        background: #1254c4;
    }

    .tp-btn-apply:active {
        transform: scale(0.98);
    }
</style>
@endsection

@section('content')
    <div class="edit-topbar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="edit-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <h1 class="page-title">Edit Jam Pelayanan</h1>
            <p class="page-subtitle">Atur jadwal operasional harian dan keterangan penandatangan di halaman <code>/jadwal</code>.</p>
        </div>

        <div class="edit-actions-top">
            <a href="{{ route('jadwal') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-cms">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Pratinjau</span>
            </a>
            <form action="{{ route('admin.jadwal.reset') }}" method="POST" onsubmit="return confirm('Kembalikan jadwal pelayanan ke pengaturan awal?');">
                @csrf
                <button type="submit" class="btn-danger-outline">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset</span>
                </button>
            </form>
            <button type="submit" form="jadwalEditForm" class="btn-primary-cms">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>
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
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.update') }}" method="POST" id="jadwalEditForm">
        @csrf
        @method('PUT')

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">Kop &amp; Judul Kartu Jadwal</h2>
                    <p class="editor-card-desc">Tampil di bawah baris logo instansi pada halaman jadwal.</p>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jd_header" class="form-label">Header Instansi</label>
                    <input type="text" id="jd_header" name="header_title" class="form-control" value="{{ old('header_title', $jadwal['header_title']) }}" required>
                </div>
                <div class="form-group">
                    <label for="jd_sub" class="form-label">Subjudul Unit</label>
                    <input type="text" id="jd_sub" name="sub_title" class="form-control" value="{{ old('sub_title', $jadwal['sub_title']) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label for="jd_main" class="form-label">Judul Utama Tabel</label>
                <input type="text" id="jd_main" name="main_title" class="form-control" value="{{ old('main_title', $jadwal['main_title']) }}" required>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">Jam Operasional Senin &ndash; Minggu</h2>
                    <p class="editor-card-desc">Centang "Hari Libur" untuk menandai hari non-operasional.</p>
                </div>
            </div>

            <div class="cms-table-wrap">
                <table class="cms-table">
                    <thead>
                        <tr>
                            <th style="width: 170px;">Hari</th>
                            <th>Jam Buka</th>
                            <th>Jam Tutup</th>
                            <th style="width: 130px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwal['days'] as $dIdx => $day)
                            @php
                                $jamVal = old("days.$dIdx.jam", $day['jam']);
                                $isLiburVal = (bool) old("days.$dIdx.is_libur", $day['is_libur']);
                                $bukaDisplay = 'Libur';
                                $tutupDisplay = 'Libur';
                                if (!$isLiburVal && preg_match('/(\d{1,2}[:.]\d{2})\s*[-–]\s*(\d{1,2}[:.]\d{2})/u', $jamVal, $m)) {
                                    $bukaDisplay = str_replace(':', '.', $m[1]) . ' WIB';
                                    $tutupDisplay = str_replace(':', '.', $m[2]) . ' WIB';
                                } elseif (!$isLiburVal) {
                                    $bukaDisplay = '07.30 WIB';
                                    $tutupDisplay = '16.00 WIB';
                                }
                            @endphp
                            <tr data-day-row="{{ $dIdx }}">
                                <td>
                                    <input type="text" name="days[{{ $dIdx }}][hari]" class="form-control form-control-sm" value="{{ old("days.$dIdx.hari", $day['hari']) }}" required aria-label="Nama hari">
                                </td>
                                <td>
                                    <input type="hidden"
                                           name="days[{{ $dIdx }}][jam]"
                                           class="jam-combined-input"
                                           data-day-index="{{ $dIdx }}"
                                           data-prev-jam="{{ $isLiburVal ? '07.30 - 16.00 WIB' : $jamVal }}"
                                           value="{{ $jamVal }}">
                                    <div class="time-picker-trigger">
                                        <input type="text"
                                               class="form-control form-control-sm time-picker-input time-open-display {{ $isLiburVal ? 'is-libur' : '' }}"
                                               value="{{ $bukaDisplay }}"
                                               data-day-index="{{ $dIdx }}"
                                               data-part="open"
                                               readonly
                                               aria-label="Jam buka">
                                        <button type="button"
                                                class="time-picker-icon-btn"
                                                data-open-tp="{{ $dIdx }}"
                                                data-part="open"
                                                {{ $isLiburVal ? 'disabled' : '' }}
                                                aria-label="Pilih jam buka">
                                            <i class="fa-regular fa-clock"></i>
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <div class="time-picker-trigger">
                                        <input type="text"
                                               class="form-control form-control-sm time-picker-input time-close-display {{ $isLiburVal ? 'is-libur' : '' }}"
                                               value="{{ $tutupDisplay }}"
                                               data-day-index="{{ $dIdx }}"
                                               data-part="close"
                                               readonly
                                               aria-label="Jam tutup">
                                        <button type="button"
                                                class="time-picker-icon-btn"
                                                data-open-tp="{{ $dIdx }}"
                                                data-part="close"
                                                {{ $isLiburVal ? 'disabled' : '' }}
                                                aria-label="Pilih jam tutup">
                                            <i class="fa-regular fa-clock"></i>
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <label class="libur-check">
                                        <input type="checkbox"
                                               class="libur-toggle-input"
                                               data-day-index="{{ $dIdx }}"
                                               name="days[{{ $dIdx }}][is_libur]"
                                               value="1"
                                               {{ $isLiburVal ? 'checked' : '' }}>
                                        <span>Hari Libur</span>
                                    </label>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card-header">
                <div>
                    <h2 class="editor-card-title">Footer Kartu Jadwal</h2>
                    <p class="editor-card-desc">Tempat, tahun, dan keterangan penandatangan di bawah tabel.</p>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jd_loc" class="form-label">Tempat &amp; Tahun</label>
                    <input type="text" id="jd_loc" name="footer_location" class="form-control" value="{{ old('footer_location', $jadwal['footer_location']) }}" required>
                </div>
                <div class="form-group">
                    <label for="jd_sig" class="form-label">Penandatangan</label>
                    <input type="text" id="jd_sig" name="footer_signatory" class="form-control" value="{{ old('footer_signatory', $jadwal['footer_signatory']) }}" required>
                </div>
            </div>
        </div>

        <div class="save-bar">
            <span class="save-bar-note">Perubahan langsung tampil di halaman <code>/jadwal</code>.</span>
            <button type="submit" class="btn-save-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Jam Pelayanan</span>
            </button>
        </div>
    </form>

    <div class="tp-backdrop" id="tpBackdrop" data-cms-portal="true" role="dialog" aria-modal="true" aria-labelledby="tpDayLabel">
        <div class="tp-modal">
            <div class="tp-top-meta">
                <span class="tp-title">Jam Operasional</span>
                <button type="button" class="tp-close" id="tpCloseBtn" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="tp-digital-row">
                <div>
                    <span class="tp-day-sub" id="tpActivePartLabel">Jam Buka</span>
                    <span class="tp-day-label" id="tpDayLabel">Senin</span>
                </div>
                <div class="tp-digital-clock">
                    <button type="button" class="tp-digit-btn active" id="tpHourDigitBtn">07</button>
                    <span class="tp-digit-colon">:</span>
                    <button type="button" class="tp-digit-btn" id="tpMinDigitBtn">30</button>
                    <span class="tp-wib-tag">WIB</span>
                </div>
            </div>

            <div class="tp-tabs">
                <button type="button" class="tp-tab-btn active" id="tpTabOpen" data-tp-tab="open">
                    <i class="fa-regular fa-clock"></i>
                    <span>Jam Buka</span>
                </button>
                <button type="button" class="tp-tab-btn" id="tpTabClose" data-tp-tab="close">
                    <i class="fa-regular fa-clock"></i>
                    <span>Jam Tutup</span>
                </button>
            </div>

            <div class="tp-clock-wrap">
                <div class="tp-clock-face" id="tpClockFace">
                    <div class="tp-clock-center"></div>
                    <div class="tp-clock-hand" id="tpClockHand">
                        <div class="tp-clock-knob"></div>
                    </div>
                </div>
                <div class="tp-ampm-row">
                    <button type="button" class="tp-ampm-btn active" id="tpAmBtn" data-ampm="AM">AM</button>
                    <button type="button" class="tp-ampm-btn" id="tpPmBtn" data-ampm="PM">PM</button>
                </div>
            </div>

            <div class="tp-footer">
                <button type="button" class="tp-btn-cancel" id="tpCancelBtn">Batal</button>
                <button type="button" class="tp-btn-apply" id="tpApplyBtn">Terapkan</button>
            </div>
        </div>
    </div>
@endsection

@section('extraScripts')
<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        var backdrop = document.getElementById('tpBackdrop');
        if (!backdrop) {
            return;
        }
        document.querySelectorAll('body > #tpBackdrop').forEach(function (el) {
            if (el !== backdrop) {
                el.remove();
            }
        });
        if (backdrop.parentElement !== document.body) {
            document.body.appendChild(backdrop);
        }

        var dayLabel = document.getElementById('tpDayLabel');
        var activePartLabel = document.getElementById('tpActivePartLabel');
        var hourDigitBtn = document.getElementById('tpHourDigitBtn');
        var minDigitBtn = document.getElementById('tpMinDigitBtn');
        var tabOpenBtn = document.getElementById('tpTabOpen');
        var tabCloseBtn = document.getElementById('tpTabClose');
        var clockFace = document.getElementById('tpClockFace');
        var clockHand = document.getElementById('tpClockHand');
        var amBtn = document.getElementById('tpAmBtn');
        var pmBtn = document.getElementById('tpPmBtn');
        var closeBtn = document.getElementById('tpCloseBtn');
        var cancelBtn = document.getElementById('tpCancelBtn');
        var applyBtn = document.getElementById('tpApplyBtn');

        if (!backdrop || !clockFace) {
            return;
        }

        var state = {
            dayIdx: null,
            activeTab: 'open',
            mode: 'hour',
            open: { hour24: 7, minute: 30 },
            close: { hour24: 16, minute: 0 }
        };

        function pad(n) {
            return n < 10 ? '0' + n : String(n);
        }

        function parseRange(str) {
            var m = String(str || '').match(/(\d{1,2})[:.](\d{2})\s*[-–]\s*(\d{1,2})[:.](\d{2})/);
            if (!m) {
                return {
                    open: { hour24: 7, minute: 30 },
                    close: { hour24: 16, minute: 0 }
                };
            }
            return {
                open: {
                    hour24: Math.min(23, Math.max(0, parseInt(m[1], 10))),
                    minute: Math.min(59, Math.max(0, parseInt(m[2], 10)))
                },
                close: {
                    hour24: Math.min(23, Math.max(0, parseInt(m[3], 10))),
                    minute: Math.min(59, Math.max(0, parseInt(m[4], 10)))
                }
            };
        }

        function getCurrentTimeObj() {
            return state[state.activeTab];
        }

        function to12h(h24) {
            var isPm = h24 >= 12;
            var h12 = h24 % 12;
            if (h12 === 0) {
                h12 = 12;
            }
            return { h12: h12, isPm: isPm };
        }

        function to24h(h12, isPm) {
            if (h12 === 12) {
                return isPm ? 12 : 0;
            }
            return isPm ? h12 + 12 : h12;
        }

        function renderClockNumbers() {
            clockFace.querySelectorAll('.tp-clock-num').forEach(function (el) {
                el.remove();
            });
            var cur = getCurrentTimeObj();
            var info = to12h(cur.hour24);
            var radius = 84;
            var cx = 112;
            var cy = 112;

            for (var i = 0; i < 12; i++) {
                var angleDeg = i * 30;
                var angleRad = (angleDeg - 90) * (Math.PI / 180);
                var x = cx + radius * Math.cos(angleRad);
                var y = cy + radius * Math.sin(angleRad);

                var span = document.createElement('span');
                span.className = 'tp-clock-num';
                span.style.left = x + 'px';
                span.style.top = y + 'px';

                if (state.mode === 'hour') {
                    var hVal = i === 0 ? 12 : i;
                    span.textContent = String(hVal);
                    if (hVal === info.h12) {
                        span.classList.add('selected');
                    }
                } else {
                    var mVal = i * 5;
                    span.textContent = pad(mVal);
                    if (mVal === cur.minute) {
                        span.classList.add('selected');
                    }
                }
                clockFace.appendChild(span);
            }
        }

        function renderModal() {
            var cur = getCurrentTimeObj();
            var info = to12h(cur.hour24);

            activePartLabel.textContent = state.activeTab === 'open' ? 'Jam Buka' : 'Jam Tutup';
            tabOpenBtn.classList.toggle('active', state.activeTab === 'open');
            tabCloseBtn.classList.toggle('active', state.activeTab === 'close');

            hourDigitBtn.textContent = pad(cur.hour24);
            minDigitBtn.textContent = pad(cur.minute);
            hourDigitBtn.classList.toggle('active', state.mode === 'hour');
            minDigitBtn.classList.toggle('active', state.mode === 'minute');

            amBtn.classList.toggle('active', !info.isPm);
            pmBtn.classList.toggle('active', info.isPm);

            var deg = state.mode === 'hour'
                ? (info.h12 % 12) * 30
                : cur.minute * 6;
            clockHand.style.transform = 'translateX(-50%) rotate(' + (deg + 180) + 'deg)';

            renderClockNumbers();
        }

        function pickFromPointer(clientX, clientY) {
            var rect = clockFace.getBoundingClientRect();
            var cx = rect.left + rect.width / 2;
            var cy = rect.top + rect.height / 2;
            var dx = clientX - cx;
            var dy = clientY - cy;
            var rad = Math.atan2(dy, dx);
            var deg = rad * (180 / Math.PI) + 90;
            if (deg < 0) {
                deg += 360;
            }

            var cur = getCurrentTimeObj();
            var info = to12h(cur.hour24);

            if (state.mode === 'hour') {
                var step = Math.round(deg / 30) % 12;
                var h12 = step === 0 ? 12 : step;
                cur.hour24 = to24h(h12, info.isPm);
            } else {
                var min = Math.round(deg / 6) % 60;
                cur.minute = min;
            }
            renderModal();
        }

        var isDragging = false;
        clockFace.addEventListener('pointerdown', function (e) {
            isDragging = true;
            clockHand.classList.add('is-dragging');
            clockFace.setPointerCapture(e.pointerId);
            pickFromPointer(e.clientX, e.clientY);
        });

        clockFace.addEventListener('pointermove', function (e) {
            if (!isDragging) {
                return;
            }
            pickFromPointer(e.clientX, e.clientY);
        });

        clockFace.addEventListener('pointerup', function () {
            if (!isDragging) {
                return;
            }
            isDragging = false;
            clockHand.classList.remove('is-dragging');
            if (state.mode === 'hour') {
                state.mode = 'minute';
                renderModal();
            }
        });

        hourDigitBtn.addEventListener('click', function () {
            state.mode = 'hour';
            renderModal();
        });

        minDigitBtn.addEventListener('click', function () {
            state.mode = 'minute';
            renderModal();
        });

        [tabOpenBtn, tabCloseBtn].forEach(function (btn) {
            btn.addEventListener('click', function () {
                state.activeTab = btn.getAttribute('data-tp-tab');
                state.mode = 'hour';
                renderModal();
            });
        });

        [amBtn, pmBtn].forEach(function (btn) {
            btn.addEventListener('click', function () {
                var cur = getCurrentTimeObj();
                var info = to12h(cur.hour24);
                var wantPm = btn.getAttribute('data-ampm') === 'PM';
                cur.hour24 = to24h(info.h12, wantPm);
                renderModal();
            });
        });

        function openPicker(dayIdx, part) {
            var row = document.querySelector('tr[data-day-row="' + dayIdx + '"]');
            if (!row) {
                return;
            }
            var chk = row.querySelector('.libur-toggle-input');
            if (chk && chk.checked) {
                return;
            }
            var hidden = row.querySelector('.jam-combined-input');
            var dayInput = row.querySelector('input[name*="[hari]"]');
            var parsed = parseRange(hidden ? hidden.value : '');

            state.dayIdx = dayIdx;
            state.activeTab = part === 'close' ? 'close' : 'open';
            state.mode = 'hour';
            state.open = parsed.open;
            state.close = parsed.close;

            dayLabel.textContent = dayInput && dayInput.value ? dayInput.value : 'Jadwal';
            renderModal();
            backdrop.classList.add('open');
        }

        function closePicker() {
            backdrop.classList.remove('open');
            state.dayIdx = null;
        }

        document.querySelectorAll('.time-picker-input').forEach(function (input) {
            input.addEventListener('click', function () {
                openPicker(input.getAttribute('data-day-index'), input.getAttribute('data-part'));
            });
        });

        document.querySelectorAll('[data-open-tp]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openPicker(btn.getAttribute('data-open-tp'), btn.getAttribute('data-part'));
            });
        });

        document.querySelectorAll('.libur-toggle-input').forEach(function (chk) {
            chk.addEventListener('change', function () {
                var idx = chk.getAttribute('data-day-index');
                var row = document.querySelector('tr[data-day-row="' + idx + '"]');
                if (!row) {
                    return;
                }
                var hidden = row.querySelector('.jam-combined-input');
                var openDisp = row.querySelector('.time-open-display');
                var closeDisp = row.querySelector('.time-close-display');
                var iconBtns = row.querySelectorAll('.time-picker-icon-btn');

                if (chk.checked) {
                    if (hidden.value && hidden.value.toLowerCase() !== 'libur') {
                        hidden.setAttribute('data-prev-jam', hidden.value);
                    }
                    hidden.value = 'Libur';
                    openDisp.value = 'Libur';
                    closeDisp.value = 'Libur';
                    openDisp.classList.add('is-libur');
                    closeDisp.classList.add('is-libur');
                    iconBtns.forEach(function (b) { b.disabled = true; });
                } else {
                    var restored = hidden.getAttribute('data-prev-jam') || '07.30 - 16.00 WIB';
                    var parsed = parseRange(restored);
                    hidden.value = pad(parsed.open.hour24) + '.' + pad(parsed.open.minute) + ' - ' + pad(parsed.close.hour24) + '.' + pad(parsed.close.minute) + ' WIB';
                    openDisp.value = pad(parsed.open.hour24) + '.' + pad(parsed.open.minute) + ' WIB';
                    closeDisp.value = pad(parsed.close.hour24) + '.' + pad(parsed.close.minute) + ' WIB';
                    openDisp.classList.remove('is-libur');
                    closeDisp.classList.remove('is-libur');
                    iconBtns.forEach(function (b) { b.disabled = false; });
                }
            });
        });

        applyBtn.addEventListener('click', function () {
            if (state.dayIdx === null) {
                closePicker();
                return;
            }
            var row = document.querySelector('tr[data-day-row="' + state.dayIdx + '"]');
            if (row) {
                var openStr = pad(state.open.hour24) + '.' + pad(state.open.minute);
                var closeStr = pad(state.close.hour24) + '.' + pad(state.close.minute);
                var combined = openStr + ' - ' + closeStr + ' WIB';

                var hidden = row.querySelector('.jam-combined-input');
                var openDisp = row.querySelector('.time-open-display');
                var closeDisp = row.querySelector('.time-close-display');

                if (hidden) {
                    hidden.value = combined;
                    hidden.setAttribute('data-prev-jam', combined);
                }
                if (openDisp) {
                    openDisp.value = openStr + ' WIB';
                }
                if (closeDisp) {
                    closeDisp.value = closeStr + ' WIB';
                }
            }
            closePicker();
        });

        closeBtn.addEventListener('click', closePicker);
        cancelBtn.addEventListener('click', closePicker);
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) {
                closePicker();
            }
        });
    })();
</script>
@endsection
