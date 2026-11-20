@extends('layouts.app')

@section('title', 'Detail Pasien - KEMANG HEALTH')

@section('content')
<div class="page-heading">
    <div>
        <h1>Detail Pasien</h1>
        <p>Informasi lengkap dan riwayat pemeriksaan pasien.</p>
    </div>
    <a href="{{ route('patients.index') }}" class="back-button">← Kembali</a>
</div>

<div class="content-card">
    <dl>
        <dt>No. RM</dt><dd>{{ $patient->no_rm }}</dd>
        <dt>Nama</dt><dd>{{ $patient->nama_pasien }}</dd>
        <dt>Jenis Kelamin</dt><dd>{{ $patient->jenis_kelamin }}</dd>
        <dt>Tanggal Lahir</dt><dd>{{ $patient->tanggal_lahir ? \Illuminate\Support\Carbon::parse($patient->tanggal_lahir)->format('d-m-Y') : '-' }}</dd>
        <dt>No. HP</dt><dd>{{ $patient->no_hp ?? '-' }}</dd>
        <dt>Alamat</dt><dd>{{ $patient->alamat ?? '-' }}</dd>
    </dl>

    <h3 style="margin-top:24px">Riwayat Pemeriksaan</h3>
    <div class="table-wrapper">
        <table class="health-table">
            <thead><tr><th>Tanggal</th><th>Gula Darah</th><th>Asam Urat</th><th>Kolesterol</th></tr></thead>
            <tbody>
            @forelse($patient->examinations as $item)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}</td>
                    <td>{{ $item->gula_darah }} mg/dL</td>
                    <td>{{ $item->asam_urat }} mg/dL</td>
                    <td>{{ $item->kolesterol }} mg/dL</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada pemeriksaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
