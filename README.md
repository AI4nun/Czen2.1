# CZEN SHOP — Website Keramik & Y2K Photobooth (Full-Stack Laravel & MySQL / phpMyAdmin)

Website e-commerce dan photobooth interaktif **CZEN SHOP** yang telah dikonversi secara menyeluruh menjadi aplikasi **Full-Stack** menggunakan **Laravel PHP Framework** dan database **MySQL / MariaDB (kompatibel penuh dengan phpMyAdmin)**. Seluruh tampilan visual (UI/UX), tata letak, aset foto, ikon, dan fungsionalitas dipertahankan 100% persis seperti desain aslinya, dengan integrasi backend database SQL, sistem autentikasi lengkap (termasuk **Google Sign-In asli** via Laravel Socialite & Google Identity Services), REST API state sync, serta Admin Panel interaktif.

---

## 🌟 Fitur & Modul Utama

### 1. Frontend & Katalog Produk
- **Halaman Utama (Home)**: Hero banner, showcase 8 produk unggulan, section keunggulan produk/fitur, testimoni ulasan pelanggan dengan rating bintang interaktif, dan footer lengkap.
- **Katalog Produk (Product Discovery)**: Menampilkan seluruh 23 produk keramik foto dengan fitur pencarian live (*search filter*), pengurutan harga (*low to high / high to low*), status ketersediaan stok & jumlah terjual real-time, serta tombol toggle wishlist ❤️.
- **Detail Produk (Product Detail)**: Galeri multi-foto dengan navigasi thumbnail, pemilihan varian warna (Putih, Hitam, Merah, Biru), indikator stok dinamis per varian warna, pengaturan kuantitas, spesifikasi lengkap produk (Bahan, Tampilan, Dimensi, Berat), dan tombol Tambah ke Keranjang.

### 2. Keranjang & Alur Checkout Lengkap
- **Keranjang Belanja (Cart)**: Tambah, kurangi kuantitas, hapus item, kalkulasi subtotal otomatis, serta notifikasi badge keranjang di navbar.
- **Form Checkout & Alamat (Details)**: Input data kontak, alamat pengiriman lengkap dengan pilihan provinsi, catatan kurir, dan fitur **Autofill Otomatis** dari profil pengguna yang sedang login.
- **Pilihan Pengiriman (Shipping)**: Standard Shipping (Gratis), Express Shipping (15.000 IDR), dan Same Day Delivery (35.000 IDR).
- **Pembayaran (Payment)**: Pilihan metode pembayaran **Credit Card** (dengan auto-format nomor kartu & masa berlaku) dan **QRIS** (dengan scan QR Code interaktif yang terhubung ke e-wallet admin).
- **Bukti Pembayaran (Receipt)**: Nomor pesanan unik (`ORD-...`), ringkasan pesanan, rincian biaya, tombol cetak struk (`Print receipt`), dan otomatis tersimpan ke database pesanan admin.

### 3. Y2K Interactive Photobooth
- Live camera stream dengan mirrored video & flash effect.
- Pilihan layout foto: **4-Strip**, **6-Strip**, **2x2 Grid**, **1 Big Photo**, **4 Flat**.
- Beragam filter visual: Normal, B&W, Vintage, Cyber, Soft Glow, Vivid, Y2K Matrix, Warm Pastel, dll.
- Pilihan frame/template event: Valentine Pink, Birthday Gold, Christmas, Summer, Graduation, Baby Pastel, Retro Neon, dll.
- Stiker emoji dan teks custom yang dapat digeser, diputar, dan diubah ukurannya di canvas.
- Download hasil foto strip resolusi tinggi (.PNG).
- Sistem booking jadwal photobooth terintegrasi jam operasional (08:00 - 18:00) yang tersimpan ke database.

### 4. Autentikasi & Akun Pengguna (Google Sign-In Asli)
- **Login & Register**:
  - Login standar via email & password.
  - **Login Google OAuth Resmi** menggunakan `laravel/socialite` dan Google Identity Services.
  - Modal Lupa Sandi (*Forgot Password*).
