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
-- Table structure for table `astrologer_plateform_fees`
--

DROP TABLE IF EXISTS `astrologer_plateform_fees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `astrologer_plateform_fees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `plateform_fees` int NOT NULL DEFAULT '50',
  `fees_value` double NOT NULL DEFAULT '0.5',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `astrologer_plateform_fees_user_id_foreign` (`user_id`),
  CONSTRAINT `astrologer_plateform_fees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `astrologer_plateform_fees`
--

LOCK TABLES `astrologer_plateform_fees` WRITE;
/*!40000 ALTER TABLE `astrologer_plateform_fees` DISABLE KEYS */;
INSERT INTO `astrologer_plateform_fees` VALUES (1,1,50,0.5,'2025-08-13 19:49:34','2025-08-13 19:49:34'),(2,2,50,0.5,'2025-08-14 11:06:15','2025-08-14 11:06:15'),(3,7,50,0.5,'2025-08-25 19:39:48','2025-08-25 19:39:48'),(4,8,50,0.5,'2025-08-27 17:06:49','2025-08-27 17:06:49'),(5,10,50,0.5,'2025-11-11 21:58:20','2025-11-11 21:58:20'),(6,11,50,0.5,'2025-11-13 20:23:54','2025-11-13 20:23:54'),(7,15,50,0.5,'2025-11-19 21:41:18','2025-11-19 21:41:18'),(8,16,50,0.5,'2025-11-20 10:49:42','2025-11-20 10:49:42'),(9,18,50,0.5,'2025-12-23 21:49:43','2025-12-23 21:49:43');
/*!40000 ALTER TABLE `astrologer_plateform_fees` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:20
