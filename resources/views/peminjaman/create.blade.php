@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 py-10 px-4">
    <div class="w-full max-w-2xl bg-white shadow-2xl rounded-3xl p-8 border-2 border-purple-100">

        {{-- HEADER --}}
        <div class="mb-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
                Pinjam Buku
            </h1>
            <p class="text-slate-600 text-sm">Pilih buku yang ingin Anda pinjam</p>
        </div>

        <form method="POST" action="{{ route('peminjaman.store') }}" class="space-y-6">
            @csrf

            {{-- PILIH BUKU dengan Preview --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Pilih Buku
                </label>
                
                <select name="book_id"
                        id="book_select"
                        class="w-full border-2 border-purple-200 rounded-xl px-4 py-4 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition font-medium text-slate-700"
                        required>
                    <option value="">-- Pilih Buku yang Ingin Dipinjam --</option>
                    @foreach($books as $b)
                        @php
                            $sedangDipinjam = \App\Models\Peminjaman::where('book_id', $b->id)
                                ->where('status_peminjaman', 'Dipinjam')
                                ->exists();
                        @endphp
                        <option value="{{ $b->id }}" 
                                data-cover="{{ $b->cover ? asset('covers/' . $b->cover) : asset('images/buku1.jpeg') }}"
                                data-penulis="{{ $b->penulis }}"
                                data-kategori="{{ $b->kategori->nama ?? '' }}"
                                {{ $sedangDipinjam ? 'disabled' : '' }}>
                            {{ $b->judul }} {{ $sedangDipinjam ? '(Sedang Dipinjam)' : '' }}
                        </option>
                    @endforeach
                </select>

                {{-- Preview Buku --}}
                <div id="book_preview" class="hidden mt-4 p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border-2 border-purple-200">
                    <div class="flex gap-4 items-center">
                        <img id="preview_cover" src="" alt="Cover" class="w-24 h-32 object-cover rounded-lg shadow-md">
                        <div>
                            <h3 id="preview_title" class="font-bold text-lg text-slate-800"></h3>
                            <p id="preview_author" class="text-sm text-slate-600"></p>
                            <p id="preview_category" class="text-xs text-purple-600 font-semibold mt-1"></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- INFO PEMINJAMAN --}}
            <div class="bg-indigo-50 border-2 border-indigo-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-indigo-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-sm text-indigo-800">
                        <p class="font-bold mb-1">Informasi Peminjaman:</p>
                        <ul class="list-disc list-inside space-y-1 text-indigo-700">
                            <li>Buku akan dipinjam mulai hari ini</li>
                            <li>Durasi peminjaman: 7 hari</li>
                            <li>Harap kembalikan tepat waktu</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="flex gap-4 pt-4">
                <button type="submit"
                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg transition-all hover:scale-105">
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Pinjam Sekarang
                    </span>
                </button>

                <a href="{{ route('peminjaman.index') }}"
                   class="w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 rounded-xl shadow-md transition-all hover:scale-105">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    // Preview buku saat dipilih
    document.getElementById('book_select').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const preview = document.getElementById('book_preview');
        
        if (this.value) {
            document.getElementById('preview_cover').src = selectedOption.dataset.cover;
            document.getElementById('preview_title').textContent = selectedOption.text.replace(' (Sedang Dipinjam)', '');
            document.getElementById('preview_author').textContent = 'Penulis: ' + selectedOption.dataset.penulis;
            document.getElementById('preview_category').textContent = 'Kategori: ' + selectedOption.dataset.kategori;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });
</script>
@endsection
