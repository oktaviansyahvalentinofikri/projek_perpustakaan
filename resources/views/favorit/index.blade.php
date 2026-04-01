@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-red-50 py-10 px-4">
    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="text-center mb-10">
            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-pink-500 via-rose-600 to-red-500 rounded-3xl flex items-center justify-center shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </div>
            <h1 class="text-5xl font-extrabold bg-gradient-to-r from-pink-600 via-rose-600 to-red-600 bg-clip-text text-transparent mb-3">
                Buku Favorit Saya
            </h1>
            <p class="text-slate-600 text-lg">Koleksi buku favorit yang Anda sukai ❤️</p>
        </div>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="mb-6 bg-gradient-to-r from-green-400 to-emerald-500 text-white p-4 rounded-2xl shadow-lg flex items-center gap-3 max-w-2xl mx-auto animate-pulse">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 bg-gradient-to-r from-blue-400 to-cyan-500 text-white p-4 rounded-2xl shadow-lg flex items-center gap-3 max-w-2xl mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('info') }}
            </div>
        @endif

        {{-- DAFTAR BUKU FAVORIT --}}
        @if($favorit->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                @foreach($favorit as $item)
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2">
                        
                        {{-- Cover Buku --}}
                        <div class="relative h-72 overflow-hidden bg-gradient-to-br from-pink-100 to-rose-100">
                            @php
                                $coverPath = $item->book->cover ? public_path('covers/' . $item->book->cover) : null;
                                $coverExists = $coverPath && file_exists($coverPath);
                            @endphp

                            @if($coverExists)
                                <img src="{{ asset('covers/' . $item->book->cover) }}"
                                     alt="{{ $item->book->judul }}"
                                     class="w-full h-full object-cover hover:scale-110 transition-transform duration-500"
                                     loading="lazy">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-pink-500 via-rose-600 to-red-500 text-white p-6">
                                    <svg class="w-20 h-20 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <div class="text-center">
                                        <div class="text-5xl font-extrabold mb-3">
                                            {{ strtoupper(substr($item->book->judul, 0, 2)) }}
                                        </div>
                                        <p class="text-sm font-semibold line-clamp-2">{{ $item->book->judul }}</p>
                                    </div>
                                </div>
                            @endif

                            {{-- Badge Favorit --}}
                            <div class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                                Favorit
                            </div>
                        </div>

                        {{-- Info Buku --}}
                        <div class="p-5">
                            <h3 class="font-bold text-lg text-slate-800 mb-2 line-clamp-2 min-h-[3.5rem]">
                                {{ $item->book->judul }}
                            </h3>
                            
                            <div class="flex items-center gap-2 text-sm text-slate-600 mb-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span class="line-clamp-1">{{ $item->book->penulis }}</span>
                            </div>

                            <div class="flex items-center gap-2 text-sm text-rose-600 font-semibold mb-4">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <span>{{ $item->book->kategori->nama ?? 'Umum' }}</span>
                            </div>

                            {{-- Actions --}}
                            <div class="flex gap-2">
                                {{-- Pinjam Buku --}}
                                <a href="{{ route('peminjaman.form', $item->book->id) }}"
                                   class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-center py-2.5 rounded-xl font-bold shadow-lg transition-all hover:scale-105 text-sm">
                                    Pinjam
                                </a>

                                {{-- Hapus dari Favorit --}}
                                <form action="{{ route('favorit.destroy', $item->book->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Hapus dari favorit?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-xl font-bold shadow-lg transition-all hover:scale-105">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $favorit->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-20">
                <svg class="w-32 h-32 mx-auto text-gray-300 mb-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <h3 class="text-3xl font-bold text-gray-400 mb-3">Belum Ada Buku Favorit</h3>
                <p class="text-gray-500 mb-8 text-lg">Tambahkan buku favorit Anda dari halaman peminjaman</p>
                <a href="{{ route('peminjaman.pilih-buku') }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg transition-all hover:scale-105">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Jelajahi Buku
                </a>
            </div>
        @endif

        {{-- Button Kembali --}}
        <div class="mt-10 text-center">
            <a href="{{ route('dashboard.user') }}"
               class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-4 rounded-xl font-bold shadow-lg transition-all hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>
@endsection
