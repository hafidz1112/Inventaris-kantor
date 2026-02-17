-- phpMyAdmin SQL Dump
-- version 5.2.2deb2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 28 Jan 2026 pada 12.07
-- Versi server: 8.4.7-0ubuntu0.25.10.2
-- Versi PHP: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventaris_kantor`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `stok` int DEFAULT '0',
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `nama_barang`, `kode_barang`, `stok`, `deskripsi`, `foto`, `created_at`) VALUES
(1, 'Laptop Dell Latitude 5420', 'INV-115', 4, 'Laptop kantor untuk staff IT', NULL, '2026-01-26 06:04:56'),
(3, 'Meja Kerja Kayu Jati', 'INV-118', 3, 'Meja kerja ukuran standar', NULL, '2026-01-26 06:04:56'),
(4, 'Kursi Ergonomis Hitam', 'INV-113', 7, 'Kursi kantor dengan sandaran lumbar', NULL, '2026-01-26 06:04:56'),
(5, 'Printer HP LaserJet Pro', 'INV-119', 0, 'Printer multifungsi di lantai 2', NULL, '2026-01-26 06:04:56'),
(7, 'Laptop acer 1231', 'INV-114', 9, '', NULL, '2026-01-27 06:36:37'),
(8, 'Advan', 'INV-111', 13, 'Laptop advan', 'barang_69785d347e847.jpeg', '2026-01-27 06:37:40'),
(9, 'meja', 'INV-116', 10, 'Meja.....', 'barang_6978648d4022d.png', '2026-01-27 07:09:01'),
(10, 'Meja Kantor', 'INV-117', 8, 'Meja Kantor', 'barang_6978652904fb0.jpeg', '2026-01-27 07:11:37'),
(11, 'Kipas Angin', 'INV-112', 7, 'Kipas angin seribu putaran', 'barang_6978689f8fd25.jpeg', '2026-01-27 07:26:23'),
(12, 'Laptop Asus Vivobook', 'INV-120', 3, 'laptop asus', 'barang_697869cd5adc3.jpeg', '2026-01-27 07:31:25'),
(13, 'laptop', 'jakd01w', 21, 'jajasja', NULL, '2026-01-27 08:47:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `barang_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_pinjam` datetime DEFAULT CURRENT_TIMESTAMP,
  `tanggal_kembali` datetime DEFAULT NULL,
  `status` enum('pinjam','kembali') DEFAULT 'pinjam',
  `tanggal_jatuh_tempo` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `barang_id`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `tanggal_jatuh_tempo`) VALUES
(1, 1, 11, 2, '2026-01-28 00:31:53', '2026-01-28 00:40:23', 'kembali', '2026-01-30 17:31:53'),
(2, 1, 8, 1, '2026-01-28 00:41:26', '2026-01-28 00:41:36', 'kembali', '2026-01-30 17:41:26'),
(3, 16, 8, 1, '2026-01-28 00:52:45', '2026-01-28 09:47:05', 'kembali', '2026-01-30 17:52:45'),
(4, 1, 11, 2, '2026-01-28 10:05:37', NULL, 'pinjam', '2026-01-31 03:05:37'),
(5, 1, 10, 1, '2026-01-28 10:05:37', NULL, 'pinjam', '2026-01-31 03:05:37'),
(6, 5, 8, 2, '2026-01-28 10:20:13', NULL, 'pinjam', '2026-01-31 03:20:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_detail`
--

