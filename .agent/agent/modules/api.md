# Modul API

## Status dan akses

API domain untuk pasien dan pemeriksaan belum tersedia. Route aplikasi saat ini hanya memuat endpoint bawaan `GET /api/user` di `routes/api.php`, dilindungi `auth:sanctum`. Middleware grup API menerapkan throttle dan route model binding standar.

## Manual penggunaan endpoint yang ada

1. Pastikan klien memperoleh token Sanctum secara sah dari mekanisme yang disediakan sistem/lingkungan yang mengintegrasikan aplikasi.
2. Kirim permintaan `GET /api/user` dengan header `Authorization: Bearer <token>`.
3. Jika token valid, endpoint mengembalikan representasi user terautentikasi, termasuk atribut yang tidak disembunyikan oleh model.
4. Jika tidak ada autentikasi yang diterima, endpoint ditolak oleh middleware autentikasi (umumnya HTTP 401).

**Batasan penting:** aplikasi ini belum menyediakan endpoint untuk menerbitkan token, membuat token, mengambil pasien, atau mengelola pemeriksaan. Login web berbasis session bukan dokumentasi bahwa token API dapat diterbitkan dari endpoint aplikasi.

Contoh bentuk request (gunakan token dari integrasi yang telah disetujui):

```http
GET /api/user HTTP/1.1
Accept: application/json
Authorization: Bearer <token>
```

## Pengembangan API selanjutnya

Sebelum menambah endpoint bisnis, sepakati kontrak dan versi API, cara autentikasi/pencabutan token, otorisasi kepemilikan data, validasi payload, format error, pagination, serta data pasien yang boleh dikembalikan. Jangan mengekspos data kesehatan hanya karena endpoint sudah berada di grup API.

## UML - request endpoint saat ini

```mermaid
sequenceDiagram
    actor Klien
    participant ApiRoute as GET /api/user
    participant Sanctum
    participant User
    Klien->>ApiRoute: Request dengan Bearer token
    ApiRoute->>Sanctum: auth:sanctum
    alt Token tidak valid/tidak ada
        Sanctum-->>Klien: Tolak request (unauthorized)
    else Token valid
        Sanctum->>User: Resolve user request
        User-->>ApiRoute: Pengguna terautentikasi
        ApiRoute-->>Klien: JSON pengguna
    end
```