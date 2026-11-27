-- MariaDB dump 10.19  Distrib 10.5.19-MariaDB, for Linux (x86_64)
--
-- Host: mysql    Database: 
-- ------------------------------------------------------
-- Server version	12.1.2-MariaDB-ubu2404

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `as1`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `as1` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci */;

USE `as1`;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id_courses` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `subject` int(11) NOT NULL,
  `lenght` varchar(45) DEFAULT NULL,
  `type` varchar(45) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `part_time` int(1) DEFAULT NULL,
  PRIMARY KEY (`id_courses`),
  KEY `subjects_idx` (`subject`),
  CONSTRAINT `subjects` FOREIGN KEY (`subject`) REFERENCES `subjects` (`id_subjects`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,'BSc Computer Science',1,'3 years','Undergraduate','A degree focused on programming and science',1),(2,'Cybersecurity',1,'2 years','Undergraduate','Study programming, databases, and software development.',0),(3,'BA History',2,'4 years','Undergraduate','Explore world history from ancient to modern times.',2),(4,'history',2,'6 years','Undergraduate','Explore world history from ancient to modern times.',2),(5,'BSc Biology',3,'5 years','Undergraduate','Study living organisms and biological systems.',0),(6,'Web developer',1,'3','Undergraduate','developer',1),(7,'cybersecurity',1,'2','Postgraduate','security',0),(8,'computer specialist',1,'3','Undergraduate','specialist',1),(9,'coding',1,'5','Undergraduate','coding',0),(10,'programming',1,'1','postgraduate','programmer',1),(11,'computer science advanced',1,'3','Undergraduate','science based',0),(12,'ethical hacking',1,'6','Undergraduate','hacking',1),(13,'python programmer',1,'3','postgraduate','python',0),(14,'php programmer',1,'7','Undergraduate','php',1),(15,'css programmer',1,'3','Undergraduate','css',0),(16,'computers evolutions',1,'2','Undergraduate','evolution',1),(17,'network connections',1,'2','Undergraduate','network',0),(18,'Web developer',1,'3','Undergraduate','developer',1),(19,'cybersecurity',1,'2','Postgraduate','cybersecurity',0),(20,'computer specialist',1,'3','Undergraduate','specialist advanced',1),(21,'coding',1,'5','Undergraduate','coding programmer',0),(22,'programming',1,'1','postgraduate','programming and coding',1),(23,'computer science advanced',1,'3','Undergraduate','science fubdamentals',0),(24,'ethical hacking',1,'6','Undergraduate','hacking legally',1),(25,'python programmer',1,'3','postgraduate','programmer begginer',0),(26,'php programmer',1,'7','Undergraduate','php websites developer',1),(27,'css programmer',1,'3','Undergraduate','css styling programmer',0),(28,'computers evolutions',1,'2','Undergraduate','computing',1),(29,'network connections',1,'2','Undergraduate','networking',0),(30,'BA History fundamentals 1',2,'1','Undergraduate','history begginer',1),(31,'BA History ',2,'2','Undergraduate','history',1),(32,'BA History advanced',2,'4','Undergraduate','history advanced',0),(33,'BA History asia',2,'3','Postgraduate','asia area',1),(34,'BA History america',2,'3','Postgraduate','europe area',0),(35,'BA History europe',2,'3','Undergraduate','europe area',1),(36,'BA History ice age',2,'3','Undergraduate','ice age area',0),(37,'BA History africa',2,'3','Postgraduate','1',1),(38,'BA History columbia',2,'3','Undergraduate','2',0),(39,'BA History indonesia',2,'3','Postgraduate','3',1),(40,'BA History oceans',2,'3','Undergraduate','4',0),(41,'BA History mountains',2,'3','Undergraduate','5',1),(42,'BSc Science ',3,'3','Undergraduate','6',1),(43,'BSc Science advanced',3,'2','Undergraduate','7',0),(44,'BSc Science experienced',3,'1','Postgraduate','8',1),(45,'BSc Science space',3,'3','Undergraduate','9',0),(46,'BSc Science elements',3,'3','Undergraduate','1',1),(47,'BSc Science chemistry',3,'3','Undergraduate','1',0),(48,'BSc Science biology',3,'3','Undergraduate','2',1),(49,'BSc Science physics',3,'3','Undergraduate','3',0),(50,'BSc Science landscapes',3,'3','Postgraduate','4',1),(51,'BSc Science tectonic plates',3,'3','Undergraduate','5',0),(52,'BSc Science animals',3,'3','Undergraduate','6',1),(53,'BSc Science human life',3,'3','postgraduate','7',0),(54,'test',3,'2','BA','this is for test purposes',1),(55,'test',3,'2','BA','test 1',1),(56,'test',1,'2','BSc','test',1),(57,'test',1,'2','BSc','test1',1);
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enquiries`
--

