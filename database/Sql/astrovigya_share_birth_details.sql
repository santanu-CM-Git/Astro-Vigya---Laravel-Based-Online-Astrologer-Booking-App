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
-- Table structure for table `share_birth_details`
--

DROP TABLE IF EXISTS `share_birth_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `share_birth_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `astrologer_id` bigint unsigned DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time_of_birth` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `place_of_birth` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `martial_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consult_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `share_birth_details_user_id_foreign` (`user_id`),
  KEY `share_birth_details_astrologer_id_foreign` (`astrologer_id`),
  CONSTRAINT `share_birth_details_astrologer_id_foreign` FOREIGN KEY (`astrologer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `share_birth_details_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_birth_details`
--

LOCK TABLES `share_birth_details` WRITE;
/*!40000 ALTER TABLE `share_birth_details` DISABLE KEYS */;
INSERT INTO `share_birth_details` VALUES (1,6,2,'Subham','Male','1996-08-18','18:55','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-18 18:55:45','2025-08-18 18:55:45'),(2,6,2,'Subham','Male','1996-08-18','18:56','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-18 18:56:49','2025-08-18 18:56:49'),(3,6,2,'Subham','Male','1996-08-18','18:59','Kolkata, West Bengal, India','Single',NULL,'hi','2025-08-18 19:00:27','2025-08-18 19:00:27'),(4,6,2,'Subham','Male','1996-08-18','20:07','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-18 20:08:00','2025-08-18 20:08:00'),(5,6,2,'Subham','Male','1996-08-18','20:07','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-18 20:08:47','2025-08-18 20:08:47'),(6,6,2,'Subham','Male','1996-08-18','20:07','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-18 20:13:22','2025-08-18 20:13:22'),(7,6,2,'Subham','Male','1996-08-18','20:45','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-18 20:46:09','2025-08-18 20:46:09'),(8,6,2,'Subham','Male','1996-08-18','21:43','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-18 21:43:11','2025-08-18 21:43:11'),(9,6,2,'Subham','Male','1996-08-18','18:48','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-19 18:48:51','2025-08-19 18:48:51'),(10,6,2,'Subham','Male','1996-08-18','22:28','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-19 22:28:19','2025-08-19 22:28:19'),(11,6,2,'Subham','Male','1996-08-18','11:49','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 11:50:09','2025-08-20 11:50:09'),(12,6,2,'Subham','Male','1996-08-18','11:56','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 11:56:33','2025-08-20 11:56:33'),(13,6,2,'Subham','Male','1996-08-18','11:58','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 11:58:54','2025-08-20 11:58:54'),(14,6,2,'Subham','Male','1996-08-18','12:06','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 12:06:47','2025-08-20 12:06:47'),(15,6,2,'Subham','Male','1996-08-18','12:09','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 12:09:21','2025-08-20 12:09:21'),(16,6,2,'Subham','Male','1996-08-18','12:18','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 12:18:34','2025-08-20 12:18:34'),(17,6,2,'Subham','Male','1996-08-18','12:30','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 12:30:42','2025-08-20 12:30:42'),(18,6,2,'Subham','Male','1996-08-18','12:43','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 12:44:07','2025-08-20 12:44:07'),(19,6,2,'Subham','Male','1996-08-18','12:49','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 12:49:53','2025-08-20 12:49:53'),(20,6,2,'Subham','Male','1996-08-18','13:00','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:00:22','2025-08-20 13:00:22'),(21,6,2,'Subham','Male','1996-08-18','13:25','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:26:13','2025-08-20 13:26:13'),(22,6,2,'Subham','Male','1996-08-18','13:25','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:26:56','2025-08-20 13:26:56'),(23,6,2,'Subham','Male','1996-08-18','13:25','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:27:34','2025-08-20 13:27:34'),(24,6,2,'Subham','Male','1996-08-18','13:44','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:45:32','2025-08-20 13:45:32'),(25,6,2,'Subham','Male','1996-08-18','13:47','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:47:48','2025-08-20 13:47:48'),(26,6,2,'Subham','Male','1996-08-18','13:47','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:48:38','2025-08-20 13:48:38'),(27,6,2,'Subham','Male','1996-08-18','13:52','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:52:22','2025-08-20 13:52:22'),(28,6,2,'Subham','Male','1996-08-18','13:56','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 13:57:48','2025-08-20 13:57:48'),(29,6,2,'Subham','Male','1996-08-18','14:04','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 14:05:07','2025-08-20 14:05:07'),(30,6,2,'Subham','Male','1996-08-18','14:04','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 14:05:48','2025-08-20 14:05:48'),(31,6,2,'Subham','Male','1996-08-18','14:14','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 14:15:14','2025-08-20 14:15:14'),(32,6,2,'Subham','Male','1996-08-18','14:14','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 14:15:45','2025-08-20 14:15:45'),(33,6,2,'Subham','Male','1996-08-18','16:35','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 16:35:35','2025-08-20 16:35:35'),(34,6,2,'Subham','Male','1996-08-18','17:53','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 17:53:21','2025-08-20 17:53:21'),(35,6,2,'Subham','Male','1996-08-18','17:53','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 17:53:50','2025-08-20 17:53:50'),(36,6,2,'Subham','Male','1996-08-18','17:57','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 17:57:24','2025-08-20 17:57:24'),(37,6,2,'Subham','Male','1996-08-18','23:06','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 23:06:52','2025-08-20 23:06:52'),(38,6,2,'Subham','Male','1996-08-18','23:08','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 23:08:20','2025-08-20 23:08:20'),(39,6,2,'Subham','Male','1996-08-18','23:08','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 23:09:35','2025-08-20 23:09:35'),(40,6,2,'Subham','Male','1996-08-18','23:10','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 23:11:01','2025-08-20 23:11:01'),(41,6,2,'Subham','Male','1996-08-18','23:10','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-20 23:11:32','2025-08-20 23:11:32'),(42,6,2,'Subham','Male','1996-08-18','09:48','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-28 09:49:07','2025-08-28 09:49:07'),(43,6,2,'Subham','Male','1996-08-18','09:55','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-28 09:55:39','2025-08-28 09:55:39'),(44,6,2,'Subham','Male','1996-08-18','19:28','Kolkata, West Bengal, India','Single',NULL,NULL,'2025-08-31 19:28:34','2025-08-31 19:28:34'),(45,9,2,'abhi','Male','2025-09-03','14:02','Bhopal, Madhya Pradesh, India','Single','Business','Career','2025-09-03 14:03:04','2025-09-03 14:03:04'),(46,9,2,'abhi','Male','2025-09-03','14:05','Bhopal, Madhya Pradesh, India','Single','Employment','jjj','2025-09-03 14:21:01','2025-09-03 14:21:01'),(47,17,2,'Bhuuwan Gulatii','Male','1994-08-18','16:30','New Delhi, Delhi, India','Married','Employment','How would be 2026 for me. Is it a good time to start a new Business? I\'m doing a job should I continue in that.','2025-11-20 11:03:10','2025-11-20 11:03:10');
/*!40000 ALTER TABLE `share_birth_details` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:32
