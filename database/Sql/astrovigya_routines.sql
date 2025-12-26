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
-- Temporary view structure for view `astroSpecializationView`
--

DROP TABLE IF EXISTS `astroSpecializationView`;
/*!50001 DROP VIEW IF EXISTS `astroSpecializationView`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `astroSpecializationView` AS SELECT 
 1 AS `user_id`,
 1 AS `role`,
 1 AS `full_name`,
 1 AS `display_name`,
 1 AS `astrologer_specialization_user_id`,
 1 AS `specialization_id`,
 1 AS `specializations_name`,
 1 AS `status`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `astrologerView`
--

DROP TABLE IF EXISTS `astrologerView`;
/*!50001 DROP VIEW IF EXISTS `astrologerView`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `astrologerView` AS SELECT 
 1 AS `user_id`,
 1 AS `language`,
 1 AS `role`,
 1 AS `mobile`,
 1 AS `email`,
 1 AS `password`,
 1 AS `full_name`,
 1 AS `display_name`,
 1 AS `gender`,
 1 AS `dob`,
 1 AS `profile_pic`,
 1 AS `status`,
 1 AS `firebase_token`,
 1 AS `device_id`,
 1 AS `token`,
 1 AS `open_app`,
 1 AS `blocked_by_admin`,
 1 AS `remember_token`,
 1 AS `astrologer_details_user_id`,
 1 AS `astrologer_id`,
 1 AS `year_of_experience`,
 1 AS `astro_language`,
 1 AS `specialization`,
 1 AS `short_bio`,
 1 AS `goverment_id`,
 1 AS `goverment_id_proof_pic`,
 1 AS `address_proof_id`,
 1 AS `address_proof_pic`,
 1 AS `facebook_link`,
 1 AS `instragram_link`,
 1 AS `linkedin_link`,
 1 AS `youtube_link`,
 1 AS `call_consultancy`,
 1 AS `chat_consultancy`,
 1 AS `session_for_free`,
 1 AS `plateform_fees`,
 1 AS `set_availability`,
 1 AS `show_status`,
 1 AS `rating`,
 1 AS `puja_rating`,
 1 AS `session_status`,
 1 AS `active_status`,
 1 AS `year_of_experience_name`,
 1 AS `govt_proof_name`,
 1 AS `address_proof_name`,
 1 AS `consultation`,
 1 AS `rate_price`*/;
SET character_set_client = @saved_cs_client;

--
-- Final view structure for view `astroSpecializationView`
--

/*!50001 DROP VIEW IF EXISTS `astroSpecializationView`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`astrovigyadbuser`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `astroSpecializationView` AS select `user`.`id` AS `user_id`,`user`.`role` AS `role`,`user`.`full_name` AS `full_name`,`user`.`display_name` AS `display_name`,`astrologerSpe`.`user_id` AS `astrologer_specialization_user_id`,`astrologerSpe`.`specialization_id` AS `specialization_id`,`spe`.`specializations_name` AS `specializations_name`,`spe`.`status` AS `status` from ((`astrologer_specializations` `astrologerSpe` left join `users` `user` on((`astrologerSpe`.`user_id` = `user`.`id`))) left join `specializations` `spe` on((`astrologerSpe`.`specialization_id` = `spe`.`id`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `astrologerView`
--

/*!50001 DROP VIEW IF EXISTS `astrologerView`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`astrovigyadbuser`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `astrologerView` AS select `user`.`id` AS `user_id`,`user`.`language` AS `language`,`user`.`role` AS `role`,`user`.`mobile` AS `mobile`,`user`.`email` AS `email`,`user`.`password` AS `password`,`user`.`full_name` AS `full_name`,`user`.`display_name` AS `display_name`,`user`.`gender` AS `gender`,`user`.`dob` AS `dob`,`user`.`profile_pic` AS `profile_pic`,`user`.`status` AS `status`,`user`.`firebase_token` AS `firebase_token`,`user`.`device_id` AS `device_id`,`user`.`token` AS `token`,`user`.`open_app` AS `open_app`,`user`.`blocked_by_admin` AS `blocked_by_admin`,`user`.`remember_token` AS `remember_token`,`astrologer`.`user_id` AS `astrologer_details_user_id`,`astrologer`.`astrologer_id` AS `astrologer_id`,`astrologer`.`year_of_experience` AS `year_of_experience`,`astrologer`.`language` AS `astro_language`,`astrologer`.`specialization` AS `specialization`,`astrologer`.`short_bio` AS `short_bio`,`astrologer`.`goverment_id` AS `goverment_id`,`astrologer`.`goverment_id_proof_pic` AS `goverment_id_proof_pic`,`astrologer`.`address_proof_id` AS `address_proof_id`,`astrologer`.`address_proof_pic` AS `address_proof_pic`,`astrologer`.`facebook_link` AS `facebook_link`,`astrologer`.`instragram_link` AS `instragram_link`,`astrologer`.`linkedin_link` AS `linkedin_link`,`astrologer`.`youtube_link` AS `youtube_link`,`astrologer`.`call_consultancy` AS `call_consultancy`,`astrologer`.`chat_consultancy` AS `chat_consultancy`,`astrologer`.`session_for_free` AS `session_for_free`,`astrologer`.`plateform_fees` AS `plateform_fees`,`astrologer`.`set_availability` AS `set_availability`,`astrologer`.`show_status` AS `show_status`,`astrologer`.`rating` AS `rating`,`astrologer`.`puja_rating` AS `puja_rating`,`astrologer`.`session_status` AS `session_status`,`astrologer`.`active_status` AS `active_status`,`yoe`.`expriences_years` AS `year_of_experience_name`,`gp`.`govt_proof_name` AS `govt_proof_name`,`ap`.`address_proof_name` AS `address_proof_name`,`astro_serv`.`consultation` AS `consultation`,`astro_serv`.`rate_price` AS `rate_price` from (((((`astrologer_details` `astrologer` left join `users` `user` on((`astrologer`.`user_id` = `user`.`id`))) left join `year_of_expriences` `yoe` on((`astrologer`.`year_of_experience` = `yoe`.`id`))) left join `goverment_proofs` `gp` on((`astrologer`.`goverment_id` = `gp`.`id`))) left join `address_proofs` `ap` on((`astrologer`.`address_proof_id` = `ap`.`id`))) left join `astrologer_services` `astro_serv` on(((`astrologer`.`user_id` = `astro_serv`.`user_id`) and (`astro_serv`.`remedies_service` = '0')))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 17:06:05
