-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 08:10 AM
-- Server version: 5.7.39
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `disit`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_22_125200_create_personal_access_tokens_table', 2),
(5, '2026_10_22_173251_create_orders_table', 2),
(6, '2026_11_04_030935_create_reviews_table', 2),
(7, '2026_11_04_032730_add_role_to_users_table', 2),
(8, '2026_12_17_075059_add_tracking_to_orders_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pembeli` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_bayar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bukti_transfer` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_pesanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU_VALIDASI',
  `nomor_resi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_terkini` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pesanan diterima & sedang dikemas di Gudang DISIT Malang',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `nama_pembeli`, `produk`, `total_bayar`, `bukti_transfer`, `status_pesanan`, `nomor_resi`, `lokasi_terkini`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Oversized T-Shirt Black (L / Hitam x1), [Promo Akhir Tahun Desember - Diskon 15%]', '126650', 'default.jpg', 'DITERIMA', 'jnt', 'Pesanan diterima & sedang dikemas di Gudang DISIT Malang', '2026-12-17 00:48:21', '2026-12-17 01:07:21');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `komentar` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_produk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0mnha0FRzvUJ8YZbymNAnVuxg8Sos4pDiER4c4ba', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoielIwRFpMUG1IR0JrdmtvS0d1bE5Cb0VIQU5ud2xQbGp1SW8ySkNBeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('0Y2ESGoT6zR8ny7U4NgSZ6FC307MGJpuAYdtPyvA', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRm9TY3d0b204NTFFTTRqa0JJUmlnY203dFlRMU43NGZmM2pERWZHMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('1sDSe2SUJyrvnRiS6h5Dby7aGWhVShaXc0867JU9', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRnpNMWxmNDN2cUpDNWlUamtsVVhoV3Q0RGNPREM3czh1NnZMTGFyNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('1YVpsqp93gpkbUGR6SJ7r3IkN1O7uZz14lb5eUpl', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTjZjOVc0RGx6SWRKeEpOaXpUUEVjeDU2c2VNR0lVc0RaUXFzNU5MYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('3CI9fEsLtrwMkdVy4kXTMRjr4Nfjq8alzpbxVmD8', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOEloakk0TG95TzZxa3Z3NUVCcHN6RFpkVGdLWk5ZTFNGQXhWMTlxbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('3lBydiUSffh29ulSeArvfdq98WQY6aWBTzZc6oEv', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicmNCMElseHZVUEJRR1JjVWVzMlZQeWx6VlpLNG1qUzU2c081M3ZoZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('3MXmLImMDRiWswpD9QS7UC0iWjhIyOUFJTKDwxfY', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXMzZ1B1eExUdTBZRTF6TnozV3JmOWlrUDRXZUllcEFScFJpWURuUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('3zDa1Vm5XYuVaK1WODfS47H29xCIJtvKdmUppR2L', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTnpSOWZnTzRGbUJ4RjFiQ2FHMmNWUmJ1VVF0SE5RREkyMDJXd2FZWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('4AX7LOtKJISA8zAnlhylVt8ZV0neNhenMrf3J3M4', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzg5TUdOTnFBbzRPNVFOSjNZSU5TTDdpZW5TdDltbjBCNlVUU0c0VSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('4ehQVNocvB3GsAUvzImUD600WQZusUUUDRVVUSSv', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWENiMG5EY21sc2p0WkVrQWxIbmlKS09aakFRTkp2aWgxMGJjc2FFYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('4gGZnhlGHWTGFnmfE5SxGyfzwT0oiuh63oqCp036', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNkl4M0lZMkp4OG1KWFRoSzJMbTJsWnYzVkpOemoyWXliZjBIaVhsVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('5E635Lb0D3LdRKkU5WqtL2YpAdSCM67wTPPciJlu', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1hJZDJnZGt5Z2lPazh6cEM3ZnZTendkTXVYNGlsWXhQM2U3YzBZSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('5fc39ugCU1R8biNmQutWJzElvgO3IOwMBGzvKS8Q', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2gwdndWMUd3cDNRN0NCTnFGeTN4V0RCM1E5Z0JzVHRFUjRmTFFVUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('5Go9Q1swyJIcSP1muDnJfbw4BVmijpCw3ejmRQC1', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNklHcWtRaVRkT1JHRTl5SUhCQVRYTm1kRkN5Sm9hUk9vU1JGU01DMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('5iVN9xEyg4ctNFwPWEb2G8oUulsnM4ysR1u4O420', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQUVoaUFrVUZkMXRVSFNhYzlBU1VXRHVZMndjUURsQzlyZk1aYm5mbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('5mFQTypi90MR72KAL4KjG78MTst2um4uZ54SK4Dz', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWUtHM0hCWlJnczlBOWhGZmNidXNXU2R4QXRkTmRGN2pjbFk1RDNtUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('6oInBOTNlnIFoZ0BxrLTtyDZK5UNSSAYh9z2651q', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaEd5bkhNYWd2NXNoY2w1VFhuMTZHVUY4SmdJQ2pTeE9hZW1vZnRPeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('8neJrWV3BFetZjg7MhLySqkokq6XLSDJKq09zILQ', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjd0OXd6SkNkNU93SE5MMmJkeWRpMGtGYU1LM205SlNucUU3Z3FCeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('8W94kFAv8rFrtB11263DEeqeAnGGW0BZ0ljblgUD', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYjFFZkpYSVJNTUVoS3hmSzNIcjF6b0NIRmVoQzBLVzZwRUVvVmZJZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('9zZYgSc5wil1S6tyXA6ZJHrUBHkJQVvRkLPPsJMn', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid3E1VWh2RFRvVzlhNlpPcmhkZ0M0NG11VFBiaG9YeFlrVlhMcHZENSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('ACvI72HNaVw9m1QHu0mbDw4tJwLo8nXZx6xxdvsS', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXRYVWVOSmdMOE1tYWxWc1kxbFB6YjdkbzNmcTZkenFkRkY3NDRCRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('ae0GpFJOOXEVfjjjqD0933mxedF9E1dWxIDjhK97', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFVTRUdhbVNMakNRc3NVTlY5U04wdHViOUx6ZFJMbXR1RVJYQkVOWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('aeozNsJ4ZMY5CBQA968UNGGp94vPbb8KdCHSW4qO', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFEwZDNEQVo2THd1cjJ2NTlVaGZERVY1NDZsU21ZR0ZVNEtBd2FtNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('aIAGj4gS7AbXbyYhD7jz1n00MQfkZoMo3yZJOUXl', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY3ZMbW1mN3RCMVhjaFpnaFdDUFNzbmpQZUg3S0w3V2Z2UVNKRENtdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('aMLikqMmZr8Jsu96xvDVB2kaLs8X4YAZWdx45XeG', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicmg4ZkVNWkVxeVJEWGlyaVc1V0FyeGhSTDNmeVNoSldETDRMbmJ4MiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('bCoYv4XHOKVBq4D4RzRfgNsOmZc4weTifBZgJjFu', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib244aUVMMUVBeEozQjVYWTMyT3cyVEtCSlk2WlY2VUZSeldMalRCdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('BoLBWlh13Da53FdVynGzBOghBuVesBy8Qu7rDLxj', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidmZWdFdmMGpaeXdGeE44RzN4MXdPa2U3MTFxd1hLeFRLV2hheVhkeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491327),
('bv2JYZDdvVrxkx5raJxWacAGC0ivx25WmIdJrE6t', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaURWU3lOSnhWODJjTHRMOU10WnJJaExVRk9aNHNqSFNqSE9GWmJNbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('bX4s4LL0LL9mPGh7IIxAsgKypLpe55YgRGN4mdSS', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQXdmRTIyRTNNNnMxTjJXa3JmU0VYT3lhbGhHRkFMTFNSbXB3cWk5UCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('Cud6ZH2Jv5fVltovA05GZBGadF0bj0Nq0fuo4s82', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieDA2bFlwYWlZY2VHTkkxb2s3MnNoOHR2NmJqVGRodWJPeTRTUVFJWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('CWb7cmlfo1zQGJMKJtrqSK4YSl59ZbiK5fJqkYml', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQVNaRHhvSHYzN3lGeUl2Y2VCbVN0anNDQ1h2aHNJa0lWRUJ1V1lMMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('d0XpQfBtXBRhmCJ8dx31Iy1CtX2YiiNVCtNewPqr', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM0Y0VGVLdXFUUkZ4ajhVNHljNFJPVkRaSDEycktVWGNYVEl1Y0QzbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('DDEzSO4i3uhCISGh6N38kFgZqh1eMeV5wOOEhdCi', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRkR6UEhxamRYWVI2R0FBU3BpTkdNa2ZjdnVGdjcwUVFlSHdZV3BvMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('diYFKLXv6K7bBQqVuwzKVJPGjNJs4Xh0hJIJR7ZI', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYlFzN3d5Ylo4bnJqc0tiOHYxUDVDS09HSFdlbVAzTTdYR3FkS3d3YyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('ekKdo5mfZT6xGndTW5pU9SDuqwD01wRyYgj9ZX8I', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY1ZNSE9BWXZ1OXFJT1k4eHgzVHZtTGxkTzZYc3d1akwwTFlvakNTTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('EnfZVG2OL6ewNqYO3hkNEYKqep2uLyA6AgvPZYU1', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic2h5dml2a2dkalRYUUlyRmY5dFlOQXNoc2h3U2VCMHg5N2VUMFJUbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('eNQptltTG00BcSFlqj0wiBpjs168IAls0b9Ey4n5', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibVNIQ1NDWGhLdGdRNW0wQUk2UVhkZkp4ejFHMVFnQWw3UnR2UzhLSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('esZqtk5Y49Xk3qkP1p4Ksn6cL1Nrqn2dI7SUgIX6', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZEFTV0tNdHZWVE5pSEl6bWFoWVhUWXVabnhUcmt2ZGgzTnlDckRZTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('EuEGpQVUtUSODqAQ45kUsZhGeliZD2YfdzYwYkD6', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNXJVQUpyRmJ1TDRaaU55eDRyOHVoazlkR2NkeXBJaUlSSUlzTmhrdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('eyDg1ToDX5govYkFFhFlHA5LUCE1JRUMRK8oZDAv', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjR6WERydnpYYUd5c05za01JQVFPclVvdU54TU9zem5PcUFZOEkxYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('ezGTc4PLfVw39ZeT8kPSLrjsECkzYCtbmkAq5xkS', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1V5NUNkdzJXaXFyZ0JpeWRNcmc5SDdoNHhaQlJpQmFIdGxBOG1LUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('FeB2SmWdHzQkAEyIF89F9vVyJthEaiG2yJyB9zV1', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaFBhblR2SDhublU2WXgwUDM4aUV5TjkzdlVhN2lEZ0lsbWVNbzFwcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('FR8nXeBcqdtSCF0BGFVgPcrlJmM48ZKpPXN3llip', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOVN3a3g0VnQ3UEE0bElLVEExODRaQm1VR0Faa0psc2NHY0pUTDZTYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('GJOferQJTPrU5NevuiI7fPe7LCmTvYSoPI2tL1Xu', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQXFRWjlrOGMwcFNOMDJRU0dESHllRndjWkh6NVVpQnZDWDFQRldzaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('GrTjPfrCrjjohjJqXGun9g9EmysKxigijW9FUWlJ', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSllqWTJxTFUzblNiRUVVZzdrcXJZaXVzU0ZXWWtsZ3FaZWxPR0N4MSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('gVboYJeZ4O9gWVInDRr9zZ6DDM9uAc0f3JqNx8HM', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicUs0UTJGM0lDUjluRFBQWVlNNGFqVUdBOFVpekpIUktuVDBFTjJZQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('H7FzkIZsoPSHbTiBd8mdndUXpKGjmEwG24rB4BXT', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZEs0blVtOTMyMGZTalhUNmFSbVNRN0RqTFRscVJadXNHYkw4Mlh1TCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('HNRx8FUlGtZ2tF2stcKi3Ff64kPWn2KJgIgOSWFh', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidWsyTVo0YnkzWTc5U3IzZ3h6Und4TnBXZEJaNk9lNVhxbTBjdzlBeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('HZ9NnfJgM5XmEhdbQVu25k1YaavM5sW393OrKX3D', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibVdPSmZmalRNTVA5ektnaGJpWU1ZN1FScEJDaXp0NmNYcDA2dFd4WSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('IffAYMZ8Z5Vse9cEAlcFfaRffpH7qxjXlt1yFw8v', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSFdVZ2Jhb0luZGJ1U1ZKR3p1Zm9DTGVkWnRnakh1RXJOczlRek8wMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('IFsZtilNPnlleD75ZtaPGNMbl3SQ2HV2fyH5JEbR', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVkZVeEJKM3lwOG5DaDJSZURjaFgxUzduUFE3eWQ3alJ3S0JZRGhwZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('iJpN26DwGs4vLdPke0Lx4YIVSyaggYpHKfGvfn83', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiakNIdzFNcTM5SWd4ZW9GTlVoZXl3bTNpUFBOYzV5enRjTkRGZ1dpbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('iUTj9D83LVmMb6oNwwsJSl6UrOgy5PzuZ6FG6XAE', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoienkzN01jektUcEVuWXZhbmZBbGxScE5IQXYwaVNHTjE3dXBjeDJpWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('JhFH8MTiUfgfEJiI6APtKAmkhC0kjaxDBn0f5dNi', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSGhqSjhxZkVESnR4RnBxVkNaUDNjaFFoeUR5TVpkV2JaaU5ieFkxZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('JMNGszx3g90MbuPaXNyejajGDnnje8jtMv3Qab2f', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUgzWTFxREJnYWJKVVNwQzBaV25YdmN1cUdhMWdtRDBGRk9nZlBaQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('JpsPNG8g0HUVjrqsexSZCH5ynZc593W9CcN2AELP', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM2puMnRZV2NOd0VaT3o5UzBVeVlNRVlXNE4ydGZ5aGpQcWRIMjdRWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('jYEqsriQX0QRto7vZKAQFGMIeIQV5JpEXk6TxjpN', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjdKZ1kweTlEbUcxa2t6WUdzOENRUFB3MDVoT1pkWk52djVJWTkzTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('k8lUOi0teQGyIIrZwdG3YMm4nja2afSnCh3HAYzQ', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR2owM1djRkJSOElkSElSMFNvcTh0RWE0Njc5VWtVZ2tpRkpzUnpuZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('kmxw7JDZ8hX3jIlqo3U85c3D9dbGJgnPxpCa0yiL', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMW5iZVV6eWQ1WGpoZHZLcDdadk4wQ092NEhLV2sycmVPRHJIOG9RcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('LeL1G76RqZSWWozSHo6B1Ya441KUK1Rbbo3rG0iV', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQkdyZ2dGZGJ0UTlMZGpMQmRvRGpaSGdKbFpWTFpzMDZ6RVdqeExpaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('lPcDuts2uJeOxURkRUPJHQKtkREKIKnfyEvHTQzL', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFFDZUlYRzBPY0x6bVhkN3ducG90cjFLZXFzWUhsSzNqcEdrb2dWeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('LQQVOh4B5SqTBCHOnFJ8xqnAWVKMdFclYEfJqsas', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiblAxcjBpME5SNVJYYVAyVnlZb0dOSHdWNFNvdTYzUFN1aDg3eHNTdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('M1qrXf0A0AAdIgS7reeYB87jKb5gf0FSJOvrd8cS', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoienBobWZaamE0Q29QWWFpSkp4dHhrekdwd1lOcW9TYkluTXZnMG84TyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('mryziXMKsXWhA3ztCWHszcC5yBsJFbGtx4j6ZtKu', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia2Q5MVF1QzRQSVA3M1diN0ZoMVZ5ZUdyU3JIaGVYUkN2WDAxMGZOMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('n4StcpITPSUVTA4BgZSIjhXL6AbSZa8ikGD5LN1l', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYkJ5RXVRNmJ3dUZ4eUR6aHY1Y0lvcmtGRGtZSG82a2pBM2lLNlk0VSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('nZfEiEAcGLgLYowEYnwiNSSiK886TQsEWnsmYrrz', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWVWN0NpOXVTSnNpVDJ0b2VUSFNTV2NjVHRsUWdUYWpkU3VvREFESCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('O3HX7TcAy3BqrwBjadAFFLvEueoouAvAX613hnAJ', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMnZTRlpYTWRUWnZDZXlldms3WWtoa2lLd0RibEJVZWtySGg1cW5LNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('o7ppaP3PfdYHNtEj8M8yy45QZpX4sFDN3UOMK5O6', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid1lKMWN4OVJaNEdUY3ZOVGY4VUlhQVRmazJHVnNaeVRLMHJKcXg5UyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('ob4x3eZMM2coF0okUqCQRFgdB10nsVquv0fTLuS3', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRDFwanRISWlBUnczdTYxT29zbTdiSE13WkxMRnFKRk0xa24xQllmSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('OmxKAlZP0YDTk0fHNxBx8M2NShwTkw24SRdBb4nT', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVU5rU2FsNXVGaUdSVVdITnBLcDdyWDRFeG83QnQyYmllQWhuS0hpQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('ONKDkok1hBHQQWJgLlcLKoK3AF52rBanWJt2NnnP', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTTExM21PTGtpNUF5b3dHV1RmZVVzUUZtZ3VjUnFFU240WEg4alBJQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('PlmlDS7Ajv6wRUqK7UYNN5F5EIMCpvvNwHEzsiuK', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZEREeEVCUHZhaExjMFFQRnozM251UkVWcnc0NkJyQ1JKQVY3b3I1OSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('pWjPAyzIy1thLIbLgHbglLtESmVa94kd46tmvnRH', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieEw0QWpVbk1pcm9kaVhXd0ZYZnVyUzQ1Q1pJcVVkQkJvdDkzTEtrVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('Q23KeSg1PQCn4a6DI8JtbT8jZebMmOzuwruwleo9', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTjZ1WmNiS1lzWnFyZWtsZHloaVFwY2p5b0ppam03b3pVSlRHTkRndSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('qyt3j1f1Ad6o4iRNkZmV6ekFMTrl56KHGZKVRbKi', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWk9LVW5aZlBJNktIVW4xUk42T2U5MDZVSWViTkNiak1HeVExa0IwZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('rr8lO4UZngqei0YcgihN1ILbNsAWQjuY3XzKyrzC', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1RQY3ZLRmwyYTVCeTRET0w5cEZsYXBjbDhHM01IdXF5NlJEU3RSQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('s9GL6FdG082vuEygeVrBgCCsf1UCbKyslMsYYrpM', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1A5UkdZQ3pnODdRRjR1cDJpYVlPZndNUlJIVHhTbjc3dW1ROVJQdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('SCVvawhYjhS0i4D50PbMk02izSDMfs3TcZtRoMpi', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS1VxdHB2TjZORVdCNGJFWklzMVFZdUc1MjNJMWRERTVpN3ZWTUJ5USI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('sNfYVC7PXE6Gh2cyazPKsotD28aZAt67ZXZlYM5G', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibEY5U0t0OWJpUHk5NEVNU0dUMmtObG9HSklaNUJMeVB6QTVnV2h6biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('So0toumcG2sLcyJGHErmbEdQj7fri6wjzOKNeXWM', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU1diNDhrNTF6SUJvU1VVN0plWEx5UmhwZDZ4bWJkU0lWcTJMZGtkTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491333),
('Tj7KZIDjAYPwjL5dnngNQSRcxTddfTrhPHYwrflP', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXV0NzhLMWIwWDhMbGJyMTlQVzJ4dWV0cm8zNUZkOFoyQWx2MHBQWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('uNHpmwuHZf4YHshQgql1gjer3wPtzja8Q1l3nDfz', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVklwSWVrU1Q2eVA5S1F2TEZ2UjVSWnBaVzNoTEdiTmpsSDFpMmJneSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('UtlnODXNvuhvaBm8dEovdAwMFs5tlGgsfd4lidAM', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVm9ub2NlWmRqdTVsdUEyWGFOVmxtVk1yQ3ZJc2hRTDcwT3N4eGFZOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('UuWwZzzd0sa1xRNhbMqcvBHi728bYq7DaqERDaID', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYVg2ZzFhNEtXZThFVHpGSmMyYURsY1VMbkJnS0JMY1Y3eGsySGlvSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('uZ3tVKbij5RnAMxBHuiKY0i691CdcEOH5pIepHEk', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNExpOThvelU2YXh4Mkl0c3AxYkpOVUZib0dSaGpCSU9waG92ajVScSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('V2xF4O9pnmTMgJnQ2kdmJFZjSswaxW6tFx9bmwxl', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieVQzUEJkRDV4c2U3Yklrcm5ua3BscWZhWnVDNWZ3azd1U0FtZW1HMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('vcZG0do8xOsgxZTSfLlpvSKCshMLXy47NZ7G7gLg', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZnVkMG9TZjBhNFR1Wm1DcDRyMUt0VFpOV0didjRaNWxCZkZtd3JPeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('ViBdXjVPTWmaffye6LTp9gUoPE2lyvgxp3Bt4pgl', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiejhlTzZlcG5hbGh5TzgwTlFGTnE0S1RJS0dMWkdpVnlJRVo0dlA2RSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491334),
('vXuSnOVDG4Ti44us18qu5qAlyeK8qAZOgmiAKDSE', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYzZGRWc5M0VYV2NmOGszWlNUdk1oc2dCMmVSM2QxbllsMlRibXA3ZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('w22CswesCR7JBWXEfH506JgLF2TozrsPCppBlhDe', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSXg4T3JmZkFMU2s4SlNJOUszbEJqUGhNM1paNXJITG52VnFxS3pQNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('w80JO6MdIBMQM7iDx71lBR2uuSORzp24He5GWP8i', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTElKVXJyQjg3Zzk3WlV5TjNIOWQ2b0NiUkxZUGtBUnBBamdIUFJHNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491329),
('WpnSb6woS3aDT6tQleq3QQH0xzYVC0B1yndejUsS', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWDhobHBRd0JJNXc2R3BxTjY1ZlFvYzZqQmhHVXdnZ2tmeWw1dmVSSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('WzLkhS0dEs7jlNLks0bqqV5ksBorwehM8XPfbJ1h', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVE16RGt2UzBjVTVlOXFvaEU2enI2MVpCRmpYWmp6aGlzdE1DZXZNRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('xCW1UC43ZXy4DuLwaWYcwPDHNGRHKGxXXLOS9ta1', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRE1ldnNsVVNFd1R3MVUxeVhzaHFLYXpuSmh6WWJiMFVIS0t1cW5XciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('XcxAj3HRvi9G9P1T8XrQcNkT4CVpMsHQorgyU5Pl', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzdQUGlhbVZ5ODNlQnA0cG9rV0wwN0R4N2RQUFI2alRVU25JbFREQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('YhPyjPxDZpvKlNtQpX00jGZreK9ckZXQx55G4wjX', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibWxDZjI1SDZzNkNJTjBuNjJqenkwejFBYWFUZk9jSHFBaXhxbWtOTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('yWxqdt6pXTqdxZh6UMZVBaEt5Z5GDAW30RfcBEM7', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmY2NHNFTFpOVXhlQ3BJb2NPOTdvSDJJZEpkOHo0bkRhTDRLVjFwbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491331),
('YXV7SH6wsNG3Y3x3JpO5vq3uT73nPMoiRY3JiaZ2', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTHZhWWs1cWN1b2hUeVJ6d0tQdTMwdTVZekl4M0lPSkt3SVAxYWRQWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491330),
('ZF8MQYHkBs8qnQiNWbhjm2kirVTAuxBYdi64D6q3', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMHpaSjcwUFdJZDE4N0VHektrQ1ZFN1FpaHpVaU9nR1JQNnVsd1dQSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491332),
('zklXRFgv71K64BkR09J4Yw4GmLpSpWgegjcqHSgM', NULL, '127.0.0.1', 'ApacheBench/2.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWJkMWFrYUN0YlF3dXRDRHFwUWhDOHU2dVdKVHBlSWJMQktFYWdUeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797491328),
('zUMIsqXEjZ1yA6T4oxn0k2gl9PNdRWR4jcIcrbOv', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVXROTWRpVTZ5SnJIQWQ0Vmk3ZERvMG53clEzaW5kQmZNM1NpMTlJZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjI6Imh0dHA6Ly8xMjcuMC4wLjEvYWRtaW4iO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MjI6Imh0dHA6Ly8xMjcuMC4wLjEvYWRtaW4iO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1797494845);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'yaya', 'yayajune2@gmail.com', NULL, '$2y$12$203P3kBFIz97B.qUiQa2C.XES9UCt.Qq3GU.WuWio/CxFfjgUhb7C', 'customer', NULL, '2026-09-27 00:22:50', '2026-09-27 03:42:19'),
(2, 'budi', 'budi@disit.id', NULL, '$2y$12$ldsZ6fcoF4MUMHKmGwxPduaGpNR2rAnvB2O0B.EUGCO8VhLSEHPBi', 'customer', NULL, '2026-11-19 19:23:38', '2026-11-19 19:23:38'),
(3, 'admin', 'admin@disit.id', NULL, '$2y$12$c2I62E.K0zHniLxPklKZBOA2prcXIZ/9vutZR2M39EpbJUiU9QE4y', 'customer', NULL, '2026-12-17 00:28:29', '2026-12-17 00:28:29');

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
