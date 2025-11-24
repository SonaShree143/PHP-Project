-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 14, 2025 at 12:56 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `employees`
--

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(191) NOT NULL,
  `course` varchar(191) NOT NULL,
  `status` varchar(20) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `email`, `phone`, `course`, `status`, `updated_at`) VALUES
(1, 'test prem  qwerty', 'premmake@gmail.com', '6385363145', 'full stack web', 'inactive', '2025-06-05 10:50:02'),
(2, 'jk', 'Ringle@gmail.com', '6385363145', 'full stack web', 'inactive', '2025-06-05 11:19:44'),
(5, 'updated record need to be deleted', 'checking@gmail.com', '1234123412', 'UPDATED COURSE', 'inactive', '2025-06-05 11:32:45'),
(6, 'test prem ', 'Testing@gmail.com', '6385363145', 'full stack web', 'inactive', '2025-06-05 11:33:35'),
(7, 'test', 'test@gmail.com', '6385363145', 'Web development', 'inactive', '2025-06-05 11:38:45'),
(8, 'vijay', 'vijay@gmail.com', '2134123412', 'Software engg', 'inactive', '2025-06-05 12:16:58'),
(9, 'test updated', 'testupdate@gmail.com', '6385363145', 'Full stack development', 'inactive', '2025-06-06 11:49:07'),
(10, 'testing', 'testing123@gmail.com', '1234123412', 'Mobile app development', 'inactive', '2025-07-15 12:51:36'),
(11, 'test', 'Ringle@gmail.com', '6385363145', 'full stack web', 'inactive', '2025-07-15 13:08:31'),
(12, 'working', 'working@gmail.com', '1234123412', 'Checking', 'inactive', '2025-07-15 13:11:12'),
(13, 'userone', 'admin@gmail.com', '1234567890', 'Full stack development', 'inactive', '2025-07-15 13:11:47'),
(14, 'admin', 'test@gmail.com', '1234123412', 'full stack web', 'inactive', '2025-07-15 13:12:18'),
(15, 'Blog two', 'usertwo@gmail.com', '1234567890', 'UPDATED COURSE', 'inactive', '2025-07-15 13:12:54'),
(16, 'Ashik', 'Ashik@gmail.com', '1234123412', 'Checking', 'inactive', '2025-07-15 13:50:55'),
(17, 'newly added', 'added@gmail.com', '1234121234', 'Checking', 'inactive', '2025-07-15 13:54:25'),
(18, 'aswin', 'aswin@gmail.com', '1234123412', 'UX UI Desing', 'inactive', '2025-07-15 14:21:26'),
(19, 'Rishikaa', 'rishka@gmai.com', '6789012345', 'Full stack web Development course', 'inactive', '2025-08-25 05:52:33'),
(20, 'Ram', 'ramkumar@gmail.com', '1234123412', 'AI Developer', 'inactive', '2025-08-26 04:49:34'),
(21, 'test', 'test@gmail.com', '1231231321', 'Manual Testing', 'inactive', '2025-08-26 04:50:28'),
(22, '', '', '', '', 'inactive', '2025-08-26 05:04:56'),
(23, '', '', '', '', 'inactive', '2025-08-26 05:04:57'),
(24, 'New Student updated', 'new@gmail.com', '1234123412', 'Full Stack Development', 'inactive', '2025-08-26 05:25:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
