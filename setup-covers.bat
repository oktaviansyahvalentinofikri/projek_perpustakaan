@echo off
REM Script untuk setup folder covers di Windows
REM Jalankan: setup-covers.bat

echo =========================================
echo Setup Folder Covers - Pusaka Verse
echo =========================================
echo.

REM 1. Cek dan buat folder covers
if not exist "public\covers" (
    echo [OK] Membuat folder public\covers...
    mkdir public\covers
) else (
    echo [OK] Folder public\covers sudah ada
)

REM 2. Cek isi folder
dir public\covers

echo.
echo =========================================
echo Selesai!
echo =========================================
echo.
echo Langkah selanjutnya:
echo 1. Upload gambar buku ke folder public\covers
echo 2. Pastikan nama file sesuai dengan database
echo 3. Jalankan: php artisan cache:clear
echo 4. Refresh browser
echo.
pause
