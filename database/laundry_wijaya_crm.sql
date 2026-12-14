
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
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `actor_name` varchar(120) NOT NULL DEFAULT 'System',
  `actor_role` varchar(20) NOT NULL DEFAULT 'system',
  `module` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL,
  `target_table` varchar(60) DEFAULT NULL,
  `target_id` int(11) unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `changes_json` text DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL DEFAULT '127.0.0.1',
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `module_created_at` (`module`,`created_at`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'Saskia (Owner)','owner','auth','login','users',1,'Saskia (Owner) masuk ke dashboard analitik.',NULL,'127.0.0.1',NULL,'2026-12-14 21:22:45'),(2,15,'Maya CS & Sales','cs','complaint','reply','complaints',1,'CS membalas tiket komplain Dinda Ashary & set status Diproses.',NULL,'127.0.0.1',NULL,'2026-12-15 00:22:45'),(3,2,'Admin Kasir Wijaya','admin','customer','update','users',9,'Admin memperbarui tahap Sales Pipeline Sari Dewi ke DEAL.',NULL,'127.0.0.1',NULL,'2026-12-15 01:22:45');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `complaint_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_replies` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` int(11) unsigned NOT NULL,
  `sender_id` int(11) unsigned DEFAULT NULL,
  `sender_role` varchar(20) NOT NULL DEFAULT 'customer',
  `channel` varchar(20) NOT NULL DEFAULT 'web',
  `message` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_replies_sender_id_foreign` (`sender_id`),
  KEY `complaint_id` (`complaint_id`),
  CONSTRAINT `complaint_replies_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `complaint_replies_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `complaint_replies` WRITE;
