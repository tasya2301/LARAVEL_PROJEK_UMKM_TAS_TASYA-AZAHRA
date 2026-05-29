-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 29, 2026 at 04:59 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_umkm_tas`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `produk_id` bigint UNSIGNED NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `produk_id`, `qty`, `created_at`, `updated_at`) VALUES
(29, 7, 27, 3, '2026-05-28 19:20:20', '2026-05-28 19:20:35');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(7, 'backpack', '2026-05-17 18:19:38', '2026-05-17 18:19:38'),
(8, 'Sling bag', '2026-05-17 18:20:36', '2026-05-17 18:20:36');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(8, '0001_01_01_000000_create_users_table', 1),
(9, '0001_01_01_000001_create_cache_table', 1),
(10, '0001_01_01_000002_create_jobs_table', 1),
(11, '2026_05_04_233830_create_tb_produk_table', 1),
(12, '2026_05_04_233949_create_tb_transaksi_table', 1),
(13, '2026_05_04_234015_create_tb_detail_table', 1),
(15, '2026_05_05_073558_add_role_to_users_table', 2),
(16, '2026_05_07_011432_add_deskripsi_to_produks_table', 2),
(17, '2026_05_12_001933_create_carts_table', 3),
(18, '2026_05_12_073453_create_transaksi_table', 4),
(19, '2026_05_13_035403_create_kategoris_table', 5),
(20, '2026_05_13_035554_add_kategori_id_to_tb_produk', 6),
(21, '2026_05_28_030554_add_tanggal_to_transaksi_table', 7),
(22, '2026_05_29_023738_add_foto_to_users_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('aztasya161@gmail.com', '$2y$12$olREDWLRCYLBGUo7YwkPZe28RTXI.gcOahI8LbenPN.cWiwdYJ6TW', '2026-05-28 20:09:31');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_tas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('g8qRH24QXP8ja0E67vXRUCsozPtet9OSPKphL4rH', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'eyJfdG9rZW4iOiJ1WmNyWGxXS0RVeDRuQXh5NHZIOVJnbUx1dWxXeE9FZDlQaVQzdmU0IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3Byb2ZpbGUiLCJyb3V0ZSI6InByb2ZpbGUuZWRpdCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NH0=', 1780025729);

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail`
--

