-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: localhost    Database: pet_shop
-- ------------------------------------------------------
-- Server version	8.0.42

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
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `ADMIN_ID` int NOT NULL AUTO_INCREMENT,
  `SITE_NAME` varchar(100) DEFAULT NULL,
  `ADMIN_EMAIL` varchar(100) DEFAULT NULL,
  `ADMIN_PASSWORD` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ADMIN_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,'PettyPaw','maymyintzumaw114@gmail.com','114');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking` (
  `BID` int NOT NULL AUTO_INCREMENT,
  `CUS_ID` int DEFAULT NULL,
  `PET_ID` int DEFAULT NULL,
  `SERVICE_CATID` int DEFAULT NULL,
  `BOOKING_DATE` datetime DEFAULT NULL,
  `BOOKING_PRICE` int DEFAULT NULL,
  PRIMARY KEY (`BID`),
  KEY `CUS_ID` (`CUS_ID`),
  KEY `PET_ID` (`PET_ID`),
  KEY `SERVICE_CATID` (`SERVICE_CATID`),
  CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`CUS_ID`) REFERENCES `customer` (`CUS_ID`),
  CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`PET_ID`) REFERENCES `pet` (`PET_ID`),
  CONSTRAINT `booking_ibfk_3` FOREIGN KEY (`SERVICE_CATID`) REFERENCES `service_cat` (`SERVICE_CATID`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking`
--

