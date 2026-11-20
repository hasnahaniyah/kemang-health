<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemeriksaan - Kemang Health</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 17px;
            border: none;
            border-radius: 6px;
            background: #087e8b;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .back { background: #64748b; }

        .error { color: #b91c1c; }
    </style>
</head>

<body>
<div class="container">

    <h2>Tambah Pemeriksaan Kesehatan</h2>
    <p>Masukkan hasil pemeriksaan pasien.</p>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('examinations.store') }}" method="POST">
        @csrf

        <label>Nama Pasien</label>
        <select name="patient_id" required>
            <option value="">-- Pilih Pasien --</option>
            @foreach($pasien as $patient)
                <option value="{{ $patient->id }}">
                    {{ $patient->nama_pasien }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Pemeriksaan</label>
        <input type="date" name="tanggal_periksa" max="{{ date('Y-m-d') }}" required>

        <label>Jenis Gula Darah</label>
        <select name="jenis_gula_darah" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="puasa">Puasa</option>
            <option value="sewaktu">Sewaktu</option>
        </select>

        <label>Gula Darah (mg/dL)</label>
        <input type="number" name="gula_darah" step="0.01" min="0" max="1000" required>

        <label>Asam Urat (mg/dL)</label>
        <input type="number" name="asam_urat" step="0.01" min="0" max="100" required>

        <label>Kolesterol (mg/dL)</label>
        <input type="number" name="kolesterol" step="0.01" min="0" max="2000" required>

        <label>Catatan</label>
        <textarea name="catatan" rows="3"></textarea>

        <button type="submit">Simpan Pemeriksaan</button>

        <a href="{{ route('examinations.index') }}" class="back">
            Kembali
        </a>
    </form>

</div>
</body>
</html>