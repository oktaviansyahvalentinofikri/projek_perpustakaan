<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    /**
     * Tampilkan daftar buku favorit user
     */
    public function index()
    {
        $favorit = Favorit::with('book.kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('favorit.index', compact('favorit'));
    }

    /**
     * Tambah buku ke favorit
     */
    public function store($bookId)
    {
        // Cek apakah buku sudah ada di favorit
        $exists = Favorit::where('user_id', Auth::id())
            ->where('book_id', $bookId)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Buku sudah ada di favorit Anda');
        }

        // Tambahkan ke favorit
        Favorit::create([
            'user_id' => Auth::id(),
            'book_id' => $bookId
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke favorit! ❤️');
    }

    /**
     * Hapus buku dari favorit
     */
    public function destroy($bookId)
    {
        $favorit = Favorit::where('user_id', Auth::id())
            ->where('book_id', $bookId)
            ->first();

        if ($favorit) {
            $favorit->delete();
            return back()->with('success', 'Buku berhasil dihapus dari favorit');
        }

        return back()->with('error', 'Buku tidak ditemukan di favorit');
    }

    /**
     * Cek apakah buku ada di favorit user (untuk AJAX)
     */
    public function check($bookId)
    {
        $isFavorit = Favorit::where('user_id', Auth::id())
            ->where('book_id', $bookId)
            ->exists();

        return response()->json(['is_favorit' => $isFavorit]);
    }
}
