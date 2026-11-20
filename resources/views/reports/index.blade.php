@extends('layouts.app')

@section('content')

<div class="report-page">

    <div class="report-header">
        <div>
            <h2>Laporan Pemeriksaan</h2>
            <p>Rekapitulasi data pemeriksaan pasien KEMANG HEALTH.</p>
        </div>
    </div>

    <div class="report-card">

        <form action="{{ route('reports.index') }}" method="GET" class="report-filter">

            <div class="filter-item">
                <label>Nama Pasien</label>
                <input type="text"
                       name="nama_pasien"
                       value="{{ $namaPasien ?? request('nama_pasien') }}"
                       placeholder="Cari nama pasien...">
            </div>

            <div class="filter-item">
                <label>Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       value="{{ $tanggalMulai ?? request('tanggal_mulai') }}">
            </div>

            <div class="filter-item">
                <label>Tanggal Selesai</label>
                <input type="date"
                       name="tanggal_selesai"
                       value="{{ $tanggalSelesai ?? request('tanggal_selesai') }}">
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    Cari Data
                </button>

                <a href="{{ route('reports.index') }}" class="btn-reset">
                    Reset
                </a>
            </div>

        </form>

        <div class="report-download">
            <a href="{{ route('reports.pdf', request()->query()) }}"
               class="btn-pdf">
                Download PDF
            </a>

            <a href="{{ route('reports.excel', request()->query()) }}"
               class="btn-excel">
                Download Excel
            </a>
        </div>

        <div class="report-summary">
            <div class="summary-box">
                <span>Total Data Pemeriksaan</span>
                <h3>{{ $totalLaporan }}</h3>
            </div>
        </div>

        <div class="report-table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal</th>
                        <th>Jenis Gula</th>
                        <th>Gula Darah</th>
                        <th>Asam Urat</th>
                        <th>Kolesterol</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($laporan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->patient->nama_pasien ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ ucfirst($item->jenis_gula_darah) }}
                            </td>

                            <td>{{ $item->gula_darah }}</td>

                            <td>{{ $item->asam_urat }}</td>

                            <td>{{ $item->kolesterol }}</td>

                            <td>{{ $item->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-data">
                                Data pemeriksaan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
.report-page {
    padding: 10px 0;
}

.report-header {
    margin-bottom: 20px;
}

.report-header h2 {
    color: #173b60;
    margin-bottom: 5px;
}

.report-header p {
    color: #718096;
}

.report-card {
    background: #ffffff;
    padding: 22px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(30, 64, 100, 0.06);
}

.report-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: end;
    margin-bottom: 20px;
}

.filter-item {
    flex: 1;
    min-width: 180px;
}

.filter-item label {
    display: block;
    margin-bottom: 7px;
    color: #354b60;
    font-size: 13px;
    font-weight: 600;
}

.filter-item input {
    width: 100%;
    padding: 10px;
    border: 1px solid #dce5ed;
    border-radius: 8px;
    box-sizing: border-box;
}

.filter-actions {
    display: flex;
    gap: 8px;
}

.btn-filter,
.btn-reset,
.btn-pdf,
.btn-excel {
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    cursor: pointer;
    font-size: 13px;
}

.btn-filter {
    background: #218db5;
    color: white;
}

.btn-reset {
    background: #edf2f7;
    color: #34495e;
}

.report-download {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.btn-pdf {
    background: #e45858;
    color: white;
}

.btn-excel {
    background: #26966b;
    color: white;
}

.report-summary {
    margin-bottom: 20px;
}

.summary-box {
    background: #eff8fc;
    padding: 16px;
    border-radius: 10px;
    width: fit-content;
    min-width: 180px;
}

.summary-box span {
    color: #63788b;
    font-size: 13px;
}

.summary-box h3 {
    color: #173b60;
    font-size: 24px;
    margin: 8px 0 0;
}

.report-table-wrapper {
    overflow-x: auto;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.report-table th {
    background: #173b60;
    color: white;
    padding: 12px;
    font-size: 13px;
    text-align: left;
}

.report-table td {
    padding: 12px;
    border-bottom: 1px solid #e6edf3;
    font-size: 13px;
    color: #354b60;
}

.report-table tbody tr:hover {
    background: #f5faff;
}

.empty-data {
    text-align: center;
    padding: 25px !important;
    color: #718096 !important;
}

@media (max-width: 768px) {
    .report-card {
        padding: 15px;
    }

    .filter-actions {
        width: 100%;
    }

    .report-download {
        flex-wrap: wrap;
    }
}
</style>

@endsection