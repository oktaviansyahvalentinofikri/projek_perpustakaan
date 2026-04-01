@extends('layouts.app')

@section('title','Tambah Petugas')

@section('content')

<div class="p-6 max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Tambah Petugas
        </h1>
        <p class="text-gray-500 mt-1">
            Buat akun petugas baru untuk akses sistem
        </p>
    </div>

    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">

        <form action="{{ route('petugas.store') }}" method="POST">
            @csrf

            {{-- Nama --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Nama
                </label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Email
                </label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Password
                </label>
                <input type="password" name="password"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between">
                <a href="{{ route('petugas.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl shadow">
                    ← Kembali
                </a>

                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow font-semibold">
                    Simpan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection