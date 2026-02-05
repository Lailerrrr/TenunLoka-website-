-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2026 at 10:46 AM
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
-- Database: `tenunloka`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `admin_password` varchar(255) DEFAULT NULL,
  `admin_phoneNum` int(11) NOT NULL,
  `admin_role` varchar(50) NOT NULL,
  `admin_Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_password`, `admin_phoneNum`, `admin_role`, `admin_Email`) VALUES
(9, 'Anis Ayu', '$2y$10$OgZkazb62NTaZm1Uh6k5Legfvy6J3Yfbo5gxFDJApDMRSdv/4zVfW', 12458697, 'admin', 'adminbaru@gmail.com'),
(10, 'Athirah binti Shamsul Nahar', '$2y$10$JKWzHVNoaBCCyATHxG1rX.yS.hvzqgq3h3X5iZyXQQFwm55EdLaZa', 12, 'admin', 'athirah@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cust_id` int(11) NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `cust_password` varchar(255) DEFAULT NULL,
  `cust_phoneNum` int(11) NOT NULL,
  `cust_role` varchar(50) NOT NULL,
  `cust_Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cust_id`, `cust_name`, `cust_password`, `cust_phoneNum`, `cust_role`, `cust_Email`) VALUES
(5, 'Syahiran bin Ali', '$2y$10$jRgpaMlNBmHdb9KJmOnD/.Q3KFzQhSJrgAxclyMVswaR4GuKCTJWm', 1136909426, 'customer', 'Customer@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `total_price` decimal(10,2) NOT NULL,
  `address` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `status` varchar(100) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `cust_id`, `order_date`, `total_price`, `address`, `remarks`, `status`, `updated_by`, `updated_at`) VALUES
(6, 5, '2025-11-03 23:23:43', 65.00, 'No.4, Jalan Denai,Kempas,81900,Johor.', 'Nanti letak atas pagar.', 'ready', NULL, '2025-11-12 12:49:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `order_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` datetime NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(100) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `cust_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `amount`, `payment_date`, `payment_method`, `staff_id`, `cust_id`) VALUES
(6, 65.00, '2025-11-03 23:23:43', 'online_banking', NULL, 5);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` double NOT NULL,
  `quantity` int(11) NOT NULL,
  `description` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `admin_id` int(11) DEFAULT NULL,
  `firebase_id` varchar(255) DEFAULT NULL,
  `synced_at` datetime DEFAULT NULL,
  `sync_status` enum('pending','synced','error') DEFAULT 'pending',
  `source` enum('mysql','firebase') DEFAULT 'mysql',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `product_time` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `category`, `price`, `quantity`, `description`, `image`, `staff_id`, `status`, `approved_at`, `created_at`, `admin_id`, `firebase_id`, `synced_at`, `sync_status`, `source`, `updated_at`, `product_time`) VALUES
(90, 'try lanyard', 'Local', 55, 4, 'pss', 'https://firebasestorage.googleapis.com/v0/b/pusattenunan-b90c4.firebasestorage.app/o/product_images%2Fproduct_1764857985994.jpg?alt=media&token=64ec46b5-264b-497c-81cf-35064690aa95', 1, 'approved', NULL, '2025-12-04 22:20:01', NULL, '-OfdizMwE9TJr-TZSyFD', '2026-01-02 01:49:17', 'synced', 'firebase', '2026-01-02 01:49:17', NULL),
(92, 'Kirana Orked', 'Local', 79, 10, 'Pusat Tenun Diraja Pahang', 'https://firebasestorage.googleapis.com/v0/b/pusattenunan-b90c4.firebasestorage.app/o/product_images%2Fproduct_1765000536194.jpg?alt=media&token=692a0e95-93d2-46ee-862f-a5ea46189c75', 1, 'approved', NULL, '2025-12-06 13:55:41', NULL, '-OfmDjORPlsqvpWgGnTq', '2026-01-02 01:49:17', 'synced', 'firebase', '2026-01-02 01:49:17', NULL),
(95, 'yy', 'Local', 2, 2, 'hvz', '', 1, 'approved', NULL, '2026-01-01 23:10:58', NULL, '-Ohu69pTWL0UazT1cof2', '2026-01-02 01:49:18', 'synced', 'firebase', '2026-01-02 01:49:18', NULL),
(96, 'try', 'tt', 6, 4, 'df', 'prod_1767280854_8872.jpg', 1, 'pending', NULL, '2026-01-01 23:20:54', NULL, '4QTaCAc0JbI3ba0yHz90', '2026-01-02 01:49:18', 'synced', 'mysql', '2026-01-02 01:49:18', NULL),
(106, 'huhu', 'huh', 5, 5, 'huhu', 'prod_1767286682_6640.jpg', 1, 'pending', NULL, '2026-01-02 00:58:02', NULL, '1NRk4afwLHBZe0kgViPS', '2026-01-02 01:49:18', 'synced', 'mysql', '2026-01-02 01:49:18', NULL),
(109, 'Soi Juwita', 'Local', 242, 3, 'gt', 'prod_1767287572_8690.jpg', 1, 'pending', NULL, '2026-01-02 01:12:52', NULL, '60PcEj0xdviztGjI-M6j', '2026-01-02 01:49:19', 'synced', 'mysql', '2026-01-02 01:49:19', NULL),
(111, 'ff', 'ff', 5, 5, 'ff', 'prod_1767289306_7492.jpg', 1, 'pending', NULL, '2026-01-02 01:41:46', NULL, 'sLIHo1xXMz1xBXAE32zx', '2026-01-02 01:49:19', 'synced', 'mysql', '2026-01-02 01:49:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `reg_id` int(11) NOT NULL,
  `reg_fullName` varchar(100) NOT NULL,
  `reg_phoneNum` int(11) NOT NULL,
  `reg_email` varchar(100) NOT NULL,
  `reg_password` varchar(20) NOT NULL,
  `reg_gender` varchar(6) NOT NULL,
  `reg_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(100) NOT NULL,
  `staff_password` varchar(255) DEFAULT NULL,
  `staff_phoneNum` int(11) NOT NULL,
  `staff_role` varchar(50) NOT NULL,
  `staff_Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_name`, `staff_password`, `staff_phoneNum`, `staff_role`, `staff_Email`) VALUES
