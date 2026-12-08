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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --cms-navy: #09377D;
            --cms-navy-deep: #072759;
            --cms-navy-hover: #06285c;
            --cms-navy-soft: #eef4fc;
            --cms-gold: #d99b26;
            --cms-bg: #f1f5f9;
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
            --cms-info-bg: #f8fafc;
            --cms-info-border: #cbd5e1;
            --cms-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
            --cms-shadow-card: 0 1px 3px rgba(15, 23, 42, 0.05), 0 6px 16px -4px rgba(15, 23, 42, 0.04);
            --cms-shadow-float: 0 10px 25px -5px rgba(15, 23, 42, 0.1), 0 4px 10px -4px rgba(15, 23, 42, 0.05);
            --cms-radius: 8px;
            --cms-radius-lg: 12px;
            --cms-font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --cms-font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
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
            background: #e2e8f0;
            color: #1e293b;
            padding: 1px 6px;
            border-radius: 4px;
        }

        /* Sidebar Navigation (Institutional Navy) */
        .admin-sidebar {
            width: 262px;
            background: var(--cms-navy-deep);
            color: #e2e8f0;
            border-right: 1px solid #051c40;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 900;
        }

        .sidebar-brand {
            height: 64px;
            padding: 0 1.15rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .sidebar-brand-emblem {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-brand-emblem img {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }

        .sidebar-brand-text {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-family: var(--cms-font-display);
            font-size: 0.9rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.01em;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-subtitle {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.62);
            font-weight: 500;
            line-height: 1.3;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 1.1rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 1.3rem;
        }

        .nav-section-title {
            padding: 0 0.65rem 0.4rem;
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.45);
        }

        .sidebar-nav {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.56rem 0.75rem;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            font-size: 0.835rem;
            font-weight: 500;
            border-radius: 7px;
            transition: background-color 0.14s ease, color 0.14s ease;
        }

        .sidebar-link i {
            width: 16px;
            text-align: center;
            font-size: 0.84rem;
            color: rgba(255, 255, 255, 0.56);
            flex-shrink: 0;
            transition: color 0.14s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }

        .sidebar-link:hover i {
            color: #ffffff;
        }

        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--cms-gold);
        }

        .sidebar-link.active i {
            color: var(--cms-gold);
        }

        .sidebar-footer {
            padding: 0.9rem 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.14);
        }

        .sidebar-public-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 0.52rem 0.75rem;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 0.79rem;
            font-weight: 500;
            transition: background-color 0.14s ease;
        }

        .sidebar-public-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        /* Main Shell Column */
        .admin-shell {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Crisp Utility Topbar */
        .admin-header {
            background: var(--cms-surface);
            height: 64px;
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
            width: 36px;
            height: 36px;
            border-radius: 7px;
            border: 1px solid var(--cms-border-strong);
            background: var(--cms-surface);
            color: var(--cms-text);
            cursor: pointer;
            font-size: 0.92rem;
        }

        .mobile-brand-pill {
            display: none;
            font-family: var(--cms-font-display);
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--cms-navy);
        }

        .topbar-context {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            color: var(--cms-text-muted);
        }

        .topbar-context strong {
            color: var(--cms-text);
            font-weight: 600;
        }

        .topbar-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #16a34a;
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
            padding: 0.4rem 0.78rem;
            border-radius: 7px;
            border: 1px solid var(--cms-border);
            background: var(--cms-surface-alt);
            transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
        }

        .btn-view-site:hover {
            color: var(--cms-navy);
            border-color: var(--cms-border-strong);
            background: var(--cms-navy-soft);
        }

        .user-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--cms-text);
            padding: 0.28rem 0.7rem 0.28rem 0.35rem;
            border-radius: 9999px;
            border: 1px solid var(--cms-border);
            background: var(--cms-surface);
        }

        .user-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--cms-navy);
            color: #ffffff;
            font-family: var(--cms-font-display);
            font-size: 0.72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--cms-surface);
            color: var(--cms-text-body);
            border: 1px solid var(--cms-border-strong);
            padding: 0.4rem 0.82rem;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.15s ease;
        }

        .btn-logout:hover {
            color: var(--cms-danger);
            border-color: var(--cms-danger-border);
            background: var(--cms-danger-bg);
        }

        /* Main Canvas */
        .admin-main {
            flex: 1;
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 1.85rem 2.25rem 3.25rem;
            min-width: 0;
        }

        /* Shared Page Header & Breadcrumb */
        .edit-topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.15rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--cms-border);
        }

        .edit-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--cms-navy);
            text-decoration: none;
            margin-bottom: 0.4rem;
        }

        .edit-breadcrumb:hover {
            text-decoration: underline;
        }

        .page-title {
            font-family: var(--cms-font-display);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--cms-text);
            letter-spacing: -0.025em;
            line-height: 1.22;
        }

        .page-subtitle {
            font-size: 0.87rem;
            color: var(--cms-text-muted);
            margin-top: 0.3rem;
        }

        .edit-actions-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
        }

        /* Shared Buttons */
        .btn-primary-cms,
        .btn-save-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0.58rem 1.1rem;
            border-radius: 8px;
            border: 1px solid var(--cms-navy);
            background: var(--cms-navy);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.83rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(9, 55, 125, 0.18);
            transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.12s ease;
        }

        .btn-primary-cms:hover,
        .btn-save-primary:hover {
            background: var(--cms-navy-hover);
            border-color: var(--cms-navy-hover);
            box-shadow: 0 2px 6px rgba(9, 55, 125, 0.22);
        }

        .btn-secondary-cms {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0.55rem 0.95rem;
            border-radius: 8px;
            background: var(--cms-surface);
            border: 1px solid var(--cms-border-strong);
            color: var(--cms-text-body);
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            box-shadow: var(--cms-shadow-sm);
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-secondary-cms:hover {
            background: var(--cms-surface-alt);
            border-color: #94a3b8;
            color: var(--cms-text);
        }

        .btn-danger-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0.55rem 0.95rem;
            border-radius: 8px;
            background: var(--cms-surface);
            border: 1px solid var(--cms-danger-border);
            color: var(--cms-danger);
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-danger-outline:hover {
            background: var(--cms-danger-bg);
        }

        .btn-add-cms,
        .btn-mini-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.44rem 0.82rem;
            border-radius: 7px;
            background: var(--cms-surface);
            border: 1px solid var(--cms-border-strong);
            color: var(--cms-navy);
            font-family: inherit;
            font-size: 0.79rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: var(--cms-shadow-sm);
            transition: all 0.14s ease;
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
            width: 32px;
            height: 32px;
            border-radius: 7px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--cms-text-muted);
            cursor: pointer;
            flex-shrink: 0;
            font-size: 0.82rem;
            transition: all 0.14s ease;
        }

        .btn-icon-del:hover {
            background: var(--cms-danger-bg);
            color: var(--cms-danger);
            border-color: var(--cms-danger-border);
        }

        /* Alerts */
        .cms-alert {
            padding: 0.88rem 1.1rem;
            border-radius: 9px;
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
            box-shadow: var(--cms-shadow-sm);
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
            border-left: 3px solid var(--cms-navy);
            color: var(--cms-text-body);
        }

        /* Tactile Elevated Tab Bar */
        .edit-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            padding: 5px;
            background: var(--cms-surface);
            border: 1px solid var(--cms-border);
            border-radius: 10px;
            box-shadow: var(--cms-shadow-sm);
            margin-bottom: 1.5rem;
        }

        .edit-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0.56rem 0.95rem;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: var(--cms-text-muted);
            font-family: inherit;
            font-size: 0.83rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.14s ease, color 0.14s ease;
        }

        .edit-tab-btn:hover {
            color: var(--cms-text);
            background: var(--cms-surface-alt);
        }

        .edit-tab-btn.active {
            background: var(--cms-navy);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(9, 55, 125, 0.25);
        }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Elevated Editorial Cards */
        .editor-card,
        .content-card {
            background: var(--cms-surface);
            border: 1px solid var(--cms-border);
            border-radius: var(--cms-radius-lg);
            padding: 1.5rem 1.75rem;
            box-shadow: var(--cms-shadow-card);
            margin-bottom: 1.35rem;
        }

        .editor-card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            padding-bottom: 0.95rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--cms-border);
        }

        .editor-card-title {
            font-family: var(--cms-font-display);
            font-size: 1.04rem;
            font-weight: 700;
            color: var(--cms-text);
            letter-spacing: -0.01em;
            margin-bottom: 0.18rem;
        }

        .editor-card-desc {
            font-size: 0.825rem;
            color: var(--cms-text-muted);
        }

        .subcard-box {
            padding: 1.15rem;
            background: var(--cms-surface-alt);
            border: 1px solid var(--cms-border);
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .subcard-box:last-child {
            margin-bottom: 0;
        }

        .subcard-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
        }

        .subcard-title {
            font-family: var(--cms-font-display);
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--cms-navy);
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

        .form-group { margin-bottom: 1rem; }
        .form-group:last-child { margin-bottom: 0; }

        .form-label {
            display: block;
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--cms-text-body);
            margin-bottom: 0.38rem;
        }

        .form-hint {
            display: block;
            font-size: 0.76rem;
            color: var(--cms-text-muted);
            margin-top: 0.32rem;
        }

        .form-control {
            width: 100%;
            padding: 0.56rem 0.82rem;
            border: 1px solid var(--cms-border-strong);
            border-radius: 8px;
            font-size: 0.86rem;
            font-family: inherit;
            color: var(--cms-text);
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:hover {
            border-color: #94a3b8;
        }

        .form-control-sm {
            padding: 0.42rem 0.65rem;
            font-size: 0.81rem;
            border-radius: 6px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--cms-navy);
            box-shadow: 0 0 0 3px rgba(9, 55, 125, 0.12);
        }

        textarea.form-control {
            min-height: 88px;
            resize: vertical;
            line-height: 1.55;
        }

        /* Clean Tables */
        .cms-table-wrap { overflow-x: auto; }

        .cms-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.845rem;
        }

        .cms-table th {
            text-align: left;
            padding: 0.7rem 0.9rem;
            background: var(--cms-surface-alt);
            color: var(--cms-text-muted);
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-top: 1px solid var(--cms-border);
            border-bottom: 1px solid var(--cms-border);
        }

        .cms-table td {
            padding: 0.88rem 0.9rem;
            border-bottom: 1px solid var(--cms-border);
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
            padding: 0.35rem 0.72rem;
            border-radius: 6px;
            border: 1px solid var(--cms-border-strong);
            background: #ffffff;
            color: var(--cms-text);
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.14s ease;
        }

        .btn-sm-edit:hover {
            background: var(--cms-navy-soft);
            border-color: var(--cms-navy);
            color: var(--cms-navy);
        }

        .btn-sm-del {
            padding: 0.35rem 0.72rem;
            border-radius: 6px;
            border: 1px solid var(--cms-danger-border);
            background: #ffffff;
            color: var(--cms-danger);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-sm-del:hover {
            background: var(--cms-danger-bg);
        }

        /* Sticky Footer Save Bar */
        .save-bar {
            position: sticky;
            bottom: 16px;
            z-index: 50;
            background: var(--cms-surface);
            border: 1px solid var(--cms-border-strong);
            border-left: 4px solid var(--cms-navy);
            border-radius: var(--cms-radius-lg);
            padding: 0.95rem 1.35rem;
            box-shadow: var(--cms-shadow-float);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            margin-top: 1.35rem;
        }

        .save-bar-note {
            font-size: 0.82rem;
            color: var(--cms-text-muted);
        }

        .footer-note {
            padding: 1rem 2rem;
            font-size: 0.76rem;
            color: var(--cms-text-muted);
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
                box-shadow: 6px 0 24px rgba(15, 23, 42, 0.25);
            }
            .admin-sidebar.open { transform: translateX(0); }
            .sidebar-backdrop.open {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.45);
                z-index: 940;
            }
            .admin-header { padding: 0 1rem; }
            .admin-main { padding: 1.35rem 1rem 2.5rem; }
            .user-badge, .btn-view-site { display: none; }
        }

        @media (max-width: 760px) {
            .form-grid-2, .form-grid-3, .form-grid-4 {
                grid-template-columns: 1fr;
            }
            .editor-card, .content-card {
                padding: 1.2rem;
            }
        }
    </style>

    @yield('extraHead')
</head>

<script>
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
                <img src="{{ asset('assets/logokemnaker.png') }}" alt="Logo Kemnaker RI">
            </div>
            <div class="sidebar-brand-text">
                <span class="brand-title">CMS Balai K3 Medan</span>
                <span class="brand-subtitle">Kemnaker RI</span>
            </div>
        </a>

        <div class="sidebar-scroll">
            <div>
                <div class="nav-section-title">Ringkasan</div>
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
                <div class="nav-section-title">Beranda &amp; Profil</div>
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

        <div class="sidebar-footer">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="sidebar-public-btn">
                <span>Buka Portal Publik</span>
                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.72rem;"></i>
            </a>
        </div>
    </aside>

    <div class="admin-shell">
        <header class="admin-header">
            <div class="header-left">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu samping">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <span class="mobile-brand-pill">CMS Balai K3 Medan</span>
                <div class="topbar-context">
                    <span class="topbar-dot" aria-hidden="true"></span>
                    <span><strong>Portal Resmi</strong> &middot; Balai Keselamatan dan Kesehatan Kerja Medan</span>
                </div>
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

    <script>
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
        })();
    </script>

    @yield('extraScripts')
</body>
</html>