CREATE TABLE `transaksi_detail` (
  `id` int NOT NULL,
  `master_id` int NOT NULL,
  `user_id` int NOT NULL,
  `barang_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_pinjam` datetime NOT NULL,
  `tanggal_jatuh_tempo` datetime DEFAULT NULL,
  `tanggal_kembali` datetime DEFAULT NULL,
  `status` enum('pinjam','kembali') DEFAULT 'pinjam',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transaksi_detail`
--

INSERT INTO `transaksi_detail` (`id`, `master_id`, `user_id`, `barang_id`, `jumlah`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `tanggal_kembali`, `status`, `created_at`) VALUES
(3, 0, 1, 4, 2, '2026-01-24 13:04:56', NULL, '2026-01-26 16:42:08', 'kembali', '2026-01-26 06:04:56'),
(7, 0, 5, 5, 1, '2026-01-27 13:54:27', NULL, NULL, 'pinjam', '2026-01-27 06:54:27'),
(8, 0, 1, 4, 2, '2026-01-27 14:01:51', NULL, NULL, 'pinjam', '2026-01-27 07:01:51'),
(9, 0, 1, 8, 1, '2026-01-27 14:03:37', NULL, NULL, 'pinjam', '2026-01-27 07:03:37'),
(10, 0, 1, 12, 3, '2026-01-27 14:32:16', NULL, NULL, 'pinjam', '2026-01-27 07:32:16'),
(11, 0, 9, 11, 10, '2026-01-27 15:07:29', NULL, NULL, 'pinjam', '2026-01-27 08:07:29'),
(13, 0, 1, 11, 3, '2026-01-27 21:48:26', '2026-01-30 14:48:26', '2026-01-27 21:49:01', 'kembali', '2026-01-27 14:48:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_master`
--

CREATE TABLE `transaksi_master` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `tanggal_pinjam` datetime DEFAULT CURRENT_TIMESTAMP,
  `tanggal_jatuh_tempo` datetime DEFAULT NULL,
  `status` enum('pinjam','kembali') DEFAULT 'pinjam',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transaksi_master`
--

INSERT INTO `transaksi_master` (`id`, `user_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`, `created_at`) VALUES
(1, 1, '2026-01-27 22:02:33', '2026-01-30 15:02:33', 'kembali', '2026-01-27 15:02:33'),
(2, 1, '2026-01-27 22:03:06', '2026-01-30 15:03:06', 'kembali', '2026-01-27 15:03:06'),
(3, 1, '2026-01-27 22:05:11', '2026-01-30 15:05:11', 'kembali', '2026-01-27 15:05:11'),
(4, 1, '2026-01-27 22:13:49', '2026-01-30 15:13:49', 'kembali', '2026-01-27 15:13:49'),
(5, 1, '2026-01-27 23:04:57', '2026-01-30 16:04:57', 'kembali', '2026-01-27 16:04:57'),
(6, 1, '2026-01-27 23:05:59', '2026-01-30 16:05:59', 'kembali', '2026-01-27 16:05:59'),
(7, 1, '2026-01-27 23:06:07', '2026-01-30 16:06:07', 'kembali', '2026-01-27 16:06:07'),
(8, 1, '2026-01-27 23:15:26', '2026-01-30 16:15:26', 'kembali', '2026-01-27 16:15:26'),
(9, 1, '2026-01-27 23:19:41', '2026-01-30 16:19:41', 'kembali', '2026-01-27 16:19:41'),
(12, 5, '2026-01-27 23:46:38', '2026-01-30 16:46:38', 'kembali', '2026-01-27 16:46:38'),
(13, 14, '2026-01-27 23:51:30', '2026-01-30 16:51:30', 'kembali', '2026-01-27 16:51:30'),
(14, 15, '2026-01-28 00:07:15', '2026-01-30 17:07:15', 'kembali', '2026-01-27 17:07:15'),
(15, 1, '2026-01-28 00:09:14', '2026-01-30 17:09:14', 'kembali', '2026-01-27 17:09:14'),
(16, 1, '2026-01-28 00:16:02', '2026-01-30 17:16:02', 'kembali', '2026-01-27 17:16:02'),
(17, 1, '2026-01-28 00:25:47', '2026-01-30 17:25:47', 'kembali', '2026-01-27 17:25:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role` enum('admin','user') DEFAULT 'user',
  `is_verified` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `role`, `is_verified`) VALUES
(1, 'admin', 'admin@kantor.com', '$2a$12$dMtYXLPnRyhsyaGm7fO8KOn4HJPga02tcMB37Y6EvZHLPoEt474j2', '2026-01-26 06:04:56', 'admin', 1),
(5, 'Hafidz', 'user@gmail.com', '$2y$12$pfdNLOsOjmWM1tJkP0LM9uAnfqJGIJ00tClycc49pF2xBXP4St2oa', '2026-01-27 06:49:26', 'user', 1),
(6, 'Ica', 'ica@gmail.com', '$2y$12$PNFoaDTum7Va5abIm/jw/ety3dyXOfcaJoas5QUBQLASdA.VAH2OC', '2026-01-27 07:00:45', 'user', 1),
(7, 'baji', 'bajif@kantor.com', '$2y$12$TTmLIs0Iq.5MXF1LSw8zge9KghL8lTRN0d34yQ.zKXO4YjmWff27u', '2026-01-27 07:22:58', 'admin', 1),
(9, 'faidzah', 'faidzah@kantor.com', '$2y$12$HFeCX8.4KcU7PiQOc1YH2OkCa2bOiJCvdDzk5fD0upilX2JYrfQ9i', '2026-01-27 08:04:31', 'user', 1),
(14, 'new', 'new@gmail.com', '$2y$12$B6evbM7nDLBKN/03Xc7/XO3fb9nmvjI1dVjbRyogN.N3rzylX9rvq', '2026-01-27 16:49:30', 'user', 1),
(15, 'bagus', 'bagus@gmail.com', '$2y$12$YBKdcdsdm1HI5iWNPrN.IuBIJt7sOq7D5xQ0CX3l7fhq4qAluq8SC', '2026-01-27 17:05:09', 'user', 1),
(16, 'Jamal', 'jamal@gmail.com', '$2y$12$2NYUUkeGFMT4TTjZaZvOAeWEayugEIoTYoV/aUX1uPFbsgxSciGYu', '2026-01-27 17:51:10', 'user', 1),
(17, 'asep', 'asep@gmail.com', '$2y$12$2GvKpmO4efp3hps8teKw6OOY36lqP5/GP9jY8YW8vi3dQOMun79vS', '2026-01-28 04:35:13', 'user', 0);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indeks untuk tabel `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indeks untuk tabel `transaksi_master`
--
ALTER TABLE `transaksi_master`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `transaksi_master`
--
ALTER TABLE `transaksi_master`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD CONSTRAINT `transaksi_detail_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_detail_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi_master`
--
ALTER TABLE `transaksi_master`
  ADD CONSTRAINT `transaksi_master_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
