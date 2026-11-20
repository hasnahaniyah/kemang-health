@extends('layouts.app')

@section('title', 'Dashboard - KEMANG HEALTH')

@section('content')

@php
    $asamUratNormal = $totalPemeriksaan - $asamUratTinggi;
    $gulaNormal = $totalPemeriksaan - $gulaTinggi;

    $totalNormalIndikator = $kolesterolNormal + $asamUratNormal + $gulaNormal;
    $totalTinggiIndikator = $kolesterolTinggi + $asamUratTinggi + $gulaTinggi;
    $totalIndikator = $totalNormalIndikator + $totalTinggiIndikator;

    $persenNormalKeseluruhan = $totalIndikator > 0
        ? ($totalNormalIndikator / $totalIndikator) * 100 : 0;

    $persenTinggiKeseluruhan = $totalIndikator > 0
        ? ($totalTinggiIndikator / $totalIndikator) * 100 : 0;
@endphp

<div class="kh-dashboard">

    {{-- HEADER --}}
    <div class="kh-welcome">
        <div>
            <span class="kh-label">HEALTH MANAGEMENT</span>
            <h1>Dashboard</h1>
            <p>Ringkasan data dan hasil monitoring kesehatan pasien.</p>
        </div>

        <div class="kh-date-box">
            <div class="kh-date-icon">⌑</div>
            <div>
                <small>Tanggal hari ini</small>
                <strong>{{ now()->translatedFormat('d F Y') }}</strong>
            </div>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="kh-stat-grid">

        <div class="kh-stat-card kh-stat-patient">
            <div class="kh-stat-top">
                <span class="kh-stat-icon">♙</span>
                <span class="kh-stat-caption">Data Pasien</span>
            </div>
            <p>Total Pasien</p>
            <h2>{{ $totalPasien }}</h2>
            <small>Pasien terdaftar</small>
        </div>

        <div class="kh-stat-card kh-stat-exam">
            <div class="kh-stat-top">
                <span class="kh-stat-icon">▤</span>
                <span class="kh-stat-caption">Monitoring</span>
            </div>
            <p>Total Pemeriksaan</p>
            <h2>{{ $totalPemeriksaan }}</h2>
            <small>Data pemeriksaan tersimpan</small>
        </div>

        <div class="kh-stat-card kh-stat-cholesterol">
            <div class="kh-stat-top">
                <span class="kh-stat-icon">♡</span>
                <span class="kh-stat-caption">Perhatian</span>
            </div>
            <p>Kolesterol Tinggi</p>
            <h2>{{ $kolesterolTinggi }}</h2>
            <small>Indikator sama dengan atau di atas batas aplikasi</small>
        </div>

        <div class="kh-stat-card kh-stat-uric">
            <div class="kh-stat-top">
                <span class="kh-stat-icon">◉</span>
                <span class="kh-stat-caption">Perhatian</span>
            </div>
            <p>Asam Urat Tinggi</p>
            <h2>{{ $asamUratTinggi }}</h2>
            <small>Indikator sama dengan atau di atas batas aplikasi</small>
        </div>

        <div class="kh-stat-card kh-stat-glucose">
            <div class="kh-stat-top">
                <span class="kh-stat-icon">⌁</span>
                <span class="kh-stat-caption">Perhatian</span>
            </div>
            <p>Gula Darah Tinggi</p>
            <h2>{{ $gulaTinggi }}</h2>
            <small>Indikator sama dengan atau di atas batas aplikasi</small>
        </div>

    </div>

    {{-- ANALYTICS --}}
    <div class="kh-analytics-section">

        <div class="kh-section-heading">
            <div>
                <span class="kh-label">HEALTH ANALYTICS</span>
                <h3>Analisis Hasil Pemeriksaan</h3>
                <p>Visualisasi ringkasan hasil pemeriksaan yang tercatat dalam sistem.</p>
            </div>
        </div>

        <div class="kh-analytics-grid">

            {{-- BAR CHART --}}
            <div class="kh-analytics-card kh-bar-card">
                <div class="kh-card-heading">
                    <div>
                        <h4>Perbandingan Hasil</h4>
                        <p>Jumlah indikator normal dan tinggi</p>
                    </div>
                    <span class="kh-chart-badge">Statistik</span>
                </div>

                <div class="kh-chart-container kh-bar-container">
                    <canvas id="healthBarChart"></canvas>
                </div>

                <div class="kh-chart-footnote">
                    <span class="kh-legend-item">
                        <i class="kh-legend-dot kh-dot-normal"></i>
                        Normal
                    </span>
                    <span class="kh-legend-item">
                        <i class="kh-legend-dot kh-dot-high"></i>
                        Tinggi
                    </span>
                </div>
            </div>

            {{-- DOUGHNUT CHART --}}
            <div class="kh-analytics-card kh-donut-card">
                <div class="kh-card-heading">
                    <div>
                        <h4>Distribusi Indikator</h4>
                        <p>Ringkasan seluruh hasil pengukuran</p>
                    </div>
                    <span class="kh-chart-badge">Overview</span>
                </div>

                <div class="kh-donut-wrap">
                    <div class="kh-chart-container kh-donut-container">
                        <canvas id="healthDonutChart"></canvas>
                    </div>

                    <div class="kh-donut-center">
                        <span>Total indikator</span>
                        <strong>{{ $totalIndikator }}</strong>
                        <small>Data tercatat</small>
                    </div>
                </div>

                <div class="kh-donut-details">

                    <div class="kh-donut-detail">
                        <div class="kh-donut-detail-top">
                            <span>
                                <i class="kh-legend-dot kh-dot-normal"></i>
                                Normal
                            </span>
                            <strong>{{ $totalNormalIndikator }}</strong>
                        </div>

                        <div class="kh-mini-progress">
                            <div class="kh-mini-normal"
                                 style="width:{{ $persenNormalKeseluruhan }}%">
                            </div>
                        </div>

                        <small>{{ number_format($persenNormalKeseluruhan, 1) }}%</small>
                    </div>

                    <div class="kh-donut-detail">
                        <div class="kh-donut-detail-top">
                            <span>
                                <i class="kh-legend-dot kh-dot-high"></i>
                                Tinggi
                            </span>
                            <strong>{{ $totalTinggiIndikator }}</strong>
                        </div>

                        <div class="kh-mini-progress">
                            <div class="kh-mini-high"
                                 style="width:{{ $persenTinggiKeseluruhan }}%">
                            </div>
                        </div>

                        <small>{{ number_format($persenTinggiKeseluruhan, 1) }}%</small>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- RECENT EXAMINATIONS --}}
    <div class="kh-recent-section">

        <div class="kh-section-heading kh-recent-heading">
            <div>
                <span class="kh-label">RECENT ACTIVITY</span>
                <h3>Pemeriksaan Terbaru</h3>
                <p>Data pemeriksaan pasien yang terakhir ditambahkan.</p>
            </div>

            <a href="{{ route('examinations.index') }}" class="kh-see-all">
                Lihat semua <span>→</span>
            </a>
        </div>

        <div class="kh-table-container">
            <table class="kh-table">
                <thead>
                    <tr>
                        <th>Pasien</th>
                        <th>Tanggal</th>
                        <th>Gula Darah</th>
                        <th>Asam Urat</th>
                        <th>Kolesterol</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pemeriksaan->take(5) as $item)
                        <tr>
                            <td>
                                <div class="kh-patient-info">
                                    <div class="kh-avatar">
                                        {{ strtoupper(substr($item->patient->nama_pasien ?? 'P', 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $item->patient->nama_pasien ?? '-' }}</strong>
                                        <small>Data pemeriksaan</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ \Illuminate\Support\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}
                            </td>

                            <td>{{ $item->gula_darah }} <small>mg/dL</small></td>
                            <td>{{ $item->asam_urat }} <small>mg/dL</small></td>
                            <td>{{ $item->kolesterol }} <small>mg/dL</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="kh-empty">
                                Belum ada data pemeriksaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- DISCLAIMER --}}
    <div class="kh-disclaimer">
        <div class="kh-disclaimer-icon">ⓘ</div>
        <p>
            Data indikator normal dan tinggi menggunakan batas referensi aplikasi
            untuk monitoring. Hasil ini bukan diagnosis medis.
        </p>
    </div>

