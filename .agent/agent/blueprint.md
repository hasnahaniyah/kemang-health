# KEMANG HEALTH
### Sistem Informasi Monitoring Kesehatan

KEMANG HEALTH merupakan aplikasi berbasis web yang dirancang untuk membantu pengelolaan data pasien, pencatatan hasil pemeriksaan kesehatan, serta monitoring hasil pemeriksaan pasien secara terstruktur.

Aplikasi ini memiliki dua pengguna utama, yaitu Admin dan Pasien. Admin dapat mengelola data pasien, mencatat hasil pemeriksaan, melihat statistik, membuat laporan, serta menangani permintaan koreksi data. Pasien dapat melihat profil, riwayat pemeriksaan, dan mengajukan permintaan koreksi jika terdapat data yang perlu diperiksa kembali.

---

## 1. Tujuan Aplikasi

KEMANG HEALTH dibuat untuk mempermudah proses pengelolaan dan monitoring data kesehatan pasien melalui sistem berbasis web, sehingga data pemeriksaan dapat tersimpan, dikelola, dan diakses sesuai hak akses pengguna.

## 2. Fitur Aplikasi

### Admin
- Login, lupa/reset password, ubah password, dan logout.
- Dashboard statistik kesehatan.
- Mengelola data pasien (CRUD, pencarian, pagination, dan detail).
- Mengelola data pemeriksaan.
- Melihat hasil monitoring kesehatan.
- Mengakses laporan pemeriksaan.
- Filter laporan berdasarkan tanggal dan nama pasien.
- Download laporan dalam format PDF dan Excel.
- Melihat dan mengelola permintaan koreksi dari pasien.

### Pasien
- Login dan logout.
- Melihat profil pasien.
- Melihat riwayat pemeriksaan.
- Melihat indikator hasil pemeriksaan.
- Mengirim permintaan koreksi data pemeriksaan, dengan perlindungan permintaan aktif duplikat.

## 3. Monitoring Kesehatan

Aplikasi menampilkan indikator hasil pemeriksaan berdasarkan batas referensi yang digunakan dalam aplikasi.

| Pemeriksaan | Keterangan |
|---|---|
| Gula darah puasa | Normal di bawah 120 mg/dL |
| Gula darah sewaktu | Normal di bawah 200 mg/dL |
| Asam urat laki-laki | Normal di bawah 7 mg/dL |
| Asam urat perempuan | Normal di bawah 6 mg/dL |
| Kolesterol | Normal di bawah 200 mg/dL |

Indikator Normal dan Tinggi merupakan batas referensi aplikasi untuk keperluan monitoring dan bukan diagnosis medis.

## 4. Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Composer
- XAMPP
- Visual Studio Code

## 5. Hak Akses Pengguna

### Admin
Admin memiliki akses untuk mengelola data pasien, data pemeriksaan, dashboard statistik, laporan, dan permintaan koreksi.

### Pasien
Pasien hanya dapat mengakses portal pasien yang berisi profil dan riwayat pemeriksaan miliknya serta mengirim permintaan koreksi data.

## 6. Struktur Fitur Sistem

- Authentication (Login dan Logout)
- Dashboard
- Data Pasien
- Data Pemeriksaan
- Laporan Pemeriksaan
- Portal Pasien
- Permintaan Koreksi
- Monitoring Hasil Pemeriksaan

## 7. Cara Menjalankan Aplikasi

### Persyaratan
- PHP
- Composer
- MySQL
- Laravel

### Langkah menjalankan aplikasi

1. Clone atau salin project KEMANG HEALTH ke komputer.

2. Buka terminal pada folder project.

3. Install dependency:

   ```bash
   composer install