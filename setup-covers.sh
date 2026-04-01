#!/bin/bash

# Script untuk setup folder covers dan permission
# Jalankan: bash setup-covers.sh

echo "========================================="
echo "Setup Folder Covers - Pusaka Verse"
echo "========================================="
echo ""

# 1. Cek dan buat folder covers
if [ ! -d "public/covers" ]; then
    echo "✓ Membuat folder public/covers..."
    mkdir -p public/covers
else
    echo "✓ Folder public/covers sudah ada"
fi

# 2. Set permission folder
echo "✓ Setting permission folder..."
chmod 755 public/covers

# 3. Set permission file (jika ada)
if [ "$(ls -A public/covers)" ]; then
    echo "✓ Setting permission file..."
    chmod 644 public/covers/*
else
    echo "⚠ Folder covers kosong"
fi

# 4. Cek permission
echo ""
echo "========================================="
echo "Status Folder:"
echo "========================================="
ls -la public/covers

echo ""
echo "========================================="
echo "Selesai!"
echo "========================================="
echo ""
echo "Langkah selanjutnya:"
echo "1. Upload gambar buku ke folder public/covers"
echo "2. Pastikan nama file sesuai dengan database"
echo "3. Jalankan: php artisan cache:clear"
echo "4. Refresh browser"
echo ""
