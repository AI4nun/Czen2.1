-- ========================================================
-- CZEN SHOP Database Dump (MySQL & phpMyAdmin Compatible)
-- Server version: MySQL 8.0 / MariaDB 10.4+
-- Target Database: czen
-- ========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `czen` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `czen`;

SET FOREIGN_KEY_CHECKS = 0;

--
-- Struktur dari tabel `users`
--
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `provider` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blocked` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `provider`, `picture`, `phone`, `address`, `city`, `postal_code`, `blocked`, `remember_token`, `created_at`, `updated_at`) VALUES
  (1, 'Admin CZEN', 'admin@czenshop.com', NULL, '$2y$12$.B4TfBjLd/O6zO15QrEiIuwHQnu8G9I4gVihdL6kzoitD94sF99py', 'admin', NULL, NULL, '081234567890', 'Ngantang, Kabupaten Malang, Jawa Timur', 'Malang', '65392', 0, NULL, '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (2, 'Ainun Naim', 'ainun.naim@gmail.com', NULL, '$2y$12$hyXZnK4fX3GjbNfdMoC16e2h6lidXVIku877D/XhSGTlGBBM05swO', 'user', 'google', NULL, '081234567891', 'Jl. Raya Ngantang No. 45', 'Malang', '65392', 0, NULL, '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (3, 'Budi Santoso', 'budi.santoso@gmail.com', NULL, '$2y$12$IyXo9UTSdMze7JFaAOUObutLkyWFDdum5p9DFLHqwn1dinPSsFwG2', 'user', 'google', NULL, '081298765432', 'Jl. Soekarno Hatta No. 12', 'Malang', '65141', 0, NULL, '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (4, 'User CZEN', 'user@czenshop.com', NULL, '$2y$12$J7Fx5f0xUMdL/KqxJGqQ1ujjCCLBfDpEsOJf0C/uzgJnfW2idNs1.', 'user', NULL, NULL, '081333444555', 'Jl. Merdeka No. 10', 'Surabaya', '60111', 0, NULL, '2026-09-03 10:19:42', '2026-09-03 10:19:42');

--
-- Struktur dari tabel `products`
--
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `img` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `images` json DEFAULT NULL,
  `price` int(11) NOT NULL DEFAULT 10000,
  `detail` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '400g',
  `dimension` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '10cm x 5cm',
  `color` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appearance` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `material` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Keramik porselen grade A',
  `colors` json DEFAULT NULL,
  `stocks` json DEFAULT NULL,
  `solds` json DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Keramik',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--
