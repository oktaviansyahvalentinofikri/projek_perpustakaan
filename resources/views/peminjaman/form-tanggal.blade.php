@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 py-10 px-4 flex items-center justify-center">
    <div class="w-full max-w-4xl">

        {{-- CARD UTAMA --}}
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-purple-100">
            
            {{-- HEADER --}}
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 p-8 text-white text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-extrabold mb-2">Konfirmasi Peminjaman</h1>
                <p class="text-purple-100">Tentukan tanggal peminjaman dan pengembalian buku</p>
            </div>

            <div class="p-8">
                
                {{-- INFO BUKU --}}
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-2xl p-6 mb-8 border-2 border-purple-200">
                    <h3 class="text-sm font-bold text-purple-600 mb-4 uppercase tracking-wide">Buku yang Dipilih</h3>
                    <div class="flex gap-6 items-start">
                        @php
                            $coverPath = $book->cover ? public_path('covers/' . $book->cover) : null;
                            $coverExists = $coverPath && file_exists($coverPath);
                        @endphp

                        @if($coverExists)
                            {{-- Gambar Ada --}}
                            <img src="{{ asset('covers/' . $book->cover) }}"
                                 alt="{{ $book->judul }}"
                                 class="w-32 h-44 object-cover rounded-xl shadow-lg"
                                 loading="lazy">
                        @else
                            {{-- Placeholder --}}
                            <div class="w-32 h-44 flex flex-col items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 text-white rounded-xl shadow-lg">
                                <svg class="w-12 h-12 mb-2 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <div class="text-3xl font-extrabold">
                                    {{ strtoupper(substr($book->judul, 0, 2)) }}
                                </div>
                            </div>
                        @endif

                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-slate-800 mb-2">{{ $book->judul }}</h2>
                            <div class="flex items-center gap-2 text-slate-600 mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span class="font-medium">{{ $book->penulis }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-purple-600 font-semibold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <span>{{ $book->kategori->nama ?? 'Umum' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FORM --}}
                <form method="POST" action="{{ route('peminjaman.store-with-date', $book->id) }}" class="space-y-6">
                    @csrf

                    <input type="hidden" name="book_id" value="{{ $book->id }}">

                    {{-- TANGGAL PEMINJAMAN --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Tanggal Peminjaman
                        </label>
                        <input type="date"
                               name="tanggal_peminjaman"
                               id="tanggal_peminjaman"
                               value="{{ date('Y-m-d') }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full border-2 border-purple-200 rounded-xl px-5 py-4 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition font-medium text-lg"
                               required>
                    </div>

                    {{-- TANGGAL PENGEMBALIAN --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Tanggal Pengembalian
                        </label>
                        <input type="date"
                               name="tanggal_pengembalian"
                               id="tanggal_pengembalian"
                               value="{{ date('Y-m-d', strtotime('+7 days')) }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               class="w-full border-2 border-purple-200 rounded-xl px-5 py-4 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition font-medium text-lg"
                               required>
                    </div>

                    {{-- INFO BOX --}}
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-5">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="text-sm text-blue-800">
                                <p class="font-bold mb-2">Informasi Penting:</p>
                                <ul class="list-disc list-inside space-y-1 text-blue-700">
                                    <li>Durasi peminjaman standar adalah 7 hari</li>
                                    <li>Anda dapat mengubah tanggal pengembalian sesuai kebutuhan</li>
                                    <li>Harap kembalikan buku tepat waktu</li>
                                    <li>Keterlambatan pengembalian dapat dikenakan sanksi</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- DURASI PEMINJAMAN --}}
                    <div id="durasi_info" class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl p-5 hidden">
                        <div class="flex items-center gap-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-sm text-green-700 font-semibold">Durasi Peminjaman</p>
                                <p id="durasi_text" class="text-2xl font-bold text-green-800"></p>
                            </div>
                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex gap-4 pt-4">
                        <button type="submit"
                                class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg transition-all hover:scale-105">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Konfirmasi Peminjaman
                            </span>
                        </button>

                        <a href="{{ route('peminjaman.pilih-buku') }}"
                           class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 rounded-xl shadow-md transition-all hover:scale-105 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
    // Hitung durasi peminjaman
    function hitungDurasi() {
        const tanggalPinjam = new Date(document.getElementById('tanggal_peminjaman').value);
        const tanggalKembali = new Date(document.getElementById('tanggal_pengembalian').value);
        
        if (tanggalPinjam && tanggalKembali && tanggalKembali > tanggalPinjam) {
            const diffTime = Math.abs(tanggalKembali - tanggalPinjam);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            document.getElementById('durasi_text').textContent = diffDays + ' Hari';
            document.getElementById('durasi_info').classList.remove('hidden');
        } else {
            document.getElementById('durasi_info').classList.add('hidden');
        }
    }

    // Update min date untuk tanggal pengembalian
    document.getElementById('tanggal_peminjaman').addEventListener('change', function() {
        const tanggalPinjam = new Date(this.value);
        const minKembali = new Date(tanggalPinjam);
        minKembali.setDate(minKembali.getDate() + 1);
        
        document.getElementById('tanggal_pengembalian').min = minKembali.toISOString().split('T')[0];
        hitungDurasi();
    });

    document.getElementById('tanggal_pengembalian').addEventListener('change', hitungDurasi);

    // Hitung durasi saat load
    hitungDurasi();
</script>
@endsection
