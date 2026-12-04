-- Database: `eperpustakaan`
-- Sesuai konfigurasi di config/koneksi.php (host: 127.0.0.1, port: 3307, db: eperpustakaan)

CREATE DATABASE IF NOT EXISTS `eperpustakaan`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `eperpustakaan`;

-- 1. Tabel users (Admin & Member)
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'member') NOT NULL DEFAULT 'member',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel kategori
CREATE TABLE IF NOT EXISTS `kategori` (
  `id_kategori` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 3. Tabel buku
CREATE TABLE IF NOT EXISTS `buku` (
  `id_buku` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `tahun_terbit` VARCHAR(10) NOT NULL,
  `stok` INT NOT NULL DEFAULT 0,
  `cover` VARCHAR(255) DEFAULT NULL,
  `file_pdf` VARCHAR(255) DEFAULT NULL,
  `id_kategori` INT DEFAULT NULL,
  CONSTRAINT `fk_buku_kategori`
    FOREIGN KEY (`id_kategori`) REFERENCES `kategori`(`id_kategori`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel favorit
CREATE TABLE IF NOT EXISTS `favorit` (
  `id_favorit` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `id_buku` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_favorit_user`
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_favorit_buku`
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Tabel ulasan
CREATE TABLE IF NOT EXISTS `ulasan` (
  `id_ulasan` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `id_buku` INT NOT NULL,
  `rating` TINYINT NOT NULL,
  `komentar` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ulasan_user`
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ulasan_buku`
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Tabel peminjaman
CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id_peminjaman` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `id_buku` INT NOT NULL,
  `tanggal_pinjam` DATE NOT NULL,
  `tanggal_kembali` DATE NOT NULL,
  `status` ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam',
  CONSTRAINT `fk_peminjaman_user`
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_peminjaman_buku`
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Tabel riwayat_baca
CREATE TABLE IF NOT EXISTS `riwayat_baca` (
  `id_riwayat` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `id_buku` INT NOT NULL,
  `halaman_terakhir` INT NOT NULL DEFAULT 1,
  `progres` INT NOT NULL DEFAULT 0,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_riwayat_user`
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_buku`
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data awal (opsional untuk login & kategori)
INSERT INTO `users` (`nama`, `email`, `password`, `role`) VALUES
  ('Administrator', 'admin@eperpustakaan.com', 'admin123', 'admin'),
  ('Member Contoh', 'member@eperpustakaan.com', 'member123', 'member');

INSERT INTO `kategori` (`nama_kategori`) VALUES
  ('Bisnis & Keuangan'),
  ('Novel'),
  ('Pengembangan Diri'),
  ('Psikologi'),
  ('Produktivitas'),
  ('Teknologi');

INSERT INTO `buku` (`judul`, `tahun_terbit`, `stok`, `cover`, `file_pdf`, `id_kategori`) VALUES
  ('8 Misteri Duit', '2023', 10, 'cover 8 misteri duit.png', '8 Misteri Duit.pdf', 1),
  ('Early Finance-Q', '2023', 10, 'cover Early Finance-Q.png', 'Early Finance-Q.pdf', 1),
  ('Just Duit!', '2023', 10, 'cover just duit.png', 'Just Duit!.pdf', 1),
  ('Etika Lingkungan Bisnis dan Urgensinya dalam Meningkatkan Produktivitas UMKM', '2023', 10, 'cover bisnis 2.jpeg', 'Etika Lingkungan Bisnis dan Urgensinya dalam Meningkatkan Produktivitas UMKM.pdf', 1),
  ('Jenius Digital Bisnis Marketing', '2023', 10, 'cover bisnis 4.jpeg', 'Jenius Digtial Bisnis Marketing.pdf', 1),
  ('Rahasia Sukses Menggeluti Dunia Bisnis', '2023', 10, 'cover bisnis 5.jpeg', 'Rahasia Sukses Menggeluti Dunia Bisnis.pdf', 1),
  ('Bad Romance', '2022', 10, 'cover novel 1.jpeg', 'Bad Romance.pdf', 2),
  ('Cinta Androfobia', '2022', 10, 'cover novel 2.jpeg', 'Cinta Androfobia.pdf', 2),
  ('Highschool Love Story', '2022', 10, 'cover novel 3.jpeg', 'Highschool Love Story.pdf', 2),
  ('If Only', '2022', 10, 'cover novel 4.jpeg', 'If Only.pdf', 2),
  ('Negeri di Ujung Tanduk - Tere Liye', '2022', 10, 'cover novel 5.jpeg', 'Negeri di ujung tanduk - tere liye.pdf', 2),
  ('Perfect Couple', '2022', 10, 'cover novel 1.jpeg', 'Perfect Couple.pdf', 2),
  ('Tentang Kamu - Tere Liye', '2022', 10, 'cover novel 2.jpeg', 'Tere liye - tentang kamu.pdf', 2),
  ('Yang Fana Adalah Waktu', '2022', 10, 'cover novel 3.jpeg', 'Yang fana adalah waktu.pdf', 2),
  ('Bahagia Kenapa Tidak', '2023', 10, 'cover Hati yang Gembira adalah Obat.png', 'Bahagia kenapa tidak 1.pdf', 3),
  ('Berdamai dengan Insecurity', '2023', 10, 'cover berdamai dengan insecurity.png', 'Berdamai dengan Insecurity.pdf', 3),
  ('Berdamai dengan Masa Lalu', '2023', 10, 'cover Berdamai dengan Masa Lalu.png', 'Berdamai dengan Masa Lalu.pdf', 3),
  ('Berdamai dengan Overthinking', '2023', 10, 'cover berdamai dengan overthinking.png', 'Berdamai dengan Overthinking.pdf', 3),
  ('Better Me', '2023', 10, 'cover menjadi pribadi tangguh.png', 'Better Me.pdf', 3),
  ('Cara Tetap Bahagia Saat Hidup Penuh Masalah', '2023', 10, 'cover cara tetap bahagia saat hidup penuh masalah.png', 'Cara Tetap Bahagia Saat Hidup Penuh Masalah.pdf', 3),
  ('Hati yang Gembira adalah Obat', '2023', 10, 'cover Hati yang Gembira adalah Obat.png', 'Hati yang Gembira adalah Obat.pdf', 3),
  ('Hidup Yang Seharusnya', '2023', 10, 'cover hidup yang seharusnya.png', 'Hidup Yang Seharusnya.pdf', 3),
  ('Kamu Itu Hebat', '2023', 10, 'cover Kamu Itu Hebat.png', 'Kamu Itu Hebat.pdf', 3),
  ('Menjadi Pribadi Tangguh', '2023', 10, 'cover menjadi pribadi tangguh.png', 'Menjadi Pribadi Tangguh.pdf', 3),
  ('Seni Bahagia Menjadi Introvert', '2023', 10, 'cover Seni Bahagia menjadi Introvert.png', 'Seni Bahagia Menjadi Introvert.pdf', 3),
  ('Psikologi Komunikasi', '2023', 10, 'cover psikolog 1.jpeg', 'Psikologi Komunikasi.pdf', 4),
  ('Psikologi Sosial', '2023', 10, 'cover psikolog 2.jpeg', 'Psikologi Sosial.pdf', 4),
  ('Disiplin dan Motivasi dalam Meningkatkan Produktivitas Kerja', '2023', 10, 'cover produktivitas 2.jpeg', 'Disiplin dan Motivasi dalam Meningkatkan Produktivitas Kerja.pdf', 5),
  ('Generasi Milenial', '2023', 10, 'cover produktifivitaas 3.jpeg', 'Generasi Milenial.pdf', 5),
  ('Kiat-Kiat Produktivitas', '2023', 10, 'cover produktivitas 4.jpeg', 'Kiat-Kiat Produktivitas.pdf', 5),
  ('Work From Home', '2023', 10, 'cover produktivitas 2.jpeg', 'Work From Home.pdf', 5),
  ('HTML5, JavaScript, and jQuery', '2023', 10, 'cover produktifivitaas 3.jpeg', 'Html5 Javascript and Jquery.pdf', 6);
