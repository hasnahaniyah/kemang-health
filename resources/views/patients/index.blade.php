@extends('layouts.app')

@section('title', 'Data Pasien - KEMANG HEALTH')

@section('content')

<div class="patient-page">

    <!-- HEADER -->
    <div class="patient-heading">
        <div>
            <h1>Data Pasien</h1>
            <p>Kelola informasi dan data pasien KEMANG HEALTH.</p>
        </div>

        <a href="{{ route('patients.create') }}" class="add-button">
            <span>+</span> Tambah Pasien
        </a>
    </div>

    <!-- PESAN SUKSES -->
    @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- RINGKASAN -->
    <div class="patient-summary">
        <div class="summary-icon">♙</div>
        <div>
            <span>Total Pasien Terdaftar</span>
            <h2>{{ $totalPasien }}</h2>
            <small>Data pasien dalam sistem</small>
        </div>
    </div>

    <!-- DAFTAR PASIEN -->
    <div class="patient-card">

        <div class="patient-card-heading">
            <div>
                <h3>Daftar Pasien</h3>
                <p>Informasi seluruh pasien yang terdaftar.</p>
            </div>
        </div>

        <form action="{{ route('patients.index') }}" method="GET" class="search-box">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama pasien, No. RM, atau No. HP..."
            >
            <button type="submit">Cari</button>
            @if(request('search'))
                <a href="{{ route('patients.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrapper">

            <table class="patient-table" id="patientTable">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pasien as $patient)

                        <tr class="patient-row">
                            <td>{{ ($pasien->firstItem() ?? 1) + $loop->index }}</td>

                            <td>{{ $patient->no_rm }}</td>
                            <td class="patient-name">{{ $patient->nama_pasien }}</td>
                            <td>{{ $patient->jenis_kelamin }}</td>

                            <td>{{ $patient->no_hp }}</td>

                            <td class="address-cell">
                                {{ $patient->alamat }}
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('patients.show', $patient->id) }}"
                                        class="edit-button"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('patients.edit', $patient->id) }}"
                                        class="edit-button"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('patients.destroy', $patient->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="delete-button"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-data">
                                Belum ada data pasien.
                            </td>
                        </tr>

                    @endforelse

                    <tr id="noSearchResult" style="display:none;">
                        <td colspan="7" class="empty-data">
                            Pasien tidak ditemukan.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="table-footer">
            <span id="patientCount">
                Menampilkan {{ $pasien->firstItem() ?? 0 }}-{{ $pasien->lastItem() ?? 0 }} dari {{ $pasien->total() }} data pasien.
            </span>
            {{ $pasien->links('vendor.pagination.kemang') }}
        </div>

    </div>

</div>

<style>

    .patient-page {
        width: 100%;
    }

    /* HEADER */

    .patient-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .patient-heading h1 {
        color: #183653;
        font-size: 25px;
        margin: 0 0 7px;
    }

    .patient-heading p {
        color: #8796a8;
        font-size: 13px;
        margin: 0;
    }

    .add-button {
        background: #168eaa;
        color: white;
        padding: 12px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
        white-space: nowrap;
    }

    .add-button:hover {
        background: #11748d;
        transform: translateY(-1px);
    }

    .add-button span {
        font-size: 18px;
    }

    /* ALERT */

    .success-message {
        background: #e6f7ee;
        color: #238653;
        padding: 14px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 13px;
        border: 1px solid #c9ebd9;
    }

    /* SUMMARY */

    .patient-summary {
        background: white;
        border: 1px solid #e9f0f6;
        border-radius: 12px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
        max-width: 350px;
        box-shadow: 0 3px 10px rgba(30,65,100,.03);
    }

    .summary-icon {
        background: #e5f3ff;
        color: #3978d8;
        width: 50px;
        height: 50px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .patient-summary span {
        color: #8293a6;
        font-size: 12px;
    }

    .patient-summary h2 {
        color: #183653;
        font-size: 26px;
        margin: 5px 0;
    }

    .patient-summary small {
        color: #9aa8b7;
        font-size: 11px;
    }

    /* CARD */

    .patient-card {
        background: white;
        border: 1px solid #e9f0f6;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 10px rgba(30,65,100,.03);
    }

    .patient-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .patient-card-heading h3 {
        color: #183653;
        font-size: 17px;
        margin: 0 0 6px;
    }

    .patient-card-heading p {
        color: #8796a8;
        font-size: 12px;
        margin: 0;
    }

    /* SEARCH */

    .search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
    }

    .search-box input {
        width: 100%;
        max-width: 380px;
        padding: 11px 14px;
        border: 1px solid #dce6ef;
        border-radius: 8px;
        outline: none;
        font-size: 13px;
        color: #334155;
        background: #fff;
    }

    .search-box input:focus {
        border-color: #168eaa;
        box-shadow: 0 0 0 3px rgba(22,142,170,.08);
    }

    .search-box button,
    .search-box a {
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 13px;
        border: 1px solid #dce6ef;
        border-radius: 8px;
        background: #fff;
        color: #52677d;
        font-size: 12px;
        text-decoration: none;
        cursor: pointer;
    }

    .search-box button {
        border-color: #168eaa;
        background: #168eaa;
        color: #fff;
    }

    /* TABLE */

    .table-wrapper {
        overflow-x: auto;
        width: 100%;
    }

    .patient-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .patient-table th {
        background: #f4f8fc;
        color: #70849a;
        font-size: 12px;
        font-weight: 600;
    }

    .patient-table td {
        color: #52677d;
        font-size: 12px;
        font-weight: 400;
    }

    .patient-table .patient-name {
        color: #183653;
        font-weight: 700;
    }

    .patient-table th,
    .patient-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf1f5;
        text-align: left;
        vertical-align: middle;
    }

    .patient-table tbody tr:hover {
        background: #f8fbfe;
    }

    .address-cell {
        max-width: 200px;
        line-height: 1.5;
    }

    /* BUTTON */

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .edit-button,
    .delete-button {
        display: inline-block;
        border: none;
        padding: 8px 11px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .edit-button {
        background: #e7f0ff;
        color: #2563eb;
    }

    .delete-button {
        background: #ffeded;
        color: #dc2626;
    }

    .edit-button:hover {
        background: #d5e5ff;
    }

    .delete-button:hover {
        background: #ffdddd;
    }

    /* EMPTY */

    .empty-data {
        text-align: center !important;
        padding: 30px !important;
        color: #94a3b8 !important;
    }

    /* FOOTER TABLE */

    .table-footer {
        padding-top: 17px;
        color: #94a3b8;
        font-size: 11px;
    }

    /* RESPONSIVE */

    @media(max-width: 750px) {

        .patient-heading,
        .patient-card-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .search-box {
            width: 100%;
            flex-wrap: wrap;
        }

        .search-box input {
            max-width: none;
        }

        .add-button {
            width: 100%;
            justify-content: center;
        }

        .patient-card {
            padding: 16px;
        }

    }

</style>

@endsection