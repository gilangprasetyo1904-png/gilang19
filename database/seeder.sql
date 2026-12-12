USE `toko_komputer_gilang`;

-- 1. Roles & Permissions
INSERT INTO `roles` (`id`, `name`, `display_name`) VALUES
(1, 'admin', 'Administrator'),
(2, 'customer', 'Pelanggan');

INSERT INTO `permissions` (`id`, `name`, `description`) VALUES
(1, 'manage_products', 'Kelola produk, varian, dan stok'),
(2, 'manage_orders', 'Kelola pesanan, pembayaran, dan pengiriman'),
(3, 'manage_users', 'Kelola data pelanggan'),
(4, 'view_reports', 'Melihat dan mengekspor laporan penjualan'),
(5, 'manage_settings', 'Mengubah pengaturan toko dan promo');

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5);

-- 2. Default Users
-- Password untuk kedua akun berikut adalah: password
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `is_active`) VALUES
(1, 1, 'Admin TOKO GILANG', 'admin@tokogilang.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 1),
(2, 2, 'Budi Santoso', 'pelanggan@tokogilang.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081298765432', 1);

INSERT INTO `addresses` (`user_id`, `label`, `recipient_name`, `phone`, `address_line`, `city`, `province`, `postal_code`, `is_primary`) VALUES
(2, 'Rumah', 'Budi Santoso', '081298765432', 'Jl. Merdeka Barat No. 45, Kel. Ilir Barat', 'Palembang', 'Sumatera Selatan', '30135', 1);

-- 3. Categories & Brands (Domain Komputer & Aksesoris TOKO GILANG)
INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Laptop', 'laptop', 'Laptop kerja, kuliah, dan gaming bergaransi resmi'),
(2, 'Storage', 'storage', 'Penyimpanan internal dan eksternal SSD maupun HDD'),
(3, 'Aksesoris & Periferal', 'aksesoris', 'Mouse, keyboard, headset, webcam, dan perangkat jaringan'),
(4, 'Monitor', 'monitor', 'Monitor LED/IPS Full HD untuk produktivitas dan gaming');

INSERT INTO `brands` (`id`, `name`, `slug`) VALUES
(1, 'Acer', 'acer'),
(2, 'Asus', 'asus'),
(3, 'Samsung', 'samsung'),
(4, 'Seagate', 'seagate'),
(5, 'Logitech', 'logitech'),
(6, 'LG', 'lg'),
(7, 'TP-Link', 'tp-link');

-- 4. Varian Spesifikasi / Kapasitas & Warna
INSERT INTO `sizes` (`id`, `name`, `sort_order`) VALUES
(1, 'Standard', 1),
(2, 'RAM 8GB / 512GB SSD', 2),
(3, 'RAM 16GB / 512GB SSD', 3),
(4, '500GB', 4),
(5, '1TB', 5),
(6, '24 Inch FHD', 6);

INSERT INTO `colors` (`id`, `name`, `hex_code`) VALUES
(1, 'Hitam', '#1e293b'),
(2, 'Silver', '#94a3b8'),
(3, 'Putih', '#f8fafc'),
(4, 'Abu-abu', '#475569');

-- 5. 10 Produk TOKO GILANG
INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `sku_prefix`, `description`, `price`, `discount_price`, `promo_start`, `promo_end`, `weight_gram`, `main_image`, `is_featured`, `is_active`, `sold_count`) VALUES
(1, 1, 1, 'Laptop Acer Aspire 5 Slim', 'laptop-acer-aspire-5-slim', 'ACR-ASP5', 'Laptop tipis bertenaga Intel Core i5 generasi terbaru, layar 15.6 inci Full HD IPS, cocok untuk kuliah, pemrograman, dan pekerjaan kantor.', 8500000, 7999000, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 2500, 'products/acer.jpg', 1, 1, 14),
(2, 1, 2, 'Laptop Asus VivoBook Pro 14', 'laptop-asus-vivobook-pro-14', 'ASU-VVP14', 'Laptop kreator dengan layar OLED tajam, performa tinggi untuk desain grafis, multitasking berat, dan editing video.', 10200000, 9750000, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 2400, 'products/asus.jpg', 1, 1, 11),
(3, 2, 4, 'Harddisk Eksternal HDD 1TB USB 3.0', 'harddisk-eksternal-hdd-1tb', 'SGT-HDD1T', 'Penyimpanan eksternal portabel berkecepatan tinggi USB 3.0 untuk backup dokumen, foto, dan file proyek berukuran besar.', 780000, NULL, NULL, NULL, 300, 'products/hdd.jpg', 0, 1, 25),
(4, 3, 5, 'Headset Gaming Stereo Surround', 'headset-gaming-stereo-surround', 'LGT-HST01', 'Headset over-ear nyaman dengan bantalan empuk dan mikrofon noise-cancelling jernih untuk meeting online maupun gaming.', 450000, 395000, NOW(), DATE_ADD(NOW(), INTERVAL 15 DAY), 450, 'products/headset.jpg', 1, 1, 32),
(5, 3, 5, 'Keyboard Mechanical RGB Backlit', 'keyboard-mechanical-rgb-backlit', 'LGT-KBD02', 'Keyboard mekanikal responsif dengan switch tactile, lampu latar RGB yang dapat diatur, dan rangka kokoh.', 620000, NULL, NULL, NULL, 850, 'products/keyboard.jpg', 1, 1, 19),
(6, 4, 6, 'Monitor LED 24 Inch Full HD IPS', 'monitor-led-24-inch-full-hd-ips', 'LG-MON24', 'Monitor bezel tipis 24 inci resolusi 1080p 75Hz dengan panel IPS akurat warna dan fitur pelindung mata.', 1850000, 1720000, NOW(), DATE_ADD(NOW(), INTERVAL 20 DAY), 3800, 'products/monitor.jpg', 1, 1, 9),
(7, 3, 5, 'Mouse Wireless Ergonomis Silent Click', 'mouse-wireless-ergonomis-silent', 'LGT-MSE03', 'Mouse nirkabel presisi tinggi hingga 1600 DPI dengan tombol senyap dan daya tahan baterai hingga 12 bulan.', 210000, NULL, NULL, NULL, 150, 'products/mouse.jpg', 0, 1, 47),
(8, 2, 3, 'SSD NVMe M.2 PCIe Gen 4 High Speed', 'ssd-nvme-m2-pcie-gen4', 'SAM-SSD04', 'Upgrade kecepatan booting dan transfer data laptop/PC hingga 3500 MB/s dengan SSD NVMe generasi terbaru.', 890000, 825000, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 100, 'products/ssd.jpg', 1, 1, 38),
(9, 3, 5, 'Webcam Full HD 1080p Autofocus', 'webcam-full-hd-1080p-autofocus', 'LGT-WBC05', 'Kamera web resolusi 1080p 30fps dilengkapi mikrofon stereo ganda dan koreksi cahaya otomatis untuk konferensi video.', 540000, NULL, NULL, NULL, 200, 'products/webcam.jpg', 0, 1, 16),
(10, 3, 7, 'USB WiFi Adapter Dual Band AC1300', 'usb-wifi-adapter-dual-band-ac1300', 'TPL-WFI06', 'Adapter WiFi USB berkecepatan tinggi mendukung frekuensi 2.4GHz dan 5GHz dengan antena penguat sinyal stabil.', 265000, 235000, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 120, 'products/wifi.jpg', 0, 1, 29);

