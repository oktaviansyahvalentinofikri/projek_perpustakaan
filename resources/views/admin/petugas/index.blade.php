@extends('layouts.app')

@section('title','Data Petugas')

@section('content')

<div class="p-6 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Manajemen Petugas
            </h1>
            <p class="text-gray-500 mt-1">
                Kelola akun petugas yang memiliki akses ke sistem
            </p>
        </div>

        <a href="{{ route('petugas.create') }}"
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl shadow-md transition font-semibold">
            + Tambah Petugas
        </a>
    </div>


    {{-- 🔍 Search --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('petugas.index') }}">
            <div class="flex gap-3">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari berdasarkan nama atau email..."
                       class="w-full border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none px-4 py-3 rounded-xl shadow-sm">

                 <button type="submit"
        class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow-md font-semibold transition">

    <!-- Icon Search -->
    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-5 h-5"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
    </svg>

    Cari
</button>

                @if(request('search'))
                <a href="{{ route('petugas.index') }}"
                   class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-xl shadow-md font-semibold">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>


    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl shadow-sm">
            {{ session('success') }}
        </div>
    @endif


    {{-- Card Table --}}
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                    <tr>
                        <th class="p-4 text-left w-16">No</th>
                        <th class="p-4 text-left">Nama</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-center w-40">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">

                    @forelse($petugas as $index => $p)

                    <tr class="border-b hover:bg-indigo-50 transition duration-200">

                        <td class="p-4 font-semibold">
                            {{ $petugas->firstItem() + $index }}
                        </td>

                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-indigo-500 text-white flex items-center justify-center rounded-full font-bold shadow">
                                    {{ strtoupper(substr($p->name,0,1)) }}
                                </div>
                                <span class="font-medium">
                                    {{ $p->name }}
                                </span>
                            </div>
                        </td>

                        <td class="p-4">
                            {{ $p->email }}
                        </td>

                        <td class="p-4 text-center space-x-2">

                            {{-- Edit --}}
                            <a href="{{ route('petugas.edit',$p->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-2 rounded-lg shadow text-sm">
                                Edit
                            </a>

                            {{-- Hapus --}}
                            @if(auth()->id() !== $p->id)
                            <form action="{{ route('petugas.destroy',$p->id) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus petugas ini?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg shadow text-sm">
                                    Hapus
                                </button>
                            </form>
                            @endif

                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-400">
                            Tidak ada data petugas
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $petugas->links() }}
    </div>


    {{-- Tombol Kembali --}}
    <div class="mt-8">
        <a href="{{ route('dashboard') }}"
           class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-xl shadow-md transition font-semibold">
            ← Kembali
        </a>
    </div>

</div>

@endsection