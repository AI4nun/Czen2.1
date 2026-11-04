/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.6-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: czen
-- ------------------------------------------------------
-- Server version	11.8.6-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Current Database: `czen`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `czen` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci */;

USE `czen`;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `ewallets`
--

DROP TABLE IF EXISTS `ewallets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ewallets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `balance` bigint(20) NOT NULL DEFAULT 0,
  `transactions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`transactions`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ewallets`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `ewallets` WRITE;
/*!40000 ALTER TABLE `ewallets` DISABLE KEYS */;
INSERT INTO `ewallets` VALUES
(1,30000,'[{\"id\":\"TRX-INIT01\",\"amount\":30000,\"method\":\"QRIS\",\"date\":\"2026-09-02T09:54:57.340636Z\",\"desc\":\"Pembayaran Order ORD-CZ2026A1\"}]','2026-09-03 09:54:57','2026-09-03 09:54:57');
/*!40000 ALTER TABLE `ewallets` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `frames`
--

DROP TABLE IF EXISTS `frames`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `frames` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `theme` varchar(255) DEFAULT NULL,
  `layout` varchar(255) DEFAULT NULL,
  `url` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `frames`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `frames` WRITE;
/*!40000 ALTER TABLE `frames` DISABLE KEYS */;
/*!40000 ALTER TABLE `frames` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_09_03_094327_create_czen_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `postal` varchar(255) DEFAULT NULL,
  `shipping_note` text DEFAULT NULL,
  `shipping_method` varchar(255) NOT NULL DEFAULT 'standard',
  `shipping_cost` int(11) NOT NULL DEFAULT 0,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Credit Card',
  `card_last` varchar(255) DEFAULT NULL,
  `billing_same` tinyint(1) NOT NULL DEFAULT 1,
  `vat` varchar(255) DEFAULT NULL,
  `pec` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Paid',
  `items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`items`)),
  `subtotal` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
('ORD-CZ2026A1',2,'ainun.naim@gmail.com','ainun.naim@gmail.com','081234567891','Ainun','Naim','Jl. Raya Ngantang No. 45','Malang','Jawa Timur','65392',NULL,'Standard Shipping',0,'QRIS',NULL,1,NULL,NULL,'Paid','[{\"id\":1,\"name\":\"Keramik Foto Mickey\",\"img\":\"1\",\"price\":10000,\"qty\":2,\"color\":\"Putih\",\"sub\":20000},{\"id\":4,\"name\":\"Mickey Pantai\",\"img\":\"4\",\"price\":10000,\"qty\":1,\"color\":\"Biru\",\"sub\":10000}]',30000,30000,'2026-09-02 09:54:57','2026-09-03 09:54:57'),
('ORD-CZ2026B2',3,'budi.santoso@gmail.com','budi.santoso@gmail.com','081298765432','Budi','Santoso','Jl. Soekarno Hatta No. 12','Malang','Jawa Timur','65141',NULL,'Express Shipping',15000,'Credit Card','4242',1,NULL,NULL,'Paid','[{\"id\":10,\"name\":\"Keramik Foto Sunset\",\"img\":\"10\",\"price\":10000,\"qty\":1,\"color\":\"Hitam\",\"sub\":10000}]',10000,25000,'2026-09-03 01:54:57','2026-09-03 09:54:57');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `photobooth_bookings`
--

DROP TABLE IF EXISTS `photobooth_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `photobooth_bookings` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `package` varchar(255) NOT NULL DEFAULT 'Photobooth Session',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `photo_strip_url` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `photobooth_bookings_user_id_foreign` (`user_id`),
  CONSTRAINT `photobooth_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photobooth_bookings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `photobooth_bookings` WRITE;
