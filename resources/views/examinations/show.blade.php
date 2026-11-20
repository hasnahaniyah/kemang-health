@extends('layouts.app')

@section('title', 'Detail Pemeriksaan - KEMANG HEALTH')

@section('content')
<div class="page-heading">
    <div>
        <h1>Detail Pemeriksaan</h1>
        <p>Informasi lengkap hasil pemeriksaan pasien.</p>
    </div>
    <a href="{{ route('examinations.index') }}" class="back-button">← Kembali</a>
</div>

<div class="content-card">
    <dl>
        <dt>Pasien</dt><dd>{{ $pemeriksaan->patient->nama_pasien ?? '-' }}</dd>
        <dt>No. RM</dt><dd>{{ $pemeriksaan->patient->no_rm ?? '-' }}</dd>
        <dt>Tanggal Pemeriksaan</dt><dd>{{ \Illuminate\Support\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d-m-Y') }}</dd>
        <dt>Jenis Gula Darah</dt><dd>{{ ucfirst($pemeriksaan->jenis_gula_darah) }}</dd>
        <dt>Gula Darah</dt><dd>{{ $pemeriksaan->gula_darah }} mg/dL</dd>
        <dt>Asam Urat</dt><dd>{{ $pemeriksaan->asam_urat }} mg/dL</dd>
        <dt>Kolesterol</dt><dd>{{ $pemeriksaan->kolesterol }} mg/dL</dd>
        <dt>Catatan</dt><dd>{{ $pemeriksaan->catatan ?: '-' }}</dd>
    </dl>
</div>
@endsection
