@extends('layouts.app')

@section('title', 'Permintaan Koreksi | KEMANG HEALTH')

@section('content')

<style>
    .correction-page {
        color: #26345d;
    }

    .correction-page * {
        box-sizing: border-box;
    }

    .correction-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .correction-heading .eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        color: #7770d9;
        margin-bottom: 8px;
    }

    .correction-heading h1 {
        font-size: 25px;
        font-weight: 800;
        color: #202d62;
        margin: 0 0 8px;
    }

    .correction-heading p {
        color: #8791ad;
        font-size: 13px;
        margin: 0;
    }

    .correction-count {
        background: linear-gradient(135deg,#e9edff,#f2efff);
        border: 1px solid #e2e5fb;
        padding: 13px 18px;
        border-radius: 14px;
        color: #5c59c9;
        font-size: 13px;
        font-weight: 700;
    }

    .correction-alert {
        padding: 13px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .correction-alert.success {
        background: #eaf8f1;
        border: 1px solid #d3efdf;
        color: #328263;
    }

    .correction-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .correction-card {
        background: #fff;
        border: 1px solid #e8eaf5;
        border-radius: 20px;
        padding: 23px;
        box-shadow: 0 8px 25px rgba(42,52,105,.045);
    }

    .correction-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0f7;
        margin-bottom: 18px;
    }

    .request-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .request-icon {
        width: 43px;
        height: 43px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg,#e5eaff,#efebff);
        color: #615bd0;
        font-size: 20px;
    }

    .request-title h3 {
        font-size: 16px;
        margin: 0 0 5px;
        color: #273565;
    }

    .request-title p {
        margin: 0;
        font-size: 11px;
        color: #929bb5;
    }

    .request-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-pending {
        background: #fff4e5;
        color: #c48b3c;
    }

    .status-diproses {
        background: #eef0ff;
        color: #646bc5;
    }

    .status-selesai {
        background: #e9f8f0;
        color: #32966b;
    }

    .status-ditolak {
        background: #fff0f2;
        color: #d16c82;
    }

    .request-information {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .request-info-item {
        padding: 13px 15px;
        border: 1px solid #edf0f8;
        background: #f8f9ff;
        border-radius: 13px;
        min-width: 0;
    }

    .request-info-item small {
        display: block;
        font-size: 10px;
        color: #8e98b3;
        margin-bottom: 7px;
    }

    .request-info-item strong {
        font-size: 12px;
        color: #34416e;
        word-break: break-word;
    }

    .request-section-label {
        font-size: 12px;
        font-weight: 800;
        color: #34416e;
        margin-bottom: 12px;
    }

    .request-examination {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .exam-box {
        border: 1px solid #e9eaf5;
        background: #fff;
        border-radius: 13px;
        padding: 14px;
    }

    .exam-box small {
        display: block;
        font-size: 10px;
        color: #8c96b1;
        margin-bottom: 8px;
    }

    .exam-box strong {
        color: #35416e;
        font-size: 15px;
    }

    .request-message {
        background: linear-gradient(135deg,#f5f5ff,#f8faff);
        border: 1px solid #e9e8fa;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .request-message p {
        font-size: 12px;
        color: #667292;
        line-height: 1.7;
        margin: 0;
        white-space: pre-line;
    }

    .admin-note-old {
        background: #f5f8fc;
        border: 1px solid #e7edf5;
        padding: 13px;
        border-radius: 12px;
        margin-bottom: 18px;
    }

    .admin-note-old small {
        display: block;
        font-size: 10px;
        color: #8591ac;
        margin-bottom: 6px;
    }

    .admin-note-old p {
        color: #52617f;
        font-size: 12px;
        margin: 0;
        line-height: 1.6;
    }

    .correction-update {
        border: 1px solid #e8e9f5;
        background: #fafbff;
        border-radius: 16px;
        padding: 17px;
    }

    .correction-update-title {
        font-size: 12px;
        font-weight: 800;
        color: #394573;
        margin-bottom: 14px;
    }

    .correction-form-grid {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 14px;
        align-items: end;
    }

    .correction-form-group label {
        display: block;
        color: #7783a2;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .correction-form-group select,
    .correction-form-group textarea {
        width: 100%;
        border: 1px solid #e2e5f1;
        border-radius: 11px;
        padding: 11px 12px;
        background: #fff;
        color: #34416e;
        font-family: inherit;
        font-size: 12px;
        outline: none;
        transition: .2s;
    }

    .correction-form-group select:focus,
    .correction-form-group textarea:focus {
        border-color: #8177e5;
        box-shadow: 0 0 0 3px rgba(129,119,229,.10);
    }

    .correction-form-group textarea {
        min-height: 75px;
        resize: vertical;
    }

    .correction-save {
        margin-top: 14px;
        border: none;
        background: linear-gradient(120deg,#4f62c8,#7868dd);
        color: #fff;
        padding: 11px 17px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        box-shadow: 0 5px 12px rgba(91,91,200,.15);
    }

    .correction-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(91,91,200,.23);
    }

    .correction-empty {
        background: white;
        text-align: center;
        padding: 50px 20px;
        border: 1px solid #e8eaf5;
        border-radius: 20px;
    }

    .correction-empty-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0efff;
        color: #6c63d8;
        font-size: 25px;
    }

    .correction-empty h3 {
        color: #293666;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .correction-empty p {
        font-size: 12px;
        color: #929bb5;
    }

    @media(max-width:900px) {
        .request-information {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .correction-form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:600px) {
        .correction-card {
            padding: 16px;
        }

        .correction-heading h1 {
            font-size: 21px;
        }

        .request-information {
            grid-template-columns: 1fr;
        }

        .request-examination {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="correction-page">

    <div class="correction-heading">
        <div>
            <div class="eyebrow">HEALTH MANAGEMENT</div>
            <h1>Permintaan Koreksi</h1>
            <p>Kelola dan tindak lanjuti permintaan perubahan data pemeriksaan pasien.</p>
        </div>

        <div class="correction-count">
            ✉ &nbsp; {{ $permintaan->count() }} Permintaan
        </div>
    </div>

    @if(session('success'))
        <div class="correction-alert success">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif

    @if($permintaan->count() > 0)

        <div class="correction-list">

            @foreach($permintaan as $item)

                @php
                    $statusClass = match($item->status) {
                        'pending' => 'status-pending',
                        'diproses' => 'status-diproses',
                        'selesai' => 'status-selesai',
                        'ditolak' => 'status-ditolak',
                        default => 'status-pending'
                    };
                @endphp

                <div class="correction-card">

                    <div class="correction-card-header">
                        <div class="request-title">
                            <div class="request-icon">✉</div>
                            <div>
                                <h3>Permintaan #{{ $item->id }}</h3>
                                <p>
                                    Dikirim
                                    {{ $item->created_at->format('d-m-Y H:i') }}
                                </p>
                            </div>
                        </div>

                        <span class="request-status {{ $statusClass }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>

                    <div class="request-information">

                        <div class="request-info-item">
                            <small>Nama Pasien</small>
                            <strong>{{ $item->patient->nama_pasien ?? '-' }}</strong>
                        </div>

                        <div class="request-info-item">
                            <small>Rekam Medis</small>
                            <strong>{{ $item->patient->no_rm ?? '-' }}</strong>
                        </div>

                        <div class="request-info-item">
                            <small>Tanggal Pemeriksaan</small>
                            <strong>
                                {{ $item->examination->tanggal_periksa
                                    ? \Illuminate\Support\Carbon::parse($item->examination->tanggal_periksa)->format('d-m-Y')
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="request-info-item">
                            <small>Tanggal Permintaan</small>
                            <strong>{{ $item->created_at->format('d-m-Y H:i') }}</strong>
                        </div>

                    </div>

                    <div class="request-section-label">
                        Data Pemeriksaan
                    </div>

                    <div class="request-examination">

                        <div class="exam-box">
                            <small>Gula Darah</small>
                            <strong>
                                {{ $item->examination->gula_darah ?? '-' }} mg/dL
                            </strong>
                        </div>

                        <div class="exam-box">
                            <small>Asam Urat</small>
                            <strong>
                                {{ $item->examination->asam_urat ?? '-' }} mg/dL
                            </strong>
                        </div>

                        <div class="exam-box">
                            <small>Kolesterol</small>
                            <strong>
                                {{ $item->examination->kolesterol ?? '-' }} mg/dL
                            </strong>
                        </div>

                    </div>

                    <div class="request-section-label">
                        Pesan Pasien
                    </div>

                    <div class="request-message">
                        <p>{{ $item->pesan }}</p>
                    </div>

                    @if($item->catatan_admin)
                        <div class="admin-note-old">
                            <small>Catatan Admin Sebelumnya</small>
                            <p>{{ $item->catatan_admin }}</p>
                        </div>
                    @endif

                    <div class="correction-update">

                        <div class="correction-update-title">
                            Tindak Lanjut Permintaan
                        </div>

                        <form action="{{ route('admin.correction.update', $item->id) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="correction-form-grid">

                                <div class="correction-form-group">
                                    <label>Status Permintaan</label>

                                    <select name="status" required>
                                        <option value="pending"
                                            {{ $item->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="diproses"
                                            {{ $item->status == 'diproses' ? 'selected' : '' }}>
                                            Diproses
                                        </option>

                                        <option value="selesai"
                                            {{ $item->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>

                                        <option value="ditolak"
                                            {{ $item->status == 'ditolak' ? 'selected' : '' }}>
                                            Ditolak
                                        </option>
                                    </select>
                                </div>

                                <div class="correction-form-group">
                                    <label>Catatan Admin</label>

                                    <textarea name="catatan_admin"
                                              maxlength="1000"
                                              placeholder="Tuliskan tanggapan atau informasi untuk pasien...">{{ $item->catatan_admin }}</textarea>
                                </div>

                            </div>

                            <button type="submit" class="correction-save">
                                ✓ Simpan Perubahan
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="correction-empty">
            <div class="correction-empty-icon">✉</div>
            <h3>Belum Ada Permintaan Koreksi</h3>
            <p>Permintaan koreksi yang dikirim oleh pasien akan muncul di halaman ini.</p>
        </div>

    @endif

</div>

@endsection 