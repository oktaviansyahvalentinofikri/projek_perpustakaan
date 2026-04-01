-- =====================================================
-- SETUP DATABASE PUSAKA VERSE
-- =====================================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS db_perpustakaan 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Gunakan database
USE db_perpustakaan;

-- Tampilkan konfirmasi
SELECT 'Database db_perpustakaan berhasil dibuat!' AS status;

-- Tampilkan semua tabel (akan kosong jika baru dibuat)
SHOW TABLES;
