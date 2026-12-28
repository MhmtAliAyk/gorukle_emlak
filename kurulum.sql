SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS gorukle_emlak CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE gorukle_emlak;
CREATE TABLE ilanlar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  baslik VARCHAR(120) NOT NULL,
  fiyat INT UNSIGNED NOT NULL,
  oda VARCHAR(5) NOT NULL,
  mesafe_m INT UNSIGNED NOT NULL,
  esyali TINYINT(1) NOT NULL DEFAULT 0,
  durum TINYINT(1) NOT NULL DEFAULT 1,  -- 1: aktif, 0: pasif
  resim VARCHAR(100) NULL
);
INSERT INTO ilanlar (baslik, fiyat, oda, mesafe_m, esyali) VALUES
('Kampüse yakın eşyalı 2+1', 9500, '2+1', 800, 1),
('Uygun fiyatlı eşyasız 1+1', 7000, '1+1', 1500, 0),
('3 öğrenciye uygun 3+1', 13000, '3+1', 400, 0);
