<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KEMANG HEALTH')</title>

    <link rel="stylesheet" href="{{ asset('css/kemang-health.css') }}">
    @stack('styles')

    <style>
        /* ============================
           KEMANG HEALTH - NEW LAYOUT
        ============================= */

        :root {
            --kh-primary: #6558d9;
            --kh-primary-light: #8b83ee;
            --kh-navy: #20274c;
            --kh-sidebar: #222647;
            --kh-sidebar-soft: #30365c;
            --kh-bg: #f3f5fc;
            --kh-white: #ffffff;
            --kh-text: #303957;
            --kh-muted: #929bb5;

            /* Adaptive Variables (Light Theme Default) */
            --page-bg: #f4f6fc;
            --card-surface: #ffffff;
            --card-border: #e9ecf5;
            --text-heading: #20274c;
            --text-body: #303957;
            --text-muted: #8b95b2;
            --topbar-bg: rgba(255, 255, 255, 0.88);
            --topbar-border: #e9ecf5;
            --table-hover: #f8faff;
            --input-bg: #ffffff;
            --input-border: #dcdff0;
            --btn-theme-bg: #f8f7ff;
            --btn-theme-border: #e2dfff;
            --btn-theme-color: #6558d9;
        }

        [data-theme="dark"] {
            /* Dark Theme Overrides */
            --page-bg: #0b0f19;
            --card-surface: #141b2d;
            --card-border: rgba(255, 255, 255, 0.08);
            --text-heading: #f8fafc;
            --text-body: #cbd5e1;
            --text-muted: #64748b;
            --topbar-bg: rgba(15, 23, 42, 0.85);
            --topbar-border: rgba(255, 255, 255, 0.08);
            --table-hover: #1e293b;
            --input-bg: #1e293b;
            --input-border: rgba(255, 255, 255, 0.15);
            --btn-theme-bg: rgba(255, 255, 255, 0.08);
            --btn-theme-border: rgba(255, 255, 255, 0.15);
            --btn-theme-color: #f1f5f9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--text-body);
            font-family: 'Segoe UI', Arial, sans-serif;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .app-container {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR - MODERN FRESH GLASSMORPHISM & HEALTH TECH */

        .sidebar {
            width: 270px;
            min-width: 270px;
            min-height: 100vh;
            background: linear-gradient(165deg, #181d38 0%, #1c2242 45%, #151930 100%);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 24px 16px 20px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1000;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 4px 0 24px rgba(10, 14, 29, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 10px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 8px 10px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 13px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            box-shadow: 0 6px 18px rgba(99, 102, 241, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: transform 0.3s ease;
        }

        .brand:hover .brand-icon {
            transform: scale(1.05) rotate(5deg);
        }

        .brand-text h2 {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin: 0 0 3px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .brand-text .badge-pro {
            font-size: 9px;
            background: rgba(99, 102, 241, 0.25);
            color: #a5b4fc;
            padding: 2px 6px;
            border-radius: 6px;
            border: 1px solid rgba(99, 102, 241, 0.4);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .brand-text span {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 500;
        }

        .menu-label {
            font-size: 11px;
            color: #64748b;
            letter-spacing: 1.2px;
            font-weight: 700;
            padding: 8px 12px 10px;
            text-transform: uppercase;
        }

        .navigation {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 14px;
            border-radius: 12px;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.22s ease-in-out;
            font-size: 13.5px;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #f8fafc;
            transform: translateX(4px);
            border-color: rgba(255, 255, 255, 0.05);
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.9) 0%, rgba(79, 70, 229, 0.95) 100%);
            color: #ffffff;
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .nav-icon {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.04);
            color: #94a3b8;
            transition: all 0.22s ease;
        }

        .nav-link:hover .nav-icon {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .nav-link.active .nav-icon {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .nav-text {
            flex: 1;
            letter-spacing: 0.2px;
        }

        .nav-indicator {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: transparent;
            transition: all 0.2s ease;
        }

        .nav-link.active .nav-indicator {
            background: #ffffff;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.9);
            transform: scale(1.3);
        }

        /* SIDEBAR BOTTOM WIDGET */

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 24px;
        }

        .sidebar-card {
            position: relative;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.02) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 16px;
            backdrop-filter: blur(8px);
            overflow: hidden;
        }

        .sidebar-card::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .sidebar-card-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .sidebar-card-status {
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
        }

        .sidebar-card-status span {
            display: block;
            font-size: 10px;
            font-weight: 500;
            color: #34d399;
        }

        .sidebar-card-desc {
            font-size: 11px;
            color: #94a3b8;
            line-height: 1.4;
            margin: 0;
        }

        .sidebar-version {
            text-align: center;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.8px;
            color: #475569;
            margin-top: 16px;
        }

        /* MAIN */

        .main-content {
            margin-left: 270px;
            width: calc(100% - 270px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--page-bg);
            transition: all 0.3s ease;
        }

        /* TOPBAR */

        .topbar {
            min-height: 82px;
            padding: 15px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--topbar-border);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: background 0.25s ease, border-color 0.25s ease;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-title span {
            display: block;
            color: var(--text-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            margin-bottom: 5px;
        }

        .topbar-title strong {
            font-size: 15px;
            color: var(--text-heading);
            font-weight: 750;
            letter-spacing: .3px;
        }

        .theme-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            background: var(--btn-theme-bg);
            border: 1px solid var(--btn-theme-border);
            color: var(--btn-theme-color);
            border-radius: 11px;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: all .2s ease;
        }

        .theme-toggle-btn:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: linear-gradient(135deg, #b6adff, #7769df);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 750;
            box-shadow: 0 4px 12px rgba(113,101,221,.2);
        }

        .user-info strong {
            display: block;
            color: #303957;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .user-info small {
            display: block;
            color: #9ba4ba;
            font-size: 10px;
        }

        .logout-button {
            border: 1px solid #e9e8f5;
            background: #f8f7ff;
            color: #665bd2;
            padding: 10px 13px;
            border-radius: 11px;
            font-size: 11px;
            font-weight: 650;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #ebe8ff;
            border-color: #d9d3ff;
        }

        .logout-button span {
            margin-right: 5px;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: #efedff;
            color: #665bd2;
            border-radius: 11px;
            padding: 9px 12px;
            cursor: pointer;
            font-size: 18px;
        }

        /* CONTENT */

        .page-content {
            flex: 1;
            padding: 30px 32px;
            width: 100%;
        }

        .main-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 32px;
            color: var(--text-muted);
            font-size: 10px;
            border-top: 1px solid var(--topbar-border);
            background: var(--topbar-bg);
            transition: background 0.25s ease, border-color 0.25s ease;
        }

        /* Dark Mode General Component Overrides */
        [data-theme="dark"] .content-card,
        [data-theme="dark"] .form-card,
        [data-theme="dark"] .report-filter,
        [data-theme="dark"] .report-table-card,
        [data-theme="dark"] .report-summary,
        [data-theme="dark"] .stat-card,
        [data-theme="dark"] .statistic-card,
        [data-theme="dark"] .dashboard-card,
        [data-theme="dark"] .chart-card,
        [data-theme="dark"] .profile-card,
        [data-theme="dark"] .summary-box,
        [data-theme="dark"] .date-chip {
            background: var(--card-surface) !important;
            border-color: var(--card-border) !important;
            color: var(--text-body) !important;
        }

        [data-theme="dark"] h1,
        [data-theme="dark"] h2,
        [data-theme="dark"] h3,
        [data-theme="dark"] h4,
        [data-theme="dark"] .page-content h1,
        [data-theme="dark"] .page-content h2,
        [data-theme="dark"] .page-content h3,
        [data-theme="dark"] .user-info strong {
            color: var(--text-heading) !important;
        }

        [data-theme="dark"] table thead th {
            background: #1e293b !important;
            color: #94a3b8 !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] table tbody td {
            border-color: var(--card-border) !important;
            color: var(--text-body) !important;
        }

        [data-theme="dark"] table tbody tr:hover {
            background: var(--table-hover) !important;
        }

        [data-theme="dark"] input,
        [data-theme="dark"] select,
        [data-theme="dark"] textarea {
            background: var(--input-bg) !important;
            border-color: var(--input-border) !important;
            color: var(--text-heading) !important;
        }

        [data-theme="dark"] .logout-button {
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            color: #e2e8f0 !important;
        }

        [data-theme="dark"] .logout-button:hover {
            background: rgba(255, 255, 255, 0.15) !important;
        }

        /* OVERLAY */

        .sidebar-overlay {
            display: none;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .sidebar {
                width: 250px;
                min-width: 250px;
            }

            .main-content {
                margin-left: 250px;
                width: calc(100% - 250px);
            }

            .page-content {
                padding: 24px;
            }

            .topbar {
                padding: 15px 24px;
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform .3s ease;
                width: 270px;
                min-width: 270px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(25,30,58,.45);
                z-index: 999;
                backdrop-filter: blur(2px);
            }
        }

        @media(max-width: 600px) {
            .topbar {
                padding: 12px 15px;
                min-height: 72px;
            }

            .topbar-title strong {
                font-size: 13px;
            }

            .user-info {
                display: none;
            }

            .user-area {
                gap: 8px;
            }

            .logout-button {
                padding: 9px 10px;
            }

            .page-content {
                padding: 18px 14px;
            }

            .main-footer {
                padding: 15px;
                gap: 10px;
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v20M2 12h20"/>
                </svg>
            </div>

            <div class="brand-text">
                <h2>KEMANG <span class="badge-pro">PRO</span></h2>
                <span>Health Monitoring System</span>
            </div>
        </div>

        <div class="menu-label">Menu Utama</div>

        <nav class="navigation">

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </span>
                <span class="nav-text">Dashboard</span>
                <span class="nav-indicator"></span>
            </a>

            <a href="{{ route('patients.index') }}"
               class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
                <span class="nav-text">Data Pasien</span>
                <span class="nav-indicator"></span>
            </a>

            <a href="{{ route('examinations.index') }}"
               class="nav-link {{ request()->routeIs('examinations.*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                    </svg>
                </span>
                <span class="nav-text">Pemeriksaan</span>
                <span class="nav-indicator"></span>
            </a>

            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10 9 9 9 8 9"/>
                    </svg>
                </span>
                <span class="nav-text">Laporan</span>
                <span class="nav-indicator"></span>
            </a>

            <a href="{{ route('admin.correction.index') }}"
               class="nav-link {{ request()->routeIs('admin.correction.*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </span>
                <span class="nav-text">Permintaan Koreksi</span>
                <span class="nav-indicator"></span>
            </a>

        </nav>

        <!-- SIDEBAR FOOTER WIDGET -->
        <div class="sidebar-bottom">

            <div class="sidebar-card">
                <div class="sidebar-card-header">
                    <div class="sidebar-card-badge">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="sidebar-card-status">
                        Kemang Server
                        <span>Online • Active</span>
                    </div>
                </div>
                <p class="sidebar-card-desc">Sistem monitoring terhubung real-time.</p>
            </div>

            <div class="sidebar-version">
                v2.4.0 • CLINIC MANAGEMENT
            </div>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">

                <button class="menu-toggle"
                        type="button"
                        onclick="toggleSidebar()">
                    ☰
                </button>

                <div class="topbar-title">
                    <span>HEALTH MANAGEMENT</span>
                    <strong>KEMANG HEALTH</strong>
                </div>

            </div>

            <div class="user-area">

                <!-- Theme Switcher Button -->
                <button type="button" class="theme-toggle-btn" id="appThemeToggleBtn" onclick="toggleAppTheme()" title="Ganti Mode Tampilan (Dark/Light)">
                    <span id="appThemeIcon">🌙</span>
                    <span id="appThemeText" style="display:none">Dark</span>
                </button>

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                    <small>Administrator</small>
                </div>

                <a href="{{ route('password.change') }}" class="logout-button" style="text-decoration:none">
                    Ubah Password
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        <span>↪</span> Keluar
                    </button>
                </form>

            </div>

        </header>

        <!-- PAGE -->
        <section class="page-content">
            @yield('content')
        </section>

        <!-- FOOTER -->
        <footer class="main-footer">
            <span>© {{ date('Y') }} KEMANG HEALTH</span>
            <span>Care • Monitor • Improve</span>
        </footer>

    </main>

</div>

<!-- MOBILE OVERLAY -->
<div class="sidebar-overlay"
     id="sidebarOverlay"
     onclick="toggleSidebar()"></div>

<script>
    (function() {
        const savedTheme = localStorage.getItem('kh_theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        let activeTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');
        applyAppTheme(activeTheme);

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('kh_theme')) {
                applyAppTheme(e.matches ? 'dark' : 'light');
            }
        });
    })();

    function applyAppTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        const icon = document.getElementById('appThemeIcon');
        if (icon) {
            icon.textContent = (theme === 'dark') ? '☀️' : '🌙';
        }
    }

    function toggleAppTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        const newTheme = (currentTheme === 'dark') ? 'light' : 'dark';
        localStorage.setItem('kh_theme', newTheme);
        applyAppTheme(newTheme);
    }

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
</script>

@stack('scripts')

</body>
</html>