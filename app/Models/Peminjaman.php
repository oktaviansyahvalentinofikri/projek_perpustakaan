<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'status_peminjaman',
        'approval_status',
        'rejection_reason',
        'approved_at',
        'approved_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Relasi ke admin yang approve
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}