-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 04:41 AM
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

--
-- Dumping data for table `local_name`
--

INSERT INTO `local_name` (`id`, `species_id`, `name`, `language`) VALUES
(1, 4, 'Pilandok', 'Filipino'),
(2, 7, 'Kagwang', 'Bisaya'),
(4, 2, 'Mago', 'Waray'),
(5, 2, 'Mamag', 'Mindanao'),
(7, 1, 'Tamaraw', 'Filipino'),
(9, 2, 'Malmag', 'Mindanao'),
(10, 2, 'Tagsing', 'Taga-Kaolo'),
(11, 2, 'Magau', 'Leyte'),
(12, 2, 'Maga-tilok-iok', 'Manobo'),
(13, 5, 'Usa', 'Filipino'),
(15, 17, 'Munting paniking prutas ni Fischer', 'Filipino (descriptive)'),
(16, 11, 'Paniking may gintong korona', 'Filipino (descriptive)'),
(18, 19, 'Moonrat ng Mindanao', 'Filipino (descriptive)'),
(19, 15, 'Munting mamalya sa puno ng Mindanao', 'Filipino (descriptive)'),
(20, 8, 'Bu-ot', 'Local vernacular (Northern Luzon)'),
(22, 13, 'Usa', 'Filipino'),
(23, 16, 'Paniking prutas na walang balahibo sa likod', 'Filipino (descriptive)'),
(24, 9, 'Balintong', 'Palawan vernacular'),
(26, 10, 'Usang may batik', 'Filipino (descriptive)'),
(27, 3, 'Baboy-ramo ng Visayas', 'Filipino (descriptive)'),
(30, 6, 'Munting paniking prutas ng Luzon', 'Filipino (descriptive)'),
(31, 20, 'Munting mamalya ng Dinagat', 'Filipino (descriptive)'),
(32, 14, 'Pantot', 'Palawan'),
(33, 18, 'Ardilyang bundok ng Palawan', 'Filipino (descriptive)'),
(34, 12, 'Dugyan', 'Palawan vernacular');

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
  `physical_size` text DEFAULT NULL,
  `coloration` text DEFAULT NULL,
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

