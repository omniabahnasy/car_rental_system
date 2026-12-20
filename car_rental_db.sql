-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 01:28 AM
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
-- Database: `car_rental_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `car_id` int(11) NOT NULL,
  `plate_id` varchar(20) NOT NULL,
  `model` varchar(100) NOT NULL,
  `year` int(11) NOT NULL,
  `color` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `daily_rate` decimal(10,2) NOT NULL,
  `status` enum('Active','Rented','Out of Service') NOT NULL DEFAULT 'Active',
  `office_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`car_id`, `plate_id`, `model`, `year`, `color`, `category`, `daily_rate`, `status`, `office_id`) VALUES
(1, 'ABC-1234', 'Toyota Corolla', 2024, 'White', 'Sedan', 950.00, 'Active', 1),
(2, 'DEF-5678', 'Hyundai Tucson', 2023, 'Black', 'SUV', 1400.00, 'Rented', 1),
(3, 'GHI-9012', 'Kia Cerato', 2022, 'Silver', 'Sedan', 850.00, 'Out of Service', 2),
(4, 'JKL-3456', 'Nissan Qashqai', 2024, 'Blue', 'SUV', 1350.00, 'Active', 5),
(5, 'MNO-7890', 'Hyundai Elantra', 2025, 'Gray', 'Sedan', 1050.00, 'Active', 1),
(6, 'PQR-1122', 'Kia Sportage', 2024, 'Red', 'SUV', 1500.00, 'Rented', 3),
(7, 'STU-3344', 'Toyota Yaris', 2023, 'White', 'Hatchback', 750.00, 'Active', 2),
(8, 'VWX-5566', 'MG ZS', 2024, 'Silver', 'SUV', 1150.00, 'Active', 4),
(9, 'YZA-7788', 'Renault Logan', 2022, 'Blue', 'Sedan', 700.00, 'Out of Service', 6),
(10, 'BCD-9900', 'Chevrolet Captiva', 2023, 'Black', 'SUV', 1300.00, 'Active', 5),
(11, 'EFG-2468', 'Nissan Sunny', 2024, 'White', 'Sedan', 680.00, 'Active', 7),
(12, 'HIJ-1357', 'Peugeot 3008', 2024, 'Gray', 'SUV', 1650.00, 'Rented', 8),
(13, 'KLM-8642', 'Skoda Octavia', 2023, 'Black', 'Sedan', 1250.00, 'Active', 9),
(14, 'NOP-9753', 'Volkswagen Tiguan', 2024, 'White', 'SUV', 1800.00, 'Active', 10),
(15, 'QRS-4815', 'Suzuki Swift', 2023, 'Red', 'Hatchback', 720.00, 'Active', 3),
(16, 'TUV-1623', 'Mitsubishi Eclipse Cross', 2024, 'Silver', 'SUV', 1450.00, 'Out of Service', 4),
(17, 'WXY-4281', 'Toyota Camry', 2025, 'Black', 'Sedan', 1550.00, 'Active', 6),
(18, 'ZAB-6930', 'Hyundai Accent RB', 2023, 'Blue', 'Sedan', 730.00, 'Active', 7),
(19, 'CDE-8520', 'Jeep Renegade', 2023, 'Green', 'SUV', 1420.00, 'Rented', 9),
(20, 'FGH-7410', 'Honda Civic', 2024, 'White', 'Sedan', 1380.00, 'Active', 10);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `license_number` varchar(50) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `full_name`, `email`, `password_hash`, `phone`, `license_number`, `address`) VALUES
(1, 'Omnia Bahnasy', 'omnia@example.com', 'hash_omnia_01', '01080569760', 'LIC-100001', 'Raml Thani, Alexandria'),
(2, 'Layla Adel', 'layla@example.com', 'hash_layla_02', '01122334455', 'LIC-100002', 'Smouha, Alexandria'),
(3, 'Karim Hassan', 'karim@example.com', 'hash_karim_03', '01299887766', 'LIC-100003', 'Zamalek, Cairo'),
(4, 'Youssef Tarek', 'youssef@example.com', 'hash_youssef_04', '01555667788', 'LIC-100004', 'Stanley, Alexandria'),
(5, 'Nourhan Samir', 'nourhan@example.com', 'hash_nourhan_05', '01011223344', 'LIC-100005', 'Maadi, Cairo'),
(6, 'Mostafa Mahmoud', 'mostafa@example.com', 'hash_mostafa_06', '01233445566', 'LIC-100006', 'Nasr City, Cairo'),
(7, 'Salma Sherif', 'salma@example.com', 'hash_salma_07', '01144556677', 'LIC-100007', 'Miami, Alexandria'),
(8, 'Omar Khaled', 'omar@example.com', 'hash_omar_08', '01066778899', 'LIC-100008', 'Dokki, Giza'),
(9, 'Mariam Ashraf', 'mariam@example.com', 'hash_mariam_09', '01277889900', 'LIC-100009', 'Sheikh Zayed, Giza'),
(10, 'Ahmed Hany', 'ahmed.hany@example.com', 'hash_ahmed_10', '01511002233', 'LIC-100010', 'Sidi Bishr, Alexandria'),
(11, 'Farida Wael', 'farida@example.com', 'hash_farida_11', '01022003344', 'LIC-100011', 'Heliopolis, Cairo'),
(12, 'Ziad Hossam', 'ziad@example.com', 'hash_ziad_12', '01133004455', 'LIC-100012', 'Mohandessin, Giza'),
(13, 'Hana Ibrahim', 'hana@example.com', 'hash_hana_13', '01244005566', 'LIC-100013', 'Gleem, Alexandria'),
(14, 'Tamer Nabil', 'tamer@example.com', 'hash_tamer_14', '01555006677', 'LIC-100014', 'New Cairo, Cairo'),
(15, 'Rana Magdy', 'rana@example.com', 'hash_rana_15', '01066007788', 'LIC-100015', 'Sporting, Alexandria');