DROP TABLE IF EXISTS `enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enquiries` (
  `id_enquiries` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `phone` varchar(45) DEFAULT NULL,
  `course` int(11) unsigned NOT NULL,
  `text` varchar(255) DEFAULT NULL,
  `answered` tinyint(4) DEFAULT 0,
  `answered_by` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_enquiries`),
  KEY `course_idx` (`course`),
  CONSTRAINT `course` FOREIGN KEY (`course`) REFERENCES `courses` (`id_courses`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiries`
--

LOCK TABLES `enquiries` WRITE;
/*!40000 ALTER TABLE `enquiries` DISABLE KEYS */;
INSERT INTO `enquiries` VALUES (1,'test','test@gmail.com','07700900123',1,'test',1,'john'),(2,'test','test@gmail.com','07700900123',1,'test',1,'SuperAdmin'),(3,'ss','ss@gmail.com','03940586',1,'sfdfdd\r\n',0,NULL),(4,'test','test2@gmail','26737474',1,'test',1,'john');
/*!40000 ALTER TABLE `enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `module_courses`
--

DROP TABLE IF EXISTS `module_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `module_courses` (
  `id_module_courses` int(11) NOT NULL,
  `course` int(11) unsigned NOT NULL,
  `module` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id_module_courses`),
  KEY `course_idx` (`course`),
  KEY `module_idx` (`module`),
  CONSTRAINT `course` FOREIGN KEY (`course`) REFERENCES `courses` (`id_courses`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `module` FOREIGN KEY (`module`) REFERENCES `modules` (`id_modules`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `module_courses`
--

LOCK TABLES `module_courses` WRITE;
/*!40000 ALTER TABLE `module_courses` DISABLE KEYS */;
/*!40000 ALTER TABLE `module_courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `modules` (
  `id_modules` int(11) unsigned NOT NULL,
  `name` varchar(45) DEFAULT NULL,
  `code` varchar(45) DEFAULT NULL,
  `description` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id_modules`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modules`
--

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `idroles` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(45) DEFAULT NULL,
  `can_be_deleted` int(1) DEFAULT 0,
  `can_update_courses` int(1) DEFAULT NULL,
  `can_update_subjects` int(1) DEFAULT NULL,
  PRIMARY KEY (`idroles`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (7,'SuperAdmin',0,1,1),(8,'Staff',1,1,0),(9,'Viewer',1,0,0);
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff` (
  `id_staff` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` int(11) NOT NULL,
  `date_update` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id_staff`),
  KEY `id_role_idx` (`role`),
  CONSTRAINT `id_role` FOREIGN KEY (`role`) REFERENCES `roles` (`idroles`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff`
--

LOCK TABLES `staff` WRITE;
/*!40000 ALTER TABLE `staff` DISABLE KEYS */;
INSERT INTO `staff` VALUES (1,'SuperAdmin','$2y$12$a7IpfnoE3mr39wiUGl0XsOwDb.jIjnqKrwpBEZpEGC4e2jjS7vmIu',7,NULL),(6,'john','$2y$10$PUV8iD4AAlj48wgHiFgeDunmzPiEZoI3i/w9.WTYVMSNArxSWLMQW',8,NULL);
/*!40000 ALTER TABLE `staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subjects` (
  `id_subjects` int(11) NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(45) DEFAULT NULL,
  `date_created` datetime DEFAULT NULL,
  PRIMARY KEY (`id_subjects`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (1,'computing','2026-01-19 20:31:44'),(2,'history','2026-01-19 20:31:52'),(3,'science','2026-01-20 00:11:55');
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-22 12:00:27