- **Halaman Profil Pengguna**:
  - Tab **Pesanan Saya**: Riwayat pesanan dengan status (Pending, Paid, Shipped, Delivered, Cancelled).
  - Tab **Wishlist**: Daftar produk favorit yang disimpan dengan akses langsung ke detail produk.
  - Tab **Ulasan Saya**: Formulir pengiriman review & rating serta daftar review yang telah dikirim.
  - Tab **Info Akun**: Detail informasi akun dan tombol Edit Profil (nama, foto profil avatar, nomor HP, alamat).

### 5. Admin Panel (Dashboard & Manajemen Lengkap)
- **Dashboard Statistik**: Total Produk, Total Pesanan, Total Pengguna, Total Pendapatan, dan Saldo E-Wallet (QRIS).
- **Manajemen Produk**: CRUD produk lengkap (tambah produk baru, edit nama/harga/spesifikasi/deskripsi, upload foto produk, kelola varian warna & stok).
- **Manajemen Pesanan**: Lihat detail pesanan, ubah status pesanan (Pending, Paid, Shipped, Delivered, Cancelled), dan hapus pesanan.
- **Manajemen Pengguna**: Daftar user terdaftar, fitur blokir/buka blokir akun (*toggle block*), dan hapus user.
- **Manajemen Template Frame & Stiker**: Tambah dan hapus frame template custom serta stiker photobooth.
- **Jadwal Photobooth**: Manajemen booking sesi photobooth pelanggan (konfirmasi / pending / hapus).

---

## 🗄️ Struktur Database SQL (phpMyAdmin)

Database bernama `czen` dengan tabel-tabel berikut:
1. `users` — Data akun pengguna, Google ID, role administrator / user, dan profil.
2. `products` — Data 23 produk keramik foto, spesifikasi, varian warna, stok, dan penjualan.
3. `orders` — Data transaksi pemesanan, item belanja, alamat, ongkir, metode pembayaran, dan status.
4. `reviews` — Data ulasan & rating bintang pelanggan.
5. `photobooth_bookings` — Data jadwal booking photobooth pelanggan.
6. `wishlists` — Data produk favorit pengguna.
7. `frames` — Data template frame photobooth custom.
8. `stickers` — Data stiker photobooth custom.
9. `ewallets` — Data saldo dan mutasi transaksi e-wallet admin (QRIS).

### File SQL Database yang Tersedia:
- `czen_database.sql` (Root project & `/home/user/czen_database.sql` — Siap langsung diimport di phpMyAdmin, sudah termasuk statement `CREATE DATABASE IF NOT EXISTS czen` & `USE czen`).
- `database/czen.sql` (Salinan dump SQL di folder database).

---

## 🔑 Akun Default

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@czenshop.com` | `admin123` |
| **User Demo 1** | `ainun.naim@gmail.com` | `password123` |
| **User Demo 2** | `budi.santoso@gmail.com` | `password123` |
| **User Demo 3** | `user@czenshop.com` | `user123` |

---

## 🚀 Panduan Instalasi & Menjalankan

### Cara 1: Menggunakan XAMPP / Laragon & phpMyAdmin

1. **Pindahkan Folder Project**:
   Pindahkan folder `czen-laravel` ke direktori web server Anda (`htdocs` pada XAMPP atau `www` pada Laragon).

2. **Import Database di phpMyAdmin**:
   - Buka browser dan akses `http://localhost/phpmyadmin`.
   - Klik tab **Import**, klik **Choose File / Pilih File**, lalu pilih file `czen_database.sql`.
   - Klik tombol **Go / Kirim**. Database `czen`, seluruh tabel relasional, dan data awal (23 produk, admin, review, order) akan langsung terisi.

