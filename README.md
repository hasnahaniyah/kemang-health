# KEMANG HEALTH

**Sistem Informasi Monitoring Kesehatan**

KEMANG HEALTH adalah aplikasi web berbasis Laravel untuk mengelola data pasien, mencatat hasil pemeriksaan kesehatan, menampilkan indikator monitoring, membuat laporan, dan mengelola permintaan koreksi data.

Aplikasi menyediakan dua peran pengguna:

- **Admin** — mengelola pasien dan pemeriksaan, melihat dashboard serta laporan, dan memproses permintaan koreksi.
- **Pasien** — melihat profil dan riwayat pemeriksaan miliknya serta mengajukan permintaan koreksi.

> Indikator Normal dan Tinggi pada aplikasi merupakan batas referensi monitoring, bukan diagnosis medis.

## Daftar Isi

- [Fitur](#fitur)
- [Batas Referensi](#batas-referensi)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Konfigurasi Database](#konfigurasi-database)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Akun Pengujian](#akun-pengujian)
- [Perintah Pengujian](#perintah-pengujian)
- [Struktur Penting](#struktur-penting)
- [Hak Akses dan Route](#hak-akses-dan-route)
- [Keamanan](#keamanan)

## Fitur

### Admin

- Autentikasi login dan logout.
- Dashboard statistik pasien dan pemeriksaan.
- Manajemen data pasien: tambah, lihat, ubah, dan hapus.
- Manajemen pemeriksaan kesehatan.
- Monitoring hasil gula darah, asam urat, dan kolesterol.
- Laporan dengan filter tanggal dan nama pasien.
- Unduh laporan dalam format PDF dan Excel.
- Melihat serta memperbarui status permintaan koreksi pasien.

### Pasien

- Login dan logout.
- Melihat profil pasien yang terhubung dengan akun.
- Melihat riwayat pemeriksaan miliknya.
- Melihat jenis dan indikator hasil pemeriksaan.
- Mengajukan permintaan koreksi beserta pesan untuk admin.

## Batas Referensi

| Pemeriksaan | Nilai Normal pada Aplikasi | Nilai Tinggi pada Aplikasi |
|---|---:|---:|
| Gula darah puasa | < 120 mg/dL | ≥ 120 mg/dL |
| Gula darah sewaktu | < 200 mg/dL | ≥ 200 mg/dL |
| Asam urat laki-laki | < 7 mg/dL | ≥ 7 mg/dL |
| Asam urat perempuan | < 6 mg/dL | ≥ 6 mg/dL |
| Kolesterol | < 200 mg/dL | ≥ 200 mg/dL |

Kategori indikator dapat bervariasi sesuai jenis gula darah dan jenis kelamin pasien.

## Teknologi

- Laravel 10
- PHP 8.1 atau lebih baru
- MySQL
- Blade Template
- HTML, CSS, dan JavaScript
- Laravel DomPDF
- Maatwebsite/Laravel Excel
- Composer
- Node.js, npm, dan Vite

## Persyaratan

Pastikan perangkat telah memiliki:

- PHP 8.1 atau lebih baru
- Composer
- MySQL atau MariaDB
- Node.js dan npm
- Ekstensi PHP yang dibutuhkan Laravel
- XAMPP atau lingkungan server lokal lainnya

## Instalasi

1. Masuk ke direktori proyek:

   ```bash
   cd kemang-health
   ```

2. Install dependency PHP:

   ```bash
   composer install
   ```

3. Install dependency frontend:

   ```bash
   npm install
   ```

4. Buat file konfigurasi lingkungan:

   ```powershell
   Copy-Item .env.example .env
   ```

   Pada Linux/macOS gunakan:

   ```bash
   cp .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

## Konfigurasi Database

1. Aktifkan Apache dan MySQL.
2. Buat database MySQL, misalnya `kemang_health`.
3. Sesuaikan bagian database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kemang_health
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan migrasi:

   ```bash
   php artisan migrate
   ```

5. Untuk mengisi data contoh, jalankan seeder:

   ```bash
   php artisan db:seed
   ```

   `DatabaseSeeder` menjalankan `HealthSeeder`, yang membuat 10 akun pasien dummy, data pemeriksaan contoh, dan satu akun admin. Jalankan satu kali pada database development/demo yang masih kosong; seeder tidak dirancang untuk dijalankan berulang kali. Data seeder ini **jangan dijalankan pada database produksi** karena membuat data dummy serta akun dengan password awal.

## Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Kemudian buka aplikasi:

```text
http://127.0.0.1:8000/login
```

Route `/` juga tersedia dan akan mengarahkan pengguna yang belum login ke halaman login. Pengguna yang sudah login diarahkan ke halaman sesuai role.

Untuk mengembangkan aset frontend secara aktif, jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

Untuk membuat aset produksi:

```bash
npm run build
```

## Akun Pengujian

Akun berikut tersedia setelah data contoh diisi melalui `php artisan db:seed` (`DatabaseSeeder` menjalankan `HealthSeeder`):

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@kemang.hasna` | `admin123` |
| Pasien | `pasien1@kemang.test` | `password123` |

Email pasien dummy tersedia hingga `pasien10@kemang.test` dengan password yang sama.

Akun pasien baru yang dibuat Admin menggunakan password awal `password123`.

## Perintah Pengujian

Membersihkan cache konfigurasi:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

Menjalankan pengujian PHPUnit:

```bash
php artisan test
```

Atau:

```bash
vendor/bin/phpunit
```

## Struktur Penting

```text
kemang-health/
├── app/
│   ├── Console/
│   │   └── Kernel.php
│   ├── Exports/
│   │   └── ExaminationExport.php       # Mapping laporan Excel
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── PatientController.php
│   │   │   ├── ExaminationController.php
│   │   │   ├── ReportController.php
│   │   │   ├── CorrectionRequestController.php
│   │   │   └── AdminCorrectionRequestController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php     # Pembatasan akses berdasarkan role
│   │   └── Kernel.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Patient.php
│   │   ├── Examination.php
│   │   └── CorrectionRequest.php
│   └── Providers/
│       └── ...                         # Service provider aplikasi
│
├── bootstrap/
│   └── app.php                         # Bootstrap framework Laravel
├── config/                             # Konfigurasi aplikasi, database, dan paket
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── *_create_users_table.php
│   │   ├── *_create_patients_table.php
│   │   ├── *_create_examinations_table.php
│   │   └── *_create_correction_requests_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── HealthSeeder.php            # Data akun dan pemeriksaan contoh
│
├── public/
│   ├── index.php                       # Entry point HTTP
│   └── .htaccess
├── resources/
│   ├── views/
│   │   ├── auth/login.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── layouts/app.blade.php
│   │   ├── patients/
│   │   ├── examinations/
│   │   ├── reports/
│   │   ├── patient-portal/
│   │   └── admin-correction-requests/
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php                         # Route autentikasi, admin, dan pasien
│   ├── api.php                         # Endpoint API bawaan Sanctum
│   └── console.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── .agent/agent/
│   ├── blueprint.md                    # Status dan cakupan implementasi
│   └── modules/                        # Dokumentasi modul aplikasi
├── .env.example                        # Contoh konfigurasi lingkungan
├── artisan                             # Perintah CLI Laravel
├── composer.json                       # Dependency backend dan command Composer
├── package.json                        # Dependency frontend dan script Vite
├── vite.config.js                      # Konfigurasi build frontend
└── README.md
```

## Hak Akses dan Route

| Peran | Akses utama |
|---|---|
| Belum login | `/login` |
| Admin | `/dashboard`, `/patients`, `/examinations`, `/reports`, `/admin-permintaan-koreksi` |
| Pasien | `/portal-pasien` |

Setiap route dikelompokkan menggunakan middleware autentikasi dan role:

- Route admin dilindungi oleh `auth` dan `role:admin`.
- Route pasien dilindungi oleh `auth` dan `role:pasien`.

Pengujian sistem dapat mencakup login, CRUD pasien dan pemeriksaan, filter serta unduh laporan, akses portal pasien, pengajuan koreksi, dan perubahan status koreksi oleh admin.

## Keamanan

- Login dibatasi 5 percobaan per menit.
- Session menggunakan HttpOnly dan SameSite Lax.
- Respons menambahkan header keamanan `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan `Permissions-Policy`.
- Password diubah melalui validasi password lama dan hashing Laravel.
- Fitur lupa password/reset password tersedia.
- Untuk HTTPS produksi, set `SESSION_SECURE_COOKIE=true` dan gunakan `APP_DEBUG=false`.
- Jangan commit file `.env`, gunakan database dengan akun non-root, dan gunakan backup rutin.

## Lisensi

Aplikasi ini dikembangkan sebagai proyek sistem informasi dan pembelajaran. Tidak ada lisensi distribusi khusus yang didefinisikan dalam proyek ini.
