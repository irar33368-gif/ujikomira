SET NAMES utf8mb4;
SET time_zone = '+00:00';

DROP DATABASE IF EXISTS `userr`;
CREATE DATABASE `userr` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `userr`;

CREATE TABLE `user` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(100) NOT NULL DEFAULT '',
  `password` VARCHAR(255) NOT NULL,
  `level` ENUM('admin','petugas','peminjam') NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kategori` (
  `id_kategori` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uniq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `alat` (
  `id_alat` INT NOT NULL AUTO_INCREMENT,
  `id_kategori` INT NOT NULL,
  `nama_alat` VARCHAR(120) NOT NULL,
  `harga_per_hari` INT NOT NULL DEFAULT 0,
  `stok` INT NOT NULL DEFAULT 0,
  `kondisi` ENUM('Baik','Rusak') NOT NULL DEFAULT 'Baik',
  `status` ENUM('Tersedia','Dipinjam') NOT NULL DEFAULT 'Tersedia',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_alat`),
  KEY `idx_alat_kategori` (`id_kategori`),
  CONSTRAINT `fk_alat_kategori`
    FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `peminjaman` (
  `id_peminjaman` INT NOT NULL AUTO_INCREMENT,
  `id_user` INT NOT NULL,
  `alat_id` INT NOT NULL,
  `username` VARCHAR(50) NULL,
  `alat` VARCHAR(120) NULL,
  `tanggal_pinjam` DATE NULL,
  `tanggal_kembali` DATE NULL,
  `tanggal` DATE NULL,
  `lama` INT NULL,
  `jumlah` INT NOT NULL DEFAULT 1,
  `lama_sewa` INT NULL,
  `total_harga` INT NULL,
  `tanggal_sewa` DATE NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'menunggu',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_peminjaman`),
  KEY `idx_peminjaman_user` (`id_user`),
  KEY `idx_peminjaman_alat` (`alat_id`),
  KEY `idx_peminjaman_status` (`status`),
  CONSTRAINT `fk_peminjaman_user`
    FOREIGN KEY (`id_user`) REFERENCES `user` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT `fk_peminjaman_alat`
    FOREIGN KEY (`alat_id`) REFERENCES `alat` (`id_alat`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `log_aktivitas` (
  `id_log` INT NOT NULL AUTO_INCREMENT,
  `aktivitas` VARCHAR(255) NOT NULL,
  `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user` (`username`,`nama`,`password`,`level`) VALUES
('admin','Administrator','admin','admin'),
('petugas','Petugas','petugas','petugas'),
('peminjam','Peminjam','peminjam','peminjam');

INSERT INTO `kategori` (`nama_kategori`) VALUES
('Tenda'),
('Sleeping'),
('Masak'),
('Aksesoris');

INSERT INTO `alat` (`id_kategori`,`nama_alat`,`harga_per_hari`,`stok`,`kondisi`,`status`) VALUES
(1,'Tenda Dome',50000,10,'Baik','Tersedia'),
(2,'Sleeping Bag',20000,10,'Baik','Tersedia'),
(3,'Kompor Portable',25000,10,'Baik','Tersedia'),
(4,'Matras',15000,10,'Baik','Tersedia'),
(4,'Hammock',50000,10,'Baik','Tersedia');
