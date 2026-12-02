-- ============================================================================
-- KITCHEN-SYNCH MOBILE — Skema Database MySQL (Modul 11: Autentikasi & User)
-- Disesuaikan dengan Praktikum 11 Pemrograman Mobile 2
-- ============================================================================

CREATE DATABASE IF NOT EXISTS db_kitchen_synch_mobile;
USE db_kitchen_synch_mobile;

CREATE TABLE IF NOT EXISTS tbl_user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  tanggal_lahir VARCHAR(50) NOT NULL,
  jenis_kelamin ENUM('Pria', 'Wanita') NOT NULL,
  nomor_hp VARCHAR(25) NOT NULL,
  alamat TEXT NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  gambar VARCHAR(255) DEFAULT 'default_user.png',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Akun Demo Default (Password plain: kitchen123 -> SHA-256)
INSERT INTO tbl_user (nama, tanggal_lahir, jenis_kelamin, nomor_hp, alamat, email, password, gambar)
VALUES
  (
    'Admin Kitchen Synch',
    '15 Mei 2002',
    'Pria',
    '081234567890',
    'Jl. Sudirman No. 10, Bengkalis - Riau',
    'admin@kitchensynch.id',
    '608c9d53e3e45f503be15c9759f3c3754a36e82ec7779c11303f27cf2f45c7be',
    'chef_admin.png'
  ),
  (
    'Raka Pratama',
    '22 Agustus 2003',
    'Pria',
    '085274472585',
    'Jl. Ahmad Yani No. 24, Bengkalis - Riau',
    'raka@kitchensynch.id',
    '608c9d53e3e45f503be15c9759f3c3754a36e82ec7779c11303f27cf2f45c7be',
    'kasir_demo.png'
  )
ON DUPLICATE KEY UPDATE email = email;
