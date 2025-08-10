/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.11-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: controlstockadmin-v1
-- ------------------------------------------------------
-- Server version	10.11.11-MariaDB-0+deb12u1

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
-- Table structure for table `modulos`
--

DROP TABLE IF EXISTS `modulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `modulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `icono` varchar(50) DEFAULT NULL,
  `url_base` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `ubicacion` smallint(6) NOT NULL DEFAULT 0,
  `orden` smallint(6) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modulos`
--

LOCK TABLES `modulos` WRITE;
/*!40000 ALTER TABLE `modulos` DISABLE KEYS */;
INSERT INTO `modulos` VALUES
(3,'Configuración','Opciones avanzadas de sistema','bi-gear','/modules/config/settings.php',1,1,0),
(7,'Ventas','','bi-cart','',1,0,0),
(8,'Localidades','Localidades y provincias','bi-geo-alt','',1,0,0),
(9,'Clientes','Administracion de clientes','bi-person-lines-fill','',1,0,0),
(10,'Productos','Administracion de productos','bi-box-seam','',1,0,0),
(11,'Operaciones','','bi-truck-flatbed','',1,0,0),
(12,'Envios','','bi-cart-check','',1,0,10),
(13,'Notificaciones','','bi-exclamation-triangle','',1,1,0),
(14,'Mi perfil','','bi-person-circle','',1,1,0),
(15,'Organigrama','','bi-diagram-3','',1,1,5);
/*!40000 ALTER TABLE `modulos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perfiles`
--

DROP TABLE IF EXISTS `perfiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perfiles`
--

LOCK TABLES `perfiles` WRITE;
/*!40000 ALTER TABLE `perfiles` DISABLE KEYS */;
INSERT INTO `perfiles` VALUES
(1,'Administrador','Acceso total'),
(3,'Usuario','Acceso limitado');
/*!40000 ALTER TABLE `perfiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permisos_submodulos`
--

DROP TABLE IF EXISTS `permisos_submodulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permisos_submodulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `perfil_id` int(11) DEFAULT NULL,
  `submodulo_id` int(11) DEFAULT NULL,
  `puede_ver` tinyint(1) DEFAULT 1,
  `puede_editar` tinyint(1) DEFAULT 0,
  `puede_eliminar` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=170 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permisos_submodulos`
--

LOCK TABLES `permisos_submodulos` WRITE;
/*!40000 ALTER TABLE `permisos_submodulos` DISABLE KEYS */;
INSERT INTO `permisos_submodulos` VALUES
(114,3,5,1,0,0),
(115,3,6,0,1,0),
(116,3,7,1,0,0),
(117,3,9,1,0,0),
(118,3,19,1,0,0),
(119,3,20,0,1,0),
(156,1,24,1,1,1),
(157,1,22,1,1,1),
(158,1,5,1,1,1),
(159,1,6,1,1,1),
(160,1,7,1,1,1),
(161,1,8,1,1,1),
(162,1,9,1,1,1),
(163,1,23,1,1,1),
(164,1,21,1,1,1),
(165,1,26,1,1,1),
(166,1,25,1,1,1),
(167,1,27,1,1,1),
(168,1,19,1,1,1),
(169,1,20,1,1,1);
/*!40000 ALTER TABLE `permisos_submodulos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `submodulos`
--

DROP TABLE IF EXISTS `submodulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `submodulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `modulo_id` int(11) DEFAULT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `icono` varchar(50) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submodulos`
--

LOCK TABLES `submodulos` WRITE;
/*!40000 ALTER TABLE `submodulos` DISABLE KEYS */;
INSERT INTO `submodulos` VALUES
(5,3,'Gestión de Módulos','Alta y edición de módulos','bi-box','/modules/modulos/modulos.php',1),
(6,3,'Gestión de Submódulos','Alta y vinculación de submódulos','bi-boxes','/modules/submodulos/submodulos.php',1),
(7,3,'Perfiles','Administrar perfiles del sistema','bi-person-badge','/modules/perfiles/perfiles.php',1),
(8,3,'Permisos por Submódulo','Asignar visibilidad y edición','bi-shield-lock','/modules/permisos/permisos.php',1),
(9,3,'Usuarios del sistema','Alta y asignación de perfiles','bi-person-plus','/modules/usuarios/usuarios.php',1),
(19,7,'Listado de ventas','listado de ventas gral','bi-boxes','/modules/ventas/ventas.php',1),
(20,7,'Ventas Totales','','bi-graph-up-arrow','/modules/ventas-totales/ventas-totales.php',1),
(21,8,'Localidades','Provincias y localidades','bi-geo-alt-fill','/modules/localidades/localidades.php',1),
(22,9,'Tipos de clientes','Tipos de clientes','bi-sliders','/modules/clientes/tipos-clientes.php',1),
(23,12,'Adm. Envios','Administracion de envios','bi-basket-fill','/modules/envios/envios.php',1),
(24,9,'Clientes','Adm. clientes','bi-people','/modules/clientes/clientes.php',1),
(25,13,'Notificaciones','','bi-bell','/modules/notificaciones/notificaciones.php',1),
(26,14,'Editar perfil','','bi-person-gear','/modules/mi-perfil/mi-perfil.php',1),
(27,15,'Area Sistemas','','bi-pc-display','/modules/organigrama/organigrama.php',1);
/*!40000 ALTER TABLE `submodulos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `perfil_id` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES
(1,'Administrador','admin@clearcode.local','admin','$2y$10$mbK7vkUsL6jioNntamZ91OMNmQ4wVvmalLMn.w9lmunlP8ZwKC/Di',1,1,'2025-07-21 06:10:29'),
(2,'user1','user1@user1.com','user1','$2y$10$qmYDtCrXqBcAwLPzRhEuZ.G0sstpEjn8AFvno9XNYCea2tDeYqRUW',3,1,'2025-08-01 12:53:28');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-09  2:55:27
