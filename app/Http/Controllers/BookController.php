<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Kategori;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('kategori')
                     ->withAvg('reviews', 'rating');

        $search = $request->q;
        $filter = $request->filter;

        if ($search) {

            if ($filter == 'penulis') {
                $query->where('penulis', 'like', '%' . $search . '%');
            } 
            elseif ($filter == 'kategori') {
                $query->whereHas('kategori', function ($q) use ($search) {
                    // GANTI 'nama' JIKA DI DATABASE KAMU 'nama_kategori'
                    $q->where('nama', 'like', '%' . $search . '%');
                });
            } 
            else {
                // default = judul
                $query->where('judul', 'like', '%' . $search . '%');
                
            }
        }

        $books = $query->latest()->get();

        return view('book.index', compact('books'));
        
    }

    public function show($id)
    {
        $book = Book::with('kategori', 'reviews.user')->findOrFail($id);
        return view('book.show', compact('book'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('book.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'kategori_id' => 'required',
            'cover' => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('covers'), $filename);
            $data['cover'] = $filename;
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $kategoris = Kategori::all();

        return view('book.edit', compact('book', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'kategori_id' => 'required',
            'cover' => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('covers'), $filename);
            $data['cover'] = $filename;
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }
}