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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <style nonce="{{ $cspNonce ?? '' }}">
        :root {
            --color-primary: #09377D;
            --color-primary-dark: #06285c;
            --color-text-main: #0f172a;
            --color-text-body: #334155;
            --color-text-muted: #64748b;
            --color-border: #e2e8f0;
            --color-border-strong: #cbd5e1;
            --color-bg: #f8fafc;
            --color-white: #ffffff;
            --color-danger: #dc2626;
            --color-danger-bg: #fef2f2;
            --color-danger-border: #fecaca;
            --color-success: #166534;
            --color-success-bg: #f0fdf4;
            --color-success-border: #bbf7d0;
            --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-display: 'Plus Jakarta Sans', -apple-system, sans-serif;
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
            padding: 24px 16px;
            color: var(--color-text-main);
            -webkit-font-smoothing: antialiased;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 400px;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            margin-bottom: 20px;
        }

        .auth-brand img {
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .auth-brand-text {
            display: flex;
            flex-direction: column;
        }

        .auth-brand-text .org-ministry {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--color-text-muted);
            line-height: 1.25;
        }

        .auth-brand-text .org-unit {
            font-family: var(--font-display);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--color-text-main);
            line-height: 1.25;
        }

        .auth-card {
            background: var(--color-white);
            border: 1px solid var(--color-border);
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .auth-header {
            padding: 24px 26px 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .auth-header h1 {
            font-family: var(--font-display);
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-text-main);
            margin-bottom: 3px;
            letter-spacing: -0.015em;
        }

        .auth-header p {
            font-size: 0.83rem;
            color: var(--color-text-muted);
        }

        .auth-body {
            padding: 22px 26px 26px;
        }

        .alert {
            padding: 10px 12px;
            border-radius: 7px;
            font-size: 0.82rem;
            margin-bottom: 16px;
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
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--color-text-body);
            margin-bottom: 5px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            font-size: 0.84rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 9px 12px 9px 36px;
            font-size: 0.88rem;
            border: 1px solid var(--color-border-strong);
            border-radius: 7px;
            background: var(--color-white);
            color: var(--color-text-main);
            font-family: inherit;
            transition: border-color 0.14s ease, box-shadow 0.14s ease;
        }

        .form-control:hover { border-color: #94a3b8; }
        .form-control.has-toggle { padding-right: 38px; }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(9, 55, 125, 0.1);
        }

        .form-control.is-invalid {
            border-color: var(--color-danger);
            background-color: var(--color-danger-bg);
        }

        .toggle-password {
            position: absolute;
            right: 8px;
            background: none;
            border: none;
            color: var(--color-text-muted);
            cursor: pointer;
            padding: 5px 7px;
            font-size: 0.84rem;
        }

        .toggle-password:hover { color: var(--color-primary); }

        .invalid-feedback {
            color: var(--color-danger);
            font-size: 0.77rem;
            margin-top: 4px;
            display: block;
        }

        .form-options {
            margin: 14px 0 18px;
            font-size: 0.82rem;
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
            padding: 10px 16px;
            background: var(--color-primary);
            color: var(--color-white);
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.14s ease;
        }

        .btn-submit:hover {
            background: var(--color-primary-dark);
        }

        .auth-back {
            display: block;
            text-align: center;
            margin-top: 16px;
            font-size: 0.82rem;
            color: var(--color-text-muted);
            text-decoration: none;
            font-weight: 500;
        }

        .auth-back:hover {
            color: var(--color-primary);
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-brand">
            <img src="{{ asset('assets/logokemnaker_blue.png') }}" alt="Logo Kemnaker RI">
            <div class="auth-brand-text">
                <span class="org-ministry">Kementerian Ketenagakerjaan RI</span>
                <span class="org-unit">Balai K3 Medan</span>
            </div>
        </div>

        <div class="auth-card">
            @yield('content')
        </div>

        <a href="{{ route('home') }}" class="auth-back">&larr; Kembali ke Beranda Utama</a>
    </div>

    <script nonce="{{ $cspNonce ?? '' }}">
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
