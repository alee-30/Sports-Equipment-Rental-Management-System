-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 24, 2026 at 07:20 PM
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
-- Database: `echipamente_sportive`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `StatisticaStoc` ()   BEGIN
    SELECT denumire, stoc_disponibil 
    FROM echipamente 
    WHERE stoc_disponibil <= 2;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE `brand` (
  `id` int(6) UNSIGNED NOT NULL,
  `nume_brand` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `brand`
--

INSERT INTO `brand` (`id`, `nume_brand`) VALUES
(1, 'Nike'),
(2, 'Adidas'),
(3, 'New Balance'),
(4, 'Giant'),
(5, 'Salomon'),
(6, 'Atomic'),
(7, 'North Face'),
(8, 'Reebok'),
(9, 'Quechua'),
(10, 'Castelli'),
(11, 'Columbia'),
(12, 'Mammut'),
(13, 'Mountain Force'),
(14, 'Rossignol'),
(15, 'Arcteryx'),
(16, 'Gorilla Sports'),
(17, 'Aquastic'),
(18, 'Aqua Marina');

-- --------------------------------------------------------

--
-- Table structure for table `categorii`
--

CREATE TABLE `categorii` (
  `id` int(6) UNSIGNED NOT NULL,
  `nume_categorie` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `categorii`
--

INSERT INTO `categorii` (`id`, `nume_categorie`) VALUES
(1, 'Benzi pentru alergat'),
(2, 'Gantere'),
(3, 'Saltea'),
(4, 'Caiace'),
(5, 'Bărci gonflabile'),
(6, 'Biciclete'),
(7, 'Ski'),
(8, 'Snowboard'),
(9, 'Cască'),
(10, 'Camping'),
(11, 'ATV-uri'),
(12, 'Echipament escaladă');

-- --------------------------------------------------------

--
-- Table structure for table `clienti`
--

CREATE TABLE `clienti` (
  `id` int(6) UNSIGNED NOT NULL,
  `nume` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `parola` varchar(255) NOT NULL,
  `tip_clienti` enum('client','admin') DEFAULT 'client',
  `status_cont` enum('activ','blocat') DEFAULT 'activ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `clienti`
--

INSERT INTO `clienti` (`id`, `nume`, `email`, `parola`, `tip_clienti`, `status_cont`) VALUES
(1, 'Ioana', 'ioana@client.ro', '$2y$10$M9DInXFySGKZlw0Hh9vBjePADwmMdzzg/ieBOslLal3QaZdYmHHOa', 'client', 'activ'),
(2, 'Vasile', 'vasile@client.ro', '$2y$10$M9DInXFySGKZlw0Hh9vBjePADwmMdzzg/ieBOslLal3QaZdYmHHOa', 'client', 'activ'),
(3, 'Alexandra', 'alexa@adm.com', '$2y$10$M9DInXFySGKZlw0Hh9vBjePADwmMdzzg/ieBOslLal3QaZdYmHHOa', 'admin', 'activ');

-- --------------------------------------------------------

--
-- Table structure for table `echipamente`
--

CREATE TABLE `echipamente` (
  `id` int(6) UNSIGNED NOT NULL,
  `denumire` varchar(100) NOT NULL,
  `id_categorie` int(6) UNSIGNED DEFAULT NULL,
  `id_brand` int(6) UNSIGNED DEFAULT NULL,
  `marime` varchar(10) DEFAULT NULL,
  `pret_zi` decimal(10,2) DEFAULT NULL,
  `stoc_disponibil` int(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `echipamente`
--

INSERT INTO `echipamente` (`id`, `denumire`, `id_categorie`, `id_brand`, `marime`, `pret_zi`, `stoc_disponibil`) VALUES
(1, 'Banda Nike Air Run', 1, 1, 'Standard', 115.00, 4),
(2, 'Banda Reebok Jet 200', 1, 8, 'Pro', 145.00, 2),
(3, 'Banda Adidas Home Pro', 1, 2, 'Compact', 98.00, 5),
(4, 'Set Gantere Adidas 20kg', 2, 2, '20kg', 18.00, 10),
(5, 'Gantera Hex Gorilla', 2, 16, '15kg', 12.00, 15),
(6, 'Gantera Reebok Soft', 2, 8, '5kg', 8.00, 24),
(7, 'Saltea Yoga Nike Mastery', 3, 1, '5mm', 22.00, 12),
(8, 'Saltea Fitness Adidas', 3, 2, '10mm', 16.00, 20),
(9, 'Saltea New Balance Grip', 3, 3, '8mm', 19.00, 10),
(10, 'Caiac Aquastic One', 4, 17, 'M', 80.00, 4),
(11, 'Caiac Aqua Marina Laxo', 4, 18, '380cm', 95.00, 3),
(12, 'Caiac Touring Salomon', 4, 5, 'L', 110.00, 2),
(13, 'Barca Aqua Marina Classic', 5, 18, '3 pers', 135.00, 3),
(14, 'Barca Aquastic Explorer', 5, 17, '2 pers', 105.00, 5),
(15, 'Barca Motor Ready Aqua', 5, 18, '4 pers', 210.00, 2),
(16, 'Bicicleta Giant Talon 29', 6, 4, 'L', 85.00, 6),
(17, 'Bicicleta Cursiera Castelli', 6, 10, 'M', 130.00, 3),
(18, 'Bicicleta MTB New Balance', 6, 3, 'S', 75.00, 5),
(19, 'Schiuri Atomic Redster', 7, 6, '165cm', 80.00, 5),
(20, 'Schiuri Salomon QST', 7, 5, '170cm', 75.00, 7),
(21, 'Schiuri Rossignol Hero', 7, 14, '172cm', 85.00, 4),
(22, 'Placa Snowboard Salomon Craft', 8, 5, '154cm', 55.00, 5),
(23, 'Placa Snowboard Rossignol', 8, 14, '158cm', 52.00, 8),
(24, 'Snowboard North Face Edition', 8, 7, '150cm', 65.00, 3),
(25, 'Casca Salomon Pioneer', 9, 5, 'M', 25.00, 15),
(26, 'Casca Ski Atomic Savor', 9, 6, 'L', 30.00, 10),
(27, 'Casca Protectie Giant', 9, 4, 'S', 22.00, 12),
(28, 'Cort Quechua 2 Seconds', 10, 9, '3 pers', 45.00, 10),
(29, 'Sac Dormit North Face Eco', 10, 7, 'Winter', 35.00, 20),
(30, 'Rucsac Munte Mammut', 10, 12, '45L', 40.00, 7),
(31, 'ATV Giant Power X', 11, 4, '400cc', 360.00, 2),
(32, 'ATV Columbia Adventure', 11, 11, '250cc', 290.00, 3),
(33, 'ATV Arcteryx Terrain', 11, 15, '500cc', 460.00, 1),
(34, 'Ham Escalada Mammut Ophir', 12, 12, 'M', 32.00, 12),
(35, 'Coarda Arcteryx 60m', 12, 15, '60m', 42.00, 6),
(36, 'Carabina Mountain Force', 12, 13, 'Pro', 15.00, 25);

-- --------------------------------------------------------

--
-- Table structure for table `locatii`
--

CREATE TABLE `locatii` (
  `id` int(6) UNSIGNED NOT NULL,
  `nume_locatie` varchar(50) NOT NULL,
  `adresa` varchar(100) DEFAULT NULL,
  `telefon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `locatii`
--

INSERT INTO `locatii` (`id`, `nume_locatie`, `adresa`, `telefon`) VALUES
(1, 'Centru Închiriere Păltiniș', 'Str. Principală, nr. 5', '0720111222'),
(2, 'Shop Arena Platos', 'Baza munte nr. 2', '0720333444'),
(3, 'Depozit Sibiu Centru', 'Str. Lungă, nr. 10', '0720555666'),
(4, 'Punct Lacul Bâlea', 'Transfăgărășan-km 116', '0720777888'),
(5, 'Punct Ștrand Sibiu', 'Str. Maramureșului, nr. 1', '0720999000');

-- --------------------------------------------------------

--
-- Table structure for table `notificari`
--

CREATE TABLE `notificari` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_client` int(10) UNSIGNED NOT NULL,
  `mesaj` text DEFAULT NULL,
  `data_trimitere` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_email` enum('trimis','in_asteptare') DEFAULT 'in_asteptare'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `notificari`
--

INSERT INTO `notificari` (`id`, `id_client`, `mesaj`, `data_trimitere`, `status_email`) VALUES
(1, 1, 'Salut! Rezervarea ta pentru \'Gantera Reebok Soft\' a fost confirmată. Te așteptăm pe data de 2026-01-24.', '2026-01-24 17:17:04', 'in_asteptare');

-- --------------------------------------------------------

--
-- Table structure for table `plati`
--

CREATE TABLE `plati` (
  `id` int(6) UNSIGNED NOT NULL,
  `id_rezervare` int(6) UNSIGNED DEFAULT NULL,
  `suma` decimal(10,2) DEFAULT NULL,
  `metoda_plata` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `plati`
--

INSERT INTO `plati` (`id`, `id_rezervare`, `suma`, `metoda_plata`) VALUES
(1, 1, 425.00, 'card'),
(2, 2, 160.00, 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `rezervari`
--

CREATE TABLE `rezervari` (
  `id` int(6) UNSIGNED NOT NULL,
  `id_client` int(6) UNSIGNED DEFAULT NULL,
  `id_echipament` int(6) UNSIGNED DEFAULT NULL,
  `data_start` date DEFAULT NULL,
  `data_final` date DEFAULT NULL,
  `status` enum('activa','finalizata','anulata') DEFAULT 'activa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `rezervari`
--

INSERT INTO `rezervari` (`id`, `id_client`, `id_echipament`, `data_start`, `data_final`, `status`) VALUES
(1, 2, 16, '2026-02-01', '2026-02-05', 'finalizata'),
(2, 2, 19, '2026-02-10', '2026-02-12', 'activa'),
(3, 3, 17, '2026-01-23', '2026-01-24', 'anulata'),
(4, 1, 30, '2026-01-24', '2026-02-04', 'activa'),
(5, 1, 6, '2026-01-24', '2026-02-03', 'activa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categorii`
--
ALTER TABLE `categorii`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clienti`
--
ALTER TABLE `clienti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_client_email` (`email`);

--
-- Indexes for table `echipamente`
--
ALTER TABLE `echipamente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_categorie` (`id_categorie`),
  ADD KEY `id_brand` (`id_brand`),
  ADD KEY `idx_echipament_nume` (`denumire`);

--
-- Indexes for table `locatii`
--
ALTER TABLE `locatii`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notificari`
--
ALTER TABLE `notificari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_client` (`id_client`);

--
-- Indexes for table `plati`
--
ALTER TABLE `plati`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_rezervare` (`id_rezervare`);

--
-- Indexes for table `rezervari`
--
ALTER TABLE `rezervari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_client` (`id_client`),
  ADD KEY `id_echipament` (`id_echipament`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brand`
--
ALTER TABLE `brand`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `categorii`
--
ALTER TABLE `categorii`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `clienti`
--
ALTER TABLE `clienti`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `echipamente`
--
ALTER TABLE `echipamente`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `locatii`
--
ALTER TABLE `locatii`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notificari`
--
ALTER TABLE `notificari`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `plati`
--
ALTER TABLE `plati`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rezervari`
--
ALTER TABLE `rezervari`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `echipamente`
--
ALTER TABLE `echipamente`
  ADD CONSTRAINT `echipamente_ibfk_1` FOREIGN KEY (`id_categorie`) REFERENCES `categorii` (`id`),
  ADD CONSTRAINT `echipamente_ibfk_2` FOREIGN KEY (`id_brand`) REFERENCES `brand` (`id`);

--
-- Constraints for table `notificari`
--
ALTER TABLE `notificari`
  ADD CONSTRAINT `notificari_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clienti` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `plati`
--
ALTER TABLE `plati`
  ADD CONSTRAINT `plati_ibfk_1` FOREIGN KEY (`id_rezervare`) REFERENCES `rezervari` (`id`);

--
-- Constraints for table `rezervari`
--
ALTER TABLE `rezervari`
  ADD CONSTRAINT `rezervari_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clienti` (`id`),
  ADD CONSTRAINT `rezervari_ibfk_2` FOREIGN KEY (`id_echipament`) REFERENCES `echipamente` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
