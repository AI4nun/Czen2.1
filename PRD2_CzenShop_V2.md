# Product Requirements Document — CzenShop Versi 2

- **Versi dokumen:** PRD 2.0 (pemutakhiran PRD 1.0)
- **Versi produk:** Versi 2 / Iterasi 2
- **Repositori:** https://github.com/AI4nun/Czen2.1.git
- **Commit diverifikasi:** `9977f33bb1929bd43da5b14ffa836b977cdfdbb5`
- **Status:** Versi serah terima

## 1. Ringkasan perubahan
Versi 2 mempertahankan 73 kebutuhan Versi 1 dan menambahkan enam kebutuhan dari empat catatan evaluasi R-01–R-04. Total akhir: **79 kebutuhan, 12 modul, 10 entitas, 34 use case**.

## 2. Baseline yang diwarisi
Seluruh kebutuhan dan NFR pada [PRD1_CzenShop_V1.md](./PRD1_CzenShop_V1.md) tetap berlaku kecuali `Payment_Billing_Tax_K-35`: penyimpanan kolom lama boleh dipertahankan untuk kompatibilitas, tetapi isian NPWP/VAT dan PEC tidak lagi tampil.

## 3. Kebutuhan tambahan
| Kode | Modul | Perubahan | Sumber | Kriteria penerimaan |
|---|---|---|---|---|
| `Payment_QRIS_Primary_K-00` | M-12 | QRIS tampil pertama dan aktif bawaan | R-01 | QRIS tampil pertama dan aktif bawaan; perubahan terlihat pada UI dan/atau basis data tanpa merusak fungsi Versi 1. |
| `Payment_Tax_Removal_K-00.1` | M-06 | NPWP/VAT dan PEC dihapus dari formulir | R-01 | NPWP/VAT dan PEC dihapus dari formulir; perubahan terlihat pada UI dan/atau basis data tanpa merusak fungsi Versi 1. |
| `Booth_Frame_Theme_K-00.2` | M-09 | Frame disaring berdasarkan tema | R-02 | Frame disaring berdasarkan tema; perubahan terlihat pada UI dan/atau basis data tanpa merusak fungsi Versi 1. |
| `Booking_OneStep_K-00.3` | M-10 | Tanggal dan jam pada satu formulir | R-03 | Tanggal dan jam pada satu formulir; perubahan terlihat pada UI dan/atau basis data tanpa merusak fungsi Versi 1. |
| `Admin_Photobooth_Result_K-00.4` | M-11 | Galeri hasil untuk admin, unduh/cetak ulang | R-04 | Galeri hasil untuk admin, unduh/cetak ulang; perubahan terlihat pada UI dan/atau basis data tanpa merusak fungsi Versi 1. |
| `Booth_Save_Result_K-00.5` | M-09 | Simpan strip ke photobooth_results | R-04 | Simpan strip ke photobooth_results; perubahan terlihat pada UI dan/atau basis data tanpa merusak fungsi Versi 1. |

## 4. Kriteria penerimaan revisi
- **R-01:** tombol/tab QRIS berada sebelum kartu dan aktif saat `/payment` dibuka; elemen pajak tidak ada.
- **R-02:** `#frameThemeFilter` tersedia dan frame yang tampil sesuai tema.
- **R-03:** `#bkDate` dan `#bkSlots` berada pada tampilan/formulir yang sama.
- **R-04:** tabel `photobooth_results` tersedia; hasil dapat disimpan; admin dapat melihat dan mengunduhnya.

## 5. Data dan keamanan
Entitas baru `photobooth_results` memiliki id, created_by, title, image, timestamps. Endpoint galeri dan penyimpanan harus dilindungi role admin. Data gambar base64 perlu batas ukuran dan validasi MIME; penggunaan object storage disarankan untuk produksi.

## 6. Strategi regresi
Ulangi seluruh 73 skenario Versi 1 dan enam skenario baru. Pisahkan laporan Laravel Dusk (UI) dari Postman/Newman (API). Bukti asli harus menyertakan commit, waktu, output mentah, tangkapan layar, video, dan SHA-256.

## 7. Risiko terbuka
OAuth Google memerlukan kredensial pihak ketiga; QRIS/kartu masih simulasi; pratinjau gambar base64 dapat lambat; kamera/print bergantung perangkat; deployment produksi di luar ruang lingkup.
