-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 09:45 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `recepti_babic`
--

-- --------------------------------------------------------

--
-- Table structure for table `admini`
--

CREATE TABLE `admini` (
  `id` int(11) NOT NULL,
  `uporabnik` varchar(50) NOT NULL,
  `geslo_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admini`
--

INSERT INTO `admini` (`id`, `uporabnik`, `geslo_hash`) VALUES
(1, 'admin', '$2y$12$nQ84MYhSL1rXQy8VA.wZ0ubxuDEjG82DkLdirob6NGKeiLVayekLa');

-- --------------------------------------------------------

--
-- Table structure for table `recepti`
--

CREATE TABLE `recepti` (
  `id` int(11) NOT NULL,
  `ime_jedi` varchar(150) NOT NULL,
  `regija` varchar(50) NOT NULL,
  `cas_priprave` int(11) NOT NULL,
  `zahtevnost` varchar(20) NOT NULL,
  `sestavine` text NOT NULL,
  `postopek` text NOT NULL,
  `avtor` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(150) NOT NULL DEFAULT '',
  `ustvarjeno` timestamp NULL DEFAULT current_timestamp(),
  `status` varchar(10) NOT NULL DEFAULT 'objavljen'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recepti`
--

INSERT INTO `recepti` (`id`, `ime_jedi`, `regija`, `cas_priprave`, `zahtevnost`, `sestavine`, `postopek`, `avtor`, `email`, `ustvarjeno`, `status`) VALUES
(1, 'Slovenska potica', 'Osrednjeslovenska', 180, 'Zahtevno', 'Testo: 500g moke, 25g kvasa, 2.5dl mleka, 80g sladkorja, 80g masla, 2 rumenjaka, ščepec soli.\nNadev: 400g mletih orehov, 2dl sladke smetane, 150g sladkorja, 1 vanilijev sladkor, cimet, rum, 2 beljaka (sneg).', 'Zamesimo vzhajano kvašeno testo in ga pustimo vzhajati 45 minut. Pripravimo orehov nadev iz vročega mleka/smetane, orehov in beljakovega snega. Testo razvaljamo, premažemo z nadevom, tesno zvijemo in položimo v potičnik. Vzhajamo še 30 minut in pečemo pri 180 °C približno 50–60 minut.', 'Babičina kuhinja', 'info@example.com', '2026-12-07 16:08:57', 'objavljen'),
(2, 'Jota', 'Primorska', 90, 'Srednje', '500g kislega zelja, 300g fižola v zrnju, 4 krompirji, 1 čebula, 2 stroka česna, 1 žlica paradižnikove mezge, 200g suhih svinjskih reber ali kranjska klobasa, sol, poper, lovorov list.', 'Posebej skuhamo namočen fižol in posebej kislo zelje s suhim mesom ter lovorovim listom. Krompir skuhamo v kosih in ga delno pretlačimo. Združimo zelje, fižol in krompir, dodamo prepraženo čebulo s česnom in paradižnikovo mezgo ter vse skupaj počasi kuhamo še 20–30 minut, da se okusi povežejo.', 'Babičina kuhinja', 'info@example.com', '2026-12-07 16:08:57', 'objavljen'),
(3, 'Ajdovi žganci', 'Gorenjska', 30, 'Enostavno', '500g ajdove moke, 1.5 l vode, sol, 100g ocvirkov ali masti za zabelo.', 'V slani krop vsujemo ajdovo moko v enem kosu. V sredini narežemo luknjo z ročajem kuhalnice in počasi kuhamo 20 minut. Odlijemo večino žgancevke (vode), moko z ročajem kuhalnice dobro razdrobimo ter premešamo, nato po potrebi dolijemo malo odliti tekočine. Žgance nadrobimo v skledo in jih obilno zabelimo z vročimi ocvirki.', 'Babičina kuhinja', 'info@example.com', '2026-12-07 16:08:57', 'objavljen'),
(4, 'Prekmurska gibanica', 'Prekmurje', 120, 'Zahtevno', 'Vlečeno ali krhko testo.\nNadevi: 1. Makov (300g mletega maka, sladkor, mleko), 2. Skutni (500g skute, 1 jajce, sladkor), 3. Orehov (300g orehov, sladkor), 4. Jabolčni (500g naribanih jabolk, cimet).\nPolivka: kisla smetana in jajce.', 'V pekač nalagamo plasti testa in izmenično vsak nadev, ki ga prelijemo s smetanovo polivko. Postopek ponovimo dvakrat (skupaj 8 plasti nadeva). Pečemo pri 180 °C približno 60 minut, da se zlato porumeni.', 'Babičina kuhinja', 'info@example.com', '2026-12-07 16:08:57', 'objavljen'),
(5, 'Idrijski žlikrofi', 'Goriška', 75, 'Zahtevno', 'Testo: 300g moke, 1-2 jajci, malo vode ali mleka, sol.\nNadev: 400g krompirja, 50g zaseke ali sesekljane slanine, čebula, drobnjak, majaron, sol, poper.', 'Skuhamo krompir in ga pretlačimo še vročega. Dodamo prepraženo čebulo na zaseki ter začimbe. Oblikujemo kroglice nadeva. Testo tanko razvaljamo, nanj polagamo kroglice, preklopimo testo, izrežemo in oblikujemo značilno obliko žlikrofov (v sredini vtisnemo vdolbinico). Kuhamo v slanem kropu, dokler ne izplavajo.', 'Babičina kuhinja', 'info@example.com', '2026-12-07 16:08:57', 'objavljen');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admini`
--
ALTER TABLE `admini`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uporabnik` (`uporabnik`);

--
-- Indexes for table `recepti`
--
ALTER TABLE `recepti`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admini`
--
ALTER TABLE `admini`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `recepti`
--
ALTER TABLE `recepti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
