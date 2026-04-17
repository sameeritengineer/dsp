-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: aichatboat
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `patient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `appointment_date` datetime NOT NULL,
  `appointment_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointments_client_id_appointment_date_index` (`client_id`,`appointment_date`),
  CONSTRAINT `appointments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointments`
--

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
INSERT INTO `appointments` VALUES (1,4,'Amit Sharma','9876543211','2026-04-16 10:00:58','10:0','confirmed','Initial consultation for chest pain evaluation.','amit@example.com','2026-04-15 16:21:58','2026-04-15 16:21:58'),(2,4,'Priya Patel','9876543212','2026-04-17 10:00:58','10:15','pending','Initial consultation for chest pain evaluation.','priya@example.com','2026-04-15 16:21:58','2026-04-15 16:21:58'),(3,4,'Vikram Singh','9876543213','2026-04-18 10:00:58','10:30','pending','Initial consultation for chest pain evaluation.','vikram@example.com','2026-04-15 16:21:58','2026-04-15 16:21:58'),(4,4,'Neha Gupta','9876543214','2026-04-19 10:00:58','10:45','pending','Initial consultation for chest pain evaluation.','neha@example.com','2026-04-15 16:21:58','2026-04-15 16:21:58'),(5,4,'sameer','dscsdcsdc','2026-04-17 00:00:00','12:30','pending','csdcsdc','sameer.ece564@gmail.com','2026-04-16 12:28:09','2026-04-16 12:28:09'),(6,4,'sameer ahmad','08284904441','2026-04-17 00:00:00','14:30','pending','sdfsdfsdf','sameer.ece564@gmail.com','2026-04-16 12:36:47','2026-04-16 12:36:47');
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_settings`
--

DROP TABLE IF EXISTS `client_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clinic_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle` text COLLATE utf8mb4_unicode_ci,
  `cta_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consult_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consult_text` text COLLATE utf8mb4_unicode_ci,
  `consult_image_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consult_image_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `choose_us_items` json DEFAULT NULL,
  `choose_us_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `choose_us_description` text COLLATE utf8mb4_unicode_ci,
  `logo_header` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_footer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_color` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_color` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_color` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_settings_client_id_foreign` (`client_id`),
  CONSTRAINT `client_settings_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_settings`
--