CREATE TABLE `tb_detail` (
  `id_transaksi` bigint UNSIGNED NOT NULL,
  `id_produk` bigint UNSIGNED NOT NULL,
  `jumlah` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_detail`
--

INSERT INTO `tb_detail` (`id_transaksi`, `id_produk`, `jumlah`, `created_at`, `updated_at`) VALUES
(24, 27, 1, '2026-05-27 20:44:19', '2026-05-27 20:44:19'),
(26, 27, 3, '2026-05-28 17:51:46', '2026-05-28 17:51:46'),
(26, 28, 5, '2026-05-28 17:51:47', '2026-05-28 17:51:47'),
(27, 28, 1, '2026-05-28 17:56:19', '2026-05-28 17:56:19'),
(28, 28, 1, '2026-05-28 18:20:03', '2026-05-28 18:20:03'),
(29, 27, 1, '2026-05-28 18:22:58', '2026-05-28 18:22:58');

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE `tb_produk` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL,
  `poto` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `kategori` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_produk`
--

INSERT INTO `tb_produk` (`id`, `nama`, `harga`, `stok`, `poto`, `deskripsi`, `created_at`, `updated_at`, `kategori`) VALUES
(27, 'En-ji wonra - cream', 650000, 195, 'produk/ft3vYkpFhaE2BRYewL9EvNz9gMKXlflnTGkb3jxH.jpg', 'barang antik nih berkelas', '2026-05-17 19:36:05', '2026-05-28 18:22:58', 7),
(28, 'Women\'s Sling Bag _ Crossbody Bag - Pink', 530000, 333, 'produk/XW71r7WowLMyJU38egS8nXQpr29LhgXo9EU8yUcR.jpg', 'Sering ribet bawa barang pas mau pergi santai? Sling bag ini adalah solusi tepat. Didesain dengan kompartemen yang pas untuk dompet, HP, dan kunci, bikin pergerakanmu makin bebas tanpa beban. Bahannya yang ringan dan awet siap menemani segala aktivitas kasualmu!', '2026-05-17 19:38:28', '2026-05-28 18:20:03', 8),
(29, 'Mini Backpack for Women Small Backpacks', 452000, 100, 'produk/g2duajmXvIicyizlraMqLbiklST09VtIdhiaxRqm.jpg', 'Lagi cari ransel yang muat semua buku, binder, plus botol minum tapi gak bikin pundak pegal? Backpack ini jawabannya! Didesain ergonomis dengan busa pundak yang empuk, bikin perjalanan ke kampus atau sekolah jadi super nyaman seharian.', '2026-05-17 19:40:13', '2026-05-19 18:19:41', 7);

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_transaksi` bigint UNSIGNED NOT NULL,
  `id_pelanggan` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `total_harga` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tanggal` date DEFAULT NULL,
  `total_biaya` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `metode_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kurir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `tanggal`, `total_biaya`, `status`, `metode_bayar`, `kurir`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 1086000, 'pending', NULL, NULL, '2026-05-12 18:20:06', '2026-05-12 18:20:06'),
(2, 4, NULL, 874000, 'pending', NULL, NULL, '2026-05-12 18:22:01', '2026-05-12 18:22:01'),
(3, 6, NULL, 1298000, 'pending', NULL, NULL, '2026-05-13 04:54:12', '2026-05-13 04:54:12'),
(4, 7, NULL, 1950000, 'pending', NULL, NULL, '2026-05-18 21:31:36', '2026-05-18 21:31:36'),
(5, 7, NULL, 650000, 'pending', NULL, NULL, '2026-05-18 21:32:26', '2026-05-18 21:32:26'),
(6, 7, NULL, 650000, 'pending', NULL, NULL, '2026-05-18 21:37:12', '2026-05-18 21:37:12'),
(7, 7, NULL, 650000, 'pending', NULL, NULL, '2026-05-18 21:40:14', '2026-05-18 21:40:14'),
(8, 7, NULL, 650000, 'pending', NULL, NULL, '2026-05-18 21:40:58', '2026-05-18 21:40:58'),
(9, 7, NULL, 1180000, 'pending', 'Transfer Bank', 'J&T Express', '2026-05-19 18:44:11', '2026-05-19 18:44:11'),
(10, 7, NULL, 530000, 'pending', 'COD', 'J&T Express', '2026-05-19 18:44:33', '2026-05-19 18:44:33'),
(11, 7, NULL, 530000, 'pending', 'Transfer Bank', 'J&T Express', '2026-05-19 19:35:24', '2026-05-19 19:35:24'),
(12, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:13:00', '2026-05-27 20:13:00'),
(13, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:13:07', '2026-05-27 20:13:07'),
(14, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:13:37', '2026-05-27 20:13:37'),
(15, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:14:25', '2026-05-27 20:14:25'),
(16, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:14:42', '2026-05-27 20:14:42'),
(17, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:14:46', '2026-05-27 20:14:46'),
(18, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:15:09', '2026-05-27 20:15:09'),
(19, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:19:15', '2026-05-27 20:19:15'),
(20, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:23:47', '2026-05-27 20:23:47'),
(21, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:26:19', '2026-05-27 20:26:19'),
(22, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:30:09', '2026-05-27 20:30:09'),
(23, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:39:51', '2026-05-27 20:39:51'),
(24, 7, '2026-05-28', 650000, 'sukses', 'Transfer Bank', 'J&T Express', '2026-05-27 20:44:19', '2026-05-27 20:44:19'),
(25, 7, '2026-05-29', 4600000, 'sukses', 'COD', 'JNE Reguler', '2026-05-28 17:49:32', '2026-05-28 17:49:32'),
(26, 7, '2026-05-29', 4600000, 'sukses', 'COD', 'JNE Reguler', '2026-05-28 17:51:46', '2026-05-28 17:51:46'),
(27, 7, '2026-05-29', 530000, 'sukses', 'COD', 'JNE Reguler', '2026-05-28 17:56:19', '2026-05-28 17:56:19'),
(28, 7, '2026-05-29', 530000, 'sukses', 'COD', 'Sicepat', '2026-05-28 18:20:03', '2026-05-28 18:20:03'),
(29, 7, '2026-05-29', 650000, 'sukses', 'COD', 'JNE Reguler', '2026-05-28 18:22:58', '2026-05-28 18:22:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','pelanggan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pelanggan',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `foto`, `username`, `email_verified_at`, `password`, `hp`, `alamat`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'pelanggan', 'pelanggan@gmail.com', 'profile_photos/lkbY1Dhmq2hOceuyv1gV3fSBtP52Xfmswos5LctT.jpg', 'pelanggan', NULL, '$2y$12$nWfwMw6lM0UBgV64N6zSx.KYmkEav.8fMgfb8GeUcqGiPcUnrnwl2', '0897574346', 'jl.cipto mangunusumo', 'pelanggan', 'm8HCSabEQakXOdact1RZQh8t61BBEL67lSuvEeuZ3BmRVkAqJNiXOKW0XBiL', '2026-05-04 23:48:08', '2026-05-28 20:34:35'),
(5, 'admin', 'admin@gmail.com', NULL, 'admin', NULL, '$2y$12$n8lDCJwMEkMHERQohTs7ieWBudYN6Ozu05mx6CYMtfkAaJeEF3khm', '08803735352', 'jl cipto mangunkusumo', 'admin', NULL, '2026-05-09 02:11:09', '2026-05-09 02:11:09'),
(6, 'tasyaazahra', 'aztasya161@gmail.com', NULL, 'tasya', NULL, '$2y$12$nv0wSQ5azZDMx36bgU2N9.7olAfUny/LtqpoCrQedNalCJTG0YPo6', '083865208096', 'jl  cipto mangunkusumo', 'pelanggan', NULL, '2026-05-13 04:50:49', '2026-05-17 17:37:30'),
(7, 'tasya', 'tasyaaa@gmail.com', 'profile-photos/4kthmS8GUEH3Vu3TL2sy4wpR8vspXmwLw8FWsG68.jpg', 'tasyacantik', NULL, '$2y$12$bpiaf41pMD9Ee3fB1T4sdem2DOAd08Ku5TXATIBrDr5.Zux4UXrJ.', '087755348253', 'jl perjuangan', 'pelanggan', NULL, '2026-05-17 17:41:42', '2026-05-28 19:57:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tb_detail`
--
ALTER TABLE `tb_detail`
  ADD KEY `tb_detail_id_transaksi_foreign` (`id_transaksi`),
  ADD KEY `tb_detail_id_produk_foreign` (`id_produk`);

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tb_produk_kategori_id_foreign` (`kategori`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `tb_transaksi_id_pelanggan_foreign` (`id_pelanggan`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_transaksi` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_detail`
--
ALTER TABLE `tb_detail`
  ADD CONSTRAINT `tb_detail_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `tb_produk` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD CONSTRAINT `tb_produk_kategori_id_foreign` FOREIGN KEY (`kategori`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `tb_transaksi_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