/*!40000 ALTER TABLE `complaint_replies` DISABLE KEYS */;
INSERT INTO `complaint_replies` VALUES (1,1,15,'cs','web','Siap Kak Dinda (Member VIP), kemeja putih langsung kami lakukan treatment anti-noda Alkalite gratis hari ini ya.','2026-12-15 00:22:45'),(2,1,3,'customer','web','Baik Kak Maya, terima kasih atas respons cepatnya!','2026-12-15 00:52:45'),(3,3,15,'cs','whatsapp','Sudah kami sinkronkan ya Kak Rafi, total 19 poin loyalitas sudah aktif di profil member Anda.','2026-12-14 02:22:45');
/*!40000 ALTER TABLE `complaint_replies` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_code` varchar(40) NOT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `order_id` int(11) unsigned DEFAULT NULL,
  `channel` enum('web','whatsapp','instagram','email','outlet') NOT NULL DEFAULT 'web',
  `category` varchar(60) NOT NULL DEFAULT 'Layanan',
  `subject` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `priority` enum('rendah','normal','tinggi') NOT NULL DEFAULT 'normal',
  `status` enum('terbuka','diproses','selesai') NOT NULL DEFAULT 'terbuka',
  `assigned_to` int(11) unsigned DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_code` (`ticket_code`),
  KEY `complaints_order_id_foreign` (`order_id`),
  KEY `complaints_assigned_to_foreign` (`assigned_to`),
  KEY `user_id_status` (`user_id`,`status`),
  CONSTRAINT `complaints_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `complaints_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES (1,'TKT-20261215-001',3,11,'web','Noda / Bau','Kemeja putih masih terdapat sedikit bekas tinta di saku','Mohon bantuannya untuk treatment ulang ringan pada bagian saku kemeja putih faktur terakhir.',NULL,'tinggi','diproses',15,NULL,'2026-12-14 23:22:45','2026-12-15 02:22:43'),(2,'TKT-20261215-002',3,11,'instagram','Layanan Kurir','Konfirmasi ulang jam pengantaran setelah treatment','DM Instagram dari @dinda.ashary menanyakan apakah setelah treatment ulang bisa diantar sore ini.',NULL,'normal','terbuka',15,NULL,'2026-12-15 01:42:45','2026-12-15 02:22:43'),(3,'TKT-20261215-003',6,37,'whatsapp','Pembayaran / Nota','Klaim poin loyalitas paket anak kos belum muncul','Pelanggan bertanya via WA mengenai pembaruan poin setelah pembayaran lunas.',NULL,'rendah','selesai',15,'2026-12-14 02:22:45','2026-12-13 02:22:45','2026-12-15 02:22:43');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `customer_carts` WRITE;
/*!40000 ALTER TABLE `customer_carts` DISABLE KEYS */;
INSERT INTO `customer_carts` VALUES (1,9,'[{\"key\":\"e56589e393f6f58b7d03d2733c544508\",\"service_id\":4,\"name\":\"Cuci + Gosok (Setrika) Reguler\",\"price\":7000,\"unit_label\":\"kg\",\"qty\":4,\"fragrance\":\"Reverie Stronger\",\"treatment\":\"Standar Liquid Deterjen\",\"notes\":\"Pisahkan baju putih\"}]',1,28000,'2026-12-15 01:47:45'),(2,11,'[{\"key\":\"3c6dd958b18fbbef736c91c9c698c71e\",\"service_id\":15,\"name\":\"Bed Cover Besar\",\"price\":25000,\"unit_label\":\"pcs\",\"qty\":1,\"fragrance\":\"Superzet Magic-Acha\",\"treatment\":\"Alkalite Anti Noda\",\"notes\":\"\"}]',1,25000,'2026-12-15 00:22:45');
/*!40000 ALTER TABLE `customer_carts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `customer_interactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_interactions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `staff_id` int(11) unsigned DEFAULT NULL,
  `channel` enum('web','whatsapp','instagram','email','telepon','outlet') NOT NULL DEFAULT 'outlet',
  `interaction_type` enum('chat','komplain','janji','follow_up','penawaran') NOT NULL DEFAULT 'chat',
  `subject` varchar(160) NOT NULL,
  `notes` text DEFAULT NULL,
  `follow_up_date` datetime DEFAULT NULL,
  `status` enum('open','scheduled','done') NOT NULL DEFAULT 'done',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_interactions_staff_id_foreign` (`staff_id`),
  KEY `user_id_created_at` (`user_id`,`created_at`),
  CONSTRAINT `customer_interactions_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `customer_interactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `customer_interactions` WRITE;
/*!40000 ALTER TABLE `customer_interactions` DISABLE KEYS */;
INSERT INTO `customer_interactions` VALUES (1,3,15,'whatsapp','janji','Janji antar cucian express sore pukul 17.00 WIB','Kak Dinda minta parfum Reverie Night Lady ekstra.','2026-12-15 05:22:45','scheduled','2026-12-14 22:22:45','2026-12-15 02:22:43'),(2,10,15,'instagram','penawaran','Penawaran Paket Keluarga Hemat 10 Kg','Pelanggan sedang membandingkan harga paket.','2026-12-16 02:22:45','open','2026-12-14 02:22:45','2026-12-15 02:22:43'),(3,11,15,'whatsapp','follow_up','Follow-up pelanggan pasif >40 hari dengan kode WINBACK15','Sudah dikirim pesan WA ramah dan voucher.',NULL,'done','2026-12-13 02:22:45','2026-12-15 02:22:43'),(4,6,2,'outlet','chat','Konfirmasi bukti transfer BCA Rp 32.500','Pelanggan menitipkan catatan pemisahan pakaian olahraga.',NULL,'done','2026-12-15 01:22:45','2026-12-15 02:22:43');
/*!40000 ALTER TABLE `customer_interactions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `email_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `order_id` int(11) unsigned DEFAULT NULL,
  `trigger_type` varchar(40) NOT NULL,
  `recipient_email` varchar(150) NOT NULL,
  `subject` varchar(180) NOT NULL,
  `body_html` longtext NOT NULL,
  `delivery_mode` enum('smtp','outbox_sim') NOT NULL DEFAULT 'outbox_sim',
  `status` enum('sent','simulated','failed') NOT NULL DEFAULT 'simulated',
  `error_message` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_logs_user_id_foreign` (`user_id`),
  KEY `email_logs_order_id_foreign` (`order_id`),
  KEY `trigger_type_created_at` (`trigger_type`,`created_at`),
  CONSTRAINT `email_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `email_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `email_logs` WRITE;
/*!40000 ALTER TABLE `email_logs` DISABLE KEYS */;
INSERT INTO `email_logs` VALUES (1,13,NULL,'inactive_30d','wulan@gmail.com','Promo Kangen 15% (WINBACK15) Khusus Untuk Anda!','<p>Halo Kak <strong>Wulan Safitri</strong>,</p><p>Sudah lama belum mencuci di Laundry Wijaya. Gunakan kode <strong>WINBACK15</strong> untuk diskon 15%.</p>','outbox_sim','simulated',NULL,'2026-12-11 02:22:45'),(2,3,11,'complaint_alert','owner@laundrywijaya.com','[Alert E-CRM] Tiket Komplain Baru - Dinda Ashary','<p>Tiket komplain baru diterima dari Member VIP <strong>Dinda Ashary</strong> melalui Portal Web.</p>','outbox_sim','simulated',NULL,'2026-12-14 23:22:45');
/*!40000 ALTER TABLE `email_logs` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (59,'2026-12-14-000001','App\\Database\\Migrations\\CreateUsersTable','default','App',1797275922,1),(60,'2026-12-14-000002','App\\Database\\Migrations\\CreateServicesTable','default','App',1797275922,1),(61,'2026-12-14-000003','App\\Database\\Migrations\\CreatePromotionsTable','default','App',1797275922,1),(62,'2026-12-14-000004','App\\Database\\Migrations\\CreateOrdersTable','default','App',1797275922,1),(63,'2026-12-14-000005','App\\Database\\Migrations\\CreateOrderItemsTable','default','App',1797275922,1),(64,'2026-12-14-000006','App\\Database\\Migrations\\CreateSalesTargetsTable','default','App',1797275922,1),(65,'2026-12-14-000007','App\\Database\\Migrations\\CreateStoreProfilesTable','default','App',1797275922,1),(66,'2026-12-14-000008','App\\Database\\Migrations\\CreateCrmSupportTables','default','App',1797275922,1),(67,'2026-12-15-000009','App\\Database\\Migrations\\UpgradeEcrmEnterpriseTables','default','App',1797275923,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,NULL,'admin','Bukti Transfer Masuk','Rafi Hidayat mengunggah bukti transfer BCA Rp 32.500.','admin/transaksi','warning',0,'2026-12-15 01:22:45'),(2,NULL,'owner','Bukti Transfer Masuk','Rafi Hidayat mengunggah bukti transfer BCA Rp 32.500.','owner/transaksi','info',0,'2026-12-15 01:22:45'),(3,NULL,'cs','Tiket Komplain Baru','Dinda Ashary melaporkan keluhan via Instagram DM terkait jadwal antar.','cs/komplain','warning',0,'2026-12-15 01:42:45'),(4,3,'customer','Cucian Siap Diambil','Cucian Anda sudah selesai disetrika dan wangi! Silakan ambil di outlet.','user/pesanan','success',0,'2026-12-15 01:52:45');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `omnichannel_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `omnichannel_messages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `channel` enum('contact_form','live_chat','whatsapp','email','instagram') NOT NULL DEFAULT 'contact_form',
  `direction` enum('inbound','outbound') NOT NULL DEFAULT 'inbound',
  `sender_name` varchar(120) NOT NULL,
  `sender_contact` varchar(150) NOT NULL DEFAULT '',
  `session_token` varchar(64) DEFAULT NULL,
  `subject` varchar(160) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','replied','resolved') NOT NULL DEFAULT 'unread',
  `replied_by` int(11) unsigned DEFAULT NULL,
  `complaint_id` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `omnichannel_messages_user_id_foreign` (`user_id`),
  KEY `omnichannel_messages_replied_by_foreign` (`replied_by`),
  KEY `omnichannel_messages_complaint_id_foreign` (`complaint_id`),
  KEY `channel_status` (`channel`,`status`),
  KEY `session_token` (`session_token`),
  CONSTRAINT `omnichannel_messages_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `omnichannel_messages_replied_by_foreign` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `omnichannel_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `omnichannel_messages` WRITE;
/*!40000 ALTER TABLE `omnichannel_messages` DISABLE KEYS */;
INSERT INTO `omnichannel_messages` VALUES (1,3,'instagram','inbound','Dinda Ashary','dinda@gmail.com',NULL,'Jadwal Antar Treatment','Kak, kalau sudah bersih boleh diantar pukul 17.00 ya.','unread',NULL,2,'2026-12-15 01:42:45'),(2,9,'live_chat','inbound','Sari Dewi','sari@gmail.com',NULL,'Live Chat Web','Halo kak, apakah bed cover besar bisa selesai dalam 2 hari?','replied',15,NULL,'2026-12-14 23:22:45'),(3,9,'live_chat','outbound','Maya CS & Sales','sari@gmail.com',NULL,'Re: Live Chat Web','Bisa Kak Sari! Bed cover besar estimasi 1–2 hari kerja dan sudah wangi parfum pilihan.','replied',15,NULL,'2026-12-15 00:22:45'),(4,11,'whatsapp','inbound','Nadia Khairani','085261223344',NULL,'Tanya Kode Promo Win-Back','Kak kode WINBACK15 masih berlaku sampai kapan ya?','unread',NULL,NULL,'2026-12-15 01:27:45'),(5,NULL,'contact_form','inbound','Bagas Prakoso','bagas@yahoo.com',NULL,'Tanya Kerjasama Laundry Kos','Halo Laundry Wijaya, apakah tersedia paket langganan bulanan untuk 15 kamar kos?','unread',NULL,NULL,'2026-12-15 01:57:45');
/*!40000 ALTER TABLE `omnichannel_messages` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(2,2,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(3,3,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(4,4,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(5,5,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(6,6,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(7,7,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(8,8,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(9,9,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(10,10,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(11,11,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(12,12,4,4.00,'kg',7000,28000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(13,13,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(14,14,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(15,15,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(16,16,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(17,17,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(18,18,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(19,19,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(20,20,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(21,21,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(22,22,9,3.50,'kg',9000,31500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(23,23,9,3.50,'kg',9000,31500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(24,24,9,3.50,'kg',9000,31500,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(25,25,9,3.50,'kg',9000,31500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(26,26,9,3.50,'kg',9000,31500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(27,27,9,3.50,'kg',9000,31500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(28,28,9,3.50,'kg',9000,31500,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(29,29,9,3.50,'kg',9000,31500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(30,30,9,3.50,'kg',9000,31500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(31,31,9,3.50,'kg',9000,31500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(32,32,17,5.00,'kg',6500,32500,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(33,33,17,5.00,'kg',6500,32500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(34,34,17,5.00,'kg',6500,32500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(35,35,17,5.00,'kg',6500,32500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(36,36,17,5.00,'kg',6500,32500,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(37,37,17,5.00,'kg',6500,32500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(38,38,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(39,39,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(40,40,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(41,41,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(42,42,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(43,43,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(44,44,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(45,45,3,4.50,'kg',6000,27000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(46,46,3,4.50,'kg',6000,27000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(47,47,3,4.50,'kg',6000,27000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(48,48,3,4.50,'kg',6000,27000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(49,49,3,4.50,'kg',6000,27000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(50,50,3,4.50,'kg',6000,27000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(51,51,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(52,52,4,4.00,'kg',7000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(53,53,8,3.50,'kg',7000,24500,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(54,54,8,3.50,'kg',7000,24500,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(55,55,8,3.50,'kg',7000,24500,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(56,56,14,2.00,'pcs',15000,30000,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(57,57,14,2.00,'pcs',15000,30000,'Reverie Night Lady','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(58,58,12,1.00,'pcs',25000,25000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(59,59,12,1.00,'pcs',25000,25000,'Superzet Magic-Acha','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(60,60,3,3.00,'kg',6000,18000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(61,61,4,3.00,'kg',7000,21000,'Reverie Stronger','Standar Liquid Deterjen','1 Mesin 1 Pelanggan'),(62,62,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(63,63,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(64,64,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(65,65,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(66,66,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(67,67,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(68,68,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(69,69,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(70,70,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(71,71,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(72,72,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(73,73,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(74,74,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(75,75,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(76,76,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(77,77,4,4.00,'kg',7000,28000,'Reverie Night Lady','Standar Liquid Deterjen','Kasir Langsung'),(78,78,4,4.00,'kg',7000,28000,'Reverie Stronger','Standar Liquid Deterjen','Kasir Langsung'),(79,79,4,4.00,'kg',7000,28000,'Superzet Magic-Acha','Standar Liquid Deterjen','Kasir Langsung'),(80,80,4,4.00,'kg',7000,28000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(81,81,9,3.00,'kg',9000,27000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(82,82,17,5.00,'kg',6500,32500,'Superzet Magic-Acha','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(83,83,4,4.00,'kg',7000,28000,'Reverie Night Lady','Alkalite Anti Noda','1 Mesin 1 Pelanggan'),(84,84,10,3.50,'kg',8000,28000,'Reverie Stronger','Alkalite Anti Noda','1 Mesin 1 Pelanggan');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `order_ratings` WRITE;
/*!40000 ALTER TABLE `order_ratings` DISABLE KEYS */;
INSERT INTO `order_ratings` VALUES (1,11,3,5,'Cucian bersih banget, wangi Reverie Night Lady tahan seharian, lipatan rapi dan tidak pernah tertukar!','Terima kasih Kak Dinda! Ditunggu order berikutnya di Laundry Wijaya.',1,'owner','2026-12-15 02:22:43','2026-12-12 02:22:45'),(2,21,4,5,'Pelayanan cepat, kemarin pakai yang express 1 hari langsung selesai tepat waktu.','Siap Kak Rina, terima kasih sudah mempercayakan cuciannya kepada kami.',2,'admin','2026-12-15 02:22:43','2026-12-11 02:22:45'),(3,31,5,5,'Noda membandel di kemeja putih hilang pakai treatment Alkalite. Mantap!',NULL,NULL,NULL,NULL,'2026-12-13 02:22:45'),(4,37,6,4,'Paket anak kos 5 kg sangat hemat dan wanginya enak. Tinggal klik pesan dari web.',NULL,NULL,NULL,NULL,'2026-12-09 02:22:45');
/*!40000 ALTER TABLE `order_ratings` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'LWJ-20260723-0001',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-07-25 10:07:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-07-23 10:07:00','2026-07-25 10:07:00','2026-07-23 10:07:00','2026-07-25 10:07:00'),(2,'LWJ-20260807-0002',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-08-09 11:14:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-08-07 11:14:00','2026-08-09 11:14:00','2026-08-07 11:14:00','2026-08-09 11:14:00'),(3,'LWJ-20260822-0003',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-08-24 12:21:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-08-22 12:21:00','2026-08-24 12:21:00','2026-08-22 12:21:00','2026-08-24 12:21:00'),(4,'LWJ-20260906-0004',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-09-08 13:28:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-09-06 13:28:00','2026-09-08 13:28:00','2026-09-06 13:28:00','2026-09-08 13:28:00'),(5,'LWJ-20260921-0005',3,'Dinda Ashary',NULL,'walk_in','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-09-23 14:35:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-21 14:35:00','2026-09-23 14:35:00','2026-09-21 14:35:00','2026-09-23 14:35:00'),(6,'LWJ-20261006-0006',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-10-08 15:42:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-10-06 15:42:00','2026-10-08 15:42:00','2026-10-06 15:42:00','2026-10-08 15:42:00'),(7,'LWJ-20261024-0007',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-10-26 16:49:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-10-24 16:49:00','2026-10-26 16:49:00','2026-10-24 16:49:00','2026-10-26 16:49:00'),(8,'LWJ-20261110-0008',3,'Dinda Ashary',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-11-12 17:01:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-11-10 17:01:00','2026-11-12 17:01:00','2026-11-10 17:01:00','2026-11-12 17:01:00'),(9,'LWJ-20261125-0009',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-11-27 18:08:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-11-25 18:08:00','2026-11-27 18:08:00','2026-11-25 18:08:00','2026-11-27 18:08:00'),(10,'LWJ-20261205-0010',3,'Dinda Ashary',1,'walk_in','pickup',NULL,0,'Simpang Desa Gajah Dusun II','2026-12-07 09:15:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,5600,22400,'completed','2026-12-05 09:15:00','2026-12-07 09:15:00','2026-12-05 09:15:00','2026-12-07 09:15:00'),(11,'LWJ-20261211-0011',3,'Dinda Ashary',1,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Desa Gajah Dusun II','2026-12-13 10:22:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,5600,27400,'completed','2026-12-11 10:22:00','2026-12-13 10:22:00','2026-12-11 10:22:00','2026-12-13 10:22:00'),(12,'LWJ-20260728-0012',4,'Rina Amelia',NULL,'online','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-07-30 11:29:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-07-28 11:29:00','2026-07-30 11:29:00','2026-07-28 11:29:00','2026-07-30 11:29:00'),(13,'LWJ-20260815-0013',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-08-17 12:36:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-08-15 12:36:00','2026-08-17 12:36:00','2026-08-15 12:36:00','2026-08-17 12:36:00'),(14,'LWJ-20260901-0014',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-09-03 13:43:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-09-01 13:43:00','2026-09-03 13:43:00','2026-09-01 13:43:00','2026-09-03 13:43:00'),(15,'LWJ-20260918-0015',4,'Rina Amelia',NULL,'walk_in','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-09-20 14:50:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-09-18 14:50:00','2026-09-20 14:50:00','2026-09-18 14:50:00','2026-09-20 14:50:00'),(16,'LWJ-20261004-0016',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-10-06 15:02:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-10-04 15:02:00','2026-10-06 15:02:00','2026-10-04 15:02:00','2026-10-06 15:02:00'),(17,'LWJ-20261021-0017',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-10-23 16:09:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-10-21 16:09:00','2026-10-23 16:09:00','2026-10-21 16:09:00','2026-10-23 16:09:00'),(18,'LWJ-20261107-0018',4,'Rina Amelia',NULL,'online','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-11-09 17:16:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-11-07 17:16:00','2026-11-09 17:16:00','2026-11-07 17:16:00','2026-11-09 17:16:00'),(19,'LWJ-20261123-0019',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-11-25 18:23:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-11-23 18:23:00','2026-11-25 18:23:00','2026-11-23 18:23:00','2026-11-25 18:23:00'),(20,'LWJ-20261204-0020',4,'Rina Amelia',1,'walk_in','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-12-06 09:30:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,5600,22400,'completed','2026-12-04 09:30:00','2026-12-06 09:30:00','2026-12-04 09:30:00','2026-12-06 09:30:00'),(21,'LWJ-20261210-0021',4,'Rina Amelia',1,'online','pickup',NULL,0,'Desa Gajah, Kec. Meranti','2026-12-12 10:37:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,5600,22400,'completed','2026-12-10 10:37:00','2026-12-12 10:37:00','2026-12-10 10:37:00','2026-12-12 10:37:00'),(22,'LWJ-20260730-0022',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-08-01 11:44:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',31500,0,36500,'completed','2026-07-30 11:44:00','2026-08-01 11:44:00','2026-07-30 11:44:00','2026-08-01 11:44:00'),(23,'LWJ-20260817-0023',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-08-19 12:51:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,31500,0,36500,'completed','2026-08-17 12:51:00','2026-08-19 12:51:00','2026-08-17 12:51:00','2026-08-19 12:51:00'),(24,'LWJ-20260904-0024',5,'Putri Ayu Lestari',NULL,'online','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-09-06 13:03:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',31500,0,31500,'completed','2026-09-04 13:03:00','2026-09-06 13:03:00','2026-09-04 13:03:00','2026-09-06 13:03:00'),(25,'LWJ-20260922-0025',5,'Putri Ayu Lestari',NULL,'walk_in','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-09-24 14:10:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,31500,0,31500,'completed','2026-09-22 14:10:00','2026-09-24 14:10:00','2026-09-22 14:10:00','2026-09-24 14:10:00'),(26,'LWJ-20261008-0026',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-10-10 15:17:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',31500,0,36500,'completed','2026-10-08 15:17:00','2026-10-10 15:17:00','2026-10-08 15:17:00','2026-10-10 15:17:00'),(27,'LWJ-20261026-0027',5,'Putri Ayu Lestari',NULL,'online','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-10-28 16:24:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',31500,0,31500,'completed','2026-10-26 16:24:00','2026-10-28 16:24:00','2026-10-26 16:24:00','2026-10-28 16:24:00'),(28,'LWJ-20261113-0028',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-11-15 17:31:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',31500,0,36500,'completed','2026-11-13 17:31:00','2026-11-15 17:31:00','2026-11-13 17:31:00','2026-11-15 17:31:00'),(29,'LWJ-20261127-0029',5,'Putri Ayu Lestari',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-11-29 18:38:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,31500,0,36500,'completed','2026-11-27 18:38:00','2026-11-29 18:38:00','2026-11-27 18:38:00','2026-11-29 18:38:00'),(30,'LWJ-20261206-0030',5,'Putri Ayu Lestari',1,'walk_in','pickup',NULL,0,'Perumahan Graha Simpang Gajah','2026-12-08 09:45:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',31500,6300,25200,'completed','2026-12-06 09:45:00','2026-12-08 09:45:00','2026-12-06 09:45:00','2026-12-08 09:45:00'),(31,'LWJ-20261212-0031',5,'Putri Ayu Lestari',1,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Perumahan Graha Simpang Gajah','2026-12-14 10:52:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,31500,6300,30200,'completed','2026-12-12 10:52:00','2026-12-14 10:52:00','2026-12-12 10:52:00','2026-12-14 10:52:00'),(32,'LWJ-20260805-0032',6,'Rafi Hidayat',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-08-07 11:04:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',32500,0,37500,'completed','2026-08-05 11:04:00','2026-08-07 11:04:00','2026-08-05 11:04:00','2026-08-07 11:04:00'),(33,'LWJ-20260829-0033',6,'Rafi Hidayat',NULL,'online','pickup',NULL,0,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-08-31 12:11:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',32500,0,32500,'completed','2026-08-29 12:11:00','2026-08-31 12:11:00','2026-08-29 12:11:00','2026-08-31 12:11:00'),(34,'LWJ-20260924-0034',6,'Rafi Hidayat',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-09-26 13:18:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',32500,0,37500,'completed','2026-09-24 13:18:00','2026-09-26 13:18:00','2026-09-24 13:18:00','2026-09-26 13:18:00'),(35,'LWJ-20261020-0035',6,'Rafi Hidayat',NULL,'walk_in','pickup',NULL,0,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-10-22 14:25:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,32500,0,32500,'completed','2026-10-20 14:25:00','2026-10-22 14:25:00','2026-10-20 14:25:00','2026-10-22 14:25:00'),(36,'LWJ-20261115-0036',6,'Rafi Hidayat',2,'online','pickup',NULL,0,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-11-17 15:32:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',32500,3250,29250,'completed','2026-11-15 15:32:00','2026-11-17 15:32:00','2026-11-15 15:32:00','2026-11-17 15:32:00'),(37,'LWJ-20261205-0037',6,'Rafi Hidayat',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kos Mahasiswa Jl. Lintas Desa Gajah','2026-12-07 16:39:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,32500,3250,34250,'completed','2026-12-05 16:39:00','2026-12-07 16:39:00','2026-12-05 16:39:00','2026-12-07 16:39:00'),(38,'LWJ-20260802-0038',7,'Budi Santoso',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-08-04 17:46:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'completed','2026-08-02 17:46:00','2026-08-04 17:46:00','2026-08-02 17:46:00','2026-08-04 17:46:00'),(39,'LWJ-20260825-0039',7,'Budi Santoso',NULL,'online','pickup',NULL,0,'Air Batu, Kab. Asahan','2026-08-27 18:53:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-08-25 18:53:00','2026-08-27 18:53:00','2026-08-25 18:53:00','2026-08-27 18:53:00'),(40,'LWJ-20260918-0040',7,'Budi Santoso',NULL,'walk_in','pickup',NULL,0,'Air Batu, Kab. Asahan','2026-09-20 09:05:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-09-18 09:05:00','2026-09-20 09:05:00','2026-09-18 09:05:00','2026-09-20 09:05:00'),(41,'LWJ-20261012-0041',7,'Budi Santoso',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-10-14 10:12:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,0,33000,'completed','2026-10-12 10:12:00','2026-10-14 10:12:00','2026-10-12 10:12:00','2026-10-14 10:12:00'),(42,'LWJ-20261105-0042',7,'Budi Santoso',NULL,'online','pickup',NULL,0,'Air Batu, Kab. Asahan','2026-11-07 11:19:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'completed','2026-11-05 11:19:00','2026-11-07 11:19:00','2026-11-05 11:19:00','2026-11-07 11:19:00'),(43,'LWJ-20261129-0043',7,'Budi Santoso',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-12-01 12:26:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,28000,2800,30200,'completed','2026-11-29 12:26:00','2026-12-01 12:26:00','2026-11-29 12:26:00','2026-12-01 12:26:00'),(44,'LWJ-20261207-0044',7,'Budi Santoso',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Air Batu, Kab. Asahan','2026-12-09 13:33:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,2800,30200,'completed','2026-12-07 13:33:00','2026-12-09 13:33:00','2026-12-07 13:33:00','2026-12-09 13:33:00'),(45,'LWJ-20260809-0045',8,'Fajar Pratama',NULL,'walk_in','pickup',NULL,0,'Kisaran Timur, Kab. Asahan','2026-08-11 14:40:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',27000,0,27000,'completed','2026-08-09 14:40:00','2026-08-11 14:40:00','2026-08-09 14:40:00','2026-08-11 14:40:00'),(46,'LWJ-20260904-0046',8,'Fajar Pratama',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Timur, Kab. Asahan','2026-09-06 15:47:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',27000,0,32000,'completed','2026-09-04 15:47:00','2026-09-06 15:47:00','2026-09-04 15:47:00','2026-09-06 15:47:00'),(47,'LWJ-20260930-0047',8,'Fajar Pratama',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Timur, Kab. Asahan','2026-10-02 16:54:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,27000,0,32000,'completed','2026-09-30 16:54:00','2026-10-02 16:54:00','2026-09-30 16:54:00','2026-10-02 16:54:00'),(48,'LWJ-20261026-0048',8,'Fajar Pratama',NULL,'online','pickup',NULL,0,'Kisaran Timur, Kab. Asahan','2026-10-28 17:06:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',27000,0,27000,'completed','2026-10-26 17:06:00','2026-10-28 17:06:00','2026-10-26 17:06:00','2026-10-28 17:06:00'),(49,'LWJ-20261119-0049',8,'Fajar Pratama',2,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Timur, Kab. Asahan','2026-11-21 18:13:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,27000,2700,29300,'completed','2026-11-19 18:13:00','2026-11-21 18:13:00','2026-11-19 18:13:00','2026-11-21 18:13:00'),(50,'LWJ-20261203-0050',8,'Fajar Pratama',2,'walk_in','pickup',NULL,0,'Kisaran Timur, Kab. Asahan','2026-12-05 09:20:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',27000,2700,24300,'completed','2026-12-03 09:20:00','2026-12-05 09:20:00','2026-12-03 09:20:00','2026-12-05 09:20:00'),(51,'LWJ-20260918-0051',9,'Sari Dewi',3,'online','pickup',NULL,0,'Sei Dadap, Kab. Asahan','2026-09-20 10:27:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,5000,23000,'completed','2026-09-18 10:27:00','2026-09-20 10:27:00','2026-09-18 10:27:00','2026-09-20 10:27:00'),(52,'LWJ-20261123-0052',9,'Sari Dewi',3,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Sei Dadap, Kab. Asahan','2026-11-25 11:34:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',28000,5000,28000,'completed','2026-11-23 11:34:00','2026-11-25 11:34:00','2026-11-23 11:34:00','2026-11-25 11:34:00'),(53,'LWJ-20260914-0053',10,'Indah Permata',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Simpang Empat, Kab. Asahan','2026-09-16 12:41:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,24500,0,29500,'completed','2026-09-14 12:41:00','2026-09-16 12:41:00','2026-09-14 12:41:00','2026-09-16 12:41:00'),(54,'LWJ-20261024-0054',10,'Indah Permata',3,'online','pickup',NULL,0,'Simpang Empat, Kab. Asahan','2026-10-26 13:48:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',24500,5000,19500,'completed','2026-10-24 13:48:00','2026-10-26 13:48:00','2026-10-24 13:48:00','2026-10-26 13:48:00'),(55,'LWJ-20261125-0055',10,'Indah Permata',3,'walk_in','pickup',NULL,0,'Simpang Empat, Kab. Asahan','2026-11-27 14:00:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','cod','paid',NULL,NULL,24500,5000,19500,'completed','2026-11-25 14:00:00','2026-11-27 14:00:00','2026-11-25 14:00:00','2026-11-27 14:00:00'),(56,'LWJ-20260827-0056',11,'Nadia Khairani',5,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Pulau Rakyat, Kab. Asahan','2026-08-29 15:07:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',30000,3000,32000,'completed','2026-08-27 15:07:00','2026-08-29 15:07:00','2026-08-27 15:07:00','2026-08-29 15:07:00'),(57,'LWJ-20261103-0057',11,'Nadia Khairani',5,'online','pickup',NULL,0,'Pulau Rakyat, Kab. Asahan','2026-11-05 16:14:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',30000,3000,27000,'completed','2026-11-03 16:14:00','2026-11-05 16:14:00','2026-11-03 16:14:00','2026-11-05 16:14:00'),(58,'LWJ-20260819-0058',12,'Dimas Saputra',5,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Rawang Panca Arga, Asahan','2026-08-21 17:21:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','transfer','paid','bca','uploads/payments/demo-bukti-transfer.svg',25000,3000,27000,'completed','2026-08-19 17:21:00','2026-08-21 17:21:00','2026-08-19 17:21:00','2026-08-21 17:21:00'),(59,'LWJ-20261028-0059',12,'Dimas Saputra',5,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Rawang Panca Arga, Asahan','2026-10-30 18:28:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,25000,3000,27000,'completed','2026-10-28 18:28:00','2026-10-30 18:28:00','2026-10-28 18:28:00','2026-10-30 18:28:00'),(60,'LWJ-20260916-0060',13,'Wulan Safitri',NULL,'walk_in','pickup',NULL,0,'Meranti, Kab. Asahan','2026-09-18 09:35:00','Cucian selesai dan diambil langsung di Laundry Wijaya.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',18000,0,18000,'completed','2026-09-16 09:35:00','2026-09-18 09:35:00','2026-09-16 09:35:00','2026-09-18 09:35:00'),(61,'LWJ-20260908-0061',14,'Hendri Gunawan',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Kisaran Barat, Kab. Asahan','2026-09-10 10:42:00','Cucian bersih wangi telah diantar dan diterima pelanggan.','cod','paid',NULL,NULL,21000,0,26000,'completed','2026-09-08 10:42:00','2026-09-10 10:42:00','2026-09-08 10:42:00','2026-09-10 10:42:00'),(62,'LWJ-20260718-0062',NULL,'Ibu Yanti',6,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-07-20 10:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,3000,25000,'completed','2026-07-18 10:30:00','2026-07-18 10:30:00','2026-07-18 10:30:00','2026-07-18 10:30:00'),(63,'LWJ-20260802-0063',NULL,'Pak Hendra',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-08-04 11:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-08-02 11:30:00','2026-08-02 11:30:00','2026-08-02 11:30:00','2026-08-02 11:30:00'),(64,'LWJ-20260817-0064',NULL,'Kak Rizky',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-08-19 12:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-08-17 12:30:00','2026-08-17 12:30:00','2026-08-17 12:30:00','2026-08-17 12:30:00'),(65,'LWJ-20260901-0065',NULL,'Ibu Marlina',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-09-03 13:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-01 13:30:00','2026-09-01 13:30:00','2026-09-01 13:30:00','2026-09-01 13:30:00'),(66,'LWJ-20260914-0066',NULL,'Bang Andre',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-09-16 14:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-14 14:30:00','2026-09-14 14:30:00','2026-09-14 14:30:00','2026-09-14 14:30:00'),(67,'LWJ-20260928-0067',NULL,'Kak Sinta',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-09-30 15:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-09-28 15:30:00','2026-09-28 15:30:00','2026-09-28 15:30:00','2026-09-28 15:30:00'),(68,'LWJ-20261011-0068',NULL,'Pak Darmawan',6,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-10-13 16:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,3000,25000,'completed','2026-10-11 16:30:00','2026-10-11 16:30:00','2026-10-11 16:30:00','2026-10-11 16:30:00'),(69,'LWJ-20261026-0069',NULL,'Ibu Ratna',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-10-28 17:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-10-26 17:30:00','2026-10-26 17:30:00','2026-10-26 17:30:00','2026-10-26 17:30:00'),(70,'LWJ-20261107-0070',NULL,'Kak Yoga',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-11-09 18:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-11-07 18:30:00','2026-11-07 18:30:00','2026-11-07 18:30:00','2026-11-07 18:30:00'),(71,'LWJ-20261120-0071',NULL,'Ibu Nurul',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-11-22 10:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-11-20 10:30:00','2026-11-20 10:30:00','2026-11-20 10:30:00','2026-11-20 10:30:00'),(72,'LWJ-20261127-0072',NULL,'Pak Ilham',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-11-29 11:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-11-27 11:30:00','2026-11-27 11:30:00','2026-11-27 11:30:00','2026-11-27 11:30:00'),(73,'LWJ-20261203-0073',NULL,'Kak Melati',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-05 12:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-03 12:30:00','2026-12-03 12:30:00','2026-12-03 12:30:00','2026-12-03 12:30:00'),(74,'LWJ-20261206-0074',NULL,'Ibu Kartika',6,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-08 13:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,3000,25000,'completed','2026-12-06 13:30:00','2026-12-06 13:30:00','2026-12-06 13:30:00','2026-12-06 13:30:00'),(75,'LWJ-20261209-0075',NULL,'Bang Feri',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-11 14:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-09 14:30:00','2026-12-09 14:30:00','2026-12-09 14:30:00','2026-12-09 14:30:00'),(76,'LWJ-20261210-0076',NULL,'Kak Nia',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-12 15:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-10 15:30:00','2026-12-10 15:30:00','2026-12-10 15:30:00','2026-12-10 15:30:00'),(77,'LWJ-20261211-0077',NULL,'Pak Syahrul',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-13 16:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-11 16:30:00','2026-12-11 16:30:00','2026-12-11 16:30:00','2026-12-11 16:30:00'),(78,'LWJ-20261213-0078',NULL,'Ibu Halimah',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-15 17:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-13 17:30:00','2026-12-13 17:30:00','2026-12-13 17:30:00','2026-12-13 17:30:00'),(79,'LWJ-20261214-0079',NULL,'Kak Bagus',NULL,'walk_in','pickup',NULL,0,'Outlet Laundry Wijaya — Simpang Desa Gajah','2026-12-16 18:30:00','Transaksi kasir langsung selesai diambil.','cod','paid',NULL,NULL,28000,0,28000,'completed','2026-12-14 18:30:00','2026-12-14 18:30:00','2026-12-14 18:30:00','2026-12-14 18:30:00'),(80,'LWJ-20261215-0080',3,'Dinda Ashary',NULL,'online','pickup',NULL,0,'Ambil langsung di Outlet Laundry Wijaya','2026-12-17 02:22:45','Pakaian sudah selesai disetrika, wangi Reverie Night Lady, dan siap diambil.','qris','paid',NULL,'uploads/payments/demo-bukti-transfer.svg',28000,0,28000,'ready_for_pickup','2026-12-14 12:22:45',NULL,'2026-12-14 12:22:45','2026-12-15 02:22:43'),(81,'LWJ-20261215-0081',4,'Rina Amelia',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Desa Gajah, Kec. Meranti','2026-12-17 02:22:45','Kurir sedang mengantar cucian rapi ke alamat Desa Gajah.','cod','unpaid',NULL,NULL,27000,0,32000,'delivering',NULL,NULL,'2026-12-14 16:22:45','2026-12-15 02:22:43'),(82,'LWJ-20261215-0082',6,'Rafi Hidayat',NULL,'online','pickup',NULL,0,'Ambil langsung di Outlet Laundry Wijaya','2026-12-17 02:22:45','Bukti transfer ke Bank BCA telah diunggah, menunggu verifikasi Admin.','transfer','unpaid','bca','uploads/payments/demo-bukti-transfer.svg',32500,0,32500,'pending',NULL,NULL,'2026-12-15 00:22:45','2026-12-15 02:22:43'),(83,'LWJ-20261215-0083',9,'Sari Dewi',NULL,'online','delivery','Kurir Jemput-Antar Desa Gajah',5000,'Sei Dadap, Kab. Asahan','2026-12-17 02:22:45','Pembayaran terverifikasi. Pakaian sedang dalam proses pencucian (1 Mesin 1 Pelanggan).','transfer','paid','mandiri','uploads/payments/demo-bukti-transfer.svg',28000,0,33000,'washing','2026-12-14 21:22:45',NULL,'2026-12-14 21:22:45','2026-12-15 02:22:43'),(84,'LWJ-20261215-0084',5,'Putri Ayu Lestari',NULL,'online','pickup',NULL,0,'Ambil langsung di Outlet Laundry Wijaya','2026-12-17 02:22:45','Pakaian sudah dikeringkan dan sedang tahap penyetrikaan uap + parfum.','cod','unpaid',NULL,NULL,28000,0,28000,'ironing',NULL,NULL,'2026-12-14 22:22:45','2026-12-15 02:22:43');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (1,'CHAMP20','Diskon Eksklusif Member Prioritas 20%','Apresiasi spesial untuk pelanggan paling aktif yang setia mencuci di Laundry Wijaya.','percent',20,25000,'champions','2026-10-31','2027-03-15',1,'2026-12-15 02:22:43','2026-12-15 02:22:43'),(2,'LOYAL10','Voucher Pelanggan Setia 10%','Potongan 10% khusus pelanggan setia untuk layanan cuci gosok maupun express.','percent',10,20000,'loyal','2026-10-31','2027-03-15',1,'2026-12-15 02:22:43','2026-12-15 02:22:43'),(3,'POTEN5K','Hemat Rp 5.000 Cuci Berikutnya','Potongan langsung Rp 5.000 agar cucian rutin Anda makin hemat dan praktis.','fixed',5000,20000,'potential','2026-10-31','2027-03-15',1,'2026-12-15 02:22:43','2026-12-15 02:22:43'),(4,'WINBACK15','Promo Kangen Spesial 15%','Kami rindu kunjungan Anda! Nikmati diskon spesial 15% untuk pesanan berikutnya.','percent',15,15000,'at_risk','2026-10-31','2027-03-15',1,'2026-12-15 02:22:43','2026-12-15 02:22:43'),(5,'WIJAYAUMUM','Potongan Rp 3.000 Semua Pelanggan','Promo hemat untuk seluruh pelanggan terdaftar Laundry Wijaya.','fixed',3000,15000,'all','2026-10-31','2027-03-15',1,'2026-12-15 02:22:43','2026-12-15 02:22:43'),(6,'NONMEMBER3K','Voucher Hemat Pelanggan Baru Rp 3K','Potongan perkenalan Rp 3.000 untuk transaksi pertama atau pemesanan langsung di outlet.','fixed',3000,15000,'non_member','2026-10-31','2027-03-15',1,'2026-12-15 02:22:43','2026-12-15 02:22:43');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `sales_targets` WRITE;
/*!40000 ALTER TABLE `sales_targets` DISABLE KEYS */;
INSERT INTO `sales_targets` VALUES (1,2026,7,110000,1,'2026-12-15 02:22:43'),(2,2026,8,420000,1,'2026-12-15 02:22:43'),(3,2026,9,410000,1,'2026-12-15 02:22:43'),(4,2026,10,435000,1,'2026-12-15 02:22:43'),(5,2026,11,440000,1,'2026-12-15 02:22:43'),(6,2026,12,465000,1,'2026-12-15 02:22:43');
/*!40000 ALTER TABLE `sales_targets` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Cuci Saja (Reguler)','kiloan','kg',1.00,'1 Hari','Pencucian bersih higienis 1 mesin 1 pelanggan dengan Liquid Detergent. Cocok untuk pakaian harian.',5000,150,'assets/images/docs/outlet-depan.jpg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(2,'Cuci Kering (Reguler)','kiloan','kg',1.00,'1-2 Hari','Cuci bersih plus pengeringan mesin tuntas tanpa bau apek.',6000,150,'assets/images/docs/bahan-liquid-1.jpg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(3,'Cuci + Lipat Reguler','kiloan','kg',1.00,'3 Hari','Layanan favorit harian: cuci bersih, kering, wangi parfum laundry, lipat rapi dan dikemas per nama.',6000,180,'assets/images/docs/hasil-rapi-1.jpg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(4,'Cuci + Gosok (Setrika) Reguler','kiloan','kg',1.00,'3 Hari','Paket lengkap cuci bersih, pengeringan, setrika uap rapi dengan parfum pilihan, dan kemasan plastik anti debu.',7000,180,'assets/images/docs/hasil-rapi-2.jpg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(5,'Setrika Saja (Reguler)','kiloan','kg',1.00,'2 Hari','Jasa setrika uap licin dan semprot pewangi laundry tahan lama agar pakaian siap pakai.',5000,120,'assets/images/docs/parfum-reverie-night.jpg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(6,'Baju Putih (Cuci + Lipat)','kiloan','kg',1.00,'3 Hari','Perawatan khusus pakaian putih dengan tambahan Alkalite pembersih noda agar tetap cerah cemerlang.',8000,80,'assets/images/docs/bahan-alkalite-1.jpg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(7,'Baju Putih (Cuci + Setrika)','kiloan','kg',1.00,'3 Hari','Cuci khusus baju putih anti kusam dengan Alkalite ditambah setrika licin dan parfum tahan lama.',10000,80,'assets/images/docs/bahan-alkalite-2.jpg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(8,'Cuci + Lipat Express (1 Hari)','express','kg',1.00,'1 Hari','Proses prioritas selesai 24 jam. Bersih, wangi, terlipat rapi.',7000,100,'uploads/services/lw-express-lipat.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(9,'Cuci + Gosok Express (1 Hari)','express','kg',1.00,'1 Hari','Cuci komplit + setrika prioritas selesai dalam 1 hari kerja.',9000,100,'uploads/services/lw-express-gosok.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(10,'Cuci + Lipat Kilat 6 Jam','express','kg',3.00,'6 Jam','Layanan super cepat selesai dalam 6 jam (minimal order 3 kg sesuai ketentuan Laundry Wijaya).',8000,60,'uploads/services/lw-kilat-lipat.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(11,'Cuci + Gosok Kilat 6 Jam','express','kg',3.00,'6 Jam','Cuci bersih, kering, setrika rapi, dan wangi siap pakai dalam 6 jam (minimal 3 kg).',11000,60,'uploads/services/lw-kilat-gosok.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(12,'Jas Sepasang (Satuan)','satuan','pcs',1.00,'3 Hari','Perawatan lembut jas dan celana bahan tanpa merusak struktur kain.',25000,40,'uploads/services/lw-jas.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(13,'Kebaya / Songket (Satuan)','satuan','pcs',1.00,'3 Hari','Pencucian khusus busana payet, kebaya, dan songket agar motif tetap awet.',10000,50,'uploads/services/lw-kebaya.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(14,'Selimut Sedang / Besar','satuan','pcs',1.00,'3 Hari','Pencucian menyeluruh selimut ukuran sedang hingga besar bebas tungau dan harum segar.',15000,50,'uploads/services/lw-selimut.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(15,'Bed Cover Besar','satuan','pcs',1.00,'3 Hari','Cuci & pengeringan maksimal untuk bed cover ukuran besar agar tetap mengembang dan lembut.',25000,35,'uploads/services/lw-bedcover.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(16,'Sprei Cuci + Gosok 1 Set','satuan','pcs',1.00,'2-3 Hari','Cuci bersih dan setrika sprei beserta sarung bantal & guling.',10000,60,'uploads/services/lw-sprei.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(17,'Paket Anak Kos 5 Kg (Cuci+Gosok)','paket_hemat','kg',5.00,'2 Hari','Tarif spesial Rp 6.500/kg untuk cucian mingguan minimal 5 kg. Sudah termasuk setrika & parfum pilihan.',6500,120,'uploads/services/lw-paket-kos.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43'),(18,'Paket Keluarga 10 Kg + Alkalite','paket_hemat','kg',10.00,'2 Hari','Tarif ekonomis keluarga minimal 10 kg dengan bonus pembersih noda Alkalite untuk pakaian anak & kerja.',6200,100,'uploads/services/lw-paket-keluarga.svg',1,1,'2026-07-18 02:22:44','2026-12-15 02:22:43');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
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
  `contact_email` varchar(150) DEFAULT NULL,
  `contact_instagram` varchar(100) DEFAULT NULL,
  `bank_accounts_json` text DEFAULT NULL,
  `qris_image_path` varchar(255) DEFAULT NULL,
  `qris_nmid` varchar(80) DEFAULT NULL,
  `rfm_config_json` text NOT NULL,
  `automation_config_json` longtext DEFAULT NULL,
  `history_text` text DEFAULT NULL,
  `vision_text` text DEFAULT NULL,
  `mission_text` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `store_profiles` WRITE;
/*!40000 ALTER TABLE `store_profiles` DISABLE KEYS */;
INSERT INTO `store_profiles` VALUES (1,'Laundry Wijaya','Saskia','1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi','Jl. Lintas Simpang Desa Gajah, Kab. Asahan, Sumatera Utara','https://www.google.com/maps/search/?api=1&query=Jl.+Lintas+Simpang+Desa+Gajah','Setiap Hari, 08.00 – 21.00 WIB','0831-5925-3106','0852-7000-3150','owner@laundrywijaya.com','@laundrywijaya.asahan','{\"bca\":{\"name\":\"Bank BCA\",\"account\":\"5400-8812-3150\",\"holder\":\"Saskia (Laundry Wijaya)\"},\"mandiri\":{\"name\":\"Bank Mandiri\",\"account\":\"107-00-1892-3150\",\"holder\":\"Saskia (Laundry Wijaya)\"},\"bri\":{\"name\":\"Bank BRI\",\"account\":\"0334-01-004512-53-8\",\"holder\":\"Saskia (Laundry Wijaya)\"}}','assets/images/qris-laundry-wijaya.svg','ID1026003152026','{\"recency\":{\"s5\":7,\"s4\":14,\"s3\":30,\"s2\":60},\"frequency\":{\"s5\":10,\"s4\":6,\"s3\":3,\"s2\":2},\"monetary\":{\"s5\":250000,\"s4\":150000,\"s3\":75000,\"s2\":30000}}','{\"enabled\":true,\"smtp_enabled\":false,\"smtp_host\":\"smtp.gmail.com\",\"smtp_port\":587,\"smtp_crypto\":\"tls\",\"smtp_user\":\"\",\"smtp_pass\":\"\",\"from_name\":\"Laundry Wijaya\",\"from_email\":\"owner@laundrywijaya.com\",\"inactive_days\":30,\"last_daily_run\":\"\"}','Laundry Wijaya merupakan usaha yang bergerak di bidang jasa pencucian dan perawatan pakaian di Jl. Lintas Simpang Desa Gajah. Usaha ini didirikan untuk membantu mahasiswa, pekerja kantoran, keluarga, dan anak kos yang membutuhkan layanan cuci, pengeringan, hingga setrika yang higienis dengan konsep 1 Mesin 1 Pelanggan.','Menjadi usaha laundry yang terpercaya, berkualitas, dan menjadi pilihan utama masyarakat dalam memenuhi kebutuhan pencucian dan perawatan pakaian.','1. Memberikan pelayanan pencucian pakaian yang bersih, wangi, dan rapi.\n2. Menyediakan layanan dengan harga yang sesuai dan terjangkau.\n3. Menjaga kualitas pakaian pelanggan agar tidak rusak atau tertukar (1 Mesin 1 Pelanggan).\n4. Meningkatkan pelayanan melalui pemanfaatan sistem informasi digital.\n5. Membangun hubungan baik dengan pelanggan agar menjadi pelanggan tetap.','2026-12-15 02:22:43');
/*!40000 ALTER TABLE `store_profiles` ENABLE KEYS */;
UNLOCK TABLES;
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
  `birth_date` date DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('owner','admin','cs','customer') DEFAULT 'customer',
  `loyalty_points` int(11) unsigned NOT NULL DEFAULT 0,
  `customer_category` enum('Baru','Loyal','VIP') DEFAULT 'Baru',
  `pipeline_stage` enum('prospek','negosiasi','deal','loyal') DEFAULT 'prospek',
  `pipeline_notes` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'owner','Saskia (Owner)','owner@laundrywijaya.com','083159253106','Jl. Lintas Simpang Desa Gajah','1995-04-12','$2y$10$pYKUs5JNuBccGFll8pkP6ObLKoQpeQz2O1DGiXjFGKyPVN.gfVpNm','owner',0,'VIP','loyal','Pemilik Outlet',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(2,'admin','Admin Kasir Wijaya','admin@laundrywijaya.com','085270003150','Jl. Lintas Simpang Desa Gajah','1998-08-19','$2y$10$pNJIYDYTUYjtDL7p1Zl7Y.547TzWjYp12bwpOXmWqtRWVDF7HKJNK','admin',0,'Loyal','loyal','Admin Kasir Outlet',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(3,'dinda','Dinda Ashary','dinda@gmail.com','085277889901','Simpang Desa Gajah Dusun II','1999-12-15','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',38,'VIP','loyal','Member VIP rutin seminggu 2x',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(4,'rina','Rina Amelia','rina@gmail.com','081264001122','Desa Gajah, Kec. Meranti','1997-05-20','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',32,'VIP','loyal','Langganan paket keluarga',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(5,'putri','Putri Ayu Lestari','putri@gmail.com','081377881122','Perumahan Graha Simpang Gajah','1996-11-08','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',31,'VIP','loyal','Prioritas express & treatment anti noda',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(6,'rafi','Rafi Hidayat','rafi@gmail.com','082166778899','Kos Mahasiswa Jl. Lintas Desa Gajah','2001-03-14','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',19,'Loyal','loyal','Paket Anak Kos 5 Kg aktif',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(7,'budi','Budi Santoso','budi@gmail.com','085360112233','Air Batu, Kab. Asahan','1994-07-02','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',21,'Loyal','loyal','Repeat order stabil',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(8,'fajar','Fajar Pratama','fajar@gmail.com','081275889911','Kisaran Timur, Kab. Asahan','2000-09-25','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',17,'Loyal','deal','Sudah deal langganan bulanan',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(9,'sari','Sari Dewi','sari@gmail.com','082277445566','Sei Dadap, Kab. Asahan','2002-01-17','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',9,'Baru','deal','Order kedua baru selesai',1,NULL,'2026-12-12 02:22:44','2026-12-15 02:22:43'),(10,'indah','Indah Permata','indah@gmail.com','081376554422','Simpang Empat, Kab. Asahan','2001-06-30','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',10,'Baru','negosiasi','Tertarik Paket Keluarga 10 Kg',1,NULL,'2026-12-12 02:22:44','2026-12-15 02:22:43'),(11,'nadia','Nadia Khairani','nadia@gmail.com','085261223344','Pulau Rakyat, Kab. Asahan','1998-10-05','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',5,'Baru','negosiasi','Perlu follow-up voucher WINBACK15',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(12,'dimas','Dimas Saputra','dimas@gmail.com','081396554433','Rawang Panca Arga, Asahan','1999-02-11','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',5,'Baru','prospek','Tanya harga jas & karpet',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(13,'wulan','Wulan Safitri','wulan@gmail.com','082163445511','Meranti, Kab. Asahan','2003-07-21','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',2,'Baru','prospek','Sudah >90 hari tidak mencuci',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(14,'hendri','Hendri Gunawan','hendri@gmail.com','085270998877','Kisaran Barat, Kab. Asahan','1995-12-01','$2y$10$3g.4wP3cWa0r7ROQRjsT3u0djo.R1P86i9ZG7lDGeablZNNpW2Wdu','customer',2,'Baru','prospek','Target reaktivasi promo umum',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(15,'cs','Maya CS & Sales','cs@laundrywijaya.com','083159253199','Jl. Lintas Simpang Desa Gajah','2000-05-15','$2y$10$jIEL.uMDcHiap.IDInpevuebIs7RNkJDw33ZLEiPutMzxY4EPiEu2','cs',0,'Loyal','loyal','CS & Sales Aktif',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43'),(16,'cs_rani','Rani Wijaya (CS)','rani.cs@laundrywijaya.com','083159253188','Jl. Lintas Simpang Desa Gajah','2001-09-10','$2y$10$jIEL.uMDcHiap.IDInpevuebIs7RNkJDw33ZLEiPutMzxY4EPiEu2','cs',0,'Baru','loyal','Petugas CS layanan pelanggan',1,NULL,'2026-07-08 02:22:44','2026-12-15 02:22:43');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

