<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Ubah tanggal_peminjaman menjadi datetime
            $table->dateTime('tanggal_peminjaman')->change();
            
            // Ubah tanggal_pengembalian menjadi datetime
            $table->dateTime('tanggal_pengembalian')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Kembalikan ke date
            $table->date('tanggal_peminjaman')->change();
            $table->date('tanggal_pengembalian')->nullable()->change();
        });
    }
};
