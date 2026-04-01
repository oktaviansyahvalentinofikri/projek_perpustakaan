@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">

    {{-- SIDEBAR --}}
    <aside id="sidebar"
        class="w-64 bg-gray-50 border-r border-gray-200
               transition-all duration-300 ease-in-out
               flex flex-col overflow-hidden">

        <div class="p-6">
            <h2 class="text-xl font-bold text-indigo-600">
                Petugas Panel
            </h2>
            <p class="text-xs text-gray-500">Perpustakaan Digital</p>
        </div>

        <nav class="px-3 space-y-1 text-sm text-gray-700">

            {{-- DASHBOARD --}}
              <a href="{{ route('dashboard.petugas') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-xl
                  bg-indigo-50 text-indigo-700 font-semibold hover:bg-indigo-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 3h7v7H3V3zm11 0h7v11h-7V3zM3 13h7v8H3v-8zm11 0h7v8h-7v-8"/>
            </svg>
            Dashboard
        </a>

            {{-- DATA BUKU --}}
              <a href="{{ route('books.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6a2 2 0 012-2h12v16H6a2 2 0 01-2-2V6z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 4v16"/>
                </svg>
                Data Buku
            </a>

              <!-- User -->
        <a href="{{ route('users.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 mt-3 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="4"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M5.5 21a6.5 6.5 0 0113 0"/>
            </svg>
            Data Pengguna
        </a>

                    <!-- Riwayat Peminjaman -->
        <a href="{{ route('admin.riwayat.peminjaman') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition mt-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 5h6M9 9h6M9 13h6M5 5h.01M5 9h.01M5 13h.01"/>
            </svg>
            Riwayat Peminjaman
        </a>

        <!-- Riwayat Pengembalian -->
        <a href="{{ route('admin.riwayat.pengembalian') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M5 13l4 4L19 7"/>
            </svg>
            Riwayat Pengembalian
        </a>

        

         <!-- Kategori -->
        <a href="{{ route('kategori.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 mt-3 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h10"/>
            </svg>
            Kategori
        </a>



            {{-- LAPORAN --}}
           <a href="{{ route('laporan.index') }}"
             class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round"
                 d="M9 17v-6m4 6V7m4 10v-3M5 21h14M5 3h14"/>
           </svg>
             Generate Laporan
        </a>

            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-100 text-red-600 w-full text-left transition">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7M7 4v16"/>
                    </svg>

                    Logout
                </button>
            </form>

        </nav>

        {{-- KEMBALI --}}
        <div class="mt-auto px-3 pb-4 text-sm text-gray-700">
            <a href="{{ route('landing') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-200 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 19l-7-7 7-7"/>
                </svg>

                Kembali
            </a>
        </div>

    </aside>

    {{-- CONTENT --}}
    <main class="flex-1 p-10 relative">

        {{-- TOGGLE SIDEBAR TENGAH --}}
        <button onclick="toggleSidebar()"
    class="fixed top-1/2 left-64 -translate-y-1/2 z-50
           bg-white border shadow rounded-full p-2
           hover:bg-gray-100 transition"
    id="toggleBtn">

    <svg id="arrowIcon" class="w-5 h-5 text-slate-700"
        fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M15 19l-7-7 7-7"/>
    </svg>
</button>

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Petugas</h1>
            <p class="text-gray-500">Selamat datang, {{ auth()->user()->name }}</p>
        </div>

        {{-- CARD --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <p class="text-gray-500 text-sm">Total Buku</p>
                <h3 class="text-3xl font-bold mt-2">{{ $totalBuku }}</h3>
            </div>

            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <p class="text-gray-500 text-sm">Kategori</p>
                <h3 class="text-3xl font-bold mt-2">{{ $totalKategori }}</h3>
            </div>

            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <p class="text-gray-500 text-sm">Dipinjam Hari Ini</p>
                <h3 class="text-3xl font-bold mt-2">{{ $totalDipinjam }}</h3>
            </div>

        </div>

        {{-- ACTIVITY --}}
        <div class="mt-10 bg-white p-6 rounded-2xl shadow-sm border">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terakhir</h2>

            <div class="space-y-3 text-sm text-gray-600">
                @forelse($activities as $act)
                    <div class="flex justify-between border-b pb-2">
                        <span>
                            <strong>{{ $act->user_name }}</strong>
                            {{ $act->action }}
                        </span>
                        <span class="text-gray-400">
                            {{ $act->created_at->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-400">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </div>

    </main>
</div>

{{-- SCRIPT --}}
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const button = document.querySelector('button[onclick="toggleSidebar()"]');

    if (sidebar.classList.contains('w-0')) {
        sidebar.classList.remove('w-0');
        sidebar.classList.add('w-64');
        button.classList.remove('left-4');
        button.classList.add('left-64');
    } else {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-0');
        button.classList.remove('left-64');
        button.classList.add('left-4');
    }
}
</script>

@endsection
