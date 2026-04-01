@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10">
    <div class="max-w-7xl mx-auto px-4">

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="mb-6 bg-gradient-to-r from-green-400 to-emerald-500 text-white p-5 rounded-2xl shadow-lg flex items-center gap-3 animate-pulse">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-bold text-lg">{{ session('success') }}</p>
                    <p class="text-sm text-green-100">Data peminjaman telah ditambahkan ke tabel di bawah</p>
                </div>
            </div>
        @endif

        {{-- ALERT ERROR --}}
        @if(session('error'))
            <div class="mb-6 bg-gradient-to-r from-red-400 to-rose-500 text-white p-5 rounded-2xl shadow-lg flex items-center gap-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="font-bold text-lg">{{ session('error') }}</p>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-4xl font-extrabold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                    Data Peminjaman
                </h1>
                <p class="text-slate-600 text-sm mt-2">
                    Daftar buku yang sedang dan telah dipinjam
                </p>

                @if(auth()->user()->role == 'user')
                    <p class="text-xs text-purple-600 mt-2 font-semibold">
                        📚 Menampilkan data peminjaman milik Anda
                    </p>
                @endif
            </div>

            <a href="{{ route('peminjaman.pilih-buku') }}"
               class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all hover:scale-105 font-bold flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Pinjam Buku
            </a>
        </div>

        {{-- SEARCH BAR --}}
        <div class="mb-6">
            <form method="GET" action="{{ route(Route::currentRouteName()) }}" class="flex gap-3">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama user atau judul buku..."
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

        {{-- CARD TABLE --}}
        <div class="bg-white rounded-2xl shadow-xl overflow-x-auto">
            <table class="min-w-full text-sm text-gray-700">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">User</th>
                        <th class="px-6 py-4 text-left">Buku</th>
                        <th class="px-6 py-4 text-left">Tanggal & Jam Pinjam</th>
                        <th class="px-6 py-4 text-left">Tanggal & Jam Kembali</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($data as $d)
                    <tr class="hover:bg-indigo-50 transition">
                        <td class="px-6 py-4">
                            {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $d->user->name }}</td>
                        <td class="px-6 py-4">{{ $d->book->judul }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-indigo-600 text-base">
                                    {{ \Carbon\Carbon::parse($d->tanggal_peminjaman)->locale('id')->isoFormat('dddd') }}
                                </span>
                                <span class="font-semibold text-slate-800">
                                    {{ \Carbon\Carbon::parse($d->tanggal_peminjaman)->format('d') }} 
                                    {{ \Carbon\Carbon::parse($d->tanggal_peminjaman)->locale('id')->isoFormat('MMMM') }} 
                                    {{ \Carbon\Carbon::parse($d->tanggal_peminjaman)->format('Y') }}
                                </span>
                                <span class="text-xs text-slate-500 mt-1">
                                    Pukul {{ \Carbon\Carbon::parse($d->tanggal_peminjaman)->format('H:i') }} WIB
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($d->tanggal_pengembalian)
                                <div class="flex flex-col">
                                    <span class="font-bold text-green-600 text-base">
                                        {{ \Carbon\Carbon::parse($d->tanggal_pengembalian)->locale('id')->isoFormat('dddd') }}
                                    </span>
                                    <span class="font-semibold text-slate-800">
                                        {{ \Carbon\Carbon::parse($d->tanggal_pengembalian)->format('d') }} 
                                        {{ \Carbon\Carbon::parse($d->tanggal_pengembalian)->locale('id')->isoFormat('MMMM') }} 
                                        {{ \Carbon\Carbon::parse($d->tanggal_pengembalian)->format('Y') }}
                                    </span>
                                    <span class="text-xs text-slate-500 mt-1">
                                        Pukul {{ \Carbon\Carbon::parse($d->tanggal_pengembalian)->format('H:i') }} WIB
                                    </span>
                                </div>
                            @else
                                <span class="text-gray-400 text-sm font-medium">Belum dikembalikan</span>
                            @endif
                        </td>

                        {{-- STATUS --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col gap-2 items-center">
                                {{-- Status Approval --}}
                                @if($d->approval_status == 'pending')
                                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        ⏳ Menunggu Persetujuan
                                    </span>
                                @elseif($d->approval_status == 'approved')
                                    @if($d->status_peminjaman == 'Dipinjam')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            ✅ Disetujui - Dipinjam
                                        </span>
                                    @else
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            ✓ Sudah Dikembalikan
                                        </span>
                                    @endif
                                @elseif($d->approval_status == 'rejected')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        ❌ Ditolak
                                    </span>
                                    @if($d->rejection_reason)
                                        <div class="text-xs text-red-600 mt-1 max-w-xs">
                                            Alasan: {{ $d->rejection_reason }}
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-2">

                                {{-- Tombol Bukti --}}
                                <a href="{{ route('user.bukti', $d->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-2 text-xs
                                          bg-indigo-600 text-white rounded-lg
                                          hover:bg-indigo-700 transition shadow-sm">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                         stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-5-3-5 3V6a2 2 0 012-2z"/>
                                    </svg>

                                    Bukti
                                </a>

                                {{-- Tombol Kembalikan --}}
                                @if($d->approval_status == 'approved' && $d->status_peminjaman == 'Dipinjam')
                                    <form method="POST" action="{{ route('peminjaman.kembali', $d->id) }}">
                                        @csrf
                                        <button
                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-sm text-xs font-semibold transition">
                                            Kembalikan
                                        </button>
                                    </form>
                                @elseif($d->approval_status == 'pending')
                                    <span class="inline-flex items-center gap-1 px-4 py-2 bg-amber-100 text-amber-700 rounded-lg text-xs font-bold">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Menunggu Admin
                                    </span>
                                @elseif($d->approval_status == 'rejected')
                                    <span class="inline-flex items-center gap-1 px-4 py-2 bg-red-100 text-red-700 rounded-lg text-xs font-bold">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Sudah Selesai Dipinjam
                                    </span>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-gray-400">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <p class="text-lg font-semibold">Data tidak ditemukan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-6">
            {{ $data->withQueryString()->links() }}
        </div>

        {{-- BUTTON KEMBALI DASHBOARD --}}
        <div class="mt-8">
            <a href="{{ route('dashboard') }}"
               class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg shadow-md transition font-semibold">
                ← Kembali
            </a>
        </div>

    </div>
</div>
@endsection