-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 13, 2025 at 06:23 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `classroom_db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `GeneratePertemuanByKelas` (IN `kelas_id_param` INT)   BEGIN
    DECLARE i INT DEFAULT 1;

    WHILE i <= 16 DO
        -- Cek apakah pertemuan untuk kelas dan nomor ini sudah ada
        IF NOT EXISTS (
            SELECT 1 FROM pertemuan 
            WHERE kelas_id = kelas_id_param AND pertemuan_ke = i
        ) THEN
            INSERT INTO pertemuan (kelas_id, pertemuan_ke)
            VALUES (kelas_id_param, i);
        END IF;

        SET i = i + 1;
    END WHILE;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id` int NOT NULL,
  `nidn` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_lahir` date NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id`, `nidn`, `nama`, `tgl_lahir`, `email`, `no_hp`, `agama`, `alamat`, `foto`, `user_id`) VALUES
(6, '1024048101', 'Arif Budiman', '1981-04-24', 'budiman024@gmail.com', '081374373837', 'Islam', 'Tanjung Pati', '6869f7d83a0e1.jpeg', 10),
(7, '1019049201', 'Sri Tria Siska', '1992-04-19', 'siskasttp@gmail.com', '082384637070', 'Islam', 'Padang Karambia', '6869f870d2f8d.jpeg', 11),
(8, '1010128201', 'Rosda Syelly', '1982-12-10', 'rosdasyelly@gmail.com', '085374107182', 'Islam', 'Tanjung Pati', '686a015cb76f7.jpeg', 12),
(9, '0016068406', 'Rini Yunita', '1984-06-16', 'riniyunita@gmail.com', '081374223990', 'Islam', 'Payakumbuh', '686a068b80d61.png', 13),
(10, '1021117905', 'Noviardi', '1979-11-21', 'noviardi2179@gmail.com', '082288526499', 'Islam', 'Simalanggang', '686a0756a311b.png', 14),
(19, '23423423', 'sdfsdfsdf', '2025-08-21', 'eko@gmail.com', '345345', 'Buddha', 'dsfsdfsdfsdfds', '-', 68);

-- --------------------------------------------------------

--
-- Table structure for table `info`
--

CREATE TABLE `info` (
  `id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info`
--

INSERT INTO `info` (`id`, `title`, `description`) VALUES
(4, 'Dimana tempat pembelian tiket?', '<p>Berikut link download pdfnya<br><br><a href=\"http://localhost/sihajar/assets/uploads/67bd917df11f6.pdf\" target=\"_blank\" rel=\"noopener noreferrer\">Download PDF</a><br><br><iframe src=\"http://localhost/sihajar/assets/uploads/67bd917df11f6.pdf\" style=\"width:100%;height:400px;\"></iframe></p>'),
(5, 'Siapa pemandu acara?', '<p><strong>Siapa pemandu acara?</strong><br><br><img src=\"http://localhost/sihajar/assets/uploads/67bd954a94918.png\" style=\"width: 300px;\" class=\"fr-fic fr-dib fr-fil\"><br><br><span class=\"fr-video fr-deletable fr-fvc fr-dvi fr-draggable\" contenteditable=\"false\"><video src=\"http://localhost/sihajar/assets/uploads/67bd962e7f298.mp4\" style=\"width: 100%; height: auto;\" controls=\"\" class=\"fr-fvc fr-dvi fr-draggable\"><br></video></span><br><br><br><a href=\"http://localhost/sihajar/assets/uploads/67bd9679c0c25.pdf\">Lihat Dokumen</a><br><br><iframe src=\"http://localhost/sihajar/assets/uploads/67bd9679c0c25.pdf\" style=\"width: 100%; height: 400px;\"></iframe></p>');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int NOT NULL,
  `nama_kelas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `dosen_id` int NOT NULL,
  `mata_kuliah_id` int NOT NULL,
  `tahun_ajaran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `dosen_id`, `mata_kuliah_id`, `tahun_ajaran`) VALUES
(14, 'Aplikasi Perkantoran - 1', 8, 5, 'Genap - 2026/2027'),
(15, 'Aplikasi Perkantoran - 2', 8, 5, 'Genap - 2027/2028'),
(17, 'Teknologi Informasi dan komunikasi', 7, 6, 'Ganjil - 2029/2030'),
(18, 'Sistem Basis Data', 7, 12, 'Genap 2024/2025'),
(19, 'Elektronika Dasar', 10, 16, 'Genap 2024/2025'),
(20, 'Pemograman Web', 8, 20, 'Ganjil 2024/2025'),
(21, 'Sistem Operasi', 7, 23, 'Ganjil 2024/2025'),
(22, 'Pemograman Mobile', 6, 31, 'Genap 2024/2025'),
(23, 'Mikrokontroler Dasar', 10, 33, 'Genap 2024/2025'),
(24, 'Technopreneurship', 8, 38, 'Ganjil 2024/2025'),
(25, 'Interface Komputer', 6, 41, 'Ganjil 2024/2025'),
(26, 'Etika Profesi', 8, 44, 'Genap 2024/2025'),
(27, 'Sistem Internet of Things', 10, 45, 'Genap 2024/2025'),
(30, 'as', 8, 18, 'Genap - 2028/2029'),
(32, 'sad', 19, 44, 'Genap - 2028/2029'),
(33, 'fsdfsdf', 9, 16, 'Genap - 2027/2028');

-- --------------------------------------------------------

--
-- Table structure for table `kelas_mahasiswa`
--

