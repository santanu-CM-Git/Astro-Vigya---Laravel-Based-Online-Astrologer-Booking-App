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
-- Table structure for table `puja_bookings`
--

DROP TABLE IF EXISTS `puja_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `puja_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `astrologer_id` bigint unsigned NOT NULL,
  `puja_id` bigint unsigned NOT NULL,
  `puja_date_id` bigint unsigned NOT NULL,
  `puja_available_id` bigint unsigned NOT NULL,
  `transaction_id` bigint unsigned NOT NULL,
  `event_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meetLink` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `puja_bookings_user_id_foreign` (`user_id`),
  KEY `puja_bookings_astrologer_id_foreign` (`astrologer_id`),
  KEY `puja_bookings_puja_id_foreign` (`puja_id`),
  KEY `puja_bookings_puja_date_id_foreign` (`puja_date_id`),
  KEY `puja_bookings_puja_available_id_foreign` (`puja_available_id`),
  KEY `puja_bookings_transaction_id_foreign` (`transaction_id`),
  CONSTRAINT `puja_bookings_astrologer_id_foreign` FOREIGN KEY (`astrologer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `puja_bookings_puja_available_id_foreign` FOREIGN KEY (`puja_available_id`) REFERENCES `puja_availabilities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `puja_bookings_puja_date_id_foreign` FOREIGN KEY (`puja_date_id`) REFERENCES `puja_dates` (`id`) ON DELETE CASCADE,
  CONSTRAINT `puja_bookings_puja_id_foreign` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `puja_bookings_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `puja_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `puja_bookings`
--

LOCK TABLES `puja_bookings` WRITE;
/*!40000 ALTER TABLE `puja_bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `puja_bookings` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:48
