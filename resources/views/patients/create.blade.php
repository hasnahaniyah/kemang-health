@extends('layouts.app')

@section('title', 'Tambah Pasien - KEMANG HEALTH')

@section('content')

<div class="form-heading">
    <div>
        <h1>Tambah Data Pasien</h1>
        <p>Masukkan informasi pasien baru ke dalam sistem KEMANG HEALTH.</p>
    </div>

    <a href="{{ route('patients.index') }}" class="back-button">
        ← Kembali
    </a>
</div>

<div class="form-card">

    <div class="form-card-heading">
        <div class="form-icon">♙</div>
        <div>
            <h3>Informasi Pasien</h3>
            <p>Lengkapi seluruh informasi di bawah ini.</p>
        </div>
    </div>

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

    <form action="{{ route('patients.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group full">
                <label>Nama Lengkap Pasien</label>
                <input
                    type="text"
                    name="nama_pasien"
                    value="{{ old('nama_pasien') }}"
                    placeholder="Masukkan nama lengkap pasien"
                    required
                >
            </div>

            <div class="form-group full">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                >
                <small>Email digunakan untuk akun pasien.</small>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki"
                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="Perempuan"
                        {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input
                    type="date"
                    name="tanggal_lahir"
                    value="{{ old('tanggal_lahir') }}"
                    required
                >
            </div>

            <div class="form-group full">
                <label>Nomor Handphone</label>
                <input
                    type="text"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    maxlength="20"
                    placeholder="Masukkan nomor handphone"
                    required
                >
            </div>

            <div class="form-group full">
                <label>Alamat Lengkap</label>
                <textarea
                    name="alamat"
                    rows="4"
                    placeholder="Masukkan alamat lengkap pasien"
                    required
                >{{ old('alamat') }}</textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('patients.index') }}" class="cancel-button">
                Batal
            </a>

            <button type="submit" class="save-button">
                ✓ Simpan Pasien
            </button>
        </div>

    </form>

</div>

<style>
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
        margin-bottom: 7px;
    }

    .form-heading p {
        color: #8796a8;
        font-size: 13px;
    }

    .back-button {
        background: white;
        color: #52677d;
        border: 1px solid #dce6ef;
        padding: 11px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
    }

    .form-card {
        background: white;
        border: 1px solid #e9f0f6;
        border-radius: 12px;
        padding: 28px;
        max-width: 850px;
    }

    .form-card-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 24px;
        border-bottom: 1px solid #edf1f5;
    }

    .form-icon {
        width: 48px;
        height: 48px;
        background: #e5f3ff;
        color: #3978d8;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .form-card-heading h3 {
        color: #183653;
        font-size: 17px;
        margin-bottom: 5px;
    }

    .form-card-heading p {
        color: #8796a8;
        font-size: 12px;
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
        font-weight: bold;
        color: #52677d;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 13px;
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
        box-shadow: 0 0 0 3px rgba(54, 174, 202, .10);
    }

    .form-group textarea {
        resize: vertical;
    }

    .form-group small {
        color: #94a3b8;
        font-size: 11px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #edf1f5;
    }

    .cancel-button,
    .save-button {
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 12px;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .cancel-button {
        background: #eef2f6;
        color: #52677d;
    }

    .save-button {
        background: #168eaa;
        color: white;
        font-weight: bold;
    }

    .save-button:hover {
        background: #11748d;
    }

    .error-message {
        background: #fff0f0;
        color: #bd3838;
        padding: 14px 17px;
        border-radius: 8px;
        margin-bottom: 22px;
        font-size: 12px;
    }

    .error-message ul {
        padding-left: 20px;
        margin-top: 8px;
    }

    @media(max-width: 600px) {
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
            text-align: center;
        }
    }
</style>

@endsection