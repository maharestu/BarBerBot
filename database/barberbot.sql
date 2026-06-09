-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Bulan Mei 2026 pada 03.44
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
-- Database: `barberbot`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cabang`
--

CREATE TABLE `cabang` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `lokasi` text NOT NULL,
  `operasional` varchar(20) NOT NULL,
  `img` varchar(100) NOT NULL DEFAULT 'cabang-1.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cabang`
--

INSERT INTO `cabang` (`id`, `nama`, `lokasi`, `operasional`, `img`) VALUES
(1, 'BarberBot', 'Jl. Ir Haji Juanda No.123, Cikampek Timur, kec. Cikampek, Karawang, Jawa Barat 41373', '09.00 - 18.00', 'cabang-1.jpg'),
(2, 'BarberBot AsgarDian', 'Jl. Jend. Sudirman No.10, Jomin Barat, Kec. Kota Baru, Karawang, Jawa Barat 41374', '08.00 - 20.00', 'cabang-2.jpg'),
(3, 'BarberBot EX', 'Jl. Galuh Mas Raya kav. V, Sukaharja, Telukjambe Timur, Karawang, Jawa Barat 41361', '07.00 - 20.00', 'cabang-1.jpg'),
(4, 'Mega BarberBot', 'Jl. HS.Ronggo Waluyo No.90, Sirnabaya, Telukjambe Timur, Karawang, Jawa Barat 41361', '10.00 - 21.00', 'cabang-3.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket`
--

CREATE TABLE `paket` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `paket`
--

INSERT INTO `paket` (`id`, `kode`, `nama`, `harga`) VALUES
(1, 'basic', 'Ganteng Basic', 29000),
(2, 'stage2', 'Ganteng Stage 2', 45000),
(3, 'finalform', 'Ganteng Final Form', 55000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `cabang_id` int(10) UNSIGNED NOT NULL,
  `paket_id` int(10) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `nomor_antrian` varchar(10) NOT NULL,
  `status` enum('menunggu','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reservasi`
--

INSERT INTO `reservasi` (`id`, `user_id`, `cabang_id`, `paket_id`, `tanggal`, `nomor_antrian`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 3, '2026-05-09', 'A-001', 'menunggu', '2026-04-29 06:43:16', '2026-04-29 06:43:16'),
(4, 2, 1, 2, '2026-05-05', 'A-001', 'dibatalkan', '2026-04-29 07:04:31', '2026-04-29 07:05:00'),
(5, 2, 4, 1, '2026-05-05', 'A-002', 'menunggu', '2026-04-29 07:05:17', '2026-04-29 07:05:17'),
(6, 2, 3, 3, '2026-06-05', 'A-001', 'menunggu', '2026-04-29 07:05:40', '2026-04-29 07:05:40'),
(9, 4, 2, 3, '2026-05-01', 'A-001', 'menunggu', '2026-04-29 23:35:22', '2026-04-29 23:35:22'),
(10, 4, 4, 3, '2026-04-30', 'A-001', 'menunggu', '2026-04-29 23:35:37', '2026-04-29 23:35:37'),
(11, 4, 1, 3, '2026-05-01', 'A-002', 'menunggu', '2026-04-29 23:35:57', '2026-04-29 23:35:57'),
(12, 2, 1, 1, '2026-05-08', 'A-001', 'menunggu', '2026-04-30 01:35:53', '2026-04-30 01:35:53'),
(13, 2, 1, 1, '2026-05-05', 'A-003', 'menunggu', '2026-04-30 01:37:46', '2026-04-30 01:37:46');

--
-- Trigger `reservasi`
--
DELIMITER $$
CREATE TRIGGER `trg_nomor_antrian` BEFORE INSERT ON `reservasi` FOR EACH ROW BEGIN
    DECLARE urutan INT;

    -- Hitung berapa reservasi yang sudah ada di tanggal yang sama
    SELECT COUNT(*) + 1
    INTO   urutan
    FROM   reservasi
    WHERE  tanggal = NEW.tanggal;

    -- Format: A-001 (3 digit), otomatis melebar jika > 999
    SET NEW.nomor_antrian = CONCAT('A-', LPAD(urutan, 3, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `nohp` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `nohp`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin1@gmail.com', '081234567890', '$2y$10$kaBYnv5z7Ze00Z/PgeAfqeqWZFxuEhczjL02lq8AFxQ9NltwXofli', '2026-04-29 06:33:54', '2026-04-29 06:40:55'),
(2, 'Endmin', 'endmin@gmail.com', '088987787667', '$2y$10$uG.Io4.QPAVbDw/.n/UIw.KtjBvWF271zX7JVqVEQkTVP9p/7bdw2', '2026-04-29 06:53:35', '2026-04-29 06:53:35'),
(4, 'Buat Dihapus', 'buatdihapus@gmail.com', '081234567890', '$2y$10$X4g24wuT1.I0UUBO4FDz0exiKHbDEHnPQK9cyMvuWWO9sZzq85lve', '2026-04-29 23:34:49', '2026-04-29 23:34:49'),
(6, 'demo', 'demo@gmail.com', '081234567890', '$2y$10$OoUXh7PmDjAlBgFBqn4BvemR.Gty9Vi2aBZf0cng5MOlfEnwWSTEm', '2026-05-07 03:55:09', '2026-05-07 03:55:09');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tanggal` (`tanggal`,`nomor_antrian`),
  ADD KEY `fk_reservasi_user` (`user_id`),
  ADD KEY `fk_reservasi_cabang` (`cabang_id`),
  ADD KEY `fk_reservasi_paket` (`paket_id`);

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
-- AUTO_INCREMENT untuk tabel `cabang`
--
ALTER TABLE `cabang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `paket`
--
ALTER TABLE `paket`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_cabang` FOREIGN KEY (`cabang_id`) REFERENCES `cabang` (`id`),
  ADD CONSTRAINT `fk_reservasi_paket` FOREIGN KEY (`paket_id`) REFERENCES `paket` (`id`),
  ADD CONSTRAINT `fk_reservasi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
