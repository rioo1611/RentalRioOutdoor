-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: toko_online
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
-- Table structure for table `alat_outdoor`
--

DROP TABLE IF EXISTS `alat_outdoor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alat_outdoor` (
  `id_alat` int unsigned NOT NULL AUTO_INCREMENT,
  `id_kategori` int unsigned NOT NULL,
  `nama_alat` varchar(120) NOT NULL,
  `harga_per_hari` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `status` varchar(30) NOT NULL DEFAULT 'Tersedia',
  PRIMARY KEY (`id_alat`),
  KEY `alat_outdoor_id_kategori_foreign` (`id_kategori`),
  CONSTRAINT `alat_outdoor_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alat_outdoor`
--

LOCK TABLES `alat_outdoor` WRITE;
/*!40000 ALTER TABLE `alat_outdoor` DISABLE KEYS */;
INSERT INTO `alat_outdoor` VALUES (1,1,'Tenda Dome Waterproof Kapasitas 4 Orang',55000,6,'Tersedia'),(2,1,'Tenda Ultralight Double Layer 2P',40000,5,'Tersedia'),(3,1,'Flysheet Anti UV 3x4 Meter + Tiang',25000,8,'Tersedia'),(4,2,'Carrier Arei Montana 60L + Raincover',35000,7,'Tersedia'),(5,2,'Daypack Summit 25L Waterproof',20000,10,'Tersedia'),(6,3,'Sleeping Bag Polar Bulu Hangat',18000,12,'Tersedia'),(7,3,'Matras Foil Aluminium Thermal',8000,15,'Tersedia'),(8,3,'Hammock Double + Tali Webbing',15000,0,'Habis'),(9,4,'Kompor Portable Mini Windproof',15000,9,'Tersedia'),(10,4,'Nesting Cooking Set 3 Susun',15000,8,'Tersedia'),(11,5,'Headlamp LED Rechargeable 800 Lumens',12000,14,'Tersedia'),(12,5,'Lampu Tenda Camping Solar & USB',10000,11,'Tersedia');
/*!40000 ALTER TABLE `alat_outdoor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_penyewaan`
--

DROP TABLE IF EXISTS `detail_penyewaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_penyewaan` (
  `id_detail` int unsigned NOT NULL AUTO_INCREMENT,
  `id_sewa` int unsigned NOT NULL,
  `id_alat` int unsigned NOT NULL,
  `jumlah` int NOT NULL,
  `subtotal` int NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `detail_penyewaan_id_sewa_foreign` (`id_sewa`),
  KEY `detail_penyewaan_id_alat_foreign` (`id_alat`),
  CONSTRAINT `detail_penyewaan_id_alat_foreign` FOREIGN KEY (`id_alat`) REFERENCES `alat_outdoor` (`id_alat`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detail_penyewaan_id_sewa_foreign` FOREIGN KEY (`id_sewa`) REFERENCES `penyewaan` (`id_sewa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_penyewaan`
--

LOCK TABLES `detail_penyewaan` WRITE;
/*!40000 ALTER TABLE `detail_penyewaan` DISABLE KEYS */;
INSERT INTO `detail_penyewaan` VALUES (1,1,1,1,110000),(2,1,4,1,70000),(3,1,6,1,36000),(4,2,2,1,80000),(5,2,9,1,30000);
/*!40000 ALTER TABLE `detail_penyewaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id_kategori` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `kategori_nama_kategori_unique` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (4,'Alat Masak & Logistik'),(5,'Penerangan & Navigasi'),(3,'Sleeping Gear'),(2,'Tas Carrier & Daypack'),(1,'Tenda & Shelter');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'2026_12_03_000002_create_kategori_table',1),(3,'2026_12_03_000003_create_alat_outdoor_table',1),(4,'2026_12_03_000004_create_penyewaan_table',1),(5,'2026_12_03_000005_create_detail_penyewaan_table',1),(6,'2026_12_03_000006_create_pembayaran_table',1),(7,'2026_12_03_000007_create_pengembalian_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_bayar` int unsigned NOT NULL AUTO_INCREMENT,
  `id_sewa` int unsigned NOT NULL,
  `metode_bayar` varchar(50) NOT NULL,
  `bukti_bayar` varchar(255) NOT NULL,
  `status_bayar` varchar(50) NOT NULL DEFAULT 'Menunggu Verifikasi',
  PRIMARY KEY (`id_bayar`),
  UNIQUE KEY `pembayaran_id_sewa_unique` (`id_sewa`),
  CONSTRAINT `pembayaran_id_sewa_foreign` FOREIGN KEY (`id_sewa`) REFERENCES `penyewaan` (`id_sewa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,'Transfer Bank BCA','bukti_bayar/sample-bukti.svg','Terverifikasi'),(2,2,'QRIS','bukti_bayar/sample-bukti.svg','Menunggu Verifikasi');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengembalian`
--

DROP TABLE IF EXISTS `pengembalian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengembalian` (
  `id_kembali` int unsigned NOT NULL AUTO_INCREMENT,
  `id_sewa` int unsigned NOT NULL,
  `tgl_dikembalikan` date NOT NULL,
  `kondisi_alat` varchar(100) NOT NULL,
  `denda` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_kembali`),
  UNIQUE KEY `pengembalian_id_sewa_unique` (`id_sewa`),
  CONSTRAINT `pengembalian_id_sewa_foreign` FOREIGN KEY (`id_sewa`) REFERENCES `penyewaan` (`id_sewa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengembalian`
--

LOCK TABLES `pengembalian` WRITE;
/*!40000 ALTER TABLE `pengembalian` DISABLE KEYS */;
INSERT INTO `pengembalian` VALUES (1,1,'2026-12-23','Aman & Tepat Waktu',0);
/*!40000 ALTER TABLE `pengembalian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penyewaan`
--

DROP TABLE IF EXISTS `penyewaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penyewaan` (
  `id_sewa` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `tgl_sewa` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `total_harga` int NOT NULL,
  `foto_ktp` varchar(255) NOT NULL,
  `status_sewa` varchar(50) NOT NULL DEFAULT 'Menunggu Pembayaran',
  PRIMARY KEY (`id_sewa`),
  KEY `penyewaan_id_user_foreign` (`id_user`),
  CONSTRAINT `penyewaan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penyewaan`
--

LOCK TABLES `penyewaan` WRITE;
/*!40000 ALTER TABLE `penyewaan` DISABLE KEYS */;
INSERT INTO `penyewaan` VALUES (1,2,'2026-12-21','2026-12-23',216000,'ktp/sample-ktp.svg','Selesai'),(2,3,'2026-12-29','2026-12-31',110000,'ktp/sample-ktp.svg','Menunggu Verifikasi');
/*!40000 ALTER TABLE `penyewaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `role` enum('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin RioRental','admin@riorental.com','$2y$12$uhe.mdchcv5BBc7dSdP6LubeVNRMJRIiZPSZ280PZiaOiB71x6nd6','081234567890','admin'),(2,'Rio Saputra','rio@riorental.com','$2y$12$gD6KrETOcN5tVzZUl1W1b.FiIPiBU/YumQ5RmhG4WGpzfz4FuzhSq','081298765432','pelanggan'),(3,'Siti Nurhaliza','siti@riorental.com','$2y$12$yU82sUD9e4VjiQvoFQAuXeoYlrU18dRSADOmOuYj4ugHrZ0.9Ow36','085611223344','pelanggan');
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

-- Dump completed on 2026-12-28 11:52:13
