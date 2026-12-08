-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Des 2026 pada 07.29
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
-- Database: `sistem_lkps`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kaprodi_submissions`
--

CREATE TABLE `kaprodi_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kode_tabel` varchar(20) NOT NULL,
  `sub_tabel` varchar(50) NOT NULL,
  `periode_tahun` varchar(50) DEFAULT NULL,
  `data_detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_detail`)),
  `link_bukti` varchar(255) DEFAULT NULL,
  `berkas_bukti` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kaprodi_submissions`
--

INSERT INTO `kaprodi_submissions` (`id`, `user_id`, `kode_tabel`, `sub_tabel`, `periode_tahun`, `data_detail`, `link_bukti`, `berkas_bukti`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 4, '2.A', '2.A.2', 'TS', '{\"keterangan\":\"Baik\",\"jumlah\":\"1\"}', NULL, 'berkas_kaprodi/1796613581_Cuplikan layar 2026-12-03 211030.png', NULL, '2026-12-06 19:19:41', '2026-12-06 19:19:41'),
(2, 4, '2.A', '2.A.3', 'TS', '{\"keterangan\":\"Benar\",\"jumlah\":\"1\"}', NULL, 'berkas_kaprodi/1796613608_Cuplikan layar 2026-12-03 211459.png', NULL, '2026-12-06 19:20:08', '2026-12-06 19:20:08'),
(3, 4, '2.A', '2.A.1', 'TS', '{\"keterangan\":\"Data tabel 2.A.1\",\"jumlah\":\"1\"}', NULL, 'berkas_kaprodi/1796613673_Cuplikan layar 2026-12-03 201957.png', NULL, '2026-12-06 19:21:13', '2026-12-06 19:21:13'),
(4, 4, '2.A', '2.A.1', 'TS-2', '{\"keterangan\":\"data tahun 2024\",\"jumlah\":\"-18\"}', NULL, 'berkas_kaprodi/1796614256_Cuplikan layar 2026-12-03 210403.png', NULL, '2026-12-06 19:30:56', '2026-12-06 19:30:56'),
(5, 4, '2.A', '2.A.2', 'TS-3', '{\"keterangan\":\"Data Tabel 2.A.1\",\"jumlah\":\"1\"}', NULL, 'berkas_kaprodi/1796616197_Cuplikan layar 2026-12-03 200333.png', NULL, '2026-12-06 20:03:17', '2026-12-06 20:03:17'),
(6, 4, '2.A', '2.A.2', 'TS', '{\"keterangan\":\"Data Tabel 2.A.2\",\"jumlah\":\"1\"}', NULL, 'berkas_kaprodi/1796616726_Cuplikan layar 2026-12-03 212302.png', NULL, '2026-12-06 20:12:06', '2026-12-06 20:12:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lecturer_submissions`
--

CREATE TABLE `lecturer_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kode_tabel` varchar(255) NOT NULL,
  `nama_modul` varchar(255) NOT NULL,
  `judul_kegiatan` varchar(255) NOT NULL,
  `tahun_periode` varchar(255) NOT NULL,
  `jumlah_mahasiswa` int(11) NOT NULL DEFAULT 0,
  `jenis_hibah` varchar(255) DEFAULT NULL,
  `sumber_pendanaan` varchar(255) DEFAULT NULL,
  `sumber_lingkup` varchar(50) DEFAULT NULL,
  `durasi_tahun` int(11) DEFAULT NULL,
  `besaran_pendanaan` decimal(15,2) DEFAULT NULL,
  `dana_ts2` decimal(15,2) DEFAULT NULL,
  `dana_ts1` decimal(15,2) DEFAULT NULL,
  `dana_ts` decimal(15,2) DEFAULT NULL,
  `total_sks` decimal(6,2) DEFAULT NULL,
  `detail_ewmp` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`detail_ewmp`)),
  `mitra_kerja_sama` varchar(255) DEFAULT NULL,
  `berkas_bukti` varchar(255) DEFAULT NULL,
  `link_bukti` varchar(255) DEFAULT NULL,
  `link_roadmap` varchar(255) DEFAULT NULL,
  `status_verifikasi` varchar(255) NOT NULL DEFAULT 'Pending',
  `catatan_verifikator` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_26_050043_create_lkps_tables', 1),
