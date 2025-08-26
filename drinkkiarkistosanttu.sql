-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 22.05.2025 klo 11:17
-- Palvelimen versio: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `drinkkiarkistosanttu`
--

-- --------------------------------------------------------

--
-- Rakenne taululle `ainesosa`
--

CREATE TABLE `ainesosa` (
  `AineID` int(10) NOT NULL,
  `Nimi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `ainesosa`
--

INSERT INTO `ainesosa` (`AineID`, `Nimi`) VALUES
(1, 'Suola'),
(2, 'Hunaja'),
(3, 'Sokeri'),
(4, 'Mehu'),
(5, 'Pippuri');

-- --------------------------------------------------------

--
-- Rakenne taululle `drinkki`
--

CREATE TABLE `drinkki` (
  `ReseptiID` int(10) NOT NULL,
  `Nimi` varchar(100) NOT NULL,
  `Juomalaji` varchar(100) NOT NULL,
  `Valmistusohje` varchar(300) NOT NULL,
  `Hyväksy` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `drinkki`
--

INSERT INTO `drinkki` (`ReseptiID`, `Nimi`, `Juomalaji`, `Valmistusohje`, `Hyväksy`) VALUES
(14, 'Mehujuoma', 'Rommit', 'eeee', 1),
(15, 'Lappalainen', 'Virvokejuoma', 'Lappilainen perinnejuoma.', 0);

-- --------------------------------------------------------

--
-- Rakenne taululle `drinkkiaine`
--

CREATE TABLE `drinkkiaine` (
  `ReseptiID` int(10) DEFAULT NULL,
  `AineID` int(10) DEFAULT NULL,
  `Määrä` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `drinkkiaine`
--

INSERT INTO `drinkkiaine` (`ReseptiID`, `AineID`, `Määrä`) VALUES
(14, 1, '1ml'),
(14, 1, '3ml'),
(14, 1, '1 ml'),
(15, 1, '1 tl'),
(15, 1, '3 tl'),
(15, 1, '1 ml');

-- --------------------------------------------------------

--
-- Rakenne taululle `kayttaja`
--

CREATE TABLE `kayttaja` (
  `käyttäjätunnus` varchar(100) NOT NULL,
  `salasana` varchar(100) NOT NULL,
  `sähköposti` varchar(100) NOT NULL,
  `rooli` tinyint(4) NOT NULL DEFAULT 0,
  `tietosuoja` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `kayttaja`
--

INSERT INTO `kayttaja` (`käyttäjätunnus`, `salasana`, `sähköposti`, `rooli`, `tietosuoja`) VALUES
('Paavi', 'Salami', 'sALAMI@GMAIL.COM', 1, 1),
('Maker', '12345', 'Maker@omnia.com', 0, 1),
('Anne', '123678', 'Sanne.k@gmail.com', 0, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ainesosa`
--
ALTER TABLE `ainesosa`
  ADD PRIMARY KEY (`AineID`);

--
-- Indexes for table `drinkki`
--
ALTER TABLE `drinkki`
  ADD PRIMARY KEY (`ReseptiID`);

--
-- Indexes for table `drinkkiaine`
--
ALTER TABLE `drinkkiaine`
  ADD KEY `drinkkiaine_ibfk_1` (`ReseptiID`),
  ADD KEY `drinkkiaine_ibfk_2` (`AineID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ainesosa`
--
ALTER TABLE `ainesosa`
  MODIFY `AineID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `drinkki`
--
ALTER TABLE `drinkki`
  MODIFY `ReseptiID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Rajoitteet vedostauluille
--

--
-- Rajoitteet taululle `drinkkiaine`
--
ALTER TABLE `drinkkiaine`
  ADD CONSTRAINT `drinkkiaine_ibfk_1` FOREIGN KEY (`ReseptiID`) REFERENCES `drinkki` (`ReseptiID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `drinkkiaine_ibfk_2` FOREIGN KEY (`AineID`) REFERENCES `ainesosa` (`AineID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
