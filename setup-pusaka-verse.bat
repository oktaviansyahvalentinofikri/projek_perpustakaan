@echo off
echo =====================================================
echo SETUP DATABASE PUSAKA VERSE
echo =====================================================
echo.

echo [1/5] Membuat database db_perpustakaan...
echo.

REM Buat database via MySQL command
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS db_perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Gagal membuat database!
    echo Pastikan MySQL sudah running di XAMPP
    echo.
    pause
    exit /b 1
)

echo [OK] Database berhasil dibuat!
echo.

echo [2/5] Clear cache Laravel...
php artisan config:clear
php artisan cache:clear
echo [OK] Cache cleared!
echo.

echo [3/5] Test koneksi database...
php artisan tinker --execute="echo 'Koneksi berhasil!'; exit;"
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Koneksi database gagal!
    echo Cek file .env Anda
    echo.
    pause
    exit /b 1
)
echo [OK] Koneksi database berhasil!
echo.

echo [4/5] Jalankan migration (buat tabel)...
php artisan migrate
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Migration gagal!
    echo.
    pause
    exit /b 1
)
echo [OK] Migration berhasil!
echo.

echo [5/5] Cek tabel yang dibuat...
C:\xampp\mysql\bin\mysql.exe -u root -e "USE db_perpustakaan; SHOW TABLES;"
echo.

echo =====================================================
echo SETUP SELESAI!
echo =====================================================
echo.
echo Database: db_perpustakaan
echo Status: READY
echo.
echo Anda sekarang bisa:
echo 1. Akses web: http://localhost/project_perpus/public
echo 2. Atau jalankan: php artisan serve
echo    Lalu akses: http://localhost:8000
echo.
echo Selamat menggunakan Pusaka Verse!
echo =====================================================
echo.
pause
