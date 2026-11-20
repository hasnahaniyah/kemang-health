# Modul Portal Pasien

## Tujuan dan akses

Portal memberikan akses baca untuk pasien yang sudah login. Route `GET /portal-pasien` diproteksi middleware `auth` dan `role:pasien`. Pengambilan data dilakukan dari `PatientPortalController` berdasarkan user yang sedang login, bukan berdasarkan ID pasien dari URL atau input browser.

## Manual penggunaan pasien

1. Masuk menggunakan akun pasien yang terhubung dengan profil pasien.
2. Setelah login, sistem mengarahkan ke portal (`/portal-pasien`).
3. Bagian **Profil Saya** menampilkan nomor rekam medis, nama, jenis kelamin, tanggal lahir, nomor HP, dan alamat.
4. Bagian **Riwayat Pemeriksaan Saya** menampilkan tanggal, hasil gula darah, asam urat, kolesterol, dan catatan. Data terbaru muncul lebih dahulu.
5. Gunakan tombol **Keluar** untuk mengakhiri sesi.

## Perilaku dan batasan

- Portal memilih profil dengan `user_id` sama dengan ID akun aktif.
- Jika akun pasien belum terhubung ke profil, response adalah 404 dengan pesan data tidak ditemukan.
- Riwayat yang ditampilkan dibatasi ke `patient_id` milik profil tersebut.
- Portal hanya menampilkan data milik akun yang login dan mendukung permintaan koreksi pemeriksaan milik pasien tersebut.
- Permintaan koreksi duplikat diblokir selama status permintaan masih pending atau diproses.
- Tidak ada parameter URL untuk memilih pasien lain.
- Tampilan portal pasien dilengkapi tombol toggle **Dark & Light Mode** yang tersinkronisasi dengan preferensi sistem serta tema aplikasi global melalui `localStorage`.

## UML - pemuatan portal

```mermaid
sequenceDiagram
    actor Pasien
    participant Browser
    participant Auth
    participant PatientPortalController
    participant DB
    Pasien->>Browser: Buka portal setelah login
    Browser->>Auth: GET /portal-pasien
    Auth->>Auth: Periksa session dan role pasien
    Auth->>PatientPortalController: Teruskan request
    PatientPortalController->>DB: Cari Patient berdasarkan user_id aktif
    alt Profil tidak ditemukan
        DB-->>PatientPortalController: Kosong
        PatientPortalController-->>Browser: HTTP 404
    else Profil ditemukan
        DB-->>PatientPortalController: Profil pasien
        PatientPortalController->>DB: Ambil pemeriksaan untuk patient_id tersebut
        DB-->>PatientPortalController: Riwayat terbaru
        PatientPortalController-->>Browser: Render profil dan riwayat
    end
```

## Route terkait

- `GET /portal-pasien` (`patient.portal`), hanya `auth` dan `role:pasien`.
- `POST /logout`, dipakai tombol keluar di portal.