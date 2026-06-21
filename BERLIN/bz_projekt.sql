-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2026 at 08:01 PM
-- Server version: 8.0.15
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bz_projekt`
--

-- --------------------------------------------------------

--
-- Table structure for table `korisnik`
--

CREATE TABLE `korisnik` (
  `id` int(11) NOT NULL,
  `ime` varchar(32) NOT NULL,
  `prezime` varchar(32) NOT NULL,
  `korisnicko_ime` varchar(32) NOT NULL,
  `lozinka` varchar(255) NOT NULL,
  `razina` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `korisnik`
--

INSERT INTO `korisnik` (`id`, `ime`, `prezime`, `korisnicko_ime`, `lozinka`, `razina`) VALUES
(2, 'Dora', 'Flanjak', 'dora', '$2y$10$Ph.dOn/fexg27Pl882HNbOQXA2KJ/TyVjnpIdKPTDQJBjTFusnQa6', 1);

-- --------------------------------------------------------

--
-- Table structure for table `vijesti`
--

CREATE TABLE `vijesti` (
  `id` int(11) NOT NULL,
  `datum` varchar(32) NOT NULL,
  `naslov` varchar(64) NOT NULL,
  `sazetak` text NOT NULL,
  `tekst` text NOT NULL,
  `slika` varchar(64) NOT NULL,
  `kategorija` varchar(64) NOT NULL,
  `arhiva` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `vijesti`
--

INSERT INTO `vijesti` (`id`, `datum`, `naslov`, `sazetak`, `tekst`, `slika`, `kategorija`, `arhiva`) VALUES
(2, '21.06.2026.', 'Paderborn-Coach Baumgart verrät Startelf für Dresden-Spiel', 'Das Überraschungs-Team aus Paderborn will sich den Bundesliga-Aufstieg nicht mehr nehmen lassen.', 'Seine Ostwestfalen gehen das Saison-Finale bei Dynamo Dresden am Sonntag optimistisch an. Trainer Steffen Baumgart betonte vor dem Spiel, dass seine Mannschaft den zweiten Platz verteidigen will.\r\n\r\nGegen den Bundesliga-Absteiger hatten die Ostwestfalen zuletzt mit 4:1 gewonnen. Zum Spiel in Dresden wird Paderborn zum zweiten Mal in dieser Saison fliegen.\r\n\r\nUnion Berlin liegt vor dem letzten Zweitliga-Spieltag nur einen Punkt hinter Paderborn.', '', 'sport', 0),
(4, '21.06.2026.', 'ARD verschiebt Film über Harald Juhnke', 'Fans müssen länger auf die Dokumentation über den legendären Entertainer Harald Juhnke warten.', 'Die ARD hat die Ausstrahlung des Films über Harald Juhnke kurzfristig verschoben. Zahlreiche Fans hatten sich bereits auf die Dokumentation über das Leben des beliebten Schauspielers und Entertainers gefreut.\r\n\r\nEin neuer Sendetermin soll in den kommenden Wochen bekannt gegeben werden. Die Produzenten versprechen zusätzliche bisher unveröffentlichte Aufnahmen und Interviews mit Wegbegleitern.\r\n\r\nHarald Juhnke gilt bis heute als eine der bekanntesten Persönlichkeiten der deutschen Fernsehgeschichte.', '', 'kultura', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `korisnicko_ime` (`korisnicko_ime`);

--
-- Indexes for table `vijesti`
--
ALTER TABLE `vijesti`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `korisnik`
--
ALTER TABLE `korisnik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vijesti`
--
ALTER TABLE `vijesti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
