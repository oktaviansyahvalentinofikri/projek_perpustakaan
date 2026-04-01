<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /*
    |-------------------------------------------------------
    | DEBUG IMAGES
    |-------------------------------------------------------
    */
    public function debugImages()
    {
        $books = Book::with('kategori')->get();
        return view('peminjaman.debug-images', compact('books'));
    }

    /*
    |-------------------------------------------------------
    | PILIH BUKU (HALAMAN DAFTAR BUKU)
    |-------------------------------------------------------
    */
    public function pilihBuku()
    {
        $books = Book::with('kategori')
                    ->orderBy('judul', 'asc')
                    ->get();

        return view('peminjaman.pilih-buku', compact('books'));
    }

    /*
    |-------------------------------------------------------
    | FORM TANGGAL (HALAMAN INPUT TANGGAL)
    |-------------------------------------------------------
    */
    public function formTanggal($id)
    {
        $book = Book::with('kategori')->findOrFail($id);

        // Cek apakah buku sedang dipinjam
        $sedangDipinjam = Peminjaman::where('book_id', $id)
            ->where('status_peminjaman', 'Dipinjam')
            ->exists();

        if ($sedangDipinjam) {
            return redirect()->route('peminjaman.pilih-buku')
                ->with('error', 'Buku sedang dipinjam oleh user lain');
        }

        return view('peminjaman.form-tanggal', compact('book'));
    }

    /*
    |-------------------------------------------------------
    | STORE WITH DATE (SIMPAN DENGAN TANGGAL)
    |-------------------------------------------------------
    */
    public function storeWithDate(Request $request, $id)
    {
        $request->validate([
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after:tanggal_peminjaman'
        ]);

        // Cek apakah buku sedang dipinjam
        $sedangDipinjam = Peminjaman::where('book_id', $id)
            ->where('status_peminjaman', 'Dipinjam')
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Buku sedang dipinjam oleh user lain');
        }

        // Simpan dengan tanggal yang dipilih user
        Peminjaman::create([
            'user_id' => Auth::id(),
            'book_id' => $id,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status_peminjaman' => 'Dipinjam'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dipinjam! Silakan lihat detail peminjaman Anda.');
    }

    /*
    |-------------------------------------------------------
    | LIST DATA PEMINJAMAN
    |-------------------------------------------------------
    */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book']);

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->latest()->paginate(10);

        return view('peminjaman.index', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | RIWAYAT PEMINJAMAN
    |-------------------------------------------------------
    */
    public function riwayatPeminjaman(Request $request)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book']);

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->orderBy('tanggal_peminjaman','desc')
                      ->paginate(10);

        return view('riwayat.peminjaman', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | RIWAYAT PENGEMBALIAN
    |-------------------------------------------------------
    */
    public function riwayatPengembalian(Request $request)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book'])
                    ->where('status_peminjaman', 'Dikembalikan');

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->orderBy('tanggal_pengembalian','desc')
                      ->paginate(10);

        return view('riwayat.pengembalian', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | BUKTI PEMINJAMAN
    |-------------------------------------------------------
    */
    public function bukti($id)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book']);

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        $peminjaman = $query->findOrFail($id);

        return view('user.bukti_peminjaman', compact('peminjaman'));
    }

    /*
    |-------------------------------------------------------
    | FORM CREATE
    |-------------------------------------------------------
    */
    public function create()
    {
        $books = Book::all();
        return view('peminjaman.create', compact('books'));
    }

    /*
    |-------------------------------------------------------
    | STORE PEMINJAMAN
    |-------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_peminjaman'
        ]);

        // 🔴 CEK apakah buku sedang dipinjam siapa pun
        $sedangDipinjam = Peminjaman::where('book_id', $request->book_id)
            ->where('status_peminjaman', 'Dipinjam')
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Buku sedang dipinjam oleh user lain');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'book_id' => $request->book_id,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status_peminjaman' => 'Dipinjam'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success','Buku berhasil dipinjam');
    }

    /*
    |-------------------------------------------------------
    | QUICK PINJAM
    |-------------------------------------------------------
    */
    public function pinjam($id)
    {
        // 🔴 CEK apakah buku sedang dipinjam siapa pun
        $sedangDipinjam = Peminjaman::where('book_id', $id)
            ->where('status_peminjaman', 'Dipinjam')
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Buku sedang dipinjam oleh user lain');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'book_id' => $id,
            'tanggal_peminjaman' => now(),
            'tanggal_pengembalian' => now()->addDays(7),
            'status_peminjaman' => 'Dipinjam'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dipinjam');
    }

    /*
    |-------------------------------------------------------
    | KEMBALIKAN BUKU
    |-------------------------------------------------------
    */
    public function kembali($id)
    {
        $pinjam = Peminjaman::where('user_id', Auth::id())
                    ->findOrFail($id);

        $pinjam->update([
            'tanggal_pengembalian' => now(),
            'status_peminjaman' => 'Dikembalikan'
        ]);

        return back()->with('success','Buku berhasil dikembalikan');
    }

    /*
    |-------------------------------------------------------
    | DELETE
    |-------------------------------------------------------
    */
    public function destroy($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->delete();

        return back()->with('success','Data peminjaman dihapus');
    }

    /*
    |-------------------------------------------------------
    | APPROVE PEMINJAMAN (ADMIN)
    |-------------------------------------------------------
    */
    public function approve($id)
    {
        $this->authorizeAdmin();

        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id()
        ]);

        return back()->with('success', 'Peminjaman berhasil disetujui! ✅');
    }

    /*
    |-------------------------------------------------------
    | REJECT PEMINJAMAN (ADMIN)
    |-------------------------------------------------------
    */
    public function reject(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_at' => now(),
            'approved_by' => Auth::id()
        ]);

        return back()->with('success', 'Peminjaman ditolak');
    }

    /*
    |-------------------------------------------------------
    | DAFTAR PEMINJAMAN PENDING (ADMIN)
    |-------------------------------------------------------
    */
    public function pending(Request $request)
    {
        $this->authorizeAdmin();

        $query = Peminjaman::with(['user', 'book'])
            ->where('approval_status', 'pending');

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhereHas('book', function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->latest()->paginate(10);

        return view('peminjaman.pending', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | AUTHORIZE ADMIN
    |-------------------------------------------------------
    */
    private function authorizeAdmin()
    {
        if (!Auth::check() || (Auth::user()->role !== 'admin' && Auth::user()->role !== 'petugas')) {
            abort(403, 'Akses ditolak');
        }
    }
}
