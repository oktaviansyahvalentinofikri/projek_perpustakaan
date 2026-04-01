<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class CheckKategoriTable extends Command
{
    protected $signature = 'kategori:check';
    protected $description = 'Check dan perbaiki tabel kategori';

    public function handle()
    {
        $this->info('========================================');
        $this->info('Checking Tabel Kategori - Pusaka Verse');
        $this->info('========================================');
        $this->newLine();

        // 1. Cek koneksi database
        try {
            DB::connection()->getPdo();
            $this->info('✓ Koneksi database berhasil');
            $dbName = DB::connection()->getDatabaseName();
            $this->line("  Database: {$dbName}");
        } catch (\Exception $e) {
            $this->error('✗ Koneksi database gagal!');
            $this->error('  Error: ' . $e->getMessage());
            $this->newLine();
            $this->warn('Solusi:');
            $this->line('1. Pastikan MySQL/MariaDB sudah running');
            $this->line('2. Cek konfigurasi di file .env');
            $this->line('3. Pastikan database sudah dibuat');
            return 1;
        }

        $this->newLine();

        // 2. Cek tabel kategori
        if (Schema::hasTable('kategori')) {
            $this->info('✓ Tabel kategori sudah ada');
            
            // Cek kolom
            $columns = Schema::getColumnListing('kategori');
            $this->line('  Kolom: ' . implode(', ', $columns));
            
            // Cek jumlah data
            $count = DB::table('kategori')->count();
            $this->line("  Jumlah data: {$count}");
            
            $this->newLine();
            
            // Tampilkan data
            if ($count > 0) {
                $this->info('Data Kategori:');
                $kategoris = DB::table('kategori')->get();
                foreach ($kategoris as $kat) {
                    $this->line("  [{$kat->id}] {$kat->nama}");
                }
            } else {
                $this->warn('⚠ Tabel kategori kosong');
                
                if ($this->confirm('Apakah Anda ingin menambahkan data kategori default?')) {
                    $this->insertDefaultKategori();
                }
            }
            
        } else {
            $this->error('✗ Tabel kategori tidak ada!');
            $this->newLine();
            
            if ($this->confirm('Apakah Anda ingin membuat tabel kategori sekarang?')) {
                $this->info('Menjalankan migration...');
                
                try {
                    Artisan::call('migrate', [
                        '--path' => 'database/migrations/2026_01_01_000003_create_kategoribuku_table.php',
                        '--force' => true
                    ]);
                    
                    $this->info('✓ Migration berhasil dijalankan');
                    
                    if ($this->confirm('Apakah Anda ingin menambahkan data kategori default?')) {
                        $this->insertDefaultKategori();
                    }
                    
                } catch (\Exception $e) {
                    $this->error('✗ Migration gagal!');
                    $this->error('  Error: ' . $e->getMessage());
                }
            }
        }

        $this->newLine();
        $this->info('========================================');
        $this->info('Selesai!');
        $this->info('========================================');
        
        return 0;
    }

    private function insertDefaultKategori()
    {
        $defaultKategori = [
            'Fiksi',
            'Non-Fiksi',
            'Sejarah',
            'Biografi',
            'Sains',
            'Teknologi',
            'Agama',
            'Filsafat',
            'Seni',
            'Olahraga',
            'Kesehatan',
            'Kuliner',
            'Pendidikan',
            'Ekonomi',
            'Politik'
        ];

        $this->info('Menambahkan kategori default...');
        
        foreach ($defaultKategori as $nama) {
            DB::table('kategori')->insert([
                'nama' => $nama,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $this->line("  ✓ {$nama}");
        }

        $this->newLine();
        $this->info('✓ ' . count($defaultKategori) . ' kategori berhasil ditambahkan');
    }
}
