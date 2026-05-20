-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260512.2936098bc8
-- https://www.phpmyadmin.net/
--
-- Host: 192.168.30.23
-- Generation Time: May 14, 2026 at 08:03 PM
-- Server version: 8.0.18
-- PHP Version: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`) VALUES
(1, 'نظام إدارة المهام', 'تطبيق ويب بسيط يتيح للمستخدمين إضافة وحذف مهامهم اليومية وتنظيم وقتهم بفعالية.'),
(2, 'قاعدة بيانات الطلاب', 'مشروع لتنظيم سجلات الطلاب الأكاديمية باستخدام PHP و MySQL لضمان دقة البيانات.'),
(3, 'موقع معرض أعمال', 'هذا الموقع التفاعلي الذي يعرض المهارات والمشاريع مع ميزة الوضع الليلي المدمجة.');

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

CREATE TABLE `user_info` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `bio` text NOT NULL,
  `skills` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_info`
--

INSERT INTO `user_info` (`id`, `name`, `bio`, `skills`) VALUES
(1, 'عبدالجبار', 'أنا عبدالجبار، طالب هندسة برمجيات طموح بجامعة حائل. أمتلك شغفاً كبيراً بتطوير تطبيقات الويب وحل المشكلات البرمجية. أسعى دائماً لتعلم أحدث التقنيات لبناء مواقع تفاعلية تخدم المستخدمين بشكل فعال وتلبي احتياجات السوق البرمجي.', 'PHP, MySQL, HTML5, CSS3, JavaScript, Git');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_info`
--
ALTER TABLE `user_info`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_info`
--
ALTER TABLE `user_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
