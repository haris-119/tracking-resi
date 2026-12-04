-- Schema-only setup for a new Tracking Resi database.
-- This file intentionally contains no user, shipment, password-hash, or history data.

CREATE DATABASE IF NOT EXISTS `db_tracking_resi`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE `db_tracking_resi`;

CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `password` varchar(255) NOT NULL,
    `nama` varchar(100) NOT NULL,
    `telepon` varchar(20) DEFAULT NULL,
    `role` enum('admin','pelanggan') NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pengiriman` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `customer_id` int(11) DEFAULT NULL,
    `pelanggan_id` int(11) DEFAULT NULL,
    `nomor_resi` varchar(50) NOT NULL,
    `nama_pengirim` varchar(100) NOT NULL,
    `telepon_pengirim` varchar(15) NOT NULL,
    `alamat_pengirim` text NOT NULL,
    `nama_penerima` varchar(100) NOT NULL,
    `telepon_penerima` varchar(15) NOT NULL,
    `alamat_penerima` text NOT NULL,
    `kota_asal` varchar(100) NOT NULL,
    `kota_tujuan` varchar(100) NOT NULL,
    `layanan` varchar(100) NOT NULL,
    `berat` decimal(10,2) NOT NULL,
    `biaya` decimal(10,2) NOT NULL,
    `tanggal_pengiriman` date NOT NULL,
    `estimasi_tiba` date NOT NULL,
    `status` enum('menunggu','dalam perjalanan','berhasil','bermasalah') NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `nomor_resi` (`nomor_resi`),
    KEY `idx_pengiriman_customer_id` (`customer_id`),
    KEY `idx_pengiriman_pelanggan_id` (`pelanggan_id`),
    CONSTRAINT `fk_pengiriman_customer`
        FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pengiriman_pelanggan`
        FOREIGN KEY (`pelanggan_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `riwayat_pengiriman` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `pengiriman_id` int(11) NOT NULL,
    `status` varchar(100) NOT NULL,
    `lokasi` varchar(100) NOT NULL,
    `keterangan` text DEFAULT NULL,
    `waktu` datetime NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `pengiriman_id` (`pengiriman_id`),
    CONSTRAINT `riwayat_pengiriman_ibfk_1`
        FOREIGN KEY (`pengiriman_id`) REFERENCES `pengiriman` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DELIMITER //
CREATE TRIGGER `trg_pengiriman_pelanggan_insert`
BEFORE INSERT ON `pengiriman`
FOR EACH ROW
BEGIN
    IF NEW.`pelanggan_id` IS NOT NULL
       AND NOT EXISTS (
           SELECT 1 FROM `users`
           WHERE `id` = NEW.`pelanggan_id` AND `role` = 'pelanggan'
       ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'pelanggan_id harus menunjuk akun ber-role pelanggan';
    END IF;
END//

CREATE TRIGGER `trg_pengiriman_pelanggan_update`
BEFORE UPDATE ON `pengiriman`
FOR EACH ROW
BEGIN
    IF NEW.`pelanggan_id` IS NOT NULL
       AND NOT EXISTS (
           SELECT 1 FROM `users`
           WHERE `id` = NEW.`pelanggan_id` AND `role` = 'pelanggan'
       ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'pelanggan_id harus menunjuk akun ber-role pelanggan';
    END IF;
END//

CREATE TRIGGER `trg_users_keep_pelanggan_role`
BEFORE UPDATE ON `users`
FOR EACH ROW
BEGIN
    IF NEW.`role` <> 'pelanggan'
       AND EXISTS (
           SELECT 1 FROM `pengiriman`
           WHERE `pelanggan_id` = OLD.`id`
       ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Akun dengan pengiriman tertaut tidak dapat diubah menjadi admin';
    END IF;
END//
DELIMITER ;
