-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 25, 2026 at 03:01 PM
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
-- Database: `daunify`
--

-- --------------------------------------------------------

--
-- Table structure for table `featured_properties`
--

CREATE TABLE `featured_properties` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `location_name` varchar(150) DEFAULT NULL,
  `property_count` varchar(100) DEFAULT NULL,
  `price` varchar(100) DEFAULT NULL,
  `img1` varchar(255) DEFAULT NULL,
  `img2` varchar(255) DEFAULT NULL,
  `img3` varchar(255) DEFAULT NULL,
  `img4` varchar(255) DEFAULT NULL,
  `brochure` varchar(255) DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `featured_properties`
--

INSERT INTO `featured_properties` (`id`, `title`, `location_name`, `property_count`, `price`, `img1`, `img2`, `img3`, `img4`, `brochure`, `amenities`, `created_at`) VALUES
(1, 'Amanora Gateway Towers', 'Hadapsar, Pune', '2, 3 & 4 BHK', '₹1.2 Cr onwards', '1774010903_img1.jpg', '1774010903_img2.jpg', '', '', '1774010903_1615443374207bn1.pdf', 'Gym, Private Pool, Concierge, Club House', '2026-03-20 12:48:23'),
(2, 'Lodha Belmondo', 'Mumbai-Pune Exp.', '28 Units Available', '₹85 Lacs+', '1774011237_img3.jpg', '1774011237_img4.jpg', '1774011237_img5.jpg', '1774011237_img6.jpg', '1774011237_1615443374207bn1.pdf', 'Golf Course, Spa, Riverside Promenade, Gym, Private Pool, Concierge, Club House', '2026-03-20 12:53:57'),
(3, 'VTP Blue Waters', 'Mahalunge, Pune', '150+ Happy Families', '₹45 Lacs - 95 Lacs', '1774011395_img7.jpg', '1774011395_img8.jpg', '1774011395_img9.jpg', '1774011395_img10.jpg', '1774011395_1615443374207bn1.pdf', 'Smart Home, Sports Club, River View', '2026-03-20 12:56:35'),
(4, 'Godrej 24', 'Hinjewadi, Pune', '2 Towers Open', '₹68 Lacs onwards', '1774011526_img11.jpg', '1774011526_img12.jpg', '1774011526_img13.jpg', '', '1774011526_1615443374207bn1.pdf', '24/7 Amenities, Co-working Space, Pharmacy', '2026-03-20 12:58:46');

-- --------------------------------------------------------

--
-- Table structure for table `localities_projects`
--

CREATE TABLE `localities_projects` (
  `id` int(11) NOT NULL,
  `location_name` varchar(150) NOT NULL,
  `location_description` text DEFAULT NULL,
  `property_count` int(11) DEFAULT NULL,
  `price_range` varchar(100) DEFAULT NULL,
  `img1` varchar(255) DEFAULT NULL,
  `img2` varchar(255) DEFAULT NULL,
  `img3` varchar(255) DEFAULT NULL,
  `img4` varchar(255) DEFAULT NULL,
  `brochure` varchar(255) DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `localities_projects`
--

INSERT INTO `localities_projects` (`id`, `location_name`, `location_description`, `property_count`, `price_range`, `img1`, `img2`, `img3`, `img4`, `brochure`, `amenities`, `created_at`) VALUES
(1, 'Moshi, Pune', 'Moshi is the fastest-growing residential hub in PCMC. With the International Exhibition Centre and proximity to the Pune-Nashik Highway, it offers a perfect balance of affordable luxury and future appreciation.', 18, '₹45 Lacs - ₹85 Lacs', 'loc_1774012777_img1.jpg', 'loc_1774012777_img2.jpg', '', '', 'guide_1774012777_1615443374207bn1.pdf', 'International Exhibition Centre, Pune-Nashik Highway Connectivity, Spine Road Mall, Upcoming Metro Station, PCMC Gardens.', '2026-03-20 13:19:37'),
(2, 'Kharadi, Pune', 'Kharadi is East Pune\'s IT powerhouse, home to EON Free Zone and World Trade Centre. It’s known for its cosmopolitan lifestyle, riverside luxury apartments, and excellent connectivity to the airport.', 10, '₹80 Lacs - ₹2.2 Cr', 'loc_1774012853_img3.jpg', 'loc_1774012853_img4.jpg', 'loc_1774012853_img5.jpg', 'loc_1774012853_img6.jpg', 'guide_1774012853_1615443374207bn1.pdf', 'EON IT Park, World Trade Centre (WTC), Columbia Asia Hospital, Radisson Blu Hotel, Mula-Mutha Riverside Views.', '2026-03-20 13:20:53'),
(3, 'Hinjewadi, Pune', 'The Silicon Valley of Pune. Hinjewadi is the ultimate destination for rental yields and modern living. It offers a walk-to-work culture with massive townships spreading across Phase 1, 2, and 3.', 8, '₹55 Lacs - ₹1.2 Cr', 'loc_1774012925_img7.jpg', 'loc_1774012925_img8.jpg', 'loc_1774012925_img9.jpg', 'loc_1774012925_img10.jpg', 'guide_1774012925_1615443374207bn1.pdf', 'Quadron Business Park, Embassy TechZone, Xion Mall, Upcoming Metro Line 3, Massive Gated Townships.', '2026-03-20 13:22:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin123', 'admin', '2026-03-20 12:32:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `featured_properties`
--
ALTER TABLE `featured_properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `localities_projects`
--
ALTER TABLE `localities_projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `featured_properties`
--
ALTER TABLE `featured_properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `localities_projects`
--
ALTER TABLE `localities_projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
