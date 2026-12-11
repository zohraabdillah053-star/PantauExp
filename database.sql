-- ============================================================
-- PantauExp — Sistem Pemantauan Kedaluwarsa Produk
-- Skema database + data demo
-- MySQL 8.0+ / MariaDB 10.4+
-- ============================================================

CREATE DATABASE IF NOT EXISTS pantauexp
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pantauexp;

DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100) NOT NULL,
    brand       VARCHAR(100) DEFAULT NULL,
    category    ENUM('Makanan', 'Minuman', 'Obat-obatan', 'Kosmetik', 'Kebutuhan Rumah Tangga') NOT NULL,
    quantity    INT UNSIGNED NOT NULL DEFAULT 1,
    expiry_date DATE NOT NULL,
    notes       VARCHAR(500) DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_expiry_date (expiry_date),
    KEY idx_category (category),
    KEY idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Data demo (tanggal relatif terhadap hari ini agar status
-- aman / segera kedaluwarsa / kedaluwarsa hari ini / kedaluwarsa
-- selalu terlihat saat aplikasi dicoba).
-- ============================================================

INSERT INTO products (name, brand, category, quantity, expiry_date, notes) VALUES
-- Aman (> 30 hari)
('Susu UHT Cokelat 1L', 'Ultra Milk', 'Minuman', 6, DATE_ADD(CURDATE(), INTERVAL 120 DAY), 'Simpan di suhu ruang, hindari sinar matahari langsung.'),
('Beras Pandan Wangi 5kg', 'Beras Maknyus', 'Makanan', 2, DATE_ADD(CURDATE(), INTERVAL 210 DAY), 'Simpan di wadah tertutup agar tidak berkutu.'),
('Sabun Cuci Piring 800ml', 'Sunlight', 'Kebutuhan Rumah Tangga', 3, DATE_ADD(CURDATE(), INTERVAL 300 DAY), 'Stok cadangan di lemari bawah wastafel.'),
('Vitamin C 1000mg', 'Blackmores', 'Obat-obatan', 1, DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'Diminum setelah makan pagi.'),

-- Segera kedaluwarsa (1 - 30 hari)
('Yogurt Stroberi 200ml', 'Cimory', 'Makanan', 4, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'Wajib disimpan di kulkas.'),
('Susu Kedelai 250ml', 'Soyjoy', 'Minuman', 5, DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'Cek segel sebelum dikonsumsi.'),
('Sunscreen SPF 50 PA++++', 'Wardah', 'Kosmetik', 1, DATE_ADD(CURDATE(), INTERVAL 21 DAY), 'Pakai 15 menit sebelum keluar rumah.'),
('Paracetamol 500mg', 'Sanmol', 'Obat-obatan', 2, DATE_ADD(CURDATE(), INTERVAL 28 DAY), 'Simpan di kotak obat ruang tamu.'),

-- Kedaluwarsa hari ini (label khusus)
('Roti Tawar Gandum', 'Sari Roti', 'Makanan', 1, CURDATE(), 'Habiskan hari ini atau simpan di freezer.'),
('Pembersih Lantai Lavender', 'Soffell', 'Kebutuhan Rumah Tangga', 1, CURDATE(), 'Sisa setengah botol.'),

-- Kedaluwarsa (sudah lewat)
('Selai Kacang 340g', 'Skippy', 'Makanan', 1, DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'Sudah dibuka bulan lalu, segera buang.'),
('Masker Wajah Aloe Vera', 'Garnier', 'Kosmetik', 2, DATE_SUB(CURDATE(), INTERVAL 40 DAY), 'Jangan dipakai jika tekstur berubah.'),
('Minuman Isotonik 500ml', 'Pocari Sweat', 'Minuman', 3, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Temuan di rak belakang.');
