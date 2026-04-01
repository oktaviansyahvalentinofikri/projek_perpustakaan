@extends('layouts.app')

@section('title','Edit Petugas')

@section('content')

<div class="p-6 max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Edit Petugas
        </h1>
        <p class="text-gray-500 mt-1">
            Perbarui data akun petugas
        </p>
    </div>

    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">

        <form action="{{ route('petugas.update', $petugas->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Nama
                </label>
                <input type="text" name="name"
                    value="{{ old('name', $petugas->name) }}"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    required>
            </div>

            {{-- Email --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Email
                </label>
                <input type="email" name="email"
                    value="{{ old('email', $petugas->email) }}"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    required>
            </div>

            {{-- Password Optional --}}
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Password (Kosongkan jika tidak diubah)
                </label>
                <input type="password" name="password"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <div class="flex justify-between">
                <a href="{{ route('petugas.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl shadow">
                    ← Kembali
                </a>

                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow font-semibold">
                    Update
                </button>
            </div>

        </form>

    </div>

</div>

@endsection