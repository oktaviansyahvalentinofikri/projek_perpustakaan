@extends('layouts.app')

@section('content')
<div class="p-8 max-w-2xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">Tambah Buku</h1>

    {{-- ALERT ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4 bg-white p-6 rounded-xl shadow">
        @csrf

        {{-- JUDUL --}}
        <div>
            <label class="block mb-1 font-medium">Judul Buku</label>
            <input type="text" name="judul"
                   value="{{ old('judul') }}"
                   class="w-full border p-3 rounded-lg focus:ring focus:ring-indigo-200">
        </div>

        {{-- PENULIS --}}
        <div>
            <label class="block mb-1 font-medium">Penulis</label>
            <input type="text" name="penulis"
                   value="{{ old('penulis') }}"
                   class="w-full border p-3 rounded-lg focus:ring focus:ring-indigo-200">
        </div>

        {{-- KATEGORI --}}
        <div>
            <label class="block mb-1 font-medium">Kategori</label>
            <select name="kategori_id"
                    class="w-full border p-3 rounded-lg focus:ring focus:ring-indigo-200">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}"
                        {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>

    

        {{-- COVER --}}
        <div>
            <label class="block mb-1 font-medium">Cover Buku</label>
            <input type="file" name="cover"
                   class="w-full border p-3 rounded-lg">
        </div>

        {{-- BUTTON --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('books.index') }}"
               class="bg-gray-500 text-white px-5 py-3 rounded-lg hover:bg-gray-600">
               Kembali
            </a>

            <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                Simpan Buku
            </button>
        </div>

    </form>
</div>
@endsection
