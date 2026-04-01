@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-7xl mx-auto">
        
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
            <h1 class="text-3xl font-bold text-slate-800 mb-4">Debug - Gambar Buku</h1>
            <p class="text-slate-600 mb-6">Halaman ini untuk memeriksa path gambar buku</p>
        </div>

        @foreach($books as $book)
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <div class="grid md:grid-cols-2 gap-6">
                    
                    {{-- Info --}}
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 mb-4">{{ $book->judul }}</h3>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex gap-2">
                                <span class="font-semibold w-32">ID:</span>
                                <span>{{ $book->id }}</span>
                            </div>
                            
                            <div class="flex gap-2">
                                <span class="font-semibold w-32">Cover Field:</span>
                                <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $book->cover ?? 'NULL' }}</span>
                            </div>
                            
                            <div class="flex gap-2">
                                <span class="font-semibold w-32">Asset Path:</span>
                                <span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs break-all">
                                    {{ $book->cover ? asset('covers/' . $book->cover) : 'N/A' }}
                                </span>
                            </div>
                            
                            <div class="flex gap-2">
                                <span class="font-semibold w-32">Public Path:</span>
                                <span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs break-all">
                                    {{ $book->cover ? public_path('covers/' . $book->cover) : 'N/A' }}
                                </span>
                            </div>
                            
                            <div class="flex gap-2">
                                <span class="font-semibold w-32">File Exists:</span>
                                @if($book->cover)
                                    @if(file_exists(public_path('covers/' . $book->cover)))
                                        <span class="text-green-600 font-bold">✓ YES</span>
                                    @else
                                        <span class="text-red-600 font-bold">✗ NO</span>
                                    @endif
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </div>
                            
                            <div class="flex gap-2">
                                <span class="font-semibold w-32">Penulis:</span>
                                <span>{{ $book->penulis }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Preview --}}
                    <div>
                        <p class="font-semibold text-sm text-slate-700 mb-2">Preview:</p>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 bg-gray-50">
                            @if($book->cover && file_exists(public_path('covers/' . $book->cover)))
                                <img src="{{ asset('covers/' . $book->cover) }}" 
                                     alt="{{ $book->judul }}"
                                     class="w-full h-64 object-cover rounded-lg shadow-md"
                                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'h-64 flex items-center justify-center bg-red-100 text-red-600 rounded-lg\'>Error Loading Image</div>'">
                            @else
                                <div class="h-64 flex items-center justify-center bg-gradient-to-br from-indigo-400 to-purple-500 text-white rounded-lg">
                                    <div class="text-center">
                                        <div class="text-6xl font-bold mb-2">
                                            {{ strtoupper(substr($book->judul, 0, 1)) }}
                                        </div>
                                        <p class="text-sm font-semibold px-4">Placeholder</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        @endforeach

        {{-- Info Folder --}}
        <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-6 mt-8">
            <h3 class="text-lg font-bold text-blue-800 mb-4">📁 Informasi Folder</h3>
            <div class="space-y-2 text-sm text-blue-900">
                <div class="flex gap-2">
                    <span class="font-semibold w-40">Public Path:</span>
                    <span class="font-mono bg-white px-2 py-1 rounded">{{ public_path() }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="font-semibold w-40">Covers Folder:</span>
                    <span class="font-mono bg-white px-2 py-1 rounded">{{ public_path('covers') }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="font-semibold w-40">Folder Exists:</span>
                    @if(file_exists(public_path('covers')))
                        <span class="text-green-600 font-bold">✓ YES</span>
                    @else
                        <span class="text-red-600 font-bold">✗ NO - Folder tidak ada!</span>
                    @endif
                </div>
                <div class="flex gap-2">
                    <span class="font-semibold w-40">Folder Writable:</span>
                    @if(file_exists(public_path('covers')) && is_writable(public_path('covers')))
                        <span class="text-green-600 font-bold">✓ YES</span>
                    @else
                        <span class="text-red-600 font-bold">✗ NO - Tidak bisa write!</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Solusi --}}
        <div class="bg-yellow-50 border-2 border-yellow-200 rounded-2xl p-6 mt-6">
            <h3 class="text-lg font-bold text-yellow-800 mb-4">💡 Solusi Jika Gambar Tidak Muncul</h3>
            <ol class="list-decimal list-inside space-y-2 text-sm text-yellow-900">
                <li>Pastikan folder <code class="bg-white px-2 py-1 rounded">public/covers</code> ada</li>
                <li>Pastikan file gambar ada di folder tersebut</li>
                <li>Cek permission folder (harus writable)</li>
                <li>Jalankan: <code class="bg-white px-2 py-1 rounded">php artisan storage:link</code></li>
                <li>Clear cache: <code class="bg-white px-2 py-1 rounded">php artisan cache:clear</code></li>
                <li>Cek .htaccess di folder public</li>
            </ol>
        </div>

        <div class="mt-6">
            <a href="{{ route('peminjaman.pilih-buku') }}" 
               class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition">
                ← Kembali ke Pilih Buku
            </a>
        </div>

    </div>
</div>
@endsection
