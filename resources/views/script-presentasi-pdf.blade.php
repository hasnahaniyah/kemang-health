<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Script Video Presentasi KEMANG HEALTH</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
            line-height: 1.5;
            font-size: 11pt;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1e1b4b;
            font-size: 18pt;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header .subtitle {
            color: #4f46e5;
            font-size: 11pt;
            font-weight: bold;
            margin: 0 0 4px 0;
        }
        .header .meta {
            color: #64748b;
            font-size: 9pt;
        }
        .meta-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 18px;
            font-size: 9.5pt;
        }
        .meta-box table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-box td {
            padding: 3px 0;
        }
        .scene {
            margin-bottom: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            page-break-inside: avoid;
            background: #ffffff;
        }
        .scene-header {
            background-color: #ede9fe;
            color: #4338ca;
            padding: 7px 12px;
            font-weight: bold;
            font-size: 10.5pt;
            border-bottom: 1px solid #ddd6fe;
        }
        .scene-body {
            padding: 10px 12px;
        }
        .guide-item {
            font-size: 9.5pt;
            margin-bottom: 5px;
            color: #475569;
        }
        .guide-item strong {
            color: #0f172a;
        }
        .speech-box {
            background-color: #f1f5f9;
            border-left: 4px solid #6366f1;
            padding: 8px 12px;
            margin-top: 8px;
            font-size: 10pt;
            color: #0f172a;
            font-style: italic;
        }
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 8.5pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>PANDUAN & SCRIPT VIDEO PRESENTASI</h1>
        <div class="subtitle">KEMANG HEALTH - Sistem Informasi Monitoring Kesehatan</div>
        <div class="meta">Panduan Rekam Layar & Video Selfie Pengujian Tugas / Presentasi Dosen</div>
    </div>

    <div class="meta-box">
        <table>
            <tr>
                <td width="20%"><strong>Format Rekam</strong></td>
                <td width="30%">: Picture-in-Picture (PiP)</td>
                <td width="20%"><strong>Akun Admin</strong></td>
                <td width="30%">: admin@kemang.hasna (admin123)</td>
            </tr>
            <tr>
                <td><strong>Target Durasi</strong></td>
                <td>: 7 - 10 Menit</td>
                <td><strong>Akun Pasien</strong></td>
                <td>: pasien1@kemang.test (password123)</td>
            </tr>
            <tr>
                <td><strong>URL Aplikasi</strong></td>
                <td>: http://localhost:8000</td>
                <td><strong>URL Mailpit</strong></td>
                <td>: http://localhost:8025</td>
            </tr>
        </table>
    </div>

    <!-- SCENE 1 -->
    <div class="scene">
        <div class="scene-header">SCENE 1: Pembukaan & Perkenalan Diri (Opening)</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Tampilan Layar:</strong> Halaman Login (http://localhost:8000/login)</div>
            <div class="guide-item"><strong>Kamera:</strong> Wajah menghadap kamera dengan jelas dan pencahayaan baik.</div>
            <div class="speech-box">
                "Assalamu'alaikum Warahmatullahi Wabarakatuh. Selamat pagi/siang kepada Bapak/Ibu dosen penguji.<br><br>
                Perkenalkan, nama saya [NAMA LENGKAP], dengan NIM [NIM]. Pada kesempatan kali ini, saya akan mendemonstrasikan sistem informasi hasil pengembangan proyek kami, yaitu KEMANG HEALTH - Sistem Informasi Monitoring Kesehatan.<br><br>
                Aplikasi berbasis web ini dikembangkan menggunakan framework Laravel dengan arsitektur Role-Based Access Control untuk dua pengguna utama: Administrator Klinik dan Pasien. Sistem ini mempermudah pencatatan medis, pemantauan indikator gula darah, asam urat, dan kolesterol, serta menyediakan portal mandiri bagi pasien untuk mengecek riwayat lab dan mengajukan koreksi data."
            </div>
        </div>
    </div>

    <!-- SCENE 2 -->
    <div class="scene">
        <div class="scene-header">SCENE 2: Autentikasi, Keamanan, Dark Mode, & Mailpit</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Tunjukkan toggle Dark/Light mode di pojok kanan atas form login -> Klik 'Lupa password?' -> Input email dan klik kirim -> Buka tab Mailpit (localhost:8025).</div>
            <div class="speech-box">
                "Pertama, kita berada di halaman Login. Antarmuka ini telah dilengkapi fitur Dark & Light Mode switcher yang adaptif mengikuti preferensi sistem operasi.<br><br>
                Dari sisi keamanan, sistem menerapkan Rate Limiting untuk mencegah brute-force attack dan enkripsi password bcrypt. Jika pengguna lupa kata sandi, tersedia fitur 'Lupa Password'. Saat kita masukkan email dan kirim permintaan, sistem langsung mengirimkan email reset password secara real-time yang terintegrasi dengan Mailpit SMTP server seperti yang terlihat pada tab inbox ini."
            </div>
        </div>
    </div>

    <!-- SCENE 3 -->
    <div class="scene">
        <div class="scene-header">SCENE 3: Sesi Admin - Dashboard Monitoring & Statistik</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Login menggunakan admin@kemang.hasna / admin123 -> Tunjukkan kartu ringkasan di /dashboard.</div>
            <div class="speech-box">
                "Setelah admin berhasil login, kita diarahkan ke Dashboard utama. Di sini admin dapat melihat ringkasan metrik kesehatan: total pasien terdaftar, total riwayat pemeriksaan, serta indikator parameter lab kritis seperti pasien dengan kadar gula darah tinggi, asam urat tinggi, dan kolesterol tinggi.<br><br>
                Indikator ini dievaluasi otomatis oleh algoritma sistem berdasarkan standar referensi medis klinik: gula darah puasa batas 120, sewaktu batas 200, kolesterol batas 200, serta asam urat yang disesuaikan jenis kelamin pasien."
            </div>
        </div>
    </div>

    <!-- SCENE 4 -->
    <div class="scene">
        <div class="scene-header">SCENE 4: Sesi Admin - Manajemen Data Pasien (CRUD)</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Buka menu 'Data Pasien' (/patients) -> Tunjukkan search bar & pagination -> Klik tombol 'Tambah Pasien' (/patients/create) -> Buka salah satu 'Detail Pasien'.</div>
            <div class="speech-box">
                "Berikutnya adalah modul Data Pasien. Modul ini menyediakan pencarian instan dan pagination terstruktur. Ketika admin menambahkan data pasien baru, sistem secara otomatis membuatkan akun user ber-role pasien dengan password default agar pasien tersebut nantinya dapat masuk ke portal pasien mandiri. Kita juga bisa melihat rekam medis lengkap perorangan pada halaman Detail Pasien."
            </div>
        </div>
    </div>

    <!-- SCENE 5 -->
    <div class="scene">
        <div class="scene-header">SCENE 5: Sesi Admin - Pencatatan & Monitoring Pemeriksaan</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Buka menu 'Pemeriksaan' (/examinations) -> Klik 'Tambah Pemeriksaan' -> Perlihatkan form input hasil tes lab -> Tunjukkan badge Normal/Tinggi pada tabel.</div>
            <div class="speech-box">
                "Masuk ke fitur inti: Data Pemeriksaan Laboratorium. Admin dapat memilih nama pasien, menginput tanggal periksa, memilih kategori gula darah puasa atau sewaktu, serta kadar kolesterol dan asam urat. Begitu disimpan, sistem otomatis mengklasifikasikan nilai tersebut dengan badge indikator warna hijau untuk Normal dan merah untuk Tinggi, sehingga risiko komplikasi dapat terdeteksi lebih cepat."
            </div>
        </div>
    </div>

    <!-- SCENE 6 -->
    <div class="scene">
        <div class="scene-header">SCENE 6: Sesi Admin - Laporan & Export Data (PDF & Excel)</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Buka menu 'Laporan' (/reports) -> Coba filter tanggal atau nama -> Klik tombol 'Download PDF' -> Klik tombol 'Download Excel' -> Perlihatkan file yang terunduh.</div>
            <div class="speech-box">
                "Untuk pelaporan berkala dan arsip klinik, sistem menyediakan modul Laporan Pemeriksaan. Admin dapat menyaring data berdasarkan rentang tanggal maupun nama pasien. Data hasil filter dapat langsung diekspor dalam 1-klik ke format PDF cetak resmi melalui DomPDF, maupun format Excel spreadsheet untuk analisis data lanjutan."
            </div>
        </div>
    </div>

    <!-- SCENE 7 -->
    <div class="scene">
        <div class="scene-header">SCENE 7: Sesi Pasien - Login Mandiri & Portal Pasien</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Logout dari Admin -> Login sebagai Pasien (pasien1@kemang.test / password123) -> Masuk ke /portal-pasien.</div>
            <div class="speech-box">
                "Sekarang kita beralih ke sudut pandang Pasien. Saya logout dari admin dan masuk menggunakan akun pasien. Sistem keamanan middleware langsung mengarahkan pasien ke Portal Pasien dan memblokir akses ke rute-rute administrasi.<br><br>
                Di portal ini, pasien dapat memantau kartu profil rekam medisnya dan melihat riwayat hasil pemeriksaan kesehatannya sendiri secara transparan lengkap dengan catatan dan status indikator lab."
            </div>
        </div>
    </div>

    <!-- SCENE 8 -->
    <div class="scene">
        <div class="scene-header">SCENE 8: Sesi Pasien - Pengajuan Koreksi Data Lab</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Scroll ke form 'Ajukan Permintaan Koreksi' di /portal-pasien -> Pilih tanggal pemeriksaan -> Ketik alasan perbaikan data -> Klik 'Kirim Permintaan'.</div>
            <div class="speech-box">
                "Jika pasien menemukan ketidaksesuaian antara hasil fisik laboratorium dengan data yang terinput, pasien dapat memanfaatkan fitur 'Permintaan Koreksi'. Pasien cukup memilih pemeriksaan terkait dan menuliskan keterangannya. Sistem juga memiliki proteksi pencegahan tiket duplikat jika permohonan sebelumnya masih dalam status Pending."
            </div>
        </div>
    </div>

    <!-- SCENE 9 -->
    <div class="scene">
        <div class="scene-header">SCENE 9: Sesi Admin - Verifikasi & Tindak Lanjut Koreksi</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Aksi di Layar:</strong> Logout Pasien -> Login kembali sebagai Admin -> Buka menu 'Permintaan Koreksi' (/admin-permintaan-koreksi) -> Tunjukkan tiket baru -> Ubah status (Disetujui/Ditolak) & isi catatan admin -> Simpan.</div>
            <div class="speech-box">
                "Kembali ke akun Administrator, admin membuka menu 'Permintaan Koreksi'. Tiket yang dikirim pasien tadi langsung muncul untuk diverifikasi. Admin dapat mencocokkan dengan arsip fisik dan memberikan keputusan apakah pengajuan Disetujui atau Ditolak beserta catatan tindak lanjutnya. Alur ini memastikan integritas dan akurasi rekam medis tetap terjaga."
            </div>
        </div>
    </div>

    <!-- SCENE 10 -->
    <div class="scene">
        <div class="scene-header">SCENE 10: Penutup & Kesimpulan (Closing)</div>
        <div class="scene-body">
            <div class="guide-item"><strong>Tampilan Layar:</strong> Dashboard Admin atau Webcam penuh.</div>
            <div class="speech-box">
                "Demikian seluruh demonstrasi sistem KEMANG HEALTH, mulai dari Autentikasi, Dark/Light Mode, Mailpit SMTP, Manajemen Data Pasien, Klasifikasi Indikator Laboratorium, Export PDF dan Excel, hingga Portal Pasien dan Validasi Koreksi Data.<br><br>
                Aplikasi ini diharapkan dapat meningkatkan efisiensi operasional fasilitas kesehatan dan kenyamanan pasien. Terima kasih banyak atas perhatian Bapak/Ibu dosen. Mohon maaf atas segala kekurangan.<br><br>
                Wabillahi taufiq wal hidayah, Wassalamu'alaikum Warahmatullahi Wabarakatuh."
            </div>
        </div>
    </div>

    <div class="footer">
        Dokumen Panduan Presentasi KEMANG HEALTH &bull; Dibuat otomatis untuk kemudahan rekaman
    </div>

</body>
</html>
