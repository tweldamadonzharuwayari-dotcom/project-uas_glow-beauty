-- =====================================================================
-- DATABASE : glow_beauty_db  (VERSI 2: + login/role, stok, log aktivitas)
-- Target   : MariaDB (10.x / 11.x) - siap dijalankan di HeidiSQL
-- Relasi   : toko (1) -> (N) transaksi
--            users (1) -> (N) transaksi        (kasir yang menginput)
--            transaksi (1) -> (N) detail_transaksi
--            produk (1) -> (N) detail_transaksi
-- Pasang BARU  : jalankan file ini (menghapus & membuat ulang database).
-- Database lama: JANGAN jalankan file ini, jalankan upgrade_v2.sql saja.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS `glow_beauty_db`;
CREATE DATABASE `glow_beauty_db`
  /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `glow_beauty_db`;

-- 1. toko
CREATE TABLE `toko` (
  `kode_toko` VARCHAR(10)  NOT NULL,
  `nama_toko` VARCHAR(100) NOT NULL,
  `alamat`    VARCHAR(255) NOT NULL,
  PRIMARY KEY (`kode_toko`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. produk (+ stok & batas stok minimum)
CREATE TABLE `produk` (
  `kode_produk`  VARCHAR(10)   NOT NULL,
  `nama_produk`  VARCHAR(100)  NOT NULL,
  `harga_satuan` DECIMAL(12,0) NOT NULL,
  `stok`         INT           NOT NULL DEFAULT 0,
  `stok_minimum` INT           NOT NULL DEFAULT 5,
  PRIMARY KEY (`kode_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. users (login & role: admin / manajer / kasir)
CREATE TABLE `users` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`           VARCHAR(100) NOT NULL,
  `username`       VARCHAR(50)  NOT NULL,
  `password`       VARCHAR(255) NOT NULL,
  `role`           ENUM('admin','manajer','kasir') NOT NULL DEFAULT 'kasir',
  `aktif`          TINYINT(1)   NOT NULL DEFAULT 1,
  `terakhir_login` DATETIME     NULL,
  `created_at`     DATETIME     NULL,
  `updated_at`     DATETIME     NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. transaksi (FK -> toko, users)
CREATE TABLE `transaksi` (
  `no_struk`  VARCHAR(10)   NOT NULL,
  `kode_toko` VARCHAR(10)   NOT NULL,
  `tanggal`   DATE          NOT NULL,
  `waktu`     TIME          NOT NULL,
  `kasir`     VARCHAR(50)   NOT NULL,
  `id_user`   INT UNSIGNED  NULL,
  `diskon`    DECIMAL(12,0) NOT NULL DEFAULT 0,
  `tunai`     DECIMAL(12,0) NOT NULL,
  PRIMARY KEY (`no_struk`),
  KEY `idx_transaksi_toko` (`kode_toko`),
  KEY `idx_transaksi_user` (`id_user`),
  KEY `idx_transaksi_tanggal` (`tanggal`),
  CONSTRAINT `fk_transaksi_toko`
    FOREIGN KEY (`kode_toko`) REFERENCES `toko` (`kode_toko`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_transaksi_user`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. detail_transaksi (PK gabungan; FK -> transaksi & produk)
CREATE TABLE `detail_transaksi` (
  `no_struk`      VARCHAR(10)   NOT NULL,
  `kode_produk`   VARCHAR(10)   NOT NULL,
  `qty`           INT           NOT NULL DEFAULT 1,
  `subtotal_item` DECIMAL(12,0) NOT NULL,
  PRIMARY KEY (`no_struk`, `kode_produk`),
  KEY `idx_detail_produk` (`kode_produk`),
  CONSTRAINT `fk_detail_transaksi`
    FOREIGN KEY (`no_struk`) REFERENCES `transaksi` (`no_struk`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_detail_produk`
    FOREIGN KEY (`kode_produk`) REFERENCES `produk` (`kode_produk`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. log_aktivitas (jejak audit: login, tambah/ubah/hapus data)
CREATE TABLE `log_aktivitas` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user`    INT UNSIGNED NULL,
  `username`   VARCHAR(50)  NULL,
  `aksi`       VARCHAR(50)  NOT NULL,
  `keterangan` VARCHAR(255) NULL,
  `ip`         VARCHAR(45)  NULL,
  `created_at` DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_log_created` (`created_at`),
  KEY `idx_log_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- DATA CONTOH
-- Akun contoh (SEGERA GANTI PASSWORD setelah login pertama):
--   admin   / admin123     (role admin)
--   manajer / manajer123   (role manajer)
--   kasir   / kasir123     (role kasir, bernama "Sari")
-- ---------------------------------------------------------------------
INSERT INTO `users` (`id`,`nama`,`username`,`password`,`role`,`aktif`,`created_at`,`updated_at`) VALUES
  (1,'Administrator','admin',  '$2y$10$BXCD43gJi6Wqg9ufxRrzo.8P.LqL/uq0f15nDIfcJ3T5iZRl8ljHW','admin',  1,NOW(),NOW()),
  (2,'Manajer Toko', 'manajer','$2y$10$YxklaSVH//3QnnCcSRL84uW6GMBjvUFhZyOoNV6uFuigJ5F3TkBgK','manajer',1,NOW(),NOW()),
  (3,'Sari',         'kasir',  '$2y$10$nMEfNjuApOBj6AWKsbzhJe7lAH9tBwU9R01zd5ZYFF5ZI3l0Bsvg2','kasir',  1,NOW(),NOW());

INSERT INTO `toko` (`kode_toko`, `nama_toko`, `alamat`) VALUES
  ('T001', 'Glow Beauty Store', 'Jl. Pasar Lama, Abepura');

INSERT INTO `produk` (`kode_produk`, `nama_produk`, `harga_satuan`, `stok`, `stok_minimum`) VALUES
  ('P001', 'Sunscreen SPF50',  85000, 50, 10),
  ('P002', 'Serum Vitamin C', 120000, 30, 10),
  ('P003', 'Lip Cream',        45000,  4, 10),
  ('P004', 'Facial Wash',      38000, 60, 10);

INSERT INTO `transaksi` (`no_struk`, `kode_toko`, `tanggal`, `waktu`, `kasir`, `id_user`, `diskon`, `tunai`) VALUES
  ('0001', 'T001', '2026-08-24', '14:10:00', 'Sari', 3, 10000, 300000);

INSERT INTO `detail_transaksi` (`no_struk`, `kode_produk`, `qty`, `subtotal_item`) VALUES
  ('0001', 'P001', 1,  85000),
  ('0001', 'P002', 1, 120000),
  ('0001', 'P003', 1,  45000),
  ('0001', 'P004', 1,  38000);

-- ---------------------------------------------------------------------
-- VIEW (total & kembali dihitung, tidak disimpan sebagai kolom)
-- ---------------------------------------------------------------------
CREATE VIEW `v_struk` AS
SELECT
  t.no_struk, t.tanggal, t.waktu, t.kasir, t.id_user, t.kode_toko,
  k.nama_toko, k.alamat,
  SUM(d.subtotal_item)                         AS subtotal,
  t.diskon,
  SUM(d.subtotal_item) - t.diskon              AS total_transaksi,
  t.tunai,
  t.tunai - (SUM(d.subtotal_item) - t.diskon)  AS kembali
FROM transaksi t
JOIN toko k             ON k.kode_toko = t.kode_toko
JOIN detail_transaksi d ON d.no_struk  = t.no_struk
GROUP BY t.no_struk, t.tanggal, t.waktu, t.kasir, t.id_user, t.kode_toko,
         k.nama_toko, k.alamat, t.diskon, t.tunai;

CREATE VIEW `v_struk_detail` AS
SELECT
  t.no_struk, t.tanggal, t.waktu, t.kasir, t.id_user, t.kode_toko,
  k.nama_toko,
  p.kode_produk, p.nama_produk,
  d.qty, p.harga_satuan, d.subtotal_item
FROM detail_transaksi d
JOIN transaksi t ON t.no_struk    = d.no_struk
JOIN toko k      ON k.kode_toko   = t.kode_toko
JOIN produk p    ON p.kode_produk = d.kode_produk;

SET FOREIGN_KEY_CHECKS = 1;

-- Uji cepat:
-- SELECT * FROM v_struk;   -- total_transaksi = 278000, kembali = 22000
