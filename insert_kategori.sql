-- Script untuk insert data kategori default
-- Jalankan di phpMyAdmin atau MySQL client

USE db_perpustakaan;

-- Hapus data lama (opsional)
-- TRUNCATE TABLE kategori;

-- Insert data kategori
INSERT INTO kategori (nama, created_at, updated_at) VALUES
('Fiksi', NOW(), NOW()),
('Non-Fiksi', NOW(), NOW()),
('Sejarah', NOW(), NOW()),
('Biografi', NOW(), NOW()),
('Sains', NOW(), NOW()),
('Teknologi', NOW(), NOW()),
('Agama', NOW(), NOW()),
('Filsafat', NOW(), NOW()),
('Seni', NOW(), NOW()),
('Olahraga', NOW(), NOW()),
('Kesehatan', NOW(), NOW()),
('Kuliner', NOW(), NOW()),
('Pendidikan', NOW(), NOW()),
('Ekonomi', NOW(), NOW()),
('Politik', NOW(), NOW()),
('Psikologi', NOW(), NOW()),
('Hukum', NOW(), NOW()),
('Bahasa', NOW(), NOW()),
('Musik', NOW(), NOW()),
('Drama', NOW(), NOW());

-- Cek hasil
SELECT * FROM kategori;
