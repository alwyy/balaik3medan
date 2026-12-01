<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Masuk CMS Admin - Balai K3 Medan' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logokemnaker.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #09377D;
            --color-primary-hover: #072b63;
            --color-slate-dark: #334155;
            --color-slate-muted: #64748b;
            --color-border: #cbd5e1;
            --color-bg: #f8fafc;
            --color-white: #ffffff;
            --color-danger: #b91c1c;
            --color-danger-bg: #fef2f2;
            --color-danger-border: #fecaca;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--color-bg);
            color: var(--color-slate-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            background-color: var(--color-white);
            border: 1px solid var(--color-border);
            border-radius: 8px;
            width: 100%;
            max-width: 420px;
            padding: 2.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-logo {
            height: 48px;
            width: auto;
            margin-bottom: 1rem;
        }
        .login-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-primary);
            letter-spacing: -0.01em;
        }
        .login-subtitle {
            font-size: 0.85rem;
            color: var(--color-slate-muted);
            margin-top: 0.25rem;
        }
        .alert-error {
            background-color: var(--color-danger-bg);
            border: 1px solid var(--color-danger-border);
            color: var(--color-danger);
            padding: 0.75rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            line-height: 1.4;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            display: block;
            font-size: 0.825rem;
            font-weight: 600;
            color: var(--color-slate-dark);
            margin-bottom: 0.4rem;
        }
        .form-input {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1px solid var(--color-border);
            border-radius: 6px;
            font-size: 0.9rem;
            font-family: inherit;
            color: var(--color-slate-dark);
            background-color: var(--color-white);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(9, 55, 125, 0.15);
        }
        .form-input.is-invalid {
            border-color: var(--color-danger);
        }
        .form-error {
            color: var(--color-danger);
            font-size: 0.775rem;
            margin-top: 0.35rem;
        }
        .btn-submit {
            width: 100%;
            background-color: var(--color-primary);
            color: var(--color-white);
            border: none;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease;
            margin-top: 0.5rem;
        }
        .btn-submit:hover {
            background-color: var(--color-primary-hover);
        }
        .login-footer {
            margin-top: 1.75rem;
            text-align: center;
            font-size: 0.75rem;
            color: var(--color-slate-muted);
            border-top: 1px solid #f1f5f9;
            padding-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('assets/logokemnaker.png') }}" alt="Logo Kemnaker" class="login-logo">
            <h1 class="login-title">CMS Balai K3 Medan</h1>
            <p class="login-subtitle">Masuk untuk mengelola portal informasi</p>
        </div>

        @if ($errors->any())
            <div class="alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST" autocomplete="off">
            @csrf
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="off" autocapitalize="none" spellcheck="false" class="form-input ..." placeholder="Email">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" id="password" name="password" required
                autocomplete="new-password" class="form-input ..." placeholder="Password">
            </div>

            <button type="submit" class="btn-submit">Masuk ke Panel</button>
        </form>

        <div class="login-footer">
            Kementerian Ketenagakerjaan RI &bull; Balai K3 Medan
        </div>
    </div>
</body>
</html>
