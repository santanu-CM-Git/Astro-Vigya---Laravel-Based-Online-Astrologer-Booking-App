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
-- Table structure for table `astrologer_details`
--

DROP TABLE IF EXISTS `astrologer_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `astrologer_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `astrologer_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specialization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `language` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year_of_experience` bigint unsigned DEFAULT NULL,
  `short_bio` text COLLATE utf8mb4_unicode_ci,
  `goverment_id` bigint unsigned DEFAULT NULL,
  `goverment_id_proof_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_proof_id` bigint unsigned DEFAULT NULL,
  `address_proof_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instragram_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `call_consultancy` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1' COMMENT '0:inactive, 1:active,',
  `chat_consultancy` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1' COMMENT '0:inactive, 1:active,',
  `session_for_free` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1' COMMENT '0:reject, 1:accept (15 minutes for new user)',
  `plateform_fees` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1' COMMENT '0:reject, 1:accept (50% will be deducted as platform fees)',
  `set_availability` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '0: Not available , 1:available (For online puja',
  `show_status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '0: inactive show , 1:available show (Show user page)',
  `rating` double NOT NULL DEFAULT '0',
  `puja_rating` double NOT NULL DEFAULT '0',
  `active_status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '0:offline , 1:online',
  `active_time` datetime DEFAULT NULL,
  `session_status` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '0:available , 1:ongoing',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `astrologer_details_user_id_foreign` (`user_id`),
  KEY `astrologer_details_year_of_experience_foreign` (`year_of_experience`),
  KEY `astrologer_details_goverment_id_foreign` (`goverment_id`),
  KEY `astrologer_details_address_proof_id_foreign` (`address_proof_id`),
  CONSTRAINT `astrologer_details_address_proof_id_foreign` FOREIGN KEY (`address_proof_id`) REFERENCES `address_proofs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `astrologer_details_goverment_id_foreign` FOREIGN KEY (`goverment_id`) REFERENCES `goverment_proofs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `astrologer_details_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `astrologer_details_year_of_experience_foreign` FOREIGN KEY (`year_of_experience`) REFERENCES `year_of_expriences` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `astrologer_details`
--

LOCK TABLES `astrologer_details` WRITE;
/*!40000 ALTER TABLE `astrologer_details` DISABLE KEYS */;
INSERT INTO `astrologer_details` VALUES (4,2,'ASTRO-0001','[\"Financial Astrology\",\"Business Astrology\"]','[\"Hindi\",\"English\"]',1,'Great',1,'2025-08-18-12-53-288858',2,'2025-08-18-12-53-283318',NULL,NULL,NULL,NULL,'1','1','1','1','0','1',0,0,'1','2025-08-18 12:58:38','0','2025-08-18 12:53:10','2025-08-28 09:56:31'),(5,10,'ASTRO-0005','[\"Financial Astrology\"]','[\"Hindi\"]',1,'I am an  astrologer since 5 years',1,'2025-11-13-20-48-258512',1,'2025-11-13-20-48-257523','lovey officel','loveysingh',NULL,'hamarabharat4347','1','1','1','1','0','0',0,0,'0',NULL,'0','2025-11-13 20:39:19','2025-11-13 20:48:25');
/*!40000 ALTER TABLE `astrologer_details` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:13
