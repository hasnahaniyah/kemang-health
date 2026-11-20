@extends('layouts.app')

@section('title', 'Data Pemeriksaan - KEMANG HEALTH')

@section('content')

<div class="page-heading">
    <div>
        <h1>Data Pemeriksaan</h1>
        <p>Kelola hasil pemeriksaan kesehatan pasien.</p>
    </div>

    <a href="{{ route('examinations.create') }}" class="btn-add">
        + Tambah Pemeriksaan
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <div class="section-heading">
        <div>
            <h3>Daftar Pemeriksaan</h3>
            <p>Total {{ $pemeriksaan->total() }} data pemeriksaan tercatat.</p>
        </div>
    </div>

    <form action="{{ route('examinations.index') }}" method="GET" class="search-box">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama pasien, No. RM, atau tanggal pemeriksaan...">
        <button type="submit">Cari</button>
        @if(request('search'))
            <a href="{{ route('examinations.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrapper">
        <table class="health-table" id="tabelPemeriksaan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pasien</th>
                    <th>Tanggal</th>
                    <th>Jenis Gula Darah</th>
                    <th>Gula Darah</th>
                    <th>Asam Urat</th>
                    <th>Kolesterol</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pemeriksaan as $item)
                    <tr>
                        <td>{{ ($pemeriksaan->firstItem() ?? 1) + $loop->index }}</td>

                        <td class="patient-name">
                            {{ $item->patient->nama_pasien ?? '-' }}
                        </td>

                        <td>{{ $item->tanggal_periksa }}</td>

                        <td>
                            {{ ucfirst($item->jenis_gula_darah) }}
                        </td>

                        <td>{{ $item->gula_darah }} mg/dL</td>
                        <td>{{ $item->asam_urat }} mg/dL</td>
                        <td>{{ $item->kolesterol }} mg/dL</td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('examinations.show', $item->id) }}"
                                   class="btn-edit">
                                    Detail
                                </a>

                                <a href="{{ route('examinations.edit', $item->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('examinations.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data pemeriksaan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-data">
                            Belum ada data pemeriksaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:15px">
        {{ $pemeriksaan->links('vendor.pagination.kemang') }}
    </div>

</div>

@endsection

@push('styles')
<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h1 {
        font-size: 25px;
        color: #183653;
        margin-bottom: 7px;
    }

    .page-heading p,
    .section-heading p {
        color: #8796a8;
        font-size: 13px;
    }

    .btn-add {
        background: #168eaa;
        color: white;
        padding: 11px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
    }

    .content-card {
        background: white;
        border: 1px solid #e9f0f6;
        border-radius: 12px;
        padding: 22px;
    }

    .section-heading {
        margin-bottom: 20px;
    }

    .section-heading h3 {
        color: #183653;
        font-size: 17px;
        margin-bottom: 6px;
    }

    .search-box {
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
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .health-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .health-table th {
        background: #f4f8fc;
        color: #70849a;
        font-size: 12px;
        font-weight: 600;
    }

    .health-table td {
        color: #52677d;
        font-size: 12px;
    }

    .health-table .patient-name {
        color: #183653;
        font-weight: 700;
    }

    .health-table th,
    .health-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #edf1f5;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .btn-edit,
    .btn-delete {
        padding: 7px 11px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #e5f2ff;
        color: #2874bc;
    }

    .btn-delete {
        background: #ffeded;
        color: #d34e5e;
    }

    .alert-success {
        background: #e6f7ee;
        color: #278457;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .empty-data {
        text-align: center !important;
        padding: 25px !important;
    }

    @media(max-width: 650px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@push('styles')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('searchPemeriksaan');
    const rows = document.querySelectorAll('#tabelPemeriksaan tbody tr');

    input.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        rows.forEach(function (row) {
            row.style.display = row.textContent
                .toLowerCase()
                .includes(keyword) ? '' : 'none';
        });
    });

});
</script>
@endpush