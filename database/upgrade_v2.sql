glow_beauty_dbglow_beauty_db=====================================================================
-- UPGRADE v2 : untuk database glow_beauty_db yang SUDAH berjalan.
-- Menambah: tabel users & log_aktivitas, kolom stok produk,
--           kolom id_user pada transaksi, serta memperbarui view.
-- Data lama TIDAK dihapus. Jalankan SEKALI saja (HeidiSQL).
-- =====================================================================
USE `glow_beauty_db`;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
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

CREATE TABLE IF NOT EXISTS `log_aktivitas` (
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

ALTER TABLE `produk`
  ADD COLUMN IF NOT EXISTS `stok`         INT NOT NULL DEFAULT 0 AFTER `harga_satuan`,
  ADD COLUMN IF NOT EXISTS `stok_minimum` INT NOT NULL DEFAULT 5 AFTER `stok`;

ALTER TABLE `transaksi`
  ADD COLUMN IF NOT EXISTS `id_user` INT UNSIGNED NULL AFTER `kasir`;

ALTER TABLE `transaksi`
  ADD KEY `idx_transaksi_user` (`id_user`),
  ADD CONSTRAINT `fk_transaksi_user`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE ON DELETE SET NULL;

-- Akun awal (SEGERA GANTI PASSWORD setelah login pertama):
--   admin / admin123 , manajer / manajer123 , kasir / kasir123
INSERT IGNORE INTO `users` (`nama`,`username`,`password`,`role`,`aktif`,`created_at`,`updated_at`) VALUES
  ('Administrator','admin',  '$2y$10$BXCD43gJi6Wqg9ufxRrzo.8P.LqL/uq0f15nDIfcJ3T5iZRl8ljHW','admin',  1,NOW(),NOW()),
  ('Manajer Toko', 'manajer','$2y$10$YxklaSVH//3QnnCcSRL84uW6GMBjvUFhZyOoNV6uFuigJ5F3TkBgK','manajer',1,NOW(),NOW()),
  ('Kasir',        'kasir',  '$2y$10$nMEfNjuApOBj6AWKsbzhJe7lAH9tBwU9R01zd5ZYFF5ZI3l0Bsvg2','kasir',  1,NOW(),NOW());

-- Stok awal sementara = 100 untuk produk yang stoknya masih 0.
-- >>> UBAH sesuai stok sebenarnya lewat menu Produk. <<<
UPDATE `produk` SET `stok` = 100 WHERE `stok` = 0;

-- Hubungkan transaksi lama dengan akun kasir bila namanya cocok.
UPDATE `transaksi` t JOIN `users` u ON u.`nama` = t.`kasir`
   SET t.`id_user` = u.`id` WHERE t.`id_user` IS NULL;

CREATE OR REPLACE VIEW `v_struk` AS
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

CREATE OR REPLACE VIEW `v_struk_detail` AS
SELECT
  t.no_struk, t.tanggal, t.waktu, t.kasir, t.id_user, t.kode_toko,
  k.nama_toko,
  p.kode_produk, p.nama_produk,
  d.qty, p.harga_satuan, d.subtotal_item
FROM detail_transaksi d
JOIN transaksi t ON t.no_struk    = d.no_struk
JOIN toko k      ON k.kode_toko   = t.kode_toko
JOIN produk p    ON p.kode_produk = d.kode_produk;
