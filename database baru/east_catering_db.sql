-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2025 at 02:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `east_catering_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `whatsapp_number` varchar(25) NOT NULL,
  `event_type` varchar(100) NOT NULL,
  `guest_count` int(11) NOT NULL,
  `event_date` date NOT NULL,
  `address` text NOT NULL,
  `status` varchar(50) DEFAULT 'Baru',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `full_name`, `whatsapp_number`, `event_type`, `guest_count`, `event_date`, `address`, `status`, `created_at`) VALUES
(1, 'Aisyah Mukti Pratiwi', '900909', 'Rapat Kantor', 20, '2025-08-28', 'ijjiji', 'dikonfirmasi', '2025-08-05 01:45:40'),
(2, 'mmm', 'jkj', 'Rapat Kantor', 20, '2025-08-20', 'jknk', 'dikonfirmasi', '2025-08-05 01:59:32'),
(3, 'nis', '900909', 'Rapat Kantor', 20, '2025-08-21', 'hhuyuyu', 'dikonfirmasi', '2025-08-05 02:37:29'),
(4, 'Aisyah Mukti Pratiwi', '900909', 'Syukuran', 22, '2025-08-12', 'jjjj', 'dikonfirmasi', '2025-08-05 02:50:03'),
(5, 'jarjit', '0896756454', 'Rapat Kantor', 20, '2025-08-27', 'jkrt', 'pending', '2025-08-05 06:46:42'),
(6, 'Aisyah Mukti Pratiwi', '0896756454', 'Syukuran', 22, '2025-08-19', 'jkarta', 'pending', '2025-08-08 05:25:41'),
(7, 'Aisyah Mukti Pratiwi', '900909', 'Syukuran', 22, '2025-08-27', 'bekasi', 'Pending', '2025-08-08 05:43:03'),
(8, 'Aisyah Mukti Pratiwi', '900909', 'Syukuran', 21, '2025-08-20', 'bekasi', 'Pending', '2025-08-08 05:44:25'),
(9, 'aisyah', '0828287282', 'Syukuran', 22, '2025-08-29', 'Jakarta', 'Pending', '2025-08-08 07:23:58'),
(10, 'Aisyah', '0896756454', 'Rapat Kantor', 21, '2025-08-27', 'bekasi', 'Pending', '2025-08-08 07:26:57'),
(11, 'asyh', '0896756454', 'Ulang Tahun', 22, '2025-08-26', 'tanggerang', 'Pending', '2025-08-08 07:34:50'),
(12, 'siti', '900909', 'Pernikahan', 300, '2025-08-20', 'bandung', 'Pending', '2025-08-08 08:00:53'),
(13, 'Aisyah Mukti', '0896756454', 'Lainnya', 300, '2025-08-28', 'depok', 'Pending', '2025-08-08 08:11:17'),
(14, 'Aisyah Mukti Pratiwi', '0896756454', 'Ulang Tahun', 300, '2025-08-20', 'bali', 'Pending', '2025-08-08 08:31:48'),
(15, 'jarjit', '900909', 'Ulang Tahun', 20, '2025-08-22', 'kualalumpur', 'Pending', '2025-08-08 11:39:02');

-- --------------------------------------------------------

--
-- Table structure for table `booking_details`
--

CREATE TABLE `booking_details` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_details`
--

INSERT INTO `booking_details` (`id`, `booking_id`, `product_name`, `price`, `qty`, `subtotal`) VALUES
(1, 1, 'Paket Bronze', 29000, 1, 29000),
(2, 1, 'Paket Silver', 35000, 1, 35000),
(3, 1, 'Paket Gold', 45000, 1, 45000),
(4, 2, 'Paket Bronze', 29000, 1, 29000),
(5, 3, 'Paket Bronze', 29000, 1, 29000),
(6, 4, 'Paket Bronze', 29000, 2, 58000),
(7, 4, 'Paket Silver', 35000, 2, 70000),
(8, 5, 'Paket Bronze', 29000, 1, 29000),
(9, 6, 'Paket Bronze', 29000, 1, 29000),
(10, 7, 'Paket Bronze', 29000, 1, 29000),
(11, 7, 'Paket Silver', 35000, 1, 35000),
(12, 7, 'Bakso', 1200000, 1, 1200000),
(13, 7, 'Dompet Kartu', 850000, 1, 850000),
(14, 8, 'Paket Bronze', 29000, 1, 29000),
(15, 8, 'Siomay', 1200000, 1, 1200000),
(16, 8, 'Dompet Kartu', 850000, 1, 850000),
(17, 9, 'Paket Bronze', 29000, 2, 58000),
(18, 9, 'Dompet Kartu', 850000, 1, 850000),
(19, 9, 'Siomay', 1200000, 1, 1200000),
(20, 10, 'Paket Bronze', 29000, 9, 261000),
(21, 10, 'Bakso', 1200000, 4, 4800000),
(22, 10, 'Dompet Kartu', 850000, 4, 3400000),
(23, 11, 'Paket Bronze', 29000, 1, 29000),
(24, 11, 'Paket Silver', 35000, 1, 35000),
(25, 11, 'Bakso', 1200000, 1, 1200000),
(26, 11, 'Dompet Kartu', 850000, 1, 850000),
(27, 12, 'Paket Bronze', 29000, 300, 8700000),
(28, 12, 'Paket Silver', 35000, 300, 10500000),
(29, 13, 'Paket Bronze (Min. 300 Pax)', 29000, 300, 8700000),
(30, 13, 'Paket Silver (Min. 300 Pax)', 35000, 300, 10500000),
(31, 13, 'Siomay', 1200000, 1, 1200000),
(32, 13, 'Dompet Kartu', 850000, 1, 850000),
(33, 14, 'Paket Bronze (Min. 300 Pax)', 29000, 300, 8700000),
(34, 14, 'Paket Silver (Min. 300 Pax)', 35000, 300, 10500000),
(35, 14, 'Bakso', 1200000, 1, 1200000),
(36, 15, 'Paket Bronze (Min. 300 Pax)', 29000, 300, 8700000);

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `item_details` text DEFAULT NULL,
  `price` decimal(10,0) NOT NULL,
  `price_type` varchar(20) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `category`, `name`, `description`, `item_details`, `price`, `price_type`, `image_url`) VALUES
