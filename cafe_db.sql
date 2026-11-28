/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for osx10.20 (arm64)
--
-- Host: localhost    Database: cafe_db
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
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(191) NOT NULL DEFAULT 'Home',
  `address_line1` varchar(191) NOT NULL,
  `address_line2` varchar(191) DEFAULT NULL,
  `city` varchar(191) NOT NULL,
  `state` varchar(191) DEFAULT NULL,
  `postal_code` varchar(191) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES
(1,3,'Home','99 Sunset Boulevard',NULL,'Metropolis','New York','10001',1,'2026-11-28 01:01:58','2026-11-28 01:02:06'),
(2,3,'Home','42 Willow Creek Drive, Apt 3B',NULL,'Metropolis','New York','10001',1,'2026-11-28 01:02:47','2026-11-28 01:02:47');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `event_type` varchar(191) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `url` varchar(191) DEFAULT NULL,
  `method` varchar(10) DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_event_type_created_at_index` (`event_type`,`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES
(1,NULL,'api_user_registered','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/register','POST','{\"user_id\":4,\"email\":\"apitest_haaovx@coffeehaven.com\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(2,NULL,'api_login_failed','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"email\":\"login_test_5zvtaz@coffeehaven.com\",\"ip\":\"127.0.0.1\",\"user_agent\":\"Symfony\"}','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,NULL,'api_login_success','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"user_id\":5,\"role\":\"customer\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(4,7,'unauthorized_order_access_attempt','127.0.0.1','Symfony','http://localhost:8000/api/v1/orders/CH-5VXQ6PE4','GET','{\"user_id\":7,\"target_order\":\"CH-5VXQ6PE4\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(5,NULL,'bot_blocked','127.0.0.1','sqlmap/1.6.12#stable (https://sqlmap.org)','http://localhost:8000/api/v1/categories','GET','{\"reason\":\"bad_user_agent\",\"agent\":\"sqlmap\\/1.6.12#stable (https:\\/\\/sqlmap.org)\"}','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(6,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/.env','GET','{\"uri\":\"\\/.env\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(7,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/api/test?file=..%2F..%2F..%2F..%2Fetc%2Fpasswd','GET','{\"uri\":\"\\/api\\/test?file=..\\/..\\/..\\/..\\/etc\\/passwd\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(8,NULL,'api_user_registered','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/register','POST','{\"user_id\":9,\"email\":\"apitest_d4fran@coffeehaven.com\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:54','2026-11-28 01:02:54'),
(9,NULL,'api_login_failed','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"email\":\"login_test_7uhevi@coffeehaven.com\",\"ip\":\"127.0.0.1\",\"user_agent\":\"Symfony\"}','2026-11-28 01:02:54','2026-11-28 01:02:54'),
(10,NULL,'api_login_success','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"user_id\":10,\"role\":\"customer\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:54','2026-11-28 01:02:54'),
(11,12,'unauthorized_order_access_attempt','127.0.0.1','Symfony','http://localhost:8000/api/v1/orders/CH-8QDDAEIC','GET','{\"user_id\":12,\"target_order\":\"CH-8QDDAEIC\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(12,NULL,'bot_blocked','127.0.0.1','sqlmap/1.6.12#stable (https://sqlmap.org)','http://localhost:8000/api/v1/categories','GET','{\"reason\":\"bad_user_agent\",\"agent\":\"sqlmap\\/1.6.12#stable (https:\\/\\/sqlmap.org)\"}','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(13,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/.env','GET','{\"uri\":\"\\/.env\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(14,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/api/test?file=..%2F..%2F..%2F..%2Fetc%2Fpasswd','GET','{\"uri\":\"\\/api\\/test?file=..\\/..\\/..\\/..\\/etc\\/passwd\",\"ip\":\"127.0.0.1\"}','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(15,NULL,'api_user_registered','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/register','POST','{\"user_id\":14,\"email\":\"apitest_md5ksd@coffeehaven.com\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(16,NULL,'api_login_failed','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"email\":\"login_test_bk8r6t@coffeehaven.com\",\"ip\":\"127.0.0.1\",\"user_agent\":\"Symfony\"}','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(17,NULL,'api_login_success','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"user_id\":15,\"role\":\"customer\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(18,17,'unauthorized_order_access_attempt','127.0.0.1','Symfony','http://localhost:8000/api/v1/orders/CH-VB2VBPZQ','GET','{\"user_id\":17,\"target_order\":\"CH-VB2VBPZQ\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(19,NULL,'bot_blocked','127.0.0.1','sqlmap/1.6.12#stable (https://sqlmap.org)','http://localhost:8000/api/v1/categories','GET','{\"reason\":\"bad_user_agent\",\"agent\":\"sqlmap\\/1.6.12#stable (https:\\/\\/sqlmap.org)\"}','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(20,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/.env','GET','{\"uri\":\"\\/.env\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(21,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/api/test?file=..%2F..%2F..%2F..%2Fetc%2Fpasswd','GET','{\"uri\":\"\\/api\\/test?file=..\\/..\\/..\\/..\\/etc\\/passwd\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(22,NULL,'api_user_registered','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/register','POST','{\"user_id\":19,\"email\":\"apitest_purqxj@coffeehaven.com\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:40:26','2026-11-28 03:40:26'),
(23,NULL,'api_login_failed','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"email\":\"login_test_7hjjn9@coffeehaven.com\",\"ip\":\"127.0.0.1\",\"user_agent\":\"Symfony\"}','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(24,NULL,'api_login_success','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"user_id\":20,\"role\":\"customer\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(25,22,'unauthorized_order_access_attempt','127.0.0.1','Symfony','http://localhost:8000/api/v1/orders/CH-KE8QVWWM','GET','{\"user_id\":22,\"target_order\":\"CH-KE8QVWWM\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(26,NULL,'bot_blocked','127.0.0.1','sqlmap/1.6.12#stable (https://sqlmap.org)','http://localhost:8000/api/v1/categories','GET','{\"reason\":\"bad_user_agent\",\"agent\":\"sqlmap\\/1.6.12#stable (https:\\/\\/sqlmap.org)\"}','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(27,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/.env','GET','{\"uri\":\"\\/.env\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(28,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/api/test?file=..%2F..%2F..%2F..%2Fetc%2Fpasswd','GET','{\"uri\":\"\\/api\\/test?file=..\\/..\\/..\\/..\\/etc\\/passwd\",\"ip\":\"127.0.0.1\"}','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(29,NULL,'api_user_registered','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/register','POST','{\"user_id\":24,\"email\":\"apitest_xjlyyp@coffeehaven.com\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(30,NULL,'api_login_failed','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"email\":\"login_test_cvjrrj@coffeehaven.com\",\"ip\":\"127.0.0.1\",\"user_agent\":\"Symfony\"}','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(31,NULL,'api_login_success','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"user_id\":25,\"role\":\"customer\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(32,27,'unauthorized_order_access_attempt','127.0.0.1','Symfony','http://localhost:8000/api/v1/orders/CH-Y3OEIMMO','GET','{\"user_id\":27,\"target_order\":\"CH-Y3OEIMMO\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(33,NULL,'bot_blocked','127.0.0.1','sqlmap/1.6.12#stable (https://sqlmap.org)','http://localhost:8000/api/v1/categories','GET','{\"reason\":\"bad_user_agent\",\"agent\":\"sqlmap\\/1.6.12#stable (https:\\/\\/sqlmap.org)\"}','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(34,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/.env','GET','{\"uri\":\"\\/.env\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(35,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/api/test?file=..%2F..%2F..%2F..%2Fetc%2Fpasswd','GET','{\"uri\":\"\\/api\\/test?file=..\\/..\\/..\\/..\\/etc\\/passwd\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(36,NULL,'api_user_registered','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/register','POST','{\"user_id\":29,\"email\":\"apitest_1qxtdy@coffeehaven.com\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(37,NULL,'api_login_failed','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"email\":\"login_test_qyfhqd@coffeehaven.com\",\"ip\":\"127.0.0.1\",\"user_agent\":\"Symfony\"}','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(38,NULL,'api_login_success','127.0.0.1','Symfony','http://localhost:8000/api/v1/auth/login','POST','{\"user_id\":30,\"role\":\"customer\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(39,32,'unauthorized_order_access_attempt','127.0.0.1','Symfony','http://localhost:8000/api/v1/orders/CH-00GFYMLN','GET','{\"user_id\":32,\"target_order\":\"CH-00GFYMLN\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(40,NULL,'bot_blocked','127.0.0.1','sqlmap/1.6.12#stable (https://sqlmap.org)','http://localhost:8000/api/v1/categories','GET','{\"reason\":\"bad_user_agent\",\"agent\":\"sqlmap\\/1.6.12#stable (https:\\/\\/sqlmap.org)\"}','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(41,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/.env','GET','{\"uri\":\"\\/.env\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(42,NULL,'exploit_probe_blocked','127.0.0.1','Symfony','http://localhost:8000/api/test?file=..%2F..%2F..%2F..%2Fetc%2Fpasswd','GET','{\"uri\":\"\\/api\\/test?file=..\\/..\\/..\\/..\\/etc\\/passwd\",\"ip\":\"127.0.0.1\"}','2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cafe_settings`
--

DROP TABLE IF EXISTS `cafe_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cafe_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(191) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cafe_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cafe_settings`
--

LOCK TABLES `cafe_settings` WRITE;
/*!40000 ALTER TABLE `cafe_settings` DISABLE KEYS */;
INSERT INTO `cafe_settings` VALUES
(1,'cafe_name','CAFE','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'cafe_tagline','SWEET MEETS BOLD','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'cafe_description','Rich espresso, golden caramel and silky cream in every indulgent sip. Award-winning 3D artisanal coffee experience.','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,'contact_email','hello@cafe.com','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(5,'contact_phone','+1 (555) 747-8436','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(6,'whatsapp_number','+15557478436','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(7,'address','104 Roosevelt Blvd, Espresso Arts District, New York, NY 10012','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(8,'currency_symbol','$','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(9,'currency_code','USD','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(10,'tax_percentage','5','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(11,'delivery_fee','3.50','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(12,'free_delivery_threshold','35.00','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(13,'facebook_url','https://facebook.com','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(14,'instagram_url','https://instagram.com','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(15,'twitter_url','https://twitter.com','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(16,'youtube_url','https://youtube.com','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(17,'google_maps_embed','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.25436351647!2d-74.1197637307044!3d40.69766374934789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1689000000000!5m2!1sen!2sus','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(18,'announcement_bar_text','✨ Cafe Tasting Week: Enjoy 20% off all signature cloud drinks with code WELCOME20','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(19,'announcement_bar_active','1','general','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(20,'meta_keywords','cafe, iced caramel coffee, caramel cloud, specialty coffee, 3d coffee, artisanal roaster, cold brew, matcha cream','general','2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `cafe_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cart_items_cart_id_foreign` (`cart_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
INSERT INTO `cart_items` VALUES
(1,1,1,2,6.50,'Oat milk please','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,3,1,2,6.50,'Oat milk please','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(5,5,1,2,6.50,'Oat milk please','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(7,8,1,2,6.50,'Oat milk please','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(9,10,1,2,6.50,'Oat milk please','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(11,12,1,2,6.50,'Oat milk please','2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `session_id` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_user_id_foreign` (`user_id`),
  KEY `carts_session_id_index` (`session_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES
(1,NULL,'2930a227-d678-4790-acb6-c19215397975','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(2,NULL,'afba5c77-8670-4ee4-ad64-859cd2773805','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,NULL,'0899a29d-bb3e-407d-93af-8d92fa9f7d94','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(4,NULL,'14569787-07bb-4406-8053-e60dda845ed5','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(5,NULL,'b43d49e4-4be7-4bf1-8b39-84f41230266a','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(6,NULL,'ee7f2171-7c83-4d32-ae7d-685bb7485c8e','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(7,NULL,'285d9747-de1b-4876-b9cf-d0b6b4efabbd','2026-11-28 03:18:23','2026-11-28 03:18:23'),
(8,NULL,'d51013a5-607c-43fa-8530-c1cd1817f4e7','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(9,NULL,'89085d09-8fd5-4a65-81f0-34da479039c6','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(10,NULL,'f21296b6-0ca5-4753-b443-dccf3df77a09','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(11,NULL,'cd1e1b38-8f9f-43d6-bd52-b8889fcf7718','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(12,NULL,'498ec470-d933-4f8f-a240-c3ff8317301b','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(13,NULL,'238bf124-fafc-4612-8f60-514db9a88f22','2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `icon` varchar(191) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Signature Cloud Drinks','signature-drinks','Our award-winning 3D craft coffee creations featuring silky cloud foam and artisanal drizzles.','https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80','fa-sparkles',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Espresso & Hot Coffee','espresso','Velvety espresso drinks pulled from slow-roasted single-origin Arabica beans.','https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80','fa-mug-hot',2,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'Cold Brew & Iced Coffee','iced-coffee','Steeped for 20 hours for ultra-smooth, refreshing iced sensations.','https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80','fa-glass-water-droplet',3,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,'Ceremonial Matcha','matcha','Ceremonial grade Japanese Uji matcha and herbal botanicals.','https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=80','fa-leaf',4,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(5,'Desserts & Pastries','desserts','Rich cheesecakes, artisanal brioche, and French chocolate molten pots.','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=80','fa-cake-candles',5,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(6,'Seasonal Specials 6b0a7566c6947','seasonal-specials-6b0a7566c6947',NULL,NULL,'fa-sparkles',10,1,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(7,'Seasonal Specials 6b0a75973df1b','seasonal-specials-6b0a75973df1b',NULL,NULL,'fa-sparkles',10,1,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(8,'Seasonal Specials 6b0a94f3d15fb','seasonal-specials-6b0a94f3d15fb',NULL,NULL,'fa-sparkles',10,1,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(9,'Seasonal Specials 6b0a9a834fc9a','seasonal-specials-6b0a9a834fc9a',NULL,NULL,'fa-sparkles',10,1,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(10,'Seasonal Specials 6b0aa10bf1ea2','seasonal-specials-6b0aa10bf1ea2',NULL,NULL,'fa-sparkles',10,1,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(11,'Seasonal Specials 6b0aac810740f','seasonal-specials-6b0aac810740f',NULL,NULL,'fa-sparkles',10,1,'2026-11-28 04:57:13','2026-11-28 04:57:13');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `subject` varchar(191) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES
(1,'Sophia Gallagher','sophia.g@example.com','+1 (555) 789-0123','Private Corporate Event Booking','Hello! We would love to book the private VIP room for 15 colleagues next Friday afternoon. Could you please send across catering options?',0,NULL,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Michael Scott','michael@dunder.com','+15557778888','Office Coffee Supply','We would love regular bean supply for our branch.',0,NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,'Michael Scott','michael@dunder.com','+15557778888','Office Coffee Supply','We would love regular bean supply for our branch.',0,NULL,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(4,'Michael Scott','michael@dunder.com','+15557778888','Office Coffee Supply','We would love regular bean supply for our branch.',0,NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(5,'Michael Scott','michael@dunder.com','+15557778888','Office Coffee Supply','We would love regular bean supply for our branch.',0,NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(6,'Michael Scott','michael@dunder.com','+15557778888','Office Coffee Supply','We would love regular bean supply for our branch.',0,NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(7,'Michael Scott','michael@dunder.com','+15557778888','Office Coffee Supply','We would love regular bean supply for our branch.',0,NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_usages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `coupon_usages_coupon_id_foreign` (`coupon_id`),
  KEY `coupon_usages_user_id_foreign` (`user_id`),
  KEY `coupon_usages_order_id_foreign` (`order_id`),
  CONSTRAINT `coupon_usages_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(191) NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_amount` decimal(10,2) NOT NULL,
  `min_spend` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES
(1,'WELCOME20','New Customer Special','Get 20% off your entire first order!','percentage',20.00,0.00,50.00,NULL,NULL,NULL,0,1,'2026-11-28 01:01:58','2026-11-28 01:02:47'),
(2,'COFFEE10','Coffee Lovers Discount','Enjoy 10% off anytime you spend over ₹200.','percentage',10.00,200.00,100.00,NULL,NULL,NULL,0,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'FLAT50','Flat ₹50 Super Saver','Flat ₹50 discount on orders above ₹400.','fixed',50.00,400.00,50.00,NULL,NULL,NULL,0,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,'DEAL_51972','Test Discount Voucher',NULL,'percentage',15.00,100.00,NULL,NULL,NULL,NULL,0,1,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(5,'DEAL_57611','Test Discount Voucher',NULL,'percentage',15.00,100.00,NULL,NULL,NULL,NULL,0,1,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(6,'DEAL_61464','Test Discount Voucher',NULL,'percentage',15.00,100.00,NULL,NULL,NULL,NULL,0,1,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(7,'DEAL_40521','Test Discount Voucher',NULL,'percentage',15.00,100.00,NULL,NULL,NULL,NULL,0,1,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(8,'DEAL_80180','Test Discount Voucher',NULL,'percentage',15.00,100.00,NULL,NULL,NULL,NULL,0,1,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(9,'DEAL_66157','Test Discount Voucher',NULL,'percentage',15.00,100.00,NULL,NULL,NULL,NULL,0,1,'2026-11-28 04:57:13','2026-11-28 04:57:13');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(191) NOT NULL DEFAULT 'Main Cafe Lounge',
  `image_path` varchar(191) DEFAULT NULL,
  `entry_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES
(1,'Acoustic Guitar & Coffee Nights','acoustic-guitar-coffee-nights','Unwind to soulful acoustic sets by local indie artists while enjoying our signature roasted single-origin cold brews and dessert platters.','2026-12-03','19:00:00','22:00:00','Main Cafe Garden Lounge','https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=800&q=80',0.00,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Mastering Latte Art Workshop','mastering-latte-art-workshop','Join Head Barista Alexander for an intimate, hands-on masterclass in milk texturing, rosettas, tulips, and espresso dial-in. Free beans included!','2026-12-10','10:00:00','13:00:00','Barista Training Bar','https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=800&q=80',499.00,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'Sunday Specialty Roast Cupping','sunday-specialty-roast-cupping','Taste rare micro-lot beans from Panama, Kenya, and Guatemala. Learn professional sensory evaluation and aroma profiling.','2026-12-17','11:00:00','13:30:00','Cupping Room & Tasting Lab','https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=800&q=80',199.00,1,'2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` varchar(191) NOT NULL,
  `queue` varchar(191) NOT NULL,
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

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `category` enum('ambience','coffee','food','events') NOT NULL DEFAULT 'coffee',
  `image_path` varchar(191) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES
(1,'Espresso Extraction Perfection','coffee','https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=800&q=80',1,0,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Warm Sunlit Cafe Interior','ambience','https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&q=80',1,0,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'Artisan Pour Over Ritual','coffee','https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=800&q=80',1,0,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,'Handcrafted Butter Pastries','food','https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80',1,0,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(5,'Live Acoustic Evening Sessions','events','https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=800&q=80',1,0,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(6,'Barista Latte Art Competition','coffee','https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=800&q=80',0,0,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(7,'Garden Patio Seating Experience','ambience','https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=800&q=80',0,0,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(8,'Gourmet Sourdough Toasting','food','https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=800&q=80',0,0,'2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_01_01_000010_create_roles_table',1),
(5,'2026_01_01_000020_create_categories_table',1),
(6,'2026_01_01_000030_create_products_and_images_table',1),
(7,'2026_01_01_000040_create_tables_and_reservations_table',1),
(8,'2026_01_01_000050_create_coupons_table',1),
(9,'2026_01_01_000060_create_orders_and_items_table',1),
(10,'2026_01_01_000070_create_carts_and_items_table',1),
(11,'2026_01_01_000080_create_customer_extensions_table',1),
(12,'2026_01_01_000090_create_content_and_settings_table',1),
(13,'2026_01_01_000100_create_audit_logs_table',1),
(14,'2026_11_28_041116_create_personal_access_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(191) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
INSERT INTO `newsletter_subscribers` VALUES
(1,'coffee.enthusiast@example.com',1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'michael@dunder.com',1,'2026-11-28 01:02:06','2026-11-28 01:02:06');
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(191) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(191) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `url` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offers`
--

DROP TABLE IF EXISTS `offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `offers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `subtitle` varchar(191) DEFAULT NULL,
  `badge_text` varchar(191) DEFAULT NULL,
  `discount_text` varchar(191) DEFAULT NULL,
  `code` varchar(191) DEFAULT NULL,
  `image_path` varchar(191) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offers`
--

LOCK TABLES `offers` WRITE;
/*!40000 ALTER TABLE `offers` DISABLE KEYS */;
INSERT INTO `offers` VALUES
(1,'Morning Awakening Combo','Double Espresso + Warm Butter Croissant','Breakfast Special','Flat 20% OFF','MORNING20','https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80',NULL,NULL,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Afternoon Sweet Escape','Order any 2 Frappes & Get Cheesecake Half Price','Bestseller Deal','50% OFF Dessert','SWEET50','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=80',NULL,NULL,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'Weekend Roast Festival','Free home delivery on all weekend orders above ₹399','Limited Time','FREE DELIVERY','FREESHIP','https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',NULL,NULL,1,'2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `offers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `opening_hours`
--

DROP TABLE IF EXISTS `opening_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `opening_hours` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `day_of_week` varchar(191) NOT NULL,
  `open_time` time DEFAULT NULL,
  `close_time` time DEFAULT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT 0,
  `notes` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `opening_hours`
--

LOCK TABLES `opening_hours` WRITE;
/*!40000 ALTER TABLE `opening_hours` DISABLE KEYS */;
INSERT INTO `opening_hours` VALUES
(1,'Monday','07:00:00','22:00:00',0,'Early Bird specials until 9 AM','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Tuesday','07:00:00','22:00:00',0,'Fresh roasted batches available','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'Wednesday','07:00:00','22:00:00',0,'Midweek pastries showcase','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,'Thursday','07:00:00','22:00:00',0,'Open mic coffee session at 6 PM','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(5,'Friday','07:00:00','23:30:00',0,'Late night jazz & espresso lounge','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(6,'Saturday','08:00:00','23:30:00',0,'Artisan brunch and specialty pour-overs','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(7,'Sunday','08:00:00','21:00:00',0,'Cozy family Sunday brunch','2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `opening_hours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(191) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,1,'Caramel Cloud',6.50,1,6.50,NULL,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,1,3,'Strawberry Cloud',6.80,1,6.80,NULL,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,3,1,'Caramel Cloud',6.50,1,6.50,NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(4,5,1,'Caramel Cloud',6.50,1,6.50,NULL,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(5,7,1,'Caramel Cloud',6.50,1,6.50,NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(6,9,1,'Caramel Cloud',6.50,1,6.50,NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(7,11,1,'Caramel Cloud',6.50,1,6.50,NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(8,13,1,'Caramel Cloud',6.50,1,6.50,NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(191) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `order_type` enum('delivery','takeaway','dine_in') NOT NULL DEFAULT 'delivery',
  `customer_name` varchar(191) NOT NULL,
  `customer_email` varchar(191) NOT NULL,
  `customer_phone` varchar(191) NOT NULL,
  `delivery_address` text DEFAULT NULL,
  `delivery_city` varchar(191) DEFAULT NULL,
  `delivery_postal_code` varchar(191) DEFAULT NULL,
  `delivery_notes` text DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cod','online','card') NOT NULL DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `order_status` enum('pending','confirmed','preparing','ready','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `coupon_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `estimated_delivery_time` varchar(191) DEFAULT '30-45 mins',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_coupon_id_foreign` (`coupon_id`),
  CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'ORD-20261127-1001',3,'delivery','Emily Watson','customer@cafe.com','+1 (555) 432-1098','42 Willow Creek Drive, Apt 3B','Metropolis','10001',NULL,602.00,30.10,0.00,60.20,571.90,'online','paid','preparing',NULL,NULL,'15-20 mins','2026-11-28 01:01:58','2026-11-28 01:02:55'),
(2,'CH-5VXQ6PE4',6,'takeaway','User Alpha','alpha_OfG7Oa@haven.com','1234567890',NULL,NULL,NULL,NULL,15.00,0.00,0.00,0.00,15.00,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,'ORD-20261128-BLUU0',NULL,'delivery','John Barista','john.barista@example.com','+15559876543','100 Coffee Lane, Suite 4','Metropolis','10001',NULL,6.50,0.33,3.50,0.00,10.33,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 01:02:06','2026-11-28 01:02:06'),
(4,'CH-8QDDAEIC',11,'takeaway','User Alpha','alpha_chamfu@haven.com','1234567890',NULL,NULL,NULL,NULL,15.00,0.00,0.00,0.00,15.00,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(5,'ORD-20261128-IJIC9',NULL,'delivery','John Barista','john.barista@example.com','+15559876543','100 Coffee Lane, Suite 4','Metropolis','10001',NULL,6.50,0.33,3.50,0.00,10.33,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 01:02:55','2026-11-28 01:02:55'),
(6,'CH-VB2VBPZQ',16,'takeaway','User Alpha','alpha_BSMUzu@haven.com','1234567890',NULL,NULL,NULL,NULL,15.00,0.00,0.00,0.00,15.00,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(7,'ORD-20261128-30CCA',NULL,'delivery','John Barista','john.barista@example.com','+15559876543','100 Coffee Lane, Suite 4','Metropolis','10001',NULL,6.50,0.33,3.50,0.00,10.33,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 03:16:43','2026-11-28 03:16:43'),
(8,'CH-KE8QVWWM',21,'takeaway','User Alpha','alpha_3qxYZc@haven.com','1234567890',NULL,NULL,NULL,NULL,15.00,0.00,0.00,0.00,15.00,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(9,'ORD-20261128-KXDFH',NULL,'delivery','John Barista','john.barista@example.com','+15559876543','100 Coffee Lane, Suite 4','Metropolis','10001',NULL,6.50,0.33,3.50,0.00,10.33,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 03:40:27','2026-11-28 03:40:27'),
(10,'CH-Y3OEIMMO',26,'takeaway','User Alpha','alpha_PNZZ6n@haven.com','1234567890',NULL,NULL,NULL,NULL,15.00,0.00,0.00,0.00,15.00,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(11,'ORD-20261128-EEZCN',NULL,'delivery','John Barista','john.barista@example.com','+15559876543','100 Coffee Lane, Suite 4','Metropolis','10001',NULL,6.50,0.33,3.50,0.00,10.33,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 04:08:19','2026-11-28 04:08:19'),
(12,'CH-00GFYMLN',31,'takeaway','User Alpha','alpha_xKb2ZM@haven.com','1234567890',NULL,NULL,NULL,NULL,15.00,0.00,0.00,0.00,15.00,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 04:57:12','2026-11-28 04:57:12'),
(13,'ORD-20261128-UHDOM',NULL,'delivery','John Barista','john.barista@example.com','+15559876543','100 Coffee Lane, Suite 4','Metropolis','10001',NULL,6.50,0.33,3.50,0.00,10.33,'cod','pending','pending',NULL,NULL,'30-45 mins','2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `transaction_id` varchar(191) DEFAULT NULL,
  `payment_method` varchar(191) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(191) NOT NULL DEFAULT 'USD',
  `status` enum('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `payment_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payment_details`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_order_id_foreign` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,1,'TXN-7WL10ZFDEN','Stripe / Online',571.90,'INR','completed',NULL,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,3,'TXN-XWHT0CKXWX','COD',10.33,'USD','pending',NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,5,'TXN-MX5ACLGBUK','COD',10.33,'USD','pending',NULL,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(4,7,'TXN-M8WEK6RSNZ','COD',10.33,'USD','pending',NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(5,9,'TXN-DCDTWN5V1H','COD',10.33,'USD','pending',NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(6,11,'TXN-7ELSXWKHB5','COD',10.33,'USD','pending',NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(7,13,'TXN-ZDKSTOICU6','COD',10.33,'USD','pending',NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES
(1,'App\\Models\\User',4,'auth-token','62ab11796bc35ba041cc8d24a4d740d3ef426d0f0471705b85b9ae6985bca7ce','[\"customer:access\"]',NULL,NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(2,'App\\Models\\User',5,'auth-token','c6b253264821ffdbef267053dbd5ea2468c565f65bacd20a8a91d95ca389c75d','[\"customer:access\"]',NULL,NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,'App\\Models\\User',9,'auth-token','fcf12a42c5ceb77a30e543d7f3255b42f2554770bd521aff42007d9158e9e5b2','[\"customer:access\"]',NULL,NULL,'2026-11-28 01:02:54','2026-11-28 01:02:54'),
(4,'App\\Models\\User',10,'auth-token','646c9b6828224ab9154d4db1a6d9ae32bdc2048b2fa408027f834378113c4eac','[\"customer:access\"]',NULL,NULL,'2026-11-28 01:02:54','2026-11-28 01:02:54'),
(5,'App\\Models\\User',14,'auth-token','c0bd8382fc562feba51a635fec5b54863ec3f218c23ae05755fcf1ef8ea8ac6c','[\"customer:access\"]',NULL,NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(6,'App\\Models\\User',15,'auth-token','174010e188a106cd76ff42b5d9a99d3b9d061afb046e1fb1a2ab07bf6c80ca27','[\"customer:access\"]',NULL,NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(7,'App\\Models\\User',19,'auth-token','adb82edc2493b3c9685bbfcd5503c48ccd572962579ff9ce70e761083c88cf48','[\"customer:access\"]',NULL,NULL,'2026-11-28 03:40:26','2026-11-28 03:40:26'),
(8,'App\\Models\\User',20,'auth-token','f4faf455b5f1ea9779d569435c75c74c47a6c646f5ed6da3f05cc2f2624be2f5','[\"customer:access\"]',NULL,NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(9,'App\\Models\\User',24,'auth-token','07d23f2afb19b9ae42a35f6901fe3daf8c340ad5abf1ff931576191284bbd97f','[\"customer:access\"]',NULL,NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(10,'App\\Models\\User',25,'auth-token','62ff9cb064623f74a125cea04cdf6c43c0be65504ce04d3ab5e9f46f613647b6','[\"customer:access\"]',NULL,NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(11,'App\\Models\\User',29,'auth-token','359d798f08d00d20a307a2c267b16973e1a14beffe619a898b17d27e78ef3c2a','[\"customer:access\"]',NULL,NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12'),
(12,'App\\Models\\User',30,'auth-token','2e87edbc831e0c3678f637318b35f00210baac0470ce44535b9521d41da17f07','[\"customer:access\"]',NULL,NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(191) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES
(1,1,'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,2,'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,3,'https://images.unsplash.com/photo-1553787499-6f9133860278?auto=format&fit=crop&w=800&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,4,'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(5,5,'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(6,6,'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?auto=format&fit=crop&w=800&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(7,7,'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(8,8,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(9,9,'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(10,10,'https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(11,11,'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(12,12,'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(13,13,'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(14,14,'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(15,15,'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(16,16,'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(17,17,'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(18,18,'https://images.unsplash.com/photo-1530610476181-d83430b64dcd?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(19,19,'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(20,20,'https://images.unsplash.com/photo-1553909489-cd47e0907980?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(21,21,'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(22,22,'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600&q=80',1,1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(23,23,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd',1,0,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(24,24,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd',1,0,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(25,25,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd',1,0,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(26,26,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd',1,0,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(27,27,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd',1,0,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(28,28,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd',1,0,'2026-11-28 04:57:13','2026-11-28 04:57:13');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `short_description` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `type` enum('veg','non-veg') NOT NULL DEFAULT 'veg',
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `is_bestseller` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `calories` int(11) DEFAULT NULL,
  `prep_time` varchar(191) DEFAULT '10-15 mins',
  `rating` decimal(3,2) NOT NULL DEFAULT 5.00,
  `rating_count` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,1,'Caramel Cloud','caramel-cloud','01 — ICED CARAMEL COFFEE. Rich espresso, golden caramel and silky cream in every indulgent sip.','Our flagship masterpiece. Dark-roasted espresso meets house-spun golden caramel and velvety sweet cream cloud foam, crowned with amber drizzle and Himalayan salt crystals.',6.50,6.50,'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80','veg',1,1,1,240,'3 mins',5.00,342,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,1,'Iced Vanilla','iced-vanilla','02 — ARTISAN ICED COFFEE. Madagascar bourbon vanilla infused with cold extracted espresso and cloud foam.','Real Madagascar vanilla bean caviar steeped with slow cold brew and topped with micro-aerated vanilla bean foam.',5.50,5.50,'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=80','veg',1,1,1,190,'3 mins',4.90,218,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,1,'Strawberry Cloud','strawberry-cloud','03 — SPECIALTY INFUSION. Organic wild strawberry puree swirled into creamy whole milk topped with espresso mist.','Sun-ripened alpine strawberries folded into organic farm cream with subtle espresso aromatics and ruby berry drizzle.',6.80,6.80,'https://images.unsplash.com/photo-1553787499-6f9133860278?auto=format&fit=crop&w=800&q=80','veg',1,1,1,220,'4 mins',4.90,195,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,1,'Matcha Cream','matcha-cream','04 — CEREMONIAL CLOUD. Stone-ground Uji ceremonial matcha crowned with sweetened heavy cream foam.','First-harvest shade-grown Uji matcha whisked with oat milk and finished with thick vanilla cloud cream.',6.20,6.20,'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=80','veg',1,1,1,180,'4 mins',4.80,174,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(5,1,'Blueberry Ice','blueberry-ice','05 — ICED BERRY COFFEE. Slow-steeped dark roast over crushed blueberry reduction and crystal clear glacier ice.','Hand-harvested Maine blueberries reduced with organic raw cane sugar and poured over frosty cold extract coffee.',6.90,6.90,'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80','veg',1,1,1,210,'3 mins',4.90,160,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(6,1,'Mocha Supreme','mocha-supreme','06 — CHOCOLATE ESPRESSO. Belgian 70% dark chocolate ganache, double ristretto shots and chocolate flake dust.','Melted single-estate Belgian chocolate stirred into double ristretto espresso, topped with cocoa velvet cloud cream.',6.40,6.40,'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?auto=format&fit=crop&w=800&q=80','veg',1,1,1,290,'3 mins',5.00,280,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(7,2,'Classic Italian Espresso','classic-italian-espresso','A bold, concentrated shot of rich crema and nutty undertones.','Crafted with our signature roast of high-altitude Ethiopian and Colombian beans. Intensely aromatic, velvety crema, and a clean caramel finish.',199.00,179.00,'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=600&q=80','veg',1,1,1,5,'3-5 mins',4.90,128,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(8,2,'Americano Supremo','americano-supremo','Smooth double shot espresso diluted with piping hot mineral water.','A beautifully balanced brew for coffee purists who savor lingering notes of roasted dark chocolate and toasted almond.',249.00,219.00,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80','veg',1,1,1,10,'4-6 mins',4.80,96,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(9,2,'Silky Golden Cappuccino','silky-golden-cappuccino','A velvety harmony of espresso, micro-foamed milk, and cocoa dust.','Equal parts espresso, steamed milk, and airy microfoam topped with a delicate swirl of imported Belgian cocoa powder and intricate latte art.',313.00,289.00,'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=600&q=80','veg',1,1,1,120,'5-7 mins',4.95,210,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(10,2,'Caramel Vanilla Macchiato','caramel-vanilla-macchiato','Layered steamed milk with Madagascar vanilla, espresso, and caramel drizzle.','Freshly steamed milk infused with real vanilla bean extract, marked with intense shots of espresso, and finished with house-made butterscotch caramel drizzle.',349.00,NULL,'https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=600&q=80','veg',1,0,1,210,'6-8 mins',4.85,84,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(11,2,'Hazelnut Praline Flat White','hazelnut-praline-flat-white','Ristretto shots married with silky hazelnut micro-foam.','Double ristretto shots delivering sweet, concentrated flavors blended with finely textured milk and natural Piedmont hazelnut essence.',329.00,299.00,'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80','veg',1,0,0,140,'5-7 mins',4.75,62,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(12,3,'Signature Nitro Cold Brew','signature-nitro-cold-brew','Nitrogen-infused cold brew with cascading velvety texture and natural sweetness.','Slow-steeped for 20 continuous hours, chilled to perfection and infused with nitrogen for a silky Guinness-like head and naturally sweet, creamy body.',349.00,319.00,'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=600&q=80','veg',1,1,1,15,'2-3 mins',4.90,145,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(13,3,'Mocha Java Cloud Frappe','mocha-java-cloud-frappe','Blended espresso, Belgian dark chocolate, whipped cream, and chocolate curls.','Ice-blended espresso sensation with creamy whole milk and gourmet cocoa, capped with a towering swirl of fresh vanilla whipped cream and hand-shaved dark chocolate.',379.00,349.00,'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=600&q=80','veg',1,1,1,310,'5-7 mins',4.88,175,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(14,3,'Spanish Iced Latte with Condensed Milk','spanish-iced-latte','Sweetened condensed milk crowned with espresso ice spheres and fresh milk.','Rich caramelized sweetness from sweetened milk base, topped with chilled organic milk and freshly pulled dark espresso poured over crystal clear ice.',329.00,NULL,'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80','veg',1,0,0,240,'4-6 mins',4.82,53,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(15,4,'Ceremonial Uji Matcha Latte','ceremonial-uji-matcha-latte','Stone-ground ceremonial green tea whisked with frothy oat or whole milk.','Imported directly from Kyoto, Japan. High in antioxidants, naturally energizing, whisked traditional bamboo chasen style with micro-steamed milk.',339.00,299.00,'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=600&q=80','veg',1,1,1,130,'5-6 mins',4.92,112,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(16,4,'Masala Chai Imperial','masala-chai-imperial','Assam black tea brewed with crushed cardamom, ginger, cloves, and cinnamon.','Traditional slow-simmered Indian spiced royal chai, rich in aromatic spices, sweetened lightly with natural jaggery or cane sugar.',189.00,NULL,'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=600&q=80','veg',1,0,0,90,'5-7 mins',4.86,78,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(17,5,'Butter French Croissant','butter-french-croissant','Flaky 72-layer European butter croissant with golden crisp exterior.','Handcrafted laminated dough using authentic Normandy butter. Crisp paper-thin crust giving way to an impossibly airy and fragrant honeycomb interior.',219.00,189.00,'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80','veg',1,1,1,280,'Freshly baked',4.95,160,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(18,5,'Pain Au Chocolat','pain-au-chocolat','Flaky pastry filled with two batons of melted Valrhona dark chocolate.','Decadent French morning classic, oven-warmed so the dark chocolate center melts into the buttery pastry folds.',249.00,NULL,'https://images.unsplash.com/photo-1530610476181-d83430b64dcd?auto=format&fit=crop&w=600&q=80','veg',1,0,0,320,'Freshly baked',4.88,92,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(19,5,'Tuscan Pesto & Mozzarella Panini','tuscan-pesto-mozzarella-panini','Buffalo mozzarella, heirloom tomatoes, basil pesto, and balsamic glaze.','Pressed golden on artisan sourdough ciabatta, loaded with creamy fior di latte mozzarella, vine-ripened tomatoes, and house-made pine nut pesto.',369.00,329.00,'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=600&q=80','veg',1,1,1,450,'10-12 mins',4.91,134,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(20,5,'Smoked Chicken & Avocado Club','smoked-chicken-avocado-club','Herb-roasted chicken breast, Hass avocado, crisp greens, and garlic aioli.','Three-tiered gourmet sandwich on toasted multigrain sourdough with hickory smoked chicken breast, smashed ripe avocado, and peppered aioli.',429.00,399.00,'https://images.unsplash.com/photo-1553909489-cd47e0907980?auto=format&fit=crop&w=600&q=80','non-veg',1,1,1,520,'12-15 mins',4.94,188,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(21,5,'New York Baked Cheesecake','new-york-baked-cheesecake','Dense, ultra-creamy Philadelphia cream cheese on a buttery graham crust.','Slow-baked in a water bath for velvety consistency, served with a compote of fresh Oregon wild berries and mint leaves.',349.00,319.00,'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600&q=80','veg',1,1,1,410,'Chilled & ready',4.97,240,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(22,5,'Warm Belgian Chocolate Lava Pot','warm-belgian-chocolate-lava-pot','Dark chocolate sponge cake with an oozing liquid ganache core.','Baked to order with 70% dark Belgian chocolate, crowned with a scoop of Madagascar vanilla bean gelato and toasted cacao nibs.',389.00,NULL,'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600&q=80','veg',1,0,0,490,'10-12 mins',4.89,118,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(23,6,'Spiced Cinnamon Flat White 6b0a7566c736b','spiced-cinnamon-flat-white-6b0a7566c736b-T4pY',NULL,NULL,310.00,280.00,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd','veg',1,1,1,NULL,'10-15 mins',5.00,1,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(24,7,'Spiced Cinnamon Flat White 6b0a75973e5b1','spiced-cinnamon-flat-white-6b0a75973e5b1-ETZO',NULL,NULL,310.00,280.00,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd','veg',1,1,1,NULL,'10-15 mins',5.00,1,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(25,8,'Spiced Cinnamon Flat White 6b0a94f3d1d5e','spiced-cinnamon-flat-white-6b0a94f3d1d5e-t7xh',NULL,NULL,310.00,280.00,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd','veg',1,1,1,NULL,'10-15 mins',5.00,1,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(26,9,'Spiced Cinnamon Flat White 6b0a9a8350796','spiced-cinnamon-flat-white-6b0a9a8350796-KUBF',NULL,NULL,310.00,280.00,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd','veg',1,1,1,NULL,'10-15 mins',5.00,1,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(27,10,'Spiced Cinnamon Flat White 6b0aa10bf267b','spiced-cinnamon-flat-white-6b0aa10bf267b-p5wG',NULL,NULL,310.00,280.00,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd','veg',1,1,1,NULL,'10-15 mins',5.00,1,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(28,11,'Spiced Cinnamon Flat White 6b0aac8107bcd','spiced-cinnamon-flat-white-6b0aac8107bcd-NPul',NULL,NULL,310.00,280.00,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd','veg',1,1,1,NULL,'10-15 mins',5.00,1,'2026-11-28 04:57:13','2026-11-28 04:57:13');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reservation_code` varchar(191) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `table_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(191) NOT NULL,
  `customer_email` varchar(191) NOT NULL,
  `customer_phone` varchar(191) NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `guest_count` int(11) NOT NULL DEFAULT 2,
  `special_requests` text DEFAULT NULL,
  `status` enum('pending','confirmed','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_reservation_code_unique` (`reservation_code`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_table_id_foreign` (`table_id`),
  CONSTRAINT `reservations_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES
(1,'RES-20261128-001',3,1,'Emily Watson','customer@cafe.com','+1 (555) 432-1098','2026-11-29','19:30:00',2,'Window table preferred for anniversary dinner.','confirmed',NULL,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'RES-20261128-QHV1',NULL,1,'Sarah Connor','sarah@example.com','+15551234567','2026-11-30','19:30:00',2,'Window seat please','confirmed',NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(3,'RES-20261128-N0ZD',NULL,2,'Sarah Connor','sarah@example.com','+15551234567','2026-11-30','19:30:00',2,'Window seat please','confirmed',NULL,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(4,'RES-20261128-VRTS',NULL,6,'Sarah Connor','sarah@example.com','+15551234567','2026-11-30','19:30:00',2,'Window seat please','confirmed',NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(5,'RES-20261128-NFIR',NULL,3,'Sarah Connor','sarah@example.com','+15551234567','2026-11-30','19:30:00',2,'Window seat please','confirmed',NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(6,'RES-20261128-YGMV',NULL,4,'Sarah Connor','sarah@example.com','+15551234567','2026-11-30','19:30:00',2,'Window seat please','confirmed',NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(7,'RES-20261128-BD3G',NULL,7,'Sarah Connor','sarah@example.com','+15551234567','2026-11-30','19:30:00',2,'Window seat please','confirmed',NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `title` varchar(191) DEFAULT NULL,
  `comment` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_product_id_foreign` (`product_id`),
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,3,1,5,'The purest espresso in town!','The aroma when you step into the cafe is intoxicating. Their Italian espresso has thick golden crema and tastes impeccably balanced. Truly international standard!',1,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,3,3,5,'Perfection in a cup','The foam texture on the cappuccino was silky and held its shape to the very last sip. Combined with the almond croissant, it is heaven!',1,'2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `description` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'Administrator','admin','Full access to cafe management','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Staff / Barista','staff','Can manage orders, reservations and products','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'Customer','customer','Can place orders and book tables','2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tables`
--

DROP TABLE IF EXISTS `tables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tables` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `table_number` varchar(191) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 2,
  `location` enum('indoor','patio','rooftop','vip') NOT NULL DEFAULT 'indoor',
  `status` enum('available','reserved','maintenance') NOT NULL DEFAULT 'available',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tables_table_number_unique` (`table_number`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tables`
--

LOCK TABLES `tables` WRITE;
/*!40000 ALTER TABLE `tables` DISABLE KEYS */;
INSERT INTO `tables` VALUES
(1,'T-01',2,'indoor','available','Cozy window table with natural morning light','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'T-02',2,'indoor','available','Intimate booth near the bookstore nook','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'T-03',4,'indoor','available','Center lounge table with plush armchairs','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(4,'T-04',4,'patio','available','Outdoor sunlit patio with garden surroundings','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(5,'T-05',6,'patio','available','Spacious garden patio wooden banquet table','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(6,'T-06',2,'rooftop','available','Sunset rooftop table with city skyline view','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(7,'T-07',4,'rooftop','available','Glass-railing scenic rooftop dining space','2026-11-28 01:01:58','2026-11-28 01:01:58'),
(8,'T-08',8,'vip','available','Private VIP room with acoustic soundproofing & projector','2026-11-28 01:01:58','2026-11-28 01:01:58');
/*!40000 ALTER TABLE `tables` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `role` enum('admin','staff','customer') NOT NULL DEFAULT 'customer',
  `avatar` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Alexander Brewmaster','admin@cafe.com','+1 (555) 234-5678','admin','https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80','124 Bean Boulevard, Downtown Espresso City',1,'2026-11-28 01:01:58','$2y$12$hPUDJ4x/WBLk7yj.D4Fqu.rEFgs51XslztSjZ5AwltkVsKIHH/Ymq',NULL,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(2,'Sophia Barista','staff@cafe.com','+1 (555) 987-6543','staff','https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=400&q=80','88 Roast Way, Coffee Quarter',1,'2026-11-28 01:01:58','$2y$12$UTR3oQ.pifFSqc/dj1WXvORw1k.4EIdnVvweiy1yRIjvlisrikN9S',NULL,'2026-11-28 01:01:58','2026-11-28 01:01:58'),
(3,'Emily Updated','customer@cafe.com','+15559998888','customer','https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80','99 Sunset Boulevard',1,'2026-11-28 01:01:58','$2y$12$/c1p7P6HmJ9pckOTUwWu4ekT3k8y/OujgILI/YUIK4zAcpDF3.sSO',NULL,'2026-11-28 01:01:58','2026-11-28 01:02:06'),
(4,'API Customer','apitest_haaovx@coffeehaven.com','1234567890','customer',NULL,NULL,1,NULL,'$2y$04$F104EwYHruJZ0/wsQ7SnbOaEkoCQxrsHaztNWyqrM2LjBzi6lhJA.',NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(5,'Login Tester','login_test_5ZvTaZ@coffeehaven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$HQwMGFQsZzp1jt3kNsGIbuPxCPvYJI0OLL/quqiGZYkNMk2eqARIC',NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(6,'User Alpha','alpha_OfG7Oa@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$6QWYrrLfHLzxtkwo8Gl6fewrHofgB71D/BKgr931S4pso5lLT1N3.',NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(7,'User Beta','beta_WE07zb@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$L1Ad8jmjez5EFU7UX5JACeCuvazz1IkZu3DpNSzW1DIy1q0YknHXW',NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(8,'Alice Tester','alice_6b0a7566b2a4b@test.com','+15550001111','customer',NULL,NULL,1,NULL,'$2y$04$JVLIwoh045QyvVW2LZe9s.7oZ9AEVBRjJWa1AsOIdZG.P6/oBbNuK',NULL,'2026-11-28 01:02:06','2026-11-28 01:02:06'),
(9,'API Customer','apitest_d4fran@coffeehaven.com','1234567890','customer',NULL,NULL,1,NULL,'$2y$04$VIf9LOplv9rPa7t9LMske.Yc8YJXQyqj52wD8ABdeSIhXpzwFz5U.',NULL,'2026-11-28 01:02:54','2026-11-28 01:02:54'),
(10,'Login Tester','login_test_7uHeVI@coffeehaven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$wgxsPJHNhE2uzDhseQ5h8u4POMLzyDC9umgwrTSIlx5hj6VOZ03gm',NULL,'2026-11-28 01:02:54','2026-11-28 01:02:54'),
(11,'User Alpha','alpha_chamfu@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$RDrpJj5x0l7IK6VevmIEcOTBYvl4r1fS/Cw9CpgDMnmzro7NOup.K',NULL,'2026-11-28 01:02:54','2026-11-28 01:02:54'),
(12,'User Beta','beta_JFpIVK@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$EJfZ0Btc4VJNYxjD76eCKOKVCG0THP1K10VKtw95KaI6bjtsxgD5O',NULL,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(13,'Alice Tester','alice_6b0a75972d7ac@test.com','+15550001111','customer',NULL,NULL,1,NULL,'$2y$04$HulGCBfDAUcsFX.cOQ.lJul3QOQDNTytN/q9zEVqsYnAzzl/mx8YK',NULL,'2026-11-28 01:02:55','2026-11-28 01:02:55'),
(14,'API Customer','apitest_md5ksd@coffeehaven.com','1234567890','customer',NULL,NULL,1,NULL,'$2y$04$quPqWMuRbKCLDQC1MeQVKu4y3OoEVaC7bWmu0fkqbntIbe8Tttlb2',NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(15,'Login Tester','login_test_bk8R6t@coffeehaven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$uq4gl/squbCeNY3r6Lf98.AG6dbmAznX0RrgYbpuJpY/L22nV9YoW',NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(16,'User Alpha','alpha_BSMUzu@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$bsIBWEul41qqaSVaeNfZw.7hdrVprtUw74IsanVaRpKtrSf/3HdAK',NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(17,'User Beta','beta_JTv3Q8@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$QtFyJFU1gpgRoyJotJG4Nu53U1QgLkttj3/oDcHBsut6Bjl2NyGZu',NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(18,'Alice Tester','alice_6b0a94f3c0ded@test.com','+15550001111','customer',NULL,NULL,1,NULL,'$2y$04$T.PH.q4SDSm7hcNjF2AyqeG2fTGohc18PrkXly7a5wfrWkPM7QPwq',NULL,'2026-11-28 03:16:43','2026-11-28 03:16:43'),
(19,'API Customer','apitest_purqxj@coffeehaven.com','1234567890','customer',NULL,NULL,1,NULL,'$2y$04$HleM7fetR/xipKoYM8Ab1eOM74ZF2AlPD4LdWNYnPw28MwWVTRZ8K',NULL,'2026-11-28 03:40:26','2026-11-28 03:40:26'),
(20,'Login Tester','login_test_7hjJn9@coffeehaven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$8yE8cRuXy471Ok4Sa1D9z.MxmcRFokcopyXzH.fJ/mjGIF2goDxoq',NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(21,'User Alpha','alpha_3qxYZc@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$WQLE1EIAvxQp6Hw4KZpl/uz1VBQDFK0IOWqcG.pQ7v..0KabLfI5C',NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(22,'User Beta','beta_cvA7Mx@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$n68LBC/pkoGwQup8YjWlq.bFHw9.hqlt0g5cDMlvyhxyUJWN7iyLi',NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(23,'Alice Tester','alice_6b0a9a8336026@test.com','+15550001111','customer',NULL,NULL,1,NULL,'$2y$04$yJTeBd7rzbbFBQ.IGJQdMOovZGe0qhkjjExaVMJVoNVK4FOul7xcO',NULL,'2026-11-28 03:40:27','2026-11-28 03:40:27'),
(24,'API Customer','apitest_xjlyyp@coffeehaven.com','1234567890','customer',NULL,NULL,1,NULL,'$2y$04$nlT6X/FT5YodguRnkQHQcuTHK1HvsDBVALSXq0.VKLu/KVszAT5ry',NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(25,'Login Tester','login_test_CvJRrj@coffeehaven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$lzNRhUwFB5XtiXkFGYt5gOII351Wfiz3n3XtBKoeLjE8OcyZAgoY2',NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(26,'User Alpha','alpha_PNZZ6n@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$99X3uA0IujYQfR4CdVbVQeMaKYkRuEfNxe4tGH.sAzN/avDifnpiu',NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(27,'User Beta','beta_1DrzZI@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$XN4QS1IViCMSc/tn3djINu8a4/wfqQc80at2hp62/qL06JQr9H.b2',NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(28,'Alice Tester','alice_6b0aa10bd5eab@test.com','+15550001111','customer',NULL,NULL,1,NULL,'$2y$04$dAq.txU/1U5lzjTBG4WTFunMC5X7D2SQIIr8C/I19BLYPYwGdU.DG',NULL,'2026-11-28 04:08:19','2026-11-28 04:08:19'),
(29,'API Customer','apitest_1qxtdy@coffeehaven.com','1234567890','customer',NULL,NULL,1,NULL,'$2y$04$WM.iJzomOjqCKBXWYFomYuqECd6BtnfIdtm9ENJceCbLsVQgj/zKe',NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12'),
(30,'Login Tester','login_test_qyFHQD@coffeehaven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$8WRLjPmqdS5a86C2IHyDBuYTQRwjnAQB/xNWTUoRTFSJvXRxqNPVW',NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12'),
(31,'User Alpha','alpha_xKb2ZM@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$CA4OqP/4nL2FTxALsLq.6eQmW/bK36PJcvMvVNgz4I2w.1BDLj1lu',NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12'),
(32,'User Beta','beta_siWhpt@haven.com',NULL,'customer',NULL,NULL,1,NULL,'$2y$04$yaGVXTbGg8RBJs7zxn1On.SYZyBN74vfAj0LdjeM5rxFeKbPxPQfC',NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12'),
(33,'Alice Tester','alice_6b0aac80e9604@test.com','+15550001111','customer',NULL,NULL,1,NULL,'$2y$04$kPe3VPieBiPT7ddciynC2udbPh7yTpCLjnt2H1x4ROEFtrKDU.EDu',NULL,'2026-11-28 04:57:12','2026-11-28 04:57:12');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-28 16:01:17
