-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: db_perpustakaan
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Current Database: `db_perpustakaan`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_perpustakaan` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_perpustakaan`;

--
-- Table structure for table `bukti_peminjaman`
--

DROP TABLE IF EXISTS `bukti_peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bukti_peminjaman` (
  `id_bukti` int NOT NULL AUTO_INCREMENT,
  `id_peminjaman` int NOT NULL,
  `kode_bukti` varchar(30) NOT NULL,
  `status_verifikasi` varchar(30) DEFAULT 'Belum Diverifikasi',
  `waktu_dibuat` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_bukti`),
  UNIQUE KEY `kode_bukti` (`kode_bukti`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bukti_peminjaman`
--

LOCK TABLES `bukti_peminjaman` WRITE;
/*!40000 ALTER TABLE `bukti_peminjaman` DISABLE KEYS */;
INSERT INTO `bukti_peminjaman` VALUES (4,8,'BKT-20261209-0008','Terverifikasi','2026-12-09 17:13:47'),(5,9,'BKT-20261209-0009','Terverifikasi','2026-12-09 17:13:58');
/*!40000 ALTER TABLE `bukti_peminjaman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `buku`
--

DROP TABLE IF EXISTS `buku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `buku` (
  `id_buku` int NOT NULL AUTO_INCREMENT,
  `judul_buku` varchar(125) NOT NULL,
  `kategori_buku` varchar(125) NOT NULL,
  `penerbit_buku` varchar(125) NOT NULL,
  `pengarang` varchar(125) NOT NULL,
  `tahun_terbit` varchar(125) NOT NULL,
  `isbn` int NOT NULL,
  `j_buku_baik` varchar(125) DEFAULT NULL,
  `j_buku_rusak` varchar(125) DEFAULT NULL,
  PRIMARY KEY (`id_buku`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `buku`
--

LOCK TABLES `buku` WRITE;
/*!40000 ALTER TABLE `buku` DISABLE KEYS */;
INSERT INTO `buku` VALUES (1,'pedoo 123','bokep jepang','','ungke jawa','2026',123121,'1','1'),(2,'cara membesarkan lolo','bokep jepang','','wadwdad','2026',12561232,'123','123');
/*!40000 ALTER TABLE `buku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `identitas`
--

DROP TABLE IF EXISTS `identitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `identitas` (
  `id_identitas` int NOT NULL AUTO_INCREMENT,
  `nama_app` varchar(50) NOT NULL,
  `alamat_app` text NOT NULL,
  `email_app` varchar(125) NOT NULL,
  `nomor_hp` char(50) NOT NULL,
  PRIMARY KEY (`id_identitas`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `identitas`
--

LOCK TABLES `identitas` WRITE;
/*!40000 ALTER TABLE `identitas` DISABLE KEYS */;
INSERT INTO `identitas` VALUES (1,'E - Perpus','JL. Parakan Saat No. 20A ','contact@e-perpus.com','0228298492');
/*!40000 ALTER TABLE `identitas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `kode_kategori` varchar(50) NOT NULL,
  `nama_kategori` varchar(125) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'KT-001','bokep jepang'),(2,'KT-002','bokep cina');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemberitahuan`
--

DROP TABLE IF EXISTS `pemberitahuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemberitahuan` (
  `id_pemberitahuan` int NOT NULL AUTO_INCREMENT,
  `isi_pemberitahuan` varchar(255) NOT NULL,
  `level_user` varchar(125) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pemberitahuan`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemberitahuan`
--

LOCK TABLES `pemberitahuan` WRITE;
/*!40000 ALTER TABLE `pemberitahuan` DISABLE KEYS */;
INSERT INTO `pemberitahuan` VALUES (1,'<i class=\'fa fa-exchange\'></i> #joshua Cun Telah meminjam Buku','Admin','Sudah dibaca'),(2,'<i class=\'fa fa-exchange\'></i> #joshua Cun Telah meminjam Buku','Admin','Sudah dibaca'),(3,'<i class=\'fa fa-repeat\'></i> #joshua Cun Telah mengembalikan Buku','Admin','Belum dibaca'),(4,'<i class=\'fa fa-repeat\'></i> #joshua Cun Telah mengembalikan Buku','Admin','Belum dibaca'),(5,'<i class=\'fa fa-exchange\'></i> #joshua Cun Telah meminjam Buku','Admin','Belum dibaca'),(6,'<i class=\'fa fa-exchange\'></i> #joshua Cun Telah meminjam Buku','Admin','Belum dibaca'),(7,'<i class=\'fa fa-repeat\'></i> #joshua Cun Telah mengembalikan Buku','Admin','Belum dibaca'),(8,'<i class=\'fa fa-repeat\'></i> #joshua Cun Telah mengembalikan Buku','Admin','Belum dibaca'),(9,'<i class=\'fa fa-exchange\'></i> #joshua Cun Telah meminjam Buku','Admin','Belum dibaca'),(10,'<i class=\'fa fa-exchange\'></i> #joshua Cun Telah meminjam Buku','Admin','Sudah dibaca'),(11,'<i class=\'fa fa-repeat\'></i> #joshua Cun Telah mengembalikan Buku','Admin','Belum dibaca'),(12,'<i class=\'fa fa-repeat\'></i> #joshua Cun Telah mengembalikan Buku','Admin','Belum dibaca'),(13,'<i class=\'fa fa-exchange\'></i> #joshua Cun Telah meminjam Buku','Admin','Belum dibaca'),(14,'<i class=\'fa fa-repeat\'></i> #joshua Cun 123 Telah mengembalikan Buku','Admin','Belum dibaca'),(15,'<i class=\'fa fa-exchange\'></i> #joshua Cun 123 Telah meminjam Buku','Admin','Belum dibaca'),(16,'<i class=\'fa fa-exchange\'></i> #joshua Cun 123 Telah meminjam Buku','Admin','Belum dibaca'),(17,'<i class=\'fa fa-repeat\'></i> #joshua Cun 123 Telah mengembalikan Buku','Admin','Belum dibaca'),(18,'<i class=\'fa fa-repeat\'></i> #joshua Cun 123 Telah mengembalikan Buku','Admin','Belum dibaca');
/*!40000 ALTER TABLE `pemberitahuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjaman`
--

DROP TABLE IF EXISTS `peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL AUTO_INCREMENT,
  `nama_anggota` varchar(125) NOT NULL,
  `judul_buku` varchar(125) NOT NULL,
  `tanggal_peminjaman` varchar(125) NOT NULL,
  `tanggal_pengembalian` varchar(50) DEFAULT NULL,
  `kondisi_buku_saat_dipinjam` varchar(125) DEFAULT NULL,
  `kondisi_buku_saat_dikembalikan` varchar(125) DEFAULT NULL,
  `denda` varchar(125) DEFAULT NULL,
  PRIMARY KEY (`id_peminjaman`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjaman`
--

LOCK TABLES `peminjaman` WRITE;
/*!40000 ALTER TABLE `peminjaman` DISABLE KEYS */;
INSERT INTO `peminjaman` VALUES (8,'joshua Cun 123','pedoo 123','09-12-2026','09-12-2026','Baik','Baik','Tidak ada'),(9,'joshua Cun 123','cara membesarkan lolo','09-12-2026','09-12-2026','Baik','Baik','Tidak ada');
/*!40000 ALTER TABLE `peminjaman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penerbit`
--

DROP TABLE IF EXISTS `penerbit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penerbit` (
  `id_penerbit` int NOT NULL AUTO_INCREMENT,
  `kode_penerbit` varchar(125) NOT NULL,
  `nama_penerbit` varchar(50) NOT NULL,
  `verif_penerbit` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`id_penerbit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penerbit`
--

LOCK TABLES `penerbit` WRITE;
/*!40000 ALTER TABLE `penerbit` DISABLE KEYS */;
/*!40000 ALTER TABLE `penerbit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengembalian`
--

DROP TABLE IF EXISTS `pengembalian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengembalian` (
  `id_pengembalian` int NOT NULL AUTO_INCREMENT,
  `nama_anggota` varchar(125) NOT NULL,
  `judul_buku` varchar(125) NOT NULL,
  `tanggal_pengembalian` varchar(125) NOT NULL,
  `tanggal_peminjaman` varchar(125) DEFAULT NULL,
  `kondisi_buku_saat_dipinjam` varchar(125) DEFAULT NULL,
  `denda` varchar(125) NOT NULL,
  `kondisi_buku_saat_dikembalikan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pengembalian`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengembalian`
--



--
-- Table structure for table `pesan`
--

DROP TABLE IF EXISTS `pesan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesan` (
  `id_pesan` int NOT NULL AUTO_INCREMENT,
  `penerima` varchar(50) NOT NULL,
  `pengirim` varchar(50) NOT NULL,
  `judul_pesan` varchar(50) NOT NULL,
  `isi_pesan` text NOT NULL,
  `status` varchar(50) NOT NULL,
  `tanggal_kirim` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pesan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesan`
--

LOCK TABLES `pesan` WRITE;
/*!40000 ALTER TABLE `pesan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pesan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `kode_user` varchar(25) NOT NULL,
  `nis` char(20) DEFAULT NULL,
  `fullname` varchar(125) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `alamat` varchar(225) DEFAULT NULL,
  `verif` varchar(50) DEFAULT NULL,
  `role` varchar(50) NOT NULL,
  `join_date` varchar(125) NOT NULL,
  `terakhir_login` varchar(125) DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'-','-','Administrator','admin','admin','-','-','Iya','Admin','04-05-2021','09-12-2026 ( 14:33:56 )'),(2,'AP001','12312312','joshua Cun 123','joshua','123','-','-','Tidak','Anggota','09-12-2026','09-12-2026 ( 16:30:27 )');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'db_perpustakaan'
--

--
-- Dumping routines for database 'db_perpustakaan'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09 18:09:52
