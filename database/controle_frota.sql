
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

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `controle_frota` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `controle_frota`;
DROP TABLE IF EXISTS `aeroporto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aeroporto` (
  `id_aeroporto` int NOT NULL AUTO_INCREMENT,
  `nome_aeroporto` varchar(100) NOT NULL,
  `codigo_iata` varchar(3) NOT NULL,
  `cidade` varchar(100) NOT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `pais` varchar(50) NOT NULL,
  PRIMARY KEY (`id_aeroporto`),
  UNIQUE KEY `codigo_iata` (`codigo_iata`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `aeroporto` WRITE;
/*!40000 ALTER TABLE `aeroporto` DISABLE KEYS */;
INSERT INTO `aeroporto` VALUES (1,'Aeroporto de Congonhas','CGH','São Paulo','São Paulo','Brasil'),(2,'Aeroporto Internacional de Brasília','BSB','Brasília','Distrito Federal','Brasil'),(3,'Aeroporto Internacional do Galeão','GIG','Rio de Janeiro','Rio de Janeiro','Brasil'),(4,'Aeroporto Internacional de Confins','CNF','Belo Horizonte','Minas Gerais','Brasil'),(5,'Aeroporto Internacional de Viracopos','VCP','Campinas','São Paulo','Brasil'),(6,'Aeroporto Internacional do Recife','REC','Recife','Pernambuco','Brasil'),(7,'Aeroporto Internacional de Porto Alegre','POA','Porto Alegre','Rio Grande do Sul','Brasil'),(8,'Aeroporto Internacional de Fortaleza','FOR','Fortaleza','Ceará','Brasil'),(9,'Aeroporto Internacional de Curitiba','CWB','São José dos Pinhais','Paraná','Brasil');
/*!40000 ALTER TABLE `aeroporto` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `avioes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `avioes` (
  `id_avioes` int NOT NULL AUTO_INCREMENT,
  `prefixo` varchar(10) NOT NULL,
  `nome_avioes` varchar(100) NOT NULL,
  `descricao_avioes` varchar(255) DEFAULT NULL,
  `capacidade` int NOT NULL,
  `status_avioes` varchar(30) NOT NULL,
  `id_categoria` int NOT NULL,
  PRIMARY KEY (`id_avioes`),
  UNIQUE KEY `prefixo` (`prefixo`),
  KEY `id_categoria` (`id_categoria`),
  CONSTRAINT `avioes_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `avioes` WRITE;
/*!40000 ALTER TABLE `avioes` DISABLE KEYS */;
INSERT INTO `avioes` VALUES (1,'PR-GXA','Boeing 737-800','Jato de corredor único, muito usado em rotas nacionais',186,'Ativo',1),(2,'PR-GXB','Boeing 737-800','Jato de corredor único, muito usado em rotas nacionais',186,'Ativo',1),(3,'PS-DRM','Boeing 787-9 Dreamliner','Jato de longo alcance e alta tecnologia',296,'Ativo',1),(4,'PS-ALA','Airbus A350-1000','Jato moderno para voos intercontinentais',350,'Em Manutenção',1),(5,'PR-ATR','ATR 72-600','Turboélice regional usado em rotas do interior',70,'Ativo',2),(6,'PR-DSH','Dash 8-Q400','Turboélice regional de alta velocidade',78,'Em Manutenção',2),(7,'PR-CGA','Airbus A330-200F','Cargueiro moderno para rotas internacionais',0,'Ativo',3),(8,'PR-CGB','Boeing 747-8F','Um dos maiores cargueiros do mundo',0,'Ativo',3);
/*!40000 ALTER TABLE `avioes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categoria` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nome_categoria` varchar(100) NOT NULL,
  `descricao_categoria` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES (1,'Comercial Jato','Aviões a jato para voos de passageiros'),(2,'Regional Turboélice','Aeronaves menores para pistas curtas e voos regionais'),(3,'Carga','Aeronaves adaptadas exclusivamente para transporte de mercadorias');
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `manutencao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manutencao` (
  `id_manutencao` int NOT NULL AUTO_INCREMENT,
  `data_manutencao` datetime NOT NULL,
  `descricao_manutencao` varchar(255) DEFAULT NULL,
  `tipo` varchar(30) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `id_avioes` int NOT NULL,
  PRIMARY KEY (`id_manutencao`),
  KEY `id_avioes` (`id_avioes`),
  CONSTRAINT `manutencao_ibfk_1` FOREIGN KEY (`id_avioes`) REFERENCES `avioes` (`id_avioes`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `manutencao` WRITE;
/*!40000 ALTER TABLE `manutencao` DISABLE KEYS */;
INSERT INTO `manutencao` VALUES (1,'2026-10-20 08:00:00','Troca dos pneus do trem de pouso principal','Corretiva','Concluída',1),(2,'2026-10-25 22:00:00','Revisão obrigatória de 500 horas de voo dos motores','Preventiva','Em Andamento',4),(3,'2026-10-26 16:00:00','Troca das hastes, molas e conjuntos do trem de pouso','Corretiva','Concluída',8),(4,'2026-10-28 14:00:00','Inspeção da turbina e manutenção da câmara de combustão','Preventiva','Em Andamento',6);
/*!40000 ALTER TABLE `manutencao` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `passagem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `passagem` (
  `id_passagem` int NOT NULL AUTO_INCREMENT,
  `data_compra` datetime NOT NULL,
  `status_compra` varchar(30) DEFAULT NULL,
  `assento` varchar(10) DEFAULT NULL,
  `valor_passagem` decimal(10,2) DEFAULT NULL,
  `id_usuario` int NOT NULL,
  `id_voo` int NOT NULL,
  PRIMARY KEY (`id_passagem`),
  UNIQUE KEY `id_voo` (`id_voo`,`assento`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `passagem_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  CONSTRAINT `passagem_ibfk_2` FOREIGN KEY (`id_voo`) REFERENCES `voo` (`id_voo`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `passagem` WRITE;
/*!40000 ALTER TABLE `passagem` DISABLE KEYS */;
INSERT INTO `passagem` VALUES (1,'2026-10-20 10:15:00','Confirmada','12A',489.90,3,1),(2,'2026-10-20 10:20:00','Confirmada','12B',489.90,4,1),(3,'2026-10-22 15:00:00','Reservada','03C',459.90,5,2),(4,'2026-10-23 09:30:00','Confirmada','18F',699.90,6,3),(5,'2026-10-24 11:00:00','Cancelada',NULL,689.90,7,4),(6,'2026-10-25 20:00:00','Confirmada','07A',329.90,8,5),(7,'2026-10-26 08:45:00','Reservada','22K',899.90,9,6),(8,'2026-10-15 14:00:00','Confirmada','05A',299.90,3,7),(9,'2026-10-18 16:30:00','Cancelada',NULL,289.90,4,8),(10,'2026-12-01 15:10:47','Confirmada','15D',489.90,3,1),(11,'2026-12-03 10:41:10','Cancelada',NULL,459.90,10,2),(12,'2026-12-03 10:41:29','Confirmada','04D',689.90,10,4);
/*!40000 ALTER TABLE `passagem` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nome_usuario` varchar(100) NOT NULL,
  `email_usuario` varchar(100) NOT NULL,
  `senha_usuario` varchar(255) NOT NULL,
  `perfil` varchar(50) NOT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `email_usuario` (`email_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (1,'Dorival Camara Filho','dorival@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Administrador'),(2,'Gustavo','gustavo@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Administrador'),(3,'Felipe Mazalli','felipe@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Cliente'),(4,'Murilo Souza','murilo@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Cliente'),(5,'David Peres','david@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Cliente'),(6,'Lucas Henrique','lucas@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Cliente'),(7,'Davi Neris','neris@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Cliente'),(8,'Pietro Marques','pietro@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Cliente'),(9,'Heder Souza','heder@gmail.com','$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC','Cliente'),(10,'Joel Sena ','joel@gmail.com','$2y$10$8PFcm6XM.rTrWRZdjB9MX.So7NhQkO2y46ocQz4//B/ZqZIIYbdHi','Cliente');
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `voo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `voo` (
  `id_voo` int NOT NULL AUTO_INCREMENT,
  `codigo_voo` varchar(10) NOT NULL,
  `id_origem` int NOT NULL,
  `id_destino` int NOT NULL,
  `data_partida` datetime NOT NULL,
  `data_chegada` datetime NOT NULL,
  `preco_voo` decimal(10,2) NOT NULL,
  `status_voo` varchar(30) NOT NULL,
  `id_avioes` int NOT NULL,
  PRIMARY KEY (`id_voo`),
  UNIQUE KEY `codigo_voo` (`codigo_voo`),
  KEY `id_origem` (`id_origem`),
  KEY `id_destino` (`id_destino`),
  KEY `id_avioes` (`id_avioes`),
  CONSTRAINT `voo_ibfk_1` FOREIGN KEY (`id_origem`) REFERENCES `aeroporto` (`id_aeroporto`),
  CONSTRAINT `voo_ibfk_2` FOREIGN KEY (`id_destino`) REFERENCES `aeroporto` (`id_aeroporto`),
  CONSTRAINT `voo_ibfk_3` FOREIGN KEY (`id_avioes`) REFERENCES `avioes` (`id_avioes`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `voo` WRITE;
/*!40000 ALTER TABLE `voo` DISABLE KEYS */;
INSERT INTO `voo` VALUES (1,'JC1001',1,2,'2026-12-15 07:00:00','2026-12-15 08:45:00',489.90,'Programado',1),(2,'JC1002',2,1,'2026-12-15 10:00:00','2026-12-15 11:45:00',459.90,'Programado',1),(3,'JC2001',3,6,'2026-12-22 09:00:00','2026-12-22 12:00:00',699.90,'Programado',2),(4,'JC2002',6,3,'2026-12-22 14:00:00','2026-12-22 17:00:00',689.90,'Programado',2),(5,'JC3001',5,4,'2027-01-10 13:00:00','2027-01-10 14:10:00',329.90,'Programado',5),(6,'JC4001',3,8,'2027-01-22 22:00:00','2027-01-23 01:30:00',899.90,'Programado',3),(7,'JC5001',9,1,'2026-10-25 18:00:00','2026-10-25 19:00:00',299.90,'Concluído',2),(8,'JC5002',1,9,'2026-10-26 08:00:00','2026-10-26 09:00:00',289.90,'Cancelado',1);
/*!40000 ALTER TABLE `voo` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