-- 6. Product Variants (Stok per kombinasi Spesifikasi/Kapasitas & Warna)
INSERT INTO `product_variants` (`id`, `product_id`, `size_id`, `color_id`, `sku`, `additional_price`, `stock`) VALUES
(1, 1, 2, 2, 'ACR-ASP5-8512-SLV', 0, 10),
(2, 1, 3, 1, 'ACR-ASP5-16512-BLK', 1200000, 6),
(3, 2, 2, 2, 'ASU-VVP14-8512-SLV', 0, 8),
(4, 2, 3, 4, 'ASU-VVP14-16512-GRY', 1350000, 5),
(5, 3, 5, 1, 'SGT-HDD1T-1TB-BLK', 0, 20),
(6, 4, 1, 1, 'LGT-HST01-STD-BLK', 0, 18),
(7, 4, 1, 3, 'LGT-HST01-STD-WHT', 0, 12),
(8, 5, 1, 1, 'LGT-KBD02-STD-BLK', 0, 15),
(9, 6, 6, 1, 'LG-MON24-24FHD-BLK', 0, 9),
(10, 7, 1, 1, 'LGT-MSE03-STD-BLK', 0, 30),
(11, 7, 1, 3, 'LGT-MSE03-STD-WHT', 0, 22),
(12, 8, 4, 1, 'SAM-SSD04-500GB-BLK', 0, 25),
(13, 8, 5, 1, 'SAM-SSD04-1TB-BLK', 550000, 14),
(14, 9, 1, 1, 'LGT-WBC05-STD-BLK', 0, 16),
(15, 10, 1, 1, 'TPL-WFI06-STD-BLK', 0, 24);