3. **Konfigurasi File `.env`**:
   Buka file `.env` di folder project dan sesuaikan kredensial database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=czen
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Konfigurasi Google Sign-In**:
   Untuk mengaktifkan Google OAuth resmi dari Google Cloud Console:
   - Buat OAuth 2.0 Client Credentials di [Google Cloud Console](https://console.cloud.google.com/apis/credentials).
   - Atur **Authorized Redirect URI** ke: `http://127.0.0.1:8000/auth/google/callback` (atau domain Anda).
   - Tambahkan credentials asli ke `.env` (jangan gunakan placeholder):
     ```env
     GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
     GOOGLE_CLIENT_SECRET=your-client-secret
     GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
     ```

5. **Jalankan Aplikasi**:
   Buka terminal di dalam folder project dan jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan serve
   ```
   Akses website di browser: `http://127.0.0.1:8000`

---

### Cara 2: Menjalankan via Terminal / Command Line

```bash
cd /home/user/czen-laravel

# Jalankan migrasi dan seeder database otomatis:
php artisan migrate:fresh --seed

# Jalankan server Laravel:
php artisan serve --host=0.0.0.0 --port=8000
```

---

## 📁 Struktur Folder Project

```
czen-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php          # Controller Halaman Utama
│   │   ├── ProductController.php       # Controller Katalog & Detail Produk
│   │   ├── CartController.php          # Controller Keranjang Belanja
│   │   ├── CheckoutController.php      # Controller Alur Checkout & Pembayaran
│   │   ├── PhotoboothController.php    # Controller Y2K Photobooth & Booking
│   │   ├── AuthController.php          # Controller Login, Register & Google Socialite Auth
│   │   ├── ProfileController.php       # Controller Profil, Wishlist & Ulasan
│   │   ├── AdminController.php         # Controller Admin Dashboard & CRUD
│   │   └── ApiController.php           # Controller REST API State Sync
│   └── Models/
│       ├── User.php
│       ├── Product.php
│       ├── Order.php
│       ├── Review.php
│       ├── PhotoboothBooking.php
│       ├── Wishlist.php
│       ├── Frame.php
│       ├── Sticker.php
│       └── Ewallet.php
├── database/
│   ├── migrations/                     # File Migrasi Struktur Database MySQL
│   ├── seeders/DatabaseSeeder.php      # Seeder 23 Produk, User Admin, Review
│   └── czen.sql                        # Dump SQL Database
├── public/
│   ├── images/                         # Aset Gambar Produk & Logo
│   ├── frames/                         # Aset Frame Template Photobooth
│   ├── js/
│   │   ├── app.js                      # Logic Frontend + API Bridge
│   │   ├── database.js                 # Database Seed Helper
│   │   └── site.js                     # Navigation & Cart Helpers
│   └── style.css                       # Master Styling CSS
├── resources/views/
│   ├── home.blade.php                  # View Halaman Home
│   ├── product.blade.php               # View Katalog Produk
│   ├── detail_product.blade.php        # View Detail Produk
│   ├── cart.blade.php                  # View Keranjang Belanja
│   ├── auth_checkout.blade.php         # View Checkout - Alamat & Kontak
│   ├── shipping.blade.php              # View Checkout - Opsi Pengiriman
│   ├── payment.blade.php               # View Checkout - Pembayaran (Kartu & QRIS)
│   ├── receipt.blade.php               # View Struk Pembayaran
│   ├── login.blade.php                 # View Login (dengan Google Sign-In)
│   ├── register.blade.php              # View Pendaftaran Akun (dengan Google Sign-In)
│   ├── profile.blade.php               # View Profil & Riwayat Pesanan
│   ├── admin.blade.php                 # View Admin Panel
│   └── photobooth.blade.php            # View Photobooth Interaktif
├── routes/
│   ├── web.php                         # Route Web & Hyperlink (.html kompatibel)
│   └── api.php                         # REST API Endpoints
├── czen_database.sql                   # SQL Dump Siap Import phpMyAdmin
└── .env                                # Konfigurasi Environment, DB & Google OAuth
```

---

© 2026 CZEN SHOP — Designed by AINUN. All Rights Reserved.
#   C z e n 2 . 1  
 