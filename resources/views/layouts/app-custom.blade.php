<!DOCTYPE html>
<html lang="id" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Arsiparis') }} - @yield('title')</title>

    <!-- Terapkan theme sebelum render agar tidak berkedip (default: dark selaras halaman login) -->
    <script>
        (function() {
            var saved = localStorage.getItem('arsiparis_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts (selaras dengan halaman login) -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 256px;
            --app-bg: #f4f7fb;
            --app-text: #0f172a;
            --app-muted: #64748b;
            --app-surface: #ffffff;
            --app-surface-subtle: #f8fafc;
            --app-border: #e2e8f0;
            --app-navbar-bg: rgba(255, 255, 255, 0.88);
            --app-navbar-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
            --app-sidebar-bg: linear-gradient(180deg, #0b1b3f 0%, #163268 55%, #1d4ed8 100%);
            --app-sidebar-border: rgba(255, 255, 255, 0.1);
            --app-card-shadow: 0 2px 12px rgba(15, 23, 42, 0.07);
            --app-card-hover-shadow: 0 12px 26px rgba(15, 23, 42, 0.12);
        }

        [data-theme="dark"] {
            --app-bg: #030712;
            --app-text: #f1f5f9;
            --app-muted: #94a3b8;
            --app-surface: rgba(15, 29, 68, 0.48);
            --app-surface-subtle: rgba(7, 17, 42, 0.58);
            --app-border: rgba(125, 211, 252, 0.16);
            --app-navbar-bg: rgba(7, 17, 42, 0.76);
            --app-navbar-shadow: 0 6px 24px rgba(2, 6, 23, 0.42);
            --app-sidebar-bg: linear-gradient(180deg, rgba(4, 10, 28, 0.94) 0%, rgba(9, 24, 60, 0.92) 60%, rgba(12, 34, 84, 0.9) 100%);
            --app-sidebar-border: rgba(56, 189, 248, 0.16);
            --app-card-shadow: 0 10px 30px rgba(2, 6, 23, 0.36);
            --app-card-hover-shadow: 0 16px 38px rgba(2, 6, 23, 0.52), 0 0 24px rgba(56, 189, 248, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, sans-serif;
            background-color: var(--app-bg);
            color: var(--app-text);
            min-height: 100vh;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Latar Futuristis di Dark Mode (selaras penuh dengan halaman login) */
        [data-theme="dark"] body {
            background:
                radial-gradient(ellipse 65% 45% at 75% 8%, rgba(37, 99, 235, 0.22), transparent 60%),
                radial-gradient(ellipse 50% 40% at 15% 88%, rgba(14, 165, 233, 0.16), transparent 60%),
                linear-gradient(160deg, #020617 0%, #06122e 52%, #091c48 100%);
            background-attachment: fixed;
        }

        [data-theme="dark"] body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(56, 189, 248, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(56, 189, 248, 0.04) 1px, transparent 1px);
            background-size: 46px 46px;
            pointer-events: none;
            z-index: 0;
        }

        [data-theme="light"] body {
            background:
                radial-gradient(ellipse 75% 35% at 60% 0%, rgba(37, 99, 235, 0.06), transparent 65%),
                #f4f7fb;
            background-attachment: fixed;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--app-sidebar-bg);
            border-right: 1px solid var(--app-sidebar-border);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 1.4rem 1.25rem;
            text-align: center;
            border-bottom: 1px solid var(--app-sidebar-border);
        }

        .sidebar-emblem {
            width: 46px;
            height: 46px;
            margin: 0 auto 0.65rem;
            border-radius: 13px;
            background: rgba(56, 189, 248, 0.16);
            border: 1px solid rgba(125, 211, 252, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #e0f2fe;
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.22);
        }

        .sidebar-header h4 {
            margin: 0;
            font-size: 1.18rem;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .sidebar-header small {
            color: rgba(186, 230, 253, 0.78);
            font-size: 0.76rem;
        }

        .sidebar-menu {
            padding: 0.85rem 0.65rem 1.5rem;
        }

        .sidebar-menu .menu-item {
            padding: 0.68rem 1rem;
            margin-bottom: 3px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            color: rgba(226, 232, 240, 0.8);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            position: relative;
            transition: all 0.22s ease;
        }

        .sidebar-menu .menu-item:hover {
            background-color: rgba(56, 189, 248, 0.12);
            color: #ffffff;
            transform: translateX(3px);
        }

        .sidebar-menu .menu-item.active {
            background: linear-gradient(90deg, rgba(56, 189, 248, 0.22) 0%, rgba(37, 99, 235, 0.16) 100%);
            border: 1px solid rgba(125, 211, 252, 0.26);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(2, 6, 23, 0.22);
        }

        .sidebar-menu .menu-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            bottom: 20%;
            width: 3.5px;
            border-radius: 0 4px 4px 0;
            background: #38bdf8;
            box-shadow: 0 0 10px #38bdf8;
        }

        .sidebar-menu .menu-item i {
            margin-right: 11px;
            font-size: 1.12rem;
            color: rgba(186, 230, 253, 0.85);
        }

        .sidebar-menu .menu-item.active i {
            color: #38bdf8;
        }

        /* Main Content */
        .main-content {
            position: relative;
            z-index: 1;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            background: var(--app-navbar-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--app-border);
            padding: 0.85rem 2rem;
            box-shadow: var(--app-navbar-shadow);
            position: sticky;
            top: 0;
            z-index: 999;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .page-heading {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--app-text);
            letter-spacing: -0.2px;
        }

        /* Tombol Toggle Dark / Light Mode */
        .theme-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 38px;
            padding: 0 13px;
            border-radius: 999px;
            border: 1px solid var(--app-border);
            background: var(--app-surface-subtle);
            color: var(--app-text);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1),
                        border-color 0.2s ease,
                        box-shadow 0.2s ease,
                        background-color 0.2s ease;
        }

        .theme-toggle-btn:hover {
            transform: translateY(-1.5px);
            border-color: #38bdf8;
            box-shadow: 0 4px 14px rgba(56, 189, 248, 0.22);
        }

        .theme-toggle-btn i {
            font-size: 0.95rem;
            color: #38bdf8;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        [data-theme="light"] .theme-toggle-btn i {
            color: #d97706;
        }

        .theme-toggle-btn:hover i {
            transform: rotate(18deg) scale(1.1);
        }

        .nav-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--app-border);
            background: var(--app-surface-subtle);
            color: var(--app-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .nav-icon-btn:hover {
            border-color: #38bdf8;
            color: #38bdf8;
            transform: translateY(-1px);
        }

        .user-menu-trigger {
            color: var(--app-text) !important;
            padding: 4px 10px 4px 5px;
            border-radius: 999px;
            border: 1px solid var(--app-border);
            background: var(--app-surface-subtle);
            transition: border-color 0.2s ease;
        }

        .user-menu-trigger:hover {
            border-color: #38bdf8;
        }

        /* Content Area */
        .content-area {
            padding: 1.75rem 2rem;
            flex: 1 0 auto;
        }

        /* Footer */
        .app-footer {
            background: var(--app-navbar-bg);
            backdrop-filter: blur(14px);
            border-top: 1px solid var(--app-border) !important;
            color: var(--app-muted);
            margin-top: auto;
        }

        /* Cards & Panels */
        .stat-card {
            border: 1px solid var(--app-border);
            border-radius: 14px;
            box-shadow: var(--app-card-shadow);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--app-card-hover-shadow);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        /* Unified Gradient Stat Cards & Panels (gaya Penyusutan & JRA) */
        @keyframes jraFadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .jra-card {
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            overflow: hidden;
            position: relative;
            opacity: 0;
            animation: jraFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: var(--delay, 0ms);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .jra-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 70%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: skewX(-20deg);
            transition: left 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .jra-card:hover::before {
            left: 140%;
        }

        .jra-card:hover {
            transform: translateY(-6px) scale(1.01);
        }

        .jra-card-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.28);
        }
        .jra-card-primary:hover {
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.42);
        }

        .jra-card-danger {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            box-shadow: 0 8px 22px rgba(220, 38, 38, 0.28);
        }
        .jra-card-danger:hover {
            box-shadow: 0 14px 30px rgba(220, 38, 38, 0.42);
        }

        .jra-card-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            box-shadow: 0 8px 22px rgba(22, 163, 74, 0.28);
        }
        .jra-card-success:hover {
            box-shadow: 0 14px 30px rgba(22, 163, 74, 0.42);
        }

        .jra-card-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            box-shadow: 0 8px 22px rgba(217, 119, 6, 0.28);
        }
        .jra-card-warning:hover {
            box-shadow: 0 14px 30px rgba(217, 119, 6, 0.42);
        }

        .jra-card-info {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            box-shadow: 0 8px 22px rgba(2, 132, 199, 0.28);
        }
        .jra-card-info:hover {
            box-shadow: 0 14px 30px rgba(2, 132, 199, 0.42);
        }

        .jra-card-purple {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            box-shadow: 0 8px 22px rgba(99, 102, 241, 0.28);
        }
        .jra-card-purple:hover {
            box-shadow: 0 14px 30px rgba(99, 102, 241, 0.42);
        }

        .jra-icon-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.3s ease;
        }

        .jra-card:hover .jra-icon-badge {
            transform: scale(1.12) rotate(-6deg);
            background: rgba(255, 255, 255, 0.3);
        }

        .jra-label {
            font-weight: 600;
            letter-spacing: 0.2px;
            opacity: 0.92;
        }

        .jra-count {
            font-size: 2.1rem;
            line-height: 1.15;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .jra-card:hover .jra-count {
            transform: translateX(3px);
        }

        .jra-bg-icon {
            position: absolute;
            right: -10px;
            bottom: -18px;
            font-size: 5.5rem;
            opacity: 0.12;
            pointer-events: none;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease;
        }

        .jra-card:hover .jra-bg-icon {
            transform: scale(1.12) rotate(-8deg);
            opacity: 0.2;
        }

        .jra-panel {
            border: 1px solid var(--app-border);
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.25s ease;
        }

        .jra-panel:hover {
            transform: translateY(-3px);
            box-shadow: var(--app-card-hover-shadow) !important;
        }

        /* =========================================================
           DARK FUTURISTIC GLASS OVERRIDES (seluruh komponen Bootstrap)
           ========================================================= */
        [data-theme="dark"] .card:not(.jra-card):not([class*="bg-primary"]):not([class*="bg-success"]):not([class*="bg-danger"]):not([class*="bg-warning"]):not([class*="bg-info"]) {
            background: linear-gradient(155deg, rgba(15, 29, 68, 0.5) 0%, rgba(7, 15, 38, 0.38) 100%) !important;
            backdrop-filter: blur(18px) saturate(135%);
            -webkit-backdrop-filter: blur(18px) saturate(135%);
            border: 1px solid rgba(125, 211, 252, 0.16) !important;
            color: #f1f5f9;
            box-shadow: var(--app-card-shadow);
        }

        [data-theme="dark"] .card:not(.jra-card) > .card-header.bg-white,
        [data-theme="dark"] .card:not(.jra-card) > .card-header.bg-light,
        [data-theme="dark"] .card:not(.jra-card) > .card-footer.bg-white,
        [data-theme="dark"] .card:not(.jra-card) > .card-footer.bg-light {
            background: rgba(10, 22, 54, 0.45) !important;
            border-color: rgba(125, 211, 252, 0.14) !important;
            color: #f8fafc !important;
        }

        [data-theme="dark"] .bg-white:not(.btn):not(.badge),
        [data-theme="dark"] .bg-light:not(.btn):not(.badge) {
            background-color: rgba(9, 20, 48, 0.52) !important;
            color: #e2e8f0;
        }

        [data-theme="dark"] .badge.bg-light {
            background-color: rgba(56, 189, 248, 0.14) !important;
            color: #bae6fd !important;
            border-color: rgba(56, 189, 248, 0.3) !important;
        }

        [data-theme="dark"] .border,
        [data-theme="dark"] .border-top,
        [data-theme="dark"] .border-bottom {
            border-color: rgba(125, 211, 252, 0.15) !important;
        }

        [data-theme="dark"] .text-dark:not(.bg-warning):not(.bg-info):not(.btn-warning):not(.btn-light) {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }

        /* Tables in Dark Glass */
        [data-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e2e8f0;
            --bs-table-border-color: rgba(148, 163, 184, 0.14);
            --bs-table-hover-bg: rgba(56, 189, 248, 0.08);
            --bs-table-hover-color: #ffffff;
            --bs-table-striped-bg: rgba(15, 29, 68, 0.3);
            color: #e2e8f0;
        }

        [data-theme="dark"] .table-light,
        [data-theme="dark"] .table thead.table-light th {
            --bs-table-bg: rgba(10, 24, 58, 0.72);
            --bs-table-color: #bae6fd;
            background-color: rgba(10, 24, 58, 0.72) !important;
            color: #bae6fd !important;
            border-color: rgba(125, 211, 252, 0.16) !important;
        }

        /* Forms & Inputs in Dark Glass (matching login page!) */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: rgba(3, 10, 28, 0.52);
            border-color: rgba(148, 163, 184, 0.25);
            color: #f8fafc;
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: rgba(5, 15, 42, 0.72);
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 3.5px rgba(56, 189, 248, 0.18);
        }

        [data-theme="dark"] .form-control::placeholder {
            color: rgba(148, 163, 184, 0.65);
        }

        [data-theme="dark"] .input-group-text {
            background-color: rgba(10, 24, 58, 0.65);
            border-color: rgba(148, 163, 184, 0.25);
            color: #bae6fd;
        }

        /* Dropdowns & Modals in Dark Glass */
        [data-theme="dark"] .dropdown-menu {
            background: rgba(8, 18, 44, 0.94);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(125, 211, 252, 0.22);
            box-shadow: 0 18px 40px rgba(2, 6, 23, 0.65);
        }

        [data-theme="dark"] .dropdown-item {
            color: #e2e8f0;
        }

        [data-theme="dark"] .dropdown-item:hover,
        [data-theme="dark"] .dropdown-item:focus {
            background-color: rgba(56, 189, 248, 0.14);
            color: #ffffff;
        }

        [data-theme="dark"] .dropdown-divider {
            border-color: rgba(148, 163, 184, 0.18);
        }

        [data-theme="dark"] .modal-content {
            background: linear-gradient(155deg, rgba(10, 22, 54, 0.96) 0%, rgba(5, 12, 32, 0.96) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(125, 211, 252, 0.24);
            color: #f1f5f9;
        }

        [data-theme="dark"] .modal-header,
        [data-theme="dark"] .modal-footer {
            border-color: rgba(148, 163, 184, 0.16);
        }

        /* Pagination in Dark Glass */
        [data-theme="dark"] .page-link {
            background-color: rgba(9, 20, 48, 0.65);
            border-color: rgba(125, 211, 252, 0.2);
            color: #bae6fd;
        }

        [data-theme="dark"] .page-link:hover {
            background-color: rgba(56, 189, 248, 0.2);
            border-color: rgba(56, 189, 248, 0.45);
            color: #ffffff;
        }

        [data-theme="dark"] .page-item.active .page-link {
            background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);
            border-color: #38bdf8;
            color: #ffffff;
        }

        [data-theme="dark"] .page-item.disabled .page-link {
            background-color: rgba(9, 20, 48, 0.32);
            border-color: rgba(148, 163, 184, 0.14);
            color: #475569;
        }

        /* Alerts in Dark Glass */
        [data-theme="dark"] .alert-success {
            background-color: rgba(22, 163, 74, 0.18);
            border-color: rgba(74, 222, 128, 0.35);
            color: #bbf7d0;
        }

        [data-theme="dark"] .alert-danger {
            background-color: rgba(220, 38, 38, 0.18);
            border-color: rgba(248, 113, 113, 0.35);
            color: #fecaca;
        }

        [data-theme="dark"] .alert-warning {
            background-color: rgba(217, 119, 6, 0.2);
            border-color: rgba(251, 191, 36, 0.35);
            color: #fde68a;
        }

        [data-theme="dark"] .alert-info {
            background-color: rgba(14, 165, 233, 0.18);
            border-color: rgba(56, 189, 248, 0.35);
            color: #bae6fd;
        }

        @media (prefers-reduced-motion: reduce) {
            .jra-card {
                animation: none;
                opacity: 1;
            }
            .jra-card,
            .jra-card::before,
            .jra-icon-badge,
            .jra-count,
            .jra-bg-icon,
            .jra-panel,
            .stat-card,
            .theme-toggle-btn,
            .theme-toggle-btn i {
                transition: none;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: calc(var(--sidebar-width) * -1);
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .top-navbar {
                padding: 0.75rem 1rem;
            }

            .content-area {
                padding: 1.25rem 1rem;
            }

            .theme-toggle-label {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-emblem">
                <i class="bi bi-folder2-open"></i>
            </div>
            <h4>ARSIPARIS</h4>
            <small>Tata Usaha</small>
        </div>

        <div class="sidebar-menu">
            <x-sidebar />
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-primary d-md-none" id="sidebarToggle" aria-label="Toggle Menu">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 page-heading">@yield('page-title')</h5>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <!-- Dark / Light Mode Toggle -->
                <button type="button" class="theme-toggle-btn" id="themeToggleBtn" title="Ganti Mode Gelap / Terang" aria-label="Ganti tema gelap atau terang">
                    <i class="bi bi-moon-stars-fill" id="themeToggleIcon"></i>
                    <span class="theme-toggle-label" id="themeToggleText">Dark</span>
                </button>

                <!-- Notifikasi Dropdown -->
                <div class="dropdown">
                    <a href="#" class="nav-icon-btn position-relative text-decoration-none"
                       id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                              id="notif-badge" style="display: none; font-size: 0.65rem;">
                            0
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow" style="width: 340px; max-height: 400px; overflow-y: auto;">
                        <div class="dropdown-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Notifikasi</h6>
                            <a href="{{ route('notifikasi.index') }}" class="small text-decoration-none">Lihat Semua</a>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div id="notif-preview-list">
                            <div class="text-center py-3">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Profile Dropdown -->
                <div class="dropdown">
                    <a href="#" class="user-menu-trigger d-flex align-items-center text-decoration-none dropdown-toggle"
                       data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1d4ed8&color=fff"
                             alt="Avatar" class="rounded-circle me-2" width="32" height="32">
                        <div class="text-start d-none d-sm-block me-1">
                            <strong class="d-block" style="font-size: 0.82rem; line-height: 1.15;">{{ auth()->user()->name }}</strong>
                            <small class="d-block text-muted" style="font-size: 0.72rem; line-height: 1.1;">{{ ucfirst(auth()->user()->role) }}</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="app-footer border-top py-3">
            <div class="container-fluid px-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small class="text-muted">
                            &copy; {{ date('Y') }} Arsiparis. All rights reserved.
                        </small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small class="text-muted">
                            <strong>Developed by:</strong>
                            Izra Rafif Rabbani | 231011401731
                        </small>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar Toggle for Mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Theme Manager (Dark Futuristic <-> Light Clean)
        (function() {
            const btn = document.getElementById('themeToggleBtn');
            const icon = document.getElementById('themeToggleIcon');
            const text = document.getElementById('themeToggleText');

            function syncThemeUI(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
                if (icon && text) {
                    if (theme === 'dark') {
                        icon.className = 'bi bi-moon-stars-fill';
                        text.textContent = 'Dark';
                    } else {
                        icon.className = 'bi bi-sun-fill';
                        text.textContent = 'Light';
                    }
                }
                window.dispatchEvent(new CustomEvent('arsiparis-theme-change', { detail: { theme } }));
            }

            const current = document.documentElement.getAttribute('data-theme') || 'dark';
            syncThemeUI(current);

            btn?.addEventListener('click', function() {
                const active = document.documentElement.getAttribute('data-theme') || 'dark';
                const next = active === 'dark' ? 'light' : 'dark';
                localStorage.setItem('arsiparis_theme', next);
                syncThemeUI(next);
            });
        })();

        // Auto hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    @stack('scripts')

    <!-- Notifikasi Real-time Script -->
    <script>
    const jsonHeaders = {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    };

    let notifInterval = null;

    // Load notifikasi preview
    function loadNotifikasiPreview() {
        fetch('{{ route("notifikasi.unread-count") }}', {
            headers: jsonHeaders,
            credentials: 'same-origin'
        })
            .then(response => {
                if (response.status === 401 || response.status === 419) {
                    if (notifInterval) {
                        clearInterval(notifInterval);
                        notifInterval = null;
                    }
                    return null;
                }
                if (!response.ok) return null;
                return response.json();
            })
            .then(data => {
                if (!data) return;
                const badge = document.getElementById('notif-badge');
                if (!badge) return;
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'block';
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(() => {});
    }

    // Load preview list saat dropdown dibuka
    document.getElementById('notifDropdown')?.addEventListener('click', function() {
        fetch('{{ route("notifikasi.latest") }}', {
            headers: jsonHeaders,
            credentials: 'same-origin'
        })
            .then(response => response.ok ? response.json() : null)
            .then(data => {
                if (data && data.html) {
                    document.getElementById('notif-preview-list').innerHTML = data.html;
                }
            })
            .catch(() => {});
    });

    // Hentikan polling sebelum form logout dikirim
    document.querySelectorAll('form[action*="logout"]').forEach(form => {
        form.addEventListener('submit', function() {
            if (notifInterval) {
                clearInterval(notifInterval);
                notifInterval = null;
            }
        });
    });

    // Update badge setiap 30 detik
    notifInterval = setInterval(loadNotifikasiPreview, 30000);

    // Load pertama kali
    loadNotifikasiPreview();
    </script>
</body>
</html>
