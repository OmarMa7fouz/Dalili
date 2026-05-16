-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 07:18 PM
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
-- Database: `programming www`
--

-- --------------------------------------------------------

--
-- Table structure for table `place-img`
--

DROP TABLE IF EXISTS `place-img`;
CREATE TABLE `place-img` (
  `img-id` int(100) NOT NULL,
  `place-id` int(100) NOT NULL,
  `img-path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `place-img`
--

INSERT INTO `place-img` (`img-id`, `place-id`, `img-path`) VALUES
(1, 1, 'img/home/skiegypt1.jpg'),
(2, 1, 'img/home/skiegypt2.jpg'),
(3, 1, 'img/home/skiegypt3.jpg'),
(4, 1, 'img/home/skiegypt4.jpg'),
(5, 1, 'img/home/skiegypt5.jpg'),
(6, 1, 'img/home/skiegypt6.jpg'),
(7, 2, 'img/home/voxcinema1.jpg'),
(8, 2, 'img/home/voxcinema2.jpg'),
(9, 2, 'img/home/voxcinema3.jpg'),
(10, 2, 'img/home/voxcinema4.jpg'),
(11, 2, 'img/home/voxcinema5.jpg'),
(12, 2, 'img/home/voxcinema6.jpg'),
(13, 3, 'img/home/alexliberary1.jpg'),
(14, 3, 'img/home/alexliberary2.jpg'),
(15, 3, 'img/home/alexliberary3.jpg'),
(16, 3, 'img/home/alexliberary4.jpg'),
(17, 3, 'img/home/alexliberary5.jpg'),
(18, 3, 'img/home/alexliberary6.jpg'),
(19, 4, 'img/home/papo1.avif'),
(20, 4, 'img/home/papo2.jpg'),
(21, 4, 'img/home/papo3.jpg'),
(22, 4, 'img/home/papo4.jpeg'),
(23, 4, 'img/home/papo5.jpg'),
(24, 4, 'img/home/papo6.avif'),
(25, 5, 'img/home/sc1.jpg'),
(26, 5, 'img/home/sc2.jpg'),
(27, 5, 'img/home/sc3.jpg'),
(28, 5, 'img/home/sc4.jpg'),
(29, 5, 'img/home/sc5.jpg'),
(30, 5, 'img/home/sc6.jpg'),
(31, 6, 'img/home/gravitycode1.jpg'),
(32, 6, 'img/home/gravitycode2.jpg'),
(33, 6, 'img/home/gravitycode3.jpg'),
(34, 6, 'img/home/gravitycode4.jpg'),
(35, 6, 'img/home/gravitycode5.jpg'),
(36, 6, 'img/home/gravitycode6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

DROP TABLE IF EXISTS `places`;
CREATE TABLE `places` (
  `id` int(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `category` varchar(70) NOT NULL,
  `main-img` varchar(255) NOT NULL,
  `lat` varchar(50) DEFAULT NULL,
  `lng` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`id`, `title`, `description`, `city`, `category`, `main-img`, `lat`, `lng`) VALUES
(1, 'Ski Egypt', 'Ski Egypt, located in Mall of Egypt, is Africa’s first indoor ski resort and snow park. Offering a freezing -4°C environment, it’s the perfect escape from the city heat. Whether you want to learn skiing, go snowboarding, or enjoy the Snow Park with its massive slides and polar-themed rides, there’s something for everyone.', 'Cairo', 'اماكن ترفيهيه', 'img\\fromlocation\\ski-egypt.jpeg', '29.973400', '31.018200'),
(2, 'Fox Cinema ', 'Located in Mall of Egypt and VOX offers a variety of world-class experiences, including the massive MAX screens, the immersive 4DX with motion seats and environmental effects, and the luxurious GOLD experience for fine dining while watching.', 'Cairo', 'اماكن ترفيهيه', 'img/fromlocation/cinema-vox.jpg', '29.972500', '31.018000'),
(3, 'مكتبة الإسكندرية', 'مكتبة الإسكندرية الجديدة هي واحدة من أهم الصروح الثقافية في العالم، تضم ملايين الكتب ومتاحف ومعارض فنية وقبة سماوية مذهلة.', 'Alex', 'اماكن اثريه', 'img/home/Bibliotheca-Alexandrina-webp.webp', '31.208900', '29.909200'),
(4, 'Padel Point', 'من أفضل ملاعب البادل في الإسماعيلية، توفر تجربة رياضية مميزة في بيئة مجهزة بالكامل وتناسب جميع المستويات من المبتدئين للمحترفين.', 'Ismailia', 'اماكن رياضيه', 'img/home/padel-point-asmaailia.webp', '30.604300', '32.272300'),
(5, 'سانت كاترين', 'دير سانت كاترين في سيناء هو أحد أقدم الأديرة العاملة في العالم، يقع في منطقة جبلية ساحرة توفر تجربة تسلق جبل موسى ومشاهدة شروق الشمس الرائع.', 'Sinai', 'اماكن اثريه', 'img/home/سانت كاترين.jpg', '28.555900', '33.976000'),
(6, 'Gravity Code', 'أول حديقة ترامبولين في مصر، تقدم تجربة قفز حر ممتعة ومليئة بالطاقة وتناسب جميع الأعمار. مكان مثالي لكسر الروتين وقضاء وقت ممتع.', 'Cairo', 'اماكن ترفيهيه', 'img/fromlocation/gravity-code-almaza-city-center.jpg', '30.083300', '31.361900');

-- --------------------------------------------------------

--
-- Table structure for table `user-data`
--

DROP TABLE IF EXISTS `user-data`;
CREATE TABLE `user-data` (
  `id` int(100) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user-data`
--

INSERT INTO `user-data` (`id`, `fullname`, `username`, `email`, `password`) VALUES
(1, 'mariem mohamed ', 'mariem', 'm.mostafa4430@su.edu.eg', '123'),
(2, 'mariem mohamed ', 'mariem', 'm.mostafa44@su.edu.eg', '123'),
(3, 'mariem mohamed ', 'mariem', 'm.mostafa30@su.edu.eg', '111'),
(4, 'mariem mohamed ', 'mariem', 'm.mostafa@su.edu.eg', '111'),
(5, 'mariem mohamed ', 'mariem', 'm.mostafa1010@su.edu.eg', '111');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `place-img`
--
ALTER TABLE `place-img`
  ADD PRIMARY KEY (`img-id`),
  ADD KEY `place-id` (`place-id`);

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user-data`
--
ALTER TABLE `user-data`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `place-img`
--
ALTER TABLE `place-img`
  MODIFY `img-id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user-data`
--
ALTER TABLE `user-data`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `place-img`
--
ALTER TABLE `place-img`
  ADD CONSTRAINT `place-img_ibfk_1` FOREIGN KEY (`place-id`) REFERENCES `places` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
--
-- Table structure for table `favorites`
--

CREATE TABLE IF NOT EXISTS `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `place_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_place` (`user_id`, `place_id`),
  CONSTRAINT `fav_user_fk` FOREIGN KEY (`user_id`) REFERENCES `user-data` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fav_place_fk` FOREIGN KEY (`place_id`) REFERENCES `places` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
