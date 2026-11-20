<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KEMANG HEALTH | Portal Pasien</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #24356b;
            --blue: #557fe5;
            --purple: #7165df;
            --light-blue: #eef4ff;
            --bg: #f4f7fc;
            --white: #ffffff;
            --text: #344466;
            --muted: #8d9ab3;
            --border: #e7edf7;
            --card-surface: #ffffff;
            --table-hover: #f8faff;
            --header-grad: linear-gradient(120deg, #24356b, #526fe0, #7187ed);
        }

        [data-theme="dark"] {
            --navy: #f8fafc;
            --blue: #818cf8;
            --purple: #a5b4fc;
            --light-blue: #1e293b;
            --bg: #0b0f19;
            --white: #141b2d;
            --text: #cbd5e1;
            --muted: #64748b;
            --border: rgba(255, 255, 255, 0.08);
            --card-surface: #141b2d;
            --table-hover: #1e293b;
            --header-grad: linear-gradient(120deg, #111827, #1e1b4b, #312e81);
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: background 0.25s ease, color 0.25s ease;
        }

        /* HEADER */

        .portal-header {
            background: var(--header-grad);
            color: white;
            padding: 25px 5%;
            position: relative;
            overflow: hidden;
            transition: background 0.3s ease;
        }

        .portal-header::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            right: -60px;
            top: -120px;
        }

        .portal-header::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            right: 180px;
            bottom: -120px;
        }

        .header-inner {
            max-width: 1450px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        .brand h1 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: .8px;
        }

        .brand p {
            font-size: 12px;
            color: rgba(255,255,255,.8);
            margin-top: 5px;
        }

        .theme-btn-portal {
            border: 1px solid rgba(255,255,255,.3);
            background: rgba(255,255,255,.13);
            color: white;
            padding: 9px 14px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: .2s;
        }

        .theme-btn-portal:hover {
            background: white;
            color: #24356b;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .header-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
        }

        .header-user strong {
            font-size: 13px;
            display: block;
        }

        .header-user small {
            font-size: 11px;
            color: rgba(255,255,255,.75);
            display: block;
            margin-top: 4px;
        }

        .logout-btn {
            border: 1px solid rgba(255,255,255,.3);
            background: rgba(255,255,255,.13);
            color: white;
            padding: 11px 16px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .logout-btn:hover {
            background: white;
            color: var(--navy);
        }

        /* MAIN */

        .portal-container {
            max-width: 1450px;
            margin: auto;
            padding: 32px 5%;
        }

        .welcome-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .eyebrow {
            color: var(--purple);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .welcome-section h2 {
            font-size: 28px;
            color: var(--navy);
            margin-bottom: 8px;
            font-weight: 800;
        }

        .welcome-section p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
        }

        .date-chip {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 13px 17px;
            font-size: 12px;
            font-weight: 700;
            color: var(--navy);
            box-shadow: 0 5px 15px rgba(40,60,110,.04);
        }

        /* ALERT */

        .alert {
            padding: 15px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            background: #eaf8f1;
            color: #318866;
            border: 1px solid #d5f0e2;
        }

        .alert-error {
            background: #fff0f2;
            color: #c75d75;
            border: 1px solid #f4d9df;
        }

        .alert ul {
            padding-left: 20px;
        }

        /* PROFILE */

        .profile-card {
            background: linear-gradient(135deg, white, #f5f7ff);
            border: 1px solid var(--border);
            border-radius: 23px;
            padding: 26px;
            margin-bottom: 24px;
            box-shadow: 0 8px 28px rgba(40,60,110,.04);
        }

        .profile-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .profile-avatar {
            width: 65px;
            height: 65px;
            border-radius: 19px;
            background: linear-gradient(135deg, #557fe5, #8479ed);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 800;
            box-shadow: 0 7px 18px rgba(85,127,229,.2);
        }

        .profile-heading h3 {
            color: var(--navy);
            font-size: 18px;
            margin-bottom: 6px;
        }

        .profile-heading p {
            color: var(--muted);
            font-size: 12px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 15px;
        }

        .profile-item {
            background: #f4f7ff;
            border: 1px solid #e9eef9;
            border-radius: 15px;
            padding: 17px;
        }

        .profile-item small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .profile-item strong {
            color: var(--navy);
            font-size: 13px;
            word-break: break-word;
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 17px;
            box-shadow: 0 7px 22px rgba(40,60,110,.04);
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
        }

        .summary-icon {
            width: 54px;
            height: 54px;
            min-width: 54px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .purple {
            background: #efedff;
            color: #7165df;
        }

        .blue {
            background: #e9f1ff;
            color: #557fe5;
        }

        .cyan {
            background: #e6f8fc;
            color: #40a8bd;
        }

        .summary-card small {
            color: var(--muted);
            font-size: 11px;
            display: block;
            margin-bottom: 7px;
        }

        .summary-card h3 {
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
        }

        /* SECTION */

        .section-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 23px;
            padding: 27px;
            margin-bottom: 25px;
            box-shadow: 0 7px 25px rgba(40,60,110,.04);
        }

        .section-heading {
            margin-bottom: 22px;
        }

        .section-heading h3 {
            font-size: 20px;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        /* REFERENCE INFORMATION */

        .reference-card {
            background: linear-gradient(135deg,#eef4ff,#f5f3ff);
            border: 1px solid #e3e9fb;
            border-radius: 21px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .reference-heading {
            display: flex;
            gap: 13px;
            align-items: center;
            margin-bottom: 20px;
        }

        .reference-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: linear-gradient(135deg,#557fe5,#8277eb);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .reference-heading h3 {
            font-size: 17px;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .reference-heading p {
            font-size: 11px;
            color: var(--muted);
        }

        .reference-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 15px;
        }

        .reference-item {
            background: white;
            border: 1px solid #e8edf8;
            border-radius: 16px;
            padding: 20px;
        }

        .reference-item h4 {
            color: var(--navy);
            font-size: 13px;
            margin-bottom: 12px;
        }

        .reference-item p {
            font-size: 11px;
            line-height: 1.9;
            color: #75829e;
        }

        .reference-item strong {
            color: #405785;
        }

        /* TABLE */

        .history-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        .history-table thead th {
            background: #f2f5ff;
            color: #7481a5;
            font-size: 11px;
            font-weight: 800;
            padding: 15px;
            text-align: left;
            white-space: nowrap;
        }

        .history-table thead th:first-child {
            border-radius: 12px 0 0 12px;
        }

        .history-table thead th:last-child {
            border-radius: 0 12px 12px 0;
        }

        .history-table tbody td {
            padding: 17px 15px;
            border-bottom: 1px solid #edf0f7;
            vertical-align: top;
            color: #526182;
            font-size: 12px;
        }

        .history-table tbody tr:last-child td {
            border-bottom: none;
        }

        .history-table tbody tr:hover {
            background: #fcfcff;
        }

        .date-cell strong {
            color: #34416e;
            white-space: nowrap;
        }

        .result-value {
            display: block;
            font-weight: 800;
            color: #34416e;
            font-size: 13px;
            margin-bottom: 7px;
            white-space: nowrap;
        }

        .result-unit {
            font-size: 10px;
            color: #929db5;
        }

        .result-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            margin-top: 7px;
        }

        .badge-normal {
            background: #e8f8f0;
            color: #31966b;
        }

        .badge-high {
            background: #fff0f2;
            color: #d46b80;
        }

        .badge-pending {
            background: #fff5e5;
            color: #bd8739;
        }

        .badge-diproses {
            background: #edf1ff;
            color: #6675c8;
        }

        .badge-selesai {
            background: #e8f8f0;
            color: #31966b;
        }

        .badge-ditolak {
            background: #fff0f2;
            color: #d46b80;
        }

        .note-cell {
            max-width: 200px;
            line-height: 1.7;
            color: #8290ac;
        }

        /* CORRECTION FORM */

        .correction-box {
            min-width: 230px;
            max-width: 280px;
        }

        .correction-box textarea {
            width: 100%;
            min-height: 85px;
            border: 1px solid #e5eaf5;
            border-radius: 13px;
            padding: 12px;
            font-family: inherit;
            font-size: 11px;
            color: var(--text);
            resize: vertical;
            background: #fbfcff;
            outline: none;
            transition: .2s;
        }

        .correction-box textarea:focus {
            border-color: #7a72e4;
            box-shadow: 0 0 0 3px rgba(122,114,228,.1);
        }

        .correction-box textarea::placeholder {
            color: #a2abc0;
        }

        .correction-btn {
            margin-top: 9px;
            border: none;
            background: linear-gradient(120deg,#557fe5,#7165df);
            color: white;
            padding: 11px 15px;
            border-radius: 11px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 5px 12px rgba(85,127,229,.15);
        }

        .correction-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(85,127,229,.2);
        }

        .correction-help {
            font-size: 10px;
            color: #98a3bb;
            line-height: 1.6;
            margin-top: 8px;
        }

        /* CORRECTION HISTORY */

        .request-history-item {
            background: #f7f9ff;
            border: 1px solid #e6ebf7;
            border-radius: 13px;
            padding: 13px;
            margin-bottom: 10px;
        }

        .request-history-item:last-child {
            margin-bottom: 0;
        }

        .request-date {
            color: #98a3bb;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .request-message {
            font-size: 11px;
            color: #66738f;
            line-height: 1.7;
            margin-top: 9px;
            word-break: break-word;
        }

        .admin-note {
            border-top: 1px solid #e5eaf5;
            margin-top: 10px;
            padding-top: 10px;
            color: #536587;
            font-size: 11px;
            line-height: 1.7;
            word-break: break-word;
        }

        /* INFO */

        .info-banner {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            background: linear-gradient(120deg,#eef4ff,#f4f2ff);
            border: 1px solid #e4e9f9;
            border-radius: 17px;
            padding: 19px;
            margin-bottom: 25px;
        }

        .info-icon {
            font-size: 20px;
            color: #7165df;
        }

        .info-banner p {
            color: #7582a2;
            font-size: 11px;
            line-height: 1.8;
        }

        /* Dark Mode Portal Overrides */
        [data-theme="dark"] .profile-card,
        [data-theme="dark"] .section-card,
        [data-theme="dark"] .date-chip,
        [data-theme="dark"] .record-card,
        [data-theme="dark"] .info-banner {
            background: #141b2d !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #cbd5e1 !important;
        }

        [data-theme="dark"] .portal-table thead th {
            background: #1e293b !important;
            color: #94a3b8 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        [data-theme="dark"] .portal-table tbody td {
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #cbd5e1 !important;
        }

        [data-theme="dark"] .portal-table tbody tr:hover {
            background: #1e293b !important;
        }

        [data-theme="dark"] .result-val {
            color: #f8fafc !important;
        }

        [data-theme="dark"] input,
        [data-theme="dark"] select,
        [data-theme="dark"] textarea {
            background: #1e293b !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            color: #f8fafc !important;
        }

        /* EMPTY */

        .empty-state {
            text-align: center;
            padding: 45px 20px;
        }

        .empty-icon {
            width: 70px;
            height: 70px;
            margin: auto auto 17px;
            background: #efedff;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #7165df;
        }

        .empty-state h4 {
            color: var(--navy);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 12px;
            color: var(--muted);
        }

        /* FOOTER */

        .portal-footer {
            text-align: center;
            padding: 22px 10px;
            color: #9aa3ba;
            font-size: 11px;
            line-height: 1.8;
        }

        .portal-footer strong {
            color: #7165df;
        }

        /* RESPONSIVE */

        @media(max-width:1000px) {
            .profile-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .summary-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .reference-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        @media(max-width:650px) {
            .portal-header {
                padding: 20px;
            }

            .header-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-actions {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }

            .brand h1 {
                font-size: 19px;
            }

            .portal-container {
                padding: 24px 16px;
            }

            .welcome-section h2 {
                font-size: 23px;
            }

            .profile-card {
                padding: 20px;
            }

            .profile-grid {
                grid-template-columns: 1fr;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .summary-card {
                padding: 18px;
            }

            .reference-grid {
                grid-template-columns: 1fr;
            }

            .reference-card {
                padding: 19px;
            }

            .section-card {
                padding: 19px;
                border-radius: 18px;
            }

            .section-heading h3 {
                font-size: 17px;
            }

            .date-chip {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="portal-header">
        <div class="header-inner">

            <div class="brand">
                <div class="brand-icon">✚</div>
                <div>
                    <h1>KEMANG HEALTH</h1>
                    <p>Portal Monitoring Kesehatan Pasien</p>
                </div>
            </div>

            <div class="header-actions">

                <button type="button" class="theme-btn-portal" id="portalThemeBtn" onclick="togglePortalTheme()" title="Ganti Mode Tampilan (Dark/Light)">
                    <span id="portalThemeIcon">🌙</span>
                </button>

                <div class="header-user">
                    <div class="header-avatar">
                        {{ strtoupper(substr($pasien->nama_pasien ?? 'P', 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ $pasien->nama_pasien ?? 'Pasien' }}</strong>
                        <small>Portal Pasien</small>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        ↪ Keluar
                    </button>
                </form>

            </div>
        </div>
    </header>

    <!-- MAIN -->
    <main class="portal-container">

        <!-- WELCOME -->
        <section class="welcome-section">
            <div>
                <div class="eyebrow">PATIENT OVERVIEW</div>
                <h2>Halo, {{ $pasien->nama_pasien }} 👋</h2>
                <p>Selamat datang di portal monitoring kesehatan Anda.</p>
            </div>

            <div class="date-chip">
                ◷ &nbsp; {{ now()->translatedFormat('d F Y') }}
            </div>
        </section>

        <!-- ALERT -->
        @if(session('success'))
            <div class="alert alert-success">
                ✓ &nbsp; {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Permintaan belum berhasil dikirim:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PROFILE -->
        <section class="profile-card">

            <div class="profile-heading">
                <div class="profile-avatar">
                    {{ strtoupper(substr($pasien->nama_pasien ?? 'P', 0, 1)) }}
                </div>

                <div>
                    <h3>Profil Pasien</h3>
                    <p>Informasi identitas yang terdaftar dalam sistem</p>
                </div>
            </div>

            <div class="profile-grid">

                <div class="profile-item">
                    <small>Nama Pasien</small>
                    <strong>{{ $pasien->nama_pasien ?? '-' }}</strong>
                </div>

                <div class="profile-item">
                    <small>Nomor Rekam Medis</small>
                    <strong>{{ $pasien->no_rm ?? '-' }}</strong>
                </div>

                <div class="profile-item">
                    <small>Jenis Kelamin</small>
                    <strong>{{ $pasien->jenis_kelamin ?? '-' }}</strong>
                </div>

                <div class="profile-item">
                    <small>Tanggal Lahir</small>
                    <strong>
                        {{ $pasien->tanggal_lahir
                            ? \Illuminate\Support\Carbon::parse($pasien->tanggal_lahir)->format('d-m-Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="profile-item">
                    <small>Nomor HP</small>
                    <strong>{{ $pasien->no_hp ?? '-' }}</strong>
                </div>

                <div class="profile-item">
                    <small>Alamat</small>
                    <strong>{{ $pasien->alamat ?? '-' }}</strong>
                </div>

            </div>
        </section>

        <!-- SUMMARY -->
        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon purple">▤</div>
                <div>
                    <small>Total Pemeriksaan</small>
                    <h3>{{ $pemeriksaan->count() }}</h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon blue">◷</div>
                <div>
                    <small>Pemeriksaan Terakhir</small>
                    <h3 style="font-size:16px;">
                        {{ $pemeriksaan->count() > 0
                            ? \Illuminate\Support\Carbon::parse($pemeriksaan->first()->tanggal_periksa)->format('d-m-Y')
                            : '-' }}
                    </h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon cyan">♡</div>
                <div>
                    <small>Monitoring</small>
                    <h3 style="font-size:16px;">Kesehatan</h3>
                </div>
            </div>

        </section>

        <!-- REFERENCE -->
        <section class="reference-card">

            <div class="reference-heading">
                <div class="reference-icon">ⓘ</div>
                <div>
                    <h3>Informasi Batas Referensi</h3>
                    <p>Patokan yang digunakan dalam indikator aplikasi</p>
                </div>
            </div>

            <div class="reference-grid">

                <div class="reference-item">
                    <h4>Gula Darah</h4>
                    <p>
                        <strong>Puasa:</strong> Normal di bawah 120 mg/dL.
                        <br>
                        <strong>Sewaktu:</strong> Normal di bawah 200 mg/dL.
                    </p>
                </div>

                <div class="reference-item">
                    <h4>Asam Urat</h4>
                    <p>
                        <strong>Laki-laki:</strong> Normal di bawah 7 mg/dL.
                        <br>
                        <strong>Perempuan:</strong> Normal di bawah 6 mg/dL.
                    </p>
                </div>

                <div class="reference-item">
                    <h4>Kolesterol</h4>
                    <p>
                        <strong>Normal:</strong> Di bawah 200 mg/dL.
                        <br>
                        <strong>Tinggi:</strong> Di atas 200 mg/dL.
                    </p>
                </div>

            </div>
        </section>

        <!-- HISTORY -->
        <section class="section-card">

            <div class="section-heading">
                <div class="eyebrow">HEALTH RECORD</div>
                <h3>Riwayat Pemeriksaan</h3>
                <p>Ringkasan hasil pemeriksaan kesehatan yang telah tercatat.</p>
            </div>

            @if($pemeriksaan->count() > 0)

                <div class="history-wrap">

                    <table class="history-table">

                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Gula Darah</th>
                                <th>Asam Urat</th>
                                <th>Kolesterol</th>
                                <th>Catatan</th>
                                <th>Permintaan Koreksi</th>
                                <th>Status Permintaan</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach($pemeriksaan as $data)

                            @php
                                $jenisKelamin = strtolower($pasien->jenis_kelamin ?? '');

                                $wanita = str_contains($jenisKelamin, 'perempuan')
                                    || str_contains($jenisKelamin, 'wanita');

                                $batasAsamUrat = $wanita ? 6 : 7;

                                $jenisGula = strtolower($data->jenis_gula_darah ?? '');

                                $gulaBatas = $jenisGula === 'puasa'
                                    ? 120 : 200;

                                $gulaStatus = $data->gula_darah >= $gulaBatas;
                                $asamStatus = $data->asam_urat >= $batasAsamUrat;
                                $kolStatus = $data->kolesterol >= 200;
                            @endphp

                            <tr>

                                <!-- TANGGAL -->
                                <td class="date-cell">
                                    <strong>
                                        {{ \Illuminate\Support\Carbon::parse($data->tanggal_periksa)->format('d-m-Y') }}
                                    </strong>
                                </td>

                                <!-- GULA -->
                                <td>
                                    <span class="result-value">
                                        {{ $data->gula_darah }} mg/dL
                                    </span>

                                    <span class="result-unit">
                                        {{ ucfirst($data->jenis_gula_darah ?? '-') }}
                                    </span>

                                    <span class="result-badge {{ $gulaStatus ? 'badge-high' : 'badge-normal' }}">
                                        {{ $gulaStatus ? 'Tinggi' : 'Normal' }}
                                    </span>
                                </td>

                                <!-- ASAM URAT -->
                                <td>
                                    <span class="result-value">
                                        {{ $data->asam_urat }} mg/dL
                                    </span>

                                    <span class="result-badge {{ $asamStatus ? 'badge-high' : 'badge-normal' }}">
                                        {{ $asamStatus ? 'Tinggi' : 'Normal' }}
                                    </span>
                                </td>

                                <!-- KOLESTEROL -->
                                <td>
                                    <span class="result-value">
                                        {{ $data->kolesterol }} mg/dL
                                    </span>

                                    <span class="result-badge {{ $kolStatus ? 'badge-high' : 'badge-normal' }}">
                                        {{ $kolStatus ? 'Tinggi' : 'Normal' }}
                                    </span>
                                </td>

                                <!-- CATATAN -->
                                <td class="note-cell">
                                    {{ $data->catatan ?: 'Tidak ada catatan' }}
                                </td>

                                <!-- FORM KOREKSI -->
                                <td>
                                    <div class="correction-box">

                                        <form action="{{ route('correction.request.store') }}" method="POST">
                                            @csrf

                                            <input type="hidden"
                                                   name="examination_id"
                                                   value="{{ $data->id }}">

                                            <textarea
                                                name="pesan"
                                                minlength="10"
                                                maxlength="1000"
                                                required
                                                placeholder="Jelaskan data yang ingin dikoreksi..."></textarea>

                                            <button type="submit" class="correction-btn">
                                                Kirim Permintaan
                                            </button>

                                            <div class="correction-help">
                                                Gunakan fitur ini jika terdapat data pemeriksaan yang ingin diperiksa kembali.
                                            </div>

                                        </form>

                                    </div>
                                </td>

                                <!-- RIWAYAT STATUS KOREKSI -->
                                <td>

                                    @forelse($data->correctionRequests->sortByDesc('created_at') as $permintaan)

                                        <div class="request-history-item">

                                            <div class="request-date">
                                                {{ $permintaan->created_at->format('d-m-Y H:i') }}
                                            </div>

                                            @php
                                                $statusClass = match($permintaan->status) {
                                                    'pending' => 'badge-pending',
                                                    'diproses' => 'badge-diproses',
                                                    'selesai' => 'badge-selesai',
                                                    'ditolak' => 'badge-ditolak',
                                                    default => 'badge-pending',
                                                };

                                                $statusLabel = match($permintaan->status) {
                                                    'pending' => 'Menunggu',
                                                    'diproses' => 'Diproses',
                                                    'selesai' => 'Selesai',
                                                    'ditolak' => 'Ditolak',
                                                    default => ucfirst($permintaan->status),
                                                };
                                            @endphp

                                            <span class="result-badge {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>

                                            <div class="request-message">
                                                <strong>Pesan Anda:</strong><br>
                                                {{ $permintaan->pesan }}
                                            </div>

                                            @if($permintaan->catatan_admin)

                                                <div class="admin-note">
                                                    <strong>Catatan Admin:</strong><br>
                                                    {{ $permintaan->catatan_admin }}
                                                </div>

                                            @endif

                                        </div>

                                    @empty

                                        <span style="color:#9aa3ba;font-size:11px;">
                                            Belum ada permintaan.
                                        </span>

                                    @endforelse

                                </td>

                            </tr>

                        @endforeach

                        </tbody>
                    </table>

                </div>

            @else

                <div class="empty-state">
                    <div class="empty-icon">♡</div>
                    <h4>Belum Ada Riwayat Pemeriksaan</h4>
                    <p>Data pemeriksaan Anda akan muncul di sini setelah dicatat.</p>
                </div>

            @endif

        </section>

        <!-- INFORMATION -->
        <div class="info-banner">
            <div class="info-icon">ⓘ</div>
            <p>
                Hasil dan status Normal atau Tinggi pada portal ini menggunakan batas referensi aplikasi untuk monitoring.
                Informasi ini bukan diagnosis medis. Jika memiliki keluhan, silakan konsultasikan dengan tenaga kesehatan.
            </p>
        </div>

        <!-- FOOTER -->
        <footer class="portal-footer">
            <strong>KEMANG HEALTH</strong> &nbsp;·&nbsp; Portal Monitoring Kesehatan Pasien
            <br>
            © {{ date('Y') }} KEMANG HEALTH
        </footer>

    </main>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('kh_theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            let activeTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');
            applyPortalTheme(activeTheme);

            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (!localStorage.getItem('kh_theme')) {
                    applyPortalTheme(e.matches ? 'dark' : 'light');
                }
            });
        })();

        function applyPortalTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            const icon = document.getElementById('portalThemeIcon');
            if (icon) {
                icon.textContent = (theme === 'dark') ? '☀️' : '🌙';
            }
        }

        function togglePortalTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const newTheme = (currentTheme === 'dark') ? 'light' : 'dark';
            localStorage.setItem('kh_theme', newTheme);
            applyPortalTheme(newTheme);
        }
    </script>

</body>
</html>