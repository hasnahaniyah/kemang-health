# Modul Pemeriksaan

## Tujuan dan akses

Modul ini mencatat dan mengelola hasil gula darah, asam urat, dan kolesterol pasien. Semua route pemeriksaan saat ini dibatasi untuk pengguna terautentikasi ber-role `admin`. Pasien hanya dapat membaca riwayatnya melalui portal pasien.

## Manual penggunaan Admin

1. Login sebagai Admin dan buka menu Pemeriksaan (`/examinations`).
2. Pilih **Tambah Pemeriksaan** (`/examinations/create`).
3. Pilih pasien terdaftar dan masukkan tanggal pemeriksaan.
4. Pilih jenis gula darah `Puasa` atau `Sewaktu`; isi hasil gula darah, asam urat, dan kolesterol dalam mg/dL. Catatan bersifat opsional.
5. Pilih **Simpan Pemeriksaan**. Jika validasi berhasil, hasil baru muncul pada daftar.
6. Gunakan **Edit** pada daftar untuk mengubah pasien, tanggal, jenis/hasil, atau catatan; simpan perubahan.
7. Gunakan **Hapus** dan konfirmasi untuk menghapus satu hasil.

## Validasi dan perilaku

- Pasien harus sudah ada.
- Tanggal pemeriksaan wajib berupa tanggal valid.
- `jenis_gula_darah` hanya menerima `puasa` atau `sewaktu`.
- Ketiga nilai hasil wajib numerik dan minimal nol pada controller.
- Catatan boleh kosong atau berupa teks.
- Daftar pemeriksaan diurutkan berdasarkan tanggal terbaru dan memuat relasi pasien.
- Daftar mendukung pencarian serta pagination server-side dengan nomor urut yang berlanjut antarhalaman.
- Tombol Previous/Next dan nomor halaman menggunakan tampilan berukuran konsisten.
- Nama pasien serta tombol Detail, Edit, dan Hapus ditampilkan tebal, konsisten dengan daftar pasien.
- Kolom hasil pada migration bersifat nullable, tetapi alur form/controller saat ini mewajibkan nilai ketiganya.
- Penghapusan pasien menghapus pemeriksaan terkait melalui constraint database cascade.

## UML - pencatatan dan akses riwayat

```mermaid
sequenceDiagram
    actor Admin
    participant Browser
    participant ExaminationController
    participant DB
    Admin->>Browser: Buka form pemeriksaan
    Browser->>ExaminationController: GET /examinations/create
    ExaminationController->>DB: Ambil daftar pasien
    DB-->>Browser: Tampilkan pilihan pasien
    Admin->>Browser: Isi hasil dan simpan
    Browser->>ExaminationController: POST /examinations
    ExaminationController->>ExaminationController: Validasi pasien, tanggal, jenis, hasil
    ExaminationController->>DB: Buat Examination untuk patient_id
    ExaminationController-->>Browser: Redirect ke daftar + pesan sukses
    Admin->>Browser: Edit atau hapus hasil
    Browser->>ExaminationController: PUT/DELETE /examinations/{id}
    ExaminationController->>DB: Update atau delete hasil
```

## Route terkait

- `GET /examinations`, `GET /examinations/create`, `POST /examinations`
- `GET /examinations/{id}/edit`, `PUT /examinations/{id}`, `DELETE /examinations/{id}`