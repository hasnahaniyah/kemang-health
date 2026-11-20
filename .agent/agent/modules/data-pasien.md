# Modul Data Pasien

## Tujuan dan akses

Modul ini memungkinkan Admin mengelola profil pasien. Route di `routes/web.php` berada di dalam middleware `auth` dan `role:admin`; proses utama berada di `PatientController`. Pembuatan profil baru juga membuat akun login ber-role `pasien`.

## Manual penggunaan Admin

### Menambah pasien

1. Login sebagai Admin, lalu buka menu Data Pasien (`/patients`).
2. Pilih **Tambah Pasien** (`/patients/create`).
3. Isi nama, email unik, jenis kelamin (Laki-laki/Perempuan), tanggal lahir, nomor handphone, dan alamat.
4. Simpan. Jika lolos validasi, sistem membuat akun user dan profil pasien dalam satu transaksi, membuat nomor rekam medis, lalu kembali ke daftar dengan pesan berhasil.
5. Akun pasien baru memiliki role `pasien` dan password awal `password123` sesuai implementasi sekarang. Pastikan kebijakan penggantian password sebelum penggunaan nyata; jangan menaruh password atau data pasien nyata di dokumentasi.

### Melihat, mengubah, dan menghapus

- Buka `/patients` untuk melihat daftar terbaru.
- Pilih **Edit** untuk mengubah nama, jenis kelamin, tanggal lahir, nomor HP, dan alamat. Nomor rekam medis ditampilkan tetapi tidak dapat diubah dari form. Nama akun terkait ikut diperbarui.
- Pilih **Hapus** dan konfirmasi untuk menghapus profil beserta akun terkait. Penghapusan profil juga dapat menghapus pemeriksaan yang terhubung karena foreign key pemeriksaan menggunakan cascade delete.

## Validasi dan data

- Nama wajib berupa teks dengan maksimum 255 karakter.
- Email wajib valid dan harus belum digunakan pada tabel users saat pembuatan.
- Jenis kelamin wajib sesuai pilihan skema database.
- Tanggal lahir wajib valid; nomor HP dan alamat diwajibkan oleh controller.
- `no_rm` unik, dibuat dari awalan `RM` dan urutan berbasis jumlah pasien saat pembuatan.
- Pembuatan dan pengubahan nama profil/akun dibungkus dalam transaksi database.
- Daftar mendukung pencarian dan pagination server-side.
- Ringkasan total pasien menghitung seluruh rekam pasien, bukan hanya 10 data pada halaman aktif; pencarian tetap memfilter hasil daftar secara terpisah.
- Nomor urut tabel dihitung dari posisi data pada halaman aktif sehingga tetap berlanjut, bukan selalu dimulai dari 1.
- Tombol Previous/Next dan nomor halaman menggunakan tampilan pagination berukuran konsisten.
- Nama pasien serta tombol Detail, Edit, dan Hapus ditampilkan tebal agar konsisten dengan daftar pemeriksaan.
- Tersedia halaman detail pemeriksaan pasien.
- Password awal harus segera diganti pengguna melalui menu Ubah Password.

## UML - aktivitas pengelolaan pasien

```mermaid
sequenceDiagram
    actor Admin
    participant Browser
    participant PatientController
    participant DB
    Admin->>Browser: Buka daftar pasien
    Browser->>PatientController: GET /patients
    PatientController->>DB: Ambil pasien terbaru
    DB-->>Browser: Daftar pasien
    Admin->>Browser: Kirim form pasien baru
    Browser->>PatientController: POST /patients
    PatientController->>PatientController: Validasi input
    PatientController->>DB: BEGIN transaction
    PatientController->>DB: Buat User role pasien
    PatientController->>DB: Buat Patient dan no_rm
    PatientController->>DB: COMMIT
    PatientController-->>Browser: Redirect daftar + pesan sukses
    Admin->>Browser: Ubah atau hapus pasien
    Browser->>PatientController: PUT atau DELETE /patients/{id}
    PatientController->>DB: Simpan perubahan atau hapus profil/akun
```

## Route terkait

- `GET /patients`, `GET /patients/create`, `POST /patients`
- `GET /patients/{id}/edit`, `PUT /patients/{id}`, `DELETE /patients/{id}`