(5, '2026_11_30_004833_add_mockup_fields_to_lecturer_submissions_table', 1),
(6, '2026_11_30_020713_create_kaprodi_submissions_table', 1),
(7, '2026_12_01_025851_add_super_admin_and_prodis_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prodis`
--

CREATE TABLE `prodis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_prodi` varchar(30) DEFAULT NULL,
  `nama_prodi` varchar(255) NOT NULL,
  `fakultas` varchar(255) NOT NULL DEFAULT 'Fakultas Sains dan Teknologi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `prodis`
--

INSERT INTO `prodis` (`id`, `kode_prodi`, `nama_prodi`, `fakultas`, `created_at`, `updated_at`) VALUES
(1, 'TI', 'Teknik Informatika', 'Fakultas Sains dan Teknologi', '2026-12-05 19:48:42', '2026-12-05 19:48:42'),
(2, '24', 'SIF', 'Fakultas Sains dan Teknik', '2026-12-06 14:03:08', '2026-12-06 14:03:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7akNazBUGV8MRxorLdRZGVnwr1eOa6ExVu3eeWDu', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMUNWWFlLUjhROE9ud0Q1dW1uWHBIQlNQcDVFcVF5bDVNNjNFNjA1NyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kb3Nlbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImRvc2VuLmRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6Ijk1YmVjZGUyOWU5MTllZDczNTY1YmFiNzRjZjZhZTY3YWI1MTM0MTM5YjBkYTY4ZDk1YmUxMDU0NzhjZTc3YjUiO30=', 1796623949),
('itvgxEYQ9aVuTPZjlAeEKkFbW5gayL2hByIWQcMs', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiN2Vtb1VDMFlWdjBkTzF4VXE4ck5SdUw4TjBDMzFzYWZCamsyVDI5SyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kb3Nlbi9kYXNoYm9hcmQ/bW9kdWw9NC5DLjMiO3M6NToicm91dGUiO3M6MTU6ImRvc2VuLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6Ijk1YmVjZGUyOWU5MTllZDczNTY1YmFiNzRjZjZhZTY3YWI1MTM0MTM5YjBkYTY4ZDk1YmUxMDU0NzhjZTc3YjUiO30=', 1796623947),
('yeZXLjMsQcinM8DEHKxRMlRzyTqlY7Mu3WIl4hz9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUlN2TFJNQTNZclRYbUF3TGUzam1tRTJsOEYxTTFEWDhOQmd4NEtCdiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1796617861);

-- --------------------------------------------------------

--
-- Struktur dari tabel `staff_assignments`
--

CREATE TABLE `staff_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_sdm` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `jabatan_fungsional_atau_peran` varchar(255) NOT NULL,
  `jabatan_struktural_atau_unit` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `student_submissions`
--

CREATE TABLE `student_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `modul` varchar(255) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `dosen_pembimbing` varchar(255) DEFAULT NULL,
  `tahun_periode` varchar(255) NOT NULL,
  `sumber_dana_atau_mitra` varchar(255) DEFAULT NULL,
  `berkas_bukti` varchar(255) DEFAULT NULL,
  `status_verifikasi` varchar(255) NOT NULL DEFAULT 'Pending',
  `catatan_verifikator` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'mahasiswa',
  `is_super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `identifier` varchar(255) DEFAULT NULL,
  `prodi` varchar(255) NOT NULL DEFAULT 'Teknik Informatika',
  `academic_status` varchar(255) DEFAULT NULL,
  `angkatan` year(4) DEFAULT NULL,
  `jabatan_fungsional` varchar(255) DEFAULT NULL,
  `jabatan_struktural` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `is_super_admin`, `identifier`, `prodi`, `academic_status`, `angkatan`, `jabatan_fungsional`, `jabatan_struktural`) VALUES
(1, 'Super Admin', 'superadmin@admin.com', '2026-12-05 19:48:41', '$2y$12$QYhuLg/z0gVfFlbwsklnj.AJUyTaB9lMRGU7GbqnggttxaORMooG.', NULL, '2026-12-05 19:48:41', '2026-12-06 13:59:23', 'staf', 1, NULL, 'Teknik Informatika', NULL, NULL, NULL, NULL),
(2, 'Dosen', 'dosen@kampus.ac.id', NULL, '$2y$12$/2IWbOcvlAYTle8pAa6lnu0vstsqdVOIB1tHXcQ0WE9.Q1jffMZkK', NULL, '2026-12-06 13:31:59', '2026-12-06 13:31:59', 'dosen', 0, NULL, 'Teknik Informatika', NULL, NULL, NULL, NULL),
(3, 'KaprodiTif', 'kaproditif@kampus.ac.id', NULL, '$2y$12$FdCIVbyKa4ieNMdVmXrZ/eGnOAJTZLCLXwaVEYa0sirkJKcRfOoaq', NULL, '2026-12-06 13:32:24', '2026-12-06 13:32:24', 'kaprodi', 0, NULL, 'Teknik Informatika', NULL, NULL, NULL, NULL),
(4, 'KaprodiSif', 'kaprodiSif@kampus.ac.id', NULL, '$2y$12$z1T2xbSBM77SGhKc0mB5NeEMNY/w0kwDXCxPPots3RFhdDkFiKW3e', NULL, '2026-12-06 14:04:15', '2026-12-06 14:07:37', 'kaprodi', 0, '07383', 'SIF', NULL, NULL, 'Ketua Program Studi', NULL),
(5, 'stafbiasa', 'staf@kampus.ac.id', NULL, '$2y$12$I9limZUPwtEE/YmF7/Igq.Aw6Qd0l9aK3fo4HseIoY9e2vgtilWca', NULL, '2026-12-06 16:09:55', '2026-12-06 16:09:55', 'staf', 0, NULL, 'SIF', 'Aktif', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kaprodi_submissions`
--
ALTER TABLE `kaprodi_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kaprodi_submissions_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `lecturer_submissions`
--
ALTER TABLE `lecturer_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lecturer_submissions_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `prodis`
--
ALTER TABLE `prodis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `staff_assignments`
--
ALTER TABLE `staff_assignments`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `student_submissions`
--
ALTER TABLE `student_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_submissions_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kaprodi_submissions`
--
ALTER TABLE `kaprodi_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `lecturer_submissions`
--
ALTER TABLE `lecturer_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `prodis`
--
ALTER TABLE `prodis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `staff_assignments`
--
ALTER TABLE `staff_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `student_submissions`
--
ALTER TABLE `student_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kaprodi_submissions`
--
ALTER TABLE `kaprodi_submissions`
  ADD CONSTRAINT `kaprodi_submissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `lecturer_submissions`
--
ALTER TABLE `lecturer_submissions`
  ADD CONSTRAINT `lecturer_submissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `student_submissions`
--
ALTER TABLE `student_submissions`
  ADD CONSTRAINT `student_submissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
