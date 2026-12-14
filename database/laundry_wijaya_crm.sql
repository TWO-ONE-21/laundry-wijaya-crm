-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: db_laundry_wijaya_crm
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.28-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `customer_carts`
--

DROP TABLE IF EXISTS `customer_carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_carts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `cart_json` longtext NOT NULL,
  `item_count` int(11) unsigned NOT NULL DEFAULT 0,
  `subtotal` int(11) unsigned NOT NULL DEFAULT 0,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_carts`
--

LOCK TABLES `customer_carts` WRITE;
/*!40000 ALTER TABLE `customer_carts` DISABLE KEYS */;
INSERT INTO `customer_carts` VALUES (1,9,'[{\"key\":\"e56589e393f6f58b7d03d2733c544508\",\"service_id\":4,\"name\":\"Cuci + Gosok (Setrika) Reguler\",\"price\":7000,\"unit_label\":\"kg\",\"qty\":4,\"fragrance\":\"Reverie Stronger\",\"treatment\":\"Standar Liquid Deterjen\",\"notes\":\"Pisahkan baju putih\"}]',1,28000,'2026-12-14 23:36:29'),(2,11,'[{\"key\":\"3c6dd958b18fbbef736c91c9c698c71e\",\"service_id\":15,\"name\":\"Bed Cover Besar\",\"price\":25000,\"unit_label\":\"pcs\",\"qty\":1,\"fragrance\":\"Superzet Magic-Acha\",\"treatment\":\"Alkalite Anti Noda\",\"notes\":\"\"}]',1,25000,'2026-12-14 22:11:29');
/*!40000 ALTER TABLE `customer_carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (41,'2026-12-14-000001','App\\Database\\Migrations\\CreateUsersTable','default','App',1797268287,1),(42,'2026-12-14-000002','App\\Database\\Migrations\\CreateServicesTable','default','App',1797268287,1),(43,'2026-12-14-000003','App\\Database\\Migrations\\CreatePromotionsTable','default','App',1797268287,1),(44,'2026-12-14-000004','App\\Database\\Migrations\\CreateOrdersTable','default','App',1797268287,1),(45,'2026-12-14-000005','App\\Database\\Migrations\\CreateOrderItemsTable','default','App',1797268287,1),(46,'2026-12-14-000006','App\\Database\\Migrations\\CreateSalesTargetsTable','default','App',1797268288,1),(47,'2026-12-14-000007','App\\Database\\Migrations\\CreateStoreProfilesTable','default','App',1797268288,1),(48,'2026-12-14-000008','App\\Database\\Migrations\\CreateCrmSupportTables','default','App',1797268288,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `recipient_role` varchar(20) NOT NULL DEFAULT 'admin',
  `title` varchar(140) NOT NULL,
  `message` varchar(255) NOT NULL,
  `link_url` varchar(255) NOT NULL DEFAULT '',
  `type` varchar(20) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `recipient_role_user_id_is_read` (`recipient_role`,`user_id`,`is_read`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,NULL,'admin','Bukti Transfer Masuk','Rafi Hidayat mengunggah bukti transfer BCA Rp 32.500.','admin/transaksi','warning',0,'2026-12-14 23:11:29'),(2,NULL,'owner','Bukti Transfer Masuk','Rafi Hidayat mengunggah bukti transfer BCA Rp 32.500.','owner/transaksi','info',0,'2026-12-14 23:11:29'),(3,3,'customer','Cucian Siap Diambil','Cucian Anda sudah selesai disetrika dan wangi! Silakan ambil di outlet.','user/pesanan','success',0,'2026-12-14 23:41:29');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `service_id` int(11) unsigned NOT NULL,
  `quantity` decimal(6,2) NOT NULL DEFAULT 1.00,
  `unit_label` varchar(10) NOT NULL DEFAULT 'kg',
  `unit_price` int(11) unsigned NOT NULL,
  `item_subtotal` int(11) unsigned NOT NULL,
  `fragrance_option` varchar(80) DEFAULT NULL,
  `extra_treatment` varchar(120) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_service_id_foreign` (`service_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(2,2,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(3,3,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(4,4,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(5,5,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(6,6,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(7,7,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(8,8,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(9,9,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(10,10,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(11,11,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(12,12,4,4.00,'kg',7000,28000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(13,13,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(14,14,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(15,15,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(16,16,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(17,17,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(18,18,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(19,19,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(20,20,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(21,21,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(22,22,9,3.50,'kg',9000,31500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(23,23,9,3.50,'kg',9000,31500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(24,24,9,3.50,'kg',9000,31500,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(25,25,9,3.50,'kg',9000,31500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(26,26,9,3.50,'kg',9000,31500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(27,27,9,3.50,'kg',9000,31500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(28,28,9,3.50,'kg',9000,31500,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(29,29,9,3.50,'kg',9000,31500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(30,30,9,3.50,'kg',9000,31500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(31,31,9,3.50,'kg',9000,31500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(32,32,17,5.00,'kg',6500,32500,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(33,33,17,5.00,'kg',6500,32500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(34,34,17,5.00,'kg',6500,32500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(35,35,17,5.00,'kg',6500,32500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(36,36,17,5.00,'kg',6500,32500,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(37,37,17,5.00,'kg',6500,32500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(38,38,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(39,39,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(40,40,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(41,41,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(42,42,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(43,43,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(44,44,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(45,45,3,4.50,'kg',6000,27000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(46,46,3,4.50,'kg',6000,27000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(47,47,3,4.50,'kg',6000,27000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(48,48,3,4.50,'kg',6000,27000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(49,49,3,4.50,'kg',6000,27000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(50,50,3,4.50,'kg',6000,27000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(51,51,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(52,52,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(53,53,8,3.50,'kg',7000,24500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(54,54,8,3.50,'kg',7000,24500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(55,55,8,3.50,'kg',7000,24500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(56,56,14,2.00,'pcs',15000,30000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(57,57,14,2.00,'pcs',15000,30000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(58,58,12,1.00,'pcs',25000,25000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(59,59,12,1.00,'pcs',25000,25000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(60,60,3,3.00,'kg',6000,18000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(61,61,4,3.00,'kg',7000,21000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(62,62,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(63,63,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(64,64,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(65,65,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(66,66,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(67,67,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(68,68,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(69,69,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(70,70,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(71,71,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(72,72,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(73,73,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(74,74,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(75,75,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(76,76,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(77,77,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(78,78,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(79,79,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(80,80,4,4.00,'kg',7000,28000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(81,81,9,3.00,'kg',9000,27000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(82,82,17,5.00,'kg',6500,32500,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(83,83,4,4.00,'kg',7000,28000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(84,84,10,3.50,'kg',8000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_ratings`
--

DROP TABLE IF EXISTS `order_ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_ratings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `rating` tinyint(1) unsigned NOT NULL,
  `review_text` text DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `replied_by` int(11) unsigned DEFAULT NULL,
  `replied_role` varchar(20) DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_ratings`
--

LOCK TABLES `order_ratings` WRITE;
/*!40000 ALTER TABLE `order_ratings` DISABLE KEYS */;
INSERT INTO `order_ratings` VALUES (1,11,3,5,'Cucian bersih banget, wangi Reverie Night Lady tahan seharian, lipatan rapi dan tidak pernah tertukar!','Terima kasih Kak Dinda! Ditunggu order berikutnya di Laundry Wijaya.',1,'owner','2026-12-15 00:11:28','2026-12-12 00:11:29'),(2,21,4,5,'Pelayanan cepat, kemarin pakai yang express 1 hari langsung selesai tepat waktu.','Siap Kak Rina, terima kasih sudah mempercayakan cuciannya kepada kami.',2,'admin','2026-12-15 00:11:28','2026-12-11 00:11:29'),(3,31,5,5,'Noda membandel di kemeja putih hilang pakai treatment Alkalite. Mantap!',NULL,NULL,NULL,NULL,'2026-12-13 00:11:29'),(4,37,6,4,'Paket anak kos 5 kg sangat hemat dan wanginya enak. Tinggal klik pesan dari web.',NULL,NULL,NULL,NULL,'2026-12-09 00:11:29');
/*!40000 ALTER TABLE `order_ratings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_code` varchar(40) NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `customer_name` varchar(120) DEFAULT NULL,
  `promotion_id` int(11) unsigned DEFAULT NULL,
  `order_channel` enum('online','walk_in') NOT NULL DEFAULT 'online',
  `fulfillment_type` enum('pickup','delivery') NOT NULL DEFAULT 'pickup',
  `courier_service` varchar(100) DEFAULT NULL,
  `shipping_cost` int(11) unsigned NOT NULL DEFAULT 0,
  `shipping_address` text DEFAULT NULL,
  `estimated_ready_at` datetime DEFAULT NULL,
  `tracking_note` varchar(255) DEFAULT NULL,
  `payment_method` enum('cod','transfer','qris') NOT NULL DEFAULT 'cod',
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `transfer_bank` varchar(40) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `subtotal` int(11) unsigned NOT NULL DEFAULT 0,
  `discount_amount` int(11) unsigned NOT NULL DEFAULT 0,
  `total_amount` int(11) unsigned NOT NULL DEFAULT 0,
  `status` enum('pending','washing','drying','ironing','ready_for_pickup','delivering','completed','cancelled') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_code` (`invoice_code`),
  KEY `orders_promotion_id_foreign` (`promotion_id`),
  KEY `status_created_at` (`status`,`created_at`),
  KEY `user_id_status` (`user_id`,`status`),
  CONSTRAINT `orders_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'LWJ-20260723-0001',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-07-25 10:07:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-07-23 10:07:00','2026-07-25 10:07:00','2026-07-23 10:07:00','2026-07-25 10:07:00'),(2,'LWJ-20260807-0002',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-08-09 11:14:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-08-07 11:14:00','2026-08-09 11:14:00','2026-08-07 11:14:00','2026-08-09 11:14:00'),(3,'LWJ-20260822-0003',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-08-24 12:21:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-08-22 12:21:00','2026-08-24 12:21:00','2026-08-22 12:21:00','2026-08-24 12:21:00'),(4,'LWJ-20260906-0004',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-09-08 13:28:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-09-06 13:28:00','2026-09-08 13:28:00','2026-09-06 13:28:00','2026-09-08 13:28:00'),(5,'LWJ-20260921-0005',3,'Dinda Ashary',NULL,'walk_in','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-09-23 14:35:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-21 14:35:00','2026-09-23 14:35:00','2026-09-21 14:35:00','2026-09-23 14:35:00'),(6,'LWJ-20261006-0006',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-10-08 15:42:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-10-06 15:42:00','2026-10-08 15:42:00','2026-10-06 15:42:00','2026-10-08 15:42:00'),(7,'LWJ-20261024-0007',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-10-26 16:49:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-10-24 16:49:00','2026-10-26 16:49:00','2026-10-24 16:49:00','2026-10-26 16:49:00'),(8,'LWJ-20261110-0008',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-11-12 17:01:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-11-10 17:01:00','2026-11-12 17:01:00','2026-11-10 17:01:00','2026-11-12 17:01:00'),(9,'LWJ-20261125-0009',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-11-27 18:08:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-11-25 18:08:00','2026-11-27 18:08:00','2026-11-25 18:08:00','2026-11-27 18:08:00'),(10,'LWJ-20261205-0010',3,'Dinda Ashary',1,'walk_in','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-12-07 09:15:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,5600,22400,'completed','2026-12-05 09:15:00','2026-12-07 09:15:00','2026-12-05 09:15:00','2026-12-07 09:15:00'),(11,'LWJ-20261211-0011',3,'Dinda Ashary',1,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-12-13 10:22:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,5600,27400,'completed','2026-12-11 10:22:00','2026-12-13 10:22:00','2026-12-11 10:22:00','2026-12-13 10:22:00'),(12,'LWJ-20260728-0012',4,'Rina Amelia',NULL,'online','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-07-30 11:29:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-07-28 11:29:00','2026-07-30 11:29:00','2026-07-28 11:29:00','2026-07-30 11:29:00'),(13,'LWJ-20260815-0013',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-08-17 12:36:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-08-15 12:36:00','2026-08-17 12:36:00','2026-08-15 12:36:00','2026-08-17 12:36:00'),(14,'LWJ-20260901-0014',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-09-03 13:43:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-09-01 13:43:00','2026-09-03 13:43:00','2026-09-01 13:43:00','2026-09-03 13:43:00'),(15,'LWJ-20260918-0015',4,'Rina Amelia',NULL,'walk_in','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-09-20 14:50:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-09-18 14:50:00','2026-09-20 14:50:00','2026-09-18 14:50:00','2026-09-20 14:50:00'),(16,'LWJ-20261004-0016',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-10-06 15:02:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-10-04 15:02:00','2026-10-06 15:02:00','2026-10-04 15:02:00','2026-10-06 15:02:00'),(17,'LWJ-20261021-0017',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-10-23 16:09:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-10-21 16:09:00','2026-10-23 16:09:00','2026-10-21 16:09:00','2026-10-23 16:09:00'),(18,'LWJ-20261107-0018',4,'Rina Amelia',NULL,'online','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-11-09 17:16:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-11-07 17:16:00','2026-11-09 17:16:00','2026-11-07 17:16:00','2026-11-09 17:16:00'),(19,'LWJ-20261123-0019',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-11-25 18:23:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-11-23 18:23:00','2026-11-25 18:23:00','2026-11-23 18:23:00','2026-11-25 18:23:00'),(20,'LWJ-20261204-0020',4,'Rina Amelia',1,'walk_in','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-12-06 09:30:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,5600,22400,'completed','2026-12-04 09:30:00','2026-12-06 09:30:00','2026-12-04 09:30:00','2026-12-06 09:30:00'),(21,'LWJ-20261210-0021',4,'Rina Amelia',1,'online','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-12-12 10:37:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,5600,22400,'completed','2026-12-10 10:37:00','2026-12-12 10:37:00','2026-12-10 10:37:00','2026-12-12 10:37:00'),(22,'LWJ-20260730-0022',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-08-01 11:44:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',31500,0,36500,'completed','2026-07-30 11:44:00','2026-08-01 11:44:00','2026-07-30 11:44:00','2026-08-01 11:44:00'),(23,'LWJ-20260817-0023',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-08-19 12:51:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,31500,0,36500,'completed','2026-08-17 12:51:00','2026-08-19 12:51:00','2026-08-17 12:51:00','2026-08-19 12:51:00'),(24,'LWJ-20260904-0024',5,'Putri Ayu Lestari',NULL,'online','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-09-06 13:03:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',31500,0,31500,'completed','2026-09-04 13:03:00','2026-09-06 13:03:00','2026-09-04 13:03:00','2026-09-06 13:03:00'),(25,'LWJ-20260922-0025',5,'Putri Ayu Lestari',NULL,'walk_in','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-09-24 14:10:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,31500,0,31500,'completed','2026-09-22 14:10:00','2026-09-24 14:10:00','2026-09-22 14:10:00','2026-09-24 14:10:00'),(26,'LWJ-20261008-0026',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-10-10 15:17:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',31500,0,36500,'completed','2026-10-08 15:17:00','2026-10-10 15:17:00','2026-10-08 15:17:00','2026-10-10 15:17:00'),(27,'LWJ-20261026-0027',5,'Putri Ayu Lestari',NULL,'online','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-10-28 16:24:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',31500,0,31500,'completed','2026-10-26 16:24:00','2026-10-28 16:24:00','2026-10-26 16:24:00','2026-10-28 16:24:00'),(28,'LWJ-20261113-0028',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-11-15 17:31:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',31500,0,36500,'completed','2026-11-13 17:31:00','2026-11-15 17:31:00','2026-11-13 17:31:00','2026-11-15 17:31:00'),(29,'LWJ-20261127-0029',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-11-29 18:38:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,31500,0,36500,'completed','2026-11-27 18:38:00','2026-11-29 18:38:00','2026-11-27 18:38:00','2026-11-29 18:38:00'),(30,'LWJ-20261206-0030',5,'Putri Ayu Lestari',1,'walk_in','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-12-08 09:45:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',31500,6300,25200,'completed','2026-12-06 09:45:00','2026-12-08 09:45:00','2026-12-06 09:45:00','2026-12-08 09:45:00'),(31,'LWJ-20261212-0031',5,'Putri Ayu Lestari',1,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-12-14 10:52:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,31500,6300,30200,'completed','2026-12-12 10:52:00','2026-12-14 10:52:00','2026-12-12 10:52:00','2026-12-14 10:52:00'),(32,'LWJ-20260805-0032',6,'Rafi Hidayat',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-08-07 11:04:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',32500,0,37500,'completed','2026-08-05 11:04:00','2026-08-07 11:04:00','2026-08-05 11:04:00','2026-08-07 11:04:00'),(33,'LWJ-20260829-0033',6,'Rafi Hidayat',NULL,'online','pickup',NULL,0,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-08-31 12:11:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',32500,0,32500,'completed','2026-08-29 12:11:00','2026-08-31 12:11:00','2026-08-29 12:11:00','2026-08-31 12:11:00'),(34,'LWJ-20260924-0034',6,'Rafi Hidayat',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-09-26 13:18:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',32500,0,37500,'completed','2026-09-24 13:18:00','2026-09-26 13:18:00','2026-09-24 13:18:00','2026-09-26 13:18:00'),(35,'LWJ-20261020-0035',6,'Rafi Hidayat',NULL,'walk_in','pickup',NULL,0,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-10-22 14:25:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,32500,0,32500,'completed','2026-10-20 14:25:00','2026-10-22 14:25:00','2026-10-20 14:25:00','2026-10-22 14:25:00'),(36,'LWJ-20261115-0036',6,'Rafi Hidayat',2,'online','pickup',NULL,0,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-11-17 15:32:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',32500,3250,29250,'completed','2026-11-15 15:32:00','2026-11-17 15:32:00','2026-11-15 15:32:00','2026-11-17 15:32:00'),(37,'LWJ-20261205-0037',6,'Rafi Hidayat',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-12-07 16:39:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,32500,3250,34250,'completed','2026-12-05 16:39:00','2026-12-07 16:39:00','2026-12-05 16:39:00','2026-12-07 16:39:00'),(38,'LWJ-20260802-0038',7,'Budi Santoso',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-08-04 17:46:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-08-02 17:46:00','2026-08-04 17:46:00','2026-08-02 17:46:00','2026-08-04 17:46:00'),(39,'LWJ-20260825-0039',7,'Budi Santoso',NULL,'online','pickup',NULL,0,'Air Batu, Kab. Asahan','2026-08-27 18:53:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-08-25 18:53:00','2026-08-27 18:53:00','2026-08-25 18:53:00','2026-08-27 18:53:00'),(40,'LWJ-20260918-0040',7,'Budi Santoso',NULL,'walk_in','pickup',NULL,0,'Air Batu, Kab. Asahan','2026-09-20 09:05:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-09-18 09:05:00','2026-09-20 09:05:00','2026-09-18 09:05:00','2026-09-20 09:05:00'),(41,'LWJ-20261012-0041',7,'Budi Santoso',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-10-14 10:12:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-10-12 10:12:00','2026-10-14 10:12:00','2026-10-12 10:12:00','2026-10-14 10:12:00'),(42,'LWJ-20261105-0042',7,'Budi Santoso',NULL,'online','pickup',NULL,0,'Air Batu, Kab. Asahan','2026-11-07 11:19:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-11-05 11:19:00','2026-11-07 11:19:00','2026-11-05 11:19:00','2026-11-07 11:19:00'),(43,'LWJ-20261129-0043',7,'Budi Santoso',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-12-01 12:26:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,2800,30200,'completed','2026-11-29 12:26:00','2026-12-01 12:26:00','2026-11-29 12:26:00','2026-12-01 12:26:00'),(44,'LWJ-20261207-0044',7,'Budi Santoso',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-12-09 13:33:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,2800,30200,'completed','2026-12-07 13:33:00','2026-12-09 13:33:00','2026-12-07 13:33:00','2026-12-09 13:33:00'),(45,'LWJ-20260809-0045',8,'Fajar Pratama',NULL,'walk_in','pickup',NULL,0,'Kisaran Timur, Kab. Asahan','2026-08-11 14:40:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',27000,0,27000,'completed','2026-08-09 14:40:00','2026-08-11 14:40:00','2026-08-09 14:40:00','2026-08-11 14:40:00'),(46,'LWJ-20260904-0046',8,'Fajar Pratama',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Timur, Kab. Asahan','2026-09-06 15:47:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',27000,0,32000,'completed','2026-09-04 15:47:00','2026-09-06 15:47:00','2026-09-04 15:47:00','2026-09-06 15:47:00'),(47,'LWJ-20260930-0047',8,'Fajar Pratama',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Timur, Kab. Asahan','2026-10-02 16:54:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,27000,0,32000,'completed','2026-09-30 16:54:00','2026-10-02 16:54:00','2026-09-30 16:54:00','2026-10-02 16:54:00'),(48,'LWJ-20261026-0048',8,'Fajar Pratama',NULL,'online','pickup',NULL,0,'Kisaran Timur, Kab. Asahan','2026-10-28 17:06:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',27000,0,27000,'completed','2026-10-26 17:06:00','2026-10-28 17:06:00','2026-10-26 17:06:00','2026-10-28 17:06:00'),(49,'LWJ-20261119-0049',8,'Fajar Pratama',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Timur, Kab. Asahan','2026-11-21 18:13:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,27000,2700,29300,'completed','2026-11-19 18:13:00','2026-11-21 18:13:00','2026-11-19 18:13:00','2026-11-21 18:13:00'),(50,'LWJ-20261203-0050',8,'Fajar Pratama',2,'walk_in','pickup',NULL,0,'Kisaran Timur, Kab. Asahan','2026-12-05 09:20:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',27000,2700,24300,'completed','2026-12-03 09:20:00','2026-12-05 09:20:00','2026-12-03 09:20:00','2026-12-05 09:20:00'),(51,'LWJ-20260918-0051',9,'Sari Dewi',3,'online','pickup',NULL,0,'Sei Dadap, Kab. Asahan','2026-09-20 10:27:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,5000,23000,'completed','2026-09-18 10:27:00','2026-09-20 10:27:00','2026-09-18 10:27:00','2026-09-20 10:27:00'),(52,'LWJ-20261123-0052',9,'Sari Dewi',3,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Sei Dadap, Kab. Asahan','2026-11-25 11:34:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,5000,28000,'completed','2026-11-23 11:34:00','2026-11-25 11:34:00','2026-11-23 11:34:00','2026-11-25 11:34:00'),(53,'LWJ-20260914-0053',10,'Indah Permata',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Empat, Kab. Asahan','2026-09-16 12:41:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,24500,0,29500,'completed','2026-09-14 12:41:00','2026-09-16 12:41:00','2026-09-14 12:41:00','2026-09-16 12:41:00'),(54,'LWJ-20261024-0054',10,'Indah Permata',3,'online','pickup',NULL,0,'Simpang Empat, Kab. Asahan','2026-10-26 13:48:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',24500,5000,19500,'completed','2026-10-24 13:48:00','2026-10-26 13:48:00','2026-10-24 13:48:00','2026-10-26 13:48:00'),(55,'LWJ-20261125-0055',10,'Indah Permata',3,'walk_in','pickup',NULL,0,'Simpang Empat, Kab. Asahan','2026-11-27 14:00:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,24500,5000,19500,'completed','2026-11-25 14:00:00','2026-11-27 14:00:00','2026-11-25 14:00:00','2026-11-27 14:00:00'),(56,'LWJ-20260827-0056',11,'Nadia Khairani',5,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Pulau Rakyat, Kab. Asahan','2026-08-29 15:07:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',30000,3000,32000,'completed','2026-08-27 15:07:00','2026-08-29 15:07:00','2026-08-27 15:07:00','2026-08-29 15:07:00'),(57,'LWJ-20261103-0057',11,'Nadia Khairani',5,'online','pickup',NULL,0,'Pulau Rakyat, Kab. Asahan','2026-11-05 16:14:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',30000,3000,27000,'completed','2026-11-03 16:14:00','2026-11-05 16:14:00','2026-11-03 16:14:00','2026-11-05 16:14:00'),(58,'LWJ-20260819-0058',12,'Dimas Saputra',5,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Rawang Panca Arga, Asahan','2026-08-21 17:21:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',25000,3000,27000,'completed','2026-08-19 17:21:00','2026-08-21 17:21:00','2026-08-19 17:21:00','2026-08-21 17:21:00'),(59,'LWJ-20261028-0059',12,'Dimas Saputra',5,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Rawang Panca Arga, Asahan','2026-10-30 18:28:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,25000,3000,27000,'completed','2026-10-28 18:28:00','2026-10-30 18:28:00','2026-10-28 18:28:00','2026-10-30 18:28:00'),(60,'LWJ-20260916-0060',13,'Wulan Safitri',NULL,'walk_in','pickup',NULL,0,'Meranti, Kab. Asahan','2026-09-18 09:35:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',18000,0,18000,'completed','2026-09-16 09:35:00','2026-09-18 09:35:00','2026-09-16 09:35:00','2026-09-18 09:35:00'),(61,'LWJ-20260908-0061',14,'Hendri Gunawan',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Barat, Kab. Asahan','2026-09-10 10:42:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,21000,0,26000,'completed','2026-09-08 10:42:00','2026-09-10 10:42:00','2026-09-08 10:42:00','2026-09-10 10:42:00'),(62,'LWJ-20260718-0062',NULL,'Ibu Yanti',6,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-07-20 10:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,3000,25000,'completed','2026-07-18 10:30:00','2026-07-18 10:30:00','2026-07-18 10:30:00','2026-07-18 10:30:00'),(63,'LWJ-20260802-0063',NULL,'Pak Hendra',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-08-04 11:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-08-02 11:30:00','2026-08-02 11:30:00','2026-08-02 11:30:00','2026-08-02 11:30:00'),(64,'LWJ-20260817-0064',NULL,'Kak Rizky',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-08-19 12:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-08-17 12:30:00','2026-08-17 12:30:00','2026-08-17 12:30:00','2026-08-17 12:30:00'),(65,'LWJ-20260901-0065',NULL,'Ibu Marlina',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-09-03 13:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-01 13:30:00','2026-09-01 13:30:00','2026-09-01 13:30:00','2026-09-01 13:30:00'),(66,'LWJ-20260914-0066',NULL,'Bang Andre',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-09-16 14:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-14 14:30:00','2026-09-14 14:30:00','2026-09-14 14:30:00','2026-09-14 14:30:00'),(67,'LWJ-20260928-0067',NULL,'Kak Sinta',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-09-30 15:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-28 15:30:00','2026-09-28 15:30:00','2026-09-28 15:30:00','2026-09-28 15:30:00'),(68,'LWJ-20261011-0068',NULL,'Pak Darmawan',6,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-10-13 16:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,3000,25000,'completed','2026-10-11 16:30:00','2026-10-11 16:30:00','2026-10-11 16:30:00','2026-10-11 16:30:00'),(69,'LWJ-20261026-0069',NULL,'Ibu Ratna',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-10-28 17:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-10-26 17:30:00','2026-10-26 17:30:00','2026-10-26 17:30:00','2026-10-26 17:30:00'),(70,'LWJ-20261107-0070',NULL,'Kak Yoga',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-11-09 18:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-11-07 18:30:00','2026-11-07 18:30:00','2026-11-07 18:30:00','2026-11-07 18:30:00'),(71,'LWJ-20261120-0071',NULL,'Ibu Nurul',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-11-22 10:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-11-20 10:30:00','2026-11-20 10:30:00','2026-11-20 10:30:00','2026-11-20 10:30:00'),(72,'LWJ-20261127-0072',NULL,'Pak Ilham',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-11-29 11:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-11-27 11:30:00','2026-11-27 11:30:00','2026-11-27 11:30:00','2026-11-27 11:30:00'),(73,'LWJ-20261203-0073',NULL,'Kak Melati',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-05 12:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-03 12:30:00','2026-12-03 12:30:00','2026-12-03 12:30:00','2026-12-03 12:30:00'),(74,'LWJ-20261206-0074',NULL,'Ibu Kartika',6,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-08 13:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,3000,25000,'completed','2026-12-06 13:30:00','2026-12-06 13:30:00','2026-12-06 13:30:00','2026-12-06 13:30:00'),(75,'LWJ-20261209-0075',NULL,'Bang Feri',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-11 14:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-09 14:30:00','2026-12-09 14:30:00','2026-12-09 14:30:00','2026-12-09 14:30:00'),(76,'LWJ-20261210-0076',NULL,'Kak Nia',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-12 15:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-10 15:30:00','2026-12-10 15:30:00','2026-12-10 15:30:00','2026-12-10 15:30:00'),(77,'LWJ-20261211-0077',NULL,'Pak Syahrul',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-13 16:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-11 16:30:00','2026-12-11 16:30:00','2026-12-11 16:30:00','2026-12-11 16:30:00'),(78,'LWJ-20261213-0078',NULL,'Ibu Halimah',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-15 17:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-13 17:30:00','2026-12-13 17:30:00','2026-12-13 17:30:00','2026-12-13 17:30:00'),(79,'LWJ-20261214-0079',NULL,'Kak Bagus',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-16 18:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-14 18:30:00','2026-12-14 18:30:00','2026-12-14 18:30:00','2026-12-14 18:30:00'),(80,'LWJ-20261215-0080',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Ambil langsung di Outlet Laundry Wijaya','2026-12-17 00:11:29','Pakaian sudah selesai disetrika, wangi Reverie Night Lady, dan siap diambil.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'ready_for_pickup','2026-12-14 10:11:29',NULL,'2026-12-14 10:11:29','2026-12-15 00:11:28'),(81,'LWJ-20261215-0081',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-12-17 00:11:29','Kurir sedang mengantar cucian rapi ke alamat Desa Gajah.','cod','unpaid',NULL,NULL,27000,0,32000,'delivering',NULL,NULL,'2026-12-14 14:11:29','2026-12-15 00:11:28'),(82,'LWJ-20261215-0082',6,'Rafi Hidayat',NULL,'online','pickup',NULL,0,'Ambil langsung di Outlet Laundry Wijaya','2026-12-17 00:11:29','Bukti transfer ke Bank BCA telah diunggah, menunggu verifikasi Admin.','transfer','unpaid','bca','uploads/payments/demo-bukti-transfer.svg',32500,0,32500,'pending',NULL,NULL,'2026-12-14 22:11:29','2026-12-15 00:11:28'),(83,'LWJ-20261215-0083',9,'Sari Dewi',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Sei Dadap, Kab. Asahan','2026-12-17 00:11:29','Pembayaran terverifikasi. Pakaian sedang dalam proses pencucian (1 Mesin 1 Pelanggan).','transfer','paid','mandiri','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'washing','2026-12-14 19:11:29',NULL,'2026-12-14 19:11:29','2026-12-15 00:11:28'),(84,'LWJ-20261215-0084',5,'Putri Ayu Lestari',NULL,'online','pickup',NULL,0,'Ambil langsung di Outlet Laundry Wijaya','2026-12-17 00:11:29','Pakaian sudah dikeringkan dan sedang tahap penyetrikaan uap + parfum.','cod','unpaid',NULL,NULL,28000,0,28000,'ironing',NULL,NULL,'2026-12-14 20:11:29','2026-12-15 00:11:28');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(40) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percent','fixed') NOT NULL DEFAULT 'percent',
  `discount_value` int(11) unsigned NOT NULL,
  `min_purchase` int(11) unsigned NOT NULL DEFAULT 0,
  `target_segment` enum('all','non_member','champions','loyal','potential','at_risk','lost') NOT NULL DEFAULT 'all',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (1,'CHAMP20','Diskon Eksklusif Member Prioritas 20%','Apresiasi spesial untuk pelanggan paling aktif yang setia mencuci di Laundry Wijaya.','percent',20,25000,'champions','2026-10-31','2027-03-15',1,'2026-12-15 00:11:28','2026-12-15 00:11:28'),(2,'LOYAL10','Voucher Pelanggan Setia 10%','Potongan 10% khusus pelanggan setia untuk layanan cuci gosok maupun express.','percent',10,20000,'loyal','2026-10-31','2027-03-15',1,'2026-12-15 00:11:28','2026-12-15 00:11:28'),(3,'POTEN5K','Hemat Rp 5.000 Cuci Berikutnya','Potongan langsung Rp 5.000 agar cucian rutin Anda makin hemat dan praktis.','fixed',5000,20000,'potential','2026-10-31','2027-03-15',1,'2026-12-15 00:11:28','2026-12-15 00:11:28'),(4,'WINBACK15','Promo Kangen Spesial 15%','Kami rindu kunjungan Anda! Nikmati diskon spesial 15% untuk pesanan berikutnya.','percent',15,15000,'at_risk','2026-10-31','2027-03-15',1,'2026-12-15 00:11:28','2026-12-15 00:11:28'),(5,'WIJAYAUMUM','Potongan Rp 3.000 Semua Pelanggan','Promo hemat untuk seluruh pelanggan terdaftar Laundry Wijaya.','fixed',3000,15000,'all','2026-10-31','2027-03-15',1,'2026-12-15 00:11:28','2026-12-15 00:11:28'),(6,'NONMEMBER3K','Voucher Hemat Pelanggan Baru Rp 3K','Potongan perkenalan Rp 3.000 untuk transaksi pertama atau pemesanan langsung di outlet.','fixed',3000,15000,'non_member','2026-10-31','2027-03-15',1,'2026-12-15 00:11:28','2026-12-15 00:11:28');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales_targets`
--

DROP TABLE IF EXISTS `sales_targets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales_targets` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `period_year` smallint(5) unsigned NOT NULL,
  `period_month` tinyint(3) unsigned NOT NULL,
  `target_amount` int(11) unsigned NOT NULL,
  `updated_by` int(11) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `period_year_period_month` (`period_year`,`period_month`),
  KEY `sales_targets_updated_by_foreign` (`updated_by`),
  CONSTRAINT `sales_targets_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales_targets`
--

LOCK TABLES `sales_targets` WRITE;
/*!40000 ALTER TABLE `sales_targets` DISABLE KEYS */;
INSERT INTO `sales_targets` VALUES (1,2026,7,110000,1,'2026-12-15 00:11:28'),(2,2026,8,420000,1,'2026-12-15 00:11:28'),(3,2026,9,410000,1,'2026-12-15 00:11:28'),(4,2026,10,435000,1,'2026-12-15 00:11:28'),(5,2026,11,440000,1,'2026-12-15 00:11:28'),(6,2026,12,465000,1,'2026-12-15 00:11:28');
/*!40000 ALTER TABLE `sales_targets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `category` enum('kiloan','satuan','express','paket_hemat') NOT NULL DEFAULT 'kiloan',
  `unit_label` enum('kg','pcs') NOT NULL DEFAULT 'kg',
  `min_qty` decimal(5,2) NOT NULL DEFAULT 1.00,
  `estimated_duration` varchar(60) NOT NULL DEFAULT '2-3 Hari',
  `description` text DEFAULT NULL,
  `price` int(11) unsigned NOT NULL,
  `daily_quota` int(11) unsigned NOT NULL DEFAULT 100,
  `image_path` varchar(255) DEFAULT NULL,
  `allow_fragrance_choice` tinyint(1) NOT NULL DEFAULT 1,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Cuci Saja (Reguler)','kiloan','kg',1.00,'1 Hari','Pencucian bersih higienis 1 mesin 1 pelanggan dengan Liquid Detergent. Cocok untuk pakaian harian.',5000,150,'assets/images/docs/outlet-depan.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(2,'Cuci Kering (Reguler)','kiloan','kg',1.00,'1-2 Hari','Cuci bersih plus pengeringan mesin tuntas tanpa bau apek.',6000,150,'assets/images/docs/bahan-liquid-1.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(3,'Cuci + Lipat Reguler','kiloan','kg',1.00,'3 Hari','Layanan favorit harian: cuci bersih, kering, wangi parfum laundry, lipat rapi dan dikemas per nama.',6000,180,'assets/images/docs/hasil-rapi-1.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(4,'Cuci + Gosok (Setrika) Reguler','kiloan','kg',1.00,'3 Hari','Paket lengkap cuci bersih, pengeringan, setrika uap rapi dengan parfum pilihan, dan kemasan plastik anti debu.',7000,180,'assets/images/docs/hasil-rapi-2.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(5,'Setrika Saja (Reguler)','kiloan','kg',1.00,'2 Hari','Jasa setrika uap licin dan semprot pewangi laundry tahan lama agar pakaian siap pakai.',5000,120,'assets/images/docs/parfum-reverie-night.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(6,'Baju Putih (Cuci + Lipat)','kiloan','kg',1.00,'3 Hari','Perawatan khusus pakaian putih dengan tambahan Alkalite pembersih noda agar tetap cerah cemerlang.',8000,80,'assets/images/docs/bahan-alkalite-1.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(7,'Baju Putih (Cuci + Setrika)','kiloan','kg',1.00,'3 Hari','Cuci khusus baju putih anti kusam dengan Alkalite ditambah setrika licin dan parfum tahan lama.',10000,80,'assets/images/docs/bahan-alkalite-2.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(8,'Cuci + Lipat Express (1 Hari)','express','kg',1.00,'1 Hari','Proses prioritas selesai 24 jam. Bersih, wangi, terlipat rapi.',7000,100,'assets/images/docs/hasil-rapi-1.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(9,'Cuci + Gosok Express (1 Hari)','express','kg',1.00,'1 Hari','Cuci komplit + setrika prioritas selesai dalam 1 hari kerja.',9000,100,'assets/images/docs/parfum-reverie-stronger.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(10,'Cuci + Lipat Kilat 6 Jam','express','kg',3.00,'6 Jam','Layanan super cepat selesai dalam 6 jam (minimal order 3 kg sesuai ketentuan Laundry Wijaya).',8000,60,'assets/images/docs/spanduk-harga.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(11,'Cuci + Gosok Kilat 6 Jam','express','kg',3.00,'6 Jam','Cuci bersih, kering, setrika rapi, dan wangi siap pakai dalam 6 jam (minimal 3 kg).',11000,60,'assets/images/docs/parfum-superzet.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(12,'Jas Sepasang (Satuan)','satuan','pcs',1.00,'3 Hari','Perawatan lembut jas dan celana bahan tanpa merusak struktur kain.',25000,40,'assets/images/docs/hasil-rapi-2.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(13,'Kebaya / Songket (Satuan)','satuan','pcs',1.00,'3 Hari','Pencucian khusus busana payet, kebaya, dan songket agar motif tetap awet.',10000,50,'assets/images/docs/parfum-reverie-stronger.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(14,'Selimut Sedang / Besar','satuan','pcs',1.00,'3 Hari','Pencucian menyeluruh selimut ukuran sedang hingga besar bebas tungau dan harum segar.',15000,50,'assets/images/docs/bahan-liquid-2.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(15,'Bed Cover Besar','satuan','pcs',1.00,'3 Hari','Cuci & pengeringan maksimal untuk bed cover ukuran besar agar tetap mengembang dan lembut.',25000,35,'assets/images/docs/outlet-depan.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(16,'Sprei Cuci + Gosok 1 Set','satuan','pcs',1.00,'2-3 Hari','Cuci bersih dan setrika sprei beserta sarung bantal & guling.',10000,60,'assets/images/docs/hasil-rapi-1.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(17,'Paket Anak Kos 5 Kg (Cuci+Gosok)','paket_hemat','kg',5.00,'2 Hari','Tarif spesial Rp 6.500/kg untuk cucian mingguan minimal 5 kg. Sudah termasuk setrika & parfum pilihan.',6500,120,'assets/images/docs/hasil-rapi-1.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28'),(18,'Paket Keluarga 10 Kg + Alkalite','paket_hemat','kg',10.00,'2 Hari','Tarif ekonomis keluarga minimal 10 kg dengan bonus pembersih noda Alkalite untuk pakaian anak & kerja.',6200,100,'assets/images/docs/bahan-alkalite-1.jpg',1,1,'2026-07-18 00:11:28','2026-12-15 00:11:28');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_profiles`
--

DROP TABLE IF EXISTS `store_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `store_profiles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `store_name` varchar(150) NOT NULL,
  `owner_name` varchar(120) NOT NULL,
  `tagline` varchar(160) NOT NULL DEFAULT '1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi',
  `address` text NOT NULL,
  `maps_url` varchar(500) DEFAULT NULL,
  `operating_hours` varchar(120) NOT NULL,
  `contact_whatsapp` varchar(30) NOT NULL,
  `contact_whatsapp_2` varchar(30) DEFAULT NULL,
  `bank_accounts_json` text DEFAULT NULL,
  `qris_image_path` varchar(255) DEFAULT NULL,
  `qris_nmid` varchar(80) DEFAULT NULL,
  `rfm_config_json` text NOT NULL,
  `history_text` text DEFAULT NULL,
  `vision_text` text DEFAULT NULL,
  `mission_text` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_profiles`
--

LOCK TABLES `store_profiles` WRITE;
/*!40000 ALTER TABLE `store_profiles` DISABLE KEYS */;
INSERT INTO `store_profiles` VALUES (1,'Laundry Wijaya','Saskia','1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi','Jl. Lintas Simpang Desa Gajah, Kab. Asahan, Sumatera Utara','https://www.google.com/maps/search/?api=1&query=Jl.+Lintas+Simpang+Desa+Gajah','Setiap Hari, 08.00 – 21.00 WIB','0831-5925-3106','0852-7000-3150','{\"bca\":{\"name\":\"Bank BCA\",\"account\":\"5400-8812-3150\",\"holder\":\"Saskia (Laundry Wijaya)\"},\"mandiri\":{\"name\":\"Bank Mandiri\",\"account\":\"107-00-1892-3150\",\"holder\":\"Saskia (Laundry Wijaya)\"},\"bri\":{\"name\":\"Bank BRI\",\"account\":\"0334-01-004512-53-8\",\"holder\":\"Saskia (Laundry Wijaya)\"}}','assets/images/qris-laundry-wijaya.svg','ID1026003152026','{\"recency\":{\"s5\":7,\"s4\":14,\"s3\":30,\"s2\":60},\"frequency\":{\"s5\":10,\"s4\":6,\"s3\":3,\"s2\":2},\"monetary\":{\"s5\":250000,\"s4\":150000,\"s3\":75000,\"s2\":30000}}','Laundry Wijaya merupakan usaha yang bergerak di bidang jasa pencucian dan perawatan pakaian di Jl. Lintas Simpang Desa Gajah. Usaha ini didirikan untuk membantu mahasiswa, pekerja kantoran, keluarga, dan anak kos yang membutuhkan layanan cuci, pengeringan, hingga setrika yang higienis dengan konsep 1 Mesin 1 Pelanggan.','Menjadi usaha laundry yang terpercaya, berkualitas, dan menjadi pilihan utama masyarakat dalam memenuhi kebutuhan pencucian dan perawatan pakaian.','1. Memberikan pelayanan pencucian pakaian yang bersih, wangi, dan rapi.\n2. Menyediakan layanan dengan harga yang sesuai dan terjangkau.\n3. Menjaga kualitas pakaian pelanggan agar tidak rusak atau tertukar (1 Mesin 1 Pelanggan).\n4. Meningkatkan pelayanan melalui pemanfaatan sistem informasi digital.\n5. Membangun hubungan baik dengan pelanggan agar menjadi pelanggan tetap.','2026-12-15 00:11:28');
/*!40000 ALTER TABLE `store_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('owner','admin','customer') NOT NULL DEFAULT 'customer',
  `loyalty_points` int(11) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'owner','Saskia (Owner)','owner@laundrywijaya.com','083159253106','Jl. Lintas Simpang Desa Gajah','$2y$10$wsvaOx.HsxmOACdhRYzPNuxR2pQRwYi618mDHLKAICuRg/XIBdfO.','owner',0,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(2,'admin','Admin Kasir Wijaya','admin@laundrywijaya.com','085270003150','Jl. Lintas Simpang Desa Gajah','$2y$10$kJqXvhJNGTdUArMSwpEK/.9gIPh3oXfvsw/A9EWQDNXvcrAag9qdC','admin',0,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(3,'dinda','Dinda Ashary','dinda@gmail.com','085277889901','Simpang Desa Gajah Dusun II','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',38,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(4,'rina','Rina Amelia','rina@gmail.com','081264001122','Desa Gajah, Kec. Meranti','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',32,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(5,'putri','Putri Ayu Lestari','putri@gmail.com','081377881122','Perumahan Graha Simpang Gajah','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',31,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(6,'rafi','Rafi Hidayat','rafi@gmail.com','082166778899','Kos Mahasiswa Jl. Lintas Desa Gajah','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',19,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(7,'budi','Budi Santoso','budi@gmail.com','085360112233','Air Batu, Kab. Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',21,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(8,'fajar','Fajar Pratama','fajar@gmail.com','081275889911','Kisaran Timur, Kab. Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',17,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(9,'sari','Sari Dewi','sari@gmail.com','082277445566','Sei Dadap, Kab. Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',9,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(10,'indah','Indah Permata','indah@gmail.com','081376554422','Simpang Empat, Kab. Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',10,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(11,'nadia','Nadia Khairani','nadia@gmail.com','085261223344','Pulau Rakyat, Kab. Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',5,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(12,'dimas','Dimas Saputra','dimas@gmail.com','081396554433','Rawang Panca Arga, Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',5,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(13,'wulan','Wulan Safitri','wulan@gmail.com','082163445511','Meranti, Kab. Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',2,'2026-07-08 00:11:28','2026-12-15 00:11:28'),(14,'hendri','Hendri Gunawan','hendri@gmail.com','085270998877','Kisaran Barat, Kab. Asahan','$2y$10$OkkhW.OyF3tJ9DpuLIchzeeevVP/p8OOQ0M2icr2Jc.RS38yY7C2C','customer',2,'2026-07-08 00:11:28','2026-12-15 00:11:28');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_laundry_wijaya_crm'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15  0:11:29
