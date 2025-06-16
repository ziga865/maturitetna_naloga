-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gostitelj: 127.0.0.1
-- Čas nastanka: 29. maj 2025 ob 16.35
-- Različica strežnika: 10.4.32-MariaDB
-- Različica PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Zbirka podatkov: `sccstock`
--

-- --------------------------------------------------------

--
-- Struktura tabele `uporabniki`
--

CREATE TABLE `uporabniki` (
  `id_uporabnik` int(11) NOT NULL,
  `ime_uporabnik` varchar(45) DEFAULT NULL,
  `priimek_uporabnik` varchar(45) DEFAULT NULL,
  `vloga` varchar(9) DEFAULT NULL,
  `predmet` varchar(45) DEFAULT NULL,
  `uporabnisko_ime` varchar(45) DEFAULT NULL,
  `geslo` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Odloži podatke za tabelo `uporabniki`
--

INSERT INTO `uporabniki` (`id_uporabnik`, `ime_uporabnik`, `priimek_uporabnik`, `vloga`, `predmet`, `uporabnisko_ime`, `geslo`) VALUES
(1, 'zoja', 'smole', 'admin', 'francoščina', 'zs123', '$2y$10$bfYOzqmmZN9m.hzPhANYu.LCh5a.78o2Icyufq'),
(2, 'Borut', 'Kovač', 'uporabnik', 'Matematika', 'bkovac', '321'),
(3, 'Cilka', 'Zajc', 'uporabnik', 'Fizika', 'czajc', '123'),
(4, 'David', 'Hribar', 'admin', 'Informatika', 'dhribar', 'geslo321'),
(5, 'Eva', 'Vidmar', 'uporabnik', 'Kemija', 'evidmar', 'geslo654'),
(9, 'sad', 'asds', 'uporabnik', 'ad', 'sad', '$2y$10$9yL.TwuSjbKW9TFntR.q6.9PV6UNSfNGiIRGLc');

-- --------------------------------------------------------

--
-- Struktura tabele `zaloga`
--

CREATE TABLE `zaloga` (
  `id_naprave` int(11) NOT NULL,
  `ime_naprave` varchar(45) DEFAULT NULL,
  `tip_naprave` varchar(45) DEFAULT NULL,
  `kolicina` int(11) DEFAULT NULL,
  `nabavna_cena` decimal(10,2) DEFAULT NULL,
  `skupna_cena` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Odloži podatke za tabelo `zaloga`
--

INSERT INTO `zaloga` (`id_naprave`, `ime_naprave`, `tip_naprave`, `kolicina`, `nabavna_cena`, `skupna_cena`) VALUES
(1, 'sdasad', 'Prenosnik', 5, 700.00, 3500.00),
(2, 'HP tiskalnik', 'Tiskalnik', 2, 150.00, 300.00),
(3, 'Logitech miška', 'Miška', 20, 16.02, 320.40),
(4, 'Asus monitor', 'Monitor', 4, 120.00, 480.00),
(5, 'Apple iPad', 'Tablica', 3, 400.00, 1200.00);

--
-- Sprožilci `zaloga`
--
DELIMITER $$
CREATE TRIGGER `izracunaj_skupno_ceno` BEFORE INSERT ON `zaloga` FOR EACH ROW SET NEW.skupna_cena = NEW.kolicina * NEW.nabavna_cena
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktura tabele `zgodovina_izposoj`
--

CREATE TABLE `zgodovina_izposoj` (
  `id_izposoje` int(11) NOT NULL,
  `id_uporabnik` int(11) DEFAULT NULL,
  `id_naprave` int(11) DEFAULT NULL,
  `izposojena_kolicina` varchar(45) DEFAULT NULL,
  `datum_izposoje` datetime DEFAULT NULL,
  `cas_do_vrnitve` datetime DEFAULT NULL,
  `datum_vrnitve` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Odloži podatke za tabelo `zgodovina_izposoj`
--

INSERT INTO `zgodovina_izposoj` (`id_izposoje`, `id_uporabnik`, `id_naprave`, `izposojena_kolicina`, `datum_izposoje`, `cas_do_vrnitve`, `datum_vrnitve`) VALUES
(3, 2, 1, '1', '2025-05-21 15:58:58', NULL, '2025-05-21 20:47:41'),
(4, 2, 1, '4', '2025-05-21 15:59:07', NULL, '2025-05-21 15:59:12'),
(7, 2, 1, '1', '2025-05-21 17:06:39', NULL, '2025-05-21 17:06:46'),
(13, 2, 1, '2', '2025-05-23 15:16:33', NULL, NULL),
(14, 3, 1, '1', '2025-05-23 23:05:15', NULL, '2025-05-23 23:05:25'),
(16, 2, 1, '3', '2025-05-25 21:29:11', NULL, NULL),
(17, 5, 2, '1', '2025-05-26 15:53:12', NULL, '2025-05-26 15:53:19');

--
-- Indeksi zavrženih tabel
--

--
-- Indeksi tabele `uporabniki`
--
ALTER TABLE `uporabniki`
  ADD PRIMARY KEY (`id_uporabnik`);

--
-- Indeksi tabele `zaloga`
--
ALTER TABLE `zaloga`
  ADD PRIMARY KEY (`id_naprave`);

--
-- Indeksi tabele `zgodovina_izposoj`
--
ALTER TABLE `zgodovina_izposoj`
  ADD PRIMARY KEY (`id_izposoje`),
  ADD KEY `id_naprave` (`id_naprave`),
  ADD KEY `zgodovina_izposoj_ibfk_1` (`id_uporabnik`);

--
-- AUTO_INCREMENT zavrženih tabel
--

--
-- AUTO_INCREMENT tabele `uporabniki`
--
ALTER TABLE `uporabniki`
  MODIFY `id_uporabnik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT tabele `zaloga`
--
ALTER TABLE `zaloga`
  MODIFY `id_naprave` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT tabele `zgodovina_izposoj`
--
ALTER TABLE `zgodovina_izposoj`
  MODIFY `id_izposoje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Omejitve tabel za povzetek stanja
--

--
-- Omejitve za tabelo `zgodovina_izposoj`
--
ALTER TABLE `zgodovina_izposoj`
  ADD CONSTRAINT `zgodovina_izposoj_ibfk_1` FOREIGN KEY (`id_uporabnik`) REFERENCES `uporabniki` (`id_uporabnik`) ON DELETE CASCADE,
  ADD CONSTRAINT `zgodovina_izposoj_ibfk_2` FOREIGN KEY (`id_naprave`) REFERENCES `zaloga` (`id_naprave`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