</div>

<style>
    .kh-dashboard {
        --kh-ink: #252b48;
        --kh-muted: #8992ab;
        --kh-purple: #7064d8;
        --kh-purple-light: #ecebff;
        --kh-blue: #819cf4;
        --kh-blue-light: #e9efff;
        --kh-pink: #c58acb;
        --kh-border: #ececf6;

        display:flex;
        flex-direction:column;
        gap:26px;
        color:var(--kh-ink);
    }

    .kh-dashboard * {
        box-sizing:border-box;
    }

    /* HEADER */

    .kh-welcome {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:20px;
        flex-wrap:wrap;
    }

    .kh-label {
        display:block;
        font-size:10px;
        letter-spacing:1.8px;
        font-weight:800;
        color:#9186d8;
        margin-bottom:9px;
    }

    .kh-welcome h1 {
        font-size:29px;
        font-weight:750;
        letter-spacing:-.7px;
        color:var(--kh-ink);
        margin:0 0 8px;
    }

    .kh-welcome p,
    .kh-section-heading p {
        color:var(--kh-muted);
        font-size:13px;
        line-height:1.7;
        margin:0;
    }

    .kh-date-box {
        display:flex;
        align-items:center;
        gap:12px;
        background:#fff;
        padding:13px 17px;
        border:1px solid var(--kh-border);
        border-radius:16px;
        box-shadow:0 5px 18px rgba(68,65,140,.035);
    }

    .kh-date-icon {
        display:flex;
        align-items:center;
        justify-content:center;
        width:43px;
        height:43px;
        border-radius:13px;
        color:#7467d9;
        background:#f0edff;
        font-size:22px;
    }

    .kh-date-box small {
        display:block;
        color:#969bb0;
        font-size:10px;
        margin-bottom:5px;
    }

    .kh-date-box strong {
        color:var(--kh-ink);
        font-size:12px;
    }

    /* STAT CARDS */

    .kh-stat-grid {
        display:grid;
        grid-template-columns:repeat(5,minmax(0,1fr));
        gap:16px;
    }

    .kh-stat-card {
        background:white;
        border:1px solid var(--kh-border);
        border-radius:18px;
        padding:20px;
        min-width:0;
        position:relative;
        overflow:hidden;
        box-shadow:0 6px 22px rgba(68,65,140,.035);
        transition:transform .2s,box-shadow .2s;
    }

    .kh-stat-card:hover {
        transform:translateY(-3px);
        box-shadow:0 10px 25px rgba(68,65,140,.08);
    }

    .kh-stat-card::after {
        content:"";
        position:absolute;
        width:100px;
        height:100px;
        border-radius:50%;
        right:-42px;
        bottom:-48px;
        background:var(--card-glow);
        opacity:.45;
    }

    .kh-stat-patient {--card-glow:#c7c5ff;}
    .kh-stat-exam {--card-glow:#b9d8ff;}
    .kh-stat-cholesterol {--card-glow:#e6c6fa;}
    .kh-stat-uric {--card-glow:#d7c9ff;}
    .kh-stat-glucose {--card-glow:#c5d3ff;}

    .kh-stat-top {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        margin-bottom:19px;
    }

    .kh-stat-icon {
        display:flex;
        align-items:center;
        justify-content:center;
        width:43px;
        height:43px;
        border-radius:14px;
        background:var(--card-glow);
        color:#675cbd;
        font-size:20px;
    }

    .kh-stat-caption {
        font-size:9px;
        font-weight:700;
        color:#938baa;
        background:#f7f6fc;
        padding:6px 9px;
        border-radius:20px;
    }

    .kh-stat-card p {
        font-size:12px;
        color:#8992aa;
        margin:0 0 8px;
    }

    .kh-stat-card h2 {
        font-size:30px;
        line-height:1;
        font-weight:750;
        color:var(--kh-ink);
        margin:0 0 11px;
    }

    .kh-stat-card > small {
        display:block;
        color:#a2a7b9;
        font-size:10px;
        line-height:1.6;
    }

    /* SECTION */

    .kh-section-heading {
        margin-bottom:20px;
    }

    .kh-section-heading h3 {
        font-size:19px;
        font-weight:750;
        letter-spacing:-.4px;
        color:var(--kh-ink);
        margin:0 0 7px;
    }

    /* ANALYTICS */

    .kh-analytics-grid {
        display:grid;
        grid-template-columns:minmax(0,1.65fr) minmax(0,1fr);
        gap:20px;
    }

    .kh-analytics-card {
        background:#fff;
        border:1px solid var(--kh-border);
        border-radius:20px;
        padding:23px;
        box-shadow:0 6px 22px rgba(68,65,140,.035);
        min-width:0;
    }

    .kh-card-heading {
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:15px;
        margin-bottom:22px;
    }

    .kh-card-heading h4 {
        font-size:14px;
        font-weight:750;
        color:var(--kh-ink);
        margin:0 0 6px;
    }

    .kh-card-heading p {
        font-size:11px;
        color:var(--kh-muted);
        margin:0;
        line-height:1.6;
    }

    .kh-chart-badge {
        font-size:9px;
        font-weight:700;
        color:#766bd0;
        background:#f1efff;
        padding:7px 10px;
        border-radius:20px;
        white-space:nowrap;
    }

    .kh-chart-container {
        position:relative;
        width:100%;
    }

    .kh-bar-container {
        height:290px;
    }

    .kh-chart-footnote {
        display:flex;
        gap:20px;
        align-items:center;
        margin-top:17px;
    }

    .kh-legend-item {
        display:flex;
        align-items:center;
        gap:8px;
        color:#818aa2;
        font-size:11px;
    }

    .kh-legend-dot {
        display:inline-block;
        width:9px;
        height:9px;
        border-radius:50%;
        flex-shrink:0;
    }

    .kh-dot-normal {
        background:#7770df;
    }

    .kh-dot-high {
        background:#c48acb;
    }

    /* DONUT */

    .kh-donut-wrap {
        position:relative;
        width:100%;
        max-width:260px;
        margin:0 auto 22px;
    }

    .kh-donut-container {
        height:220px;
    }

    .kh-donut-center {
        position:absolute;
        top:50%;
        left:50%;
        transform:translate(-50%,-50%);
        pointer-events:none;
        text-align:center;
        display:flex;
        flex-direction:column;
        align-items:center;
        gap:4px;
    }

    .kh-donut-center span {
        color:#969bb0;
        font-size:10px;
    }

    .kh-donut-center strong {
        color:var(--kh-ink);
        font-size:27px;
        font-weight:800;
    }

    .kh-donut-center small {
        color:#a2a7b9;
        font-size:9px;
    }

    .kh-donut-details {
        display:flex;
        flex-direction:column;
        gap:17px;
    }

    .kh-donut-detail {
        position:relative;
    }

    .kh-donut-detail-top {
        display:flex;
        align-items:center;
        justify-content:space-between;
        margin-bottom:9px;
    }

    .kh-donut-detail-top span {
        display:flex;
        align-items:center;
        gap:8px;
        font-size:11px;
        color:#828aa2;
    }

    .kh-donut-detail-top strong {
        font-size:13px;
        color:var(--kh-ink);
    }

    .kh-mini-progress {
        height:7px;
        border-radius:20px;
        overflow:hidden;
        background:#f0eff7;
    }

    .kh-mini-progress div {
        height:100%;
        border-radius:20px;
    }

    .kh-mini-normal {
        background:linear-gradient(90deg,#7167d7,#9a91ec);
    }

    .kh-mini-high {
        background:linear-gradient(90deg,#bd82c8,#d6a0d8);
    }

    .kh-donut-detail > small {
        display:block;
        text-align:right;
        margin-top:6px;
        color:#a0a5b7;
        font-size:10px;
    }

    /* RECENT */

    .kh-recent-section {
        background:white;
        border:1px solid var(--kh-border);
        border-radius:20px;
        padding:23px;
        box-shadow:0 6px 22px rgba(68,65,140,.035);
    }

    .kh-recent-heading {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:15px;
    }

    .kh-see-all {
        display:inline-flex;
        align-items:center;
        gap:8px;
        color:#7568d5;
        text-decoration:none;
        font-size:11px;
        font-weight:700;
        background:#f2f0ff;
        padding:10px 14px;
        border-radius:12px;
        white-space:nowrap;
        transition:.2s;
    }

    .kh-see-all:hover {
        background:#e6e2ff;
    }

    .kh-table-container {
        width:100%;
        overflow-x:auto;
    }

    .kh-table {
        width:100%;
        min-width:700px;
        border-collapse:collapse;
    }

    .kh-table thead th {
        text-align:left;
        background:#f7f6fc;
        color:#8b92a8;
        font-size:10px;
        font-weight:700;
        padding:14px;
        white-space:nowrap;
    }

    .kh-table thead th:first-child {
        border-radius:10px 0 0 10px;
    }

    .kh-table thead th:last-child {
        border-radius:0 10px 10px 0;
    }

    .kh-table tbody td {
        padding:15px 14px;
        font-size:11px;
        color:#69748d;
        border-bottom:1px solid #f0f0f7;
        white-space:nowrap;
    }

    .kh-table tbody tr:last-child td {
        border-bottom:none;
    }

    .kh-table tbody tr:hover {
        background:#fcfbff;
    }

    .kh-table td small {
        color:#a0a6b8;
        font-size:10px;
    }

    .kh-patient-info {
        display:flex;
        align-items:center;
        gap:11px;
    }

    .kh-avatar {
        width:37px;
        height:37px;
        flex-shrink:0;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:12px;
        background:linear-gradient(135deg,#e9e6ff,#dfe9ff);
        color:#6d62c7;
        font-size:13px;
        font-weight:800;
    }

    .kh-patient-info strong {
        display:block;
        color:#39435e;
        font-size:11px;
        font-weight:700;
    }

    .kh-patient-info small {
        display:block;
        margin-top:4px;
        color:#a3a8b9;
        font-size:9px;
    }

    .kh-empty {
        text-align:center;
        padding:35px !important;
        color:#9ba3b5 !important;
    }

    /* DISCLAIMER */

    .kh-disclaimer {
        display:flex;
        align-items:flex-start;
        gap:12px;
        padding:15px 18px;
        border:1px solid #e9e6fa;
        border-radius:14px;
        background:#f8f7ff;
    }

    .kh-disclaimer-icon {
        display:flex;
        align-items:center;
        justify-content:center;
        width:27px;
        height:27px;
        border-radius:9px;
        flex-shrink:0;
        color:#7167d0;
        background:#eae7ff;
        font-size:14px;
    }

    .kh-disclaimer p {
        font-size:11px;
        color:#8585a6;
        line-height:1.7;
        margin:0;
    }

    /* RESPONSIVE */

    @media(max-width:1350px) {
        .kh-stat-grid {
            grid-template-columns:repeat(3,minmax(0,1fr));
        }
    }

    @media(max-width:1050px) {
        .kh-analytics-grid {
            grid-template-columns:1fr;
        }

        .kh-donut-card {
            display:grid;
            grid-template-columns:1fr 1fr;
            align-items:center;
            column-gap:25px;
        }

        .kh-donut-card .kh-card-heading {
            grid-column:1/-1;
        }

        .kh-donut-wrap {
            margin-bottom:0;
        }
    }

    @media(max-width:700px) {
        .kh-dashboard {
            gap:20px;
        }

        .kh-welcome h1 {
            font-size:24px;
        }

        .kh-stat-grid {
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:12px;
        }

        .kh-stat-card {
            padding:16px;
            border-radius:15px;
        }

        .kh-stat-card h2 {
            font-size:26px;
        }

        .kh-stat-caption {
            display:none;
        }

        .kh-analytics-card,
        .kh-recent-section {
            padding:17px;
            border-radius:17px;
        }

        .kh-bar-container {
            height:250px;
        }

        .kh-donut-card {
            display:block;
        }

        .kh-donut-wrap {
            margin:0 auto 22px;
        }

        .kh-recent-heading {
            align-items:flex-start;
            flex-direction:column;
        }

        .kh-date-box {
            width:100%;
        }
    }

    @media(max-width:420px) {
        .kh-stat-grid {
            grid-template-columns:1fr;
        }

        .kh-stat-card {
            padding:19px;
        }

        .kh-card-heading {
            flex-direction:column;
        }

        .kh-chart-badge {
            align-self:flex-start;
        }
    }
</style>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') return;

    const purple = '#7770df';
    const lavender = '#a49af0';
    const pink = '#c48acb';

    // BAR CHART
    const barCanvas = document.getElementById('healthBarChart');

    if (barCanvas) {
        new Chart(barCanvas, {
            type: 'bar',

            data: {
                labels: ['Kolesterol', 'Asam Urat', 'Gula Darah'],

                datasets: [
                    {
                        label: 'Normal',
                        data: [
                            {{ $kolesterolNormal }},
                            {{ $asamUratNormal }},
                            {{ $gulaNormal }}
                        ],
                        backgroundColor: purple,
                        borderRadius: 7,
                        barThickness: 22,
                        maxBarThickness: 30
                    },
                    {
                        label: 'Tinggi',
                        data: [
                            {{ $kolesterolTinggi }},
                            {{ $asamUratTinggi }},
                            {{ $gulaTinggi }}
                        ],
                        backgroundColor: pink,
                        borderRadius: 7,
                        barThickness: 22,
                        maxBarThickness: 30
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#282747',
                        padding: 12,
                        cornerRadius: 10,
                        titleFont: {
                            size: 12
                        },
                        bodyFont: {
                            size: 11
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#8b91a8',
                            font: {
                                size: 11
                            }
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: '#969bb0',
                            font: {
                                size: 10
                            }
                        },

                        grid: {
                            color: '#f0eff7',
                            drawBorder: false
                        },

                        border: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // DOUGHNUT CHART
    const donutCanvas = document.getElementById('healthDonutChart');

    if (donutCanvas) {
        new Chart(donutCanvas, {
            type: 'doughnut',

            data: {
                labels: ['Normal', 'Tinggi'],

                datasets: [{
                    data: [
                        {{ $totalNormalIndikator }},
                        {{ $totalTinggiIndikator }}
                    ],

                    backgroundColor: [purple, pink],
                    borderWidth: 0,
                    hoverOffset: 7,
                    spacing: 3
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#282747',
                        padding: 12,
                        cornerRadius: 10
                    }
                }
            }
        });
    }

});
</script>

@endsection