INSERT INTO `species` (`id`, `scientific_name`, `common_name`, `description`, `physical_size`, `coloration`, `is_endemic`, `family_id`, `status_id`, `image_url`, `image_photographer`, `image_license`, `image_source_url`, `source`, `created_at`, `updated_at`) VALUES
(1, 'Bubalus mindorensis', 'Tamaraw', 'The Tamaraw is a critically endangered wild buffalo endemic to Mindoro Island in the Philippines. It belongs to the family Bovidae and is known for its compact body, dark-colored coat, sturdy legs, and distinctive V-shaped horns. Both males and females possess horns, which are important identifying characteristics of the species. The Tamaraw generally inhabits grasslands, forest edges, and other suitable natural environments where food and cover are available. Its diet consists mainly of grasses and other vegetation, which it obtains through grazing. It is generally more solitary than many other wild bovines and is adapted to the island environments of Mindoro. The species has experienced significant population pressure from habitat loss, hunting, and human activities. Conservation efforts focus on protecting remaining habitats, monitoring wild populations, and reducing threats to its survival. As one of the most recognizable endemic mammals of the Philippines, the Tamaraw is an important symbol of national wildlife conservation.', 'Head and body: approximately 180-220 cm; shoulder height: approximately 100-120 cm; weight: approximately 200-300 kg.', 'Generally dark brown to black, with short, coarse hair and grayish to black skin. Both sexes possess short, V-shaped horns.', 'Yes', 1, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Bubalus_mindorensis_by_Gregg_Yan_02.jpg', 'Gregg Yan', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Bubalus_mindorensis_by_Gregg_Yan_02.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(2, 'Carlito syrichta', 'Philippine Tarsier', 'The Philippine Tarsier is a small nocturnal primate native to the Philippines and is recognized by its exceptionally large eyes, rounded head, long hind limbs, and elongated tail. It belongs to the family Tarsiidae and is adapted to moving through trees and dense vegetation. Its large eyes help it see in low-light conditions, while its strong hind legs allow it to leap between branches and other supports when searching for food. Unlike many primates that consume considerable amounts of plant material, the Philippine Tarsier is primarily carnivorous and feeds on insects, spiders, and other small animals. It generally occupies forest habitats with sufficient vegetation for shelter, hunting, and movement. Its specialized feeding behavior makes it an important predator of small invertebrates within its ecosystem. Habitat destruction, disturbance, and inappropriate wildlife handling can affect its survival. Protecting natural forest environments and promoting responsible wildlife conservation are important for this species.', 'Head and body: approximately 8.5-16 cm; tail: approximately 13-28 cm; weight: approximately 80-160 g.', 'Generally brown, grayish-brown, or reddish-brown fur, with a lighter underside and very large golden-brown eyes.', 'Yes', 2, 4, 'https://upload.wikimedia.org/wikipedia/commons/5/55/Philippine_tarsier.jpg', 'Killyridols', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Philippine_tarsier.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(3, 'Sus cebifrons', 'Visayan Warty Pig', 'The Visayan Warty Pig is a critically endangered wild pig endemic to the Visayan Islands in the central Philippines. It belongs to the family Suidae and is recognized by its dark body, elongated snout, strong legs, and distinctive facial warts, which are particularly noticeable in adult males. Males may also develop a prominent mane of coarse hair along the head and back. The species inhabits forest environments where it searches for food using its strong snout and sense of smell. Its diet is varied and may include roots, fruits, seeds, insects, and other available food materials. Through rooting and feeding activities, it interacts with forest soil and vegetation. The species has suffered from habitat destruction, hunting, and the reduction of suitable forest environments. Conservation programs focus on protecting remaining habitats, supporting captive breeding where appropriate, and maintaining viable wild populations. Its survival is important for preserving the unique biodiversity of the Visayan Islands.', 'Head and body: approximately 90-150 cm; shoulder height: approximately 50-70 cm. Adult males are generally larger.', 'Generally dark brown to blackish fur, with a lighter mane and distinctive facial warts, especially in adult males.', 'Yes', 3, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Visayan_Warty_Pigs_(Sus_cebifrons)_by_Gregg_Yan.jpg', 'Shukran888', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Visayan_Warty_Pigs_(Sus_cebifrons)_by_Gregg_Yan.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(4, 'Tragulus nigricans', 'Balabac Chevrotain', 'A small, hoofed mammal endemic to the Balabac island group in southern Palawan, the Balabac Chevrotain is one of the distinctive terrestrial mammals of the Philippines. It has a compact body, slender legs, a pointed snout, and a relatively short tail. Despite its deer-like appearance, it belongs to the family Tragulidae, a group of primitive small hoofed mammals. It is primarily associated with forest habitats, where dense vegetation provides shelter and protection. Its diet consists mainly of leaves, shoots, fallen fruits, and other available plant materials. The species generally relies on its small body size, quiet movements, and natural camouflage to avoid predators. As a native herbivore, it contributes to the ecological processes of its forest environment through its feeding activities and interactions with vegetation. Its restricted geographic distribution makes the protection of suitable habitats particularly important for its long-term survival.', 'Head and body: 40-47.5 cm; tail: 6.5-8.5 cm; shoulder height: approximately 18 cm; weight: approximately 3.7-3.9 kg.', 'Dark brown to blackish-brown upper coat, white chin and underside, and three distinctive white stripes on the throat.', 'Yes', 4, 2, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tragulus_nigricans.jpg', 'Klaus Rudloff', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Tragulus_nigricans.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:34'),
(5, 'Axis calamianensis', 'Calamian Deer', 'The Calamian Deer is a small deer species native to the Calamian Islands of northern Palawan, particularly Busuanga, Culion, and surrounding islands. It has a relatively compact body, slender legs, large ears, and a narrow face. Adult males develop antlers, which distinguish them from females. The species occupies different natural environments, including grasslands, open woodland, forest edges, and areas with available vegetation. It feeds on grasses, leaves, young shoots, and other plant materials. Its feeding behavior helps connect different vegetation communities within its habitat. The Calamian Deer is adapted to the island environments where it occurs, although habitat alteration and human activities can affect the availability of suitable living areas. Its limited distribution makes the conservation of remaining natural habitats essential to maintaining its wild populations.', 'Adult body length: approximately 100-130 cm; shoulder height: approximately 60-70 cm. Measurements vary between individuals.', 'Generally dark brown to grayish-brown, with a lighter underside and a short tail. Adult males develop antlers.', 'Yes', 5, 2, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Axis_calamianensis.jpg', 'Scott Hanko', 'CC BY-SA 2.0', 'https://commons.wikimedia.org/wiki/File:Axis_calamianensis.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:34'),
(6, 'Otopteropus cartilagonodus', 'Luzon Pygmy Fruit Bat', 'The Luzon Pygmy Fruit Bat is a small fruit-eating bat endemic to Luzon Island in the Philippines. It belongs to the family Pteropodidae and is adapted to life within forest environments, where trees provide food and shelter. Its compact body, relatively large eyes, and wings allow it to move through forest vegetation and access fruit-bearing plants. The species primarily feeds on small fruits and other available plant materials. By consuming fruits and moving between feeding locations, it can contribute to the dispersal of seeds within its natural habitat. This ecological function supports the regeneration and maintenance of forest vegetation. Its survival is closely connected to the condition of native forests and the availability of suitable feeding and roosting sites. Protecting forest ecosystems in Luzon is therefore important for maintaining populations of this specialized Philippine fruit bat.', 'Head and body: approximately 7.5 cm; forearm: approximately 4.4-5 cm; weight: approximately 15-19 g.', 'Generally brown to dark brown, with lighter brown or grayish fur on the underside.', 'Yes', 6, 5, 'https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcTXoxwwipqKkqXJJMjkjAeqYBGbuFjilf0kgwSpN5GzeciW6U4R', 'John B.', 'Not confirmed', 'https://projectnoah.org/spottings/luzon-fruit-bat', NULL, '2026-11-25 23:47:04', '2026-12-06 05:35:14'),
(7, 'Cynocephalus volans', 'Philippine Colugo', 'The Philippine Colugo, commonly called the Philippine flying lemur, is an unusual tree-dwelling mammal endemic to the Philippines. Despite its common name, it is not a true lemur and does not fly in the same way as bats. Instead, it glides between trees using a large skin membrane called a patagium, which extends along its body and limbs. This membrane allows it to travel between tree trunks and branches while avoiding movement on the forest floor. The species has large eyes adapted for its predominantly nocturnal lifestyle and possesses claws that help it cling to tree surfaces. Its diet consists mainly of leaves, flowers, buds, and other plant materials. By living among trees and feeding on vegetation, it forms part of the ecological community of Philippine forests. The availability of connected tree cover is particularly important because it depends on trees for movement, feeding, and shelter.', 'Head and body: approximately 33-42 cm; tail: approximately 17-27 cm; weight: approximately 1-2 kg.', 'Grayish-brown to dark brown fur, often with irregular pale markings that help provide camouflage against tree bark.', 'Yes', 7, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Cynocephalus_volans_216446743.jpg', 'spacegecko', 'CC BY 4.0', 'https://commons.wikimedia.org/wiki/File:Cynocephalus_volans_216446743.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(8, 'Phloeomys pallidus', 'Northern Luzon Giant Cloud Rat', 'The Northern Luzon Giant Cloud Rat is a large rodent endemic to northern Luzon in the Philippines. It belongs to the family Muridae and is known for its robust body, relatively long tail, strong limbs, and pale-colored fur. Unlike many smaller rodents, it is adapted to life in forest environments and spends considerable time in trees, where it searches for food and shelter. Its diet consists mainly of plant materials, including leaves, fruits, and other vegetation. Its large body and climbing adaptations help it move among branches and access available food sources. The species is an important component of northern Luzon forest ecosystems and represents the distinctive mammalian diversity of the region. Because it depends on suitable forest habitats, the loss and fragmentation of natural vegetation may affect its populations. Protecting forest areas and maintaining connected habitats are important for its long-term conservation.', 'Head and body: approximately 50-70 cm; tail: approximately 30-40 cm. Exact adult measurements vary.', 'Predominantly pale gray to creamy white, with darker gray or brown areas around the head and back.', 'Yes', 8, 5, 'https://live.staticflickr.com/5708/20637081221_8897460c4e_o.jpg', 'akhenatenator', 'CC0 1.0', 'https://commons.wikimedia.org/wiki/File:Northern_Luzon_Giant_Cloud_Rat_(Phloeomys_pallidus)_from_the_forests_of_the_Philippines_(A.2346.5)_@mcrmuseum_-NaturesLibrary_(20637081221).jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:34'),
(9, 'Manis culionensis', 'Philippine Pangolin', 'The Philippine Pangolin, also known as the Palawan Pangolin, is a unique mammal endemic to Palawan and nearby islands in the southwestern Philippines. It belongs to the family Manidae and is easily recognized by its body covered in overlapping keratin scales. These scales provide protection by allowing the animal to curl into a tight ball when threatened. It has a long, narrow snout, a small mouth, strong claws, and an elongated sticky tongue specially adapted for feeding on ants and termites. The species is primarily nocturnal and uses its claws to break into insect nests and search for food. It occupies forested areas and other suitable habitats where ants, termites, and shelter are available. As an insect-eating mammal, it contributes to the natural regulation of insect populations. Illegal hunting, wildlife trafficking, and habitat loss are serious threats to its survival, making its protection an important conservation priority.', 'Head and body: approximately 30-60 cm; tail: approximately 30-50 cm. Adult size varies.', 'Overlapping scales are generally brown to dark brown, while exposed skin and the underside are pale pinkish to grayish.', 'Yes', 9, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Philippine_Pangolin_Curled-up_by_Gregg_Yan.jpg', 'Shukran888', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Philippine_Pangolin_Curled-up_by_Gregg_Yan.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(10, 'Rusa alfredi', 'Philippine Spotted Deer', 'The Philippine Spotted Deer is an endangered deer endemic to the Visayan Islands in the central Philippines. It belongs to the family Cervidae and is recognized by its reddish-brown coat decorated with distinctive pale spots across its back and sides. These markings provide camouflage among forest vegetation and areas of filtered sunlight. Adult males develop antlers, while females generally do not possess them. The species inhabits forested environments and uses available vegetation for food and shelter. Its diet includes grasses, leaves, young shoots, and other plant materials. As a browsing and grazing mammal, it interacts with vegetation and contributes to the natural processes of its habitat. Habitat destruction and fragmentation have greatly affected the natural environments on which it depends. Protecting remaining forests, restoring degraded habitats, and supporting conservation programs are essential for maintaining the survival of this rare Philippine deer.', 'Head and body: approximately 125-130 cm; shoulder height: approximately 60-80 cm. Adult males have antlers.', 'Dark reddish-brown to deep brown coat with distinctive cream-colored spots across the back and sides.', 'Yes', 5, 2, 'https://upload.wikimedia.org/wikipedia/commons/2/27/Visayan_Spotted_Deer.jpg', 'Mhlayson', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Visayan_Spotted_Deer.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(11, 'Acerodon jubatus', 'Golden-crowned Flying Fox', 'The Golden-crowned Flying Fox, also known as the Golden-capped Fruit Bat, is one of the largest fruit bats in the world and is endemic to the Philippines. It is easily recognized by the golden or yellowish fur covering the top of its head, which contrasts with its predominantly dark body. Its broad wings allow it to travel between forest areas in search of fruiting trees. The species feeds mainly on fruits and plays an important ecological role through seed dispersal, helping maintain forest diversity and supporting natural vegetation regeneration. It commonly uses large trees as daytime roosting sites and may gather in colonies with other individuals. Its dependence on forest resources makes it vulnerable to habitat destruction, disturbance of roosting sites, and hunting. The conservation of mature forests and protection of important roosting areas are essential for the continued survival of this remarkable Philippine flying mammal.', 'Head and body: approximately 28-30 cm; forearm: approximately 18-19.5 cm; wingspan may exceed 1.5 m; weight: approximately 0.8-1.05 kg.', 'Dark brown to black body fur, with a distinctive golden to yellowish-brown crown and lighter brown fur around the neck.', 'Yes', 6, 2, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/A_colony_of_Giant_Golden-Crowned_Flying_Fox_up_in_the_sky_in_the_Philippines.jpg', 'Luke Marcos Imbong', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:A_colony_of_Giant_Golden-Crowned_Flying_Fox_up_in_the_sky_in_the_Philippines.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:34'),
(12, 'Hystrix pumila', 'Philippine Porcupine', 'The Philippine Porcupine is a rodent endemic to the Philippines and is particularly associated with Palawan and nearby islands. It belongs to the family Hystricidae and is recognized by its stocky body, short legs, and coat covered with sharp protective quills. These modified hairs serve as a defense against predators and are especially noticeable along its back and sides. The species is generally nocturnal and spends much of its time searching for food in terrestrial environments. Its diet includes roots, fruits, bark, leaves, and other plant materials available in its habitat. Its strong teeth and claws help it obtain food and move through vegetation. By consuming different plant materials, it interacts with local vegetation and contributes to the ecological processes of its environment. The continued protection of natural forest areas is important for maintaining suitable habitat and food resources for this distinctive Philippine rodent.', 'Head and body: approximately 40-60 cm; tail: approximately 10-20 cm. Measurements vary by individual.', 'Dark brown to black body fur with numerous black and whitish or yellowish quills covering the back and sides.', 'Yes', 10, 3, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcREhitN0diSCM14S-SJiF_JN_dhyktkt3qrGsHSV7utLA&s=10', 'Paul Christian B. Yang-ed', 'CC BY 4.0', 'https://commons.wikimedia.org/wiki/File:Philippine_porcupine_sa_Calauit_Safari_Park_-_Nakaharap.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:38:42'),
(13, 'Rusa marianna', 'Philippine Brown Deer', 'The Philippine Brown Deer is a native deer species found in several Philippine islands and is one of the country\'s important large terrestrial mammals. It belongs to the family Cervidae and has a relatively slender body, long legs, and a brown coat that provides camouflage within forest and grassland environments. Adult males develop antlers that are used in social interactions and competition. The species occupies different habitats, including forests, woodland edges, and grass-covered areas where food is available. Its diet consists mainly of grasses, leaves, shoots, and other vegetation. Through grazing and browsing, it interacts with plant communities and contributes to the movement of nutrients within its habitat. Its survival depends on the continued availability of suitable natural areas and adequate food resources. Habitat degradation, hunting, and human disturbance can affect its populations, making habitat protection an important conservation priority.', 'Head and body: approximately 100-130 cm; shoulder height: approximately 60-80 cm. Adult males develop antlers.', 'Generally reddish-brown to dark brown, with a lighter underside and a short tail.', 'Yes', 5, 3, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Rusa_marianna_by_Gregg_Yan.jpg', 'Gregg Yan', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Rusa_marianna_by_Gregg_Yan.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(14, 'Mydaus marchei', 'Palawan Stink Badger', 'The Palawan Stink Badger is a distinctive mammal endemic to Palawan and nearby islands in the southwestern Philippines. It belongs to the family Mephitidae and is related to skunks and other stink badgers. It has a stocky body, short legs, a pointed snout, and strong claws adapted for digging. The species generally occupies terrestrial habitats, where it searches for food among soil, leaf litter, and other ground materials. Its diet includes insects, earthworms, and other small animals, as well as other available food sources. Like other members of its family, it possesses specialized scent glands that can produce a strong-smelling defensive secretion when threatened. This defense helps discourage potential predators. Its ground-dwelling behavior and feeding activities make it part of the natural food-web system of Palawan. Protecting suitable forest and ground habitats is important for maintaining its populations.', 'Head and body: approximately 35-45 cm; tail: approximately 10-15 cm. Measurements vary among individuals.', 'Mostly dark brown to black, with lighter whitish or cream-colored markings on the head and upper body.', 'Yes', 11, 5, 'https://static.inaturalist.org/photos/41495315/medium.jpg', 'G. Huet', 'Public Domain', 'https://commons.wikimedia.org/wiki/File:Mydaus_marchei_Palawan_stink_badger_Huet_1887.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:37:10'),
(15, 'Tupaia everetti', 'Mindanao Treeshrew', 'The Mindanao Treeshrew is a small, active mammal endemic to Mindanao and nearby areas in the southern Philippines. It belongs to the family Tupaiidae and has a slender body, pointed snout, relatively large eyes, and a long tail that helps maintain balance while moving through vegetation. Although its appearance resembles that of a squirrel, it is classified separately from true squirrels and is more closely associated with other treeshrews. The species uses forest vegetation and ground-level environments while searching for food. Its diet includes insects, earthworms, fruits, and other small food items available in its habitat. Its daytime activities allow it to explore different feeding areas and interact with the surrounding forest environment. By consuming both animal and plant materials, it contributes to ecological food-web processes. The protection of suitable forest habitats is important for maintaining its natural populations.', 'Head and body: approximately 18.5-20 cm; tail: approximately 11.9-13.7 cm.', 'Generally brown to reddish-brown upper fur, with a lighter underside and a long, furry tail.', 'Yes', 12, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tupaia_everetti.jpg', 'Katie Sayers', 'CC0 1.0', 'https://commons.wikimedia.org/wiki/File:Tupaia_everetti.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:34'),
(16, 'Dobsonia chapmani', 'Philippine Naked-backed Fruit Bat', 'The Philippine Naked-backed Fruit Bat is a rare fruit-eating bat endemic to the Philippines and belongs to the family Pteropodidae. It is distinguished by the unusual lack of fur across much of its back, a feature that separates it visually from many other fruit bats. Its body structure, wings, and feeding adaptations allow it to move through forest environments while searching for fruits and other available plant materials. As a fruit-eating mammal, it can contribute to seed dispersal and the regeneration of vegetation within its natural habitat. The species is associated with forest ecosystems, where suitable roosting locations and food resources are necessary for its survival. Because of its restricted distribution and conservation concerns, the protection of its remaining natural habitat is especially important. Research and monitoring are also valuable for improving knowledge of its population, ecological requirements, and conservation needs.', 'Medium-sized fruit bat; head and body approximately 15-20 cm. Exact measurements should be checked against specimen records.', 'Generally dark brown to blackish skin, with brown fur concentrated around the head and neck and a mostly naked back.', 'Yes', 6, 1, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Philippine_naked-backed_fruit_bat_(Dobsonia_chapmani).jpg', 'MARK KINETH CASINDAC (Kramthenik27)', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Philippine_naked-backed_fruit_bat_(Dobsonia_chapmani).jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:35'),
(17, 'Haplonycteris fischeri', 'Fischer\'s Pygmy Fruit Bat', 'Fischer\'s Pygmy Fruit Bat is a small fruit-eating bat endemic to the Philippines and a member of the family Pteropodidae. Like other fruit bats, it possesses a relatively large head, well-developed eyes, and a sense of smell that helps it locate food. Its small body allows it to move through forest vegetation and use available trees as resting and feeding sites. The species primarily consumes fruits and other plant materials, depending on the availability of food within its habitat. Through its feeding activities, it may contribute to seed dispersal and the natural regeneration of forest vegetation. It is associated with forest ecosystems, where trees provide food, shelter, and suitable roosting environments. The continued availability of native fruit-bearing plants and suitable forest habitats is important for maintaining its populations. As a Philippine endemic mammal, it represents an important component of the country\'s native bat diversity.', 'Head and body: approximately 7-8 cm; forearm: approximately 4.6-5.3 cm; weight: approximately 16-22 g.', 'Generally brown to reddish-brown fur, with lighter brown or grayish areas on the underside.', 'Yes', 6, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Haplonycteris_fischeri.jpg', 'Unknown author', 'Public domain (Philippines government work)', 'https://commons.wikimedia.org/wiki/File:Haplonycteris_fischeri.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:34'),
(18, 'Sundasciurus rabori', 'Palawan Montane Squirrel', 'The Palawan Montane Squirrel is a squirrel species native to Palawan in the western Philippines. It belongs to the family Sciuridae and is associated with forested environments, particularly areas where trees and vegetation provide opportunities for movement, shelter, and feeding. Like other squirrels, it has strong limbs, sharp claws, and a bushy tail that assist in climbing and maintaining balance. Its diet is expected to include plant materials such as seeds, fruits, and other available forest foods, although species-specific feeding information should be supported by additional field references. As a native forest mammal, it forms part of the ecological community of Palawan and interacts with the vegetation and other organisms within its habitat. Maintaining natural forest cover and protecting the island\'s remaining forest ecosystems are important for conserving this species and other native Palawan wildlife.', 'Small to medium-sized squirrel. Exact adult body length, tail length, and weight should be verified using a reliable species reference.', 'Generally brownish upper fur with a lighter underside. Exact coloration should be confirmed using an authenticated species photograph.', 'To verify', 13, 6, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVNyLMkJ0gPeds30lRUWxqZ8mLne35CnU6YucheA3JEVYEAY32wF0MeLo&s=10', NULL, NULL, NULL, NULL, '2026-11-25 23:47:04', '2026-12-06 05:37:50'),
(19, 'Podogymnura truei', 'Mindanao Moonrat', 'The Mindanao Moonrat is a small terrestrial mammal endemic to Mindanao Island in the southern Philippines. It belongs to the family Erinaceidae and is characterized by its elongated snout, compact body, and adaptations for searching for food along the forest floor. Unlike many mammals that depend heavily on plant materials, the moonrat primarily feeds on insects, earthworms, and other small invertebrates. Its pointed snout and strong sense of smell help it locate food among leaf litter, soil, and decaying vegetation. The species is associated with forest habitats, where moist ground conditions and abundant invertebrates provide suitable feeding opportunities. Through its feeding activities, it participates in the natural regulation of small invertebrate populations and contributes to forest food-web interactions. Maintaining healthy forest-floor environments and protecting suitable natural habitats are important for its continued survival.', 'Head and body: approximately 13-15 cm; tail: approximately 5-7 cm. Measurements vary between individuals.', 'Generally dark brown to grayish-brown on the upper body, with a paler underside.', 'Yes', 14, 5, 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Podogymnura_truei.jpg', 'Unknown author', 'CC0 1.0', 'https://commons.wikimedia.org/wiki/File:Podogymnura_truei.jpg', NULL, '2026-11-25 23:47:04', '2026-12-06 05:29:34'),
(20, 'Podogymnura aureospinula', 'Dinagat Gymnure', 'The Dinagat Gymnure is a small insect-eating mammal endemic to Dinagat Island in the southern Philippines. It belongs to the family Erinaceidae and is related to hedgehogs, although it does not possess the prominent defensive spines commonly associated with true hedgehogs. It has an elongated, pointed snout, small eyes, and a body adapted for searching for food among forest-floor vegetation. The species is associated with natural forest environments, where leaf litter, decaying vegetation, and moist ground provide suitable places to search for insects and other small invertebrates. Its diet is primarily composed of animal matter, making it an important participant in the forest food web. Because its geographic distribution is restricted to an island environment, changes in forest quality and habitat availability may significantly influence its survival. Protecting the remaining forest habitats of Dinagat is important for conserving this distinctive Philippine mammal.', 'Small-bodied mammal; approximately 12-15 cm head-and-body length. Exact measurements should be verified against specimen references.', 'Generally brownish to golden-brown, with a lighter underside and coarse body fur.', 'Yes', 14, 2, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT0QS4amZAUy16VGenuUkbMGiVtg6FW5AieVJYtVaARCA&s=10', 'Scientific illustration; original illustrator not identified', 'Not confirmed', 'https://zenodo.org/record/6639418', NULL, '2026-11-25 23:47:04', '2026-12-06 05:36:19');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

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
