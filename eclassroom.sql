-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Waktu pembuatan: 02 Des 2026 pada 09.44
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `eclassroom`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota_kelas`
--

CREATE TABLE `anggota_kelas` (
  `id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `joined_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota_kelas`
--

INSERT INTO `anggota_kelas` (`id`, `kelas_id`, `siswa_id`, `joined_at`) VALUES
(1, 1, 4, '2026-12-01 16:30:16'),
(2, 3, 4, '2026-12-01 20:07:14'),
(3, 3, 6, '2026-12-02 05:05:12'),
(4, 3, 7, '2026-12-02 05:07:43'),
(5, 3, 8, '2026-12-02 05:09:34'),
(6, 3, 9, '2026-12-02 05:10:42'),
(7, 3, 10, '2026-12-02 05:11:37'),
(8, 3, 11, '2026-12-02 05:12:45'),
(9, 3, 12, '2026-12-02 05:13:41'),
(10, 3, 13, '2026-12-02 05:14:34'),
(11, 3, 14, '2026-12-02 05:15:35'),
(12, 3, 15, '2026-12-02 05:16:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id` int(11) NOT NULL,
  `nama_kelas` varchar(100) NOT NULL,
  `mapel` varchar(100) NOT NULL,
  `kode_kelas` varchar(20) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `mapel`, `kode_kelas`, `guru_id`, `created_at`) VALUES
