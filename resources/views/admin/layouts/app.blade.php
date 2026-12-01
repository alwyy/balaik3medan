<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'CMS Admin - Balai K3 Medan' }}</title>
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
            --color-slate-light: #f1f5f9;
            --color-border: #e2e8f0;
            --color-bg: #f8fafc;
            --color-white: #ffffff;
            --color-danger: #dc2626;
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
            flex-direction: column;
        }
        .admin-header {
            background-color: var(--color-primary);
            color: var(--color-white);
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .brand-area {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--color-white);
        }
        .brand-logo {
            height: 34px;
            width: auto;
        }
        .brand-title {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
        .brand-subtitle {
            font-size: 0.75rem;
            color: #cbd5e1;
            font-weight: 400;
        }
        .user-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-badge {
            font-size: 0.825rem;
            color: #e2e8f0;
            background: rgba(255, 255, 255, 0.12);
            padding: 0.35rem 0.75rem;
            border-radius: 4px;
        }
        .btn-logout {
            background-color: transparent;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.35rem 0.85rem;
            font-size: 0.825rem;
            font-weight: 500;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-logout:hover {
            background-color: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.6);
        }
        .admin-wrapper {
            display: flex;
            flex: 1;
        }
        .admin-sidebar {
            width: 240px;
            background-color: var(--color-white);
            border-right: 1px solid var(--color-border);
            padding: 1.25rem 0;
            flex-shrink: 0;
        }
        .nav-section-title {
            padding: 0.5rem 1.25rem 0.35rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--color-slate-muted);
        }
        .sidebar-nav {
            list-style: none;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.65rem 1.25rem;
            color: var(--color-slate-dark);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.15s ease;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background-color: var(--color-slate-light);
            color: var(--color-primary);
            font-weight: 600;
            border-left: 3px solid var(--color-primary);
        }
        .admin-main {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
        }
        .content-card {
            background-color: var(--color-white);
            border: 1px solid var(--color-border);
            border-radius: 6px;
            padding: 1.75rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }
        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--color-slate-dark);
            margin-bottom: 0.25rem;
        }
        .page-subtitle {
            font-size: 0.875rem;
            color: var(--color-slate-muted);
            margin-bottom: 1.5rem;
        }
        .footer-note {
            padding: 1rem 1.5rem;
            font-size: 0.75rem;
            color: var(--color-slate-muted);
            border-top: 1px solid var(--color-border);
            background: var(--color-white);
            text-align: center;
        }
    </style>
</head>

<script>
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { window.location.reload(); }
    });
</script>

<body>
    <header class="admin-header">
        <a href="{{ route('admin.dashboard') }}" class="brand-area">
            <img src="{{ asset('assets/logokemnaker.png') }}" alt="Logo Kemnaker" class="brand-logo">
            <div>
                <div class="brand-title">CMS Balai K3 Medan</div>
                <div class="brand-subtitle">Panel Pengelola Situs Resmi</div>
            </div>
        </a>

        @auth
        <div class="user-nav">
            <span class="user-badge">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
        @endauth
    </header>

    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="nav-section-title">Menu Utama</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
            </ul>
        </aside>

        <main class="admin-main">
            @yield('content')
        </main>
    </div>

    <footer class="footer-note">
        &copy; {{ date('Y') }} Balai Keselamatan dan Kesehatan Kerja Medan &mdash; Kementerian Ketenagakerjaan RI.
    </footer>
</body>
</html>
