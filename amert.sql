-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 07:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `amert`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` text NOT NULL,
  `admin_username` text NOT NULL,
  `admin_password` varchar(255) DEFAULT NULL,
  `admin_email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_username`, `admin_password`, `admin_email`) VALUES
(1, 'Syafiq Adlan', '13ddt23f1051', 'syafiqpunya', 'syaadlan04@gmail.com'),
(2, 'Danish Hakimi', 'iamdanishakimi', '$2y$10$YP7lFf1xPTQt0gkg.GQCJeRWpUiC6e6Gx0Bpg2xfUhSqAc.Lw5xVW', 'danishhakimi524@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_ic` varchar(20) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `customer_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `customer_name`, `customer_ic`, `customer_phone`, `customer_address`, `created_at`) VALUES
(1, 'Iklil Farhan', '051126100243', '0155487795', 'Selangor', '2025-08-28 15:15:53'),
(2, 'Danish Hakimi', '050316060049', '0145494347', 'Kuala Ibai', '2025-08-28 15:24:18'),
(3, 'Fauziah Basok', '891026554875', '0168874459', 'Dungun', '2025-08-29 15:01:49'),
(4, 'Naqib Long', '08898874854', '0155548879', 'Paka', '2025-10-30 03:56:08'),
(5, 'Sayed Farhan', '050114110271', '01991827736', 'Bukit Tunggal', '2025-10-31 03:56:48'),
(6, 'Afiq Hakimi', '010212100011', '0134587710', 'Kuala Terengganu', '2025-10-31 04:00:45'),
(7, 'Nurul Izzah', '991210100522', '0172204477', 'Kota Bharu', '2025-10-31 04:00:45'),
(8, 'Aiman Haziq', '030324100155', '0187495521', 'Kuala Lumpur', '2025-10-31 04:00:45'),
(9, 'Siti Maisarah', '000512110923', '0163409288', 'Melaka', '2025-10-31 04:00:45'),
(10, 'Muhammad Danish', '041120060011', '0112156690', 'Dungun', '2025-10-31 04:00:45'),
(11, 'Faris Zhafran', '050316060040', '0192305578', 'Kuantan', '2025-10-31 04:00:45'),
(12, 'Alia Batrisyia', '070824110440', '0124859970', 'Johor Bahru', '2025-10-31 04:00:45'),
(13, 'Irfan Naufal', '030216100622', '0134579911', 'Kuala Ibai', '2025-10-31 04:00:45'),
(14, 'Sabrina Adila', '991210100733', '0194385512', 'Rawang', '2025-10-31 04:00:45'),
(15, 'Hafiz Aiman', '981220060055', '0176882011', 'Kuala Selangor', '2025-10-31 04:00:45'),
(16, 'Maisarah Huda', '000612101023', '0127788120', 'Shah Alam', '2025-10-31 04:00:45'),
(17, 'Syafiq Adlan', '050421101113', '0162409773', 'Marang', '2025-10-31 04:00:45'),
(18, 'Aina Qistina', '020715100911', '0112321419', 'Besut', '2025-10-31 04:00:45'),
(19, 'Farah Hanis', '031010100678', '0133109922', 'Seremban', '2025-10-31 04:00:45'),
(20, 'Hakim Ameer', '990102060111', '0195218080', 'Johor Bahru', '2025-10-31 04:00:45'),
(21, 'Siti Hajar', '001223100711', '0126510041', 'Pasir Mas', '2025-10-31 04:00:45'),
(22, 'Amirul Haziq', '041214100144', '0193751829', 'Kuala Nerus', '2025-10-31 04:00:45'),
(23, 'Alyssa Najwa', '030420100277', '0142198050', 'Setiu', '2025-10-31 04:00:45'),
(24, 'Adam Daniel', '020716100211', '0198271611', 'Petaling Jaya', '2025-10-31 04:00:45'),
(25, 'Nursyifa Aqilah', '030211100312', '0182183092', 'Kuala Terengganu', '2025-10-31 04:00:45'),
(26, 'Daniel Hakim', '021208100444', '0148816090', 'Kuala Lumpur', '2025-10-31 04:00:45'),
(27, 'Intan Adira', '000416100823', '0133499588', 'Cheras', '2025-10-31 04:00:45'),
(28, 'Hana Sofea', '991127101024', '0177084459', 'Klang', '2025-10-31 04:00:45'),
(29, 'Naufal Amsyar', '040910060233', '0123206671', 'Kota Bharu', '2025-10-31 04:00:45'),
(30, 'Fatin Arissa', '030615100529', '0115684420', 'Kemaman', '2025-10-31 04:00:45'),
(31, 'Amirah Zahra', '001210101012', '0138790907', 'Alor Setar', '2025-10-31 04:00:45'),
(32, 'Danish Iman', '041105060066', '0148232290', 'Kuala Ibai', '2025-10-31 04:00:45'),
(33, 'Aqil Naim', '031106100743', '0117423019', 'Marang', '2025-10-31 04:00:45'),
(34, 'Syazwan Hakimi', '030214060089', '0196511120', 'Kuala Terengganu', '2025-10-31 04:00:45'),
(35, 'Sofia Adriana', '001212100555', '0132784459', 'Dungun', '2025-10-31 04:00:45'),
(36, 'Adam Rayyan', '040621100812', '0182204561', 'Besut', '2025-10-31 04:00:45'),
(37, 'Iqmal Danish', '021205060299', '0194538229', 'Kuantan', '2025-10-31 04:00:45'),
(38, 'Rania Aleesa', '010415100933', '0134837299', 'Kuala Terengganu', '2025-10-31 04:00:45'),
(39, 'Sarah Irdina', '030216100431', '0112435900', 'Pasir Mas', '2025-10-31 04:00:45'),
(40, 'Harith Daniel', '050116100278', '0162849344', 'Melaka', '2025-10-31 04:00:45'),
(41, 'Maisarah Zahra', '000220100611', '0193227800', 'Cherating', '2025-10-31 04:00:45'),
(42, 'Hafiy Aqil', '021108100377', '0126512290', 'Kuala Nerus', '2025-10-31 04:00:45'),
(43, 'Aina Arissa', '030415100988', '0182203477', 'Kuala Lumpur', '2025-10-31 04:00:45'),
(44, 'Khalish Haikal', '010515060021', '0132278890', 'Kota Bharu', '2025-10-31 04:00:45'),
(45, 'Nadia Farzana', '991216100621', '0126552290', 'Seremban', '2025-10-31 04:00:45'),
(46, 'Dania Qistina', '021013100366', '0192384411', 'Marang', '2025-10-31 04:00:45'),
(47, 'Farhan Iman', '031108100499', '0176548820', 'Kuala Terengganu', '2025-10-31 04:00:45'),
(48, 'Zara Insyirah', '010219100155', '0112390940', 'Shah Alam', '2025-10-31 04:00:45'),
(49, 'Irfan Amirul', '040513060088', '0132459921', 'Dungun', '2025-10-31 04:00:45'),
(50, 'Fariha Qistina', '030210100244', '0125542210', 'Kuala Nerus', '2025-10-31 04:00:45'),
(51, 'Hana Balqis', '020608100312', '0184206650', 'Besut', '2025-10-31 04:00:45'),
(52, 'Amir Adam', '050718100433', '0171234567', 'Kuantan', '2025-10-31 04:00:45'),
(53, 'Nur Amirah', '000613100222', '0197788990', 'Pasir Mas', '2025-10-31 04:00:45'),
(54, 'Syafiqah Adila', '030420100901', '0112009773', 'Kota Bharu', '2025-10-31 04:00:45'),
(55, 'Faris Haikal', '021105060512', '0123884100', 'Kuala Terengganu', '2025-10-31 04:00:45');

-- --------------------------------------------------------

--
-- Table structure for table `item_types`
--

CREATE TABLE `item_types` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(50) NOT NULL,
  `price_per_kg` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_types`
