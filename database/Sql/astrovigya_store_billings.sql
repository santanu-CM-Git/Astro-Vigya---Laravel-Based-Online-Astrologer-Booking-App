-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: 15.207.106.127    Database: astrovigya
-- ------------------------------------------------------
-- Server version	8.0.44-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `store_billings`
--

DROP TABLE IF EXISTS `store_billings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `store_billings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_id` bigint unsigned NOT NULL COMMENT 'Group ID for logical grouping',
  `user_id` bigint unsigned NOT NULL,
  `subtotal` double NOT NULL DEFAULT '0',
  `coupon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Applied coupon code',
  `coupon_discount` double NOT NULL DEFAULT '0',
  `gst_amount` double NOT NULL DEFAULT '0',
  `shipping_address_id` bigint unsigned NOT NULL,
  `shipping_order_id` text COLLATE utf8mb4_unicode_ci,
  `shipping_chanel_id` text COLLATE utf8mb4_unicode_ci,
  `shipping_id` text COLLATE utf8mb4_unicode_ci,
  `shipping_cost` double NOT NULL DEFAULT '0',
  `payment_method` enum('cod','wallet','neft','rtgs','lazypay','whatsapp','emi','upi','cc','dc','nb','online') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Payment methods: COD, EMI, UPI, wallet, neft, rtgs, lazypay, whatsapp, Credit/Debit Card, Net Banking, online',
  `total_amount` double NOT NULL DEFAULT '0',
  `payment_gateway` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Payment gateway used',
  `payment_gateway_order_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('pending','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid',
  `shipping_track_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tracking link for shipping',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_billings_user_id_foreign` (`user_id`),
  KEY `store_billings_shipping_address_id_foreign` (`shipping_address_id`),
  CONSTRAINT `store_billings_shipping_address_id_foreign` FOREIGN KEY (`shipping_address_id`) REFERENCES `store_addresses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_billings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_billings`
--

LOCK TABLES `store_billings` WRITE;
/*!40000 ALTER TABLE `store_billings` DISABLE KEYS */;
/*!40000 ALTER TABLE `store_billings` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:42