(1, 'PTIK', 'Blended Learning', '1E630B', 3, '2026-12-01 16:17:24'),
(2, 'Menejemen Perkantoran 1', 'Informatika', 'FDDBDC', 3, '2026-12-01 19:21:25'),
(3, 'Menejemen Perkantoran XMP1', 'INFORMATIKA', '67F375', 3, '2026-12-01 19:32:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `materi`
--

CREATE TABLE `materi` (
  `id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_materi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `materi`
--

INSERT INTO `materi` (`id`, `kelas_id`, `guru_id`, `judul`, `deskripsi`, `file_materi`, `created_at`) VALUES
(6, 3, 3, 'Pengenalan Microsoft Word', 'PPT nya di baca dan di pahami', '02eab1a1e397bc49c9e8d5f9ab5ad119.pptx', '2026-12-01 19:34:20'),
(7, 3, 3, 'Membuat Format Teks dan Paragraf', 'Dibaca dan Di pahami Materi nya', '60b29e4f882d3d31a40efba7aa16f81f.pptx', '2026-12-01 19:36:43'),
(8, 3, 3, 'Pengelolaan Tabel', 'Baca Materi Pada PPT ini', '2a13da836eed0f3c114d2d4646c11bef.pptx', '2026-12-01 19:42:11'),
(9, 3, 3, 'Daftar Isi Otomatis', 'Baca dan Pelajari Materi ini', '313618b5b6b46e9a75e6333a9d636833.pptx', '2026-12-01 19:46:56'),
(10, 3, 3, 'Mail Merge Surat Undangan', 'Baca dan pahami materi ppt ini', '6280e2f83ee62b11f8189207069f1f60.pptx', '2026-12-01 19:48:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumpulan_tugas`
--

CREATE TABLE `pengumpulan_tugas` (
  `id` int(11) NOT NULL,
  `tugas_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `jawaban` text DEFAULT NULL,
  `file_tugas` varchar(255) DEFAULT NULL,
  `nilai` decimal(5,2) DEFAULT NULL,
  `komentar_guru` text DEFAULT NULL,
  `dikumpulkan_pada` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumpulan_tugas`
--

INSERT INTO `pengumpulan_tugas` (`id`, `tugas_id`, `siswa_id`, `jawaban`, `file_tugas`, `nilai`, `komentar_guru`, `dikumpulkan_pada`) VALUES
(1, 1, 4, 'bdjkebkjdbewkjdbkwefbkb', 'ba8e3b0c928e29b77eb067968e629ac5.pdf', 85.00, 'ada yang kurang', '2026-12-01 18:29:25'),
(2, 2, 4, '', 'afa19157b985d464e0588baeb43b6c33.docx', 80.00, 'dcsc', '2026-12-01 20:07:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tugas`
--

CREATE TABLE `tugas` (
  `id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `batas_waktu` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `file_lampiran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tugas`
--

INSERT INTO `tugas` (`id`, `kelas_id`, `guru_id`, `judul`, `deskripsi`, `batas_waktu`, `created_at`, `file_lampiran`) VALUES
(1, 1, 3, 'praktek', 'saya ingin kalian praktek', '2026-12-04 23:59:00', '2026-12-01 18:21:41', NULL),
(2, 3, 3, 'Membuat Format Teks dan Paragraf', 'Kerjakan sesuai arahan', '2026-12-07 03:04:00', '2026-12-01 20:05:02', 'ebe7106fb68b2f2861d9813eff8fab9a.docx'),
(4, 3, 3, 'Tugas Penggelolaan Tabel', 'Ikuti instruksi dengan benar', '2026-12-08 00:00:00', '2026-12-01 20:12:57', 'd6d48ee50b96c40014791d65d442cc9e.docx'),
(5, 3, 3, 'Tugas Membuat Daftar isi Otomatis', 'Kumpulkan dalam bentuk File Dokumen', '2026-12-09 08:00:00', '2026-12-01 20:13:57', '9ef1ada449267f670aa9b825185aa562.docx'),
(6, 3, 3, 'Tugas Mail Merge', 'Kumpukan tugas dengan format pdf \r\n\r\nikuti sesuai Instruksi', '2026-12-10 08:30:00', '2026-12-01 20:18:38', '994f93e9077d341574750e2c80700d1c.docx'),
(7, 3, 3, 'eaad', 'eaa', NULL, '2026-12-02 01:10:06', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('guru','siswa') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(2, 'naufal ilham', 'naufal', '$2y$12$zvCAcETb7hw8i9iezeZWgO61EK8zb2yBMV23a4q/qI8rI8WVdIZwK', 'siswa', '2026-12-01 16:01:36'),
(3, 'Naufal', 'naufal ilham', '$2y$12$mw8KrLprVcC6KOQig886Qugfo7Urrk7927VP5O1p.hXDg2PNzwe5C', 'guru', '2026-12-01 16:15:58'),
(4, 'parta adi', 'parta', '$2y$12$snv/fPAIbsoHS500Fe3R4O62Ma3o.BXZP9ObnqKv2yaog3A0/9XTy', 'siswa', '2026-12-01 16:29:44'),
(6, 'Mhd Fadhlan Hawari', 'Hawari', '$2y$12$oj.BHtNkxYtnMwkMAbFrq..vxIcXtrjxMGt6CSnkUgiSxIc3maDrS', 'siswa', '2026-12-02 05:04:17'),
(7, 'Abel Frans Lamsihar Sinaga', 'Abel', '$2y$12$cUyjJL.fNJagqsYf6/eID.9rAIGAdnSbYbpUBTpGYdmVN3HIe/9Eq', 'siswa', '2026-12-02 05:06:55'),
(8, 'Auia', 'Auia', '$2y$12$fltJNRvMhuEvtUJGHmtNTeWFHJrO89XG4Mv69p8m5NKfti8ZxKl/q', 'siswa', '2026-12-02 05:08:30'),
(9, 'Gali Armando', 'Gali', '$2y$12$N0dKRU/r7YHiu2J55fp37utW4CQ55lCRJ7Kbd/xq9ptUI0BcUUxE6', 'siswa', '2026-12-02 05:10:15'),
(10, 'Ratih Tri Elsadin', 'Ratih', '$2y$12$M4N0bpXKH3Y.6bCtYUryk.9vSaXUbdE.COIrnGkLN6XEGwUGqDhqC', 'siswa', '2026-12-02 05:11:15'),
(11, 'Muhammad Fakhri Lubis', 'Fakhri', '$2y$12$8PdpriE7.H7nHRhlDky0wOGeqfLwhU3KbvnNorsmci3/Dnf7OamvK', 'siswa', '2026-12-02 05:12:20'),
(12, 'M.Raflie Alhadi', 'Raflie', '$2y$12$x0I6NGYoAGdKcoMGbkWt4udiipGfYs1XrhGP2PsYTOEPeohckB4Xq', 'siswa', '2026-12-02 05:13:20'),
(13, 'Zulkaidah Harhap', 'Zulkaidah', '$2y$12$j9sI35A5pOd6FjAGNTBDluBhKYqh/CzGOZEgKUb82K7k6XiEpI3u2', 'siswa', '2026-12-02 05:14:12'),
(14, 'Heri Mahmud', 'Heri', '$2y$12$bDPqWSpLpzSIbbhQZ4un8eEzYleDk1h93xqwWeCyN8mRzMKTKv6NC', 'siswa', '2026-12-02 05:15:11'),
(15, 'Oleromen', 'Ole', '$2y$12$aKF4LrRgVKqIFUOJXSzJEus2cJoRS.SvlOEgH.0MX./Da.mLlG6T2', 'siswa', '2026-12-02 05:16:00');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `anggota_kelas`
--
ALTER TABLE `anggota_kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_id` (`kelas_id`,`siswa_id`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kelas` (`kode_kelas`),
  ADD KEY `guru_id` (`guru_id`);

--
-- Indeks untuk tabel `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kelas_id` (`kelas_id`),
  ADD KEY `guru_id` (`guru_id`);

--
-- Indeks untuk tabel `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tugas_id` (`tugas_id`,`siswa_id`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- Indeks untuk tabel `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kelas_id` (`kelas_id`),
  ADD KEY `guru_id` (`guru_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota_kelas`
--
ALTER TABLE `anggota_kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `anggota_kelas`
--
ALTER TABLE `anggota_kelas`
  ADD CONSTRAINT `anggota_kelas_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`),
  ADD CONSTRAINT `anggota_kelas_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`),
  ADD CONSTRAINT `materi_ibfk_2` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD CONSTRAINT `pengumpulan_tugas_ibfk_1` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`),
  ADD CONSTRAINT `pengumpulan_tugas_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `tugas_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`),
  ADD CONSTRAINT `tugas_ibfk_2` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