LOCK TABLES `booking` WRITE;
/*!40000 ALTER TABLE `booking` DISABLE KEYS */;
INSERT INTO `booking` VALUES (4,1,7,3,'2025-07-10 00:00:00',600);
/*!40000 ALTER TABLE `booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer` (
  `CUS_ID` int NOT NULL AUTO_INCREMENT,
  `CUS_NAME` varchar(100) DEFAULT NULL,
  `CUS_PASSWORD` varchar(100) DEFAULT NULL,
  `CUS_EMAIL` varchar(100) DEFAULT NULL,
  `CUS_PHNO` int DEFAULT NULL,
  `CUS_ADDRESS` varchar(100) DEFAULT NULL,
  `ROLE` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`CUS_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer`
--

LOCK TABLES `customer` WRITE;
/*!40000 ALTER TABLE `customer` DISABLE KEYS */;
INSERT INTO `customer` VALUES (1,'CHRIS','9098','CHRIS12@GMAIL.COM',998767567,'YANDON',NULL),(3,'Jhon','333','jhon333@gmail.com',97656445,'mandalay   ',NULL),(4,'CHRIS','9795','CHRIS12@GMAIL.COM',998788567,'YANDON',NULL),(8,'SIRI','9988','SIRI@gmail.com',97656445,'SHAN',NULL),(9,'may','114114may','maumyintzumaw114@gmail.com',976948846,'yangon','user'),(10,'may12','114114','maumyintzumaw114@gmail.com',976948846,'yangon','Admin'),(11,'may','11111111','maumyintzumaw114@gmail.com',976948846,'yangon','user');
/*!40000 ALTER TABLE `customer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_details` (
  `OD_ID` int NOT NULL AUTO_INCREMENT,
  `ORDER_ID` int DEFAULT NULL,
  `CUS_NAME` int DEFAULT NULL,
  `PRODUCT_NAME` int DEFAULT NULL,
  `PET_NAME` int DEFAULT NULL,
  `SERVICE` int NOT NULL,
  `QTY` int DEFAULT NULL,
  `PRODUCT_AMOUNT` int DEFAULT NULL,
  PRIMARY KEY (`OD_ID`),
  KEY `ORDER_ID` (`ORDER_ID`),
  KEY `CUS_NAME` (`CUS_NAME`),
  KEY `PRODUCT_NAME` (`PRODUCT_NAME`),
  KEY `PET_NAME` (`PET_NAME`),
  KEY `SERVICE` (`SERVICE`),
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`ORDER_ID`) REFERENCES `orders` (`ORDER_ID`),
  CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`CUS_NAME`) REFERENCES `customer` (`CUS_ID`),
  CONSTRAINT `order_details_ibfk_3` FOREIGN KEY (`PRODUCT_NAME`) REFERENCES `product` (`PRODUCT_ID`),
  CONSTRAINT `order_details_ibfk_4` FOREIGN KEY (`PET_NAME`) REFERENCES `pet` (`PET_ID`),
  CONSTRAINT `order_details_ibfk_5` FOREIGN KEY (`SERVICE`) REFERENCES `service` (`SERVICE_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_details`
--

LOCK TABLES `order_details` WRITE;
/*!40000 ALTER TABLE `order_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `ORDER_ID` int NOT NULL AUTO_INCREMENT,
  `ORDER_DATE` timestamp NULL DEFAULT NULL,
  `CUS_ID` int DEFAULT NULL,
  `TOTAL_AMOUNT` int DEFAULT NULL,
  PRIMARY KEY (`ORDER_ID`),
  KEY `CUS_ID` (`CUS_ID`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`CUS_ID`) REFERENCES `customer` (`CUS_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'2025-08-02 18:34:34',11,240),(2,'2025-08-02 18:40:21',11,240);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pet`
--

DROP TABLE IF EXISTS `pet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pet` (
  `PET_ID` int NOT NULL AUTO_INCREMENT,
  `PET_NAME` varchar(100) DEFAULT NULL,
  `PET_IMG` varchar(100) DEFAULT NULL,
  `PET_CAT` int DEFAULT NULL,
  `PET_GENDER` varchar(50) DEFAULT NULL,
  `PET_PRICE` int DEFAULT NULL,
  PRIMARY KEY (`PET_ID`),
  KEY `PET_CAT` (`PET_CAT`),
  CONSTRAINT `pet_ibfk_1` FOREIGN KEY (`PET_CAT`) REFERENCES `pet_cat` (`PET_CATID`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pet`
--

LOCK TABLES `pet` WRITE;
/*!40000 ALTER TABLE `pet` DISABLE KEYS */;
INSERT INTO `pet` VALUES (2,'MINNIE','CAT.JPG',2,'FEMALE',75),(7,'Garfield','cat5.jpeg',2,'male',80),(8,'Cutie','cat1.jpeg',2,'Female',80),(9,'Brownine','dog7.jpeg',1,'Male',80),(10,'Candy','dog bg red.jpeg',1,'Male',90);
/*!40000 ALTER TABLE `pet` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pet_cat`
--

DROP TABLE IF EXISTS `pet_cat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pet_cat` (
  `PET_CATID` int NOT NULL AUTO_INCREMENT,
  `PETCAT_NAME` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`PET_CATID`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pet_cat`
--

LOCK TABLES `pet_cat` WRITE;
/*!40000 ALTER TABLE `pet_cat` DISABLE KEYS */;
INSERT INTO `pet_cat` VALUES (1,'Dog'),(2,'Cat'),(5,'Rabbit');
/*!40000 ALTER TABLE `pet_cat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product` (
  `PRODUCT_ID` int NOT NULL AUTO_INCREMENT,
  `PRODUCT_NAME` varchar(100) DEFAULT NULL,
  `PRODUCT_IMG` varchar(225) DEFAULT NULL,
  `PRODUCT_CAT` int DEFAULT NULL,
  `PRODUCT_PRICE` int DEFAULT NULL,
  `PRODUCT_DET` varchar(100) DEFAULT NULL,
  `PET_CATID` int DEFAULT NULL,
  PRIMARY KEY (`PRODUCT_ID`),
  KEY `PRODUCT_CAT` (`PRODUCT_CAT`),
  KEY `PET_CATID` (`PET_CATID`),
  CONSTRAINT `PET_CATID` FOREIGN KEY (`PET_CATID`) REFERENCES `pet_cat` (`PET_CATID`),
  CONSTRAINT `product_ibfk_1` FOREIGN KEY (`PRODUCT_CAT`) REFERENCES `product_cat` (`PRODUCT_CATID`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
INSERT INTO `product` VALUES (6,'Dog Toy','squeaky plush rope dog toy.jpeg',3,15,'Squeaky plush rope dog toy',NULL),(7,'ONES','cat food.png',2,20,'Main ingredient salmon.',NULL),(10,'NGV','Dog Collar.jpeg',1,20,'Fashionable pink and white collar',NULL),(13,'Backpack','accessories1.webp',1,34,'Premium quality',NULL),(15,'Toothbrush','2 piezas unicolor de mascota Cepillo de dientes con Caja de almacenamiento.jpeg',1,20,'Orange ToothBrush with soft fibers.',NULL),(20,'whiskas ','CAT FOOD2.jpeg',2,20,'Chicken and Turkey mix proteins.',NULL),(21,'Bed','acc2.jpeg',1,20,'Soft and comfy for pets.',NULL),(22,'Lamp','cat food5.jpeg',2,21,'Rich in proteins.',NULL),(23,'Bed','cat food.png',2,20,'Rich in proteins.',NULL);
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_cat`
--

DROP TABLE IF EXISTS `product_cat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_cat` (
  `PRODUCT_CATID` int NOT NULL AUTO_INCREMENT,
  `PCAT_NAME` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`PRODUCT_CATID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_cat`
--

LOCK TABLES `product_cat` WRITE;
/*!40000 ALTER TABLE `product_cat` DISABLE KEYS */;
INSERT INTO `product_cat` VALUES (1,'Accessories'),(2,'Food'),(3,'Toys');
/*!40000 ALTER TABLE `product_cat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service`
--

DROP TABLE IF EXISTS `service`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service` (
  `SERVICE_ID` int NOT NULL AUTO_INCREMENT,
  `SERVICE_NAME` varchar(100) DEFAULT NULL,
  `SERVICE_CAT` int DEFAULT NULL,
  `SERVICE_PRICE` int DEFAULT NULL,
  PRIMARY KEY (`SERVICE_ID`),
  KEY `SERVICE_CAT` (`SERVICE_CAT`),
  CONSTRAINT `service_ibfk_1` FOREIGN KEY (`SERVICE_CAT`) REFERENCES `service_cat` (`SERVICE_CATID`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service`
--

LOCK TABLES `service` WRITE;
/*!40000 ALTER TABLE `service` DISABLE KEYS */;
INSERT INTO `service` VALUES (5,'Vaccination',3,5000),(16,NULL,6,400000),(17,NULL,9,39000);
/*!40000 ALTER TABLE `service` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_cat`
--

DROP TABLE IF EXISTS `service_cat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_cat` (
  `SERVICE_CATID` int NOT NULL AUTO_INCREMENT,
  `SCAT_NAME` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`SERVICE_CATID`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_cat`
--

LOCK TABLES `service_cat` WRITE;
/*!40000 ALTER TABLE `service_cat` DISABLE KEYS */;
INSERT INTO `service_cat` VALUES (3,'Vaccination'),(6,'Grooming'),(9,'Dental');
/*!40000 ALTER TABLE `service_cat` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-03 13:56:50
