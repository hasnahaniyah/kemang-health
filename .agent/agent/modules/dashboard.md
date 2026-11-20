# Modul Dashboard

## Tujuan dan akses

Dashboard adalah halaman ringkasan operasional untuk Admin, tersedia di `GET /dashboard` dengan middleware `auth` dan `role:admin`. Controller mengambil jumlah pasien, jumlah pemeriksaan, daftar pemeriksaan terkini, serta ringkasan nilai berdasarkan ambang yang tertanam di kode.

## Manual penggunaan Admin

1. Login dengan akun ber-role Admin.
2. Setelah berhasil login, dashboard terbuka otomatis; dapat juga dibuka di `/dashboard`.
3. Tinjau total pasien dan total pemeriksaan.
4. Tinjau daftar pemeriksaan beserta nama pasien dan hasilnya.
5. Tinjau hitungan kolesterol, asam urat, dan gula darah di atas ambang aplikasi.
6. Untuk mengubah sumber angka, kelola data pasien/pemeriksaan melalui modul masing-masing.

## Rumus yang berjalan saat ini

| Ringkasan | Perhitungan |
|---|---|
| Total pasien | Jumlah baris `patients` |
| Total pemeriksaan | Jumlah baris `examinations` |
| Kolesterol tinggi | `kolesterol >= 200` |
| Kolesterol normal | `kolesterol < 200` |
| Asam urat tinggi | `asam_urat >= 6` jika jenis kelamin `Perempuan`; selain itu `>= 7` |
| Gula darah tinggi | `gula_darah >= 120` untuk `puasa`; selain itu `>= 200` |

Daftar dimuat dengan relasi pasien dan diurutkan terbaru berdasarkan `tanggal_periksa`. Filter tanggal, pencarian server-side, ekspor, serta konfigurasi ambang belum tersedia. Nilai yang sama dengan ambang sudah masuk kategori Tinggi. Hitungan ambang adalah perilaku program dan bukan diagnosis/anjuran medis.

## UML - pemuatan ringkasan

```mermaid
sequenceDiagram
    actor Admin
    participant Browser
    participant DashboardController
    participant DB
    Admin->>Browser: Buka dashboard
    Browser->>DashboardController: GET /dashboard
    DashboardController->>DB: Hitung pasien dan pemeriksaan
    DashboardController->>DB: Ambil daftar pemeriksaan + relasi pasien
    DashboardController->>DashboardController: Kelompokkan nilai dengan ambang kode
    DashboardController-->>Browser: Render kartu ringkasan dan daftar
```

## Tampilan dan UI Terkini
Layout utama Admin menggunakan template [app.blade.php](file:///d:/Laravel/kemang-health/resources/views/layouts/app.blade.php) yang dilengkapi sidebar modern berdesain glassmorphism, ikon vektor SVG presisi, state active dengan gradient indigo-violet, serta widget indikator status koneksi sistem klinik. Seluruh layout admin terintegrasi dengan **Global Dark & Light Mode Switcher** adaptif di topbar yang menyelaraskan tema dengan preferensi sistem dan persistensi `localStorage`.

## Route terkait

- `GET /dashboard` (`dashboard`), hanya Admin.
- Pengelolaan data sumber dilakukan melalui route `/patients` dan `/examinations`.