-- ============================================================================
-- Database Schema & Seed Data: Dapur Bahagia
-- Kompatibel dengan MySQL / MariaDB di XAMPP & Laragon
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `dapur_bahagia`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `dapur_bahagia`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `user_favorites`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `menu_variants`;
DROP TABLE IF EXISTS `menus`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. Tabel Users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `username` VARCHAR(80) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('customer', 'owner') NOT NULL DEFAULT 'customer',
  `no_hp` VARCHAR(30) NOT NULL DEFAULT '',
  `alamat` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_username` (`username`),
  UNIQUE KEY `uniq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel Menus (Master Katalog)
-- ----------------------------------------------------------------------------
CREATE TABLE `menus` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `subtitle` VARCHAR(255) NOT NULL DEFAULT '',
  `deskripsi` TEXT NOT NULL,
  `harga` INT UNSIGNED NOT NULL DEFAULT 0,
  `badge` VARCHAR(60) NOT NULL DEFAULT '',
  `badge_variant` ENUM('terracotta', 'nori') NOT NULL DEFAULT 'terracotta',
  `foto` TEXT NOT NULL,
  `owner_foto` TEXT NOT NULL,
  `object_position` VARCHAR(80) NOT NULL DEFAULT 'object-center',
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_menus_slug` (`slug`),
  KEY `idx_menus_created_by` (`created_by`),
  KEY `idx_menus_updated_by` (`updated_by`),
  CONSTRAINT `fk_menus_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_menus_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel Menu Variants