LOCK TABLES `client_settings` WRITE;
/*!40000 ALTER TABLE `client_settings` DISABLE KEYS */;
INSERT INTO `client_settings` VALUES (1,1,'Platform Administration',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'#111827','#374151','#111827','basic','2026-04-15 16:21:58','2026-04-15 16:21:58'),(2,2,'Your Body, Your Goals, Our Commitment','+1234567890','+1-800-FITNESS',NULL,'123 Fitness Street, New York, NY 10001','Transform Your Body Today','Join thousands of members achieving their fitness goals with our expert trainers and state-of-the-art equipment.','Start Your Free Trial',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'#ff6b35','#f7931e','#ff6b35','website3','2026-04-15 16:21:58','2026-04-16 13:57:59'),(3,3,'Where Beauty Meets Wellness','+0987654321','+1-800-BEAUTY',NULL,'456 Beauty Avenue, Los Angeles, CA 90001','Discover Your Best Self','Experience premium beauty and wellness services in our luxurious salon.','Book Your Appointment',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'#E94B84','#D946A6','#E94B84',NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(4,4,'Your Heart Health is Our Priority',NULL,'91-9876543210',NULL,'123 Medical Avenue, New Delhi, Delhi 110001','Compassionate Cardiac Care','Experienced cardiologist offering comprehensive heart care for all ages.','Book Appointment','Consult Format','Primary and Follow-up things','client_settings/4/EBTV55lPFYdoviXAb5sRptAv0pjHUur9OGGgsmxb.jpg','client_settings/4/v06m8VchYqQdjv6eibKPwjgvVb2OgN3H5ezt4ySH.jpg','[{\"image\": \"client_settings/4/choose_us/XpHaqOmaT1StzTBhN99heYxijuH9IYwJMOPvA93b.jpg\", \"title\": \"Qualified Doctors dsad\", \"description\": \"Experienced specialists deliver accurate diagnosis and focused treatment planning.\"}, {\"image\": \"client_settings/4/choose_us/Uz7XNoSo492qRAKHQGz3UrkeCs4aQ7OoKKLWKVMg.jpg\", \"title\": \"Work Improvements\", \"description\": \"Continuous protocol upgrades help improve comfort, speed, and patient outcomes.\"}, {\"image\": \"client_settings/4/choose_us/bMuMLctKqCkCEenArnOW3mFtLL8LmvWVCNCdPqFj.jpg\", \"title\": \"Restoring Confidence\", \"description\": \"Clear guidance and respectful support build confidence from first visit to recovery.\"}]','Reason Why Choose Us','We combine specialist care, modern systems, and clear patient communication for reliable and confident treatment decisions.','client_settings/4/j4wlsDuYociPNgsTDga7hOWMjgcQDhBTLY2C3V3v.webp','client_settings/4/28i5ywPXTn0YxPB8kSTT2StTXSaosvN4OLtBUuYz.webp','#1d291a','#164309','#37957d','website4','2026-04-15 16:21:58','2026-04-16 13:47:33');
/*!40000 ALTER TABLE `client_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `business_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `niche` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `domain` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `api_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `parent_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_api_key_unique` (`api_key`),
  UNIQUE KEY `clients_email_unique` (`email`),
  KEY `clients_parent_id_foreign` (`parent_id`),
  CONSTRAINT `clients_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Platform Admin','AICHATBOAT Admin','coaching',NULL,'platform_admin_api','admin@aichatboat.test','$2y$12$c503uARe9Rqdrq0H/HvGgeMKSnVkungd0PsdVZh/wnFQQT5vyfxoG',NULL,NULL,1,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(2,'Fitness Pro Gym','Fitness Pro','gym','fitnesspro.com','api_key_fitness_pro','gym@fitnesspro.com','$2y$12$cRjOel7xCVRNfx1eN15HFuBL5Ic2MGCUceOzqRbDqmYKLf2jHMUw2',NULL,NULL,0,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(3,'Beauty Salon Spa','Elegance Salon & Spa','salon','beautysalon.com','api_key_beauty_salon','salon@beautysalon.com','$2y$12$gDvjPp4mFmQC48jySueeDeqz5Lnc5eLFC8.OlEM3YNjVO2iDa0kMi',NULL,NULL,0,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(4,'Dr. Rajesh Kumar','Kumar Cardiac Clinic','doctor','kumar-cardiac','doctor_3b908835c0b19db386ae0cb0e39dd891','doctor@kumarclinic.com','$2y$12$CaUwScAydl6cXSDCQZ.pr.i0ZPyBSi4IHNvGRWhtqA483KjTv9xne',NULL,NULL,0,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clinic_timings`
--

DROP TABLE IF EXISTS `clinic_timings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinic_timings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') COLLATE utf8mb4_unicode_ci NOT NULL,
  `open_time` time NOT NULL,
  `close_time` time NOT NULL,
  `is_open` tinyint(1) NOT NULL DEFAULT '1',
  `break_time` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clinic_timings_client_id_day_unique` (`client_id`,`day`),
  CONSTRAINT `clinic_timings_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clinic_timings`
--

LOCK TABLES `clinic_timings` WRITE;
/*!40000 ALTER TABLE `clinic_timings` DISABLE KEYS */;
INSERT INTO `clinic_timings` VALUES (1,4,'Monday','09:00:00','18:00:00',1,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(2,4,'Tuesday','09:00:00','18:00:00',1,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(3,4,'Wednesday','09:00:00','18:00:00',1,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(4,4,'Thursday','09:00:00','18:00:00',1,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(5,4,'Friday','09:00:00','18:00:00',1,NULL,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(6,4,'Saturday','09:00:00','18:00:00',0,NULL,'2026-04-15 16:21:58','2026-04-16 05:29:18'),(7,4,'Sunday','10:00:00','14:00:00',0,NULL,'2026-04-15 16:21:58','2026-04-16 05:29:06');
/*!40000 ALTER TABLE `clinic_timings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_profiles`
--

DROP TABLE IF EXISTS `doctor_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctor_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `doctor_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialization` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `experience` int NOT NULL,
  `qualification` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `clinic_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctor_profiles_client_id_unique` (`client_id`),
  CONSTRAINT `doctor_profiles_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_profiles`
--

LOCK TABLES `doctor_profiles` WRITE;
/*!40000 ALTER TABLE `doctor_profiles` DISABLE KEYS */;
INSERT INTO `doctor_profiles` VALUES (1,4,'Dr. Rajesh Kumar','Cardiologist',15,'MD, DM (Cardiology)','Highly experienced cardiologist with 15+ years of practice in treating cardiac patients.','Kumar Cardiac Clinic','doctor-profiles/VkZwLWnG2KzeXmFXV8yEqxGrSrkW8Oq2eY9yS3qW.webp','Dr. Rajesh Kumar is a renowned cardiologist with expertise in interventional cardiology and heart failure management. He has successfully treated over 5000 cardiac patients and has published numerous research papers in international journals.','2026-04-15 16:21:58','2026-04-16 04:13:07');
/*!40000 ALTER TABLE `doctor_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_services`
--

DROP TABLE IF EXISTS `doctor_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctor_services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` int DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctor_services_client_id_is_active_index` (`client_id`,`is_active`),
  CONSTRAINT `doctor_services_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_services`
--

LOCK TABLES `doctor_services` WRITE;
/*!40000 ALTER TABLE `doctor_services` DISABLE KEYS */;
INSERT INTO `doctor_services` VALUES (1,4,'General Cardiac Consultation','Comprehensive cardiac evaluation and consultation with detailed risk assessment.','heart',1000,30,1,1,'2026-04-15 16:21:58','2026-04-15 17:38:10'),(2,4,'Stress Test','Electrocardiogram stress test to assess heart function.',NULL,300000,45,1,2,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(3,4,'Echo Cardiography','Ultrasound imaging of the heart to check structure and function.',NULL,250000,30,1,3,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(4,4,'Angiography','Advanced imaging to visualize blood vessels and coronary arteries.',NULL,500000,60,1,4,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(5,4,'Holter Monitoring','24-hour heart rhythm monitoring for detecting arrhythmias.',NULL,150000,15,1,5,'2026-04-15 16:21:58','2026-04-15 16:21:58'),(6,4,'Texct service','New text service',NULL,40000,30,1,6,'2026-04-16 04:31:55','2026-04-16 04:35:53');
/*!40000 ALTER TABLE `doctor_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_template_settings`
--

DROP TABLE IF EXISTS `doctor_template_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctor_template_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `about_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `services_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `services_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `testimonials_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `testimonials_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timings_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appointment_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appointment_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appointment_description` text COLLATE utf8mb4_unicode_ci,
  `appointment_point_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appointment_point_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appointment_point_3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appointment_submit_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctor_template_settings_client_id_foreign` (`client_id`),
  CONSTRAINT `doctor_template_settings_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_template_settings`
--

LOCK TABLES `doctor_template_settings` WRITE;
/*!40000 ALTER TABLE `doctor_template_settings` DISABLE KEYS */;
INSERT INTO `doctor_template_settings` VALUES (1,4,'About the Specialist','Clinical Profile','Treatment Menu','Services and Procedures','Team Members','Patient Voices','Testimonials','Clinic Timings','Gallery','Clinic Visual Tour','FAQ','Common Questions','Contact and Location','Visit the Clinic',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-04-16 12:14:46','2026-04-16 12:15:00');
/*!40000 ALTER TABLE `doctor_template_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_client_id_foreign` (`client_id`),
  CONSTRAINT `faqs_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,2,'What are your gym hours?','We are open from 6 AM to 10 PM Monday to Friday, and 8 AM to 8 PM on weekends.','2026-04-15 16:21:58','2026-04-15 16:21:58'),(2,2,'Do you offer personal training?','Yes, we have certified personal trainers available. Contact us to schedule a session.','2026-04-15 16:21:58','2026-04-15 16:21:58'),(3,2,'What is the membership fee?','Our basic membership starts at $29.99 per month. Premium plans are available.','2026-04-15 16:21:58','2026-04-15 16:21:58'),(4,3,'What services do you offer?','We offer haircuts, styling, facials, massages, and nail services.','2026-04-15 16:21:58','2026-04-15 16:21:58'),(5,3,'Do you require appointments?','Appointments are recommended for most services. Walk-ins are welcome for quick services.','2026-04-15 16:21:58','2026-04-15 16:21:58'),(6,4,'What are the common symptoms of heart disease?','Common symptoms include chest pain, shortness of breath, fatigue, dizziness, and irregular heartbeat. However, some people may not experience obvious symptoms, so regular checkups are important.','2026-04-15 17:33:49','2026-04-16 11:53:34'),(7,4,'When should I see a cardiologist?','You should consult a cardiologist if you experience chest discomfort, high blood pressure, family history of heart disease, or symptoms like breathlessness or palpitations.','2026-04-16 11:53:52','2026-04-16 11:53:52'),(8,4,'What tests are used to check heart health?','Doctors may recommend tests like ECG, Echocardiogram (ECHO), TMT (stress test), blood tests, or angiography depending on your symptoms and medical history.','2026-04-16 11:54:06','2026-04-16 11:54:06'),(9,4,'Can heart disease be prevented?','Yes, many heart conditions can be prevented by maintaining a healthy lifestyle—regular exercise, balanced diet, avoiding smoking, managing stress, and controlling blood pressure and cholesterol.','2026-04-16 11:54:20','2026-04-16 11:54:20'),(10,4,'What should I do during a heart attack?','Seek immediate medical help. Call emergency services, stay calm, and if prescribed, take aspirin (only if advised by a doctor). Quick action can save life and reduce damage to the heart.','2026-04-16 11:54:37','2026-04-16 11:54:37');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery_images`
--

DROP TABLE IF EXISTS `gallery_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gallery_images_client_id_foreign` (`client_id`),
  CONSTRAINT `gallery_images_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery_images`
--

LOCK TABLES `gallery_images` WRITE;
/*!40000 ALTER TABLE `gallery_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `gallery_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `leads_client_id_foreign` (`client_id`),
  CONSTRAINT `leads_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leads`
--

LOCK TABLES `leads` WRITE;
/*!40000 ALTER TABLE `leads` DISABLE KEYS */;
INSERT INTO `leads` VALUES (1,2,'John Doe','+1111111111','Interested in personal training. Please call me at 111-111-1111.','chatbot','2026-04-15 16:21:58','2026-04-15 16:21:58'),(2,3,NULL,'+2222222222','Looking for a facial appointment. My number is 222-222-2222.','chatbot','2026-04-15 16:21:58','2026-04-15 16:21:58');
/*!40000 ALTER TABLE `leads` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_04_12_183358_create_clients_table',1),(5,'2026_04_12_183405_create_faqs_table',1),(6,'2026_04_12_183411_create_leads_table',1),(7,'2026_04_13_000000_add_website_fields_to_clients_table',1),(8,'2026_04_13_000001_add_email_password_to_clients_table',1),(9,'2026_04_13_000002_add_color_fields_to_clients_table',1),(10,'2026_04_14_000000_add_theme_to_clients_table',1),(11,'2026_04_14_000000_create_payments_table',1),(12,'2026_04_14_000001_add_admin_fields_to_clients_table',1),(13,'2026_04_15_000000_create_doctor_profiles_table',1),(14,'2026_04_15_000001_create_appointments_table',1),(15,'2026_04_15_000002_create_doctor_services_table',1),(16,'2026_04_15_000003_create_clinic_timings_table',1),(17,'2026_04_16_000000_move_client_extra_fields_to_client_settings',1),(18,'2026_04_16_000002_move_doctor_profile_contacts_to_client_settings',1),(19,'2026_04_16_000003_drop_legacy_client_columns',1),(20,'2026_04_16_000100_add_consult_images_to_client_settings',2),(21,'2026_04_16_000110_add_logos_to_client_settings',3),(22,'2026_04_16_000200_add_choose_us_items_to_client_settings',4),(23,'2026_04_16_010000_add_choose_us_heading_to_client_settings',5),(24,'2026_04_16_020000_create_testimonials_table',6),(25,'2026_04_16_030000_create_team_members_table',7),(26,'2026_04_16_000000_create_gallery_images_table',8),(27,'2026_04_16_031000_create_doctor_template_settings_table',9),(28,'2026_04_16_032000_add_appointment_content_to_doctor_template_settings',10);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `amount` int NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_client_id_index` (`client_id`),
  KEY `payments_paid_at_index` (`paid_at`),
  CONSTRAINT `payments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('f7aiawNOlUPbpxOZuQlU7aLgEbsKF0vjCnjaShDs',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJGSFNoRzZ5bXNORzY4RU1QMGE1UzhtbldTaU9tTndreVl0cmZEcXFWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2FpY2hhdGJvYXQudGVzdFwvY2xpZW50Iiwicm91dGUiOiJjbGllbnQuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fY2xpZW50XzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjR9',1776367960),('IVeSUM40x2YSjofRwyW64XOO5hbpr2DA45NUkTwS',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJseXBZdjE0dnBrTUtqYzZhTkM3Rm5Hb2ZVcG5MN1hTanNGSXNMYWJZIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2FpY2hhdGJvYXQudGVzdFwvYWRtaW5cL2NsaWVudHNcLzRcL2VkaXQiLCJyb3V0ZSI6ImFkbWluLmNsaWVudHMuZWRpdCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==',1776368064);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_members`
--

DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `team_members_client_id_foreign` (`client_id`),
  CONSTRAINT `team_members_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_members`
--

LOCK TABLES `team_members` WRITE;
/*!40000 ALTER TABLE `team_members` DISABLE KEYS */;
INSERT INTO `team_members` VALUES (1,4,'Dr. Rajesh Kumar','Lead Consultant','How regular screening lowers long-term risks through early detection.','team_members/4/VlUfwQt3Gbi3O99ZyeMcHmrOA791Yw2vj0gKp6Bu.webp',0,1,'2026-04-16 06:03:27','2026-04-16 12:19:28'),(2,4,'Sweta Khanna','Nursing Team','Patient care and follow-up','team_members/4/yi8FhYr2ZBF5h10vu1G4zzjHZMnlFFGcXQICqOFm.webp',0,1,'2026-04-16 06:04:28','2026-04-16 12:19:46'),(3,4,'Manoj Prashar','CT scanner','Patient care and follow-up','team_members/4/etnSFNEJ73TG65OI20RJv7bjMUUh2dwIEOzKd5VJ.webp',0,1,'2026-04-16 06:06:21','2026-04-16 12:21:12'),(4,4,'Bala kumari','Lab','How regular screening lowers long-term risks through early detection.','team_members/4/HLShjFEdXj5yodoOTwF0Wo9vBizEVDKTpqlsJCcb.webp',0,1,'2026-04-16 06:06:53','2026-04-16 12:21:28');
/*!40000 ALTER TABLE `team_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `title` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `testimonials_client_id_foreign` (`client_id`),
  CONSTRAINT `testimonials_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,4,'“You can’t go wrong here. I receive the best care and attention. The nursing staff and doctors are amazing and take their time with you. I felt better walking out here every time.”','Moric Horgon','Patient','client_testimonials/4/LLmD3lmyXKZuTllixA78uMvicpkp93lN4w5s1MuP.webp',0,1,'2026-04-16 05:39:31','2026-04-16 05:39:31'),(2,4,'“Still very professional but a much more relaxed atmosphere. This makes for a more comfortable experience which is helpful in dealing with medical issues.”','Julia Roberts','Healthcare','client_testimonials/4/XV4xajrl0FCzCx9gtaXsKkkPU5o85Yi2ZEVMvhqz.webp',0,1,'2026-04-16 05:40:54','2026-04-16 05:41:13');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','admin@aichatboat.test',NULL,'$2y$12$.IoWb7DwO77DMPq.uGyC0eudpQGNRyz6h8yV5WWvw0D/xsiEDhAdW',NULL,'2026-04-15 16:21:57','2026-04-15 16:21:57');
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

-- Dump completed on 2026-04-17 17:07:44
