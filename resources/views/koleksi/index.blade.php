@extends('layouts.app')

@section('title', 'Koleksi Pribadi')

@section('content')
<div class="pt-28 pb-28 max-w-7xl mx-auto px-6 relative">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-slate-800 mb-2">
            Koleksi Pribadi Saya
        </h1>
        <p class="text-slate-500">
            Buku favorit yang sudah kamu simpan
        </p>
    </div>

    {{-- SEARCH BAR --}}
    <div class="mb-6">
        <form method="GET" action="{{ route(Route::currentRouteName()) }}" class="flex gap-3">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari berdasarkan judul buku..."
                   class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">

            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Cari
            </button>

            @if(request()->filled('search'))
                <a href="{{ route(Route::currentRouteName()) }}"
                   class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if($books->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-7">

            @foreach($books as $book)

            @php
                $sedangDipinjam = in_array($book->id, $bukuSedangDipinjam ?? []);
            @endphp

            <div class="bg-white rounded-2xl shadow hover:shadow-2xl
                        hover:-translate-y-1 transition duration-300
                        overflow-hidden flex flex-col group relative">

                {{-- BADGE DIPINJAM --}}
                @if($sedangDipinjam)
                    <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full shadow">
                        Dipinjam
                    </span>
                @endif

                {{-- COVER --}}
                <div class="overflow-hidden">
                    <img
                        src="{{ $book->cover 
                            ? asset('covers/' . $book->cover) 
                            : asset('images/buku1.jpeg') }}"
                        alt="{{ $book->judul }}"
                        class="w-full h-60 object-cover
                               group-hover:scale-105 transition duration-300"
                        onerror="this.src='{{ asset('images/buku1.jpeg') }}'">
                </div>

                {{-- CONTENT --}}
                <div class="p-4 flex flex-col flex-1">

                    <h3 class="font-semibold text-sm line-clamp-2 mb-1">
                        {{ $book->judul }}
                    </h3>

                    <p class="text-xs text-gray-500">
                        {{ $book->penulis }}
                    </p>

                    <p class="text-xs text-indigo-500 mb-3">
                        {{ $book->kategori->nama ?? '' }}
                    </p>

                    {{-- RATING --}}
                    @php $avg = $book->reviews_avg_rating ?? 0; @endphp
                    <div class="flex items-center gap-1 mb-4">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-3 h-3 {{ $i <= $avg ? 'text-yellow-400' : 'text-gray-300' }}"
                                 fill="currentColor"
                                 viewBox="0 0 20 20">
                                <path d="M9.049 2.927L12.2 6.3 15.8 6.6 13.9 11.4
                                         14.7 14.9 10 14.7 7.4 16.3 6.1 11.4
                                         3.4 9.1 7.8 6.3Z"/>
                            </svg>
                        @endfor
                    </div>

                    {{-- BUTTON AREA --}}
                    <div class="mt-auto flex flex-col gap-2">

                        {{-- PINJAM --}}
                        @if(!$sedangDipinjam)
                            <form action="{{ route('peminjaman.pinjam', $book->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center justify-center gap-2
                                           bg-indigo-600 text-white
                                           py-2 rounded-lg text-xs font-medium
                                           hover:bg-indigo-700 transition shadow">

                                    {{-- ICON BOOK --}}
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-5 h-5"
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
                            </form>
                        @else
                            <button disabled
                                class="w-full bg-gray-400 text-white
                                       py-2 rounded-lg text-xs font-medium cursor-not-allowed">
                                Sedang Dipinjam
                            </button>
                        @endif

                        {{-- HAPUS --}}
                        <form action="{{ route('koleksi.destroy',$book->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus buku dari koleksi?')">
                            @csrf
                            @method('DELETE')

                            <button
                                class="w-full border border-red-400 text-red-500
                                       py-2 rounded-lg text-xs font-medium
                                       hover:bg-red-50 transition">
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>
            </div>
            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div class="mt-10">
            {{ $books->withQueryString()->links() }}
        </div>

    @else
        <div class="bg-white rounded-2xl shadow p-14 text-center">
            <div class="text-6xl mb-4">📚</div>
            <h3 class="text-xl font-semibold mb-2">
                Koleksi Masih Kosong
            </h3>
            <p class="text-gray-500 mb-6">
                Kamu belum menyimpan buku favorit.
            </p>

            <a href="{{ route('user.books.index') }}"
               class="inline-block bg-indigo-600 text-white
                      px-7 py-3 rounded-xl
                      hover:bg-indigo-700 transition font-medium shadow">
                Jelajahi Buku
            </a>
        </div>
    @endif

    {{-- BUTTON KEMBALI --}}
    <div class="mt-6">
        <a href="{{ route('dashboard') }}"
           class="inline-block text-white px-5 py-3 rounded-lg shadow-md transition font-semibold"
           style="background-color: #6c757d;"
           onmouseover="this.style.backgroundColor='#5a6268'"
           onmouseout="this.style.backgroundColor='#6c757d'">
            ← Kembali
        </a>
    </div>

</div>
@endsection