(1, 'catering', 'Paket Bronze (Min. 300 Pax)', 'Pilihan cerdas untuk memastikan tamu Anda puas dengan anggaran yang aman.', 'Nasi Putih,Olahan Ayam,Mie Goreng Tek-Tek,Olahan Sup / Sayur,Kerupuk Udang,Buah Potong,Softdrink,Air Mineral', 29000, 'pax', 'images/1754641239_29ku.png'),
(2, 'catering', 'Paket Silver (Min. 300 Pax)', 'Pilihan populer yang menghadirkan lebih banyak variasi rasa.', 'Nasi Putih,Olahan Ayam,Mie Goreng Tek-Tek,Olahan Rolade,Olahan Sup / Sayur,Kerupuk Udang,Buah Potong,Puding,Softdrink,Air Mineral', 35000, 'pax', 'images/1754641265_35ku.png'),
(3, 'catering', 'Paket Gold (Min. 300 Pax)', 'Paket premium untuk memukau para tamu dan mengangkat citra acara Anda.', 'Nasi Putih,Olahan Ayam,Mie Goreng Tek-Tek,Olahan Daging,Olahan Sup / Sayur,Kerupuk Udang,Buah Potong,Puding,Softdrink,Air Mineral', 45000, 'pax', 'images/1754641178_45ku.png'),
(4, 'gubukan', 'Siomay', 'Siomay ikan lembut disajikan dengan bumbu kacang spesial.', NULL, 1200000, '100 porsi', 'images/somay.png'),
(5, 'gubukan', 'Bakso', 'Disajikan dengan kaldu sapi gurih, lengkap dengan mie dan sambal.', NULL, 1200000, '100 porsi', 'images/bakso.png'),
(6, 'souvenir', 'Dompet Kartu', 'Dompet kartu simpel dan fungsional sebagai kenang-kenangan.', '', 850000, '100 pcs', 'images/1754641305_dompet.png'),
(7, 'catering', 'Black Peppercorn Saucemmmm.', 'hjghgjhh', 'jgjhj', 7676787, 'uiyuyu', 'images/1754327232_image2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `customer_name`, `comment`, `status`, `created_at`) VALUES
(3, 'tuti', 'kxskxj', 'Sudah Dikonfirmasi', '2025-08-08 01:25:52'),
(4, 'tika', 'nbjjb', 'Belum Dikonfirmasi', '2025-08-08 01:39:43'),
(5, 'lisa', 'jxjsjxs', 'Sudah Dikonfirmasi', '2025-08-08 01:42:38'),
(6, 'nila', 'nbhb', 'Belum Dikonfirmasi', '2025-08-08 01:43:29'),
(7, 'dina', 'hhh', 'Belum Dikonfirmasi', '2025-08-08 01:45:46'),
(8, 'bina', 'nn', 'Sudah Dikonfirmasi', '2025-08-08 01:47:39'),
(9, 'cika', 'jsxjs', 'Belum Dikonfirmasi', '2025-08-08 01:48:35'),
(10, 'siti', 'jhjhj', 'Sudah Dikonfirmasi', '2025-08-08 01:52:08'),
(11, 'dinda', 'hebdhebdh', 'Belum Dikonfirmasi', '2025-08-08 02:03:36'),
(12, 'susanti', 'cncf', 'Belum Dikonfirmasi', '2025-08-08 02:08:17'),
(13, 'sabil', 'uuyuyun', 'Sudah Dikonfirmasi', '2025-08-08 02:37:47'),
(14, 'bina', 'nbnb', 'Sudah Dikonfirmasi', '2025-08-08 08:33:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_details`
--
ALTER TABLE `booking_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `booking_details`
--
ALTER TABLE `booking_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_details`
--
ALTER TABLE `booking_details`
  ADD CONSTRAINT `booking_details_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
