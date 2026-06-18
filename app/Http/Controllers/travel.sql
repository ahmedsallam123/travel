-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 18, 2026 at 11:26 AM
-- Server version: 5.7.33
-- PHP Version: 8.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `travel`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_expire_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `twofa_secret` text COLLATE utf8mb4_unicode_ci,
  `twofa_qr` longtext COLLATE utf8mb4_unicode_ci,
  `twofa_verify` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `user_name`, `code`, `name`, `email`, `password`, `image`, `otp`, `otp_expire_at`, `created_at`, `updated_at`, `twofa_secret`, `twofa_qr`, `twofa_verify`) VALUES
(1, 'AmroFahmi', 'MPFk9NGHnGT', 'Amro Fahmi', 'AmroFahmi@gmail.com', '$2y$10$Q0Es9QIPvgMZ725C/kS.heLYB/gK2SWwBbhBBwy8qufJV/2Qc4i/C', NULL, NULL, NULL, '2026-02-25 08:44:36', '2026-06-02 18:36:18', 'eyJpdiI6IncrWTdLeG4zUkEzQk0zdHBETzJDOFE9PSIsInZhbHVlIjoicDE3MHFxSXYvVDVKRFY5bzFHVERtM0cvM3VHaGU1Y0VrUlFvNDMzUnpYdz0iLCJtYWMiOiIyM2M5NDAzNGY4NGEyNWJhZDVmOTQ4ODcxNGY2OGJjMjEzMmRmNmUxNTkwYTc1Mzg1NWRjMDA1NzVkMTYxNzc5IiwidGFnIjoiIn0=', 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZlcnNpb249IjEuMSIgd2lkdGg9IjMwMCIgaGVpZ2h0PSIzMDAiIHZpZXdCb3g9IjAgMCAzMDAgMzAwIj48cmVjdCB4PSIwIiB5PSIwIiB3aWR0aD0iMzAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iI2ZlZmVmZSIvPjxnIHRyYW5zZm9ybT0ic2NhbGUoNi4xMjIpIj48ZyB0cmFuc2Zvcm09InRyYW5zbGF0ZSg0LDQpIj48cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik04IDBMOCAxTDEwIDFMMTAgMFpNMTEgMEwxMSAzTDEyIDNMMTIgMFpNMTMgMEwxMyAyTDE0IDJMMTQgMFpNMTUgMEwxNSAxTDE2IDFMMTYgMkwxNSAyTDE1IDNMMTQgM0wxNCA0TDExIDRMMTEgNUwxMiA1TDEyIDdMMTEgN0wxMSA2TDEwIDZMMTAgNUw5IDVMOSA0TDEwIDRMMTAgM0w5IDNMOSAyTDggMkw4IDVMOSA1TDkgNkw4IDZMOCA3TDkgN0w5IDhMOCA4TDggOUw5IDlMOSAxMEwxMCAxMEwxMCA4TDEyIDhMMTIgOUwxMSA5TDExIDEzTDEwIDEzTDEwIDE0TDkgMTRMOSAxNUwxMCAxNUwxMCAxNEwxMSAxNEwxMSAxNkw4IDE2TDggMTlMMTEgMTlMMTEgMjBMOSAyMEw5IDIxTDggMjFMOCAyMEw2IDIwTDYgMTlMNyAxOUw3IDE4TDYgMThMNiAxN0w3IDE3TDcgMTZMMSAxNkwxIDE3TDAgMTdMMCAxOUwyIDE5TDIgMjBMMCAyMEwwIDIxTDIgMjFMMiAyMkwxIDIyTDEgMjNMMCAyM0wwIDI0TDEgMjRMMSAyNUwwIDI1TDAgMjZMMSAyNkwxIDI3TDAgMjdMMCAyOUwxIDI5TDEgMjhMMiAyOEwyIDMxTDMgMzFMMyAzM0w1IDMzTDUgMzJMNiAzMkw2IDMzTDggMzNMOCAzNEw5IDM0TDkgMzZMMTEgMzZMMTEgMzhMMTIgMzhMMTIgNDBMOSA0MEw5IDM5TDEwIDM5TDEwIDM4TDkgMzhMOSAzN0w4IDM3TDggNDFMMTMgNDFMMTMgMzhMMTIgMzhMMTIgMzRMMTEgMzRMMTEgMzNMMTIgMzNMMTIgMzJMMTMgMzJMMTMgMzVMMTQgMzVMMTQgMzNMMTUgMzNMMTUgMzRMMTYgMzRMMTYgMzVMMTcgMzVMMTcgMzZMMTQgMzZMMTQgNDBMMTYgNDBMMTYgMzlMMTUgMzlMMTUgMzdMMTcgMzdMMTcgMzlMMTggMzlMMTggMzdMMTcgMzdMMTcgMzZMMTggMzZMMTggMzVMMTkgMzVMMTkgMzRMMjEgMzRMMjEgMzNMMjIgMzNMMjIgMzJMMjUgMzJMMjUgMzBMMjYgMzBMMjYgMzFMMjggMzFMMjggMzJMMjcgMzJMMjcgMzNMMjYgMzNMMjYgMzRMMjUgMzRMMjUgMzdMMjQgMzdMMjQgNDFMMjggNDFMMjggNDBMMjkgNDBMMjkgMzlMMjcgMzlMMjcgMzhMMjggMzhMMjggMzdMMjkgMzdMMjkgMzhMMzAgMzhMMzAgMzZMMjggMzZMMjggMzdMMjcgMzdMMjcgMzVMMjYgMzVMMjYgMzRMMjcgMzRMMjcgMzNMMjggMzNMMjggMzVMMzAgMzVMMzAgMzRMMzEgMzRMMzEgMzZMMzIgMzZMMzIgMzhMMzEgMzhMMzEgMzlMMzIgMzlMMzIgNDFMMzMgNDFMMzMgMzlMMzQgMzlMMzQgNDBMMzUgNDBMMzUgNDFMMzggNDFMMzggNDBMMzcgNDBMMzcgMzlMMzkgMzlMMzkgNDFMNDAgNDFMNDAgMzlMNDEgMzlMNDEgMzdMMzkgMzdMMzkgMzZMNDAgMzZMNDAgMzVMMzkgMzVMMzkgMzRMNDEgMzRMNDEgMzFMMzggMzFMMzggMzBMMzYgMzBMMzYgMjlMMzUgMjlMMzUgMzFMMzYgMzFMMzYgMzJMMzIgMzJMMzIgMzFMMzEgMzFMMzEgMzBMMzAgMzBMMzAgMjlMMzIgMjlMMzIgMzBMMzMgMzBMMzMgMjlMMzQgMjlMMzQgMjhMMzMgMjhMMzMgMjdMMzUgMjdMMzUgMjZMMzYgMjZMMzYgMjdMMzcgMjdMMzcgMjlMMzggMjlMMzggMjdMMzcgMjdMMzcgMjZMMzkgMjZMMzkgMjlMNDAgMjlMNDAgMjhMNDEgMjhMNDEgMjRMNDAgMjRMNDAgMjJMNDEgMjJMNDEgMjFMNDAgMjFMNDAgMjJMMzggMjJMMzggMjFMMzkgMjFMMzkgMjBMNDAgMjBMNDAgMTlMMzggMTlMMzggMTVMMzkgMTVMMzkgMThMNDAgMThMNDAgMTVMNDEgMTVMNDEgMTNMNDAgMTNMNDAgMTBMNDEgMTBMNDEgOEw0MCA4TDQwIDEwTDM4IDEwTDM4IDExTDM5IDExTDM5IDEyTDM4IDEyTDM4IDE1TDM3IDE1TDM3IDE0TDM2IDE0TDM2IDE2TDM1IDE2TDM1IDE3TDM3IDE3TDM3IDE5TDM2IDE5TDM2IDE4TDM1IDE4TDM1IDE5TDM0IDE5TDM0IDIwTDMzIDIwTDMzIDIxTDMyIDIxTDMyIDIwTDMxIDIwTDMxIDE4TDMwIDE4TDMwIDE3TDMyIDE3TDMyIDE4TDMzIDE4TDMzIDE3TDM0IDE3TDM0IDE1TDM1IDE1TDM1IDEzTDMzIDEzTDMzIDE1TDMyIDE1TDMyIDEzTDMxIDEzTDMxIDE0TDMwIDE0TDMwIDEyTDI5IDEyTDI5IDEzTDI4IDEzTDI4IDExTDI3IDExTDI3IDEyTDI2IDEyTDI2IDEwTDI0IDEwTDI0IDlMMjMgOUwyMyA4TDIxIDhMMjEgNkwyMCA2TDIwIDVMMjMgNUwyMyA0TDI1IDRMMjUgNkwyNCA2TDI0IDhMMjUgOEwyNSA2TDI2IDZMMjYgOUwyNyA5TDI3IDZMMjYgNkwyNiA1TDI4IDVMMjggNEwyOSA0TDI5IDZMMjggNkwyOCA3TDI5IDdMMjkgOEwyOCA4TDI4IDEwTDI5IDEwTDI5IDlMMzAgOUwzMCAxMEwzMiAxMEwzMiAxMUwzMyAxMUwzMyAxMkwzNyAxMkwzNyA5TDM5IDlMMzkgOEwzNiA4TDM2IDlMMzQgOUwzNCA4TDMzIDhMMzMgOUwzMiA5TDMyIDdMMzMgN0wzMyA1TDMyIDVMMzIgNEwzMCA0TDMwIDNMMzIgM0wzMiAyTDMxIDJMMzEgMUwzMyAxTDMzIDBMMzEgMEwzMSAxTDMwIDFMMzAgMEwyOCAwTDI4IDNMMjcgM0wyNyAxTDI2IDFMMjYgMkwyNSAyTDI1IDFMMjQgMUwyNCAwTDIzIDBMMjMgMUwyMiAxTDIyIDBaTTE3IDFMMTcgMkwxNiAyTDE2IDNMMTcgM0wxNyA0TDE1IDRMMTUgNUwxMyA1TDEzIDdMMTIgN0wxMiA4TDE0IDhMMTQgNkwxNSA2TDE1IDExTDE2IDExTDE2IDEwTDE4IDEwTDE4IDExTDE3IDExTDE3IDEyTDE2IDEyTDE2IDEzTDE1IDEzTDE1IDEyTDEzIDEyTDEzIDEzTDE0IDEzTDE0IDE0TDEyIDE0TDEyIDE2TDExIDE2TDExIDE3TDEwIDE3TDEwIDE4TDExIDE4TDExIDE5TDEzIDE5TDEzIDE4TDE2IDE4TDE2IDE5TDE3IDE5TDE3IDIwTDE1IDIwTDE1IDIxTDEzIDIxTDEzIDIzTDExIDIzTDExIDI0TDEwIDI0TDEwIDIxTDkgMjFMOSAyM0w4IDIzTDggMjFMNSAyMUw1IDE4TDQgMThMNCAxN0wzIDE3TDMgMThMMiAxOEwyIDE3TDEgMTdMMSAxOEwyIDE4TDIgMTlMMyAxOUwzIDE4TDQgMThMNCAyMEwyIDIwTDIgMjFMNCAyMUw0IDIyTDcgMjJMNyAyM0w2IDIzTDYgMjRMNyAyNEw3IDI1TDUgMjVMNSAyNEw0IDI0TDQgMjZMMyAyNkwzIDI1TDIgMjVMMiAyOEwzIDI4TDMgMjlMNCAyOUw0IDI4TDUgMjhMNSAyOUw2IDI5TDYgMzBMMyAzMEwzIDMxTDQgMzFMNCAzMkw1IDMyTDUgMzFMNiAzMUw2IDMyTDcgMzJMNyAzMUw5IDMxTDkgMzJMOCAzMkw4IDMzTDkgMzNMOSAzNEwxMCAzNEwxMCAzM0w5IDMzTDkgMzJMMTAgMzJMMTAgMzFMMTEgMzFMMTEgMzJMMTIgMzJMMTIgMzFMMTEgMzFMMTEgMzBMMTIgMzBMMTIgMjlMMTQgMjlMMTQgMjdMMTUgMjdMMTUgMzBMMTQgMzBMMTQgMzFMMTMgMzFMMTMgMzJMMTQgMzJMMTQgMzFMMTkgMzFMMTkgMzJMMjIgMzJMMjIgMzBMMjEgMzBMMjEgMjdMMjAgMjdMMjAgMjhMMTkgMjhMMTkgMjRMMTggMjRMMTggMjNMMTcgMjNMMTcgMjRMMTYgMjRMMTYgMjJMMTcgMjJMMTcgMjFMMTggMjFMMTggMjBMMjIgMjBMMjIgMjFMMjMgMjFMMjMgMjBMMjIgMjBMMjIgMTlMMjAgMTlMMjAgMTZMMjEgMTZMMjEgMTVMMjAgMTVMMjAgMTZMMTggMTZMMTggMTRMMTcgMTRMMTcgMTZMMTYgMTZMMTYgMTVMMTUgMTVMMTUgMTRMMTYgMTRMMTYgMTNMMTggMTNMMTggMTFMMTkgMTFMMTkgMTNMMjAgMTNMMjAgMTJMMjEgMTJMMjEgMTNMMjIgMTNMMjIgMTZMMjMgMTZMMjMgMTdMMjUgMTdMMjUgMTZMMjYgMTZMMjYgMThMMjMgMThMMjMgMTlMMjUgMTlMMjUgMjFMMjYgMjFMMjYgMjJMMjUgMjJMMjUgMjNMMjQgMjNMMjQgMjRMMjMgMjRMMjMgMjJMMjIgMjJMMjIgMjNMMjEgMjNMMjEgMjFMMjAgMjFMMjAgMjJMMTkgMjJMMTkgMjNMMjEgMjNMMjEgMjRMMjAgMjRMMjAgMjZMMjMgMjZMMjMgMjdMMjIgMjdMMjIgMjhMMjMgMjhMMjMgMjdMMjQgMjdMMjQgMjhMMjYgMjhMMjYgMzBMMjkgMzBMMjkgMjlMMzAgMjlMMzAgMjZMMjkgMjZMMjkgMjdMMjggMjdMMjggMjZMMjYgMjZMMjYgMjdMMjQgMjdMMjQgMjRMMjUgMjRMMjUgMjNMMjYgMjNMMjYgMjJMMjcgMjJMMjcgMjNMMjggMjNMMjggMjJMMjcgMjJMMjcgMjFMMjYgMjFMMjYgMThMMjkgMThMMjkgMTlMMzAgMTlMMzAgMThMMjkgMThMMjkgMTdMMzAgMTdMMzAgMTZMMzIgMTZMMzIgMTdMMzMgMTdMMzMgMTZMMzIgMTZMMzIgMTVMMzAgMTVMMzAgMTRMMjkgMTRMMjkgMTVMMjggMTVMMjggMTNMMjcgMTNMMjcgMTVMMjggMTVMMjggMTdMMjcgMTdMMjcgMTZMMjYgMTZMMjYgMTVMMjQgMTVMMjQgMTRMMjUgMTRMMjUgMTFMMjMgMTFMMjMgOUwyMiA5TDIyIDEwTDE5IDEwTDE5IDlMMTcgOUwxNyA3TDE4IDdMMTggNUwyMCA1TDIwIDRMMjIgNEwyMiAyTDIwIDJMMjAgMUwxOSAxTDE5IDJMMTggMkwxOCAxWk0yOSAxTDI5IDNMMzAgM0wzMCAxWk0xNyAyTDE3IDNMMTggM0wxOCAyWk0yMyAyTDIzIDNMMjUgM0wyNSAyWk0yNiAzTDI2IDRMMjcgNEwyNyAzWk0xNyA0TDE3IDVMMTggNUwxOCA0Wk05IDZMOSA3TDEwIDdMMTAgNlpNMTYgNkwxNiA3TDE3IDdMMTcgNlpNMTkgNkwxOSA4TDIwIDhMMjAgNlpNMjIgNkwyMiA3TDIzIDdMMjMgNlpNMjkgNkwyOSA3TDMwIDdMMzAgOEwzMSA4TDMxIDdMMzIgN0wzMiA2TDMxIDZMMzEgN0wzMCA3TDMwIDZaTTAgOEwwIDlMMiA5TDIgMTBMMyAxMEwzIDlMNCA5TDQgMTFMMyAxMUwzIDEyTDQgMTJMNCAxM0wzIDEzTDMgMTRMNSAxNEw1IDEyTDQgMTJMNCAxMUw3IDExTDcgMTBMNSAxMEw1IDlMNCA5TDQgOFpNNiA4TDYgOUw3IDlMNyA4Wk0xMyA5TDEzIDEwTDEyIDEwTDEyIDExTDE0IDExTDE0IDlaTTMzIDlMMzMgMTFMMzYgMTFMMzYgMTBMMzQgMTBMMzQgOVpNOCAxMUw4IDEyTDYgMTJMNiAxM0w5IDEzTDkgMTJMMTAgMTJMMTAgMTFaTTIyIDExTDIyIDEzTDIzIDEzTDIzIDExWk0wIDEzTDAgMTRMMSAxNEwxIDE1TDIgMTVMMiAxM1pNNiAxNEw2IDE1TDggMTVMOCAxNFpNMTIgMTZMMTIgMTdMMTEgMTdMMTEgMThMMTIgMThMMTIgMTdMMTMgMTdMMTMgMTZaTTE1IDE2TDE1IDE3TDE2IDE3TDE2IDE2Wk0xNyAxN0wxNyAxOUwxOCAxOUwxOCAxOEwxOSAxOEwxOSAxN1pNMjEgMTdMMjEgMThMMjIgMThMMjIgMTdaTTM1IDE5TDM1IDIwTDM2IDIwTDM2IDE5Wk0xMSAyMEwxMSAyMkwxMiAyMkwxMiAyMFpNMzcgMjBMMzcgMjFMMzggMjFMMzggMjBaTTE1IDIxTDE1IDIyTDE2IDIyTDE2IDIxWk0zMCAyMUwzMCAyMkwzMSAyMkwzMSAyM0wyOSAyM0wyOSAyNEwyOCAyNEwyOCAyNUwyOSAyNUwyOSAyNEwzMSAyNEwzMSAyNkwzMyAyNkwzMyAyNUwzNiAyNUwzNiAyNkwzNyAyNkwzNyAyNUwzOCAyNUwzOCAyNEwzOSAyNEwzOSAyNkw0MCAyNkw0MCAyNEwzOSAyNEwzOSAyM0wzNyAyM0wzNyAyMkwzNiAyMkwzNiAyNEwzNSAyNEwzNSAyM0wzNCAyM0wzNCAyNEwzMyAyNEwzMyAyMkwzMSAyMkwzMSAyMVpNMiAyMkwyIDIzTDEgMjNMMSAyNEwyIDI0TDIgMjNMMyAyM0wzIDIyWk03IDIzTDcgMjRMOCAyNEw4IDI1TDkgMjVMOSAyNkw0IDI2TDQgMjdMMyAyN0wzIDI4TDQgMjhMNCAyN0w4IDI3TDggMjhMNiAyOEw2IDI5TDggMjlMOCAzMEw5IDMwTDkgMzFMMTAgMzFMMTAgMjhMOSAyOEw5IDI3TDEwIDI3TDEwIDI1TDkgMjVMOSAyNEw4IDI0TDggMjNaTTEzIDIzTDEzIDI0TDE0IDI0TDE0IDI1TDE2IDI1TDE2IDI4TDE3IDI4TDE3IDMwTDE5IDMwTDE5IDI5TDE4IDI5TDE4IDI4TDE3IDI4TDE3IDI2TDE4IDI2TDE4IDI1TDE2IDI1TDE2IDI0TDE0IDI0TDE0IDIzWk0zMSAyM0wzMSAyNEwzMiAyNEwzMiAyNUwzMyAyNUwzMyAyNEwzMiAyNEwzMiAyM1pNMjIgMjRMMjIgMjVMMjMgMjVMMjMgMjRaTTI2IDI0TDI2IDI1TDI3IDI1TDI3IDI0Wk0xMSAyNUwxMSAyNkwxMyAyNkwxMyAyN0wxNCAyN0wxNCAyNkwxMyAyNkwxMyAyNVpNMTEgMjdMMTEgMjlMMTIgMjlMMTIgMjdaTTI2IDI3TDI2IDI4TDI3IDI4TDI3IDI3Wk04IDI4TDggMjlMOSAyOUw5IDI4Wk0yOCAyOEwyOCAyOUwyOSAyOUwyOSAyOFpNMCAzMEwwIDMxTDEgMzFMMSAzMFpNNiAzMEw2IDMxTDcgMzFMNyAzMFpNMjMgMzBMMjMgMzFMMjQgMzFMMjQgMzBaTTMwIDMxTDMwIDMyTDI4IDMyTDI4IDMzTDMwIDMzTDMwIDMyTDMxIDMyTDMxIDMxWk0xIDMyTDEgMzNMMiAzM0wyIDMyWk0xNyAzMkwxNyAzM0wxOCAzM0wxOCAzNEwxNyAzNEwxNyAzNUwxOCAzNUwxOCAzNEwxOSAzNEwxOSAzM0wxOCAzM0wxOCAzMlpNMzcgMzJMMzcgMzNMMzggMzNMMzggMzRMMzcgMzRMMzcgMzhMMzYgMzhMMzYgMzdMMzQgMzdMMzQgMzlMMzUgMzlMMzUgNDBMMzYgNDBMMzYgMzlMMzcgMzlMMzcgMzhMMzggMzhMMzggMzZMMzkgMzZMMzkgMzVMMzggMzVMMzggMzRMMzkgMzRMMzkgMzNMNDAgMzNMNDAgMzJMMzkgMzJMMzkgMzNMMzggMzNMMzggMzJaTTIzIDMzTDIzIDM1TDI0IDM1TDI0IDMzWk0zMSAzM0wzMSAzNEwzMiAzNEwzMiAzM1pNMzMgMzNMMzMgMzZMMzYgMzZMMzYgMzNaTTM0IDM0TDM0IDM1TDM1IDM1TDM1IDM0Wk0yMCAzNUwyMCAzNkwxOSAzNkwxOSA0MEwxNyA0MEwxNyA0MUwyMCA0MUwyMCA0MEwyMSA0MEwyMSA0MUwyMiA0MUwyMiA0MEwyMyA0MEwyMyAzOUwyMSAzOUwyMSAzOEwyMiAzOEwyMiAzN0wyMyAzN0wyMyAzNkwyMiAzNkwyMiAzN0wyMSAzN0wyMSAzOEwyMCAzOEwyMCAzNkwyMSAzNkwyMSAzNVpNMjUgMzdMMjUgMzhMMjYgMzhMMjYgMzdaTTMyIDM4TDMyIDM5TDMzIDM5TDMzIDM4Wk0yNSAzOUwyNSA0MEwyNyA0MEwyNyAzOVpNMzAgNDBMMzAgNDFMMzEgNDFMMzEgNDBaTTAgMEwwIDdMNyA3TDcgMFpNMSAxTDEgNkw2IDZMNiAxWk0yIDJMMiA1TDUgNUw1IDJaTTM0IDBMMzQgN0w0MSA3TDQxIDBaTTM1IDFMMzUgNkw0MCA2TDQwIDFaTTM2IDJMMzYgNUwzOSA1TDM5IDJaTTAgMzRMMCA0MUw3IDQxTDcgMzRaTTEgMzVMMSA0MEw2IDQwTDYgMzVaTTIgMzZMMiAzOUw1IDM5TDUgMzZaIiBmaWxsPSIjMDAwMDAwIi8+PC9nPjwvZz48L3N2Zz4K', 0),
(2, 'kariem3039', 'Ve3ofP3Uu39', 'kariem', 'kariem@admin.com', '$2y$10$A.l9FoPfqH37DngDxGDt3ev5BjuZEby8phjWYfQQm27UWKdCmswhu', NULL, NULL, NULL, '2026-02-28 22:23:15', '2026-03-08 14:09:08', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_model_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `plate_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `bus_model_id`, `code`, `company_id`, `status`, `plate_number`, `created_at`, `updated_at`) VALUES
(1, 1, '85677539038', 1, 1, '1234', '2026-02-25 17:04:06', '2026-02-25 17:04:06');

-- --------------------------------------------------------

--
-- Table structure for table `bus_chairs`
--

CREATE TABLE `bus_chairs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_id` bigint(20) UNSIGNED NOT NULL,
  `number` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1 for available 0 for not available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bus_chairs`
--

INSERT INTO `bus_chairs` (`id`, `bus_id`, `number`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-02-25 17:04:06', '2026-02-25 17:04:06'),
(2, 1, 2, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(3, 1, 3, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(4, 1, 4, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(5, 1, 5, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(6, 1, 6, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(7, 1, 7, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(8, 1, 8, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(9, 1, 9, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(10, 1, 10, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(11, 1, 11, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(12, 1, 12, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(13, 1, 13, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(14, 1, 14, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(15, 1, 15, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(16, 1, 16, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(17, 1, 17, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(18, 1, 18, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(19, 1, 19, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(20, 1, 20, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(21, 1, 21, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(22, 1, 22, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(23, 1, 23, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(24, 1, 24, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(25, 1, 25, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(26, 1, 26, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(27, 1, 27, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(28, 1, 28, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(29, 1, 29, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(30, 1, 30, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(31, 1, 31, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(32, 1, 32, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(33, 1, 33, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(34, 1, 34, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(35, 1, 35, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(36, 1, 36, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(37, 1, 37, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(38, 1, 38, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(39, 1, 39, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07'),
(40, 1, 40, 1, '2026-02-25 17:04:07', '2026-02-25 17:04:07');

-- --------------------------------------------------------

--
-- Table structure for table `bus_drivers`
--

CREATE TABLE `bus_drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_id` bigint(20) UNSIGNED NOT NULL,
  `driver_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `national_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bus_models`
--

CREATE TABLE `bus_models` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chairs` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bus_models`
--

INSERT INTO `bus_models` (`id`, `name`, `chairs`, `status`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"اتوبيس بريموم\",\"en\":\"Premium Bus\"}', 40, 1, '2026-02-25 16:34:59', '2026-02-25 16:34:59');

-- --------------------------------------------------------

--
-- Table structure for table `bus_reservations`
--

CREATE TABLE `bus_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departure_bus_time_id` bigint(20) UNSIGNED NOT NULL,
  `return_bus_time_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_departure` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0 for departure 1 for return',
  `bus_time_id` bigint(20) UNSIGNED DEFAULT NULL,
  `departure_date` date NOT NULL,
  `departure_guests` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `return_guests` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `total_price_after_vat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'total price after  vat',
  `total_price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'total price after add discount if return',
  `discount` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `process` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0 for pending 1 for processed 2 for completed 3 for cancelled',
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bus_reservation_details`
--

CREATE TABLE `bus_reservation_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_reservation_id` bigint(20) UNSIGNED NOT NULL,
  `bus_chair_id` bigint(20) UNSIGNED NOT NULL,
  `departure_bus_time_id` bigint(20) UNSIGNED DEFAULT NULL,
  `return_bus_time_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bus_times`
--

CREATE TABLE `bus_times` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from_time` time NOT NULL,
  `to_time` time NOT NULL,
  `from_day` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_day` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bus_id` bigint(20) UNSIGNED NOT NULL,
  `from_company_situation_id` bigint(20) UNSIGNED NOT NULL,
  `to_company_situation_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bus_times`
--

INSERT INTO `bus_times` (`id`, `from_time`, `to_time`, `from_day`, `to_day`, `price`, `bus_id`, `from_company_situation_id`, `to_company_situation_id`, `created_at`, `updated_at`) VALUES
(4, '12:10:00', '13:10:00', 'Saturday', 'Tuesday', '20', 1, 1, 2, '2026-06-02 20:51:00', '2026-06-02 20:51:00'),
(5, '14:59:00', '15:59:00', 'Sunday', 'Wednesday', '20', 1, 2, 1, '2026-06-02 20:51:00', '2026-06-02 20:51:00');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `car_model_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plate_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `price_per_day` decimal(10,2) NOT NULL COMMENT 'for_egyptians',
  `price_per_day_foreign` decimal(10,2) NOT NULL COMMENT 'For foreigners'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `car_model_id`, `company_id`, `code`, `plate_number`, `status`, `created_at`, `updated_at`, `price_per_day`, `price_per_day_foreign`) VALUES
(1, 19, 1, '78980004627', '2210', 1, '2026-06-07 21:04:01', '2026-06-12 00:15:38', 3000.00, 160.00),
(2, 19, 1, '83583992129', '34234', 1, '2026-06-07 21:11:44', '2026-06-12 00:15:18', 1200.00, 100.00),
(3, 20, 1, '78384450658', '784646', 1, '2026-06-07 21:17:03', '2026-06-12 00:14:54', 2200.00, 140.00),
(4, 21, 1, '46485734057', '350668', 1, '2026-06-07 21:17:50', '2026-06-12 00:14:33', 1100.00, 100.00),
(5, 20, 1, '42850258267', '453534', 1, '2026-06-07 21:19:04', '2026-06-12 00:14:08', 2000.00, 150.00),
(7, 20, 1, '86253793971', 'eewer44', 1, '2026-06-07 21:22:21', '2026-06-12 00:13:53', 1500.00, 120.00),
(8, 20, 1, '81027242057', '897659', 1, '2026-06-08 23:24:53', '2026-06-12 00:13:17', 1200.00, 110.00),
(9, 21, 1, '30266364307', '56456', 1, '2026-06-09 00:16:25', '2026-06-17 18:46:23', 1050.00, 105.00);

-- --------------------------------------------------------

--
-- Table structure for table `car_drivers`
--

CREATE TABLE `car_drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `driver_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `national_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_drivers`
--

INSERT INTO `car_drivers` (`id`, `car_id`, `driver_name`, `driver_phone`, `national_id`, `status`, `created_at`, `updated_at`) VALUES
(8, 2, 'احمد', '01073392342', '01234567898473', 1, '2026-06-08 23:20:33', '2026-06-17 18:59:35'),
(11, 5, 'محمود', '754645345', '34534535', 1, '2026-06-09 00:16:50', '2026-06-17 18:56:41'),
(13, 2, 'وفا', '01073392353', '01234837198473', 1, '2026-06-09 00:29:32', '2026-06-17 18:59:34');

-- --------------------------------------------------------

--
-- Table structure for table `car_models`
--

CREATE TABLE `car_models` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chairs` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_models`
--

INSERT INTO `car_models` (`id`, `name`, `chairs`, `status`, `created_at`, `updated_at`) VALUES
(19, '{\"ar\":\"سيارة ملاكى\",\"en\":\"My angel car\"}', 4, 1, '2026-06-05 00:27:56', '2026-06-11 23:14:51'),
(20, '{\"ar\":\"سيارة مكريوباص\",\"en\":\"Microbus car\"}', 14, 1, '2026-06-05 00:28:06', '2026-06-11 23:15:16'),
(21, '{\"ar\":\"سيارة 7 راكب\",\"en\":\"7 seater car\"}', 7, 1, '2026-06-05 00:28:14', '2026-06-11 23:16:11');

-- --------------------------------------------------------

--
-- Table structure for table `car_reservations`
--

CREATE TABLE `car_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `from_city_id` bigint(20) UNSIGNED NOT NULL,
  `to_city_id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pickup_date` date NOT NULL,
  `return_date` date NOT NULL,
  `pickup_location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `return_location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passengers_count` bigint(20) UNSIGNED NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `vat` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL COMMENT 'total price after  vat',
  `days_count` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0 pending, 1 confirmed, 2 completed, 3 cancelled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_reservations`
--

INSERT INTO `car_reservations` (`id`, `user_id`, `car_id`, `from_city_id`, `to_city_id`, `driver_id`, `pickup_date`, `return_date`, `pickup_location`, `return_location`, `passengers_count`, `price_per_day`, `discount`, `vat`, `total_price`, `days_count`, `status`, `created_at`, `updated_at`) VALUES
(10, 41, 7, 3, 1, 8, '2026-06-12', '2026-06-20', '25.271304659476865,45.973761556305874', '24.153468106860146,47.33447968749998', 1, 1500.00, 32.00, 43.00, 1511.00, 2, 0, '2026-06-10 20:46:40', '2026-06-10 23:44:50'),
(11, 39, 4, 1, 2, 11, '2026-06-10', '2026-06-15', '25.334096684794456,47.28515625', '25.84439325019514,45.527228710937486', 2, 5000.00, 43.00, 434.00, 5391.00, 1, 3, '2026-06-10 23:51:32', '2026-06-10 23:58:33'),
(12, 21, 1, 3, 2, 13, '2026-06-12', '2026-06-15', '24.691142797621843,46.70001923828123', '24.32251944708024,45.85544526367186', 2, 3000.00, 200.00, 49.99, 8849.99, 3, 0, '2026-06-12 02:31:48', '2026-06-12 02:31:48'),
(13, 43, 9, 1, 3, 8, '2026-06-20', '2026-06-25', '25.08169137405309,46.359443066406236', '24.468223555089107,46.222113964843736', 2, 1050.00, 200.00, 150.00, 5200.00, 5, 0, '2026-06-17 18:55:27', '2026-06-17 18:55:27');

-- --------------------------------------------------------

--
-- Table structure for table `car_times`
--

CREATE TABLE `car_times` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from_time` time NOT NULL,
  `to_time` time NOT NULL,
  `from_day` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_day` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `status`, `country_id`, `location`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"شبين الكوم\",\"en\":\"Shebin El-Kom\"}', 1, 1, '30.555428425788588,31.009507622897825', '2026-02-25 15:55:24', '2026-06-07 02:42:59'),
(2, '{\"ar\":\"6أكتوبر\",\"en\":\"October 6\"}', 1, 1, '30.46796082473578,31.181395596322414', '2026-06-07 02:41:31', '2026-06-07 02:41:31'),
(3, '{\"ar\":\"بنها\",\"en\":\"Banha\"}', 1, 1, '30.46692979562594,31.185808181762695', '2026-06-07 02:48:46', '2026-06-07 02:48:46');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rule` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `image`, `vat`, `status`, `module_id`, `vendor_id`, `location`, `rule`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"Go Bus\",\"en\":\"Go Bus\"}', 'C:\\Users\\adel\\AppData\\Local\\Temp\\php4CDC.tmp', '3', 1, 2, 1, '30.487551141049483,30.97424961019555', 'نحترم خصوصيتك، ونلتزم بحماية بياناتك وفق سياسة الخصوصية الخاصة بنا.\r\n\r\nلا نشارك معلوماتك مع أطراف خارجية إلا بموافقتك أو كما يقتضي القانون.', '2026-02-25 16:32:32', '2026-06-04 02:00:24'),
(2, '{\"ar\":\"sallam bus\",\"en\":\"sallam bus\"}', 'C:\\Users\\adel\\AppData\\Local\\Temp\\phpAC0C.tmp', '5', 1, 2, 2, '30.462518778415056,30.936450081915645', 'يجب الالتزام بتعليمتنا', '2026-06-04 00:37:52', '2026-06-04 02:00:15');

-- --------------------------------------------------------

--
-- Table structure for table `company_situations`
--

CREATE TABLE `company_situations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_situations`
--

INSERT INTO `company_situations` (`id`, `company_id`, `city_id`, `name`, `location`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '{\"ar\":\"محطة 1\",\"en\":\"station\"}', '29.980794380692704,31.283979114684232', 1, '2026-02-25 17:06:23', '2026-02-25 17:06:23'),
(2, 1, 1, '{\"ar\":\"محطة 2\",\"en\":\"station 2\"}', '27.150967405869512,31.203717849334353', 1, '2026-02-25 17:09:46', '2026-02-25 17:09:46');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"مصر\",\"en\":\"Egypt\"}', 1, '2026-02-25 15:54:26', '2026-02-25 15:54:26');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from` date NOT NULL,
  `to` date NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `limit` int(11) NOT NULL,
  `used` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `value`, `from`, `to`, `module_id`, `limit`, `used`, `created_at`, `updated_at`) VALUES
(1, '93679550821', '10', '2026-03-11', '2026-03-31', 3, 50, 0, '2026-02-25 18:51:31', '2026-03-11 14:29:30'),
(3, '24038124524', '10', '2026-05-31', '2026-05-31', 3, 22, 0, '2026-05-31 23:55:46', '2026-05-31 23:55:46');

-- --------------------------------------------------------

--
-- Table structure for table `device_tokens`
--

CREATE TABLE `device_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_type` enum('android','ios','web') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `device_tokens`
--

INSERT INTO `device_tokens` (`id`, `user_id`, `token`, `device_type`, `created_at`, `updated_at`) VALUES
(4, 17, 'csvkOQTETauuiysmQ_XCiv:APA91bG6Jg5WOeUor4bt5REtrExTy6Mij8pGrclKm7iUxdlSMK7T3TkIJYCF4OcLxA1ICVWD-R2HJGbD-tY5_v3FPGkIeq6Je9sAiMtG26OFZvhqzwRKN0U', 'android', '2026-02-25 16:50:01', '2026-02-25 16:50:01'),
(9, 23, 'fhLL7C_dQ3WBSMCUV2Fhxr:APA91bEqNwmRvT2cejYYMWY6u-Rs2DPgI_5mljYdrWs-rPletE43RgC5ZZGT0Z5JERFstB4hVYfdTRJy9IU8vbXyQ0Nu7wt1jiB2n32-UZBk_xOE1yVhmGM', 'android', '2026-03-02 16:37:38', '2026-03-02 16:37:38'),
(17, 39, 'csvkOQTETauuiysmQ_XCiv:APA91bG6Jg5WOeUor4bt5REtrExTy6Mij8pGrclKm7iUxdlSMK7T3TkIJYCF4OcLxA1ICVWD-R2HJGbD-tY5_v3FPGkIeq6Je9sAiMtG26OFZvhqzwRKN0U', 'android', '2026-03-04 16:15:02', '2026-03-04 16:15:02'),
(20, 41, 'emVCWyelAEaHjKB6r-Fadc:APA91bHcJYNPX9Drf9pWS7NukqR7iR7MyMn1GoyTKUo2EowP4l_dJivESHMiy1vNtNuxRDkTcgSUbe6CHcDag-L54Me1o-qm_mIVNi8sbxe_fWfzzvXINnk', 'ios', '2026-03-07 04:23:55', '2026-03-07 04:23:55'),
(23, 42, 'eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3YxL3JlZ2lzdGVyIiwiaWF0Ijo', 'android', '2026-03-08 14:55:41', '2026-03-08 14:55:41'),
(24, 42, 'eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3YxL3JlZ2lzdGVyIiwiaWF0Ijo', 'android', '2026-03-08 15:22:24', '2026-03-08 15:22:24'),
(25, 42, 'eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3YxL3JlZ2lzdGVyIiwiaWF0Ijo', 'android', '2026-03-09 16:12:03', '2026-03-09 16:12:03'),
(26, 42, 'eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3YxL3JlZ2lzdGVyIiwiaWF0Ijo', 'android', '2026-03-10 15:11:55', '2026-03-10 15:11:55'),
(27, 42, 'eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3YxL3JlZ2lzdGVyIiwiaWF0Ijo', 'android', '2026-03-10 15:12:14', '2026-03-10 15:12:14'),
(28, 39, 'f6KYfNdaSzSU_bI_0Z8yu8:APA91bHrQNhhkn997TE3O073VVtEBlukLIyzRaYbBZWBMGz8QtezV5OxZd-jEdz_8Rxduh_7QNHj7mMgSfN0XJbwXhI0kH_tN4tB5FtWfI_KZqngEKKktJQ', 'android', '2026-03-10 15:54:07', '2026-03-10 15:54:07'),
(29, 39, 'f6KYfNdaSzSU_bI_0Z8yu8:APA91bHrQNhhkn997TE3O073VVtEBlukLIyzRaYbBZWBMGz8QtezV5OxZd-jEdz_8Rxduh_7QNHj7mMgSfN0XJbwXhI0kH_tN4tB5FtWfI_KZqngEKKktJQ', 'android', '2026-03-10 17:21:37', '2026-03-10 17:21:37'),
(30, 43, 'eRLbFnmsSmCXndKpPq8XtM:APA91bGvBWP71LdYaNRKLgzPX9u0kKv7RTOlt_DiH8vSNgHjvKGflYOhh1e1eRPk6ddGhz2u7rIQTP8dpIMI71sE4j25Im2aPzdB47L-2iNIdAQo5w4qfrE', 'android', '2026-03-10 17:24:56', '2026-03-10 17:24:56'),
(31, 44, 'cT0AniMUREq6od0wBKz4j5:APA91bHY04PkrAjCdvRDu1VSapT1RllC9ZZKaYcjtn8Z2RPSTWUuRWvRHAscHBPocTDGoKuV4128Bxtkjh6eG3WD7uoukIDNOOLB99hTdwIN-0MslIaIt1k', 'android', '2026-03-11 13:51:43', '2026-03-11 13:51:43'),
(32, 39, 'f6KYfNdaSzSU_bI_0Z8yu8:APA91bHrQNhhkn997TE3O073VVtEBlukLIyzRaYbBZWBMGz8QtezV5OxZd-jEdz_8Rxduh_7QNHj7mMgSfN0XJbwXhI0kH_tN4tB5FtWfI_KZqngEKKktJQ', 'android', '2026-03-11 14:24:08', '2026-03-11 14:24:08'),
(33, 42, 'eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3YxL3JlZ2lzdGVyIiwiaWF0Ijo', 'android', '2026-03-11 17:48:59', '2026-03-11 17:48:59'),
(34, 42, 'eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3YxL3JlZ2lzdGVyIiwiaWF0Ijo', 'android', '2026-03-18 17:16:16', '2026-03-18 17:16:16');

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `type` tinyint(1) NOT NULL COMMENT '0 for room 1 for lodge',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `name`, `image`, `status`, `type`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"موقف\",\"en\":\"parking\"}', 'storage/Facility/96321772010526.webp', 1, 1, '2026-02-25 16:08:46', '2026-02-25 16:08:46'),
(2, '{\"ar\":\"حمام سباحة\",\"en\":\"Pool\"}', 'storage/Facility/4321772010556.webp', 1, 1, '2026-02-25 16:09:16', '2026-02-25 16:09:16'),
(3, '{\"ar\":\"انترنت\",\"en\":\"wifi\"}', 'storage/Facility/29411772010587.webp', 1, 0, '2026-02-25 16:09:47', '2026-02-25 16:09:47'),
(4, '{\"ar\":\"حمام سباحة\",\"en\":\"pool\"}', 'storage/Facility/93961772010611.webp', 1, 0, '2026-02-25 16:10:11', '2026-06-01 20:22:58'),
(5, '{\"ar\":\"مطعم\",\"en\":\"Resturant\"}', 'storage/Facility/12571772010646.webp', 1, 1, '2026-02-25 16:10:46', '2026-02-25 16:10:46');

-- --------------------------------------------------------

--
-- Table structure for table `favs`
--

CREATE TABLE `favs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favs`
--

INSERT INTO `favs` (`id`, `user_id`, `module_id`, `model_type`, `model_id`, `created_at`, `updated_at`) VALUES
(4, 39, 3, 'App\\Models\\Restaurant', 2, '2026-03-08 15:00:07', '2026-03-08 15:00:07'),
(5, 44, 4, 'App\\Models\\Organization', 1, '2026-03-11 14:01:45', '2026-03-11 14:01:45');

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `key`, `value`, `vendor_id`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'canCancel', '7', NULL, 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(2, 'loyalty_points', '7', NULL, 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(3, 'point_value', '7', NULL, 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(4, 'double_trip_discount', '7', NULL, 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(5, 'development_mode', 'true', NULL, 'admin', '2026-02-25 08:44:36', '2026-03-11 14:49:34'),
(6, 'app_mentainance', 'true', NULL, 'admin', '2026-02-25 08:44:36', '2026-06-02 01:15:43'),
(7, 'android_app_version', '1.0.0', NULL, 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(8, 'ios_app_version', '1.0.0', NULL, 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(14, 'fav_icon', 'storage/uploads/settings/58361773489633.webp', NULL, 'admin', '2026-02-25 08:44:36', '2026-03-14 18:00:33'),
(15, 'logo', 'storage/uploads/settings/24401773489633.webp', NULL, 'admin', '2026-02-25 08:44:36', '2026-03-14 18:00:33'),
(16, 'loader', 'storage/uploads/settings/42341773489633.webp', NULL, 'admin', '2026-02-25 08:44:36', '2026-03-14 18:00:33'),
(57, 'vat_module_1', '14', NULL, 'admin', '2026-06-02 01:15:43', '2026-06-02 01:15:43'),
(58, 'vat_module_2', '14', NULL, 'admin', '2026-06-02 01:15:43', '2026-06-02 01:15:43'),
(59, 'vat_module_3', '14', NULL, 'admin', '2026-06-02 01:15:43', '2026-06-02 01:15:43'),
(60, 'vat_module_4', '14', NULL, 'admin', '2026-06-02 01:15:43', '2026-06-02 01:15:43'),
(61, 'vat_module_6', '14', NULL, 'admin', '2026-06-02 01:15:43', '2026-06-02 01:15:43');

-- --------------------------------------------------------

--
-- Table structure for table `lodges`
--

CREATE TABLE `lodges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `stars` tinyint(4) NOT NULL DEFAULT '1' COMMENT 'from 1 to 5',
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `place_id` bigint(20) UNSIGNED NOT NULL,
  `vat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lodge_rules`
--

CREATE TABLE `lodge_rules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lodge_id` bigint(20) UNSIGNED NOT NULL,
  `check_in_from` time DEFAULT NULL,
  `check_in_to` time DEFAULT NULL,
  `check_out_from` time DEFAULT NULL,
  `check_out_to` time DEFAULT NULL,
  `rule` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelable_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `image`, `modelable_type`, `modelable_id`, `created_at`, `updated_at`) VALUES
(5, 'storage/uploads/sub_service/cCIsXDj1H9Q8AN5GQzWNraRhrHLcGchgZ644vJlX.png', 'App\\Models\\SubService', 2, '2026-03-08 19:11:10', '2026-03-08 19:11:10'),
(6, 'storage/uploads/sub_service/BfmVbK2HFULtluqtaMLLW8ULmFvdTJ4L2tY1Jntq.png', 'App\\Models\\SubService', 2, '2026-03-08 19:11:10', '2026-03-08 19:11:10'),
(7, 'storage/uploads/sub_service/u6BaxzDUTMY39Bg6kTYEtPDEM3EK5AUEKrYJaECD.png', 'App\\Models\\SubService', 2, '2026-03-08 19:11:10', '2026-03-08 19:11:10'),
(8, 'storage/Restaurant/79101773215785.webp', 'App\\Models\\Restaurant', 2, '2026-03-11 13:56:25', '2026-03-11 13:56:25'),
(9, 'storage/Restaurant/64671773215785.webp', 'App\\Models\\Restaurant', 2, '2026-03-11 13:56:25', '2026-03-11 13:56:25'),
(11, 'storage/uploads/lodges/UoGnc4zjtcvzF6Lm4T94P37NhqUvOAqfwGzlDw8c.jpg', 'App\\Models\\Organization', 1, '2026-03-11 14:05:10', '2026-03-11 14:05:10'),
(13, 'storage/uploads/lodges/qaai0LIz6eezbbnMh4xBwtHi06XUmv3xrBAq6pHz.jpg', 'App\\Models\\Lodge', 1, '2026-03-11 18:00:37', '2026-03-11 18:00:37'),
(14, 'storage/uploads/sub_service/px819aEIdz7cIkKACIPDvJU5vLksCetC2rpsRa3z.jpg', 'App\\Models\\SubService', 1, '2026-03-11 18:06:15', '2026-03-11 18:06:15');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2022_03_20_123415_create_admins_table', 1),
(3, '2024_01_02_225907_create_phones_table', 1),
(4, '2024_11_22_115540_create_way_service_categories_table', 1),
(5, '2024_12_22_100759_create_user_mails_table', 1),
(6, '2024_12_22_231504_create_modules_table', 1),
(7, '2024_12_23_005017_create_vendors_table', 1),
(8, '2024_12_23_185931_create_users_table', 1),
(9, '2024_12_23_214211_create_device_tokens_table', 1),
(10, '2024_12_23_224351_create_notifications_table', 1),
(11, '2024_12_23_225006_create_general_settings_table', 1),
(12, '2024_12_23_231506_create_contact_us_table', 1),
(13, '2024_12_25_000820_create_countries_table', 1),
(14, '2024_12_25_002911_create_coupons_table', 1),
(15, '2024_12_25_005821_create_cities_table', 1),
(16, '2024_12_25_231033_create_places_table', 1),
(17, '2024_12_26_212657_create_rates_table', 1),
(18, '2024_12_26_222055_create_rate_details_table', 1),
(19, '2024_12_26_222530_create_favs_table', 1),
(20, '2024_12_26_223608_create_lodges_table', 1),
(21, '2024_12_26_230742_create_lodge_rules_table', 1),
(22, '2024_12_26_231851_create_facilities_table', 1),
(23, '2024_12_26_232300_create_model_facilities_table', 1),
(24, '2024_12_26_233022_create_rooms_table', 1),
(25, '2024_12_26_234301_create_packages_table', 1),
(26, '2024_12_26_234302_create_vendor_offer_packages_table', 1),
(27, '2024_12_26_234303_create_offers_table', 1),
(28, '2024_12_26_234400_create_room_reservations_table', 1),
(29, '2024_12_26_235853_create_room_reservation_details_table', 1),
(30, '2024_12_27_000550_create_companies_table', 1),
(31, '2024_12_27_003701_create_company_situations_table', 1),
(32, '2024_12_27_010330_create_bus_models_table', 1),
(33, '2024_12_27_010331_create_buses_table', 1),
(34, '2024_12_27_010801_create_bus_chairs_table', 1),
(35, '2024_12_27_011629_create_bus_times_table', 1),
(36, '2024_12_27_012253_create_bus_drivers_table', 1),
(37, '2024_12_27_012645_create_bus_reservations_table', 1),
(38, '2024_12_27_013319_create_ways_table', 1),
(39, '2024_12_27_013725_create_organizations_table', 1),
(40, '2024_12_27_014027_create_way_services_table', 1),
(41, '2024_12_27_014403_create_restaurant_categories_table', 1),
(42, '2024_12_27_014713_create_restaurants_table', 1),
(43, '2024_12_27_020135_create_restaurant_hours_table', 1),
(44, '2024_12_27_020443_create_restaurant_menu_categories_table', 1),
(45, '2024_12_27_020621_create_restaurant_menus_table', 1),
(46, '2024_12_27_021854_create_restaurant_reservations_table', 1),
(47, '2024_12_27_022557_create_restaurant_reservation_details_table', 1),
(48, '2024_12_29_192642_create_services_table', 1),
(49, '2024_12_29_192920_create_sub_services_table', 1),
(50, '2024_12_29_193332_create_media_table', 1),
(51, '2025_01_02_004114_create_suitcases_table', 1),
(52, '2025_01_20_233101_create_reservation_payments_table', 1),
(53, '2025_01_20_233217_create_payment_logs_table', 1),
(54, '2025_01_27_230847_create_vendor_modules_table', 1),
(55, '2025_01_29_095957_create_bus_reservation_details_table', 1),
(56, '2025_03_19_100250_create_organization_reservations_table', 1),
(57, '2025_03_23_132921_create_organization_hours_table', 1),
(58, '2025_04_15_094915_create_point_histories_table', 1),
(59, '2025_04_24_101046_create_payment_methods_table', 1),
(60, '2025_04_24_111123_create_withdraw_points_table', 1),
(61, '2025_07_24_145414_create_other_apps_table', 1),
(62, '2025_07_28_164313_create_suitcaste_trip_dates_table', 1),
(63, '2025_07_29_122147_create_suitcase_reservations_table', 1),
(64, '2025_09_02_143310_add_column_bus_time_id_to_bus_reservations_table', 1),
(65, '2025_09_07_161944_add_columns_to_admins_table', 1),
(66, '2025_09_07_162138_add_columns_to_vendors_table', 1),
(67, '2026_02_25_095501_add_phone_to_user_emails_table', 1),
(68, '2026_02_25_095744_add_phone_to_user_table', 1),
(69, '2026_02_25_102000_refactor_auth_comprehensive', 1),
(70, '2026_02_25_110000_cleanup_phone_model_table', 1),
(71, '2027_07_28_112918_create_permission_tables', 1),
(72, '2026_02_25_114500_drop_unique_email_verify_from_users', 2),
(73, '2026_02_25_131000_make_otp_columns_nullable_in_user_mails', 3),
(74, '2026_02_25_134747_make_otp_nullable_in_user_mails', 3),
(75, '2026_03_09_000001_add_web_to_device_type_in_device_tokens_table', 3),
(76, '2026_03_30_092008_drop_location_from_countries_table', 3),
(77, '2026_06_04_100048_create_car_models_table', 3),
(78, '2024_12_27_010330_create_car_models_table', 4),
(79, '2024_12_27_010332_create_cars_table', 5),
(80, '2024_12_27_010802_create_car_chairs_table', 6),
(81, '2024_12_27_011630_create_car_times_table', 6),
(82, '2024_12_27_012254_create_car_drivers_table', 6),
(83, '2024_12_27_012646_create_car_reservations_table', 6),
(84, '2025_01_29_095958_create_car_reservation_details_table', 7),
(85, '2026_06_09_113144_remove_car_id_from_car_chairs_table', 8),
(86, '2026_06_09_114244_remove_car_chair_id_from_car_reservation_details_table', 9),
(87, '2026_06_09_145454_remove_reference_id_from_car_reservations_table', 10),
(88, '2026_06_09_152645_remove_pickup_time_id_from_car_reservations_table', 11),
(89, '2026_06_09_153008_remove_return_time_id_from_car_reservations_table', 12),
(90, '2026_06_11_120905_add_price_per_day_to_car_models_table', 13),
(91, '2026_06_11_124156_add_price_per_day_to_car_models_table', 14),
(92, '2026_06_11_143429_add_price_per_day_to_cars_table', 15),
(93, '2026_06_11_144547_add_price_per_day_to_cars_table', 16);

-- --------------------------------------------------------

--
-- Table structure for table `model_facilities`
--

CREATE TABLE `model_facilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `facility_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_facilities`
--

INSERT INTO `model_facilities` (`id`, `facility_id`, `model_type`, `model_id`, `created_at`, `updated_at`) VALUES
(3, 4, 'App\\Models\\Room', '1', '2026-02-25 16:51:32', '2026-02-25 16:51:32'),
(4, 3, 'App\\Models\\Room', '1', '2026-02-25 16:51:32', '2026-02-25 16:51:32'),
(5, 3, 'App\\Models\\Room', '2', '2026-02-25 16:52:07', '2026-02-25 16:52:07'),
(6, 3, 'App\\Models\\Room', '3', '2026-02-25 16:52:36', '2026-02-25 16:52:36'),
(7, 4, 'App\\Models\\Room', '4', '2026-02-25 16:53:03', '2026-02-25 16:53:03'),
(8, 3, 'App\\Models\\Room', '4', '2026-02-25 16:53:03', '2026-02-25 16:53:03'),
(11, 5, 'App\\Models\\Lodge', '1', '2026-03-11 18:00:37', '2026-03-11 18:00:37'),
(12, 1, 'App\\Models\\Lodge', '1', '2026-03-11 18:00:37', '2026-03-11 18:00:37');

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\Admin', 1),
(1, 'App\\Models\\Admin', 2);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` tinyint(4) NOT NULL COMMENT '0 for residence 1 for transportation  2  for restaurant  3 entertainment 4 other',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `name`, `image`, `type`, `created_at`, `updated_at`) VALUES
(2, '{\"en\":\"Transportation\",\"ar\":\"\\u0627\\u0644\\u0645\\u0648\\u0627\\u0635\\u0644\\u0627\\u062a\"}', 'modules/transportation.jpg', 1, '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(3, '{\"en\":\"Restaurant\",\"ar\":\"\\u0627\\u0644\\u0645\\u0637\\u0627\\u0639\\u0645\"}', 'modules/restaurant.jpg', 2, '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(4, '{\"en\":\"Entertainment\",\"ar\":\"\\u0627\\u0644\\u062a\\u0631\\u0641\\u064a\\u0647\"}', 'modules/entertainment.jpg', 3, '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(5, '{\"en\":\"Other\",\"ar\":\"\\u0627\\u062e\\u0631\\u064a\"}', 'modules/other.jpg', 5, '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(6, '{\"en\":\"suitcase\",\"ar\":\"\\u062d\\u0642\\u0627\\u0626\\u0628\"}', 'modules/5785142900298991580.jpg', 4, '2026-02-25 08:44:36', '2026-02-25 08:44:36');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seen` tinyint(1) NOT NULL DEFAULT '0',
  `module_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED NOT NULL,
  `reference_table` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `from` date NOT NULL,
  `to` date NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `discount` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_offer_package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `image`, `title`, `description`, `from`, `to`, `vendor_id`, `discount`, `status`, `model_type`, `model_id`, `vendor_offer_package_id`, `created_at`, `updated_at`) VALUES
(1, 'storage/offer/4531773222193.webp', '{\"ar\":\"اعلان جديد\",\"en\":\"new ads\"}', '{\"ar\":\"new ads\",\"en\":\"new ads\"}', '2026-03-01', '2026-03-31', 1, 5, 1, 'App\\Models\\Lodge', 1, 3, '2026-03-11 15:43:13', '2026-03-18 14:46:02'),
(2, 'storage/offer/15031773831216.webp', '{\"ar\":\"الاعلان التاني بتاع المواصلات\",\"en\":\"the second e3lan for mowasalat\"}', '{\"ar\":\"الاعلان التاني بتاع المواصلات\",\"en\":\"the second e3lan for mowasalat\"}', '2026-03-01', '2026-03-31', 1, 20, 1, 'App\\Models\\Company', 1, 3, '2026-03-18 16:53:36', '2026-03-18 16:53:36'),
(3, 'storage/offer/5771773831303.webp', '{\"ar\":\"الاعلان التاني بتاع المطاعم\",\"en\":\"the second e3lan for restaurant\"}', '{\"ar\":\"الاعلان التاني بتاع المطاعم\",\"en\":\"the second e3lan for restaurant\"}', '2026-03-01', '2026-03-31', 1, 50, 1, 'App\\Models\\Restaurant', 2, 3, '2026-03-18 16:55:03', '2026-03-18 16:55:03'),
(4, 'storage/offer/33191773831370.webp', '{\"ar\":\"الاعلان التاني بتاع الترفيه\",\"en\":\"the second e3lan for entertainment\"}', '{\"ar\":\"الاعلان التاني بتاع الترفيه\",\"en\":\"the second e3lan for entertainment\"}', '2026-03-01', '2026-05-31', 1, 50, 1, 'App\\Models\\Organization', 1, 3, '2026-03-18 16:56:10', '2026-03-18 16:56:10');

-- --------------------------------------------------------

--
-- Table structure for table `organizations`
--

CREATE TABLE `organizations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vat` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rule` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `way_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organizations`
--

INSERT INTO `organizations` (`id`, `name`, `location`, `phone`, `whatsapp`, `about`, `logo`, `vat`, `rule`, `vendor_id`, `way_id`, `status`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"شركة سيكرت ترافيل\",\"en\":\"Secret Travel Company\"}', '29.834954867058872,31.534830024933733', '01000000000', '01000000000', '{\"ar\":\"جهة تعمل في مجال تنظيم وتقديم خدمات وأنشطة ترفيهية متعددة تهدف إلى توفير تجارب ممتعة ومميزة للجمهور. قد تكون هذه الشركات صغيرة محلية أو كبيرة متعددة الأنشطة، وتتنوع خدماتها بحسب رؤيتها والسوق المستهدف.\"}', 'storage/Organization/6001773216348.webp', '5', 'نحترم خصوصيتك، ونلتزم بحماية بياناتك وفق سياسة الخصوصية الخاصة بنا.\r\n\r\nلا نشارك معلوماتك مع أطراف خارجية إلا بموافقتك أو كما يقتضي القانون.', 1, 2, 1, '2026-02-25 16:40:57', '2026-03-11 14:05:48');

-- --------------------------------------------------------

--
-- Table structure for table `organization_hours`
--

CREATE TABLE `organization_hours` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` bigint(20) UNSIGNED NOT NULL,
  `from` time NOT NULL,
  `to` time NOT NULL,
  `fromDay` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `toDay` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organization_hours`
--

INSERT INTO `organization_hours` (`id`, `organization_id`, `from`, `to`, `fromDay`, `toDay`, `created_at`, `updated_at`) VALUES
(1, 1, '12:34:00', '13:55:00', 'Saturday', 'Tuesday', '2026-02-25 16:54:44', '2026-02-25 16:54:44');

-- --------------------------------------------------------

--
-- Table structure for table `organization_reservations`
--

CREATE TABLE `organization_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `way_service_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `client_count` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'total price of the reservation',
  `discount` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_price_after_vat` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'total price of the reservation after adding vat',
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `process` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0 for pending 1 for processed 2 for completed 3 for cancelled',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organization_reservations`
--

INSERT INTO `organization_reservations` (`id`, `way_service_id`, `date`, `client_count`, `user_name`, `user_phone`, `total_price`, `discount`, `total_price_after_vat`, `user_id`, `process`, `cancelled_at`, `created_at`, `updated_at`) VALUES
(3, 1, '2026-03-08', '1', 'fdf', '1027639683', '228', NULL, '228', 39, 0, NULL, '2026-03-08 15:02:03', '2026-03-08 15:02:03'),
(4, 1, '2026-03-11', '1', 'kjn kkmk', '1021465475', '228', NULL, '228', 39, 0, NULL, '2026-03-08 18:56:37', '2026-03-08 18:56:37'),
(5, 1, '2026-03-11', '1', 'ttt', '1050862536', '228', NULL, '228', 44, 0, NULL, '2026-03-11 14:06:46', '2026-03-11 14:06:46');

-- --------------------------------------------------------

--
-- Table structure for table `other_apps`
--

CREATE TABLE `other_apps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `android_url` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ios_url` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `offer_count` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int(11) NOT NULL,
  `discount` int(11) DEFAULT NULL,
  `period` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `offer_count`, `price`, `discount`, `period`, `status`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"باقة جديدة\",\"en\":\"New Package\"}', '5', 50, 10, 7, 1, '2026-02-25 16:20:14', '2026-03-11 14:33:50');

-- --------------------------------------------------------

--
-- Table structure for table `payment_logs`
--

CREATE TABLE `payment_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_reservation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `log` longtext COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 for failed 1 for success',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_logs`
--

INSERT INTO `payment_logs` (`id`, `payment_reservation_id`, `log`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, '{\"id\":421235727,\"pending\":false,\"amount_cents\":4680,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478758996,\"created_at\":\"2026-03-02T12:45:53.230462\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":4680,\"shipping_data\":{\"id\":230339007,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478758996,\"order\":478758996},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":4680,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2TUNVWk9vVFVSUC93SnJqT2FIOURmdz09X3ZZWlpjR2VGVlpnSE5rYkJsYWdlaUE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T12:46:07.726285\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":4680,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":4680,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T10:46:30.030691\",\"migs_order\":{\"id\":\"478758996\",\"amount\":46.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421235727_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T10:46:22.829Z\",\"merchantAmount\":46.8,\"lastUpdatedTime\":\"2026-03-02T10:46:29.812Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":46.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":46.8},\"order_info\":\"478758996\",\"receipt_no\":\"606110224950\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"224950\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":46.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421235727\",\"migs_transaction\":{\"id\":\"421235727\",\"stan\":\"224950\",\"type\":\"PAYMENT\",\"amount\":46.8,\"source\":\"INTERNET\",\"receipt\":\"606110224950\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0505\",\"reference\":\"_421235727\",\"authorizationCode\":\"224950\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":46.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772451954,\"extra\":{\"accept_order_id\":478758996,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478758996,\"created_by\":null,\"is_partner\":false,\"amount_cents\":4680,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pRMk9EQXNJbU4xY25KbGJtTjVJam9pUlVkUUlpd2lhVzUwWldkeVlYUnBiMjVmYVdRaU9qUTVNREk0TkRJc0ltOXlaR1Z5WDJsa0lqbzBOemczTlRnNU9UWXNJbUpwYkd4cGJtZGZaR0YwWVNJNmV5Sm1hWEp6ZEY5dVlXMWxJam9pVGtFaUxDSnNZWE4wWDI1aGJXVWlPaUpPUVNJc0luTjBjbVZsZENJNklrNUJJaXdpWW5WcGJHUnBibWNpT2lKT1FTSXNJbVpzYjI5eUlqb2lUa0VpTENKaGNHRnlkRzFsYm5RaU9pSk9RU0lzSW1OcGRIa2lPaUpPUVNJc0luTjBZWFJsSWpvaVRrRWlMQ0pqYjNWdWRISjVJam9pVGtFaUxDSmxiV0ZwYkNJNklrNUJRRTVCTG1OdmJTSXNJbkJvYjI1bFgyNTFiV0psY2lJNklrNUJJaXdpY0c5emRHRnNYMk52WkdVaU9pSk9RU0lzSW1WNGRISmhYMlJsYzJOeWFYQjBhVzl1SWpvaVRrRWlmU3dpYkc5amExOXZjbVJsY2w5M2FHVnVYM0JoYVdRaU9tWmhiSE5sTENKbGVIUnlZU0k2ZXlKaFkyTmxjSFJmYjNKa1pYSmZhV1FpT2pRM09EYzFPRGs1Tml3aWJXVnlZMmhoYm5SZmIzSmtaWEpmYVdRaU9tNTFiR3g5TENKemFXNW5iR1ZmY0dGNWJXVnVkRjloZEhSbGJYQjBJanBtWVd4elpTd2lZM0psWVhSbFpGOWllU0k2Ym5Wc2JDd2lhWE5mY0dGeWRHNWxjaUk2Wm1Gc2MyVXNJbTVsZUhSZmNHRjViV1Z1ZEY5cGJuUmxiblJwYjI0aU9pSndhVjkwWlhOMFh6VXpPV1ppTlRkbU5UZG1PVFJqTm1aaE5qa3laVGsxT1dJNE9UTXdNV0ZqSWl3aVpYaHdJam94TnpjeU5EVXhPVFUwZlEuSlhJQmw2NzZxSXloczNTb1ppYUhwMGZwNmE1MHN1OUhjS3AtaExWY29RYmptTTExSWxxeU16WkJTVnFmdVZVdno4WGt1dzdJV0x5d0dUR0RJMFdFRnc=&trx_id=421235727\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_539fb57f57f94c6fa692e959b89301ac\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T12:46:30.042912\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_56e03332fc535681bd1c23227ba392a4\"}', 1, '2026-03-02 17:46:33', '2026-03-02 17:46:33'),
(2, 4, '{\"id\":421235727,\"pending\":false,\"amount_cents\":4680,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478758996,\"created_at\":\"2026-03-02T12:45:53.230462\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":4680,\"shipping_data\":{\"id\":230339007,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478758996,\"order\":478758996},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":4680,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2TUNVWk9vVFVSUC93SnJqT2FIOURmdz09X3ZZWlpjR2VGVlpnSE5rYkJsYWdlaUE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T12:46:07.726285\",\"transaction_processed_callback_responses\":[{\"response\":\"txn_callback: exception [TXNCALLBACK] [TXN:421235727] RESPONSE_NOT_OK traceback Traceback (most recent call last):\\n  File \\\"\\/trp\\/rock\\/paper\\/araxys\\/paymob_accept\\/.\\/payment_methods\\/celery_tasks\\/transaction_callback.py\\\", line 706, in invoke_transaction_callback\\n    return transaction_callback_actual(notif)\\n  File \\\"\\/usr\\/lib\\/python3.9\\/contextlib.py\\\", line 79, in inner\\n    return func(*args, **kwds)\\n  File \\\"\\/trp\\/rock\\/paper\\/araxys\\/paymob_accept\\/.\\/payment_methods\\/celery_tasks\\/transaction_callback.py\\\", line 686, in transaction_callback_actual\\n    raise Exception(message)\\nException: [TXNCALLBACK] [TXN:421235727] RESPONSE_NOT_OK\\n\",\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-02T12:46:34.963117\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":4680,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":4680,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T10:46:30.030691\",\"migs_order\":{\"id\":\"478758996\",\"amount\":46.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421235727_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T10:46:22.829Z\",\"merchantAmount\":46.8,\"lastUpdatedTime\":\"2026-03-02T10:46:29.812Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":46.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":46.8},\"order_info\":\"478758996\",\"receipt_no\":\"606110224950\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"224950\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":46.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421235727\",\"migs_transaction\":{\"id\":\"421235727\",\"stan\":\"224950\",\"type\":\"PAYMENT\",\"amount\":46.8,\"source\":\"INTERNET\",\"receipt\":\"606110224950\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0505\",\"reference\":\"_421235727\",\"authorizationCode\":\"224950\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":46.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772451954,\"extra\":{\"accept_order_id\":478758996,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478758996,\"created_by\":null,\"is_partner\":false,\"amount_cents\":4680,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pRMk9EQXNJbU4xY25KbGJtTjVJam9pUlVkUUlpd2lhVzUwWldkeVlYUnBiMjVmYVdRaU9qUTVNREk0TkRJc0ltOXlaR1Z5WDJsa0lqbzBOemczTlRnNU9UWXNJbUpwYkd4cGJtZGZaR0YwWVNJNmV5Sm1hWEp6ZEY5dVlXMWxJam9pVGtFaUxDSnNZWE4wWDI1aGJXVWlPaUpPUVNJc0luTjBjbVZsZENJNklrNUJJaXdpWW5WcGJHUnBibWNpT2lKT1FTSXNJbVpzYjI5eUlqb2lUa0VpTENKaGNHRnlkRzFsYm5RaU9pSk9RU0lzSW1OcGRIa2lPaUpPUVNJc0luTjBZWFJsSWpvaVRrRWlMQ0pqYjNWdWRISjVJam9pVGtFaUxDSmxiV0ZwYkNJNklrNUJRRTVCTG1OdmJTSXNJbkJvYjI1bFgyNTFiV0psY2lJNklrNUJJaXdpY0c5emRHRnNYMk52WkdVaU9pSk9RU0lzSW1WNGRISmhYMlJsYzJOeWFYQjBhVzl1SWpvaVRrRWlmU3dpYkc5amExOXZjbVJsY2w5M2FHVnVYM0JoYVdRaU9tWmhiSE5sTENKbGVIUnlZU0k2ZXlKaFkyTmxjSFJmYjNKa1pYSmZhV1FpT2pRM09EYzFPRGs1Tml3aWJXVnlZMmhoYm5SZmIzSmtaWEpmYVdRaU9tNTFiR3g5TENKemFXNW5iR1ZmY0dGNWJXVnVkRjloZEhSbGJYQjBJanBtWVd4elpTd2lZM0psWVhSbFpGOWllU0k2Ym5Wc2JDd2lhWE5mY0dGeWRHNWxjaUk2Wm1Gc2MyVXNJbTVsZUhSZmNHRjViV1Z1ZEY5cGJuUmxiblJwYjI0aU9pSndhVjkwWlhOMFh6VXpPV1ppTlRkbU5UZG1PVFJqTm1aaE5qa3laVGsxT1dJNE9UTXdNV0ZqSWl3aVpYaHdJam94TnpjeU5EVXhPVFUwZlEuSlhJQmw2NzZxSXloczNTb1ppYUhwMGZwNmE1MHN1OUhjS3AtaExWY29RYmptTTExSWxxeU16WkJTVnFmdVZVdno4WGt1dzdJV0x5d0dUR0RJMFdFRnc=&trx_id=421235727\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_539fb57f57f94c6fa692e959b89301ac\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T12:46:34.963383\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_56e03332fc535681bd1c23227ba392a4\"}', 1, '2026-03-02 17:46:38', '2026-03-02 17:46:38'),
(3, 4, '{\"id\":421235727,\"pending\":false,\"amount_cents\":4680,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478758996,\"created_at\":\"2026-03-02T12:45:53.230462\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":4680,\"shipping_data\":{\"id\":230339007,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478758996,\"order\":478758996},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":4680,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2TUNVWk9vVFVSUC93SnJqT2FIOURmdz09X3ZZWlpjR2VGVlpnSE5rYkJsYWdlaUE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T12:46:07.726285\",\"transaction_processed_callback_responses\":[{\"response\":\"txn_callback: exception [TXNCALLBACK] [TXN:421235727] RESPONSE_NOT_OK traceback Traceback (most recent call last):\\n  File \\\"\\/trp\\/rock\\/paper\\/araxys\\/paymob_accept\\/.\\/payment_methods\\/celery_tasks\\/transaction_callback.py\\\", line 706, in invoke_transaction_callback\\n    return transaction_callback_actual(notif)\\n  File \\\"\\/usr\\/lib\\/python3.9\\/contextlib.py\\\", line 79, in inner\\n    return func(*args, **kwds)\\n  File \\\"\\/trp\\/rock\\/paper\\/araxys\\/paymob_accept\\/.\\/payment_methods\\/celery_tasks\\/transaction_callback.py\\\", line 686, in transaction_callback_actual\\n    raise Exception(message)\\nException: [TXNCALLBACK] [TXN:421235727] RESPONSE_NOT_OK\\n\",\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-02T12:46:34.963117\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":4680,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":4680,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T10:46:30.030691\",\"migs_order\":{\"id\":\"478758996\",\"amount\":46.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421235727_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T10:46:22.829Z\",\"merchantAmount\":46.8,\"lastUpdatedTime\":\"2026-03-02T10:46:29.812Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":46.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":46.8},\"order_info\":\"478758996\",\"receipt_no\":\"606110224950\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"224950\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":46.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421235727\",\"migs_transaction\":{\"id\":\"421235727\",\"stan\":\"224950\",\"type\":\"PAYMENT\",\"amount\":46.8,\"source\":\"INTERNET\",\"receipt\":\"606110224950\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0505\",\"reference\":\"_421235727\",\"authorizationCode\":\"224950\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":46.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772451954,\"extra\":{\"accept_order_id\":478758996,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478758996,\"created_by\":null,\"is_partner\":false,\"amount_cents\":4680,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pRMk9EQXNJbU4xY25KbGJtTjVJam9pUlVkUUlpd2lhVzUwWldkeVlYUnBiMjVmYVdRaU9qUTVNREk0TkRJc0ltOXlaR1Z5WDJsa0lqbzBOemczTlRnNU9UWXNJbUpwYkd4cGJtZGZaR0YwWVNJNmV5Sm1hWEp6ZEY5dVlXMWxJam9pVGtFaUxDSnNZWE4wWDI1aGJXVWlPaUpPUVNJc0luTjBjbVZsZENJNklrNUJJaXdpWW5WcGJHUnBibWNpT2lKT1FTSXNJbVpzYjI5eUlqb2lUa0VpTENKaGNHRnlkRzFsYm5RaU9pSk9RU0lzSW1OcGRIa2lPaUpPUVNJc0luTjBZWFJsSWpvaVRrRWlMQ0pqYjNWdWRISjVJam9pVGtFaUxDSmxiV0ZwYkNJNklrNUJRRTVCTG1OdmJTSXNJbkJvYjI1bFgyNTFiV0psY2lJNklrNUJJaXdpY0c5emRHRnNYMk52WkdVaU9pSk9RU0lzSW1WNGRISmhYMlJsYzJOeWFYQjBhVzl1SWpvaVRrRWlmU3dpYkc5amExOXZjbVJsY2w5M2FHVnVYM0JoYVdRaU9tWmhiSE5sTENKbGVIUnlZU0k2ZXlKaFkyTmxjSFJmYjNKa1pYSmZhV1FpT2pRM09EYzFPRGs1Tml3aWJXVnlZMmhoYm5SZmIzSmtaWEpmYVdRaU9tNTFiR3g5TENKemFXNW5iR1ZmY0dGNWJXVnVkRjloZEhSbGJYQjBJanBtWVd4elpTd2lZM0psWVhSbFpGOWllU0k2Ym5Wc2JDd2lhWE5mY0dGeWRHNWxjaUk2Wm1Gc2MyVXNJbTVsZUhSZmNHRjViV1Z1ZEY5cGJuUmxiblJwYjI0aU9pSndhVjkwWlhOMFh6VXpPV1ppTlRkbU5UZG1PVFJqTm1aaE5qa3laVGsxT1dJNE9UTXdNV0ZqSWl3aVpYaHdJam94TnpjeU5EVXhPVFUwZlEuSlhJQmw2NzZxSXloczNTb1ppYUhwMGZwNmE1MHN1OUhjS3AtaExWY29RYmptTTExSWxxeU16WkJTVnFmdVZVdno4WGt1dzdJV0x5d0dUR0RJMFdFRnc=&trx_id=421235727\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_539fb57f57f94c6fa692e959b89301ac\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T12:46:34.963383\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_56e03332fc535681bd1c23227ba392a4\"}', 1, '2026-03-02 17:47:36', '2026-03-02 17:47:36'),
(4, 6, '{\"id\":421250951,\"pending\":false,\"amount_cents\":38080,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478776652,\"created_at\":\"2026-03-02T13:19:42.693983\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":38080,\"shipping_data\":{\"id\":230348265,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478776652,\"order\":478776652},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":38080,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2bXB6dlJBaTdQVmI2WTJJL1pkb1pVUT09X3pHeDd5cmQ4NnM1cHJ1QWozcTV2cXc9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T13:20:07.885718\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":38080,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":38080,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T11:20:30.578615\",\"migs_order\":{\"id\":\"478776652\",\"amount\":380.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421250951_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T11:20:23.059Z\",\"merchantAmount\":380.8,\"lastUpdatedTime\":\"2026-03-02T11:20:30.406Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":380.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":380.8},\"order_info\":\"478776652\",\"receipt_no\":\"606111252697\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"252697\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":380.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421250951\",\"migs_transaction\":{\"id\":\"421250951\",\"stan\":\"252697\",\"type\":\"PAYMENT\",\"amount\":380.8,\"source\":\"INTERNET\",\"receipt\":\"606111252697\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0504\",\"reference\":\"_421250951\",\"authorizationCode\":\"252697\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":380.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772453984,\"extra\":{\"accept_order_id\":478776652,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478776652,\"created_by\":null,\"is_partner\":false,\"amount_cents\":38080,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNNE1EZ3dMQ0pqZFhKeVpXNWplU0k2SWtWSFVDSXNJbWx1ZEdWbmNtRjBhVzl1WDJsa0lqbzBPVEF5T0RReUxDSnZjbVJsY2w5cFpDSTZORGM0TnpjMk5qVXlMQ0ppYVd4c2FXNW5YMlJoZEdFaU9uc2labWx5YzNSZmJtRnRaU0k2SWs1Qklpd2liR0Z6ZEY5dVlXMWxJam9pVGtFaUxDSnpkSEpsWlhRaU9pSk9RU0lzSW1KMWFXeGthVzVuSWpvaVRrRWlMQ0ptYkc5dmNpSTZJazVCSWl3aVlYQmhjblJ0Wlc1MElqb2lUa0VpTENKamFYUjVJam9pVGtFaUxDSnpkR0YwWlNJNklrNUJJaXdpWTI5MWJuUnllU0k2SWs1Qklpd2laVzFoYVd3aU9pSk9RVUJPUVM1amIyMGlMQ0p3YUc5dVpWOXVkVzFpWlhJaU9pSk9RU0lzSW5CdmMzUmhiRjlqYjJSbElqb2lUa0VpTENKbGVIUnlZVjlrWlhOamNtbHdkR2x2YmlJNklrNUJJbjBzSW14dlkydGZiM0prWlhKZmQyaGxibDl3WVdsa0lqcG1ZV3h6WlN3aVpYaDBjbUVpT25zaVlXTmpaWEIwWDI5eVpHVnlYMmxrSWpvME56ZzNOelkyTlRJc0ltMWxjbU5vWVc1MFgyOXlaR1Z5WDJsa0lqcHVkV3hzZlN3aWMybHVaMnhsWDNCaGVXMWxiblJmWVhSMFpXMXdkQ0k2Wm1Gc2MyVXNJbU55WldGMFpXUmZZbmtpT201MWJHd3NJbWx6WDNCaGNuUnVaWElpT21aaGJITmxMQ0p1WlhoMFgzQmhlVzFsYm5SZmFXNTBaVzUwYVc5dUlqb2ljR2xmZEdWemRGOWtaREprT1RsbU1XVTJaV00wT0RBMllqbGhaakU0TTJFMFlXRXhZbUV5TUNJc0ltVjRjQ0k2TVRjM01qUTFNems0TkgwLmRiNmlDd1BKNE5PbW5pMVRGR2VsVkNMRU1GdGYxeHZkZ2NtaUxKa1Y1TGZYdDRaZjFLanVQb1U1X01GRURtekstcGtmTGFKbDNyUy1Eb0ZzVGhkbDRR&trx_id=421250951\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_dd2d99f1e6ec4806b9af183a4aa1ba20\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T13:20:30.588678\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_bffebe122f1257f1b62a6832af120af5\"}', 1, '2026-03-02 18:20:32', '2026-03-02 18:20:32'),
(5, 6, '{\"id\":421250951,\"pending\":false,\"amount_cents\":38080,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478776652,\"created_at\":\"2026-03-02T13:19:42.693983\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":38080,\"shipping_data\":{\"id\":230348265,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478776652,\"order\":478776652},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":38080,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2bXB6dlJBaTdQVmI2WTJJL1pkb1pVUT09X3pHeDd5cmQ4NnM1cHJ1QWozcTV2cXc9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T13:20:07.885718\",\"transaction_processed_callback_responses\":[{\"response\":\"txn_callback: exception [TXNCALLBACK] [TXN:421250951] RESPONSE_NOT_OK traceback Traceback (most recent call last):\\n  File \\\"\\/trp\\/rock\\/paper\\/lambda\\/paymob_accept\\/.\\/payment_methods\\/celery_tasks\\/transaction_callback.py\\\", line 706, in invoke_transaction_callback\\n    return transaction_callback_actual(notif)\\n  File \\\"\\/usr\\/lib\\/python3.9\\/contextlib.py\\\", line 79, in inner\\n    return func(*args, **kwds)\\n  File \\\"\\/trp\\/rock\\/paper\\/lambda\\/paymob_accept\\/.\\/payment_methods\\/celery_tasks\\/transaction_callback.py\\\", line 686, in transaction_callback_actual\\n    raise Exception(message)\\nException: [TXNCALLBACK] [TXN:421250951] RESPONSE_NOT_OK\\n\",\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-02T13:20:32.933774\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":38080,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":38080,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T11:20:30.578615\",\"migs_order\":{\"id\":\"478776652\",\"amount\":380.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421250951_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T11:20:23.059Z\",\"merchantAmount\":380.8,\"lastUpdatedTime\":\"2026-03-02T11:20:30.406Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":380.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":380.8},\"order_info\":\"478776652\",\"receipt_no\":\"606111252697\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"252697\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":380.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421250951\",\"migs_transaction\":{\"id\":\"421250951\",\"stan\":\"252697\",\"type\":\"PAYMENT\",\"amount\":380.8,\"source\":\"INTERNET\",\"receipt\":\"606111252697\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0504\",\"reference\":\"_421250951\",\"authorizationCode\":\"252697\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":380.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772453984,\"extra\":{\"accept_order_id\":478776652,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478776652,\"created_by\":null,\"is_partner\":false,\"amount_cents\":38080,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNNE1EZ3dMQ0pqZFhKeVpXNWplU0k2SWtWSFVDSXNJbWx1ZEdWbmNtRjBhVzl1WDJsa0lqbzBPVEF5T0RReUxDSnZjbVJsY2w5cFpDSTZORGM0TnpjMk5qVXlMQ0ppYVd4c2FXNW5YMlJoZEdFaU9uc2labWx5YzNSZmJtRnRaU0k2SWs1Qklpd2liR0Z6ZEY5dVlXMWxJam9pVGtFaUxDSnpkSEpsWlhRaU9pSk9RU0lzSW1KMWFXeGthVzVuSWpvaVRrRWlMQ0ptYkc5dmNpSTZJazVCSWl3aVlYQmhjblJ0Wlc1MElqb2lUa0VpTENKamFYUjVJam9pVGtFaUxDSnpkR0YwWlNJNklrNUJJaXdpWTI5MWJuUnllU0k2SWs1Qklpd2laVzFoYVd3aU9pSk9RVUJPUVM1amIyMGlMQ0p3YUc5dVpWOXVkVzFpWlhJaU9pSk9RU0lzSW5CdmMzUmhiRjlqYjJSbElqb2lUa0VpTENKbGVIUnlZVjlrWlhOamNtbHdkR2x2YmlJNklrNUJJbjBzSW14dlkydGZiM0prWlhKZmQyaGxibDl3WVdsa0lqcG1ZV3h6WlN3aVpYaDBjbUVpT25zaVlXTmpaWEIwWDI5eVpHVnlYMmxrSWpvME56ZzNOelkyTlRJc0ltMWxjbU5vWVc1MFgyOXlaR1Z5WDJsa0lqcHVkV3hzZlN3aWMybHVaMnhsWDNCaGVXMWxiblJmWVhSMFpXMXdkQ0k2Wm1Gc2MyVXNJbU55WldGMFpXUmZZbmtpT201MWJHd3NJbWx6WDNCaGNuUnVaWElpT21aaGJITmxMQ0p1WlhoMFgzQmhlVzFsYm5SZmFXNTBaVzUwYVc5dUlqb2ljR2xmZEdWemRGOWtaREprT1RsbU1XVTJaV00wT0RBMllqbGhaakU0TTJFMFlXRXhZbUV5TUNJc0ltVjRjQ0k2TVRjM01qUTFNems0TkgwLmRiNmlDd1BKNE5PbW5pMVRGR2VsVkNMRU1GdGYxeHZkZ2NtaUxKa1Y1TGZYdDRaZjFLanVQb1U1X01GRURtekstcGtmTGFKbDNyUy1Eb0ZzVGhkbDRR&trx_id=421250951\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_dd2d99f1e6ec4806b9af183a4aa1ba20\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T13:20:32.934050\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_bffebe122f1257f1b62a6832af120af5\"}', 1, '2026-03-02 18:21:37', '2026-03-02 18:21:37'),
(6, 8, '{\"id\":421257790,\"pending\":false,\"amount_cents\":38080,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478784382,\"created_at\":\"2026-03-02T13:34:10.494255\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":38080,\"shipping_data\":{\"id\":230352076,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478784382,\"order\":478784382},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":38080,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2UEFnSGNUT2lrUVV5bkVoWDNuZEsydz09X0wvaE5ZSFRxWVFreFZ4R2d2eEhtQlE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T13:35:12.673487\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":38080,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":38080,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T11:35:41.011794\",\"migs_order\":{\"id\":\"478784382\",\"amount\":380.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421257790_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T11:35:28.292Z\",\"merchantAmount\":380.8,\"lastUpdatedTime\":\"2026-03-02T11:35:40.849Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":380.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":380.8},\"order_info\":\"478784382\",\"receipt_no\":\"606111237998\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"237998\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":380.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421257790\",\"migs_transaction\":{\"id\":\"421257790\",\"stan\":\"237998\",\"type\":\"PAYMENT\",\"amount\":380.8,\"source\":\"INTERNET\",\"receipt\":\"606111237998\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0499\",\"reference\":\"_421257790\",\"authorizationCode\":\"237998\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":380.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772454851,\"extra\":{\"accept_order_id\":478784382,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478784382,\"created_by\":null,\"is_partner\":false,\"amount_cents\":38080,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNNE1EZ3dMQ0pqZFhKeVpXNWplU0k2SWtWSFVDSXNJbWx1ZEdWbmNtRjBhVzl1WDJsa0lqbzBPVEF5T0RReUxDSnZjbVJsY2w5cFpDSTZORGM0TnpnME16Z3lMQ0ppYVd4c2FXNW5YMlJoZEdFaU9uc2labWx5YzNSZmJtRnRaU0k2SWs1Qklpd2liR0Z6ZEY5dVlXMWxJam9pVGtFaUxDSnpkSEpsWlhRaU9pSk9RU0lzSW1KMWFXeGthVzVuSWpvaVRrRWlMQ0ptYkc5dmNpSTZJazVCSWl3aVlYQmhjblJ0Wlc1MElqb2lUa0VpTENKamFYUjVJam9pVGtFaUxDSnpkR0YwWlNJNklrNUJJaXdpWTI5MWJuUnllU0k2SWs1Qklpd2laVzFoYVd3aU9pSk9RVUJPUVM1amIyMGlMQ0p3YUc5dVpWOXVkVzFpWlhJaU9pSk9RU0lzSW5CdmMzUmhiRjlqYjJSbElqb2lUa0VpTENKbGVIUnlZVjlrWlhOamNtbHdkR2x2YmlJNklrNUJJbjBzSW14dlkydGZiM0prWlhKZmQyaGxibDl3WVdsa0lqcG1ZV3h6WlN3aVpYaDBjbUVpT25zaVlXTmpaWEIwWDI5eVpHVnlYMmxrSWpvME56ZzNPRFF6T0RJc0ltMWxjbU5vWVc1MFgyOXlaR1Z5WDJsa0lqcHVkV3hzZlN3aWMybHVaMnhsWDNCaGVXMWxiblJmWVhSMFpXMXdkQ0k2Wm1Gc2MyVXNJbU55WldGMFpXUmZZbmtpT201MWJHd3NJbWx6WDNCaGNuUnVaWElpT21aaGJITmxMQ0p1WlhoMFgzQmhlVzFsYm5SZmFXNTBaVzUwYVc5dUlqb2ljR2xmZEdWemRGOWtaakZrTjJZd1pESTVaV1UwTm1Nd1ltUmtaV0kzT0dOa09URmpZalkxTWlJc0ltVjRjQ0k2TVRjM01qUTFORGcxTVgwLkJnTHVvaUJWS056Y1VkbF9NcXRPbzRSUGRmYTI3TmEtc3hwSmxUYzVNSHNUMGxlSXh1MGExdHhoMU5XX0h1d0V0LUFQWEY2MkZYbkItUVZ0YkZ6RU9n&trx_id=421257790\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_df1d7f0d29ee46c0bddeb78cd91cb652\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T13:35:41.127741\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_0f5f33b3b524529698800eca86d191b8\"}', 1, '2026-03-02 18:35:42', '2026-03-02 18:35:42'),
(7, 3, '{\"id\":421294690,\"pending\":false,\"amount_cents\":38080,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478827231,\"created_at\":\"2026-03-02T14:45:44.101240\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":38080,\"shipping_data\":{\"id\":230371621,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478827231,\"order\":478827231},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":38080,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2Q2Z0bzdLOU1QbDdmdlQxdytNanc4Zz09X01tVDJqd29UYTJvbUZCazJkd3FpQXc9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T14:46:00.979210\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":38080,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":38080,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T12:46:25.849387\",\"migs_order\":{\"id\":\"478827231\",\"amount\":380.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421294690_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T12:46:16.282Z\",\"merchantAmount\":380.8,\"lastUpdatedTime\":\"2026-03-02T12:46:25.593Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":380.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":380.8},\"order_info\":\"478827231\",\"receipt_no\":\"606112293301\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"293301\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":380.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421294690\",\"migs_transaction\":{\"id\":\"421294690\",\"stan\":\"293301\",\"type\":\"PAYMENT\",\"amount\":380.8,\"source\":\"INTERNET\",\"receipt\":\"606112293301\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0504\",\"reference\":\"_421294690\",\"authorizationCode\":\"293301\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":380.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772459146,\"extra\":{\"accept_order_id\":478827231,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478827231,\"created_by\":null,\"is_partner\":false,\"amount_cents\":38080,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNNE1EZ3dMQ0pqZFhKeVpXNWplU0k2SWtWSFVDSXNJbWx1ZEdWbmNtRjBhVzl1WDJsa0lqbzBPVEF5T0RReUxDSnZjbVJsY2w5cFpDSTZORGM0T0RJM01qTXhMQ0ppYVd4c2FXNW5YMlJoZEdFaU9uc2labWx5YzNSZmJtRnRaU0k2SWs1Qklpd2liR0Z6ZEY5dVlXMWxJam9pVGtFaUxDSnpkSEpsWlhRaU9pSk9RU0lzSW1KMWFXeGthVzVuSWpvaVRrRWlMQ0ptYkc5dmNpSTZJazVCSWl3aVlYQmhjblJ0Wlc1MElqb2lUa0VpTENKamFYUjVJam9pVGtFaUxDSnpkR0YwWlNJNklrNUJJaXdpWTI5MWJuUnllU0k2SWs1Qklpd2laVzFoYVd3aU9pSk9RVUJPUVM1amIyMGlMQ0p3YUc5dVpWOXVkVzFpWlhJaU9pSk9RU0lzSW5CdmMzUmhiRjlqYjJSbElqb2lUa0VpTENKbGVIUnlZVjlrWlhOamNtbHdkR2x2YmlJNklrNUJJbjBzSW14dlkydGZiM0prWlhKZmQyaGxibDl3WVdsa0lqcG1ZV3h6WlN3aVpYaDBjbUVpT25zaVlXTmpaWEIwWDI5eVpHVnlYMmxrSWpvME56ZzRNamN5TXpFc0ltMWxjbU5vWVc1MFgyOXlaR1Z5WDJsa0lqcHVkV3hzZlN3aWMybHVaMnhsWDNCaGVXMWxiblJmWVhSMFpXMXdkQ0k2Wm1Gc2MyVXNJbU55WldGMFpXUmZZbmtpT201MWJHd3NJbWx6WDNCaGNuUnVaWElpT21aaGJITmxMQ0p1WlhoMFgzQmhlVzFsYm5SZmFXNTBaVzUwYVc5dUlqb2ljR2xmZEdWemRGOWtOREF5TURVM1pHSTVOakEwT1Rsa09EWTNNMkUzWmpVek1UVXhZekV6TVNJc0ltVjRjQ0k2TVRjM01qUTFPVEUwTm4wLmJLZm15ZlpncEhXaXVINmxCVXNjM3hlc3VINHFtNjZ1VE41TWNRWEtNenZBbGRTT0xSaWhWVUp2a1N4WmZTWmFRVWZ1cTlBa1Y0TGQtRlpZblFwUDVR&trx_id=421294690\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_d402057db960499d8673a7f53151c131\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T14:46:25.859417\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_0fac83da2be95109a5f58f099a3bf655\"}', 1, '2026-03-02 19:46:27', '2026-03-02 19:46:27');
INSERT INTO `payment_logs` (`id`, `payment_reservation_id`, `log`, `status`, `created_at`, `updated_at`) VALUES
(8, 8, '{\"id\":421257790,\"pending\":false,\"amount_cents\":38080,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":478784382,\"created_at\":\"2026-03-02T13:34:10.494255\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":38080,\"shipping_data\":{\"id\":230352076,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":478784382,\"order\":478784382},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":38080,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2UEFnSGNUT2lrUVV5bkVoWDNuZEsydz09X0wvaE5ZSFRxWVFreFZ4R2d2eEhtQlE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-02T13:35:12.673487\",\"transaction_processed_callback_responses\":[{\"response\":{\"status\":\"200\",\"content\":\"None\",\"headers\":\"{\'Date\': \'Mon, 02 Mar 2026 11:35:43 GMT\', \'Content-Type\': \'text\\/html; charset=UTF-8\', \'Content-Length\': \'0\', \'Connection\': \'keep-alive\', \'x-powered-by\': \'PHP\\/8.3.30\', \'cache-control\': \'no-cache, private\', \'x-turbo-charged-by\': \'LiteSpeed\', \'Strict-Transport-Security\': \'max-age=31536000; includeSubDomains\', \'X-Supersonic-CDN\': \'4734529908628494694\'}\",\"encoding\":\"UTF-8\"},\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-02T11:35:43.051219\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":38080,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":38080,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260302,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-02T11:35:41.011794\",\"migs_order\":{\"id\":\"478784382\",\"amount\":380.8,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_421257790_478\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-02T11:35:28.292Z\",\"merchantAmount\":380.8,\"lastUpdatedTime\":\"2026-03-02T11:35:40.849Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":380.8,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":380.8},\"order_info\":\"478784382\",\"receipt_no\":\"606111237998\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"237998\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":380.8,\"refunded_amount\":0,\"merchant_txn_ref\":\"421257790\",\"migs_transaction\":{\"id\":\"421257790\",\"stan\":\"237998\",\"type\":\"PAYMENT\",\"amount\":380.8,\"source\":\"INTERNET\",\"receipt\":\"606111237998\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0302\",\"batch\":20260302,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-02\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0499\",\"reference\":\"_421257790\",\"authorizationCode\":\"237998\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":380.8,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772454851,\"extra\":{\"accept_order_id\":478784382,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":478784382,\"created_by\":null,\"is_partner\":false,\"amount_cents\":38080,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNNE1EZ3dMQ0pqZFhKeVpXNWplU0k2SWtWSFVDSXNJbWx1ZEdWbmNtRjBhVzl1WDJsa0lqbzBPVEF5T0RReUxDSnZjbVJsY2w5cFpDSTZORGM0TnpnME16Z3lMQ0ppYVd4c2FXNW5YMlJoZEdFaU9uc2labWx5YzNSZmJtRnRaU0k2SWs1Qklpd2liR0Z6ZEY5dVlXMWxJam9pVGtFaUxDSnpkSEpsWlhRaU9pSk9RU0lzSW1KMWFXeGthVzVuSWpvaVRrRWlMQ0ptYkc5dmNpSTZJazVCSWl3aVlYQmhjblJ0Wlc1MElqb2lUa0VpTENKamFYUjVJam9pVGtFaUxDSnpkR0YwWlNJNklrNUJJaXdpWTI5MWJuUnllU0k2SWs1Qklpd2laVzFoYVd3aU9pSk9RVUJPUVM1amIyMGlMQ0p3YUc5dVpWOXVkVzFpWlhJaU9pSk9RU0lzSW5CdmMzUmhiRjlqYjJSbElqb2lUa0VpTENKbGVIUnlZVjlrWlhOamNtbHdkR2x2YmlJNklrNUJJbjBzSW14dlkydGZiM0prWlhKZmQyaGxibDl3WVdsa0lqcG1ZV3h6WlN3aVpYaDBjbUVpT25zaVlXTmpaWEIwWDI5eVpHVnlYMmxrSWpvME56ZzNPRFF6T0RJc0ltMWxjbU5vWVc1MFgyOXlaR1Z5WDJsa0lqcHVkV3hzZlN3aWMybHVaMnhsWDNCaGVXMWxiblJmWVhSMFpXMXdkQ0k2Wm1Gc2MyVXNJbU55WldGMFpXUmZZbmtpT201MWJHd3NJbWx6WDNCaGNuUnVaWElpT21aaGJITmxMQ0p1WlhoMFgzQmhlVzFsYm5SZmFXNTBaVzUwYVc5dUlqb2ljR2xmZEdWemRGOWtaakZrTjJZd1pESTVaV1UwTm1Nd1ltUmtaV0kzT0dOa09URmpZalkxTWlJc0ltVjRjQ0k2TVRjM01qUTFORGcxTVgwLkJnTHVvaUJWS056Y1VkbF9NcXRPbzRSUGRmYTI3TmEtc3hwSmxUYzVNSHNUMGxlSXh1MGExdHhoMU5XX0h1d0V0LUFQWEY2MkZYbkItUVZ0YkZ6RU9n&trx_id=421257790\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_df1d7f0d29ee46c0bddeb78cd91cb652\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-02T13:35:43.079980\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_0f5f33b3b524529698800eca86d191b8\"}', 1, '2026-03-02 19:46:31', '2026-03-02 19:46:31'),
(9, 11, '{\"id\":422256958,\"pending\":false,\"amount_cents\":248000,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":479974309,\"created_at\":\"2026-03-04T11:21:14.140910\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":248000,\"shipping_data\":{\"id\":230961079,\"first_name\":\"aya\",\"last_name\":\"account\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"ayaomarhagres@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":479974309,\"order\":479974309},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":248000,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2ZlB3eC96VlNRZnR0a3FTbmJ1VzNKZz09XzNqMnNOTkxtVnN2cUNnTzlXTlJFQ2c9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-04T11:22:05.826547\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":248000,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":248000,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260304,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-04T09:22:31.604139\",\"migs_order\":{\"id\":\"479974309\",\"amount\":2480,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_422256958_479\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-04T09:22:21.804Z\",\"merchantAmount\":2480,\"lastUpdatedTime\":\"2026-03-04T09:22:31.395Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":2480,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":2480},\"order_info\":\"479974309\",\"receipt_no\":\"606309114699\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"114699\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":2480,\"refunded_amount\":0,\"merchant_txn_ref\":\"422256958\",\"migs_transaction\":{\"id\":\"422256958\",\"stan\":\"114699\",\"type\":\"PAYMENT\",\"amount\":2480,\"source\":\"INTERNET\",\"receipt\":\"606309114699\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0304\",\"batch\":20260304,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-04\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0510\",\"reference\":\"_422256958\",\"authorizationCode\":\"114699\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":2480,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772619675,\"extra\":{\"accept_order_id\":479974309,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":479974309,\"created_by\":null,\"is_partner\":false,\"amount_cents\":248000,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pJME9EQXdNQ3dpWTNWeWNtVnVZM2tpT2lKRlIxQWlMQ0pwYm5SbFozSmhkR2x2Ymw5cFpDSTZORGt3TWpnME1pd2liM0prWlhKZmFXUWlPalEzT1RrM05ETXdPU3dpWW1sc2JHbHVaMTlrWVhSaElqcDdJbVpwY25OMFgyNWhiV1VpT2lKT1FTSXNJbXhoYzNSZmJtRnRaU0k2SWs1Qklpd2ljM1J5WldWMElqb2lUa0VpTENKaWRXbHNaR2x1WnlJNklrNUJJaXdpWm14dmIzSWlPaUpPUVNJc0ltRndZWEowYldWdWRDSTZJazVCSWl3aVkybDBlU0k2SWs1Qklpd2ljM1JoZEdVaU9pSk9RU0lzSW1OdmRXNTBjbmtpT2lKT1FTSXNJbVZ0WVdsc0lqb2lUa0ZBVGtFdVkyOXRJaXdpY0dodmJtVmZiblZ0WW1WeUlqb2lUa0VpTENKd2IzTjBZV3hmWTI5a1pTSTZJazVCSWl3aVpYaDBjbUZmWkdWelkzSnBjSFJwYjI0aU9pSk9RU0o5TENKc2IyTnJYMjl5WkdWeVgzZG9aVzVmY0dGcFpDSTZabUZzYzJVc0ltVjRkSEpoSWpwN0ltRmpZMlZ3ZEY5dmNtUmxjbDlwWkNJNk5EYzVPVGMwTXpBNUxDSnRaWEpqYUdGdWRGOXZjbVJsY2w5cFpDSTZiblZzYkgwc0luTnBibWRzWlY5d1lYbHRaVzUwWDJGMGRHVnRjSFFpT21aaGJITmxMQ0pqY21WaGRHVmtYMko1SWpwdWRXeHNMQ0pwYzE5d1lYSjBibVZ5SWpwbVlXeHpaU3dpYm1WNGRGOXdZWGx0Wlc1MFgybHVkR1Z1ZEdsdmJpSTZJbkJwWDNSbGMzUmZNemRoTW1NNU1UTXhOVE5oTkRFNFptSmpOVE5tTTJGbU5UWmhaR00zTlRFaUxDSmxlSEFpT2pFM056STJNVGsyTnpWOS5rLTNQd1ZPc2NPRXF5RG5tcGlnWDB6YnRMNjZzSFBHSlpjTmJuNko5dDhuTnVTQ2tfeW95Y1kzaHNVaXZMMmp4Tkd6QlZlRFZOZU1hemUxMWxHT3dFZw==&trx_id=422256958\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_37a2c913153a418fbc53f3af56adc751\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-04T11:22:31.671294\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_41a295d665a45688ace09e49223f78cf\"}', 1, '2026-03-04 16:22:35', '2026-03-04 16:22:35'),
(10, 11, '{\"id\":422256958,\"pending\":false,\"amount_cents\":248000,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":479974309,\"created_at\":\"2026-03-04T11:21:14.140910\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":248000,\"shipping_data\":{\"id\":230961079,\"first_name\":\"aya\",\"last_name\":\"account\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"ayaomarhagres@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":479974309,\"order\":479974309},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":248000,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2ZlB3eC96VlNRZnR0a3FTbmJ1VzNKZz09XzNqMnNOTkxtVnN2cUNnTzlXTlJFQ2c9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-04T11:22:05.826547\",\"transaction_processed_callback_responses\":[{\"response\":{\"status\":\"200\",\"content\":\"None\",\"headers\":\"{\'Date\': \'Wed, 04 Mar 2026 09:22:35 GMT\', \'Content-Type\': \'text\\/html; charset=UTF-8\', \'Content-Length\': \'0\', \'Connection\': \'keep-alive\', \'x-powered-by\': \'PHP\\/8.3.30\', \'cache-control\': \'no-cache, private\', \'x-turbo-charged-by\': \'LiteSpeed\', \'Strict-Transport-Security\': \'max-age=31536000; includeSubDomains\', \'X-Supersonic-CDN\': \'4734529908628494694\'}\",\"encoding\":\"UTF-8\"},\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-04T09:22:35.196542\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":248000,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":248000,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260304,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-04T09:22:31.604139\",\"migs_order\":{\"id\":\"479974309\",\"amount\":2480,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_422256958_479\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-04T09:22:21.804Z\",\"merchantAmount\":2480,\"lastUpdatedTime\":\"2026-03-04T09:22:31.395Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":2480,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":2480},\"order_info\":\"479974309\",\"receipt_no\":\"606309114699\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"114699\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":2480,\"refunded_amount\":0,\"merchant_txn_ref\":\"422256958\",\"migs_transaction\":{\"id\":\"422256958\",\"stan\":\"114699\",\"type\":\"PAYMENT\",\"amount\":2480,\"source\":\"INTERNET\",\"receipt\":\"606309114699\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0304\",\"batch\":20260304,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-04\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0510\",\"reference\":\"_422256958\",\"authorizationCode\":\"114699\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":2480,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772619675,\"extra\":{\"accept_order_id\":479974309,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":479974309,\"created_by\":null,\"is_partner\":false,\"amount_cents\":248000,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pJME9EQXdNQ3dpWTNWeWNtVnVZM2tpT2lKRlIxQWlMQ0pwYm5SbFozSmhkR2x2Ymw5cFpDSTZORGt3TWpnME1pd2liM0prWlhKZmFXUWlPalEzT1RrM05ETXdPU3dpWW1sc2JHbHVaMTlrWVhSaElqcDdJbVpwY25OMFgyNWhiV1VpT2lKT1FTSXNJbXhoYzNSZmJtRnRaU0k2SWs1Qklpd2ljM1J5WldWMElqb2lUa0VpTENKaWRXbHNaR2x1WnlJNklrNUJJaXdpWm14dmIzSWlPaUpPUVNJc0ltRndZWEowYldWdWRDSTZJazVCSWl3aVkybDBlU0k2SWs1Qklpd2ljM1JoZEdVaU9pSk9RU0lzSW1OdmRXNTBjbmtpT2lKT1FTSXNJbVZ0WVdsc0lqb2lUa0ZBVGtFdVkyOXRJaXdpY0dodmJtVmZiblZ0WW1WeUlqb2lUa0VpTENKd2IzTjBZV3hmWTI5a1pTSTZJazVCSWl3aVpYaDBjbUZmWkdWelkzSnBjSFJwYjI0aU9pSk9RU0o5TENKc2IyTnJYMjl5WkdWeVgzZG9aVzVmY0dGcFpDSTZabUZzYzJVc0ltVjRkSEpoSWpwN0ltRmpZMlZ3ZEY5dmNtUmxjbDlwWkNJNk5EYzVPVGMwTXpBNUxDSnRaWEpqYUdGdWRGOXZjbVJsY2w5cFpDSTZiblZzYkgwc0luTnBibWRzWlY5d1lYbHRaVzUwWDJGMGRHVnRjSFFpT21aaGJITmxMQ0pqY21WaGRHVmtYMko1SWpwdWRXeHNMQ0pwYzE5d1lYSjBibVZ5SWpwbVlXeHpaU3dpYm1WNGRGOXdZWGx0Wlc1MFgybHVkR1Z1ZEdsdmJpSTZJbkJwWDNSbGMzUmZNemRoTW1NNU1UTXhOVE5oTkRFNFptSmpOVE5tTTJGbU5UWmhaR00zTlRFaUxDSmxlSEFpT2pFM056STJNVGsyTnpWOS5rLTNQd1ZPc2NPRXF5RG5tcGlnWDB6YnRMNjZzSFBHSlpjTmJuNko5dDhuTnVTQ2tfeW95Y1kzaHNVaXZMMmp4Tkd6QlZlRFZOZU1hemUxMWxHT3dFZw==&trx_id=422256958\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_37a2c913153a418fbc53f3af56adc751\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-04T11:22:35.204585\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_41a295d665a45688ace09e49223f78cf\"}', 1, '2026-03-04 16:22:39', '2026-03-04 16:22:39'),
(11, 13, '{\"id\":422260671,\"pending\":false,\"amount_cents\":22800,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":479978761,\"created_at\":\"2026-03-04T11:34:49.500083\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":22800,\"shipping_data\":{\"id\":230963491,\"first_name\":\"aya\",\"last_name\":\"account\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"ayaomarhagres@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":479978761,\"order\":479978761},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":22800,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2aG5mU1h6RWgvTzNjRGx1dUJEQkd2dz09X2VsSi9OS1J1QmlWRWpTVEp5ZXBSMEE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-04T11:35:08.511515\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":22800,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":22800,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260304,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-04T09:35:35.158275\",\"migs_order\":{\"id\":\"479978761\",\"amount\":228,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_422260671_479\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-04T09:35:23.929Z\",\"merchantAmount\":228,\"lastUpdatedTime\":\"2026-03-04T09:35:34.987Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":228,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":228},\"order_info\":\"479978761\",\"receipt_no\":\"606309114931\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"114931\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":228,\"refunded_amount\":0,\"merchant_txn_ref\":\"422260671\",\"migs_transaction\":{\"id\":\"422260671\",\"stan\":\"114931\",\"type\":\"PAYMENT\",\"amount\":228,\"source\":\"INTERNET\",\"receipt\":\"606309114931\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0304\",\"batch\":20260304,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-04\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0493\",\"reference\":\"_422260671\",\"authorizationCode\":\"114931\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":228,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772620490,\"extra\":{\"accept_order_id\":479978761,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":479978761,\"created_by\":null,\"is_partner\":false,\"amount_cents\":22800,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pJeU9EQXdMQ0pqZFhKeVpXNWplU0k2SWtWSFVDSXNJbWx1ZEdWbmNtRjBhVzl1WDJsa0lqbzBPVEF5T0RReUxDSnZjbVJsY2w5cFpDSTZORGM1T1RjNE56WXhMQ0ppYVd4c2FXNW5YMlJoZEdFaU9uc2labWx5YzNSZmJtRnRaU0k2SWs1Qklpd2liR0Z6ZEY5dVlXMWxJam9pVGtFaUxDSnpkSEpsWlhRaU9pSk9RU0lzSW1KMWFXeGthVzVuSWpvaVRrRWlMQ0ptYkc5dmNpSTZJazVCSWl3aVlYQmhjblJ0Wlc1MElqb2lUa0VpTENKamFYUjVJam9pVGtFaUxDSnpkR0YwWlNJNklrNUJJaXdpWTI5MWJuUnllU0k2SWs1Qklpd2laVzFoYVd3aU9pSk9RVUJPUVM1amIyMGlMQ0p3YUc5dVpWOXVkVzFpWlhJaU9pSk9RU0lzSW5CdmMzUmhiRjlqYjJSbElqb2lUa0VpTENKbGVIUnlZVjlrWlhOamNtbHdkR2x2YmlJNklrNUJJbjBzSW14dlkydGZiM0prWlhKZmQyaGxibDl3WVdsa0lqcG1ZV3h6WlN3aVpYaDBjbUVpT25zaVlXTmpaWEIwWDI5eVpHVnlYMmxrSWpvME56azVOemczTmpFc0ltMWxjbU5vWVc1MFgyOXlaR1Z5WDJsa0lqcHVkV3hzZlN3aWMybHVaMnhsWDNCaGVXMWxiblJmWVhSMFpXMXdkQ0k2Wm1Gc2MyVXNJbU55WldGMFpXUmZZbmtpT201MWJHd3NJbWx6WDNCaGNuUnVaWElpT21aaGJITmxMQ0p1WlhoMFgzQmhlVzFsYm5SZmFXNTBaVzUwYVc5dUlqb2ljR2xmZEdWemRGODNNbU15WlRJM09EWTFNVGcwTVdNMVltWmpZMkZpT1RZeE5EWmhPV1l5WVNJc0ltVjRjQ0k2TVRjM01qWXlNRFE1TUgwLlZNRnh6UkhMUk5EaGdYQTlCVkVrWjZUWkRLNWpvT2JnRVk2OUlkektyS2piNkM4TVJaZmZtMy1mQ2Y3TGY3b19XZnkwM2ZmemNscUFzamgwellJWDBR&trx_id=422260671\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_72c2e278651841c5bfccab96146a9f2a\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-04T11:35:35.168527\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_b046c29ce43c56ff9a96aa34b7a264f4\"}', 1, '2026-03-04 16:35:37', '2026-03-04 16:35:37'),
(12, 13, '{\"id\":422260671,\"pending\":false,\"amount_cents\":22800,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":479978761,\"created_at\":\"2026-03-04T11:34:49.500083\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":22800,\"shipping_data\":{\"id\":230963491,\"first_name\":\"aya\",\"last_name\":\"account\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"ayaomarhagres@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":479978761,\"order\":479978761},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":22800,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2aG5mU1h6RWgvTzNjRGx1dUJEQkd2dz09X2VsSi9OS1J1QmlWRWpTVEp5ZXBSMEE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-04T11:35:08.511515\",\"transaction_processed_callback_responses\":[{\"response\":{\"status\":\"200\",\"content\":\"None\",\"headers\":\"{\'Date\': \'Wed, 04 Mar 2026 09:35:38 GMT\', \'Content-Type\': \'text\\/html; charset=UTF-8\', \'Content-Length\': \'0\', \'Connection\': \'keep-alive\', \'x-powered-by\': \'PHP\\/8.3.30\', \'cache-control\': \'no-cache, private\', \'x-turbo-charged-by\': \'LiteSpeed\', \'Strict-Transport-Security\': \'max-age=31536000; includeSubDomains\', \'X-Supersonic-CDN\': \'4734529908628494694\'}\",\"encoding\":\"UTF-8\"},\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-04T09:35:38.260486\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":22800,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":22800,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260304,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-04T09:35:35.158275\",\"migs_order\":{\"id\":\"479978761\",\"amount\":228,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_422260671_479\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-04T09:35:23.929Z\",\"merchantAmount\":228,\"lastUpdatedTime\":\"2026-03-04T09:35:34.987Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":228,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":228},\"order_info\":\"479978761\",\"receipt_no\":\"606309114931\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"114931\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":228,\"refunded_amount\":0,\"merchant_txn_ref\":\"422260671\",\"migs_transaction\":{\"id\":\"422260671\",\"stan\":\"114931\",\"type\":\"PAYMENT\",\"amount\":228,\"source\":\"INTERNET\",\"receipt\":\"606309114931\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0304\",\"batch\":20260304,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-04\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0493\",\"reference\":\"_422260671\",\"authorizationCode\":\"114931\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":228,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1772620490,\"extra\":{\"accept_order_id\":479978761,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":479978761,\"created_by\":null,\"is_partner\":false,\"amount_cents\":22800,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pJeU9EQXdMQ0pqZFhKeVpXNWplU0k2SWtWSFVDSXNJbWx1ZEdWbmNtRjBhVzl1WDJsa0lqbzBPVEF5T0RReUxDSnZjbVJsY2w5cFpDSTZORGM1T1RjNE56WXhMQ0ppYVd4c2FXNW5YMlJoZEdFaU9uc2labWx5YzNSZmJtRnRaU0k2SWs1Qklpd2liR0Z6ZEY5dVlXMWxJam9pVGtFaUxDSnpkSEpsWlhRaU9pSk9RU0lzSW1KMWFXeGthVzVuSWpvaVRrRWlMQ0ptYkc5dmNpSTZJazVCSWl3aVlYQmhjblJ0Wlc1MElqb2lUa0VpTENKamFYUjVJam9pVGtFaUxDSnpkR0YwWlNJNklrNUJJaXdpWTI5MWJuUnllU0k2SWs1Qklpd2laVzFoYVd3aU9pSk9RVUJPUVM1amIyMGlMQ0p3YUc5dVpWOXVkVzFpWlhJaU9pSk9RU0lzSW5CdmMzUmhiRjlqYjJSbElqb2lUa0VpTENKbGVIUnlZVjlrWlhOamNtbHdkR2x2YmlJNklrNUJJbjBzSW14dlkydGZiM0prWlhKZmQyaGxibDl3WVdsa0lqcG1ZV3h6WlN3aVpYaDBjbUVpT25zaVlXTmpaWEIwWDI5eVpHVnlYMmxrSWpvME56azVOemczTmpFc0ltMWxjbU5vWVc1MFgyOXlaR1Z5WDJsa0lqcHVkV3hzZlN3aWMybHVaMnhsWDNCaGVXMWxiblJmWVhSMFpXMXdkQ0k2Wm1Gc2MyVXNJbU55WldGMFpXUmZZbmtpT201MWJHd3NJbWx6WDNCaGNuUnVaWElpT21aaGJITmxMQ0p1WlhoMFgzQmhlVzFsYm5SZmFXNTBaVzUwYVc5dUlqb2ljR2xmZEdWemRGODNNbU15WlRJM09EWTFNVGcwTVdNMVltWmpZMkZpT1RZeE5EWmhPV1l5WVNJc0ltVjRjQ0k2TVRjM01qWXlNRFE1TUgwLlZNRnh6UkhMUk5EaGdYQTlCVkVrWjZUWkRLNWpvT2JnRVk2OUlkektyS2piNkM4TVJaZmZtMy1mQ2Y3TGY3b19XZnkwM2ZmemNscUFzamgwellJWDBR&trx_id=422260671\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_72c2e278651841c5bfccab96146a9f2a\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-04T11:35:38.267135\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_b046c29ce43c56ff9a96aa34b7a264f4\"}', 1, '2026-03-04 16:35:42', '2026-03-04 16:35:42'),
(13, 14, '{\"id\":425898193,\"pending\":false,\"amount_cents\":310000,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":484245087,\"created_at\":\"2026-03-11T09:52:43.382058\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":310000,\"shipping_data\":{\"id\":233115351,\"first_name\":\"aya\",\"last_name\":\"aya\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"ayaomarhagres@gmail.com\",\"phone_number\":\"201020905806\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":484245087,\"order\":484245087},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":310000,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2b2h2RFRQQkM1ZmhaS2VrYTZXOVNYUT09X0xjQXRHQ2huRjNXTU1aUTVKL0I5bEE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-11T09:53:10.152031\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":310000,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":310000,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260311,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-11T07:53:36.461284\",\"migs_order\":{\"id\":\"484245087\",\"amount\":3100,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_425898193_484\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-11T07:53:26.430Z\",\"merchantAmount\":3100,\"lastUpdatedTime\":\"2026-03-11T07:53:36.290Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":3100,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":3100},\"order_info\":\"484245087\",\"receipt_no\":\"607007040511\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"040511\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":3100,\"refunded_amount\":0,\"merchant_txn_ref\":\"425898193\",\"migs_transaction\":{\"id\":\"425898193\",\"stan\":\"40511\",\"type\":\"PAYMENT\",\"amount\":3100,\"source\":\"INTERNET\",\"receipt\":\"607007040511\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0311\",\"batch\":20260311,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-11\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0491\",\"reference\":\"_425898193\",\"authorizationCode\":\"040511\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":3100,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1773219165,\"extra\":{\"accept_order_id\":484245087,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":484245087,\"created_by\":null,\"is_partner\":false,\"amount_cents\":310000,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNeE1EQXdNQ3dpWTNWeWNtVnVZM2tpT2lKRlIxQWlMQ0pwYm5SbFozSmhkR2x2Ymw5cFpDSTZORGt3TWpnME1pd2liM0prWlhKZmFXUWlPalE0TkRJME5UQTROeXdpWW1sc2JHbHVaMTlrWVhSaElqcDdJbVpwY25OMFgyNWhiV1VpT2lKT1FTSXNJbXhoYzNSZmJtRnRaU0k2SWs1Qklpd2ljM1J5WldWMElqb2lUa0VpTENKaWRXbHNaR2x1WnlJNklrNUJJaXdpWm14dmIzSWlPaUpPUVNJc0ltRndZWEowYldWdWRDSTZJazVCSWl3aVkybDBlU0k2SWs1Qklpd2ljM1JoZEdVaU9pSk9RU0lzSW1OdmRXNTBjbmtpT2lKT1FTSXNJbVZ0WVdsc0lqb2lUa0ZBVGtFdVkyOXRJaXdpY0dodmJtVmZiblZ0WW1WeUlqb2lUa0VpTENKd2IzTjBZV3hmWTI5a1pTSTZJazVCSWl3aVpYaDBjbUZmWkdWelkzSnBjSFJwYjI0aU9pSk9RU0o5TENKc2IyTnJYMjl5WkdWeVgzZG9aVzVmY0dGcFpDSTZabUZzYzJVc0ltVjRkSEpoSWpwN0ltRmpZMlZ3ZEY5dmNtUmxjbDlwWkNJNk5EZzBNalExTURnM0xDSnRaWEpqYUdGdWRGOXZjbVJsY2w5cFpDSTZiblZzYkgwc0luTnBibWRzWlY5d1lYbHRaVzUwWDJGMGRHVnRjSFFpT21aaGJITmxMQ0pqY21WaGRHVmtYMko1SWpwdWRXeHNMQ0pwYzE5d1lYSjBibVZ5SWpwbVlXeHpaU3dpYm1WNGRGOXdZWGx0Wlc1MFgybHVkR1Z1ZEdsdmJpSTZJbkJwWDNSbGMzUmZNVEZqWlRZMU9Ua3lPV016TkdJMVkyRXlZbVJpTmpnMFpEZ3dabUptT0dRaUxDSmxlSEFpT2pFM056TXlNVGt4TmpWOS5mOHB6LUI3bk5FMnp1UzNwVXo1MV9rd081emNkdDVLck1ObTZVa2V4bFc0RDJMbmZJOXVLay1NYnR6Yl9uVWJHcW9vYUJhZDRRZk1kNnhQem5UNjFDQQ==&trx_id=425898193\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_11ce659929c34b5ca2bdb684d80fbf8d\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-11T09:53:36.470259\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_9125b925969258ebbecab373305a553e\"}', 1, '2026-03-11 13:53:39', '2026-03-11 13:53:39'),
(14, 14, '{\"id\":425898193,\"pending\":false,\"amount_cents\":310000,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":484245087,\"created_at\":\"2026-03-11T09:52:43.382058\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":310000,\"shipping_data\":{\"id\":233115351,\"first_name\":\"aya\",\"last_name\":\"aya\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"ayaomarhagres@gmail.com\",\"phone_number\":\"201020905806\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":484245087,\"order\":484245087},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":310000,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2b2h2RFRQQkM1ZmhaS2VrYTZXOVNYUT09X0xjQXRHQ2huRjNXTU1aUTVKL0I5bEE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-11T09:53:10.152031\",\"transaction_processed_callback_responses\":[{\"response\":{\"status\":\"200\",\"content\":\"None\",\"headers\":\"{\'Date\': \'Wed, 11 Mar 2026 07:53:39 GMT\', \'Content-Type\': \'text\\/html; charset=UTF-8\', \'Content-Length\': \'0\', \'Connection\': \'keep-alive\', \'x-powered-by\': \'PHP\\/8.3.30\', \'cache-control\': \'no-cache, private\', \'x-turbo-charged-by\': \'LiteSpeed\', \'Strict-Transport-Security\': \'max-age=31536000; includeSubDomains\', \'X-Supersonic-CDN\': \'4734529908628494694\'}\",\"encoding\":\"UTF-8\"},\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-11T07:53:39.542057\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":310000,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":310000,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260311,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-11T07:53:36.461284\",\"migs_order\":{\"id\":\"484245087\",\"amount\":3100,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_425898193_484\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-11T07:53:26.430Z\",\"merchantAmount\":3100,\"lastUpdatedTime\":\"2026-03-11T07:53:36.290Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":3100,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":3100},\"order_info\":\"484245087\",\"receipt_no\":\"607007040511\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"040511\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":3100,\"refunded_amount\":0,\"merchant_txn_ref\":\"425898193\",\"migs_transaction\":{\"id\":\"425898193\",\"stan\":\"40511\",\"type\":\"PAYMENT\",\"amount\":3100,\"source\":\"INTERNET\",\"receipt\":\"607007040511\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0311\",\"batch\":20260311,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-11\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0491\",\"reference\":\"_425898193\",\"authorizationCode\":\"040511\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":3100,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1773219165,\"extra\":{\"accept_order_id\":484245087,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":484245087,\"created_by\":null,\"is_partner\":false,\"amount_cents\":310000,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNeE1EQXdNQ3dpWTNWeWNtVnVZM2tpT2lKRlIxQWlMQ0pwYm5SbFozSmhkR2x2Ymw5cFpDSTZORGt3TWpnME1pd2liM0prWlhKZmFXUWlPalE0TkRJME5UQTROeXdpWW1sc2JHbHVaMTlrWVhSaElqcDdJbVpwY25OMFgyNWhiV1VpT2lKT1FTSXNJbXhoYzNSZmJtRnRaU0k2SWs1Qklpd2ljM1J5WldWMElqb2lUa0VpTENKaWRXbHNaR2x1WnlJNklrNUJJaXdpWm14dmIzSWlPaUpPUVNJc0ltRndZWEowYldWdWRDSTZJazVCSWl3aVkybDBlU0k2SWs1Qklpd2ljM1JoZEdVaU9pSk9RU0lzSW1OdmRXNTBjbmtpT2lKT1FTSXNJbVZ0WVdsc0lqb2lUa0ZBVGtFdVkyOXRJaXdpY0dodmJtVmZiblZ0WW1WeUlqb2lUa0VpTENKd2IzTjBZV3hmWTI5a1pTSTZJazVCSWl3aVpYaDBjbUZmWkdWelkzSnBjSFJwYjI0aU9pSk9RU0o5TENKc2IyTnJYMjl5WkdWeVgzZG9aVzVmY0dGcFpDSTZabUZzYzJVc0ltVjRkSEpoSWpwN0ltRmpZMlZ3ZEY5dmNtUmxjbDlwWkNJNk5EZzBNalExTURnM0xDSnRaWEpqYUdGdWRGOXZjbVJsY2w5cFpDSTZiblZzYkgwc0luTnBibWRzWlY5d1lYbHRaVzUwWDJGMGRHVnRjSFFpT21aaGJITmxMQ0pqY21WaGRHVmtYMko1SWpwdWRXeHNMQ0pwYzE5d1lYSjBibVZ5SWpwbVlXeHpaU3dpYm1WNGRGOXdZWGx0Wlc1MFgybHVkR1Z1ZEdsdmJpSTZJbkJwWDNSbGMzUmZNVEZqWlRZMU9Ua3lPV016TkdJMVkyRXlZbVJpTmpnMFpEZ3dabUptT0dRaUxDSmxlSEFpT2pFM056TXlNVGt4TmpWOS5mOHB6LUI3bk5FMnp1UzNwVXo1MV9rd081emNkdDVLck1ObTZVa2V4bFc0RDJMbmZJOXVLay1NYnR6Yl9uVWJHcW9vYUJhZDRRZk1kNnhQem5UNjFDQQ==&trx_id=425898193\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_11ce659929c34b5ca2bdb684d80fbf8d\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-11T09:53:39.548121\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_9125b925969258ebbecab373305a553e\"}', 1, '2026-03-11 13:53:44', '2026-03-11 13:53:44');
INSERT INTO `payment_logs` (`id`, `payment_reservation_id`, `log`, `status`, `created_at`, `updated_at`) VALUES
(15, 17, '{\"id\":425916928,\"pending\":false,\"amount_cents\":307800,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":484267574,\"created_at\":\"2026-03-11T11:19:09.220124\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":307800,\"shipping_data\":{\"id\":233128911,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":484267574,\"order\":484267574},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":307800,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2SnRySDdpNjFld0tsWEtkbndweDVlQT09X2g5VG1rYWVwbzRsclk3RjJSb1pJWXc9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-11T11:19:27.412182\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":307800,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":307800,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260311,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-11T09:20:47.461637\",\"migs_order\":{\"id\":\"484267574\",\"amount\":3078,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_425916928_484\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-11T09:19:42.717Z\",\"merchantAmount\":3078,\"lastUpdatedTime\":\"2026-03-11T09:20:47.284Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":3078,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":3078},\"order_info\":\"484267574\",\"receipt_no\":\"607009077590\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"077590\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":3078,\"refunded_amount\":0,\"merchant_txn_ref\":\"425916928\",\"migs_transaction\":{\"id\":\"425916928\",\"stan\":\"77590\",\"type\":\"PAYMENT\",\"amount\":3078,\"source\":\"INTERNET\",\"receipt\":\"607009077590\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0311\",\"batch\":20260311,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-11\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0504\",\"reference\":\"_425916928\",\"authorizationCode\":\"077590\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":3078,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1773224353,\"extra\":{\"accept_order_id\":484267574,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":484267574,\"created_by\":null,\"is_partner\":false,\"amount_cents\":307800,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNd056Z3dNQ3dpWTNWeWNtVnVZM2tpT2lKRlIxQWlMQ0pwYm5SbFozSmhkR2x2Ymw5cFpDSTZORGt3TWpnME1pd2liM0prWlhKZmFXUWlPalE0TkRJMk56VTNOQ3dpWW1sc2JHbHVaMTlrWVhSaElqcDdJbVpwY25OMFgyNWhiV1VpT2lKT1FTSXNJbXhoYzNSZmJtRnRaU0k2SWs1Qklpd2ljM1J5WldWMElqb2lUa0VpTENKaWRXbHNaR2x1WnlJNklrNUJJaXdpWm14dmIzSWlPaUpPUVNJc0ltRndZWEowYldWdWRDSTZJazVCSWl3aVkybDBlU0k2SWs1Qklpd2ljM1JoZEdVaU9pSk9RU0lzSW1OdmRXNTBjbmtpT2lKT1FTSXNJbVZ0WVdsc0lqb2lUa0ZBVGtFdVkyOXRJaXdpY0dodmJtVmZiblZ0WW1WeUlqb2lUa0VpTENKd2IzTjBZV3hmWTI5a1pTSTZJazVCSWl3aVpYaDBjbUZmWkdWelkzSnBjSFJwYjI0aU9pSk9RU0o5TENKc2IyTnJYMjl5WkdWeVgzZG9aVzVmY0dGcFpDSTZabUZzYzJVc0ltVjRkSEpoSWpwN0ltRmpZMlZ3ZEY5dmNtUmxjbDlwWkNJNk5EZzBNalkzTlRjMExDSnRaWEpqYUdGdWRGOXZjbVJsY2w5cFpDSTZiblZzYkgwc0luTnBibWRzWlY5d1lYbHRaVzUwWDJGMGRHVnRjSFFpT21aaGJITmxMQ0pqY21WaGRHVmtYMko1SWpwdWRXeHNMQ0pwYzE5d1lYSjBibVZ5SWpwbVlXeHpaU3dpYm1WNGRGOXdZWGx0Wlc1MFgybHVkR1Z1ZEdsdmJpSTZJbkJwWDNSbGMzUmZZamRpWlRkak9XSmpOVE5oTkRKa01UbGtPR0UzWmpaa05tRXlOamhtWkRZaUxDSmxlSEFpT2pFM056TXlNalF6TlROOS50M2FocUtKbkJlQkxid25NSFNkMmZhUy0tMUJUTDI2WDF5VE1EYXFzODNKSnRVQkoyYjdlam45NTV2V0dZYUluRnJUcjVCUGptLWQ3eEdFRF96NHVEdw==&trx_id=425916928\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_b7be7c9bc53a42d19d8a7f6d6a268fd6\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-11T11:20:47.471830\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_d638545d767d505aa2aec7dc657efd9c\"}', 1, '2026-03-11 15:20:50', '2026-03-11 15:20:50'),
(16, 17, '{\"id\":425916928,\"pending\":false,\"amount_cents\":307800,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":484267574,\"created_at\":\"2026-03-11T11:19:09.220124\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":307800,\"shipping_data\":{\"id\":233128911,\"first_name\":\"semicolon\",\"last_name\":\"soft\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"semicolonsales@gmail.com\",\"phone_number\":\"20100000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":484267574,\"order\":484267574},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":307800,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2SnRySDdpNjFld0tsWEtkbndweDVlQT09X2g5VG1rYWVwbzRsclk3RjJSb1pJWXc9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-11T11:19:27.412182\",\"transaction_processed_callback_responses\":[{\"response\":{\"status\":\"200\",\"content\":\"None\",\"headers\":\"{\'Date\': \'Wed, 11 Mar 2026 09:20:51 GMT\', \'Content-Type\': \'text\\/html; charset=UTF-8\', \'Content-Length\': \'0\', \'Connection\': \'keep-alive\', \'x-powered-by\': \'PHP\\/8.3.30\', \'cache-control\': \'no-cache, private\', \'x-turbo-charged-by\': \'LiteSpeed\', \'Strict-Transport-Security\': \'max-age=31536000; includeSubDomains\', \'X-Supersonic-CDN\': \'4734529908628494694\'}\",\"encoding\":\"UTF-8\"},\"callback_url\":\"https:\\/\\/trvlgate.com\\/payment\\/callback\",\"response_received_at\":\"2026-03-11T09:20:51.146093\"}],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":307800,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":307800,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260311,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-11T09:20:47.461637\",\"migs_order\":{\"id\":\"484267574\",\"amount\":3078,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_425916928_484\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-11T09:19:42.717Z\",\"merchantAmount\":3078,\"lastUpdatedTime\":\"2026-03-11T09:20:47.284Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":3078,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":3078},\"order_info\":\"484267574\",\"receipt_no\":\"607009077590\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"077590\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":3078,\"refunded_amount\":0,\"merchant_txn_ref\":\"425916928\",\"migs_transaction\":{\"id\":\"425916928\",\"stan\":\"77590\",\"type\":\"PAYMENT\",\"amount\":3078,\"source\":\"INTERNET\",\"receipt\":\"607009077590\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0311\",\"batch\":20260311,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-11\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0504\",\"reference\":\"_425916928\",\"authorizationCode\":\"077590\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":3078,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1773224353,\"extra\":{\"accept_order_id\":484267574,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":484267574,\"created_by\":null,\"is_partner\":false,\"amount_cents\":307800,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pNd056Z3dNQ3dpWTNWeWNtVnVZM2tpT2lKRlIxQWlMQ0pwYm5SbFozSmhkR2x2Ymw5cFpDSTZORGt3TWpnME1pd2liM0prWlhKZmFXUWlPalE0TkRJMk56VTNOQ3dpWW1sc2JHbHVaMTlrWVhSaElqcDdJbVpwY25OMFgyNWhiV1VpT2lKT1FTSXNJbXhoYzNSZmJtRnRaU0k2SWs1Qklpd2ljM1J5WldWMElqb2lUa0VpTENKaWRXbHNaR2x1WnlJNklrNUJJaXdpWm14dmIzSWlPaUpPUVNJc0ltRndZWEowYldWdWRDSTZJazVCSWl3aVkybDBlU0k2SWs1Qklpd2ljM1JoZEdVaU9pSk9RU0lzSW1OdmRXNTBjbmtpT2lKT1FTSXNJbVZ0WVdsc0lqb2lUa0ZBVGtFdVkyOXRJaXdpY0dodmJtVmZiblZ0WW1WeUlqb2lUa0VpTENKd2IzTjBZV3hmWTI5a1pTSTZJazVCSWl3aVpYaDBjbUZmWkdWelkzSnBjSFJwYjI0aU9pSk9RU0o5TENKc2IyTnJYMjl5WkdWeVgzZG9aVzVmY0dGcFpDSTZabUZzYzJVc0ltVjRkSEpoSWpwN0ltRmpZMlZ3ZEY5dmNtUmxjbDlwWkNJNk5EZzBNalkzTlRjMExDSnRaWEpqYUdGdWRGOXZjbVJsY2w5cFpDSTZiblZzYkgwc0luTnBibWRzWlY5d1lYbHRaVzUwWDJGMGRHVnRjSFFpT21aaGJITmxMQ0pqY21WaGRHVmtYMko1SWpwdWRXeHNMQ0pwYzE5d1lYSjBibVZ5SWpwbVlXeHpaU3dpYm1WNGRGOXdZWGx0Wlc1MFgybHVkR1Z1ZEdsdmJpSTZJbkJwWDNSbGMzUmZZamRpWlRkak9XSmpOVE5oTkRKa01UbGtPR0UzWmpaa05tRXlOamhtWkRZaUxDSmxlSEFpT2pFM056TXlNalF6TlROOS50M2FocUtKbkJlQkxid25NSFNkMmZhUy0tMUJUTDI2WDF5VE1EYXFzODNKSnRVQkoyYjdlam45NTV2V0dZYUluRnJUcjVCUGptLWQ3eEdFRF96NHVEdw==&trx_id=425916928\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_b7be7c9bc53a42d19d8a7f6d6a268fd6\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-11T11:20:51.152550\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_d638545d767d505aa2aec7dc657efd9c\"}', 1, '2026-03-11 15:20:56', '2026-03-11 15:20:56'),
(17, 18, '{\"id\":425921742,\"pending\":false,\"amount_cents\":4500,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":484273372,\"created_at\":\"2026-03-11T11:38:06.181736\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":4500,\"shipping_data\":{\"id\":233132124,\"first_name\":\"vendor\",\"last_name\":\"vendor\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"vendor@vendor.com\",\"phone_number\":\"201000000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":484273372,\"order\":484273372},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":4500,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2UmVPdTdyQXN4NzB2THB5ZzVMK0FTUT09XzhOVWpLT1k5cVh0WlNBNHBUQVNwZlE9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-11T11:38:16.827965\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":4500,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":4500,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260311,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-11T09:38:38.490592\",\"migs_order\":{\"id\":\"484273372\",\"amount\":45,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_425921742_484\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-11T09:38:32.193Z\",\"merchantAmount\":45,\"lastUpdatedTime\":\"2026-03-11T09:38:38.281Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":45,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":45},\"order_info\":\"484273372\",\"receipt_no\":\"607009087009\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"087009\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":45,\"refunded_amount\":0,\"merchant_txn_ref\":\"425921742\",\"migs_transaction\":{\"id\":\"425921742\",\"stan\":\"87009\",\"type\":\"PAYMENT\",\"amount\":45,\"source\":\"INTERNET\",\"receipt\":\"607009087009\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0311\",\"batch\":20260311,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-11\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0503\",\"reference\":\"_425921742\",\"authorizationCode\":\"087009\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":45,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1773225490,\"extra\":{\"accept_order_id\":484273372,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":484273372,\"created_by\":null,\"is_partner\":false,\"amount_cents\":4500,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pRMU1EQXNJbU4xY25KbGJtTjVJam9pUlVkUUlpd2lhVzUwWldkeVlYUnBiMjVmYVdRaU9qUTVNREk0TkRJc0ltOXlaR1Z5WDJsa0lqbzBPRFF5TnpNek56SXNJbUpwYkd4cGJtZGZaR0YwWVNJNmV5Sm1hWEp6ZEY5dVlXMWxJam9pVGtFaUxDSnNZWE4wWDI1aGJXVWlPaUpPUVNJc0luTjBjbVZsZENJNklrNUJJaXdpWW5WcGJHUnBibWNpT2lKT1FTSXNJbVpzYjI5eUlqb2lUa0VpTENKaGNHRnlkRzFsYm5RaU9pSk9RU0lzSW1OcGRIa2lPaUpPUVNJc0luTjBZWFJsSWpvaVRrRWlMQ0pqYjNWdWRISjVJam9pVGtFaUxDSmxiV0ZwYkNJNklrNUJRRTVCTG1OdmJTSXNJbkJvYjI1bFgyNTFiV0psY2lJNklrNUJJaXdpY0c5emRHRnNYMk52WkdVaU9pSk9RU0lzSW1WNGRISmhYMlJsYzJOeWFYQjBhVzl1SWpvaVRrRWlmU3dpYkc5amExOXZjbVJsY2w5M2FHVnVYM0JoYVdRaU9tWmhiSE5sTENKbGVIUnlZU0k2ZXlKaFkyTmxjSFJmYjNKa1pYSmZhV1FpT2pRNE5ESTNNek0zTWl3aWJXVnlZMmhoYm5SZmIzSmtaWEpmYVdRaU9tNTFiR3g5TENKemFXNW5iR1ZmY0dGNWJXVnVkRjloZEhSbGJYQjBJanBtWVd4elpTd2lZM0psWVhSbFpGOWllU0k2Ym5Wc2JDd2lhWE5mY0dGeWRHNWxjaUk2Wm1Gc2MyVXNJbTVsZUhSZmNHRjViV1Z1ZEY5cGJuUmxiblJwYjI0aU9pSndhVjkwWlhOMFgyUTRPVFJtWWpBeFpqUTBORFF4TW1KaU1HVXpNbVU0TkROak5EYzRZbUkySWl3aVpYaHdJam94Tnpjek1qSTFORGt3ZlEuc3ZWTTF6c3VtNFc4LVFzNWVNQzhNeFZGelJZQVpraTVxQ1Jvd0luUVJ5R21zdjZNQ0M5b2F1eXpoNUR2ZWtFeVg2NFFWcmJhMXpZTFljcHE3ekVFMVE=&trx_id=425921742\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_d894fb01f444412bb0e32e843c478bb6\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-11T11:38:38.500000\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_c6e0e5a1a71e56e0af1716634c798749\"}', 1, '2026-03-11 15:38:40', '2026-03-11 15:38:40'),
(18, 19, '{\"id\":425922263,\"pending\":false,\"amount_cents\":4500,\"success\":true,\"is_auth\":false,\"is_capture\":false,\"is_standalone_payment\":true,\"is_voided\":false,\"is_refunded\":false,\"is_3d_secure\":true,\"integration_id\":4902842,\"profile_id\":1012900,\"has_parent_transaction\":false,\"order\":{\"id\":484273870,\"created_at\":\"2026-03-11T11:39:37.228639\",\"delivery_needed\":false,\"merchant\":{\"id\":1012900,\"created_at\":\"2024-12-17T13:06:17.585066\",\"phones\":[\"+201024791856\"],\"company_emails\":null,\"company_name\":\"mohamed magdy\",\"state\":\"\",\"country\":\"EGY\",\"city\":\"Cairo\",\"postal_code\":\"\",\"street\":\"\"},\"collector\":null,\"amount_cents\":4500,\"shipping_data\":{\"id\":233132458,\"first_name\":\"vendor\",\"last_name\":\"vendor\",\"street\":\"NA\",\"building\":\"NA\",\"floor\":\"NA\",\"apartment\":\"NA\",\"city\":\"NA\",\"state\":\"NA\",\"country\":\"NA\",\"email\":\"vendor@vendor.com\",\"phone_number\":\"201000000000\",\"postal_code\":\"NA\",\"extra_description\":\"\",\"shipping_method\":\"UNK\",\"order_id\":484273870,\"order\":484273870},\"currency\":\"EGP\",\"is_payment_locked\":false,\"is_return\":false,\"is_cancel\":false,\"is_returned\":false,\"is_canceled\":false,\"merchant_order_id\":null,\"wallet_notification\":null,\"paid_amount_cents\":4500,\"notify_user_with_email\":false,\"items\":[],\"order_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2MXROYnNXRG44RFZHNkdkSnI2a3hHZz09X1VLc25NOGwxRXhmbEtDeFlCaVlMRXc9PQ\",\"commission_fees\":0,\"delivery_fees_cents\":0,\"delivery_vat_cents\":0,\"payment_method\":\"tbc\",\"merchant_staff_tag\":null,\"api_source\":\"QUICKLINK\",\"data\":[],\"payment_status\":\"PAID\",\"terminal_version\":null},\"created_at\":\"2026-03-11T11:40:08.153850\",\"transaction_processed_callback_responses\":[],\"currency\":\"EGP\",\"source_data\":{\"pan\":\"4242\",\"type\":\"card\",\"tenure\":null,\"sub_type\":\"Visa\"},\"api_source\":\"QUICKLINK\",\"terminal_id\":null,\"merchant_commission\":0,\"accept_fees\":0,\"installment\":null,\"discount_details\":[],\"amount_cents_bigint\":4500,\"is_void\":false,\"is_refund\":false,\"data\":{\"klass\":\"MigsPayment\",\"amount\":4500,\"acs_eci\":\"05\",\"message\":\"Approved\",\"batch_no\":20260311,\"card_num\":\"424242xxxxxx4242\",\"currency\":\"EGP\",\"merchant\":\"TESTMERCH_C_25P\",\"card_type\":\"VISA\",\"created_at\":\"2026-03-11T09:40:35.432902\",\"migs_order\":{\"id\":\"484273870\",\"amount\":45,\"status\":\"CAPTURED\",\"currency\":\"EGP\",\"reference\":\"_425922263_484\",\"chargeback\":{\"amount\":0,\"currency\":\"EGP\"},\"description\":\"PAYMOB mohamed magdy\",\"creationTime\":\"2026-03-11T09:40:23.332Z\",\"merchantAmount\":45,\"lastUpdatedTime\":\"2026-03-11T09:40:35.250Z\",\"merchantCurrency\":\"EGP\",\"acceptPartialAmount\":false,\"totalCapturedAmount\":45,\"totalRefundedAmount\":0,\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\",\"merchantCategoryCode\":\"7299\",\"totalAuthorizedAmount\":45},\"order_info\":\"484273870\",\"receipt_no\":\"607009082023\",\"migs_result\":\"SUCCESS\",\"secure_hash\":\"\",\"authorize_id\":\"082023\",\"transaction_no\":\"123456789012345\",\"avs_result_code\":\"\",\"captured_amount\":45,\"refunded_amount\":0,\"merchant_txn_ref\":\"425922263\",\"migs_transaction\":{\"id\":\"425922263\",\"stan\":\"82023\",\"type\":\"PAYMENT\",\"amount\":45,\"source\":\"INTERNET\",\"receipt\":\"607009082023\",\"acquirer\":{\"id\":\"BMNF_S2I\",\"date\":\"0311\",\"batch\":20260311,\"timeZone\":\"+0200\",\"merchantId\":\"MERCH_C_25P\",\"transactionId\":\"123456789012345\",\"settlementDate\":\"2026-03-11\"},\"currency\":\"EGP\",\"terminal\":\"BMNF0491\",\"reference\":\"_425922263\",\"authorizationCode\":\"082023\",\"authenticationStatus\":\"AUTHENTICATION_SUCCESSFUL\"},\"acq_response_code\":\"00\",\"authorised_amount\":45,\"txn_response_code\":\"APPROVED\",\"avs_acq_response_code\":\"00\",\"gateway_integration_pk\":4902842},\"is_hidden\":false,\"payment_key_claims\":{\"exp\":1773225580,\"extra\":{\"accept_order_id\":484273870,\"merchant_order_id\":null},\"user_id\":1885743,\"currency\":\"EGP\",\"order_id\":484273870,\"created_by\":null,\"is_partner\":false,\"amount_cents\":4500,\"billing_data\":{\"city\":\"NA\",\"email\":\"NA@NA.com\",\"floor\":\"NA\",\"state\":\"NA\",\"street\":\"NA\",\"country\":\"NA\",\"building\":\"NA\",\"apartment\":\"NA\",\"last_name\":\"NA\",\"first_name\":\"NA\",\"postal_code\":\"NA\",\"phone_number\":\"NA\",\"extra_description\":\"NA\"},\"redirect_url\":\"https:\\/\\/accept.paymob.com\\/unifiedcheckout\\/payment-status?payment_token=ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SjFjMlZ5WDJsa0lqb3hPRGcxTnpRekxDSmhiVzkxYm5SZlkyVnVkSE1pT2pRMU1EQXNJbU4xY25KbGJtTjVJam9pUlVkUUlpd2lhVzUwWldkeVlYUnBiMjVmYVdRaU9qUTVNREk0TkRJc0ltOXlaR1Z5WDJsa0lqbzBPRFF5TnpNNE56QXNJbUpwYkd4cGJtZGZaR0YwWVNJNmV5Sm1hWEp6ZEY5dVlXMWxJam9pVGtFaUxDSnNZWE4wWDI1aGJXVWlPaUpPUVNJc0luTjBjbVZsZENJNklrNUJJaXdpWW5WcGJHUnBibWNpT2lKT1FTSXNJbVpzYjI5eUlqb2lUa0VpTENKaGNHRnlkRzFsYm5RaU9pSk9RU0lzSW1OcGRIa2lPaUpPUVNJc0luTjBZWFJsSWpvaVRrRWlMQ0pqYjNWdWRISjVJam9pVGtFaUxDSmxiV0ZwYkNJNklrNUJRRTVCTG1OdmJTSXNJbkJvYjI1bFgyNTFiV0psY2lJNklrNUJJaXdpY0c5emRHRnNYMk52WkdVaU9pSk9RU0lzSW1WNGRISmhYMlJsYzJOeWFYQjBhVzl1SWpvaVRrRWlmU3dpYkc5amExOXZjbVJsY2w5M2FHVnVYM0JoYVdRaU9tWmhiSE5sTENKbGVIUnlZU0k2ZXlKaFkyTmxjSFJmYjNKa1pYSmZhV1FpT2pRNE5ESTNNemczTUN3aWJXVnlZMmhoYm5SZmIzSmtaWEpmYVdRaU9tNTFiR3g5TENKemFXNW5iR1ZmY0dGNWJXVnVkRjloZEhSbGJYQjBJanBtWVd4elpTd2lZM0psWVhSbFpGOWllU0k2Ym5Wc2JDd2lhWE5mY0dGeWRHNWxjaUk2Wm1Gc2MyVXNJbTVsZUhSZmNHRjViV1Z1ZEY5cGJuUmxiblJwYjI0aU9pSndhVjkwWlhOMFh6ZzBaRGM1Wm1WbVkyTm1ZalJqWlRCaE9XRmhZMlZrWW1Wa01qYzJZekUySWl3aVpYaHdJam94Tnpjek1qSTFOVGd3ZlEuMURSU0JfWGlXakJlUG15U2kzajQwM3RUNW5wUzhYdFhiZ2tNcmdSbFlsNWVhbGJnZWRqMFR2TkIwZ1ZORHJCVC04UVg5dlZiVVdCUTBZMmN5SlJRLUE=&trx_id=425922263\",\"integration_id\":4902842,\"lock_order_when_paid\":false,\"next_payment_intention\":\"pi_test_84d79fefccfb4ce0a9aacedbed276c16\",\"single_payment_attempt\":false},\"error_occured\":false,\"is_live\":false,\"other_endpoint_reference\":null,\"refunded_amount_cents\":0,\"refunded_amount_cents_bigint\":0,\"source_id\":-1,\"is_captured\":false,\"captured_amount\":0,\"captured_amount_bigint\":0,\"settlement_amount_cents_bigint\":0,\"merchant_staff_tag\":null,\"accept_fees_cents_bigint\":0,\"vat_cents_float\":null,\"vat_cents_bigint\":0,\"updated_at\":\"2026-03-11T11:40:35.442708\",\"is_settled\":false,\"bill_balanced\":false,\"is_bill\":false,\"owner\":1885743,\"parent_transaction\":null,\"unique_ref\":\"4902842_8fbfaf4ba44452f38488215617ca4bc5\"}', 1, '2026-03-11 15:40:37', '2026-03-11 15:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `need` tinyint(1) NOT NULL COMMENT '0= phone 1= IPAN',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `need`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Wallet', 0, 1, '2026-02-25 15:55:48', '2026-02-25 15:55:48'),
(2, 'حساب بنكى', 1, 1, '2026-02-25 15:57:22', '2026-02-25 15:57:22');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'create_admin', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(2, 'update_admin', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(3, 'read_admin', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(4, 'delete_admin', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(5, 'create_offer', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(6, 'update_offer', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(7, 'read_offer', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(8, 'delete_offer', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(9, 'create_bus', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(10, 'update_bus', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(11, 'read_bus', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(12, 'delete_bus', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(13, 'create_city', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(14, 'update_city', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(15, 'read_city', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(16, 'delete_city', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(17, 'create_bus_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(18, 'update_bus_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(19, 'read_bus_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(20, 'delete_bus_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(21, 'create_company', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(22, 'update_company', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(23, 'read_company', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(24, 'delete_company', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(25, 'create_country', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(26, 'update_country', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(27, 'read_country', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(28, 'delete_country', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(29, 'create_coupon', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(30, 'update_coupon', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(31, 'read_coupon', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(32, 'delete_coupon', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(33, 'create_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(34, 'update_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(35, 'read_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(36, 'delete_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(37, 'create_fav', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(38, 'update_fav', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(39, 'read_fav', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(40, 'delete_fav', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(41, 'create_lodge', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(42, 'update_lodge', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(43, 'read_lodge', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(44, 'delete_lodge', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(45, 'create_model_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(46, 'update_model_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(47, 'read_model_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(48, 'delete_model_facility', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(49, 'create_organization', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(50, 'update_organization', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(51, 'read_organization', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(52, 'delete_organization', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(53, 'create_organization_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(54, 'update_organization_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(55, 'read_organization_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(56, 'delete_organization_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(57, 'create_organization_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(58, 'update_organization_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(59, 'read_organization_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(60, 'delete_organization_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(61, 'create_payment_method', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(62, 'update_payment_method', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(63, 'read_payment_method', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(64, 'delete_payment_method', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(65, 'create_place', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(66, 'update_place', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(67, 'read_place', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(68, 'delete_place', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(69, 'create_package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(70, 'update_package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(71, 'read_package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(72, 'delete_package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(73, 'create_Vendor_Offer_Package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(74, 'update_Vendor_Offer_Package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(75, 'read_Vendor_Offer_Package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(76, 'delete_Vendor_Offer_Package', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(77, 'create_rate_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(78, 'update_rate_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(79, 'read_rate_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(80, 'delete_rate_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(81, 'create_rate', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(82, 'update_rate', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(83, 'read_rate', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(84, 'delete_rate', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(85, 'create_other_app', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(86, 'update_other_app', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(87, 'read_other_app', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(88, 'delete_other_app', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(89, 'create_role', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(90, 'update_role', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(91, 'read_role', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(92, 'delete_role', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(93, 'create_security_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(94, 'update_security_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(95, 'read_security_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(96, 'delete_security_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(97, 'create_restaurant_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(98, 'update_restaurant_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(99, 'read_restaurant_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(100, 'delete_restaurant_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(101, 'create_restaurant_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(102, 'update_restaurant_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(103, 'read_restaurant_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(104, 'delete_restaurant_hours', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(105, 'create_restaurant_menu_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(106, 'update_restaurant_menu_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(107, 'read_restaurant_menu_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(108, 'delete_restaurant_menu_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(109, 'create_restaurant_menu', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(110, 'update_restaurant_menu', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(111, 'read_restaurant_menu', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(112, 'delete_restaurant_menu', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(113, 'create_restaurant_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(114, 'update_restaurant_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(115, 'read_restaurant_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(116, 'delete_restaurant_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(117, 'create_restaurant_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(118, 'update_restaurant_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(119, 'read_restaurant_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(120, 'delete_restaurant_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(121, 'create_restaurant', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(122, 'update_restaurant', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(123, 'read_restaurant', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(124, 'delete_restaurant', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(125, 'create_room_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(126, 'update_room_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(127, 'read_room_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(128, 'delete_room_reservation_details', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(129, 'create_room_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(130, 'update_room_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(131, 'read_room_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(132, 'delete_room_reservation', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(133, 'create_way_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(134, 'update_way_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(135, 'read_way_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(136, 'delete_way_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(137, 'create_way_service_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(138, 'update_way_service_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(139, 'read_way_service_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(140, 'delete_way_service_category', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(141, 'create_way', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(142, 'update_way', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(143, 'read_way', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(144, 'delete_way', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(145, 'create_vendor', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(146, 'update_vendor', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(147, 'read_vendor', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(148, 'delete_vendor', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(149, 'create_module', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(150, 'update_module', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(151, 'read_module', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(152, 'delete_module', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(153, 'create_bus_model', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(154, 'update_bus_model', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(155, 'read_bus_model', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(156, 'delete_bus_model', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(157, 'create_user', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(158, 'update_user', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(159, 'read_user', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(160, 'delete_user', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(161, 'create_sub_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(162, 'update_sub_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(163, 'read_sub_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(164, 'delete_sub_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(165, 'create_contact_us', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(166, 'update_contact_us', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(167, 'read_contact_us', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(168, 'delete_contact_us', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(169, 'create_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(170, 'update_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(171, 'read_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(172, 'delete_service', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(173, 'create_suitcase', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(174, 'update_suitcase', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(175, 'read_suitcase', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(176, 'delete_suitcase', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(177, 'create_withdraw_point', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(178, 'update_withdraw_point', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(179, 'read_withdraw_point', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(180, 'delete_withdraw_point', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(181, 'create_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(182, 'update_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(183, 'read_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(184, 'delete_setting', 'admin', '2026-02-25 08:44:36', '2026-02-25 08:44:36'),
(186, 'create_car_model', 'admin', '2026-06-04 19:22:57', '2026-06-04 19:22:57'),
(187, 'update_car_model', 'admin', '2026-06-04 19:22:58', '2026-06-04 19:22:58'),
(188, 'read_car_model', 'admin', '2026-06-04 19:22:58', '2026-06-04 19:22:58'),
(189, 'delete_car_model', 'admin', '2026-06-04 19:22:58', '2026-06-04 19:22:58'),
(190, 'create_car_reservation', 'admin', '2026-06-05 00:49:12', '2026-06-05 00:49:12'),
(191, 'update_car_reservation', 'admin', '2026-06-05 00:49:12', '2026-06-05 00:49:12'),
(192, 'read_car_reservation', 'admin', '2026-06-05 00:49:13', '2026-06-05 00:49:13'),
(193, 'delete_car_reservation', 'admin', '2026-06-05 00:49:13', '2026-06-05 00:49:13'),
(194, 'create_car_reservations', 'admin', '2026-06-06 21:35:58', '2026-06-06 21:35:58'),
(195, 'update_car_reservations', 'admin', '2026-06-06 21:35:58', '2026-06-06 21:35:58'),
(196, 'read_car_reservations', 'admin', '2026-06-06 21:35:58', '2026-06-06 21:35:58'),
(197, 'delete_car_reservations', 'admin', '2026-06-06 21:35:58', '2026-06-06 21:35:58');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `point_histories`
--

CREATE TABLE `point_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `points` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_table` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rates`
--

CREATE TABLE `rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `comment` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `average` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ratable_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ratable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rate_details`
--

CREATE TABLE `rate_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rate_id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservation_payments`
--

CREATE TABLE `reservation_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reservationable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reservationable_id` bigint(20) UNSIGNED NOT NULL,
  `reference_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` enum('residence','transportation','restaurant','entertainment','other','suitcase') COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 for failed 1 for success',
  `payment_response` longtext COLLATE utf8mb4_unicode_ci,
  `total_price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservation_payments`
--

INSERT INTO `reservation_payments` (`id`, `reservationable_type`, `reservationable_id`, `reference_id`, `module`, `transaction_id`, `payment_status`, `payment_response`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\RoomReservation', 2, '478749218', 'residence', NULL, 0, '{\"id\":646716,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/XrbWO\",\"amount_cents\":248000,\"amount_cents_bigint\":248000,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T12:21:55.825281\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2UXJxVDBGMm45Skh3TXNESE9wdFk5UT09X1kwRmN6aVozZWYwdURSbUlTVldZSlE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478749218}', '2480', '2026-03-02 17:21:56', '2026-03-02 17:21:56'),
(2, 'App\\Models\\RoomReservation', 1, '478749470', 'residence', NULL, 0, '{\"id\":646717,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/WzloS\",\"amount_cents\":310000,\"amount_cents_bigint\":310000,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T12:22:35.268882\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2QXRtSmJTMTRzdG5QRXpoNFlhTVRFZz09X1h6b0thQkszUzVnbFNkaVA1QkdtZXc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478749470}', '3100', '2026-03-02 17:22:36', '2026-03-02 17:22:36'),
(3, 'App\\Models\\RestaurantReservation', 1, '478827231', 'restaurant', '421294690', 1, '{\"id\":646934,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/8F1gL\",\"amount_cents\":38080,\"amount_cents_bigint\":38080,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T14:45:43.937915\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2Q2Z0bzdLOU1QbDdmdlQxdytNanc4Zz09X01tVDJqd29UYTJvbUZCazJkd3FpQXc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478827231}', '380.8', '2026-03-02 17:25:07', '2026-03-02 19:46:27'),
(4, 'App\\Models\\BusReservation', 1, '478758996', 'transportation', '421235727', 1, '{\"id\":646738,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/mwIm4\",\"amount_cents\":4680,\"amount_cents_bigint\":4680,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T12:45:53.123054\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2TUNVWk9vVFVSUC93SnJqT2FIOURmdz09X3ZZWlpjR2VGVlpnSE5rYkJsYWdlaUE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478758996}', '46.8', '2026-03-02 17:45:53', '2026-03-02 17:46:33'),
(5, 'App\\Models\\OrganizationReservation', 1, '478775260', 'entertainment', NULL, 0, '{\"id\":646780,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/6ntoA\",\"amount_cents\":22800,\"amount_cents_bigint\":22800,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T13:17:13.316414\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2NFNOSHBnYmF6MDVOYUNRMm85RzVwQT09X09idm9uTlJTNk00bjAvb1kwd3VxTXc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478775260}', '228', '2026-03-02 18:17:13', '2026-03-02 18:17:13'),
(6, 'App\\Models\\RestaurantReservation', 1, '478776652', 'restaurant', '421250951', 1, '{\"id\":646786,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/Xa3b4\",\"amount_cents\":38080,\"amount_cents_bigint\":38080,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T13:19:42.578325\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2bXB6dlJBaTdQVmI2WTJJL1pkb1pVUT09X3pHeDd5cmQ4NnM1cHJ1QWozcTV2cXc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478776652}', '380.8', '2026-03-02 18:19:43', '2026-03-02 18:20:32'),
(7, 'App\\Models\\RestaurantReservation', 1, '478777432', 'restaurant', NULL, 0, '{\"id\":646789,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/bHLwC\",\"amount_cents\":38080,\"amount_cents_bigint\":38080,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T13:21:11.120033\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2a05jYzJ6MGZ0L29Pd2gyNmxhUjRHZz09X0pmWnhQOThhRzEzczVZVEx1L1NyUVE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478777432}', '380.8', '2026-03-02 18:21:11', '2026-03-02 18:21:11'),
(8, 'App\\Models\\RestaurantReservation', 1, '478784382', 'restaurant', '421257790', 1, '{\"id\":646813,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/dpoum\",\"amount_cents\":38080,\"amount_cents_bigint\":38080,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-02T13:34:10.380880\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2UEFnSGNUT2lrUVV5bkVoWDNuZEsydz09X0wvaE5ZSFRxWVFreFZ4R2d2eEhtQlE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":478784382}', '380.8', '2026-03-02 18:34:11', '2026-03-02 18:35:42'),
(9, 'App\\Models\\RoomReservation', 7, '479971216', 'residence', NULL, 0, '{\"id\":649771,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/7cHDG\",\"amount_cents\":620000,\"amount_cents_bigint\":620000,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-04T11:12:10.958298\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2WURJWXNIdjN0amRSQ1Y5bmVUeFJBZz09X3ZiejgxYTdFVmd4Ym80ZFhvUnczSVE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":479971216}', '6200', '2026-03-04 16:12:11', '2026-03-04 16:12:11'),
(10, 'App\\Models\\RoomReservation', 8, '479972748', 'residence', NULL, 0, '{\"id\":649781,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/tQn9X\",\"amount_cents\":620000,\"amount_cents_bigint\":620000,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-04T11:16:20.256511\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2VjFNM1dlUThnZGRKTGdqL2pwd2s1QT09X0hDZGVhcjY5eVdUSDY4OURPVEJiWHc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":479972748}', '6200', '2026-03-04 16:16:07', '2026-03-04 16:16:20'),
(11, 'App\\Models\\RoomReservation', 9, '479974309', 'residence', '422256958', 1, '{\"id\":649788,\"currency\":null,\"client_info\":{\"email\":\"ayaomarhagres@gmail.com\",\"full_name\":\"aya account\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/AotBK\",\"amount_cents\":248000,\"amount_cents_bigint\":248000,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-04T11:21:14.035014\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2ZlB3eC96VlNRZnR0a3FTbmJ1VzNKZz09XzNqMnNOTkxtVnN2cUNnTzlXTlJFQ2c9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":479974309}', '2480', '2026-03-04 16:21:14', '2026-03-04 16:22:35'),
(12, 'App\\Models\\RestaurantReservation', 2, '479977336', 'restaurant', NULL, 0, '{\"id\":649804,\"currency\":null,\"client_info\":{\"email\":\"ayaomarhagres@gmail.com\",\"full_name\":\"aya account\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/CD3kg\",\"amount_cents\":2480,\"amount_cents_bigint\":2480,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-04T11:30:24.000660\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2bGdmM3RCaVpnUWMwOGJ4Zit4cThxQT09X3JqaDVBbkY0bWx3MUNrdUN2ODAvdnc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":479977336}', '24.8', '2026-03-04 16:30:24', '2026-03-04 16:30:24'),
(13, 'App\\Models\\OrganizationReservation', 2, '479978761', 'entertainment', '422260671', 1, '{\"id\":649808,\"currency\":null,\"client_info\":{\"email\":\"ayaomarhagres@gmail.com\",\"full_name\":\"aya account\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/Ws0cX\",\"amount_cents\":22800,\"amount_cents_bigint\":22800,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-04T11:34:49.393143\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2aG5mU1h6RWgvTzNjRGx1dUJEQkd2dz09X2VsSi9OS1J1QmlWRWpTVEp5ZXBSMEE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":479978761}', '228', '2026-03-04 16:34:50', '2026-03-04 16:35:37'),
(14, 'App\\Models\\RoomReservation', 10, '484245087', 'residence', '425898193', 1, '{\"id\":661008,\"currency\":null,\"client_info\":{\"email\":\"ayaomarhagres@gmail.com\",\"full_name\":\"aya aya\",\"phone_number\":\"+201020905806\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/eUn42\",\"amount_cents\":310000,\"amount_cents_bigint\":310000,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-11T09:52:43.276770\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2b2h2RFRQQkM1ZmhaS2VrYTZXOVNYUT09X0xjQXRHQ2huRjNXTU1aUTVKL0I5bEE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":484245087}', '3100', '2026-03-11 13:52:43', '2026-03-11 13:53:39'),
(15, 'App\\Models\\RestaurantReservation', 5, '484246908', 'restaurant', NULL, 0, '{\"id\":661013,\"currency\":null,\"client_info\":{\"email\":\"ayaomarhagres@gmail.com\",\"full_name\":\"aya aya\",\"phone_number\":\"+201020905806\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/KV73b\",\"amount_cents\":2380,\"amount_cents_bigint\":2380,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-11T10:01:28.393009\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2WklRYk40d2hXclYwNWxSYW1NSDRQQT09X2dDMmt2RGhtZkE4S2wvTWdqbUpDK0E9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":484246908}', '23.8', '2026-03-11 14:01:02', '2026-03-11 14:01:28'),
(16, 'App\\Models\\OrganizationReservation', 5, '484248283', 'entertainment', NULL, 0, '{\"id\":661018,\"currency\":null,\"client_info\":{\"email\":\"ayaomarhagres@gmail.com\",\"full_name\":\"aya aya\",\"phone_number\":\"+201020905806\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/RXdMc\",\"amount_cents\":22800,\"amount_cents_bigint\":22800,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-11T10:07:29.193309\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2OGUwVVRrY1pYd3lNR2dla0pXTFJiUT09X1BmOWVZb3R3QWlqL2s2ak9oakFiMFE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":484248283}', '228', '2026-03-11 14:06:52', '2026-03-11 14:07:29'),
(17, 'App\\Models\\suitcaseReservation', 1, '484267574', 'suitcase', '425916928', 1, '{\"id\":661385,\"currency\":null,\"client_info\":{\"email\":\"semicolonsales@gmail.com\",\"full_name\":\"semicolon soft\",\"phone_number\":\"+20100000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/GiHbx\",\"amount_cents\":307800,\"amount_cents_bigint\":307800,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-11T11:19:09.110966\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2SnRySDdpNjFld0tsWEtkbndweDVlQT09X2g5VG1rYWVwbzRsclk3RjJSb1pJWXc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":484267574}', '3078', '2026-03-11 15:19:09', '2026-03-11 15:20:50'),
(18, 'App\\Models\\VendorOfferPackage', 2, '484273372', 'other', '425921742', 1, '{\"id\":661409,\"currency\":null,\"client_info\":{\"email\":\"vendor@vendor.com\",\"full_name\":\"vendor vendor\",\"phone_number\":\"+201000000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/OlYoX\",\"amount_cents\":4500,\"amount_cents_bigint\":4500,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-11T11:38:06.063321\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2UmVPdTdyQXN4NzB2THB5ZzVMK0FTUT09XzhOVWpLT1k5cVh0WlNBNHBUQVNwZlE9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":484273372}', '45', '2026-03-11 15:38:06', '2026-03-11 15:38:40'),
(19, 'App\\Models\\VendorOfferPackage', 3, '484273870', 'other', '425922263', 1, '{\"id\":661411,\"currency\":null,\"client_info\":{\"email\":\"vendor@vendor.com\",\"full_name\":\"vendor vendor\",\"phone_number\":\"+201000000000\"},\"reference_id\":null,\"shorten_url\":\"https:\\/\\/paymob.link\\/dmpwc\",\"amount_cents\":4500,\"amount_cents_bigint\":4500,\"payment_link_image\":null,\"description\":null,\"created_at\":\"2026-03-11T11:39:37.118766\",\"expires_at\":null,\"client_url\":\"https:\\/\\/accept.paymob.com\\/api\\/ecommerce\\/payment-links\\/unrestricted?token=LRR2MXROYnNXRG44RFZHNkdkSnI2a3hHZz09X1VLc25NOGwxRXhmbEtDeFlCaVlMRXc9PQ\",\"origin\":2,\"merchant_staff_tag\":null,\"state\":\"created\",\"paid_at\":null,\"redirection_url\":null,\"notification_url\":null,\"order\":484273870}', '45', '2026-03-11 15:39:37', '2026-03-11 15:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `restaurant_category_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `has_menu` tinyint(1) NOT NULL DEFAULT '0',
  `vat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `rule` text COLLATE utf8mb4_unicode_ci,
  `client_count` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `name`, `logo`, `about`, `location`, `restaurant_category_id`, `vendor_id`, `status`, `has_menu`, `vat`, `rule`, `client_count`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"مطعم مشويات\",\"en\":\"Grill restaurant\"}', 'storage/Restaurant/27061772011509.webp', '{\"ar\":\"نوع من المطاعم المتخصّصة في تقديم أطباق اللحوم المشوية على الفحم أو على الشواية، وتُعدّ من أشهر المطاعم في الشرق الأوسط والعالم العربي، وتتميز بتقديم أطعمة ذات نكهات غنيّة ومُحبّبة لدى الكثير من الناس.\"}', '30.019507451413507,31.259157412608413', 1, 1, 1, 0, '10', 'الخصوصية وحماية البيانات\r\n\r\nنحترم خصوصيتك، ونلتزم بحماية بياناتك وفق سياسة الخصوصية الخاصة بنا.\r\n\r\nلا نشارك معلوماتك مع أطراف خارجية إلا بموافقتك أو كما يقتضي القانون.\r\n\r\n6. المدفوعات والاسترجاع\r\n\r\nأي مدفوعات تتم (إن وُجدت) تكون طبقًا للأسعار المعروضة وقت الدفع.\r\n\r\nيجوز استرجاع الأموال أو التعديل طبقًا لسياسة الاسترجاع المعمول بها.', NULL, '2026-02-25 16:25:09', '2026-02-25 16:25:59'),
(2, '{\"ar\":\"مطعم سمك\",\"en\":\"Fish restaurant\"}', 'storage/Restaurant/95051772011726.webp', '{\"ar\":\"نوع من المطاعم المتخصّصة في تقديم أطباق الاسماك الفاخرة ، وتُعدّ من أشهر المطاعم في الشرق الأوسط والعالم العربي، وتتميز بتقديم أطعمة ذات نكهات غنيّة ومُحبّبة لدى الكثير من الناس.\",\"en\":\"test\"}', '28.603066852972237,34.67886942326934', 2, 1, 1, 1, '5', '<p>نحترم خصوصيتك، ونلتزم بحماية بياناتك وفق سياسة الخصوصية الخاصة بنا. لا نشارك معلوماتك مع أطراف خارجية إلا بموافقتك أو كما يقتضي القانون.</p>', NULL, '2026-02-25 16:28:46', '2026-03-08 14:54:50');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_categories`
--

CREATE TABLE `restaurant_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_categories`
--

INSERT INTO `restaurant_categories` (`id`, `name`, `status`, `module_id`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"مشويات\",\"en\":\"Grill\"}', 1, 3, '2026-02-25 16:21:48', '2026-02-25 16:21:48'),
(2, '{\"ar\":\"أسماك\",\"en\":\"Fish\"}', 1, 3, '2026-02-25 16:22:05', '2026-02-25 16:22:05');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_hours`
--

CREATE TABLE `restaurant_hours` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `restaurant_id` bigint(20) UNSIGNED NOT NULL,
  `from` time NOT NULL,
  `to` time NOT NULL,
  `fromDay` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `toDay` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_hours`
--

INSERT INTO `restaurant_hours` (`id`, `restaurant_id`, `from`, `to`, `fromDay`, `toDay`, `created_at`, `updated_at`) VALUES
(22, 2, '09:27:00', '17:27:00', 'Sunday', 'Thursday', '2026-03-09 16:53:14', '2026-03-09 16:53:14');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_menus`
--

CREATE TABLE `restaurant_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `restaurant_id` bigint(20) UNSIGNED NOT NULL,
  `restaurant_menu_category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_menus`
--

INSERT INTO `restaurant_menus` (`id`, `title`, `image`, `description`, `price`, `discount`, `status`, `restaurant_id`, `restaurant_menu_category_id`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"صينية سيفود\",\"en\":\"Seafood tray\"}', 'storage/Restaurant/66481772013822.webp', '{\"ar\":\"صينية سيفود\"}', '4000', '3', 1, 2, 2, '2026-02-25 17:03:42', '2026-02-25 17:03:42');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_menu_categories`
--

CREATE TABLE `restaurant_menu_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `restaurant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_menu_categories`
--

INSERT INTO `restaurant_menu_categories` (`id`, `name`, `status`, `restaurant_id`, `created_at`, `updated_at`) VALUES
(2, '{\"ar\":\"الوجبات\",\"en\":\"meals\"}', 1, 2, '2026-02-25 17:00:48', '2026-02-25 17:01:10'),
(3, '{\"ar\":\"السلطات\",\"en\":\"salad\"}', 1, 2, '2026-02-25 17:01:24', '2026-02-25 17:01:24');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_reservations`
--

CREATE TABLE `restaurant_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_count` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `restaurant_id` bigint(20) UNSIGNED NOT NULL,
  `total_price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'total price of the reservation',
  `discount` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_price_after_vat` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'total price of the reservation after adding vat',
  `process` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0 for pending 1 for processed 2 for completed 3 for cancelled',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_reservations`
--

INSERT INTO `restaurant_reservations` (`id`, `user_name`, `user_phone`, `client_count`, `date`, `restaurant_id`, `total_price`, `discount`, `total_price_after_vat`, `process`, `cancelled_at`, `user_id`, `created_at`, `updated_at`) VALUES
(3, 'gfdgdf', '1027639683', '33', '2026-03-10', 2, '330', NULL, '392.7', 0, NULL, 39, '2026-03-08 14:35:59', '2026-03-08 14:35:59'),
(4, 'jjgjf', '1027639683', '5', '2026-03-10', 2, '50', NULL, '59.5', 0, NULL, 39, '2026-03-08 14:44:09', '2026-03-08 14:44:09'),
(5, 'aya', '1020905236', '2', '2026-03-11', 2, '20', NULL, '23.8', 0, NULL, 44, '2026-03-11 14:00:41', '2026-03-11 14:00:41');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_reservation_details`
--

CREATE TABLE `restaurant_reservation_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `restaurant_menu_id` bigint(20) UNSIGNED NOT NULL,
  `count` int(11) NOT NULL COMMENT 'count of meals',
  `restaurant_reservation_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'admin', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1),
(83, 1),
(84, 1),
(85, 1),
(86, 1),
(87, 1),
(88, 1),
(89, 1),
(90, 1),
(91, 1),
(92, 1),
(93, 1),
(94, 1),
(95, 1),
(96, 1),
(97, 1),
(98, 1),
(99, 1),
(100, 1),
(101, 1),
(102, 1),
(103, 1),
(104, 1),
(105, 1),
(106, 1),
(107, 1),
(108, 1),
(109, 1),
(110, 1),
(111, 1),
(112, 1),
(113, 1),
(114, 1),
(115, 1),
(116, 1),
(117, 1),
(118, 1),
(119, 1),
(120, 1),
(121, 1),
(122, 1),
(123, 1),
(124, 1),
(125, 1),
(126, 1),
(127, 1),
(128, 1),
(129, 1),
(130, 1),
(131, 1),
(132, 1),
(133, 1),
(134, 1),
(135, 1),
(136, 1),
(137, 1),
(138, 1),
(139, 1),
(140, 1),
(141, 1),
(142, 1),
(143, 1),
(144, 1),
(145, 1),
(146, 1),
(147, 1),
(148, 1),
(149, 1),
(150, 1),
(151, 1),
(152, 1),
(153, 1),
(154, 1),
(155, 1),
(156, 1),
(157, 1),
(158, 1),
(159, 1),
(160, 1),
(161, 1),
(162, 1),
(163, 1),
(164, 1),
(165, 1),
(166, 1),
(167, 1),
(168, 1),
(169, 1),
(170, 1),
(171, 1),
(172, 1),
(173, 1),
(174, 1),
(175, 1),
(176, 1),
(177, 1),
(178, 1),
(179, 1),
(180, 1),
(181, 1),
(182, 1),
(183, 1),
(184, 1),
(186, 1),
(187, 1),
(188, 1),
(189, 1),
(190, 1),
(191, 1),
(192, 1),
(193, 1),
(194, 1),
(195, 1),
(196, 1),
(197, 1);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `beds` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `lodge_id` bigint(20) UNSIGNED NOT NULL,
  `type` tinyint(4) NOT NULL COMMENT '0 single 1 double 2 triple',
  `recommend_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room_reservations`
--

CREATE TABLE `room_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `to` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `process` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0 for pending 1 for processed 2 for completed 3 for cancelled',
  `total_price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_price_after_vat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'total price after  vat',
  `total_nights` int(11) NOT NULL,
  `discount` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_offered` tinyint(1) NOT NULL DEFAULT '0',
  `offer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `offer_percentage` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_reservations`
--

INSERT INTO `room_reservations` (`id`, `from`, `to`, `user_id`, `process`, `total_price`, `total_price_after_vat`, `total_nights`, `discount`, `guest`, `is_offered`, `offer_id`, `offer_percentage`, `cancelled_at`, `created_at`, `updated_at`) VALUES
(8, '2026-03-08', '2026-03-09', 39, 0, '5000', '6200', 1, NULL, '3', 0, NULL, NULL, NULL, '2026-03-04 16:16:00', '2026-03-04 16:16:00'),
(10, '2026-03-11', '2026-03-12', 44, 1, '2500', '3100', 1, NULL, '1', 0, NULL, NULL, NULL, '2026-03-11 13:52:29', '2026-03-11 13:53:44'),
(11, '2026-03-18', '2026-03-19', 39, 0, '4275', '5301', 1, NULL, '1', 1, 1, '5', NULL, '2026-03-18 15:09:58', '2026-03-18 15:09:58');

-- --------------------------------------------------------

--
-- Table structure for table `room_reservation_details`
--

CREATE TABLE `room_reservation_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_reservation_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `image`, `status`, `module_id`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"سوبر ماركت\",\"en\":\"subermarket\"}', 'storage/Service/25091772012681.webp', 1, 4, '2026-02-25 16:44:41', '2026-02-25 16:44:49'),
(2, '{\"ar\":\"جزارة\",\"en\":\"Butchery\"}', 'storage/Service/35441772012719.webp', 1, 4, '2026-02-25 16:45:19', '2026-02-25 16:45:19');

-- --------------------------------------------------------

--
-- Table structure for table `sub_services`
--

CREATE TABLE `sub_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_services`
--

INSERT INTO `sub_services` (`id`, `title`, `logo`, `service_id`, `status`, `location`, `whatsapp`, `phone`, `about`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"ماركت الشهيد\",\"en\":\"Elshahed Market\"}', 'storage/SubService/53271772012858.webp', 1, 1, '26.800299238680783,30.089729075099367', '01000000000', '01000000000', '{\"ar\":\"ماركت الشهيد\",\"en\":\"Elshahed Market\"}', '2026-02-25 16:47:38', '2026-03-11 18:06:15');

-- --------------------------------------------------------

--
-- Table structure for table `suitcases`
--

CREATE TABLE `suitcases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount` double(8,2) NOT NULL DEFAULT '0.00',
  `night_count` int(11) NOT NULL,
  `rule` longtext COLLATE utf8mb4_unicode_ci,
  `status` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0: pending, 1: approved, 2: rejected',
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suitcases`
--

INSERT INTO `suitcases` (`id`, `title`, `description`, `price`, `image`, `discount`, `night_count`, `rule`, `status`, `vendor_id`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"حقيبة سفر\",\"en\":\"suitcase\"}', '{\"ar\":\"حقيبة سفر\",\"en\":\"suitcase\"}', '3000', 'storage/suitcase/56181773219257.webp', 10.00, 4, 'test', 1, 1, '2026-03-11 14:54:17', '2026-03-11 14:54:46');

-- --------------------------------------------------------

--
-- Table structure for table `suitcase_reservations`
--

CREATE TABLE `suitcase_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `suitcase_trip_date_id` bigint(20) UNSIGNED NOT NULL,
  `total_price_after_vat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'total price after  vat',
  `total_price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'total price after add discount if return',
  `discount` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `process` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0 for pending 1 for processed 2 for completed 3 for cancelled',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `guests` int(11) NOT NULL DEFAULT '1' COMMENT 'number of guests',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suitcase_reservations`
--

INSERT INTO `suitcase_reservations` (`id`, `user_id`, `suitcase_trip_date_id`, `total_price_after_vat`, `total_price`, `discount`, `process`, `cancelled_at`, `guests`, `created_at`, `updated_at`) VALUES
(1, 39, 1, '3078', '2700', NULL, 1, NULL, 1, '2026-03-11 15:18:56', '2026-03-11 15:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `suitcaste_trip_dates`
--

CREATE TABLE `suitcaste_trip_dates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `suitcase_id` bigint(20) UNSIGNED NOT NULL,
  `from` date NOT NULL,
  `to` date NOT NULL,
  `subscriber_count` int(11) NOT NULL DEFAULT '0',
  `used` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suitcaste_trip_dates`
--

INSERT INTO `suitcaste_trip_dates` (`id`, `suitcase_id`, `from`, `to`, `subscriber_count`, `used`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-03-13', '2026-03-17', 50, 1, '2026-03-11 14:54:17', '2026-03-11 15:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `auth_uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_mail_id` bigint(20) UNSIGNED DEFAULT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verify` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `parent_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `points` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `auth_uuid`, `name`, `user_mail_id`, `code`, `email`, `image`, `google_id`, `email_verify`, `status`, `parent_code`, `password`, `points`, `created_at`, `updated_at`, `phone`) VALUES
(17, 'cfe898ec-4390-40f3-8a3d-d9abb011ce72', 'amme', 13, '91997396043', 'mahmoud74amer8@gmail.com', NULL, NULL, '1', 1, NULL, '$2y$10$ySR8sGxt44SgXtmQ7.wyf..BqDfJu/rKZoCD7Br8UoSBt/Y.N4QZi', 0, '2026-02-25 16:49:28', '2026-02-25 16:50:01', '+201021474857'),
(21, 'b13ab827-6835-4823-a254-a246a90eca26', 'Mahmoud Amer', NULL, '94291500912', 'mahmoud74amer@gmail.com', 'https://lh3.googleusercontent.com/a/ACg8ocJg_sOf0QCuStfgmCTQzb8E0iOpwPx8Kn9o3rsLU2WlufQP0geH=s96-c', '118147342786080942083', NULL, 1, NULL, '$2y$10$sZh9OY/qFB7z6aFC9GGig.bEH4HWf4mn3jOreNx4/DdsvSjHy.UtO', 0, '2026-03-01 19:05:27', '2026-03-01 19:05:27', NULL),
(23, 'f666b14d-d11d-49e0-a3b2-d924e32c2a6f', 'shuvai jani maregedze', NULL, '94598739524', 'shoejay80@gmail.com', 'https://lh3.googleusercontent.com/a/ACg8ocIZHefF714KWPmXaOvr_avv-s01PQMwSZzNeW3DhztMjqKaX35CGA=s96-c', '106530520727204678128', NULL, 1, NULL, '$2y$10$E76Mu9cDMrGDgCfNpckbUuMP2iILr58v9olR5tLy2sOyGV4qXqaFe', 0, '2026-03-02 16:37:38', '2026-03-02 16:37:38', NULL),
(39, '90b2abf7-1c28-4922-8f4b-d5b9cbe82844', 'semicolon soft', 15, '88600506007', 'semicolonsales@gmail.com', 'storage/users/92971773218281.webp', '116456341637295042875', NULL, 1, NULL, '$2y$10$LAuhgcbdA0fRQoEeKztrje0Fk7LGRycN7MyjHNZyImVGsxhsttzOW', 0, '2026-03-04 16:15:02', '2026-03-11 14:38:02', NULL),
(41, 'c4048922-749d-4d32-9d8b-761875a9b013', 'Apple Account', 22, '68808447424', 'fysmw4n2yy@privaterelay.appleid.com', NULL, NULL, NULL, 1, NULL, '$2y$10$IwJ1RjUpfPZGOIyoyYVbI.IxkcucXVNN18Yi1.d8zGKwG1sABDble', 0, '2026-03-07 04:23:55', '2026-03-07 04:23:55', NULL),
(42, 'cd1be7e0-f0ef-447e-bb90-d2e500ad55b1', 'كريم باشا البلد', 23, '58028632355', 'kariemibrahiem110@gmail.com', NULL, NULL, '1', 1, NULL, '$2y$10$IEaZgy6oUQalH4UxTI.GIOsGkEJoVQB.8HozykqFyRXwK7.BnwvbK', 0, '2026-03-08 14:04:38', '2026-03-18 17:16:16', '+201282119707'),
(43, '70212052-db97-45af-bf26-3b00feec0749', 'Ruby Flowers', 24, '41873401797', 'rubyflowers.77634@gmail.com', 'https://lh3.googleusercontent.com/a/ACg8ocJ-UwiVRLDy_nxMr1bQpyKGEMUNAQE4YfZcmZzJWnOfnHjwnA=s96-c', '117842155031250832314', NULL, 1, NULL, '$2y$10$tVA37IUMfkQIwfQlWxDjJOP6pvbKfc4UbgnjLzgaW6UnkeNf4.K4C', 0, '2026-03-10 17:24:56', '2026-03-10 17:24:56', NULL),
(44, 'fdc3b5fc-6c19-4cf2-9ff7-49f9725a7a11', 'aya', 25, '23421545060', 'ayaomarhagres@gmail.com', 'storage/users/65181773216999.webp', NULL, '1', 1, NULL, '$2y$10$xbZOXhdis4WKLlhN7G3ZOOJg.crGAQmWyKO8.LPfNCCuD50C2uimq', 0, '2026-03-11 13:51:43', '2026-03-11 14:16:42', '+201020905806');

-- --------------------------------------------------------

--
-- Table structure for table `user_mails`
--

CREATE TABLE `user_mails` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mail` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp_expire_at` timestamp NULL DEFAULT NULL,
  `otp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_mails`
--

INSERT INTO `user_mails` (`id`, `mail`, `otp_expire_at`, `otp`, `created_at`, `updated_at`, `phone`, `phone_verified_at`) VALUES
(13, 'mahmoud74amer8@gmail.com', '2026-02-25 16:51:49', '331590', '2026-02-25 16:48:49', '2026-02-25 16:48:49', '+201021474857', NULL),
(15, 'semicolonsales@gmail.com', NULL, NULL, '2026-03-01 15:39:33', '2026-03-01 15:39:33', NULL, NULL),
(22, 'fysmw4n2yy@privaterelay.appleid.com', '2026-03-07 04:26:55', '161641', '2026-03-07 04:23:55', '2026-03-07 04:23:55', NULL, NULL),
(23, 'kariemibrahiem110@gmail.com', '2026-03-08 14:07:18', '599282', '2026-03-08 14:04:18', '2026-03-08 14:04:18', '+201282119707', NULL),
(24, 'rubyflowers.77634@gmail.com', NULL, NULL, '2026-03-10 17:24:56', '2026-03-10 17:24:56', NULL, NULL),
(25, 'ayaomarhagres@gmail.com', NULL, NULL, '2026-03-11 13:51:09', '2026-03-11 13:51:43', '+201020905806', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `national_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_expire_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `twofa_secret` text COLLATE utf8mb4_unicode_ci,
  `twofa_qr` longtext COLLATE utf8mb4_unicode_ci,
  `twofa_verify` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `phone`, `username`, `password`, `national_id`, `status`, `image`, `otp`, `otp_expire_at`, `created_at`, `updated_at`, `twofa_secret`, `twofa_qr`, `twofa_verify`) VALUES
(1, 'ahmed', 'ahmed@sallam.com', '01000000000', 'vendor', '$2y$10$FdsdDv8pFe4QfdoN3KdV3.F/xxhLsxcxnOI8bYo8aqBTx5hfRmdjm', '12344564645422', 1, NULL, NULL, NULL, '2026-02-25 08:44:36', '2026-06-04 00:31:51', 'eyJpdiI6IlhZYjJ5SFM3QjkzMWtPS3VzcXRXZmc9PSIsInZhbHVlIjoidHNDa0ZNWDRUcHBFem4vNUhpbWVvY3lmTWZSbDYwQ2syVGRrMGFpdlp5dz0iLCJtYWMiOiIyNWY5MTE1N2EyNjQ1NWQxNTNlMWYzMDQxNGUxOTNiNWRiZDA4ZGNlNTNhZTMzODQ1MjZmYzNhODY5NGM4N2NlIiwidGFnIjoiIn0=', 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZlcnNpb249IjEuMSIgd2lkdGg9IjMwMCIgaGVpZ2h0PSIzMDAiIHZpZXdCb3g9IjAgMCAzMDAgMzAwIj48cmVjdCB4PSIwIiB5PSIwIiB3aWR0aD0iMzAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iI2ZlZmVmZSIvPjxnIHRyYW5zZm9ybT0ic2NhbGUoNi4xMjIpIj48ZyB0cmFuc2Zvcm09InRyYW5zbGF0ZSg0LDQpIj48cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik05IDBMOSAxTDggMUw4IDNMMTAgM0wxMCA0TDggNEw4IDhMNiA4TDYgOUw1IDlMNSAxMUwzIDExTDMgMTBMMiAxMEwyIDhMMCA4TDAgOUwxIDlMMSAxMkwwIDEyTDAgMTRMMSAxNEwxIDE1TDAgMTVMMCAyMkwxIDIyTDEgMjFMMiAyMUwyIDIzTDAgMjNMMCAyNEwyIDI0TDIgMjVMMSAyNUwxIDI2TDMgMjZMMyAyN0wxIDI3TDEgMjhMMCAyOEwwIDI5TDEgMjlMMSAzMEwwIDMwTDAgMzFMMSAzMUwxIDMwTDIgMzBMMiAzM0w1IDMzTDUgMzJMMyAzMkwzIDMxTDcgMzFMNyAzMkw2IDMyTDYgMzNMOCAzM0w4IDM1TDEwIDM1TDEwIDM2TDkgMzZMOSAzN0w4IDM3TDggMzhMOSAzOEw5IDM3TDEwIDM3TDEwIDM5TDggMzlMOCA0MUw5IDQxTDkgNDBMMTAgNDBMMTAgMzlMMTEgMzlMMTEgMzhMMTIgMzhMMTIgNDBMMTEgNDBMMTEgNDFMMTQgNDFMMTQgMzlMMTYgMzlMMTYgNDBMMTUgNDBMMTUgNDFMMTcgNDFMMTcgNDBMMTggNDBMMTggMzlMMTkgMzlMMTkgMzhMMjAgMzhMMjAgMzlMMjEgMzlMMjEgNDBMMTkgNDBMMTkgNDFMMjUgNDFMMjUgNDBMMjYgNDBMMjYgMzlMMjcgMzlMMjcgNDFMMjggNDFMMjggMzlMMjkgMzlMMjkgNDFMMzAgNDFMMzAgNDBMMzIgNDBMMzIgNDFMMzMgNDFMMzMgMzlMMzQgMzlMMzQgNDBMMzYgNDBMMzYgMzlMMzcgMzlMMzcgMzVMMzggMzVMMzggMzZMMzkgMzZMMzkgMzVMNDAgMzVMNDAgMzdMNDEgMzdMNDEgMzVMNDAgMzVMNDAgMzRMNDEgMzRMNDEgMjlMMzggMjlMMzggMzFMMzcgMzFMMzcgMzBMMzYgMzBMMzYgMjhMMzcgMjhMMzcgMjdMMzggMjdMMzggMjVMNDAgMjVMNDAgMjRMNDEgMjRMNDEgMjNMNDAgMjNMNDAgMjJMNDEgMjJMNDEgMTdMNDAgMTdMNDAgMTVMNDEgMTVMNDEgMTRMMzggMTRMMzggMTVMMzcgMTVMMzcgMTRMMzYgMTRMMzYgMTVMMzcgMTVMMzcgMTZMMzggMTZMMzggMTVMMzkgMTVMMzkgMTdMMzcgMTdMMzcgMTlMMzYgMTlMMzYgMThMMzUgMThMMzUgMTdMMzQgMTdMMzQgMTVMMzUgMTVMMzUgMTRMMzQgMTRMMzQgMTNMMzUgMTNMMzUgMTJMMzcgMTJMMzcgMTFMMzggMTFMMzggMTJMMzkgMTJMMzkgMTNMNDEgMTNMNDEgMTJMMzkgMTJMMzkgMTFMNDAgMTFMNDAgMTBMNDEgMTBMNDEgOUw0MCA5TDQwIDhMMzggOEwzOCA5TDM3IDlMMzcgOEwzNCA4TDM0IDEwTDMzIDEwTDMzIDlMMzIgOUwzMiA4TDMxIDhMMzEgOUwzMiA5TDMyIDEwTDMwIDEwTDMwIDExTDMyIDExTDMyIDEzTDMxIDEzTDMxIDE0TDMzIDE0TDMzIDE4TDMyIDE4TDMyIDIyTDMxIDIyTDMxIDE5TDI5IDE5TDI5IDIwTDI4IDIwTDI4IDE5TDI3IDE5TDI3IDE4TDI2IDE4TDI2IDIwTDI1IDIwTDI1IDE5TDIzIDE5TDIzIDIwTDI1IDIwTDI1IDIxTDI0IDIxTDI0IDIzTDIzIDIzTDIzIDIyTDIxIDIyTDIxIDIxTDIyIDIxTDIyIDE4TDI0IDE4TDI0IDE3TDI1IDE3TDI1IDE2TDI2IDE2TDI2IDE1TDI1IDE1TDI1IDEzTDI2IDEzTDI2IDExTDI1IDExTDI1IDEwTDI3IDEwTDI3IDlMMjYgOUwyNiA4TDI1IDhMMjUgNkwyNiA2TDI2IDdMMjcgN0wyNyA4TDI4IDhMMjggOUwyOSA5TDI5IDhMMzAgOEwzMCA3TDMxIDdMMzEgNkwzMiA2TDMyIDdMMzMgN0wzMyA2TDMyIDZMMzIgNUwzMSA1TDMxIDRMMzMgNEwzMyAzTDMxIDNMMzEgMUwzMiAxTDMyIDJMMzMgMkwzMyAxTDMyIDFMMzIgMEwzMSAwTDMxIDFMMjkgMUwyOSAwTDI3IDBMMjcgMkwyNiAyTDI2IDRMMjUgNEwyNSAxTDI2IDFMMjYgMEwyNSAwTDI1IDFMMjQgMUwyNCAwTDIyIDBMMjIgNEwyMSA0TDIxIDVMMjAgNUwyMCA0TDE5IDRMMTkgNUwxNyA1TDE3IDRMMTggNEwxOCAxTDE5IDFMMTkgMEwxOCAwTDE4IDFMMTcgMUwxNyAyTDE2IDJMMTYgMUwxNSAxTDE1IDJMMTQgMkwxNCAzTDEzIDNMMTMgNEwxMiA0TDEyIDJMMTMgMkwxMyAxTDEyIDFMMTIgMkwxMSAyTDExIDNMMTAgM0wxMCAyTDkgMkw5IDFMMTEgMUwxMSAwWk0yMCAxTDIwIDNMMjEgM0wyMSAxWk0yOCAxTDI4IDJMMjcgMkwyNyAzTDI4IDNMMjggNEwyOSA0TDI5IDVMMjggNUwyOCA2TDI3IDZMMjcgNUwyNiA1TDI2IDZMMjcgNkwyNyA3TDI4IDdMMjggOEwyOSA4TDI5IDdMMzAgN0wzMCA2TDI5IDZMMjkgNUwzMCA1TDMwIDNMMjkgM0wyOSAxWk0yMyAyTDIzIDNMMjQgM0wyNCAyWk0xNCAzTDE0IDZMMTMgNkwxMyA1TDEyIDVMMTIgNEwxMCA0TDEwIDVMOSA1TDkgN0wxMCA3TDEwIDhMMTIgOEwxMiA5TDExIDlMMTEgMTBMMTIgMTBMMTIgMTJMMTEgMTJMMTEgMTFMMTAgMTFMMTAgMTBMOSAxMEw5IDhMOCA4TDggOUw2IDlMNiAxMEw3IDEwTDcgMTFMNSAxMUw1IDEyTDQgMTJMNCAxM0wyIDEzTDIgMTJMMSAxMkwxIDEzTDIgMTNMMiAxNEw0IDE0TDQgMTNMNSAxM0w1IDE0TDEwIDE0TDEwIDE3TDkgMTdMOSAxNUw2IDE1TDYgMTZMOCAxNkw4IDE3TDUgMTdMNSAxOUw0IDE5TDQgMThMMSAxOEwxIDE5TDMgMTlMMyAyMEwyIDIwTDIgMjFMNCAyMUw0IDIzTDYgMjNMNiAyNEwzIDI0TDMgMjNMMiAyM0wyIDI0TDMgMjRMMyAyNUw2IDI1TDYgMjZMNyAyNkw3IDI3TDYgMjdMNiAyOEw1IDI4TDUgMjdMNCAyN0w0IDI4TDUgMjhMNSAyOUw2IDI5TDYgMzBMNyAzMEw3IDMxTDggMzFMOCAzM0wxMCAzM0wxMCAzMEwxMSAzMEwxMSAzMUwxMiAzMUwxMiAzMkwxMyAzMkwxMyAzM0wxMSAzM0wxMSAzNEwxMCAzNEwxMCAzNUwxMyAzNUwxMyAzM0wxNCAzM0wxNCAzMkwxNSAzMkwxNSAzNUwxNCAzNUwxNCAzNkwxMyAzNkwxMyAzOUwxNCAzOUwxNCAzNkwxNSAzNkwxNSAzN0wxNiAzN0wxNiAzOEwxNyAzOEwxNyAzOUwxOCAzOUwxOCAzOEwxNyAzOEwxNyAzN0wxOCAzN0wxOCAzNEwxNyAzNEwxNyAzMkwxNSAzMkwxNSAzMUwxOCAzMUwxOCAzM0wxOSAzM0wxOSAzNEwyMCAzNEwyMCAzNUwxOSAzNUwxOSAzN0wyMCAzN0wyMCAzOEwyMSAzOEwyMSAzOUwyMyAzOUwyMyAzOEwyNCAzOEwyNCAzOUwyNiAzOUwyNiAzOEwyNSAzOEwyNSAzNkwyNCAzNkwyNCAzM0wyMyAzM0wyMyAzMkwyNCAzMkwyNCAzMEwyNSAzMEwyNSAzMkwyNiAzMkwyNiAzMEwyNyAzMEwyNyAzMUwyOSAzMUwyOSAyOUwzMSAyOUwzMSAzMUwzMCAzMUwzMCAzMkwyOSAzMkwyOSAzM0wzMCAzM0wzMCAzNEwzMSAzNEwzMSAzNUwzMiAzNUwzMiAzNEwzMSAzNEwzMSAzM0wzMiAzM0wzMiAzMkwzMSAzMkwzMSAzMUwzMyAzMUwzMyAyOUwzMiAyOUwzMiAyNUwzMyAyNUwzMyAyOEwzNCAyOEwzNCAyOUwzNSAyOUwzNSAyN0wzNCAyN0wzNCAyNkwzNSAyNkwzNSAyNUwzNiAyNUwzNiAyN0wzNyAyN0wzNyAyNEwzOCAyNEwzOCAyMUwzNyAyMUwzNyAyMEwzNiAyMEwzNiAxOUwzNCAxOUwzNCAyMEwzNiAyMEwzNiAyMUwzNSAyMUwzNSAyM0wzNiAyM0wzNiAyNEwzNSAyNEwzNSAyNUwzMyAyNUwzMyAyNEwzNCAyNEwzNCAyM0wzMyAyM0wzMyAyMkwzMiAyMkwzMiAyM0wzMSAyM0wzMSAyMkwzMCAyMkwzMCAyMEwyOSAyMEwyOSAyMUwyOCAyMUwyOCAyMEwyNyAyMEwyNyAyM0wyNiAyM0wyNiAyMkwyNSAyMkwyNSAyM0wyNiAyM0wyNiAyNUwyNSAyNUwyNSAyNkwyNCAyNkwyNCAyNEwyMiAyNEwyMiAyNkwxOCAyNkwxOCAyNUwxNiAyNUwxNiAyNkwxNSAyNkwxNSAyN0wxMyAyN0wxMyAyOEwxMiAyOEwxMiAyN0wxMCAyN0wxMCAyNkw5IDI2TDkgMjVMMTAgMjVMMTAgMjNMMTEgMjNMMTEgMjJMMTAgMjJMMTAgMjFMOSAyMUw5IDIwTDEwIDIwTDEwIDE3TDEzIDE3TDEzIDE1TDE0IDE1TDE0IDE4TDExIDE4TDExIDE5TDEyIDE5TDEyIDIwTDExIDIwTDExIDIxTDEyIDIxTDEyIDIwTDEzIDIwTDEzIDIyTDE0IDIyTDE0IDIxTDE1IDIxTDE1IDIwTDE2IDIwTDE2IDE5TDE4IDE5TDE4IDE3TDE3IDE3TDE3IDE0TDE1IDE0TDE1IDEyTDE0IDEyTDE0IDExTDE2IDExTDE2IDEzTDE4IDEzTDE4IDE0TDE5IDE0TDE5IDE1TDIwIDE1TDIwIDE3TDE5IDE3TDE5IDIxTDIxIDIxTDIxIDIwTDIwIDIwTDIwIDE5TDIxIDE5TDIxIDE4TDIyIDE4TDIyIDE3TDI0IDE3TDI0IDE2TDI1IDE2TDI1IDE1TDI0IDE1TDI0IDE2TDIyIDE2TDIyIDE3TDIxIDE3TDIxIDE1TDIzIDE1TDIzIDE0TDI0IDE0TDI0IDEzTDIzIDEzTDIzIDEyTDIyIDEyTDIyIDEzTDIxIDEzTDIxIDExTDI0IDExTDI0IDlMMjMgOUwyMyA3TDI0IDdMMjQgNUwyNSA1TDI1IDRMMjQgNEwyNCA1TDIzIDVMMjMgNEwyMiA0TDIyIDVMMjEgNUwyMSA3TDIyIDdMMjIgOUwxOSA5TDE5IDhMMTggOEwxOCA5TDE3IDlMMTcgMTBMMTUgMTBMMTUgOUwxNCA5TDE0IDZMMTUgNkwxNSA4TDE3IDhMMTcgN0wxOCA3TDE4IDZMMTcgNkwxNyA1TDE2IDVMMTYgNEwxNyA0TDE3IDNMMTYgM0wxNiA0TDE1IDRMMTUgM1pNMTAgNUwxMCA3TDExIDdMMTEgNkwxMiA2TDEyIDdMMTMgN0wxMyA2TDEyIDZMMTIgNVpNMTkgNUwxOSA3TDIwIDdMMjAgNVpNMjIgNUwyMiA3TDIzIDdMMjMgNVpNMTYgNkwxNiA3TDE3IDdMMTcgNlpNMjggNkwyOCA3TDI5IDdMMjkgNlpNMyA4TDMgOUw0IDlMNCA4Wk0xMiA5TDEyIDEwTDEzIDEwTDEzIDlaTTM1IDlMMzUgMTBMMzYgMTBMMzYgMTFMMzcgMTFMMzcgOVpNMzggOUwzOCAxMEw0MCAxMEw0MCA5Wk0xNyAxMEwxNyAxMkwxOCAxMkwxOCAxMFpNMTkgMTBMMTkgMTJMMjAgMTJMMjAgMTFMMjEgMTFMMjEgMTBaTTggMTFMOCAxMkw2IDEyTDYgMTNMOSAxM0w5IDEyTDEwIDEyTDEwIDExWk0yNyAxMUwyNyAxMkwyOCAxMkwyOCAxM0wyOSAxM0wyOSAxNEwyOCAxNEwyOCAxNkwyOSAxNkwyOSAxN0wyOCAxN0wyOCAxOEwzMCAxOEwzMCAxNkwzMSAxNkwzMSAxN0wzMiAxN0wzMiAxNkwzMSAxNkwzMSAxNUwzMCAxNUwzMCAxMkwyOSAxMkwyOSAxMVpNMzQgMTFMMzQgMTJMMzMgMTJMMzMgMTNMMzQgMTNMMzQgMTJMMzUgMTJMMzUgMTFaTTEwIDEzTDEwIDE0TDExIDE0TDExIDE2TDEyIDE2TDEyIDEzWk0xMyAxM0wxMyAxNEwxNCAxNEwxNCAxM1pNMjIgMTNMMjIgMTRMMjMgMTRMMjMgMTNaTTIwIDE0TDIwIDE1TDIxIDE1TDIxIDE0Wk0zIDE1TDMgMTZMMSAxNkwxIDE3TDMgMTdMMyAxNkw1IDE2TDUgMTVaTTE1IDE1TDE1IDE2TDE2IDE2TDE2IDE1Wk04IDE3TDggMTlMOSAxOUw5IDE3Wk0xNSAxN0wxNSAxOEwxNCAxOEwxNCAyMEwxNSAyMEwxNSAxOEwxNyAxOEwxNyAxN1pNNiAxOEw2IDE5TDUgMTlMNSAyMEw2IDIwTDYgMjFMNSAyMUw1IDIyTDYgMjJMNiAyM0w5IDIzTDkgMjJMOCAyMkw4IDIxTDcgMjFMNyAyMEw2IDIwTDYgMTlMNyAxOUw3IDE4Wk0zOCAxOUwzOCAyMEw0MCAyMEw0MCAxOVpNNiAyMUw2IDIyTDcgMjJMNyAyMVpNMzkgMjFMMzkgMjJMNDAgMjJMNDAgMjFaTTE2IDIyTDE2IDIzTDE1IDIzTDE1IDI0TDE2IDI0TDE2IDIzTDE3IDIzTDE3IDI0TDE4IDI0TDE4IDIzTDE5IDIzTDE5IDI0TDIxIDI0TDIxIDIzTDIwIDIzTDIwIDIyWk0yOCAyMkwyOCAyM0wyNyAyM0wyNyAyNEwyOCAyNEwyOCAyNUwzMCAyNUwzMCAyNkwyOSAyNkwyOSAyN0wyNyAyN0wyNyAyNkwyNiAyNkwyNiAyN0wyNSAyN0wyNSAyOEwyNCAyOEwyNCAyNkwyMyAyNkwyMyAyOEwyNCAyOEwyNCAyOUwyMiAyOUwyMiAyN0wyMSAyN0wyMSAyOEwxOSAyOEwxOSAzMEwyMCAzMEwyMCAzMUwyMSAzMUwyMSAzMkwyMCAzMkwyMCAzNEwyMSAzNEwyMSAzM0wyMiAzM0wyMiAzMUwyMyAzMUwyMyAzMEwyNCAzMEwyNCAyOUwyNSAyOUwyNSAzMEwyNiAzMEwyNiAyOUwyNSAyOUwyNSAyOEwyNiAyOEwyNiAyN0wyNyAyN0wyNyAyOUwyOSAyOUwyOSAyOEwzMSAyOEwzMSAyN0wzMCAyN0wzMCAyNkwzMSAyNkwzMSAyNUwzMiAyNUwzMiAyNEwyOCAyNEwyOCAyM0wyOSAyM0wyOSAyMlpNMzkgMjNMMzkgMjRMNDAgMjRMNDAgMjNaTTYgMjRMNiAyNUw4IDI1TDggMjRaTTExIDI1TDExIDI2TDEyIDI2TDEyIDI1Wk0xNiAyNkwxNiAyOUwxNCAyOUwxNCAyOEwxMyAyOEwxMyAzMUwxNCAzMUwxNCAzMEwxNiAzMEwxNiAyOUwxNyAyOUwxNyAyNlpNMzkgMjZMMzkgMjdMNDAgMjdMNDAgMjhMNDEgMjhMNDEgMjZaTTcgMjdMNyAyOEw2IDI4TDYgMjlMNyAyOUw3IDMwTDggMzBMOCAzMUw5IDMxTDkgMjlMOCAyOUw4IDI3Wk05IDI3TDkgMjhMMTAgMjhMMTAgMjlMMTEgMjlMMTEgMjhMMTAgMjhMMTAgMjdaTTEgMjhMMSAyOUwzIDI5TDMgMjhaTTM2IDMxTDM2IDMyTDM3IDMyTDM3IDMxWk0zOCAzMUwzOCAzMkwzOSAzMkwzOSAzM0wzNyAzM0wzNyAzNEw0MCAzNEw0MCAzMkwzOSAzMkwzOSAzMVpNMCAzMkwwIDMzTDEgMzNMMSAzMlpNMjcgMzJMMjcgMzNMMjYgMzNMMjYgMzRMMjUgMzRMMjUgMzVMMjYgMzVMMjYgMzZMMjcgMzZMMjcgMzVMMjggMzVMMjggMzZMMjkgMzZMMjkgMzdMMjggMzdMMjggMzhMMjcgMzhMMjcgMzlMMjggMzlMMjggMzhMMjkgMzhMMjkgMzdMMzAgMzdMMzAgMzhMMzEgMzhMMzEgMzlMMzMgMzlMMzMgMzhMMzQgMzhMMzQgMzlMMzUgMzlMMzUgMzhMMzYgMzhMMzYgMzdMMzUgMzdMMzUgMzhMMzQgMzhMMzQgMzdMMzIgMzdMMzIgMzZMMzAgMzZMMzAgMzVMMjkgMzVMMjkgMzRMMjggMzRMMjggMzJaTTMzIDMzTDMzIDM2TDM2IDM2TDM2IDMzWk0yMiAzNEwyMiAzNUwyMCAzNUwyMCAzNkwyMSAzNkwyMSAzOEwyMiAzOEwyMiAzN0wyNCAzN0wyNCAzNkwyMyAzNkwyMyAzNFpNMjYgMzRMMjYgMzVMMjcgMzVMMjcgMzRaTTM0IDM0TDM0IDM1TDM1IDM1TDM1IDM0Wk0xNiAzNUwxNiAzN0wxNyAzN0wxNyAzNVpNMTEgMzZMMTEgMzdMMTIgMzdMMTIgMzZaTTM4IDM4TDM4IDM5TDM5IDM5TDM5IDQxTDQwIDQxTDQwIDM5TDQxIDM5TDQxIDM4Wk0zNyA0MEwzNyA0MUwzOCA0MUwzOCA0MFpNMCAwTDAgN0w3IDdMNyAwWk0xIDFMMSA2TDYgNkw2IDFaTTIgMkwyIDVMNSA1TDUgMlpNMzQgMEwzNCA3TDQxIDdMNDEgMFpNMzUgMUwzNSA2TDQwIDZMNDAgMVpNMzYgMkwzNiA1TDM5IDVMMzkgMlpNMCAzNEwwIDQxTDcgNDFMNyAzNFpNMSAzNUwxIDQwTDYgNDBMNiAzNVpNMiAzNkwyIDM5TDUgMzlMNSAzNloiIGZpbGw9IiMwMDAwMDAiLz48L2c+PC9nPjwvc3ZnPgo=', 0),
(2, 'abdo', 'abdo@sallam.com', '01013423445', 'abdo4722', '$2y$10$nSFej0aKrSAHFZxILobN8e5qDYy9m9mYc.axy6R2xN1.AfJnw/YEW', '29910938753726', 1, 'storage/Vendor/56391780490023.webp', NULL, NULL, '2026-06-04 00:33:43', '2026-06-04 00:33:43', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `vendor_modules`
--

CREATE TABLE `vendor_modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_modules`
--

INSERT INTO `vendor_modules` (`id`, `vendor_id`, `module_id`, `created_at`, `updated_at`) VALUES
(10, 1, 2, '2026-06-04 00:31:51', '2026-06-04 00:31:51'),
(11, 1, 3, '2026-06-04 00:31:51', '2026-06-04 00:31:51'),
(12, 1, 4, '2026-06-04 00:31:51', '2026-06-04 00:31:51'),
(13, 1, 5, '2026-06-04 00:31:51', '2026-06-04 00:31:51'),
(14, 2, 2, '2026-06-04 00:33:43', '2026-06-04 00:33:43');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_offer_packages`
--

CREATE TABLE `vendor_offer_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `package_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '0' COMMENT ' 0=pendding, 1=accepted, 2=rejected, 3=expired, 4=cancelled',
  `price` int(11) NOT NULL,
  `used` int(11) NOT NULL DEFAULT '0' COMMENT 'number of used offers that user has been added',
  `from` date NOT NULL,
  `to` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_offer_packages`
--

INSERT INTO `vendor_offer_packages` (`id`, `package_id`, `vendor_id`, `status`, `price`, `used`, `from`, `to`, `created_at`, `updated_at`) VALUES
(3, 1, 1, 1, 50, 0, '2026-03-11', '2026-03-18', '2026-03-11 15:39:36', '2026-03-11 15:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `ways`
--

CREATE TABLE `ways` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '4',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ways`
--

INSERT INTO `ways` (`id`, `name`, `image`, `module_id`, `status`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"ركوب الجمال\",\"en\":\"camel riding\"}', 'storage/uploads/Way/18921772012219.webp', '4', 1, '2026-02-25 16:36:59', '2026-02-25 16:36:59'),
(2, '{\"ar\":\"الغوص\",\"en\":\"diving\"}', 'storage/uploads/Way/90341772012266.webp', '4', 1, '2026-02-25 16:37:47', '2026-02-25 16:37:47');

-- --------------------------------------------------------

--
-- Table structure for table `way_services`
--

CREATE TABLE `way_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `way_service_category_id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `way_services`
--

INSERT INTO `way_services` (`id`, `name`, `price`, `status`, `way_service_category_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"الموزة\",\"en\":\"banana\"}', '200', 1, 1, 1, '2026-02-25 16:42:28', '2026-02-25 16:42:28');

-- --------------------------------------------------------

--
-- Table structure for table `way_service_categories`
--

CREATE TABLE `way_service_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `way_service_categories`
--

INSERT INTO `way_service_categories` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\":\"العاب مائية\",\"en\":\"Water games\"}', 1, '2026-02-25 16:41:57', '2026-02-25 16:41:57');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw_points`
--

CREATE TABLE `withdraw_points` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `points` bigint(20) NOT NULL DEFAULT '0',
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_user_name_unique` (`user_name`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `buses_code_unique` (`code`),
  ADD UNIQUE KEY `buses_plate_number_unique` (`plate_number`),
  ADD KEY `buses_bus_model_id_foreign` (`bus_model_id`),
  ADD KEY `buses_company_id_foreign` (`company_id`);

--
-- Indexes for table `bus_chairs`
--
ALTER TABLE `bus_chairs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bus_chairs_bus_id_foreign` (`bus_id`);

--
-- Indexes for table `bus_drivers`
--
ALTER TABLE `bus_drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bus_drivers_driver_phone_unique` (`driver_phone`),
  ADD UNIQUE KEY `bus_drivers_national_id_unique` (`national_id`),
  ADD KEY `bus_drivers_bus_id_foreign` (`bus_id`);

--
-- Indexes for table `bus_models`
--
ALTER TABLE `bus_models`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bus_reservations`
--
ALTER TABLE `bus_reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bus_reservations_reference_id_unique` (`reference_id`),
  ADD KEY `bus_reservations_departure_bus_time_id_foreign` (`departure_bus_time_id`),
  ADD KEY `bus_reservations_return_bus_time_id_foreign` (`return_bus_time_id`),
  ADD KEY `bus_reservations_user_id_foreign` (`user_id`),
  ADD KEY `bus_reservations_bus_time_id_foreign` (`bus_time_id`);

--
-- Indexes for table `bus_reservation_details`
--
ALTER TABLE `bus_reservation_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bus_reservation_details_bus_reservation_id_foreign` (`bus_reservation_id`),
  ADD KEY `bus_reservation_details_bus_chair_id_foreign` (`bus_chair_id`),
  ADD KEY `bus_reservation_details_departure_bus_time_id_foreign` (`departure_bus_time_id`),
  ADD KEY `bus_reservation_details_return_bus_time_id_foreign` (`return_bus_time_id`);

--
-- Indexes for table `bus_times`
--
ALTER TABLE `bus_times`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bus_times_bus_id_foreign` (`bus_id`),
  ADD KEY `bus_times_from_company_situation_id_foreign` (`from_company_situation_id`),
  ADD KEY `bus_times_to_company_situation_id_foreign` (`to_company_situation_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cars_code_unique` (`code`),
  ADD UNIQUE KEY `cars_plate_number_unique` (`plate_number`),
  ADD KEY `cars_car_model_id_foreign` (`car_model_id`),
  ADD KEY `cars_company_id_foreign` (`company_id`);

--
-- Indexes for table `car_drivers`
--
ALTER TABLE `car_drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `car_drivers_driver_phone_unique` (`driver_phone`),
  ADD UNIQUE KEY `car_drivers_national_id_unique` (`national_id`),
  ADD KEY `car_drivers_car_id_foreign` (`car_id`);

--
-- Indexes for table `car_models`
--
ALTER TABLE `car_models`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_reservations`
--
ALTER TABLE `car_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_reservations_user_id_foreign` (`user_id`),
  ADD KEY `car_reservations_car_id_foreign` (`car_id`),
  ADD KEY `car_reservations_from_city_id_foreign` (`from_city_id`),
  ADD KEY `car_reservations_to_city_id_foreign` (`to_city_id`),
  ADD KEY `car_reservations_driver_id_foreign` (`driver_id`);

--
-- Indexes for table `car_times`
--
ALTER TABLE `car_times`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_times_car_id_foreign` (`car_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cities_country_id_foreign` (`country_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `companies_module_id_foreign` (`module_id`),
  ADD KEY `companies_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `company_situations`
--
ALTER TABLE `company_situations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_situations_company_id_foreign` (`company_id`),
  ADD KEY `company_situations_city_id_foreign` (`city_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_us_module_id_foreign` (`module_id`),
  ADD KEY `contact_us_user_id_foreign` (`user_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`),
  ADD KEY `coupons_module_id_foreign` (`module_id`);

--
-- Indexes for table `device_tokens`
--
ALTER TABLE `device_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `device_tokens_user_id_foreign` (`user_id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favs`
--
ALTER TABLE `favs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `favs_user_id_foreign` (`user_id`),
  ADD KEY `favs_module_id_foreign` (`module_id`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `general_settings_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `lodges`
--
ALTER TABLE `lodges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lodges_place_id_foreign` (`place_id`),
  ADD KEY `lodges_city_id_foreign` (`city_id`),
  ADD KEY `lodges_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `lodge_rules`
--
ALTER TABLE `lodge_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lodge_rules_lodge_id_foreign` (`lodge_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_modelable_type_modelable_id_index` (`modelable_type`,`modelable_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_facilities`
--
ALTER TABLE `model_facilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `model_facilities_facility_id_foreign` (`facility_id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`),
  ADD KEY `notifications_module_id_foreign` (`module_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offers_vendor_id_foreign` (`vendor_id`),
  ADD KEY `offers_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `offers_vendor_offer_package_id_foreign` (`vendor_offer_package_id`);

--
-- Indexes for table `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `organizations_phone_unique` (`phone`),
  ADD UNIQUE KEY `organizations_whatsapp_unique` (`whatsapp`),
  ADD KEY `organizations_vendor_id_foreign` (`vendor_id`),
  ADD KEY `organizations_way_id_foreign` (`way_id`);

--
-- Indexes for table `organization_hours`
--
ALTER TABLE `organization_hours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organization_hours_organization_id_foreign` (`organization_id`);

--
-- Indexes for table `organization_reservations`
--
ALTER TABLE `organization_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organization_reservations_way_service_id_foreign` (`way_service_id`),
  ADD KEY `organization_reservations_user_id_foreign` (`user_id`);

--
-- Indexes for table `other_apps`
--
ALTER TABLE `other_apps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `packages_name_unique` (`name`);

--
-- Indexes for table `payment_logs`
--
ALTER TABLE `payment_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_logs_payment_reservation_id_foreign` (`payment_reservation_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_methods_name_unique` (`name`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`id`),
  ADD KEY `places_module_id_foreign` (`module_id`);

--
-- Indexes for table `point_histories`
--
ALTER TABLE `point_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `point_histories_user_id_foreign` (`user_id`);

--
-- Indexes for table `rates`
--
ALTER TABLE `rates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rates_user_id_foreign` (`user_id`),
  ADD KEY `rates_module_id_foreign` (`module_id`),
  ADD KEY `rates_ratable_type_ratable_id_index` (`ratable_type`,`ratable_id`);

--
-- Indexes for table `rate_details`
--
ALTER TABLE `rate_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rate_details_rate_id_foreign` (`rate_id`);

--
-- Indexes for table `reservation_payments`
--
ALTER TABLE `reservation_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reservation_payments_reference_id_unique` (`reference_id`),
  ADD UNIQUE KEY `reservation_payments_transaction_id_unique` (`transaction_id`),
  ADD KEY `reservationable_index` (`reservationable_type`,`reservationable_id`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurants_restaurant_category_id_foreign` (`restaurant_category_id`),
  ADD KEY `restaurants_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `restaurant_categories`
--
ALTER TABLE `restaurant_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_categories_module_id_foreign` (`module_id`);

--
-- Indexes for table `restaurant_hours`
--
ALTER TABLE `restaurant_hours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_hours_restaurant_id_foreign` (`restaurant_id`);

--
-- Indexes for table `restaurant_menus`
--
ALTER TABLE `restaurant_menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_menus_restaurant_id_foreign` (`restaurant_id`),
  ADD KEY `restaurant_menus_restaurant_menu_category_id_foreign` (`restaurant_menu_category_id`);

--
-- Indexes for table `restaurant_menu_categories`
--
ALTER TABLE `restaurant_menu_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_menu_categories_restaurant_id_foreign` (`restaurant_id`);

--
-- Indexes for table `restaurant_reservations`
--
ALTER TABLE `restaurant_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_reservations_restaurant_id_foreign` (`restaurant_id`),
  ADD KEY `restaurant_reservations_user_id_foreign` (`user_id`);

--
-- Indexes for table `restaurant_reservation_details`
--
ALTER TABLE `restaurant_reservation_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_reservation_details_restaurant_menu_id_foreign` (`restaurant_menu_id`),
  ADD KEY `restaurant_reservation_details_restaurant_reservation_id_foreign` (`restaurant_reservation_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rooms_lodge_id_foreign` (`lodge_id`),
  ADD KEY `rooms_recommend_id_foreign` (`recommend_id`);

--
-- Indexes for table `room_reservations`
--
ALTER TABLE `room_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_reservations_user_id_foreign` (`user_id`),
  ADD KEY `room_reservations_offer_id_foreign` (`offer_id`);

--
-- Indexes for table `room_reservation_details`
--
ALTER TABLE `room_reservation_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_reservation_details_room_reservation_id_foreign` (`room_reservation_id`),
  ADD KEY `room_reservation_details_room_id_foreign` (`room_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_module_id_foreign` (`module_id`);

--
-- Indexes for table `sub_services`
--
ALTER TABLE `sub_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_services_service_id_foreign` (`service_id`);

--
-- Indexes for table `suitcases`
--
ALTER TABLE `suitcases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `suitcases_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `suitcase_reservations`
--
ALTER TABLE `suitcase_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `suitcase_reservations_user_id_foreign` (`user_id`),
  ADD KEY `suitcase_reservations_suitcase_trip_date_id_foreign` (`suitcase_trip_date_id`);

--
-- Indexes for table `suitcaste_trip_dates`
--
ALTER TABLE `suitcaste_trip_dates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `suitcaste_trip_dates_suitcase_id_foreign` (`suitcase_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_auth_uuid_unique` (`auth_uuid`),
  ADD UNIQUE KEY `users_code_unique` (`code`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_google_id_unique` (`google_id`),
  ADD KEY `users_user_mail_id_foreign` (`user_mail_id`);

--
-- Indexes for table `user_mails`
--
ALTER TABLE `user_mails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendors_phone_unique` (`phone`),
  ADD UNIQUE KEY `vendors_username_unique` (`username`),
  ADD UNIQUE KEY `vendors_email_unique` (`email`),
  ADD UNIQUE KEY `vendors_national_id_unique` (`national_id`);

--
-- Indexes for table `vendor_modules`
--
ALTER TABLE `vendor_modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_modules_vendor_id_foreign` (`vendor_id`),
  ADD KEY `vendor_modules_module_id_foreign` (`module_id`);

--
-- Indexes for table `vendor_offer_packages`
--
ALTER TABLE `vendor_offer_packages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_offer_packages_package_id_foreign` (`package_id`),
  ADD KEY `vendor_offer_packages_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `ways`
--
ALTER TABLE `ways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `way_services`
--
ALTER TABLE `way_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `way_services_way_service_category_id_foreign` (`way_service_category_id`),
  ADD KEY `way_services_organization_id_foreign` (`organization_id`);

--
-- Indexes for table `way_service_categories`
--
ALTER TABLE `way_service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `way_service_categories_name_unique` (`name`);

--
-- Indexes for table `withdraw_points`
--
ALTER TABLE `withdraw_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `withdraw_points_user_id_foreign` (`user_id`),
  ADD KEY `withdraw_points_payment_method_id_foreign` (`payment_method_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bus_chairs`
--
ALTER TABLE `bus_chairs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `bus_drivers`
--
ALTER TABLE `bus_drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bus_models`
--
ALTER TABLE `bus_models`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bus_reservations`
--
ALTER TABLE `bus_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bus_reservation_details`
--
ALTER TABLE `bus_reservation_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bus_times`
--
ALTER TABLE `bus_times`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `car_drivers`
--
ALTER TABLE `car_drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `car_models`
--
ALTER TABLE `car_models`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `car_reservations`
--
ALTER TABLE `car_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `car_times`
--
ALTER TABLE `car_times`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `company_situations`
--
ALTER TABLE `company_situations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `device_tokens`
--
ALTER TABLE `device_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `favs`
--
ALTER TABLE `favs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `lodges`
--
ALTER TABLE `lodges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lodge_rules`
--
ALTER TABLE `lodge_rules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `model_facilities`
--
ALTER TABLE `model_facilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `organizations`
--
ALTER TABLE `organizations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `organization_hours`
--
ALTER TABLE `organization_hours`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `organization_reservations`
--
ALTER TABLE `organization_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `other_apps`
--
ALTER TABLE `other_apps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_logs`
--
ALTER TABLE `payment_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `point_histories`
--
ALTER TABLE `point_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rates`
--
ALTER TABLE `rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rate_details`
--
ALTER TABLE `rate_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservation_payments`
--
ALTER TABLE `reservation_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `restaurant_categories`
--
ALTER TABLE `restaurant_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `restaurant_hours`
--
ALTER TABLE `restaurant_hours`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `restaurant_menus`
--
ALTER TABLE `restaurant_menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `restaurant_menu_categories`
--
ALTER TABLE `restaurant_menu_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `restaurant_reservations`
--
ALTER TABLE `restaurant_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `restaurant_reservation_details`
--
ALTER TABLE `restaurant_reservation_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_reservations`
--
ALTER TABLE `room_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `room_reservation_details`
--
ALTER TABLE `room_reservation_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sub_services`
--
ALTER TABLE `sub_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suitcases`
--
ALTER TABLE `suitcases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suitcase_reservations`
--
ALTER TABLE `suitcase_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suitcaste_trip_dates`
--
ALTER TABLE `suitcaste_trip_dates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `user_mails`
--
ALTER TABLE `user_mails`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendor_modules`
--
ALTER TABLE `vendor_modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `vendor_offer_packages`
--
ALTER TABLE `vendor_offer_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ways`
--
ALTER TABLE `ways`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `way_services`
--
ALTER TABLE `way_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `way_service_categories`
--
ALTER TABLE `way_service_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `withdraw_points`
--
ALTER TABLE `withdraw_points`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buses`
--
ALTER TABLE `buses`
  ADD CONSTRAINT `buses_bus_model_id_foreign` FOREIGN KEY (`bus_model_id`) REFERENCES `bus_models` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `buses_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bus_chairs`
--
ALTER TABLE `bus_chairs`
  ADD CONSTRAINT `bus_chairs_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bus_drivers`
--
ALTER TABLE `bus_drivers`
  ADD CONSTRAINT `bus_drivers_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bus_reservations`
--
ALTER TABLE `bus_reservations`
  ADD CONSTRAINT `bus_reservations_bus_time_id_foreign` FOREIGN KEY (`bus_time_id`) REFERENCES `bus_times` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_reservations_departure_bus_time_id_foreign` FOREIGN KEY (`departure_bus_time_id`) REFERENCES `bus_times` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_reservations_return_bus_time_id_foreign` FOREIGN KEY (`return_bus_time_id`) REFERENCES `bus_times` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bus_reservation_details`
--
ALTER TABLE `bus_reservation_details`
  ADD CONSTRAINT `bus_reservation_details_bus_chair_id_foreign` FOREIGN KEY (`bus_chair_id`) REFERENCES `bus_chairs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_reservation_details_bus_reservation_id_foreign` FOREIGN KEY (`bus_reservation_id`) REFERENCES `bus_reservations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_reservation_details_departure_bus_time_id_foreign` FOREIGN KEY (`departure_bus_time_id`) REFERENCES `bus_times` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_reservation_details_return_bus_time_id_foreign` FOREIGN KEY (`return_bus_time_id`) REFERENCES `bus_times` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bus_times`
--
ALTER TABLE `bus_times`
  ADD CONSTRAINT `bus_times_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_times_from_company_situation_id_foreign` FOREIGN KEY (`from_company_situation_id`) REFERENCES `company_situations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bus_times_to_company_situation_id_foreign` FOREIGN KEY (`to_company_situation_id`) REFERENCES `company_situations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_car_model_id_foreign` FOREIGN KEY (`car_model_id`) REFERENCES `car_models` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cars_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `car_drivers`
--
ALTER TABLE `car_drivers`
  ADD CONSTRAINT `car_drivers_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `car_reservations`
--
ALTER TABLE `car_reservations`
  ADD CONSTRAINT `car_reservations_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `car_reservations_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `car_drivers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `car_reservations_from_city_id_foreign` FOREIGN KEY (`from_city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `car_reservations_to_city_id_foreign` FOREIGN KEY (`to_city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `car_reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `car_times`
--
ALTER TABLE `car_times`
  ADD CONSTRAINT `car_times_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `companies_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `companies_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `company_situations`
--
ALTER TABLE `company_situations`
  ADD CONSTRAINT `company_situations_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `company_situations_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD CONSTRAINT `contact_us_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `contact_us_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `coupons`
--
ALTER TABLE `coupons`
  ADD CONSTRAINT `coupons_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `device_tokens`
--
ALTER TABLE `device_tokens`
  ADD CONSTRAINT `device_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `favs`
--
ALTER TABLE `favs`
  ADD CONSTRAINT `favs_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `favs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD CONSTRAINT `general_settings_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lodges`
--
ALTER TABLE `lodges`
  ADD CONSTRAINT `lodges_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `lodges_place_id_foreign` FOREIGN KEY (`place_id`) REFERENCES `places` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `lodges_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lodge_rules`
--
ALTER TABLE `lodge_rules`
  ADD CONSTRAINT `lodge_rules_lodge_id_foreign` FOREIGN KEY (`lodge_id`) REFERENCES `lodges` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `model_facilities`
--
ALTER TABLE `model_facilities`
  ADD CONSTRAINT `model_facilities_facility_id_foreign` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `offers_vendor_offer_package_id_foreign` FOREIGN KEY (`vendor_offer_package_id`) REFERENCES `vendor_offer_packages` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `organizations`
--
ALTER TABLE `organizations`
  ADD CONSTRAINT `organizations_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `organizations_way_id_foreign` FOREIGN KEY (`way_id`) REFERENCES `ways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `organization_hours`
--
ALTER TABLE `organization_hours`
  ADD CONSTRAINT `organization_hours_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `organization_reservations`
--
ALTER TABLE `organization_reservations`
  ADD CONSTRAINT `organization_reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `organization_reservations_way_service_id_foreign` FOREIGN KEY (`way_service_id`) REFERENCES `way_services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_logs`
--
ALTER TABLE `payment_logs`
  ADD CONSTRAINT `payment_logs_payment_reservation_id_foreign` FOREIGN KEY (`payment_reservation_id`) REFERENCES `reservation_payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `places`
--
ALTER TABLE `places`
  ADD CONSTRAINT `places_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `point_histories`
--
ALTER TABLE `point_histories`
  ADD CONSTRAINT `point_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rates`
--
ALTER TABLE `rates`
  ADD CONSTRAINT `rates_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `rates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rate_details`
--
ALTER TABLE `rate_details`
  ADD CONSTRAINT `rate_details_rate_id_foreign` FOREIGN KEY (`rate_id`) REFERENCES `rates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD CONSTRAINT `restaurants_restaurant_category_id_foreign` FOREIGN KEY (`restaurant_category_id`) REFERENCES `restaurant_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `restaurants_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_categories`
--
ALTER TABLE `restaurant_categories`
  ADD CONSTRAINT `restaurant_categories_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_hours`
--
ALTER TABLE `restaurant_hours`
  ADD CONSTRAINT `restaurant_hours_restaurant_id_foreign` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_menus`
--
ALTER TABLE `restaurant_menus`
  ADD CONSTRAINT `restaurant_menus_restaurant_id_foreign` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `restaurant_menus_restaurant_menu_category_id_foreign` FOREIGN KEY (`restaurant_menu_category_id`) REFERENCES `restaurant_menu_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_menu_categories`
--
ALTER TABLE `restaurant_menu_categories`
  ADD CONSTRAINT `restaurant_menu_categories_restaurant_id_foreign` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_reservations`
--
ALTER TABLE `restaurant_reservations`
  ADD CONSTRAINT `restaurant_reservations_restaurant_id_foreign` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `restaurant_reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_reservation_details`
--
ALTER TABLE `restaurant_reservation_details`
  ADD CONSTRAINT `restaurant_reservation_details_restaurant_menu_id_foreign` FOREIGN KEY (`restaurant_menu_id`) REFERENCES `restaurant_menus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `restaurant_reservation_details_restaurant_reservation_id_foreign` FOREIGN KEY (`restaurant_reservation_id`) REFERENCES `restaurant_reservations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_lodge_id_foreign` FOREIGN KEY (`lodge_id`) REFERENCES `lodges` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `rooms_recommend_id_foreign` FOREIGN KEY (`recommend_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `room_reservations`
--
ALTER TABLE `room_reservations`
  ADD CONSTRAINT `room_reservations_offer_id_foreign` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `room_reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `room_reservation_details`
--
ALTER TABLE `room_reservation_details`
  ADD CONSTRAINT `room_reservation_details_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `room_reservation_details_room_reservation_id_foreign` FOREIGN KEY (`room_reservation_id`) REFERENCES `room_reservations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sub_services`
--
ALTER TABLE `sub_services`
  ADD CONSTRAINT `sub_services_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `suitcases`
--
ALTER TABLE `suitcases`
  ADD CONSTRAINT `suitcases_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `suitcase_reservations`
--
ALTER TABLE `suitcase_reservations`
  ADD CONSTRAINT `suitcase_reservations_suitcase_trip_date_id_foreign` FOREIGN KEY (`suitcase_trip_date_id`) REFERENCES `suitcaste_trip_dates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `suitcase_reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `suitcaste_trip_dates`
--
ALTER TABLE `suitcaste_trip_dates`
  ADD CONSTRAINT `suitcaste_trip_dates_suitcase_id_foreign` FOREIGN KEY (`suitcase_id`) REFERENCES `suitcases` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_user_mail_id_foreign` FOREIGN KEY (`user_mail_id`) REFERENCES `user_mails` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `vendor_modules`
--
ALTER TABLE `vendor_modules`
  ADD CONSTRAINT `vendor_modules_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `vendor_modules_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `vendor_offer_packages`
--
ALTER TABLE `vendor_offer_packages`
  ADD CONSTRAINT `vendor_offer_packages_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `vendor_offer_packages_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `way_services`
--
ALTER TABLE `way_services`
  ADD CONSTRAINT `way_services_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `way_services_way_service_category_id_foreign` FOREIGN KEY (`way_service_category_id`) REFERENCES `way_service_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `withdraw_points`
--
ALTER TABLE `withdraw_points`
  ADD CONSTRAINT `withdraw_points_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `withdraw_points_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
