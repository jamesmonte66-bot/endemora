-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 06:28 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `endemora`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$12$7ut4gmOS/8rfINUJTmLiIuqVUTSlvvzkc0nfXrYXyJJZMbsJ.vvq.', '2026-11-25 23:47:04');

-- --------------------------------------------------------

--
-- Table structure for table `conservation_status`
--

CREATE TABLE `conservation_status` (
  `id` int(11) NOT NULL,
  `status_name` varchar(80) NOT NULL,
  `status_code` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conservation_status`
--

INSERT INTO `conservation_status` (`id`, `status_name`, `status_code`) VALUES
(1, 'Critically Endangered', 'CR'),
(2, 'Endangered', 'EN'),
(3, 'Vulnerable', 'VU'),
(4, 'Near Threatened', 'NT'),
(5, 'Least Concern', 'LC'),
(6, 'Not Evaluated', 'NE');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Unread','Read','Replied') DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `family`
--

CREATE TABLE `family` (
  `id` int(11) NOT NULL,
  `family_name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `family`
--

INSERT INTO `family` (`id`, `family_name`) VALUES
(1, 'Bovidae'),
(5, 'Cervidae'),
(7, 'Cynocephalidae'),
(14, 'Erinaceidae'),
(10, 'Hystricidae'),
(9, 'Manidae'),
(11, 'Mephitidae'),
(8, 'Muridae'),
(6, 'Pteropodidae'),
(13, 'Sciuridae'),
(3, 'Suidae'),
(2, 'Tarsiidae'),
(4, 'Tragulidae'),
(12, 'Tupaiidae');

-- --------------------------------------------------------

--
-- Table structure for table `local_name`
--

CREATE TABLE `local_name` (
  `id` int(11) NOT NULL,
  `species_id` int(11) NOT NULL,
  `name` varchar(180) NOT NULL,
  `language` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `region`
--

CREATE TABLE `region` (
  `id` int(11) NOT NULL,
  `region_name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `region`
--

INSERT INTO `region` (`id`, `region_name`) VALUES
(7, 'Balabac Island Group'),
(11, 'Bohol'),
(18, 'Bugsuk'),
(15, 'Busuanga'),
(6, 'Calamian Islands'),
(17, 'Calauit'),
(14, 'Cebu'),
(16, 'Culion'),
(8, 'Dinagat Islands'),
(10, 'Leyte'),
(1, 'Luzon'),
(3, 'Mindanao'),
(5, 'Mindoro'),
(13, 'Negros'),
(4, 'Palawan'),
(12, 'Panay'),
(19, 'Ramos Island'),
(9, 'Samar'),
(2, 'Visayas');

-- --------------------------------------------------------

--
-- Table structure for table `species`
--

CREATE TABLE `species` (
  `id` int(11) NOT NULL,
  `scientific_name` varchar(180) NOT NULL,
  `common_name` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `is_endemic` enum('Yes','No','To verify') NOT NULL DEFAULT 'To verify',
  `family_id` int(11) NOT NULL,
  `status_id` int(11) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `image_photographer` varchar(180) DEFAULT NULL,
  `image_license` varchar(120) DEFAULT NULL,
  `image_source_url` varchar(500) DEFAULT NULL,
  `source` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `species`
--

INSERT INTO `species` (`id`, `scientific_name`, `common_name`, `description`, `is_endemic`, `family_id`, `status_id`, `image_url`, `image_photographer`, `image_license`, `image_source_url`, `source`, `created_at`, `updated_at`) VALUES
(1, 'Bubalus mindorensis', 'Tamaraw', NULL, 'Yes', 1, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Bubalus_mindorensis_by_Gregg_Yan_02.jpg', 'Gregg Yan', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Bubalus_mindorensis_by_Gregg_Yan_02.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:32:15'),
(2, 'Carlito syrichta', 'Philippine Tarsier', NULL, 'Yes', 2, 4, 'https://upload.wikimedia.org/wikipedia/commons/5/55/Philippine_tarsier.jpg', 'Killyridols', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Philippine_tarsier.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:22:32'),
(3, 'Sus cebifrons', 'Visayan Warty Pig', NULL, 'Yes', 3, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Visayan_Warty_Pigs_(Sus_cebifrons)_by_Gregg_Yan.jpg', 'Shukran888', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Visayan_Warty_Pigs_(Sus_cebifrons)_by_Gregg_Yan.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:23:19'),
(4, 'Tragulus nigricans', 'Balabac Chevrotain', NULL, 'Yes', 4, 2, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tragulus_nigricans.jpg', 'Klaus Rudloff', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Tragulus_nigricans.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:26:02'),
(5, 'Axis calamianensis', 'Calamian Deer', NULL, 'Yes', 5, 2, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Axis_calamianensis.jpg', 'Scott Hanko', 'CC BY-SA 2.0', 'https://commons.wikimedia.org/wiki/File:Axis_calamianensis.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:26:02'),
(6, 'Otopteropus cartilagonodus', 'Luzon Pygmy Fruit Bat', NULL, 'Yes', 6, 5, 'https://storage.googleapis.com/drupal-proj-noah/migrated-files/bloNvQLC9OxtBx2s4jn7bfywQoxE8eG9aURvBGlQXh9vV6YtwKiah8DWbdVztkJmdzh6URB72CJ6lfqfmuHPTqXgZdIdddZTYlg.jpg', 'John B.', 'Not confirmed', 'https://projectnoah.org/spottings/luzon-fruit-bat', NULL, '2026-11-25 23:47:04', '2026-11-26 00:40:24'),
(7, 'Cynocephalus volans', 'Philippine Colugo', NULL, 'Yes', 7, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Cynocephalus_volans_216446743.jpg', 'spacegecko', 'CC BY 4.0', 'https://commons.wikimedia.org/wiki/File:Cynocephalus_volans_216446743.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:26:02'),
(8, 'Phloeomys pallidus', 'Northern Luzon Giant Cloud Rat', NULL, 'Yes', 8, 5, 'https://live.staticflickr.com/5708/20637081221_8897460c4e_o.jpg', 'akhenatenator', 'CC0 1.0', 'https://commons.wikimedia.org/wiki/File:Northern_Luzon_Giant_Cloud_Rat_(Phloeomys_pallidus)_from_the_forests_of_the_Philippines_(A.2346.5)_@mcrmuseum_-NaturesLibrary_(20637081221).jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:34:11'),
(9, 'Manis culionensis', 'Philippine Pangolin', NULL, 'Yes', 9, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Philippine_Pangolin_Curled-up_by_Gregg_Yan.jpg', 'Shukran888', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Philippine_Pangolin_Curled-up_by_Gregg_Yan.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:34:11'),
(10, 'Rusa alfredi', 'Philippine Spotted Deer', NULL, 'Yes', 5, 2, 'https://upload.wikimedia.org/wikipedia/commons/2/27/Visayan_Spotted_Deer.jpg', 'Mhlayson', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Visayan_Spotted_Deer.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:26:34'),
(11, 'Acerodon jubatus', 'Golden-crowned Flying Fox', NULL, 'Yes', 6, 2, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/A_colony_of_Giant_Golden-Crowned_Flying_Fox_up_in_the_sky_in_the_Philippines.jpg', 'Luke Marcos Imbong', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:A_colony_of_Giant_Golden-Crowned_Flying_Fox_up_in_the_sky_in_the_Philippines.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:26:59'),
(12, 'Hystrix pumila', 'Philippine Porcupine', NULL, 'Yes', 10, 3, 'https://upload.wikimedia.org/wikipedia/commons/7/7e/Philippine_porcupine_sa_Calauit_Safari_Park_-_Nakaharap.jpg', 'Paul Christian B. Yang-ed', 'CC BY 4.0', 'https://commons.wikimedia.org/wiki/File:Philippine_porcupine_sa_Calauit_Safari_Park_-_Nakaharap.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:27:28'),
(13, 'Rusa marianna', 'Philippine Brown Deer', NULL, 'Yes', 5, 3, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Rusa_marianna_by_Gregg_Yan.jpg', 'Gregg Yan', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Rusa_marianna_by_Gregg_Yan.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:34:11'),
(14, 'Mydaus marchei', 'Palawan Stink Badger', NULL, 'Yes', 11, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Mydaus_marchei_Palawan_stink_badger_Huet_1887.jpg', 'G. Huet', 'Public Domain', 'https://commons.wikimedia.org/wiki/File:Mydaus_marchei_Palawan_stink_badger_Huet_1887.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:34:41'),
(15, 'Tupaia everetti', 'Mindanao Treeshrew', NULL, 'Yes', 12, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tupaia_everetti.jpg', 'Katie Sayers', 'CC0 1.0', 'https://commons.wikimedia.org/wiki/File:Tupaia_everetti.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:38:18'),
(16, 'Dobsonia chapmani', 'Philippine Naked-backed Fruit Bat', NULL, 'Yes', 6, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Philippine_naked-backed_fruit_bat_(Dobsonia_chapmani).jpg', 'MARK KINETH CASINDAC (Kramthenik27)', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Philippine_naked-backed_fruit_bat_(Dobsonia_chapmani).jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:34:39'),
(17, 'Haplonycteris fischeri', 'Fischer\'s Pygmy Fruit Bat', NULL, 'Yes', 6, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Haplonycteris_fischeri.jpg', 'Unknown author', 'Public domain (Philippines government work)', 'https://commons.wikimedia.org/wiki/File:Haplonycteris_fischeri.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:34:11'),
(18, 'Sundasciurus rabori', 'Palawan Montane Squirrel', NULL, 'To verify', 13, 6, NULL, NULL, NULL, NULL, NULL, '2026-11-25 23:47:04', '2026-11-25 23:47:04'),
(19, 'Podogymnura truei', 'Mindanao Moonrat', NULL, 'Yes', 14, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Podogymnura_truei.jpg', 'Unknown author', 'CC0 1.0', 'https://commons.wikimedia.org/wiki/File:Podogymnura_truei.jpg', NULL, '2026-11-25 23:47:04', '2026-11-26 00:36:08'),
(20, 'Podogymnura aureospinula', 'Dinagat Gymnure', NULL, 'Yes', 14, 2, 'https://zenodo.org/record/6639418/files/figure.png', 'Scientific illustration; original illustrator not identified', 'Not confirmed', 'https://zenodo.org/record/6639418', NULL, '2026-11-25 23:47:04', '2026-11-26 00:40:27');

-- --------------------------------------------------------

--
-- Table structure for table `species_region`
--

CREATE TABLE `species_region` (
  `species_id` int(11) NOT NULL,
  `region_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `species_region`
--

INSERT INTO `species_region` (`species_id`, `region_id`) VALUES
(1, 5),
(2, 3),
(2, 9),
(2, 10),
(2, 11),
(3, 12),
(3, 13),
(4, 7),
(4, 18),
(4, 19),
(5, 6),
(5, 15),
(5, 16),
(5, 17),
(6, 1),
(7, 3),
(8, 1),
(9, 4),
(10, 12),
(10, 13),
(11, 1),
(11, 2),
(11, 3),
(12, 4),
(12, 15),
(13, 1),
(13, 3),
(14, 4),
(15, 3),
(16, 13),
(16, 14),
(17, 1),
(17, 2),
(17, 3),
(18, 4),
(19, 3),
(20, 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `conservation_status`
--
ALTER TABLE `conservation_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `status_name` (`status_name`),
  ADD UNIQUE KEY `status_code` (`status_code`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `family`
--
ALTER TABLE `family`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `family_name` (`family_name`);

--
-- Indexes for table `local_name`
--
ALTER TABLE `local_name`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_local_species` (`species_id`);

--
-- Indexes for table `region`
--
ALTER TABLE `region`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `region_name` (`region_name`);

--
-- Indexes for table `species`
--
ALTER TABLE `species`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `scientific_name` (`scientific_name`),
  ADD KEY `fk_species_family` (`family_id`),
  ADD KEY `fk_species_status` (`status_id`);

--
-- Indexes for table `species_region`
--
ALTER TABLE `species_region`
  ADD PRIMARY KEY (`species_id`,`region_id`),
  ADD KEY `fk_sr_region` (`region_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `conservation_status`
--
ALTER TABLE `conservation_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `family`
--
ALTER TABLE `family`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `local_name`
--
ALTER TABLE `local_name`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `region`
--
ALTER TABLE `region`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `species`
--
ALTER TABLE `species`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `local_name`
--
ALTER TABLE `local_name`
  ADD CONSTRAINT `fk_local_species` FOREIGN KEY (`species_id`) REFERENCES `species` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `species`
--
ALTER TABLE `species`
  ADD CONSTRAINT `fk_species_family` FOREIGN KEY (`family_id`) REFERENCES `family` (`id`),
  ADD CONSTRAINT `fk_species_status` FOREIGN KEY (`status_id`) REFERENCES `conservation_status` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `species_region`
--
ALTER TABLE `species_region`
  ADD CONSTRAINT `fk_sr_region` FOREIGN KEY (`region_id`) REFERENCES `region` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sr_species` FOREIGN KEY (`species_id`) REFERENCES `species` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
