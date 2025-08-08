-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2025 at 06:40 AM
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
-- Database: `school`
--

-- --------------------------------------------------------

--
-- Table structure for table `aims`
--

CREATE TABLE `aims` (
  `id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `num` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aims`
--

INSERT INTO `aims` (`id`, `image`, `num`, `title`) VALUES
(7, 'aim1.png', '100%', 'رضا أولياء الأمور'),
(8, 'aim2.png', '104', 'المدرسين المعتمدين'),
(9, 'aim3.png', '6220', 'الطلبة الملتحقين'),
(10, 'aim4.png', '10245', 'الطلبة المتخرجين');

-- --------------------------------------------------------

--
-- Table structure for table `main`
--

CREATE TABLE `main` (
  `id` int(11) NOT NULL,
  `image-logo` varchar(100) NOT NULL,
  `image-bg` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `detail` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `main`
--

INSERT INTO `main` (`id`, `image-logo`, `image-bg`, `address`, `detail`) VALUES
(3, 'logo.png', 'bg-main.png', 'المدارس الأميرية', 'AScxSCscscc');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `section` varchar(100) NOT NULL,
  `date` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `details` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `image`, `section`, `date`, `title`, `details`) VALUES
(2, 'card1.png', 'الحاسوب      ', '15 يناير', 'طلابنا يبدعون ببالحاسوب', 'أدخل تفاصيل القسم'),
(3, 'card2.png', 'اللعب    ', '12 ابريل', 'طلاب مدرستنا يلعبون', 'أدخل تفاصيل القسم'),
(4, 'card3.png', 'القرطاسية', '29 مايو', 'توزيع القرطاسية', ' أدخل تفاصيل القسم أدخل تفاصيل القسم أدخل تفاصيل القسم أدخل تفاصيل القسم');

-- --------------------------------------------------------

--
-- Table structure for table `says`
--

CREATE TABLE `says` (
  `id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `details` varchar(100) NOT NULL,
  `date` varchar(100) NOT NULL,
  `place` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `says`
--

INSERT INTO `says` (`id`, `image`, `title`, `details`, `date`, `place`) VALUES
(1, 'says.png', 'محمد خليل', 'أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول', '12 ابريل', 'في الجنة'),
(2, 'Basic_Ui__28186_29.jpg', 'عبدالله فتحي', 'أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول', '29 مايو', 'في النار'),
(3, 'ش1 (463).png', 'رأفت بن ال وجدان', 'أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول', '05/5/2004', 'أستراليا'),
(4, 'ش1 (471).png', 'شيرين فايز', 'أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول أدخل تفاصيل القول', '20/9/1988', 'الهند');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `details` varchar(100) NOT NULL,
  `class-bg` varchar(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `image`, `title`, `details`, `class-bg`) VALUES
(10, 'box1.png', 'أكفأ المعلمينsdcsc', 'أدخل تفاصٍسيبششثبشسيب]}ئسيييل القسم', '1'),
(11, 'box2.png', 'الكتب و المكتبات', 'أدخل تفاصيل القسمٍ]}سيؤشس]معسبايكسنيىؤ', '2'),
(12, 'box3.png', 'الدروس المباشرة', 'أدخل تفاصيل القسم ٍأدخل تفاصيل القسم ٍأدخل تفاصيل القسم ٍ أدخل تفاصيل القسم ٍ', '3'),
(13, 'box4.png', 'الشهادات', 'أدخل تفاصيل القسم أدخل تفاصيل القسم أدخل تفاصيل القسم أدخل تفاصيل القسم', '4');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(45, 'zoher', 'anahema2468@gmail.com', '123'),
(48, 'khaleel', 'lbraheemnateel@gmail.com', 'wddd');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aims`
--
ALTER TABLE `aims`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `main`
--
ALTER TABLE `main`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `says`
--
ALTER TABLE `says`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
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
-- AUTO_INCREMENT for table `aims`
--
ALTER TABLE `aims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `main`
--
ALTER TABLE `main`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `says`
--
ALTER TABLE `says`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
