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
-- Table structure for table `pujas`
--

DROP TABLE IF EXISTS `pujas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pujas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `min_amount` double NOT NULL DEFAULT '0',
  `about` text COLLATE utf8mb4_unicode_ci,
  `benefits` text COLLATE utf8mb4_unicode_ci,
  `images` text COLLATE utf8mb4_unicode_ci,
  `status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pujas`
--

LOCK TABLES `pujas` WRITE;
/*!40000 ALTER TABLE `pujas` DISABLE KEYS */;
INSERT INTO `pujas` VALUES (1,'Saraswati Puja Wishes & Greetings','On this auspicious occasion of <strong data-start=\"287\" data-end=\"305\">Saraswati Puja</strong>, may Goddess Saraswati, the Goddess of Wisdom and Learning, bless you with knowledge, wisdom, and success. ✨?<br data-start=\"416\" data-end=\"419\">\r\nLet’s pray for enlightenment and creativity to fill our lives with positivity and peace.',700,'<h3 data-start=\"648\" data-end=\"688\">? Short Caption for Social Media:</h3>\r\n<p data-start=\"689\" data-end=\"863\">\"May the divine grace of Maa Saraswati be with you always!<br data-start=\"747\" data-end=\"750\">\r\nWishing you a joyful and enlightening <strong data-start=\"788\" data-end=\"806\">Saraswati Puja</strong>! ??<br data-start=\"812\" data-end=\"815\">\r\n#SaraswatiPuja #VasantPanchami #GoddessOfWisdom\"</p>','<div><h3 data-start=\"870\" data-end=\"910\">✨ Detailed Content / Significance:</h3>\r\n<p data-start=\"911\" data-end=\"1312\"><strong data-start=\"911\" data-end=\"929\">Saraswati Puja</strong>, also celebrated as <strong data-start=\"950\" data-end=\"969\">Vasant Panchami</strong>, marks the arrival of spring and honors <strong data-start=\"1010\" data-end=\"1027\">Maa Saraswati</strong>,\r\n the Goddess of Knowledge, Music, Arts, and Learning. Devotees, \r\nespecially students, offer prayers seeking wisdom and clarity. On this \r\nday, people wear yellow, symbolizing energy and prosperity, and place \r\nbooks and musical instruments at the feet of the goddess to seek her \r\nblessings.</p>\r\n<p data-start=\"1314\" data-end=\"1419\">Let us embrace knowledge and positivity on this sacred day and spread the light of learning to the world!</p></div>','1755152333_e43bedf5940e6a869ba27edb4088960a_original.jpg','1','2025-08-14 11:48:53','2025-08-14 11:48:53',NULL),(2,'Dol Purnima – The Festival of Colors and Devotion','<b>Dol Purnima</b>, also known as Holi Purnima, is a significant \r\nfestival celebrated with great joy and devotion, especially in Bengal, \r\nOdisha, and Assam. It marks the full moon day of the Hindu month of \r\nPhalguna and holds spiritual and cultural importance.',1000,'<b>Dol Purnima</b> is deeply associated with Lord Krishna, particularly \r\nhis divine play of colors with Radha and the Gopis. It is also \r\nconsidered the birth anniversary of Chaitanya Mahaprabhu, the great \r\nsaint and proponent of Bhakti movement, making the day even more sacred \r\nfor Vaishnavas.','<li data-start=\"723\" data-end=\"881\"><strong data-start=\"725\" data-end=\"762\">Swinging Lord Krishna (Dol Utsav)</strong> – Idols of Radha-Krishna are placed on a beautifully decorated swing and devotees offer colors, flowers, and sweets.</li>\r\n<li data-start=\"882\" data-end=\"1002\"><strong data-start=\"884\" data-end=\"911\">Processions and Kirtans</strong> – Devotees sing bhajans and perform kirtans, spreading the message of love and devotion.</li>\r\n<li data-start=\"1003\" data-end=\"1115\"><strong data-start=\"1005\" data-end=\"1028\">Playing with Colors</strong> – Just like Holi, people apply Abir (colored powder) to each other as a mark of joy.</li>\r\n<li data-start=\"1116\" data-end=\"1248\"><strong data-start=\"1118\" data-end=\"1148\">Special Puja and Offerings</strong> – Temples conduct special pujas, and devotees offer bhog, including sweets like malpua and kheer.</li>','1755152455_images.jpg','1','2025-08-14 11:50:55','2025-08-14 11:50:55',NULL);
/*!40000 ALTER TABLE `pujas` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:05:55
