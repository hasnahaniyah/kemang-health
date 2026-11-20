# Panduan Agent - KEMANG HEALTH

## Konteks wajib sebelum bekerja

- Sebelum mengubah kode, konfigurasi, atau dokumentasi proyek, baca `.agent/agent/blueprint.md`.
- Baca juga dokumen modul terkait di `.agent/agent/modules/` sebelum menyentuh modul tersebut. Blueprint membedakan perilaku yang sudah berjalan dari rencana; jangan mendokumentasikan rencana sebagai fitur aktif.

## Kewajiban dokumentasi

- Setiap perubahan yang menambah atau mengubah perilaku modul harus memperbarui atau membuat `.agent/agent/modules/{nama-module}.md` pada pekerjaan yang sama.
- Dokumen modul adalah manual penggunaan yang mencakup tujuan, peran/akses, alur penggunaan, validasi/perilaku penting, serta diagram UML Mermaid yang mencerminkan implementasi terkini.
- Jika satu perubahan menyentuh beberapa modul, perbarui setiap dokumen modul yang terdampak. Untuk modul baru, tambahkan dokumennya dan daftarkan di blueprint.
- Perbarui blueprint bila alur bisnis, batas sistem, status fitur, atau milestone berubah. Jangan mengubah status milestone rencana menjadi aktif sebelum benar-benar tersedia.
- Dokumentasikan perilaku aktual dan batasannya; jangan mengarang route, hak akses, alur, atau kapabilitas yang belum ada.

## Penyelesaian tugas

- Ikuti pola Laravel dan struktur proyek yang sudah ada.
- Jalankan pemeriksaan atau test yang relevan untuk perubahan kode dan sebutkan hasilnya.
- Jangan menaruh kredensial, data pasien nyata, atau rahasia lain dalam dokumentasi.