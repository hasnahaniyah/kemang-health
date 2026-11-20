<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemeriksaan KEMANG HEALTH</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #26384a;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #218db5;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #173b60;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .header h3 {
            font-size: 12px;
            margin: 0;
        }

        .header p {
            color: #66788a;
            margin-top: 5px;
        }

        .periode {
            margin-bottom: 15px;
            padding: 10px;
            background: #f1f7fb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #173b60;
            color: white;
            padding: 8px 5px;
            text-align: center;
        }

        td {
            padding: 7px 5px;
            border: 1px solid #dce5ed;
        }

        tr:nth-child(even) {
            background: #f6f9fc;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
            color: #718096;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>KEMANG HEALTH</h1>
        <h3>Sistem Informasi Monitoring Kesehatan</h3>
        <p>Laporan Hasil Pemeriksaan Pasien</p>
    </div>

    <div class="periode">
        <strong>Periode Laporan:</strong>

        @if($tanggalMulai || $tanggalSelesai)

            {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y') : 'Awal' }}

            sampai

            {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d-m-Y') : 'Akhir' }}

        @else

            Semua Periode

        @endif
    </div>

    <table>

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

            @forelse($pemeriksaan as $item)

                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->patient->nama_pasien ?? '-' }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}
                    </td>

                    <td class="center">
                        {{ ucfirst($item->jenis_gula_darah) }}
                    </td>

                    <td class="center">
                        {{ $item->gula_darah }}
                    </td>

                    <td class="center">
                        {{ $item->asam_urat }}
                    </td>

                    <td class="center">
                        {{ $item->kolesterol }}
                    </td>

                    <td>
                        {{ $item->catatan ?: '-' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="8" class="center">
                        Tidak ada data pemeriksaan.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Dicetak melalui KEMANG HEALTH
    </div>

</body>
</html>