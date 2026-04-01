@extends('layouts.app')

@section('content')
<div class="p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold text-gray-800">Data Kategori</h1>

        <a href="{{ route('kategori.create') }}"
           class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl shadow hover:bg-indigo-700 transition duration-200">
            + Tambah Kategori
        </a>
    </div>

    <!-- SEARCH BAR -->
    <div class="mb-6">
        <form method="GET" action="{{ route('kategori.index') }}" class="flex gap-3">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari kategori..."
                   class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">

            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Cari
            </button>

            @if(request('search'))
                <a href="{{ route('kategori.index') }}"
                   class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- CARD TABLE -->
    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Nama Kategori</th>
                    <th class="p-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse($kategori as $k)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-4 font-medium">
                        {{ ($kategori->currentPage() - 1) * $kategori->perPage() + $loop->iteration }}
                    </td>
                    <td class="p-4">{{ $k->nama }}</td>
                    <td class="p-4 flex gap-2">

                        <!-- EDIT -->
                        <a href="{{ route('kategori.edit', $k->id) }}"
                           class="bg-amber-400 text-white px-3 py-1.5 rounded-lg hover:bg-amber-500 transition text-xs shadow-sm">
                           Edit
                        </a>

                        <!-- DELETE -->
                        <form action="{{ route('kategori.destroy', $k->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1.5 rounded-lg hover:bg-red-600 transition text-xs shadow-sm">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-400">
                        Data tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $kategori->withQueryString()->links() }}
    </div>

    <!-- BUTTON KEMBALI -->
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