--

INSERT INTO `item_types` (`type_id`, `type_name`, `price_per_kg`) VALUES
(1, 'AB', 4.50),
(2, 'Aluminium Enjin', 4.50),
(3, 'Aluminium Grea', 6.00),
(4, 'Aluminium Rim', 5.00),
(5, 'Aluminium Sari', 2.00),
(6, 'Aluminium Tangki', 4.00),
(7, 'Aluminium Tin', 4.00),
(8, 'Aluminium Wayar', 6.00),
(9, 'Aluminium Wayar Kulit', 0.50),
(10, 'Awning', 1.50),
(11, 'Besi No.1', 0.85),
(12, 'Besi No.2', 0.45),
(13, 'Besi No.3', 0.20),
(14, 'Kotak', 0.30),
(15, 'Kertas', 0.30),
(16, 'Plastik (K)', 0.50),
(17, 'Plastik (L)', 0.20),
(18, 'Plastik (PVC)', 0.20),
(19, 'Plastik (ABS)', 0.20),
(20, 'Plastik Tali', 0.20),
(21, 'Linen Brek', 1.50),
(22, 'Guni/Jumbo Bag', 3.00),
(23, 'Steel 304', 4.00),
(24, 'Steel 202', 0.50),
(25, 'Steel Jaring', 0.50),
(26, 'Tembaga Wayar (A1)', 22.00),
(27, 'Tembaga Wayar (A)', 21.00),
(28, 'Tembaga Bakar(Wayar B)', 20.00),
(29, 'Tembaga Tokol (Kuning)', 12.00),
(30, 'Tembaga Nipis', 10.00),
(31, 'Tembaga Tangki', 10.00),
(32, 'Tembaga Wayar Kulit', 5.00),
(33, 'Timah', 2.00),
(34, 'Tong Drum', 6.00),
(35, 'E-Waste / TV LCD', 0.50),
(36, 'Komputer', 0.30),
(37, 'TV', 0.20),
(38, 'Aircond', 1.20),
(39, 'Mesin Basuh (Plastik)', 0.50),
(40, 'Peti Sejuk (Besi No.3)', 0.20),
(42, 'Alloy', 200.00);

