-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 07, 2026 at 01:19 PM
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
-- Database: `7x_blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `author` varchar(100) DEFAULT '7X SYSTEM'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `content`, `author`) VALUES
(27, 'Neural Networks: Dreaming in Code', 'Artificial Intelligence is no longer just processing data; it\'s generating art, writing code, and simulating human conversation. But what happens inside the hidden layers of a neural network? Join me as we demystify the black box of deep learning and explore how algorithms learn to \"dream\" in the digital age.', 'SOULAYMAN 7X'),
(28, 'Zero-Trust: Cyber-Resilience in a Hyper-Connected World', 'The modern web is a digital battlefield. With the rise of automated botnets and AI-driven attacks, traditional firewalls are obsolete. This article explores the concept of \"Zero-Trust Architecture\" and how cryptographic protocols are paving the way for a more secure, tamper-proof internet ecosystem.', 'SOULAYMAN 7X'),
(29, 'The Quantum Leap: Beyond Binary Systems', 'As we approach the physical limits of classical silicon processors, quantum computing emerges from the realm of theory into reality. By harnessing the strange properties of superposition and entanglement, the Nexus systems of tomorrow will solve complex cryptographic puzzles in mere seconds. Are we ready?', 'RAYAN'),
(30, 'الويب 4.0 واللامركزية: فجر جديد للإنترنت', 'نحن نقف على حافة ثورة رقمية جديدة. الويب 3.0 ليس مجرد مصطلح تسويقي، بل هو إعادة هيكلة جذرية لكيفية امتلاكنا للبيانات. من خلال تقنيات البلوك تشين (Blockchain) والعقود الذكية، ننتقل من شبكة تسيطر عليها كيانات مركزية ضخمة إلى نظام بيئي لامركزي يعيد القوة والخصوصية إلى المستخدم. في خوادم 7X_NEXUS، نستكشف كيف ستشكل هذه التقنيات التشفيرية مستقبل تفاعلنا الرقمي.', 'SOULAYMAN ');

-- --------------------------------------------------------

--
-- Table structure for table `article_images`
--

CREATE TABLE `article_images` (
  `id` int(11) NOT NULL,
  `article_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `is_main` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `article_images`
--

INSERT INTO `article_images` (`id`, `article_id`, `image_path`, `alt_text`, `is_main`, `created_at`) VALUES
(6, 27, 'uploads/1775551572_7X_Gemini_Generated_Image_myqtgrmyqtgrmyqt.png', '', 1, '2026-04-07 08:46:12'),
(7, 28, 'uploads/1775551657_7X_téléchargement (1).jpg', '', 1, '2026-04-07 08:47:37'),
(8, 29, 'uploads/1775551730_7X_téléchargement (2).jpg', '', 1, '2026-04-07 08:48:50'),
(9, 30, 'uploads/1775551861_7X_téléchargement (3).jpg', '', 1, '2026-04-07 08:51:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'member'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `role`) VALUES
(1, 'SOULAYMAN 7X', 'admin@7x.com', 'admin'),
(2, 'Alice dev', 'alice@7x.com', 'member'),
(5, 'NEO 7X', 'neo@7x.com', 'admin'),
(9, 'ahmed', 'ahmed@7x.com', 'member'),
(10, 'Emma', 'emma@7x.com', 'member'),
(12, 'Imran', 'imran@7x.com', 'editor'),
(14, 'Mohamed', 'mohamed@7x.com', 'member'),
(15, 'Imane', 'imane@7x.com', 'member'),
(16, 'SOULAYMAN IDBAHA', 'soulaymanidbaha444@gmail.com', 'member'),
(17, 'test', 'test@7x.com', 'member'),
(22, '7X', '7x@7x.com', 'member'),
(26, 'zakarya', 'zakarya@7x.com', 'member'),
(29, 'assma', 'assma@7x.com', 'member');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article_images`
--
ALTER TABLE `article_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_id` (`article_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `article_images`
--
ALTER TABLE `article_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `article_images`
--
ALTER TABLE `article_images`
  ADD CONSTRAINT `article_images_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
