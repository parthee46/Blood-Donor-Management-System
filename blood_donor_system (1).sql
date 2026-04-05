-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2025 at 12:00 PM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 7.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blood_donor_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `status` varchar(20) DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `full_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bloodbank.com', 'System Administrator', 'Active', '2025-09-27 07:43:01', '2025-09-27 04:35:35');

-- --------------------------------------------------------

--
-- Table structure for table `blood_inventory`
--

CREATE TABLE `blood_inventory` (
  `id` int(11) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `quantity` int(5) DEFAULT 0,
  `last_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `blood_inventory`
--

INSERT INTO `blood_inventory` (`id`, `blood_group`, `quantity`, `last_updated`, `created_at`, `updated_at`) VALUES
(1, 'A+', 18, '2025-09-27 13:47:29', '2025-09-27 07:43:01', '2025-09-27 08:17:29'),
(2, 'A-', 5, '2025-09-27 13:13:01', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(3, 'B+', 5, '2025-09-27 13:34:40', '2025-09-27 07:43:01', '2025-09-27 08:04:40'),
(4, 'B-', 3, '2025-09-27 13:13:01', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(5, 'AB+', 6, '2025-09-27 13:13:01', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(6, 'AB-', 2, '2025-09-27 13:13:01', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(7, 'O+', 15, '2025-09-27 13:13:01', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(8, 'O-', 5, '2025-09-27 13:34:36', '2025-09-27 07:43:01', '2025-09-27 08:04:36');

-- --------------------------------------------------------

--
-- Table structure for table `blood_requests`
--

CREATE TABLE `blood_requests` (
  `id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `quantity` int(5) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `request_date` datetime DEFAULT current_timestamp(),
  `approved_by` int(11) DEFAULT NULL,
  `approved_date` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `blood_requests`
--

INSERT INTO `blood_requests` (`id`, `recipient_id`, `blood_group`, `quantity`, `status`, `request_date`, `approved_by`, `approved_date`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 'O+', 2, 'Pending', '2025-09-27 13:13:01', NULL, NULL, 'Urgent requirement for surgery', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(2, 2, 'A-', 1, 'Approved', '2025-09-27 13:13:01', NULL, NULL, 'Approved by admin for emergency case', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(3, 3, 'B+', 3, 'Approved', '2025-09-27 13:13:01', NULL, '2025-09-27 10:04:40', 'Required for cancer treatment', '2025-09-27 07:43:01', '2025-09-27 04:34:40'),
(4, 4, 'AB+', 1, 'Rejected', '2025-09-27 13:13:01', NULL, NULL, 'Stock not available', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(5, 5, 'O-', 2, 'Approved', '2025-09-27 13:13:01', NULL, '2025-09-27 10:04:36', 'Emergency blood requirement', '2025-09-27 07:43:01', '2025-09-27 04:34:36'),
(6, 5, 'A+', 2, 'Approved', '2025-09-27 13:34:54', NULL, '2025-09-27 10:17:29', '', '2025-09-27 08:04:54', '2025-09-27 04:47:29'),
(7, 2, 'A-', 1, 'Pending', '2025-09-27 15:17:39', NULL, NULL, 'Urget', '2025-09-27 09:47:39', '2025-09-27 09:47:39');

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `age` int(3) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `last_donation` date DEFAULT NULL,
  `date_registered` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `donors`
--

INSERT INTO `donors` (`id`, `name`, `gender`, `age`, `blood_group`, `contact`, `email`, `address`, `last_donation`, `date_registered`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Rajesh Kumar', 'Male', 28, 'O+', '9876543210', 'rajesh.kumar@email.com', '123 Anna Nagar, Chennai, Tamil Nadu', '2024-08-15', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(2, 'Priya Devi', 'Female', 25, 'A+', '9876543211', 'priya.devi@email.com', '456 T. Nagar, Chennai, Tamil Nadu', '2024-07-20', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(3, 'Murugan Selvan', 'Male', 35, 'B+', '9876543212', 'murugan.selvan@email.com', '789 Coimbatore Road, Coimbatore, Tamil Nadu', '2024-06-10', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(4, 'Lakshmi Priya', 'Female', 30, 'AB+', '9876543213', 'lakshmi.priya@email.com', '321 Madurai Main Road, Madurai, Tamil Nadu', '2024-09-01', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(5, 'Karthik Raj', 'Male', 32, 'O-', '9876543214', 'karthik.raj@email.com', '654 Salem Junction, Salem, Tamil Nadu', '2024-05-25', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(6, 'Meera Bai', 'Female', 27, 'A-', '9876543215', 'meera.bai@email.com', '987 Trichy Road, Tiruchirappalli, Tamil Nadu', '2024-08-30', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(7, 'Suresh Babu', 'Male', 29, 'B-', '9876543216', 'suresh.babu@email.com', '147 Vellore Fort Road, Vellore, Tamil Nadu', '2024-07-15', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(8, 'Divya Shree', 'Female', 26, 'AB-', '9876543217', 'divya.shree@email.com', '258 Thanjavur Palace Road, Thanjavur, Tamil Nadu', NULL, '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(9, 'Arjun Das', 'Male', 31, 'O+', '9876543218', 'arjun.das@email.com', '369 Erode Textile Street, Erode, Tamil Nadu', '2024-06-20', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(10, 'Sangeetha Rani', 'Female', 24, 'A+', '9876543219', 'sangeetha.rani@email.com', '741 Tirunelveli Temple Street, Tirunelveli, Tamil Nadu', '2024-08-05', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(11, 'S. SATHEESHKUMAR', 'Male', 21, 'A-', '9874563210', 'satheeshvasan007@gmail.com', 'Bodimettupathai', '2025-09-16', '2025-09-27 13:33:31', 'Active', '2025-09-27 08:03:31', '2025-09-27 04:33:36');

-- --------------------------------------------------------

--
-- Table structure for table `recipients`
--

CREATE TABLE `recipients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(3) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `request_date` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `recipients`
--

INSERT INTO `recipients` (`id`, `name`, `age`, `blood_group`, `contact`, `email`, `address`, `request_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Ramesh Chandra', 45, 'O+', '9876543220', 'ramesh.chandra@email.com', '111 Gandhi Road, Chennai, Tamil Nadu', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(2, 'Kavitha Devi', 38, 'A-', '9876543221', 'kavitha.devi@email.com', '222 Nehru Street, Coimbatore, Tamil Nadu', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(3, 'Venkatesh Iyer', 42, 'B+', '9876543222', 'venkatesh.iyer@email.com', '333 Bharathi Avenue, Madurai, Tamil Nadu', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(4, 'Shanti Priya', 35, 'AB+', '9876543223', 'shanti.priya@email.com', '444 Rajaji Road, Salem, Tamil Nadu', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(5, 'Ganesh Murugan', 40, 'O-', '9876543224', 'ganesh.murugan@email.com', '555 Kamaraj Street, Tiruchirappalli, Tamil Nadu', '2025-09-27 13:13:01', 'Active', '2025-09-27 07:43:01', '2025-09-27 07:43:01'),
(6, 'S. SATHEESHKUMAR', 18, 'A-', '9874563210', 'satheeshvasan007@gmail.com', 'Bodimettupathai', '2025-09-27 13:33:55', 'Active', '2025-09-27 08:03:55', '2025-09-27 08:03:55');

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
-- Indexes for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blood_group` (`blood_group`);

--
-- Indexes for table `blood_requests`
--
ALTER TABLE `blood_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipient_id` (`recipient_id`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipients`
--
ALTER TABLE `recipients`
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
-- AUTO_INCREMENT for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `blood_requests`
--
ALTER TABLE `blood_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `recipients`
--
ALTER TABLE `recipients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blood_requests`
--
ALTER TABLE `blood_requests`
  ADD CONSTRAINT `blood_requests_ibfk_1` FOREIGN KEY (`recipient_id`) REFERENCES `recipients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
