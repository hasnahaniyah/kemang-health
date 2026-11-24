<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Script Ringkas Video Presentasi - KEMANG HEALTH</title>
    <style>
        @page { margin: 15mm 12mm 15mm 12mm; }
        body { font-family: Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.45; font-size: 10pt; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { color: #1e1b4b; font-size: 15pt; margin: 0 0 4px 0; text-transform: uppercase; }
        .header .sub { color: #4f46e5; font-size: 9.5pt; font-weight: bold; }
        .cheat-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px; margin-bottom: 12px; font-size: 8.5pt; }
        .cheat-box table { width: 100%; border-collapse: collapse; }
        .cheat-box td { padding: 2px 4px; }
        .card { border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 9px; page-break-inside: avoid; background: #fff; }
        .card-head { background: #e0e7ff; color: #3730a3; padding: 4px 8px; font-weight: bold; font-size: 9pt; border-bottom: 1px solid #c7d2fe; }
        .card-body { padding: 6px 8px; }
        .action { font-size: 8.5pt; color: #475569; margin-bottom: 4px; }
        .action strong { color: #0f172a; }
        .say { background: #f1f5f9; border-left: 3px solid #6366f1; padding: 5px 8px; font-size: 9pt; color: #0f172a; font-style: italic; }
        .code-sec { background: #fefce8; border: 1px solid #fef08a; padding: 6px 8px; border-radius: 6px; margin-top: 10px; page-break-inside: avoid; }
        .code-sec h3 { color: #854d0e; font-size: 9.5pt; margin: 0 0 4px 0; }
        .code-sec ul { margin: 0; padding-left: 18px; font-size: 8.5pt; color: #713f12; }
        .code-sec li { margin-bottom: 2px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>SCRIPT RINGKAS VIDEO PRESENTASI</h1>
        <div class="sub">KEMANG HEALTH &bull; Sistem Monitoring Kesehatan Pasien</div>
    </div>

    <div class="cheat-box">
        <table>
            <tr>
                <td><strong>Admin:</strong> admin@kemang.hasna / admin123</td>
                <td><strong>Pasien:</strong> pasien1@kemang.test / password123</td>
                <td><strong>Aplikasi:</strong> localhost:8000</td>
                <td><strong>Mailpit:</strong> localhost:8025</td>
            </tr>
        </table>
    </div>

    <!-- S1 -->
    <div class="card">
        <div class="card-head">1. PEMBUKAAN (Opening & Sekilas Sistem)</div>
        <div class="card-body">
            <div class="action"><strong>Layar:</strong> Halaman Login (localhost:8000/login) &bull; <strong>Kamera:</strong> Wajah menghadap kamera</div>
            <div class="say">"Assalamu'alaikum wr. wb. Selamat pagi/siang Bapak/Ibu dosen. Saya [NAMA], NIM [NIM]. Hari ini saya mendemonstrasikan KEMANG HEALTH, sistem monitoring kesehatan pasien berbasis Laravel dengan dua peran: Admin dan Pasien untuk pencatatan rekam medis dan pemantauan indikator kesehatan."</div>
        </div>
    </div>

    <!-- S2 -->
    <div class="card">
        <div class="card-head">2. LOGIN, DARK MODE & FITUR LUPA PASSWORD (MAILPIT)</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Klik toggle Dark/Light mode &bull; Klik 'Lupa password?' &bull; Kirim email &bull; Buka tab Mailpit (localhost:8025)</div>
            <div class="say">"Sistem ini memiliki antarmuka adaptif Dark/Light mode dan keamanan rate limiting. Untuk pemulihan akun, fitur Lupa Password terhubung ke Mailpit SMTP server lokal, di mana token reset masuk secara instan ke inbox."</div>
        </div>
    </div>

    <!-- S3 -->
    <div class="card">
        <div class="card-head">3. DASHBOARD ADMIN & MONITORING KESEHATAN</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Login admin &bull; Tunjukkan kartu ringkasan total pasien, pemeriksaan, dan status indikator lab</div>
            <div class="say">"Masuk sebagai Admin ke Dashboard. Terdapat rekap total pasien, pemeriksaan, serta indikator gula darah, asam urat, dan kolesterol yang otomatis mengelompokkan kondisi Normal atau Tinggi berdasarkan standar referensi medis klinik."</div>
        </div>
    </div>

    <!-- S4 -->
    <div class="card">
        <div class="card-head">4. MANAJEMEN DATA PASIEN (CRUD)</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Buka menu 'Data Pasien' &bull; Tunjukkan fitur search &bull; Klik 'Detail Pasien'</div>
            <div class="say">"Pada modul Data Pasien, admin dapat mencari dan mengelola data pasien. Saat pasien baru didaftarkan, sistem otomatis membuatkan akun login agar pasien dapat mengakses portal mandiri."</div>
        </div>
    </div>

    <!-- S5 -->
    <div class="card">
        <div class="card-head">5. DATA PEMERIKSAAN LABORATORIUM</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Buka 'Pemeriksaan' &bull; Tunjukkan form tambah nilai lab &bull; Tunjukkan badge Normal/Tinggi pada tabel</div>
            <div class="say">"Di modul Pemeriksaan, admin mencatat tanggal, jenis gula puasa/sewaktu, asam urat, dan kolesterol. Nilai yang tersimpan langsung diberi badge warna hijau jika Normal atau merah jika Tinggi untuk memudahkan pemantauan risiko."</div>
        </div>
    </div>

    <!-- S6 -->
    <div class="card">
        <div class="card-head">6. LAPORAN & EXPORT (PDF & EXCEL)</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Buka 'Laporan' &bull; Filter data &bull; Klik tombol 'Download PDF' &bull; Klik tombol 'Download Excel'</div>
            <div class="say">"Modul Laporan memungkinkan filter data berdasarkan tanggal dan nama pasien, serta export data satu-klik ke format PDF cetak resmi dan Excel spreadsheet untuk arsip klinik."</div>
        </div>
    </div>

    <!-- S7 -->
    <div class="card">
        <div class="card-head">7. PORTAL PASIEN & PERMINTAAN KOREKSI</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Logout &bull; Login akun pasien &bull; Tunjukkan profil & riwayat lab &bull; Isi form pengajuan koreksi</div>
            <div class="say">"Beralih ke peran Pasien. Pasien langsung diarahkan ke Portal Pasien yang terisolasi aman dari halaman admin. Pasien dapat melihat riwayat pemeriksaan pribadi serta mengajukan permohonan koreksi jika ada data hasil lab yang keliru."</div>
        </div>
    </div>

    <!-- S8 -->
    <div class="card">
        <div class="card-head">8. VERIFIKASI KOREKSI OLEH ADMIN</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Kembali login Admin &bull; Buka 'Permintaan Koreksi' &bull; Verifikasi tiket (Ubah Disetujui/Ditolak)</div>
            <div class="say">"Kembali ke akun Admin pada menu Permintaan Koreksi. Admin memverifikasi tiket pengajuan dari pasien dan memberikan keputusan Disetujui atau Ditolak beserta catatan tindak lanjutnya."</div>
        </div>
    </div>

    <!-- S9 -->
    <div class="card">
        <div class="card-head">9. PENJELASAN CODINGAN & ARSITEKTUR (BAGIAN TEKNIS)</div>
        <div class="card-body">
            <div class="action"><strong>Aksi:</strong> Buka VS Code &bull; Tunjukkan routes/web.php &bull; RoleMiddleware.php &bull; ExaminationController.php</div>
            <div class="say">"Secara teknis, aplikasi ini dibangun dengan arsitektur MVC Laravel:
            1. Routing & Keamanan: routes/web.php dilindungi middleware 'role:admin' dan 'role:pasien' sehingga tidak ada bypass rute.
            2. Logika Indikator: Terletak di controller dan helper yang mengkalkulasi batas ambang lab saat data dimuat.
            3. Reporting & Mail: Menggunakan Barryvdh DomPDF untuk PDF, Maatwebsite untuk Excel, dan SMTP driver terhubung ke Mailpit."</div>
        </div>
    </div>

    <!-- S10 -->
    <div class="card">
        <div class="card-head">10. PENUTUP (Closing)</div>
        <div class="card-body">
            <div class="action"><strong>Layar:</strong> Dashboard atau Webcam penuh</div>
            <div class="say">"Demikian alur lengkap sistem KEMANG HEALTH dari sisi pengguna maupun arsitektur kodenya. Terima kasih atas perhatian Bapak/Ibu dosen. Wassalamu'alaikum wr. wb."</div>
        </div>
    </div>

    <div class="code-sec">
        <h3>Poin Penting Codingan untuk Ditunjukkan di VS Code (30-60 Detik Saja):</h3>
        <ul>
            <li><strong>routes/web.php:</strong> Tunjukkan pemisahan grup `role:admin` dan `role:pasien`.</li>
            <li><strong>app/Http/Middleware/RoleMiddleware.php:</strong> Tunjukkan pengecekan role dan abort HTTP 403.</li>
            <li><strong>app/Http/Controllers/ReportController.php:</strong> Tunjukkan method `pdf()` (DomPDF) dan `excel()`.</li>
        </ul>
    </div>

</body>
</html>