INSERT INTO `products` (`id`, `name`, `img`, `images`, `price`, `detail`, `weight`, `dimension`, `color`, `appearance`, `material`, `colors`, `stocks`, `solds`, `category`, `created_at`, `updated_at`) VALUES
  (1, 'Keramik Foto Mickey', '1', NULL, 10000, 'Desain Mickey Mouse klasik yang timeless, dibuat dengan teknik sablon premium di atas keramik berkualitas. Cocok untuk hadiah atau koleksi pribadi.', '400g', '10cm x 5cm', 'Hitam & Putih Klasik', 'Glossy finish dengan warna tajam dan tahan lama', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":25,\"Hitam\":20,\"Merah\":15,\"Biru\":15}', '{\"Putih\":8,\"Hitam\":5,\"Merah\":3,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (2, 'Keramik Foto Baju', '2', NULL, 10000, 'Desain kaos stylish yang cocok untuk pecinta fashion. Dibuat dengan teknik cetak digital resolusi tinggi di atas keramik.', '380g', '10cm x 5cm', 'Multi-warna Cerah', 'Permukaan glossy dengan detail tajam', 'Keramik stoneware premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":30,\"Hitam\":20,\"Merah\":10,\"Biru\":10}', '{\"Putih\":4,\"Hitam\":6,\"Merah\":2,\"Biru\":1}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (3, 'Keramik Foto Buah', '3', NULL, 10000, 'Desain buah segar penuh warna yang mencerahkan ruangan. Dibuat handmade dengan teknik sablon berkualitas.', '390g', '10cm x 5cm', 'Merah & Hijau segar', 'Finishing glossy, warna vibrant tahan pudar', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":15,\"Merah\":15,\"Biru\":10}', '{\"Putih\":5,\"Hitam\":2,\"Merah\":4,\"Biru\":1}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (4, 'Mickey Pantai', '4', NULL, 10000, 'Mickey Mouse edisi liburan pantai dengan nuansa tropis yang ceria. Cocok untuk dekorasi ruang santai atau kamar anak.', '400g', '10cm x 5cm', 'Kuning & Biru Tropis', 'Glossy finish, tahan air dan sinar UV', 'Keramik dolomit premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":25,\"Hitam\":15,\"Merah\":10,\"Biru\":20}', '{\"Putih\":10,\"Hitam\":4,\"Merah\":1,\"Biru\":7}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (5, 'Keramik Doll', '5', NULL, 10000, 'Desain boneka teddy bear yang menggemaskan, dibuat dengan teknik sablon khusus agar detail bulu terlihat hidup.', '370g', '10cm x 5cm', 'Coklat Lembut', 'Tekstur glossy lembut, warna earth-tone hangat', 'Keramik stoneware premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":15,\"Hitam\":10,\"Merah\":10,\"Biru\":10}', '{\"Putih\":3,\"Hitam\":1,\"Merah\":2,\"Biru\":1}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (6, 'Keramik Foto Happy Time', '6', NULL, 10000, 'Desain perayaan penuh keceriaan dengan pita dan confetti. Sempurna untuk hadiah ulang tahun atau momen spesial.', '385g', '10cm x 5cm', 'Pink & Gold Ceria', 'Glossy premium dengan aksen metalik gold', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":10,\"Merah\":15,\"Biru\":10}', '{\"Putih\":7,\"Hitam\":3,\"Merah\":5,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (7, 'Keramik Foto Sweet Bee', '7', NULL, 10000, 'Desain lebah lucu dengan sentuhan warna pastel yang menggemaskan. Cocok untuk dekorasi kamar anak atau nursery.', '375g', '10cm x 5cm', 'Kuning Pastel & Hitam', 'Matte-soft finish, aman untuk anak', 'Keramik dolomit ringan', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":18,\"Hitam\":12,\"Merah\":10,\"Biru\":10}', '{\"Putih\":6,\"Hitam\":2,\"Merah\":1,\"Biru\":3}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (8, 'Keramik Foto Koala', '8', NULL, 10000, 'Desain koala Australia yang menggemaskan dengan pose santai. Dibuat dengan teknik cetak presisi tinggi di atas keramik.', '395g', '10cm x 5cm', 'Abu-abu Natural', 'Permukaan glossy dengan efek bulu halus', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":15,\"Merah\":10,\"Biru\":10}', '{\"Putih\":5,\"Hitam\":3,\"Merah\":1,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (9, 'Keramik Foto Bunga', '9', NULL, 10000, 'Desain rangkaian bunga garden yang elegan dan timeless. Dibuat dengan teknik sablon premium warna-warni.', '390g', '10cm x 5cm', 'Multi-warna Floral', 'Glossy vibrant, tahan lama tidak pudar', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":25,\"Hitam\":10,\"Merah\":20,\"Biru\":10}', '{\"Putih\":9,\"Hitam\":2,\"Merah\":8,\"Biru\":3}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (10, 'Keramik Foto Sunset', '10', NULL, 10000, 'Desain pemandangan matahari terbenam yang dramatis dan hangat. Cocok untuk menciptakan atmosfer cozy di ruangan Anda.', '400g', '10cm x 5cm', 'Orange & Ungu Senja', 'Glossy premium dengan gradasi warna halus', 'Keramik stoneware premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":30,\"Hitam\":15,\"Merah\":15,\"Biru\":10}', '{\"Putih\":12,\"Hitam\":4,\"Merah\":6,\"Biru\":3}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (11, 'Keramik Foto Anjing', '11', NULL, 10000, 'Desain anjing lucu yang menggemaskan untuk pecinta hewan. Dibuat dengan teknik cetak digital berkualitas tinggi.', '385g', '10cm x 5cm', 'Coklat & Krem', 'Matte finish dengan detail bulu natural', 'Keramik dolomit ringan', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":15,\"Merah\":10,\"Biru\":10}', '{\"Putih\":7,\"Hitam\":5,\"Merah\":2,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (12, 'Keramik Foto Kelinci', '12', NULL, 10000, 'Desain kelinci imut dengan pose menggemaskan. Sempurna untuk hadiah Paskah atau dekorasi kamar anak.', '375g', '10cm x 5cm', 'Putih & Pink Soft', 'Glossy soft finish, warna pastel menenangkan', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":22,\"Hitam\":10,\"Merah\":12,\"Biru\":10}', '{\"Putih\":8,\"Hitam\":2,\"Merah\":4,\"Biru\":1}', 'Keramik', '2026-09-03 10:19:42', '2026-09-03 10:19:42'),
  (13, 'Keramik Foto Burung', '13', NULL, 10000, 'Desain burung cantik dengan detail bulu yang hidup. Dibuat handmade dengan teknik sablon presisi.', '380g', '10cm x 5cm', 'Biru & Kuning Cerah', 'Glossy finish dengan detail tajam', 'Keramik stoneware premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":15,\"Hitam\":10,\"Merah\":10,\"Biru\":15}', '{\"Putih\":4,\"Hitam\":1,\"Merah\":2,\"Biru\":5}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (14, 'Keramik Foto Bintang', '14', NULL, 10000, 'Desain bintang malam yang magis dengan sentuhan glitter. Sempurna untuk dekorasi kamar tidur dengan tema langit.', '390g', '10cm x 5cm', 'Gold & Navy', 'Glossy dengan efek shimmer bintang', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":25,\"Hitam\":20,\"Merah\":10,\"Biru\":15}', '{\"Putih\":6,\"Hitam\":7,\"Merah\":2,\"Biru\":4}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (15, 'Keramik Foto Hati', '15', NULL, 10000, 'Desain hati romantis dengan warna-warna love yang hangat. Cocok untuk hadiah Valentine atau anniversary.', '370g', '10cm x 5cm', 'Merah & Pink Romantis', 'Glossy premium, warna love yang dalam', 'Keramik dolomit premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":10,\"Merah\":25,\"Biru\":10}', '{\"Putih\":5,\"Hitam\":1,\"Merah\":11,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (16, 'Keramik Foto Bulan', '16', NULL, 10000, 'Desain bulan purnama yang dramatis dengan latar langit malam. Menciptakan suasana tenang dan misterius.', '395g', '10cm x 5cm', 'Silver & Dark Blue', 'Matte-soft dengan efek moonlight', 'Keramik stoneware premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":18,\"Hitam\":18,\"Merah\":10,\"Biru\":15}', '{\"Putih\":4,\"Hitam\":6,\"Merah\":1,\"Biru\":5}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (17, 'Keramik Foto Matahari', '17', NULL, 10000, 'Desain matahari ceria dengan sinar yang hangat. Memberikan energi positif untuk ruangan Anda.', '385g', '10cm x 5cm', 'Kuning & Orange Terang', 'Glossy vibrant, tahan pudar di bawah sinar', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":10,\"Merah\":15,\"Biru\":10}', '{\"Putih\":5,\"Hitam\":2,\"Merah\":4,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (18, 'Keramik Foto Awan', '18', NULL, 10000, 'Desain awan fluffy dengan nuansa langit yang menenangkan. Cocok untuk menciptakan atmosfer dreamy di ruangan.', '375g', '10cm x 5cm', 'Putih & Biru Langit', 'Soft matte finish, warna calming', 'Keramik dolomit ringan', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":22,\"Hitam\":10,\"Merah\":10,\"Biru\":18}', '{\"Putih\":6,\"Hitam\":1,\"Merah\":2,\"Biru\":6}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (19, 'Keramik Foto Pohon', '19', NULL, 10000, 'Desain pohon dengan dedaunan hijau yang menyegarkan. Membawa nuansa alam ke dalam ruangan Anda.', '390g', '10cm x 5cm', 'Hijau Natural', 'Glossy natural, warna earthy tone', 'Keramik stoneware premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":15,\"Hitam\":12,\"Merah\":10,\"Biru\":10}', '{\"Putih\":4,\"Hitam\":3,\"Merah\":1,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (20, 'Keramik Foto Ikan', '20', NULL, 10000, 'Desain ikan koi yang elegan dengan gerakan air yang mengalir. Simbol keberuntungan dan kemakmuran.', '400g', '10cm x 5cm', 'Orange & Putih Koi', 'Glossy premium dengan efek sisik metalik', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":10,\"Merah\":15,\"Biru\":10}', '{\"Putih\":7,\"Hitam\":2,\"Merah\":5,\"Biru\":1}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (21, 'Keramik Foto Gajah', '21', NULL, 10000, 'Desain gajah yang bijaksana dengan sentuhan etnik. Simbol kekuatan dan kebijaksanaan untuk dekorasi rumah.', '410g', '10cm x 5cm', 'Abu-abu Etnik', 'Matte finish dengan tekstur alami', 'Keramik stoneware premium', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":15,\"Hitam\":15,\"Merah\":10,\"Biru\":10}', '{\"Putih\":3,\"Hitam\":4,\"Merah\":1,\"Biru\":1}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (22, 'Keramik Foto Penguin', '22', NULL, 10000, 'Desain penguin lucu dari kutub selatan yang menggemaskan. Cocok untuk koleksi hewan atau hadiah unik.', '380g', '10cm x 5cm', 'Hitam & Putih Kontras', 'Glossy finish dengan detail tajam', 'Keramik dolomit ringan', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":20,\"Hitam\":20,\"Merah\":10,\"Biru\":10}', '{\"Putih\":6,\"Hitam\":8,\"Merah\":1,\"Biru\":2}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  (23, 'Keramik Foto Lumba', '23', NULL, 10000, 'Desain lumba-lumba yang ceria melompat di lautan. Simbol kebebasan dan keceriaan untuk ruangan Anda.', '395g', '10cm x 5cm', 'Biru Laut & Silver', 'Glossy premium dengan efek ombak', 'Keramik porselen grade A', '[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]', '{\"Putih\":25,\"Hitam\":10,\"Merah\":10,\"Biru\":20}', '{\"Putih\":8,\"Hitam\":2,\"Merah\":3,\"Biru\":7}', 'Keramik', '2026-09-03 10:19:43', '2026-09-03 10:19:43');

--
-- Struktur dari tabel `reviews`
--
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reviews`
--
INSERT INTO `reviews` (`id`, `user_id`, `name`, `email`, `rating`, `text`, `date`, `created_at`, `updated_at`) VALUES
  ('rev-001', 2, 'Sarah', 'sarah@example.com', 4, 'Mantap, lengkap', '2026-08-29 10:19:43', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  ('rev-002', 3, 'Joong', 'joong@example.com', 5, 'Nice', '2026-08-31 10:19:43', '2026-09-03 10:19:43', '2026-09-03 10:19:43'),
  ('rev-003', 4, 'Prim', 'prim@example.com', 4, 'Looks very natural is awesome', '2026-09-01 10:19:43', '2026-09-03 10:19:43', '2026-09-03 10:19:43');

--
-- Struktur dari tabel `orders`
--
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_note` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_method` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'standard',
  `shipping_cost` int(11) NOT NULL DEFAULT 0,
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Credit Card',
  `card_last` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_same` tinyint(1) NOT NULL DEFAULT 1,
  `vat` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pec` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Paid',
  `items` json NOT NULL,
  `subtotal` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--
INSERT INTO `orders` (`id`, `user_id`, `email`, `contact`, `phone`, `first_name`, `last_name`, `address`, `city`, `province`, `postal`, `shipping_note`, `shipping_method`, `shipping_cost`, `payment_method`, `card_last`, `billing_same`, `vat`, `pec`, `status`, `items`, `subtotal`, `total`, `created_at`, `updated_at`) VALUES
  ('ORD-CZ2026A1', 2, 'ainun.naim@gmail.com', 'ainun.naim@gmail.com', '081234567891', 'Ainun', 'Naim', 'Jl. Raya Ngantang No. 45', 'Malang', 'Jawa Timur', '65392', NULL, 'Standard Shipping', 0, 'QRIS', NULL, 1, NULL, NULL, 'Paid', '[{\"id\":1,\"name\":\"Keramik Foto Mickey\",\"img\":\"1\",\"price\":10000,\"qty\":2,\"color\":\"Putih\",\"sub\":20000},{\"id\":4,\"name\":\"Mickey Pantai\",\"img\":\"4\",\"price\":10000,\"qty\":1,\"color\":\"Biru\",\"sub\":10000}]', 30000, 30000, '2026-09-02 10:19:43', '2026-09-03 10:19:43'),
  ('ORD-CZ2026B2', 3, 'budi.santoso@gmail.com', 'budi.santoso@gmail.com', '081298765432', 'Budi', 'Santoso', 'Jl. Soekarno Hatta No. 12', 'Malang', 'Jawa Timur', '65141', NULL, 'Express Shipping', 15000, 'Credit Card', '4242', 1, NULL, NULL, 'Paid', '[{\"id\":10,\"name\":\"Keramik Foto Sunset\",\"img\":\"10\",\"price\":10000,\"qty\":1,\"color\":\"Hitam\",\"sub\":10000}]', 10000, 25000, '2026-09-03 02:19:43', '2026-09-03 10:19:43');

--
-- Struktur dari tabel `photobooth_bookings`
--
DROP TABLE IF EXISTS `photobooth_bookings`;
CREATE TABLE `photobooth_bookings` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `package` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Photobooth Session',
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_strip_url` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `photobooth_bookings_user_id_foreign` (`user_id`),
  CONSTRAINT `photobooth_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `photobooth_bookings`
--
INSERT INTO `photobooth_bookings` (`id`, `user_id`, `name`, `email`, `phone`, `date`, `time`, `package`, `status`, `notes`, `photo_strip_url`, `created_at`, `updated_at`) VALUES
  ('PB-SESSION01', 2, 'Ainun Naim', 'ainun.naim@gmail.com', '081234567891', '2026-09-03', '10:30', '4-Strip Y2K Edition', 'confirmed', 'Sesi foto wisuda & kenang-kenangan.', NULL, '2026-09-03 10:19:43', '2026-09-03 10:19:43');

--
-- Struktur dari tabel `wishlists`
--
DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wishlists_user_id_foreign` (`user_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Struktur dari tabel `stickers`
--
DROP TABLE IF EXISTS `stickers`;
CREATE TABLE `stickers` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Struktur dari tabel `frames`
--
DROP TABLE IF EXISTS `frames`;
CREATE TABLE `frames` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `theme` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `layout` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Struktur dari tabel `ewallets`
--
DROP TABLE IF EXISTS `ewallets`;
CREATE TABLE `ewallets` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `balance` bigint(20) NOT NULL DEFAULT 0,
  `transactions` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ewallets`
--
INSERT INTO `ewallets` (`id`, `balance`, `transactions`, `created_at`, `updated_at`) VALUES
  (1, 30000, '[{\"id\":\"TRX-INIT01\",\"amount\":30000,\"method\":\"QRIS\",\"date\":\"2026-09-02T10:19:43.017652Z\",\"desc\":\"Pembayaran Order ORD-CZ2026A1\"}]', '2026-09-03 10:19:43', '2026-09-03 10:19:43');

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
