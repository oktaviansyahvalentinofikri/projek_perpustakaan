<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use Illuminate\Support\Facades\File;

class CheckBookCovers extends Command
{
    protected $signature = 'books:check-covers';
    protected $description = 'Check dan perbaiki masalah gambar cover buku';

    public function handle()
    {
        $this->info('========================================');
        $this->info('Checking Book Covers - Pusaka Verse');
        $this->info('========================================');
        $this->newLine();

        // 1. Cek folder covers
        $coversPath = public_path('covers');
        
        if (!File::exists($coversPath)) {
            $this->warn('⚠ Folder covers tidak ada!');
            $this->info('✓ Membuat folder covers...');
            File::makeDirectory($coversPath, 0755, true);
            $this->info('✓ Folder covers berhasil dibuat');
        } else {
            $this->info('✓ Folder covers ada');
        }

        $this->newLine();

        // 2. Cek semua buku
        $books = Book::all();
        $totalBooks = $books->count();
        $withCover = 0;
        $withoutCover = 0;
        $missingFiles = 0;

        $this->info("Total Buku: {$totalBooks}");
        $this->newLine();

        $this->info('Checking setiap buku...');
        $this->newLine();

        foreach ($books as $book) {
            if ($book->cover) {
                $withCover++;
                $filePath = public_path('covers/' . $book->cover);
                
                if (File::exists($filePath)) {
                    $this->line("✓ [{$book->id}] {$book->judul} - Cover OK");
                } else {
                    $missingFiles++;
                    $this->error("✗ [{$book->id}] {$book->judul} - File tidak ada: {$book->cover}");
                }
            } else {
                $withoutCover++;
                $this->warn("⚠ [{$book->id}] {$book->judul} - Tidak ada cover");
            }
        }

        $this->newLine();
        $this->info('========================================');
        $this->info('Ringkasan:');
        $this->info('========================================');
        $this->line("Total Buku: {$totalBooks}");
        $this->line("Dengan Cover: {$withCover}");
        $this->line("Tanpa Cover: {$withoutCover}");
        $this->line("File Hilang: {$missingFiles}");
        $this->newLine();

        // 3. Saran
        if ($missingFiles > 0) {
            $this->warn('Saran:');
            $this->line('1. Upload file gambar yang hilang ke folder public/covers');
            $this->line('2. Atau set cover = NULL untuk buku yang tidak ada gambarnya');
            $this->line('3. Jalankan: php artisan cache:clear');
            $this->newLine();
        }

        if ($withoutCover > 0) {
            $this->info('Info:');
            $this->line("Ada {$withoutCover} buku tanpa cover.");
            $this->line('Sistem akan menampilkan placeholder otomatis.');
            $this->newLine();
        }

        // 4. Opsi fix
        if ($missingFiles > 0) {
            if ($this->confirm('Apakah Anda ingin set cover = NULL untuk buku dengan file hilang?')) {
                $fixed = 0;
                foreach ($books as $book) {
                    if ($book->cover) {
                        $filePath = public_path('covers/' . $book->cover);
                        if (!File::exists($filePath)) {
                            $book->cover = null;
                            $book->save();
                            $fixed++;
                            $this->info("✓ Fixed: {$book->judul}");
                        }
                    }
                }
                $this->newLine();
                $this->info("✓ {$fixed} buku berhasil diperbaiki");
            }
        }

        $this->newLine();
        $this->info('Selesai!');
        
        return 0;
    }
}
