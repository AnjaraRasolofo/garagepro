/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.6-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: garage_pro
-- ------------------------------------------------------
-- Server version	11.8.6-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `appointment`
--

DROP TABLE IF EXISTS `appointment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `reason` longtext NOT NULL,
  `status` varchar(255) NOT NULL,
  `comment` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_FE38F8449395C3F3` (`customer_id`),
  KEY `IDX_FE38F844545317D1` (`vehicle_id`),
  CONSTRAINT `FK_APPOINTMENT_CUSTOMER` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`),
  CONSTRAINT `FK_APPOINTMENT_VEHICLE` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointment`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `appointment` WRITE;
/*!40000 ALTER TABLE `appointment` DISABLE KEYS */;
INSERT INTO `appointment` VALUES
(1,7,7,'2026-08-19 15:00:00','Entretien périodique','IN_PROGRESS',NULL,'2026-08-18 15:09:42'),
(2,2,2,'2026-08-25 09:00:00','Récuperer la voiture','CANCELLED',NULL,'2026-08-18 15:24:47'),
(3,23,23,'2026-08-20 16:00:00','Vérification','IN_PROGRESS',NULL,'2026-08-19 12:57:59');
/*!40000 ALTER TABLE `appointment` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `audit_log`
--

DROP TABLE IF EXISTS `audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `resource_type` varchar(120) NOT NULL,
  `resource_id` varchar(80) NOT NULL,
  `old_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_value`)),
  `new_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_value`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_F6E1C0F5A76ED395` (`user_id`),
  KEY `idx_audit_resource` (`resource_type`,`resource_id`),
  CONSTRAINT `FK_AUDIT_USER` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_log`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `audit_log` WRITE;
/*!40000 ALTER TABLE `audit_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_log` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES
(1,'Moteur','Pieces liees au fonctionnement, a la distribution et a la lubrification du moteur.',NULL),
(2,'Freinage','Elements du systeme de freinage et de securite active.',NULL),
(3,'Filtration','Filtres destines a proteger le moteur, le carburant et les occupants.',NULL),
(4,'Electricite et allumage','Composants electriques, demarrage, charge et allumage.',NULL),
(5,'Suspension et direction','Pieces de liaison au sol, suspension et direction.',NULL),
(6,'Transmission','Pieces assurant la transmission du couple aux roues.',NULL),
(7,'Refroidissement et climatisation','Composants de refroidissement moteur et de climatisation.',NULL),
(8,'Carrosserie et accessoires','Eclairage, essuyage et accessoires exterieurs du vehicule.',NULL),
(81,'Moteur','Pieces liees au fonctionnement, a la distribution et a la lubrification du moteur.','2026-08-17 22:34:47'),
(82,'Freinage','Elements du systeme de freinage et de securite active.','2026-08-17 22:34:40'),
(83,'Filtration','Filtres destines a proteger le moteur, le carburant et les occupants.','2026-08-17 22:34:34'),
(84,'Electricite et allumage','Composants electriques, demarrage, charge et allumage.','2026-08-17 22:34:31'),
(85,'Suspension et direction','Pieces de liaison au sol, suspension et direction.','2026-08-17 22:34:55'),
(86,'Transmission','Pieces assurant la transmission du couple aux roues.','2026-08-17 22:34:57'),
(87,'Refroidissement et climatisation','Composants de refroidissement moteur et de climatisation.','2026-08-17 22:34:50'),
(88,'Carrosserie et accessoires','Eclairage, essuyage et accessoires exterieurs du vehicule.','2026-08-17 22:34:28');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `complaint`
--

DROP TABLE IF EXISTS `complaint`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `repair_id` int(11) DEFAULT NULL,
  `warranty_id` int(11) DEFAULT NULL,
  `number` varchar(50) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `status` varchar(255) NOT NULL,
  `resolution` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `resolved_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_5F2732B596901F54` (`number`),
  KEY `IDX_5F2732B59395C3F3` (`customer_id`),
  KEY `IDX_5F2732B5545317D1` (`vehicle_id`),
  KEY `IDX_5F2732B543833CFF` (`repair_id`),
  KEY `IDX_5F2732B52EC1782C` (`warranty_id`),
  CONSTRAINT `FK_COMPLAINT_CUSTOMER` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`),
  CONSTRAINT `FK_COMPLAINT_REPAIR` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`),
  CONSTRAINT `FK_COMPLAINT_VEHICLE` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`),
  CONSTRAINT `FK_COMPLAINT_WARRANTY` FOREIGN KEY (`warranty_id`) REFERENCES `warranty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaint`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `complaint` WRITE;
/*!40000 ALTER TABLE `complaint` DISABLE KEYS */;
/*!40000 ALTER TABLE `complaint` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(20) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `customer` WRITE;
/*!40000 ALTER TABLE `customer` DISABLE KEYS */;
INSERT INTO `customer` VALUES
(1,'particulier','Anjarasoa','Solofondraibe','+261324854306','anjara@programmer.net','ID 39 Isaha','2026-08-17 12:41:35'),
(2,'particulier','Andry','Rakotoarisoa','034 12 345 01','andry.rakotoarisoa@example.mg','Ankorondrano, Antananarivo',NULL),
(3,'particulier','Fara','Raveloson','032 45 671 02','fara.raveloson@example.mg','Analamahitsy, Antananarivo',NULL),
(4,'particulier','Hery','Randrianarisoa','033 14 520 03','hery.randrianarisoa@example.mg','Itaosy, Antananarivo',NULL),
(5,'particulier','Mialy','Razanadrakoto','034 76 210 04','mialy.razanadrakoto@example.mg','Ivandry, Antananarivo',NULL),
(6,'particulier','Toky','Rasolofomanana','038 20 435 05','toky.rasolofomanana@example.mg','Ambohimangakely, Antananarivo',NULL),
(7,'particulier','Aina','Ramaroson','032 61 342 06','aina.ramaroson@example.mg','Tanjombato, Antananarivo',NULL),
(8,'particulier','Tahina','Rakotondramanana','034 35 907 07','tahina.rakotondramanana@example.mg','Andoharanofotsy, Antananarivo',NULL),
(9,'particulier','Lova','Razafindrakoto','033 72 184 08','lova.razafindrakoto@example.mg','Ambohimanarina, Antananarivo',NULL),
(10,'particulier','Noro','Rasoanirina','032 18 650 09','noro.rasoanirina@example.mg','67 Ha, Antananarivo',NULL),
(11,'particulier','Solofo','Rakotomalala','034 83 271 10','solofo.rakotomalala@example.mg','Anosizato, Antananarivo',NULL),
(12,'particulier','Voahirana','Ramanantsoa','033 46 902 11','voahirana.ramanantsoa@example.mg','Ambanidia, Antananarivo',NULL),
(13,'particulier','Njaka','Razafimanantsoa','038 51 743 12','njaka.razafimanantsoa@example.mg','Ambohipo, Antananarivo',NULL),
(14,'particulier','Sarobidy','Raharison','034 29 615 13','sarobidy.raharison@example.mg','Antaninarenina, Antananarivo',NULL),
(15,'particulier','Zo','Rakotonirina','032 77 328 14','zo.rakotonirina@example.mg','Isoraka, Antananarivo',NULL),
(16,'particulier','Hasina','Randriamampionona','033 58 104 15','hasina.randriamampionona@example.mg','Mahamasina, Antananarivo',NULL),
(17,'particulier','Tiana','Rasoloarivony','034 90 436 16','tiana.rasoloarivony@example.mg','Ankadifotsy, Antananarivo',NULL),
(18,'particulier','Onja','Rakotobe','032 36 815 17','onja.rakotobe@example.mg','Amboditsiry, Antananarivo',NULL),
(19,'particulier','Mamy','Razafindramboa','038 64 209 18','mamy.razafindramboa@example.mg','Ampitatafika, Antananarivo',NULL),
(20,'particulier','Faniry','Rasoanaivo','034 15 782 19','faniry.rasoanaivo@example.mg','Alasora, Antananarivo',NULL),
(21,'particulier','Faly','Rajaonarison','033 82 467 20','faly.rajaonarison@example.mg','Sabotsy Namehana, Antananarivo',NULL),
(22,'particulier','Malala','Rakotovao','032 50 193 21','malala.rakotovao@example.mg','Talatamaty, Antananarivo',NULL),
(23,'particulier','Kanto','Randrianasolo','034 68 541 22','kanto.randrianasolo@example.mg','Ambohidratrimo, Antananarivo',NULL),
(24,'particulier','Tovo','Razafindrazaka','033 21 976 23','tovo.razafindrazaka@example.mg','Nanisana, Antananarivo',NULL),
(25,'particulier','Hanitra','Raharimanana','038 47 320 24','hanitra.raharimanana@example.mg','Ankadimbahoaka, Antananarivo',NULL),
(26,'particulier','Feno','Rakotondrainibe','034 73 608 25','feno.rakotondrainibe@example.mg','By-Pass, Antananarivo',NULL),
(27,'particulier','Mirana','Ravelomanantsoa','032 26 451 26','mirana.ravelomanantsoa@example.mg','Ambohibao, Antananarivo',NULL),
(28,'particulier','Haja','Razanajatovo','033 95 214 27','haja.razanajatovo@example.mg','Anjanahary, Antananarivo',NULL),
(29,'particulier','Jean-Pierre','Morel','034 41 863 28','jeanpierre.morel@example.mg','Ivandry, Antananarivo',NULL),
(30,'particulier','Li','Wei','038 79 502 29','li.wei@example.mg','Behoririka, Antananarivo',NULL),
(31,'particulier','Amina','Patel','032 63 187 30','amina.patel@example.mg','Tsaralalana, Antananarivo',NULL),
(32,'entreprise','Garage Mahatazana',NULL,'034 11 280 31','contact@garage-mahatazana.mg','Andraharo, Antananarivo',NULL),
(33,'entreprise','Bati Mada Services',NULL,'032 70 415 32','contact@batimadaservices.mg','Anosivavaka, Antananarivo',NULL),
(34,'entreprise','Tana Distribution',NULL,'033 37 960 33','parc@tanadistribution.mg','Zone Forello, Tanjombato',NULL),
(35,'entreprise','Imerina Logistique',NULL,'034 84 136 34','contact@imerinalogistique.mg','Talatamaty, Antananarivo',NULL),
(36,'particulier','Claudia','Razanamparany','032 48 752 35','claudia.razanamparany@example.mg','Tanambao, Toamasina',NULL),
(37,'particulier','Thierry','Randrianantenaina','034 19 604 36','thierry.randrianantenaina@example.mg','Bazary Be, Toamasina',NULL),
(38,'particulier','Judicael','Raveloson','033 62 381 37','judicael.raveloson@example.mg','Amborovy, Mahajanga',NULL),
(39,'entreprise','Boeny Froid et Climatisation',NULL,'038 30 947 38','contact@boenyfroid.mg','Tsaramandroso, Mahajanga',NULL),
(40,'entreprise','Sud Ouest Location',NULL,'034 57 213 39','contact@sudouestlocation.mg','Tanambao, Toliara',NULL),
(41,'particulier','Sophie','Bernard','032 91 568 40','sophie.bernard@example.mg','Ifaty, Toliara',NULL),
(42,'particulier','Julio','Ramanandraibe','033 25 840 41','julio.ramanandraibe@example.mg','Ambanja, Diana',NULL),
(43,'particulier','Notahiana','Rakotoarimanana','034 66 192 42','notahiana.rakotoarimanana@example.mg','Antsiranana',NULL),
(44,'particulier','Tsilavo','Razafindrabe','038 44 735 43','tsilavo.razafindrabe@example.mg','Hell-Ville, Nosy Be',NULL),
(45,'particulier','Christoloine','Razafindravao','034 05 117 23','christoloine.razafindravao@example.mg','Hell-Ville, Nosy Be',NULL),
(46,'particulier','Aina','Rakotomalala','032 13 486 45','aina.rakotomalala.fianar@example.mg','Tanambao, Fianarantsoa',NULL),
(47,'entreprise','Matsiatra Agro Distribution',NULL,'033 74 209 46','contact@matsiatraagro.mg','Ambalavao, Haute Matsiatra',NULL),
(48,'particulier','Mickael','Randriambololona','034 38 651 47','mickael.randriambololona@example.mg','Antsirabe I, Vakinankaratra',NULL),
(49,'particulier','Marco','Bianchi','032 85 314 48','marco.bianchi@example.mg','Antsirabe I, Vakinankaratra',NULL),
(50,'particulier','Patrick','Rakotondrazaka','033 49 720 49','patrick.rakotondrazaka@example.mg','Morondava, Menabe',NULL),
(51,'entreprise','Anosy Transport',NULL,'034 92 163 51','exploitation@anosytransport.mg','Fort-Dauphin, Anosy',NULL);
/*!40000 ALTER TABLE `customer` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `delivery`
--

DROP TABLE IF EXISTS `delivery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `repair_id` int(11) NOT NULL,
  `delivered_by_id` int(11) DEFAULT NULL,
  `delivered_at` datetime NOT NULL,
  `exit_mileage` int(11) DEFAULT NULL,
  `recipient_name` varchar(180) NOT NULL,
  `comment` longtext DEFAULT NULL,
  `customer_satisfied` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_3781EC1043833CFF` (`repair_id`),
  KEY `IDX_3781EC10BFBEE0DA` (`delivered_by_id`),
  CONSTRAINT `FK_DELIVERY_EMPLOYEE` FOREIGN KEY (`delivered_by_id`) REFERENCES `employee` (`id`),
  CONSTRAINT `FK_DELIVERY_REPAIR` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `delivery` WRITE;
/*!40000 ALTER TABLE `delivery` DISABLE KEYS */;
/*!40000 ALTER TABLE `delivery` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `department`
--

DROP TABLE IF EXISTS `department`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `department` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `department`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `department` WRITE;
/*!40000 ALTER TABLE `department` DISABLE KEYS */;
/*!40000 ALTER TABLE `department` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `diagnostic`
--

DROP TABLE IF EXISTS `diagnostic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `diagnostic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `repair_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `symptoms` longtext NOT NULL,
  `identified_causes` longtext DEFAULT NULL,
  `recommendations` longtext DEFAULT NULL,
  `result` longtext DEFAULT NULL,
  `diagnosed_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_FA7C888943833CFF` (`repair_id`),
  KEY `IDX_FA7C88898C03F15C` (`employee_id`),
  CONSTRAINT `FK_DIAGNOSTIC_EMPLOYEE` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`id`),
  CONSTRAINT `FK_DIAGNOSTIC_REPAIR` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnostic`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `diagnostic` WRITE;
/*!40000 ALTER TABLE `diagnostic` DISABLE KEYS */;
/*!40000 ALTER TABLE `diagnostic` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctrine_migration_versions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES
('DoctrineMigrations\\Version20260509120835','2026-08-14 16:33:18',300),
('DoctrineMigrations\\Version20260509185532','2026-08-14 16:33:18',49),
('DoctrineMigrations\\Version20260814000100','2026-08-14 16:33:18',600),
('DoctrineMigrations\\Version20260817102003','2026-08-17 10:37:49',517),
('DoctrineMigrations\\Version20260817191227','2026-08-17 19:12:45',36),
('DoctrineMigrations\\Version20260817220926','2026-08-17 22:09:47',169),
('DoctrineMigrations\\Version20260818073326','2026-08-18 07:33:48',57);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `document`
--

DROP TABLE IF EXISTS `document`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `repair_id` int(11) DEFAULT NULL,
  `uploaded_by_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `document_type` varchar(80) NOT NULL,
  `path` varchar(500) NOT NULL,
  `mime_type` varchar(120) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_D8698A769395C3F3` (`customer_id`),
  KEY `IDX_D8698A76545317D1` (`vehicle_id`),
  KEY `IDX_D8698A7643833CFF` (`repair_id`),
  KEY `IDX_D8698A76A2B28FE8` (`uploaded_by_id`),
  CONSTRAINT `FK_DOCUMENT_CUSTOMER` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`),
  CONSTRAINT `FK_DOCUMENT_REPAIR` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`),
  CONSTRAINT `FK_DOCUMENT_USER` FOREIGN KEY (`uploaded_by_id`) REFERENCES `user` (`id`),
  CONSTRAINT `FK_DOCUMENT_VEHICLE` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `document` WRITE;
/*!40000 ALTER TABLE `document` DISABLE KEYS */;
/*!40000 ALTER TABLE `document` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `employee`
--

DROP TABLE IF EXISTS `employee`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `job_function` varchar(255) DEFAULT NULL,
  `hiring_date` date DEFAULT NULL,
  `salary` double DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `number` varchar(50) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_5D9F75A1444F97DD` (`phone`),
  KEY `IDX_5D9F75A1AE80F5DF` (`department_id`),
  CONSTRAINT `FK_5D9F75A1AE80F5DF` FOREIGN KEY (`department_id`) REFERENCES `department` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `employee` WRITE;
/*!40000 ALTER TABLE `employee` DISABLE KEYS */;
INSERT INTO `employee` VALUES
(1,'Anjarasoa Frédéric','Solofondraibe','anjara@programmer.net','0346051346','Logt 1392/4 67Ha Nord Ouest','Informaticien','2012-05-12',600000,'inactive','CM-038','1984-08-08',NULL,'2026-08-18 07:33:53',NULL),
(2,'Tahiry','Randriamiarimanana','tahiry_randria@gmail.com','0345621478','Lot 45Ter Ampanotokana','Mécanicien','2008-03-11',450000,'active','CM-018','1982-04-12',NULL,'2026-08-18 07:41:45',NULL),
(3,'Junot','Rasamoelina','junot.rasamoelina@gmail.com','034562795','Lot 246BIS Antehiroka','Electricien','2015-08-14',345000,'active','CM-042','1992-05-12',NULL,'2026-08-18 11:25:58',NULL),
(4,'Lova','Razafimandimby','lova82@gmail.com','0324569823','Lot 12TER Ambohimangakely','Mécanicien','2007-11-11',420000,'active','CM-022','1982-12-12',NULL,'2026-08-18 13:01:36',NULL),
(5,'Andrinirina','Rakotoson',NULL,'0349275841','Lot II G Anosibe','Peintre','2013-12-12',400000,'active','CM-040','1998-05-05',NULL,'2026-08-18 14:28:34',NULL),
(6,'Lantonirina','Ralaivelonasy',NULL,'0342956412','Lot IV Tsimbazaza Ankaditoho','Chef Mécanicien','1999-04-02',500000,'inactive','CM-001','1972-09-14',NULL,'2026-08-18 14:30:37',NULL);
/*!40000 ALTER TABLE `employee` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `part_id` int(11) NOT NULL,
  `warehouse_id` int(11) NOT NULL,
  `available_quantity` decimal(12,2) NOT NULL,
  `reserved_quantity` decimal(12,2) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_inventory_part_warehouse` (`part_id`,`warehouse_id`),
  KEY `IDX_B12D4A365080ECDE` (`warehouse_id`),
  CONSTRAINT `FK_INVENTORY_PART` FOREIGN KEY (`part_id`) REFERENCES `part` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_INVENTORY_WAREHOUSE` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouse` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
INSERT INTO `inventory` VALUES
(1,29,3,37.00,0.00,'2026-08-16 14:05:00'),
(2,30,4,9.00,0.00,'2026-08-17 10:40:00'),
(3,14,2,6.00,0.00,'2026-07-27 11:50:00'),
(4,13,3,13.00,0.00,'2026-07-25 14:30:00'),
(5,16,2,32.00,0.00,'2026-07-30 16:15:00'),
(6,15,4,5.00,0.00,'2026-07-29 09:25:00'),
(7,10,3,39.00,0.00,'2026-07-20 10:20:00'),
(8,11,4,33.00,0.00,'2026-07-22 15:40:00'),
(9,12,2,26.00,0.00,'2026-07-24 09:10:00'),
(10,9,2,58.00,0.00,'2026-07-18 17:00:00'),
(11,6,3,16.00,0.00,'2026-07-10 10:30:00'),
(12,8,4,21.00,0.00,'2026-07-15 13:10:00'),
(13,7,2,8.00,0.00,'2026-07-13 08:55:00'),
(14,5,2,32.00,0.00,'2026-07-08 16:00:00'),
(15,1,2,9.00,0.00,'2026-06-18 14:10:00'),
(16,2,3,6.00,0.00,'2026-06-27 11:40:00'),
(17,3,2,11.00,0.00,'2026-07-02 15:20:00'),
(18,4,4,7.00,0.00,'2026-07-05 09:45:00'),
(19,28,2,5.00,0.00,'2026-08-15 11:30:00'),
(20,26,2,13.00,0.00,'2026-08-13 13:50:00'),
(21,25,3,6.00,0.00,'2026-08-12 10:00:00'),
(22,27,4,21.00,0.00,'2026-08-14 09:15:00'),
(23,17,3,16.00,0.00,'2026-08-01 10:10:00'),
(24,19,4,9.00,0.00,'2026-08-05 15:00:00'),
(25,20,3,18.00,0.00,'2026-08-06 09:30:00'),
(26,18,2,24.00,0.00,'2026-08-03 13:35:00'),
(27,22,3,7.00,0.00,'2026-08-09 11:20:00'),
(28,23,4,18.00,0.00,'2026-08-10 08:40:00'),
(29,21,2,10.00,0.00,'2026-08-08 14:45:00'),
(30,24,2,53.00,0.00,'2026-08-11 16:20:00');
/*!40000 ALTER TABLE `inventory` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `invoice`
--

DROP TABLE IF EXISTS `invoice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoice` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(50) DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `repair_id` int(11) NOT NULL,
  `paid_amount` decimal(15,2) NOT NULL,
  `due_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_9065174443833CFF` (`repair_id`),
  KEY `IDX_906517449395C3F3` (`customer_id`),
  CONSTRAINT `FK_9065174443833CFF` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`),
  CONSTRAINT `FK_906517449395C3F3` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `invoice` WRITE;
/*!40000 ALTER TABLE `invoice` DISABLE KEYS */;
INSERT INTO `invoice` VALUES
(1,'INV-1787143455','2026-08-19','ISSUED',0.00,3,2,0.00,'2026-09-03'),
(2,'INV-1787182982','2026-08-19','ISSUED',135000.00,9,4,0.00,'2026-09-03'),
(3,'INV-1787187390','2026-08-20','PAID',570000.00,23,3,570000.00,'2026-09-04');
/*!40000 ALTER TABLE `invoice` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `invoice_item`
--

DROP TABLE IF EXISTS `invoice_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoice_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `description` varchar(255) NOT NULL,
  `quantity` double NOT NULL,
  `unit_price` double NOT NULL,
  `total` double NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_1DDE477B2989F1FD` (`invoice_id`),
  CONSTRAINT `FK_1DDE477B2989F1FD` FOREIGN KEY (`invoice_id`) REFERENCES `invoice` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_item`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `invoice_item` WRITE;
/*!40000 ALTER TABLE `invoice_item` DISABLE KEYS */;
INSERT INTO `invoice_item` VALUES
(1,'Pièces utilisées',1,135000,135000,2),
(2,'Diagnostic électronique',1,50000,50000,3),
(3,'Pièces utilisées',1,520000,520000,3);
/*!40000 ALTER TABLE `invoice_item` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `part`
--

DROP TABLE IF EXISTS `part`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `part` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `quantity` double NOT NULL,
  `min_quantity` double DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_490F70C6AEA34913` (`reference`),
  KEY `IDX_490F70C612469DE2` (`category_id`),
  CONSTRAINT `FK_490F70C612469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `part`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `part` WRITE;
/*!40000 ALTER TABLE `part` DISABLE KEYS */;
INSERT INTO `part` VALUES
(1,'Kit de distribution complet','MOT-DIST-001','Kit avec courroie, galets tendeurs et galet enrouleur pour moteur diesel.','kit-distribution.jpg',9,3,'Auto Distribution Madagascar',485000,1,NULL),
(2,'Pompe a huile moteur','MOT-HUILE-002','Pompe a huile haute pression compatible moteurs diesel utilitaires.','pompe-huile.jpg',6,2,'Mada Motors Parts',395000,1,NULL),
(3,'Joint de culasse renforce','MOT-JDC-003','Joint de culasse multicouche resistant aux fortes temperatures.','joint-culasse.jpg',11,4,'Rectif Auto Tana',185000,1,NULL),
(4,'Support moteur avant','MOT-SUP-004','Silentbloc de support moteur avant limitant les vibrations.','support-moteur.jpg',7,4,'Ocean Auto Parts',165000,1,NULL),
(5,'Jeu de plaquettes de frein avant','FRN-PLAQ-001','Jeu de quatre plaquettes semi-metalliques pour essieu avant.','plaquettes-avant.jpg',32,10,'Brembo Distribution MG',145000,2,NULL),
(6,'Disque de frein ventile','FRN-DISQ-002','Disque ventile traite anticorrosion, vendu a l unite.','disque-frein.jpg',16,6,'Brembo Distribution MG',235000,2,NULL),
(7,'Maitre-cylindre de frein','FRN-MCYL-003','Maitre-cylindre avec reservoir pour circuit hydraulique double.','maitre-cylindre.jpg',8,3,'Mada Motors Parts',310000,2,NULL),
(8,'Flexible de frein avant','FRN-FLEX-004','Flexible hydraulique renforce pour etrier avant.','flexible-frein.jpg',21,8,'Auto Distribution Madagascar',68000,2,NULL),
(9,'Filtre a huile','FLT-HUILE-001','Filtre vissable haute capacite pour vidange moteur.','filtre-huile.jpg',58,20,'Filtration Service Mada',42000,3,NULL),
(10,'Filtre a air moteur','FLT-AIR-002','Element filtrant plisse pour admission moteur.','filtre-air.jpg',37,15,'Filtration Service Mada',68000,3,NULL),
(11,'Filtre a carburant diesel','FLT-GAZ-003','Filtre separateur eau-gazole avec joint.','filtre-gazole.jpg',33,12,'Filtration Service Mada',95000,3,NULL),
(12,'Filtre habitacle charbon actif','FLT-HAB-004','Filtre antipoussiere et anti-odeurs pour climatisation.','filtre-habitacle.jpg',26,10,'Clima Auto Madagascar',75000,3,NULL),
(13,'Batterie 12 V 70 Ah','ELE-BAT-001','Batterie sans entretien, courant de demarrage 650 A.','batterie-70ah.jpg',12,5,'Energy Auto Mada',520000,4,NULL),
(14,'Alternateur 12 V 90 A','ELE-ALT-002','Alternateur echange standard avec regulateur integre.','alternateur.jpg',6,2,'Electric Auto Tana',785000,4,NULL),
(15,'Demarreur 12 V','ELE-DEM-003','Demarreur 2,2 kW pour moteur diesel.','demarreur.jpg',5,2,'Electric Auto Tana',690000,4,NULL),
(16,'Bougie de prechauffage','ELE-BOU-004','Bougie crayon 11 V pour demarrage diesel a froid.','bougie-prechauffage.jpg',32,12,'Bosch Partner Madagascar',85000,4,NULL),
(17,'Amortisseur avant','SUS-AMO-001','Amortisseur hydraulique bitube pour train avant.','amortisseur-avant.jpg',16,6,'Liaison Sol Madagascar',325000,5,NULL),
(18,'Rotule de direction','SUS-ROT-002','Rotule exterieure de direction avec ecrou et goupille.','rotule-direction.jpg',24,8,'Liaison Sol Madagascar',115000,5,NULL),
(19,'Bras de suspension inferieur','SUS-BRA-003','Triangle inferieur complet avec silentblocs et rotule.','bras-suspension.jpg',9,3,'Ocean Auto Parts',390000,5,NULL),
(20,'Roulement de roue avant','SUS-RLT-004','Kit roulement avant avec bague et ecrou.','roulement-roue.jpg',18,6,'SKF Distribution Mada',245000,5,NULL),
(21,'Kit embrayage','TRM-EMB-001','Mecanisme, disque et butee pour boite manuelle.','kit-embrayage.jpg',10,3,'Transmission Mada',890000,6,NULL),
(22,'Cardan avant droit','TRM-CAR-002','Arbre de transmission complet avec joints homocinetiques.','cardan-avant.jpg',7,2,'Transmission Mada',675000,6,NULL),
(23,'Croisillon de transmission','TRM-CRO-003','Croisillon graisse avec circlips pour arbre longitudinal.','croisillon.jpg',18,5,'Mada 4x4 Pieces',135000,6,NULL),
(24,'Huile de boite 75W-90 1 L','TRM-HUI-004','Lubrifiant synthetique API GL-4/GL-5 en bidon de 1 litre.','huile-boite.jpg',53,15,'Lubrifiants de l Ocean Indien',72000,6,NULL),
(25,'Radiateur moteur aluminium','REF-RAD-001','Radiateur aluminium avec reservoirs renforces.','radiateur.jpg',6,2,'Clima Auto Madagascar',650000,7,NULL),
(26,'Pompe a eau','REF-PEA-002','Pompe a eau avec joint pour circuit de refroidissement.','pompe-eau.jpg',13,4,'Auto Distribution Madagascar',255000,7,NULL),
(27,'Thermostat moteur 82 C','REF-THR-003','Calorstat 82 degres avec joint d etancheite.','thermostat.jpg',21,6,'Mada Motors Parts',95000,7,NULL),
(28,'Compresseur de climatisation','REF-CLI-004','Compresseur avec embrayage electromagnetique.','compresseur-clim.jpg',5,2,'Clima Auto Madagascar',1250000,7,NULL),
(29,'Balai essuie-glace 24 pouces','ACC-EGL-001','Balai souple toutes saisons avec adaptateurs.','essuie-glace.jpg',37,12,'Access Auto Mada',55000,8,NULL),
(30,'Optique de phare avant droit','ACC-PHR-002','Bloc optique halogene avec correcteur manuel.','phare-avant.jpg',9,3,'Access Auto Mada',420000,8,NULL);
/*!40000 ALTER TABLE `part` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_id` int(11) NOT NULL,
  `method_id` int(11) NOT NULL,
  `received_by_id` int(11) DEFAULT NULL,
  `number` varchar(50) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `transaction_reference` varchar(120) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `paid_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_6D28840D96901F54` (`number`),
  KEY `IDX_6D28840D2989F1FD` (`invoice_id`),
  KEY `IDX_6D28840D19883967` (`method_id`),
  KEY `IDX_6D28840D6F8DDD17` (`received_by_id`),
  CONSTRAINT `FK_PAYMENT_EMPLOYEE` FOREIGN KEY (`received_by_id`) REFERENCES `employee` (`id`),
  CONSTRAINT `FK_PAYMENT_INVOICE` FOREIGN KEY (`invoice_id`) REFERENCES `invoice` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_PAYMENT_METHOD` FOREIGN KEY (`method_id`) REFERENCES `payment_method` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `payment` WRITE;
/*!40000 ALTER TABLE `payment` DISABLE KEYS */;
INSERT INTO `payment` VALUES
(1,3,1,NULL,'REG-20260820-9C4F12',570000.00,NULL,'VALIDATED','2026-08-20 00:56:40');
/*!40000 ALTER TABLE `payment` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `payment_method`
--

DROP TABLE IF EXISTS `payment_method`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_method` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `label` varchar(100) NOT NULL,
  `active` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_7B61A1F677153098` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_method`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `payment_method` WRITE;
/*!40000 ALTER TABLE `payment_method` DISABLE KEYS */;
INSERT INTO `payment_method` VALUES
(1,'CASH','Espèces',1),
(2,'BANK_TRANSFER','Virement bancaire',1),
(3,'ORANGE_MONEY','Orange Money',1),
(4,'MVOLA','MVola',1),
(5,'AIRTEL_MONEY','Airtel Money',1);
/*!40000 ALTER TABLE `payment_method` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `purchase_order`
--

DROP TABLE IF EXISTS `purchase_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_id` int(11) NOT NULL,
  `number` varchar(50) NOT NULL,
  `status` varchar(30) NOT NULL,
  `ordered_at` date NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  `total` double NOT NULL,
  `notes` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_21E210B296901F54` (`number`),
  KEY `IDX_21E210B22ADD6D8C` (`supplier_id`),
  CONSTRAINT `FK_PURCHASE_SUPPLIER` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `purchase_order` WRITE;
/*!40000 ALTER TABLE `purchase_order` DISABLE KEYS */;
INSERT INTO `purchase_order` VALUES
(1,1,'009/04-2023','received','2023-04-18',NULL,785000,NULL,'2026-08-18 07:45:05');
/*!40000 ALTER TABLE `purchase_order` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `purchase_order_item`
--

DROP TABLE IF EXISTS `purchase_order_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_order_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_order_id` int(11) NOT NULL,
  `part_id` int(11) NOT NULL,
  `quantity` decimal(12,2) NOT NULL,
  `received_quantity` decimal(12,2) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_5ED948C3A45D7E6A` (`purchase_order_id`),
  KEY `IDX_5ED948C34CE34BEC` (`part_id`),
  CONSTRAINT `FK_PURCHASE_ITEM_ORDER` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_order` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_PURCHASE_ITEM_PART` FOREIGN KEY (`part_id`) REFERENCES `part` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_item`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `purchase_order_item` WRITE;
/*!40000 ALTER TABLE `purchase_order_item` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_order_item` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `quality_control`
--

DROP TABLE IF EXISTS `quality_control`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `quality_control` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `repair_id` int(11) NOT NULL,
  `controller_id` int(11) NOT NULL,
  `compliant` tinyint(1) NOT NULL,
  `road_test` tinyint(1) NOT NULL,
  `anomalies` longtext DEFAULT NULL,
  `corrective_actions` longtext DEFAULT NULL,
  `controlled_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_8C0F175743833CFF` (`repair_id`),
  KEY `IDX_8C0F1757F6D1A74B` (`controller_id`),
  CONSTRAINT `FK_QUALITY_EMPLOYEE` FOREIGN KEY (`controller_id`) REFERENCES `employee` (`id`),
  CONSTRAINT `FK_QUALITY_REPAIR` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quality_control`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `quality_control` WRITE;
/*!40000 ALTER TABLE `quality_control` DISABLE KEYS */;
/*!40000 ALTER TABLE `quality_control` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `quotation`
--

DROP TABLE IF EXISTS `quotation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `quotation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `repair_id` int(11) NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  `number` varchar(50) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `valid_until` datetime DEFAULT NULL,
  `accepted_at` datetime DEFAULT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `discount` decimal(15,2) NOT NULL,
  `tax` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_474A8DB996901F54` (`number`),
  KEY `IDX_474A8DB943833CFF` (`repair_id`),
  KEY `IDX_474A8DB9B03A8386` (`created_by_id`),
  CONSTRAINT `FK_QUOTATION_EMPLOYEE` FOREIGN KEY (`created_by_id`) REFERENCES `employee` (`id`),
  CONSTRAINT `FK_QUOTATION_REPAIR` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotation`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `quotation` WRITE;
/*!40000 ALTER TABLE `quotation` DISABLE KEYS */;
INSERT INTO `quotation` VALUES
(1,1,NULL,'DEV-20260818-183337','DRAFT','2026-08-18 18:33:37','2026-08-20 00:00:00',NULL,70000.00,0.00,0.00,70000.00),
(2,2,NULL,'DEV-20260819-124326','SENT','2026-08-19 12:43:26','2026-08-30 00:00:00',NULL,570000.00,0.00,0.00,570000.00);
/*!40000 ALTER TABLE `quotation` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `quote_item`
--

DROP TABLE IF EXISTS `quote_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `quote_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quote_id` int(11) NOT NULL,
  `part_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_8DFC7A94DB805178` (`quote_id`),
  KEY `IDX_8DFC7A944CE34BEC` (`part_id`),
  KEY `IDX_8DFC7A94ED5CA9E6` (`service_id`),
  CONSTRAINT `FK_QUOTE_ITEM_PART` FOREIGN KEY (`part_id`) REFERENCES `part` (`id`),
  CONSTRAINT `FK_QUOTE_ITEM_QUOTE` FOREIGN KEY (`quote_id`) REFERENCES `quotation` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_QUOTE_ITEM_SERVICE` FOREIGN KEY (`service_id`) REFERENCES `service_catalog` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quote_item`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `quote_item` WRITE;
/*!40000 ALTER TABLE `quote_item` DISABLE KEYS */;
INSERT INTO `quote_item` VALUES
(1,1,NULL,NULL,'SERVICE','Entretien périodique',1.00,70000.00,70000.00),
(2,2,NULL,NULL,'SERVICE','Remplacement batterie',1.00,20000.00,20000.00),
(3,2,NULL,NULL,'PART','Batterie',1.00,520000.00,520000.00),
(4,2,NULL,NULL,'PART','cosse batterie',2.00,15000.00,30000.00);
/*!40000 ALTER TABLE `quote_item` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `repair`
--

DROP TABLE IF EXISTS `repair`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `repair` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `notes` longtext DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_8EE43421E5B533F9` (`appointment_id`),
  KEY `IDX_8EE43421545317D1` (`vehicle_id`),
  CONSTRAINT `FK_8EE43421545317D1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`),
  CONSTRAINT `FK_REPAIR_APPOINTMENT` FOREIGN KEY (`appointment_id`) REFERENCES `appointment` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `repair`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `repair` WRITE;
/*!40000 ALTER TABLE `repair` DISABLE KEYS */;
INSERT INTO `repair` VALUES
(1,'2026-08-18','draft','OR-20260818-183235','2026-08-18 18:32:35','2026-08-19 08:36:52',NULL,NULL,NULL,NULL,'Accorder',7,1),
(2,'2026-08-19','waiting_parts','OR-20260819-124113','2026-08-19 12:41:13','2026-08-19 12:43:59',NULL,NULL,NULL,NULL,NULL,3,NULL),
(3,'2026-08-19','completed','OR-20260819-125842','2026-08-19 12:58:42','2026-08-20 00:57:21',NULL,NULL,NULL,570000.00,'Vérification éclairage',23,3),
(4,'2026-08-19','cancelled','OR-20260819-222706','2026-08-19 22:27:06','2026-08-20 00:51:35',NULL,NULL,NULL,176000.00,NULL,9,NULL);
/*!40000 ALTER TABLE `repair` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `repair_line`
--

DROP TABLE IF EXISTS `repair_line`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `repair_line` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `labor_cost` double NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `description` longtext DEFAULT NULL,
  `estimated_hours` double DEFAULT NULL,
  `repair_id` int(11) DEFAULT NULL,
  `work_task_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_432601643833CFF` (`repair_id`),
  KEY `IDX_4326016587DB9A4` (`work_task_id`),
  CONSTRAINT `FK_432601643833CFF` FOREIGN KEY (`repair_id`) REFERENCES `repair` (`id`),
  CONSTRAINT `FK_REPAIR_LINE_WORK_TASK` FOREIGN KEY (`work_task_id`) REFERENCES `work_task_template` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `repair_line`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `repair_line` WRITE;
/*!40000 ALTER TABLE `repair_line` DISABLE KEYS */;
INSERT INTO `repair_line` VALUES
(1,'Pièces utilisées',0,136000.00,NULL,NULL,4,NULL),
(2,'Contrôle général du véhicule',40000,40000.00,'Inspection du moteur, des freins, des pneus, des feux et des niveaux.',NULL,4,8),
(3,'Diagnostic électronique',50000,50000.00,'Lecture et analyse des codes défauts avec une valise de diagnostic.',NULL,3,6),
(4,'Pièces utilisées',0,520000.00,NULL,NULL,3,NULL);
/*!40000 ALTER TABLE `repair_line` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `repair_line_employee`
--

DROP TABLE IF EXISTS `repair_line_employee`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `repair_line_employee` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` varchar(255) DEFAULT NULL,
  `hours` double DEFAULT NULL,
  `cost` double NOT NULL,
  `hourly_rate` double DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `repair_line_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_D8035DECD3C020D1` (`repair_line_id`),
  KEY `IDX_D8035DEC8C03F15C` (`employee_id`),
  CONSTRAINT `FK_D8035DEC8C03F15C` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`id`),
  CONSTRAINT `FK_D8035DECD3C020D1` FOREIGN KEY (`repair_line_id`) REFERENCES `repair_line` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `repair_line_employee`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `repair_line_employee` WRITE;
/*!40000 ALTER TABLE `repair_line_employee` DISABLE KEYS */;
/*!40000 ALTER TABLE `repair_line_employee` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `repair_line_part`
--

DROP TABLE IF EXISTS `repair_line_part`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `repair_line_part` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quantity` double NOT NULL,
  `unit_price` double NOT NULL,
  `total` double NOT NULL,
  `repair_line_id` int(11) NOT NULL,
  `part_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_832F6106D3C020D1` (`repair_line_id`),
  KEY `IDX_832F61064CE34BEC` (`part_id`),
  CONSTRAINT `FK_832F61064CE34BEC` FOREIGN KEY (`part_id`) REFERENCES `part` (`id`),
  CONSTRAINT `FK_832F6106D3C020D1` FOREIGN KEY (`repair_line_id`) REFERENCES `repair_line` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `repair_line_part`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `repair_line_part` WRITE;
/*!40000 ALTER TABLE `repair_line_part` DISABLE KEYS */;
INSERT INTO `repair_line_part` VALUES
(3,2,68000,136000,1,10),
(4,1,520000,520000,4,13);
/*!40000 ALTER TABLE `repair_line_part` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `service_catalog`
--

DROP TABLE IF EXISTS `service_catalog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_catalog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `reference_price` decimal(15,2) NOT NULL,
  `estimated_minutes` int(11) DEFAULT NULL,
  `active` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_D4A860DB77153098` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_catalog`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `service_catalog` WRITE;
/*!40000 ALTER TABLE `service_catalog` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_catalog` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `stock_movement`
--

DROP TABLE IF EXISTS `stock_movement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_movement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `quantity` double NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `movement_date` datetime NOT NULL,
  `part_id` int(11) NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  `warehouse_id` int(11) NOT NULL,
  `destination_warehouse_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_BB1BC1B54CE34BEC` (`part_id`),
  KEY `IDX_BB1BC1B5B03A8386` (`created_by_id`),
  KEY `IDX_BB1BC1B55080ECDE` (`warehouse_id`),
  KEY `IDX_BB1BC1B5E1AE3711` (`destination_warehouse_id`),
  CONSTRAINT `FK_BB1BC1B54CE34BEC` FOREIGN KEY (`part_id`) REFERENCES `part` (`id`),
  CONSTRAINT `FK_BB1BC1B5B03A8386` FOREIGN KEY (`created_by_id`) REFERENCES `employee` (`id`),
  CONSTRAINT `FK_BB1BC1B5E1AE3711` FOREIGN KEY (`destination_warehouse_id`) REFERENCES `warehouse` (`id`),
  CONSTRAINT `FK_STOCK_MOVEMENT_WAREHOUSE` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouse` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movement`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `stock_movement` WRITE;
/*!40000 ALTER TABLE `stock_movement` DISABLE KEYS */;
INSERT INTO `stock_movement` VALUES
(1,'in',60,'Reception accessoires saison pluie','2026-07-20 09:05:00',29,NULL,3,NULL),
(2,'in',12,'Approvisionnement optiques avant','2026-07-22 13:20:00',30,NULL,4,NULL),
(3,'in',8,'Reception echanges standards','2026-06-24 10:00:00',14,NULL,2,NULL),
(4,'in',20,'Reception batteries scellees','2026-06-23 08:30:00',13,NULL,3,NULL),
(5,'in',48,'Reception bougies prechauffage','2026-06-27 09:35:00',16,NULL,2,NULL),
(6,'in',7,'Approvisionnement demarreurs','2026-06-26 14:20:00',15,NULL,4,NULL),
(7,'in',60,'Approvisionnement filtres depot Est','2026-06-18 09:00:00',10,NULL,3,NULL),
(8,'in',50,'Reception filtres diesel','2026-06-20 12:05:00',11,NULL,4,NULL),
(9,'in',40,'Livraison filtres habitacle','2026-06-21 13:45:00',12,NULL,2,NULL),
(10,'in',100,'Reception consommables vidange','2026-06-17 08:15:00',9,NULL,2,NULL),
(11,'in',24,'Reception fournisseur freinage','2026-06-12 09:10:00',6,NULL,3,NULL),
(12,'in',30,'Reassort agence Nosy Be','2026-06-15 11:25:00',8,NULL,4,NULL),
(13,'in',10,'Commande securite freinage','2026-06-14 14:00:00',7,NULL,2,NULL),
(14,'in',50,'Reception lot plaquettes avant','2026-06-11 08:40:00',5,NULL,2,NULL),
(15,'in',12,'Reception commande fournisseur AD-260603','2026-06-03 08:25:00',1,NULL,2,NULL),
(16,'in',8,'Approvisionnement mensuel depot Est','2026-06-05 09:15:00',2,NULL,3,NULL),
(17,'in',15,'Reception Rectif Auto Tana','2026-06-07 10:05:00',3,NULL,2,NULL),
(18,'in',10,'Livraison maritime agence Nosy Be','2026-06-10 13:30:00',4,NULL,4,NULL),
(19,'in',6,'Reception compresseurs climatisation','2026-07-18 15:10:00',28,NULL,2,NULL),
(20,'in',18,'Reception pompes a eau','2026-07-14 08:35:00',26,NULL,2,NULL),
(21,'in',8,'Livraison radiateurs aluminium','2026-07-13 11:00:00',25,NULL,3,NULL),
(22,'in',30,'Approvisionnement thermostats','2026-07-16 12:40:00',27,NULL,4,NULL),
(23,'in',24,'Livraison amortisseurs avant','2026-07-01 08:50:00',17,NULL,3,NULL),
(24,'in',12,'Reassort suspension agence','2026-07-04 09:40:00',19,NULL,4,NULL),
(25,'in',25,'Reception roulements SKF','2026-07-05 13:05:00',20,NULL,3,NULL),
(26,'in',35,'Reception composants direction','2026-07-02 11:15:00',18,NULL,2,NULL),
(27,'in',9,'Reception arbres de transmission','2026-07-08 10:30:00',22,NULL,3,NULL),
(28,'in',24,'Approvisionnement pieces 4x4','2026-07-10 14:15:00',23,NULL,4,NULL),
(29,'in',14,'Commande kits embrayage','2026-07-07 08:10:00',21,NULL,2,NULL),
(30,'in',80,'Reception lubrifiants transmission','2026-07-11 09:25:00',24,NULL,2,NULL),
(32,'out',23,'Ventes comptoir saisonnieres','2026-08-16 14:05:00',29,NULL,3,NULL),
(33,'out',3,'Vente et pose de trois optiques','2026-08-17 10:40:00',30,NULL,4,NULL),
(34,'out',2,'Remplacement alternateur atelier','2026-07-27 11:50:00',14,NULL,2,NULL),
(35,'out',7,'Ventes avec reprise anciennes batteries','2026-07-25 14:30:00',13,NULL,3,NULL),
(36,'out',16,'Remplacement de quatre jeux','2026-07-30 16:15:00',16,NULL,2,NULL),
(37,'out',2,'Sortie pour deux interventions','2026-07-29 09:25:00',15,NULL,4,NULL),
(38,'out',21,'Ventes detail juillet','2026-07-20 10:20:00',10,NULL,3,NULL),
(39,'out',17,'Entretien vehicules diesel','2026-07-22 15:40:00',11,NULL,4,NULL),
(40,'out',14,'Campagne entretien climatisation','2026-07-24 09:10:00',12,NULL,2,NULL),
(41,'out',42,'Consommation forfaits vidange','2026-07-18 17:00:00',9,NULL,2,NULL),
(42,'out',8,'Remplacement de quatre paires','2026-07-10 10:30:00',6,NULL,3,NULL),
(43,'out',9,'Ventes comptoir et atelier','2026-07-15 13:10:00',8,NULL,4,NULL),
(44,'out',2,'Sortie atelier maintenance corrective','2026-07-13 08:55:00',7,NULL,2,NULL),
(45,'out',18,'Ventes et poses atelier juillet','2026-07-08 16:00:00',5,NULL,2,NULL),
(46,'out',3,'Montage atelier ordre OT-260618','2026-06-18 14:10:00',1,NULL,2,NULL),
(47,'out',2,'Vente comptoir facture FC-0627','2026-06-27 11:40:00',2,NULL,3,NULL),
(48,'out',4,'Reparation moteur OT-2702','2026-07-02 15:20:00',3,NULL,2,NULL),
(49,'out',3,'Sortie atelier vehicule client','2026-07-05 09:45:00',4,NULL,4,NULL),
(50,'out',1,'Remplacement compresseur OT-0815','2026-08-15 11:30:00',28,NULL,2,NULL),
(51,'out',5,'Interventions refroidissement moteur','2026-08-13 13:50:00',26,NULL,2,NULL),
(52,'out',2,'Remplacement radiateurs endommages','2026-08-12 10:00:00',25,NULL,3,NULL),
(53,'out',9,'Ventes atelier et comptoir','2026-08-14 09:15:00',27,NULL,4,NULL),
(54,'out',8,'Pose sur quatre vehicules','2026-08-01 10:10:00',17,NULL,3,NULL),
(55,'out',3,'Sortie atelier suspension','2026-08-05 15:00:00',19,NULL,4,NULL),
(56,'out',7,'Remplacement roulements avant','2026-08-06 09:30:00',20,NULL,3,NULL),
(57,'out',11,'Ventes et poses atelier','2026-08-03 13:35:00',18,NULL,2,NULL),
(58,'out',2,'Vente atelier deux cardans','2026-08-09 11:20:00',22,NULL,3,NULL),
(59,'out',6,'Entretien transmissions utilitaires','2026-08-10 08:40:00',23,NULL,4,NULL),
(60,'out',4,'Montage sur quatre vehicules','2026-08-08 14:45:00',21,NULL,2,NULL),
(61,'out',27,'Vidanges boites et ventes detail','2026-08-11 16:20:00',24,NULL,2,NULL);
/*!40000 ALTER TABLE `stock_movement` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `supplier`
--

DROP TABLE IF EXISTS `supplier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `supplier` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(180) NOT NULL,
  `contact_name` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(180) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `tax_number` varchar(50) DEFAULT NULL,
  `stat_number` varchar(50) DEFAULT NULL,
  `active` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_9B2A6C7E1D4E64E8` (`company_name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `supplier` WRITE;
/*!40000 ALTER TABLE `supplier` DISABLE KEYS */;
INSERT INTO `supplier` VALUES
(1,'Chamsul','Mr Manda','034 56 258 79','chamsul@gmail.com','Behoririka','12587126','400015267889521',1,'2026-08-18 07:43:14');
/*!40000 ALTER TABLE `supplier` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(180) NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`roles`)),
  `password` varchar(255) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `active` tinyint(4) NOT NULL,
  `email_verified` tinyint(4) NOT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_IDENTIFIER_EMAIL` (`email`),
  UNIQUE KEY `UNIQ_8D93D6498C03F15C` (`employee_id`),
  CONSTRAINT `FK_USER_EMPLOYEE` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES
(1,'admin@garage.com','[\"ROLE_USER\"]\r\n','$2y$13$OSBHYuHlqyOqHmitBIKQG.gM22db03Ov7Rb1ED5p9RA68XDuBzbxq',NULL,1,0,NULL,'2026-08-14 19:37:56');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `vehicle`
--

DROP TABLE IF EXISTS `vehicle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `brand` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `number` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `fuel_type` varchar(50) DEFAULT NULL,
  `mileage` int(11) DEFAULT NULL,
  `vin` varchar(50) DEFAULT NULL,
  `engine_number` varchar(50) DEFAULT NULL,
  `insurance_expiry_date` date DEFAULT NULL,
  `last_service_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL,
  `customer_id` int(11) NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_1B80E48696901F54` (`number`),
  KEY `IDX_1B80E4869395C3F3` (`customer_id`),
  CONSTRAINT `FK_1B80E4869395C3F3` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicle`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `vehicle` WRITE;
/*!40000 ALTER TABLE `vehicle` DISABLE KEYS */;
INSERT INTO `vehicle` VALUES
(1,'Renault','4','9749FA',1976,'Blanc','essence',350000,'123456789','123456',NULL,NULL,'active','2026-08-14 20:58:26',1,'2026-08-17 20:47:00'),
(2,'Toyota','Corolla','1234 TAA',2016,'Gris','essence',86500,'JTDBR32E160123401','1ZR-A123401','2027-02-18','2026-06-12','active','2026-08-15 00:12:23',2,NULL),
(3,'Hyundai','i10','4821 TBE',2019,'Blanc','essence',52400,'MALAM51BLKM482102','G3LA-B482102','2026-12-04','2026-07-20','active','2026-08-15 00:12:23',3,NULL),
(4,'Renault','Duster','7365 TCD',2018,'Noir','diesel',112300,'VF1HJD20667365003','K9K-C736503','2027-04-10','2026-05-18','active','2026-08-15 00:12:23',4,NULL),
(5,'Kia','Picanto','2048 TCD',2021,'Rouge','essence',34100,'KNAB2512LMT204804','G3LA-D204804','2027-01-22','2026-08-01','active','2026-08-15 00:12:23',5,NULL),
(6,'Peugeot','Partner','9182 TBE',2015,'Blanc','diesel',146800,'VF37J9HXCEN918205','DV6-E918205','2026-10-15','2026-03-25','in_repair','2026-08-15 00:12:23',6,NULL),
(7,'Toyota','Yaris','3517 TAF',2017,'Bleu','essence',73300,'VNKKL3D350A351706','1NZ-F351706','2027-03-30','2026-07-05','active','2026-08-15 00:12:23',7,NULL),
(8,'Nissan','Navara','6754 TBG',2020,'Gris','diesel',68100,'MNTCC2D23Z0675407','YD25-G675407','2026-11-28','2026-06-28','active','2026-08-15 00:12:23',8,NULL),
(9,'Volkswagen','Polo','1109 TCA',2014,'Noir','essence',129600,'WVWZZZ6RZEU110908','CBZ-H110908','2027-05-06','2026-02-14','active','2026-08-15 00:12:23',9,NULL),
(10,'Suzuki','Swift','5632 TBD',2022,'Orange','essence',21800,'JS2ZC83S4N0563209','K12-I563209','2027-06-17','2026-07-29','active','2026-08-15 00:12:23',10,NULL),
(11,'Mercedes-Benz','Sprinter','8470 TBJ',2013,'Blanc','diesel',238500,'WDB9066331S847010','OM651-J847010','2026-09-09','2026-04-10','active','2026-08-15 00:12:23',11,NULL),
(12,'Ford','Ranger','3926 TAK',2019,'Bleu','diesel',94700,'MPBUMFF50KX392611','P4AT-K392611','2027-02-02','2026-06-19','active','2026-08-15 00:12:23',12,NULL),
(13,'Citroen','C3','6215 TBL',2016,'Rouge','essence',78400,'VF7SXHMZ6GT621512','HMZ-L621512','2026-12-19','2026-05-02','active','2026-08-15 00:12:23',13,NULL),
(14,'Mazda','CX-5','1593 TCM',2021,'Gris','diesel',45600,'JMZKF4W2A00159313','SH-M159313','2027-07-08','2026-07-12','active','2026-08-15 00:12:23',14,NULL),
(15,'Toyota','Hilux','7843 TBN',2017,'Blanc','diesel',138200,'MR0HA3CD400784314','1GD-N784314','2026-11-11','2026-04-21','active','2026-08-15 00:12:23',15,NULL),
(16,'Honda','CR-V','2306 TBE',2018,'Noir','essence',90300,'MRHRW1850JP230615','R20-O230615','2027-03-14','2026-06-08','active','2026-08-15 00:12:23',16,NULL),
(17,'Dacia','Logan','9461 TAP',2015,'Beige','diesel',154700,'UU1LSDAAH54946116','K9K-P946116','2026-10-24','2026-01-30','inactive','2026-08-15 00:12:23',17,NULL),
(18,'Mitsubishi','Pajero Sport','4178 TBL',2020,'Gris','diesel',71900,'MMBGUKS10LH417817','4N15-Q417817','2027-08-05','2026-07-17','active','2026-08-15 00:12:23',18,NULL),
(19,'Nissan','March','6902 TBR',2013,'Vert','essence',167400,'MNTFBUK13Z0690218','HR12-R690218','2026-09-27','2025-12-11','active','2026-08-15 00:12:23',19,NULL),
(20,'Chevrolet','Aveo','3057 TBS',2016,'Blanc','essence',101800,'KL1TF69YEGB305719','F16D-S305719','2027-01-09','2026-05-26','active','2026-08-15 00:12:23',20,NULL),
(21,'Isuzu','D-Max','8724 TAE',2022,'Noir','diesel',38900,'MPATFS40JNT872420','4JJ3-T872420','2027-06-30','2026-08-04','active','2026-08-15 00:12:23',21,NULL),
(22,'Peugeot','208','1486 TAU',2019,'Jaune','essence',57600,'VF3CCHMZ6KT148621','EB2-U148621','2026-12-31','2026-07-10','active','2026-08-15 00:12:23',22,NULL),
(23,'Toyota','RAV4','5349 TAV',2020,'Gris','hybride',62200,'JTMRWRFV0LD534922','A25A-V534922','2027-04-19','2026-06-23','active','2026-08-15 00:12:23',23,NULL),
(24,'Renault','Kangoo','7691 TCA',2014,'Blanc','diesel',189300,'VF1FW1H0H50769123','K9K-W769123','2026-08-30','2026-02-09','in_repair','2026-08-15 00:12:23',24,NULL),
(25,'Hyundai','Tucson','2875 TBD',2021,'Bleu','diesel',49400,'TMAJ381ASKJ287524','D4HA-X287524','2027-05-13','2026-07-25','active','2026-08-15 00:12:23',25,NULL),
(26,'Kia','Sorento','9137 TAE',2018,'Marron','diesel',108600,'KNAPH81BDJ5913725','D4HB-Y913725','2026-11-04','2026-05-15','active','2026-08-15 00:12:23',26,NULL),
(27,'Suzuki','Vitara','4602 TAU',2022,'Blanc','essence',27600,'TSMLYDA1S00460226','K14C-Z460226','2027-07-23','2026-08-02','active','2026-08-15 00:12:23',27,NULL),
(28,'Ford','EcoSport','7258 TBA',2017,'Rouge','essence',83200,'MAJAXXMRKAH725827','M2JC-A725827','2027-02-25','2026-06-03','active','2026-08-15 00:12:23',28,NULL),
(29,'Toyota','Hiace','1945 TBB',2019,'Blanc','diesel',121500,'JTFSX22P806194528','1GD-B194528','2027-01-18','2026-07-08','active','2026-08-15 00:12:23',32,NULL),
(30,'Mitsubishi','L200','6380 TBC',2018,'Gris','diesel',145200,'MMBJJKL10JH638029','4N15-C638029','2026-10-07','2026-04-05','active','2026-08-15 00:12:23',33,NULL),
(31,'Mercedes-Benz','Atego','3501 TBD',2016,'Blanc','diesel',287400,'WDB9670271L350130','OM934-D350130','2027-03-03','2026-06-16','active','2026-08-15 00:12:23',34,NULL),
(32,'Renault','Clio','8076 TCE',2015,'Bleu','essence',132900,'VF15R040H52807631','H4B-E807631','2026-12-12','2026-03-14','active','2026-08-15 00:12:23',36,NULL),
(33,'Toyota','Land Cruiser Prado','2714 TCB',2017,'Noir','diesel',176500,'JTEBR3FJ70K271432','1GD-F271432','2027-06-09','2026-05-29','active','2026-08-15 00:12:23',38,NULL),
(34,'Nissan','X-Trail','5968 TBB',2020,'Gris','diesel',64700,'JN1TCNT32U0059683','M9R-G596833','2027-04-28','2026-07-21','active','2026-08-15 00:12:23',44,NULL),
(35,'Iveco','Daily','8243 TCA',2018,'Blanc','diesel',206700,'ZCFC135B305824334','F1C-H824334','2026-11-20','2026-06-01','active','2026-08-15 00:12:23',51,NULL);
/*!40000 ALTER TABLE `vehicle` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `warehouse`
--

DROP TABLE IF EXISTS `warehouse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `warehouse` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(120) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_ECB38BFC77153098` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouse`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `warehouse` WRITE;
/*!40000 ALTER TABLE `warehouse` DISABLE KEYS */;
INSERT INTO `warehouse` VALUES
(1,'MAIN','Magasin principal','Garage','2026-08-17 22:35:16'),
(2,'MAG-TANA','Magasin central Antananarivo','Zone industrielle Forello, Tanjombato, Antananarivo',NULL),
(3,'MAG-TMM','Depot regional Toamasina','Boulevard Ratsimilaho, Toamasina',NULL),
(4,'MAG-NBE','Agence pieces Nosy Be','Route de l aeroport, Hell-Ville, Nosy Be',NULL);
/*!40000 ALTER TABLE `warehouse` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `warranty`
--

DROP TABLE IF EXISTS `warranty`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `warranty` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `repair_line_id` int(11) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `mileage_limit` int(11) DEFAULT NULL,
  `conditions` longtext DEFAULT NULL,
  `active` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_88D71CF2D3C020D1` (`repair_line_id`),
  CONSTRAINT `FK_WARRANTY_REPAIR_LINE` FOREIGN KEY (`repair_line_id`) REFERENCES `repair_line` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warranty`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `warranty` WRITE;
/*!40000 ALTER TABLE `warranty` DISABLE KEYS */;
/*!40000 ALTER TABLE `warranty` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `work_task_template`
--

DROP TABLE IF EXISTS `work_task_template`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_task_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `default_labor_cost` double NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_task_template`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `work_task_template` WRITE;
/*!40000 ALTER TABLE `work_task_template` DISABLE KEYS */;
INSERT INTO `work_task_template` VALUES
(1,'Vidange moteur','Remplacement de l’huile moteur et contrôle des différents niveaux.',40000),
(2,'Remplacement du filtre à huile','Dépose et remplacement du filtre à huile moteur.',20000),
(3,'Remplacement du filtre à air','Remplacement du filtre à air et nettoyage de son logement.',20000),
(4,'Remplacement du filtre à carburant','Dépose et remplacement du filtre à carburant.',40000),
(5,'Remplacement du filtre habitacle','Remplacement du filtre de ventilation de l’habitacle.',20000),
(6,'Diagnostic électronique','Lecture et analyse des codes défauts avec une valise de diagnostic.',50000),
(7,'Effacement des codes défauts','Effacement des codes défauts après contrôle et réparation.',25000),
(8,'Contrôle général du véhicule','Inspection du moteur, des freins, des pneus, des feux et des niveaux.',40000),
(9,'Remplacement des bougies d’allumage','Dépose et remplacement des bougies d’allumage du moteur.',50000),
(10,'Remplacement des bougies de préchauffage','Contrôle et remplacement des bougies de préchauffage diesel.',100000),
(11,'Nettoyage des injecteurs','Nettoyage et contrôle du fonctionnement des injecteurs.',150000),
(12,'Remplacement d’un injecteur','Dépose, remplacement et contrôle d’un injecteur.',100000),
(13,'Remplacement de la courroie de distribution','Remplacement du kit de distribution et contrôle du calage moteur.',300000),
(14,'Remplacement de la courroie d’accessoires','Dépose et remplacement de la courroie d’accessoires.',75000),
(15,'Remplacement de la pompe à eau','Dépose et remplacement de la pompe à eau du moteur.',240000),
(16,'Remplacement du thermostat','Dépose et remplacement du thermostat du circuit de refroidissement.',100000),
(17,'Vidange du liquide de refroidissement','Purge et remplacement du liquide du circuit de refroidissement.',60000),
(18,'Réparation d’une fuite de refroidissement','Recherche et réparation d’une fuite du circuit de refroidissement.',150000),
(19,'Remplacement des plaquettes de frein avant','Dépose et remplacement des plaquettes de frein avant.',75000),
(20,'Remplacement des plaquettes de frein arrière','Dépose et remplacement des plaquettes de frein arrière.',75000),
(21,'Remplacement des disques de frein avant','Dépose et remplacement des deux disques de frein avant.',125000),
(22,'Remplacement des mâchoires de frein','Dépose et remplacement des mâchoires de frein arrière.',150000),
(23,'Purge du liquide de frein','Remplacement du liquide de frein et purge complète du circuit.',60000),
(24,'Réglage du frein à main','Contrôle et réglage du système de frein de stationnement.',40000),
(25,'Remplacement d’un amortisseur avant','Dépose et remplacement d’un amortisseur avant.',125000),
(26,'Remplacement d’un amortisseur arrière','Dépose et remplacement d’un amortisseur arrière.',75000),
(27,'Remplacement d’une rotule de suspension','Dépose et remplacement d’une rotule de suspension.',100000),
(28,'Remplacement d’une rotule de direction','Dépose et remplacement d’une rotule de direction.',75000),
(29,'Remplacement d’un roulement de roue','Dépose du moyeu et remplacement du roulement de roue.',150000),
(30,'Contrôle et réglage du parallélisme','Contrôle de la géométrie et réglage du parallélisme.',75000),
(31,'Remplacement du kit d’embrayage','Dépose de la boîte et remplacement du kit d’embrayage.',500000),
(32,'Vidange de boîte de vitesses','Vidange et remplacement de l’huile de la boîte de vitesses.',50000),
(33,'Remplacement d’un cardan','Dépose et remplacement d’un cardan ou arbre de transmission.',150000),
(34,'Remplacement de la batterie','Dépose, remplacement et contrôle de charge de la batterie.',25000),
(35,'Diagnostic du circuit de charge','Contrôle de la batterie, de l’alternateur et du circuit électrique.',75000),
(36,'Remplacement de l’alternateur','Dépose, remplacement et contrôle du nouvel alternateur.',125000),
(37,'Remplacement du démarreur','Dépose, remplacement et contrôle du démarreur.',125000),
(38,'Recharge de climatisation','Contrôle d’étanchéité et recharge du circuit de climatisation.',100000),
(39,'Réparation du système d’éclairage','Diagnostic et réparation des feux ou du câblage d’éclairage.',75000),
(40,'Montage et équilibrage d’un pneu','Démontage, montage, gonflage et équilibrage d’un pneu.',30000);
/*!40000 ALTER TABLE `work_task_template` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Dumping routines for database 'garage_pro'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-08-21  0:06:58
