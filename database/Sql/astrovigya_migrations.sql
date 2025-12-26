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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_07_10_084010_create_goverment_proofs_table',1),(5,'2024_07_10_085045_create_address_proofs_table',1),(6,'2024_07_10_095953_create_year_of_expriences_table',1),(7,'2024_07_10_100541_create_specializations_table',1),(8,'2024_07_10_101537_create_astrologer_specializations_table',1),(9,'2024_07_10_102325_create_astrologer_certifications_table',1),(10,'2024_07_10_103342_create_languages_table',1),(11,'2024_07_10_103605_create_astrologer_languages_table',1),(12,'2024_07_10_132558_create_astrologer_bank_details_table',1),(13,'2024_07_10_140314_create_personal_access_tokens_table',1),(14,'2024_07_11_090117_create_admins_table',1),(15,'2024_07_19_055315_full_astrologer_details',1),(16,'2024_07_23_130823_create_astrologer_services_table',1),(17,'2024_07_24_055411_create_customer_feedback_table',1),(18,'2024_07_25_062108_create_share_birth_details_table',1),(19,'2024_08_12_113927_create_session_astrologers_table',1),(20,'2024_08_20_160245_create_astrologer_plateform_fees_table',1),(21,'2024_08_20_192225_create_withdrawals_table',1),(22,'2024_08_24_055402_create_customer_feedback_forms_table',1),(23,'2024_09_04_074741_create_sessions_table',1),(24,'2024_09_17_073510_create_settings_table',1),(25,'2024_10_18_171200_create_user_free_minutes_table',1),(26,'2024_10_21_115141_create_wallets_table',1),(27,'2024_10_21_115142_create_recharge_packages_table',1),(28,'2024_10_21_121648_create_transactions_table',1),(29,'2024_10_23_165857_create_astrologer_feedback_forms_table',1),(30,'2024_11_06_182349_create_pujas_table',1),(31,'2024_11_08_154903_create_puja_dates_table',1),(32,'2024_11_14_162740_create_puja_availabilities_table',1),(33,'2024_11_15_191008_create_puja_bookings_table',1),(34,'2024_12_04_113153_create_store_categories_table',1),(35,'2024_12_04_113501_create_store_variation_types_table',1),(36,'2024_12_04_113824_create_store_variation_attributes_table',1),(37,'2024_12_04_114612_store_category_variation',1),(38,'2024_12_04_115151_create_store_products_table',1),(39,'2024_12_04_115512_create_store_product_variations_table',1),(40,'2024_12_09_125827_create_carts_table',1),(41,'2024_12_11_183621_create_store_addresses_table',1),(42,'2024_12_11_194628_create_states_table',1),(43,'2024_12_12_125149_create_store_wishlists_table',1),(44,'2024_12_17_113038_create_store_orders_table',1),(45,'2024_12_17_115032_create_store_billings_table',1),(46,'2024_12_17_132521_store_order_billing',1),(47,'2024_12_18_153710_create_store_product_reviews_table',1),(48,'2025_01_16_160656_create_courses_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:29
