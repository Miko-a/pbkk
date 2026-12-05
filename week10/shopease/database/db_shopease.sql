/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_shopease
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `db_shopease`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_shopease` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `db_shopease`;

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `label` varchar(50) NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES
(1,3,'Rumah','Budi Santoso','081311112222','Jl. Kenanga No. 12, RT 03/RW 05, Kel. Sukamaju','Bandung','40123',1,'2026-12-03 06:53:35','2026-12-03 06:53:35'),
(2,4,'Kantor','Siti Rahmawati','081333334444','Gedung Graha Lt. 5, Jl. Sudirman Kav. 21','Jakarta Selatan','12920',1,'2026-12-03 06:53:35','2026-12-03 06:53:35'),
(3,5,'Kos','Andi Pratama','081355556666','Jl. Kaliurang Km 5, Gg. Melati No. 7','Sleman','55281',1,'2026-12-03 06:53:35','2026-12-03 06:53:35');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_id_product_id` (`cart_id`,`product_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Elektronik','elektronik','Gadget, aksesoris komputer, dan perangkat audio.','2026-12-03 06:53:35','2026-12-03 06:53:35'),
(2,'Fashion','fashion','Pakaian, tas, dan aksesoris sehari-hari.','2026-12-03 06:53:35','2026-12-03 06:53:35'),
(3,'Rumah Tangga','rumah','Peralatan dapur dan perlengkapan rumah.','2026-12-03 06:53:35','2026-12-03 06:53:35'),
(4,'Olahraga','olahraga','Perlengkapan olahraga dan gaya hidup sehat.','2026-12-03 06:53:35','2026-12-03 06:53:35'),
(5,'Buku & Alat Tulis','buku','Buku bacaan, catatan, dan alat tulis kantor.','2026-12-03 06:53:35','2026-12-03 06:53:35');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-12-03-000001','App\\Database\\Migrations\\CreateUsersTable','default','App',1796254383,1),
(2,'2026-12-03-000002','App\\Database\\Migrations\\CreateCategoriesTable','default','App',1796254383,1),
(3,'2026-12-03-000003','App\\Database\\Migrations\\CreateProductsTable','default','App',1796254383,1),
(4,'2026-12-03-000004','App\\Database\\Migrations\\CreateCartsTable','default','App',1796254383,1),
(5,'2026-12-03-000005','App\\Database\\Migrations\\CreateAddressesTable','default','App',1796254383,1),
(6,'2026-12-03-000006','App\\Database\\Migrations\\CreateOrdersTable','default','App',1796254383,1),
(7,'2026-12-03-000007','App\\Database\\Migrations\\CreatePaymentsTable','default','App',1796254383,1),
(8,'2026-12-03-000008','App\\Database\\Migrations\\CreateShipmentsTable','default','App',1796254383,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,1,'Earphone Bluetooth TWS',189000.00,1,189000.00),
(2,1,5,'Kaos Polos Katun Combed',79000.00,2,158000.00),
(3,2,13,'Matras Yoga 6 mm',145000.00,1,145000.00),
(4,2,11,'Botol Minum Termos 500 ml',99000.00,2,198000.00),
(5,3,17,'Buku Catatan A5 Dotted',45000.00,3,135000.00),
(6,3,18,'Set Pulpen Gel 12 Warna',39000.00,2,78000.00),
(7,4,3,'Keyboard Mekanikal 87 Key',459000.00,1,459000.00),
(8,5,7,'Tas Ransel Laptop 15 Inci',249000.00,1,249000.00),
(9,5,4,'Power Bank 10000 mAh',219000.00,1,219000.00),
(10,6,1,'Earphone Bluetooth TWS',189000.00,2,378000.00),
(11,7,10,'Wajan Anti Lengket 26 cm',175000.00,1,175000.00),
(12,7,9,'Set Pisau Dapur Stainless',189000.00,1,189000.00),
(13,8,5,'Kaos Polos Katun Combed',79000.00,3,237000.00),
(14,8,8,'Topi Baseball Polos',59000.00,1,59000.00),
(15,9,2,'Mouse Wireless Ergonomis',129000.00,1,129000.00),
(16,9,3,'Keyboard Mekanikal 87 Key',459000.00,1,459000.00),
(17,10,14,'Dumbel Set 2 x 3 kg',155000.00,1,155000.00),
(18,10,13,'Matras Yoga 6 mm',145000.00,1,145000.00),
(19,11,19,'Novel Fiksi Petualangan',89000.00,2,178000.00),
(20,12,1,'Earphone Bluetooth TWS',189000.00,1,189000.00),
(21,12,4,'Power Bank 10000 mAh',219000.00,1,219000.00),
(22,13,15,'Bola Sepak Ukuran 5',135000.00,1,135000.00),
(23,13,5,'Kaos Polos Katun Combed',79000.00,1,79000.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `invoice` varchar(30) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','waiting','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice` (`invoice`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `status_created_at` (`status`,`created_at`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'INV-20261105-78009B',3,'Budi Santoso','081311112222','Jl. Kenanga No. 12, RT 03/RW 05, Kel. Sukamaju, Bandung 40123',347000.00,18000.00,365000.00,'completed',NULL,'2026-11-05 10:00:00','2026-11-05 10:00:00'),
(2,'INV-20261108-928994',4,'Siti Rahmawati','081333334444','Gedung Graha Lt. 5, Jl. Sudirman Kav. 21, Jakarta Selatan 12920',343000.00,15000.00,358000.00,'completed',NULL,'2026-11-08 10:30:00','2026-11-08 10:30:00'),
(3,'INV-20261111-F2AEE8',5,'Andi Pratama','081355556666','Jl. Kaliurang Km 5, Gg. Melati No. 7, Sleman 55281',213000.00,16000.00,229000.00,'completed',NULL,'2026-11-11 11:00:00','2026-11-11 11:00:00'),
(4,'INV-20261114-8AC1BF',3,'Budi Santoso','081311112222','Jl. Kenanga No. 12, RT 03/RW 05, Kel. Sukamaju, Bandung 40123',459000.00,12000.00,471000.00,'cancelled','\n[Dibatalkan] Dibatalkan oleh customer.','2026-11-14 11:30:00','2026-11-14 11:30:00'),
(5,'INV-20261117-3ADC6B',4,'Siti Rahmawati','081333334444','Gedung Graha Lt. 5, Jl. Sudirman Kav. 21, Jakarta Selatan 12920',468000.00,18000.00,486000.00,'completed',NULL,'2026-11-17 12:00:00','2026-11-17 12:00:00'),
(6,'INV-20261120-212522',5,'Andi Pratama','081355556666','Jl. Kaliurang Km 5, Gg. Melati No. 7, Sleman 55281',378000.00,15000.00,393000.00,'completed',NULL,'2026-11-20 12:30:00','2026-11-20 12:30:00'),
(7,'INV-20261123-7C2AC2',3,'Budi Santoso','081311112222','Jl. Kenanga No. 12, RT 03/RW 05, Kel. Sukamaju, Bandung 40123',364000.00,16000.00,380000.00,'completed',NULL,'2026-11-23 13:00:00','2026-11-23 13:00:00'),
(8,'INV-20261126-2D63D8',4,'Siti Rahmawati','081333334444','Gedung Graha Lt. 5, Jl. Sudirman Kav. 21, Jakarta Selatan 12920',296000.00,18000.00,314000.00,'shipped',NULL,'2026-11-26 13:30:00','2026-11-26 13:30:00'),
(9,'INV-20261128-A67DC7',5,'Andi Pratama','081355556666','Jl. Kaliurang Km 5, Gg. Melati No. 7, Sleman 55281',588000.00,15000.00,603000.00,'shipped',NULL,'2026-11-28 14:00:00','2026-11-28 14:00:00'),
(10,'INV-20261130-436122',3,'Budi Santoso','081311112222','Jl. Kenanga No. 12, RT 03/RW 05, Kel. Sukamaju, Bandung 40123',300000.00,18000.00,318000.00,'processing',NULL,'2026-11-30 14:30:00','2026-11-30 14:30:00'),
(11,'INV-20261201-89A957',4,'Siti Rahmawati','081333334444','Gedung Graha Lt. 5, Jl. Sudirman Kav. 21, Jakarta Selatan 12920',178000.00,12000.00,190000.00,'processing',NULL,'2026-12-01 15:00:00','2026-12-01 15:00:00'),
(12,'INV-20261202-E74A26',5,'Andi Pratama','081355556666','Jl. Kaliurang Km 5, Gg. Melati No. 7, Sleman 55281',408000.00,16000.00,424000.00,'waiting',NULL,'2026-12-02 15:30:00','2026-12-02 15:30:00'),
(13,'INV-20261203-776D93',3,'Budi Santoso','081311112222','Jl. Kenanga No. 12, RT 03/RW 05, Kel. Sukamaju, Bandung 40123',214000.00,15000.00,229000.00,'pending',NULL,'2026-12-03 16:00:00','2026-12-03 16:00:00');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `bank_name` varchar(50) NOT NULL,
  `account_name` varchar(100) NOT NULL,
  `proof_image` varchar(255) NOT NULL,
  `status` enum('waiting','verified','rejected') NOT NULL DEFAULT 'waiting',
  `note` varchar(255) DEFAULT NULL,
  `verified_by` int(10) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `payments_verified_by_foreign` (`verified_by`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,1,365000.00,'Mandiri','Budi Santoso','seed-proof-1.svg','verified',NULL,1,'2026-11-05 13:00:00','2026-11-05 11:00:00','2026-11-05 13:00:00'),
(2,2,358000.00,'BCA','Siti Rahmawati','seed-proof-2.svg','verified',NULL,1,'2026-11-08 13:30:00','2026-11-08 11:30:00','2026-11-08 13:30:00'),
(3,3,229000.00,'Mandiri','Andi Pratama','seed-proof-3.svg','verified',NULL,1,'2026-11-11 14:00:00','2026-11-11 12:00:00','2026-11-11 14:00:00'),
(4,5,486000.00,'Mandiri','Siti Rahmawati','seed-proof-5.svg','verified',NULL,1,'2026-11-17 15:00:00','2026-11-17 13:00:00','2026-11-17 15:00:00'),
(5,6,393000.00,'BCA','Andi Pratama','seed-proof-6.svg','verified',NULL,1,'2026-11-20 15:30:00','2026-11-20 13:30:00','2026-11-20 15:30:00'),
(6,7,380000.00,'Mandiri','Budi Santoso','seed-proof-7.svg','verified',NULL,1,'2026-11-23 16:00:00','2026-11-23 14:00:00','2026-11-23 16:00:00'),
(7,8,314000.00,'BCA','Siti Rahmawati','seed-proof-8.svg','verified',NULL,1,'2026-11-26 16:30:00','2026-11-26 14:30:00','2026-11-26 16:30:00'),
(8,9,603000.00,'Mandiri','Andi Pratama','seed-proof-9.svg','verified',NULL,1,'2026-11-28 17:00:00','2026-11-28 15:00:00','2026-11-28 17:00:00'),
(9,10,318000.00,'BCA','Budi Santoso','seed-proof-10.svg','verified',NULL,1,'2026-11-30 17:30:00','2026-11-30 15:30:00','2026-11-30 17:30:00'),
(10,11,190000.00,'Mandiri','Siti Rahmawati','seed-proof-11.svg','verified',NULL,1,'2026-12-01 18:00:00','2026-12-01 16:00:00','2026-12-01 18:00:00'),
(11,12,424000.00,'BCA','Andi Pratama','seed-proof-12.svg','waiting',NULL,NULL,NULL,'2026-12-02 16:30:00','2026-12-02 15:30:00');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `status_category_id` (`status`,`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,1,'Earphone Bluetooth TWS','earphone-bluetooth-tws','Earphone nirkabel dengan Bluetooth 5.3, baterai tahan hingga 24 jam dengan casing, dan mikrofon untuk panggilan.',189000.00,36,'seed-earphone-bluetooth-tws.svg','active','2026-10-24 06:53:35','2026-10-24 06:53:35'),
(2,1,'Mouse Wireless Ergonomis','mouse-wireless-ergonomis','Mouse nirkabel 2.4 GHz dengan desain ergonomis, DPI dapat diatur hingga 1600, dan klik senyap.',129000.00,34,'seed-mouse-wireless-ergonomis.svg','active','2026-10-25 06:53:35','2026-10-25 06:53:35'),
(3,1,'Keyboard Mekanikal 87 Key','keyboard-mekanikal-87-key','Keyboard mekanikal tenkeyless dengan switch tactile, lampu latar RGB, dan kabel USB-C yang bisa dilepas.',459000.00,14,'seed-keyboard-mekanikal-87-key.svg','active','2026-10-26 06:53:35','2026-10-26 06:53:35'),
(4,1,'Power Bank 10000 mAh','power-bank-10000-mah','Power bank ringkas dengan dua port USB, pengisian cepat 20W, dan indikator daya LED.',219000.00,23,'seed-power-bank-10000-mah.svg','active','2026-10-27 06:53:35','2026-10-27 06:53:35'),
(5,2,'Kaos Polos Katun Combed','kaos-polos-katun-combed','Kaos lengan pendek berbahan katun combed 30s yang adem dan lembut. Tersedia ukuran S sampai XXL.',79000.00,54,'seed-kaos-polos-katun-combed.svg','active','2026-10-28 06:53:35','2026-10-28 06:53:35'),
(6,2,'Kemeja Flanel Kotak','kemeja-flanel-kotak','Kemeja flanel lengan panjang bermotif kotak, cocok untuk gaya kasual sehari-hari.',165000.00,30,'seed-kemeja-flanel-kotak.svg','active','2026-10-29 06:53:35','2026-10-29 06:53:35'),
(7,2,'Tas Ransel Laptop 15 Inci','tas-ransel-laptop-15-inci','Ransel dengan kompartemen laptop berbusa, bahan tahan air, dan port USB eksternal.',249000.00,19,'seed-tas-ransel-laptop-15-inci.svg','active','2026-10-30 06:53:35','2026-10-30 06:53:35'),
(8,2,'Topi Baseball Polos','topi-baseball-polos','Topi baseball berbahan drill dengan pengatur ukuran di bagian belakang.',59000.00,3,'seed-topi-baseball-polos.svg','active','2026-10-31 06:53:35','2026-10-31 06:53:35'),
(9,3,'Set Pisau Dapur Stainless','set-pisau-dapur-stainless','Set 5 pisau dapur stainless steel lengkap dengan blok kayu penyimpanan.',189000.00,17,'seed-set-pisau-dapur-stainless.svg','active','2026-11-01 06:53:35','2026-11-01 06:53:35'),
(10,3,'Wajan Anti Lengket 26 cm','wajan-anti-lengket-26-cm','Wajan berlapis anti lengket, gagang tahan panas, dan dapat digunakan di kompor induksi.',175000.00,21,'seed-wajan-anti-lengket-26-cm.svg','active','2026-11-02 06:53:35','2026-11-02 06:53:35'),
(11,3,'Botol Minum Termos 500 ml','botol-minum-termos-500-ml','Botol stainless dua lapis yang menjaga minuman tetap panas 12 jam atau dingin 24 jam.',99000.00,43,'seed-botol-minum-termos-500-ml.svg','active','2026-11-03 06:53:35','2026-11-03 06:53:35'),
(12,3,'Lampu Meja LED','lampu-meja-led','Lampu meja LED dengan tiga tingkat kecerahan dan leher fleksibel. Hemat energi.',135000.00,0,'seed-lampu-meja-led.svg','active','2026-11-04 06:53:35','2026-11-04 06:53:35'),
(13,4,'Matras Yoga 6 mm','matras-yoga-6-mm','Matras yoga TPE setebal 6 mm, permukaan anti slip, ringan, dan mudah digulung.',145000.00,26,'seed-matras-yoga-6-mm.svg','active','2026-11-05 06:53:35','2026-11-05 06:53:35'),
(14,4,'Dumbel Set 2 x 3 kg','dumbel-set-2-x-3-kg','Sepasang dumbel berlapis vinyl 3 kg, nyaman digenggam untuk latihan di rumah.',155000.00,15,'seed-dumbel-set-2-x-3-kg.svg','active','2026-11-06 06:53:35','2026-11-06 06:53:35'),
(15,4,'Bola Sepak Ukuran 5','bola-sepak-ukuran-5','Bola sepak ukuran standar dengan jahitan mesin, cocok untuk lapangan rumput maupun sintetis.',135000.00,23,'seed-bola-sepak-ukuran-5.svg','active','2026-11-07 06:53:35','2026-11-07 06:53:35'),
(16,4,'Tali Skipping Digital','tali-skipping-digital','Tali skipping dengan penghitung lompatan digital dan pegangan busa yang nyaman.',69000.00,3,'seed-tali-skipping-digital.svg','active','2026-11-08 06:53:35','2026-11-08 06:53:35'),
(17,5,'Buku Catatan A5 Dotted','buku-catatan-a5-dotted','Buku catatan A5 isi 160 halaman bertitik, kertas 100 gsm, dan sampul kulit sintetis.',45000.00,77,'seed-buku-catatan-a5-dotted.svg','active','2026-11-09 06:53:35','2026-11-09 06:53:35'),
(18,5,'Set Pulpen Gel 12 Warna','set-pulpen-gel-12-warna','Dua belas pulpen gel warna-warni dengan tinta yang cepat kering dan tidak mudah luntur.',39000.00,48,'seed-set-pulpen-gel-12-warna.svg','active','2026-11-10 06:53:35','2026-11-10 06:53:35'),
(19,5,'Novel Fiksi Petualangan','novel-fiksi-petualangan','Novel petualangan setebal 320 halaman tentang perjalanan menjelajahi pulau terpencil.',89000.00,18,'seed-novel-fiksi-petualangan.svg','active','2026-11-11 06:53:35','2026-11-11 06:53:35'),
(20,5,'Planner Mingguan 2027','planner-mingguan-2027','Planner mingguan untuk tahun 2027 lengkap dengan halaman target bulanan dan catatan.',75000.00,35,'seed-planner-mingguan-2027.svg','active','2026-11-12 06:53:35','2026-11-12 06:53:35');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `courier` varchar(30) NOT NULL,
  `tracking_number` varchar(50) DEFAULT NULL,
  `status` enum('pending','packing','shipped','delivered') NOT NULL DEFAULT 'pending',
  `shipped_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `shipments_updated_by_foreign` (`updated_by`),
  CONSTRAINT `shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `shipments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
INSERT INTO `shipments` VALUES
(1,1,'jne','JNE4810000000','delivered','2026-11-06 10:00:00','2026-11-08 10:00:00',2,'2026-11-05 10:00:00','2026-11-05 10:00:00'),
(2,2,'sicepat','SICEPAT4810007919','delivered','2026-11-09 10:30:00','2026-11-11 10:30:00',2,'2026-11-08 10:30:00','2026-11-08 10:30:00'),
(3,3,'jnt','JNT4810015838','delivered','2026-11-12 11:00:00','2026-11-14 11:00:00',2,'2026-11-11 11:00:00','2026-11-11 11:00:00'),
(4,4,'pos',NULL,'pending',NULL,NULL,NULL,'2026-11-14 11:30:00','2026-11-14 11:30:00'),
(5,5,'jne','JNE4810031676','delivered','2026-11-18 12:00:00','2026-11-20 12:00:00',2,'2026-11-17 12:00:00','2026-11-17 12:00:00'),
(6,6,'sicepat','SICEPAT4810039595','delivered','2026-11-21 12:30:00','2026-11-23 12:30:00',2,'2026-11-20 12:30:00','2026-11-20 12:30:00'),
(7,7,'jnt','JNT4810047514','delivered','2026-11-24 13:00:00','2026-11-26 13:00:00',2,'2026-11-23 13:00:00','2026-11-23 13:00:00'),
(8,8,'jne','JNE4810055433','shipped','2026-11-27 13:30:00',NULL,2,'2026-11-26 13:30:00','2026-11-26 13:30:00'),
(9,9,'sicepat','SICEPAT4810063352','shipped','2026-11-29 14:00:00',NULL,2,'2026-11-28 14:00:00','2026-11-28 14:00:00'),
(10,10,'jne',NULL,'packing',NULL,NULL,2,'2026-11-30 14:30:00','2026-11-30 14:30:00'),
(11,11,'pos',NULL,'packing',NULL,NULL,2,'2026-12-01 15:00:00','2026-12-01 15:00:00'),
(12,12,'jnt',NULL,'pending',NULL,NULL,NULL,'2026-12-02 15:30:00','2026-12-02 15:30:00'),
(13,13,'sicepat',NULL,'pending',NULL,NULL,NULL,'2026-12-03 16:00:00','2026-12-03 16:00:00');
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','operator','customer') NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator ShopEase','admin@shopease.test','081200000001','$2y$12$/QR.RpdX6hnTe4svu.JJ6eyOkQtTDw4eqJX5hfE.cElrhuU6PHZ.i','admin',1,'2026-12-03 06:53:35','2026-12-03 06:53:35'),
(2,'Operator Gudang','operator@shopease.test','081200000002','$2y$12$T24TA4KeY7ocHCOoZo2Zk.i6zbjGqajq.kthR3KjF3ZnWO/Q.GNc2','operator',1,'2026-12-03 06:53:35','2026-12-03 06:53:35'),
(3,'Budi Santoso','budi@shopease.test','081311112222','$2y$12$76wGGJxPXZ28yR2qtfykT.OO4P6DCVjyeYBiOByMvXETFC.IYmWgq','customer',1,'2026-10-24 06:53:35','2026-10-24 06:53:35'),
(4,'Siti Rahmawati','siti@shopease.test','081333334444','$2y$12$vWM25nZPo.xxW3HMCiEivu43Ioc/0pO.ywQHMmQfdwPjNx2XEJ9jq','customer',1,'2026-10-24 06:53:35','2026-10-24 06:53:35'),
(5,'Andi Pratama','andi@shopease.test','081355556666','$2y$12$9RCraoiNSPBekcDScNBwjOrG0lxWoJ6MOt6BKNPHldojP97nwXALq','customer',1,'2026-10-24 06:53:35','2026-10-24 06:53:35');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_shopease'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
