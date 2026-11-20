<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KEMANG HEALTH</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            /* Default: Dark Theme */
            --bg-color: #0b0f19;
            --card-bg: rgba(23, 29, 45, 0.85);
            --card-border: rgba(255, 255, 255, 0.08);
            --card-shadow: 0 24px 60px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.04);
            --text-main: #ffffff;
            --text-sub: #94a3b8;
            --text-label: #e2e8f0;
            --input-bg: rgba(15, 23, 42, 0.65);
            --input-border: rgba(255, 255, 255, 0.1);
            --input-text: #ffffff;
            --input-placeholder: #64748b;
            --footer-border: rgba(255, 255, 255, 0.06);
            --pill-bg: rgba(255, 255, 255, 0.04);
            --pill-border: rgba(255, 255, 255, 0.06);
            --theme-btn-bg: rgba(255, 255, 255, 0.08);
            --theme-btn-border: rgba(255, 255, 255, 0.12);
            --theme-btn-color: #e2e8f0;
            --glow-1: rgba(99, 102, 241, 0.22);
            --glow-2: rgba(16, 185, 129, 0.15);
        }

        [data-theme="light"] {
            /* Light Theme */
            --bg-color: #f1f5f9;
            --card-bg: rgba(255, 255, 255, 0.92);
            --card-border: rgba(226, 232, 240, 0.9);
            --card-shadow: 0 20px 45px rgba(100, 116, 139, 0.14), 0 0 0 1px rgba(255, 255, 255, 0.8);
            --text-main: #0f172a;
            --text-sub: #64748b;
            --text-label: #334155;
            --input-bg: #f8fafc;
            --input-border: #cbd5e1;
            --input-text: #0f172a;
            --input-placeholder: #94a3b8;
            --footer-border: #e2e8f0;
            --pill-bg: #f1f5f9;
            --pill-border: #e2e8f0;
            --theme-btn-bg: #ffffff;
            --theme-btn-border: #cbd5e1;
            --theme-btn-color: #334155;
            --glow-1: rgba(99, 102, 241, 0.12);
            --glow-2: rgba(16, 185, 129, 0.1);
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-color);
            color: var(--text-main);
            padding: 24px;
            position: relative;
            overflow-x: hidden;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Ambient Glow Background */
        .ambient-glow-1 {
            position: absolute;
            width: 500px;
            height: 500px;
            top: -100px;
            left: -100px;
            background: radial-gradient(circle, var(--glow-1) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(50px);
            pointer-events: none;
            transition: background 0.3s ease;
        }

        .ambient-glow-2 {
            position: absolute;
            width: 550px;
            height: 550px;
            bottom: -120px;
            right: -120px;
            background: radial-gradient(circle, var(--glow-2) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
            transition: background 0.3s ease;
        }

        /* Floating Theme Switcher */
        .theme-switch-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 100;
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            background: var(--theme-btn-bg);
            border: 1px solid var(--theme-btn-border);
            border-radius: 20px;
            color: var(--theme-btn-color);
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            transition: all 0.25s ease;
        }

        .theme-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 40px 36px;
            box-shadow: var(--card-shadow);
            position: relative;
            z-index: 10;
            transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 18px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.38);
            color: white;
            margin-bottom: 18px;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .brand-icon-wrapper:hover {
            transform: scale(1.08) rotate(4deg);
        }

        .brand-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .brand-title span {
            background: linear-gradient(135deg, #6366f1, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand-subtitle {
            font-size: 13.5px;
            color: var(--text-sub);
            font-weight: 500;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-label);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: var(--input-placeholder);
            display: flex;
            align-items: center;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .form-input {
            width: 100%;
            padding: 13px 16px 13px 44px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            color: var(--input-text);
            font-size: 14px;
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            background: var(--input-bg);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        .form-input:focus + .input-icon,
        .input-wrapper:focus-within .input-icon {
            color: #6366f1;
        }

        .form-input::placeholder {
            color: var(--input-placeholder);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
            transition: all 0.25s ease;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(79, 70, 229, 0.45);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .forgot-link {
            color: #6366f1;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        .card-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--footer-border);
            font-size: 12px;
            color: var(--text-sub);
        }

        .pill-role {
            display: inline-flex;
            gap: 6px;
            margin-top: 10px;
            background: var(--pill-bg);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            color: var(--text-sub);
            border: 1px solid var(--pill-border);
        }
    </style>
</head>

<body>

    <!-- Floating Theme Switcher -->
    <div class="theme-switch-container">
        <button type="button" class="theme-btn" id="themeToggleBtn" onclick="toggleTheme()" title="Ganti Mode Tampilan">
            <span id="themeIcon">☀️</span>
            <span id="themeText">Light Mode</span>
        </button>
    </div>

    <div class="ambient-glow-1"></div>
    <div class="ambient-glow-2"></div>

    <div class="login-card">

        <div class="brand-header">
            <div class="brand-icon-wrapper">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v20M2 12h20"/>
                </svg>
            </div>
            <h1 class="brand-title">KEMANG <span>HEALTH</span></h1>
            <p class="brand-subtitle">Sistem Informasi Monitoring Kesehatan</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <div class="input-wrapper">
                    <span class="input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="contoh: admin@kemang.hasna"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                    >
                </div>
            </div>

            <div class="form-group">
                <div class="form-label">
                    <label for="password">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Lupa password?
                    </a>
                </div>
                <div class="input-wrapper">
                    <span class="input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Masukkan password Anda"
                        required
                        autocomplete="current-password"
                    >
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <span>Masuk ke Akun</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </button>
        </form>

        <div class="card-footer">
            <div>© 2026 KEMANG HEALTH. All rights reserved.</div>
            <div class="pill-role">
                <span>🛡️ Admin Portal</span>
                <span>•</span>
                <span>🩺 Portal Pasien</span>
            </div>
        </div>

    </div>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('kh_theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            // Priority: LocalStorage > System preference
            let activeTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');
            applyTheme(activeTheme);

            // Listen for system theme changes if not manually set
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (!localStorage.getItem('kh_theme')) {
                    applyTheme(e.matches ? 'dark' : 'light');
                }
            });
        })();

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            
            if (theme === 'light') {
                icon.textContent = '🌙';
                text.textContent = 'Dark Mode';
            } else {
                icon.textContent = '☀️';
                text.textContent = 'Light Mode';
            }
        }

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            localStorage.setItem('kh_theme', newTheme);
            applyTheme(newTheme);
        }
    </script>

</body>
</html>