<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'CMS Admin - Balai K3 Medan' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/logokemnaker_blue.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/logokemnaker_blue.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logokemnaker_blue.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- GSAP 3.12.5 & ScrollTrigger -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <!-- Lenis Smooth Scroll 1.1.20 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>

    <!-- Motion.dev (MIT) -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>

    <!-- Anime.js v4 (MIT) -->
    <script src="https://cdn.jsdelivr.net/npm/animejs@4.5.0/dist/bundles/anime.umd.min.js"></script>

    <!-- Chart.js (MIT) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Leaflet.js (BSD-2-Clause) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

    <style nonce="{{ $cspNonce ?? '' }}">
        :root {
            --cms-navy: #09377D;
            --cms-navy-hover: #06285c;
            --cms-navy-soft: #eff6ff;
            --cms-bg: #f8fafc;
            --cms-surface: #ffffff;
            --cms-surface-alt: #f8fafc;
            --cms-border: #e2e8f0;
            --cms-border-strong: #cbd5e1;
            --cms-text: #0f172a;
            --cms-text-body: #334155;
            --cms-text-muted: #64748b;
            --cms-success-bg: #f0fdf4;
            --cms-success-border: #bbf7d0;
            --cms-success-text: #166534;
            --cms-danger: #dc2626;
            --cms-danger-bg: #fef2f2;
            --cms-danger-border: #fecaca;
            --cms-danger-text: #991b1b;
            --cms-radius: 8px;
            --cms-radius-lg: 10px;
            --cms-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --cms-font-display: 'Plus Jakarta Sans', -apple-system, sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--cms-font);
            font-size: 14px;
            line-height: 1.5;
            background-color: var(--cms-bg);
            color: var(--cms-text-body);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
            font-variant-numeric: tabular-nums;
        }

        code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.84em;
            background: #f1f5f9;
            color: #1e293b;
            padding: 1px 5px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
        }

        /* Clean Light Sidebar */
        .admin-sidebar {
            width: 244px;
            background: var(--cms-surface);
            border-right: 1px solid var(--cms-border);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 900;
        }

        .sidebar-brand {
            height: 60px;
            padding: 0 1.15rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            border-bottom: 1px solid var(--cms-border);
            flex-shrink: 0;
        }

        .sidebar-brand-emblem {
            width: 32px;
            height: 32px;
            border-radius: 7px;
            background: var(--cms-navy-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-brand-emblem img {
            width: 22px;
            height: 22px;
            object-fit: contain;
        }

        .sidebar-brand-text {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-family: var(--cms-font-display);
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--cms-text);
            letter-spacing: -0.01em;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-subtitle {
            font-size: 0.7rem;
            color: var(--cms-text-muted);
            font-weight: 500;
            line-height: 1.25;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .nav-section-title {
            padding: 0 0.65rem 0.35rem;
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
        }

        .sidebar-nav {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0.5rem 0.7rem;
            color: var(--cms-text-body);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 500;
            border-radius: 7px;
            transition: background-color 0.12s ease, color 0.12s ease;
        }

        .sidebar-link i {
            width: 16px;
            text-align: center;
            font-size: 0.84rem;
            color: #94a3b8;
            flex-shrink: 0;
            transition: color 0.12s ease;
        }

        .sidebar-link:hover {
            background: #f1f5f9;
            color: var(--cms-text);
        }

        .sidebar-link:hover i {
            color: var(--cms-text-body);
        }

        .sidebar-link.active {
            background: var(--cms-navy-soft);
            color: var(--cms-navy);
            font-weight: 600;
        }

        .sidebar-link.active i {
            color: var(--cms-navy);
        }

        /* Main Shell */
        .admin-shell {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .admin-header {
            background: var(--cms-surface);
            height: 60px;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            border-bottom: 1px solid var(--cms-border);
            position: sticky;
            top: 0;
            z-index: 800;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }

        .sidebar-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 7px;
            border: 1px solid var(--cms-border-strong);
            background: var(--cms-surface);
            color: var(--cms-text);
            cursor: pointer;
            font-size: 0.9rem;
        }

        .mobile-brand-pill {
            display: none;
            font-family: var(--cms-font-display);
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--cms-navy);
        }

        .topbar-context {
            font-size: 0.82rem;
            color: var(--cms-text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-nav {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-shrink: 0;
        }

        .btn-view-site {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--cms-text-body);
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            padding: 0.38rem 0.75rem;
            border-radius: 7px;
            border: 1px solid var(--cms-border);
            background: var(--cms-surface);
            transition: border-color 0.14s ease, color 0.14s ease, background-color 0.14s ease;
        }

        .btn-view-site:hover {
            color: var(--cms-navy);
            border-color: var(--cms-border-strong);
            background: var(--cms-bg);
        }

        .user-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--cms-text-body);
            padding: 0.25rem 0.6rem 0.25rem 0.3rem;
            border-radius: 9999px;
            background: var(--cms-bg);
            border: 1px solid var(--cms-border);
        }

        .user-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--cms-navy);
            color: #ffffff;
            font-family: var(--cms-font-display);
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            color: var(--cms-text-muted);
            border: 1px solid transparent;
            padding: 0.38rem 0.68rem;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.14s ease;
        }

        .btn-logout:hover {
            color: var(--cms-danger);
            background: var(--cms-danger-bg);
            border-color: var(--cms-danger-border);
        }

        /* Main Canvas */
        .admin-main {
            flex: 1;
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 1.75rem 2rem 3rem;
            min-width: 0;
        }

        /* Page Header */
        .edit-topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .edit-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--cms-text-muted);
            text-decoration: none;
            margin-bottom: 0.35rem;
        }

        .edit-breadcrumb:hover {
            color: var(--cms-navy);
        }

        .page-title {
            font-family: var(--cms-font-display);
            font-size: 1.38rem;
            font-weight: 700;
            color: var(--cms-text);
            letter-spacing: -0.02em;
            line-height: 1.25;
        }

        .page-subtitle {
            display: none;
        }

        .edit-actions-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }

        /* Buttons */
        .btn-primary-cms,
        .btn-save-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0.55rem 1.15rem;
            border-radius: 10px;
            border: 1px solid #09377D;
            background: linear-gradient(135deg, #09377D 0%, #0d47a1 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(9, 55, 125, 0.20);
            transition: transform 0.16s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }

        .btn-primary-cms:hover,
        .btn-save-primary:hover {
            background: linear-gradient(135deg, #06285c 0%, #09377D 100%);
            border-color: #06285c;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(9, 55, 125, 0.28);
        }

        .btn-secondary-cms {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0.55rem 1.05rem;
            border-radius: 10px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            color: var(--cms-navy);
            font-family: inherit;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: transform 0.16s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .btn-secondary-cms:hover {
            background: #eff6ff;
            border-color: var(--cms-navy);
            color: var(--cms-navy);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(9, 55, 125, 0.10);
        }

        .btn-danger-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0.55rem 1.05rem;
            border-radius: 10px;
            background: #ffffff;
            border: 1.5px solid var(--cms-danger-border);
            color: var(--cms-danger);
            font-family: inherit;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.16s ease, background-color 0.18s ease, box-shadow 0.2s ease;
        }

        .btn-danger-outline:hover {
            background: var(--cms-danger-bg);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.12);
        }

        .btn-danger-outline:hover {
            background: var(--cms-danger-bg);
        }

        .btn-add-cms,
        .btn-mini-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.42rem 0.78rem;
            border-radius: 7px;
            background: var(--cms-surface);
            border: 1px solid var(--cms-border-strong);
            color: var(--cms-navy);
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.12s ease, border-color 0.12s ease;
        }

        .btn-add-cms:hover,
        .btn-mini-action:hover {
            background: var(--cms-navy-soft);
            border-color: var(--cms-navy);
        }

        .btn-icon-del {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            border: 1px solid transparent;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            flex-shrink: 0;
            font-size: 0.8rem;
            transition: all 0.12s ease;
        }

        .btn-icon-del:hover {
            background: var(--cms-danger-bg);
            color: var(--cms-danger);
            border-color: var(--cms-danger-border);
        }

        /* Alerts */
        .cms-alert {
            padding: 0.82rem 1rem;
            border-radius: 8px;
            font-size: 0.84rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
        }

        .cms-alert-success {
            background: var(--cms-success-bg);
            border: 1px solid var(--cms-success-border);
            color: var(--cms-success-text);
        }

        .cms-alert-danger {
            background: var(--cms-danger-bg);
            border: 1px solid var(--cms-danger-border);
            color: var(--cms-danger-text);
        }

        .cms-alert-info {
            background: var(--cms-surface);
            border: 1px solid var(--cms-border);
            color: var(--cms-text-body);
        }

        /* Clean Underline Tabs */
        .edit-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            border-bottom: 1px solid var(--cms-border);
            margin-bottom: 1.35rem;
        }

        .edit-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0.62rem 0.95rem;
            border: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
            background: transparent;
            color: var(--cms-text-muted);
            font-family: inherit;
            font-size: 0.84rem;
            font-weight: 500;
            cursor: pointer;
            transition: color 0.14s ease, border-color 0.14s ease;
        }

        .edit-tab-btn:hover {
            color: var(--cms-text);
        }

        .edit-tab-btn.active {
            color: var(--cms-navy);
            border-bottom-color: var(--cms-navy);
            font-weight: 600;
        }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Flat Editorial Panels */
        .editor-card,
        .content-card {
            background: var(--cms-surface);
            border: 1px solid var(--cms-border);
            border-radius: var(--cms-radius-lg);
            padding: 1.4rem 1.5rem;
            margin-bottom: 1.25rem;
        }

        .editor-card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            padding-bottom: 0.9rem;
            margin-bottom: 1.15rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .editor-card-title {
            font-family: var(--cms-font-display);
            font-size: 1rem;
            font-weight: 700;
            color: var(--cms-text);
            letter-spacing: -0.01em;
            margin-bottom: 0.15rem;
        }

        .editor-card-desc {
            display: none;
        }

        .subsection-title {
            font-family: var(--cms-font-display);
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--cms-text);
            margin-bottom: 0.75rem;
        }

        .section-divider {
            border: none;
            border-top: 1px solid #f1f5f9;
            margin: 1.25rem 0;
        }

        .subcard-box {
            padding: 1.05rem 1.15rem;
            background: var(--cms-surface-alt);
            border: 1px solid var(--cms-border);
            border-radius: 8px;
            margin-bottom: 0.9rem;
        }

        .subcard-box:last-child {
            margin-bottom: 0;
        }

        .subcard-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .subcard-title {
            font-family: var(--cms-font-display);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--cms-text);
        }

        /* Form Controls */
        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .form-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .form-group { margin-bottom: 0.95rem; }
        .form-group:last-child { margin-bottom: 0; }

        .form-label {
            display: block;
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--cms-text-body);
            margin-bottom: 0.35rem;
        }

        .form-hint {
            display: block;
            font-size: 0.76rem;
            color: var(--cms-text-muted);
            margin-top: 0.3rem;
        }

        .form-control {
            width: 100%;
            padding: 0.56rem 0.85rem;
            border: 1px solid var(--cms-border-strong);
            border-radius: 10px;
            font-size: 0.855rem;
            font-family: inherit;
            color: var(--cms-text);
            background: #ffffff;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .form-control:hover {
            border-color: var(--cms-navy);
        }

        input[type="file"].form-control {
            padding: 4px 12px 4px 5px;
            min-height: 42px;
            background: #f8fafc;
            color: var(--cms-text-muted);
            font-size: 0.82rem;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        input[type="file"].form-control:hover {
            background: #ffffff;
            border-color: var(--cms-navy);
        }

        input[type="file"].form-control::file-selector-button,
        input[type="file"].form-control::-webkit-file-upload-button {
            display: inline-flex;
            align-items: center;
            height: 32px;
            padding: 0 14px;
            margin-right: 10px;
            border: none;
            border-radius: 7px;
            background: var(--cms-navy-soft);
            color: var(--cms-navy);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        input[type="file"].form-control:hover::file-selector-button,
        input[type="file"].form-control:hover::-webkit-file-upload-button {
            background: #dbeafe;
        }

        .form-control-sm {
            padding: 0.42rem 0.65rem;
            font-size: 0.81rem;
            border-radius: 6px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--cms-navy);
            box-shadow: 0 0 0 3px rgba(9, 55, 125, 0.1);
        }

        textarea.form-control {
            min-height: 86px;
            resize: vertical;
            line-height: 1.55;
        }

        /* Tables */
        .cms-table-wrap { overflow-x: auto; }

        .cms-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.84rem;
        }

        .cms-table th {
            text-align: left;
            padding: 0.65rem 0.85rem;
            background: var(--cms-surface-alt);
            color: var(--cms-text-muted);
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-top: 1px solid var(--cms-border);
            border-bottom: 1px solid var(--cms-border);
        }

        .cms-table td {
            padding: 0.82rem 0.85rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: var(--cms-text-body);
        }

        .cms-table tr:last-child td {
            border-bottom: none;
        }

        .cms-table tr:hover td {
            background: #f8fafc;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .btn-sm-edit {
            padding: 0.34rem 0.72rem;
            border-radius: 6px;
            border: 1px solid var(--cms-border-strong);
            background: #ffffff;
            color: var(--cms-text);
            font-size: 0.78rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.12s ease;
        }

        .btn-sm-edit:hover {
            background: var(--cms-navy-soft);
            border-color: var(--cms-navy);
            color: var(--cms-navy);
        }

        .btn-sm-del {
            padding: 0.34rem 0.72rem;
            border-radius: 6px;
            border: 1px solid var(--cms-danger-border);
            background: #ffffff;
            color: var(--cms-danger);
            font-size: 0.78rem;
            font-weight: 500;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-sm-del:hover {
            background: var(--cms-danger-bg);
        }

        /* Grounded Form Footer Bar */
        .save-bar {
            background: var(--cms-surface);
            border: 1px solid var(--cms-border);
            border-radius: var(--cms-radius-lg);
            padding: 0.9rem 1.35rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            margin-top: 1.25rem;
        }

        .save-bar-note {
            font-size: 0.81rem;
            color: var(--cms-text-muted);
        }

        .footer-note {
            padding: 0.95rem 2rem;
            font-size: 0.76rem;
            color: #94a3b8;
            border-top: 1px solid var(--cms-border);
            background: var(--cms-surface);
            text-align: center;
        }

        .sidebar-backdrop { display: none; }

        @media (max-width: 1024px) {
            .sidebar-toggle { display: inline-flex; }
            .mobile-brand-pill { display: inline-block; }
            .topbar-context { display: none; }
            .admin-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                z-index: 950;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
                box-shadow: 4px 0 20px rgba(15, 23, 42, 0.12);
            }
            .admin-sidebar.open { transform: translateX(0); }
            .sidebar-backdrop.open {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.35);
                z-index: 940;
            }
            .admin-header { padding: 0 1rem; }
            .admin-main { padding: 1.25rem 1rem 2.5rem; }
            .user-badge, .btn-view-site { display: none; }
        }

        @media (max-width: 760px) {
            .form-grid-2, .form-grid-3, .form-grid-4 {
                grid-template-columns: 1fr;
            }
            .editor-card, .content-card {
                padding: 1.15rem;
            }
        }
    </style>

    @yield('extraHead')
