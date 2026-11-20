# Modul Model Data

## Tujuan

Modul ini menjelaskan struktur penyimpanan dan hubungan Eloquent yang dipakai oleh autentikasi, data pasien, pemeriksaan, dashboard, dan portal pasien. Definisi skema berada di migration `database/migrations`; model berada di `app/Models`.

## Entitas dan relasi

```mermaid
classDiagram
    class User {
        +id
        +name
        +email
        +password
        +role
    }
    class Patient {
        +id
        +user_id
        +no_rm
        +nama_pasien
        +jenis_kelamin
        +tanggal_lahir
        +no_hp
        +alamat
        +examinations()
    }
    class Examination {
        +id
        +patient_id
        +tanggal_periksa
        +jenis_gula_darah
        +gula_darah
        +asam_urat
        +kolesterol
        +catatan
        +patient()
    }
    Patient "0..*" --> "0..1" User : user_id nullable
    Patient "1" --> "0..*" Examination : hasMany
    Examination "*" --> "1" Patient : belongsTo
```

- `User`: akun autentikasi Laravel; `role` digunakan untuk membedakan `admin` dan `pasien`. Password disembunyikan dari serialisasi dan di-hash.
- `Patient`: profil pasien, `no_rm` unik; `user_id` nullable dan foreign key memakai `nullOnDelete`.
- `Examination`: satu baris hasil milik satu pasien; foreign key `patient_id` memakai `cascadeOnDelete`.
- Relasi Eloquent yang tersedia eksplisit: `Patient::examinations()` dan `Examination::patient()`. Model User saat ini belum mendefinisikan relasi Eloquent ke Patient.

## Manual penggunaan bagi pengembang

1. Untuk memuat pemeriksaan bersama pasien gunakan relasi `Examination::with('patient')`, seperti pada daftar pemeriksaan dan dashboard.
2. Untuk menampilkan riwayat portal, batasi pemeriksaan berdasarkan `patient_id` dari profil milik user aktif; jangan menerima `patient_id` bebas dari pengguna portal.
3. Gunakan migration untuk mengubah skema; jangan hanya mengubah `$fillable`.
4. Field yang akan diisi melalui `create` atau `update` harus diselaraskan antara validasi request, `$fillable`, migration, dan form.
5. Ingat bahwa kolom angka pada migration dapat nullable, sedangkan form/controller pemeriksaan saat ini menuntut ketiga hasil terisi.
6. Sebelum mengubah penghapusan pasien, evaluasi konsekuensi cascade terhadap seluruh riwayat pemeriksaan.

## Manual operasi database

- Terapkan perubahan skema dengan `php artisan migrate`.
- Seeder contoh tersedia melalui `php artisan db:seed --class=HealthSeeder`; seeder ini menambahkan data dummy dan belum dipanggil otomatis oleh `DatabaseSeeder`. Gunakan hanya pada database pengembangan/pengujian kosong dan jangan jalankan berulang tanpa membersihkan data secara terencana.
- Migration membuat relasi akun-pasien opsional; tidak semua baris patient otomatis mempunyai user kecuali dibuat melalui alur admin sekarang.

## UML - siklus penyimpanan pemeriksaan

```mermaid
sequenceDiagram
    participant Controller
    participant Examination
    participant Patient
    participant Database
    Controller->>Database: Validasi patient_id tersedia
    Controller->>Examination: create/update atribut tervalidasi
    Examination->>Database: Simpan patient_id dan hasil
    Database-->>Examination: Baris pemeriksaan
    Examination->>Patient: patient() / eager load
    Patient-->>Controller: Profil pasien terkait
```