-- --------------------------------------------------------

--
-- Table structure for table `offices`
--

CREATE TABLE `offices` (
  `office_id` int(11) NOT NULL,
  `office_name` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offices`
--

INSERT INTO `offices` (`office_id`, `office_name`, `city`, `address`, `phone`) VALUES
(1, 'Alexandria Downtown Office', 'Alexandria', '15 Saad Zaghloul St, Raml', '034801122'),
(2, 'Borg El Arab Airport Office', 'Alexandria', 'Borg El Arab Airport Terminal', '034502233'),
(3, 'Smouha Branch Office', 'Alexandria', '10 Victor Emanuel Sq, Smouha', '034251144'),
(4, 'Miami & Sidi Bishr Office', 'Alexandria', '88 Khaled Ibn El Walid St, Miami', '035509988'),
(5, 'Cairo Zamalek Office', 'Cairo', '22 Brazil St, Zamalek', '0227354411'),
(6, 'Maadi Corniche Office', 'Cairo', '45 Misr Helwan Rd, Maadi', '0225246677'),
(7, 'Nasr City Office', 'Cairo', '19 Abbas El Akkad St, Nasr City', '0222708899'),
(8, 'Cairo International Airport Office', 'Cairo', 'Terminal 2 Arrival Hall, Cairo Airport', '0222651100'),
(9, 'Giza Dokki Office', 'Giza', '34 Tahrir St, Dokki', '0233375522'),
(10, 'Sheikh Zayed Office', 'Giza', '12 Central Axis, Sheikh Zayed', '0238504499');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('Cash','Card','Online') NOT NULL,
  `payment_status` enum('Paid','Pending','Refunded') NOT NULL DEFAULT 'Paid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `reservation_id`, `payment_date`, `amount`, `payment_method`, `payment_status`) VALUES
(1, 1, '2026-12-01', 1900.00, 'Card', 'Paid'),
(2, 2, '2026-12-10', 3500.00, 'Online', 'Paid'),
(3, 2, '2026-12-13', 3500.00, 'Cash', 'Paid'),
(4, 3, '2026-12-04', 2700.00, 'Card', 'Paid'),
(5, 4, '2026-12-13', 1500.00, 'Online', 'Paid'),
(6, 5, '2026-12-11', 4000.00, 'Card', 'Paid'),
(7, 5, '2026-12-13', 3500.00, 'Online', 'Paid'),
(8, 6, '2026-12-02', 2250.00, 'Cash', 'Paid'),
(9, 7, '2026-12-05', 2300.00, 'Card', 'Paid'),
(10, 8, '2026-12-13', 2000.00, 'Online', 'Paid'),
(11, 9, '2026-12-06', 2040.00, 'Cash', 'Paid'),
(12, 10, '2026-12-12', 4250.00, 'Card', 'Paid'),
(13, 10, '2026-12-13', 4000.00, 'Cash', 'Paid'),
(14, 11, '2026-12-07', 1250.00, 'Online', 'Paid'),
(15, 12, '2026-12-13', 1800.00, 'Card', 'Paid'),
(16, 13, '2026-12-08', 1440.00, 'Cash', 'Paid'),
(17, 14, '2026-12-09', 3100.00, 'Card', 'Paid'),
(18, 15, '2026-12-13', 3550.00, 'Online', 'Paid'),
(19, 16, '2026-12-13', 1000.00, 'Online', 'Paid'),
(20, 17, '2026-12-03', 1460.00, 'Card', 'Refunded');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `pickup_office_id` int(11) NOT NULL,
  `return_office_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `pickup_date` datetime DEFAULT NULL,
  `return_date` datetime DEFAULT NULL,
  `reservation_status` enum('Reserved','Picked Up','Returned','Cancelled') NOT NULL DEFAULT 'Reserved',
  `total_amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `customer_id`, `car_id`, `pickup_office_id`, `return_office_id`, `start_date`, `end_date`, `pickup_date`, `return_date`, `reservation_status`, `total_amount`) VALUES
(1, 1, 1, 1, 1, '2026-12-01', '2026-12-03', '2026-12-01 09:00:00', '2026-12-03 10:00:00', 'Returned', 1900.00),
(2, 2, 2, 1, 2, '2026-12-10', '2026-12-15', '2026-12-10 11:00:00', NULL, 'Picked Up', 7000.00),
(3, 3, 4, 5, 5, '2026-12-04', '2026-12-06', '2026-12-04 08:30:00', '2026-12-06 08:00:00', 'Returned', 2700.00),
(4, 4, 5, 1, 3, '2026-12-18', '2026-12-21', NULL, NULL, 'Reserved', 3150.00),
(5, 5, 6, 3, 3, '2026-12-11', '2026-12-16', '2026-12-11 10:15:00', NULL, 'Picked Up', 7500.00),
(6, 6, 7, 2, 2, '2026-12-02', '2026-12-05', '2026-12-02 12:00:00', '2026-12-05 11:45:00', 'Returned', 2250.00),
(7, 7, 8, 4, 1, '2026-12-05', '2026-12-07', '2026-12-05 14:00:00', '2026-12-07 13:30:00', 'Returned', 2300.00),
(8, 8, 10, 5, 6, '2026-12-20', '2026-12-24', NULL, NULL, 'Reserved', 5200.00),
(9, 9, 11, 7, 7, '2026-12-06', '2026-12-09', '2026-12-06 09:30:00', '2026-12-09 09:00:00', 'Returned', 2040.00),
(10, 10, 12, 8, 8, '2026-12-12', '2026-12-17', '2026-12-12 07:45:00', NULL, 'Picked Up', 8250.00),
(11, 11, 13, 9, 9, '2026-12-07', '2026-12-08', '2026-12-07 16:00:00', '2026-12-08 15:30:00', 'Returned', 1250.00),
(12, 12, 14, 10, 5, '2026-12-22', '2026-12-25', NULL, NULL, 'Reserved', 5400.00),
(13, 13, 15, 3, 4, '2026-12-08', '2026-12-10', '2026-12-08 10:00:00', '2026-12-10 10:15:00', 'Returned', 1440.00),
(14, 14, 17, 6, 6, '2026-12-09', '2026-12-11', '2026-12-09 13:00:00', '2026-12-11 12:30:00', 'Returned', 3100.00),
(15, 15, 19, 9, 9, '2026-12-13', '2026-12-18', '2026-12-13 08:00:00', NULL, 'Picked Up', 7100.00),
(16, 1, 20, 10, 1, '2026-12-26', '2026-12-29', NULL, NULL, 'Reserved', 4140.00),
(17, 2, 18, 7, 7, '2026-12-03', '2026-12-05', NULL, NULL, 'Cancelled', 1460.00),
(18, 3, 1, 1, 2, '2026-12-14', '2026-12-16', NULL, NULL, 'Reserved', 1900.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`car_id`),
  ADD UNIQUE KEY `plate_id` (`plate_id`),
  ADD KEY `fk_cars_offices` (`office_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `license_number` (`license_number`);

--
-- Indexes for table `offices`
--
ALTER TABLE `offices`
  ADD PRIMARY KEY (`office_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_payments_reservations` (`reservation_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `fk_reservations_customers` (`customer_id`),
  ADD KEY `fk_reservations_cars` (`car_id`),
  ADD KEY `fk_reservations_pickup_office` (`pickup_office_id`),
  ADD KEY `fk_reservations_return_office` (`return_office_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `offices`
--
ALTER TABLE `offices`
  MODIFY `office_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `fk_cars_offices` FOREIGN KEY (`office_id`) REFERENCES `offices` (`office_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_reservations` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`);

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservations_cars` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`),
  ADD CONSTRAINT `fk_reservations_customers` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_reservations_pickup_office` FOREIGN KEY (`pickup_office_id`) REFERENCES `offices` (`office_id`),
  ADD CONSTRAINT `fk_reservations_return_office` FOREIGN KEY (`return_office_id`) REFERENCES `offices` (`office_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
