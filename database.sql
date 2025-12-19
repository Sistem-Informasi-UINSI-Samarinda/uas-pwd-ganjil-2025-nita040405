-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 08:15 AM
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
-- Database: `kids_story_library`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku_dongeng`
--

CREATE TABLE `buku_dongeng` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `tahun_terbit` int(11) DEFAULT 2025,
  `isbn` varchar(50) DEFAULT NULL,
  `jumlah_halaman` int(11) DEFAULT 50,
  `kategori` varchar(100) NOT NULL,
  `sinopsis` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT 10,
  `harga` decimal(10,2) DEFAULT 50000.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku_dongeng`
--

INSERT INTO `buku_dongeng` (`id`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `isbn`, `jumlah_halaman`, `kategori`, `sinopsis`, `cover_image`, `stok`, `harga`, `created_at`) VALUES
(1, 'Si Kancil Dan Buaya', 'Syirli Martin', 'Cahaya Pustaka Raga', 2020, '978-9988776655', 50, 'Fabel', 'Seekor Kancil ingin menyeberangi sungai untuk mencari makanan, tetapi ia tidak bisa berenang. Ia lalu menipu buaya dengan berpura-pura membawa pesan dari Raja Hutan dan meminta buaya berbaris agar bisa dihitung. Kancil melompati punggung buaya, berhasil menyeberang, lalu kabur, meninggalkan buaya yang sadar telah tertipu.\r\n', '69448bd770ef9_1766099927.jpg', 10, 30000.00, '2025-12-18 23:18:47'),
(6, 'Singa Dan Tikus', 'Aesop', 'Gramedia', 2024, '876-88776655', 32, 'Fabel', 'singa raja hutan yang awalnya hendak memakan tikus kecil, namun akhirnya melepaskannya setelah tikus memohon janji akan membalas budi', '6944d9354b204_1766119733.jpg', 18, 25000.00, '2025-12-19 04:48:53'),
(7, 'Bawang putih Dan ikan Ajaib', 'Yaniar Renny', 'Gramedia Pustaka Utama', 2011, '876-8877665546', 79, 'Legenda', 'Bawang Putih adalah gadis baik hati yang selalu ditindas ibu tiri dan Bawang Merah. Karena kebaikannya, ia ditolong ikan mas ajaib dan memperoleh kebahagiaan, sementara Bawang Merah yang serakah mendapat balasan setimpal. Pada akhirnya, Bawang Putih menikah dengan pangeran.\r\n', '6944dc73b3a34_1766120563.jpg', 9, 30000.00, '2025-12-19 05:02:43'),
(8, 'Timun Mas', 'Rahmah Asa', 'Nuansa Cendekia', 2016, '976-987098776', 85, 'Legenda', 'sepasang petani tua yang sangat ingin punya anak dan membuat perjanjian dengan raksasa (Buto Ijo) untuk mendapatkan bayi perempuan dari biji mentimun, dengan syarat Timun Mas harus diserahkan kembali saat usia 17 tahun.', '6944dcb8c4f9e_1766120632.jpg', 22, 45000.00, '2025-12-19 05:03:52'),
(10, 'Keong Mas', 'Tira Ikranegara', 'Media Pressindo', 2019, '976-987098789', 128, 'Legenda', 'Putri Candra Kirana yang iri hatinya oleh kakaknya, Galuh Ajeng, dikutuk menjadi seekor keong mas dan dibuang ke sungai, lalu ditemukan oleh nenek baik hati yang merawatnya, hingga akhirnya terbebas dari kutukan saat ditemukan oleh tunangannya, Pangeran Inu Kertapati, dan hidup bahagia, sementara si jahat mendapat balasan setimpal', '6944f5181897b_1766126872.jpg', 5, 46000.00, '2025-12-19 06:47:52'),
(12, 'Misteri Kerajaan Kuno', 'Yovita Siswati', 'Kepustakaan Populer Gramedia', 2025, '876-8899101112', 50, 'Dongeng Nusantara', 'dua sahabat, Mira dan Bagja, yang menemukan koin kuno dan terlibat dalam penyelidikan harta karun Kerajaan Banten Lama, yang membawa mereka ke bahaya dari pemburu harta karun, sekaligus memperkenalkan fakta-fakta sejarah menarik tentang Indonesia.', '6944f7909a9d0_1766127504.jpg', 7, 48000.00, '2025-12-19 06:58:24'),
(13, 'Pinokio', 'Carlo Collodi', 'Gramedia Pustaka Utama', 2000, '978-9988776655', 80, 'Dongeng Klasik', 'kisah tentang boneka kayu yang diciptakan oleh pembuat boneka tua bernama Geppetto, yang kemudian hidup dan bermimpi menjadi anak laki-laki sejati; ia melalui banyak petualangan nakal, belajar tentang kejujuran dan pengorbanan, terutama setelah hidungnya memanjang saat berbohong, dan akhirnya menyelamatkan Geppetto dari perut ikan paus, yang membuatnya bertobat dan diubah menjadi anak laki-laki sungguhan oleh Peri Biru.', '6944f8f7a63b0_1766127863.jpg', 3, 50000.00, '2025-12-19 07:04:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku_dongeng`
--
ALTER TABLE `buku_dongeng`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku_dongeng`
--
ALTER TABLE `buku_dongeng`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
