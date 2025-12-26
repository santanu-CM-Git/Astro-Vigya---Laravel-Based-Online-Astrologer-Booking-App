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
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `wallet_id` bigint unsigned DEFAULT NULL,
  `transaction_type` enum('credit','debit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `gst` decimal(10,2) NOT NULL,
  `gst_percentage` int NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_for` enum('astrolgy','puja','store','course') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transactions_user_id_foreign` (`user_id`),
  KEY `transactions_wallet_id_foreign` (`wallet_id`),
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,6,1,'credit',1.00,0.18,18,'Recharge Successfully','astrolgy','2025-08-18 20:01:57','2025-08-18 20:01:57'),(2,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-18 20:46:15','2025-08-18 20:46:15'),(3,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-19 18:48:59','2025-08-19 18:48:59'),(4,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 11:50:21','2025-08-20 11:50:21'),(5,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:01:20','2025-08-20 12:01:20'),(6,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:06:54','2025-08-20 12:06:54'),(7,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:09:40','2025-08-20 12:09:40'),(8,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:18:41','2025-08-20 12:18:41'),(9,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:30:48','2025-08-20 12:30:48'),(10,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:30:48','2025-08-20 12:30:48'),(11,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:44:13','2025-08-20 12:44:13'),(12,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:50:06','2025-08-20 12:50:06'),(13,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 12:50:06','2025-08-20 12:50:06'),(14,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:00:34','2025-08-20 13:00:34'),(15,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:10:05','2025-08-20 13:10:05'),(16,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:27:41','2025-08-20 13:27:41'),(17,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:45:47','2025-08-20 13:45:47'),(18,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:45:47','2025-08-20 13:45:47'),(19,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:49:42','2025-08-20 13:49:42'),(20,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:49:42','2025-08-20 13:49:42'),(21,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:52:31','2025-08-20 13:52:31'),(22,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:52:31','2025-08-20 13:52:31'),(23,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:52:31','2025-08-20 13:52:31'),(24,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:52:31','2025-08-20 13:52:31'),(25,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:57:59','2025-08-20 13:57:59'),(26,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:57:59','2025-08-20 13:57:59'),(27,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 13:57:59','2025-08-20 13:57:59'),(28,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 14:09:01','2025-08-20 14:09:01'),(29,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 14:16:44','2025-08-20 14:16:44'),(30,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 16:36:00','2025-08-20 16:36:00'),(31,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 17:54:53','2025-08-20 17:54:53'),(32,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-20 17:57:47','2025-08-20 17:57:47'),(33,6,1,'debit',0.00,0.00,0,'Session Cost','astrolgy','2025-08-28 09:56:31','2025-08-28 09:56:31'),(34,9,2,'credit',101.00,18.18,18,'Recharge Successfully','astrolgy','2025-09-03 14:05:29','2025-09-03 14:05:29');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:09
