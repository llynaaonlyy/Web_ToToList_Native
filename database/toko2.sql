-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 22, 2025 at 01:03 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko2`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `AddNama` (IN `p_nama` VARCHAR(50))   BEGIN
    INSERT INTO `user` (nama) VALUES (p_nama);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `InNamaBarang` (IN `p_id_barang` INT(10), IN `p_nama_barang` VARCHAR(50), IN `p_harga_barang` DECIMAL(10,2), IN `p_stock` INT, IN `p_deskripsi` VARCHAR(50))   BEGIN
    INSERT INTO barang (id_barang, nama_barang, harga_barang, stock, deskripsi)
    VALUES (p_id_barang, p_nama_barang, p_harga_barang, p_stock, p_deskripsi);

    SELECT p_id_barang AS id_barang,
           p_nama_barang AS nama_barang,
           p_harga_barang AS harga_barang,
           p_stock AS stock,
           p_deskripsi AS deskripsi;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `InOutHargaByBarang2` (INOUT `var` INT(10))   BEGIN 
	SELECT COUNT(harga_barang)
    INTO var 
    FROM barang
    WHERE harga_barang=var;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `InUserAndRole1` (IN `p_username` VARCHAR(50), IN `p_role` VARCHAR(50))   BEGIN
    SELECT * FROM `user`
    WHERE username = p_username
      AND role = p_role;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `OutjumlahBarang2` (OUT `hasil` INT)   BEGIN
    SELECT COUNT(*) INTO hasil FROM barang;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `OutjumlahPelanggan2` (OUT `hasil` INT)   BEGIN
    SELECT COUNT(*) INTO hasil FROM pelanggan;
END$$

--
-- Functions
--
CREATE DEFINER=`root`@`localhost` FUNCTION `kategori_harga` (`harga_barang` DECIMAL(10,2)) RETURNS VARCHAR(20) CHARSET utf8mb4 DETERMINISTIC BEGIN
    DECLARE kategori VARCHAR(20);

    IF harga_barang < 10000 THEN
        SET kategori = 'Murah';
    ELSEIF harga_barang BETWEEN 10000 AND 50000 THEN
        SET kategori = 'Sedang';
    ELSE
        SET kategori = 'Mahal';
    END IF;

    RETURN kategori;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `harga_barang` int NOT NULL,
  `stock` int NOT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `harga_barang`, `stock`, `deskripsi`) VALUES
(1, 'nabati', 2000, 20, 'nabati keju'),
(2, 'Sari Gandum', 2000, 100, 'Dibuat dari gandum terbaik'),
(3, 'Clevo Coklat', 3000, 50, 'Susu untuk anak-anak yg kemasannya berbentuk kotak'),
(4, 'Pilus', 500, 200, 'Makanan ringan bundar-bundar'),
(5, 'Choki-Choki', 2000, 100, 'Coklat panjang'),
(6, 'JETZ', 1000, 70, 'Makanan Ringan Rasa Coklat'),
(8, 'Mari Oppa Permen', 1000, 20, 'enak rasa susu');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `gender` enum('L','P') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `gender`) VALUES
(1, 'bu dinda', 'P'),
(2, 'hasna', 'P'),
(3, 'kalila', 'P'),
(4, 'fitri', 'P');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_transaksi` int NOT NULL,
  `id_pelanggan` int NOT NULL,
  `tgl_transaksi` date NOT NULL,
  `total_transaksi` decimal(10,2) NOT NULL,
  `id_barang` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id_transaksi`, `id_pelanggan`, `tgl_transaksi`, `total_transaksi`, `id_barang`) VALUES
(1, 1, '2025-07-01', 30000.00, 4),
(2, 2, '2025-07-13', 2000.00, 2),
(3, 3, '2025-07-16', 5000.00, 1),
(4, 4, '2025-07-17', 7000.00, 3);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','karyawan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`) VALUES
(11111, 'karyawan1', 'karyawan1', 'karyawan'),
(11112, 'karyawan2', 'karyawan2', 'karyawan'),
(22221, 'admin1', 'admin1', 'admin'),
(22222, 'admin2', 'admin2', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6670;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22223;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
