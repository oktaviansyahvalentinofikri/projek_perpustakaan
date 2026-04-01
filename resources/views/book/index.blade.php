@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('content')

<div class="pt-36 pb-32 relative max-w-7xl mx-auto px-6">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="mb-6 bg-gradient-to-r from-green-400 to-emerald-500 text-white p-4 rounded-2xl shadow-lg flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="mb-6 bg-gradient-to-r from-red-400 to-rose-500 text-white p-4 rounded-2xl shadow-lg flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- SEARCH BAR --}}
    <form method="GET"
          action="{{ route('books.index') }}"
          class="bg-white rounded-2xl shadow-xl p-6 mb-8 flex flex-wrap md:flex-nowrap gap-4 items-center border-2 border-purple-100">

        <div class="flex-1 relative">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 absolute left-4 top-4 text-purple-400"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>

            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari buku, penulis, kategori..."
                   class="w-full pl-12 pr-4 py-4 rounded-xl bg-purple-50
                          focus:outline-none focus:ring-2 focus:ring-purple-500 font-medium">
        </div>

        <select name="filter"
                class="px-5 py-4 rounded-xl bg-purple-50 focus:outline-none focus:ring-2 focus:ring-purple-500 font-medium">
            <option value="judul" {{ request('filter') === 'judul' ? 'selected' : '' }}>Judul</option>
            <option value="penulis" {{ request('filter') === 'penulis' ? 'selected' : '' }}>Penulis</option>
            <option value="kategori" {{ request('filter') === 'kategori' ? 'selected' : '' }}>Kategori</option>
        </select>

        <button type="submit"
                class="flex items-center gap-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-4 rounded-xl
                       hover:from-purple-700 hover:to-indigo-700 transition font-bold shadow-lg hover:shadow-xl hover:scale-105">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Cari
        </button>

    </form>

    {{-- TITLE --}}
    <h2 class="text-2xl font-bold mb-8 text-slate-800">
        {{ request('q') ? 'Hasil pencarian untuk' : 'Menampilkan' }}
        <span class="text-purple-600">
            "{{ request('q') ?: 'Semua Buku' }}"
        </span>
    </h2>

    {{-- CONTENT --}}
    @if(isset($books) && $books->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">

            @foreach ($books as $book)

                @php
                    $sedangDipinjam = \App\Models\Peminjaman::where('book_id', $book->id)
                        ->where('status_peminjaman', 'Dipinjam')
                        ->exists();

                    $sudahAda = auth()->check()
                        ? auth()->user()->koleksiBuku->contains($book->id)
                        : false;
                @endphp

                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col group cursor-pointer hover:-translate-y-2">

                    {{-- COVER --}}
                    <a href="{{ route('peminjaman.form', $book->id) }}">
                        <div class="relative overflow-hidden h-60 bg-gradient-to-br from-purple-100 to-indigo-100">
                            @php
                                $coverPath = $book->cover ? public_path('covers/' . $book->cover) : null;
                                $coverExists = $coverPath && file_exists($coverPath);
                            @endphp

                            @if($coverExists)
                                {{-- Gambar Ada --}}
                                <img src="{{ asset('covers/' . $book->cover) }}"
                                     alt="{{ $book->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                     loading="lazy">
                            @else
                                {{-- Placeholder --}}
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 text-white">
                                    <svg class="w-16 h-16 mb-3 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <div class="text-4xl font-extrabold mb-2">
                                        {{ strtoupper(substr($book->judul, 0, 2)) }}
                                    </div>
                                    <p class="text-xs font-semibold px-4 text-center line-clamp-2">{{ $book->judul }}</p>
                                </div>
                            @endif
                            
                            @if($sedangDipinjam)
                                <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-lg text-xs font-bold">
                                    Dipinjam
                                </div>
                            @endif
                        </div>
                    </a>

                    <div class="p-4 flex flex-col flex-1">

                        <h3 class="font-bold text-sm line-clamp-2 mb-1 text-slate-800">
                            {{ $book->judul }}
                        </h3>

                        <p class="text-xs text-slate-500 mb-1">
                            {{ $book->penulis }}
                        </p>

                        <p class="text-xs text-purple-600 mb-3 font-semibold">
                            {{ $book->kategori->nama ?? '' }}
                        </p>

                        {{-- USER BUTTON --}}
                        @auth
                        @if(auth()->user()->role === 'user')

                            {{-- TAMBAH KE KOLEKSI --}}
                            @if(!$sudahAda)
                            <form action="{{ route('koleksi.store', $book->id) }}"
                                  method="POST"
                                  class="mt-auto">
                                @csrf
                                <button
                                    class="w-full flex items-center justify-center gap-2
                                           bg-gradient-to-r from-indigo-500 to-purple-500 text-white py-2 rounded-lg text-xs
                                           hover:from-indigo-600 hover:to-purple-600 active:scale-95
                                           transition-all duration-200 font-bold
                                           shadow-md hover:shadow-lg">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-4 h-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 4v16m8-8H4"/>
                                    </svg>

                                    Tambah ke Koleksi
                                </button>
                            </form>
                            @else
                                <p class="text-green-600 text-xs mt-auto text-center font-bold bg-green-50 py-2 rounded-lg">
                                    ✓ Sudah di Koleksi
                                </p>
                            @endif

                            {{-- PINJAM BUKU --}}
                            @if(!$sedangDipinjam)
                            <a href="{{ route('peminjaman.form', $book->id) }}"
                               class="block w-full mt-2">
                                <button
                                    class="w-full flex items-center justify-center gap-2
                                           bg-gradient-to-r from-purple-600 to-pink-600 text-white py-2 rounded-lg text-xs
                                           hover:from-purple-700 hover:to-pink-700 active:scale-95
                                           transition-all duration-200 font-bold
                                           shadow-md hover:shadow-lg">
                                        
                               <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 shrink-0"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2.5">
                                <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 5a2 2 0 012-2h10a2 2 0 012 2v14l-7-3-7 3V5z"/>
                             </svg>
                                        Pinjam Buku
                                </button>
                            </a>
                            @else
                            <button disabled
                                class="w-full flex items-center justify-center gap-2
                                       bg-gray-300 text-gray-600 py-2 rounded-lg text-xs
                                       cursor-not-allowed mt-2 font-bold">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-4 h-4"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 11c-1.104 0-2 .896-2 2v2h4v-2c0-1.104-.896-2-2-2zm6 0V9a6 6 0 10-12 0v2H4v10h16V11h-2z"/>
                                </svg>

                                Sedang Dipinjam
                            </button>
                            @endif

                        @endif
                        @endauth

                        {{-- ADMIN BUTTON --}}
                        @auth
                        @if(auth()->user()->role === 'admin')
                        <div class="flex gap-2 mt-auto">
                            <a href="{{ route('books.edit', $book->id) }}"
                               class="w-1/2 text-center border-2 border-yellow-400 text-yellow-600
                                      py-2 rounded-lg text-xs font-bold hover:bg-yellow-50 transition">
                                Edit
                            </a>

                            <form action="{{ route('books.destroy', $book->id) }}"
                                  method="POST"
                                  class="w-1/2"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="w-full border-2 border-red-400 text-red-600
                                               py-2 rounded-lg text-xs font-bold hover:bg-red-50 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                        @endif
                        @endauth

                    </div>
                </div>
            @endforeach

        </div>
    @else
        <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
            <div class="text-6xl mb-4">📚</div>
            <h3 class="text-xl font-bold mb-2 text-slate-800">Buku tidak ditemukan</h3>
            <p class="text-slate-600 mb-4">Coba kata kunci lain atau lihat semua koleksi</p>
            <a href="{{ route('books.index') }}"
               class="inline-block bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:shadow-lg transition">
                Lihat semua buku
            </a>
        </div>
    @endif

    {{-- BUTTON KEMBALI DASHBOARD --}}
    <div class="mt-8">
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 text-white px-6 py-3 rounded-xl shadow-lg transition font-bold bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

</div>

@endsection
