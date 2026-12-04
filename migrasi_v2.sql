USE `eperpustakaan`;

ALTER TABLE `users`
  ADD COLUMN `foto` VARCHAR(255) DEFAULT NULL,
  ADD COLUMN `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif';

ALTER TABLE `buku`
  ADD COLUMN `tipe` ENUM('ebook', 'fisik') NOT NULL DEFAULT 'fisik',
  ADD COLUMN `penulis` VARCHAR(150) DEFAULT NULL,
  ADD COLUMN `penerbit` VARCHAR(150) DEFAULT NULL,
  ADD COLUMN `sinopsis` TEXT,
  ADD COLUMN `jumlah_halaman` INT DEFAULT 0;

ALTER TABLE `peminjaman`
  ADD COLUMN `tanggal_dikembalikan_real` DATE DEFAULT NULL,
  ADD COLUMN `denda` INT NOT NULL DEFAULT 0,
  ADD COLUMN `status_denda` ENUM('belum', 'lunas') NOT NULL DEFAULT 'belum';

CREATE TABLE IF NOT EXISTS `booking` (
  `id_booking` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `id_buku` INT NOT NULL,
  `tanggal_booking` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `batas_ambil` DATETIME NOT NULL,
  `status` ENUM('menunggu', 'siap', 'diambil', 'hangus', 'dibatalkan') DEFAULT 'menunggu',
  CONSTRAINT `fk_booking_user`
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_booking_buku`
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `notifikasi` (
  `id_notifikasi` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `judul` VARCHAR(150),
  `pesan` TEXT,
  `dibaca` TINYINT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_notifikasi_user`
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `pengaturan` (
  `kunci` VARCHAR(50) PRIMARY KEY,
  `nilai` VARCHAR(255)
) ENGINE=InnoDB;

INSERT IGNORE INTO `pengaturan` (`kunci`, `nilai`) VALUES
  ('denda_per_hari', '1000'),
  ('lama_pinjam', '7'),
  ('batas_booking_jam', '24');

UPDATE `buku`
SET `tipe` = 'ebook', `stok` = 0
WHERE `file_pdf` IS NOT NULL AND TRIM(`file_pdf`) <> '';