-- --------------------------------------------------------

--
-- Table structure for table `recycling_transactions`
--

CREATE TABLE `recycling_transactions` (
  `transaction_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `transaction_date` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(100) NOT NULL DEFAULT 'pending',
  `verified_by` varchar(100) NOT NULL DEFAULT 'system',
  `verified_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recycling_transactions`
--

INSERT INTO `recycling_transactions` (`transaction_id`, `customer_id`, `transaction_date`, `total_amount`, `created_at`, `status`, `verified_by`, `verified_at`) VALUES
(1, 2, '2025-08-28', 20.20, '2025-08-28 15:29:31', 'paid', 'Syafiq Adlan', '2025-10-30 11:50:00'),
(2, 3, '2025-08-29', 76.60, '2025-08-29 15:02:30', 'paid', 'Syafiq Adlan', '2025-10-01 21:09:53'),
(3, 1, '2025-08-30', 20.40, '2025-08-30 02:59:40', 'paid', 'Syafiq Adlan', '2025-10-30 11:50:00'),
(4, 2, '2025-09-01', 24.00, '2025-09-01 13:39:33', 'paid', 'Syafiq Adlan', '2025-10-30 11:50:00'),
(5, 2, '2025-09-03', 92.00, '2025-09-03 08:39:42', 'paid', 'Syafiq Adlan', '2025-09-03 22:36:45'),
(6, 2, '2025-09-03', 72.00, '2025-09-03 14:08:03', 'paid', 'Syafiq Adlan', '2025-09-03 22:33:13'),
(7, 2, '2025-09-03', 11.90, '2025-09-03 14:09:09', 'paid', 'Syafiq Adlan', '2025-09-03 22:33:16'),
(8, 1, '2025-09-03', 18.00, '2025-09-03 14:22:00', 'paid', 'Syafiq Adlan', '2025-09-03 22:32:10'),
(9, 2, '2025-09-05', 54.00, '2025-09-05 04:11:39', 'paid', 'Syafiq Adlan', '2025-09-09 10:27:47'),
(10, 2, '2025-09-09', 6.50, '2025-09-09 02:15:38', 'paid', 'Syafiq Adlan', '2025-09-09 10:18:41'),
(11, 2, '2025-09-09', 2400.00, '2025-09-09 06:25:09', 'paid', 'Syafiq Adlan', '2025-09-09 14:25:21'),
(12, 2, '2025-09-10', 54.00, '2025-09-10 05:14:18', 'paid', 'Syafiq Adlan', '2025-10-30 11:49:59'),
(13, 2, '2025-10-22', 4.50, '2025-10-22 03:25:16', 'paid', 'Syafiq Adlan', '2025-10-30 11:49:58'),
(14, 4, '2025-10-30', 23.10, '2025-10-30 03:56:46', 'paid', 'Long Naqib', '2025-10-31 11:07:34'),
(15, 5, '2025-10-31', 14.40, '2025-10-31 03:56:58', 'pending', 'system', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(100) NOT NULL,
  `staff_ic` varchar(50) DEFAULT NULL,
  `staff_password` varchar(255) DEFAULT NULL,
  `staff_dept` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_name`, `staff_ic`, `staff_password`, `staff_dept`, `created_at`) VALUES
