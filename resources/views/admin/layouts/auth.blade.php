<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Masuk CMS Admin - Balai K3 Medan' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/logokemnaker_blue.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/logokemnaker_blue.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logokemnaker_blue.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --color-primary: #09377D;
            --color-primary-deep: #072759;
            --color-primary-dark: #06285c;
            --color-gold: #d99b26;
            --color-text-main: #0f172a;
            --color-text-body: #334155;
            --color-text-muted: #64748b;
            --color-border: #e2e8f0;
            --color-border-strong: #cbd5e1;
            --color-bg: #eef2f7;
            --color-white: #ffffff;
            --color-danger: #dc2626;
            --color-danger-bg: #fef2f2;
            --color-danger-border: #fecaca;
            --color-success: #166534;
            --color-success-bg: #f0fdf4;
            --color-success-border: #bbf7d0;
            --font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--color-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            color: var(--color-text-main);
            -webkit-font-smoothing: antialiased;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 880px;
        }

        .auth-shell {
            display: grid;
            grid-template-columns: 42% 58%;
            background: var(--color-white);
            border-radius: 14px;
            border: 1px solid var(--color-border-strong);
            box-shadow: 0 12px 32px -8px rgba(15, 23, 42, 0.12), 0 2px 6px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        /* Left Brand Panel */
        .auth-aside {
            background: var(--color-primary-deep);
            color: #ffffff;
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid #051c40;
            position: relative;
        }

        .auth-aside::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--color-gold);
        }

        .aside-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .aside-emblem {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .aside-emblem img {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        .aside-brand-text {
            display: flex;
            flex-direction: column;
        }

        .aside-brand-text .org-ministry {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: rgba(255, 255, 255, 0.68);
            font-weight: 600;
        }

        .aside-brand-text .org-unit {
            font-family: var(--font-display);
            font-size: 0.96rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .aside-headline {
            font-family: var(--font-display);
            font-size: 1.42rem;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.02em;
            margin-bottom: 12px;
            color: #ffffff;
        }

        .aside-desc {
            font-size: 0.85rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.76);
        }

        .aside-highlights {
            list-style: none;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .aside-highlights li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.86);
        }

        .aside-highlights i {
            color: var(--color-gold);
            font-size: 0.82rem;
            width: 15px;
            text-align: center;
        }

        /* Right Form Panel */
        .auth-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: var(--color-white);
        }

        .auth-header {
            padding: 32px 36px 20px;
            border-bottom: 1px solid var(--color-border);
        }

        .auth-kicker {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--color-primary);
            margin-bottom: 6px;
        }

        .auth-header h1 {
            font-family: var(--font-display);
            font-size: 1.38rem;
            font-weight: 700;
            color: var(--color-text-main);
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .auth-header p {
            font-size: 0.84rem;
            color: var(--color-text-muted);
        }

        .auth-body {
            padding: 26px 36px 32px;
        }

        .alert {
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 0.83rem;
            margin-bottom: 18px;
            line-height: 1.45;
        }

        .alert-danger {
            background: var(--color-danger-bg);
            border: 1px solid var(--color-danger-border);
            color: var(--color-danger);
        }

        .alert-success {
            background: var(--color-success-bg);
            border: 1px solid var(--color-success-border);
            color: var(--color-success);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--color-text-body);
            margin-bottom: 6px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            color: var(--color-text-muted);
            font-size: 0.86rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 10px 13px 10px 38px;
            font-size: 0.88rem;
            border: 1px solid var(--color-border-strong);
            border-radius: 8px;
            background: var(--color-white);
            color: var(--color-text-main);
            font-family: inherit;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:hover { border-color: #94a3b8; }
        .form-control.has-toggle { padding-right: 40px; }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(9, 55, 125, 0.12);
        }

        .form-control.is-invalid {
            border-color: var(--color-danger);
            background-color: var(--color-danger-bg);
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: var(--color-text-muted);
            cursor: pointer;
            padding: 5px 7px;
            font-size: 0.86rem;
        }

        .toggle-password:hover { color: var(--color-primary); }

        .invalid-feedback {
            color: var(--color-danger);
            font-size: 0.78rem;
            margin-top: 5px;
            display: block;
        }

        .form-options {
            margin: 14px 0 20px;
            font-size: 0.83rem;
        }

        .remember-checkbox {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--color-text-body);
            user-select: none;
        }

        .remember-checkbox input[type="checkbox"] {
            accent-color: var(--color-primary);
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            padding: 11px 16px;
            background: var(--color-primary);
            color: var(--color-white);
            font-family: var(--font-display);
            font-size: 0.9rem;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 2px 6px rgba(9, 55, 125, 0.22);
            transition: background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-submit:hover {
            background: var(--color-primary-dark);
            box-shadow: 0 4px 10px rgba(9, 55, 125, 0.28);
        }

        .auth-footer {
            background: #f8fafc;
            padding: 13px 36px;
            border-top: 1px solid var(--color-border);
            font-size: 0.76rem;
            color: var(--color-text-muted);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .auth-footer a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover { text-decoration: underline; }

        @media (max-width: 780px) {
            .auth-wrapper { max-width: 440px; }
            .auth-shell { grid-template-columns: 1fr; }
            .auth-aside { padding: 24px 26px; }
            .aside-highlights { display: none; }
            .auth-header { padding: 24px 26px 16px; }
            .auth-body { padding: 22px 26px 26px; }
            .auth-footer { padding: 12px 26px; flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-shell">
            <aside class="auth-aside">
                <div>
                    <div class="aside-brand">
                        <div class="aside-emblem">
                            <img src="{{ asset('assets/logokemnaker.png') }}" alt="Logo Kemnaker RI">
                        </div>
                        <div class="aside-brand-text">
                            <span class="org-ministry">Kementerian Ketenagakerjaan RI</span>
                            <span class="org-unit">Balai K3 Medan</span>
                        </div>
                    </div>

                    <h2 class="aside-headline">Sistem Manajemen Konten Portal Resmi</h2>
                    <p class="aside-desc">
                        Kelola informasi publik, profil kelembagaan, katalog layanan pengujian K3, serta laporan capaian kinerja secara terpadu.
                    </p>
                </div>

                <ul class="aside-highlights">
                    <li>
                        <i class="fa-solid fa-layer-group"></i>
                        <span>9 halaman informasi publik terintegrasi</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-sitemap"></i>
                        <span>Rekapitulasi data struktur &amp; personil otomatis</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-chart-column"></i>
                        <span>Publikasi kinerja PNBP &amp; galeri kegiatan</span>
                    </li>
                </ul>
            </aside>

            <div class="auth-card">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        (function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = document.getElementById(btn.getAttribute('data-toggle-password'));
                    if (!target) return;
                    var isPassword = target.getAttribute('type') === 'password';
                    target.setAttribute('type', isPassword ? 'text' : 'password');
                    var icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-eye', !isPassword);
                        icon.classList.toggle('fa-eye-slash', isPassword);
                    }
                });
            });
        })();
    </script>
</body>
</html>