</head>

<script nonce="{{ $cspNonce ?? '' }}">
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { window.location.reload(); }
    });
</script>

<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    @php
        $sidebarHomeTab = old('active_tab', session('active_tab', request()->query('tab', 'hero')));
        $userName = auth()->check() ? auth()->user()->name : 'Admin';
        $userInitial = strtoupper(mb_substr($userName, 0, 1));
    @endphp

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi CMS">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-emblem">
                <img src="{{ asset('assets/logokemnaker_blue.png') }}" alt="Logo Kemnaker RI">
            </div>
            <div class="sidebar-brand-text">
                <span class="brand-title">Balai K3 Medan</span>
                <span class="brand-subtitle">CMS Konten</span>
            </div>
        </a>

        <div class="sidebar-scroll">
            <div>
                <div class="nav-section-title">Umum</div>
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-house"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <div class="nav-section-title">Halaman Utama</div>
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('admin.home.edit') }}" class="sidebar-link {{ request()->routeIs('admin.home.*') && in_array($sidebarHomeTab, ['hero', 'layanan']) ? 'active' : '' }}">
                            <i class="fa-regular fa-image"></i>
                            <span>Beranda Utama</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.home.edit', ['tab' => 'profil']) }}" class="sidebar-link {{ request()->routeIs('admin.home.*') && in_array($sidebarHomeTab, ['profil', 'visimisi']) ? 'active' : '' }}">
                            <i class="fa-solid fa-building-columns"></i>
                            <span>Profil &amp; Visi Misi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.home.edit', ['tab' => 'kontak']) }}" class="sidebar-link {{ request()->routeIs('admin.home.*') && in_array($sidebarHomeTab, ['kontak', 'wilayah']) ? 'active' : '' }}">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>Kontak &amp; Wilayah</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <div class="nav-section-title">Kelembagaan</div>
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('admin.tugas-fungsi.edit') }}" class="sidebar-link {{ request()->routeIs('admin.tugas-fungsi.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-list-check"></i>
                            <span>Tugas &amp; Fungsi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.struktur.edit') }}" class="sidebar-link {{ request()->routeIs('admin.struktur.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-sitemap"></i>
                            <span>Struktur Organisasi</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <div class="nav-section-title">Pelayanan Publik</div>
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('admin.maklumat-standar.edit') }}" class="sidebar-link {{ request()->routeIs('admin.maklumat-standar.*') ? 'active' : '' }}">
                            <i class="fa-regular fa-file-lines"></i>
                            <span>Maklumat &amp; Standar</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.jadwal.edit') }}" class="sidebar-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                            <i class="fa-regular fa-clock"></i>
                            <span>Jam Pelayanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.jenis-layanan.index') }}" class="sidebar-link {{ request()->routeIs('admin.jenis-layanan.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-flask"></i>
                            <span>Jenis Layanan K3</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <div class="nav-section-title">Publikasi &amp; Kinerja</div>
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('admin.galeri.index') }}" class="sidebar-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                            <i class="fa-regular fa-images"></i>
                            <span>Galeri Kegiatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.capaian-kinerja.index') }}" class="sidebar-link {{ request()->routeIs('admin.capaian-kinerja.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-column"></i>
                            <span>Capaian Kinerja</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </aside>

    <div class="admin-shell">
        <header class="admin-header">
            <div class="header-left">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu samping">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <span class="mobile-brand-pill">Balai K3 Medan</span>
                <span class="topbar-context">Kementerian Ketenagakerjaan RI &middot; Panel Pengelolaan Konten</span>
            </div>

            @auth
            <div class="user-nav">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn-view-site">
                    <span>Lihat Website</span>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.7rem;"></i>
                </a>
                <span class="user-badge">
                    <span class="user-avatar" aria-hidden="true">{{ $userInitial }}</span>
                    <span>{{ auth()->user()->name }}</span>
                </span>
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket" style="font-size: 0.76rem;"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
            @endauth
        </header>

        <main class="admin-main">
            @yield('content')
        </main>

        <footer class="footer-note">
            &copy; {{ date('Y') }} Balai Keselamatan dan Kesehatan Kerja Medan &mdash; Kementerian Ketenagakerjaan RI.
        </footer>
    </div>

    <script nonce="{{ $cspNonce ?? '' }}">
        (function () {
            var toggle = document.getElementById('sidebarToggle');
            var sidebar = document.getElementById('adminSidebar');
            var backdrop = document.getElementById('sidebarBackdrop');

            if (toggle && sidebar && backdrop) {
                var closeMenu = function () {
                    sidebar.classList.remove('open');
                    backdrop.classList.remove('open');
                };
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                    backdrop.classList.toggle('open');
                });
                backdrop.addEventListener('click', closeMenu);
            }

            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            if (typeof window.Lenis === 'function') {
                var lenis = new window.Lenis({ duration: 1.0, smoothWheel: true });
                window.__cmsLenis = lenis;
                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);
            }

            if (typeof window.gsap !== 'undefined') {
                if (typeof window.ScrollTrigger !== 'undefined') {
                    window.gsap.registerPlugin(window.ScrollTrigger);
                }
                window.gsap.from('.page-title, .page-subtitle, .edit-topbar', {
                    y: 10,
                    opacity: 0,
                    duration: 0.45,
                    stagger: 0.05,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity'
                });
                window.gsap.from('.stat-card, .editor-card, .cms-alert', {
                    y: 14,
                    opacity: 0,
                    duration: 0.45,
                    stagger: 0.06,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity'
                });
            }
        })();
    </script>

    @yield('extraScripts')
</body>
</html>
