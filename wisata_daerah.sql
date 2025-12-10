-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Nov 2025 pada 11.14
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wisata_daerah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri_wisata`
--

CREATE TABLE `galeri_wisata` (
  `id` int(11) NOT NULL,
  `tempat_id` int(11) DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri_wisata`
--

INSERT INTO `galeri_wisata` (`id`, `tempat_id`, `foto`, `dibuat_pada`) VALUES
(7, 13, '1763183927_Gemini_Generated_Image_ur1folur1folur1f.png', '2025-11-15 05:18:47'),
(8, 13, '1763183927_WhatsApp Image 2025-10-30 at 14.17.50_710c6307.jpg', '2025-11-15 05:18:47'),
(9, 13, '1763183927_WhatsApp Image 2025-10-30 at 14.17.50_8d398e3e.jpg', '2025-11-15 05:18:47'),
(10, 13, '1763183927_Gemini_Generated_Image_2dnx9r2dnx9r2dnx.png', '2025-11-15 05:18:47'),
(11, 6, '1763184147_NOBITA ROOM .png', '2025-11-15 05:22:27'),
(12, 6, '1763184147_Gopal __ Boboiboy.jpeg', '2025-11-15 05:22:27'),
(13, 6, '1763184147_WhatsApp Image 2025-11-12 at 08.22.42_bbe7ca21.jpg', '2025-11-15 05:22:27'),
(14, 6, '1763184147_Shizuka.jpeg', '2025-11-15 05:22:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_wisata`
--

CREATE TABLE `kategori_wisata` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_wisata`
--

INSERT INTO `kategori_wisata` (`id`, `nama_kategori`, `deskripsi`, `dibuat_pada`) VALUES
(4, 'pantai', 'pantai sangat indah sekali', '2025-11-13 08:16:19'),
(5, 'taman', 'taman sangat indah sekaliiii', '2025-11-13 08:17:16'),
(6, 'gunung', 'gunung tertinngi', '2025-11-13 08:22:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `peran` enum('admin','pengguna') DEFAULT 'pengguna',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `email`, `kata_sandi`, `peran`, `dibuat_pada`) VALUES
(1, 'zhafir', 'zhafirmuh06@gmail.com', '$2y$10$v3v/MME9cm62PmQh7RSWGeM40Fj74Q4cpbLsbxDsK5k9o7LhXnOCa', 'admin', '2025-11-12 02:41:27'),
(2, 'zafir', 'zhafirmuh01@gmail.com', '$2y$10$XijQ6werE4pgD.TbRscn..26MbrqXLH1zqPxyOz5TCXROyLj.GPke', 'pengguna', '2025-11-12 02:44:15'),
(3, 'aa', 'aa@gmail.com', '$2y$10$aTO1R7oVOP/U7lj7Zcd5yevTLvqayMMo2FVBuThzyZO4MwcrP39gG', 'pengguna', '2025-11-12 02:46:12'),
(4, 'bb', 'bb@gmail.com', '$2y$10$E/5edzcNZCORQGhT3VwtF.aDGUPDrDFB3HaCa0cKp1AJeYcYYumcm', 'pengguna', '2025-11-12 02:47:31'),
(5, 'cc', 'cc@gmail.com', '$2y$10$f7S77AyCe1BI7SZEI/OZCuDzK4eQ1EW.UytqRqt3qt88VvAcNyZXO', 'admin', '2025-11-12 02:48:11'),
(6, 'syarief', 'syarief@gmail.com', '$2y$10$wBp5KNfE3ULjKJufaxBkceuPRExh2dYH8uUxC3jt5MuLgGDsC3I2.', 'pengguna', '2025-11-17 10:03:32'),
(7, 'dd', 'dd@gmail.com', '$2y$10$R.Q4hPTh4qPxc6ZZkEAxdehLC/LHtrqEAtj1YTO1CL5p2MGUWlmYe', 'pengguna', '2025-11-17 10:10:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tempat_wisata`
--

CREATE TABLE `tempat_wisata` (
  `id` int(11) NOT NULL,
  `nama_tempat` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `gambar_utama` varchar(255) DEFAULT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tempat_wisata`
--

INSERT INTO `tempat_wisata` (`id`, `nama_tempat`, `deskripsi`, `lokasi`, `gambar_utama`, `kategori_id`, `dibuat_pada`, `diperbarui_pada`) VALUES
(4, 'taman', 'taman paling indah', 'pusat kota', '1763184123_Gemini_Generated_Image_ur1folur1folur1f.png', 6, '2025-11-10 07:58:59', '2025-11-15 05:22:03'),
(6, 'pantai shava beach', 'pantai elit keren', 'leato barat ', '1763184107_Gemini_Generated_Image_xwoh8lxwoh8lxwoh.png', 6, '2025-11-10 11:09:49', '2025-11-15 05:21:47'),
(9, 'pantai botutonuo', 'fkjsgFKjf', 'leato baratt', '1763184068_WhatsApp Image 2025-10-30 at 14.17.50_8d398e3e.jpg', 6, '2025-11-13 09:20:07', '2025-11-15 05:21:08'),
(10, 'sdhgahd', 'aadkhgakd', 'smHSG', '1763184028_Gemini_Generated_Image_2dnx9r2dnx9r2dnx.png', 6, '2025-11-13 10:32:14', '2025-11-15 05:20:28'),
(11, 'pante', 'afhsgfyagfksfsf', 'dimanamana', '1763183178_NOBITA ROOM .png', 4, '2025-11-15 04:46:47', '2025-11-15 05:10:08'),
(13, 'pantai indah', 'asajdfgdsgfhsadknbdas', 'leato baratt', '1763183154_doreemon .jpg', 4, '2025-11-15 05:05:54', '2025-11-15 05:10:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan`
--

CREATE TABLE `ulasan` (
  `id` int(11) NOT NULL,
  `tempat_id` int(11) DEFAULT NULL,
  `pengguna_id` int(11) DEFAULT NULL,
  `isi_ulasan` text NOT NULL,
  `nilai_rating` int(11) DEFAULT NULL CHECK (`nilai_rating` between 1 and 5),
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ulasan`
--

INSERT INTO `ulasan` (`id`, `tempat_id`, `pengguna_id`, `isi_ulasan`, `nilai_rating`, `dibuat_pada`) VALUES
(1, 9, 2, 'pantai yang sangat bagus', 5, '2025-11-30 09:31:25'),
(2, 11, 3, 'pante gaga', 4, '2025-11-17 08:32:53'),
(3, 10, 3, 'hahahahah', 4, '2025-11-17 08:59:20'),
(4, 13, 3, 'yahahahahah', 3, '2025-11-17 09:21:40'),
(5, 13, 3, 'tempatnya sangat indah', 5, '2025-11-17 10:01:54');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `galeri_wisata`
--
ALTER TABLE `galeri_wisata`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tempat_id` (`tempat_id`);

--
-- Indeks untuk tabel `kategori_wisata`
--
ALTER TABLE `kategori_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tempat_id` (`tempat_id`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `galeri_wisata`
--
ALTER TABLE `galeri_wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `kategori_wisata`
--
ALTER TABLE `kategori_wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `galeri_wisata`
--
ALTER TABLE `galeri_wisata`
  ADD CONSTRAINT `galeri_wisata_ibfk_1` FOREIGN KEY (`tempat_id`) REFERENCES `tempat_wisata` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  ADD CONSTRAINT `tempat_wisata_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_wisata` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`tempat_id`) REFERENCES `tempat_wisata` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
