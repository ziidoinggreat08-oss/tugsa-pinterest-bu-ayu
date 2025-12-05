-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2025 at 08:06 AM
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
-- Database: `gallery_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `albums`
--

CREATE TABLE `albums` (
  `id` int(11) NOT NULL,
  `nama_album` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `albums`
--

INSERT INTO `albums` (`id`, `nama_album`, `deskripsi`, `user_id`, `created_at`) VALUES
(1, 'foods', NULL, 1, '2025-11-26 05:13:11'),
(2, 'shbdhsd', NULL, 4, '2025-12-04 03:36:40'),
(3, 'wgswhts', NULL, 4, '2025-12-04 03:44:15'),
(4, 'gykjjgj', NULL, 1, '2025-12-05 07:00:16'),
(5, 'trsredt', NULL, 1, '2025-12-05 07:01:58'),
(6, 'apakek', NULL, 1, '2025-12-05 07:03:39');

-- --------------------------------------------------------

--
-- Table structure for table `fotos`
--

CREATE TABLE `fotos` (
  `id` int(11) NOT NULL,
  `judul_foto` varchar(255) NOT NULL,
  `deskripsi_foto` text DEFAULT NULL,
  `lokasi_file` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `album_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fotos`
--

INSERT INTO `fotos` (`id`, `judul_foto`, `deskripsi_foto`, `lokasi_file`, `user_id`, `album_id`, `created_at`) VALUES
(1, 'awdasdwd', NULL, '1764133858_Screenshot 2025-09-10 132304.png', 4, 0, '2025-11-26 05:10:58'),
(2, 'asdasdwda', NULL, '1764133870_Screenshot 2025-08-11 143729.png', 4, 0, '2025-11-26 05:11:10'),
(3, 'asdawdasd', NULL, '1764133974_Screenshot 2025-08-08 114539.png', 1, 0, '2025-11-26 05:12:54'),
(4, 'seblak hot lvl 5', NULL, '1764134001_Screenshot 2025-09-03 105717.png', 1, 1, '2025-11-26 05:13:21'),
(5, 'asdasdsdw', NULL, '1764134043_Screenshot 2025-09-10 132304.png', 2, 0, '2025-11-26 05:14:03'),
(6, '1', NULL, '1764819315_Screenshot 2025-08-08 114539.png', 4, NULL, '2025-12-04 03:35:15'),
(7, 'ertyui', NULL, '1764819971_logo_hijab-removebg-preview.png', 4, 2, '2025-12-04 03:46:11'),
(8, 'awdsadawd', NULL, '1764918235_Screenshot 2025-10-21 132825.png', 1, 6, '2025-12-05 07:03:55');

-- --------------------------------------------------------

--
-- Table structure for table `komentar_foto`
--

CREATE TABLE `komentar_foto` (
  `id` int(11) NOT NULL,
  `foto_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `isi_komentar` text NOT NULL,
  `tanggal_komentar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes_album`
--

CREATE TABLE `likes_album` (
  `album_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes_foto`
--

CREATE TABLE `likes_foto` (
  `foto_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes_foto`
--

INSERT INTO `likes_foto` (`foto_id`, `user_id`) VALUES
(2, 4),
(3, 4),
(4, 4),
(5, 4),
(6, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$r7IlqsewzwhfzHDij7i5neUCg9l9KbcMv7tvLvhAuMYmA0466tnAW', 'admin', '2025-11-26 05:12:12'),
(2, 'dewi', 'awdsad@gmail.com', '$2y$10$5dy1MPIoY5LcVaZR6OE7IOte4nVU8PzpwLXFrOg8UCdrZ.0z8nYVW', 'user', '2025-11-26 05:13:47'),
(3, 'nana', 'nana@gmail.com', '$2y$10$7fFVeF36RuVu8vu6F/n2wOhfFJMJ/X2mEl9nvHtgrJhKFXnZfJGSS', 'user', '2025-11-26 05:14:20'),
(4, 'arista', 'azw@gmail.com', '$2y$10$zIPAkQqYkH3Lo69ceQ/nSe0vH3QW02Zo/AB5eMX6VsSBOgCemFJua', 'user', '2025-12-03 01:09:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fotos`
--
ALTER TABLE `fotos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `komentar_foto`
--
ALTER TABLE `komentar_foto`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes_album`
--
ALTER TABLE `likes_album`
  ADD PRIMARY KEY (`album_id`,`user_id`);

--
-- Indexes for table `likes_foto`
--
ALTER TABLE `likes_foto`
  ADD PRIMARY KEY (`foto_id`,`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username_unique` (`username`),
  ADD UNIQUE KEY `email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `albums`
--
ALTER TABLE `albums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fotos`
--
ALTER TABLE `fotos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `komentar_foto`
--
ALTER TABLE `komentar_foto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