-- ----------------------------------------------------------------------------
CREATE TABLE `menu_variants` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `menu_id` INT NOT NULL,
  `kode_varian` VARCHAR(50) NOT NULL DEFAULT '',
  `nama` VARCHAR(150) NOT NULL,
  `deskripsi` VARCHAR(255) NOT NULL DEFAULT '',
  `harga` INT UNSIGNED NOT NULL DEFAULT 0,
  `tambahan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_menu_variants_menu` (`menu_id`),
  CONSTRAINT `fk_variants_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_variants_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_variants_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel Orders (Transaksi)
-- ----------------------------------------------------------------------------
CREATE TABLE `orders` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(40) NOT NULL,
  `user_id` INT NULL,
  `pelanggan` VARCHAR(150) NOT NULL,
  `no_hp` VARCHAR(40) NOT NULL DEFAULT '',
  `alamat` TEXT NULL,
  `area` VARCHAR(160) NOT NULL DEFAULT 'Kabupaten Sidoarjo (Kurir Dapur Bahagia)',
  `tipe` ENUM('Online', 'Walk-in') NOT NULL DEFAULT 'Online',
  `pembayaran` VARCHAR(160) NOT NULL DEFAULT 'Transfer',
  `waktu` VARCHAR(60) NOT NULL DEFAULT '',
  `status` ENUM('Menunggu Konfirmasi', 'Belum Bayar', 'Selesai') NOT NULL DEFAULT 'Belum Bayar',
  `catatan` TEXT NULL,
  `ongkir` INT UNSIGNED NOT NULL DEFAULT 0,
  `bukti_transfer` VARCHAR(255) NOT NULL DEFAULT '',
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_orders_kode` (`kode`),
  KEY `idx_orders_user_id` (`user_id`),
  KEY `idx_orders_status` (`status`),
  KEY `idx_orders_created_at` (`created_at`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel Order Items
-- ----------------------------------------------------------------------------
CREATE TABLE `order_items` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `menu_id` INT NULL,
  `menu_nama` VARCHAR(150) NOT NULL,
  `varian_nama` VARCHAR(150) NOT NULL DEFAULT 'Reguler',
  `qty` INT UNSIGNED NOT NULL DEFAULT 1,
  `harga` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabel Cart Items (Keranjang Pelanggan)
-- ----------------------------------------------------------------------------
CREATE TABLE `cart_items` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `menu_id` INT NOT NULL,
  `menu_nama` VARCHAR(150) NOT NULL,
  `varian_nama` VARCHAR(150) NOT NULL DEFAULT 'Reguler',
  `varian_deskripsi` VARCHAR(255) NOT NULL DEFAULT '',
  `harga_satuan` INT UNSIGNED NOT NULL DEFAULT 0,
  `qty` INT UNSIGNED NOT NULL DEFAULT 1,
  `foto` TEXT NOT NULL,
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cart_user` (`user_id`),
  KEY `idx_cart_user_menu` (`user_id`, `menu_id`),
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA
-- Password Demo:
--   Pelanggan -> email: nadia@dapur-bahagia.id | pass: 123123123
--   Owner     -> email: owner@dapur-bahagia.id | pass: 123123123
-- ============================================================================

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `password_hash`, `role`, `no_hp`, `alamat`) VALUES
(1, 'Owner Dapur Bahagia', 'owner', 'owner@dapur-bahagia.id', '$2b$10$Wez/wDo2uN0B2u7xjtnEaOzsztb.k.DUGxvKlroHOKgpz9ISEl9sW', 'owner', '081288904412', 'Jl. Pahlawan No. 48, Sidokumpul, Sidoarjo'),
(2, 'Nadia Kusuma', 'nadiakusuma', 'nadia@dapur-bahagia.id', '$2b$10$9oj5TwIQb7Z42HntEos09eYzdbXoxxh6wgOWMKFceIihdLJ9Dwt0a', 'customer', '081288904412', 'Jl. Pahlawan No. 18, Kel. Sidokumpul, Kec. Sidoarjo, Kab. Sidoarjo 61212');

INSERT INTO `menus` (`id`, `slug`, `nama`, `subtitle`, `deskripsi`, `harga`, `badge`, `badge_variant`, `foto`, `owner_foto`, `object_position`, `created_by`, `updated_by`) VALUES
(1, 'dimsum-mentai', 'Dimsum Mentai', 'Dimsum Kukus • Saus mentai & nori panggang', 'Olahan ayam paha fillet dan udang segar cincang, disiram saus mentai creamy gurih yang di-torch langsung sebelum dikirim dan ditaburi nori panggang.', 28000, 'Best Seller', 'terracotta', 'images/dimsum-mentai.jpg', 'images/dimsum-mentai.jpg', 'object-center', 1, 1),
(2, 'salmon-mentai', 'Salmon Mentai', 'Mentai Rice • Salmon panggang & saus creamy', 'Potongan ikan salmon Norwegia segar di atas nasi mentai hangat beraroma wijen dengan lelehan saus mentai torch yang gurih lembut.', 35000, 'Halal & Segar', 'nori', 'images/salmon-mentai.jpg', 'images/salmon-mentai.jpg', 'object-[center_52%]', 1, 1),
(3, 'beef-mentai', 'Beef Mentai', 'Mentai Rice • Irisan daging sapi gurih', 'Irisan beef slice US panggang dengan bumbu manis gurih berpadu nasi hangat dan saus mentai creamy yang dibakar sempurna.', 34000, '', 'terracotta', 'images/beef-mentai.jpg', 'images/beef-mentai.jpg', 'object-[center_56%] scale-[1.06]', 1, 1),
(4, 'kani-mentai', 'Kani Mentai', 'Mentai Rice • Crab stick & saus mentai', 'Crabstick premium suwir lembut berpadu dimsum dan nasi mentai hangat dengan taburan nori renyah serta saus mentai autentik.', 30000, '', 'terracotta', 'images/kani-mentai.jpg', 'images/kani-mentai.jpg', 'object-[center_52%]', 1, 1),
(5, 'birthday-mentai', 'Birthday Mentai', 'Paket Ulang Tahun • Ukiran keju & kartu ucapan', 'Rayakan ulang tahun orang tersayang dengan loyang dimsum mentai panggang bertabur nori dan ukiran keju bertuliskan ucapan spesial serta kartu ucapan gratis.', 85000, 'Paket Spesial', 'terracotta', 'images/birthday-mentai.jpg', 'images/birthday-mentai.jpg', 'object-[center_52%]', 1, 1);

INSERT INTO `menu_variants` (`menu_id`, `kode_varian`, `nama`, `deskripsi`, `harga`, `tambahan`, `created_by`, `updated_by`) VALUES
(1, 'v-1-1', 'Original Isi 6 pcs', 'Saus mentai & taburan nori panggang', 28000, 0, 1, 1),
(1, 'v-1-2', 'Porsi Besar Isi 12 pcs', 'Cocok untuk berdua, hemat Rp 4.000', 52000, 24000, 1, 1),
(1, 'v-1-3', 'Extra Keju Torch', 'Tambahan keju mozzarella di-torch di atas saus mentai', 36000, 8000, 1, 1),
(2, 'v-2-1', 'Mentai Rice Reguler', 'Nasi pulen hangat, salmon torch & nori', 35000, 0, 1, 1),
(2, 'v-2-2', 'Spicy Mentai Salmon', 'Tambahan chili oil & tobiko pedas gurih', 38000, 3000, 1, 1),
(3, 'v-3-1', 'Original Beef', 'Beef slice panggang & saus mentai klasik', 34000, 0, 1, 1),
(3, 'v-3-2', 'Double Beef', 'Ekstra porsi beef slice lebih melimpah', 48000, 14000, 1, 1),
(4, 'v-4-1', 'Isi 6 pcs', 'Porsi pas untuk camilan hangat', 30000, 0, 1, 1),
(4, 'v-4-2', 'Isi 10 pcs', 'Porsi lebih kenyang untuk berbagi', 50000, 20000, 1, 1),
(5, 'v-5-1', 'Loyang Reguler (16 pcs)', 'Termasuk ukiran keju nama & kartu ucapan', 85000, 0, 1, 1),
(5, 'v-5-2', 'Loyang Tower (24 pcs)', 'Porsi perayaan keluarga + lilin & topper', 118000, 33000, 1, 1);

INSERT INTO `orders` (`id`, `kode`, `user_id`, `pelanggan`, `no_hp`, `alamat`, `area`, `tipe`, `pembayaran`, `waktu`, `status`, `catatan`, `ongkir`, `bukti_transfer`, `created_by`, `updated_by`) VALUES
(1, '#DB-20261203-00', NULL, 'Fajar Ramadhan', '0878-5512-0019', 'Waru, Sidoarjo', 'Kabupaten Sidoarjo (Kurir Dapur Bahagia)', 'Online', 'Transfer', '3 Des, 12:05', 'Belum Bayar', 'Menunggu transfer bank.', 0, '', 1, 1),
(2, '#DB-20261203-01', NULL, 'Dewi Anggraini', '0821-4410-9923', 'Jl. Raya Buduran No. 9, Sidoarjo', 'Kabupaten Sidoarjo (Kurir Dapur Bahagia)', 'Online', 'Transfer', '3 Des, 14:20', 'Selesai', 'Saus mentai dibakar agak matang.', 10000, '', 1, 1),
(3, '#DB-20261203-02', NULL, 'Bagus Santoso', '0811-7765-3021', 'Jl. Majapahit No. 45, Taman, Sidoarjo', 'Kabupaten Sidoarjo (Kurir Dapur Bahagia)', 'Online', 'COD', '3 Des, 17:45', 'Selesai', '-', 10000, '', 1, 1),
(4, '#DB-20261204-03', NULL, 'Sinta Wijaya', '0857-2201-8891', 'Jl. Kartini No. 12, Sidokumpul, Sidoarjo', 'Pesanan Walk-in', 'Walk-in', 'COD', '4 Des, 09:12', 'Menunggu Konfirmasi', 'Ambil langsung di dapur jam 11.00.', 0, '', 1, 1),
(5, '#DB-20261204-04', NULL, 'Raka Pratama', '0813-9821-4410', 'Perum Pondok Jati Blok C-12, Sidoarjo', 'Kabupaten Sidoarjo (Kurir Dapur Bahagia)', 'Online', 'Transfer', '4 Des, 09:40', 'Belum Bayar', 'Ucapan: Selamat Ulang Tahun Ibu!', 0, '', 1, 1),
(6, '#DB-20261204-05', 2, 'Nadia Kusuma', '0812-3456-7890', 'Jl. Pahlawan No. 18, Sidokumpul, Sidoarjo', 'Kabupaten Sidoarjo (Kurir Dapur Bahagia)', 'Online', 'Transfer', '4 Des, 10:15', 'Menunggu Konfirmasi', 'Chili oil pisah, tambah sumpit 2 pasang.', 10000, '', 1, 1);

INSERT INTO `order_items` (`order_id`, `menu_id`, `menu_nama`, `varian_nama`, `qty`, `harga`) VALUES
(1, 2, 'Salmon Mentai', 'Mentai Rice Reguler', 1, 35000),
(2, 1, 'Dimsum Mentai', 'Porsi Besar 12 pcs', 1, 52000),
(2, 4, 'Kani Mentai', 'Isi 6 pcs', 1, 30000),
(3, 4, 'Kani Mentai', 'Isi 6 pcs', 2, 30000),
(3, 3, 'Beef Mentai', 'Original Beef', 1, 34000),
(4, 3, 'Beef Mentai', 'Original Beef', 1, 34000),
(4, 4, 'Kani Mentai', 'Isi 6 pcs', 1, 30000),
(5, 5, 'Birthday Mentai', 'Loyang Tower 24 pcs', 1, 118000),
(6, 1, 'Dimsum Mentai', 'Original 6 pcs', 2, 28000),
(6, 2, 'Salmon Mentai', 'Mentai Rice', 1, 35000);

INSERT INTO `cart_items` (`user_id`, `menu_id`, `menu_nama`, `varian_nama`, `varian_deskripsi`, `harga_satuan`, `qty`, `foto`, `created_by`, `updated_by`) VALUES
(2, 1, 'Dimsum Mentai', 'Original Isi 6 pcs', 'Saus mentai & nori', 28000, 2, 'images/dimsum-mentai.jpg', 2, 2),
(2, 2, 'Salmon Mentai', 'Mentai Rice', 'Salmon panggang & saus creamy', 35000, 1, 'images/salmon-mentai.jpg', 2, 2);