(7, 'Danish Hakimi', '050316060049', '$2y$10$DUlICwQ063JK0rl15TCSXu08yi4uS17o.GNWCp.8moqS5Emo7JUl2', 'weight', '2025-10-31 02:11:10'),
(8, 'Syafiq Adlan', '050421101113', '$2y$10$IBE7ZZZdayqeS7ZAeY5y8edGAkZ4WFqIUtkE/PyrsC6arGwNP1Cx.', 'admin', '2025-10-31 02:13:23'),
(9, 'Long Naqib', '050445787485', '$2y$10$eB85aZthf.yo/6ENxbzbLOUWMG2eogydOryuMHP86y8PKl5EWyRvu', 'admin', '2025-10-31 03:06:59');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `transaction_item_id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `weight` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`transaction_item_id`, `transaction_id`, `type_id`, `weight`, `subtotal`) VALUES
(1, 1, 11, 12.00, 10.20),
(2, 1, 4, 2.00, 10.00),
(3, 2, 39, 8.00, 4.00),
(4, 2, 35, 9.00, 4.50),
(5, 2, 16, 9.00, 4.50),
(6, 2, 18, 3.00, 0.60),
(7, 2, 27, 3.00, 63.00),
(8, 3, 12, 12.00, 5.40),
(9, 3, 4, 3.00, 15.00),
(10, 4, 33, 12.00, 24.00),
(11, 5, 6, 23.00, 92.00),
(12, 6, 8, 12.00, 72.00),
(13, 7, 11, 14.00, 11.90),
(14, 8, 1, 4.00, 18.00),
(15, 9, 1, 12.00, 54.00),
(16, 10, 25, 13.00, 6.50),
(17, 11, 42, 12.00, 2400.00),
(18, 12, 1, 12.00, 54.00),
(19, 13, 1, 1.00, 4.50),
(20, 14, 38, 13.00, 15.60),
(21, 14, 10, 5.00, 7.50),
(22, 15, 38, 12.00, 14.40);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_email` (`admin_email`),
  ADD UNIQUE KEY `admin_username` (`admin_username`) USING HASH;

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `customer_ic` (`customer_ic`);

--
-- Indexes for table `item_types`
--
ALTER TABLE `item_types`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `recycling_transactions`
--
ALTER TABLE `recycling_transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`transaction_item_id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `type_id` (`type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `item_types`
--
ALTER TABLE `item_types`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `recycling_transactions`
--
ALTER TABLE `recycling_transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `transaction_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `recycling_transactions`
--
ALTER TABLE `recycling_transactions`
  ADD CONSTRAINT `recycling_transactions_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `recycling_transactions` (`transaction_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_items_ibfk_2` FOREIGN KEY (`type_id`) REFERENCES `item_types` (`type_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