(1, 'Syazwani', '$2y$10$rgR046Wad1lgbMmqu2bDL.ZZMTgSgjKxt8/J.tqenuzJkE5RzblTW', 1136909426, 'staff', 'wani@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `subscribed_at`) VALUES
(1, 'lailatiemalam@gmail.com', '2025-09-09 14:03:21'),
(2, 'mazlanbasiran11@gmail.com', '2025-09-09 14:05:24'),
(3, 'syiran@gmail.com', '2025-09-16 13:17:14'),
(4, 'aten@gmail.com', '2025-10-27 12:17:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cust_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `idx_cust_id` (`cust_id`),
  ADD KEY `idx_updated_by` (`updated_by`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order` (`order_id`),
  ADD KEY `product` (`product_id`),
  ADD KEY `cust` (`cust_id`),
  ADD KEY `idx_order_id` (`order_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `cu` (`cust_id`),
  ADD KEY `staff` (`staff_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `firebase_id_2` (`firebase_id`),
  ADD UNIQUE KEY `firebase_id_3` (`firebase_id`),
  ADD UNIQUE KEY `firebase_id_4` (`firebase_id`),
  ADD UNIQUE KEY `uk_firebase_id` (`firebase_id`),
  ADD KEY `idx_staff_id` (`staff_id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_firebase_id` (`firebase_id`),
  ADD KEY `idx_sync_status` (`sync_status`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`reg_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `cust_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `reg_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_updated_staff` FOREIGN KEY (`updated_by`) REFERENCES `staff` (`staff_id`) ON DELETE SET NULL;

--
-- Constraints for table `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `cust` FOREIGN KEY (`cust_id`) REFERENCES `customer` (`cust_id`),
  ADD CONSTRAINT `order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `cu` FOREIGN KEY (`cust_id`) REFERENCES `customer` (`cust_id`),
  ADD CONSTRAINT `staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
