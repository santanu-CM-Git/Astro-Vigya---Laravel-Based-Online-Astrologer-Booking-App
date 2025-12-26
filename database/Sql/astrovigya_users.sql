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
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `language` enum('en','hi') COLLATE utf8mb4_unicode_ci DEFAULT 'en' COMMENT 'en:english, hi:hindi',
  `role` enum('user','astrologer') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'astrologer, user',
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_via` enum('mobile','email','google','facebook','apple') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pob` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `merital_status` enum('Married','Single','Divorced','Widowed') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('0','1','2','3','4') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1' COMMENT '0:pending, 1:approved, 2:hold, 3:reject, 4:blocked',
  `comment` text COLLATE utf8mb4_unicode_ci,
  `firebase_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `open_app` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'first',
  `blocked_by_admin` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '0:nob-blocked, 1:blocked',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'en','astrologer','9123096629',NULL,NULL,'mobile',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'4',NULL,'fqPNkL5zSZuYRx9PVAhlQ6:APA91bG0tLgpVp-q1JrL5ChxCHNbsYZMUhoywctufAczaUObaNsVv4hnUJfxuSpR6FfCQjSxE6f82ESjhEFJuKRtoQpgP0OtAdX5DKfXMeAKlKb102Rp1Cw',NULL,NULL,'repeat','0',NULL,'2025-08-13 19:49:34','2025-08-14 16:48:53'),(2,'en','astrologer','7003473919','Subham.halder@gmail.com',NULL,'mobile',NULL,'Astro pandit','Astro pandit','Male','14-08-1996',NULL,NULL,'1755149917.jpg',NULL,'1',NULL,'fBMkS1mZ4k7uqVRpqbzw-m:APA91bGZMiA9zbAPLfRaxFkKkQArVDuT9nMz-9xLfI3jl7yMh1MgU-fvSemntdndAl8mD7HhxZSRTjcOE1dxe5FzIjqH5MuVrq3c1jkCovN9XYVFrplCvF0',NULL,NULL,'repeat','0',NULL,'2025-08-14 11:06:15','2025-11-05 14:08:34'),(3,'en','user','9123096629',NULL,NULL,'mobile',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'1',NULL,'eTNOK9wMR1ClhwfeM9vkOa:APA91bEMXhZS8UTUmoo2y424yudMddnWsG5929eWBPsuFB9kJJAxD9vTZ8aQf1irR2rvFTg5cZw5T1bbt6a2_LTWa3dD1u7IaKGXE0whqBMmAkljKs6eu0w',NULL,NULL,'second','0',NULL,'2025-08-14 16:49:26','2025-08-18 13:27:38'),(6,'en','user','7003473919','sourav.dutta@thecodersmind.com',NULL,'mobile',NULL,'Subham',NULL,'Male','18-08-1996',NULL,NULL,'1755608996.jpg','Single','1',NULL,'eiW2PtAcV0WTof6jFxzVPQ:APA91bEK9vZ3DMJkC9aSbpKU_6GX0a3z8na-PiJbxg6AzOhdw5jAH-iO2DtCrXvVxQq-W6pW_UofLTyuKE4GJSaJa1fnJ7dQHSAp_uAY4_IZlHrfyLjQFs8',NULL,NULL,'second','0',NULL,'2025-08-18 13:35:35','2025-11-05 14:30:00'),(7,'en','astrologer','9064904443',NULL,NULL,'mobile',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,'e2xoSNedT_yTCAz6FOM82h:APA91bFhnl24Nj54o2Y5n2CgcV1MAkjC0PgZqB7NJ1154ps6URDR158xoltLmkEFhqF-xXsZ7QHSx8ypY0LZjUyuiZvXykX2myIusDOeD4s_N08B7lOf7yI',NULL,NULL,'first','0',NULL,'2025-08-25 19:39:48','2025-08-25 19:39:48'),(8,'en','astrologer','7007631643',NULL,NULL,'mobile',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,'fNYxxKd4MEHkqtvkfuOvGj:APA91bGLqlF_JdfE1r8xElcOzRTqSMPvDkhmJaZQFNoxlr-gglFhxaiBpfHXTpxCx5vVnQc3cGEz2DRmfJhho4xQF5UfEankSFjftrmQA2e1HGEf_2aTQNk',NULL,NULL,'first','0',NULL,'2025-08-27 17:06:49','2025-08-27 17:06:49'),(9,'en','user','7007631643','arun241@gmail.com',NULL,'mobile',NULL,'abhi',NULL,'Male','03-09-2025',NULL,NULL,NULL,'Single','1',NULL,'eYMiC6t_F05drSIMMxP1n3:APA91bHKbiEBfNdCkNgH1wHSDZNOr0se0SSXL0yDySZKBQ2AEVKlSRv00wZ3NO6pI8vKSY6sWBeeIRA4cCCs1oXAszUtqOkdvWo-L_oAoS4HK6jHeBmM3o0',NULL,NULL,'first','0',NULL,'2025-09-03 13:59:47','2025-09-03 14:00:40'),(10,'en','astrologer','8604701023','ajitsinghspn@gmail.com',NULL,'mobile',NULL,'Ajit Singh','Ajit n','Male','10-08-1989',NULL,NULL,'1762878853.jpg',NULL,'0',NULL,'d-BrTbiKTbCvwEW8jI3oVh:APA91bGT0M72nnn1T7HRd2Oi_3pcAEAFuyU7nPbkWrgpUcuyLzsbCC6627214KiT1ncTv6zvlAY6kkjuj9V411HxcqmojTwOLa30-w46-TPxdpPZU8wKuDY',NULL,NULL,'repeat','0',NULL,'2025-11-11 21:58:20','2025-11-13 20:36:38'),(11,'en','astrologer','9696341717',NULL,NULL,'mobile',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,'fNYxxKd4MEHkqtvkfuOvGj:APA91bGLqlF_JdfE1r8xElcOzRTqSMPvDkhmJaZQFNoxlr-gglFhxaiBpfHXTpxCx5vVnQc3cGEz2DRmfJhho4xQF5UfEankSFjftrmQA2e1HGEf_2aTQNk',NULL,NULL,'first','0',NULL,'2025-11-13 20:23:54','2025-11-13 20:23:54'),(12,'en','user','8604701023','ajitsinghspn@gmail.com',NULL,'mobile',NULL,'Ajit Singh',NULL,'Male','10-08-1989',NULL,NULL,NULL,'Single','1',NULL,'fo2YeRp9RaSJK2P71DrPxV:APA91bEhYzumWMMeeTgMRUvEIWfsIhjO8DmPdYBvHS7HB9DfmZOZepfw1lWN-3NS9TnTZPnKyZ59TV_StJLaLkpNY8MpQ-xOCUtm9EiymvrADIhtyYBHcjQ',NULL,NULL,'first','0',NULL,'2025-11-13 20:31:35','2025-11-13 20:32:24'),(13,'en','user','9125873057','punitrathour73@gmail.com',NULL,'mobile',NULL,'Punit Rathour',NULL,'Male','05-04-1995',NULL,NULL,NULL,'Single','1',NULL,'fGaOrTQbRiyIOy5d4WlyW9:APA91bFwaBYaAU7YMM8Z-DF2SMLgna6ySRuoUrS1KEXPeU4pqXARcERQMC6l_lbmG5AJLkXekTC6x5h2Ljmdu5hWuPovi2m2gKZAAtGTdDBFOD3WHlGG7_8',NULL,NULL,'first','0',NULL,'2025-11-13 21:01:31','2025-11-13 21:03:32'),(14,'en','user','8707092062','anuja21lko@gmail.com',NULL,'mobile',NULL,'Prasoon Lata',NULL,'Female','01-01-1962',NULL,NULL,NULL,'Married','1',NULL,'fEJ5TDGiQnSyKvb0Shf4ji:APA91bHrMWdzIl_YoGNuK0dj5T3nBVfokmhWqFKWM8afYEtdVSUeyX5ciYQKLppo25MEQGed8EDT-AxSCLENiCl8eSTx9l1QTnciWD5z3CbnsHWNrYr2GTc',NULL,NULL,'first','0',NULL,'2025-11-15 18:43:15','2025-11-15 18:44:26'),(15,'en','astrologer','9993908768',NULL,NULL,'mobile',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,'cRoVeOWRRQOLGcw60ZRGeX:APA91bEV5pmJ7h06C7xyRW_K-2nIufl1UHFBnnKEzeH2DCKR_l-2tAaOtnqF7B2Z1W8NcxlcRSmfTVMMTlyZP3o6FLLWhw8p9XrRBMb1lIJWMyfq49Uyr7w',NULL,NULL,'repeat','0',NULL,'2025-11-19 21:41:18','2025-11-19 21:44:16'),(16,'en','astrologer','7581972662','bhuwangulati@ymail.com',NULL,'mobile',NULL,'Bhuuwan Gulatii','Bhuuwan','Male','18-08-1994',NULL,NULL,'1763616328.jpg',NULL,'0',NULL,'fd-5CSLCS5GaL_f0ZK_d_m:APA91bEcA0vD2s1guHapN8WX0JmlYQUbWqsT7VLct4RPQinh2rn5HDFnLii_i1T-IYU5H8smS4m3ERyJ2tpYMgc-gWdKItZNvrWZJP-dbuIRDqbn82GkmVw',NULL,NULL,'first','0',NULL,'2025-11-20 10:49:42','2025-11-20 10:55:28'),(17,'en','user','7581972662','bhuwangulati@ymail.com',NULL,'mobile',NULL,'Bhuuwan Gulatii',NULL,'Male','18-08-1994',NULL,NULL,NULL,'Married','1',NULL,'d6qucn_PQEyD4gXvcZH1GK:APA91bE0EEr6dPQH1gRD5DpD-tBtAqCWVdhqyuxf5gGvyyHwHTzUGZFnlWnCbPuHkZMeQeFbfaMCrf17QD4WmqZTi4YS5YF5uV2cwdBSw5MpDbUwdgUd2tI',NULL,NULL,'first','0',NULL,'2025-11-20 10:57:07','2025-11-20 10:58:55'),(18,'en','astrologer','8619798772','antimasoniantima88@gmail.com',NULL,'mobile',NULL,'Antima Soni','antima','Female','17-02-2007',NULL,NULL,'1766506885.jpg',NULL,'0',NULL,'c3W8FQlHTP2xL-TAQ4_WkE:APA91bEdJLYsfv65PTMZbK9YLOpuMK4fr097xNbZUQgk0Um-Ym1NFAgQu1emEvmfne_RfEIngcVhEIZDBEdqcstuZJYiJOVrFs6ZQ6gSJv9lKRABSme8Ftg',NULL,NULL,'first','0',NULL,'2025-12-23 21:49:42','2025-12-23 21:51:25');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:06:02