-- 7. Kupon, Kurir Pengiriman & Metode Pembayaran
INSERT INTO `coupons` (`code`, `description`, `discount_type`, `discount_value`, `min_order_amount`, `max_discount_amount`, `usage_limit`, `valid_from`, `valid_until`, `is_active`) VALUES
('GILANGTECH10', 'Diskon 10% untuk semua aksesoris & perangkat komputer', 'percent', 10, 300000, 250000, 100, NOW(), DATE_ADD(NOW(), INTERVAL 60 DAY), 1),
('HEMAT50K', 'Potongan langsung Rp 50.000 minimal belanja Rp 500.000', 'fixed', 50000, 500000, NULL, 50, NOW(), DATE_ADD(NOW(), INTERVAL 60 DAY), 1);

INSERT INTO `shipping_methods` (`courier_name`, `service_name`, `estimated_days`, `cost_per_kg`, `is_active`) VALUES
('JNE', 'Reguler (REG)', '2-3 Hari', 14000, 1),
('J&T Express', 'EZ Reguler', '2-3 Hari', 13000, 1),
('SiCepat', 'BEST (Besok Sampai)', '1 Hari', 22000, 1);

INSERT INTO `payment_methods` (`bank_name`, `account_number`, `account_holder`, `instructions`, `is_active`) VALUES
('Bank BCA', '8410293847', 'Gilang Prasetyo', 'Transfer sesuai nominal tagihan hingga 3 digit terakhir, lalu unggah bukti transfer pada halaman detail pesanan.', 1),
('Bank Mandiri', '1130098765432', 'Gilang Prasetyo', 'Lakukan transfer melalui ATM/Livin Mandiri dan unggah struk bukti pembayaran.', 1),
('DANA / QRIS E-Wallet', '081234567890', 'TOKO GILANG', 'Kirim saldo ke nomor DANA tertera dengan mencantumkan nomor pesanan pada catatan transfer.', 1);

-- 8. Banners & Store Settings
INSERT INTO `banners` (`title`, `subtitle`, `image_path`, `link_url`, `is_active`, `sort_order`) VALUES
('Upgrade Performa Kerja & Gaming Anda', 'Koleksi Laptop Acer, Asus & SSD NVMe Berkecepatan Tinggi dengan Harga Spesial', 'products/asus.jpg', '/katalog', 1, 1),
('Aksesoris Komputer Lengkap & Bergaransi', 'Mouse Wireless, Keyboard Mechanical, hingga Monitor IPS Siap Kirim', 'products/monitor.jpg', '/katalog?kategori=aksesoris', 1, 2);

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('store_name', 'TOKO GILANG'),
('store_tagline', 'Pusat Laptop, Storage & Aksesoris Komputer'),
('store_email', 'support@tokogilang.local'),
('store_phone', '+62 812-3456-7890'),
('store_address', 'Jl. Teknologi No. 28, Palembang, Sumatera Selatan'),
('low_stock_threshold', '5');