CREATE TABLE `kelas_mahasiswa` (
  `id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `mahasiswa_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas_mahasiswa`
--

INSERT INTO `kelas_mahasiswa` (`id`, `kelas_id`, `mahasiswa_id`) VALUES
(19, 14, 31),
(20, 14, 32),
(21, 14, 33),
(26, 15, 9),
(27, 17, 9),
(30, 14, 34),
(31, 14, 35),
(32, 14, 40),
(33, 14, 41),
(34, 15, 10),
(35, 15, 11),
(36, 15, 14),
(37, 15, 16),
(38, 26, 42),
(39, 26, 4),
(40, 26, 9),
(41, 26, 10),
(42, 26, 11),
(43, 26, 12),
(44, 26, 13),
(45, 26, 14),
(47, 27, 4),
(48, 27, 9),
(49, 27, 10),
(50, 27, 11),
(51, 27, 12),
(52, 27, 13),
(53, 27, 14),
(54, 27, 15),
(57, 27, 16),
(58, 26, 16),
(70, 15, 4),
(74, 23, 4),
(75, 19, 9),
(77, 18, 31),
(78, 18, 32),
(79, 18, 33),
(84, 18, 34),
(85, 18, 35),
(86, 18, 40),
(87, 18, 41),
(90, 32, 40);

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int NOT NULL,
  `npm` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_lahir` date NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tahun_masuk` year NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `npm`, `nama`, `tgl_lahir`, `email`, `no_hp`, `agama`, `alamat`, `tahun_masuk`, `foto`, `user_id`) VALUES
(3, '221012002', 'Dandy Pratama Putra', '2003-05-05', 'dandy12@gmail.com', '082187420901', 'Islam', 'Ngalau sampik', '2022', '686a07e79e17d.jpg', 15),
(4, '221012003', 'Ihsan Kurniawan', '2002-04-03', 'ihsan030402@gmail.com', '081266512270', 'Islam', 'Koto Baru', '2022', '687c9b95bdafd.jpg', 16),
(9, '221012004', 'Afryan Nurul Rizki', '2004-09-12', 'afryan@gmail.com', '089560923516', 'Islam', 'Koto Baru', '2022', '686a0bf6d2393.jpg', 21),
(10, '221012005', 'Sri Mutiara', '2001-06-29', 'srimutiara@gmail.com', '089567420895', 'Islam', 'Taeh Bukit', '2022', '686a0c320acaf.jpg', 22),
(11, '221012006', 'Hilda Fahreza', '2002-07-03', 'hildafahreza@gmail.com', '082157094453', 'Islam', 'Simalanggang', '2022', '686a0c754392a.jpg', 23),
(12, '221012007', 'Harniza Putri', '2002-09-13', 'harnizaputri@gmail.com', '085283746013', 'Islam', 'Padang Karambia', '2022', '686a0cba2d7ee.jpg', 24),
(13, '221012008', 'Dwi Della Novita', '2002-12-30', 'dwidella@gmail.com', '081267583212', 'Islam', 'Pakan Sinayan', '2022', '686a0cf16caca.jpg', 25),
(14, '221012009', 'Muhammad Farizqi', '0004-05-15', 'farizqi@gmail.com', '089164532875', 'Islam', 'Koto Panjang', '2022', '686a0d32ce548.jpg', 26),
(15, '221012010', 'Ramadhani Irawan', '2002-01-01', 'ramadhani@gmail.com', '085273098816', 'Islam', 'Sawah Padang', '2022', '686a0d8150f2c.jpg', 27),
(16, '221012012', 'Ahmad Ikhsan Dorenza', '2003-02-19', 'ikhsandorenza@gmail.com', '082175632098', 'Islam', 'Parak Batuang', '2022', '686a0dc89d16e.jpg', 28),
(19, '231012001', 'Riska Melia Hariyanto', '2004-08-15', 'riskamelia@gmail.com', '081265748217', 'Islam', 'Payakumbuh', '2023', '686a11260d563.png', 31),
(20, '231012002', 'Fatimah Nursyarifah', '2004-02-11', 'fatimah@gmail.com', '089764526371', 'Islam', 'Payakumbuh', '2023', '686a11c08df1d.png', 32),
(21, '231012005', 'Arnesti Sagita', '2004-04-05', 'arnestisagita@gmail.com', '081265746321', 'Islam', 'Payakumbuh', '2023', '686a11f924d35.png', 33),
(22, '231012006', 'Habililah', '2004-01-16', 'habililah@gmail.com', '086542312344', 'Islam', 'Payakumbuh', '2023', '686a1253eb8a1.jpg', 34),
(23, '231012007', 'Wahyu Ferdian', '2003-08-09', 'wahyu@gmail.com', '085246352716', 'Islam', 'Taeh Baruah', '2023', '686a12b1d0466.jpg', 35),
(24, '231012008', 'Ririn Aryanti', '2004-12-24', 'ririnaryanti@gmail.com', '089654258871', 'Islam', 'Payakumbuh', '2023', '686a12e9edd7f.png', 36),
(25, '231012009', 'Nailathul Fadhillah', '2004-09-09', 'nailathul@gmail.com', '089654231235', 'Islam', 'Payakumbuh', '2023', '686a1320e9855.png', 37),
(26, '231012010', 'Muhammad Izaki', '2004-11-30', 'izaki@gmail.com', '081265749009', 'Islam', 'Payakumbuh', '2023', '686a1359da5f0.jpg', 38),
(27, '231012011', 'Elsa Adrianti', '2004-12-02', 'elsaadrianti@gmail.com', '08962341267', 'Islam', 'Taeh baruah', '2023', '687ca56537ef2.png', 39),
(28, '231012012', 'Khairah Selia Zulfatia', '2003-12-30', 'khairaselia@gmail.com', '0852364575521', 'Islam', 'Payakumbuh', '2023', '686a13ce98765.png', 40),
(29, '231012013', 'Ilham Fadur Pamansah', '2003-12-25', 'ilhamfadur@gmail.com', '0892123145231', 'Islam', 'Suliki', '2023', '686a141599034.jpg', 41),
(30, '231012014', 'Gusna Sofia Ayunda', '2003-02-11', 'ayunda@gmail.com', '085247800976', 'Islam', 'Payakumbuh', '2023', '686a14528b5b0.png', 42),
(31, '241012001', 'Nicko Julian', '2004-05-03', 'nickojulian@gmail.com', '081256472810', 'Islam', 'Payakumbuh', '2024', '686a310443401.jpg', 43),
(32, '241012003', 'Seprila Ardini', '2005-10-20', 'seprila@gmail.com', '089564728123', 'Islam', 'Payakumbuh', '2024', '686a314ca7736.png', 44),
(33, '241012004', 'Deloria Pulpiana Enanta', '2005-02-13', 'deloriapulpiana@gmail.com', '089564211256', 'Islam', 'Payakumbuh', '2024', '686a31cc4cd5b.png', 45),
(34, '241012005', 'Anggi Oktailla', '2005-09-02', 'anggioktailla@gmail.com', '081265749090', 'Islam', 'Payakumbuh', '2024', '686a322776616.jpg', 46),
(35, '241012006', 'Azia Kurniawati', '2005-10-20', 'aziakurniawati@gmail.com', '082165748392', 'Islam', 'Payakumbuh', '2024', '686a325f21786.png', 47),
(40, '241012007', 'Fathia Azri', '0005-06-09', 'fathiaazrii@gmail.com', '081275632412', 'Islam', 'Payakumbuh', '2024', '686a8d9aaa205.png', 52),
(41, '241012008', 'Natasya Meidinda Monicha', '2005-12-16', 'natasya@gmail.com', '089578874221', 'Islam', 'Payakumbuh', '2024', '686a8deeee614.png', 53),
(42, '211012004', 'Rahmat Irsyadi', '2001-11-27', 'rahmatirsyadi@gmail.com', '085354620804', 'Islam', 'Payakumbuh', '2021', '686a8e6a85740.jpg', 54),
(44, '34', 'wew', '2025-08-21', 'angga@gmail.com', '43545454', 'Katolik', 'rdfdd', '2025', '-', 61);

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id` int NOT NULL,
  `kode_matkul` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama_matkul` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sks` int NOT NULL,
  `semester` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id`, `kode_matkul`, `nama_matkul`, `sks`, `semester`) VALUES
(5, 'TK2209', 'Aplikasi Perkantoran', 3, 1),
(6, 'TK2210', 'Teknologi Informasi dan Komunikasi', 3, 1),
(7, 'TK2215', 'Matematika Dasar', 3, 1),
(8, 'TK2217', 'Fisika Komputer', 2, 1),
(9, 'TK2218', 'Pratikum Fisika Komputer', 1, 1),
(10, 'TK2227', 'Algoritma dan Pemograman Dasar', 2, 1),
(11, 'TK2228', 'Pratikum Algoritma dan Pemograman Dasar', 2, 1),
(12, 'TK2216', 'Sistem Basis Data', 3, 2),
(13, 'TK2220', 'Pratikum sistem Basis Data', 2, 2),
(14, 'TK2229', 'Struktur Data', 2, 2),
(15, 'TK2230', 'Pratikum Struktur Data', 2, 2),
(16, 'TK2233', 'Elektronika Dasar', 2, 2),
(17, 'TK2234', 'Pratikum Elektronika Dasar', 1, 2),
(18, 'TK2243', 'Komunikasi Data', 2, 2),
(19, 'TK2244', 'Pratikum Komunikasi Data', 2, 2),
(20, 'TK2221', 'Pemograman Web', 2, 3),
(21, 'TK2222', 'Pratikum Pemograman Web', 2, 3),
(22, 'TK2231', 'Pemograman Lanjutan', 3, 3),
(23, 'TK2232', 'Sistem Operasi', 3, 3),
(24, 'TK2235', 'Rangkaian Digital', 2, 3),
(25, 'TK2236', 'Pratikum Rangkaian Digital', 2, 3),
(26, 'TK2245', 'Jaringan Komputer', 2, 3),
(27, 'TK2246', 'Pratikum Jaringan Komputer', 2, 3),
(28, 'TK2208', 'Metodologi Penelitian', 2, 4),
(29, 'TK2223', 'Pemograman Web Lanjut', 2, 4),
(30, 'TK2224', 'Pratikum Pemograman Web Lanjut', 2, 4),
(31, 'TK2225', 'Pemograman Mobile', 3, 4),
(32, 'TK2226', 'Arsitektur dan Organisasi Komputer', 3, 4),
(33, 'TK2237', 'Mikrokontroller Dasar', 2, 4),
(34, 'TK2238', 'Pratikum Mikrokontroller Dasar', 2, 4),
(35, 'TK2247', 'Jaringan Komputer  Lanjutan', 2, 4),
(36, 'TK2248', 'Pratikum Jaringan Komputer Lanjutan', 2, 4),
(37, 'TK2250', 'Interaksi Manusia dan Internet of Things', 2, 4),
(38, 'TK2207', 'Technopreneurship', 3, 5),
(39, 'TK2239', 'Mikrokontroller Lanjut', 2, 5),
(40, 'TK2240', 'Pratikum Mikrokontroller Lanjut', 2, 5),
(41, 'TK2241', 'Interface Komputer', 2, 5),
(42, 'TK2242', 'Pratikum Interface Komputer', 2, 5),
(43, 'TK2249', 'Administrasi Sistem Server', 3, 5),
(44, 'TK2206', 'Etika Profesi', 2, 6),
(45, 'TK2251', 'Sistem Internet of Things', 2, 6),
(46, 'TK2252', 'Pratikum Sistem Internet of Things', 2, 6);

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int NOT NULL,
  `pertemuan_id` int NOT NULL,
  `judul` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `pertemuan_id`, `judul`, `deskripsi`, `file`) VALUES
(10, 523, 'Pengenalan Etika Profesi', '<p>bacalah dan pahami isi dari materi tersebut.</p>', '687cb28cc7427.pdf'),
(14, 524, 'Modul Pertemuan 2', '<p>Pengenalan Etika, Moral dan Akhlak</p>', '687cb2fdcc5fb.pdf'),
(15, 525, 'Membaca', '<p>Bacalah dan pahami isi materi tersebut</p>', '687d9debb00ed.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `pertemuan`
--

CREATE TABLE `pertemuan` (
  `id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `pertemuan_ke` int NOT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pertemuan`
--

INSERT INTO `pertemuan` (`id`, `kelas_id`, `pertemuan_ke`, `tanggal`) VALUES
(331, 14, 1, NULL),
(332, 14, 2, NULL),
(333, 14, 3, NULL),
(334, 14, 4, NULL),
(335, 14, 5, NULL),
(336, 14, 6, NULL),
(337, 14, 7, NULL),
(338, 14, 8, NULL),
(339, 14, 9, NULL),
(340, 14, 10, NULL),
(341, 14, 11, NULL),
(342, 14, 12, NULL),
(343, 14, 13, NULL),
(344, 14, 14, NULL),
(345, 14, 15, NULL),
(346, 14, 16, NULL),
(347, 15, 1, NULL),
(348, 15, 2, NULL),
(349, 15, 3, NULL),
(350, 15, 4, NULL),
(351, 15, 5, NULL),
(352, 15, 6, NULL),
(353, 15, 7, NULL),
(354, 15, 8, NULL),
(355, 15, 9, NULL),
(356, 15, 10, NULL),
(357, 15, 11, NULL),
(358, 15, 12, NULL),
(359, 15, 13, NULL),
(360, 15, 14, NULL),
(361, 15, 15, NULL),
(362, 15, 16, NULL),
(379, 17, 1, NULL),
(380, 17, 2, NULL),
(381, 17, 3, NULL),
(382, 17, 4, NULL),
(383, 17, 5, NULL),
(384, 17, 6, NULL),
(385, 17, 7, NULL),
(386, 17, 8, NULL),
(387, 17, 9, NULL),
(388, 17, 10, NULL),
(389, 17, 11, NULL),
(390, 17, 12, NULL),
(391, 17, 13, NULL),
(392, 17, 14, NULL),
(393, 17, 15, NULL),
(394, 17, 16, NULL),
(395, 18, 1, NULL),
(396, 18, 2, NULL),
(397, 18, 3, NULL),
(398, 18, 4, NULL),
(399, 18, 5, NULL),
(400, 18, 6, NULL),
(401, 18, 7, NULL),
(402, 18, 8, NULL),
(403, 18, 9, NULL),
(404, 18, 10, NULL),
(405, 18, 11, NULL),
(406, 18, 12, NULL),
(407, 18, 13, NULL),
(408, 18, 14, NULL),
(409, 18, 15, NULL),
(410, 18, 16, NULL),
(411, 19, 1, NULL),
(412, 19, 2, NULL),
(413, 19, 3, NULL),
(414, 19, 4, NULL),
(415, 19, 5, NULL),
(416, 19, 6, NULL),
(417, 19, 7, NULL),
(418, 19, 8, NULL),
(419, 19, 9, NULL),
(420, 19, 10, NULL),
(421, 19, 11, NULL),
(422, 19, 12, NULL),
(423, 19, 13, NULL),
(424, 19, 14, NULL),
(425, 19, 15, NULL),
(426, 19, 16, NULL),
(427, 20, 1, NULL),
(428, 20, 2, NULL),
(429, 20, 3, NULL),
(430, 20, 4, NULL),
(431, 20, 5, NULL),
(432, 20, 6, NULL),
(433, 20, 7, NULL),
(434, 20, 8, NULL),
(435, 20, 9, NULL),
(436, 20, 10, NULL),
(437, 20, 11, NULL),
(438, 20, 12, NULL),
(439, 20, 13, NULL),
(440, 20, 14, NULL),
(441, 20, 15, NULL),
(442, 20, 16, NULL),
(443, 21, 1, NULL),
(444, 21, 2, NULL),
(445, 21, 3, NULL),
(446, 21, 4, NULL),
(447, 21, 5, NULL),
(448, 21, 6, NULL),
(449, 21, 7, NULL),
(450, 21, 8, NULL),
(451, 21, 9, NULL),
(452, 21, 10, NULL),
(453, 21, 11, NULL),
(454, 21, 12, NULL),
(455, 21, 13, NULL),
(456, 21, 14, NULL),
(457, 21, 15, NULL),
(458, 21, 16, NULL),
(459, 22, 1, NULL),
(460, 22, 2, NULL),
(461, 22, 3, NULL),
(462, 22, 4, NULL),
(463, 22, 5, NULL),
(464, 22, 6, NULL),
(465, 22, 7, NULL),
(466, 22, 8, NULL),
(467, 22, 9, NULL),
(468, 22, 10, NULL),
(469, 22, 11, NULL),
(470, 22, 12, NULL),
(471, 22, 13, NULL),
(472, 22, 14, NULL),
(473, 22, 15, NULL),
(474, 22, 16, NULL),
(475, 23, 1, NULL),
(476, 23, 2, NULL),
(477, 23, 3, NULL),
(478, 23, 4, NULL),
(479, 23, 5, NULL),
(480, 23, 6, NULL),
(481, 23, 7, NULL),
(482, 23, 8, NULL),
(483, 23, 9, NULL),
(484, 23, 10, NULL),
(485, 23, 11, NULL),
(486, 23, 12, NULL),
(487, 23, 13, NULL),
(488, 23, 14, NULL),
(489, 23, 15, NULL),
(490, 23, 16, NULL),
(491, 24, 1, NULL),
(492, 24, 2, NULL),
(493, 24, 3, NULL),
(494, 24, 4, NULL),
(495, 24, 5, NULL),
(496, 24, 6, NULL),
(497, 24, 7, NULL),
(498, 24, 8, NULL),
(499, 24, 9, NULL),
(500, 24, 10, NULL),
(501, 24, 11, NULL),
(502, 24, 12, NULL),
(503, 24, 13, NULL),
(504, 24, 14, NULL),
(505, 24, 15, NULL),
(506, 24, 16, NULL),
(507, 25, 1, NULL),
(508, 25, 2, NULL),
(509, 25, 3, NULL),
(510, 25, 4, NULL),
(511, 25, 5, NULL),
(512, 25, 6, NULL),
(513, 25, 7, NULL),
(514, 25, 8, NULL),
(515, 25, 9, NULL),
(516, 25, 10, NULL),
(517, 25, 11, NULL),
(518, 25, 12, NULL),
(519, 25, 13, NULL),
(520, 25, 14, NULL),
(521, 25, 15, NULL),
(522, 25, 16, NULL),
(523, 26, 1, NULL),
(524, 26, 2, NULL),
(525, 26, 3, NULL),
(526, 26, 4, NULL),
(527, 26, 5, NULL),
(528, 26, 6, NULL),
(529, 26, 7, NULL),
(530, 26, 8, NULL),
(531, 26, 9, NULL),
(532, 26, 10, NULL),
(533, 26, 11, NULL),
(534, 26, 12, NULL),
(535, 26, 13, NULL),
(536, 26, 14, NULL),
(537, 26, 15, NULL),
(538, 26, 16, NULL),
(539, 27, 1, NULL),
(540, 27, 2, NULL),
(541, 27, 3, NULL),
(542, 27, 4, NULL),
(543, 27, 5, NULL),
(544, 27, 6, NULL),
(545, 27, 7, NULL),
(546, 27, 8, NULL),
(547, 27, 9, NULL),
(548, 27, 10, NULL),
(549, 27, 11, NULL),
(550, 27, 12, NULL),
(551, 27, 13, NULL),
(552, 27, 14, NULL),
(553, 27, 15, NULL),
(554, 27, 16, NULL),
(587, 30, 1, NULL),
(588, 30, 2, NULL),
(589, 30, 3, NULL),
(590, 30, 4, NULL),
(591, 30, 5, NULL),
(592, 30, 6, NULL),
(593, 30, 7, NULL),
(594, 30, 8, NULL),
(595, 30, 9, NULL),
(596, 30, 10, NULL),
(597, 30, 11, NULL),
(598, 30, 12, NULL),
(599, 30, 13, NULL),
(600, 30, 14, NULL),
(601, 30, 15, NULL),
(602, 30, 16, NULL),
(619, 32, 1, NULL),
(620, 32, 2, NULL),
(621, 32, 3, NULL),
(622, 32, 4, NULL),
(623, 32, 5, NULL),
(624, 32, 6, NULL),
(625, 32, 7, NULL),
(626, 32, 8, NULL),
(627, 32, 9, NULL),
(628, 32, 10, NULL),
(629, 32, 11, NULL),
(630, 32, 12, NULL),
(631, 32, 13, NULL),
(632, 32, 14, NULL),
(633, 32, 15, NULL),
(634, 32, 16, NULL),
(635, 33, 1, NULL),
(636, 33, 2, NULL),
(637, 33, 3, NULL),
(638, 33, 4, NULL),
(639, 33, 5, NULL),
(640, 33, 6, NULL),
(641, 33, 7, NULL),
(642, 33, 8, NULL),
(643, 33, 9, NULL),
(644, 33, 10, NULL),
(645, 33, 11, NULL),
(646, 33, 12, NULL),
(647, 33, 13, NULL),
(648, 33, 14, NULL),
(649, 33, 15, NULL),
(650, 33, 16, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL,
  `web_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `web_icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telepon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `twitter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `youtube` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `linkedin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `copy` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `map` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `semester` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'ganjil'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `web_title`, `web_icon`, `address`, `telepon`, `email`, `twitter`, `facebook`, `youtube`, `linkedin`, `copy`, `map`, `semester`) VALUES
(1, 'E-Learning', '686a9a6039e0a.png', 'Jl. Jakarta timur No. 200 Indonesia', '+62 82280994738', 'info@example.com', 'circletaskid', 'circletaskid', 'circletaskid', 'circletaskid', 'E-Learning', 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d6847.510798786274!2d75.85378478543458!3d30.893502906674353!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1737107279012!5m2!1sid!2sid', 'Genap - 2029/2030');

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` int NOT NULL,
  `pertemuan_id` int NOT NULL,
  `judul` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `minimal_pengerjaan` date DEFAULT NULL,
  `deadline` date NOT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id`, `pertemuan_id`, `judul`, `deskripsi`, `minimal_pengerjaan`, `deadline`, `file`) VALUES
(17, 523, 'Merangkum', '<p>Baca, kemudian rangkumlah kedalam power point</p>', '2025-07-20', '2025-07-27', '687ca83373aff.pdf'),
(19, 524, 'Quiz', '<p style=\'box-sizing: border-box; margin: 0px 0px 15px; overflow-wrap: break-word; font-size: 19px; color: rgb(68, 68, 68); font-family: \"Source Sans Pro\", \"Helvetica Neue\", sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 500; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\' id=\"isPasted\">Jawablah 10 soal pilihan ganda tentang etika profesi dibawah ini!</p><div data-index=\"2\" style=\'box-sizing: border-box; color: rgb(68, 68, 68); font-family: \"Source Sans Pro\", \"Helvetica Neue\", sans-serif; font-size: 19px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 500; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial; float: none; margin: 10px 0px; text-align: center;\'><ins data-ad-client=\"ca-pub-3907380426512056\" data-ad-slot=\"8697271805\" data-ad-format=\"auto\" data-full-width-responsive=\"true\" data-adsbygoogle-status=\"done\" data-ad-status=\"unfilled\" style=\"box-sizing: border-box; display: block; height: 0px;\"><div style=\"box-sizing: border-box; border: none; height: 0px; width: 640px; margin: 0px; padding: 0px; position: relative; visibility: visible; background-color: transparent; display: inline-block; overflow: hidden; opacity: 0;\">!<iframe name=\"aswift_4\" sandbox=\"allow-forms allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts allow-top-navigation-by-user-activation\" width=\"640\" height=\"0\" frameborder=\"0\" allowtransparency=\"true\" scrolling=\"no\" src=\"https://googleads.g.doubleclick.net/pagead/ads?client=ca-pub-3907380426512056&output=html&h=280&slotname=8697271805&adk=959025666&adf=2647096299&pi=t.ma~as.8697271805&w=640&abgtt=6&fwrn=4&fwrnh=100&lmt=1753002946&rafmt=1&format=640x280&url=https%3A%2F%2Ftanya.wislah.com%2F25-soal-pilihan-ganda-tentang-etika-profesi%2F&fwr=0&fwrattr=true&rpe=1&resp_fmts=3&wgl=1&uach=WyJXaW5kb3dzIiwiMTUuMC4wIiwieDg2IiwiIiwiMTM4LjAuMzM1MS45NSIsbnVsbCwwLG51bGwsIjY0IixbWyJOb3QpQTtCcmFuZCIsIjguMC4wLjAiXSxbIkNocm9taXVtIiwiMTM4LjAuNzIwNC4xNTgiXSxbIk1pY3Jvc29mdCBFZGdlIiwiMTM4LjAuMzM1MS45NSJdXSwwXQ..&dt=1753002945626&bpp=1&bdt=489&idt=438&shv=r20250716&mjsv=m202507150101&ptt=9&saldr=aa&abxe=1&cookie_enabled=1&eoidce=1&prev_fmts=0x0%2C954x280%2C954x280%2C640x280&nras=1&correlator=5147783881332&frm=20&pv=1&u_tz=420&u_his=2&u_h=864&u_w=1536&u_ah=816&u_aw=1536&u_cd=24&u_sd=1.25&dmc=8&adx=280&ady=1641&biw=1513&bih=738&scr_x=0&scr_y=0&eid=31093273%2C31093429%2C42531705%2C95362656%2C95365880%2C95366018%2C95366346%2C95366852%2C95359266%2C95366363&oid=2&pvsid=8465094466154783&tmod=726740284&uas=0&nvt=1&ref=https%3A%2F%2Fwww.bing.com%2F&fc=1920&brdim=0%2C0%2C0%2C0%2C1536%2C0%2C1536%2C816%2C1528%2C738&vis=1&rsz=%7C%7CEebr%7C&abl=CS&pfx=0&fu=128&bc=31&bz=1.01&td=1&tdf=2&psd=W251bGwsbnVsbCxudWxsLDNd&nt=1&pgls=CAEaBTYuNC41&ifi=5&uci=a!5&btvi=2&fsb=1&dtd=442\" data-google-container-id=\"a!5\" tabindex=\"0\" title=\"Advertisement\" data-load-complete=\"true\" data-google-query-id=\"CMb6wOWMy44DFTzMPAIdEVotgg\" style=\"box-sizing: border-box; max-width: none; left: 0px; position: absolute; top: 0px; border: 0px; width: 640px; height: 0px; min-height: auto; max-height: none; min-width: auto;\"><span class=\"fr-mk\" style=\"display: none;\">&nbsp;</span></iframe></div></ins></div><ol style=\'box-sizing: border-box; margin-top: 0px; margin-bottom: 11.5px; color: rgb(68, 68, 68); font-family: \"Source Sans Pro\", \"Helvetica Neue\", sans-serif; font-size: 19px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 500; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\'><li style=\"box-sizing: border-box;\">Apa yang dimaksud dengan etika profesi?<br style=\"box-sizing: border-box;\">A. Kumpulan aturan hukum dalam profesi<br style=\"box-sizing: border-box;\">B. Kumpulan nilai-nilai moral dalam profesi<br style=\"box-sizing: border-box;\">C. Cara mencapai kesuksesan dalam profesi<br style=\"box-sizing: border-box;\">D. Panduan teknis dalam melaksanakan tugas Jawaban: B. Kumpulan nilai-nilai moral dalam profesi</li><li style=\"box-sizing: border-box;\">Mengapa kode etik penting dalam profesi?<br style=\"box-sizing: border-box;\">A. Untuk meningkatkan pendapatan profesional<br style=\"box-sizing: border-box;\">B. Untuk memberikan panduan dan aturan bagi anggota profesi<br style=\"box-sizing: border-box;\">C. Untuk mengurangi persaingan antarprofesional<br style=\"box-sizing: border-box;\">D. Untuk menghindari tanggung jawab hukum Jawaban: B. Untuk memberikan panduan dan aturan bagi anggota profesi</li><li style=\"box-sizing: border-box;\">Salah satu aspek etika profesi adalah menjaga kepercayaan publik. Ini berarti:<br style=\"box-sizing: border-box;\">A. Mengikuti semua aturan pemerintah<br style=\"box-sizing: border-box;\">B. Melaksanakan tugas dengan jujur dan bertanggung jawab<br style=\"box-sizing: border-box;\">C. Mengutamakan keuntungan pribadi<br style=\"box-sizing: border-box;\">D. Mengabaikan kepentingan klien Jawaban: B. Melaksanakan tugas dengan jujur dan bertanggung jawab</li><li style=\"box-sizing: border-box;\">Kepentingan klien atau pasien harus diutamakan oleh profesional. Ini termasuk:<br style=\"box-sizing: border-box;\">A. Memprioritaskan keuntungan perusahaan<br style=\"box-sizing: border-box;\">B. Menjaga kerahasiaan dan privasi klien<br style=\"box-sizing: border-box;\">C. Mengutamakan kebutuhan pribadi profesional<br style=\"box-sizing: border-box;\">D. Mengabaikan keluhan klien Jawaban: B. Menjaga kerahasiaan dan privasi klien</li><li style=\"box-sizing: border-box;\">Integritas dalam etika profesi berarti:<br style=\"box-sizing: border-box;\">A. Mengikuti perintah atasan tanpa pertanyaan<br style=\"box-sizing: border-box;\">B. Berperilaku jujur dan adil dalam setiap tindakan<br style=\"box-sizing: border-box;\">C. Mengabaikan etika demi keuntungan pribadi<br style=\"box-sizing: border-box;\">D. Meningkatkan kompetensi teknis saja Jawaban: B. Berperilaku jujur dan adil dalam setiap tindakan</li><li style=\"box-sizing: border-box;\">Tanggung jawab sosial dalam etika profesi berarti:<br style=\"box-sizing: border-box;\">A. Mengabaikan dampak sosial dan lingkungan<br style=\"box-sizing: border-box;\">B. Hanya fokus pada keuntungan perusahaan<br style=\"box-sizing: border-box;\">C. Mempertimbangkan dampak sosial, lingkungan, dan kesejahteraan umum<br style=\"box-sizing: border-box;\">D. Mengutamakan kebutuhan individu saja Jawaban: C. Mempertimbangkan dampak sosial, lingkungan, dan kesejahteraan umum</li><li style=\"box-sizing: border-box;\">Manfaat etika profesi antara lain adalah:<br style=\"box-sizing: border-box;\">A. Meningkatkan persaingan antarprofesional<br style=\"box-sizing: border-box;\">B. Menjaga integritas dan reputasi profesi<br style=\"box-sizing: border-box;\">C. Mengutamakan keuntungan jangka pendek<br style=\"box-sizing: border-box;\">D. Mengabaikan standar etika Jawaban: B. Menjaga integritas dan reputasi profesi</li><li style=\"box-sizing: border-box;\">Etika profesi membantu dalam:<br style=\"box-sizing: border-box;\">A. Mengambil keputusan yang bertanggung jawab<br style=\"box-sizing: border-box;\">B. Menghindari semua bentuk tanggung jawab<br style=\"box-sizing: border-box;\">C. Mengabaikan kepentingan klien<br style=\"box-sizing: border-box;\">D. Mengutamakan keuntungan pribadi Jawaban: A. Mengambil keputusan yang bertanggung jawab</li><li style=\"box-sizing: border-box;\">Prinsip integritas dalam etika profesi mengharuskan profesional untuk:<br style=\"box-sizing: border-box;\">A. Berperilaku tidak konsisten<br style=\"box-sizing: border-box;\">B. Mengikuti standar moral yang tinggi<br style=\"box-sizing: border-box;\">C. Mengabaikan kode etik profesi<br style=\"box-sizing: border-box;\">D. Mengutamakan keuntungan pribadi Jawaban: B. Mengikuti standar moral yang tinggi</li><li style=\"box-sizing: border-box;\">Kompetensi dalam etika profesi berarti:<br style=\"box-sizing: border-box;\">A. Mengabaikan perkembangan terbaru dalam bidang profesi<br style=\"box-sizing: border-box;\">B. Selalu berusaha meningkatkan pengetahuan dan keterampilan<br style=\"box-sizing: border-box;\">C. Hanya fokus pada pengetahuan yang sudah dimiliki<br style=\"box-sizing: border-box;\">D. Menghindari pelatihan dan pengembangan profesional Jawaban: B. Selalu berusaha meningkatkan pengetahuan dan keterampilan</li></ol>', '2025-07-20', '2025-07-27', NULL),
(20, 525, 'Merangkum', '<p>Buat rangkuman kumpulkan dalam bentuk pdf</p>', '2025-07-13', '2025-07-28', '687d9e759a018.mp4'),
(23, 539, 'wasd', '<p>wasd<img src=\"http://localhost/elearning/assets/uploads/6896f3507fd66.png\" style=\"width: 300px;\" class=\"fr-fic fr-dib\"></p>', '2025-08-09', '2025-08-11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tugas_mahasiswa`
--

CREATE TABLE `tugas_mahasiswa` (
  `id` int NOT NULL,
  `tugas_id` int NOT NULL,
  `mahasiswa_id` int NOT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_kumpul` datetime DEFAULT CURRENT_TIMESTAMP,
  `nilai` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas_mahasiswa`
--

INSERT INTO `tugas_mahasiswa` (`id`, `tugas_id`, `mahasiswa_id`, `file`, `tanggal_kumpul`, `nilai`) VALUES
(27, 17, 4, '687cab3917726.pdf', '2025-07-20 15:39:21', 100.00),
(29, 17, 9, '687cac9b17e3a.pdf', '2025-07-20 15:45:15', 95.00),
(30, 19, 4, '687cb4bb1f3a8.pdf', '2025-07-20 16:19:55', 80.00),
(31, 20, 4, '687da0a033310.pdf', '2025-07-21 09:06:24', 86.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','dosen','mahasiswa','prodi') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`) VALUES
(1, 'admin', '$2y$10$TsIr/8l1UB7TisBXoWalruGm7kx0Mdo6UOXL3V/q2QpNVyaU0fTEG', 'admin@gmail.com', 'admin'),
(10, 'arif', '$2y$10$ljnNvAjyS3R8T2U/ZpHuEuVasCZ9EfLV0QevMLPogvfKPgu.8pxTW', 'budiman024@gmail.com', 'dosen'),
(11, 'siska', '$2y$10$XAncExC7keIDFK4.boWjY.Tp/IQAro5hcE3vh9t1s.12rFgy6sN5e', 'siskasttp@gmail.com', 'dosen'),
(12, 'syelly', '$2y$10$Lwt0FmTQQYZcmEI5yqVQkuhwRaGwlQusF.DuH7iQyfMzhPZgI4Ccu', 'rosdasyelly@gmail.com', 'dosen'),
(13, 'rini', '$2y$10$fx8uDouMrk6.XH3nauiOF.ravSYGV4ZzXaIajxf35PuASo8bh.6b.', 'riniyunita@gmail.com', 'dosen'),
(14, 'noviardi', '$2y$10$2ukqZsNyVH5TwcGazhq1AeuUKF6F1LGB0SYj8INKOgMM96j2Qx9Y6', 'noviardi2179@gmail.com', 'dosen'),
(15, 'dandy', '$2y$10$PeigcUH0QEPvPXcv0nj1fuEg8wiAR4c8SH/zb.m/xa/uf9zRa5aVi', 'dandy12@gmail.com', 'mahasiswa'),
(16, 'ihsan', '$2y$10$x45Cm/2jgXE0MQkAnB0igejQV/X8VU2s9U2C1spu7bnMPQ0emKKJm', 'ihsan030402@gmail.com', 'mahasiswa'),
(21, 'ryan', '$2y$10$uYybrwAATqxywUQDWTMKK.KkSXDGlN8/aPrBtoQ5dLUFZ3Yazcl0C', 'afryan@gmail.com', 'mahasiswa'),
(22, 'tiara', '$2y$10$3WWLudA6LBiPdNolyyeuMuNSwi/pzJkVLbkZ6UXW4U2LsDSyDwuY.', 'srimutiara@gmail.com', 'mahasiswa'),
(23, 'hilda', '$2y$10$1oe8hz2.7BLbeZEktugWKOd/iAnmyRJwt2ZfllgW71kr7AVFxN4CW', 'hildafahreza@gmail.com', 'mahasiswa'),
(24, 'niza', '$2y$10$R.d6LKc4D6Nyb1xJlSxDIOAxUemEsJezNedzW7K/FfKLLZld8LlqO', 'harnizaputri@gmail.com', 'mahasiswa'),
(25, 'dela', '$2y$10$gEiUXzARaic8rCy3xNd3c.SG56IeNvIUV1f/u3NsUnZc0O6CRlHNa', 'dwidella@gmail.com', 'mahasiswa'),
(26, 'fariz', '$2y$10$Kx3GHdEVQztDZJ2WdJAo8uZH./xqu.79siHkeTIc9RDSErqRISuWi', 'farizqi@gmail.com', 'mahasiswa'),
(27, 'dani', '$2y$10$toXv9/O1LTNs0Kl5uVQsu.A94JpKsAbD4m4BENtLVvULApKeeDSdq', 'ramadhani@gmail.com', 'mahasiswa'),
(28, 'ahmad', '$2y$10$c13mGfpfL6.OCSqbXWr6lO5g6Kshu/ZkPeLZoFV4Yb3uY9tCkLKDC', 'ikhsandorenza@gmail.com', 'mahasiswa'),
(31, 'riska', '$2y$10$nf0W9SCFG.i7tVvCQCjeLewpgTERiVBoinr865nzO0z7jDqT5Q6HK', 'riskamelia@gmail.com', 'mahasiswa'),
(32, 'ima', '$2y$10$KG5Ts3Qr3VVhXvdJ/ReXLuaPjCoRSCTKM3TOsNkFVhRpxJhx2xWnC', 'fatimah@gmail.com', 'mahasiswa'),
(33, 'arnes', '$2y$10$BIsGCZjB1rQksTxzbu/CDunUCgovcwaW6qTso6v7/DKdnMroZ6bkW', 'arnestisagita@gmail.com', 'mahasiswa'),
(34, 'habil', '$2y$10$J1gF38N0YL7UJpixBDt2Gu9Q0bRupAD6Rae47qAEXR9e9.oGeecH.', 'habililah@gmail.com', 'mahasiswa'),
(35, 'wahyu', '$2y$10$30KztPcu/4I16nkNZMUIZe63KjwxbpJH72boGCaZrBU0JZR3jbJ.C', 'wahyu@gmail.com', 'mahasiswa'),
(36, 'ririn', '$2y$10$e1hqXDyjMVJ4KoGYMVCOTO82hnoLozyvQaHzYFElDo/0Pt8UMSPy.', 'ririnaryanti@gmail.com', 'mahasiswa'),
(37, 'naila', '$2y$10$MdAb0i8en7C3P16VBW1IiOBl8vs436kiuAOoNJZU453.Ar7zrS0Z.', 'nailathul@gmail.com', 'mahasiswa'),
(38, 'zaki', '$2y$10$wefoTHHNJpUE9Wear1HX0O86ZudXMeFZSy35SAzoNnCx8ERr7fCHW', 'izaki@gmail.com', 'mahasiswa'),
(39, 'elsa', '$2y$10$9zq6u12PUzp9a3CTpPxQfeYLxr.lZt6fvTKXUTNqU2mH/s19NV6li', 'elsaadrianti@gmail.com', 'mahasiswa'),
(40, 'selia', '$2y$10$h9jkWBpEGXui.WKADBGPk.s9tjTx64g.kBKBkZITcxW39CMgHDqfm', 'khairaselia@gmail.com', 'mahasiswa'),
(41, 'ilham', '$2y$10$5jXljig.pLXh6s4TVl5J9eyOWB.AWxYRTQelJvRJsgwra8TcwCiJe', 'ilhamfadur@gmail.com', 'mahasiswa'),
(42, 'ayunda', '$2y$10$Gr6j2FhnBM0FEp7grnY90.EHQU3.Jw8./dHEHnaJUAeKSciAlo/Yq', 'ayunda@gmail.com', 'mahasiswa'),
(43, 'nicko', '$2y$10$Jn6eZAE3V2XvlY0xF1MfqezbMbbyXm17JzH6iKgwd5QmSMRqqUY1G', 'nickojulian@gmail.com', 'mahasiswa'),
(44, 'rila', '$2y$10$cO1NA0rXvXvQSJ18cFQgAejgpOsm30JCVMHrMHhCavVRio5YCcr0y', 'seprila@gmail.com', 'mahasiswa'),
(45, 'deloria', '$2y$10$kAF.veiJdlDKrQApkO/2ZuY05K6m00M7kCuqnJzGHJSF3W424hjXO', 'deloriapulpiana@gmail.com', 'mahasiswa'),
(46, 'anggi', '$2y$10$UsmIl.QzbKfLiUzWOtNvpOvAgrKW31Xj9lm.G2cgn2iXnEAufgbhq', 'anggioktailla@gmail.com', 'mahasiswa'),
(47, 'azia', '$2y$10$2GaOxwZaILx3Jy70Dr2Z6OQ/b6WUBEVP3cm5GqqrPJEXQzw4NyHGS', 'aziakurniawati@gmail.com', 'mahasiswa'),
(48, 'thia', '$2y$10$C1niBjTEQ1xfupsR/c5phO.W8A.E1NYFiR9MulgUkxh0ztXmmPtlO', 'thia@gmail.com', 'mahasiswa'),
(52, 'fathia', '$2y$10$5HEYHZL781qEtZl.t2DDuuYlVLo9eYRTFuR9vcdNcCC/XUjuCnHse', 'fathiaazrii@gmail.com', 'mahasiswa'),
(53, 'natasya', '$2y$10$r9.vqi1FtsDkEHjcrDGH/OADCXUni8M9n03VxgMxi1U9RGgaxyp1a', 'natasya@gmail.com', 'mahasiswa'),
(54, 'irsyad', '$2y$10$50vYM0UTs/ALoqYdukIWieB6.7JuhPqFpTotgrV/CjUicCLdEXz36', 'rahmatirsyadi@gmail.com', 'mahasiswa'),
(58, 'prodi', '$2y$10$HehJZ78AZjqtJl/t9mRHJOeL4c1qL.KPidFgopHtdSMyrPNE/EGxG', 'prodi@gmail.com', 'prodi'),
(61, 'sdfsd', '$2y$10$bVc7uXpJbua7Bve7XaPHRugXIab7/5h3Q9n80JUakBioHPvJyFCfa', 'angga@gmail.com', 'mahasiswa'),
(68, 'dosen', '$2y$10$z/JtsqaCtcCQ4KbsnpBCUOpALiV1.rU6QJOtqVGkEeGk6ST2mXVHO', 'eko@gmail.com', 'dosen');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nidn` (`nidn`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `info`
--
ALTER TABLE `info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dosen_id` (`dosen_id`),
  ADD KEY `mata_kuliah_id` (`mata_kuliah_id`);

--
-- Indexes for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kelas_id` (`kelas_id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `npm` (`npm`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_matkul` (`kode_matkul`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pertemuan_id` (`pertemuan_id`);

--
-- Indexes for table `pertemuan`
--
ALTER TABLE `pertemuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kelas_id` (`kelas_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pertemuan_id` (`pertemuan_id`);

--
-- Indexes for table `tugas_mahasiswa`
--
ALTER TABLE `tugas_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tugas_id` (`tugas_id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `info`
--
ALTER TABLE `info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pertemuan`
--
ALTER TABLE `pertemuan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=651;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tugas_mahasiswa`
--
ALTER TABLE `tugas_mahasiswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dosen`
--
ALTER TABLE `dosen`
  ADD CONSTRAINT `dosen_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kelas_ibfk_2` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliah` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  ADD CONSTRAINT `kelas_mahasiswa_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kelas_mahasiswa_ibfk_2` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pertemuan`
--
ALTER TABLE `pertemuan`
  ADD CONSTRAINT `pertemuan_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `tugas_ibfk_1` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tugas_mahasiswa`
--
ALTER TABLE `tugas_mahasiswa`
  ADD CONSTRAINT `tugas_mahasiswa_ibfk_1` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tugas_mahasiswa_ibfk_2` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
