@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 py-10 px-4">
    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="text-center mb-10">
            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 rounded-3xl flex items-center justify-center shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h1 class="text-5xl font-extrabold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-3">
                Pilih Buku untuk Dipinjam
            </h1>
            <p class="text-slate-600 text-lg">Pilih buku yang ingin Anda pinjam dari koleksi kami</p>
        </div>

        {{-- ALERT --}}
        @if(session('error'))
            <div class="mb-6 bg-gradient-to-r from-red-400 to-rose-500 text-white p-4 rounded-2xl shadow-lg flex items-center gap-3 max-w-2xl mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- SEARCH BAR --}}
        <div class="max-w-2xl mx-auto mb-10">
            <div class="relative">
                <input type="text" 
                       id="searchBook" 
                       placeholder="Cari buku berdasarkan judul atau penulis..."
                       class="w-full px-6 py-4 pl-14 rounded-2xl border-2 border-purple-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-300 outline-none text-lg shadow-lg">
                <svg class="w-6 h-6 absolute left-5 top-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>

        {{-- DAFTAR BUKU --}}
        <div id="bookList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($books as $book)
                @php
                    $sedangDipinjam = \App\Models\Peminjaman::where('book_id', $book->id)
                        ->where('status_peminjaman', 'Dipinjam')
                        ->exists();
                @endphp

                <div class="book-item bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden {{ $sedangDipinjam ? 'opacity-60' : 'hover:-translate-y-2' }}"
                     data-title="{{ strtolower($book->judul) }}"
                     data-author="{{ strtolower($book->penulis) }}">
                    
                    {{-- Cover Buku --}}
                    <div class="relative h-72 overflow-hidden bg-gradient-to-br from-purple-100 to-indigo-100">
                        @php
                            $coverPath = $book->cover ? public_path('covers/' . $book->cover) : null;
                            $coverExists = $coverPath && file_exists($coverPath);
                        @endphp

                        @if($coverExists)
                            {{-- Gambar Ada --}}
                            <img src="{{ asset('covers/' . $book->cover) }}"
                                 alt="{{ $book->judul }}"
                                 class="w-full h-full object-cover {{ !$sedangDipinjam ? 'hover:scale-110' : '' }} transition-transform duration-500"
                                 loading="lazy">
                        @else
                            {{-- Placeholder Jika Gambar Tidak Ada --}}
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 text-white p-6">
                                <svg class="w-20 h-20 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <div class="text-center">
                                    <div class="text-5xl font-extrabold mb-3">
                                        {{ strtoupper(substr($book->judul, 0, 2)) }}
                                    </div>
                                    <p class="text-sm font-semibold line-clamp-2">{{ $book->judul }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($sedangDipinjam)
                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center backdrop-blur-sm">
                                <div class="text-center text-white">
                                    <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <p class="font-bold text-lg">Sedang Dipinjam</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Info Buku --}}
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-slate-800 mb-2 line-clamp-2 min-h-[3.5rem]">
                            {{ $book->judul }}
                        </h3>
                        
                        <div class="flex items-center gap-2 text-sm text-slate-600 mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="line-clamp-1">{{ $book->penulis }}</span>
                        </div>

                        <div class="flex items-center gap-2 text-sm text-purple-600 font-semibold mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <span>{{ $book->kategori->nama ?? 'Umum' }}</span>
                        </div>

                        {{-- Button Actions --}}
                        @if(!$sedangDipinjam)
                            <div class="flex gap-2">
                                {{-- Button Pinjam --}}
                                <a href="{{ route('peminjaman.form', $book->id) }}"
                                   class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-center py-3 rounded-xl font-bold shadow-lg transition-all hover:scale-105">
                                    <span class="flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        Pinjam
                                    </span>
                                </a>

                                {{-- Button Favorit --}}
                                @php
                                    $isFavorit = \App\Models\Favorit::where('user_id', Auth::id())
                                        ->where('book_id', $book->id)
                                        ->exists();
                                @endphp

                                @if($isFavorit)
                                    {{-- Hapus dari Favorit --}}
                                    <form action="{{ route('favorit.destroy', $book->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-xl font-bold shadow-lg transition-all hover:scale-105"
                                                title="Hapus dari Favorit">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    {{-- Tambah ke Favorit --}}
                                    <form action="{{ route('favorit.store', $book->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-3 rounded-xl font-bold shadow-lg transition-all hover:scale-105"
                                                title="Tambah ke Favorit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <button disabled
                                    class="block w-full bg-gray-300 text-gray-600 text-center py-3 rounded-xl font-bold cursor-not-allowed">
                                Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-400 mb-2">Tidak Ada Buku</h3>
                    <p class="text-gray-500">Belum ada buku yang tersedia untuk dipinjam</p>
                </div>
            @endforelse
        </div>

        {{-- Button Kembali --}}
        <div class="mt-10 text-center">
            <a href="{{ route('peminjaman.index') }}"
               class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-4 rounded-xl font-bold shadow-lg transition-all hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

    </div>
</div>

<script>
    // Search functionality
    document.getElementById('searchBook').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const bookItems = document.querySelectorAll('.book-item');
        
        bookItems.forEach(item => {
            const title = item.dataset.title;
            const author = item.dataset.author;
            
            if (title.includes(searchTerm) || author.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
@endsection
