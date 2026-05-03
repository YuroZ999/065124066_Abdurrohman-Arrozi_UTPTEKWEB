-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.14.0.7165
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table audio_store.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `brand` varchar(80) NOT NULL,
  `category` enum('Earphone','Headphone','Speaker','Amplifier','Aksesoris') NOT NULL,
  `price` decimal(15,0) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `description` text,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table audio_store.products: ~10 rows (approximately)
INSERT INTO `products` (`id`, `name`, `brand`, `category`, `price`, `stock`, `description`, `image_url`, `created_at`, `updated_at`) VALUES
	(1, 'WH-1000XM5', 'Sony', 'Headphone', 4999000, 12, 'Headphone wireless noise-cancelling terbaik Sony. Driver 30mm, ANC industri terdepan, 30 jam baterai.', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(2, 'TWS Air Buds Pro', 'Samsung', 'Earphone', 1899000, 35, 'True Wireless Stereo dengan bass punchy dan koneksi Bluetooth 5.3 super stabil. IPX5 water resistant.', 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(3, 'Charge 5', 'JBL', 'Speaker', 2799000, 8, 'Speaker portable waterproof IP67 dengan PartyBoost. Baterai 20 jam, bisa charge smartphone via USB.', 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(4, 'SE215 Special Ed', 'Shure', 'Earphone', 1599000, 18, 'In-ear monitor profesional dengan sound isolasi luar biasa. Favorit musisi dan audio engineer.', 'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(5, 'HD 599', 'Sennheiser', 'Headphone', 2299000, 9, 'Open-back headphone audiophile dengan soundstage lebar. Cocok untuk mixing dan listening sesi panjang.', 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(6, 'FiiO K3', 'FiiO', 'Amplifier', 1250000, 14, 'DAC/Amp desktop kompak. Output 3.5mm + 4.4mm balanced. Cocok untuk drive headphone impedansi tinggi.', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(7, 'Cable OFC Silver', 'Letshuoer', 'Aksesoris', 299000, 50, 'Kabel upgrade OFC silver-plated 4-core. Konektor 3.5mm/4.4mm/2.5mm tersedia. Meningkatkan kejernihan suara.', 'https://images.unsplash.com/photo-1585792180666-f7347c490ee2?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(8, 'Buds 3 Pro', 'Xiaomi', 'Earphone', 999000, 45, 'TWS dengan ANC hybrid 3-mic, driver dynamic + planar. Sound signature balanced. LDAC supported.', 'https://images.unsplash.com/photo-1606841837239-c5a1a4a07af7?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(9, 'BT-W5', 'Creative', 'Amplifier', 850000, 20, 'Bluetooth USB audio transmitter. Mendukung aptX Adaptive & LDAC. Sambungkan headphone kabel ke TV/PS5.', 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05'),
	(10, 'Carry Case Premium', 'Generic', 'Aksesoris', 149000, 80, 'Hard case pelindung earphone/IEM premium. Material EVA tahan banting. Tersedia berbagai ukuran.', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400', '2026-05-02 12:52:05', '2026-05-02 12:52:05');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