/*!40000 ALTER TABLE `photobooth_bookings` DISABLE KEYS */;
INSERT INTO `photobooth_bookings` VALUES
('PB-SESSION01',2,'Ainun Naim','ainun.naim@gmail.com','081234567891','2026-09-03','10:30','4-Strip Y2K Edition','confirmed','Sesi foto wisuda & kenang-kenangan.',NULL,'2026-09-03 09:54:57','2026-09-03 09:54:57');
/*!40000 ALTER TABLE `photobooth_bookings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `img` longtext DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `price` int(11) NOT NULL DEFAULT 10000,
  `detail` text DEFAULT NULL,
  `weight` varchar(255) DEFAULT '400g',
  `dimension` varchar(255) DEFAULT '10cm x 5cm',
  `color` varchar(255) DEFAULT NULL,
  `appearance` varchar(255) DEFAULT NULL,
  `material` varchar(255) DEFAULT NULL,
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`colors`)),
  `stocks` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`stocks`)),
  `solds` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`solds`)),
  `category` varchar(255) NOT NULL DEFAULT 'Keramik',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,'Keramik Foto Mickey','1',NULL,10000,'Desain Mickey Mouse klasik yang timeless, dibuat dengan teknik sablon premium di atas keramik berkualitas. Cocok untuk hadiah atau koleksi pribadi.','400g','10cm x 5cm','Hitam & Putih Klasik','Glossy finish dengan warna tajam dan tahan lama','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":25,\"Hitam\":20,\"Merah\":15,\"Biru\":15}','{\"Putih\":8,\"Hitam\":5,\"Merah\":3,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(2,'Keramik Foto Baju','2',NULL,10000,'Desain kaos stylish yang cocok untuk pecinta fashion. Dibuat dengan teknik cetak digital resolusi tinggi di atas keramik.','380g','10cm x 5cm','Multi-warna Cerah','Permukaan glossy dengan detail tajam','Keramik stoneware premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":30,\"Hitam\":20,\"Merah\":10,\"Biru\":10}','{\"Putih\":4,\"Hitam\":6,\"Merah\":2,\"Biru\":1}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(3,'Keramik Foto Buah','3',NULL,10000,'Desain buah segar penuh warna yang mencerahkan ruangan. Dibuat handmade dengan teknik sablon berkualitas.','390g','10cm x 5cm','Merah & Hijau segar','Finishing glossy, warna vibrant tahan pudar','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":15,\"Merah\":15,\"Biru\":10}','{\"Putih\":5,\"Hitam\":2,\"Merah\":4,\"Biru\":1}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(4,'Mickey Pantai','4',NULL,10000,'Mickey Mouse edisi liburan pantai dengan nuansa tropis yang ceria. Cocok untuk dekorasi ruang santai atau kamar anak.','400g','10cm x 5cm','Kuning & Biru Tropis','Glossy finish, tahan air dan sinar UV','Keramik dolomit premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":25,\"Hitam\":15,\"Merah\":10,\"Biru\":20}','{\"Putih\":10,\"Hitam\":4,\"Merah\":1,\"Biru\":7}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(5,'Keramik Doll','5',NULL,10000,'Desain boneka teddy bear yang menggemaskan, dibuat dengan teknik sablon khusus agar detail bulu terlihat hidup.','370g','10cm x 5cm','Coklat Lembut','Tekstur glossy lembut, warna earth-tone hangat','Keramik stoneware premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":15,\"Hitam\":10,\"Merah\":10,\"Biru\":10}','{\"Putih\":3,\"Hitam\":1,\"Merah\":2,\"Biru\":1}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(6,'Keramik Foto Happy Time','6',NULL,10000,'Desain perayaan penuh keceriaan dengan pita dan confetti. Sempurna untuk hadiah ulang tahun atau momen spesial.','385g','10cm x 5cm','Pink & Gold Ceria','Glossy premium dengan aksen metalik gold','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":10,\"Merah\":15,\"Biru\":10}','{\"Putih\":7,\"Hitam\":3,\"Merah\":5,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(7,'Keramik Foto Sweet Bee','7',NULL,10000,'Desain lebah lucu dengan sentuhan warna pastel yang menggemaskan. Cocok untuk dekorasi kamar anak atau nursery.','375g','10cm x 5cm','Kuning Pastel & Hitam','Matte-soft finish, aman untuk anak','Keramik dolomit ringan','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":18,\"Hitam\":12,\"Merah\":10,\"Biru\":10}','{\"Putih\":6,\"Hitam\":2,\"Merah\":1,\"Biru\":3}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(8,'Keramik Foto Koala','8',NULL,10000,'Desain koala Australia yang menggemaskan dengan pose santai. Dibuat dengan teknik cetak presisi tinggi di atas keramik.','395g','10cm x 5cm','Abu-abu Natural','Permukaan glossy dengan efek bulu halus','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":15,\"Merah\":10,\"Biru\":10}','{\"Putih\":5,\"Hitam\":3,\"Merah\":1,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(9,'Keramik Foto Bunga','9',NULL,10000,'Desain rangkaian bunga garden yang elegan dan timeless. Dibuat dengan teknik sablon premium warna-warni.','390g','10cm x 5cm','Multi-warna Floral','Glossy vibrant, tahan lama tidak pudar','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":25,\"Hitam\":10,\"Merah\":20,\"Biru\":10}','{\"Putih\":9,\"Hitam\":2,\"Merah\":8,\"Biru\":3}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(10,'Keramik Foto Sunset','10',NULL,10000,'Desain pemandangan matahari terbenam yang dramatis dan hangat. Cocok untuk menciptakan atmosfer cozy di ruangan Anda.','400g','10cm x 5cm','Orange & Ungu Senja','Glossy premium dengan gradasi warna halus','Keramik stoneware premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":30,\"Hitam\":15,\"Merah\":15,\"Biru\":10}','{\"Putih\":12,\"Hitam\":4,\"Merah\":6,\"Biru\":3}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(11,'Keramik Foto Anjing','11',NULL,10000,'Desain anjing lucu yang menggemaskan untuk pecinta hewan. Dibuat dengan teknik cetak digital berkualitas tinggi.','385g','10cm x 5cm','Coklat & Krem','Matte finish dengan detail bulu natural','Keramik dolomit ringan','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":15,\"Merah\":10,\"Biru\":10}','{\"Putih\":7,\"Hitam\":5,\"Merah\":2,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(12,'Keramik Foto Kelinci','12',NULL,10000,'Desain kelinci imut dengan pose menggemaskan. Sempurna untuk hadiah Paskah atau dekorasi kamar anak.','375g','10cm x 5cm','Putih & Pink Soft','Glossy soft finish, warna pastel menenangkan','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":22,\"Hitam\":10,\"Merah\":12,\"Biru\":10}','{\"Putih\":8,\"Hitam\":2,\"Merah\":4,\"Biru\":1}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(13,'Keramik Foto Burung','13',NULL,10000,'Desain burung cantik dengan detail bulu yang hidup. Dibuat handmade dengan teknik sablon presisi.','380g','10cm x 5cm','Biru & Kuning Cerah','Glossy finish dengan detail tajam','Keramik stoneware premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":15,\"Hitam\":10,\"Merah\":10,\"Biru\":15}','{\"Putih\":4,\"Hitam\":1,\"Merah\":2,\"Biru\":5}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(14,'Keramik Foto Bintang','14',NULL,10000,'Desain bintang malam yang magis dengan sentuhan glitter. Sempurna untuk dekorasi kamar tidur dengan tema langit.','390g','10cm x 5cm','Gold & Navy','Glossy dengan efek shimmer bintang','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":25,\"Hitam\":20,\"Merah\":10,\"Biru\":15}','{\"Putih\":6,\"Hitam\":7,\"Merah\":2,\"Biru\":4}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(15,'Keramik Foto Hati','15',NULL,10000,'Desain hati romantis dengan warna-warna love yang hangat. Cocok untuk hadiah Valentine atau anniversary.','370g','10cm x 5cm','Merah & Pink Romantis','Glossy premium, warna love yang dalam','Keramik dolomit premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":10,\"Merah\":25,\"Biru\":10}','{\"Putih\":5,\"Hitam\":1,\"Merah\":11,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(16,'Keramik Foto Bulan','16',NULL,10000,'Desain bulan purnama yang dramatis dengan latar langit malam. Menciptakan suasana tenang dan misterius.','395g','10cm x 5cm','Silver & Dark Blue','Matte-soft dengan efek moonlight','Keramik stoneware premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":18,\"Hitam\":18,\"Merah\":10,\"Biru\":15}','{\"Putih\":4,\"Hitam\":6,\"Merah\":1,\"Biru\":5}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(17,'Keramik Foto Matahari','17',NULL,10000,'Desain matahari ceria dengan sinar yang hangat. Memberikan energi positif untuk ruangan Anda.','385g','10cm x 5cm','Kuning & Orange Terang','Glossy vibrant, tahan pudar di bawah sinar','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":10,\"Merah\":15,\"Biru\":10}','{\"Putih\":5,\"Hitam\":2,\"Merah\":4,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(18,'Keramik Foto Awan','18',NULL,10000,'Desain awan fluffy dengan nuansa langit yang menenangkan. Cocok untuk menciptakan atmosfer dreamy di ruangan.','375g','10cm x 5cm','Putih & Biru Langit','Soft matte finish, warna calming','Keramik dolomit ringan','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":22,\"Hitam\":10,\"Merah\":10,\"Biru\":18}','{\"Putih\":6,\"Hitam\":1,\"Merah\":2,\"Biru\":6}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(19,'Keramik Foto Pohon','19',NULL,10000,'Desain pohon dengan dedaunan hijau yang menyegarkan. Membawa nuansa alam ke dalam ruangan Anda.','390g','10cm x 5cm','Hijau Natural','Glossy natural, warna earthy tone','Keramik stoneware premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":15,\"Hitam\":12,\"Merah\":10,\"Biru\":10}','{\"Putih\":4,\"Hitam\":3,\"Merah\":1,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(20,'Keramik Foto Ikan','20',NULL,10000,'Desain ikan koi yang elegan dengan gerakan air yang mengalir. Simbol keberuntungan dan kemakmuran.','400g','10cm x 5cm','Orange & Putih Koi','Glossy premium dengan efek sisik metalik','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":10,\"Merah\":15,\"Biru\":10}','{\"Putih\":7,\"Hitam\":2,\"Merah\":5,\"Biru\":1}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(21,'Keramik Foto Gajah','21',NULL,10000,'Desain gajah yang bijaksana dengan sentuhan etnik. Simbol kekuatan dan kebijaksanaan untuk dekorasi rumah.','410g','10cm x 5cm','Abu-abu Etnik','Matte finish dengan tekstur alami','Keramik stoneware premium','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":15,\"Hitam\":15,\"Merah\":10,\"Biru\":10}','{\"Putih\":3,\"Hitam\":4,\"Merah\":1,\"Biru\":1}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(22,'Keramik Foto Penguin','22',NULL,10000,'Desain penguin lucu dari kutub selatan yang menggemaskan. Cocok untuk koleksi hewan atau hadiah unik.','380g','10cm x 5cm','Hitam & Putih Kontras','Glossy finish dengan detail tajam','Keramik dolomit ringan','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":20,\"Hitam\":20,\"Merah\":10,\"Biru\":10}','{\"Putih\":6,\"Hitam\":8,\"Merah\":1,\"Biru\":2}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57'),
(23,'Keramik Foto Lumba','23',NULL,10000,'Desain lumba-lumba yang ceria melompat di lautan. Simbol kebebasan dan keceriaan untuk ruangan Anda.','395g','10cm x 5cm','Biru Laut & Silver','Glossy premium dengan efek ombak','Keramik porselen grade A','[\"Putih\",\"Hitam\",\"Merah\",\"Biru\"]','{\"Putih\":25,\"Hitam\":10,\"Merah\":10,\"Biru\":20}','{\"Putih\":8,\"Hitam\":2,\"Merah\":3,\"Biru\":7}','Keramik','2026-09-03 09:54:57','2026-09-03 09:54:57');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `text` text NOT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
('rev-001',2,'Sarah','sarah@example.com',4,'Mantap, lengkap','2026-08-29 09:54:57','2026-09-03 09:54:57','2026-09-03 09:54:57'),
('rev-002',3,'Joong','joong@example.com',5,'Nice','2026-08-31 09:54:57','2026-09-03 09:54:57','2026-09-03 09:54:57'),
('rev-003',4,'Prim','prim@example.com',4,'Looks very natural is awesome','2026-09-01 09:54:57','2026-09-03 09:54:57','2026-09-03 09:54:57');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `stickers`
--

DROP TABLE IF EXISTS `stickers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stickers` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stickers`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `stickers` WRITE;
/*!40000 ALTER TABLE `stickers` DISABLE KEYS */;
/*!40000 ALTER TABLE `stickers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `provider` varchar(255) DEFAULT NULL,
  `picture` longtext DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `blocked` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin CZEN','admin@czenshop.com',NULL,'$2y$12$eoaIAzDQSvHVGua0goimP.z7YGDeIXmBZbyZbjmgdZbm1Evs6faty','admin',NULL,NULL,'081234567890','Ngantang, Kabupaten Malang, Jawa Timur','Malang','65392',0,NULL,'2026-09-03 09:54:56','2026-09-03 09:54:56'),
(2,'Ainun Naim','ainun.naim@gmail.com',NULL,'$2y$12$y7FYOGczI/E8EQwF3tovHOqUzkUF9t841muupuiUskmcZZe.P9VVW','user','google',NULL,'081234567891','Jl. Raya Ngantang No. 45','Malang','65392',0,NULL,'2026-09-03 09:54:56','2026-09-03 09:54:56'),
(3,'Budi Santoso','budi.santoso@gmail.com',NULL,'$2y$12$B8ZDRS.2ZURoc08Y8WFlUOJWfs2Lcacdf21HKUq/DR8z0j0vM9UOW','user','google',NULL,'081298765432','Jl. Soekarno Hatta No. 12','Malang','65141',0,NULL,'2026-09-03 09:54:57','2026-09-03 09:54:57'),
(4,'User CZEN','user@czenshop.com',NULL,'$2y$12$6L3nn4VK1V1ST800ygtY1ezVlliA8qm/AjNphhjedbFddLgfyjorW','user',NULL,NULL,'081333444555','Jl. Merdeka No. 10','Surabaya','60111',0,NULL,'2026-09-03 09:54:57','2026-09-03 09:54:57');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wishlists_user_id_foreign` (`user_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-09-03  9:54:57
