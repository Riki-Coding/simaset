-- =====================================================================
-- SIMASET - Sistem Manajemen Multi-Tabel Sederhana
-- Skrip pembuatan basis data (MySQL / MariaDB)
-- Sesuai SRS Bab 5 "Model Data"
-- Cara pakai: impor file ini lewat phpMyAdmin, atau jalankan:
--   mysql -u root < database.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_simaset
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_simaset;

-- ---------------------------------------------------------------------
-- Tabel pengguna (FR-U.5)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pengguna (
  id_pengguna INT          NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_pengguna),
  UNIQUE KEY uq_pengguna_email (email)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- Tabel produk (FR-P.5)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
  id_produk   INT          NOT NULL AUTO_INCREMENT,
  nama_produk VARCHAR(100) NOT NULL,
  harga       INT          NOT NULL,
  stok        INT          NOT NULL,
  PRIMARY KEY (id_produk)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- Data contoh (opsional)
-- ---------------------------------------------------------------------
INSERT INTO pengguna (nama, email) VALUES
  ('Andi Pratama', 'andi.pratama@ipwija.ac.id'),
  ('Siti Rahmawati', 'siti.rahmawati@ipwija.ac.id');

INSERT INTO produk (nama_produk, harga, stok) VALUES
  ('Mouse Wireless', 150000, 20),
  ('Keyboard Mechanical', 650000, 8);
