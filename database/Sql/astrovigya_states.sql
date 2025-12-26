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
-- Table structure for table `states`
--

DROP TABLE IF EXISTS `states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `states` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `states`
--

LOCK TABLES `states` WRITE;
/*!40000 ALTER TABLE `states` DISABLE KEYS */;
INSERT INTO `states` VALUES (1,'Andhra Pradesh','1',NULL,NULL),(2,'Arunachal Pradesh','1',NULL,NULL),(3,'Assam','1',NULL,NULL),(4,'Bihar','1',NULL,NULL),(5,'Chhattisgarh','1',NULL,NULL),(6,'Goa','1',NULL,NULL),(7,'Gujarat','1',NULL,NULL),(8,'Haryana','1',NULL,NULL),(9,'Himachal Pradesh','1',NULL,NULL),(10,'Jharkhand','1',NULL,NULL),(11,'Karnataka','1',NULL,NULL),(12,'Kerala','1',NULL,NULL),(13,'Madhya Pradesh','1',NULL,NULL),(14,'Maharashtra','1',NULL,NULL),(15,'Manipur','1',NULL,NULL),(16,'Meghalaya','1',NULL,NULL),(17,'Mizoram','1',NULL,NULL),(18,'Nagaland','1',NULL,NULL),(19,'Odisha','1',NULL,NULL),(20,'Punjab','1',NULL,NULL),(21,'Rajasthan','1',NULL,NULL),(22,'Sikkim','1',NULL,NULL),(23,'Tamil Nadu','1',NULL,NULL),(24,'Telangana','1',NULL,NULL),(25,'Tripura','1',NULL,NULL),(26,'Uttarakhand','1',NULL,NULL),(27,'Uttar Pradesh','1',NULL,NULL),(28,'West Bengal','1',NULL,NULL),(29,'Andaman & Nicobar','1',NULL,NULL),(30,'Chandigarh','1',NULL,NULL),(31,'Dadra and Nagar Haveli and Daman & Diu','1',NULL,NULL),(32,'The Government of NCT of Delhi','1',NULL,NULL),(33,'Jammu & Kashmir','1',NULL,NULL),(34,'Ladakh','1',NULL,NULL),(35,'Lakshadweep','1',NULL,NULL),(36,'Puducherry','1',NULL,NULL);
/*!40000 ALTER TABLE `states` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:11
