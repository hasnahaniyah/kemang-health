@extends('layouts.app')

@section('title', 'Edit Pasien - KEMANG HEALTH')

@section('content')

<div class="edit-patient-page">

    <!-- HEADER -->
    <div class="form-heading">
        <div>
            <h1>Edit Data Pasien</h1>
            <p>Perbarui informasi pasien KEMANG HEALTH.</p>
        </div>

        <a href="{{ route('patients.index') }}" class="back-button">
            ← Kembali
        </a>
    </div>

    <!-- FORM CARD -->
    <div class="form-card">

        <div class="form-card-heading">
            <div class="form-icon">✎</div>

            <div>
                <h3>Informasi Pasien</h3>
                <p>Silakan periksa dan ubah informasi pasien.</p>
            </div>
        </div>

        <!-- ERROR -->
        @if($errors->any())
            <div class="error-message">
                <strong>Periksa kembali data yang dimasukkan:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('patients.update', $patient->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <!-- NOMOR RM -->
                <div class="form-group full">
                    <label>Nomor Rekam Medis</label>

                    <input
                        type="text"
                        value="{{ $patient->no_rm }}"
                        disabled
                    >

                    <small>
                        Nomor rekam medis tidak dapat diubah.
                    </small>
                </div>

                <!-- NAMA -->
                <div class="form-group full">
                    <label>Nama Lengkap Pasien</label>

                    <input
                        type="text"
                        name="nama_pasien"
                        value="{{ old('nama_pasien', $patient->nama_pasien) }}"
                        placeholder="Masukkan nama pasien"
                        required
                    >
                </div>

                <!-- JENIS KELAMIN -->
                <div class="form-group">
                    <label>Jenis Kelamin</label>

                    <select name="jenis_kelamin" required>

                        <option value="">Pilih jenis kelamin</option>

                        <option value="Laki-laki"
                            {{ old('jenis_kelamin', $patient->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            {{ old('jenis_kelamin', $patient->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>
                </div>

                <!-- TANGGAL LAHIR -->
                <div class="form-group">
                    <label>Tanggal Lahir</label>

                    <input
                        type="date"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', \Illuminate\Support\Carbon::parse($patient->tanggal_lahir)->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <!-- HP -->
                <div class="form-group full">
                    <label>Nomor Handphone</label>

                    <input
                        type="text"
                        name="no_hp"
                        value="{{ old('no_hp', $patient->no_hp) }}"
                        maxlength="20"
                        placeholder="Masukkan nomor handphone"
                        required
                    >
                </div>

                <!-- ALAMAT -->
                <div class="form-group full">
                    <label>Alamat Lengkap</label>

                    <textarea
                        name="alamat"
                        rows="4"
                        placeholder="Masukkan alamat pasien"
                        required
                    >{{ old('alamat', $patient->alamat) }}</textarea>
                </div>

            </div>

            <!-- BUTTON -->
            <div class="form-actions">

                <a href="{{ route('patients.index') }}"
                   class="cancel-button">
                    Batal
                </a>

                <button type="submit" class="save-button">
                    ✓ Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

<style>

    /* PAGE HEADER */

    .edit-patient-page {
        width: 100%;
    }

    .form-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .form-heading h1 {
        color: #183653;
        font-size: 25px;
        margin: 0 0 7px;
    }

    .form-heading p {
        color: #8796a8;
        font-size: 13px;
        margin: 0;
    }

    .back-button {
        background: white;
        color: #52677d;
        border: 1px solid #dce6ef;
        padding: 11px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
        white-space: nowrap;
    }

    .back-button:hover {
        background: #f4f8fc;
    }

    /* CARD */

    .form-card {
        background: white;
        border: 1px solid #e9f0f6;
        border-radius: 12px;
        padding: 28px;
        max-width: 900px;
        box-shadow: 0 3px 12px rgba(30,65,100,.04);
    }

    /* CARD HEADING */

    .form-card-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 25px;
        border-bottom: 1px solid #edf1f5;
    }

    .form-icon {
        width: 48px;
        height: 48px;
        background: #e5f3ff;
        color: #3978d8;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .form-card-heading h3 {
        color: #183653;
        font-size: 17px;
        margin: 0 0 6px;
    }

    .form-card-heading p {
        color: #8796a8;
        font-size: 12px;
        margin: 0;
    }

    /* FORM GRID */

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #52677d;
    }

    /* INPUT */

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce6ef;
        border-radius: 8px;
        background: #fbfdff;
        color: #334155;
        font-family: Arial, sans-serif;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #36aeca;
        background: white;
        box-shadow: 0 0 0 3px rgba(54,174,202,.10);
    }

    .form-group input:disabled {
        background: #eef2f6;
        color: #8796a8;
        cursor: not-allowed;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 110px;
    }

    .form-group small {
        color: #94a3b8;
        font-size: 11px;
    }

    /* BUTTON AREA */

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #edf1f5;
    }

    .cancel-button,
    .save-button {
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 12px;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: .2s;
        font-weight: 600;
    }

    .cancel-button {
        background: #eef2f6;
        color: #52677d;
    }

    .cancel-button:hover {
        background: #e2e8f0;
    }

    .save-button {
        background: #168eaa;
        color: white;
    }

    .save-button:hover {
        background: #11748d;
    }

    /* ERROR */

    .error-message {
        background: #fff0f0;
        color: #bd3838;
        padding: 15px 17px;
        border-radius: 8px;
        margin-bottom: 22px;
        font-size: 12px;
        border: 1px solid #f5d1d1;
    }

    .error-message ul {
        padding-left: 20px;
        margin-top: 10px;
        margin-bottom: 0;
    }

    .error-message li {
        margin-bottom: 5px;
    }

    /* RESPONSIVE */

    @media(max-width: 650px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-card {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .cancel-button,
        .save-button {
            width: 100%;
            text-align: center;
        }

    }

</style>

@endsection