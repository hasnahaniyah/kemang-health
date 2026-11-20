# Modul Autentikasi dan Akses

## Tujuan

Mengautentikasi pengguna melalui session web dan mengarahkan pengguna ke halaman sesuai role `admin` atau `pasien`. Implementasi berada di `AuthController`, `RoleMiddleware`, `routes/web.php`, dan alias middleware di `app/Http/Kernel.php`.

## Peran dan halaman

| Pengguna | Setelah login | Route yang diizinkan |
|---|---|---|
| Admin | `/dashboard` | Dashboard, pasien, pemeriksaan |
| Pasien | `/portal-pasien` | Portal pasien |
| Belum login | Halaman login | Tidak dapat membuka route di grup `auth` |

Role harus persis `admin` atau `pasien`. Role lain tidak dapat melanjutkan sesi melalui proses login yang tersedia.

## Manual penggunaan

1. Buka `/` atau `/login`.
2. Masukkan email dan password akun yang sudah dibuat Admin atau disediakan lingkungan pengujian.
3. Pilih **Login**. Jika data salah, periksa pesan validasi/kredensial dan coba kembali.
4. Setelah berhasil, sistem mengarahkan Admin ke dashboard dan Pasien ke portalnya.
5. Pilih **Keluar** untuk mengakhiri sesi. Logout menggunakan POST dan hanya tersedia saat sudah login.

Untuk pemeliharaan, lindungi halaman dengan grup `auth`, lalu kelompokkan route khusus Admin menggunakan `role:admin` dan portal menggunakan `role:pasien`. Jangan menganggap menyembunyikan tombol pada UI sebagai pengganti otorisasi server.

## Perilaku dan batasan

- Form login memvalidasi email dan password yang wajib diisi; Laravel memeriksa password terhadap hash pengguna.
- Sesi diregenerasi sesudah autentikasi berhasil.
- Kredensial salah menghasilkan pesan kesalahan tanpa memulai sesi.
- Role tidak dikenal akan di-logout, session di-invalidate dan token CSRF diregenerasi.
- Middleware role menolak akses yang tidak sesuai dengan HTTP 403.
- Tersedia fitur ganti password bagi pengguna login dan fitur lupa/reset password melalui email. Login dibatasi 5 percobaan per menit.
- Fitur email reset password terintegrasi dengan **Mailpit** (SMTP port `1025`, Web UI port `8025`). Pengembang atau penguji dapat menjalankan [start-mailpit.bat](file:///d:/Laravel/kemang-health/start-mailpit.bat) dan melihat email masuk di `http://localhost:8025`.
- Tampilan form autentikasi (`login.blade.php`, `forgot-password.blade.php`, `reset-password.blade.php`) menggunakan tema modern health-tech glassmorphism dengan tipografi Plus Jakarta Sans, ambient glow, dan input wrapper dengan ikon SVG.
- Halaman login dilengkapi **Dark & Light Mode Switcher** adaptif yang otomatis mengikuti preferensi sistem OS pengguna (`prefers-color-scheme`) serta mendukung toggle manual dengan persistensi state di `localStorage`.

## UML - alur login

```mermaid
sequenceDiagram
    actor Pengguna
    participant Browser
    participant AuthController
    participant Auth
    participant RoleMiddleware
    Pengguna->>Browser: Isi email dan password
    Browser->>AuthController: POST /login
    AuthController->>Auth: attempt(credentials)
    alt Kredensial salah
        Auth-->>AuthController: Gagal
        AuthController-->>Browser: Kembali dengan pesan error
    else Kredensial benar
        Auth-->>AuthController: User terautentikasi
        AuthController->>Browser: Regenerasi session
        alt role admin
            AuthController-->>Browser: Redirect /dashboard
        else role pasien
            AuthController-->>Browser: Redirect /portal-pasien
        else role tidak dikenal
            AuthController->>Auth: Logout dan invalidate session
            AuthController-->>Browser: Redirect login dengan error
        end
    end
    Browser->>RoleMiddleware: Akses route terproteksi
    RoleMiddleware-->>Browser: Lanjutkan atau HTTP 403
```

## Route terkait

- `GET /`, `GET /login`: tampilkan form login.
- `POST /login`: proses login.
- `POST /logout`: logout dengan middleware `auth`.
- Route dashboard/pasien/pemeriksaan: `auth` ditambah `role:admin`.
- Route portal: `auth` ditambah `role:pasien`.