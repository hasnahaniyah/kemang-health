@extends('layouts.app')

@section('title', 'Edit Pemeriksaan - KEMANG HEALTH')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Pemeriksaan</h1>
        <p>Perbarui data hasil pemeriksaan kesehatan pasien.</p>
    </div>
</div>

<div class="content-card">
    <div class="section-heading">
        <div>
            <h3>Form Edit Pemeriksaan</h3>
            <p>Silakan periksa kembali data sebelum menyimpan perubahan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('examinations.update', $pemeriksaan->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group full">
                <label>Nama Pasien</label>
                <select name="patient_id" required>
                    <option value="">Pilih Pasien</option>

                    @foreach ($pasien as $item)
                        <option value="{{ $item->id }}"
                            {{ old('patient_id', $pemeriksaan->patient_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_pasien }} - {{ $item->no_rm }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Pemeriksaan</label>
                <input type="date"
                       name="tanggal_periksa"
                       value="{{ old('tanggal_periksa', \Illuminate\Support\Carbon::parse($pemeriksaan->tanggal_periksa)->format('Y-m-d')) }}"
                       max="{{ date('Y-m-d') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Jenis Pemeriksaan Gula Darah</label>
                <select name="jenis_gula_darah" required>
                    <option value="puasa"
                        {{ old('jenis_gula_darah', $pemeriksaan->jenis_gula_darah) == 'puasa' ? 'selected' : '' }}>
                        Puasa
                    </option>

                    <option value="sewaktu"
                        {{ old('jenis_gula_darah', $pemeriksaan->jenis_gula_darah) == 'sewaktu' ? 'selected' : '' }}>
                        Sewaktu
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Gula Darah (mg/dL)</label>
                <input type="number"
                       step="0.01"
                       name="gula_darah"
                       value="{{ old('gula_darah', $pemeriksaan->gula_darah) }}"
                       min="0" max="1000"
                       required>
            </div>

            <div class="form-group">
                <label>Asam Urat (mg/dL)</label>
                <input type="number"
                       step="0.01"
                       name="asam_urat"
                       value="{{ old('asam_urat', $pemeriksaan->asam_urat) }}"
                       min="0" max="100"
                       required>
            </div>

            <div class="form-group full">
                <label>Kolesterol (mg/dL)</label>
                <input type="number"
                       step="0.01"
                       name="kolesterol"
                       value="{{ old('kolesterol', $pemeriksaan->kolesterol) }}"
                       min="0" max="2000"
                       required>
            </div>

            <div class="form-group full">
                <label>Catatan</label>
                <textarea name="catatan"
                          rows="4"
                          placeholder="Masukkan catatan pemeriksaan">{{ old('catatan', $pemeriksaan->catatan) }}</textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('examinations.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection

@push('styles')
<style>
    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h1 {
        color: #183653;
        font-size: 25px;
        margin-bottom: 7px;
    }

    .page-heading p,
    .section-heading p {
        color: #8796a8;
        font-size: 13px;
    }

    .content-card {
        background: white;
        border: 1px solid #e9f0f6;
        border-radius: 12px;
        padding: 25px;
    }

    .section-heading {
        margin-bottom: 25px;
    }

    .section-heading h3 {
        color: #183653;
        font-size: 17px;
        margin-bottom: 6px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 13px;
        color: #52677d;
        font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce6ef;
        border-radius: 8px;
        font-size: 13px;
        color: #183653;
        background: white;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #36a8c5;
    }

    .form-group textarea {
        resize: vertical;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 25px;
    }

    .btn-cancel,
    .btn-save {
        padding: 11px 20px;
        border-radius: 8px;
        font-size: 13px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-cancel {
        background: #edf2f7;
        color: #52677d;
    }

    .btn-save {
        background: #168eaa;
        color: white;
    }

    .alert-error {
        background: #fff0f0;
        color: #b83e4e;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-save {
            text-align: center;
        }
    }
</style>
@endpush